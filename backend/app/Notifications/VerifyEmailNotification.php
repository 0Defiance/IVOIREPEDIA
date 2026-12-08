<?php

namespace App\Notifications;

use App\Services\EmailVerificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Courriel de vérification d'adresse.
 *
 * Le lien mène à l'application Flutter, qui consomme le jeton par
 * `POST /api/v1/auth/email/verify`. Aucun autre secret ne circule.
 */
class VerifyEmailNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $token) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = rtrim((string) config('ivoirepedia.site_url'), '/')
            .'/verifier-email?token='.urlencode($this->token);

        return (new MailMessage)
            ->subject('Confirmer votre adresse — Ivoirepedia')
            ->greeting('Bonjour,')
            ->line('Vous venez d’ouvrir un compte sur Ivoirepedia. Confirmez votre adresse pour que nous puissions vous écrire : mot de passe oublié, messages de la rédaction.')
            ->action('Confirmer mon adresse', $url)
            ->line('Ce lien est valable '.intdiv(EmailVerificationService::TTL_MINUTES, 60).' heures et ne peut servir qu’une fois.')
            ->line('Si vous n’êtes pas à l’origine de cette inscription, ignorez ce message : aucun compte n’est activé sans votre confirmation.');
    }
}
