<?php

use App\Models\AccountAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Journal des comptes — toutes les actions, tous les comptes.
 *
 * L'historique par compte ne répond pas à « qui a suspendu quelqu'un ce
 * mois ? ». Cette page traverse la table `account_actions` avec des filtres
 * de type, de période, d'auteur et de compte, la plus récente d'abord.
 *
 * Chaque ligne est écrite par les routes réelles du panneau.
 */
uses(RefreshDatabase::class);

/** Prépare deux administrateurs et un compte cible ; renvoie [Awa, Bakary, Koffi]. */
function accountJournalCast(): array
{
    return [
        User::factory()->admin()->create(['name' => 'Awa la responsable']),
        User::factory()->admin()->create(['name' => 'Bakary le second']),
        User::factory()->contributor()->create(['name' => 'Koffi', 'email' => 'koffi@exemple.test']),
    ];
}

it('liste toutes les actions de compte, de la plus récente à la plus ancienne', function () {
    [$awa, $bakary, $koffi] = accountJournalCast();

    // Une action ancienne, puis deux du jour.
    $this->travel(-10)->days();
    $this->actingAs($awa)
        ->patch("/admin/utilisateurs/{$koffi->id}/role", ['role' => 'EDITOR'])
        ->assertRedirect();
    $this->travelBack();

    $this->actingAs($bakary)->post(route('admin.users.suspend', $koffi))->assertRedirect();
    $this->actingAs($bakary)->post(route('admin.users.reinstate', $koffi))->assertRedirect();

    $page = $this->actingAs($awa)
        ->get('/admin/journal-comptes')
        ->assertOk()
        ->assertSee('Journal des comptes')
        ->assertSee('3 actions');

    // Ordre d'affichage : réactivation, suspension, puis le rôle ancien.
    $page->assertSeeInOrder([
        'Compte réactivé : il peut se connecter de nouveau.',
        'Compte suspendu : ses jetons porteurs sont révoqués.',
        'Rôle : Contributeur → Éditeur.',
    ]);

    // Auteur et compte de chaque ligne.
    $page->assertSee('Awa la responsable')
        ->assertSee('Bakary le second')
        ->assertSee('Koffi')
        ->assertSee('koffi@exemple.test');

    expect(AccountAction::query()->count())->toBe(3);
});

it('filtre par type, par auteur et par compte', function () {
    [$awa, $bakary, $koffi] = accountJournalCast();

    $this->actingAs($awa)
        ->patch("/admin/utilisateurs/{$koffi->id}/role", ['role' => 'EDITOR'])
        ->assertRedirect();
    $this->actingAs($bakary)->post(route('admin.users.suspend', $koffi))->assertRedirect();

    // Type : un seul genre d'action.
    $this->actingAs($awa)
        ->get('/admin/journal-comptes?type=ROLE_CHANGED')
        ->assertOk()
        ->assertSee('Rôle : Contributeur → Éditeur.')
        ->assertDontSee('Compte suspendu : ses jetons porteurs sont révoqués.');

    // Auteur : les actions d'un seul administrateur.
    $this->actingAs($awa)
        ->get('/admin/journal-comptes?auteur='.$bakary->id)
        ->assertOk()
        ->assertSee('Compte suspendu : ses jetons porteurs sont révoqués.')
        ->assertDontSee('Rôle : Contributeur → Éditeur.');

    // Compte : les deux actions de Koffi.
    $this->actingAs($awa)
        ->get('/admin/journal-comptes?compte=Koffi')
        ->assertOk()
        ->assertSee('Rôle : Contributeur → Éditeur.')
        ->assertSee('Compte suspendu : ses jetons porteurs sont révoqués.');

    // Compte inconnu : le message de liste vide.
    $this->actingAs($awa)
        ->get('/admin/journal-comptes?compte=Personne')
        ->assertOk()
        ->assertSee('Aucune action sur un compte');
});

it('filtre par période', function () {
    [$awa, $bakary, $koffi] = accountJournalCast();

    $old = now()->subDays(10)->toDateString();

    $this->travel(-10)->days();
    $this->actingAs($awa)
        ->patch("/admin/utilisateurs/{$koffi->id}/role", ['role' => 'EDITOR'])
        ->assertRedirect();
    $this->travelBack();

    $this->actingAs($bakary)->post(route('admin.users.suspend', $koffi))->assertRedirect();

    // Depuis hier : la promotion ancienne sort de la vue.
    $this->actingAs($awa)
        ->get('/admin/journal-comptes?du='.now()->subDay()->toDateString())
        ->assertOk()
        ->assertSee('Compte suspendu : ses jetons porteurs sont révoqués.')
        ->assertDontSee('Rôle : Contributeur → Éditeur.');

    // Jusqu'au jour de la promotion : seule la promotion reste.
    $this->actingAs($awa)
        ->get('/admin/journal-comptes?au='.$old)
        ->assertOk()
        ->assertSee('Rôle : Contributeur → Éditeur.')
        ->assertDontSee('Compte suspendu : ses jetons porteurs sont révoqués.');

    // Une date invalide ne casse pas la page : elle est ignorée.
    $this->actingAs($awa)
        ->get('/admin/journal-comptes?du=pas-une-date')
        ->assertOk()
        ->assertSee('Compte suspendu : ses jetons porteurs sont révoqués.');
});

it('ferme le journal des comptes aux éditeurs', function () {
    [$awa, $bakary, $koffi] = accountJournalCast();
    $editor = User::factory()->editor()->create();

    $this->actingAs($awa)
        ->patch("/admin/utilisateurs/{$koffi->id}/role", ['role' => 'EDITOR'])
        ->assertRedirect();

    $this->actingAs($editor)->get('/admin/journal-comptes')->assertForbidden();

    // Anonyme : le panneau renvoie vers la connexion.
    auth()->logout();

    $this->get('/admin/journal-comptes')->assertRedirect('/admin/connexion');
});
