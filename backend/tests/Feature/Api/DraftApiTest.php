<?php

use App\Enums\ArticleStatus;
use App\Enums\UserRole;
use App\Models\ApiToken;
use App\Models\Article;
use App\Models\ArticleVersion;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Écriture d'un brouillon depuis l'application Flutter (Sprint 2).
 *
 * Chaque cas passe par la route HTTP réelle, avec un jeton porteur, et lit
 * ensuite la base : c'est le parcours de l'écran `/ecrire`.
 */
uses(RefreshDatabase::class);

function draftPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Le pont de Bondoukou',
        'summary' => 'Un ouvrage qui relie deux rives et deux histoires.',
        'body' => "Premier paragraphe du brouillon, écrit depuis l’application.\n\n## Un pont, deux rives\n\nSecond paragraphe avec un titre de section.",
        'category' => 'histoire',
    ], $overrides);
}

beforeEach(function () {
    Category::factory()->create(['name' => 'Histoire', 'slug' => 'histoire']);
    Category::factory()->create(['name' => 'Territoires', 'slug' => 'territoires']);
});

it('crée un brouillon et le journalise', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);

    $response = $this->withToken(ApiToken::issue($contributor))
        ->postJson('/api/v1/editor/drafts', draftPayload());

    $response->assertCreated()
        ->assertJsonPath('data.status', 'DRAFT')
        ->assertJsonPath('data.lock_version', 0)
        ->assertJsonPath('data.slug', 'le-pont-de-bondoukou')
        ->assertJsonStructure(['data' => ['id', 'title', 'slug', 'status', 'lock_version', 'updated_at']]);

    $article = Article::query()->firstOrFail();

    expect($article->author_id)->toBe($contributor->getKey())
        ->and($article->status)->toBe(ArticleStatus::DRAFT)
        ->and($article->content['ops'])->toHaveCount(3)
        ->and($article->content['ops'][1]['attributes']['header'])->toBe(2)
        ->and($article->actions()->count())->toBe(1);
});

it('met à jour le brouillon et incrémente la version', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);
    $token = ApiToken::issue($contributor);

    $created = $this->withToken($token)->postJson('/api/v1/editor/drafts', draftPayload())->json('data');

    $response = $this->withToken($token)->patchJson('/api/v1/editor/drafts/'.$created['id'], draftPayload([
        'title' => 'Le pont de Bondoukou, revisite',
        'lock_version' => $created['lock_version'],
    ]));

    $response->assertOk()
        ->assertJsonPath('data.lock_version', 1)
        ->assertJsonPath('data.slug', 'le-pont-de-bondoukou-revisite');
});

it('refuse l’enregistrement d’une version périmée', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);
    $token = ApiToken::issue($contributor);

    $created = $this->withToken($token)->postJson('/api/v1/editor/drafts', draftPayload())->json('data');

    $this->withToken($token)
        ->patchJson('/api/v1/editor/drafts/'.$created['id'], draftPayload(['lock_version' => 0]))
        ->assertOk();

    $this->withToken($token)
        ->patchJson('/api/v1/editor/drafts/'.$created['id'], draftPayload([
            'title' => 'Écrasement silencieux',
            'lock_version' => 0,
        ]))
        ->assertStatus(409)
        ->assertJsonPath('error.code', 'VERSION_CONFLICT')
        ->assertJsonPath('error.lock_version', 1);

    expect(Article::query()->firstOrFail()->title)->not->toBe('Écrasement silencieux');
});

it('refuse l’écriture à un lecteur', function () {
    $reader = User::factory()->create(['role' => UserRole::READER]);

    $this->withToken(ApiToken::issue($reader))
        ->postJson('/api/v1/editor/drafts', draftPayload())
        ->assertStatus(403);

    expect(Article::query()->count())->toBe(0);
});

it('exige un jeton porteur', function () {
    $this->postJson('/api/v1/editor/drafts', draftPayload())->assertStatus(401);
});

