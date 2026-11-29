<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Le script du formulaire d'article (`public/static/admin/article-form.js`).
 *
 * La numérotation d'une ligne ajoutée n'existe que dans le navigateur, et cette
 * suite n'a pas de lanceur JavaScript (règle AGENTS : un seul outil de test par
 * couche). Le contrat entre le Blade et le script est donc vérifié ici — les
 * ancrages que la page rendent, ceux que le script interroge, et la règle de
 * numérotation elle-même — tandis que le comportement a été constaté au
 * navigateur sous la CSP bloquante (docs/SUIVI_DEVELOPPEMENT.md, séance 143).
 */
uses(RefreshDatabase::class);

it('rend les ancrages dont dépend le script du formulaire', function () {
    $admin = User::factory()->admin()->create();

    $html = (string) $this->actingAs($admin)
        ->get('/admin/articles/nouveau')
        ->assertOk()
        ->getContent();

    // Renommer un de ces identifiants sans toucher au script laisserait les
    // boutons d'ajout sans effet, sans erreur visible.
    foreach ([
        'id="infobox-rows"',
        'id="references-rows"',
        'id="infobox-template"',
        'id="references-template"',
        'data-add-row="infobox"',
        'data-add-row="references"',
    ] as $hook) {
        expect($html)->toContain($hook);
    }
});

it('numérote une ligne au-dessus du plus grand index, jamais d’après le nombre de lignes', function () {
    $script = (string) file_get_contents(dirname(__DIR__, 3).'/public/static/admin/article-form.js');

    // Le script s'appuie sur les mêmes ancrages que la page.
    expect($script)->toContain('data-add-row')
        ->and($script)->toContain("'-template'")
        ->and($script)->toContain("'-rows'")
        ->and($script)->toContain('__INDEX__');

    // Défaut constaté au navigateur le 28 novembre 2026 : le compteur partait
    // du nombre de lignes rendues. Après un retrait, les index restants sont
    // troués et la ligne suivante reprenait un index existant (`infobox[1]`
    // deux fois) : le navigateur envoyait deux fois le même champ, PHP ne
    // gardait que le dernier, et la ligne saisie disparaissait sans bruit.
    //
    // La règle est désormais « plus grand index présent + 1 », lue dans les
    // noms de champs (`infobox[3][label]`). Compter les lignes suffirait à
    // faire revenir le doublon : aucun `.length` ne doit servir au numéro.
    expect($script)->toContain('field.name')
        ->and($script)->toContain('Math.max')
        ->and($script)->toContain('highest + 1')
        ->and($script)->not->toContain('.length');
});
