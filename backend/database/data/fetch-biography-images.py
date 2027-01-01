#!/usr/bin/env python3
"""Trouve le portrait de tête de chaque biographie sur Wikipédia/Commons.

Même méthode que `fetch-article-images.py`, appliquée aux fiches de
`personalities.php` : l'image de tête de la notice Wikipédia francophone
correspondante est celle que les contributeurs ont retenue comme
représentative de la personne. Le script lit l'adresse Wikipédia de chaque
fiche dans `personalities.php`, récupère l'image de tête, puis sa licence,
son auteur et sa page de description depuis Commons.

L'image n'est gardée que si Commons fournit une licence, une adresse et une
page de description : une image sans mention de licence est écartée. Trois
personnes dont la notice n'a pas d'image de tête reçoivent un portrait choisi
à la main dans `EXTRA_FILES`. Quatre-vingt-dix portraits officiels ivoiriens publiés
sous licence ouverte gouv.ci sont figés dans `GOUV_CI_PORTRAITS`, et six
portraits Commons choisis à la main dans `COMMONS_PORTRAITS`.

Le résultat est figé dans `biography-images.json`, relu par
`build-article-images.py` pour écrire `article-images.php`.

Usage : python database/data/fetch-biography-images.py
"""

import json
import os
import re
import time
import urllib.error
import urllib.parse
import urllib.request

WIKI = "https://fr.wikipedia.org/w/api.php"
COMMONS = "https://commons.wikimedia.org/w/api.php"
UA = "Ivoirepedia/1.0 (encyclopedie libre; contact: ivoirepedia@alwaysdata.net)"

# Portraits retenus à la main quand la notice n'a pas d'image de tête :
# fichiers Commons avec leur licence vérifiée.
EXTRA_FILES = {
    "aruna-dindane": "Aruna Dindane.jpeg",
    "chantal-taiba": "Chantal Taiba 2024 (cropped).jpg",
    "christian-kouame": "Christian Kouamé (cropped).jpg",
    "lambert-amon-tanoh": "Lambert Amon Tanoh.jpg",
}