it('renvoie les messages de validation en français', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);

    $this->withToken(ApiToken::issue($contributor))
        ->postJson('/api/v1/editor/drafts', draftPayload(['title' => '', 'category' => 'inconnue']))
        ->assertStatus(422)
        ->assertJsonPath('errors.title.0', 'Donnez un titre à l’article.')
        ->assertJsonPath('errors.category.0', 'Cette catégorie n’existe pas.');
});

it('dépose le brouillon pour relecture et pose un jalon de version', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);
    $token = ApiToken::issue($contributor);

    $created = $this->withToken($token)->postJson('/api/v1/editor/drafts', draftPayload())->json('data');

    $this->withToken($token)
        ->postJson('/api/v1/editor/drafts/'.$created['id'].'/submit')
        ->assertOk()
        ->assertJsonPath('data.status', 'SUBMITTED')
        ->assertJsonPath('data.lock_version', 1);

    $article = Article::query()->firstOrFail();

    expect($article->status)->toBe(ArticleStatus::SUBMITTED)
        ->and(ArticleVersion::query()->where('article_id', $article->getKey())->count())->toBe(1);
});

it('refuse un dépôt lancé depuis une version périmée', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);
    $token = ApiToken::issue($contributor);

    $created = $this->withToken($token)->postJson('/api/v1/editor/drafts', draftPayload())->json('data');

    // Un autre onglet enregistre le texte : la fiche passe en version 1.
    $this->withToken($token)
        ->patchJson('/api/v1/editor/drafts/'.$created['id'], draftPayload(['lock_version' => 0]))
        ->assertOk();

    // Le premier onglet dépose avec la version qu'il affichait encore.
    $this->withToken($token)
        ->postJson('/api/v1/editor/drafts/'.$created['id'].'/submit', ['lock_version' => 0])
        ->assertStatus(409)
        ->assertJsonPath('error.code', 'VERSION_CONFLICT')
        ->assertJsonPath('error.lock_version', 1);

    $article = Article::query()->firstOrFail();

    // Rien n'a bougé : ni statut, ni version, ni jalon de relecture.
    expect($article->status)->toBe(ArticleStatus::DRAFT)
        ->and($article->lock_version)->toBe(1)
        ->and(ArticleVersion::query()->count())->toBe(0);

    // Avec la version en cours, le dépôt passe.
    $this->withToken($token)
        ->postJson('/api/v1/editor/drafts/'.$article->getKey().'/submit', ['lock_version' => 1])
        ->assertOk()
        ->assertJsonPath('data.status', 'SUBMITTED');
});

it('refuse un second dépôt et l’écriture après dépôt', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);
    $token = ApiToken::issue($contributor);

    $created = $this->withToken($token)->postJson('/api/v1/editor/drafts', draftPayload())->json('data');

    $this->withToken($token)
        ->postJson('/api/v1/editor/drafts/'.$created['id'].'/submit')
        ->assertOk();

    $second = $this->withToken($token)->postJson('/api/v1/editor/drafts/'.$created['id'].'/submit');
    expect($second->status())->toBeIn([403, 422]);

    $this->withToken($token)
        ->patchJson('/api/v1/editor/drafts/'.$created['id'], draftPayload(['lock_version' => 1]))
        ->assertStatus(403);

    expect(Article::query()->firstOrFail()->status)->toBe(ArticleStatus::SUBMITTED);
});

it('n’ouvre pas un brouillon soumis à la relecture', function () {
    $contributor = User::factory()->create(['role' => UserRole::CONTRIBUTOR]);
    $token = ApiToken::issue($contributor);

    $created = $this->withToken($token)->postJson('/api/v1/editor/drafts', draftPayload())->json('data');

    Article::query()->whereKey($created['id'])->update(['status' => ArticleStatus::SUBMITTED]);

    $this->withToken($token)
        ->patchJson('/api/v1/editor/drafts/'.$created['id'], draftPayload(['lock_version' => 0]))
        ->assertStatus(403);
});
