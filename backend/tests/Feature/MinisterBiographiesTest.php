<?php

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Models\Article;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PersonalitiesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Biographies des ministres de la République de Côte d'Ivoire.
 *
 * Le groupe `ministres` complète `personalities.php` avec les personnes
 * ayant exercé une fonction ministérielle dans les gouvernements ivoiriens
 * depuis le premier gouvernement Houphouët-Boigny (30 avril 1959).
 */
uses(RefreshDatabase::class);

/** @return array<int, array<string, mixed>> */
function ministersData(): array
{
    $groups = require database_path('data/personalities.php');

    return $groups['ministres'];
}

it('publie les 291 biographies de ministres dans leur groupe dédié', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $entries = ministersData();
    $slugs = array_column($entries, 'slug');

    expect($entries)->toHaveCount(291)
        ->and(array_unique($slugs))->toHaveCount(291)
        ->and(Article::query()
            ->whereHas('tags', fn ($query) => $query->where('slug', 'biographies-ministres'))
            ->count())->toBe(291);
});

it('donne à chaque ministre une notice sourcée et son infobox', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $slugs = array_column(ministersData(), 'slug');

    Article::query()->whereIn('slug', $slugs)->each(function (Article $article) {
        expect($article->status)->toBe(ArticleStatus::PUBLISHED)
            ->and($article->type)->toBe(ArticleType::BIOGRAPHY)
            ->and($article->category?->slug)->toBe('personnalites')
            ->and($article->infobox)->toMatchArray([
                'nationalities' => ['Ivoirienne'],
            ])
            ->and($article->infobox['fullName'] ?? '')->not->toBe('')
            ->and($article->references)->not->toBeEmpty()
            ->and(strlen($article->plainText()))->toBeGreaterThan(200)
            ->and($article->plainText())->toContain('Carrière ministérielle');
    });
});

it('sert un ministre historique et un ministre récent sur l’API publique', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $this->getJson('/api/v1/articles/amadou-kone-ministre')
        ->assertOk()
        ->assertJsonPath('data.type_label', 'Biographie')
        ->assertJsonPath('data.infobox.fullName', 'Amadou Koné (homme politique)');

    $this->getJson('/api/v1/articles/sansan-kambile')
        ->assertOk()
        ->assertJsonPath('data.type_label', 'Biographie');
});

it('garde les notices sans Wikipédia hors des liens erronés', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $diawara = Article::query()->where('slug', 'mohamed-diawara')->firstOrFail();
    $diarra = Article::query()->where('slug', 'oumar-diarra')->firstOrFail();

    expect($diawara->plainText())->toContain('ministre du Plan')
        ->and($diawara->references()->where('url', 'like', '%fr.wikipedia.org%')->exists())->toBeFalse()
        ->and($diarra->plainText())->toContain('ministre de l’Industrie et Plan')
        ->and($diarra->references()->where('url', 'like', '%fr.wikipedia.org%')->exists())->toBeFalse()
        ->and(Article::query()->where('slug', 'raphael-saller')->exists())->toBeFalse()
        ->and(Article::query()->where('slug', 'clarisse-kayo-mahi')->exists())->toBeFalse();
});

it('porte les crédits des portraits officiels sous licence ouverte gouv.ci', function () {
    $images = require database_path('data/article-images.php');
    $officiels = array_filter(
        $images,
        fn (array $image) => ($image['license'] ?? null) === 'Licence ouverte gouv.ci',
    );

    expect($officiels)->toHaveCount(90);

    foreach ($officiels as $slug => $image) {
        expect($image['credit'])->toBe('Pôle de production photographique des services gouvernementaux')
            ->and($image['url'])->toStartWith('https://ivoirepedia.alwaysdata.net/images/portraits/')
            ->and($image['page'])->toContain('.gouv.ci/');

        $relative = substr($image['url'], strlen('https://ivoirepedia.alwaysdata.net/'));
        expect(public_path($relative))->toBeFile();
    }

    expect($images['yacouba-hien-sie']['license'])->toBe('Licence ouverte gouv.ci')
        ->and($images['lancine-gon-coulibaly']['credit'])->toBe('Pôle de production photographique des services gouvernementaux')
        ->and($images['philippe-dakpa-legre']['credit'])->toBe('Pôle de production photographique des services gouvernementaux')
        ->and($images['philippe-dakpa-legre']['page'])->toBe('https://www.gouv.ci/ancien-gouvernement/25')
        ->and($images['charles-bauza-donwahi']['license'])->toBe('Licence ouverte gouv.ci');
});

