<?php

namespace App\Notifications;

use App\Enums\UserRole;
use App\Models\AccountAction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Courriel à la personne dont le compte vient de changer.
 *
 * Le panneau garde la trace de l'action (qui, quand, pourquoi) ; ce message dit
 * à la personne ce qui lui arrive, pour qu'une suspension, une réactivation ou
 * un nouveau rôle ne la surprenne pas. Aucun secret ne circule : ni mot de
 * passe, ni jeton.
 */
class AccountChangeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly AccountAction $action,
        public readonly ?UserRole $newRole = null,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->greeting('Bonjour,');

        return match ($this->action->type) {
            AccountAction::SUSPENDED => $mail
                ->subject('Votre compte est suspendu — Ivoirepedia')
                ->line('La rédaction a suspendu votre compte Ivoirepedia : vous ne pouvez plus vous connecter pendant la suspension.')
                ->line('Les applications encore ouvertes sur ce compte sont déconnectées.')
                ->line('Si vous pensez qu’il s’agit d’une erreur, écrivez à la rédaction : elle peut réactiver le compte.'),
            AccountAction::REINSTATED => $mail
                ->subject('Votre compte est réactivé — Ivoirepedia')
                ->line('La rédaction a réactivé votre compte Ivoirepedia : vous pouvez vous connecter de nouveau.')
                ->line('Vos contributions restent en place.'),
            AccountAction::ROLE_CHANGED => $mail
                ->subject('Votre rôle a changé — Ivoirepedia')
                ->line('Votre rôle sur Ivoirepedia est désormais : '.($this->newRole?->label() ?? 'modifié').'.')
                ->line('Ce changement vient de la rédaction. Connectez-vous pour voir vos nouveaux droits.'),
            default => $mail
                ->subject('Votre compte a changé — Ivoirepedia')
                ->line('La rédaction a modifié votre compte Ivoirepedia.'),
        };
    }
}
