<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Exceptions\EmailChangeException;
use App\Exceptions\EmailVerificationException;
use App\Exceptions\ResetLinkException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\AccountAction;
use App\Models\ApiToken;
use App\Models\User;
use App\Services\EmailChangeService;
use App\Services\EmailVerificationService;
use App\Services\PasswordResetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Comptes de lecteurs — Sprint 1 (EF-AUTH-01 à 03).
 *
 * L'inscription crée toujours un READER ; les rôles éditoriaux s'attribuent
 * depuis le back-office. La connexion renvoie un jeton porteur que
 * l'application conserve dans le stockage du navigateur.
 */
class AuthController extends Controller
{
    /** `POST /api/v1/auth/register` */
    public function register(
        RegisterRequest $request,
        EmailVerificationService $verification,
    ): JsonResponse {
        $data = $request->validated();

        $user = User::create([
            'name' => (string) $data['name'],
            'email' => (string) $data['email'],
            'password_hash' => Hash::make((string) $data['password']),
            'role' => UserRole::READER,
        ]);

        // Le compte s'ouvre immédiatement ; seule l'adresse reste à confirmer.
        $verification->send($user);

        return response()->json([
            'data' => [
                'user' => $this->payload($user),
                'token' => ApiToken::issue($user),
            ],
        ], 201);
    }

    /** `POST /api/v1/auth/login` */
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::query()->where('email', (string) $data['email'])->first();

