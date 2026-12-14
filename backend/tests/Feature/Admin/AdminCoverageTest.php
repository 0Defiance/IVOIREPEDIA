<?php

use App\Models\User;
use App\Support\CoverageReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

/**
 * La carte du tableau de bord et l'écran « Couverture » lisent le rapport
 * enregistré ; une cible manquante mène à la rédaction.
 */
uses(RefreshDatabase::class);

function storeCoverageReport(): void
{
    Storage::disk('local')->put(CoverageReport::PATH, (string) json_encode([
        'calculated_at' => '2026-12-13T10:15:00+00:00',
        'calculated_on' => '2026-12-13',
        'targets' => 45,
        'published' => 2,
        'missing' => 43,
        'percent' => 4.4,
        'domains' => [
            ['kind' => 'territory', 'label' => 'Territoires', 'targets' => 45, 'published' => 2, 'missing' => 43, 'percent' => 4.4],
        ],
        'districts' => [
            ['slug' => 'bas-sassandra', 'name' => 'Bas-Sassandra', 'targets' => 4, 'published' => 0, 'missing' => 4, 'percent' => 0.0],
            ['slug' => 'lacs', 'name' => 'Lacs', 'targets' => 5, 'published' => 0, 'missing' => 5, 'percent' => 0.0],
            ['slug' => 'abidjan', 'name' => 'Abidjan', 'targets' => 1, 'published' => 1, 'missing' => 0, 'percent' => 100.0],
        ],
        'gaps' => [
            ['key' => 'nawa', 'label' => 'Nawa', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'bas-sassandra', 'district_name' => 'Bas-Sassandra'],
            ['key' => 'belier', 'label' => 'Bélier', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lacs', 'district_name' => 'Lacs'],
        ],
    ], JSON_UNESCAPED_UNICODE));
}

it('affiche la couverture sur le tableau de bord', function () {
    Storage::fake('local');
    storeCoverageReport();

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('Couverture du référentiel')
        ->assertSee('13 décembre 2026 à 10:15 UTC')
        ->assertSee('Bas-Sassandra')
        // Un district complet ne figure pas dans les cinq à traiter.
        ->assertDontSee('Abidjan')
        ->assertSee(route('admin.coverage'));
});

it('liste les cibles manquantes et mène à la rédaction', function () {
    Storage::fake('local');
    storeCoverageReport();

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/couverture')
        ->assertOk()
        ->assertSee('2')
        ->assertSee('45')
        ->assertSee('43')
        ->assertSee('4,4 %')
        ->assertSee('Territoires')
        ->assertSee('Bas-Sassandra')
        ->assertSee('Nawa')
        ->assertSee('Bélier')
        ->assertSee(route('admin.articles.create'), false);
});

it('calcule un rapport quand aucun fichier n’existe', function () {
    Storage::fake('local');

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/couverture')
        ->assertOk()
        ->assertSee('45')
        ->assertSee('Manquantes');
});
