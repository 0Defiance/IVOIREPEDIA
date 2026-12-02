<?php

/*
 * Couverture de presse — mesure décidée le 29 novembre 2026 (séance 151).
 *
 * Un article publié ne raconte pas seulement ce que son sujet a été : il
 * montre ce qui s'est passé, année après année. Le minimum est plus exigeant
 * pour une biographie, qui a une trajectoire à documenter, que pour un lieu,
 * une institution ou un thème.
 *
 * Deux gardes distinctes, réunies ici parce qu'elles portent toutes deux sur
 * les sources d'un article (séance 159) :
 * - `guard_publication` : exiger les jalons de presse (seuils ci-dessous) ;
 *   allumée depuis la séance 163 pour les seuls types de `guard_types` —
 *   les cinq institutions portent leurs dix jalons, les autres types
 *   restent hors garde tant que leur campagne n'est pas faite ;
 * - `guard_precise_pages` : refuser une source ou une image qui pointe
 *   l'accueil d'un site ; allumée, les 479 articles publiés la passent.
 *
 * Validation : un jalon de presse n'est public qu'avec l'article, donc après
 * la publication par un éditeur — c'est le rôle `canReview()` qui tranche.
 */
return [
    'minimum' => [
        'BIOGRAPHY' => 3,
        'REGION' => 2,
        'INSTITUTION' => 2,
        'TOPIC' => 2,
    ],

    /** Nombre d'années distinctes attendues entre le premier et le dernier jalon. */
    'years' => 2,

    /**
     * Exiger des jalons de presse pour publier (sens de la séance 151),
     * pour les types couverts par `guard_types` (campagne, séance 163).
     */
    'guard_publication' => true,

    /**
     * Types déjà couverts pendant la campagne de jalons (séance 160).
     *
     * Liste vide : dès que `guard_publication` est allumée, tous les types
     * sont gardés (comportement global d'origine). Liste non vide : seuls les
     * types listés le sont ; les autres restent publiables, ce qui permet
     * d'allumer la garde au fur et à mesure de la campagne, sans bloquer les
     * types encore incomplets. Seules les valeurs de `ArticleType` sont
     * admises : une faute de frappe refuse la publication au lieu de retirer
     * un type de la garde en silence (séance 161). Les institutions sont
     * entrées dans la campagne le 2 décembre 2026 (séance 163).
     */
    'guard_types' => ['INSTITUTION'],

    /**
     * Refuser la publication d'un article dont une source (ou l'adresse de
     * l'image de couverture) pointe vers l'accueil d'un site, et non vers une
     * page précise (séance 159). Vérifié sur les 479 articles publiés.
     */
    'guard_precise_pages' => true,
];
