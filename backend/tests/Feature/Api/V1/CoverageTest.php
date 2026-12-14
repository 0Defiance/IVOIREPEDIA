<?php

use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

/**
 * `GET /api/v1/coverage` : le contrat de lecture doit rester stable et
 * chiffré, avec la liste des cibles manquantes.
 */
uses(RefreshDatabase::class);

it('expose la couverture et ses manques', function () {
    // Sans rapport enregistré : la route calcule à partir de la base de test.
    Storage::fake('local');

    $response = $this->getJson('/api/v1/coverage')->assertOk();

    $response->assertJsonStructure([
        'data' => [
            'calculated_at',
            'calculated_on',
            'targets',
            'published',
            'missing',
            'percent',
            'domains' => [['kind', 'label', 'targets', 'published', 'missing', 'percent']],
            'districts' => [['slug', 'name', 'targets', 'published', 'missing', 'percent']],
            'gaps' => [['key', 'label', 'kind', 'level', 'district', 'district_name']],
        ],
        'meta' => ['cache_seconds'],
    ]);

    expect($response->json('data.targets'))->toBe(45)
        ->and($response->json('data.published'))->toBe(0)
        ->and($response->json('data.missing'))->toBe(45)
        ->and($response->json('data.districts'))->toHaveCount(14)
        ->and(collect($response->json('data.gaps'))->pluck('key'))->toContain('nawa', 'montagnes', 'abidjan')
        ->and($response->headers->get('Cache-Control'))->toContain('max-age=3600');
});

it('compte un district publié et le retire des manques', function () {
    Storage::fake('local');

    $author = User::factory()->editor()->create();

    Article::factory()->published()->create([
        'slug' => 'abidjan',
        'type' => ArticleType::REGION,
        'infobox' => ['level' => 'DISTRICT'],
        'author_id' => $author->id,
    ]);

    $response = $this->getJson('/api/v1/coverage')->assertOk();

    expect($response->json('data.published'))->toBe(1)
        ->and($response->json('data.missing'))->toBe(44)
        ->and(collect($response->json('data.gaps'))->pluck('key'))->not->toContain('abidjan')
        // Abidjan est le seul district complet.
        ->and((float) collect($response->json('data.districts'))->firstWhere('slug', 'abidjan')['percent'])->toBe(100.0);
});