it('porte les crédits et licences des 66 nouveaux portraits vérifiés', function () {
    $images = require database_path('data/article-images.php');
    $nouveaux = [
        'philippe-dakpa-legre', 'gnenema-mamadou-coulibaly', 'souleymane-coty-diakite',
        'abdoulaye-kone', 'emile-guirieoulou', 'karim-fadiga', 'jacques-andoh', 'boniface-britto',
        'emilienne-boby', 'kone-dramane', 'lia-bi-douayoua', 'angele-boka',
        'abdoulaye-coulibaly', 'bamba-morifere', 'daniel-anipo', 'koffi-luc',
        'm-boua-christophe', 'timite-ahmed', 'vincent-lohoues', 'norbert-anet-kablan',
        'jean-lorougnon-guede', 'charles-bauza-donwahi', 'claire-therese-elisabeth-grah',
        'oumar-diarra', 'vanie-bi-tra', 'vincent-pierre-lokrou', 'alexis-thierry-lebbe',
        'antoine-brou-tanoh', 'loua-diomande', 'ferdinand-kacou-angora',
        'alassane-salif-n-diaye', 'joel-n-guessan', 'alcide-kacou', 'cisse-ibrahima',
        'marthe-biley-achi-brou', 'michel-gueu', 'ouattara-gnonzie',
        'gohorey-houga-bi', 'benjamin-atse-yapo', 'albert-aggrey', 'loma-cisse-matto',
        'kouame-secre-richard', 'patrice-kouame', 'yao-nicolas-kouassi-akon',
        'nicolas-kouandi-angba', 'gilles-laubhouet', 'amoakon-edjampan-thiemele',
        'etienne-ahin', 'alphonse-yao-kouma', 'mohamed-diawara', 'camille-gris',
        'adou-kouadio', 'djikalou-saint-cyr', 'michel-badia-yoro', 'sama-damalan-henri-cesar',
        'jean-michel-moulod', 'auguste-severin-miremont', 'lamine-fadiga',
        'ange-francois-barry-battesti', 'aoussou-koffi', 'desire-boni', 'grah-kadji',
        'safiatou-ba-n-daw', 'vamoussa-bamba', 'zohin-honore', 'duon-sadia',
    ];

    expect($nouveaux)->toHaveCount(66);

    foreach ($nouveaux as $slug) {
        expect($images)->toHaveKey($slug);
        $image = $images[$slug];
        expect($image['alt'])->not->toBe('')
            ->and($image['credit'])->not->toBe('')
            ->and($image['license'])->not->toBe('')
            ->and($image['page'])->toStartWith('https://');
    }

    expect($images['alcide-kacou']['credit'])->toBe('Hugo van Gelderen / Anefo')
        ->and($images['alcide-kacou']['license'])->toBe('CC0')
        ->and($images['cisse-ibrahima']['credit'])->toBe('Miensah02')
        ->and($images['cisse-ibrahima']['license'])->toBe('CC BY 4.0')
        ->and($images['marthe-biley-achi-brou']['credit'])->toBe('Aristidek5maya')
        ->and($images['marthe-biley-achi-brou']['license'])->toBe('CC0')
        ->and($images['michel-gueu']['credit'])->toBe('suis')
        ->and($images['michel-gueu']['license'])->toBe('CC0')
        ->and($images['ouattara-gnonzie']['credit'])->toBe('Kouakou Love')
        ->and($images['ouattara-gnonzie']['license'])->toBe('CC0')
        ->and($images['lamine-fadiga']['credit'])->toBe('Konon2')
        ->and($images['lamine-fadiga']['license'])->toBe('CC BY-SA 4.0')
        ->and($images['lamine-fadiga']['page'])->toBe('https://commons.wikimedia.org/wiki/File:MLF02.jpg');

    foreach ([
        'ange-francois-barry-battesti', 'aoussou-koffi', 'desire-boni', 'grah-kadji',
        'safiatou-ba-n-daw', 'vamoussa-bamba',
    ] as $slug) {
        expect($images[$slug]['credit'])->toBe('Pôle de production photographique des services gouvernementaux')
            ->and($images[$slug]['license'])->toBe('Licence ouverte gouv.ci')
            ->and($images[$slug]['page'])->toBe('https://web.transports.gouv.ci/anciens-ministres')
            ->and($images[$slug]['url'])->toBe('https://ivoirepedia.alwaysdata.net/images/portraits/'.$slug.'.jpg');
    }

    expect($images['zohin-honore']['credit'])->toBe('Pôle de production photographique des services gouvernementaux')
        ->and($images['zohin-honore']['license'])->toBe('Licence ouverte gouv.ci')
        ->and($images['zohin-honore']['page'])->toBe('https://environnement.gouv.ci/anciens-ministres')
        ->and($images['zohin-honore']['url'])->toBe('https://ivoirepedia.alwaysdata.net/images/portraits/zohin-honore.jpg')
        ->and($images['safiatou-ba-n-daw']['alt'])->toBe('Photographie de Safiatou Ba N’Daw.')
        ->and($images['ange-francois-barry-battesti']['alt'])->toBe('Photographie d’Ange François Barry Battesti.')
        ->and($images['duon-sadia']['credit'])->toBe('Pôle de production photographique des services gouvernementaux')
        ->and($images['duon-sadia']['license'])->toBe('Licence ouverte gouv.ci')
        ->and($images['duon-sadia']['page'])->toBe('https://www.culture.gouv.ci/anciens-ministres')
        ->and($images['duon-sadia']['url'])->toBe('https://ivoirepedia.alwaysdata.net/images/portraits/duon-sadia.jpg')
        ->and($images['duon-sadia']['alt'])->toBe('Photographie de Duon Sadia.');
});

