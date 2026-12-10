<?php

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Support\SourceChecker;
use App\Support\SourceCheckFallback;
use App\Support\SourceCheckReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Déclenchement de secours : le compte n'a pas de `crontab`, donc la
 * planification hebdomadaire ne part pas seule. Quand un auteur ouvre l'écran
 * des sources et que le dernier rapport a plus de sept jours, le contrôle
 * démarre après la réponse. La doublure remplace le réseau.
 */
uses(RefreshDatabase::class);

/**
 * @param  array<int, string>  $urls
 */
function makeFallbackArticle(array $urls): Article
{
    $author = User::query()->create([
        'name' => 'Rédaction test',
        'email' => 'secours-'.Str::random(6).'@ivoirepedia.test',
        'password_hash' => 'hash',
        'role' => 'EDITOR',
        'email_verified_at' => now(),
    ]);

    $category = Category::query()->firstOrCreate(
        ['slug' => 'societe'],
        ['name' => 'Société', 'position' => 0],
    );

    $article = Article::query()->create([
        'title' => 'Article de secours',
        'slug' => 'article-secours-'.Str::lower(Str::random(5)),
        'summary' => 'Résumé de test.',
        'content' => ['ops' => [['insert' => "Un paragraphe.\n"]]],
        'type' => ArticleType::BIOGRAPHY,
        'status' => ArticleStatus::PUBLISHED,
        'author_id' => $author->id,
        'category_id' => $category->id,
        'published_at' => now()->subDay(),
    ]);

    foreach ($urls as $index => $url) {
        $article->references()->create([
            'position' => $index + 1,
            'kind' => 'WEB',
            'title' => 'Source '.($index + 1),
            'url' => $url,
        ]);
    }

    return $article;
}

/** Rapport daté d'il y a `$days` jours, comme la commande l'écrit. */
function storeAgedSourceReport(int $days, string $verdict = 'ok', string $url = 'https://exemple.test/ancienne'): void
{
    Storage::disk('local')->put(SourceCheckReport::PATH, (string) json_encode([
        'checked_at' => now()->subDays($days)->toIso8601String(),
        'checked_on' => now()->subDays($days)->toDateString(),
        'articles' => 492,
        'references' => 990,
        'urls' => 1,
        'results' => [$verdict => 1, 'ok' => 0, 'blocked' => 0, 'unavailable' => 0, 'unreachable' => 0],
        'problems' => [],
        'origin' => $url,
    ]));
}

/** Note une tentative automatique à la date donnée, comme `SourceCheckFallback`. */
function storeSourceAttemptAt(Carbon $when): void
{
    Storage::disk('local')->put(
        SourceCheckFallback::ATTEMPT_PATH,
        (string) json_encode(['attempted_at' => $when->toIso8601String()]),
    );
}

/**
 * @param  Closure(string): array{status: int|null, error: string|null}  $fetcher
 */
function fakeFallbackChecker(Closure $fetcher): void
{
    app()->instance(SourceChecker::class, new SourceChecker($fetcher));
}

it('relance le contrôle quand le dernier rapport a plus de sept jours', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    makeFallbackArticle(['https://exemple.test/neuve']);
    storeAgedSourceReport(10);

    $tested = [];
    fakeFallbackChecker(function (string $url) use (&$tested): array {
        $tested[] = $url;

        return ['status' => 200, 'error' => null];
    });

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertSee('a plus de sept jours');

    // Le contrôle part après la réponse : il a testé l'adresse et réécrit le rapport.
    expect($tested)->toBe(['https://exemple.test/neuve']);

    /** @var array<string, mixed> $report */
    $report = json_decode((string) Storage::disk('local')->get(SourceCheckReport::PATH), true);

    expect($report['checked_on'])->toBe('2026-12-10')
        ->and($report['origin'] ?? null)->toBeNull()
        ->and($report['urls'])->toBe(1)
        ->and(SourceCheckReport::isStale())->toBeFalse()
        ->and(Storage::disk('local')->exists(SourceCheckFallback::ATTEMPT_PATH))->toBeTrue();
});

it('ne relance rien quand le rapport est récent', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    makeFallbackArticle(['https://exemple.test/neuve']);
    storeAgedSourceReport(2);

    fakeFallbackChecker(function (string $url): array {
        throw new RuntimeException('Un rapport récent ne doit pas relancer le contrôle.');
    });

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertDontSee('a plus de sept jours');

    expect(SourceCheckReport::isStale())->toBeFalse()
        ->and(Storage::disk('local')->exists(SourceCheckFallback::ATTEMPT_PATH))->toBeFalse();
});

it('ne relance pas le contrôle deux fois dans la même demi-journée', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    makeFallbackArticle(['https://exemple.test/neuve']);
    storeAgedSourceReport(10);

    // Une tentative d'il y a une heure : le long contrôle a peut-être échoué.
    app(SourceCheckFallback::class)->markAttempt();
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    fakeFallbackChecker(function (string $url): array {
        throw new RuntimeException('La tentative récente doit retenir le contrôle.');
    });

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertDontSee('a plus de sept jours');

    expect(app(SourceCheckFallback::class)->due())->toBeFalse();
});

it('repart après le délai, même si la tentative précédente n’a rien écrit', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    makeFallbackArticle(['https://exemple.test/neuve']);
    storeAgedSourceReport(10);
    app(SourceCheckFallback::class)->markAttempt();

    // Sept heures plus tard : le rapport est toujours périmé, la tentative est vieille.
    $this->travelTo(Carbon::parse('2026-12-10 16:00:00'));

    fakeFallbackChecker(fn (string $url): array => ['status' => 404, 'error' => null]);

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertSee('a plus de sept jours');

    /** @var array<string, mixed> $report */
    $report = json_decode((string) Storage::disk('local')->get(SourceCheckReport::PATH), true);

    expect($report['results']['unavailable'])->toBe(1)
        ->and($report['problems'])->toHaveCount(1)
        ->and($report['problems'][0]['url'])->toBe('https://exemple.test/neuve');
});

it('affiche la date de la dernière tentative automatique', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    storeAgedSourceReport(2);
    storeSourceAttemptAt(Carbon::parse('2026-12-07 09:00:00'));

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertSee('Dernière tentative automatique')
        ->assertSee('7 décembre 2026 à 09:00')
        ->assertSee('le contrôle a écrit son rapport')
        ->assertDontSee('sans rapport écrit');
});

it('signale une tentative plus récente que le rapport, donc sans résultat', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    storeAgedSourceReport(4);
    storeSourceAttemptAt(Carbon::parse('2026-12-09 21:30:00'));

    fakeFallbackChecker(function (string $url): array {
        throw new RuntimeException('Une tentative récente doit retenir le contrôle.');
    });

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertSee('Dernière tentative automatique')
        ->assertSee('9 décembre 2026 à 21:30')
        ->assertSee('sans rapport écrit');
});

it('ne dit rien quand aucune tentative automatique n’a eu lieu', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    storeAgedSourceReport(2);

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin/sources')
        ->assertOk()
        ->assertDontSee('Dernière tentative automatique');
});

it('dit un rapport périmé au-delà de sept jours, pas avant', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    storeAgedSourceReport(6);
    expect(SourceCheckReport::isStale())->toBeFalse();

    storeAgedSourceReport(8);
    expect(SourceCheckReport::isStale())->toBeTrue();

    Storage::disk('local')->delete(SourceCheckReport::PATH);
    expect(SourceCheckReport::isStale())->toBeTrue();
});
