<?php

use App\Console\Commands\CheckArticleSources;
use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Support\SourceChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Contrôle des adresses : la commande teste les références publiées, classe
 * les réponses et écrit la date du dernier contrôle. Le récupérateur est
 * remplacé par une doublure : aucun test ne sort sur le réseau.
 */
uses(RefreshDatabase::class);

/**
 * @param  Closure(string): array{status: int|null, error: string|null}  $fetcher
 */
function fakeSourceChecker(Closure $fetcher): void
{
    app()->instance(SourceChecker::class, new SourceChecker($fetcher));
}

function makeCheckedArticle(string $slug, ArticleStatus $status = ArticleStatus::PUBLISHED, array $urls = []): Article
{
    $author = User::query()->create([
        'name' => 'Rédaction test',
        'email' => 'controle-'.Str::random(6).'@ivoirepedia.test',
        'password_hash' => 'hash',
        'role' => 'EDITOR',
        'email_verified_at' => now(),
    ]);

    $category = Category::query()->firstOrCreate(
        ['slug' => 'societe'],
        ['name' => 'Société', 'position' => 0],
    );

    $article = Article::query()->create([
        'title' => ucfirst($slug),
        'slug' => $slug,
        'summary' => 'Résumé de test.',
        'content' => ['ops' => [['insert' => "Un paragraphe.\n"]]],
        'type' => ArticleType::BIOGRAPHY,
        'status' => $status,
        'author_id' => $author->id,
        'category_id' => $category->id,
        'published_at' => $status === ArticleStatus::PUBLISHED ? now()->subDay() : null,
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

it('teste les adresses publiées et enregistre la date du dernier contrôle', function () {
    Storage::fake('local');

    makeCheckedArticle('alpha', urls: ['https://exemple.test/a', 'https://exemple.test/b']);
    makeCheckedArticle('beta', urls: ['https://exemple.test/a']);
    // Un brouillon n'entre pas dans le contrôle.
    makeCheckedArticle('brouillon', ArticleStatus::DRAFT, ['https://exemple.test/morte']);

    $tested = [];
    fakeSourceChecker(function (string $url) use (&$tested): array {
        $tested[] = $url;

        return ['status' => 200, 'error' => null];
    });

    $this->artisan('articles:check-sources', ['--pause' => 0])
        ->expectsOutputToContain('2 adresse(s) testée(s) sur 3 référence(s) et 2 article(s)')
        ->assertSuccessful();

    expect($tested)->toBe(['https://exemple.test/a', 'https://exemple.test/b'])
        ->and(Storage::disk('local')->exists(CheckArticleSources::REPORT))->toBeTrue();

    /** @var array<string, mixed> $report */
    $report = json_decode((string) Storage::disk('local')->get(CheckArticleSources::REPORT), true);

    expect($report['checked_on'])->toBe(now()->toDateString())
        ->and($report['urls'])->toBe(2)
        ->and($report['articles'])->toBe(2)
        ->and($report['references'])->toBe(3)
        ->and($report['results'])->toBe(['ok' => 2, 'blocked' => 0, 'unavailable' => 0, 'unreachable' => 0])
        ->and($report['problems'])->toBe([]);
});

it('distingue une adresse morte d’une adresse refusée aux robots', function () {
    Storage::fake('local');

    makeCheckedArticle('gamma', urls: [
        'https://exemple.test/vivante',
        'https://exemple.test/morte',
        'https://exemple.test/bloquee',
    ]);

    fakeSourceChecker(fn (string $url): array => match (true) {
        str_contains($url, 'morte') => ['status' => 404, 'error' => null],
        str_contains($url, 'bloquee') => ['status' => 403, 'error' => null],
        default => ['status' => 200, 'error' => null],
    });

    $this->artisan('articles:check-sources', ['--pause' => 0])
        // Une adresse morte est nommée avec son code et l'article qui l'emploie.
        ->expectsOutputToContain('unavailable 404 — https://exemple.test/morte (gamma)')
        // Le refus 403 n'est pas compté comme une adresse morte.
        ->expectsOutputToContain('blocked 403 — https://exemple.test/bloquee (gamma)')
        ->assertSuccessful();

    /** @var array<string, mixed> $report */
    $report = json_decode((string) Storage::disk('local')->get(CheckArticleSources::REPORT), true);

    expect($report['results'])->toBe(['ok' => 1, 'blocked' => 1, 'unavailable' => 1, 'unreachable' => 0])
        ->and($report['problems'])->toHaveCount(2)
        // Le refus 403 ne passe pas pour une adresse morte.
        ->and($report['problems'][0])->toMatchArray([
            'url' => 'https://exemple.test/bloquee',
            'verdict' => 'blocked',
            'status' => 403,
        ])
        // L'adresse morte dit quel article l'emploie, pour pouvoir la remplacer.
        ->and($report['problems'][1])->toMatchArray([
            'url' => 'https://exemple.test/morte',
            'verdict' => 'unavailable',
            'status' => 404,
            'references' => 1,
            'articles' => ['gamma'],
        ]);
});

it('reprend une adresse limitée en débit au lieu de la déclarer morte', function () {
    Storage::fake('local');

    makeCheckedArticle('delta', urls: ['https://exemple.test/lente']);

    $calls = 0;
    fakeSourceChecker(function (string $url) use (&$calls): array {
        $calls++;

        return $calls === 1
            ? ['status' => 429, 'error' => null]
            : ['status' => 200, 'error' => null];
    });

    $this->artisan('articles:check-sources', ['--pause' => 0])
        ->expectsOutputToContain('1 joignable(s), 0 refusée(s) aux robots, 0 indisponible(s), 0 sans réponse')
        ->assertSuccessful();

    expect($calls)->toBe(2);

    /** @var array<string, mixed> $report */
    $report = json_decode((string) Storage::disk('local')->get(CheckArticleSources::REPORT), true);

    expect($report['results']['ok'])->toBe(1)
        ->and($report['problems'])->toBe([]);
});

it('relit la date du dernier contrôle sans sortir sur le réseau', function () {
    Storage::fake('local');
    Storage::disk('local')->put(CheckArticleSources::REPORT, json_encode([
        'checked_at' => '2026-12-10T14:32:00+00:00',
        'checked_on' => '2026-12-10',
        'articles' => 492,
        'references' => 990,
        'urls' => 876,
        'results' => ['ok' => 817, 'blocked' => 53, 'unavailable' => 0, 'unreachable' => 6],
        'problems' => [],
    ]));

    fakeSourceChecker(function (string $url): array {
        throw new RuntimeException('La relecture ne doit rien tester.');
    });

    $this->artisan('articles:check-sources --show')
        ->expectsOutputToContain('Dernier contrôle : 2026-12-10T14:32:00+00:00 — 876 adresse(s) : 817 joignable(s), 53 refusée(s) aux robots, 0 indisponible(s), 6 sans réponse')
        ->assertSuccessful();
});

it('dit qu’aucun contrôle n’est enregistré', function () {
    Storage::fake('local');

    $this->artisan('articles:check-sources --show')
        ->expectsOutputToContain('Aucun contrôle enregistré')
        ->assertSuccessful();
});
