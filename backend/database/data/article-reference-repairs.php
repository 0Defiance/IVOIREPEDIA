<?php

/**
 * Adresses de référence remplacées.
 *
 * Une page morte est remplacée par une source équivalente, ou par sa copie
 * archivée quand la page a disparu. Le fichier est appliqué par
 * `php artisan articles:enrich-sources` à tous les articles, de façon
 * idempotente : une adresse déjà remplacée n'est plus trouvée, rien ne se
 * répète.
 *
 * Format : adresse d'origine => nouvelles valeurs. Seule `url` est
 * obligatoire ; `title`, `publisher`, `year` et `kind` suivent quand la source
 * change de nature.
 */
return [

    // UNESCO : la fiche « État partie » a changé d'adresse.
    'https://ich.unesco.org/fr/etat-partie/cote-divoire-CI' => [
        'url' => 'https://ich.unesco.org/fr/etat/cote-d-ivoire-CI',
    ],

    // Wikipédia : adresse mal formée ou graphie du titre erronée.
    'https://fr.wikipedia.org/wiki/Goli_(masque)' => [
        'url' => 'https://fr.wikipedia.org/wiki/Masque_Goli',
        'title' => 'Masque Goli',
    ],
    'https://fr.wikipedia.org/wiki/Kedjenou' => [
        'url' => 'https://fr.wikipedia.org/wiki/K%C3%A9dj%C3%A9nou',
        'title' => 'Kédjénou',
    ],
    'https://fr.wikipedia.org/wiki/Nin%E2%80%99wlou_Ariel_M%C3%A9n%C3%A9lik' => [
        'url' => 'https://fr.wikipedia.org/wiki/Nin%27wlou_Ariel_M%C3%A9n%C3%A9lik',
    ],
    'https://fr.wikipedia.org/wiki/Oumar_Diakiti%C3%A9' => [
        'url' => 'https://fr.wikipedia.org/wiki/Oumar_Diakit%C3%A9',
    ],
    'https://fr.wikipedia.org/wiki/Lacina_Traor%C3%A9_(football, 1990)' => [
        'url' => 'https://fr.wikipedia.org/wiki/Lacina_Traor%C3%A9',
    ],

    // Africultures : le titre porte « cote-divoire », sans le « d » isolé.
    'https://africultures.com/entretien-dolivier-barlet-avec-fadika-kramo-lancine-cote-d-ivoire-2490' => [
        'url' => 'https://africultures.com/entretien-dolivier-barlet-avec-fadika-kramo-lancine-cote-divoire-2490',
    ],

    // FMI : la page pays en français a disparu, la page anglaise reste.
    'https://www.imf.org/fr/Countries/CIO' => [
        'url' => 'https://www.imf.org/en/countries/civ',
        'title' => 'Côte d’Ivoire and the IMF (page pays, en anglais)',
    ],

    // Cour pénale internationale : la situation ivoirienne a changé d'adresse.
    'https://www.icc-cpi.int/fr/cote-divoire' => [
        'url' => 'https://www.icc-cpi.int/fr/situations/cote-divoire',
    ],

    // Sites institutionnels ivoiriens injoignables : copie archivée.
    'https://justice.ci/anciens-ministres-de-la-justice' => [
        'url' => 'https://web.archive.org/web/2025/https://justice.ci/anciens-ministres-de-la-justice',
        'publisher' => 'justice.ci (archive)',
    ],
    'https://www.primature.ci/primature/anciens-premiers-ministres' => [
        'url' => 'https://web.archive.org/web/2025/https://www.primature.ci/primature/anciens-premiers-ministres',
        'publisher' => 'primature.ci (archive)',
    ],
    'https://www.primature.ci/storage/app/public/174888207520250602DiscoursPMTribunalAbobo.pdf' => [
        'url' => 'https://web.archive.org/web/2025/https://www.primature.ci/storage/app/public/174888207520250602DiscoursPMTribunalAbobo.pdf',
        'publisher' => 'primature.ci (archive)',
    ],

];