# Portraits officiels publiés sur des sites du programme gouv.ci. Leurs
# mentions légales offrent les contenus sous licence ouverte, avec le crédit
# par défaut du pôle de production photographique des services gouvernementaux.
# Les fichiers sont copiés dans public/images/portraits/ et servis par notre
# domaine, car les sites gouv.ci n'autorisent pas leur lecture directe depuis
# l'application web (absence d'en-tête CORS).
GOUV_CI_CREDIT = "Pôle de production photographique des services gouvernementaux"
GOUV_CI_LICENSE = "Licence ouverte gouv.ci"
GOUV_CI_PORTRAITS = {
    "abdoulaye-sawadogo": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/abdoulaye-sawadogo.jpg",
        "width": 1222,
        "alt": "Photographie d’Abdoulaye Sawadogo.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "abou-bamba": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/abou-bamba.jpg",
        "width": 350,
        "alt": "Photographie d’Abou Bamba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "adama-dosso": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/adama-dosso.jpg",
        "width": 350,
        "alt": "Photographie d’Adama Dosso.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "adje-silas-metch": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/adje-silas-metch.jpg",
        "width": 350,
        "alt": "Photographie d’Adjé Silas Metch.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "albert-kakou-tiapani": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/albert-kakou-tiapani.jpg",
        "width": 180,
        "alt": "Photographie d’Albert Kakou Tiapani.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "amadou-thiam": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/amadou-thiam.jpg",
        "width": 1280,
        "alt": "Photographie d’Amadou Thiam.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "anaky-kobena": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/anaky-kobena.jpg",
        "width": 378,
        "alt": "Photographie d’Anaky Kobéna.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "bernard-kini-comoe": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/bernard-kini-comoe.jpg",
        "width": 350,
        "alt": "Photographie de Bernard Kini Comoé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "boueka-nabo-clement": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/boueka-nabo-clement.jpg",
        "width": 62,
        "alt": "Photographie de Bouéka Nabo Clément.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/11",
    },
    "camille-alliali": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/camille-alliali.jpg",
        "width": 1200,
        "alt": "Photographie de Camille Alliali.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://diplomatie.gouv.ci/anciens-ministres",
    },
    "charles-darius-ake-atchimon": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/charles-darius-ake-atchimon.jpg",
        "width": 62,
        "alt": "Photographie de Charles Darius Aké Atchimon.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/11",
    },
    "clotilde-ohouochi": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/clotilde-ohouochi.jpg",
        "width": 274,
        "alt": "Photographie de Clotilde Ohouochi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.emploi.gouv.ci/anciens-ministres",
    },
    "daniel-aka-ahizi": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/daniel-aka-ahizi.jpg",
        "width": 388,
        "alt": "Photographie de Daniel Aka Ahizi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "daniel-cheick-bamba": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/daniel-cheick-bamba.gif",
        "width": 62,
        "alt": "Photographie de Daniel Cheick Bamba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/1",
    },
    "denis-bra-kanon": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/denis-bra-kanon.jpg",
        "width": 1214,
        "alt": "Photographie de Denis Bra Kanon.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "djibril-ouattara": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/djibril-ouattara.jpg",
        "width": 350,
        "alt": "Photographie de Djibril Ouattara.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "eric-kahe": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/eric-kahe.jpg",
        "width": 231,
        "alt": "Photographie d’Éric Kahé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "ezan-akele": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/ezan-akele.jpg",
        "width": 392,
        "alt": "Photographie d’Ezan Akélé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "fatoumata-bamba": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/fatoumata-bamba.jpg",
        "width": 62,
        "alt": "Photographie de Fatoumata Bamba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/2",
    },
    "guy-alain-emmanuel-gauze": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/guy-alain-emmanuel-gauze.jpg",
        "width": 231,
        "alt": "Photographie de Guy-Alain Emmanuel Gauze.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "henriette-lagou-adjoua": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/henriette-lagou-adjoua.jpg",
        "width": 225,
        "alt": "Photographie d’Henriette Lagou Adjoua.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://famille.gouv.ci/anciens-ministres",
    },
    "kabran-appiah": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/kabran-appiah.jpg",
        "width": 1084,
        "alt": "Photographie de Kabran Appiah.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "lambert-kouassi-konan": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/lambert-kouassi-konan.jpg",
        "width": 1280,
        "alt": "Photographie de Lambert Kouassi Konan.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "lancine-gon-coulibaly": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/lancine-gon-coulibaly.jpg",
        "width": 180,
        "alt": "Photographie de Lanciné Gon Coulibaly.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "laurent-atsain-achi": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/laurent-atsain-achi.jpg",
        "width": 450,
        "alt": "Photographie de Laurent Atsain Achi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.emploi.gouv.ci/anciens-ministres",
    },
    "maurice-seri-gnoleba": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/maurice-seri-gnoleba.jpg",
        "width": 231,
        "alt": "Photographie de Maurice Séri Gnoléba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "yacouba-hien-sie": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/yacouba-hien-sie.jpg",
        "width": 350,
        "alt": "Photographie de Yacouba Hien Sié.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "yapo-calice": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/yapo-calice.jpg",
        "width": 231,
        "alt": "Photographie de Yapo Calice.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "yaya-ouattara": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/yaya-ouattara.jpg",
        "width": 500,
        "alt": "Photographie de Yaya Ouattara.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://famille.gouv.ci/anciens-ministres",
    },
    "youssouf-soumahoro": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/youssouf-soumahoro.jpg",
        "width": 76,
        "alt": "Photographie de Youssouf Soumahoro.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
}