it('garde biography-images.json et article-images.php d’accord et chaque portrait sur disque', function () {
    $biographies = json_decode(
        file_get_contents(database_path('data/biography-images.json')),
        true,
        flags: JSON_THROW_ON_ERROR,
    );
    $images = require database_path('data/article-images.php');

    // `build-article-images.py` donne la priorité à `CHOICES` : les biographies
    // dont le slug y figure gardent l'entrée choisie à la main.
    $script = file_get_contents(database_path('data/build-article-images.py'));
    preg_match('/^CHOICES = \{(.*?)^\}/ms', $script, $block);
    preg_match_all('/^    "([a-z0-9-]+)": \(/m', $block[1] ?? '', $matches);
    $choices = $matches[1];

    expect($biographies)->toHaveCount(483)
        ->and($choices)->not->toBeEmpty();

    foreach ($biographies as $slug => $entry) {
        expect($images)->toHaveKey($slug);

        foreach (['url', 'alt', 'credit', 'license', 'page'] as $key) {
            expect($entry[$key] ?? '')->not->toBe('');
        }

        if (in_array($slug, $choices, true)) {
            continue;
        }

        foreach (['url', 'alt', 'credit', 'license', 'page'] as $key) {
            expect($images[$slug][$key])->toBe($entry[$key]);
        }

        if (isset($entry['width'])) {
            expect((int) ($images[$slug]['width'] ?? 0))->toBe((int) $entry['width']);
        }
    }

    expect(array_values(array_diff(array_keys($images), array_keys($biographies), $choices)))->toBe([]);

    $portraits = array_filter(
        $images,
        fn (array $image) => str_contains($image['url'], '/images/portraits/'),
    );

    expect($portraits)->toHaveCount(90);

    foreach ($portraits as $image) {
        $relative = substr($image['url'], strlen('https://ivoirepedia.alwaysdata.net/'));
        expect(public_path($relative))->toBeFile();
    }
});

it('situe Duon Sadia au Tourisme puis à la Culture', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $article = Article::query()->where('slug', 'duon-sadia')->firstOrFail();

    expect($article->plainText())->toContain('ministre de la Culture de 1988 à 1989')
        ->and($article->references()->pluck('url')->all())
        ->toContain('https://culture.gouv.ci/historique/')
        ->toContain('https://www.culture.gouv.ci/anciens-ministres');
});

