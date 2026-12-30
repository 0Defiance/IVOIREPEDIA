<?php

use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Support\CoverageReport;
use Database\Seeders\CategorySeeder;
use Database\Seeders\TerritoryArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Couverture territoriale : les douze districts et les trente régions
 * manquants reçoivent une fiche publiée, sourcée et illustrée quand une
 * photographie libre vérifiée existe.
 */
uses(RefreshDatabase::class);

/**
 * @return array<string, array<string, mixed>>
 */
function territoryData(): array
{
    /** @var array<string, array<string, mixed>> $territories */
    $territories = require database_path('data/territories.php');

    return $territories;
}

it('publie les 42 fiches de districts et régions avec les effectifs du RGPH 2021', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(TerritoryArticleSeeder::class);

    $territories = territoryData();

    expect(Article::query()->count())->toBe(42);

    foreach ($territories as $slug => $territory) {
        $article = Article::query()->where('slug', $slug)->firstOrFail();

        expect($article->status->value)->toBe('PUBLISHED')
            ->and($article->type)->toBe(ArticleType::REGION)
            ->and($article->title)->toBe($territory['name'])
            ->and($article->summary)->toBe($territory['summary'])
            ->and($article->infobox)->toMatchArray([
                'level' => $territory['level'],
                'population' => $territory['population'],
                'populationYear' => 2021,
            ])
            ->and($article->series)->toBe('territoires')
            ->and($article->plainText())->toContain('Démographie')
            ->and($article->plainText())->toContain('RGPH 2021')
            ->and($article->category?->slug)->toBe('geographie')
            ->and($article->tags->pluck('slug')->all())
            ->toBe([$territory['level'] === 'DISTRICT' ? 'district' : 'region']);
    }

    // Un district et une région : les chiffres viennent du fichier RGPH.
    $nzi = Article::query()->where('slug', 'nzi')->firstOrFail();
    expect($nzi->plainText())->toContain('254 623 habitants')
        ->and($nzi->plainText())->toContain('129 386 hommes')
        ->and($nzi->plainText())->toContain('125 237 femmes');

    $gbokle = Article::query()->where('slug', 'gbokle')->firstOrFail();
    expect($gbokle->plainText())->toContain('460 980 habitants')
        ->and($gbokle->plainText())->toContain('Sassandra');
});

it('cite le RGPH, le décret de découpage, Wikipédia et la monographie quand elle existe', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(TerritoryArticleSeeder::class);

    $district = Article::query()->where('slug', 'bas-sassandra')->firstOrFail();
    expect($district->references)->toHaveCount(3)
        ->and($district->references->pluck('url')->filter()->values()->all())->toContain(
            TerritoryArticleSeeder::CENSUS_URL,
            'https://fr.wikipedia.org/wiki/District_du_Bas-Sassandra',
        )
        ->and($district->references->pluck('title')->all())->toContain(
            'Décret n° 2011-263 du 28 septembre 2011 portant organisation du territoire national en districts et en régions',
        );

    $region = Article::query()->where('slug', 'gbeke')->firstOrFail();
    expect($region->references)->toHaveCount(4)
        ->and($region->references->pluck('url')->filter()->all())->toContain(
            'https://www.anstat.ci/assets/publications/files/File_val_indicateur1767188731.pdf',
        );

    $withoutMonograph = Article::query()->where('slug', 'folon')->firstOrFail();
    expect($withoutMonograph->references)->toHaveCount(3);
});

it('reste idempotent quand on le relance', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(TerritoryArticleSeeder::class);
    $this->seed(TerritoryArticleSeeder::class);

    $article = Article::query()->where('slug', 'gbeke')->firstOrFail();

    expect(Article::query()->count())->toBe(42)
        ->and($article->references)->toHaveCount(4)
        ->and($article->tags)->toHaveCount(1);
});

