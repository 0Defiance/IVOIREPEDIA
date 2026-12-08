<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Courriel de changement d'adresse, envoyé à la **nouvelle** adresse.
 *
 * Le lien mène à l'application Flutter (`/changer-email?token=…`), qui
 * consomme le jeton par `POST /api/v1/auth/email/change/confirm`. Rien ne
 * change tant que ce lien n'a pas été cliqué.
 */
class ConfirmEmailChangeNotification extends Notification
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
            .'/changer-email?token='.urlencode($this->token);

        return (new MailMessage)
            ->subject('Confirmer votre nouvelle adresse — Ivoirepedia')
            ->greeting('Bonjour,')
            ->line('Cette adresse a été demandée pour un compte Ivoirepedia. Cliquez pour la confirmer : jusque-là, l’adresse actuelle du compte reste en usage.')
            ->action('Confirmer ma nouvelle adresse', $url)
            ->line('Ce lien est valable 24 heures et ne sert qu’une fois.')
            ->line('Si vous n’êtes pas à l’origine de cette demande, ignorez ce message : votre adresse actuelle ne change pas.');
    }
}