it('enrichit 43 notices courtes à partir des pages officielles des ministères', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $sources = [
        'mohamed-diawara' => 'https://plan.gouv.ci/anciens-ministres',
        'oumar-diarra' => 'https://plan.gouv.ci/anciens-ministres',
        'abdoulaye-kone' => 'https://plan.gouv.ci/anciens-ministres',
        'boniface-britto' => 'https://plan.gouv.ci/anciens-ministres',
        'gilles-laubhouet' => 'https://plan.gouv.ci/anciens-ministres',
        'patrice-kouame' => 'https://emploi.gouv.ci/anciens-ministres',
        'etienne-ahin' => 'https://emploi.gouv.ci/anciens-ministres',
        'vanie-bi-tra' => 'https://emploi.gouv.ci/anciens-ministres',
        'alphonse-yao-kouma' => 'https://emploi.gouv.ci/anciens-ministres',
        'camille-gris' => 'https://emploi.gouv.ci/anciens-ministres',
        'adou-kouadio' => 'https://commerce.gouv.ci/anciens-ministres',
        'djikalou-saint-cyr' => 'https://commerce.gouv.ci/anciens-ministres',
        'nicolas-kouandi-angba' => 'https://commerce.gouv.ci/anciens-ministres',
        'yao-nicolas-kouassi-akon' => 'https://commerce.gouv.ci/anciens-ministres',
        'alcide-kacou' => 'https://web.transports.gouv.ci/anciens-ministres',
        'ange-francois-barry-battesti' => 'https://web.transports.gouv.ci/anciens-ministres',
        'aoussou-koffi' => 'https://web.transports.gouv.ci/anciens-ministres',
        'vamoussa-bamba' => 'https://web.transports.gouv.ci/anciens-ministres',
        'abdoulaye-coulibaly' => 'https://web.transports.gouv.ci/anciens-ministres',
        'desire-boni' => 'https://web.transports.gouv.ci/anciens-ministres',
        'grah-kadji' => 'https://web.transports.gouv.ci/anciens-ministres',
        'safiatou-ba-n-daw' => 'https://web.transports.gouv.ci/anciens-ministres',
        'alexis-thierry-lebbe' => 'https://communication.gouv.ci/anciens-ministres',
        'lia-bi-douayoua' => 'https://communication.gouv.ci/anciens-ministres',
        'loua-diomande' => 'https://communication.gouv.ci/anciens-ministres',
        'sama-damalan-henri-cesar' => 'https://communication.gouv.ci/anciens-ministres',
        'souleymane-coty-diakite' => 'https://communication.gouv.ci/anciens-ministres',
        'antoine-brou-tanoh' => 'https://environnement.gouv.ci/anciens-ministres',
        'angele-boka' => 'https://environnement.gouv.ci/anciens-ministres',
        'karim-fadiga' => 'https://environnement.gouv.ci/anciens-ministres',
        'vincent-lohoues' => 'https://environnement.gouv.ci/anciens-ministres',
        'emilienne-boby' => 'https://www.famille.gouv.ci/anciens-ministres',
        'claire-therese-elisabeth-grah' => 'https://www.famille.gouv.ci/anciens-ministres',
        'michel-badia-yoro' => 'https://www.entretienroutier.gouv.ci/anciens-ministres',
        'jean-michel-moulod' => 'https://www.entretienroutier.gouv.ci/anciens-ministres',
        'duon-sadia' => 'https://web.tourisme.gouv.ci/anciens-ministres',
        'kouame-secre-richard' => 'https://web.tourisme.gouv.ci/anciens-ministres',
        'norbert-anet-kablan' => 'https://web.tourisme.gouv.ci/anciens-ministres',
        'kone-dramane' => 'https://www.culture.gouv.ci/anciens-ministres',
        'koffi-luc' => 'https://agriculture.gouv.ci/anciens-ministres',
        'timite-ahmed' => 'https://agriculture.gouv.ci/anciens-ministres',
        'vincent-pierre-lokrou' => 'https://agriculture.gouv.ci/anciens-ministres',
        'm-boua-christophe' => 'https://diplomatie.gouv.ci/anciens-ministres',
    ];

    $entries = collect(ministersData())->keyBy('slug');

    expect($sources)->toHaveCount(43);

    foreach ($sources as $slug => $url) {
        $entry = $entries[$slug];
        $citation = collect($entry['bibliography'])->firstWhere('url', $url);
        $blocks = collect($entry['blocks']);

        expect($citation)->not->toBeNull()
            ->and($citation['title'])->toBe('Anciens ministres')
            ->and($citation['year'] ?? null)->toBeNull()
            ->and($citation['publisher'] ?? '')->not->toBe('')
            ->and($blocks->contains(fn (array $block) => $block[0] === 'p' && str_contains($block[1], 'Anciens ministres')))->toBeTrue();

        $article = Article::query()->where('slug', $slug)->firstOrFail();

        expect($article->plainText())->toContain('Anciens ministres')
            ->and($article->references()->pluck('url')->all())->toContain($url)
            ->and($article->references()->where('url', 'like', '%wikipedia.org%')->exists())->toBeFalse();
    }

    $loua = Article::query()->where('slug', 'loua-diomande')->firstOrFail();

    expect($loua->references()->pluck('url')->all())
        ->toContain('https://communication.gouv.ci/anciens-ministres')
        ->toContain('https://web.tourisme.gouv.ci/anciens-ministres');
});