it('ne réécrit jamais une fiche publiée à la main sur le même sujet', function () {
    $this->seed(CategorySeeder::class);

    $category = Category::query()->where('slug', 'geographie')->firstOrFail();
    $author = User::query()->create([
        'name' => 'Rédaction existante',
        'email' => 'existante-territoire@ivoirepedia.test',
        'password_hash' => 'hash',
        'role' => 'EDITOR',
        'email_verified_at' => now(),
    ]);
    $existing = Article::query()->create([
        'title' => 'Folon',
        'slug' => 'folon',
        'summary' => 'Fiche écrite à la main.',
        'content' => ['ops' => [['insert' => "Texte éditorial existant.\n"]]],
        'type' => ArticleType::REGION,
        'status' => 'PUBLISHED',
        'author_id' => $author->id,
        'category_id' => $category->id,
        'published_at' => now()->subWeek(),
    ]);

    $this->seed(TerritoryArticleSeeder::class);

    expect($existing->refresh()->plainText())->toContain('Texte éditorial existant.')
        ->and(Article::query()->where('slug', 'folon')->firstOrFail()->references)->toHaveCount(0)
        ->and(Article::query()->count())->toBe(42);
});

it('porte la couverture territoriale à 44 cibles sur 45', function () {
    $this->seed(CategorySeeder::class);

    $category = Category::query()->where('slug', 'geographie')->firstOrFail();
    $author = User::query()->create([
        'name' => 'Rédaction test',
        'email' => 'redaction-territoire@ivoirepedia.test',
        'password_hash' => 'hash',
        'role' => 'EDITOR',
        'email_verified_at' => now(),
    ]);

    foreach (['abidjan', 'yamoussoukro'] as $slug) {
        Article::query()->create([
            'title' => ucfirst($slug),
            'slug' => $slug,
            'summary' => 'Fiche existante.',
            'content' => ['ops' => [['insert' => "Fiche existante.\n"]]],
            'type' => ArticleType::REGION,
            'status' => 'PUBLISHED',
            'infobox' => ['level' => 'DISTRICT', 'population' => 1, 'populationYear' => 2021],
            'author_id' => $author->id,
            'category_id' => $category->id,
            'published_at' => now()->subWeek(),
        ]);
    }

    $this->seed(TerritoryArticleSeeder::class);

    $report = CoverageReport::fromFile()->build();

    expect($report['targets'])->toBe(45)
        ->and($report['published'])->toBe(44)
        ->and($report['missing'])->toBe(1);

    // Seule la cible « région de San-Pédro » reste non couverte : le slug
    // appartient déjà à la fiche de la ville, au niveau CITY.
    expect(array_column($report['gaps'], 'key'))->toBe(['san-pedro'])
        ->and($report['gaps'][0]['level'])->toBe('REGION')
        ->and($report['domains'][0])->toMatchArray([
            'kind' => 'territory',
            'targets' => 45,
            'published' => 44,
            'missing' => 1,
        ]);
});

it('illustre les territoires qui ont une photographie libre vérifiée', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(TerritoryArticleSeeder::class);

    $this->artisan('articles:attach-images')->assertSuccessful();

    $gbeke = Article::query()->where('slug', 'gbeke')->firstOrFail();
    expect($gbeke->cover_image_url)->toStartWith('https://')
        ->and($gbeke->cover_image_alt)->toContain('Bouaké')
        ->and($gbeke->cover_image_license)->not->toBeEmpty()
        ->and($gbeke->cover_image_source_url)->toStartWith('https://commons.wikimedia.org/');

    $bafing = Article::query()->where('slug', 'bafing')->firstOrFail();
    expect($bafing->cover_image_url)->toStartWith('https://')
        ->and($bafing->cover_image_alt)->toContain('Touba')
        ->and($bafing->cover_image_credit)->toBe('Gallica - BnF');

    // Ni le Folon ni le Moronou n'ont d'image libre vérifiée : ils restent nus.
    expect(Article::query()->where('slug', 'folon')->firstOrFail()->cover_image_url)->toBeNull()
        ->and(Article::query()->where('slug', 'moronou')->firstOrFail()->cover_image_url)->toBeNull();
});
