<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Repère laissé par le planificateur à chaque passage.
 *
 * `routes/console.php` planifie une fermeture à l'échelle de la minute :
 * `php artisan schedule:run`, appelé par la tâche du panneau Alwaysdata,
 * exécute les entrées dues et écrit ce repère. Sans la tâche du panneau, rien
 * n'appelle `schedule:run` et le fichier reste absent.
 *
 * Le panneau lit ce fichier (`/admin`) pour dire, sans SSH, si la
 * planification tourne. Le fichier dit seulement « le planificateur a tourné »,
 * pas « la sauvegarde a réussi » : c'est le rôle de `BackupWatch`.
 */
final class SchedulerHeartbeat
{
    public const PATH = 'schedule/last-run.json';

    public static function touch(): void
    {
        Storage::disk('local')->put(
            self::PATH,
            (string) json_encode(['ran_at' => now()->toIso8601String()]),
        );
    }

    public static function lastRun(): ?Carbon
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::PATH)) {
            return null;
        }

        $raw = json_decode((string) $disk->get(self::PATH), true);

        if (! is_array($raw) || ! isset($raw['ran_at'])) {
            return null;
        }

        try {
            return Carbon::parse((string) $raw['ran_at']);
        } catch (Throwable) {
            return null;
        }
    }
}
