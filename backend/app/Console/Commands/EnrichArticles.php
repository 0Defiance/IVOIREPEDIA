<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\ArticleReference;
use App\Models\ArticleVersion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Applique les compléments sourcés aux articles existants.
 *
 * Trois opérations, idempotentes :
 *  - renseigne les clés d'infobox manquantes (population communale du RGPH) ;
 *  - ajoute les références absentes, sans toucher aux références éditoriales
 *    déjà présentes ni dupliquer celles qui existent ;
 *  - remplace le corps des articles qui ont un dossier rédigé
 *    (`article-dossiers.php`), après avoir enregistré l'ancien corps comme
 *    version : un remplacement reste donc réversible.
 *
 * La référence historique pointant vers `ins.ci` est remplacée : le document
 * officiel du RGPH 2021 est désormais publié et c'est lui qui fait foi.
 */
class EnrichArticles extends Command
{
    protected $signature = 'articles:enrich-sources
                            {--dry-run : afficher les changements sans les enregistrer}
                            {--report-unused : en simulation, lister les règles de réparation qui ne trouvent aucune référence et dont la cible est absente}';

    protected $description = 'Complète les infobox et les références des articles depuis les sources vérifiées';

    private const SUPERSEDED_URL = 'https://www.ins.ci';

    /** Références ajoutées par les dossiers au cours du passage courant. */
    private int $addedReferences = 0;

    public function handle(): int
    {
        $path = database_path('data/article-enrichment.php');

        if (! File::exists($path)) {
            $this->error("Fichier d'enrichissement absent : {$path}");

            return self::FAILURE;
        }

        /** @var array<string, array<string, mixed>> $data */
        $data = require $path;
        $dryRun = (bool) $this->option('dry-run');
        $articles = 0;
        $references = 0;
        $infoboxes = 0;
        $missing = [];

        foreach ($data as $slug => $enrichment) {
            $article = Article::query()->where('slug', $slug)->first();

            if ($article === null) {
                $missing[] = $slug;

                continue;
            }

            $articles++;

            $infobox = $article->infobox ?? [];
            $changed = false;

            foreach ((array) ($enrichment['infobox'] ?? []) as $key => $value) {
                if (($infobox[$key] ?? null) !== $value) {
                    $infobox[$key] = $value;
                    $changed = true;
                }
            }

            if ($changed) {
                $infoboxes++;

                if (! $dryRun) {
                    $article->infobox = $infobox;
                    $article->save();
                }
            }

            $added = $this->syncReferences($article, (array) ($enrichment['references'] ?? []), $dryRun);
            $references += $added;

            $this->line(sprintf(
                '%s %s : %s, %d référence(s) ajoutée(s)',
                $dryRun ? '· ' : '✓ ',
                $slug,
                $changed ? 'infobox complétée' : 'infobox inchangée',
                $added,
            ));
        }

        if ($missing !== []) {
            $this->warn('Articles absents de la base : '.implode(', ', $missing));
        }

        [$dossiers, $rewritten] = $this->applyDossiers($dryRun);
        $references += $this->addedReferences;
        $repaired = $this->applyReferenceRepairs($dryRun, (bool) $this->option('report-unused'));

        $this->newLine();
        $this->info(sprintf(
            '%d article(s) examiné(s), %d infobox complétée(s), %d référence(s) ajoutée(s), %d adresse(s) remplacée(s), %d dossier(s) réécrit(s) sur %d%s.',
            $articles,
            $infoboxes,
            $references,
            $repaired,
            $rewritten,
            $dossiers,
            $dryRun ? ' (simulation)' : '',
        ));

        return self::SUCCESS;
    }