GOUV_CI_PORTRAITS.update({
    "abdoulaye-coulibaly": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/abdoulaye-coulibaly.jpg",
        "width": 455,
        "alt": "Photographie d’Abdoulaye Coulibaly.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.entretienroutier.gouv.ci/anciens-ministres",
    },
    "abdoulaye-kone": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/abdoulaye-kone.jpg",
        "width": 198,
        "alt": "Photographie d’Abdoulaye Koné.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.plan.gouv.ci/anciens-ministres",
    },
    "adou-kouadio": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/adou-kouadio.jpg",
        "width": 231,
        "alt": "Photographie d’Adou Kouadio.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "alassane-salif-n-diaye": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/alassane-salif-n-diaye.jpg",
        "width": 720,
        "alt": "Photographie d’Alassane Salif N'Diaye.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://culture.gouv.ci/anciens-ministres",
    },
    "albert-aggrey": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/albert-aggrey.jpg",
        "width": 76,
        "alt": "Photographie d’Albert Aggrey.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/12",
    },
    "alexis-thierry-lebbe": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/alexis-thierry-lebbe.jpg",
        "width": 1280,
        "alt": "Photographie d’Alexis Thierry Lebbé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "alphonse-yao-kouma": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/alphonse-yao-kouma.jpg",
        "width": 191,
        "alt": "Photographie d’Alphonse Yao Kouma.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://emploi.gouv.ci/anciens-ministres",
    },
    "amoakon-edjampan-thiemele": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/amoakon-edjampan-thiemele.jpg",
        "width": 231,
        "alt": "Photographie d’Amoakon Edjampan Thiémélé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "ange-francois-barry-battesti": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/ange-francois-barry-battesti.jpg",
        "width": 1102,
        "alt": "Photographie d’Ange François Barry Battesti.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "angele-boka": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/angele-boka.jpg",
        "width": 240,
        "alt": "Photographie d’Angèle Boka.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://environnement.gouv.ci/anciens-ministres",
    },
    "antoine-brou-tanoh": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/antoine-brou-tanoh.jpg",
        "width": 682,
        "alt": "Photographie d’Antoine Brou Tanoh.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://environnement.gouv.ci/anciens-ministres",
    },
    "aoussou-koffi": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/aoussou-koffi.jpg",
        "width": 1280,
        "alt": "Photographie d’Aoussou Koffi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "auguste-severin-miremont": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/auguste-severin-miremont.jpg",
        "width": 1280,
        "alt": "Photographie d’Auguste Séverin Miremont.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "bamba-morifere": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/bamba-morifere.jpg",
        "width": 592,
        "alt": "Photographie de Bamba Moriféré.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://emploi.gouv.ci/anciens-ministres",
    },
    "benjamin-atse-yapo": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/benjamin-atse-yapo.jpg",
        "width": 62,
        "alt": "Photographie de Benjamin Atsé Yapo.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/6",
    },
    "boniface-britto": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/boniface-britto.jpg",
        "width": 474,
        "alt": "Photographie de Boniface Britto.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.plan.gouv.ci/anciens-ministres",
    },
    "camille-gris": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/camille-gris.jpg",
        "width": 137,
        "alt": "Photographie de Camille Gris.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://emploi.gouv.ci/anciens-ministres",
    },
    "charles-bauza-donwahi": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/charles-bauza-donwahi.jpg",
        "width": 1280,
        "alt": "Photographie de Charles Bauza Donwahi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "claire-therese-elisabeth-grah": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/claire-therese-elisabeth-grah.jpg",
        "width": 480,
        "alt": "Photographie de Claire Thérèse Elisabeth Grah.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.famille.gouv.ci/anciens-ministres",
    },
    "daniel-anipo": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/daniel-anipo.jpg",
        "width": 231,
        "alt": "Photographie de Daniel Anipo.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "desire-boni": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/desire-boni.jpg",
        "width": 1280,
        "alt": "Photographie de Désiré Boni.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "djikalou-saint-cyr": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/djikalou-saint-cyr.jpg",
        "width": 231,
        "alt": "Photographie de Djikalou Saint-Cyr.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "duon-sadia": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/duon-sadia.jpg",
        "width": 548,
        "alt": "Photographie de Duon Sadia.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.culture.gouv.ci/anciens-ministres",
    },
    "emile-guirieoulou": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/emile-guirieoulou.jpg",
        "width": 400,
        "alt": "Photographie de Émile Guiriéoulou.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://emploi.gouv.ci/anciens-ministres",
    },
    "emilienne-boby": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/emilienne-boby.jpg",
        "width": 500,
        "alt": "Photographie de Émilienne Boby.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.famille.gouv.ci/anciens-ministres",
    },
    "etienne-ahin": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/etienne-ahin.jpg",
        "width": 137,
        "alt": "Photographie de Étienne Ahin.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://emploi.gouv.ci/anciens-ministres",
    },
    "ferdinand-kacou-angora": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/ferdinand-kacou-angora.jpg",
        "width": 231,
        "alt": "Photographie de Ferdinand Kacou Angora.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "gilles-laubhouet": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/gilles-laubhouet.jpg",
        "width": 474,
        "alt": "Photographie de Gilles Laubhouet.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.plan.gouv.ci/anciens-ministres",
    },
    "grah-kadji": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/grah-kadji.jpg",
        "width": 1280,
        "alt": "Photographie de Grah Kadji.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "gnenema-mamadou-coulibaly": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/gnenema-mamadou-coulibaly.jpg",
        "width": 350,
        "alt": "Photographie de Gnénéma Mamadou Coulibaly.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/13",
    },
    "gohorey-houga-bi": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/gohorey-houga-bi.jpg",
        "width": 62,
        "alt": "Photographie de Gohorey Houga Bi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/6",
    },
    "jacques-andoh": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/jacques-andoh.jpg",
        "width": 206,
        "alt": "Photographie de Jacques Andoh.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://environnement.gouv.ci/anciens-ministres",
    },
    "jean-lorougnon-guede": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/jean-lorougnon-guede.jpg",
        "width": 350,
        "alt": "Photographie de Jean Lorougnon Guédé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://enseignement.gouv.ci/anciens-ministres",
    },
    "jean-michel-moulod": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/jean-michel-moulod.jpg",
        "width": 400,
        "alt": "Photographie de Jean Michel Moulod.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.entretienroutier.gouv.ci/anciens-ministres",
    },
    "joel-n-guessan": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/joel-n-guessan.gif",
        "width": 62,
        "alt": "Photographie de Joël N’Guessan.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/1",
    },
    "karim-fadiga": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/karim-fadiga.jpg",
        "width": 180,
        "alt": "Photographie de Karim Fadiga.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://environnement.gouv.ci/anciens-ministres",
    },
    "koffi-luc": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/koffi-luc.jpg",
        "width": 363,
        "alt": "Photographie de Koffi Luc.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "kone-dramane": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/kone-dramane.jpg",
        "width": 183,
        "alt": "Photographie de Koné Dramane.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://culture.gouv.ci/anciens-ministres",
    },
    "kouame-secre-richard": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/kouame-secre-richard.jpg",
        "width": 270,
        "alt": "Photographie de Kouamé Sécré Richard.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.tourisme.gouv.ci/anciens-ministres",
    },
    "lia-bi-douayoua": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/lia-bi-douayoua.jpg",
        "width": 1280,
        "alt": "Photographie de Lia Bi Douayoua.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "loma-cisse-matto": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/loma-cisse-matto.jpg",
        "width": 76,
        "alt": "Photographie de Loma Cissé Matto.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/12",
    },
    "loua-diomande": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/loua-diomande.jpg",
        "width": 1280,
        "alt": "Photographie de Loua Diomandé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "m-boua-christophe": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/m-boua-christophe.jpg",
        "width": 1200,
        "alt": "Photographie de M’Boua Christophe.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://diplomatie.gouv.ci/anciens-ministres",
    },
    "michel-badia-yoro": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/michel-badia-yoro.jpg",
        "width": 350,
        "alt": "Photographie de Michel Badia Yoro.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.entretienroutier.gouv.ci/anciens-ministres",
    },
    "mohamed-diawara": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/mohamed-diawara.jpg",
        "width": 365,
        "alt": "Photographie de Mohamed Diawara.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.plan.gouv.ci/anciens-ministres",
    },
    "nicolas-kouandi-angba": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/nicolas-kouandi-angba.jpg",
        "width": 231,
        "alt": "Photographie de Nicolas Kouandi Angba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "norbert-anet-kablan": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/norbert-anet-kablan.jpg",
        "width": 270,
        "alt": "Photographie de Norbert Anet Kablan.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.tourisme.gouv.ci/anciens-ministres",
    },
    "oumar-diarra": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/oumar-diarra.jpg",
        "width": 474,
        "alt": "Photographie d’Oumar Diarra.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.plan.gouv.ci/anciens-ministres",
    },
    "patrice-kouame": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/patrice-kouame.jpg",
        "width": 183,
        "alt": "Photographie de Patrice Kouamé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://emploi.gouv.ci/anciens-ministres",
    },
    "philippe-dakpa-legre": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/philippe-dakpa-legre.jpg",
        "width": 350,
        "alt": "Photographie de Philippe Dakpa Legré.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/25",
    },
    "safiatou-ba-n-daw": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/safiatou-ba-n-daw.jpg",
        "width": 1280,
        "alt": "Photographie de Safiatou Ba N’Daw.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "sama-damalan-henri-cesar": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/sama-damalan-henri-cesar.jpg",
        "width": 1280,
        "alt": "Photographie de Sama Damalan Henri César.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "souleymane-coty-diakite": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/souleymane-coty-diakite.jpg",
        "width": 1280,
        "alt": "Photographie de Souleymane Coty Diakité.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "timite-ahmed": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/timite-ahmed.jpg",
        "width": 1280,
        "alt": "Photographie de Timité Ahmed.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "vamoussa-bamba": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/vamoussa-bamba.jpg",
        "width": 1280,
        "alt": "Photographie de Vamoussa Bamba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "vanie-bi-tra": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/vanie-bi-tra.jpg",
        "width": 137,
        "alt": "Photographie de Vanié Bi Tra.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://emploi.gouv.ci/anciens-ministres",
    },
    "vincent-lohoues": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/vincent-lohoues.jpg",
        "width": 1040,
        "alt": "Photographie de Vincent Lohoues.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://environnement.gouv.ci/anciens-ministres",
    },
    "vincent-pierre-lokrou": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/vincent-pierre-lokrou.jpg",
        "width": 1000,
        "alt": "Photographie de Vincent Pierre Lokrou.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "yao-nicolas-kouassi-akon": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/yao-nicolas-kouassi-akon.jpg",
        "width": 231,
        "alt": "Photographie d’Yao Nicolas Kouassi Akon.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "zohin-honore": {
        "url": "https://ivoirepedia.alwaysdata.net/images/portraits/zohin-honore.jpg",
        "width": 240,
        "alt": "Photographie de Zohin Honoré.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://environnement.gouv.ci/anciens-ministres",
    },
})

