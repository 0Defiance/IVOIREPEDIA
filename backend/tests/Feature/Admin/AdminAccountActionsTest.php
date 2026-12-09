<?php

use App\Enums\UserRole;
use App\Models\AccountAction;
use App\Models\ApiToken;
use App\Models\User;
use App\Notifications\AccountChangeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

/**
 * Journal des actions d'administration sur un compte.
 *
 * `account_actions` ne recevait que le lien de secours. Un rôle changé, un
 * compte suspendu puis réactivé laissaient, eux, aucune trace : impossible de
 * dire qui avait retiré ses droits à quelqu'un, ni quand. Chaque action écrit
 * maintenant sa ligne avec son auteur, et la liste des comptes l'affiche.
 *
 * Chaque cas passe par les routes réelles du panneau.
 */
uses(RefreshDatabase::class);

it('trace un changement de rôle avec son auteur et les deux rôles', function () {
    $admin = User::factory()->admin()->create(['name' => 'Awa la responsable']);
    $contributor = User::factory()->contributor()->create(['name' => 'Koffi']);

    $this->actingAs($admin)
        ->patch("/admin/utilisateurs/{$contributor->id}/role", ['role' => 'EDITOR'])
        ->assertRedirect()
        ->assertSessionHas('status', 'Koffi est désormais Éditeur.');

    $action = AccountAction::query()->sole();

    expect($action->target_user_id)->toBe($contributor->id)
        ->and($action->actor_id)->toBe($admin->id)
        ->and($action->type)->toBe(AccountAction::ROLE_CHANGED)
        ->and($action->comment)->toBe('Rôle : Contributeur → Éditeur.');

    // L'écran des comptes montre la trace.
    $this->actingAs($admin)
        ->get('/admin/utilisateurs?q='.urlencode('Koffi'))
        ->assertOk()
        ->assertSee('Rôle changé par Awa la responsable');
});

it('n’écrit rien quand le rôle est inchangé ou refusé', function () {
    $admin = User::factory()->admin()->create();
    $contributor = User::factory()->contributor()->create(['name' => 'Koffi']);
    $reader = User::factory()->unverified()->create();

    $this->actingAs($admin)
        ->patch("/admin/utilisateurs/{$contributor->id}/role", ['role' => 'CONTRIBUTOR'])
        ->assertRedirect()
        ->assertSessionHas('status', 'Le rôle est inchangé.');

    // Rôle éditorial refusé : l'adresse n'est pas confirmée.
    $this->actingAs($admin)
        ->patch("/admin/utilisateurs/{$reader->id}/role", ['role' => 'CONTRIBUTOR'])
        ->assertSessionHasErrors('role');

    expect(AccountAction::query()->count())->toBe(0);
});

it('trace la suspension puis la réactivation', function () {
    $admin = User::factory()->admin()->create(['name' => 'Awa la responsable']);
    $account = User::factory()->contributor()->create(['name' => 'Koffi']);
    ApiToken::issue($account);

    $this->actingAs($admin)
        ->post(route('admin.users.suspend', $account))
        ->assertRedirect()
        ->assertSessionHas('status', 'Koffi est suspendu.');

    expect($account->fresh()->isSuspended())->toBeTrue()
        ->and(ApiToken::query()->count())->toBe(0);

    $suspended = AccountAction::query()->sole();

    expect($suspended->type)->toBe(AccountAction::SUSPENDED)
        ->and($suspended->actor_id)->toBe($admin->id)
        ->and($suspended->comment)->toContain('jetons porteurs');

    $this->actingAs($admin)
        ->get('/admin/utilisateurs?q='.urlencode('Koffi'))
        ->assertOk()
        ->assertSee('Compte suspendu par Awa la responsable');

    // Une seconde suspension ne change rien et n'écrit rien.
    $this->actingAs($admin)
        ->post(route('admin.users.suspend', $account))
        ->assertSessionHas('status', 'Koffi est déjà suspendu.');

    expect(AccountAction::query()->count())->toBe(1);

    $this->actingAs($admin)
        ->post(route('admin.users.reinstate', $account))
        ->assertRedirect()
        ->assertSessionHas('status', 'Koffi peut de nouveau se connecter.');

    expect($account->fresh()->isSuspended())->toBeFalse();

    $restored = AccountAction::query()->where('type', AccountAction::REINSTATED)->sole();

    expect(AccountAction::query()->count())->toBe(2)
        ->and($restored->type)->toBe(AccountAction::REINSTATED)
        ->and($restored->actor_id)->toBe($admin->id);

    $this->actingAs($admin)
        ->get('/admin/utilisateurs?q='.urlencode('Koffi'))
        ->assertOk()
        ->assertSee('Compte réactivé par Awa la responsable');
});

