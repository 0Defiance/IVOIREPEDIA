<?php

use App\Enums\ReferenceKind;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Presse servie par l'API publique — séance 151.
 *
 * `references` garde l'ordre des appels `[n]` du corps, `press` sert le
 * parcours chronologique. Les deux sont nécessaires : le lecteur suit les
 * notes dans l'ordre du texte, puis lit la vie du sujet dans l'ordre du temps.
 */
function pressApiArticle(): Article
{
    $author = User::factory()->editor()->create();
    $category = Category::query()->firstOrCreate(
        ['slug' => 'personnalites'],
        ['name' => 'Personnalités', 'position' => 0],
    );

    return Article::query()->create([
        'title' => 'Félix Houphouët-Boigny',
        'slug' => 'felix-houphouet-boigny',
        'summary' => 'Médecin et homme d’État ivoirien.',
        'content' => ['ops' => [['insert' => "Il dirige le pays de 1960 à 1993.\n"]]],
        'type' => 'BIOGRAPHY',
        'status' => 'PUBLISHED',
        'author_id' => $author->getKey(),
        'category_id' => $category->getKey(),
        'published_at' => now()->subDay(),
    ]);
}

it('sert les jalons de presse à part, dans l’ordre du temps', function () {
    $article = pressApiArticle();

    // Saisis dans l'ordre du texte (le récent d'abord), affichés dans l'ordre
    // du temps par `press`.
    $article->references()->create([
        'position' => 1, 'kind' => 'PRESS', 'title' => 'Mort de Félix Houphouët-Boigny',
        'publisher' => 'AFP', 'published_on' => '1993-12-07', 'year' => 1993,
        'url' => 'https://example.test/afp-1993',
        'archive_url' => 'https://web.archive.org/web/1993/example.test/afp',
        'excerpt' => 'Le président est mort à Yamoussoukro.',
    ]);
    $article->references()->create([
        'position' => 2, 'kind' => 'WEB', 'title' => 'Notice encyclopédique',
        'publisher' => 'Wikipédia en français', 'url' => 'https://example.test/notice',
    ]);
    $article->references()->create([
        'position' => 3, 'kind' => 'PRESS', 'title' => 'Le leader du RDA devant la commission',
        'publisher' => 'Fraternité Matin', 'published_on' => '1957-03-12', 'year' => 1957,
        'page' => 'p. 3', 'url' => 'https://example.test/fratmat-1957',
    ]);

    $response = $this->getJson('/api/v1/articles/felix-houphouet-boigny')->assertOk();

    expect($response->json('data.press.*.publisher'))->toBe(['Fraternité Matin', 'AFP'])
        ->and($response->json('data.press.*.published_on'))->toBe(['1957-03-12', '1993-12-07'])
        ->and($response->json('data.press.0.page'))->toBe('p. 3')
        ->and($response->json('data.press.1.archive_url'))->toBe('https://web.archive.org/web/1993/example.test/afp')
        ->and($response->json('data.press.1.excerpt'))->toBe('Le président est mort à Yamoussoukro.')
        // `references` reste dans l'ordre des appels `[n]`, presse comprise.
        ->and($response->json('data.references.*.position'))->toBe([1, 2, 3])
        ->and($response->json('data.references.*.kind'))->toBe(['PRESS', 'WEB', 'PRESS'])
        ->and($response->json('data.references.0.published_on'))->toBe('1993-12-07')
        ->and($response->json('data.references.0.archive_url'))->toBe('https://web.archive.org/web/1993/example.test/afp');
});

it('renvoie une liste de presse vide quand l’article n’a que des documents', function () {
    $article = pressApiArticle();
    $article->references()->create([
        'position' => 1, 'kind' => 'REPORT', 'title' => 'RGPH 2021',
        'publisher' => 'ANStat', 'year' => 2022, 'url' => 'https://example.test/rgph.pdf',
    ]);

    $response = $this->getJson('/api/v1/articles/felix-houphouet-boigny')->assertOk();

    expect($response->json('data.press'))->toBe([])
        ->and($response->json('data.references.0.kind'))->toBe(ReferenceKind::REPORT->value)
        ->and($response->json('data.references.0.published_on'))->toBeNull();
});