# Six portraits Commons choisis à la main (licence et auteur vérifiés).
COMMONS_PORTRAITS = {
    "alcide-kacou": {
        "url": "https://upload.wikimedia.org/wikipedia/commons/d/dd/Aankomst_op_Schiphol_van_minister_Aleide_Kacou_van_Ivoorkust_met_echtgenote_en_N%2C_Bestanddeelnr_915-7276_%28cropped%29.jpg",
        "width": 1224,
        "alt": "Photographie d’Alcide Kacou.",
        "credit": "Hugo van Gelderen / Anefo",
        "license": "CC0",
        "page": "https://commons.wikimedia.org/wiki/File:Aankomst_op_Schiphol_van_minister_Aleide_Kacou_van_Ivoorkust_met_echtgenote_en_N,_Bestanddeelnr_915-7276_(cropped).jpg",
    },
    "cisse-ibrahima": {
        "url": "https://upload.wikimedia.org/wikipedia/commons/5/56/Ibrahim_Bacongo_Ciss%C3%A9_1.jpg",
        "width": 1519,
        "alt": "Photographie de Cissé Ibrahima.",
        "credit": "Miensah02",
        "license": "CC BY 4.0",
        "page": "https://commons.wikimedia.org/wiki/File:Ibrahim_Bacongo_Ciss%C3%A9_1.jpg",
    },
    "lamine-fadiga": {
        "url": "https://upload.wikimedia.org/wikipedia/commons/d/d6/MLF02.jpg",
        "width": 1497,
        "alt": "Photographie de Lamine Fadiga.",
        "credit": "Konon2",
        "license": "CC BY-SA 4.0",
        "page": "https://commons.wikimedia.org/wiki/File:MLF02.jpg",
    },
    "marthe-biley-achi-brou": {
        "url": "https://upload.wikimedia.org/wikipedia/commons/2/2a/Marthe_Solange_Achy_Brou.jpg",
        "width": 2727,
        "alt": "Photographie de Marthe Biley Achi Brou.",
        "credit": "Aristidek5maya",
        "license": "CC0",
        "page": "https://commons.wikimedia.org/wiki/File:Marthe_Solange_Achy_Brou.jpg",
    },
    "michel-gueu": {
        "url": "https://upload.wikimedia.org/wikipedia/commons/a/a5/Photo_M_Gueu.jpg",
        "width": 364,
        "alt": "Photographie de Michel Gueu.",
        "credit": "suis",
        "license": "CC0",
        "page": "https://commons.wikimedia.org/wiki/File:Photo_M_Gueu.jpg",
    },
    "ouattara-gnonzie": {
        "url": "https://upload.wikimedia.org/wikipedia/commons/0/00/Ouattara_Gnonzi%C3%A9_02.jpg",
        "width": 1824,
        "alt": "Photographie d’Ouattara Gnonzié.",
        "credit": "Kouakou Love",
        "license": "CC0",
        "page": "https://commons.wikimedia.org/wiki/File:Ouattara_Gnonzi%C3%A9_02.jpg",
    },
}

