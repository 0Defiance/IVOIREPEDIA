<?php

use App\Models\ApiToken;
use App\Models\User;
use App\Notifications\ConfirmEmailChangeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Changement d'adresse électronique.
 *
 * Chaque cas passe par les routes HTTP réelles : demande authentifiée par
 * jeton porteur, puis confirmation par le lien envoyé à la nouvelle adresse.
 */
uses(RefreshDatabase::class);

/** Jeton en clair du dernier courriel envoyé à cette adresse. */
function emailChangeTokenOf(string $email): string
{
    $plain = '';

    Notification::assertSentOnDemand(
        ConfirmEmailChangeNotification::class,
        function (ConfirmEmailChangeNotification $notification, array $channels, object $notifiable) use (&$plain, $email): bool {
            $recipient = (string) ($notifiable->routes['mail'] ?? '');

            if (! str_contains($recipient, $email)) {
                return false;
            }

            $plain = $notification->token;

            return true;
        },
    );

    return $plain;
}

it('demande un changement d’adresse sans toucher à l’ancienne', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'awa@example.test']);
    $token = ApiToken::issue($user);

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'Nouvelle@Example.test',
            'password' => 'password',
        ])
        ->assertOk()
        ->assertJsonPath(
            'data.message',
            'Un lien de confirmation part vers nouvelle@example.test. Votre adresse actuelle reste en place jusqu’à ce clic.',
        );

    // L'ancienne adresse reste celle du compte tant que le lien n'est pas cliqué.
    expect($user->fresh()->email)->toBe('awa@example.test');

    $row = DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->first();

    expect($row)->not->toBeNull()
        ->and($row->email)->toBe('nouvelle@example.test')
        ->and($row->used_at)->toBeNull();

    Notification::assertSentOnDemand(
        ConfirmEmailChangeNotification::class,
        fn ($notification, $channels, $notifiable): bool => str_contains((string) $notifiable->routes['mail'], 'nouvelle@example.test'),
    );
});

it('refuse un changement sans le bon mot de passe ou vers une adresse prise', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'awa@example.test']);
    User::factory()->create(['email' => 'prise@example.test']);
    $token = ApiToken::issue($user);

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'nouvelle@example.test',
            'password' => 'faux-mot-de-passe',
        ])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'EMAIL_CHANGE_REFUSED')
        ->assertJsonPath('error.message', 'Mot de passe incorrect : l’adresse n’a pas été changée.');

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'prise@example.test',
            'password' => 'password',
        ])
        ->assertStatus(422)
        ->assertJsonPath('error.message', 'Un compte utilise déjà cette adresse.');

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'awa@example.test',
            'password' => 'password',
        ])
        ->assertStatus(422)
        ->assertJsonPath('error.message', 'C’est déjà l’adresse de votre compte.');

    // Sans jeton porteur, la demande est fermée.
    $this->flushHeaders();
    $this->postJson('/api/v1/auth/email/change', [
        'email' => 'autre@example.test',
        'password' => 'password',
    ])->assertStatus(401);

    expect(DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->count())->toBe(0);
    Notification::assertNothingSent();
});

it('confirme la nouvelle adresse par le lien, une seule fois', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create(['email' => 'awa@example.test']);
    $token = ApiToken::issue($user);

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'nouvelle@example.test',
            'password' => 'password',
        ])
        ->assertOk();

    $plain = emailChangeTokenOf('nouvelle@example.test');

    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $plain])
        ->assertOk()
        ->assertJsonPath('data.user.email', 'nouvelle@example.test')
        ->assertJsonPath('data.user.email_verified', true)
        ->assertJsonPath('data.message', 'Votre nouvelle adresse est confirmée : elle remplace la précédente.');

    expect($user->fresh()->email)->toBe('nouvelle@example.test')
        ->and($user->fresh()->email_verified_at)->not->toBeNull();

    // Le lien est brûlé.
    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $plain])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_CHANGE_TOKEN');

    // La session déjà ouverte voit la nouvelle adresse.
    $this->withToken($token)
        ->getJson('/api/v1/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email', 'nouvelle@example.test');

    // Le compte se connecte désormais avec la nouvelle adresse, et plus l'ancienne.
    $this->postJson('/api/v1/auth/login', [
        'email' => 'nouvelle@example.test',
        'password' => 'password',
    ])->assertOk();

    $this->postJson('/api/v1/auth/login', [
        'email' => 'awa@example.test',
        'password' => 'password',
    ])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_CREDENTIALS');
});

it('révoque le lien d’une demande personnelle plus ancienne', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'awa@example.test']);
    $token = ApiToken::issue($user);

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'premiere@example.test',
            'password' => 'password',
        ])
        ->assertOk();

    $old = emailChangeTokenOf('premiere@example.test');

    // Deux demandes voisines : le délai d'une minute laisse passer la seconde.
    $this->travel(2)->minutes();

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'seconde@example.test',
            'password' => 'password',
        ])
        ->assertOk();

    $fresh = emailChangeTokenOf('seconde@example.test');

    // Une seule demande vit : celle que la personne vient de faire.
    $rows = DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->get();

    expect($rows)->toHaveCount(1)
        ->and($rows->first()->email)->toBe('seconde@example.test');

    // Le lien le plus ancien ne ramène pas le compte sur l'adresse abandonnée.
    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $old])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_CHANGE_TOKEN');

    expect($user->fresh()->email)->toBe('awa@example.test');

    // Le lien le plus récent, lui, confirme bien l'adresse demandée.
    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $fresh])
        ->assertOk()
        ->assertJsonPath('data.user.email', 'seconde@example.test')
        ->assertJsonPath('data.user.email_verified', true);
});

it('refuse un lien de changement expiré ou inconnu', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'awa@example.test']);
    $token = ApiToken::issue($user);

    $this->withToken($token)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'nouvelle@example.test',
            'password' => 'password',
        ])
        ->assertOk();

    $plain = emailChangeTokenOf('nouvelle@example.test');

    DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->update(['expires_at' => now()->subMinute()]);

    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $plain])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_CHANGE_TOKEN');

    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => 'jeton-inconnu'])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_CHANGE_TOKEN');

    // Rien n'a bougé : l'adresse du compte est toujours l'ancienne.
    expect($user->fresh()->email)->toBe('awa@example.test');
});
