#!/usr/bin/env python3
"""Construit `article-images.php` : une illustration sourcée par article.

La sélection ci-dessous est faite à la main à partir des candidats renvoyés
par `fetch-article-images.py` : image de tête de l'article Wikipédia quand
elle existe, sinon une photographie Commons du sujet ou du lieu concerné.
Les portraits des biographies viennent de `biography-images.json`, écrit par
`fetch-biography-images.py` : photos Commons et quatre-vingt-deux portraits officiels
ivoiriens publiés sous licence ouverte gouv.ci, complétés par cinq portraits
Commons choisis à la main. Chaque entrée garde le
fichier d'origine, sa page de description, sa licence et son auteur, pour que
la mention affichée sous l'image soit vérifiable.

Usage : python database/data/build-article-images.py
"""

import json
import os
import time
import urllib.error
import urllib.parse
import urllib.request

COMMONS = "https://commons.wikimedia.org/w/api.php"
UA = "Ivoirepedia/1.0 (encyclopedie libre; contact: ivoirepedia@alwaysdata.net)"

# slug -> (fichier Commons, texte alternatif)
CHOICES = {
    "abidjan": ("WikiConvFr23 à Abidjan en Cote d'Ivoire vue panoramique de la ville du Plateau depuis Grand Hotel.jpg", "Vue panoramique du Plateau depuis le Grand Hôtel, à Abidjan."),
    "cocody": ("Abidjan Cocody view 14226838979.jpg", "Vue de la commune de Cocody, à Abidjan."),
    "koumassi": ("Gand carrefoure de Koumassi A 01.jpg", "Le grand carrefour de Koumassi après les travaux de réhabilitation."),
    "le-plateau": ("Le Plateau depuis Treichville – Abidjan.jpg", "Le Plateau vu depuis Treichville, de l'autre côté de la lagune Ébrié."),
    "marcory": ("Abidjan depuis le Liva Novotel.jpg", "Vue de la commune de Marcory depuis le Liva Novotel, à Abidjan."),
    "treichville": ("Pont de Gaulle et Treichville, Abidjan.jpg", "Le pont Charles-de-Gaulle et Treichville, à Abidjan."),
    "abobo": ("Mairie Abobo.jpg", "La mairie d'Abobo, sur l'avenue qui traverse le centre de la commune."),
    "adjame": ("Rond-point Liberté Adjamé.jpg", "Le rond-point de la Liberté, au cœur d'Adjamé."),
    "anyama": ("Boulevard Mohamed VI( Anyama).jpg", "Le boulevard Mohamed-VI, l'un des axes d'Anyama."),
    "attecoube": ("Entrée du Sanctuaire Marial d'Attécoubé.JPG", "L'entrée du sanctuaire marial d'Attécoubé."),
    "bingerville": ("La sablière.jpg", "Une allée de la sablière, à Bingerville."),
    "port-bouet": ("Le paysage en mouvement de la commune de Port-Bouet.jpg", "Le paysage en mouvement de la commune de Port-Bouët."),
    "songon": ("Bléssoué Agban d'Adiapoté (Songon).JPG", "Bléssoué Agban d'Adiapoté, dans la commune de Songon."),
    "yopougon": ("Carrefour Saint André Yopougon SICOGI.jpg", "Le carrefour Saint-André, à Yopougon SICOGI."),
    "ahmadou-kourouma": ("Ahmadou Kourouma-FIG 2000 (3).jpeg", "L'écrivain Ahmadou Kourouma au Festival international de géographie de 2000."),
    "alassane-ouattara": ("Alassane Ouattara UNESCO 09-2011.jpg", "Alassane Ouattara en 2011, à l'Unesco."),
    "alpha-blondy": ("Alpha Blondy 013 Tilburg.jpg", "Alpha Blondy en concert à Tilburg."),
    "assemblee-nationale": ("Le Plateau depuis le Pont ADO – Abidjan.jpg", "Le Plateau, quartier des institutions à Abidjan, vu depuis le pont Alassane-Ouattara."),
    "attieke": ("Plat attiéké.jpg", "Une assiette d'attiéké servie avec du poisson et des tomates."),
    "basilique-notre-dame-de-la-paix": ("Basilique notre Dame de la Paix de Yamoussoukro 1.jpg", "La basilique Notre-Dame-de-la-Paix de Yamoussoukro."),
    "bouake": ("Place de la paix de Bouaké (La promenade) 01.jpg", "La place de la Paix de Bouaké et sa promenade."),
    "conseil-constitutionnel": ("PlateauSudAbidjanApril2016.JPG", "Immeubles du Plateau, à Abidjan, où siègent les institutions de la République."),
    "constitution-ivoirienne-de-2016": ("Drapeau ivoirien sur le rocher des amoureux, une plage de San-Pédro 01.jpg", "Le drapeau ivoirien flottant sur la plage du rocher des amoureux, à San-Pédro."),
    "coup-d-etat-de-1999": ("Robert Guéï 2.jpg", "Le général Robert Guéï, chef de l'État ivoirien de décembre 1999 à octobre 2000."),
    "crise-politique-de-2002-2011": ("CemaFn.jpg", "Le général Soumaïla Bakayoko, chef d'état-major des Forces nouvelles de Côte d'Ivoire."),
    "didier-drogba": ("Didier Drogba (2019) (cropped2).jpg", "Didier Drogba en 2019."),
    "felix-houphouet-boigny": ("Félix Houphouët-Boigny 1962-07-16.jpg", "Félix Houphouët-Boigny en 1962."),
    "grand-bassam": ("Entrée du palais royal de Grand-Bassam.jpg", "L'entrée du palais royal de Grand-Bassam."),
    "henri-konan-bedie": ("Henri Konan Bédié (P001954018AH).jpg", "Henri Konan Bédié."),
    "independance-de-la-cote-d-ivoire": ("Félix Houphouët-Boigny in 1958.jpg", "Félix Houphouët-Boigny en 1958, deux ans avant l'indépendance du pays."),
    "korhogo": ("Place centrale Korhogo, photo.jpg", "La place centrale de Korhogo."),
    "l-anacarde": ("Cashew nut tree Anacardium occidentale with unripe cashew apples and nuts at Goa DSCF0333 (8).JPG", "Un anacardier portant des noix de cajou encore vertes."),
    "l-hevea": ("Rubber tapping 3.jpg", "Saignée d'un hévéa : le latex coule dans un godet."),
    "la-brvm": ("BRVM.jpg", "Le siège de la Bourse régionale des valeurs mobilières à Abidjan."),
    "laurent-gbagbo": ("Laurent Gbagbo 2022 (cropped).jpg", "Laurent Gbagbo en 2022."),
    "le-bandama": ("Bandama1.JPG", "Le Bandama et ses rives."),
    "le-baoule": ("Brooklyn Museum 61.3 Male Figure Waka Sran (5).jpg", "Figure masculine waka sran attribuée aux Baoulé, conservée au Brooklyn Museum."),
    "le-bete": ("Brooklyn Museum 56.6.96 Standing Female Figure (2).jpg", "Figure féminine attribuée aux Bété, conservée au Brooklyn Museum."),
    "le-cacao-en-cote-d-ivoire": ("Cocoa tree with pods.jpg", "Un cacaoyer et ses cabosses."),
    "le-coupe-decale": ("TAM SIR et la team Paya au FEMUA en 2024 à Abidjan 17.jpg", "Le groupe TAM SIR et la team Paya sur scène au FEMUA 2024, à Abidjan."),
    "le-dan": ("Pagne traditionnel Yacouba en pays Yacouba.JPG", "Un pagne traditionnel yacouba."),
    "le-dioula": ("Mariage dioula 03.jpg", "Une cérémonie de mariage dioula."),
    "le-franc-cfa": ("Mille francs CFA.jpg", "Billets de mille francs CFA."),
    "le-goli": ("Goli Dance Mask, Cote d'Ivoire, Baule people, 1950s, wood - Chazen Museum of Art - DSC01757.JPG", "Masque de danse goli baoulé conservé au Chazen Museum of Art."),
    "le-kedjenou": ("Kedjenou de Poisson.JPG", "Un kedjenou de poisson."),
    "le-nouchi": ("Street of Abidjan.jpg", "Une rue d'Abidjan."),
    "le-port-d-abidjan": ("Abidjan port warehouses Cote d'Ivoire.jpg", "Les entrepôts du port d'Abidjan."),
    "le-senoufo": ("Woman Xenofu.jpg", "Une femme sénoufo."),
    "le-zaouli": ("Cizaouli.jpg", "Un danseur de zaouli."),
    "le-zouglou": ("Percussionnistes Zouglou au Femua 15.jpg", "Des percussionnistes zouglou au FEMUA."),
    "les-akan": ("Abouré people - peuple Abouré 13.jpg", "Des Abouré, un peuple akan de Côte d'Ivoire."),
    "man": ("Les cascades de Man.jpg", "Les cascades de Man."),
    "marche-des-femmes-de-1949": ("Ecriture en dessous de la statue en Hommage à la Marche des Femmes sur Bassam.JPG", "La statue rendant hommage à la marche des femmes de 1949, à Grand-Bassam."),
    "mont-nimba": ("Mount Nimba Strict Nature Reserve-108450.jpg", "Le mont Nimba et sa réserve naturelle."),
    "parc-national-de-la-comoe": ("Comoé national park on the wayto Gaoui.jpg", "Le parc national de la Comoé."),
    "parc-national-de-tai": ("Taï National Park (24148248710).jpg", "Le parc national de Taï."),
    "parc-national-du-banco": ("Forêt du banco ( Côte d'Ivoire ).jpg", "La forêt du Banco, à Abidjan."),
    "president-de-la-republique": ("PalaisPrésidentielAbidjan2016.jpg", "Le palais présidentiel d'Abidjan."),
    "robert-guei": ("Guéï Robert 1.jpg", "Le général Robert Guéï."),
    "royaume-de-kong": ("Kong3.jpg", "La mosquée de Kong."),
    "samory-toure": ("Almamy Samory Touré-2.jpg", "Portrait d'Almamy Samory Touré."),
    "san-pedro": ("San-Pédro pendant la CAN 2023 03.jpg", "San-Pédro pendant la Coupe d'Afrique des nations 2023."),
    "senat": ("Sénat ivoirien de yamoussoukro.jpg", "Le bâtiment du Sénat à Yamoussoukro."),
    "yamoussoukro": ("Yamoussoukro panorama.jpg", "Panorama de Yamoussoukro."),

    # Série « Villes de Côte d'Ivoire » : une photographie de la ville elle-même,
    # jamais une carte de localisation ni un portrait. Les villes sans photo
    # libre sur Commons restent sans illustration plutôt que d'en recevoir une
    # qui parle d'autre chose.
    "abengourou": ("RCI-Abengourou-Cour Royale de l'Indénié.jpg", "La cour royale de l'Indénié, à Abengourou."),
    "aboisso": ("Pousseur de wotro 02.jpg", "Un pousseur de wotro sur la lagune, à Aboisso."),
    "adzope": ("Le clocher de la mission catholique d'Adzopé.jpg", "Le clocher de la mission catholique d'Adzopé."),
    "agboville": ("La Mairie d’Agboville 04.jpg", "La mairie d'Agboville."),
    "bondoukou": ("Bondoukou Moske ap 001.jpg", "Une mosquée en terre de Bondoukou."),
    "bouafle": ("Mairie de Bouaflé.jpg", "La mairie de Bouaflé."),
    "bouna": ("Préfecture de Bouna en 2026 01.jpg", "La préfecture de Bouna."),
    "boundiali": ("RueBoundiali.jpg", "Une rue de Boundiali."),
    "dabou": ("Fort Faidherbe - Dabou - Côte d'Ivoire.jpg", "Le fort Faidherbe, à Dabou."),
    "daloa": ("Rond-point de Daloa 02.jpg", "Le rond-point de Daloa en 2023."),
    "danane": ("Pont entre Danané et Man (Côte d'Ivoire) - btv1b10120161v (1 of 2).jpg", "Un pont sur la route entre Danané et Man, photographié au XXe siècle."),
    "daoukro": ("Daoukro Prefecture de la ville.jpg", "La préfecture de Daoukro."),
    "divo": ("Boulevard Divo.jpg", "Un boulevard de Divo."),
    "duekoue": ("Duékoué, Ouest de la Côte d'Ivoire.JPG", "Une vue de Duékoué, dans l'ouest de la Côte d'Ivoire."),
    "ferkessedougou": ("Agent de l'état civil (Mairie de Ferkessédougou, Côte d'Ivoire) 02.jpg", "Le service d'état civil de la mairie de Ferkessédougou."),
    "gagnoa": ("Pharmaciegagnoa.JPG", "Une pharmacie à Gagnoa."),
    "sinfra": ("Image d'entrée de la mairie de Sinfra.jpg", "L'entrée de la mairie de Sinfra."),
    "agnibilekrou": ("Mosqué à Agnibilékro en 2026.jpg", "La mosquée d'Agnibilékrou, à l'entrée de la ville."),
    "lakota": ("Lougah1.JPG", "Le mausolée de François Lougah, près de Lakota."),
    "seguela": ("Forêt de Seguela.jpg", "La forêt entre la ville de Séguéla et son aérodrome."),
    "guiglo": ("Pontnzo.jpg", "Un pont sur le N'Zo, près de Guiglo."),
    "issia": ("Hôtel le Versant, Issia.jpg", "L'hôtel Le Versant, à Issia."),
    "katiola": ("MosqueeKatiola.JPG", "La mosquée de Katiola."),
    "sikensi": ("Hôtel communal de Sikensi.jpg", "L'hôtel communal de Sikensi."),
    "soubre": ("Paroisse Saints Martyrs de l'Ouganda de Soubré 1.JPG", "La paroisse des Saints-Martyrs-de-l'Ouganda, à Soubré."),
    "toumodi": ("1904 Toumodi. Le marché.jpg", "Le marché de Toumodi en 1904."),
    "vavoua": ("Enrée Préfecture Vavoua.JPG", "L'entrée de la préfecture de Vavoua."),
    "zouan-hounien": ("Zouan-Hounien - Panorama dalla gendarmeria - 2026 Piergiorgio Mariniello.jpg", "Panorama de Zouan-Hounien vu depuis la gendarmerie."),

    # Série « Territoires de Côte d'Ivoire » : districts et régions, illustrés
    # par une photographie vérifiée de leur chef-lieu ou d'un lieu de la
    # circonscription. Le Folon et le Moronou restent sans image libre vérifiée.
    "agneby-tiassa": ("La Mairie d’Agboville 04.jpg", "La mairie d'Agboville, chef-lieu de la région de l'Agnéby-Tiassa."),
    "bafing": ("1906 poste de Touba.jpg", "Le poste de Touba en 1906, chef-lieu de la région du Bafing."),
    "bagoue": ("RueBoundiali.jpg", "Une rue de Boundiali, chef-lieu de la région de la Bagoué."),
    "bas-sassandra": ("San-Pédro pendant la CAN 2023 03.jpg", "San-Pédro, chef-lieu du district du Bas-Sassandra."),
    "belier": ("1904 Toumodi. Le marché.jpg", "Le marché de Toumodi en 1904, chef-lieu de la région du Bélier."),
    "bere": ("La montagne de la glissade.jpg", "La montagne de la glissade, site touristique de Mankono, chef-lieu de la région du Béré."),
    "bounkani": ("Préfecture de Bouna en 2026 01.jpg", "La préfecture de Bouna, chef-lieu de la région du Bounkani."),
    "cavally": ("Pontnzo.jpg", "Un pont sur le N'Zo, près de Guiglo, chef-lieu de la région du Cavally."),
    "comoe": ("RCI-Abengourou-Cour Royale de l'Indénié.jpg", "La cour royale de l'Indénié, à Abengourou, chef-lieu du district de la Comoé."),
    "denguele": ("Medersa Odienne.JPG", "Le centre d'éducation islamique d'Odienné, chef-lieu du district du Denguélé."),
    "gbeke": ("Place de la paix de Bouaké (La promenade) 01.jpg", "La place de la Paix de Bouaké, chef-lieu de la région du Gbêkê."),
    "gbokle": ("Pont Weygand de Sassandra en 2026 01.jpg", "Le pont Weygand de Sassandra en 2026, chef-lieu de la région du Gbôklé."),
    "goh": ("Pharmaciegagnoa.JPG", "Une pharmacie à Gagnoa, chef-lieu de la région du Gôh."),
    "goh-djiboua": ("Pharmaciegagnoa.JPG", "Une pharmacie à Gagnoa, chef-lieu du district du Gôh-Djiboua."),
    "gontougo": ("Bondoukou Moske ap 001.jpg", "Une mosquée en terre de Bondoukou, chef-lieu de la région du Gontougo."),
    "grands-ponts": ("Fort Faidherbe - Dabou - Côte d'Ivoire.jpg", "Le fort Faidherbe, à Dabou, chef-lieu de la région des Grands-Ponts."),
    "guemon": ("Duékoué, Ouest de la Côte d'Ivoire.JPG", "Une vue de Duékoué, chef-lieu de la région du Guémon."),
    "hambol": ("MosqueeKatiola.JPG", "La mosquée de Katiola, chef-lieu de la région du Hambol."),
    "haut-sassandra": ("Rond-point de Daloa 02.jpg", "Le rond-point de Daloa en 2023, chef-lieu de la région du Haut-Sassandra."),
    "iffou": ("Daoukro Prefecture de la ville.jpg", "La préfecture de Daoukro, chef-lieu de la région de l'Iffou."),
    "indenie-djuablin": ("RCI-Abengourou-Cour Royale de l'Indénié.jpg", "La cour royale de l'Indénié, à Abengourou, chef-lieu de la région de l'Indénié-Djuablin."),
    "kabadougou": ("Medersa Odienne.JPG", "Le centre d'éducation islamique d'Odienné, chef-lieu de la région du Kabadougou."),
    "la-me": ("Le clocher de la mission catholique d'Adzopé.jpg", "Le clocher de la mission catholique d'Adzopé, chef-lieu de la région de La Mé."),
    "lacs": ("Vue du pont ferroviaire de Dimbokro en janvier 2026 (2).jpg", "Vue du pont ferroviaire de Dimbokro en janvier 2026, chef-lieu du district des Lacs."),
    "lagunes": ("Fort Faidherbe - Dabou - Côte d'Ivoire.jpg", "Le fort Faidherbe, à Dabou, chef-lieu du district des Lagunes."),
    "loh-djiboua": ("Boulevard Divo.jpg", "Un boulevard de Divo, chef-lieu de la région du Lôh-Djiboua."),
    "marahoue": ("Mairie de Bouaflé.jpg", "La mairie de Bouaflé, chef-lieu de la région de la Marahoué."),
    "montagnes": ("Les cascades de Man.jpg", "Les cascades de Man, chef-lieu du district des Montagnes."),
    "nawa": ("Paroisse Saints Martyrs de l'Ouganda de Soubré 1.JPG", "La paroisse des Saints-Martyrs-de-l'Ouganda, à Soubré, chef-lieu de la région de la Nawa."),
    "nzi": ("Mairie de Dimbokro 01.jpg", "La mairie de Dimbokro, chef-lieu de la région du N'Zi."),
    "poro": ("Place centrale Korhogo, photo.jpg", "La place centrale de Korhogo, chef-lieu de la région du Poro."),
    "sassandra-marahoue": ("Rond-point de Daloa 02.jpg", "Le rond-point de Daloa en 2023, chef-lieu du district du Sassandra-Marahoué."),
    "savanes": ("Place centrale Korhogo, photo.jpg", "La place centrale de Korhogo, chef-lieu du district des Savanes."),
    "sud-comoe": ("Pousseur de wotro 02.jpg", "Un pousseur de wotro sur la lagune, à Aboisso, chef-lieu de la région du Sud-Comoé."),
    "tchologo": ("Agent de l'état civil (Mairie de Ferkessédougou, Côte d'Ivoire) 02.jpg", "Le service d'état civil de la mairie de Ferkessédougou, chef-lieu de la région du Tchologo."),
    "tonkpi": ("Les cascades de Man.jpg", "Les cascades de Man, chef-lieu de la région du Tonkpi."),
    "vallee-du-bandaman": ("Place de la paix de Bouaké (La promenade) 01.jpg", "La place de la Paix de Bouaké, chef-lieu du district de la Vallée du Bandama."),
    "woroba": ("Forêt de Seguela.jpg", "La forêt entre Séguéla et son aérodrome, chef-lieu du district du Woroba."),
    "worodougou": ("Forêt de Seguela.jpg", "La forêt entre Séguéla et son aérodrome, chef-lieu de la région du Worodougou."),
    "zanzan": ("Bondoukou Moske ap 001.jpg", "Une mosquée en terre de Bondoukou, chef-lieu du district du Zanzan."),
}


