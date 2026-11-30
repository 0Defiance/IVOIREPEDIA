<?php

/*
 * Couverture de presse — mesure décidée le 29 novembre 2026 (séance 151).
 *
 * Un article publié ne raconte pas seulement ce que son sujet a été : il
 * montre ce qui s'est passé, année après année. Le minimum est plus exigeant
 * pour une biographie, qui a une trajectoire à documenter, que pour un lieu,
 * une institution ou un thème.
 *
 * Les seuils sont posés ici avant d'être appliqués : la garde de publication
 * (`ArticleService::assertPublishable`) les lira quand le corpus portera des
 * jalons. Les activer aujourd'hui bloquerait la republication des 479
 * articles existants, dont aucun n'a encore de jalon de presse.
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

    /** Exiger des jalons de presse pour publier (activé en séance 155 au plus tôt). */
    'guard_publication' => false,
];
