<?php

namespace App\Console\Commands;

use App\Support\VerificationTokens;
use Illuminate\Console\Command;

/**
 * Vide `verification_tokens` des lignes que plus aucun lien ne peut utiliser.
 *
 * Planifié chaque nuit (`routes/console.php`) ; `--dry-run` compte sans
 * supprimer, pour lire l'état du serveur avant d'agir.
 */
class PurgeVerificationTokens extends Command
{
    protected $signature = 'tokens:purge
                            {--dry-run : compter les lignes sans les supprimer}';

    protected $description = 'Supprime les jetons de vérification déjà utilisés ou périmés';

    public function handle(): int
    {
        $count = VerificationTokens::stale()->count();

        if ($this->option('dry-run')) {
            $this->info("{$count} jeton(s) utilisé(s) ou périmé(s) seraient supprimés.");

            return self::SUCCESS;
        }

        VerificationTokens::purge();

        $this->info("{$count} jeton(s) utilisé(s) ou périmé(s) supprimé(s).");

        return self::SUCCESS;
    }
}
