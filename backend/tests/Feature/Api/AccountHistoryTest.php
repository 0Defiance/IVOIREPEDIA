<?php

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

/**
 * Historique du compte, côté application.
 *
 * La personne lit ce que la rédaction a changé sur son compte — rôle,
 * suspension, réactivation — avec l'auteur et la date. Les actions des autres
 * comptes, le lien de secours et les notes internes restent dehors.
 *
 * Les actions sont écrites par les routes réelles du panneau.
 */
uses(RefreshDatabase::class);

it('rend les actions de son propre compte, de la plus récente à la plus ancienne', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create(['name' => 'Awa la responsable']);
    $account = User::factory()->contributor()->create(['name' => 'Koffi', 'email' => 'koffi@exemple.test']);
    $other = User::factory()->contributor()->create(['email' => 'autre@exemple.test']);

    // Une promotion ancienne, puis deux actions du jour.
    $this->travel(-3)->days();
    $this->actingAs($admin)->patch("/admin/utilisateurs/{$account->id}/role", ['role' => 'EDITOR']);
    $this->travelBack();

    $this->actingAs($admin)->post(route('admin.users.suspend', $account));
    $this->actingAs($admin)->post(route('admin.users.reinstate', $account));

    // Deux lignes qui ne doivent pas apparaître : un autre compte, et un lien
    // de secours envoyé à ce compte-ci.
    $this->actingAs($admin)->post(route('admin.users.suspend', $other));
    $this->actingAs($admin)->post("/admin/utilisateurs/{$account->id}/adresse", [
        'email' => 'koffi.nouvelle@exemple.test',
    ]);

    // La suspension a coupé les jetons du compte : on en émet un neuf après
    // la réactivation, comme le ferait une nouvelle connexion.
    $token = ApiToken::issue($account);

    $actions = $this->withToken($token)
        ->getJson('/api/v1/auth/account-actions')
        ->assertOk()
        ->json('data.actions');

    expect($actions)->toHaveCount(3)
        ->and(array_column($actions, 'type'))->toBe(['REINSTATED', 'SUSPENDED', 'ROLE_CHANGED'])
        ->and($actions[0]['label'])->toBe('Compte réactivé')
        ->and($actions[0]['actor'])->toBe('Awa la responsable')
        ->and($actions[0]['created_at'])->toBeString()
        ->and($actions[2]['detail'])->toBe('Rôle : Contributeur → Éditeur.');

    // Les notes internes ne sortent pas : seule la ligne de rôle a un détail.
    expect($actions[1]['detail'])->toBeNull()
        ->and($actions[0]['detail'])->toBeNull();
});

it('demande une session pour lire cet historique', function () {
    $this->getJson('/api/v1/auth/account-actions')
        ->assertStatus(401)
        ->assertJsonPath('error.code', 'UNAUTHENTICATED');
});

it('ne montre pas les actions d’un autre compte', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $account = User::factory()->contributor()->create();
    $other = User::factory()->contributor()->create();
    $token = ApiToken::issue($account);

    $this->actingAs($admin)->post(route('admin.users.suspend', $other));

    $actions = $this->withToken($token)
        ->getJson('/api/v1/auth/account-actions')
        ->assertOk()
        ->json('data.actions');

    expect($actions)->toBe([]);
});
