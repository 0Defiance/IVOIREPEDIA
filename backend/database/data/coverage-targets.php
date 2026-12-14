<?php

/**
 * Référentiel de couverture — une entrée par article attendu (phase 1 de
 * `docs/FEUILLE_DE_ROUTE_ENCYCLOPEDIE_INCLUSIVE.md`).
 *
 * La liste est curatée : ajouter une entrée, c'est déclarer qu'un article est
 * attendu. `php artisan coverage:report` la rapproche des articles publiés et
 * écrit les manques par domaine et par district.
 *
 * Trois clés portent le rapprochement :
 * — `key` : le slug attendu de l'article ;
 * — `kind` : `territory`, `person`, `institution` ou `topic` ;
 * — `level` (territoires seulement) : le niveau d'infobox attendu
 *   (`DISTRICT`, `REGION`, `CITY`…). Un article au bon slug mais au mauvais
 *   niveau ne couvre pas la cible.
 *
 * `district` range la cible sous un district, pour la couverture par district.
 * Les 14 districts et les 31 régions viennent du découpage du RGPH 2021
 * (`database/data/rgph-2021.json`). Une région est rattachée à son district.
 */
return [

    // --- District autonome d'Abidjan -------------------------------------
    ['key' => 'abidjan', 'label' => 'Abidjan', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'abidjan'],

    // --- District autonome de Yamoussoukro -------------------------------
    ['key' => 'yamoussoukro', 'label' => 'Yamoussoukro', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'yamoussoukro'],

    // --- Bas-Sassandra ---------------------------------------------------
    ['key' => 'bas-sassandra', 'label' => 'Bas-Sassandra', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'bas-sassandra'],
    ['key' => 'gbokle', 'label' => 'Gbôklé', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'bas-sassandra'],
    ['key' => 'nawa', 'label' => 'Nawa', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'bas-sassandra'],
    ['key' => 'san-pedro', 'label' => 'San-Pédro', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'bas-sassandra'],

    // --- Comoé -----------------------------------------------------------
    ['key' => 'comoe', 'label' => 'Comoé', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'comoe'],
    ['key' => 'indenie-djuablin', 'label' => 'Indénié-Djuablin', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'comoe'],
    ['key' => 'sud-comoe', 'label' => 'Sud-Comoé', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'comoe'],

    // --- Denguélé --------------------------------------------------------
    ['key' => 'denguele', 'label' => 'Denguélé', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'denguele'],
    ['key' => 'folon', 'label' => 'Folon', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'denguele'],
    ['key' => 'kabadougou', 'label' => 'Kabadougou', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'denguele'],

    // --- Gôh-Djiboua -----------------------------------------------------
    ['key' => 'goh-djiboua', 'label' => 'Gôh-Djiboua', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'goh-djiboua'],
    ['key' => 'goh', 'label' => 'Gôh', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'goh-djiboua'],
    ['key' => 'loh-djiboua', 'label' => 'Lôh-Djiboua', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'goh-djiboua'],

    // --- Lacs ------------------------------------------------------------
    ['key' => 'lacs', 'label' => 'Lacs', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'lacs'],
    ['key' => 'belier', 'label' => 'Bélier', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lacs'],
    ['key' => 'iffou', 'label' => 'Iffou', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lacs'],
    ['key' => 'moronou', 'label' => 'Moronou', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lacs'],
    ['key' => 'nzi', 'label' => 'N\'Zi', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lacs'],

    // --- Lagunes ---------------------------------------------------------
    ['key' => 'lagunes', 'label' => 'Lagunes', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'lagunes'],
    ['key' => 'agneby-tiassa', 'label' => 'Agnéby-Tiassa', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lagunes'],
    ['key' => 'grands-ponts', 'label' => 'Grands-Ponts', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lagunes'],
    ['key' => 'la-me', 'label' => 'La Mé', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'lagunes'],

    // --- Montagnes -------------------------------------------------------
    ['key' => 'montagnes', 'label' => 'Montagnes', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'montagnes'],
    ['key' => 'cavally', 'label' => 'Cavally', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'montagnes'],
    ['key' => 'guemon', 'label' => 'Guémon', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'montagnes'],
    ['key' => 'tonkpi', 'label' => 'Tonkpi', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'montagnes'],

    // --- Sassandra-Marahoué ----------------------------------------------
    ['key' => 'sassandra-marahoue', 'label' => 'Sassandra-Marahoué', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'sassandra-marahoue'],
    ['key' => 'haut-sassandra', 'label' => 'Haut-Sassandra', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'sassandra-marahoue'],
    ['key' => 'marahoue', 'label' => 'Marahoué', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'sassandra-marahoue'],

    // --- Savanes ---------------------------------------------------------
    ['key' => 'savanes', 'label' => 'Savanes', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'savanes'],
    ['key' => 'bagoue', 'label' => 'Bagoué', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'savanes'],
    ['key' => 'poro', 'label' => 'Poro', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'savanes'],
    ['key' => 'tchologo', 'label' => 'Tchologo', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'savanes'],

    // --- Vallée du Bandama -----------------------------------------------
    ['key' => 'vallee-du-bandaman', 'label' => 'Vallée du Bandaman', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'vallee-du-bandaman'],
    ['key' => 'gbeke', 'label' => 'Gbêkê', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'vallee-du-bandaman'],
    ['key' => 'hambol', 'label' => 'Hambol', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'vallee-du-bandaman'],

    // --- Woroba ----------------------------------------------------------
    ['key' => 'woroba', 'label' => 'Woroba', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'woroba'],
    ['key' => 'bafing', 'label' => 'Bafing', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'woroba'],
    ['key' => 'bere', 'label' => 'Béré', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'woroba'],
    ['key' => 'worodougou', 'label' => 'Worodougou', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'woroba'],

    // --- Zanzan ----------------------------------------------------------
    ['key' => 'zanzan', 'label' => 'Zanzan', 'kind' => 'territory', 'level' => 'DISTRICT', 'district' => 'zanzan'],
    ['key' => 'bounkani', 'label' => 'Bounkani', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'zanzan'],
    ['key' => 'gontougo', 'label' => 'Gontougo', 'kind' => 'territory', 'level' => 'REGION', 'district' => 'zanzan'],

];
