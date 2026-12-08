<?php

use App\Enums\ArticleStatus;
use App\Enums\EditorialActionType;
use App\Models\Article;
use App\Models\ArticleVersion;
use App\Models\Category;
use App\Models\EditorialAction;
use App\Models\Tag;
use App\Models\User;
use App\Support\ArticleBody;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Panneau éditorial : référentiels, formulaire complet et journal.
 *
 * Ces tests suivent le parcours réel d'un membre de la rédaction : session du
 * panneau, formulaires HTML, puis lecture de ce que la base a retenu.
 */
uses(RefreshDatabase::class);

it('crée une catégorie avec son adresse', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post('/admin/categories', [
            'name' => 'Régions du Nord',
            'description' => 'Les savanes et les villes carrefours.',
            'position' => 2,
        ])
        ->assertRedirect();

    $category = Category::query()->where('name', 'Régions du Nord')->firstOrFail();

    expect($category->slug)->toBe('regions-du-nord')
        ->and($category->position)->toBe(2);
});

it('garde l’adresse d’une catégorie déjà utilisée', function () {
    $editor = User::factory()->editor()->create();
    $category = Category::factory()->create(['name' => 'Histoire', 'slug' => 'histoire']);
    Article::factory()->create(['category_id' => $category->getKey()]);

    $this->actingAs($editor)
        ->put(route('admin.categories.update', $category), [
            'name' => 'Histoire et mémoire',
            'position' => 1,
        ])
        ->assertRedirect();

    expect($category->refresh()->name)->toBe('Histoire et mémoire')
        ->and($category->slug)->toBe('histoire');
});

it('refuse de supprimer une catégorie qui porte des articles', function () {
    $editor = User::factory()->editor()->create();
    $category = Category::factory()->create(['name' => 'Économie']);
    Article::factory()->create(['category_id' => $category->getKey()]);

    $this->actingAs($editor)
        ->from('/admin/categories')
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect('/admin/categories')
        ->assertSessionHas('error');

    expect(Category::query()->whereKey($category->getKey())->exists())->toBeTrue();
});

it('ferme les référentiels à un contributeur', function () {
    $contributor = User::factory()->contributor()->create();
    $category = Category::factory()->create(['name' => 'Culture']);

    $this->actingAs($contributor)->get('/admin/categories')->assertForbidden();
    $this->actingAs($contributor)->get('/admin/etiquettes')->assertForbidden();

    $this->actingAs($contributor)
        ->post('/admin/categories', ['name' => 'Catégorie pirate'])
        ->assertForbidden();

    expect($category->refresh()->name)->toBe('Culture')
        ->and(Category::query()->count())->toBe(1);
});

it('crée une étiquette, la renomme et la supprime sans toucher aux articles', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create();

    $this->actingAs($editor)->post('/admin/etiquettes', ['name' => 'Agriculture'])->assertRedirect();

    $tag = Tag::query()->where('name', 'Agriculture')->firstOrFail();
    $article->tags()->attach($tag);

    $this->actingAs($editor)
        ->put(route('admin.tags.update', $tag), ['name' => 'Cultures vivrières'])
        ->assertRedirect();

    expect($tag->refresh()->name)->toBe('Cultures vivrières')
        ->and($tag->slug)->toBe('cultures-vivrieres');

    $this->actingAs($editor)
        ->delete(route('admin.tags.destroy', $tag))
        ->assertRedirect();

    expect(Tag::query()->count())->toBe(0)
        ->and($article->fresh())->not->toBeNull();
});

