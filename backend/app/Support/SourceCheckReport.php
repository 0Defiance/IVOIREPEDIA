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
 *
 * Le rapport complet pèse des centaines de kilo-octets. La surveillance le lit
 * à chaque requête pour une seule question — « quelle est sa date ? » — donc
 * la date vit aussi dans un marqueur de quelques octets, réécrit par
 * `store()`. Qui a besoin de la date lit le marqueur ; seul l'écran des sources
 * décode le rapport.
 */
final class SourceCheckReport
{
    public const PATH = 'source-checks/last-check.json';

    /** Date du dernier rapport, seule : la lecture coûte un `stat`. */
    public const CHECKED_AT_PATH = 'source-checks/last-check.at';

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
     * Date du dernier rapport, ou null s'il n'y en a pas encore.
     *
     * Le marqueur est la voie normale. Un rapport écrit avant le marqueur est
     * lu une fois, puis le marqueur prend le relais : la migration ne demande
     * aucune commande.
     */
    public static function checkedAt(): ?string
    {
        $disk = Storage::disk('local');

        // Un rapport effacé emporte sa date : la surveillance dirait sinon
        // « récent » d'un rapport qui n'existe plus.
        if (! $disk->exists(self::PATH)) {
            $disk->delete(self::CHECKED_AT_PATH);

            return null;
        }

        if ($disk->exists(self::CHECKED_AT_PATH)) {
            $value = trim((string) $disk->get(self::CHECKED_AT_PATH));

            return $value !== '' ? $value : null;
        }

        $checkedAt = self::read()['checked_at'] ?? null;

        if ($checkedAt !== null) {
            $disk->put(self::CHECKED_AT_PATH, $checkedAt);
        }

        return $checkedAt;
    }

    /**
     * Vrai quand le rapport manque, quand sa date est illisible, ou quand il
     * a plus de `$days` jours. `Schedule::command('articles:check-sources')`
     * tourne chaque semaine : un rapport plus vieux dit que la planification
     * n'a pas eu lieu (pas de `crontab` sur le compte).
     */
    public static function isStale(int $days = self::STALE_DAYS): bool
    {
        $checkedAt = self::checkedAt();

        return $checkedAt === null || self::tooOld($checkedAt, $days);
    }

    /**
     * Date du rapport quand il est périmé, sinon null : la surveillance n'a
     * besoin que de ce cas-là.
     */
    public static function staleSince(int $days = self::STALE_DAYS): ?string
    {
        $checkedAt = self::checkedAt();

        return $checkedAt !== null && self::tooOld($checkedAt, $days) ? $checkedAt : null;
    }

    private static function tooOld(string $checkedAt, int $days): bool
    {
        try {
            return Carbon::parse($checkedAt)->lt(now()->subDays($days));
        } catch (Throwable) {
            return true;
        }
    }

    /** @param  array<string, mixed>  $report */
    public static function store(array $report): void
    {
        $disk = Storage::disk('local');

        $disk->put(
            self::PATH,
            (string) json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        );

        $checkedAt = $report['checked_at'] ?? null;

        if (is_string($checkedAt) && $checkedAt !== '') {
            $disk->put(self::CHECKED_AT_PATH, $checkedAt);
        } else {
            $disk->delete(self::CHECKED_AT_PATH);
        }
    }
}
