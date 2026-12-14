<?php

use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\User;
use App\Support\CoverageReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

/**
 * `coverage:report` écrit un rapport daté, et `--show` le relit sans base.
 */
uses(RefreshDatabase::class);

it('écrit le rapport daté et le relit', function () {
    Storage::fake('local');

    $author = User::factory()->editor()->create();

    Article::factory()->published()->create([
        'slug' => 'abidjan',
        'type' => ArticleType::REGION,
        'infobox' => ['level' => 'DISTRICT'],
        'author_id' => $author->id,
    ]);

    $this->artisan('coverage:report')
        ->expectsOutputToContain('Couverture : 1 cible(s) couverte(s) sur 45 (2.2 %)')
        ->expectsOutputToContain('Rapport enregistré')
        ->assertSuccessful();

    expect(Storage::disk('local')->exists(CoverageReport::PATH))->toBeTrue();

    /** @var array<string, mixed> $report */
    $report = json_decode((string) Storage::disk('local')->get(CoverageReport::PATH), true);

    expect($report['calculated_on'])->toBe(now()->toDateString())
        ->and($report['calculated_at'])->toBeString()
        ->and($report['targets'])->toBe(45)
        ->and($report['published'])->toBe(1)
        ->and($report['missing'])->toBe(44)
        ->and($report['gaps'])->toHaveCount(44);

    $this->artisan('coverage:report --show')
        ->expectsOutputToContain((string) $report['calculated_at'])
        ->expectsOutputToContain('1 cible(s) couverte(s) sur 45')
        ->assertSuccessful();
});

it('dit qu’aucun rapport n’est enregistré', function () {
    Storage::fake('local');

    $this->artisan('coverage:report --show')
        ->expectsOutputToContain('Aucun rapport enregistré')
        ->assertSuccessful();
});
