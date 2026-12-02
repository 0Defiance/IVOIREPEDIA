<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Garde de publication — séance 158.
 *
 * Les adresses d'accueil sont refusées à la saisie par le formulaire ; la
 * garde les refuse aussi au moment de publier, parce que la publication
 * repasse par `ArticleService::assertPublishable` (restauration comprise).
 * Chaque cas suit le parcours réel : la route de transition du panneau.
 */
uses(RefreshDatabase::class);

function guardArticle(User $author, array $attributes = []): Article
{
    return Article::factory()->by($author)->create($attributes);
}

function guardPublish(Article $article)
{
    return test()->post(route('admin.articles.transition', $article), ['action' => 'publish']);
}

it('publie un article dont les sources renvoient à des pages précises', function () {
    $editor = User::factory()->editor()->create();
    $article = guardArticle(User::factory()->contributor()->create(), [
        'status' => ArticleStatus::APPROVED,
        'published_at' => null,
    ]);
    $article->references()->create([
        'position' => 1, 'kind' => 'WEB', 'title' => 'RGPH 2021, résultats globaux',
        'publisher' => 'INS', 'year' => 2022, 'url' => 'https://example.test/rgph-2021.pdf',
    ]);
    $article->references()->create([
        'position' => 2, 'kind' => 'PRESS', 'title' => 'Le recensement',
        'publisher' => 'Fraternité Matin', 'published_on' => '2022-06-15',
        'url' => 'https://example.test/articles/recensement',
    ]);

    $this->actingAs($editor);

    guardPublish($article)->assertRedirect(route('admin.articles.show', $article));

    expect($article->refresh()->status)->toBe(ArticleStatus::PUBLISHED)
        ->and($article->published_at)->not->toBeNull();
});

it('refuse de publier une source qui pointe vers l’accueil d’un site', function () {
    $editor = User::factory()->editor()->create();
    $article = guardArticle(User::factory()->contributor()->create(), [
        'status' => ArticleStatus::APPROVED,
        'published_at' => null,
    ]);
    $article->references()->create([
        'position' => 1, 'kind' => 'WEB', 'title' => 'Site officiel',
        'url' => 'https://example.test',
    ]);

    $this->actingAs($editor);

    guardPublish($article)->assertSessionHas('error');

    expect($article->refresh()->status)->toBe(ArticleStatus::APPROVED)
        ->and($article->published_at)->toBeNull()
        ->and($article->versions()->count())->toBe(0);
});

it('refuse de publier une copie archivée qui pointe vers l’accueil d’un site', function () {
    $editor = User::factory()->editor()->create();
    $article = guardArticle(User::factory()->contributor()->create(), [
        'status' => ArticleStatus::APPROVED,
        'published_at' => null,
    ]);
    $article->references()->create([
        'position' => 1, 'kind' => 'WEB', 'title' => 'Une page précise',
        'url' => 'https://example.test/page-precise',
        'archive_url' => 'https://archive.example.test/',
    ]);

    $this->actingAs($editor);

    guardPublish($article)->assertSessionHas('error');

    expect($article->refresh()->status)->toBe(ArticleStatus::APPROVED)
        ->and($article->published_at)->toBeNull()
        ->and($article->versions()->count())->toBe(0);
});

it('refuse de publier une image dont la source pointe vers l’accueil d’un site', function () {
    $editor = User::factory()->editor()->create();
    $article = guardArticle(User::factory()->contributor()->create(), [
        'status' => ArticleStatus::APPROVED,
        'published_at' => null,
    ]);
    $article->references()->create([
        'position' => 1, 'kind' => 'WEB', 'title' => 'RGPH 2021',
        'url' => 'https://example.test/rgph-2021.pdf',
    ]);
    $article->forceFill([
        'cover_image_url' => 'https://example.test/image.png',
        'cover_image_alt' => 'Une carte du recensement',
        'cover_image_source_url' => 'https://commons.example.test',
    ])->save();

    $this->actingAs($editor);

    guardPublish($article)->assertSessionHas('error');

    expect($article->refresh()->status)->toBe(ArticleStatus::APPROVED)
        ->and($article->published_at)->toBeNull()
        ->and($article->versions()->count())->toBe(0);
});

it('revérifie les pages précises en restaurant un article archivé', function () {
    $admin = User::factory()->admin()->create();
    $article = guardArticle(User::factory()->contributor()->create(), [
        'status' => ArticleStatus::ARCHIVED,
        'published_at' => null,
    ]);
    $article->references()->create([
        'position' => 1, 'kind' => 'WEB', 'title' => 'Site officiel',
        'url' => 'https://example.test',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.articles.transition', $article), ['action' => 'restore'])
        ->assertSessionHas('error');

    expect($article->refresh()->status)->toBe(ArticleStatus::ARCHIVED);
});