it('enrichit 9 autres notices courtes depuis les pages officielles', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $sources = [
        'auguste-severin-miremont' => [
            ['Anciens ministres', 'https://communication.gouv.ci/anciens-ministres'],
        ],
        'amoakon-edjampan-thiemele' => [
            ['Anciens ministres', 'https://commerce.gouv.ci/anciens-ministres'],
        ],
        'daniel-anipo' => [
            ['Anciens ministres', 'https://commerce.gouv.ci/anciens-ministres'],
            ['Anciens ministres', 'https://web.tourisme.gouv.ci/anciens-ministres'],
        ],
        'jacques-andoh' => [
            ['Présentation', 'https://eauxetforets.gouv.ci/ministere/presentation'],
            ['Anciens ministres', 'https://environnement.gouv.ci/anciens-ministres'],
        ],
        'assoa-adou' => [
            ['Présentation', 'https://eauxetforets.gouv.ci/ministere/presentation'],
        ],
        'zohin-honore' => [
            ['Anciens ministres', 'https://environnement.gouv.ci/anciens-ministres'],
            ['Présentation', 'https://eauxetforets.gouv.ci/ministere/presentation'],
        ],
        'theodore-koffi-attobra' => [
            ['Présentation', 'https://eauxetforets.gouv.ci/ministere/presentation'],
        ],
        'christian-lohourignon-zagote' => [
            ['Présentation', 'https://eauxetforets.gouv.ci/ministere/presentation'],
        ],
        'francois-dacoury-tabley' => [
            ['Présentation', 'https://eauxetforets.gouv.ci/ministere/presentation'],
        ],
    ];

    $entries = collect(ministersData())->keyBy('slug');

    expect($sources)->toHaveCount(9);

    foreach ($sources as $slug => $citations) {
        $entry = $entries[$slug];
        $article = Article::query()->where('slug', $slug)->firstOrFail();
        $urls = $article->references()->pluck('url')->all();
        $paragraphs = collect($entry['blocks'])->where(0, 'p')->pluck(1);

        foreach ($citations as [$title, $url]) {
            $citation = collect($entry['bibliography'])->firstWhere('url', $url);

            expect($citation)->not->toBeNull()
                ->and($citation['title'])->toBe($title)
                ->and($citation['year'] ?? null)->toBeNull()
                ->and($citation['publisher'] ?? '')->not->toBe('')
                ->and($urls)->toContain($url)
                ->and($paragraphs->contains(fn (string $text) => str_contains($text, $title)))->toBeTrue()
                ->and($article->plainText())->toContain($title);
        }

        expect($article->references()->where('url', 'like', '%wikipedia.org%')->exists())->toBeFalse();
    }
});

