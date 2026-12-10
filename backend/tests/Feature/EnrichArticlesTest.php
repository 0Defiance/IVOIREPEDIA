<?php

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Enums\ReferenceKind;
use App\Models\Article;
use App\Models\ArticleVersion;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\PublicContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

/**
 * Enrichissement : les articles existants reçoivent les effectifs du RGPH et
 * des références vérifiées, sans doublon et sans perdre leurs sources propres.
 */
uses(RefreshDatabase::class);

function makeEnrichedArticle(string $slug, array $infobox = [], array $reference = []): Article
{
    $author = User::query()->create([
        'name' => 'Rédaction test',
        'email' => 'redaction-'.Str::random(6).'@ivoirepedia.test',
        'password_hash' => 'hash',
        'role' => 'EDITOR',
        'email_verified_at' => now(),
    ]);

    $category = Category::query()->firstOrCreate(
        ['slug' => 'geographie'],
        ['name' => 'Géographie', 'position' => 0],
    );

    $article = Article::query()->create([
        'title' => ucfirst($slug),
        'slug' => $slug,
        'summary' => 'Résumé de test.',
        'content' => ['ops' => [['insert' => "Un paragraphe.\n"]]],
        'infobox' => $infobox,
        'type' => ArticleType::REGION,
        'status' => ArticleStatus::PUBLISHED,
        'author_id' => $author->id,
        'category_id' => $category->id,
        'published_at' => now()->subDay(),
    ]);

    if ($reference !== []) {
        $article->references()->create($reference);
    }

    return $article;
}

it('complète la population et ajoute les références vérifiées', function () {
    $bouake = makeEnrichedArticle('bouake', ['level' => 'DEPARTMENT', 'languages' => ['Français']]);

    $this->artisan('articles:enrich-sources')->assertSuccessful();

    $bouake->refresh();

    expect(data_get($bouake->infobox, 'population'))->toBe(832371)
        ->and(data_get($bouake->infobox, 'populationYear'))->toBe(2021)
        // L'effectif communal impose l'étiquette « ville »…
        ->and(data_get($bouake->infobox, 'level'))->toBe('CITY')
        // …et les autres clés restent intactes.
        ->and(data_get($bouake->infobox, 'languages'))->toBe(['Français'])
        ->and($bouake->references()->count())->toBe(1)
        ->and($bouake->references()->first()->url)
        ->toBe('https://plan.gouv.ci/uploads/publications/RGPH2021-RESULTATS-GLOBAUX-VF.pdf');
});

it('remplace l’ancienne référence ins.ci et reste idempotente', function () {
    $abidjan = makeEnrichedArticle('abidjan', ['population' => 6321017], [
        'position' => 1,
        'kind' => 'OTHER',
        'title' => "Recensement général de la population et de l'habitat (RGPH) 2021",
        'publisher' => 'INS',
        'year' => 2022,
        'url' => 'https://www.ins.ci',
    ]);

    $this->artisan('articles:enrich-sources')->assertSuccessful();
    $this->artisan('articles:enrich-sources')->assertSuccessful();

    $urls = $abidjan->references()->pluck('url')->all();

    expect($urls)->toBe([
        'https://plan.gouv.ci/uploads/publications/RGPH2021-RESULTATS-GLOBAUX-VF.pdf',
    ]);
});

it('conserve une référence éditoriale déjà présente', function () {
    $cacao = makeEnrichedArticle('le-cacao-en-cote-d-ivoire', [], [
        'position' => 1,
        'kind' => 'REPORT',
        'title' => 'Rapport annuel du Conseil café-cacao',
        'publisher' => 'Conseil café-cacao',
        'year' => 2024,
        'url' => 'https://example.test/rapport',
    ]);

    $this->artisan('articles:enrich-sources')->assertSuccessful();

    expect($cacao->references()->count())->toBe(2)
        ->and($cacao->references()->pluck('title')->all())
        ->toContain('Rapport annuel du Conseil café-cacao');
});

