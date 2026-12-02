<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\ArticleBodyRepair;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Répare les corps d'article fusionnés par l'ancien formulaire du panneau.
 *
 * Les blocs d'origine vivent dans les seeders. La commande les rejoue dans
 * une transaction qu'elle annule aussitôt : elle ne garde que le `content`
 * attendu par slug, compare le texte de chaque fiche publiée à un seul bloc,
 * puis ne recopie que `content` — références, étiquettes, infobox et
 * couverture restent intacts (séance 165).
 */
class RepairArticleBodies extends Command
{
    protected $signature = 'articles:repair-body {--dry : Simuler sans écrire}';

    protected $description = 'Restaure les blocs du corps des articles fusionnés, depuis les seeders';

    /** @var list<string> */
    private const SEEDERS = [
        'Database\\Seeders\\PublicContentSeeder',
        'Database\\Seeders\\CityArticleSeeder',
        'Database\\Seeders\\PersonalitiesSeeder',
    ];

    public function handle(ArticleBodyRepair $repair): int
    {
        $dry = (bool) $this->option('dry');

        $targets = Article::query()
            ->where('status', 'PUBLISHED')
            ->whereNull('deleted_at')
            ->with(['references', 'tags', 'versions'])
            ->get()
            ->filter(fn (Article $article): bool => count($article->content['ops'] ?? []) <= 1);

        if ($targets->isEmpty()) {
            $this->info('Aucun article publié à un seul bloc.');

            return self::SUCCESS;
        }

        $expected = $this->expectedContent($targets->pluck('slug')->all());
        $this->info(count($targets).' fiches à un bloc, '.count($expected).' contenus de référence récupérés.');

        $counts = [];
        $restored = [];
        $divergent = [];

        foreach ($targets as $article) {
            $before = $this->fingerprint($article);
            $status = $repair->repair($article, $expected[$article->slug] ?? [], $dry);
            $counts[$status] = ($counts[$status] ?? 0) + 1;

            if ($status === ArticleBodyRepair::RESTORED || $status === ArticleBodyRepair::PLANNED) {
                $restored[] = $article->slug;
            }

            if ($status === ArticleBodyRepair::DIVERGENT) {
                $divergent[] = $article->slug;
            }

            if ($status === ArticleBodyRepair::RESTORED) {
                $after = $this->fingerprint($article->refresh()->load(['references', 'tags']));

                if ($before !== $after) {
                    $this->error('Invariants modifiés pour '.$article->slug.' : '.json_encode(['avant' => $before, 'après' => $after]));
                }
            }
        }

        foreach ($counts as $status => $count) {
            $this->line(sprintf('  %-16s %d', $status, $count));
        }

        $this->line(($dry ? 'Simulation : ' : 'Restauration : ').count($restored).' fiches concernées.');
        $this->line('Slugs restaurés : '.implode(', ', $restored));

        if ($divergent !== []) {
            $this->warn('Texte divergent, laissés en l’état (revue manuelle) : '.implode(', ', $divergent));
        }

        return self::SUCCESS;
    }

    /**
     * Rejoue les seeders dans une transaction annulée, puis renvoie le contenu
     * attendu par slug. Rien de ce que les seeders écrivent ne reste en base.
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
