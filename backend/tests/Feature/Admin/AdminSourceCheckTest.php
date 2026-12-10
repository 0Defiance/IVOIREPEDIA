<?php

use App\Models\User;
use App\Support\SourceCheckReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

/**
 * Le résultat du contrôle des adresses doit se lire dans le panneau : la date
 * du dernier passage et les adresses qui ne répondent pas, sans passer par la
 * ligne de commande.
 */
uses(RefreshDatabase::class);

/**
 * @param  array<int, array<string, mixed>>  $problems
 */
function storeSourceReport(array $problems = []): void
{
    Storage::disk('local')->put(SourceCheckReport::PATH, (string) json_encode([
        'checked_at' => '2026-12-10T21:21:24+00:00',
        'checked_on' => '2026-12-10',
        'articles' => 492,
        'references' => 990,
        'urls' => 876,
        'results' => ['ok' => 840, 'blocked' => 36, 'unavailable' => 0, 'unreachable' => 0],
        'problems' => $problems,
    ]));
}

it('affiche la date du dernier contrôle et ses comptes', function () {
    Storage::fake('local');
    storeSourceReport();

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertSee('Dernier contrôle')
        ->assertSee('10 décembre 2026 à 21:21 UTC')
        ->assertSee('876 adresses')
        ->assertSee('990 références')
        ->assertSee('Refusées aux robots')
        ->assertSee('Tout répond');
});

it('liste les adresses non joignables avec leur article', function () {
    Storage::fake('local');
    storeSourceReport([
        [
            'url' => 'https://exemple.test/morte',
            'verdict' => 'unavailable',
            'status' => 404,
            'error' => null,
            'references' => 1,
            'articles' => ['ahmadou-kourouma'],
        ],
        [
            'url' => 'https://exemple.test/bloquee',
            'verdict' => 'blocked',
            'status' => 403,
            'error' => null,
            'references' => 2,
            'articles' => ['mancity', 'wilfried-bony'],
        ],
    ]);

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertSee('https://exemple.test/morte')
        ->assertSee('Indisponible')
        ->assertSee('ahmadou-kourouma')
        ->assertSee('https://exemple.test/bloquee')
        ->assertSee('Refusée aux robots')
        ->assertSee('mancity, wilfried-bony');
});

it('dit qu’aucun contrôle n’a encore tourné', function () {
    Storage::fake('local');

    $this->actingAs(User::factory()->contributor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertSee('Aucun contrôle enregistré')
        ->assertSee('articles:check-sources');
});

it('ouvre l’écran depuis le menu du panneau', function () {
    Storage::fake('local');
    storeSourceReport();

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee(route('admin.sources'))
        ->assertSee('Sources');

    $this->get('/admin/sources')->assertOk();
});