it('montre tout l’historique du compte, du plus récent au plus ancien', function () {
    $admin = User::factory()->admin()->create(['name' => 'Awa la responsable']);
    $account = User::factory()->contributor()->create(['name' => 'Koffi']);
    $quiet = User::factory()->create(['name' => 'Sans Historique']);

    $this->actingAs($admin)->patch("/admin/utilisateurs/{$account->id}/role", ['role' => 'EDITOR'])->assertRedirect();
    $this->actingAs($admin)->post(route('admin.users.suspend', $account))->assertRedirect();
    $this->actingAs($admin)->post(route('admin.users.reinstate', $account))->assertRedirect();

    $page = $this->actingAs($admin)
        ->get('/admin/utilisateurs?q='.urlencode('Koffi'))
        ->assertOk()
        ->assertSee('Historique des actions (3)');

    // Les trois lignes sont là, la plus récente d'abord, avec l'auteur.
    $page->assertSeeInOrder([
        'Compte réactivé',
        'Compte suspendu',
        'Rôle changé',
    ]);

    $page->assertSee('Rôle : Contributeur → Éditeur.')
        ->assertSee('Awa la responsable');

    // Un compte sans action n'affiche pas de bloc vide.
    $this->actingAs($admin)
        ->get('/admin/utilisateurs?q='.urlencode('Sans Historique'))
        ->assertOk()
        ->assertDontSee('Historique des actions');
});

it('prévient la personne par courriel à chaque changement de son compte', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create(['name' => 'Awa la responsable']);
    $account = User::factory()->contributor()->create(['name' => 'Koffi', 'email' => 'koffi@exemple.test']);

    // Rôle : le courriel donne le nouveau rôle, pas le commentaire interne seul.
    $this->actingAs($admin)
        ->patch("/admin/utilisateurs/{$account->id}/role", ['role' => 'EDITOR'])
        ->assertRedirect();

    Notification::assertSentTo(
        $account,
        AccountChangeNotification::class,
        function (AccountChangeNotification $notification) use ($account): bool {
            $mail = $notification->toMail($account);

            return $notification->newRole === UserRole::EDITOR
                && str_contains((string) $mail->subject, 'rôle a changé')
                && str_contains(implode(' ', $mail->introLines), 'Éditeur');
        },
    );

    // Suspension : la personne sait pourquoi elle ne peut plus se connecter.
    $this->actingAs($admin)
        ->post(route('admin.users.suspend', $account))
        ->assertRedirect();

    Notification::assertSentTo(
        $account,
        AccountChangeNotification::class,
        fn (AccountChangeNotification $notification): bool => $notification->action->type === AccountAction::SUSPENDED
            && str_contains((string) $notification->toMail($account)->subject, 'suspendu'),
    );

    // Réactivation : elle sait qu'elle peut revenir.
    $this->actingAs($admin)
        ->post(route('admin.users.reinstate', $account))
        ->assertRedirect();

    Notification::assertSentTo(
        $account,
        AccountChangeNotification::class,
        fn (AccountChangeNotification $notification): bool => $notification->action->type === AccountAction::REINSTATED
            && str_contains((string) $notification->toMail($account)->subject, 'réactivé'),
    );

    Notification::assertSentToTimes($account, AccountChangeNotification::class, 3);

    // Une action sans effet n'envoie rien.
    $this->actingAs($admin)
        ->patch("/admin/utilisateurs/{$account->id}/role", ['role' => 'EDITOR'])
        ->assertSessionHas('status', 'Le rôle est inchangé.');

    $this->actingAs($admin)
        ->post(route('admin.users.reinstate', $account))
        ->assertSessionHas('status', 'Koffi peut déjà se connecter.');

    Notification::assertSentToTimes($account, AccountChangeNotification::class, 3);
});

it('n’ouvre ces traces qu’aux administrateurs', function () {
    $editor = User::factory()->editor()->create();
    $account = User::factory()->contributor()->create();

    $this->actingAs($editor)
        ->post(route('admin.users.suspend', $account))
        ->assertForbidden();

    $this->actingAs($editor)
        ->post(route('admin.users.reinstate', $account))
        ->assertForbidden();

    expect(AccountAction::query()->count())->toBe(0)
        ->and($account->fresh()->isSuspended())->toBeFalse();
});
