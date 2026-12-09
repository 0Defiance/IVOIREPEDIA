<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountAction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Journal des actions de compte — lecture seule, table append-only.
 *
 * L'historique d'un compte est dans la liste des comptes ; cette page-ci
 * traverse tous les comptes : qui a suspendu, promu ou envoyé un lien de
 * secours, quand, et sur quel compte. Réservée aux ADMIN, comme les actions
 * qu'elle raconte.
 */
class AccountJournalController extends Controller
{
    public function __invoke(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $type = (string) $request->query('type', '');
        $type = in_array($type, AccountAction::TYPES, true) ? $type : '';
        $actorId = trim((string) $request->query('auteur', ''));
        $account = trim((string) $request->query('compte', ''));
        $from = $this->dateOrNull((string) $request->query('du', ''));
        $to = $this->dateOrNull((string) $request->query('au', ''));

        $actions = AccountAction::query()
            ->with(['actor', 'target'])
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($actorId !== '', fn ($query) => $query->where('actor_id', $actorId))
            ->when($from !== null, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to !== null, fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->when($account !== '', fn ($query) => $query->whereHas(
                'target',
                fn ($inner) => $inner->where('name', 'like', '%'.$account.'%')
                    ->orWhere('email', 'like', '%'.$account.'%'),
            ))
            // Même seconde : l'identifiant (UUID ordonné) départage, sinon
            // l'ordre d'affichage changerait d'une page à l'autre.
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(40)
            ->withQueryString();

        return view('admin.account-journal', [
            'actions' => $actions,
            'type' => $type,
            'actorId' => $actorId,
            'account' => $account,
            'from' => $from,
            'to' => $to,
            'types' => AccountAction::TYPES,
            'actors' => User::query()->where('role', 'ADMIN')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Une date `Y-m-d` valide, sinon null : une saisie fautive n'efface pas la page. */
    private function dateOrNull(string $value): ?string
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return null;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $value));

        return checkdate($month, $day, $year) ? $value : null;
    }
}