        if ($user === null || ! Hash::check((string) $data['password'], $user->password_hash)) {
            return response()->json([
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                    'message' => 'Adresse ou mot de passe incorrect.',
                ],
            ], 422);
        }

        if ($user->suspended_at !== null) {
            return response()->json([
                'error' => [
                    'code' => 'ACCOUNT_SUSPENDED',
                    'message' => 'Ce compte est suspendu. Écrivez à la rédaction.',
                ],
            ], 403);
        }

        return response()->json([
            'data' => [
                'user' => $this->payload($user),
                'token' => ApiToken::issue($user),
            ],
        ]);
    }

    /** `GET /api/v1/auth/me` */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'Connectez-vous pour accéder à cet espace.',
                ],
            ], 401);
        }

        return response()->json(['data' => $this->payload($user)]);
    }

    /** `POST /api/v1/auth/logout` — supprime le jeton utilisé. */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('api_token');

        if ($token instanceof ApiToken) {
            $token->delete();
        }

        return response()->json([
            'data' => ['message' => 'Vous êtes déconnecté.'],
        ]);
    }

    /**
     * `POST /api/v1/auth/forgot-password` — envoie un lien si le compte existe.
     *
     * La réponse est identique dans tous les cas : c'est ce qui empêche
     * d'utiliser ce formulaire pour découvrir quelles adresses sont inscrites.
     */
    public function forgotPassword(
        ForgotPasswordRequest $request,
        PasswordResetService $reset,
    ): JsonResponse {
        $reset->request((string) $request->validated()['email']);

        return response()->json([
            'data' => [
                'message' => 'Si un compte existe avec cette adresse, un lien vient de lui être envoyé.',
            ],
        ]);
    }

    /** `POST /api/v1/auth/reset-password` — choisit un nouveau mot de passe. */
    public function resetPassword(
        ResetPasswordRequest $request,
        PasswordResetService $reset,
    ): JsonResponse {
        $data = $request->validated();

        try {
            $reset->reset(
                (string) $data['email'],
                (string) $data['token'],
                (string) $data['password'],
            );
        } catch (ResetLinkException $exception) {
            return response()->json([
                'error' => [
                    'code' => 'INVALID_RESET_TOKEN',
                    'message' => $exception->getMessage(),
                ],
            ], 422);
        }

        return response()->json([
            'data' => [
                'message' => 'Votre mot de passe est changé. Vous pouvez vous connecter.',
            ],
        ]);
    }

    /**
     * `POST /api/v1/auth/email/verification` — renvoie le lien de confirmation.
     *
     * La réponse ne dit pas si un courriel vient de partir (une demande trop
     * rapprochée est ignorée) : elle invite simplement à regarder la boîte.
     */
    public function sendVerification(
        Request $request,
        EmailVerificationService $verification,
    ): JsonResponse {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'Connectez-vous pour confirmer votre adresse.',
                ],
            ], 401);
        }

        if ($user->email_verified_at !== null) {
            return response()->json([
                'data' => [
                    'message' => 'Votre adresse est déjà vérifiée.',
                    'email_verified' => true,
                ],
            ]);
        }

        $verification->send($user);

        return response()->json([
            'data' => [
                'message' => 'Le lien de confirmation part vers votre boîte : vérifiez aussi les indésirables.',
                'email_verified' => false,
            ],
        ]);
    }

    /** `POST /api/v1/auth/email/verify` — consomme le lien reçu par courriel. */
    public function verifyEmail(
        Request $request,
        EmailVerificationService $verification,
    ): JsonResponse {
        $request->validate([
            'token' => ['required', 'string', 'max:128'],
        ], [
            'token.required' => 'Le lien de confirmation est incomplet.',
        ]);

        try {
            $user = $verification->verify((string) $request->input('token'));
        } catch (EmailVerificationException $exception) {
            return response()->json([
                'error' => [
                    'code' => 'INVALID_VERIFICATION_TOKEN',
                    'message' => $exception->getMessage(),
                ],
            ], 422);
        }

        return response()->json([
            'data' => [
                'user' => $this->payload($user),
                'message' => 'Votre adresse est vérifiée : merci.',
            ],
        ]);
    }

    /**
     * `POST /api/v1/auth/email/change` — demande un changement d'adresse.
     *
     * Le mot de passe confirme l'identité, le lien part vers la **nouvelle**
     * adresse : l'ancienne reste celle du compte jusqu'au clic, si bien qu'une
     * faute de frappe ne peut pas fermer le compte.
     */
    public function requestEmailChange(Request $request, EmailChangeService $change): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'Connectez-vous pour changer d’adresse.',
                ],
            ], 401);
        }

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Indiquez la nouvelle adresse.',
            'email.email' => 'Cette adresse n’est pas valide.',
            'password.required' => 'Confirmez avec votre mot de passe.',
        ]);

        try {
            $sent = $change->request($user, (string) $data['email'], (string) $data['password']);
        } catch (EmailChangeException $exception) {
            return response()->json([
                'error' => [
                    'code' => 'EMAIL_CHANGE_REFUSED',
                    'message' => $exception->getMessage(),
                ],
            ], 422);
        }

        $email = mb_strtolower(trim((string) $data['email']));

        return response()->json([
            'data' => [
                'message' => $sent
                    ? "Un lien de confirmation part vers {$email}. Votre adresse actuelle reste en place jusqu’à ce clic."
                    : 'Un lien vous a déjà été envoyé il y a moins d’une minute : laissez-le arriver.',
                'email_verified' => false,
            ],
        ]);
    }

    /** `POST /api/v1/auth/email/change/confirm` — consomme le lien reçu. */
    public function confirmEmailChange(Request $request, EmailChangeService $change): JsonResponse
    {
        $request->validate([
            'token' => ['required', 'string', 'max:128'],
        ], [
            'token.required' => 'Le lien de changement d’adresse est incomplet.',
        ]);

        try {
            $user = $change->confirm((string) $request->input('token'));
        } catch (EmailChangeException $exception) {
            return response()->json([
                'error' => [
                    'code' => 'INVALID_CHANGE_TOKEN',
                    'message' => $exception->getMessage(),
                ],
            ], 422);
        }

        return response()->json([
            'data' => [
                'user' => $this->payload($user),
                'message' => 'Votre nouvelle adresse est confirmée : elle remplace la précédente.',
            ],
        ]);
    }

    /**
     * `GET /api/v1/auth/account-actions` — ce que la rédaction a changé sur ce compte.
     *
     * La personne lit son propre journal : rôle, suspension, réactivation, de la
     * plus récente à la plus ancienne, avec l'auteur et la date. Le lien de
     * secours reste hors de cette liste : il concerne l'adresse, pas le compte
     * actif, et son commentaire parle d'un lien en attente. Les notes internes
     * ne sortent pas ; seul le changement de rôle porte son détail lisible
     * (« Rôle : Contributeur → Éditeur. »).
     */
    public function accountHistory(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'Connectez-vous pour voir l’historique de votre compte.',
                ],
            ], 401);
        }

        $actions = AccountAction::query()
            ->with('actor')
            ->where('target_user_id', $user->getKey())
            ->whereIn('type', [
                AccountAction::ROLE_CHANGED,
                AccountAction::SUSPENDED,
                AccountAction::REINSTATED,
            ])
            // Même seconde : l'identifiant (UUID ordonné) départage.
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        return response()->json([
            'data' => [
                'actions' => $actions->map(fn (AccountAction $action): array => [
                    'type' => $action->type,
                    'label' => $action->label(),
                    'detail' => $action->type === AccountAction::ROLE_CHANGED ? $action->comment : null,
                    'actor' => $action->actor->name,
                    'created_at' => $action->created_at?->toIso8601String(),
                ])->values(),
            ],
        ]);
    }

    /**
     * Forme publique d'un compte : jamais le hash ni les jetons.
     *
     * @return array<string, mixed>
     */
    private function payload(User $user): array
    {
        return [
            'id' => $user->getKey(),
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'email_verified' => $user->email_verified_at !== null,
            'created_at' => $user->created_at?->toIso8601String(),
        ];
    }
}
