<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Rapport du dernier contrôle des adresses (`articles:check-sources`).
 *
 * La commande l'écrit, le panneau le lit : une seule définition du chemin et
 * d'un format, pour que les deux ne puissent pas diverger. Un rapport absent
 * n'est pas une erreur — le contrôle n'a simplement pas encore tourné.
 */
final class SourceCheckReport
{
    public const PATH = 'source-checks/last-check.json';

    /** Au-delà, la planification hebdomadaire n'a pas tourné. */
    public const STALE_DAYS = 7;

    /**
     * @return array{checked_at: string|null, articles: int, references: int, urls: int, results: array<string, int>, problems: array<int, array<string, mixed>>}|null
     */
    public static function read(): ?array
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::PATH)) {
            return null;
        }

        $raw = json_decode((string) $disk->get(self::PATH), true);

        if (! is_array($raw)) {
            return null;
        }

        $results = [];

        foreach ((array) ($raw['results'] ?? []) as $verdict => $total) {
            $results[(string) $verdict] = (int) $total;
        }

        $problems = [];

        foreach ((array) ($raw['problems'] ?? []) as $problem) {
            if (is_array($problem)) {
                $problems[] = $problem;
            }
        }

        return [
            'checked_at' => isset($raw['checked_at']) ? (string) $raw['checked_at'] : null,
            'articles' => (int) ($raw['articles'] ?? 0),
            'references' => (int) ($raw['references'] ?? 0),
            'urls' => (int) ($raw['urls'] ?? 0),
            'results' => $results,
            'problems' => $problems,
        ];
    }

    /**
     * Vrai quand le rapport manque, quand sa date est illisible, ou quand il
     * a plus de `$days` jours. `Schedule::command('articles:check-sources')`
     * tourne chaque semaine : un rapport plus vieux dit que la planification
     * n'a pas eu lieu (pas de `crontab` sur le compte).
     */
    public static function isStale(int $days = self::STALE_DAYS): bool
    {
        $report = self::read();

        if ($report === null || $report['checked_at'] === null) {
            return true;
        }

        try {
            $checkedAt = Carbon::parse($report['checked_at']);
        } catch (Throwable) {
            return true;
        }

        return $checkedAt->lt(now()->subDays($days));
    }

    /** @param  array<string, mixed>  $report */
    public static function store(array $report): void
    {
        Storage::disk('local')->put(
            self::PATH,
            (string) json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        );
    }
}
