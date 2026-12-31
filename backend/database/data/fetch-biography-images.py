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
à la main dans `EXTRA_FILES`. Trente portraits officiels ivoiriens publiés
sous licence ouverte gouv.ci sont figés dans `GOUV_CI_PORTRAITS`.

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
GOUV_CI_CREDIT = "Pôle de production photographique des services gouvernementaux"
GOUV_CI_LICENSE = "Licence ouverte gouv.ci"
GOUV_CI_PORTRAITS = {
    "abdoulaye-sawadogo": {
        "url": "https://agriculture.gouv.ci/uploads/ministre/173650431228.jpg",
        "width": 1222,
        "alt": "Photographie d’Abdoulaye Sawadogo.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "abou-bamba": {
        "url": "https://www.gouv.ci/uploads/gouvernement/176920299166.jpg",
        "width": 350,
        "alt": "Photographie d’Abou Bamba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "adama-dosso": {
        "url": "https://www.gouv.ci/uploads/gouvernement/176920195685.jpg",
        "width": 350,
        "alt": "Photographie d’Adama Dosso.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "adje-silas-metch": {
        "url": "https://www.gouv.ci/uploads/gouvernement/176920032624.jpg",
        "width": 350,
        "alt": "Photographie d’Adjé Silas Metch.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "albert-kakou-tiapani": {
        "url": "https://www.environnement.gouv.ci/uploads/ministre/177020665672.jpg",
        "width": 180,
        "alt": "Photographie d’Albert Kakou Tiapani.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "amadou-thiam": {
        "url": "https://communication.gouv.ci/uploads/ministre/172113742577.jpg",
        "width": 3947,
        "alt": "Photographie d’Amadou Thiam.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://communication.gouv.ci/anciens-ministres",
    },
    "anaky-kobena": {
        "url": "https://web.transports.gouv.ci/uploads/ministre/179430175692.jpg",
        "width": 378,
        "alt": "Photographie d’Anaky Kobéna.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "bernard-kini-comoe": {
        "url": "https://www.gouv.ci/uploads/gouvernement/176920254960.jpg",
        "width": 350,
        "alt": "Photographie de Bernard Kini Comoé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "boueka-nabo-clement": {
        "url": "https://www.gouv.ci/uploads/gouvernement/1307124259s01062011nabo.jpg",
        "width": 62,
        "alt": "Photographie de Bouéka Nabo Clément.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/11",
    },
    "camille-alliali": {
        "url": "https://diplomatie.gouv.ci/uploads/ministre/178636317987.jpg",
        "width": 1200,
        "alt": "Photographie de Camille Alliali.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://diplomatie.gouv.ci/anciens-ministres",
    },
    "charles-darius-ake-atchimon": {
        "url": "https://www.gouv.ci/uploads/gouvernement/1307355457s01062011charlesake.jpg",
        "width": 62,
        "alt": "Photographie de Charles Darius Aké Atchimon.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/11",
    },
    "clotilde-ohouochi": {
        "url": "https://www.emploi.gouv.ci/uploads/ministre/173712273033.jpg",
        "width": 274,
        "alt": "Photographie de Clotilde Ohouochi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.emploi.gouv.ci/anciens-ministres",
    },
    "daniel-aka-ahizi": {
        "url": "https://www.environnement.gouv.ci/uploads/ministre/177021145466.jpg",
        "width": 388,
        "alt": "Photographie de Daniel Aka Ahizi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "daniel-cheick-bamba": {
        "url": "https://www.gouv.ci/uploads/gouvernement/bamba.gif",
        "width": 62,
        "alt": "Photographie de Daniel Cheick Bamba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/1",
    },
    "denis-bra-kanon": {
        "url": "https://agriculture.gouv.ci/uploads/ministre/173650435392.jpg",
        "width": 1214,
        "alt": "Photographie de Denis Bra Kanon.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "djibril-ouattara": {
        "url": "https://www.gouv.ci/uploads/gouvernement/176920274423.jpg",
        "width": 350,
        "alt": "Photographie de Djibril Ouattara.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "eric-kahe": {
        "url": "https://www.commerce.gouv.ci/uploads/ministre/176967583426.jpg",
        "width": 231,
        "alt": "Photographie d’Éric Kahé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "ezan-akele": {
        "url": "https://www.environnement.gouv.ci/uploads/ministre/177020603757.jpg",
        "width": 392,
        "alt": "Photographie d’Ezan Akélé.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "fatoumata-bamba": {
        "url": "https://www.gouv.ci/uploads/gouvernement/bamba_fatoumata.jpg",
        "width": 62,
        "alt": "Photographie de Fatoumata Bamba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/ancien-gouvernement/2",
    },
    "guy-alain-emmanuel-gauze": {
        "url": "https://www.commerce.gouv.ci/uploads/ministre/176961555056.jpg",
        "width": 231,
        "alt": "Photographie de Guy-Alain Emmanuel Gauze.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "henriette-lagou-adjoua": {
        "url": "https://famille.gouv.ci/uploads/ministre/177004261459.jpg",
        "width": 225,
        "alt": "Photographie d’Henriette Lagou Adjoua.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://famille.gouv.ci/anciens-ministres",
    },
    "kabran-appiah": {
        "url": "https://web.transports.gouv.ci/uploads/ministre/179430506294.jpg",
        "width": 1084,
        "alt": "Photographie de Kabran Appiah.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://web.transports.gouv.ci/anciens-ministres",
    },
    "lambert-kouassi-konan": {
        "url": "https://agriculture.gouv.ci/uploads/ministre/173650517966.jpg",
        "width": 2654,
        "alt": "Photographie de Lambert Kouassi Konan.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://agriculture.gouv.ci/anciens-ministres",
    },
    "lancine-gon-coulibaly": {
        "url": "https://www.environnement.gouv.ci/uploads/ministre/17702063948.jpg",
        "width": 180,
        "alt": "Photographie de Lanciné Gon Coulibaly.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.environnement.gouv.ci/anciens-ministres",
    },
    "laurent-atsain-achi": {
        "url": "https://www.emploi.gouv.ci/uploads/ministre/17371228112.jpg",
        "width": 450,
        "alt": "Photographie de Laurent Atsain Achi.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.emploi.gouv.ci/anciens-ministres",
    },
    "maurice-seri-gnoleba": {
        "url": "https://www.commerce.gouv.ci/uploads/ministre/176961405930.jpg",
        "width": 231,
        "alt": "Photographie de Maurice Séri Gnoléba.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "yacouba-hien-sie": {
        "url": "https://www.gouv.ci/uploads/gouvernement/176920507465.jpg",
        "width": 350,
        "alt": "Photographie de Yacouba Hien Sié.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.gouv.ci/gouvernement",
    },
    "yapo-calice": {
        "url": "https://www.commerce.gouv.ci/uploads/ministre/176961635713.jpg",
        "width": 231,
        "alt": "Photographie de Yapo Calice.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
    },
    "yaya-ouattara": {
        "url": "https://famille.gouv.ci/uploads/ministre/17700549443.jpg",
        "width": 500,
        "alt": "Photographie de Yaya Ouattara.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://famille.gouv.ci/anciens-ministres",
    },
    "youssouf-soumahoro": {
        "url": "https://www.commerce.gouv.ci/uploads/ministre/176961626348.jpg",
        "width": 76,
        "alt": "Photographie de Youssouf Soumahoro.",
        "credit": GOUV_CI_CREDIT,
        "license": GOUV_CI_LICENSE,
        "page": "https://www.commerce.gouv.ci/anciens-ministres",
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

    result = dict(sorted({**result, **GOUV_CI_PORTRAITS}.items()))

    path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "biography-images.json")
    with open(path, "w", encoding="utf-8", newline="\n") as handle:
        json.dump(result, handle, ensure_ascii=False, indent=2)
        handle.write("\n")
    print(f"{len(result)} portraits écrits dans {path}")
    without = [slug for slug in people if slug not in result]
    print(f"sans portrait ({len(without)}) : {', '.join(without)}")


if __name__ == "__main__":
    main()
