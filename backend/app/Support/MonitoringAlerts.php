<?php

namespace App\Support;

use App\Mail\MonitoringAlert;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Alertes de surveillance : ce qui se tait, et ce qui casse.
 *
 * Cinq sujets, un courriel chacun :
 * - la tâche planifiée : un repère qui existe mais qui ne bouge plus ;
 * - le contrôle des sources : un rapport plus vieux que `STALE_DAYS` ;
 * - les erreurs 500 : plus de `threshold` dans l'heure en cours ;
 * - le disque : moins d'octets libres que le plancher ;
 * - la base : une taille au-dessus du plafond.
 *
 * Les deux derniers se jugent à partir de `StorageWatch` : une lecture de
 * `stat` pour le disque, et pour la base une requête `information_schema` qui
 * coûte des centaines de millisecondes. Elle n'est donc mesurée **qu'une fois
 * par heure**, et le résultat dort dans `monitoring/database-size.json` :
 * chaque requête ne paie qu'une lecture de fichier. Le panneau affiche déjà
 * ces deux chiffres ; le courriel évite d'avoir à l'ouvrir pour s'en
 * apercevoir.
 *
 * Un repère **absent** n'alerte pas : c'est une installation à terminer, pas
 * un incident, et `/admin` le dit déjà. Seule une panne qui succède à un
 * fonctionnement normal fait partir un courriel.
 *
 * Le marqueur `monitoring/alerts.json` garde la date du dernier envoi par
 * sujet : une panne longue produit un courriel par jour, pas un par visite.
 */
final class MonitoringAlerts
{
    public const PATH = 'monitoring/alerts.json';

    /** Dernière taille mesurée de la base, pour ne pas interroger `information_schema` à chaque visite. */
    public const DATABASE_PATH = 'monitoring/database-size.json';

    /** Secondes pendant lesquelles la taille de la base reste valable (1 h). */
    public const DATABASE_TTL = 3600;

    public function __construct(
        private readonly ?string $to = null,
        private readonly int $cooldown = 86400,
        private readonly int $errorThreshold = 5,
        private readonly ?StorageWatch $storage = null,
    ) {}

    public static function fromConfig(): self
    {
        $to = config('monitoring.to');

        return new self(
            to: is_string($to) && $to !== '' ? $to : null,
            cooldown: max(3600, (int) config('monitoring.cooldown', 86400)),
            errorThreshold: max(0, (int) config('monitoring.errors.threshold', 5)),
            storage: StorageWatch::fromConfig(),
        );
    }

    /**
     * Journalise et envoie les alertes dues.
     *
     * @return array<int, string> clés des sujets alertés (`scheduler`, `sources`,
     *                            `errors`, `disk`, `database`)
     */
    public function run(?Carbon $now = null): array
    {
        $now ??= now();
        $raised = [];

        foreach ($this->silences($now) as $key => [$title, $lines]) {
            if ($this->alertedRecently($key, $now)) {
                continue;
            }

            Log::warning('Surveillance : '.$title.' '.$lines[0]);

            if ($this->to !== null) {
                Mail::to($this->to)->send(new MonitoringAlert($title, $lines));
            }

            $this->markAlerted($key, $now);
            $raised[] = $key;
        }

        return $raised;
    }

