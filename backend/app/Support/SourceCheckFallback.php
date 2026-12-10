<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Déclenchement de secours du contrôle des adresses.
 *
 * `articles:check-sources` est planifié chaque lundi (`routes/console.php`),
 * mais le compte d'hébergement refuse `crontab` et la tâche du panneau n'est
 * pas créée : la planification ne part pas seule. Comme `tokens:purge`, qui
 * purge aussi à chaque envoi de lien, le contrôle se rattrape au passage — ici
 * quand un auteur ouvre l'écran des sources après sept jours.
 *
 * Le contrôle sort sur le réseau pendant plusieurs minutes : il démarre donc
 * **après** la réponse, et la page affichée garde l'ancien rapport. Le
 * démarrage est noté ; une tentative qui échoue (délai du serveur, réseau) ne
 * se répète pas avant `COOLDOWN_HOURS`, pour ne pas relancer un long contrôle
 * à chaque visite de la page.
 */
final class SourceCheckFallback
{
    public const ATTEMPT_PATH = 'source-checks/last-attempt.json';

    public const COOLDOWN_HOURS = 6;

    /** Le contrôle doit-il partir à la prochaine occasion ? */
    public function due(): bool
    {
        return SourceCheckReport::isStale() && ! $this->attemptedRecently();
    }

    /**
     * Lance le contrôle et écrit son rapport.
     *
     * Relit l'état juste avant : la commande a pu passer entre le rendu de la
     * page et la fin de la réponse.
     */
    public function run(): void
    {
        if (! $this->due()) {
            return;
        }

        $this->markAttempt();

        Artisan::call('articles:check-sources');
    }

    public function attemptedRecently(): bool
    {
        return $this->lastAttempt()?->gt(now()->subHours(self::COOLDOWN_HOURS)) ?? false;
    }

    public function lastAttempt(): ?Carbon
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::ATTEMPT_PATH)) {
            return null;
        }

        $raw = json_decode((string) $disk->get(self::ATTEMPT_PATH), true);

        if (! is_array($raw) || ! isset($raw['attempted_at'])) {
            return null;
        }

        try {
            return Carbon::parse((string) $raw['attempted_at']);
        } catch (Throwable) {
            return null;
        }
    }

    public function markAttempt(): void
    {
        Storage::disk('local')->put(
            self::ATTEMPT_PATH,
            (string) json_encode(['attempted_at' => now()->toIso8601String()]),
        );
    }
}