# Fiche sans adresse Wikipédia dans ses références : le nom et la notice sont
# ajoutés ici pour que le portrait soit cherché comme les autres.
EXTRA_PEOPLE = {
    "dj-arafat": ("DJ Arafat", "DJ Arafat"),
}

# Licences non retenues : « Attribution » sans code vérifiable (une seule
# fiche, Siméon Aké, dont le portrait reste sans illustration).
SKIPPED_LICENSES = {"Attribution"}

# Mentions d'auteur corrigées à la main, sans changer la licence ni la source.
CREDIT_FIX = {
    "romaric": "Sevilla FC",
    "lambert-amon-tanoh": "Commission européenne / EC Audiovisual Service",
}


def api(url, params):
    query = urllib.parse.urlencode(params)
    request = urllib.request.Request(f"{url}?{query}", headers={"User-Agent": UA})
    for attempt in range(5):
        try:
            with urllib.request.urlopen(request, timeout=40) as response:
                return json.load(response)
        except urllib.error.HTTPError as error:
            if error.code != 429 or attempt == 4:
                raise
            time.sleep(10 * (attempt + 1))
    raise RuntimeError("API indisponible")


def strip_html(value):
    text, out, inside = value or "", [], False
    for char in text:
        if char == "<":
            inside = True
        elif char == ">":
            inside = False
        elif not inside:
            out.append(char)
    return " ".join("".join(out).split())