    /**
     * Les sujets qui doivent alerter maintenant.
     *
     * @return array<string, array{0: string, 1: array<int, string>}>
     */
    public function silences(?Carbon $now = null): array
    {
        $now ??= now();
        $silences = [];

        $lastRun = SchedulerHeartbeat::lastRun();

        if ($lastRun !== null && $lastRun->copy()->addMinutes(SchedulerHeartbeat::STALE_MINUTES)->lt($now)) {
            $silences['scheduler'] = [
                'La tâche planifiée du panneau ne passe plus',
                [
                    'Dernier passage : '.$lastRun->utc()->isoFormat('D MMMM YYYY à HH:mm').' UTC.',
                    'Seuil : '.SchedulerHeartbeat::STALE_MINUTES.' minutes.',
                    'Vérifier la tâche du panneau : docs/DEPLOIEMENT.md §3.',
                ],
            ];
        }

        // Le rapport complet pèse des centaines de kilo-octets : la date seule
        // suffit, et `staleSince()` la lit dans un marqueur de quelques octets.
        $checkedAt = SourceCheckReport::staleSince();

        if ($checkedAt !== null) {
            $silences['sources'] = [
                'Le contrôle des sources n’a pas tourné depuis une semaine',
                [
                    'Dernier rapport : '.$checkedAt.'.',
                    'Le contrôle tourne le lundi 5 h UTC, ou à la visite si le rapport est périmé.',
                    'Lancer à la main : php artisan articles:check-sources',
                ],
            ];
        }

        $errors = ErrorWatch::countThisHour($now);

        if ($this->errorThreshold > 0 && $errors >= $this->errorThreshold) {
            $silences['errors'] = [
                $errors.' erreurs 500 depuis le début de l’heure',
                [
                    'Seuil : '.$this->errorThreshold.' erreurs dans l’heure.',
                    'Lire les dernières lignes : storage/logs/laravel.log.',
                    'Le panneau montre le compteur tant que l’heure n’a pas changé.',
                ],
            ];
        }

        // Deux chiffres de santé : ils annoncent une panne avant qu'elle
        // n'arrive, et le site répond encore quand elle commence.
        $storage = $this->storage ?? StorageWatch::fromConfig();

        if ($storage->diskLow()) {
            $silences['disk'] = [
                'Le disque est presque plein',
                [
                    'Espace libre : '.StorageWatch::human($storage->free())
                        .' (plancher '.StorageWatch::human($storage->diskFloor()).').',
                    'Un disque plein arrête d’abord les sauvegardes, puis les sessions et les journaux.',
                    'Le panneau montre les deux chiffres : /admin#espace.',
                ],
            ];
        }

        $databaseBytes = $this->databaseBytes($storage, $now);

        if ($storage->databaseOver($databaseBytes)) {
            $silences['database'] = [
                'La base de données dépasse son plafond',
                [
                    'Taille : '.StorageWatch::human($databaseBytes)
                        .' (plafond '.StorageWatch::human($storage->databaseMax()).').',
                    'Une base qui grossit ainsi continue de répondre : c’est le moment d’élaguer.',
                    'Le panneau montre les deux chiffres : /admin#espace.',
                ],
            ];
        }

        return $silences;
    }

    /**
     * Taille de la base : la mesure est réutilisée pendant une heure.
     *
     * `information_schema` coûte 255 ms sur MySQL en développement. À chaque
     * requête, ce prix serait payé par chaque visite ; une fois par heure, il
     * tombe dans le callback de fin, après la réponse. Une mesure qui rend
     * `null` (base injoignable) est gardée elle aussi : sinon chaque visite
     * retenterait la requête qui échoue.
     */
    private function databaseBytes(StorageWatch $storage, Carbon $now): ?int
    {
        $disk = Storage::disk('local');

        // Une seule lecture : `exists()` puis `get()` coûtaient deux appels
        // système par requête pour le même fichier.
        try {
            $raw = (string) $disk->get(self::DATABASE_PATH);
        } catch (Throwable) {
            $raw = null;
        }

        $stored = $raw === null ? null : json_decode($raw, true);

        if (is_array($stored) && isset($stored['at']) && is_string($stored['at'])) {
            try {
                if (Carbon::parse($stored['at'])->addSeconds(self::DATABASE_TTL)->gt($now)) {
                    return is_int($stored['bytes'] ?? null) ? $stored['bytes'] : null;
                }
            } catch (Throwable) {
                // Marqueur illisible : on mesure, comme s'il n'existait pas.
            }
        }

        $bytes = $storage->databaseSize();

        $disk->put(self::DATABASE_PATH, (string) json_encode([
            'at' => $now->toIso8601String(),
            'bytes' => $bytes,
        ]));

        return $bytes;
    }

    private function alertedRecently(string $key, Carbon $now): bool
    {
        $sentAt = $this->marks()[$key] ?? null;

        if (! is_string($sentAt)) {
            return false;
        }

        try {
            return Carbon::parse($sentAt)->addSeconds($this->cooldown)->gt($now);
        } catch (Throwable) {
            return false;
        }
    }

    private function markAlerted(string $key, Carbon $now): void
    {
        $marks = $this->marks();
        $marks[$key] = $now->toIso8601String();

        Storage::disk('local')->put(self::PATH, (string) json_encode($marks));
    }

    /** @return array<string, string> */
    private function marks(): array
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::PATH)) {
            return [];
        }

        $raw = json_decode((string) $disk->get(self::PATH), true);

        return is_array($raw) ? array_filter($raw, 'is_string') : [];
    }
}
