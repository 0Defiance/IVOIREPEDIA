<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Ligne du journal des comptes — append-only.
 *
 * Même règle qu'`EditorialAction` : on n'écrit que des lignes, jamais
 * d'UPDATE ni de DELETE. Chaque action d'administration sur un compte y
 * laisse son auteur et son motif.
 *
 * @property string $id
 * @property string $target_user_id
 * @property string $actor_id
 * @property string $type
 * @property string|null $comment
 * @property Carbon|null $created_at
 * @property-read User $target
 * @property-read User $actor
 */
#[Fillable(['target_user_id', 'actor_id', 'type', 'comment'])]
class AccountAction extends Model
{
    use HasUuids;

    /** Lien de secours envoyé vers une nouvelle adresse par un administrateur. */
    public const EMAIL_RECOVERY = 'EMAIL_RECOVERY';

    /** Rôle du compte changé depuis le panneau. */
    public const ROLE_CHANGED = 'ROLE_CHANGED';

    /** Compte suspendu : ses jetons porteurs sont révoqués en même temps. */
    public const SUSPENDED = 'SUSPENDED';

    /** Compte réactivé : il peut se reconnecter. */
    public const REINSTATED = 'REINSTATED';

    /** Une action historique est immuable : pas d'updated_at. */
    public const UPDATED_AT = null;

    /**
     * Libellé affiché dans la liste des comptes.
     *
     * Un type inconnu garde une phrase neutre plutôt qu'une chaîne vide : une
     * ligne ancienne reste lisible même si le panneau change de vocabulaire.
     */
    public function label(): string
    {
        return match ($this->type) {
            self::EMAIL_RECOVERY => 'Lien de secours envoyé',
            self::ROLE_CHANGED => 'Rôle changé',
            self::SUSPENDED => 'Compte suspendu',
            self::REINSTATED => 'Compte réactivé',
            default => 'Action sur le compte',
        };
    }

    /** Compte visé par l'action. */
    public function target(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    /** Administrateur qui a agi. */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