it('enregistre plusieurs sources, une infobox et des étiquettes', function () {
    $contributor = User::factory()->contributor()->create();
    $category = Category::factory()->create();
    $tag = Tag::query()->create(['name' => 'Pêche', 'slug' => 'peche']);

    $this->actingAs($contributor)
        ->post('/admin/articles', [
            'title' => 'Les lagunes ivoiriennes',
            'summary' => 'Des plans d’eau qui structurent la vie de plusieurs régions.',
            'body' => "## Un milieu fragile\n\nLes lagunes abritent une pêche artisanale.\n\nElles bordent plusieurs communes.",
            'type' => 'REGION',
            'category_id' => $category->getKey(),
            'references' => [
                ['title' => 'Atlas de la Côte d’Ivoire', 'publisher' => 'IGN', 'year' => 2001],
                ['title' => 'Rapport sur les lagunes', 'url' => 'https://example.test/lagunes'],
            ],
            'infobox' => [
                ['label' => 'Superficie', 'value' => '566 km²'],
                ['label' => '', 'value' => 'ligne incomplète ignorée'],
            ],
            'tags' => [$tag->getKey()],
        ])
        ->assertRedirect();

    $article = Article::query()->where('title', 'Les lagunes ivoiriennes')->firstOrFail();
    $references = $article->references()->orderBy('position')->get();

    expect($references)->toHaveCount(2)
        ->and($references[0]->title)->toBe('Atlas de la Côte d’Ivoire')
        ->and($references[0]->publisher)->toBe('IGN')
        ->and($references[1]->url)->toBe('https://example.test/lagunes')
        ->and($article->infobox)->toBe(['Superficie' => '566 km²'])
        ->and($article->tags->pluck('name')->all())->toBe(['Pêche']);
});

it('n’ouvre le formulaire d’article qu’à l’équipe éditoriale', function () {
    // Cible de l’entrée « Créer un article » du site : un visiteur est d’abord
    // renvoyé vers la connexion du panneau.
    $this->get('/admin/articles/nouveau')->assertRedirect('/admin/connexion');

    $contributor = User::factory()->contributor()->create();

    $this->actingAs($contributor)
        ->get('/admin/articles/nouveau')
        ->assertOk()
        ->assertSee('Page source de l’image');

    // Un compte de lecteur n’entre pas : le panneau a sa propre session.
    $reader = User::factory()->create();

    $this->actingAs($reader)
        ->get('/admin/articles/nouveau')
        ->assertForbidden();
});

it('refuse une source qui pointe vers une page d’accueil', function () {
    $contributor = User::factory()->contributor()->create();
    $category = Category::factory()->create();

    $this->actingAs($contributor)
        ->from('/admin/articles/create')
        ->post('/admin/articles', [
            'title' => 'Une source en page d’accueil',
            'summary' => 'Un article dont la source ne mène pas à une page précise.',
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => 'TOPIC',
            'category_id' => $category->getKey(),
            'references' => [
                ['title' => 'Site officiel', 'url' => 'https://example.test'],
            ],
        ])
        ->assertRedirect('/admin/articles/create')
        ->assertSessionHasErrors([
            'references.0.url' => 'L’adresse de la source doit pointer vers une page précise, pas vers l’accueil d’un site.',
        ]);

    expect(Article::query()->where('title', 'Une source en page d’accueil')->exists())->toBeFalse();

    // L’erreur est aussi rappelée sous l’adresse fautive, pas seulement en tête.
    // La session du bac à sable est sérialisée en JSON : on redonne au
    // rechargement la forme exacte que Laravel restaure depuis la session.
    $this->actingAs($contributor)
        ->withSession(['errors' => ['default' => [
            'messages' => ['references.0.url' => 'L’adresse de la source doit pointer vers une page précise, pas vers l’accueil d’un site.'],
            'format' => ':message',
        ]]])
        ->get('/admin/articles/nouveau')
        ->assertOk()
        ->assertSee('id="references-0-url-error"', false)
        ->assertSee('L’adresse de la source doit pointer vers une page précise, pas vers l’accueil d’un site.');

    // Une page précise reste acceptée.
    $this->actingAs($contributor)
        ->post('/admin/articles', [
            'title' => 'Une source précise',
            'summary' => 'Un article dont la source mène à une page précise.',
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => 'TOPIC',
            'category_id' => $category->getKey(),
            'references' => [
                ['title' => 'Site officiel', 'url' => 'https://example.test/page'],
            ],
        ])
        ->assertRedirect();

    $article = Article::query()->where('title', 'Une source précise')->firstOrFail();

    expect($article->references()->value('url'))->toBe('https://example.test/page');
});

