<?php

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;

/**
 * Vérification de l'adresse électronique (critère de sortie du Sprint 1).
 *
 * Chaque cas passe par les routes HTTP réelles, avec les mêmes paramètres que
 * l'application : inscription, clic sur le lien du courriel, renvoi.
 */
uses(RefreshDatabase::class);

/**
 * Inscrit un lecteur et renvoie [réponse, jeton de session].
 *
 * @return array{0: TestResponse, 1: string}
 */
function registerReaderForVerification(): array
{
    $response = test()->postJson('/api/v1/auth/register', [
        'name' => 'Awa Koné',
        'email' => 'awa@example.test',
        'password' => 'un-mot-de-passe-solide',
        'password_confirmation' => 'un-mot-de-passe-solide',
    ]);

    return [$response, (string) $response->json('data.token')];
}

/** Jeton en clair du dernier courriel de vérification envoyé. */
function verificationTokenOf(User $user): string
{
    $plain = '';

    Notification::assertSentTo(
        $user,
        VerifyEmailNotification::class,
        function (VerifyEmailNotification $notification) use (&$plain): bool {
            $plain = $notification->token;

            return true;
        },
    );

    return $plain;
}

it('envoie un lien de confirmation à l’inscription', function () {
    Notification::fake();

    $this->postJson('/api/v1/auth/register', [
        'name' => 'Awa Koné',
        'email' => 'awa@example.test',
        'password' => 'un-mot-de-passe-solide',
        'password_confirmation' => 'un-mot-de-passe-solide',
    ])
        ->assertCreated()
        ->assertJsonPath('data.user.email_verified', false);

    $user = User::query()->firstOrFail();

    Notification::assertSentTo($user, VerifyEmailNotification::class);

    expect(DB::table('verification_tokens')
        ->where('type', 'EMAIL_VERIFY')
        ->whereNull('used_at')
        ->count())->toBe(1);
});

it('vérifie l’adresse avec le lien reçu, une seule fois', function () {
    Notification::fake();

    [$response, $session] = registerReaderForVerification();
    $response->assertCreated();

    $user = User::query()->firstOrFail();
    $plain = verificationTokenOf($user);

    $this->postJson('/api/v1/auth/email/verify', ['token' => $plain])
        ->assertOk()
        ->assertJsonPath('data.message', 'Votre adresse est vérifiée : merci.')
        ->assertJsonPath('data.user.email_verified', true);

    expect($user->fresh()->email_verified_at)->not->toBeNull();

    // Le profil reflète la confirmation, sans reconnexion.
    $this->withToken($session)
        ->getJson('/api/v1/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email_verified', true);

    // Le lien est brûlé : le réutiliser ne change rien et se refuse.
    $this->postJson('/api/v1/auth/email/verify', ['token' => $plain])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_VERIFICATION_TOKEN');
});

it('refuse un lien expiré ou incomplet', function () {
    Notification::fake();

    registerReaderForVerification();
    $user = User::query()->firstOrFail();
    $plain = verificationTokenOf($user);

    DB::table('verification_tokens')->update(['expires_at' => now()->subMinute()]);

    $this->postJson('/api/v1/auth/email/verify', ['token' => $plain])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_VERIFICATION_TOKEN');

    $this->postJson('/api/v1/auth/email/verify', [])
        ->assertStatus(422)
        ->assertJsonPath('errors.token.0', 'Le lien de confirmation est incomplet.');

    expect($user->fresh()->email_verified_at)->toBeNull();
});

it('renvoie le lien depuis un compte connecté, sans inonder la boîte', function () {
    Notification::fake();

    [, $session] = registerReaderForVerification();

    $user = User::query()->firstOrFail();

    // Sans jeton, le renvoi est fermé.
    $this->postJson('/api/v1/auth/email/verification')
        ->assertStatus(401)
        ->assertJsonPath('error.code', 'UNAUTHENTICATED');

    $this->withToken($session)
        ->postJson('/api/v1/auth/email/verification')
        ->assertOk()
        ->assertJsonPath('data.email_verified', false);

    // Deuxième demande immédiate : ignorée par le délai d'une minute.
    $this->withToken($session)
        ->postJson('/api/v1/auth/email/verification')
        ->assertOk();

    Notification::assertSentToTimes($user, VerifyEmailNotification::class, 1);

    // Adresse déjà confirmée : plus rien ne part.
    $user->forceFill(['email_verified_at' => now()])->save();

    $this->withToken($session)
        ->postJson('/api/v1/auth/email/verification')
        ->assertOk()
        ->assertJsonPath('data.email_verified', true)
        ->assertJsonPath('data.message', 'Votre adresse est déjà vérifiée.');

    Notification::assertSentToTimes($user, VerifyEmailNotification::class, 1);
});
