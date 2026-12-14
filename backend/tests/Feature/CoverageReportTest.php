<?php

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Support\CoverageReport;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Rapprochement du référentiel et des articles publiés : une cible couverte,
 * une cible manquante, et le mauvais territoire qui ne doit pas compter.
 */
uses(RefreshDatabase::class);

/**
 * @return array<int, array<string, mixed>>
 */
function coverageTargets(): array
{
    return [
        ['key' => 'abidjan', 'label' => 'Abidjan', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'abidjan'],
        ['key' => 'bas-sassandra', 'label' => 'Bas-Sassandra', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'bas-sassandra'],
        ['key' => 'nawa', 'label' => 'Nawa', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'bas-sassandra'],
        ['key' => 'kolo-toure', 'label' => 'Kolo Touré', 'kind' => 'person', 'category' => 'personnalites'],
    ];
}

function coverageArticle(
    string $slug,
    ArticleType $type,
    ?string $level = null,
    string $categorySlug = 'geographie',
    ArticleStatus $status = ArticleStatus::PUBLISHED,
): Article {
    $category = Category::query()->firstOrCreate(
        ['slug' => $categorySlug],
        ['name' => ucfirst($categorySlug), 'position' => 0],
    );

    $factory = $status === ArticleStatus::PUBLISHED
        ? Article::factory()->published()
        : Article::factory()->state(['status' => $status, 'published_at' => null]);

    return $factory->create([
        'slug' => $slug,
        'type' => $type,
        'infobox' => $level === null ? null : ['level' => $level],
        'category_id' => $category->id,
        'author_id' => User::factory()->editor()->create()->id,
    ]);
}

it('compte une cible couverte et liste les manquantes', function () {
    coverageArticle('abidjan', ArticleType::REGION, 'DISTRICT');

    $report = (new CoverageReport(coverageTargets()))->build();

    expect($report['targets'])->toBe(4)
        ->and($report['published'])->toBe(1)
        ->and($report['missing'])->toBe(3)
        ->and($report['percent'])->toBe(25.0)
        ->and(array_column($report['gaps'], 'key'))->toBe(['bas-sassandra', 'nawa', 'kolo-toure'])
        ->and($report['gaps'][0])->toMatchArray([
            'label' => 'Bas-Sassandra',
            'level' => 'DISTRICT',
            'district_name' => 'Bas-Sassandra',
        ])
        ->and($report['domains'])->toHaveCount(2)
        ->and($report['domains'][0])->toMatchArray([
            'kind' => 'territory',
            'label' => 'Territoires',
            'targets' => 3,
            'published' => 1,
            'missing' => 2,
            'percent' => 33.3,
        ])
        ->and($report['domains'][1])->toMatchArray(['kind' => 'person', 'label' => 'Personnalités'])
        // Le district le plus incomplet passe en tête.
        ->and($report['districts'][0])->toMatchArray([
            'slug' => 'bas-sassandra',
            'name' => 'Bas-Sassandra',
            'targets' => 2,
            'published' => 0,
            'percent' => 0.0,
        ])
        ->and($report['districts'][1])->toMatchArray([
            'slug' => 'abidjan',
            'targets' => 1,
            'published' => 1,
            'percent' => 100.0,
        ]);
});

it('ne compte pas un article au mauvais niveau de territoire', function () {
    // Bon slug, mauvais niveau : une ville ne couvre pas la région.
    coverageArticle('nawa', ArticleType::REGION, 'CITY');
    // Bon slug et bon niveau, mais mauvais type d'article.
    coverageArticle('bas-sassandra', ArticleType::TOPIC, 'DISTRICT');

    $report = (new CoverageReport(coverageTargets()))->build();

    expect($report['published'])->toBe(0)
        ->and($report['missing'])->toBe(4)
        ->and(array_column($report['gaps'], 'key'))->toContain('nawa', 'bas-sassandra');
});

it('ignore un article non publié', function () {
    coverageArticle('abidjan', ArticleType::REGION, 'DISTRICT', status: ArticleStatus::DRAFT);

    $report = (new CoverageReport(coverageTargets()))->build();

    expect($report['published'])->toBe(0)
        ->and(array_column($report['gaps'], 'key'))->toContain('abidjan');
});

it('rattache une personne à sa catégorie', function () {
    $article = coverageArticle('kolo-toure', ArticleType::BIOGRAPHY, categorySlug: 'sport');

    $report = (new CoverageReport(coverageTargets()))->build();

    expect($report['published'])->toBe(0);

    $personnalites = Category::query()->firstOrCreate(
        ['slug' => 'personnalites'],
        ['name' => 'Personnalités', 'position' => 0],
    );
    $article->update(['category_id' => $personnalites->id]);

    $report = (new CoverageReport(coverageTargets()))->build();

    expect($report['published'])->toBe(1)
        ->and(array_column($report['gaps'], 'key'))->not->toContain('kolo-toure');
});

it('ignore une cible sans slug ou sans domaine connu', function () {
    $report = (new CoverageReport([
        ['key' => '', 'kind' => 'territory', 'level' => 'DISTRICT'],
        ['key' => 'sans-domaine', 'kind' => 'inconnu'],
    ]))->build();

    expect($report['targets'])->toBe(0)
        ->and($report['percent'])->toBe(0.0)
        ->and($report['gaps'])->toBe([]);
});