it('refuse une page source d’image qui pointe vers une page d’accueil', function () {
    $contributor = User::factory()->contributor()->create();
    $category = Category::factory()->create();

    $this->actingAs($contributor)
        ->from('/admin/articles/create')
        ->post('/admin/articles', [
            'title' => 'Une image à l’accueil',
            'summary' => 'Un article dont la source de l’image ne mène pas à une page précise.',
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => 'TOPIC',
            'category_id' => $category->getKey(),
            'cover_image_url' => 'https://example.test/photo.jpg',
            'cover_image_alt' => 'Une rue d’Abidjan au coucher du soleil.',
            'cover_image_source_url' => 'https://example.test',
        ])
        ->assertRedirect('/admin/articles/create')
        ->assertSessionHasErrors([
            'cover_image_source_url' => 'L’adresse de la page source de l’image doit pointer vers une page précise, pas vers l’accueil d’un site.',
        ]);

    expect(Article::query()->where('title', 'Une image à l’accueil')->exists())->toBeFalse();

    // L’erreur est rappelée sous la page source de l’image.
    $this->actingAs($contributor)
        ->withSession(['errors' => ['default' => [
            'messages' => ['cover_image_source_url' => 'L’adresse de la page source de l’image doit pointer vers une page précise, pas vers l’accueil d’un site.'],
            'format' => ':message',
        ]]])
        ->get('/admin/articles/nouveau')
        ->assertOk()
        ->assertSee('id="cover-image-source-url-error"', false)
        ->assertSee('L’adresse de la page source de l’image doit pointer vers une page précise, pas vers l’accueil d’un site.');

    // La page du fichier, elle, est une page précise : elle passe.
    $this->actingAs($contributor)
        ->post('/admin/articles', [
            'title' => 'Une image bien sourcée',
            'summary' => 'Un article dont la source de l’image mène à la page du fichier.',
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => 'TOPIC',
            'category_id' => $category->getKey(),
            'cover_image_url' => 'https://example.test/photo.jpg',
            'cover_image_alt' => 'Une rue d’Abidjan au coucher du soleil.',
            'cover_image_source_url' => 'https://example.test/wiki/File:Rue_Abidjan.jpg',
        ])
        ->assertRedirect();

    $article = Article::query()->where('title', 'Une image bien sourcée')->firstOrFail();

    expect($article->cover_image_source_url)->toBe('https://example.test/wiki/File:Rue_Abidjan.jpg');
});

it('remplace les sources à l’enregistrement, dans l’ordre saisi', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create();
    $article->references()->create([
        'position' => 1, 'kind' => 'WEB', 'title' => 'Ancienne source',
    ]);

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => $article->type->value,
            'category_id' => $article->category_id,
            'references' => [
                ['title' => 'Première source'],
                ['title' => 'Deuxième source'],
            ],
        ])
        ->assertRedirect();

    $titles = $article->refresh()->references()->pluck('title')->all();

    expect($titles)->toBe(['Première source', 'Deuxième source']);
});

it('enregistre le credit, la licence et la page source de la couverture', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create();

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => $article->type->value,
            'category_id' => $article->category_id,
            'cover_image_url' => 'https://example.test/couverture.jpg',
            'cover_image_alt' => 'Une vue de la ville.',
            'cover_image_credit' => 'Aman ADO',
            'cover_image_license' => 'CC BY-SA 4.0',
            'cover_image_source_url' => 'https://commons.wikimedia.org/wiki/File:Exemple.jpg',
        ])
        ->assertRedirect();

    $article->refresh();

    expect($article->cover_image_credit)->toBe('Aman ADO')
        ->and($article->cover_image_license)->toBe('CC BY-SA 4.0')
        ->and($article->cover_image_source_url)->toBe('https://commons.wikimedia.org/wiki/File:Exemple.jpg');
});