    /**
     * Applique les corps rédigés de `article-dossiers.php`.
     *
     * Un dossier ne s'applique que si le corps diffère : la commande peut donc
     * être relancée sans créer de version inutile. L'ancien corps est
     * enregistré comme version avant le remplacement, ce qui permet de revenir
     * en arrière depuis l'historique de l'article.
     *
     * @return array{0: int, 1: int} nombre de dossiers examinés, nombre réécrits
     */
    private function applyDossiers(bool $dryRun): array
    {
        $path = database_path('data/article-dossiers.php');

        if (! File::exists($path)) {
            return [0, 0];
        }

        /** @var array<string, array<string, mixed>> $dossiers */
        $dossiers = require $path;
        $rewritten = 0;

        foreach ($dossiers as $slug => $dossier) {
            $article = Article::query()->with('references')->where('slug', $slug)->first();

            if ($article === null) {
                $this->warn("Dossier sans article : {$slug}");

                continue;
            }

            $content = $this->delta((array) ($dossier['blocks'] ?? []));
            $bodyChanged = ArticleVersion::hashContent($content)
                !== ArticleVersion::hashContent($article->content);

            if (! $bodyChanged) {
                $this->line("· {$slug} : corps déjà à jour");
            } else {
                $rewritten++;
                $this->line(sprintf(
                    '%s %s : corps réécrit (%d mots, %d blocs)',
                    $dryRun ? '· ' : '✓ ',
                    $slug,
                    $this->wordCount($content),
                    count($dossier['blocks'] ?? []),
                ));
            }

            if (! $dryRun && $bodyChanged) {
                $this->snapshot($article);

                $article->content = $content;

                if (isset($dossier['summary'])) {
                    $article->summary = (string) $dossier['summary'];
                }

                $article->save();
            }

            // Les sources suivent le fichier même quand le corps est déjà à
            // jour : une adresse morte corrigée doit pouvoir être appliquée
            // sans réécrire le texte ni créer de version de plus.
            if (! $dryRun) {
                // Adresses mortes connues, retirées avant d'ajouter les sources
                // du dossier : une référence qui répond 404 n'a rien à faire
                // dans une bibliothèque de sources.
                foreach ((array) ($dossier['drop_references'] ?? []) as $url) {
                    ArticleReference::query()
                        ->where('article_id', $article->id)
                        ->where('url', $url)
                        ->delete();
                }
            }

            $added = $this->syncReferences($article, (array) ($dossier['references'] ?? []), $dryRun);
            $this->addedReferences += $added;

            if ($added > 0) {
                $this->line("   + {$added} référence(s)");
            }
        }

        return [count($dossiers), $rewritten];
    }

    /**
     * Remplace les adresses de référence déclarées mortes.
     *
     * Le fichier `article-reference-repairs.php` associe une adresse disparue
     * à une source équivalente, ou à sa copie archivée. L'opération porte sur
     * tous les articles et reste idempotente : une adresse déjà remplacée
     * n'existe plus, donc rien ne se répète.
     *
     * Avec `--report-unused` en simulation, chaque règle qui ne trouve aucune
     * référence est signalée, avec la raison : sa cible est déjà en base (la
     * règle a servi), ou elle n'y est pas non plus (la règle ne sert à rien).
     */
    private function applyReferenceRepairs(bool $dryRun, bool $reportUnused = false): int
    {
        $path = database_path('data/article-reference-repairs.php');

        if (! File::exists($path)) {
            return 0;
        }

        /** @var array<string, array<string, mixed>> $repairs */
        $repairs = require $path;
        $repaired = 0;

        $unused = [];

        foreach ($repairs as $key => $to) {
            // Une clé peut finir par `#slug` : la règle ne vaut que pour cet article.
            $from = $key;
            $slug = null;

            if (str_contains($key, '#')) {
                [$from, $slug] = explode('#', $key, 2);
            }

            $scope = fn ($query) => $query->when($slug !== null, fn ($scoped) => $scoped->whereHas(
                'article',
                fn ($article) => $article->where('slug', $slug),
            ));

            $references = $scope(ArticleReference::query()->where('url', $from))->get();

            if ($references->isEmpty()) {
                if ($dryRun && $reportUnused) {
                    $applied = $scope(ArticleReference::query()->where('url', (string) $to['url']))->exists();

                    $unused[] = [$key, $applied];
                }

                continue;
            }

            foreach ($references as $reference) {
                $repaired++;

                $this->line(sprintf(
                    '%s adresse remplacée : %s',
                    $dryRun ? '· ' : '✓ ',
                    $from,
                ));

                if ($dryRun) {
                    continue;
                }

                $reference->url = (string) $to['url'];

                foreach (['title', 'publisher', 'year', 'kind'] as $key) {
                    if (array_key_exists($key, $to)) {
                        $reference->{$key} = $to[$key];
                    }
                }

                $reference->accessed_at = now();
                $reference->save();
            }
        }

        if ($reportUnused && $dryRun) {
            $this->newLine();

            if ($unused === []) {
                $this->info('Réparations : chaque règle trouve au moins une référence.');
            } else {
                $this->warn(sprintf('Réparations : %d règle(s) sans référence.', count($unused)));

                foreach ($unused as [$key, $applied]) {
                    $this->line(sprintf(
                        '  ⚠ %s — %s',
                        $key,
                        $applied ? 'cible déjà en base, règle déjà appliquée' : 'cible absente aussi, règle sans effet',
                    ));
                }
            }
        }

        return $repaired;
    }

