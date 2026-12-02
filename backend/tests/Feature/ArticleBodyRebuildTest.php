<?php

use App\Models\Article;
use App\Models\User;
use App\Services\ArticleBodyRebuild;
use App\Support\ArticleBody;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Reconstruction des corps réécrits depuis les seeders (séance 166).
 *
 * Le service n'ajoute que des coupures de blocs : le texte normalisé doit
 * rester identique, sinon rien n'est écrit.
 */
uses(RefreshDatabase::class);

function mergedBody(string $text): Article
{
    return Article::factory()->by(User::factory()->editor()->create())->create([
        'content' => ArticleBody::fromText($text),
    ]);
}

it('reconstruit les blocs avec les titres et paragraphes de référence', function () {
    $article = mergedBody('Intro. Titre de section Le corps du texte.');
    $reference = ['ops' => [
        ['insert' => "Intro.\n"],
        ['insert' => "Titre de section\n", 'attributes' => ['header' => 2]],
        ['insert' => "Le corps du texte.\n"],
    ]];

    $outcome = (new ArticleBodyRebuild)->rebuild($article, $reference);

    $ops = $article->refresh()->content['ops'];

    expect($outcome['status'])->toBe(ArticleBodyRebuild::REBUILT)
        ->and($outcome['mode'])->toBe('seeders')
        ->and($outcome['headings'])->toBe(1)
        ->and($ops)->toHaveCount(3)
        ->and($ops[1]['attributes']['header'])->toBe(2)
        ->and($ops[1]['insert'])->toBe("Titre de section\n")
        ->and(ArticleBodyRebuild::normalize($article->plainText()))->toBe('Intro. Titre de section Le corps du texte.');
});

it('repère les titres dans le texte quand les seeders ne correspondent plus', function () {
    $article = mergedBody('Intro. Une section Le corps de la section est ici.');
    $reference = ['ops' => [['insert' => "Un texte d'origine tout autre.\n"]]];

    $outcome = (new ArticleBodyRebuild)->rebuild($article, $reference);

    expect($outcome['status'])->toBe(ArticleBodyRebuild::REBUILT)
        ->and($outcome['mode'])->toBe('heuristique')
        ->and($outcome['headings'])->toBe(1)
        ->and($article->refresh()->content['ops'])->toHaveCount(3);
});

it('simule la reconstruction sans écrire', function () {
    $article = mergedBody('Intro. Titre Le corps.');
    $reference = ['ops' => [
        ['insert' => 'Intro.'],
        ['insert' => "Titre\n", 'attributes' => ['header' => 2]],
        ['insert' => 'Le corps.'],
    ]];

    $outcome = (new ArticleBodyRebuild)->rebuild($article, $reference, dry: true);

    expect($outcome['status'])->toBe(ArticleBodyRebuild::PLANNED)
        ->and(count($article->refresh()->content['ops']))->toBe(1);
});

it('laisse une fiche déjà en blocs et une fiche sans titre repérable', function () {
    $intact = mergedBody("Premier.\n\nDeuxième.");
    $outcome = (new ArticleBodyRebuild)->rebuild($intact, []);

    expect($outcome['status'])->toBe(ArticleBodyRebuild::INTACT);

    $plain = mergedBody('Bonjour le monde sans titre.');
    $outcome = (new ArticleBodyRebuild)->rebuild($plain, []);

    expect($outcome['status'])->toBe(ArticleBodyRebuild::NO_HEADINGS)
        ->and(count($plain->refresh()->content['ops']))->toBe(1);
});
