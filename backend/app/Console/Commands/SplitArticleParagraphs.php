<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\ArticleParagraphSplitter;
use Illuminate\Console\Command;

/**
 * Découpe les paragraphes trop longs des fiches ciblées (séance 167).
 *
 * La commande n'ajoute que des fins de paragraphe aux frontières de phrases
 * existantes ; le texte normalisé est vérifié avant écriture. Références,
 * étiquettes, infobox et couverture sont contrôlées après coup.
 */
class SplitArticleParagraphs extends Command
{
    protected $signature = 'articles:split-paragraphs
        {--dry : Simuler sans écrire}
        {--min-chars=700 : Longueur minimale d\'un paragraphe à examiner}
        {--slug=* : Slug à traiter (répétable)}';

    protected $description = 'Découpe les paragraphes trop longs sans modifier leur texte';

    public function handle(ArticleParagraphSplitter $splitter): int
    {
        /** @var list<string> $slugs */
        $slugs = array_values(array_filter((array) $this->option('slug'), 'is_string'));

        if ($slugs === []) {
            $this->error('Indiquez au moins un --slug.');

            return self::FAILURE;
        }

        $minChars = (int) $this->option('min-chars');

        if ($minChars < 200) {
            $this->error('--min-chars doit valoir au moins 200.');

            return self::FAILURE;
        }

        $dry = (bool) $this->option('dry');

        $articles = Article::query()
            ->whereIn('slug', $slugs)
            ->whereNull('deleted_at')
            ->with(['references', 'tags'])
            ->orderBy('slug')
            ->get();

        if ($articles->isEmpty()) {
            $this->error('Aucun article trouvé pour ces slugs.');

            return self::FAILURE;
        }

        $counts = [];
        $changed = [];

        foreach ($articles as $article) {
            $before = $this->fingerprint($article);
            $outcome = $splitter->split($article, $dry, $minChars);
            $counts[$outcome['status']] = ($counts[$outcome['status']] ?? 0) + 1;

            $this->line(sprintf(
                '  %-30s %-20s %2d → %2d blocs (%d long, %d découpé)',
                $article->slug,
                $outcome['status'],
                $outcome['blocks_before'],
                $outcome['blocks_after'],
                $outcome['long'],
                $outcome['split'],
            ));

            if (in_array($outcome['status'], [ArticleParagraphSplitter::SPLIT, ArticleParagraphSplitter::PLANNED], true)) {
                $changed[] = $article->slug;
            }

            if ($outcome['status'] === ArticleParagraphSplitter::SPLIT) {
                $after = $this->fingerprint($article->refresh()->load(['references', 'tags']));

                if ($before !== $after) {
                    $this->error('Invariants modifiés pour '.$article->slug.' : '.json_encode(['avant' => $before, 'après' => $after]));
                }
            }
        }

        $this->newLine();

        foreach ($counts as $status => $count) {
            $this->line(sprintf('  %-24s %d', $status, $count));
        }

        $this->line(($dry ? 'Simulation : ' : 'Découpage : ').count($changed).' fiche(s) concernée(s).');
        $this->line('Slugs : '.implode(', ', $changed));

        return self::SUCCESS;
    }

    /** @return array<string, mixed> */
    private function fingerprint(Article $article): array
    {
        return [
            'references' => $article->references->count(),
            'tags' => $article->tags->pluck('id')->sort()->values()->all(),
            'infobox' => $article->infobox,
            'cover' => $article->cover_image_url,
        ];
    }
}