    /**
     * Enregistre le corps courant comme version avant de le remplacer.
     *
     * Même règle que l'édition d'un article publié (ADR-005) : un jalon, pas
     * une sauvegarde automatique. Sans cette trace, un remplacement de masse
     * rendrait le texte précédent irrécupérable.
     */
    private function snapshot(Article $article): void
    {
        $number = (int) $article->current_version + 1;
        $content = $article->content;

        ArticleVersion::query()->create([
            'article_id' => $article->getKey(),
            'number' => $number,
            'title' => $article->title,
            'summary' => $article->summary,
            'content' => $content,
            'content_hash' => ArticleVersion::hashContent($content),
            'author_id' => $article->author_id,
            'reason' => 'Enrichissement éditorial — dossier rédigé',
        ]);

        $article->current_version = $number;
    }

    /**
     * Blocs simples → Delta Quill (ADR-003 : jamais de HTML).
     *
     * @param  array<int, array{0: string, 1: string}>  $blocks
     * @return array{ops: array<int, array<string, mixed>>}
     */
    private function delta(array $blocks): array
    {
        $ops = [];

        foreach ($blocks as $block) {
            [$kind, $text] = $block;

            $ops[] = match ($kind) {
                'h2' => ['insert' => $text."\n", 'attributes' => ['header' => 2]],
                'li' => ['insert' => $text."\n", 'attributes' => ['list' => 'bullet']],
                'quote' => ['insert' => $text."\n", 'attributes' => ['blockquote' => true]],
                default => ['insert' => $text."\n"],
            };
        }

        return ['ops' => $ops];
    }

    /** @param  array{ops: array<int, array<string, mixed>>}  $content */
    private function wordCount(array $content): int
    {
        $text = '';

        foreach ($content['ops'] as $op) {
            $text .= ' '.(string) ($op['insert'] ?? '');
        }

        return count(preg_split('/\s+/u', trim($text)) ?: []);
    }

    /**
     * @param  array<int, array<string, mixed>>  $references
     */
    private function syncReferences(Article $article, array $references, bool $dryRun): int
    {
        // La référence « ins.ci » est remplacée par le document officiel publié.
        if (! $dryRun) {
            ArticleReference::query()
                ->where('article_id', $article->id)
                ->where('url', self::SUPERSEDED_URL)
                ->delete();
        }

        $existing = ArticleReference::query()
            ->where('article_id', $article->id)
            ->get()
            ->keyBy(fn (ArticleReference $reference): string => $reference->url ?? 'title:'.$reference->title);

        $position = (int) ArticleReference::query()
            ->where('article_id', $article->id)
            ->max('position');

        $added = 0;

        foreach ($references as $reference) {
            $key = $reference['url'] ?? 'title:'.$reference['title'];

            if ($existing->has($key)) {
                continue;
            }

            $added++;
            $position++;

            if ($dryRun) {
                continue;
            }

            ArticleReference::query()->create([
                'article_id' => $article->id,
                'position' => $position,
                'kind' => $reference['kind'] ?? 'OTHER',
                'authors' => $reference['authors'] ?? null,
                'title' => $reference['title'],
                'publisher' => $reference['publisher'] ?? null,
                'year' => $reference['year'] ?? null,
                'url' => $reference['url'] ?? null,
                'accessed_at' => now()->toDateString(),
                'note' => $reference['note'] ?? null,
            ]);
        }

        return $added;
    }
}