def read_personalities():
    """Lit slug, nom et adresse Wikipédia des fiches de biographies."""
    people = {}
    base = os.path.dirname(os.path.abspath(__file__))
    for filename in ("personalities.php", "ministers.php"):
        path = os.path.join(base, filename)
        if not os.path.exists(path):
            continue
        with open(path, encoding="utf-8") as handle:
            source = handle.read()

        for block in re.split(r"\n\s+\[\n", source):
            slug = re.search(r"'slug' => '([^']+)'", block)
            if not slug:
                continue
            name = re.search(r"'name' => '([^']+)'", block)
            wiki = re.search(r"'url' => '(https://fr\.wikipedia\.org/wiki/[^']+)'", block)
            if not wiki:
                continue
            title = urllib.parse.unquote(wiki.group(1).split("/wiki/", 1)[1])
            people.setdefault(slug.group(1), (name.group(1) if name else slug.group(1), title.replace("_", " ").split("#")[0]))
    return people


def lead_files(titles):
    """Image de tête de chaque notice Wikipédia (40 titres par requête)."""
    items = list(titles.items())
    found = {}
    for start in range(0, len(items), 40):
        chunk = dict(items[start:start + 40])
        payload = api(WIKI, {
            "action": "query",
            "format": "json",
            "redirects": "1",
            "prop": "pageimages",
            "piprop": "name",
            "titles": "|".join(chunk.values()),
        })
        query = payload.get("query") or {}
        reverse = {title: slug for slug, title in chunk.items()}
        normalized = {entry["to"]: entry["from"] for entry in query.get("normalized") or []}
        redirects = {entry["to"]: entry["from"] for entry in query.get("redirects") or []}
        for page in (query.get("pages") or {}).values():
            title = page.get("title")
            slug = reverse.get(title)
            follow = title
            for mapping in (redirects, normalized):
                while follow in mapping:
                    follow = mapping[follow]
                    slug = slug or reverse.get(follow)
            if not slug:
                continue
            if page.get("pageimage"):
                found[slug] = page["pageimage"]
        time.sleep(1)
    return found