def api(params):
    query = urllib.parse.urlencode(params)
    request = urllib.request.Request(f"{COMMONS}?{query}", headers={"User-Agent": UA})
    for attempt in range(5):
        try:
            with urllib.request.urlopen(request, timeout=40) as response:
                return json.load(response)
        except urllib.error.HTTPError as error:
            if error.code != 429 or attempt == 4:
                raise
            time.sleep(10 * (attempt + 1))
    raise RuntimeError("API indisponible")


# Quelques fiches Commons donnent un champ « auteur » illisible (pseudo en
# écriture khmère, doublon « Unknown authorUnknown author »). La mention
# affichée est corrigée à la main, sans changer la licence ni la source.
CREDIT_FIX = {
    "laurent-gbagbo": "Auteur inconnu",
    "le-baoule": "Auteur inconnu",
    "le-bete": "Auteur inconnu",
    "independance-de-la-cote-d-ivoire": "Présence Congolaise",
    "samory-toure": "Joker-x",
    "bafing": "Gallica - BnF",
}

# Largeur d'origine conservée pour les quatre fiches qui la portaient déjà :
# elle permet à l'API de servir la vignette 960 px au lieu du 1280 px.
WIDTHS = {
    "grand-bassam": 3840,
    "korhogo": 3200,
    "le-zaouli": 681,
    "man": 4424,
}


