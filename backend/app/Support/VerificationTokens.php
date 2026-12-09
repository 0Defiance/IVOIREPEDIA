<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Jetons de vérification devenus inutiles.
 *
 * `verification_tokens` ne servait qu'à écrire : chaque lien envoyé — inscription,
 * réinitialisation, changement d'adresse — y laissait une ligne, utilisée ou non,
 * pour toujours. Une ligne **utilisée** ne sert plus à rien (le jeton est brûlé),
 * et une ligne **périmée** non plus (le clic est refusé). Elles partent ; les
 * liens encore vivants restent.
 *
 * La purge tourne chaque nuit (`tokens:purge`, `routes/console.php`) et au
 * passage à chaque nouvel envoi de lien : le compte d'hébergement refuse
 * `crontab` et la tâche du panneau n'est pas encore créée, donc une purge qui
 * n'attendrait que la planification ne tournerait jamais.
 */
final class VerificationTokens
{
    /** Lignes qu'aucun lien ne peut plus utiliser : déjà utilisées ou périmées. */
    public static function stale(): Builder
    {
        return DB::table('verification_tokens')->where(
            fn (Builder $query) => $query->whereNotNull('used_at')->orWhere('expires_at', '<', now()),
        );
    }

    /** Supprime ces lignes et renvoie leur nombre. */
    public static function purge(): int
    {
        return self::stale()->delete();
    }
}
