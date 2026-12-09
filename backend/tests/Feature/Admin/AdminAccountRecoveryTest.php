<?php

use App\Models\AccountAction;
use App\Models\ApiToken;
use App\Models\User;
use App\Notifications\ConfirmEmailChangeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Rétablissement d'adresse par un administrateur.
 *
 * Le cas visé : adresse mal tapée à l'inscription **et** mot de passe perdu.
 * L'application ne peut rien (elle exige le mot de passe), la réinitialisation
 * part vers l'adresse fausse : seul le panneau peut renvoyer un lien vers une
 * adresse réelle. Rien ne change avant le clic, qui part vers la nouvelle
 * adresse.
 *
 * Chaque cas passe par les routes HTTP réelles du panneau.
 */
uses(RefreshDatabase::class);

/** Jeton en clair du dernier lien de secours envoyé à cette adresse. */
function recoveryLinkTokenOf(string $email): string
{
    $plain = '';

    Notification::assertSentOnDemand(
        ConfirmEmailChangeNotification::class,
        function (ConfirmEmailChangeNotification $notification, array $channels, object $notifiable) use (&$plain, $email): bool {
            if (! str_contains((string) ($notifiable->routes['mail'] ?? ''), $email)) {
                return false;
            }

            $plain = $notification->token;

            return true;
        },
    );

    return $plain;
}

it('envoie un lien de secours sans changer l’adresse du compte', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create(['name' => 'Awa la responsable']);
    $account = User::factory()->unverified()->create(['name' => 'Koffi', 'email' => 'koffi@exemple.test']);

    $this->actingAs($admin)
        ->post("/admin/utilisateurs/{$account->id}/adresse", ['email' => 'Koffi.Nouvelle@Exemple.test'])
        ->assertRedirect()
        ->assertSessionHas(
            'status',
            'Un lien de secours part vers koffi.nouvelle@exemple.test. L’adresse actuelle de Koffi reste en place jusqu’au clic.',
        );

    // L'ancienne adresse reste celle du compte tant que le lien n'est pas cliqué.
    expect($account->fresh()->email)->toBe('koffi@exemple.test');

    $row = DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->first();

    expect($row)->not->toBeNull()
        ->and($row->user_id)->toBe($account->id)
        ->and($row->email)->toBe('koffi.nouvelle@exemple.test')
        ->and($row->used_at)->toBeNull();

    // La trace dit qui a agi, sur quel compte, et pourquoi.
    $action = AccountAction::query()->sole();

    expect($action->target_user_id)->toBe($account->id)
        ->and($action->actor_id)->toBe($admin->id)
        ->and($action->type)->toBe(AccountAction::EMAIL_RECOVERY)
        ->and($action->comment)->toContain('koffi.nouvelle@exemple.test');

    Notification::assertSentOnDemand(
        ConfirmEmailChangeNotification::class,
        fn ($notification, $channels, $notifiable): bool => str_contains((string) $notifiable->routes['mail'], 'koffi.nouvelle@exemple.test'),
    );

    // L’écran des comptes montre la trace, sans être modifié pour y accéder.
    $this->actingAs($admin)
        ->get('/admin/utilisateurs')
        ->assertOk()
        ->assertSee('Awa la responsable')
        ->assertSee('Lien de secours envoyé');
});

it('refuse une adresse prise, l’adresse du compte ou une saisie invalide', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $account = User::factory()->unverified()->create(['name' => 'Koffi', 'email' => 'koffi@exemple.test']);
    User::factory()->create(['email' => 'prise@exemple.test']);

    $url = "/admin/utilisateurs/{$account->id}/adresse";

    $this->actingAs($admin)->post($url, ['email' => 'prise@exemple.test'])
        ->assertSessionHasErrors(['email' => 'Un compte utilise déjà cette adresse.']);

    $this->actingAs($admin)->post($url, ['email' => 'Koffi@exemple.test'])
        ->assertSessionHasErrors(['email' => 'C’est déjà l’adresse de ce compte.']);

    $this->actingAs($admin)->post($url, ['email' => 'pas-une-adresse'])
        ->assertSessionHasErrors('email');

    $this->actingAs($admin)->post($url, ['email' => ''])
        ->assertSessionHasErrors(['email' => 'Indiquez la nouvelle adresse.']);

    // Rien n'est parti et rien n'a été tracé.
    expect(DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->count())->toBe(0)
        ->and(AccountAction::query()->count())->toBe(0)
        ->and($account->fresh()->email)->toBe('koffi@exemple.test');

    Notification::assertNothingSent();
});