it('enrichit 9 notices courtes depuis l’historique officiel des gouvernements', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $sources = [
        'cisse-ibrahima' => [
            ['9 ème Gouvernement de la 2 ème Republique (Charles Konan BANNY)', 'https://www.gouv.ci/ancien-gouvernement/1', 2006],
        ],
        'joel-n-guessan' => [
            ['9 ème Gouvernement de la 2 ème Republique (Charles Konan BANNY)', 'https://www.gouv.ci/ancien-gouvernement/1', 2006],
        ],
        'benjamin-atse-yapo' => [
            ['11ème Gouvernement de la 2ème République (Complet)', 'https://www.gouv.ci/ancien-gouvernement/6', 2010],
        ],
        'emile-guirieoulou' => [
            ['11ème Gouvernement de la 2ème République (Complet)', 'https://www.gouv.ci/ancien-gouvernement/6', 2010],
        ],
        'gohorey-houga-bi' => [
            ['11ème Gouvernement de la 2ème République (Complet)', 'https://www.gouv.ci/ancien-gouvernement/6', 2010],
        ],
        'albert-aggrey' => [
            ['14ème Gouvernement de la Deuxième République(Jeannot KOUADIO-AHOUSSOU)', 'https://www.gouv.ci/ancien-gouvernement/12', 2012],
        ],
        'loma-cisse-matto' => [
            ['14ème Gouvernement de la Deuxième République(Jeannot KOUADIO-AHOUSSOU)', 'https://www.gouv.ci/ancien-gouvernement/12', 2012],
        ],
        'gnenema-mamadou-coulibaly' => [
            ['14ème Gouvernement de la Deuxième République(Jeannot KOUADIO-AHOUSSOU)', 'https://www.gouv.ci/ancien-gouvernement/12', 2012],
        ],
        'philippe-dakpa-legre' => [
            ['14ème Gouvernement de la Deuxième République(Jeannot KOUADIO-AHOUSSOU)', 'https://www.gouv.ci/ancien-gouvernement/12', 2012],
            ['REAMENAGEMENT AU SEIN DU GOUVERVEMENT ( AMADOU GON COULIBALY )', 'https://www.gouv.ci/ancien-gouvernement/23', 2020],
        ],
    ];

    $entries = collect(ministersData())->keyBy('slug');

    expect($sources)->toHaveCount(9);

    foreach ($sources as $slug => $citations) {
        $entry = $entries[$slug];
        $article = Article::query()->where('slug', $slug)->firstOrFail();
        $urls = $article->references()->pluck('url')->all();
        $paragraphs = collect($entry['blocks'])->where(0, 'p')->pluck(1);

        expect($paragraphs->contains(fn (string $text) => str_contains($text, 'Historique des gouvernements')))->toBeTrue()
            ->and($article->plainText())->toContain('Historique des gouvernements');

        foreach ($citations as [$title, $url, $year]) {
            $citation = collect($entry['bibliography'])->firstWhere('url', $url);

            expect($citation)->not->toBeNull()
                ->and($citation['title'])->toBe($title)
                ->and($citation['publisher'])->toBe('Portail officiel du Gouvernement de Côte d’Ivoire')
                ->and($citation['year'])->toBe($year)
                ->and($urls)->toContain($url);
        }

        expect($article->references()->where('url', 'like', '%wikipedia.org%')->exists())->toBeFalse();
    }
});

