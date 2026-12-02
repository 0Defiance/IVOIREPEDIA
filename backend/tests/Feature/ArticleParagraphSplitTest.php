<?php

use App\Models\Article;
use App\Models\User;
use App\Services\ArticleParagraphSplitter;
use App\Support\ArticleBody;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Découpage des paragraphes reconstruits trop longs (séance 167).
 *
 * Seules des coupures sont ajoutées : le texte normalisé doit rester
 * identique, et un paragraphe sans frontière de phrase exploitable reste
 * intact.
 */
uses(RefreshDatabase::class);

function longParagraphArticle(string $text): Article
{
    return Article::factory()->by(User::factory()->editor()->create())->create([
        'content' => ArticleBody::fromText($text),
        'infobox' => ['population' => '6 321 017'],
    ]);
}

it('découpe un paragraphe long aux frontières de phrases sans changer le texte', function () {
    $text = trim(str_repeat('La ville grandit et accueille des habitants. ', 16));
    $article = longParagraphArticle($text);
    $before = ArticleParagraphSplitter::normalize($article->plainText());

    $this->artisan('articles:split-paragraphs', ['--slug' => [$article->slug]])
        ->expectsOutputToContain('découpé')
        ->assertSuccessful();

    $article->refresh();
    $ops = $article->content['ops'];

    expect($ops)->toHaveCount(2)
        ->and(ArticleParagraphSplitter::normalize($article->plainText()))->toBe($before)
        ->and($article->infobox)->toBe(['population' => '6 321 017']);
});

it('simule le découpage sans écrire', function () {
    $text = trim(str_repeat('La ville grandit et accueille des habitants. ', 16));
    $article = longParagraphArticle($text);

    $this->artisan('articles:split-paragraphs', ['--slug' => [$article->slug], '--dry' => true])
        ->expectsOutputToContain('à découper')
        ->assertSuccessful();

    expect($article->refresh()->content['ops'])->toHaveCount(1);
});

it('laisse intact un paragraphe long sans frontière de phrase', function () {
    $text = trim(str_repeat('mot ', 220)).'.';
    $article = longParagraphArticle($text);

    $this->artisan('articles:split-paragraphs', ['--slug' => [$article->slug]])
        ->expectsOutputToContain('paragraphe insécable')
        ->assertSuccessful();

    expect($article->refresh()->content['ops'])->toHaveCount(1)
        ->and($article->plainText())->toBe($text);
});

it('ne touche ni les titres ni les paragraphes courts', function () {
    $article = longParagraphArticle("## Une section\n\nUn paragraphe court.");

    $this->artisan('articles:split-paragraphs', ['--slug' => [$article->slug]])
        ->expectsOutputToContain('aucun paragraphe long')
        ->assertSuccessful();

    $ops = $article->refresh()->content['ops'];

    expect($ops)->toHaveCount(2)
        ->and($ops[0]['attributes']['header'])->toBe(2)
        ->and($ops[1]['insert'])->toBe("Un paragraphe court.\n");
});
