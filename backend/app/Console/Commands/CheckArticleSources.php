<?php

namespace App\Console\Commands;

use App\Models\ArticleReference;
use App\Support\SourceChecker;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Teste les adresses des références des articles publiés et enregistre le
 * résultat daté.
 *
 * Jusqu'à la séance 233, ce contrôle se faisait à la main, en plusieurs
 * séances. La commande le rend répétable : une adresse par référence unique,
 * deux passes (voir `SourceChecker`), puis un rapport écrit dans
 * `storage/app/source-checks/last-check.json`. Sa date est celle du dernier
 * contrôle, et `--show` la relit sans rien tester.
 */
class CheckArticleSources extends Command
{
    public const REPORT = 'source-checks/last-check.json';

    protected $signature = 'articles:check-sources
                            {--concurrency=8 : nombre d\'adresses appelées en même temps}
                            {--pause=2 : secondes d\'attente avant de reprendre une adresse qui a répondu 429}
                            {--show : afficher le dernier contrôle enregistré, sans rien tester}';

    protected $description = 'Teste les adresses des références publiées et enregistre la date du dernier contrôle';

    public function __construct(private readonly SourceChecker $checker)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        if ((bool) $this->option('show')) {
            return $this->show();
        }

        $references = ArticleReference::query()
            ->whereHas('article', fn ($query) => $query->published())
            ->whereNotNull('url')
            ->with('article:id,slug')
            ->get();

        $urls = $references->pluck('url')
            ->filter(fn (?string $url): bool => $url !== null && $url !== '')
            ->unique()
            ->values()
            ->all();

        if ($urls === []) {
            $this->warn('Aucune référence avec adresse dans les articles publiés.');

            return self::SUCCESS;
        }

        $this->line(sprintf(
            'Test de %d adresse(s) sur %d référence(s), %d en même temps…',
            count($urls),
            $references->count(),
            (int) $this->option('concurrency'),
        ));

        $results = $this->checker->check(
            $urls,
            (int) $this->option('concurrency'),
            (int) $this->option('pause'),
        );

        $verdicts = ['ok' => 0, 'blocked' => 0, 'unavailable' => 0, 'unreachable' => 0];
        $problems = [];

        foreach ($results as $url => $result) {
            $verdict = $this->verdict($result['status']);
            $verdicts[$verdict]++;

            if ($verdict === 'ok') {
                continue;
            }

            $using = $references->where('url', $url);
            $slugs = $using->map(fn (ArticleReference $reference): ?string => $reference->article?->slug)
                ->filter()
                ->unique()
                ->values()
                ->all();

            $problems[] = [
                'url' => $url,
                'verdict' => $verdict,
                'status' => $result['status'],
                'error' => $result['error'],
                'references' => $using->count(),
                'articles' => $slugs,
            ];
        }

        usort($problems, fn (array $a, array $b): int => [$a['verdict'], $a['url']] <=> [$b['verdict'], $b['url']]);

        $report = [
            'checked_at' => now()->toIso8601String(),
            'checked_on' => now()->toDateString(),
            'articles' => $references->pluck('article_id')->unique()->count(),
            'references' => $references->count(),
            'urls' => count($urls),
            'results' => $verdicts,
            'problems' => $problems,
        ];

        Storage::disk('local')->put(self::REPORT, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        foreach ($problems as $problem) {
            $this->line(sprintf(
                '  %s %s %s — %s (%s)',
                $problem['verdict'] === 'blocked' ? '·' : '✗',
                $problem['verdict'],
                $problem['status'] === null ? $problem['error'] ?? 'sans réponse' : (string) $problem['status'],
                $problem['url'],
                implode(', ', $problem['articles']),
            ));
        }

        $this->newLine();
        $this->info(sprintf(
            '%d adresse(s) testée(s) sur %d référence(s) et %d article(s) : %d joignable(s), %d refusée(s) aux robots, %d indisponible(s), %d sans réponse.',
            count($urls),
            $report['references'],
            $report['articles'],
            $verdicts['ok'],
            $verdicts['blocked'],
            $verdicts['unavailable'],
            $verdicts['unreachable'],
        ));

        $this->line(sprintf(
            'Contrôle enregistré : %s (%s)',
            Storage::disk('local')->path(self::REPORT),
            now()->isoFormat('D MMMM YYYY à HH:mm'),
        ));

        return self::SUCCESS;
    }

    /** Relit le dernier contrôle sans sortir sur le réseau. */
    private function show(): int
    {
        if (! Storage::disk('local')->exists(self::REPORT)) {
            $this->warn('Aucun contrôle enregistré. Lancez `php artisan articles:check-sources`.');

            return self::SUCCESS;
        }

        /** @var array<string, mixed> $report */
        $report = json_decode((string) Storage::disk('local')->get(self::REPORT), true);
        /** @var array<string, int> $results */
        $results = (array) ($report['results'] ?? []);
        /** @var array<int, array<string, mixed>> $problems */
        $problems = (array) ($report['problems'] ?? []);

        $this->info(sprintf(
            'Dernier contrôle : %s — %s adresse(s) : %d joignable(s), %d refusée(s) aux robots, %d indisponible(s), %d sans réponse.',
            (string) ($report['checked_at'] ?? '?'),
            (string) ($report['urls'] ?? count($results)),
            (int) ($results['ok'] ?? 0),
            (int) ($results['blocked'] ?? 0),
            (int) ($results['unavailable'] ?? 0),
            (int) ($results['unreachable'] ?? 0),
        ));

        foreach ($problems as $problem) {
            $this->line(sprintf(
                '  · %s %s — %s',
                (string) ($problem['verdict'] ?? '?'),
                (string) ($problem['status'] ?? 'sans réponse'),
                (string) ($problem['url'] ?? '?'),
            ));
        }

        return self::SUCCESS;
    }

    /**
     * 200–299 : joignable. 403 et 429 : le site refuse les robots, la page
     * peut exister (on l'ouvre à la main pour le savoir). Autre 4xx : adresse
     * morte. 5xx ou pas de réponse : incertain, à revoir.
     */
    private function verdict(?int $status): string
    {
        return match (true) {
            $status === null => 'unreachable',
            $status >= 200 && $status < 300 => 'ok',
            $status === 403, $status === 429 => 'blocked',
            $status >= 400 && $status < 500 => 'unavailable',
            default => 'unreachable',
        };
    }
}
