<?php

namespace App\Services;

use App\Exceptions\EmailChangeException;
use App\Models\User;
use App\Notifications\ConfirmEmailChangeNotification;
use App\Support\VerificationTokens;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

/**
 * Changement de l'adresse électronique d'un compte.
 *
 * Même table que la vérification et la réinitialisation (`verification_tokens`),
 * type `EMAIL_CHANGE` : seule l'empreinte SHA-256 du jeton est conservée, et la
 * ligne porte l'adresse visée. L'ancienne adresse reste celle du compte tant
 * que le lien envoyé à la nouvelle n'a pas été cliqué — une faute de frappe ne
 * peut donc pas fermer le compte.
 */
final class EmailChangeService
{
    public const TYPE = 'EMAIL_CHANGE';

    public const TTL_MINUTES = 1440;

    /** Délai minimal entre deux envois pour le même compte. */
    public const COOLDOWN_SECONDS = 60;

    /**
     * Vérifie la demande et envoie le lien à la nouvelle adresse.
     *
     * Renvoie faux quand rien n'est parti (demande trop rapprochée).
     *
     * Les liens encore en attente pour ce compte sont **révoqués**, comme pour
     * la voie administrateur : deux demandes voisines ne doivent pas coexister,
     * sinon un clic sur la plus ancienne ramène le compte sur l'adresse
     * abandonnée.
     *
     * @throws EmailChangeException
     */
    public function request(User $user, string $email, string $password): bool
    {
        if (! Hash::check($password, $user->password_hash)) {
            throw new EmailChangeException('Mot de passe incorrect : l’adresse n’a pas été changée.');
        }

        return $this->issue($user, $email) !== null;
    }

    /**
     * Envoie le même lien sur demande d'un administrateur, sans mot de passe.
     *
     * Sert au compte dont l'adresse est mal tapée et dont le mot de passe est
     * perdu : rien ne change avant le clic sur le lien, qui part vers la
     * nouvelle adresse. Renvoie l'adresse normalisée visée, ou null dans le
     * délai d'une minute entre deux envois.
     *
     * Les liens encore en attente pour ce compte sont **révoqués** (voir
     * `issue`) : sinon un ancien courriel, envoyé à une adresse que
     * l'administrateur vient de remplacer, resterait utilisable et ramènerait le
     * compte sur l'adresse abandonnée — peut-être celle de quelqu'un d'autre si
     * elle a été reprise entre-temps.
     *
     * @throws EmailChangeException
     */
    public function requestByAdmin(User $user, string $email): ?string
    {
        // Message propre au panneau : le « votre » de la demande personnelle
        // (route de l'application) ne s'adresse pas à l'administrateur.
        if (mb_strtolower(trim($email)) === mb_strtolower((string) $user->email)) {
            throw new EmailChangeException('C’est déjà l’adresse de ce compte.');
        }

        return $this->issue($user, $email);
    }

    /**
     * Contrôles communs puis écriture de la demande et envoi du lien.
     *
     * Un compte ne garde qu'une demande vivante : les liens non utilisés de ce
     * compte sont supprimés, car un clic sur un ancien lien ramènerait le compte
     * sur l'adresse que la demande suivante vient de remplacer.
     *
     * @throws EmailChangeException
     */
    private function issue(User $user, string $email): ?string
    {
        $email = mb_strtolower(trim($email));

        if ($email === mb_strtolower((string) $user->email)) {
            throw new EmailChangeException('C’est déjà l’adresse de votre compte.');
        }

        if (User::query()->whereRaw('lower(email) = ?', [$email])->exists()) {
            throw new EmailChangeException('Un compte utilise déjà cette adresse.');
        }

        $last = DB::table('verification_tokens')
            ->where('user_id', $user->getKey())
            ->where('type', self::TYPE)
            ->latest('created_at')
            ->first();

        if ($last !== null && Carbon::parse($last->created_at)->gt(now()->subSeconds(self::COOLDOWN_SECONDS))) {
            return null;
        }

        // Révocation après les contrôles et le délai : un refus (adresse prise)
        // ou un envoi trop rapproché ne doit pas brûler les liens existants.
        DB::table('verification_tokens')
            ->where('user_id', $user->getKey())
            ->where('type', self::TYPE)
            ->whereNull('used_at')
            ->delete();

        // Les jetons utilisés ou périmés partent au passage (voir
        // `VerificationTokens`).
        VerificationTokens::purge();

        $plain = Str::random(48);

        DB::table('verification_tokens')->insert([
            'id' => (string) Str::uuid(),
            'user_id' => $user->getKey(),
            'type' => self::TYPE,
            'email' => $email,
            'token_hash' => hash('sha256', $plain),
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
            'used_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Notification::route('mail', $email)->notify(new ConfirmEmailChangeNotification($plain));

        return $email;
    }

    /**
     * Échange l'adresse du compte contre celle du lien, et la marque confirmée.
     *
     * @throws EmailChangeException
     */
    public function confirm(string $token): User
    {
        $row = DB::table('verification_tokens')
            ->where('type', self::TYPE)
            ->where('token_hash', hash('sha256', trim($token)))
            ->whereNull('used_at')
            ->first();

        if ($row === null || $row->email === null || Carbon::parse($row->expires_at)->isPast()) {
            throw new EmailChangeException;
        }

        $user = User::query()->find($row->user_id);

        if (! $user instanceof User) {
            throw new EmailChangeException;
        }

        $email = (string) $row->email;

        // L'adresse a pu être prise entre la demande et le clic.
        if (User::query()->whereRaw('lower(email) = ?', [$email])->whereKeyNot($user->getKey())->exists()) {
            throw new EmailChangeException('Un compte utilise déjà cette adresse. Demandez un nouveau lien.');
        }

        DB::transaction(function () use ($user, $row, $email): void {
            $user->forceFill([
                'email' => $email,
                'email_verified_at' => now(),
            ])->save();

            DB::table('verification_tokens')->where('id', $row->id)->update([
                'used_at' => now(),
                'updated_at' => now(),
            ]);

            // Un lien plus ancien, demandé pour une autre adresse, ne doit pas
            // pouvoir ramener le compte en arrière après coup.
            DB::table('verification_tokens')
                ->where('user_id', $user->getKey())
                ->where('type', self::TYPE)
                ->whereNull('used_at')
                ->delete();
        });

        return $user;
    }
}