it('filtre les articles sans source ou sans image, et par catégorie', function () {
    $editor = User::factory()->editor()->create();
    $category = Category::factory()->create();

    $sourced = Article::factory()->create([
        'title' => 'Avec une source et une image',
        'category_id' => $category->getKey(),
        'cover_image_url' => 'https://example.test/couverture.jpg',
    ]);
    $sourced->references()->create([
        'position' => 1, 'kind' => 'WEB', 'title' => 'Source vérifiée',
    ]);

    Article::factory()->create([
        'title' => 'Sans rien du tout',
        'category_id' => $category->getKey(),
    ]);

    $this->actingAs($editor)
        ->get('/admin/articles?sans_source=1&sans_image=1')
        ->assertOk()
        ->assertSee('Sans rien du tout')
        ->assertDontSee('Avec une source et une image');

    $this->actingAs($editor)
        ->get('/admin/articles?categorie='.$category->getKey())
        ->assertOk()
        ->assertSee('Sans rien du tout')
        ->assertSee('Avec une source et une image');
});

it('montre le journal éditorial et le filtre par action', function () {
    $editor = User::factory()->editor()->create();
    $contributor = User::factory()->contributor()->create();

    $mine = Article::factory()->by($contributor)->create(['title' => 'Article du contributeur']);
    $other = Article::factory()->create(['title' => 'Article du fondateur']);

    EditorialAction::create([
        'article_id' => $mine->getKey(),
        'actor_id' => $contributor->getKey(),
        'type' => EditorialActionType::SUBMIT,
        'from_status' => ArticleStatus::DRAFT,
        'to_status' => ArticleStatus::SUBMITTED,
        'comment' => 'Prêt pour la relecture',
    ]);

    EditorialAction::create([
        'article_id' => $other->getKey(),
        'actor_id' => $editor->getKey(),
        'type' => EditorialActionType::PUBLISH,
        'from_status' => ArticleStatus::APPROVED,
        'to_status' => ArticleStatus::PUBLISHED,
    ]);

    $this->actingAs($editor)
        ->get('/admin/journal')
        ->assertOk()
        ->assertSee('Article du contributeur')
        ->assertSee('Article du fondateur')
        ->assertSee('Prêt pour la relecture');

    $this->actingAs($editor)
        ->get('/admin/journal?type=SUBMIT')
        ->assertOk()
        ->assertSee('Article du contributeur')
        ->assertDontSee('Article du fondateur');

    // Un contributeur ne lit que les actions de ses propres articles.
    $this->actingAs($contributor)
        ->get('/admin/journal')
        ->assertOk()
        ->assertSee('Article du contributeur')
        ->assertDontSee('Article du fondateur');
});

it('signale ce qui a changé depuis le dernier jalon', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create([
        'title' => 'Ancien titre',
        'summary' => 'Un résumé déjà écrit pour le jalon.',
    ]);

    $article->versions()->create([
        'number' => 1,
        'title' => $article->title,
        'summary' => $article->summary,
        'content' => $article->content,
        'content_hash' => ArticleVersion::hashContent($article->content),
        'author_id' => $editor->getKey(),
        'reason' => 'Soumission',
    ]);

    $this->actingAs($editor)
        ->get(route('admin.articles.show', $article))
        ->assertOk()
        ->assertSee('identique');

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => 'Nouveau titre',
            'summary' => $article->summary,
            'body' => $article->plainText(),
            'type' => $article->type->value,
            'category_id' => $article->category_id,
        ])
        ->assertRedirect();

    $this->actingAs($editor)
        ->get(route('admin.articles.show', $article))
        ->assertOk()
        ->assertSee('Modifié depuis : titre');
});

