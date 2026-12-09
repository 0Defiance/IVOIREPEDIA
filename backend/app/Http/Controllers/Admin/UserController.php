<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Exceptions\EmailChangeException;
use App\Http\Controllers\Controller;
use App\Models\AccountAction;
use App\Models\User;
use App\Notifications\AccountChangeNotification;
use App\Services\EmailChangeService;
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
            ->with(['latestAccountAction.actor', 'accountActions.actor'])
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

        $previous = $user->role;

        $user->update(['role' => $role]);

        // Un rôle ouvre ou ferme des droits : le journal des comptes garde qui
        // l'a changé et depuis quel rôle.
        $action = AccountAction::create([
            'target_user_id' => $user->getKey(),
            'actor_id' => (string) $request->user()?->getKey(),
            'type' => AccountAction::ROLE_CHANGED,
            'comment' => "Rôle : {$previous->label()} → {$role->label()}.",
        ]);

        // La personne apprend son nouveau rôle sans avoir à le découvrir.
        $user->notify(new AccountChangeNotification($action, $role));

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

    /**
     * Rétablit un compte dont l'adresse est fausse, sans exiger son mot de passe.
     *
     * Le lien part vers la nouvelle adresse et rien ne change avant le clic :
     * une faute de frappe de l'administrateur ne ferme pas le compte. Une fois
     * l'adresse confirmée, la personne peut réinitialiser son mot de passe et
     * un rôle éditorial peut lui être donné (il exige une adresse confirmée).
     */
    public function updateEmail(Request $request, User $user, EmailChangeService $change): RedirectResponse
    {
        Gate::authorize('changeEmail', $user);

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'email.required' => 'Indiquez la nouvelle adresse.',
            'email.email' => 'Cette adresse n’a pas la forme d’une adresse électronique.',
        ]);

        try {
            $target = $change->requestByAdmin($user, (string) $data['email']);
        } catch (EmailChangeException $exception) {
            return back()->withErrors(['email' => $exception->getMessage()]);
        }

        if ($target === null) {
            return back()->with(
                'status',
                "Un lien est déjà parti pour {$user->name} il y a moins d’une minute : laissez-le arriver avant d’en redemander un.",
            );
        }

        AccountAction::create([
            'target_user_id' => $user->getKey(),
            'actor_id' => (string) $request->user()?->getKey(),
            'type' => AccountAction::EMAIL_RECOVERY,
            'comment' => "Lien de secours envoyé à {$target} (adresse du compte : {$user->email}).",
        ]);

        return back()->with(
            'status',
            "Un lien de secours part vers {$target}. L’adresse actuelle de {$user->name} reste en place jusqu’au clic.",
        );
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('suspend', $user);

        if ($user->isSuspended()) {
            return back()->with('status', "{$user->name} est déjà suspendu.");
        }

        $user->update(['suspended_at' => now()]);

        // Les jetons déjà émis tombent immédiatement avec le compte.
        $user->apiTokens()->delete();

        $action = AccountAction::create([
            'target_user_id' => $user->getKey(),
            'actor_id' => (string) $request->user()?->getKey(),
            'type' => AccountAction::SUSPENDED,
            'comment' => 'Compte suspendu : ses jetons porteurs sont révoqués.',
        ]);

        // La personne sait pourquoi elle ne peut plus se connecter.
        $user->notify(new AccountChangeNotification($action));

        return back()->with('status', "{$user->name} est suspendu.");
    }

    public function reinstate(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('reinstate', $user);

        if (! $user->isSuspended()) {
            return back()->with('status', "{$user->name} peut déjà se connecter.");
        }

        $user->update(['suspended_at' => null]);

        $action = AccountAction::create([
            'target_user_id' => $user->getKey(),
            'actor_id' => (string) $request->user()?->getKey(),
            'type' => AccountAction::REINSTATED,
            'comment' => 'Compte réactivé : il peut se connecter de nouveau.',
        ]);

        $user->notify(new AccountChangeNotification($action));

        return back()->with('status', "{$user->name} peut de nouveau se connecter.");
    }
}