def php_string(value):
    """Chaîne PHP entre apostrophes, échappée comme l'exige pint."""
    return "'" + value.replace("\\", "\\\\").replace("'", "\\'") + "'"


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


def main():
    files = [f"File:{file}" for file, _ in CHOICES.values()]
    meta = {}
    for start in range(0, len(files), 20):
        payload = api({
            "action": "query",
            "format": "json",
            "prop": "imageinfo",
            "iiprop": "url|extmetadata",
            "iiurlwidth": "1280",
            "titles": "|".join(files[start:start + 20]),
        })
        for page in ((payload.get("query") or {}).get("pages") or {}).values():
            info = (page.get("imageinfo") or [{}])[0]
            values = info.get("extmetadata") or {}
            name = (page.get("title") or "").removeprefix("File:").replace(" ", "_")
            meta[name] = {
                "url": (info.get("thumburl") or "").split("?")[0],
                "page": info.get("descriptionurl"),
                "license": strip_html((values.get("LicenseShortName") or {}).get("value")),
                "artist": strip_html((values.get("Artist") or {}).get("value")),
                "credit": strip_html((values.get("Credit") or {}).get("value")),
            }

    missing = []
    entries = []
    for slug, (file, alt) in CHOICES.items():
        details = meta.get(file.replace(" ", "_"))
        if not details or not details["url"] or not details["license"]:
            missing.append(slug)
            print(f"!! {slug} : métadonnées incomplètes ({file})")
            continue
        entries.append({
            "slug": slug,
            "url": details["url"],
            "width": WIDTHS.get(slug),
            "alt": alt,
            "credit": CREDIT_FIX.get(slug, details["artist"] or details["credit"] or "Wikimedia Commons"),
            "license": details["license"],
            "page": details["page"],
        })

    # Illustrations de biographies : image de tête de la notice Wikipédia
    # francophone, complétée par des portraits choisis sur Commons et par
    # des portraits officiels gouv.ci sous licence ouverte. La sélection est
    # figée dans `biography-images.json` par `fetch-biography-images.py`
    # (licence, auteur et page vérifiés).
    bio_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "biography-images.json")
    if os.path.exists(bio_path):
        with open(bio_path, encoding="utf-8") as handle:
            biographies = json.load(handle)
        for slug in sorted(biographies):
            if slug in CHOICES:
                continue
            item = biographies[slug]
            entries.append({
                "slug": slug,
                "url": item["url"],
                "width": item.get("width"),
                "alt": item["alt"],
                "credit": item["credit"],
                "license": item["license"],
                "page": item["page"],
            })

    lines = [
        "<?php",
        "",
        "/**",
        " * Illustrations des articles — une image réelle et sourcée par article.",
        " *",
        " * La plupart viennent de Wikimedia Commons : l'image de tête de l'article",
        " * Wikipédia francophone correspondant quand elle existe, sinon une",
        " * photographie du sujet, du lieu ou de l'objet décrit. Quatre-vingt-deux",
        " * portraits officiels ivoiriens viennent de sites du programme gouv.ci sous",
        " * licence ouverte, et cinq portraits choisis sur Commons. Chaque entrée",
        " * garde son fichier d'origine, sa page de description, sa licence et son",
        " * auteur, affichés sous l'image dans l'application (ENF-UX-04).",
        " *",
        " * Généré par `database/data/build-article-images.py` à partir d'une",
        " * sélection relue à la main ; ne pas éditer les URL à la main.",
        " */",
        "return [",
        "",
    ]
    for entry in entries:
        lines.append(f"    '{entry['slug']}' => [")
        if entry["width"]:
            lines.append(f"        'width' => {entry['width']},")
        lines.append(f"        'url' => '{entry['url']}',")
        lines.append(f"        'alt' => {php_string(entry['alt'])},")
        lines.append(f"        'credit' => {php_string(entry['credit'])},")
        lines.append(f"        'license' => '{entry['license']}',")
        lines.append(f"        'page' => '{entry['page']}',")
        lines.append("    ],")
        lines.append("")
    lines.append("];")

    path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "article-images.php")
    with open(path, "w", encoding="utf-8", newline="\n") as handle:
        handle.write("\n".join(lines) + "\n")
    print(f"{len(entries)} entrées écrites dans {path}")
    if missing:
        raise SystemExit(f"entrées incomplètes : {', '.join(missing)}")


if __name__ == "__main__":
    main()