it('publie des articles de fond, pas des notices', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PublicContentSeeder::class);

    $words = function (string $slug): int {
        $article = Article::query()->where('slug', $slug)->firstOrFail();
        $text = collect($article->content['ops'])->pluck('insert')->implode(' ');

        return count(preg_split('/\s+/u', trim($text)) ?: []);
    };

    $abidjan = Article::query()->where('slug', 'abidjan')->firstOrFail();
    $headings = collect($abidjan->content['ops'])
        ->filter(fn (array $op): bool => ($op['attributes']['header'] ?? null) === 2)
        ->count();

    expect($words('abidjan'))->toBeGreaterThan(650)
        ->and($headings)->toBeGreaterThanOrEqual(7)
        ->and($words('bouake'))->toBeGreaterThan(300)
        ->and($words('korhogo'))->toBeGreaterThan(300)
        ->and(data_get(
            Article::query()->where('slug', 'bouake')->firstOrFail()->infobox,
            'population',
        ))->toBe(832371);

    // Aucun article ne reste une notice : trois sections et 150 mots au moins.
    $thin = Article::query()->get()->filter(function (Article $article) {
        $ops = collect($article->content['ops']);
        $text = $ops->pluck('insert')->implode(' ');
        $sections = $ops->filter(
            fn (array $op): bool => ($op['attributes']['header'] ?? null) === 2,
        )->count();

        return count(preg_split('/\s+/u', trim($text)) ?: []) < 150 || $sections < 3;
    })->pluck('slug')->all();

    expect($thin)->toBe([]);

    // Chaque article s'appuie sur au moins une source, et chaque appel [n]
    // pointe vers une référence existante.
    $problems = Article::query()->with('references')->get()->flatMap(function (Article $article) {
        $ops = collect($article->content['ops']);
        $text = $ops->pluck('insert')->implode(' ');
        preg_match_all('/\[(\d{1,3})\]/', $text, $matches);
        $numbers = array_map('intval', $matches[1]);
        $count = $article->references->count();
        $issues = [];

        if ($count === 0) {
            $issues[] = 'sans référence';
        }

        if ($numbers !== [] && max($numbers) > $count) {
            $issues[] = sprintf('appel [%d] sans référence', max($numbers));
        }

        return $issues === [] ? [] : [$article->slug.' : '.implode(', ', $issues)];
    })->values()->all();

    expect($problems)->toBe([]);
});

it('remplace une notice par son dossier rédigé et garde l’ancien corps en version', function () {
    $article = makeEnrichedArticle('monique-seka');
    $before = $article->content;

    $this->artisan('articles:enrich-sources')->assertSuccessful();

    $article->refresh();
    $text = collect($article->content['ops'])->pluck('insert')->implode(' ');
    $words = count(preg_split('/\s+/u', trim($text)) ?: []);
    $headings = collect($article->content['ops'])
        ->filter(fn (array $op): bool => ($op['attributes']['header'] ?? null) === 2)
        ->count();

    expect($words)->toBeGreaterThan(500)
        ->and($headings)->toBeGreaterThanOrEqual(5)
        ->and($article->current_version)->toBe(1)
        ->and($article->versions()->count())->toBe(1)
        ->and(ArticleVersion::hashContent($article->versions()->first()->content))
        ->toBe(ArticleVersion::hashContent($before))
        ->and($article->references()->count())->toBeGreaterThanOrEqual(6);

    // Deuxième passage : le corps est identique, aucune version de plus.
    $this->artisan('articles:enrich-sources')->assertSuccessful();

    expect($article->refresh()->current_version)->toBe(1)
        ->and($article->versions()->count())->toBe(1);
});

it('applique une adresse corrigée même quand le corps est déjà à jour', function () {
    $article = makeEnrichedArticle('salomon-kalou');

    $this->artisan('articles:enrich-sources')->assertSuccessful();
    $article->refresh();

    expect($article->current_version)->toBe(1)
        ->and($article->versions()->count())->toBe(1);

    // État antérieur : la référence pointe encore l’adresse morte.
    $article->references()->where('url', 'like', '%2007693_FR.pdf')->delete();
    $article->references()->create([
        'position' => 1,
        'kind' => 'OFFICIAL',
        'title' => 'Full Time Report, finale de la Ligue des champions 2012, Bayern Munich 1-1 Chelsea (3-4 aux tirs au but)',
        'publisher' => 'uefa.com',
        'year' => 2012,
        'url' => 'https://www.uefa.com/newsfiles/UCL/2012/2007693_FR.pdf',
    ]);

    $this->artisan('articles:enrich-sources')->assertSuccessful();

    $urls = $article->refresh()->references()->pluck('url')->all();

    expect($urls)->not->toContain('https://www.uefa.com/newsfiles/UCL/2012/2007693_FR.pdf')
        ->and($urls)->toContain('https://web.archive.org/web/2023/https://www.uefa.com/newsfiles/UCL/2012/2007693_FR.pdf')
        ->and($article->current_version)->toBe(1)
        ->and($article->versions()->count())->toBe(1);
});

