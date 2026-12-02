<?php

use App\Enums\ReferenceKind;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Jalons de presse au panneau — séance 151.
 *
 * Un jalon n'est pas une source comme les autres : il nomme son journal et
 * porte sa date de parution exacte. Ces cas suivent le parcours réel d'un
 * membre de la rédaction (session du panneau, formulaire HTML, puis lecture
 * de ce que la base a retenu), comme les autres tests du panneau.
 */

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function pressArticle(array $overrides = []): array
{
    return [
        'title' => 'Félix Houphouët-Boigny',
        'summary' => 'Médecin et homme d’État, premier président de la Côte d’Ivoire.',
        'body' => "## Le RDA\n\nIl fonde le Rassemblement démocratique africain en 1946.\n\nIl dirige le pays de 1960 à 1993.",
        'type' => 'BIOGRAPHY',
        'category_id' => Category::factory()->create()->getKey(),
        ...$overrides,
    ];
}

/** @param  array<string, mixed>  $reference */
function pressWith(array $reference): array
{
    return pressArticle(['references' => [$reference]]);
}

it('enregistre un jalon de presse daté, avec son journal et sa page', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post('/admin/articles', pressWith([
            'kind' => 'PRESS',
            'title' => 'Le leader du RDA devant la commission',
            'publisher' => 'Fraternité Matin',
            'published_on' => '1957-03-12',
            'page' => 'p. 3',
            'url' => 'https://example.test/rda-1957',
            'excerpt' => 'Le député a défendu la loi-cadre devant la commission.',
        ]))
        ->assertRedirect();

    $article = Article::query()->where('title', 'Félix Houphouët-Boigny')->firstOrFail();
    $reference = $article->references()->firstOrFail();

    expect($reference->kind)->toBe(ReferenceKind::PRESS)
        ->and($reference->publisher)->toBe('Fraternité Matin')
        ->and($reference->published_on?->toDateString())->toBe('1957-03-12')
        // L'année est déduite de la date exacte : la bibliothèque et la liste
        // publique gardent un tri lisible.
        ->and($reference->year)->toBe(1957)
        ->and($reference->page)->toBe('p. 3')
        ->and($reference->excerpt)->toContain('loi-cadre');
});

it('refuse un jalon de presse sans date exacte', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->from('/admin/articles/create')
        ->post('/admin/articles', pressWith([
            'kind' => 'PRESS',
            'title' => 'Une dépêche sans date',
            'publisher' => 'AIP',
        ]))
        ->assertRedirect('/admin/articles/create')
        ->assertSessionHasErrors([
            'references.0.published_on' => 'Un jalon de presse porte sa date de parution exacte.',
        ]);

    expect(Article::query()->count())->toBe(0);
});

it('refuse un jalon de presse qui ne nomme pas son journal', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->from('/admin/articles/create')
        ->post('/admin/articles', pressWith([
            'kind' => 'PRESS',
            'title' => 'Un article anonyme',
            'published_on' => '1993-12-07',
        ]))
        ->assertRedirect('/admin/articles/create')
        ->assertSessionHasErrors([
            'references.0.publisher' => 'Un jalon de presse nomme son journal.',
        ]);

    expect(Article::query()->count())->toBe(0);
});

it('refuse une parution datée dans le futur', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->from('/admin/articles/create')
        ->post('/admin/articles', pressWith([
            'kind' => 'PRESS',
            'title' => 'Une parution à venir',
            'publisher' => 'Fraternité Matin',
            'published_on' => now()->addDay()->toDateString(),
        ]))
        ->assertRedirect('/admin/articles/create')
        ->assertSessionHasErrors(['references.0.published_on' => 'Une parution ne peut pas être datée dans le futur.']);
});

it('refuse un registre de source inconnu', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->from('/admin/articles/create')
        ->post('/admin/articles', pressWith([
            'kind' => 'TELEVISION',
            'title' => 'Un registre inventé',
        ]))
        ->assertRedirect('/admin/articles/create')
        ->assertSessionHasErrors(['references.0.kind' => 'Ce registre de source n’existe pas.']);
});

it('accepte une source ordinaire sans date exacte', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post('/admin/articles', pressWith([
            'kind' => 'REPORT',
            'title' => 'Recensement général de la population 2021',
            'publisher' => 'ANStat',
            'year' => 2022,
            'url' => 'https://example.test/rgph-2021.pdf',
        ]))
        ->assertRedirect();

    $reference = Article::query()->firstOrFail()->references()->firstOrFail();

    expect($reference->kind)->toBe(ReferenceKind::REPORT)
        ->and($reference->published_on)->toBeNull()
        ->and($reference->year)->toBe(2022);
});

it('affiche les jalons de presse à part dans la fiche du panneau', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create(['title' => 'Grand-Bassam']);

    $article->references()->create([
        'position' => 1, 'kind' => 'PRESS', 'title' => 'La capitale abandonnée',
        'publisher' => 'Le Monde', 'published_on' => '1934-01-20',
    ]);
    $article->references()->create([
        'position' => 2, 'kind' => 'WEB', 'title' => 'Notice', 'url' => 'https://example.test/notice',
    ]);

    $this->actingAs($editor)
        ->get(route('admin.articles.show', $article))
        ->assertOk()
        ->assertSee('Presse (1)')
        ->assertSee('20/01/1934')
        ->assertSee('La capitale abandonnée');
});

it('fixe les seuils de couverture décidés : trois jalons par biographie, deux ailleurs', function () {
    expect(config('press.minimum.BIOGRAPHY'))->toBe(3)
        ->and(config('press.minimum.REGION'))->toBe(2)
        ->and(config('press.minimum.INSTITUTION'))->toBe(2)
        ->and(config('press.minimum.TOPIC'))->toBe(2)
        ->and(config('press.years'))->toBe(2)
        // La couverture de presse reste une mesure à part : seuls dix articles
        // sur 479 portent leurs jalons (séance 158). La garde de publication
        // active, elle, vérifie les pages précises.
        ->and(config('press.guard_publication'))->toBeTrue();
});
