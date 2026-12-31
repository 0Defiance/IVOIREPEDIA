<?php

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Models\Article;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PersonalitiesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Biographies des ministres de la République de Côte d'Ivoire.
 *
 * Le groupe `ministres` complète `personalities.php` avec les personnes
 * ayant exercé une fonction ministérielle dans les gouvernements ivoiriens
 * depuis le premier gouvernement Houphouët-Boigny (30 avril 1959).
 */
uses(RefreshDatabase::class);

/** @return array<int, array<string, mixed>> */
function ministersData(): array
{
    $groups = require database_path('data/personalities.php');

    return $groups['ministres'];
}

it('publie les 291 biographies de ministres dans leur groupe dédié', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $entries = ministersData();
    $slugs = array_column($entries, 'slug');

    expect($entries)->toHaveCount(291)
        ->and(array_unique($slugs))->toHaveCount(291)
        ->and(Article::query()
            ->whereHas('tags', fn ($query) => $query->where('slug', 'biographies-ministres'))
            ->count())->toBe(291);
});

it('donne à chaque ministre une notice sourcée et son infobox', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $slugs = array_column(ministersData(), 'slug');

    Article::query()->whereIn('slug', $slugs)->each(function (Article $article) {
        expect($article->status)->toBe(ArticleStatus::PUBLISHED)
            ->and($article->type)->toBe(ArticleType::BIOGRAPHY)
            ->and($article->category?->slug)->toBe('personnalites')
            ->and($article->infobox)->toMatchArray([
                'nationalities' => ['Ivoirienne'],
            ])
            ->and($article->infobox['fullName'] ?? '')->not->toBe('')
            ->and($article->references)->not->toBeEmpty()
            ->and(strlen($article->plainText()))->toBeGreaterThan(200)
            ->and($article->plainText())->toContain('Carrière ministérielle');
    });
});

it('sert un ministre historique et un ministre récent sur l’API publique', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $this->getJson('/api/v1/articles/amadou-kone-ministre')
        ->assertOk()
        ->assertJsonPath('data.type_label', 'Biographie')
        ->assertJsonPath('data.infobox.fullName', 'Amadou Koné (homme politique)');

    $this->getJson('/api/v1/articles/sansan-kambile')
        ->assertOk()
        ->assertJsonPath('data.type_label', 'Biographie');
});

it('garde les notices sans Wikipédia hors des liens erronés', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $diawara = Article::query()->where('slug', 'mohamed-diawara')->firstOrFail();
    $diarra = Article::query()->where('slug', 'oumar-diarra')->firstOrFail();

    expect($diawara->plainText())->toContain('ministre du Plan')
        ->and($diawara->references()->where('url', 'like', '%fr.wikipedia.org%')->exists())->toBeFalse()
        ->and($diarra->plainText())->toContain('ministre de l’Industrie et Plan')
        ->and($diarra->references()->where('url', 'like', '%fr.wikipedia.org%')->exists())->toBeFalse()
        ->and(Article::query()->where('slug', 'raphael-saller')->exists())->toBeFalse()
        ->and(Article::query()->where('slug', 'clarisse-kayo-mahi')->exists())->toBeFalse();
});

it('porte les crédits des portraits officiels sous licence ouverte gouv.ci', function () {
    $images = require database_path('data/article-images.php');
    $officiels = array_filter(
        $images,
        fn (array $image) => ($image['license'] ?? null) === 'Licence ouverte gouv.ci',
    );

    expect($officiels)->toHaveCount(30);

    foreach ($officiels as $slug => $image) {
        expect($image['credit'])->toBe('Pôle de production photographique des services gouvernementaux')
            ->and($image['url'])->toStartWith('https://ivoirepedia.alwaysdata.net/images/portraits/')
            ->and($image['page'])->toContain('.gouv.ci/');
    }

    expect($images['yacouba-hien-sie']['license'])->toBe('Licence ouverte gouv.ci')
        ->and($images['lancine-gon-coulibaly']['credit'])->toBe('Pôle de production photographique des services gouvernementaux');
});

it('reste idempotent quand on le relance', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    expect(Article::query()->whereHas('tags', fn ($query) => $query->where('slug', 'biographies-ministres'))->count())
        ->toBe(291)
        ->and(Article::query()->where('slug', 'amadou-kone-ministre')->firstOrFail()->references)->not->toBeEmpty();
});
