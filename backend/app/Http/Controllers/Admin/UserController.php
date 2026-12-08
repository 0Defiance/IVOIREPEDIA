<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Comptes du panneau — ADMIN seulement.
 *
 * La suspension coupe aussi les jetons porteurs déjà émis : sans cela, une
 * application resterait connectée jusqu'à l'expiration du jeton (60 jours).
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->withCount('articles')
            ->when($search !== '', fn ($query) => $query->where(
                fn ($inner) => $inner->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%'),
            ))
            // CASE plutôt que FIELD() : la suite de tests tourne sur SQLite, qui
            // ne connaît pas cette fonction MySQL — l’écran serait intestable.
            ->orderByRaw("CASE role WHEN 'ADMIN' THEN 0 WHEN 'EDITOR' THEN 1 WHEN 'CONTRIBUTOR' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'roles' => UserRole::assignable(),
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('changeRole', $user);

        $data = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $role = UserRole::from((string) $data['role']);

        if ($role === $user->role) {
            return back()->with('status', 'Le rôle est inchangé.');
        }

        // Un rôle éditorial ouvre les écritures et les courriels de relecture :
        // sans adresse confirmée, la personne ne serait ni joignable ni
        // récupérable. Une rétrogradation, elle, reste toujours possible.
        if ($role->canContribute() && $user->email_verified_at === null) {
            return back()->withErrors([
                'role' => "{$user->name} doit confirmer son adresse avant de recevoir un rôle éditorial.",
            ]);
        }

        $user->update(['role' => $role]);

        return back()->with('status', "{$user->name} est désormais {$role->label()}.");
    }

    /**
     * Renvoie le lien de confirmation d'adresse d'un compte non confirmé.
     *
     * Le service applique son propre délai d'une minute entre deux envois :
     * le panneau dit lequel des deux cas s'est produit plutôt que de laisser
     * croire qu'un courriel part à chaque clic.
     */
    public function resendVerification(User $user, EmailVerificationService $verification): RedirectResponse
    {
        Gate::authorize('resendVerification', $user);

        if ($user->email_verified_at !== null) {
            return back()->with('status', "L’adresse de {$user->name} est déjà confirmée : aucun lien n’est envoyé.");
        }

        if (! $verification->send($user)) {
            return back()->with(
                'status',
                "Un lien est déjà parti vers {$user->email} il y a moins d’une minute : laissez-le arriver avant d’en redemander un.",
            );
        }

        return back()->with('status', "Un lien de confirmation part vers {$user->email}.");
    }

    public function suspend(User $user): RedirectResponse
    {
        Gate::authorize('suspend', $user);

        $user->update(['suspended_at' => now()]);

        // Les jetons déjà émis tombent immédiatement avec le compte.
        $user->apiTokens()->delete();

        return back()->with('status', "{$user->name} est suspendu.");
    }

    public function reinstate(User $user): RedirectResponse
    {
        Gate::authorize('reinstate', $user);

        $user->update(['suspended_at' => null]);

        return back()->with('status', "{$user->name} peut de nouveau se connecter.");
    }
}
