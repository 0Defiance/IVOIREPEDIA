<?php

/*
 * Couverture de presse — mesure décidée le 29 novembre 2026 (séance 151).
 *
 * Un article publié ne raconte pas seulement ce que son sujet a été : il
 * montre ce qui s'est passé, année après année. Le minimum est plus exigeant
 * pour une biographie, qui a une trajectoire à documenter, que pour un lieu,
 * une institution ou un thème.
 *
 * Les seuils restent posés ici avant d'être appliqués : la couverture de
 * presse n'est pas encore une condition de publication (séance 158). Mesuré
 * en production le 2 décembre 2026 : **10 articles sur 479** portent leurs
 * jalons (les dix biographies de la séance 152), 469 n'en ont aucun — les
 * exiger aujourd'hui bloquerait leur republication. La garde de publication
 * vérifie donc, elle, que chaque source est une page précise (séance 158).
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
     * Refuser la publication d'un article dont une source (ou l'adresse de
     * l'image de couverture) pointe vers l'accueil d'un site, et non vers une
     * page précise (séance 158). Les 479 articles publiés passent cette
     * vérification ; les seuils de presse ci-dessus restent à part.
     */
    'guard_publication' => true,
];