it('ouvre une fiche dont l’infobox porte des listes et les garde telles quelles', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create([
        'infobox' => [
            'fullName' => 'Amadou Gon Coulibaly',
            'nationalities' => ['Côte d’Ivoire'],
            'occupations' => ['Homme d’État', 'Premier ministre'],
        ],
    ]);

    // La fiche s'ouvrait en erreur : une liste était convertie en chaîne.
    $this->actingAs($editor)
        ->get(route('admin.articles.edit', $article))
        ->assertOk()
        ->assertSee('Homme d’État, Premier ministre');

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => $article->type->value,
            'category_id' => $article->category_id,
            // Le formulaire renvoie le texte affiché et la forme d'origine :
            // une référence ajoutée ne doit pas aplatir la fiche.
            'infobox' => [
                ['label' => 'fullName', 'value' => 'Amadou Gon Coulibaly', 'list' => ''],
                ['label' => 'occupations', 'value' => 'Homme d’État, Premier ministre', 'list' => '["Homme d’État","Premier ministre"]'],
            ],
        ])
        ->assertRedirect();

    $infobox = $article->refresh()->infobox;

    expect($infobox['occupations'])->toBe(['Homme d’État', 'Premier ministre'])
        ->and($infobox['fullName'])->toBe('Amadou Gon Coulibaly');
});

it('garde en chaîne une liste que la rédaction a réécrite', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create([
        'infobox' => ['occupations' => ['Homme d’État', 'Premier ministre']],
    ]);

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => $article->type->value,
            'category_id' => $article->category_id,
            'infobox' => [
                ['label' => 'occupations', 'value' => 'Premier ministre (2017-2020)', 'list' => '["Homme d’État","Premier ministre"]'],
            ],
        ])
        ->assertRedirect();

    expect($article->refresh()->infobox['occupations'])->toBe('Premier ministre (2017-2020)');
});

it('conserve les blocs du corps quand on enregistre la fiche depuis le panneau', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->by($editor)->create([
        'content' => ArticleBody::fromText("Premier paragraphe.\n\n## Une section\n\nDeuxième paragraphe."),
    ]);

    $response = $this->actingAs($editor)
        ->get(route('admin.articles.edit', $article))
        ->assertOk();

    preg_match('/<textarea id="body"[^>]*>(.*?)<\/textarea>/s', $response->getContent(), $matches);
    $body = html_entity_decode($matches[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');

    expect($body)->toContain("Premier paragraphe.\n\n## Une section");

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => $body,
            'type' => $article->type->value,
            'category_id' => $article->category_id,
        ])
        ->assertRedirect(route('admin.articles.show', $article));

    $ops = $article->refresh()->content['ops'];

    expect($ops)->toHaveCount(3)
        ->and($ops[1]['attributes']['header'])->toBe(2)
        ->and(trim($ops[2]['insert']))->toBe('Deuxième paragraphe.');
});

it('garde le paragraphe placé sous un titre, sans couper le texte', function () {
    $editor = User::factory()->editor()->create();
    $paragraph = rtrim(str_repeat('Le corps de la section reste entier. ', 12));
    $article = Article::factory()->by($editor)->create([
        'content' => ArticleBody::fromText("## Une section\n\n".$paragraph),
    ]);

    // Le titre ne prend plus le paragraphe qui le suit, et rien n'est coupé :
    // la limite de 200 caractères retirait la fin du titre et du paragraphe.
    $ops = $article->refresh()->content['ops'];

    expect($ops)->toHaveCount(2)
        ->and($ops[0]['insert'])->toBe("Une section\n")
        ->and($ops[1]['insert'])->toBe($paragraph."\n");

    $response = $this->actingAs($editor)
        ->get(route('admin.articles.edit', $article))
        ->assertOk();

    preg_match('/<textarea id="body"[^>]*>(.*?)<\/textarea>/s', $response->getContent(), $matches);
    $body = html_entity_decode($matches[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');

    expect($body)->toBe("## Une section\n\n".$paragraph);

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => $body,
            'type' => $article->type->value,
            'category_id' => $article->category_id,
        ])
        ->assertRedirect(route('admin.articles.show', $article));

    expect(ArticleBody::toText($article->refresh()->content))
        ->toBe("## Une section\n\n".$paragraph);
});

