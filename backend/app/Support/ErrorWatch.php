<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Compte les erreurs 500 de l'heure en cours.
 *
 * Une page cassée ne prévient personne : elle attend qu'un visiteur se
 * plaigne. Le middleware `WatchProduction` appelle `record()` sur chaque
 * réponse 5xx ; `MonitoringAlerts` lit le total et alerte au-delà du seuil.
 *
 * Le compteur retombe à zéro au changement d'heure UTC : il répond à « ce qui
 * casse maintenant », pas à « ce qui a cassé cette semaine ».
 */
final class ErrorWatch
{
    public const PATH = 'monitoring/errors.json';

    public static function record(int $status, ?Carbon $now = null): void
    {
        if ($status < 500) {
            return;
        }

        $now ??= now();
        $hour = self::hourOf($now);
        $stored = self::read();
        $count = ($stored['hour'] ?? null) === $hour ? (int) ($stored['count'] ?? 0) : 0;

        try {
            Storage::disk('local')->put(
                self::PATH,
                (string) json_encode(['hour' => $hour, 'count' => $count + 1]),
            );
        } catch (Throwable $exception) {
            // Un compteur perdu ne doit pas casser la réponse qui l'a produit.
            Log::warning('Surveillance : erreur 500 non comptée ('.$exception->getMessage().').');
        }
    }

    public static function countThisHour(?Carbon $now = null): int
    {
        $now ??= now();
        $stored = self::read();

        return ($stored['hour'] ?? null) === self::hourOf($now) ? (int) ($stored['count'] ?? 0) : 0;
    }

    private static function hourOf(Carbon $now): string
    {
        return $now->utc()->format('Y-m-d\TH');
    }

    /** @return array<string, mixed> */
    private static function read(): array
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::PATH)) {
            return [];
        }

        $raw = json_decode((string) $disk->get(self::PATH), true);

        return is_array($raw) ? $raw : [];
    }
}