it('enrichit 15 notices courtes depuis les pages ministérielles et le Journal officiel', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    $justice = ['Anciens ministres de la justice', 'Ministère de la Justice et des Droits de l’Homme', null, 'https://www.justice.ci/anciens-ministres-de-la-justice/'];
    $finances = ['Historique du ministère', 'Ministère de l’Économie et des Finances', null, 'https://finances.gouv.ci/nos-missions/historique'];
    $energie = ['Trombinoscope', 'Ministère Mines, Pétroles et Energies', null, 'https://energie.gouv.ci/apropos/trombinoscope'];
    $tourisme = ['Anciens ministres', 'Ministère du Tourisme et des Loisirs', null, 'https://web.tourisme.gouv.ci/anciens-ministres'];
    $jo = 'Journal officiel de la République de Côte d’Ivoire';
    $d1989 = ['Décret n° 89-1009 du 16 octobre 1989 portant nomination des membres du Gouvernement', $jo, 1989, 'http://65.52.131.71/bndgtcp/opac_css/daril/255%20AE%20COOP.pdf'];

    $sources = [
        'noel-nemin' => ['Me Noël Nemin', [$justice, $d1989]],
        'n-gatta-essy' => ['Me Essy N’gatta', [$justice]],
        'jean-brou-kouakou' => ['Kouakou Brou Jean', [$justice]],
        'lazeni-coulibaly' => ['Lazéni N P Coulibaly', [$justice]],
        'daouda-thiam' => ['Daouda Thiam', [$energie]],
        'moussa-toure' => ['Moussa Touré', [$energie]],
        'n-golo-coulibaly' => ['N’golo Coulibaly', [$finances]],
        'jean-baptiste-ayaye-aman' => ['Aman Ayayé J.R', [$finances]],
        'kacou-aoulou' => ['Kacou Aoulou', [['Décret n° 61-14 du 3 janvier 1961 portant nomination des membres du Gouvernement', $jo, 1961, 'http://65.52.131.71/bndgtcp/opac_css/daril/61-4.pdf']]],
        'christophe-gboho' => ['Christophe Gboho', [$d1989]],
        'emile-kei-boguinard' => ['Emile Kei Boguinard', [$d1989]],
        'dicoh-garba' => ['Dicoh Garba', [['Décret n° 73-257 du 15 juin 1973', $jo, 1973, 'http://65.52.131.71/bndgtcp/opac_css/daril/5%20PR%20CAB.pdf']]],
        'david-kolou-bi-youan' => ['David Kolou-bi-Youan', [['Arrêté interministériel n° 19 MDPA.IMPCI.MEF. du 6 juillet 1999', $jo, 1999, 'http://65.52.131.71/bndgtcp/opac_css/daril/19%20MDPA-MPCI-MEF.pdf']]],
        'odette-bako' => ['Mme LIKIKOUET, née BAKO Odette', [['Décret n° 2000-784 du 27 octobre 2000 portant nomination des membres du Gouvernement', $jo, 2000, 'http://65.52.131.71/bndgtcp/opac_css/daril/2000-801.pdf'], $tourisme]],
        'alain-cocauthrey' => ['Alain Cocauthrey', [['Arrêté n° 001 du 8 janvier 2002 portant agrément d’exportateur de café et de cacao pour la campagne 2001/2002', 'Direction générale des Douanes', 2002, 'https://www.douanes.ci/sites/default/files/base_documentaire/3357.pdf']]],
    ];

    $entries = collect(ministersData())->keyBy('slug');

    expect($sources)->toHaveCount(15);

    foreach ($sources as $slug => [$marker, $citations]) {
        $entry = $entries[$slug];
        $article = Article::query()->where('slug', $slug)->firstOrFail();
        $urls = $article->references()->pluck('url')->all();
        $paragraphs = collect($entry['blocks'])->where(0, 'p')->pluck(1);

        expect($paragraphs->contains(fn (string $text) => str_contains($text, $marker)))->toBeTrue()
            ->and($article->plainText())->toContain($marker);

        foreach ($citations as [$title, $publisher, $year, $url]) {
            $citation = collect($entry['bibliography'])->firstWhere('url', $url);

            expect($citation)->not->toBeNull()
                ->and($citation['title'])->toBe($title)
                ->and($citation['publisher'])->toBe($publisher)
                ->and($citation['year'])->toBe($year)
                ->and($urls)->toContain($url);
        }

        expect($article->references()->where('url', 'like', '%wikipedia.org%')->exists())->toBeFalse();
    }

    expect(collect($entries['odette-bako']['blocks'])->where(0, 'p')->pluck(1)->implode(' '))->not->toContain('de de l’Artisanat');
});

it('reste idempotent quand on le relance', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(PersonalitiesSeeder::class);
    $this->seed(PersonalitiesSeeder::class);

    expect(Article::query()->whereHas('tags', fn ($query) => $query->where('slug', 'biographies-ministres'))->count())
        ->toBe(291)
        ->and(Article::query()->where('slug', 'amadou-kone-ministre')->firstOrFail()->references)->not->toBeEmpty();
});