it('ferme l’action à un éditeur', function () {
    Notification::fake();

    $editor = User::factory()->editor()->create();
    $account = User::factory()->unverified()->create(['email' => 'koffi@exemple.test']);

    $this->actingAs($editor)
        ->post("/admin/utilisateurs/{$account->id}/adresse", ['email' => 'koffi.nouvelle@exemple.test'])
        ->assertForbidden();

    expect(DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->count())->toBe(0)
        ->and(AccountAction::query()->count())->toBe(0);

    Notification::assertNothingSent();
});

it('rend le compte récupérable : le clic confirme l’adresse et le rôle passe', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $account = User::factory()->unverified()->create(['name' => 'Koffi', 'email' => 'koffi@exemple.test']);

    $this->actingAs($admin)
        ->post("/admin/utilisateurs/{$account->id}/adresse", ['email' => 'koffi.nouvelle@exemple.test'])
        ->assertRedirect();

    $plain = recoveryLinkTokenOf('koffi.nouvelle@exemple.test');

    // Avant le clic, le rôle éditorial reste refusé (adresse non confirmée).
    $this->actingAs($admin)
        ->patch("/admin/utilisateurs/{$account->id}/role", ['role' => 'CONTRIBUTOR'])
        ->assertSessionHasErrors('role');

    expect($account->fresh()->role->value)->toBe('READER');

    // Le lien s'ouvre sans session : c'est le clic qui prouve l'adresse.
    $this->actingAs($admin)->postJson('/api/v1/auth/email/change/confirm', ['token' => $plain])
        ->assertOk()
        ->assertJsonPath('data.user.email', 'koffi.nouvelle@exemple.test')
        ->assertJsonPath('data.user.email_verified', true);

    $this->actingAs($admin)
        ->patch("/admin/utilisateurs/{$account->id}/role", ['role' => 'CONTRIBUTOR'])
        ->assertSessionHasNoErrors();

    expect($account->fresh()->role->value)->toBe('CONTRIBUTOR');
});

it('révoque les liens de changement déjà en attente pour ce compte', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $account = User::factory()->unverified()->create(['name' => 'Koffi', 'email' => 'koffi@exemple.test']);
    $bearer = ApiToken::issue($account);

    // Première demande, personnelle : l'adresse visée est `premiere@…`.
    $this->withToken($bearer)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'premiere@exemple.test',
            'password' => 'password',
        ])
        ->assertOk();

    $old = recoveryLinkTokenOf('premiere@exemple.test');

    $this->flushHeaders();

    // Le délai d'une minute entre deux envois s'applique aussi au panneau :
    // l'administrateur ne peut corriger qu'une fois ce délai passé.
    $this->travel(2)->minutes();

    // L'administrateur corrige : la demande abandonnée ne doit plus servir.
    $this->actingAs($admin)
        ->post("/admin/utilisateurs/{$account->id}/adresse", ['email' => 'seconde@exemple.test'])
        ->assertRedirect();

    $fresh = recoveryLinkTokenOf('seconde@exemple.test');

    $rows = DB::table('verification_tokens')->where('type', 'EMAIL_CHANGE')->get();

    expect($rows)->toHaveCount(1)
        ->and($rows->first()->email)->toBe('seconde@exemple.test');

    // L'ancien lien est mort : il ne ramène pas le compte sur l'adresse abandonnée.
    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $old])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'INVALID_CHANGE_TOKEN');

    expect($account->fresh()->email)->toBe('koffi@exemple.test');

    // Le lien neuf, lui, confirme bien l'adresse demandée.
    $this->postJson('/api/v1/auth/email/change/confirm', ['token' => $fresh])
        ->assertOk()
        ->assertJsonPath('data.user.email', 'seconde@exemple.test')
        ->assertJsonPath('data.user.email_verified', true);
});
