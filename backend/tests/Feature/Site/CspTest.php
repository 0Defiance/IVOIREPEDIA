<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * CSP **bloquante** (docs/SECURITE.md §1).
 *
 * L'en-tête est posé par Apache depuis `public/.htaccess` : les tests HTTP de
 * Laravel ne le voient pas. Ces tests lisent donc le fichier tel qu'il part en
 * production et vérifient le HTML réellement rendu — la seule question qui
 * compte étant « reste-t-il un script en ligne que la politique refuserait ? ».
 */
uses(RefreshDatabase::class);

function cspPolicyFromHtaccess(): ?string
{
    $htaccess = @file_get_contents(dirname(__DIR__, 3).'/public/.htaccess');

    if ($htaccess === false) {
        return null;
    }

    if (preg_match('/Header always set Content-Security-Policy "([^"]+)"/', $htaccess, $match) !== 1) {
        return null;
    }

    return $match[1];
}

/** Directive d'une politique CSP, lue sans dépendre de l'ordre des règles. */
function cspDirective(string $policy, string $name): ?string
{
    foreach (explode(';', $policy) as $rule) {
        $rule = trim($rule);

        if (str_starts_with($rule, $name.' ')) {
            return substr($rule, strlen($name) + 1);
        }
    }

    return null;
}

it('sert la CSP en mode bloquant, jamais en Report-Only', function () {
    $htaccess = (string) file_get_contents(dirname(__DIR__, 3).'/public/.htaccess');

    expect($htaccess)->toContain('Header always set Content-Security-Policy "')
        ->and($htaccess)->not->toContain('Content-Security-Policy-Report-Only');
});

it('garde script-src sans unsafe-inline et n’ouvre que les hôtes nécessaires', function () {
    $policy = cspPolicyFromHtaccess();

    expect($policy)->not->toBeNull();

    $script = (string) cspDirective((string) $policy, 'script-src');
    $style = (string) cspDirective((string) $policy, 'style-src');
    $image = (string) cspDirective((string) $policy, 'img-src');
    $font = (string) cspDirective((string) $policy, 'font-src');
    $connect = (string) cspDirective((string) $policy, 'connect-src');

    // Aucun script en ligne toléré ; 'unsafe-eval' non plus (Flutter n'a besoin
    // que de compiler du WebAssembly).
    expect($script)->toContain("'self'")
        ->and($script)->not->toContain("'unsafe-inline'")
        ->and($script)->not->toContain("'unsafe-eval'")
        ->and($script)->toContain("'wasm-unsafe-eval'");

    // Le moteur injecte ses feuilles à la volée : style-src doit rester souple.
    expect($style)->toContain("'unsafe-inline'");

    // Les couvertures d'articles sont hébergées par Wikimedia (75 en production
    // le 28 novembre 2026) : sans ces deux hôtes, elles disparaîtraient.
    expect($image)->toContain('https://upload.wikimedia.org')
        ->and($image)->toContain('https://thumb.wikimedia.org');

    // Le moteur Flutter récupère les octets de l'image par `fetch` : la CSP
    // classe cet appel en connect-src, pas en img-src. Sans les deux hôtes ici,
    // le cadre reste vide malgré un img-src correct — constaté en production le
    // 28 novembre 2026.
    expect($connect)->toContain('https://upload.wikimedia.org')
        ->and($connect)->toContain('https://thumb.wikimedia.org');

    // Le build rapatrie le moteur (`/canvaskit/`) et la police de secours
    // Roboto (`assets/fonts/fallback/`) : aucun CDN de Google n'est ouvert.
    expect($font)->not->toMatch('/https?:/')
        ->and($script)->not->toMatch('/https?:/');
});

it('rend le formulaire d’article sans aucun script en ligne', function () {
    $admin = User::factory()->admin()->create();

    $html = (string) $this->actingAs($admin)
        ->get('/admin/articles/nouveau')
        ->assertOk()
        ->assertSee('Ajouter une source')
        ->getContent();

    // Le script vit dans un fichier de la même origine, donc `script-src 'self'`
    // suffit : c'est ce que la CSP bloquante exige.
    expect($html)->toContain('static/admin/article-form.js')
        ->and(file_exists(dirname(__DIR__, 3).'/public/static/admin/article-form.js'))->toBeTrue();

    preg_match_all('/<script\b[^>]*>/i', $html, $matches);

    foreach ($matches[0] as $tag) {
        expect($tag)->toMatch('/\bsrc=/i');
    }
});

it('sert le script du formulaire depuis un fichier hors des préfixes routés', function () {
    $admin = User::factory()->admin()->create();

    $html = (string) $this->actingAs($admin)
        ->get('/admin/articles/nouveau')
        ->assertOk()
        ->getContent();

    preg_match_all('/<script\b[^>]*\bsrc="([^"]+)"/i', $html, $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach ($matches[1] as $src) {
        $path = (string) parse_url($src, PHP_URL_PATH);

        // Le fichier annoncé existe dans `public/` : l'adresse posée par
        // `asset()` n'est pas une promesse en l'air.
        expect(file_exists(dirname(__DIR__, 3).'/public'.$path))->toBeTrue();

        // ...et il ne vit pas sous un préfixe que l'`.htaccess` confie à
        // Laravel (`api|admin|livewire|sanctum|up`). En production,
        // `/admin/article-form.js` a répondu 404 le 28 novembre 2026 : le
        // fichier était routé vers `index.php`, donc le navigateur ne recevait
        // jamais le script et les boutons d'ajout de ligne restaient sans
        // effet. En plus, `public/admin/` étant un vrai dossier, mod_dir
        // redirigeait `/admin` vers `/admin/` (301) avant que Laravel ne
        // réponde son 302 vers la connexion. Le script est donc servi depuis
        // `/static/admin/`.
        expect($path)->not->toMatch('#^/(api|admin|livewire|sanctum|up)(/|$)#');
    }
});

it('ne laisse dans une page d’article que le bloc de données JSON-LD', function () {
    Article::factory()->published()->create(['title' => 'Daloa', 'slug' => 'daloa']);

    $html = (string) $this->get('/articles/daloa?html=1')
        ->assertOk()
        ->getContent();

    preg_match_all('/<script\b[^>]*>/i', $html, $matches);

    expect($matches[0])->not->toBeEmpty();

    foreach ($matches[0] as $tag) {
        // JSON-LD n'est pas exécuté : la CSP ne s'y applique pas.
        expect($tag)->toMatch('/type="application\/ld\+json"/i');
    }
});