it('refuse l’enregistrement d’une fiche modifiée depuis un autre onglet', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->create(['title' => 'Titre d’origine']);

    $firstTab = [
        'title' => 'Ce qu’a écrit le premier onglet',
        'summary' => $article->summary,
        'body' => 'Un corps suffisamment long pour passer la validation.',
        'type' => $article->type->value,
        'category_id' => $article->category_id,
        'lock_version' => 0,
    ];

    // Le premier onglet enregistre : la version passe de 0 à 1.
    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), $firstTab)
        ->assertRedirect(route('admin.articles.show', $article));

    expect($article->refresh()->lock_version)->toBe(1);

    // Le second onglet travaillait encore sur la version 0 : son texte ne
    // doit pas écraser celui qui vient d’être enregistré.
    $secondTab = ['title' => 'Ce qu’a écrit le second onglet'] + $firstTab;

    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), $secondTab)
        ->assertRedirect(route('admin.articles.edit', $article))
        ->assertSessionHas(
            'error',
            fn (string $message): bool => str_contains($message, 'modifié ailleurs'),
        );

    $article->refresh();

    expect($article->title)->toBe('Ce qu’a écrit le premier onglet')
        ->and($article->lock_version)->toBe(1)
        ->and($article->actions()->where('type', EditorialActionType::EDIT->value)->count())->toBe(1);

    // Le formulaire réaffiché garde le texte du second onglet, avec la version
    // réellement en base : enregistrer à nouveau devient un choix explicite.
    $this->actingAs($editor)
        ->get(route('admin.articles.edit', $article))
        ->assertOk()
        ->assertSee('Ce qu’a écrit le second onglet')
        ->assertSee('name="lock_version" value="1"', false);
});

it('refuse une transition lancée depuis une fiche périmée', function () {
    $editor = User::factory()->editor()->create();
    $article = Article::factory()->by(User::factory()->contributor()->create())->create([
        'title' => 'Titre d’origine',
        'status' => ArticleStatus::APPROVED,
    ]);
    $article->references()->create([
        'position' => 1,
        'kind' => 'WEB',
        'title' => 'RGPH 2021, résultats globaux',
        'publisher' => 'INS',
        'year' => 2022,
        'url' => 'https://example.test/rgph-2021.pdf',
    ]);

    // La fiche ouverte par cet onglet annonce la version 0 : elle est prête à
    // publier, et la publication réussirait sans cette garde.
    $this->actingAs($editor)
        ->get(route('admin.articles.show', $article))
        ->assertOk()
        ->assertSee('name="lock_version" value="0"', false);

    // Un autre onglet enregistre le texte entre-temps : la fiche passe en 1.
    $this->actingAs($editor)
        ->put(route('admin.articles.update', $article), [
            'title' => 'Ce qu’a écrit l’autre onglet',
            'summary' => $article->summary,
            'body' => 'Un corps suffisamment long pour passer la validation.',
            'type' => $article->type->value,
            'category_id' => $article->category_id,
            'lock_version' => 0,
        ])
        ->assertRedirect(route('admin.articles.show', $article));

    expect($article->refresh()->lock_version)->toBe(1);

    // Le premier onglet publie avec la version qu’il affichait encore : rien
    // ne doit être publié, et le journal éditorial ne doit rien recevoir.
    $this->actingAs($editor)
        ->from(route('admin.articles.show', $article))
        ->post(route('admin.articles.transition', $article), [
            'action' => 'publish',
            'lock_version' => 0,
        ])
        ->assertRedirect(route('admin.articles.show', $article))
        ->assertSessionHas(
            'error',
            fn (string $message): bool => str_contains($message, 'modifié ailleurs'),
        );

    $article->refresh();

    expect($article->status)->toBe(ArticleStatus::APPROVED)
        ->and($article->published_at)->toBeNull()
        ->and($article->lock_version)->toBe(1)
        ->and($article->title)->toBe('Ce qu’a écrit l’autre onglet')
        ->and($article->versions()->count())->toBe(0)
        ->and($article->actions()->where('type', EditorialActionType::PUBLISH->value)->count())->toBe(0);

    // La fiche réaffichée porte la version réellement en base : la relancer
    // devient un choix explicite, sur un état qu’on a maintenant sous les yeux.
    $this->actingAs($editor)
        ->get(route('admin.articles.show', $article))
        ->assertOk()
        ->assertSee('name="lock_version" value="1"', false);
});
