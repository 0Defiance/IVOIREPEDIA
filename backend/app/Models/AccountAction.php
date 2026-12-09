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

    /** Une action historique est immuable : pas d'updated_at. */
    public const UPDATED_AT = null;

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
