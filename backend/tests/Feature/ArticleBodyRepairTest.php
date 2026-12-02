<?php

use App\Models\Article;
use App\Models\User;
use App\Services\ArticleBodyRepair;
use App\Support\ArticleBody;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Réparation des corps fusionnés (séance 165).
 *
 * Le service ne recopie le contenu de référence que si le texte est identique
 * une fois les espaces normalisés ; sinon une retouche rédactionnelle a eu
 * lieu et la fiche reste en l'état.
 */
uses(RefreshDatabase::class);

function mergedArticle(string $text): Article
{
    return Article::factory()->by(User::factory()->editor()->create())->create([
        'content' => ArticleBody::fromText($text),
    ]);
}

it('restaure les blocs quand le texte correspond à la référence', function () {
    $article = mergedArticle('Premier paragraphe. Titre de section Deuxième paragraphe.');
    $expected = ArticleBody::fromText("Premier paragraphe.\n\n## Titre de section\n\nDeuxième paragraphe.");

    $status = (new ArticleBodyRepair)->repair($article, $expected);

    $ops = $article->refresh()->content['ops'];

    expect($status)->toBe(ArticleBodyRepair::RESTORED)
        ->and($ops)->toHaveCount(3)
        ->and($ops[1]['attributes']['header'])->toBe(2)
        ->and(trim($ops[2]['insert']))->toBe('Deuxième paragraphe.');
});

it('ne recopie rien quand le texte a été retouché depuis la référence', function () {
    $article = mergedArticle('Un texte réécrit par la rédaction.');
    $expected = ArticleBody::fromText("Premier paragraphe.\n\n## Titre\n\nDeuxième paragraphe.");

    $status = (new ArticleBodyRepair)->repair($article, $expected);

    expect($status)->toBe(ArticleBodyRepair::DIVERGENT)
        ->and(count($article->refresh()->content['ops']))->toBe(1);
});

it('simule la restauration sans écrire', function () {
    $article = mergedArticle('Premier paragraphe. Deuxième paragraphe.');
    $expected = ArticleBody::fromText("Premier paragraphe.\n\nDeuxième paragraphe.");

    $status = (new ArticleBodyRepair)->repair($article, $expected, dry: true);

    expect($status)->toBe(ArticleBodyRepair::PLANNED)
        ->and(count($article->refresh()->content['ops']))->toBe(1);
});

it('laisse en paix une fiche qui a déjà plusieurs blocs', function () {
    $article = mergedArticle("Premier paragraphe.\n\nDeuxième paragraphe.");
    $expected = ArticleBody::fromText("Autre texte.\n\nEncore un autre.");

    $status = (new ArticleBodyRepair)->repair($article, $expected);

    expect($status)->toBe(ArticleBodyRepair::INTACT)
        ->and(count($article->refresh()->content['ops']))->toBe(2);
});
