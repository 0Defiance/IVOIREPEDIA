<?php

namespace App\Services;

use App\Exceptions\EmailVerificationException;
use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use App\Support\VerificationTokens;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Vérification de l'adresse électronique — critère de sortie du Sprint 1.
 *
 * Même table que la réinitialisation (`verification_tokens`, CONTEXT §8.2) :
 * seule l'empreinte SHA-256 du jeton y est conservée, jamais le jeton en clair.
 * Un lien vaut 24 heures et ne sert qu'une fois ; deux demandes à moins d'une
 * minute d'intervalle n'envoient qu'un courriel, pour qu'un bouton pressé
 * deux fois n'inonde pas la boîte du lecteur.
 */
final class EmailVerificationService
{
    public const TTL_MINUTES = 1440;

    /** Délai minimal entre deux envois pour le même compte. */
    public const COOLDOWN_SECONDS = 60;

    public const TYPE = 'EMAIL_VERIFY';

    /**
     * Émet un lien et l'envoie.
     *
     * Renvoie faux quand rien n'est parti : adresse déjà vérifiée, ou demande
     * trop rapprochée de la précédente.
     */
    public function send(User $user): bool
    {
        if ($user->email_verified_at !== null) {
            return false;
        }

        $last = DB::table('verification_tokens')
            ->where('user_id', $user->getKey())
            ->where('type', self::TYPE)
            ->latest('created_at')
            ->first();

        if ($last !== null && Carbon::parse($last->created_at)->gt(now()->subSeconds(self::COOLDOWN_SECONDS))) {
            return false;
        }

        // La table ne garde pas les lignes mortes : les jetons utilisés ou
        // périmés partent ici, puisque la tâche planifiée du compte n'existe pas
        // encore.
        VerificationTokens::purge();

        $plain = Str::random(48);

        DB::table('verification_tokens')->insert([
            'id' => (string) Str::uuid(),
            'user_id' => $user->getKey(),
            'type' => self::TYPE,
            'token_hash' => hash('sha256', $plain),
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
            'used_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user->notify(new VerifyEmailNotification($plain));

        return true;
    }

    /**
     * Consomme le lien et marque l'adresse vérifiée.
     *
     * @throws EmailVerificationException
     */
    public function verify(string $token): User
    {
        $row = DB::table('verification_tokens')
            ->where('type', self::TYPE)
            ->where('token_hash', hash('sha256', trim($token)))
            ->whereNull('used_at')
            ->first();

        if ($row === null || Carbon::parse($row->expires_at)->isPast()) {
            throw new EmailVerificationException;
        }

        $user = User::query()->find($row->user_id);

        if (! $user instanceof User) {
            throw new EmailVerificationException;
        }

        DB::transaction(function () use ($user, $row): void {
            $user->forceFill(['email_verified_at' => now()])->save();

            DB::table('verification_tokens')->where('id', $row->id)->update([
                'used_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return $user;
    }
}
