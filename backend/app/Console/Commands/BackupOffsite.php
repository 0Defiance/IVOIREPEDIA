<?php

namespace App\Console\Commands;

use App\Support\OffsiteBackups;
use Illuminate\Console\Command;

/**
 * Envoie les sauvegardes sur un disque objet, hors de l'hébergeur.
 *
 * `backup:run` l'appelle à la fin de chaque sauvegarde réussie : une copie
 * hors-site n'a de valeur que si personne ne doit y penser. La commande reste
 * utilisable seule pour rattraper un envoi en retard.
 */
class BackupOffsite extends Command
{
    protected $signature = 'backup:offsite
                            {--dry-run : lister ce qui serait envoyé, sans rien envoyer}
                            {--check : vérifier sur le disque distant chaque archive locale (présence et taille)}';

    protected $description = 'Copie les sauvegardes hors du serveur (disque objet S3) et applique la rétention distante';

    public function handle(): int
    {
        $offsite = OffsiteBackups::fromConfig();

        if ($offsite === null) {
            $this->error('Aucun disque hors-site configuré : renseigner BACKUP_OFFSITE_DISK (docs/DEPLOIEMENT.md §8.5).');

            return self::FAILURE;
        }

        if ($this->option('check')) {
            return $this->verify($offsite);
        }

        if ($this->option('dry-run')) {
            foreach ($offsite->pending() as $path) {
                $this->line('offsite='.$offsite->keyFor($path));
            }

            return self::SUCCESS;
        }

        $result = $offsite->sync();

        foreach ($result['uploaded'] as $key) {
            $this->line("offsite={$key}");
        }

        foreach ($result['pruned'] as $key) {
            $this->line("pruned={$key}");
        }

        $this->info(count($result['uploaded']).' archive(s) envoyée(s), '.count($result['pruned']).' purgée(s).');

        return self::SUCCESS;
    }

    /**
     * Interroge le disque distant, archive locale par archive locale : c'est
     * la seule preuve qui ne passe pas par le rapport de l'envoi lui-même.
     * Code de sortie 1 dès qu'une copie manque ou diffère de taille.
     */
    private function verify(OffsiteBackups $offsite): int
    {
        $files = $offsite->localFiles();
        $directory = (string) config('backup.directory');

        if ($files === []) {
            $this->error("Aucune archive locale dans {$directory} : rien à comparer.");

            return self::FAILURE;
        }

        $missing = 0;
        $mismatched = 0;

        foreach ($files as $path) {
            $key = $offsite->keyFor($path);
            $local = (int) @filesize($path);
            $remote = $offsite->remoteSize($key);

            if ($remote === null) {
                $this->warn('absent='.$key);
                $missing++;

                continue;
            }

            if ($remote !== $local) {
                $this->warn('taille='.$key.' local='.$local.' distant='.$remote);
                $mismatched++;

                continue;
            }

            $this->line('remote='.$key.' '.$local.' o');
        }

        $confirmed = count($files) - $missing - $mismatched;

        if ($missing > 0 || $mismatched > 0) {
            $this->error("{$confirmed} archive(s) confirmée(s) hors-site, {$missing} absente(s), {$mismatched} de taille différente.");

            return self::FAILURE;
        }

        $copiedAt = OffsiteBackups::copiedAt($directory);
        $this->info("{$confirmed} archive(s) confirmée(s) hors-site"
            .($copiedAt === null ? '.' : ', dernière copie datée du '.gmdate('Y-m-d H:i:s', $copiedAt).' UTC.'));

        return self::SUCCESS;
    }
}
