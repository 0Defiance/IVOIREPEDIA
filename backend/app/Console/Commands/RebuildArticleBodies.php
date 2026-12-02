<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\ArticleBodyRebuild;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Reconstruit le corps des fiches encore fusionnées dont le texte publié a
 * été réécrit depuis les seeders (séance 166).
 *
 * Les seeders sont rejoués dans une transaction aussitôt annulée pour donner
 * les titres et les débuts de paragraphes de référence. La commande recoupe
 * ces repères avec le texte publié ; si aucun titre ne s'y retrouve (parcs,
 * BRVM), elle repère les titres dans le texte. Elle n'ajoute que des
 * coupures, vérifie que le texte est identique, et n'écrit que `content` —
 * références, étiquettes, infobox et couverture sont contrôlées.
 */
class RebuildArticleBodies extends Command
{
    protected $signature = 'articles:rebuild-body {--dry : Simuler sans écrire}';

    protected $description = 'Reconstruit les blocs des articles fusionnés à partir de leur texte publié';

    /** @var list<string> */
    private const SEEDERS = [
        'Database\\Seeders\\PublicContentSeeder',
        'Database\\Seeders\\CityArticleSeeder',
        'Database\\Seeders\\PersonalitiesSeeder',
    ];

    public function handle(ArticleBodyRebuild $rebuild): int
    {
        $dry = (bool) $this->option('dry');

        $targets = Article::query()
            ->where('status', 'PUBLISHED')
            ->whereNull('deleted_at')
            ->with(['references', 'tags'])
            ->get()
            ->filter(fn (Article $article): bool => count($article->content['ops'] ?? []) <= 1);

        if ($targets->isEmpty()) {
            $this->info('Aucun article publié à un seul bloc.');

            return self::SUCCESS;
        }

        $reference = $this->expectedContent($targets->pluck('slug')->all());
        $this->info(count($targets).' fiches à un bloc, '.count($reference).' références de structure récupérées.');

        $counts = [];
        $rebuilt = [];

        foreach ($targets as $article) {
            $before = $this->fingerprint($article);
            $outcome = $rebuild->rebuild($article, $reference[$article->slug] ?? [], $dry);
            $counts[$outcome['status']] = ($counts[$outcome['status']] ?? 0) + 1;

            $this->line(sprintf(
                '  %-26s %-14s %2d blocs, %d titres (%s)',
                $article->slug,
                $outcome['status'],
                $outcome['blocks'],
                $outcome['headings'],
                $outcome['mode'],
            ));

            if ($outcome['status'] === ArticleBodyRebuild::REBUILT || $outcome['status'] === ArticleBodyRebuild::PLANNED) {
                $rebuilt[] = $article->slug;
            }

            if ($outcome['status'] === ArticleBodyRebuild::REBUILT) {
                $after = $this->fingerprint($article->refresh()->load(['references', 'tags']));

                if ($before !== $after) {
                    $this->error('Invariants modifiés pour '.$article->slug.' : '.json_encode(['avant' => $before, 'après' => $after]));
                }
            }
        }

        $this->newLine();

        foreach ($counts as $status => $count) {
            $this->line(sprintf('  %-20s %d', $status, $count));
        }

        $this->line(($dry ? 'Simulation : ' : 'Reconstruction : ').count($rebuilt).' fiches concernées.');
        $this->line('Slugs : '.implode(', ', $rebuilt));

        return self::SUCCESS;
    }

    /**
     * Rejoue les seeders dans une transaction annulée, puis renvoie le contenu
     * de référence par slug. Rien de ce que les seeders écrivent ne reste.
     *
     * @param  list<string>  $slugs
     * @return array<string, array{ops?: list<array<string, mixed>>}>
     */
    private function expectedContent(array $slugs): array
    {
        $captured = [];

        DB::beginTransaction();

        try {
            foreach (self::SEEDERS as $seeder) {
                $this->callSilent('db:seed', ['--class' => $seeder, '--force' => true]);
            }

            foreach (Article::query()->whereIn('slug', $slugs)->get() as $seeded) {
                $captured[$seeded->slug] = $seeded->content;
            }
        } finally {
            DB::rollBack();
        }

        return $captured;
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