def commons_metadata(files):
    meta = {}
    names = sorted(set(files.values()) | set(EXTRA_FILES.values()))
    for start in range(0, len(names), 20):
        chunk = names[start:start + 20]
        payload = api(COMMONS, {
            "action": "query",
            "format": "json",
            "prop": "imageinfo",
            "iiprop": "url|size|extmetadata",
            "iiurlwidth": "1280",
            "titles": "|".join(f"File:{name}" for name in chunk),
        })
        for page in ((payload.get("query") or {}).get("pages") or {}).values():
            info = (page.get("imageinfo") or [{}])[0]
            values = info.get("extmetadata") or {}
            title = page.get("title", "").removeprefix("File:")
            meta[title.replace(" ", "_")] = {
                "url": (info.get("thumburl") or "").split("?")[0],
                "width": info.get("width"),
                "page": info.get("descriptionurl"),
                "license": strip_html((values.get("LicenseShortName") or {}).get("value")),
                "artist": strip_html((values.get("Artist") or {}).get("value")),
                "credit": strip_html((values.get("Credit") or {}).get("value")),
            }
        time.sleep(1)
    return meta


def alt_text(name):
    if name[:1].upper() in "AEIOUYH":
        return f"Photographie d’{name}."
    return f"Photographie de {name}."


def main():
    people = read_personalities()
    people.update(EXTRA_PEOPLE)
    leads = lead_files({slug: title for slug, (_, title) in people.items()})
    files = dict(leads)
    files.update(EXTRA_FILES)
    meta = commons_metadata(files)

    result = {}
    for slug in sorted(people):
        if slug not in files:
            continue
        details = meta.get(files[slug].replace(" ", "_"))
        if not details or not details["url"] or not details["page"] or not details["license"]:
            continue
        if details["license"] in SKIPPED_LICENSES:
            continue
        artist = details["artist"]
        if "Unknown authorUnknown author" in artist:
            artist = "Auteur inconnu"
        elif not artist:
            artist = details["credit"] or "Wikimedia Commons"
        name = people[slug][0]
        entry = {
            "url": details["url"],
            "width": details["width"],
            "alt": alt_text(name),
            "credit": CREDIT_FIX.get(slug, artist),
            "license": details["license"],
            "page": details["page"],
        }
        if not entry["width"]:
            entry.pop("width")
        result[slug] = entry

    result = dict(sorted({**result, **GOUV_CI_PORTRAITS, **COMMONS_PORTRAITS}.items()))

    path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "biography-images.json")
    with open(path, "w", encoding="utf-8", newline="\n") as handle:
        json.dump(result, handle, ensure_ascii=False, indent=2)
        handle.write("\n")
    print(f"{len(result)} portraits écrits dans {path}")
    without = [slug for slug in people if slug not in result]
    print(f"sans portrait ({len(without)}) : {', '.join(without)}")


if __name__ == "__main__":
    main()