it('remplace une adresse de référence déclarée morte, une seule fois', function () {
    $article = makeEnrichedArticle('simone-gbagbo');

    $article->references()->create([
        'position' => 1,
        'kind' => 'WEB',
        'title' => 'Cour pénale internationale — Côte d’Ivoire',
        'publisher' => 'CPI',
        'url' => 'https://www.icc-cpi.int/fr/cote-divoire',
    ]);

    $this->artisan('articles:enrich-sources')->assertSuccessful();

    $urls = $article->refresh()->references()->pluck('url')->all();

    expect($urls)->not->toContain('https://www.icc-cpi.int/fr/cote-divoire')
        ->and($urls)->toContain('https://www.icc-cpi.int/fr/situations/cote-divoire');

    // Deuxième passage : l’adresse d’origine n’existe plus, rien ne bouge.
    $this->artisan('articles:enrich-sources')->assertSuccessful();

    $urls = $article->refresh()->references()->pluck('url')->all();

    expect(array_count_values($urls)['https://www.icc-cpi.int/fr/situations/cote-divoire'])->toBe(1)
        ->and($urls)->not->toContain('https://www.icc-cpi.int/fr/cote-divoire');
});

it('signale en simulation les règles de réparation qui ne trouvent rien', function () {
    $article = makeEnrichedArticle('simone-gbagbo');

    $article->references()->create([
        'position' => 1,
        'kind' => 'WEB',
        'title' => 'Cour pénale internationale — Côte d’Ivoire',
        'publisher' => 'CPI',
        'url' => 'https://www.icc-cpi.int/fr/cote-divoire',
    ]);

    $this->artisan('articles:enrich-sources --dry-run --report-unused')
        ->expectsOutputToContain('règle(s) sans référence')
        // La règle de l'UNESCO ne trouve rien et sa cible est absente : elle est signalée.
        ->expectsOutputToContain('https://ich.unesco.org/fr/etat-partie/cote-divoire-CI — cible absente aussi, règle sans effet')
        // La règle de la CPI trouve sa référence : elle n'est pas signalée.
        ->doesntExpectOutputToContain('⚠ https://www.icc-cpi.int/fr/cote-divoire')
        ->assertSuccessful();
});

it('remplace une même adresse par une page différente selon l’article', function () {
    $coupe = makeEnrichedArticle('le-coupe-decale');
    $zouglou = makeEnrichedArticle('le-zouglou');

    foreach ([$coupe, $zouglou] as $article) {
        $article->references()->create([
            'position' => 1,
            'kind' => 'OTHER',
            'title' => 'Archives musique',
            'url' => 'https://www.rfi.fr/fr/musique',
        ]);
    }

    $this->artisan('articles:enrich-sources')->assertSuccessful();

    $coupeUrl = $coupe->refresh()->references()->pluck('url')->all();
    $zouglouUrl = $zouglou->refresh()->references()->pluck('url')->all();

    expect($coupeUrl)->toContain('https://www.rfi.fr/fr/musique/20210108-coup%C3%A9-d%C3%A9cal%C3%A9-tempo-sulfureux')
        ->and($coupeUrl)->not->toContain('https://www.rfi.fr/fr/musique')
        ->and($zouglouUrl)->toContain('https://www.rfi.fr/fr/afrique/20201213-c%C3%B4te-d-ivoire-une-grande-f%C3%AAte-pour-c%C3%A9l%C3%A9brer-les-trente-ans-du-zouglou')
        ->and($zouglouUrl)->not->toContain('https://www.rfi.fr/fr/musique');
});

it('reprend la monographie de sa région depuis cities-monographs.php', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PublicContentSeeder::class);

    /** @var array{regions: array<string, array{title: string, url: string}>, articles: array<string, string>} $monographs */
    $monographs = require database_path('data/cities-monographs.php');

    expect($monographs['articles'])->toHaveCount(6);

    foreach ($monographs['articles'] as $slug => $region) {
        $references = Article::query()->where('slug', $slug)->firstOrFail()->references()->get();
        $monograph = $references->firstWhere('url', $monographs['regions'][$region]['url']);

        expect($monograph)->not->toBeNull()
            ->and($monograph->kind)->toBe(ReferenceKind::REPORT)
            ->and($monograph->title)->toBe($monographs['regions'][$region]['title']);
    }
});
