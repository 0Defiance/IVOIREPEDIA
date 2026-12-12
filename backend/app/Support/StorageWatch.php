<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Deux chiffres de santé : l'espace libre du disque et la taille de la base.
 *
 * Un disque plein arrête d'abord les dumps, puis les sessions et les
 * journaux — le site répond encore quand la panne commence. Lire ces deux
 * valeurs ne coûte qu'un `stat` et, sur MySQL, une requête dans
 * `information_schema` : assez peu pour une page du panneau.
 *
 * Un seuil à 0 désactive le jugement correspondant, dans les tests comme en
 * production.
 */
final class StorageWatch
{
    /** Taille mesurée une fois par instance : une requête `information_schema`. */
    private ?int $databaseSize = null;

    private bool $databaseMeasured = false;

    public function __construct(
        private readonly string $path,
        private readonly int $diskFloor = 0,
        private readonly int $databaseMax = 0,
    ) {}

    public static function fromConfig(): self
    {
        return new self(
            path: storage_path(),
            diskFloor: max(0, (int) config('monitoring.storage.disk_floor', 0)),
            databaseMax: max(0, (int) config('monitoring.storage.database_max', 0)),
        );
    }

    /** Octets libres sous le dossier surveillé, ou null si illisible. */
    public function free(): ?int
    {
        $free = @disk_free_space($this->path);

        return $free === false ? null : (int) $free;
    }

    public function total(): ?int
    {
        $total = @disk_total_space($this->path);

        return $total === false ? null : (int) $total;
    }

    /**
     * Taille de la base en octets : le fichier pour SQLite, la somme des
     * tables pour MySQL et MariaDB. Null quand la valeur n'existe pas encore
     * (base SQLite en mémoire, par exemple).
     */
    public function databaseSize(): ?int
    {
        if ($this->databaseMeasured) {
            return $this->databaseSize;
        }

        $this->databaseMeasured = true;

        return $this->databaseSize = $this->measureDatabase();
    }

    /** Mesure réelle : le fichier pour SQLite, `information_schema` ailleurs. */
    private function measureDatabase(): ?int
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'sqlite') {
            $file = (string) $connection->getDatabaseName();

            return is_file($file) ? (int) filesize($file) : null;
        }

        $row = $connection->selectOne(
            'SELECT SUM(data_length + index_length) AS size FROM information_schema.tables WHERE table_schema = ?',
            [$connection->getDatabaseName()],
        );

        if ($row === null || $row->size === null) {
            return null;
        }

        return (int) $row->size;
    }

    public function diskLow(): bool
    {
        $free = $this->free();

        return $free !== null && $this->diskFloor > 0 && $free < $this->diskFloor;
    }

    public function databaseLarge(): bool
    {
        return $this->databaseOver();
    }

    /**
     * Juge une taille déjà connue : la surveillance garde la dernière mesure
     * une heure (`MonitoringAlerts::databaseBytes()`), et la mesure coûte une
     * requête `information_schema` — 255 ms sur MySQL en développement.
     */
    public function databaseOver(?int $bytes = null): bool
    {
        $size = $bytes ?? $this->databaseSize();

        return $size !== null && $this->databaseMax > 0 && $size >= $this->databaseMax;
    }

    public function diskFloor(): int
    {
        return $this->diskFloor;
    }

    public function databaseMax(): int
    {
        return $this->databaseMax;
    }

    /** « 1536 » → « 1,5 Ko » ; null → « — ». */
    public static function human(?int $bytes): string
    {
        if ($bytes === null) {
            return '—';
        }

        $units = ['o', 'Ko', 'Mo', 'Go', 'To'];
        $value = (float) $bytes;
        $unit = 0;

        while ($value >= 1024 && $unit < count($units) - 1) {
            $value /= 1024;
            $unit++;
        }

        $text = $unit === 0
            ? number_format($value, 0, ',', ' ')
            : rtrim(rtrim(number_format($value, 1, ',', ' '), '0'), ',');

        return $text.' '.$units[$unit];
    }
}
