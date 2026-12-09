"""Produit les trois documents PDF de référence d'IVOIREPEDIA.

    python tools/build_pdf_documents.py

Sorties (dans docs/) :

* CDC_IVOIREPEDIA_v2.pdf            — cahier des charges complet
* STACK_TECHNIQUE_IVOIREPEDIA_v2.pdf — stack, architecture, exploitation
* CHARTE_GRAPHIQUE_IVOIREPEDIA_v1.pdf — identité visuelle et composants

Les couleurs, la police Inter et les visuels de marque viennent de
l'application Flutter : les PDF restent alignés sur le site.
"""

from __future__ import annotations

import copy
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))

from pdfdoc_common import (  # noqa: E402
    CONTENT_W,
    FAINT,
    GOLD,
    GREEN,
    GREEN_DEEP,
    HIGHLIGHT,
    INK,
    IVORY,
    LINE,
    LINE_SOFT,
    MUTED,
    NIGHT,
    NIGHT_INK,
    ORANGE,
    ORANGE_DEEP,
    PAPER,
    SAND,
    SUBTLE,
    TERRACOTTA,
    Architecture,
    Bars,
    TMPDIR,
    Document,
    Heading,
    StaticToc,
    Flowable,
    Swatches,
    build_styles,
    bullets,
    callout,
    cell,
    contrast,
    figures,
    h1,
    h2,
    hex_of,
    image_size,
    kicker,
    kv,
    logo_clearspace,
    logo_misuse,
    numbered,
    p,
    png,
    ratio,
    register_fonts,
    rgb_of,
    sized,
    spacer,
    state_table,
    st,
    table,
    toc,
)
from reportlab.lib.colors import HexColor  # noqa: E402
from reportlab.lib.styles import ParagraphStyle  # noqa: E402
from reportlab.platypus import (  # noqa: E402
    Image,
    NextPageTemplate,
    PageBreak,
    Paragraph,
    Spacer,
    Table,
    TableStyle,
)
from reportlab.platypus.tableofcontents import TableOfContents  # noqa: E402

ROOT = Path(__file__).resolve().parent.parent
DOCS = ROOT / "docs"
TAGLINE = "Ivoirepedia, l’encyclopédie libre de la Côte d’Ivoire"


# --------------------------------------------------------------------------
# Petits flowables propres aux documents
# --------------------------------------------------------------------------


class TypeSpecimen(Flowable):
    """Spécimen de la police : trois graisses, une échelle de tailles."""

    def __init__(self, width: float = CONTENT_W):
        super().__init__()
        self.width = width
        self.height = 214

    def wrap(self, availWidth, availHeight):
        return self.width, self.height

    def draw(self):
        c = self.canv
        c.setFillColor(SAND)
        c.rect(0, 0, self.width, self.height, stroke=0, fill=1)
        c.setFillColor(GREEN_DEEP)
        c.setFont("Inter-Bold", 34)
        c.drawString(16, 160, "Ivoirepedia")
        c.setFillColor(MUTED)
        c.setFont("Inter", 8)
        c.drawString(18, 146, "Inter Bold 34 / -0,2 px")

        c.setFillColor(INK)
        c.setFont("Inter-SemiBold", 18)
        c.drawString(16, 108, "L’encyclopédie libre de la Côte d’Ivoire")
        c.setFillColor(MUTED)
        c.setFont("Inter", 8)
        c.drawString(18, 94, "Inter SemiBold 18")

        c.setFillColor(INK)
        c.setFont("Inter", 10.5)
        c.drawString(
            16,
            66,
            "Aa Bb Cc Dd Ee Ff Gg Hh Ii Jj Kk Ll Mm Nn Oo Pp Qq Rr Ss Tt Uu Vv Ww Xx Yy Zz",
        )
        c.setFont("Inter", 9)
        c.drawString(16, 50, "0123456789  ·  « »  —  ’  à â é è ê ë î ï ô ö ù û ü ç  ·  € %")

        for index, (color, name) in enumerate(
            ((ORANGE, "Orange"), (GOLD, "Or"), (GREEN, "Vert"))
        ):
            c.setFillColor(color)
            c.rect(16 + index * 100, 20, 84, 4, stroke=0, fill=1)


class GridDemo(Flowable):
    """Grille de 12 colonnes et points de contrôle responsive."""

    def __init__(self, width: float = CONTENT_W):
        super().__init__()
        self.width = width
        self.height = 120

    def wrap(self, availWidth, availHeight):
        return self.width, self.height

    def draw(self):
        c = self.canv
        gutter = 8
        columns = 12
        column_w = (self.width - gutter * (columns - 1)) / columns
        for index in range(columns):
            c.setFillColor(SAND if index % 2 == 0 else HIGHLIGHT)
            c.rect(index * (column_w + gutter), 44, column_w, 60, stroke=0, fill=1)
        c.setFillColor(FAINT)
        c.setFont("Inter", 6.6)
        c.drawString(0, 32, "12 colonnes  ·  gouttière 8 px  ·  marge 24 px sur mobile, 48 px sur bureau")
        c.setFillColor(GREEN_DEEP)
        c.setFont("Inter-SemiBold", 7.4)
        for x, label in ((0, "390 px"), (self.width * 0.5, "768 px"), (self.width * 0.8, "1280 px +")):
            c.drawString(x, 16, label)
        c.setStrokeColor(LINE)
        c.setLineWidth(0.5)
        c.line(0, 36, self.width, 36)


# --------------------------------------------------------------------------
# Couverture
# --------------------------------------------------------------------------


def cover_story():
    return [NextPageTemplate("body"), PageBreak()]


def heading_pages(path: Path, story: list) -> list[tuple[str, int]]:
    """Page réelle de chaque titre, mesurée dans le PDF déjà produit."""
    import pymupdf

    entries: list[tuple[str, int]] = []
    with pymupdf.open(path) as pdf:
        for flowable in story:
            if not isinstance(flowable, Heading) or flowable.level != 0:
                continue
            text = flowable.getPlainText()
            page = 0
            for index, page_object in enumerate(pdf):
                found = False
                for block in page_object.get_text("dict")["blocks"]:
                    for line in block.get("lines", []):
                        for span in line.get("spans", []):
                            if span["size"] >= 17 and span["text"].strip() == text:
                                found = True
                                break
                        if found:
                            break
                    if found:
                        break
                if found:
                    page = index + 1
                    break
            entries.append((text, page))
    return entries


def render(doc: Document, cfg: dict, story: list, target: Path) -> None:
    """Deux passes : plan de mesure, puis document définitif.

    La première passe s'exécute sur une copie du contenu : un flowable déjà
    consommé ne se replace pas fidèlement dans un second document.
    """
    mesure = TMPDIR / f"{target.stem}-mesure.pdf"
    try:
        Document(str(mesure), cfg).multiBuild(copy.deepcopy(story))
        entries = heading_pages(mesure, story)
    except Exception:
        doc.multiBuild(story)
        return

    for index, flowable in enumerate(story):
        if isinstance(flowable, TableOfContents):
            story[index] = StaticToc(entries)
            break

    Document(str(target), cfg).multiBuild(story)


# ==========================================================================
# 1. CAHIER DES CHARGES
# ==========================================================================


def build_cdc() -> Path:
    cfg = {
        "ref": "IP-CDC-02",
        "short": "Cahier des charges",
        "kicker": "DOSSIER DE RÉFÉRENCE",
        "title": "Cahier des charges",
        "subtitle": "Spécifications fonctionnelles et techniques de l’encyclopédie libre de la Côte d’Ivoire",
        "date": "9 décembre 2026",
        "meta": [
            ("Version", "2.0"),
            ("Statut", "En vigueur"),
            ("Diffusion", "Équipe et partenaires"),
        ],
        "tagline": TAGLINE,
        "lockup": True,
    }
    target = DOCS / "CDC_IVOIREPEDIA_v2.pdf"
    doc = Document(str(target), cfg)

    story = cover_story()
    story += [h1("Fiche du document")]
    story += [
        p(
            "Ce document définit ce que la plateforme IVOIREPEDIA doit faire, pour qui, "
            "dans quelles limites et avec quelles preuves. Il fixe le périmètre du produit, "
            "les exigences fonctionnelles et non fonctionnelles, le modèle de données, le "
            "contrat d’API, le workflow éditorial et les critères de recette. Il sert de "
            "référence commune entre la maîtrise d’ouvrage, le développement et les partenaires.",
            "lead",
        ),
        spacer(6),
    ]
    story += [
        kv(
            [
                ("Objet", "Spécifications fonctionnelles et techniques de l’encyclopédie."),
                ("Périmètre", "Site web, API, panneau éditorial ; application Android prévue."),
                ("Statut", "Version en vigueur. Remplace la version 1.0 de juillet 2025."),
                (
                    "Source de vérité",
                    "IVOIREPEDIA_CONTEXT.md — en cas de contradiction entre documents, "
                    "ce fichier fait foi.",
                ),
                (
                    "Documents liés",
                    "IP-STK-02 Stack technique · IP-CHG-01 Charte graphique · "
                    "docs/SECURITE.md · docs/SUIVI_DEVELOPPEMENT.md",
                ),
                ("Langue", "Français pour ce document et l’interface ; anglais pour le code, les commits et l’API."),
                ("Rédaction", "Équipe projet IVOIREPEDIA, 9 décembre 2026."),
            ]
        ),
        spacer(10),
        h2("Historique des versions"),
        table(
            ["Version", "Date", "Nature de la révision"],
            [
                ["1.0", "Juillet 2025", "Première rédaction : vision, cibles à trois ans, canaux SMS et USSD, place de marché culturelle."],
                ["1.1", "2 novembre 2026", "Stack révisée : Flutter, Laravel et MySQL ; hébergement Alwaysdata dès le développement."],
                ["2.0", "9 décembre 2026", "Réécriture complète : périmètre réellement livré, exigences numérotées EF et ENF, critères de recette, preuves."],
            ],
            [46, 82, CONTENT_W - 128],
        ),
        spacer(10),
        callout(
            "Comment lire ce document",
            "Chaque exigence porte un identifiant (EF pour fonctionnel, ENF pour non fonctionnel), "
            "une priorité (Doit, Devrait, Peut), un état (Livré, Partiel, Prévu) et un critère "
            "d’acceptation vérifiable. Une exigence sans preuve n’est pas considérée comme satisfaite : "
            "la section 17 indique où chaque preuve se trouve.",
        ),
        PageBreak(),
    ]

    story += [h1("Sommaire"), toc(), PageBreak()]

    # 1. Résumé
    story += [
        h1("1. Résumé exécutif"),
        p(
            "IVOIREPEDIA est une encyclopédie numérique libre consacrée au savoir ivoirien : "
            "histoire, géographie, personnalités, institutions, langues, culture, économie et "
            "patrimoine. Le site est en ligne depuis novembre 2026 sur son propre compte "
            "d’hébergement. Il est écrit, relu et publié par une équipe éditoriale outillée, et "
            "il se lit sur un téléphone comme sur un ordinateur, sans application à installer.",
        ),
        p(
            "Le produit repose sur trois engagements : une information sourcée, une traçabilité "
            "complète des écritures, et une lecture confortable sur des connexions modestes. "
            "Ces engagements ne sont pas des intentions : ils sont portés par le modèle de "
            "données, par le workflow éditorial et par des contrôles automatiques exécutés à "
            "chaque livraison.",
        ),
        spacer(4),
        figures(
            [
                ("492", "articles publiés au 2 décembre 2026"),
                ("656", "références bibliographiques"),
                ("28", "points d’entrée d’API"),
                ("2", "langages : Dart et PHP"),
            ]
        ),
        spacer(10),
        p(
            "Le MVP couvre la lecture publique, les comptes de lecteurs, l’écriture d’un "
            "brouillon depuis l’application, le cycle de relecture et de publication dans le "
            "panneau d’administration, ainsi que les contenus sourcés du pays : statistiques, "
            "recensement, climat, lieux, récits et bibliothèque des sources. Le présent "
            "document décrit cet état, les limites assumées et la suite prévue.",
        ),
        h2("Ce qui est demandé, en une page"),
        table(
            ["Besoin", "Réponse apportée", "Section"],
            [
                ["Lire un article fiable", "Article structuré, infobox, notes, sources datées, crédit et licence des images.", "9.1"],
                ["Trouver une information", "Recherche sur titres et résumés, suggestions, domaines, étiquettes, lieux.", "9.1"],
                ["Écrire et publier", "Brouillon dans l’application, relecture et publication dans le panneau, versions conservées.", "9.3 et 10"],
                ["Vérifier qui a fait quoi", "Journal éditorial et journal des comptes, avec auteur et date.", "10 et 9.4"],
                ["Consulter des données du pays", "Indicateurs, recensement RGPH 2021, climat, fiches de lieux, frise.", "9.5"],
                ["Exploiter sans équipe technique", "Hébergement mutualisé, sauvegardes quotidiennes, déploiement scripté.", "14 et 20"],
            ],
            [140, 300, 59],
        ),
    ]

    # 2. Contexte
    story += [
        h1("2. Contexte et problématique"),
        p(
            "La Côte d’Ivoire dispose d’un patrimoine documentaire considérable et dispersé : "
            "plus de soixante langues nationales, une soixantaine de groupes, des traditions "
            "orales anciennes, des institutions récentes et une création artistique vivante. "
            "Une large part de ce savoir n’existe que dans des rapports, des mémoires, des "
            "archives de presse ou la mémoire des anciens.",
        ),
        p(
            "Les encyclopédies généralistes couvrent mal ce corpus. Les articles y sont courts, "
            "les sources ivoiriennes peu citées, les noms propres souvent transcrits de "
            "l’extérieur, et les données chiffrées rarement datées. Une personne qui cherche une "
            "information précise — la population d’une sous-préfecture, la date d’un décret, "
            "l’auteur d’un récit — ne trouve ni la valeur, ni sa source, ni sa date.",
        ),
        p("Quatre difficultés structurent le projet :"),
        *bullets(
            [
                "<b>Dispersion.</b> L’information existe, mais dans des documents non reliés et souvent non numérisés.",
                "<b>Traçabilité faible.</b> Peu de publications disent qui a écrit quoi, à partir de quelle source, et quand.",
                "<b>Accès inégal.</b> Les connexions mobiles sont limitées et coûteuses ; les sites lourds découragent la lecture.",
                "<b>Représentation.</b> Le regard extérieur domine, alors que les communautés ont leurs propres noms et récits.",
            ]
        ),
        callout(
            "Le problème à résoudre",
            "Rendre le savoir ivoirien consultable, daté et citable, sur un téléphone ordinaire, "
            "par une équipe réduite qui ne peut pas consacrer son temps à l’infrastructure.",
        ),
    ]

    # 3. Vision
    story += [
        h1("3. Vision, mission et principes"),
        p(
            "La devise officielle, adoptée le 17 novembre 2026, est : « Ivoirepedia, l’encyclopédie "
            "libre de la Côte d’Ivoire ». Elle sert de signature à la marque, de titre à l’onglet "
            "du navigateur et de mention de source dans les exports.",
            "lead",
        ),
        h2("3.1 Vision"),
        p(
            "Devenir la référence numérique du savoir ivoirien : aussi rigoureuse qu’une "
            "publication académique, aussi accessible qu’un site grand public, et assez simple "
            "à maintenir pour survivre à son premier auteur.",
        ),
        h2("3.2 Mission"),
        p(
            "Documenter, structurer et valoriser le savoir ivoirien dans une encyclopédie libre : "
            "rédiger des articles sourcés, les relire, les publier avec leur historique, et les "
            "rendre lisibles sur tous les écrans.",
        ),
        h2("3.3 Principes directeurs"),
        *numbered(
            [
                "<b>Fiabilité avant volume.</b> Un article publié cite ses sources ; un article sans référence vérifiable n’est pas publié.",
                "<b>Traçabilité totale.</b> Chaque modification est versionnée et attribuée à une personne, avec sa date.",
                "<b>Simplicité technique.</b> Le projet doit rester maintenable par une seule personne : un dépôt, un backend, une base.",
                "<b>Ouverture.</b> Code sous licence MIT, textes sous CC BY-SA 4.0, API de lecture publique.",
                "<b>Évolutivité maîtrisée.</b> On prépare la croissance, on ne construit pas l’infrastructure avant d’en avoir besoin.",
                "<b>Respect des personnes.</b> Les communautés, les langues et les lieux sont nommés comme leurs habitants les nomment.",
            ]
        ),
    ]

    # 4. Objectifs
    story += [
        h1("4. Objectifs et indicateurs"),
        p(
            "Les cibles ci-dessous sont des objectifs de pilotage, revus chaque année. Elles ne "
            "conditionnent pas la recette du MVP : elles orientent les choix de contenu et "
            "d’exploitation.",
        ),
        table(
            ["Objectif", "Indicateur", "Cible 2027", "Cible 2029"],
            [
                ["Couverture", "Articles publiés", "800", "3 000"],
                ["Fiabilité", "Part des articles avec au moins une référence", "100 %", "100 %"],
                ["Traçabilité", "Actions éditoriales journalisées", "100 %", "100 %"],
                ["Audience", "Visiteurs uniques par mois", "20 000", "150 000"],
                ["Participation", "Contributeurs actifs par mois", "20", "200"],
                ["Accessibilité", "Conformité WCAG 2.2 AA sur les parcours clés", "Complète", "Complète"],
                ["Performance", "Affichage de l’accueil sur réseau 3G", "Moins de 3 s", "Moins de 2 s"],
                ["Disponibilité", "Taux mensuel de service", "99,5 %", "99,9 %"],
            ],
            [110, 235, 77, 77],
        ),
        spacer(6),
        p(
            "Le tableau de bord du panneau mesure en continu trois d’entre eux : articles publiés "
            "sans source, sans image ou sans texte alternatif, et âge des articles en attente de "
            "relecture.",
            "small",
        ),
    ]

    # 5. Positionnement
    story += [
        h1("5. Positionnement"),
        p(
            "IVOIREPEDIA n’est pas une copie de Wikipédia. Sa différence tient à six choix "
            "concrets, chacun visible dans le produit livré.",
        ),
        table(
            ["Axe", "Ce que fait IVOIREPEDIA", "Pourquoi"],
            [
                ["Sources ivoiriennes d’abord", "Recensement, rapports d’institutions, presse datée, patrimoine mondial, archives.", "Un fait ivoirien se vérifie d’abord dans une source ivoirienne."],
                ["Données structurées", "Infobox par type d’article, fiches de lieux, séries annuelles, normales climatiques.", "Comparer, citer et réutiliser au lieu de lire seulement."],
                ["Traçabilité", "Versions par jalons, journal append-only, auteur et date sur chaque action.", "La confiance se prouve, elle ne se déclare pas."],
                ["Lecture confortable", "Trois thèmes de lecture, taille réglable, mode lecture seule, partage.", "Lecture longue, écrans modestes, lumière variable."],
                ["Poids maîtrisé", "10,5 Mo compressés, police embarquée, aucun appel à un CDN tiers.", "Une connexion lente reste utilisable."],
                ["Ouverture", "Code MIT, textes CC BY-SA 4.0, API de lecture publique.", "Le savoir circule, y compris hors du site."],
            ],
            [108, 232, 159],
        ),
        spacer(8),
        p(
            "Les fonctions de la vision 2025 qui ne sont pas dans le MVP — multilingue, SMS et "
            "USSD, carte interactive, place de marché, badges — restent étudiées, mais ne sont "
            "pas vendues comme acquises. La section 7.3 fixe leur horizon.",
        ),
    ]

    # 6. Publics
    story += [
        h1("6. Publics et besoins"),
        table(
            ["Public", "Besoin principal", "Réponse dans le produit"],
            [
                ["Élève, étudiant", "Réviser, citer un fait, préparer un exposé", "Articles sourcés, export PDF, bibliothèque personnelle"],
                ["Enseignant", "Préparer un cours avec des sources fiables", "Pages stables, références datées, partage de lien"],
                ["Grand public ivoirien", "Comprendre un lieu, une personne, une pratique", "Accueil éditorial, recherche simple, fiches de lieux"],
                ["Diaspora", "Retrouver un récit, une région, une histoire", "Chronologie, récits sourcés, statistiques"],
                ["Chercheur, journaliste", "Vérifier une date ou un chiffre", "Presse datée, séries annuelles, bibliothèque des sources"],
                ["Contributeur", "Écrire sans connaître la technique", "Éditeur dans l’application, sauvegarde automatique, dépôt en relecture"],
                ["Éditeur, administrateur", "Relire, publier, modérer les comptes", "Panneau /admin, file de relecture, journal des comptes"],
            ],
            [92, 196, 211],
        ),
        spacer(8),
        callout(
            "Contrainte d’usage",
            "Le produit suppose un téléphone récent et une connexion mobile ordinaire, pas un "
            "ordinateur de bureau. Toute décision d’interface se vérifie d’abord à 390 px de large.",
        ),
    ]

    # 7. Périmètre
    story += [
        h1("7. Périmètre"),
        h2("7.1 Livré et en service"),
        p("À la date de ce document, les fonctions suivantes sont accessibles par le chemin normal de l’utilisateur :"),
        table(
            ["Domaine", "Fonctions livrées"],
            [
                ["Lecture publique", "Accueil éditorial, article, domaines, étiquettes, recherche et suggestions, article au hasard, fiches de lieux, statistiques, récits, chronologie, bibliothèque des sources, pages de confiance."],
                ["Comptes", "Inscription, vérification d’adresse, connexion par jeton, mot de passe oublié, changement d’adresse avec confirmation, rétablissement d’adresse par un administrateur, historique du compte, suspension."],
                ["Écriture", "Brouillon depuis /ecrire, sauvegarde automatique avec verrou optimiste, dépôt en relecture, brouillons listés."],
                ["Édition", "Panneau /admin : tableau de bord, liste et formulaire d’article, transitions, catégories, étiquettes, utilisateurs, messages de contact, journal éditorial, journal des comptes."],
                ["Données du pays", "Indicateurs annuels avec provenance, recensement RGPH 2021, climat 1991-2020, lieux, récits, frise, presse datée."],
                ["Ouverture", "Pages d’articles pré-rendues pour les moteurs et les cartes de partage, sitemap, API de lecture publique."],
            ],
            [100, CONTENT_W - 100],
        ),
        h2("7.2 Hors périmètre du MVP"),
        *bullets(
            [
                "Recherche plein texte indexée, tolérance aux fautes et recherche multilingue.",
                "Téléversement de médias : l’image de couverture est une adresse, pas un fichier déposé.",
                "Commentaires, discussions, notifications en temps réel.",
                "Application Android publiée : le code est partagé, la cible n’est pas ouverte.",
                "Double authentification, connexion par un fournisseur externe (Google, Facebook).",
                "Carte interactive, itinéraires culturels, mode hors-ligne complet.",
                "Canaux SMS et USSD, place de marché, badges et gamification.",
                "Microservices, Kubernetes, moteur de recherche externe, file d’attente obligatoire.",
            ]
        ),
        h2("7.3 Versions ultérieures"),
        table(
            ["Version", "Contenu prévu", "Horizon"],
            [
                ["V1", "Recherche plein texte MySQL, médias téléversés et redimensionnés, restauration de version, suppression de compte en libre-service, 2FA pour les éditeurs, copie hors-site des sauvegardes.", "2027"],
                ["V2", "Publication Android, interface multilingue (français, langues nationales), hors-ligne partiel, tableau de bord de fréquentation respectueux de la vie privée.", "2028"],
                ["Étudié", "Canaux SMS et USSD, carte interactive, exports pour la recherche, API d’écriture publique.", "Sans engagement"],
            ],
            [62, 355, 82],
        ),
        h2("7.4 Non-objectifs"),
        p(
            "Le projet ne vend rien, n’affiche pas de publicité, n’ouvre pas de commentaires et ne "
            "collecte pas de données de navigation à des fins commerciales. Ces choix ne sont pas "
            "des manques du MVP : ils protègent la confiance et réduisent la surface technique.",
        ),
    ]

    # 8. Rôles
    story += [
        h1("8. Acteurs et rôles"),
        p(
            "Un seul système de comptes sert l’application, l’API et le panneau. Le rôle est stocké "
            "dans la base (READER, CONTRIBUTOR, EDITOR, ADMIN) et vérifié côté serveur, jamais "
            "côté client.",
        ),
        table(
            ["Capacité", "READER", "CONTRIBUTOR", "EDITOR", "ADMIN"],
            [
                ["Lire le site public", "Oui", "Oui", "Oui", "Oui"],
                ["Gérer sa bibliothèque et ses réglages", "Oui", "Oui", "Oui", "Oui"],
                ["Consulter l’historique de son compte", "Oui", "Oui", "Oui", "Oui"],
                ["Créer un brouillon et le soumettre", "Non", "Oui", "Oui", "Oui"],
                ["Modifier ses propres brouillons", "Non", "Oui", "Oui", "Oui"],
                ["Prendre en relecture, demander une révision", "Non", "Non", "Oui", "Oui"],
                ["Approuver, publier, archiver, restaurer", "Non", "Non", "Oui", "Oui"],
                ["Modifier un article publié (nouvelle version)", "Non", "Non", "Oui", "Oui"],
                ["Supprimer un article (suppression douce)", "Non", "Non", "Non", "Oui"],
                ["Gérer catégories, étiquettes, messages", "Non", "Non", "Oui", "Oui"],
                ["Gérer les comptes, rôles, suspensions", "Non", "Non", "Non", "Oui"],
                ["Lire le journal des comptes", "Non", "Non", "Non", "Oui"],
            ],
            [230, 62, 72, 63, 72],
        ),
        spacer(8),
        p(
            "Trois règles ne se contournent pas : un contributeur ne publie jamais ; on ne modifie "
            "pas un article publié en place, chaque correction crée une version ; la suspension "
            "écrit une date et révoque les jetons du compte.",
            "small",
        ),
    ]

    # 9. Exigences fonctionnelles
    story += [h1("9. Exigences fonctionnelles")]
    story += [
        p(
            "Les exigences sont groupées par domaine. La colonne « Preuve » renvoie au test ou au "
            "fichier qui démontre le comportement, pas à une intention.",
        ),
        h2("9.1 Lecture publique"),
        state_table(
            ["ID", "Exigence", "Priorité", "État", "Preuve / critère d’acceptation"],
            [
                ["EF-LEC-01", "L’accueil présente une sélection éditoriale du jour, les domaines, un article au hasard et les entrées de service.", "Doit", "Livré", "Parcours de widgets et capture de production."],
                ["EF-LEC-02", "Un article affiche titre, chapô, corps structuré, sommaire, infobox, notes, sources et crédit d’image.", "Doit", "Livré", "ArticlePage, rendu du Delta, infobox par type."],
                ["EF-LEC-03", "Domaines et étiquettes listent les articles publiés, avec pagination et état vide explicite.", "Doit", "Livré", "CategoryPage, TagPage, tests Flutter."],
                ["EF-LEC-04", "La recherche porte sur les titres et les résumés, sans tenir compte de la casse, avec suggestions.", "Doit", "Livré", "SearchController, SuggestController, PublicReadingTest."],
                ["EF-LEC-05", "Un article au hasard est tiré côté serveur parmi les articles publiés.", "Devrait", "Livré", "/articles/random, tirage en base."],
                ["EF-LEC-06", "Le lecteur conserve ses favoris, son historique et ses réglages sur son appareil.", "Devrait", "Livré", "AppStorage, LibraryPage, tests de widgets."],
                ["EF-LEC-07", "Un article peut être exporté en PDF, avec ses sources et sa mention de licence.", "Peut", "Livré", "article_export.dart, paquet pdf."],
                ["EF-LEC-08", "Le confort de lecture offre trois thèmes (papier, sépia, nuit), une taille de 86 % à 149 % et un mode lecture seule.", "Devrait", "Livré", "DisplayPrefs, ToneColors, tests."],
                ["EF-LEC-09", "Un article peut être partagé par lien, sur les réseaux et par copie d’adresse.", "Devrait", "Livré", "ShareBar, url_launcher."],
                ["EF-LEC-10", "Les pages à propos, charte, contact, confidentialité et mentions légales sont accessibles depuis le pied de page.", "Doit", "Livré", "TrustPage, routes /a-propos à /mentions-legales."],
            ],
            [64, 204, 42, 42, 147],
        ),
        h2("9.2 Comptes de lecteurs"),
        state_table(
            ["ID", "Exigence", "Priorité", "État", "Preuve / critère d’acceptation"],
            [
                ["EF-CPT-01", "L’inscription crée un compte READER avec adresse et mot de passe, puis envoie un lien de vérification.", "Doit", "Livré", "AuthController::register, AuthTest (10 cas)."],
                ["EF-CPT-02", "Le lien de vérification est à usage unique, expirant, et haché en base.", "Doit", "Livré", "verification_tokens.token_hash, EmailVerificationPage."],
                ["EF-CPT-03", "La connexion délivre un jeton porteur révocable, conservé de façon protégée sur l’appareil.", "Doit", "Livré", "api_tokens, AuthStore, middleware auth.token."],
                ["EF-CPT-04", "La demande de réinitialisation répond de la même façon pour un compte connu et inconnu.", "Doit", "Livré", "PasswordResetService, test dédié."],
                ["EF-CPT-05", "Le changement d’adresse exige le mot de passe et une confirmation envoyée à la nouvelle adresse.", "Doit", "Livré", "requestEmailChange, confirmEmailChange, 9 cas de test."],
                ["EF-CPT-06", "Un administrateur peut corriger une adresse fausse et envoyer un lien de secours à la personne.", "Devrait", "Livré", "EMAIL_RECOVERY, panneau utilisateurs, journal des comptes."],
                ["EF-CPT-07", "La personne connectée lit l’historique de son compte : rôle, suspension, réactivation, avec auteur et date.", "Doit", "Livré", "GET /auth/account-actions, AccountHistoryPage, 3 cas backend et 3 parcours Flutter."],
                ["EF-CPT-08", "Chaque changement de compte déclenche un courriel explicite à la personne concernée.", "Devrait", "Livré", "Notification de rôle, suspension, réactivation."],
                ["EF-CPT-09", "Un compte suspendu ne peut plus agir : ses jetons sont révoqués et l’API répond 403.", "Doit", "Livré", "AuthenticateApiToken, tests de suspension."],
                ["EF-CPT-10", "La personne peut supprimer son compte elle-même, avec confirmation et délai de rétention.", "Devrait", "Prévu", "V1 ; aujourd’hui la demande passe par le panneau."],
            ],
            [64, 204, 42, 42, 147],
        ),
        h2("9.3 Écriture et contribution"),
        state_table(
            ["ID", "Exigence", "Priorité", "État", "Preuve / critère d’acceptation"],
            [
                ["EF-EDI-01", "Un contributeur crée un brouillon dans l’application : titre, résumé, catégorie, contenu structuré.", "Doit", "Livré", "DraftController::store, EditorPage, parcours /ecrire."],
                ["EF-EDI-02", "La sauvegarde automatique n’écrase jamais une version plus récente : un conflit renvoie 409.", "Doit", "Livré", "lock_version, tests de concurrence."],
                ["EF-EDI-03", "Le corps est saisi dans un éditeur riche et stocké en JSON Delta.", "Devrait", "Partiel", "Saisie structurée livrée ; éditeur visuel riche prévu (Q8)."],
                ["EF-EDI-04", "Les brouillons de la personne sont listés et reprennent à l’endroit laissé.", "Doit", "Livré", "Ma bibliothèque, brouillons du panneau."],
                ["EF-EDI-05", "Le dépôt en relecture exige un titre, un résumé, un contenu non vide, une catégorie et au moins une source.", "Doit", "Livré", "ArticleService, FormRequest, tests de validation."],
                ["EF-EDI-06", "Une image de couverture porte un texte alternatif obligatoire, un crédit, une licence et l’adresse de sa source.", "Doit", "Livré", "Règles de validation, garde de publication."],
            ],
            [64, 204, 42, 42, 147],
        ),
        h2("9.4 Workflow et traçabilité"),
        state_table(
            ["ID", "Exigence", "Priorité", "État", "Preuve / critère d’acceptation"],
            [
                ["EF-WKF-01", "Huit statuts et leurs transitions sont contrôlés par le serveur ; aucune écriture directe n’est possible.", "Doit", "Livré", "App\\Services\\Workflow, tests des transitions et des rôles."],
                ["EF-WKF-02", "Une demande de révision exige un commentaire et prévient l’auteur.", "Doit", "Livré", "WorkflowException COMMENT_REQUIRED, test dédié."],
                ["EF-WKF-03", "Une version est créée à chaque jalon (soumission, édition publiée, publication, restauration), avec empreinte SHA-256.", "Doit", "Livré", "article_versions, content_hash."],
                ["EF-WKF-04", "Le journal éditorial est append-only et attribue chaque action à une personne.", "Doit", "Livré", "editorial_actions, JournalController."],
                ["EF-WKF-05", "Une version antérieure peut être restaurée par un éditeur, en créant une nouvelle version.", "Devrait", "Prévu", "V1 ; les versions sont conservées et consultables."],
                ["EF-WKF-06", "La publication refuse une source ou une image qui pointe l’accueil d’un site, et peut exiger des jalons de presse par type.", "Devrait", "Livré", "guard_precise_pages allumée, guard_publication et guard_types disponibles."],
            ],
            [64, 204, 42, 42, 147],
        ),
        h2("9.5 Données du pays et sources"),
        state_table(
            ["ID", "Exigence", "Priorité", "État", "Preuve / critère d’acceptation"],
            [
                ["EF-DON-01", "Les indicateurs nationaux affichent leur dernière valeur, leur année et leur provenance (organisme, adresse, licence).", "Doit", "Livré", "country_indicators, StatisticsController, cache 6 h."],
                ["EF-DON-02", "Les districts, régions et villes du RGPH 2021 sont consultables avec population, ménages et taille moyenne.", "Doit", "Livré", "census_divisions, données figées dans le dépôt."],
                ["EF-DON-03", "Chaque ville dispose de ses normales mensuelles 1991-2020 et de ses cumuls annuels.", "Devrait", "Livré", "climate_cities, climate_months, climate_years."],
                ["EF-DON-04", "Chaque lieu a une fiche : population, climat, articles liés, sources.", "Doit", "Livré", "PlaceController, PlacesPage, PlacePage."],
                ["EF-DON-05", "Les récits « Histoire incroyable » sont sourcés et reliés à une frise chronologique.", "Devrait", "Livré", "history_stories, TimelineController, frise datée."],
                ["EF-DON-06", "La bibliothèque des sources regroupe toutes les références des articles publiés par institution.", "Doit", "Livré", "SourcesController, SourcesPage, test dédié."],
                ["EF-DON-07", "Un jalon de presse porte sa date exacte, sa page, une archive facultative et une courte citation.", "Devrait", "Livré", "article_references (published_on, page, archive_url, excerpt)."],
            ],
            [64, 204, 42, 42, 147],
        ),
        h2("9.6 Panneau d’administration"),
        state_table(
            ["ID", "Exigence", "Priorité", "État", "Preuve / critère d’acceptation"],
            [
                ["EF-ADM-01", "Le tableau de bord montre la file de relecture, les brouillons de la personne, les défauts de qualité et l’activité récente.", "Doit", "Livré", "DashboardController, vue admin/dashboard."],
                ["EF-ADM-02", "Les articles se listent, se filtrent, se créent, se modifient et changent de statut depuis le panneau.", "Doit", "Livré", "Admin\\ArticleController, formulaire complet."],
                ["EF-ADM-03", "Catégories et étiquettes se créent, se renomment et se suppriment avec garde-fous sur les adresses publiées.", "Doit", "Livré", "Admin\\CategoryController, TagController."],
                ["EF-ADM-04", "Un administrateur change un rôle, suspend, réactive, renvoie une vérification et corrige une adresse.", "Doit", "Livré", "Admin\\UserController, 6 routes, journal des comptes."],
                ["EF-ADM-05", "Le journal des comptes montre toutes les actions de compte, filtrables par personne et par type.", "Doit", "Livré", "AccountJournalController, account_actions."],
                ["EF-ADM-06", "Les messages de contact arrivent dans une file et peuvent être marqués comme traités sans être supprimés.", "Doit", "Livré", "MessageController, contact_messages."],
                ["EF-ADM-07", "La double authentification protège les comptes EDITOR et ADMIN.", "Devrait", "Prévu", "V2, hors MVP."],
            ],
            [64, 204, 42, 42, 147],
        ),
        h2("9.7 Contact et référencement"),
        state_table(
            ["ID", "Exigence", "Priorité", "État", "Preuve / critère d’acceptation"],
            [
                ["EF-CON-01", "Le formulaire de contact accepte un nom, une adresse facultative et un message, avec limitation de débit.", "Doit", "Livré", "ContactController, throttle 5/min, test dédié."],
                ["EF-CON-02", "Une erreur se signale depuis un article, avec le titre de l’article en contexte.", "Devrait", "Livré", "Lien « Signaler une erreur » vers /contact."],
                ["EF-CON-03", "Chaque article publié possède une page pré-rendue, un titre, une description, un JSON-LD et une carte de partage.", "Doit", "Livré", "ArticlePageController, ArticlePageTest, sitemap."],
                ["EF-CON-04", "Le sitemap liste les pages publiques, les articles datés, les domaines et les lieux.", "Doit", "Livré", "SitemapController, SitemapTest."],
            ],
            [64, 204, 42, 42, 147],
        ),
    ]

    # 10. Workflow
    story += [
        h1("10. Workflow éditorial"),
        p(
            "Le statut d’un article est une donnée serveur. L’interface propose des actions, le "
            "service Workflow décide si elles sont permises, et chaque transition écrit une ligne "
            "de journal dans la même transaction.",
        ),
        table(
            ["Statut", "Libellé affiché", "Qui peut modifier le contenu"],
            [
                ["DRAFT", "Brouillon", "L’auteur, un administrateur"],
                ["SUBMITTED", "Déposé", "Personne : le contenu est verrouillé"],
                ["IN_REVIEW", "En relecture", "Éditeur et administrateur (corrections tracées)"],
                ["REVISION_REQUESTED", "Révision demandée", "L’auteur, un administrateur"],
                ["APPROVED", "Approuvé", "Éditeur et administrateur"],
                ["PUBLISHED", "Publié", "Éditeur et administrateur (nouvelle version à chaque sauvegarde)"],
                ["ARCHIVED", "Archivé", "Administrateur"],
                ["DELETED", "Supprimé", "Administrateur (suppression douce)"],
            ],
            [120, 132, CONTENT_W - 252],
        ),
        h2("10.1 Transitions autorisées"),
        table(
            ["Action", "De", "Vers", "Rôles", "Contrainte"],
            [
                ["submit", "DRAFT, REVISION_REQUESTED", "SUBMITTED", "CONTRIBUTOR, EDITOR, ADMIN", "Auteur uniquement ; contrôles de complétude ; crée une version"],
                ["start_review", "SUBMITTED", "IN_REVIEW", "EDITOR, ADMIN", "Pas l’auteur, sauf ALLOW_SELF_REVIEW"],
                ["request_revision", "IN_REVIEW", "REVISION_REQUESTED", "EDITOR, ADMIN", "Commentaire obligatoire ; notifie l’auteur"],
                ["approve", "IN_REVIEW", "APPROVED", "EDITOR, ADMIN", "—"],
                ["publish", "APPROVED", "PUBLISHED", "EDITOR, ADMIN", "Renseigne published_at ; crée une version"],
                ["archive", "PUBLISHED", "ARCHIVED", "EDITOR, ADMIN", "—"],
                ["restore", "ARCHIVED", "PUBLISHED", "EDITOR, ADMIN", "La garde de publication s’applique"],
                ["delete", "Tout sauf DELETED", "DELETED", "ADMIN", "Suppression douce ; purge définitive après 90 jours"],
            ],
            [72, 132, 72, 108, 115],
            style="cell_small",
        ),
        spacer(6),
        callout(
            "Versionnage par jalons",
            "Le champ content contient toujours le contenu courant. Une version immuable est créée "
            "à la soumission, à chaque sauvegarde d’un article publié, à la publication et à la "
            "restauration. La sauvegarde automatique toutes les 60 secondes ne crée pas de version : "
            "elle noierait l’historique.",
        ),
    ]

    # 11. Modèle de données
    story += [
        h1("11. Modèle de données"),
        p(
            "La base est relationnelle (MariaDB), le schéma est versionné par migrations, et les "
            "migrations font foi. Vingt et une tables applicatives portent le produit ; six tables "
            "techniques fournies par Laravel complètent l’ensemble (cache, files d’attente, sessions).",
        ),
        table(
            ["Groupe", "Tables", "Rôle"],
            [
                ["Comptes", "users, api_tokens, verification_tokens, account_actions", "Identité, jetons révocables, liens à usage unique, journal des changements de compte."],
                ["Contenu", "categories, articles, article_versions, tags, article_tag, article_references, media, article_slug_redirects", "Articles, versions immuables, taxonomie, références, médias, redirections d’adresses."],
                ["Traçabilité", "editorial_actions", "Journal append-only des actions éditoriales."],
                ["Données du pays", "country_indicators, country_indicator_points, census_divisions, climate_cities, climate_months, climate_years, history_stories", "Indicateurs et séries, recensement RGPH 2021, climat, récits sourcés."],
                ["Support", "contact_messages", "Messages du formulaire de contact, jamais supprimés."],
            ],
            [78, 250, 171],
        ),
        spacer(6),
        h2("11.1 Règles de données"),
        *bullets(
            [
                "Identifiants en UUID (CHAR(36)) pour toutes les tables métier.",
                "editorial_actions et account_actions sont append-only : aucune mise à jour, aucune suppression.",
                "articles.deleted_at porte la suppression douce ; les articles supprimés ne sont jamais servis par l’API.",
                "Le slug est généré depuis le titre, sans accent, et reste stable après publication ; un renommage déclaré répond 301 vers la nouvelle adresse.",
                "Le contenu est du JSON Delta, rendu par l’application ; aucun HTML n’est stocké ni injecté.",
                "Les données du recensement et du climat sont figées dans le dépôt, avec leur adresse et leur licence, pour un import reproductible.",
            ]
        ),
    ]

    # 12. API
    story += [
        h1("12. Contrat d’API"),
        p(
            "L’API REST est servie sous /api/v1, en JSON, sur la même origine que le site. Elle "
            "compte 28 points d’entrée. Les routes publiques sont en lecture seule ; les écritures "
            "exigent un jeton porteur et une permission vérifiée côté serveur.",
        ),
        table(
            ["Méthode", "Chemin", "Accès", "Usage"],
            [
                ["GET", "/health", "Public", "Contrôle de disponibilité"],
                ["POST", "/auth/register", "Public", "Création de compte (5/min)"],
                ["POST", "/auth/login", "Public", "Connexion, délivrance du jeton (10/min)"],
                ["POST", "/auth/forgot-password", "Public", "Demande de réinitialisation (5/min)"],
                ["POST", "/auth/reset-password", "Public", "Consommation du lien (10/min)"],
                ["POST", "/auth/email/verify", "Public", "Vérification d’une adresse (10/min)"],
                ["POST", "/auth/email/change/confirm", "Public", "Confirmation d’un changement d’adresse"],
                ["GET", "/auth/me", "Jeton", "Profil et rôle de la personne connectée"],
                ["POST", "/auth/logout", "Jeton", "Révocation du jeton courant"],
                ["POST", "/auth/email/verification", "Jeton", "Renvoi du lien de vérification (5/min)"],
                ["POST", "/auth/email/change", "Jeton", "Demande de changement d’adresse (5/min)"],
                ["GET", "/auth/account-actions", "Jeton", "Journal du compte, 50 dernières actions"],
                ["GET", "/categories", "Public", "Arbre des domaines et nombre d’articles"],
                ["GET", "/statistics", "Public", "Indicateurs, recensement, climat (cache 6 h)"],
                ["GET", "/history", "Public", "Récits sourcés"],
                ["GET", "/timeline", "Public", "Frise chronologique"],
                ["GET", "/places", "Public", "Liste des lieux"],
                ["GET", "/places/{slug}", "Public", "Fiche d’un lieu"],
                ["GET", "/sources", "Public", "Bibliothèque des références"],
                ["GET", "/articles", "Public", "Articles publiés, paginés"],
                ["GET", "/articles/random", "Public", "Article au hasard"],
                ["GET", "/articles/{slug}", "Public", "Article complet"],
                ["GET", "/search", "Public", "Recherche (60/min)"],
                ["GET", "/search/suggest", "Public", "Suggestions de recherche (120/min)"],
                ["POST", "/contact", "Public", "Message de contact (5/min)"],
                ["POST", "/editor/drafts", "Jeton", "Création d’un brouillon"],
                ["PATCH", "/editor/drafts/{id}", "Jeton", "Sauvegarde avec verrou optimiste"],
                ["POST", "/editor/drafts/{id}/submit", "Jeton", "Dépôt en relecture"],
            ],
            [46, 214, 48, 191],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Les erreurs suivent un format stable : code HTTP, message lisible en français et code "
            "métier quand il existe (ACCOUNT_SUSPENDED, INVALID_TRANSITION, VERSION_CONFLICT, "
            "FORBIDDEN). Une version conflictuelle renvoie 409, jamais un écrasement silencieux.",
            "small",
        ),
    ]

    # 13. ENF
    story += [
        h1("13. Exigences non fonctionnelles"),
        p(
            "Chaque exigence non fonctionnelle est mesurable. Les valeurs indiquées sont celles "
            "constatées ou visées pour le MVP ; elles sont vérifiées en production, pas seulement "
            "en test.",
        ),
        table(
            ["ID", "Exigence", "Critère mesurable", "État"],
            [
                ["ENF-PERF-01", "Poids du site maîtrisé", "10,5 Mo compressés au total ; 712 Ko pour le code principal", "Livré"],
                ["ENF-PERF-02", "Temps de réponse de l’API", "Moins de 400 ms au 95e percentile", "Livré"],
                ["ENF-PERF-03", "Affichage de l’accueil", "Moins de 3 s sur réseau 3G", "Livré"],
                ["ENF-PERF-04", "Images", "Format WebP, dimensions déclarées, texte alternatif obligatoire", "Partiel"],
                ["ENF-DISPO-01", "Disponibilité", "99,5 % par mois, hébergement mutualisé avec HTTPS", "Livré"],
                ["ENF-DISPO-02", "Sauvegardes", "Quotidiennes, base et fichiers, restauration testée", "Livré"],
                ["ENF-DISPO-03", "Reprise après incident", "Quatre heures au maximum", "Livré"],
                ["ENF-SEC-01", "Mots de passe", "Hachage bcrypt, 12 tours, 10 caractères minimum", "Livré"],
                ["ENF-SEC-02", "Jetons", "32 octets minimum, hachés en base, révocables, expiration", "Livré"],
                ["ENF-SEC-03", "Anti-abus", "Limitation de débit sur connexion, inscription, réinitialisation, contact, recherche", "Livré"],
                ["ENF-SEC-04", "En-têtes", "CSP bloquante, HSTS, nosniff, X-Frame-Options, Referrer-Policy", "Livré"],
                ["ENF-SEC-05", "Validation et permissions", "FormRequest et Policies côté serveur, cas « A accède à B » testé", "Livré"],
                ["ENF-SEC-06", "Secrets", "Aucun secret dans le dépôt ; .env hors racine web", "Livré"],
                ["ENF-SEC-07", "Dépendances", "Dependabot et composer audit en intégration continue", "Livré"],
                ["ENF-CONF-01", "Vie privée", "Aucun traceur tiers, aucun cookie publicitaire, données minimales", "Livré"],
                ["ENF-CONF-02", "Droits des personnes", "Accès, rectification et suppression sur demande ; libre-service en V1", "Partiel"],
                ["ENF-A11Y-01", "Accessibilité", "WCAG 2.2 AA sur les parcours clés", "Partiel"],
                ["ENF-A11Y-02", "Lisibilité", "Texte de 86 % à 149 % sans perte de contenu", "Livré"],
                ["ENF-A11Y-03", "Images", "Texte alternatif, crédit et licence affichés", "Livré"],
                ["ENF-A11Y-04", "Animations", "Respect du réglage système « réduire les animations »", "Livré"],
                ["ENF-COMPAT-01", "Navigateurs", "Deux dernières versions de Chrome, Firefox, Safari, Edge ; Chrome Android", "Livré"],
                ["ENF-RESP-01", "Écrans", "De 320 px à 4K ; points de contrôle 390, 768 et 1280 px", "Livré"],
                ["ENF-I18N-01", "Langues", "Interface et contenus en français ; code, API et commits en anglais", "Livré"],
                ["ENF-SEO-01", "Référencement", "Pages pré-rendues, sitemap, JSON-LD, cartes de partage", "Livré"],
                ["ENF-MAINT-01", "Maintenabilité", "Monolithe, aucune file d’attente obligatoire, une personne peut exploiter", "Livré"],
                ["ENF-MAINT-02", "Qualité", "Tests, analyse statique et formatage obligatoires avant fusion", "Livré"],
                ["ENF-OBS-01", "Journalisation", "Journaux serveur, erreurs sans trace en production", "Livré"],
                ["ENF-LEGAL-01", "Conformité", "Mentions légales, confidentialité, licence CC BY-SA 4.0", "Partiel"],
                ["ENF-COUT-01", "Coût", "Compte mutualisé unique, Mailjet dans le plan gratuit, aucun service payant à l’usage", "Livré"],
            ],
            [74, 122, 245, 58],
            style="cell_small",
        ),
    ]

    # 14. Contraintes
    story += [
        h1("14. Contraintes techniques"),
        table(
            ["Sujet", "Contrainte retenue", "Conséquence"],
            [
                ["Interface", "Flutter, une base de code pour le web puis Android", "Deux cibles sans réécriture ; poids initial plus élevé qu’un site statique."],
                ["Backend", "Laravel, monolithe modulaire, API /api/v1", "Un seul déploiement ; règles métier en un endroit."],
                ["Base", "MariaDB hébergée, une base de développement et une base de production", "Pas de base locale ; tests sur SQLite en mémoire."],
                ["Hébergement", "Alwaysdata mutualisé, accès SSH, pas de root, pas de worker permanent", "Pas de file d’attente obligatoire, pas de démon."],
                ["Emails", "SMTP Mailjet, 6 000 courriels par mois", "Vérification, réinitialisation et notifications seulement."],
                ["Langues", "Français pour l’interface, anglais pour le code et l’API", "Aucune traduction à maintenir au MVP."],
                ["Exploitation", "Une personne, sans astreinte", "Choix simples, sauvegardes automatiques, déploiement scripté."],
            ],
            [76, 214, 209],
        ),
    ]

    # 15. UX
    story += [
        h1("15. Interface et expérience"),
        p(
            "L’identité visuelle est définie dans le document IP-CHG-01. Le cahier des charges "
            "retient les exigences qui ont un effet sur l’usage.",
        ),
        *bullets(
            [
                "<b>Mobile d’abord.</b> Les écrans se conçoivent à 390 px, puis s’élargissent ; le menu latéral n’apparaît qu’au-delà de 900 px.",
                "<b>Lecture longue.</b> Corps de texte de 15,5 px avec une interligne de 1,7, largeur de ligne limitée, sommaire et notes accessibles.",
                "<b>Trois thèmes.</b> Papier, sépia et nuit ; les accents de marque restent identiques pour ne pas dépayser.",
                "<b>Réglages locaux.</b> Taille du texte, thème et mode lecture seule restent sur l’appareil, sans compte.",
                "<b>États explicites.</b> Chargement, erreur, liste vide et absence de session ont chacun un message et une action.",
                "<b>Pas de dépendance à un CDN.</b> Police, moteur Flutter et images de marque sont servis par le site.",
            ]
        ),
    ]

    # 16. Sécurité
    story += [
        h1("16. Sécurité"),
        p(
            "La revue complète figure dans docs/SECURITE.md. Le tableau ci-dessous reprend les "
            "menaces et l’état vérifié en production le 28 novembre 2026.",
        ),
        table(
            ["Menace", "Règle appliquée", "État"],
            [
                ["Injection SQL", "Eloquent et requêtes liées ; aucune concaténation", "Vérifié"],
                ["XSS", "JSON rendu par Flutter ; Blade échappe ; aucun HTML stocké", "Vérifié"],
                ["CSRF", "SameSite=Lax ; mutations d’API par jeton, pas par cookie", "Vérifié"],
                ["Mots de passe faibles", "10 caractères minimum, bcrypt, jamais journalisés", "Vérifié"],
                ["Force brute", "RateLimiter sur connexion, inscription, réinitialisation", "Vérifié"],
                ["Énumération de comptes", "Réponses identiques sur mot de passe oublié", "Vérifié"],
                ["Jetons volés", "Hachés en base, révocables, expiration, révocation à la suspension", "Vérifié"],
                ["Fuite de secrets", ".env hors dépôt et hors racine web ; config mise en cache", "Vérifié"],
                ["Clickjacking, mixed content", "CSP bloquante, X-Frame-Options, HSTS, HTTPS forcé", "Vérifié"],
                ["Dépendances vulnérables", "Dependabot, composer audit en CI, montée de version", "Vérifié"],
                ["Perte de données", "Sauvegarde quotidienne, restauration testée", "Vérifié"],
            ],
            [130, 300, 69],
        ),
        spacer(8),
        callout(
            "Points encore ouverts avant une bêta publique",
            "Suppression de compte en libre-service, identité nominative du responsable de "
            "publication, déclaration ARTCI à valider avec un juriste, copie hors-site des "
            "sauvegardes (le code existe, le seau n’est pas ouvert).",
            tint=SUBTLE,
            bar=TERRACOTTA,
        ),
    ]

    # 17. Recette
    story += [
        h1("17. Recette et critères d’acceptation"),
        p(
            "Une fonctionnalité n’est « faite » que si trois conditions sont réunies. Cette "
            "définition est opposable : elle est appliquée à chaque livraison et rappelée dans "
            "AGENTS.md.",
        ),
        table(
            ["Critère", "Ce qu’il exige", "Comment on le vérifie"],
            [
                ["Accessible", "Route enregistrée et point d’entrée visible depuis un écran déjà accessible ; route d’API appelable en HTTP.", "Parcours réel dans l’application ou appel curl authentifié."],
                ["Testable", "Comportement couvert par un test ajouté à la suite existante, au niveau de l’usage réel.", "composer test ou flutter test."],
                ["Vérifié et documenté", "Contrôles de qualité passés, journal de suivi et contexte mis à jour dans le même commit.", "Commandes de la CI, entrée dans docs/SUIVI_DEVELOPPEMENT.md."],
            ],
            [96, 240, 163],
        ),
        h2("17.1 Contrôles exécutés avant chaque livraison"),
        table(
            ["Commande", "Ce qu’elle garantit"],
            [
                ["cd backend && composer test", "Plus de 300 tests Pest, plus de 6 400 assertions : workflow, permissions, validation, API."],
                ["cd backend && composer format:check", "Style PHP conforme (Pint), sans réécriture implicite."],
                ["cd backend && composer analyse", "Analyse statique Larastan, aucune erreur."],
                ["cd app && dart format --set-exit-if-changed lib test", "Formatage Dart exact, sans dérive."],
                ["cd app && flutter analyze", "Aucun avertissement d’analyse."],
                ["cd app && flutter test", "Près de 100 tests de widgets et de parcours."],
            ],
            [252, CONTENT_W - 252],
            style="cell_small",
        ),
        spacer(6),
        p(
            "L’intégration continue exécute ces commandes, ajoute composer audit et construit le "
            "site web à chaque envoi. Une branche rouge ne part pas en production.",
            "small",
        ),
    ]

    # 18. Planning
    story += [
        h1("18. Jalons"),
        table(
            ["Jalon", "Contenu", "Période", "État"],
            [
                ["Sprint 0", "Dépôt, Laravel, Flutter, base distante, intégration continue, guides.", "Novembre 2026", "Livré"],
                ["Sprint 1", "Comptes lecteurs, vérification, réinitialisation, rôles.", "Novembre 2026", "Livré"],
                ["Panneau éditorial", "Tableau de bord, articles, transitions, catégories, étiquettes, utilisateurs, messages.", "Novembre à décembre 2026", "Livré"],
                ["Sprint 2", "Éditeur de brouillon dans l’application, sauvegarde automatique, dépôt en relecture.", "Novembre à décembre 2026", "Livré"],
                ["Contenus sourcés", "Statistiques, recensement, climat, lieux, récits, frise, sources, presse datée.", "Novembre à décembre 2026", "Livré"],
                ["Comptes, étape 2", "Changement d’adresse, secours administrateur, historique du compte.", "Décembre 2026", "Livré"],
                ["Sprint 3", "Contributions et discussions, propositions de modification.", "2027", "Prévu"],
                ["V1", "Recherche plein texte, médias, restauration de version, 2FA, suppression de compte.", "2027", "Prévu"],
                ["V2", "Android publié, multilingue, hors-ligne partiel.", "2028", "Étudié"],
            ],
            [92, 246, 100, 61],
            style="cell_small",
        ),
    ]

    # 19. Risques
    story += [
        h1("19. Risques"),
        table(
            ["ID", "Risque", "Impact", "Réduction"],
            [
                ["R-01", "Dépendance à une seule personne", "Fort", "Documentation de contexte, tests, procédures de déploiement."],
                ["R-02", "Qualité ou volume de contenu insuffisant", "Fort", "Sources obligatoires, workflow, gardes de publication."],
                ["R-03", "Limites de l’hébergement mutualisé", "Moyen", "Compression, cache, mesure du poids, migration possible vers un VPS."],
                ["R-04", "Panne ou perte de données", "Fort", "Sauvegarde quotidienne, restauration testée, copie hors-site à ouvrir."],
                ["R-05", "Intrusion ou abus", "Moyen", "En-têtes, limitation de débit, permissions serveur, audit des dépendances."],
                ["R-06", "Dépendance vulnérable", "Faible", "Dependabot, composer audit, montée de version rapide."],
                ["R-07", "Vandalisme ou conflit d’édition", "Faible", "Rôles, relecture, versions, journal."],
                ["R-08", "Non-conformité légale", "Moyen", "Pages légales, déclaration ARTCI à instruire, registre des traitements."],
                ["R-09", "Mauvaise indexation d’une application web", "Moyen", "Pages pré-rendues, sitemap, JSON-LD (traité)."],
                ["R-10", "Épuisement du quota de courriels", "Faible", "Plan gratuit suffisant, journalisation en développement."],
            ],
            [38, 190, 48, 223],
            style="cell_small",
        ),
    ]

    # 20. Exploitation
    story += [
        h1("20. Exploitation et maintenance"),
        table(
            ["Tâche", "Fréquence", "Moyen"],
            [
                ["Sauvegarde de la base et des fichiers", "Quotidienne, automatique", "Tâche de l’hébergeur ; dump vérifié"],
                ["Restauration de contrôle", "Trimestrielle", "Restauration dans la base de développement"],
                ["Mise à jour des dépendances", "Mensuelle et sur alerte", "Dependabot, composer audit, flutter pub outdated"],
                ["Déploiement", "À chaque livraison", "Envoi du code, composer install --no-dev, migrations, caches, build web"],
                ["Surveillance", "Contrôle ponctuel", "Page /health, journaux Laravel, envoi d’un article témoin"],
                ["Purge des données", "Trimestrielle", "Jetons expirés, liens consommés, articles supprimés depuis 90 jours"],
            ],
            [140, 118, 241],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Le coût d’exploitation repose sur un compte mutualisé unique, un nom de domaine et le "
            "plan gratuit de Mailjet. Aucun service facturé à l’usage n’est nécessaire au MVP.",
            "small",
        ),
    ]

    # 21. Gouvernance
    story += [
        h1("21. Gouvernance documentaire"),
        p(
            "Quatre documents font référence. En cas de contradiction, IVOIREPEDIA_CONTEXT.md "
            "tranche, puis le présent cahier des charges.",
        ),
        table(
            ["Document", "Rôle", "Quand il change"],
            [
                ["IVOIREPEDIA_CONTEXT.md", "Source de vérité opérationnelle : stack, décisions, modèle, API, backlog.", "À chaque décision d’architecture."],
                ["IP-CDC-02 (ce document)", "Périmètre, exigences, recette.", "À chaque changement de périmètre ou de jalon."],
                ["IP-STK-02", "Architecture, outillage, exploitation, coûts.", "À chaque changement de version ou de service."],
                ["IP-CHG-01", "Identité visuelle et composants.", "À chaque évolution de la marque ou de l’interface."],
            ],
            [150, 230, 119],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Les modifications suivent une revue unique : une demande, un changement, un test, une "
            "entrée de journal. Les commits suivent la convention Conventional Commits en anglais.",
            "small",
        ),
    ]

    # 22. Glossaire
    story += [
        h1("22. Glossaire"),
        table(
            ["Terme", "Définition"],
            [
                ["API REST", "Interface HTTP qui échange du JSON ; utilisée par l’application et les pages pré-rendues."],
                ["Brouillon", "Article non soumis, modifiable par son auteur."],
                ["Delta", "Format JSON décrivant un texte structuré, produit par l’éditeur Quill."],
                ["Infobox", "Encadré de données structurées, propre à chaque type d’article."],
                ["Jeton porteur", "Chaîne secrète qui identifie une personne connectée ; révocable et à durée limitée."],
                ["Jalon de presse", "Référence de presse datée, avec page, archive et citation courte."],
                ["Migration", "Fichier versionné qui décrit une évolution du schéma de base."],
                ["Panneau", "Interface d’administration sur /admin, réservée aux contributeurs et au-dessus."],
                ["Politique", "Classe Laravel qui décide si une personne a le droit d’agir sur une ressource."],
                ["Pré-rendu", "Page HTML complète générée côté serveur pour les moteurs et le partage."],
                ["RGPH", "Recensement général de la population et de l’habitat, édition 2021."],
                ["Slug", "Identifiant lisible d’une page dans l’adresse, sans accent."],
                ["Statut", "Position d’un article dans le workflow éditorial."],
                ["Version", "Copie immuable du contenu d’un article à un jalon, avec empreinte SHA-256."],
            ],
            [108, CONTENT_W - 108],
            style="cell_small",
        ),
    ]

    # Annexes
    story += [
        PageBreak(),
        h1("Annexe A. Arborescence du dépôt"),
        table(
            ["Chemin", "Contenu"],
            [
                ["app/", "Application Flutter : écrans, modèles, thème, tests de widgets."],
                ["app/lib/src/theme.dart", "Palette, typographie et thème de l’application."],
                ["app/assets/fonts/", "Inter 400, 600 et 700, embarquée."],
                ["backend/app/Services/", "Règles métier : workflow, articles, comptes, statistiques."],
                ["backend/app/Http/Controllers/", "Contrôleurs d’API (Api/V1), panneau (Admin) et pages pré-rendues (Site)."],
                ["backend/database/migrations/", "Schéma versionné, source d’exécution."],
                ["backend/database/data/", "Données figées et sourcées : recensement, climat, récits, redirections."],
                ["backend/resources/views/admin/", "Écrans du panneau éditorial."],
                ["docs/", "Cahier des charges, stack, charte, installation, déploiement, sécurité, suivi."],
                ["tools/", "Scripts : build web, précompression, sauvegarde, vérification, documents PDF."],
                [".github/workflows/ci.yml", "Intégration continue : deux tâches, backend et Flutter."],
            ],
            [188, 311],
            style="cell_small",
        ),
        spacer(10),
        h1("Annexe B. Configuration d’environnement"),
        p(
            "Aucun secret n’est versionné. Le fichier .env.example décrit les variables attendues ; "
            "les valeurs réelles vivent sur le poste de développement et sur le serveur.",
        ),
        table(
            ["Variable", "Rôle"],
            [
                ["APP_ENV, APP_URL, APP_KEY", "Environnement, adresse publique, clé de chiffrement."],
                ["DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD", "Connexion MariaDB (base de développement ou de production)."],
                ["FRONTEND_URL, SANCTUM_STATEFUL_DOMAINS", "Origines autorisées pour le développement local."],
                ["ALLOW_SELF_REVIEW", "Autorise un administrateur à relire son propre article (phase solo)."],
                ["MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS", "Relais SMTP Mailjet et adresse d’expédition."],
                ["BACKUP_OFFSITE_DISK", "Seau compatible S3 pour la copie hors-site ; vide tant qu’il n’est pas ouvert."],
            ],
            [280, 219],
            style="cell_small",
        ),
        spacer(10),
        callout(
            "Fin du document",
            "Ce cahier des charges décrit un produit en service, pas une intention. Toute personne "
            "qui doute d’une exigence peut la rejouer : les sections 17 et 20 indiquent les commandes "
            "et les preuves.",
        ),
    ]

    render(doc, cfg, story, target)
    return target


# ==========================================================================
# 2. STACK TECHNIQUE
# ==========================================================================


def build_stack() -> Path:
    cfg = {
        "ref": "IP-STK-02",
        "short": "Stack technique",
        "kicker": "DOCUMENT D’ARCHITECTURE",
        "title": "Stack technique",
        "subtitle": "Architecture, outillage, exploitation et coûts de la plateforme IVOIREPEDIA",
        "date": "9 décembre 2026",
        "meta": [
            ("Version", "2.0"),
            ("Statut", "En service"),
            ("Portée", "Web, puis Android"),
        ],
        "tagline": TAGLINE,
        "lockup": False,
    }
    target = DOCS / "STACK_TECHNIQUE_IVOIREPEDIA_v2.pdf"
    doc = Document(str(target), cfg)

    story = cover_story()
    story += [
        h1("Fiche du document"),
        p(
            "Ce document décrit la pile technique réellement en service : les langages, les cadres, "
            "les services, les versions, les procédures de déploiement et les coûts. Il ne décrit "
            "pas une cible théorique : chaque composant cité est installé et utilisé sur le site "
            "public.",
            "lead",
        ),
        spacer(4),
        kv(
            [
                ("Objet", "Architecture, outillage, exploitation et coûts."),
                ("Périmètre", "Site web, API, panneau éditorial, base, courriels, sauvegardes."),
                ("Source de vérité", "IVOIREPEDIA_CONTEXT.md (sections 4 à 7 et 15)."),
                ("Documents liés", "IP-CDC-02 Cahier des charges · IP-CHG-01 Charte graphique · docs/DEPLOIEMENT.md · docs/SECURITE.md"),
                ("Versions constatées", "9 décembre 2026, sur le poste de développement et le serveur."),
            ]
        ),
        spacer(8),
        figures(
            [
                ("2", "langages : Dart et PHP"),
                ("3", "cadres : Flutter, Laravel, Pest"),
                ("1", "base MariaDB"),
                ("2", "tâches d’intégration continue"),
            ]
        ),
        spacer(10),
        callout(
            "Règle d’or",
            "Le backend est l’unique source des règles métier. L’application affiche et appelle "
            "l’API ; elle ne décide jamais seule d’un droit, d’un statut ou d’une validation.",
        ),
        PageBreak(),
    ]

    story += [h1("Sommaire"), toc(), PageBreak()]

    story += [
        h1("1. Principes d’architecture"),
        *numbered(
            [
                "<b>Une seule base de code par cible.</b> Flutter pour toutes les interfaces : le web aujourd’hui, Android ensuite.",
                "<b>Monolithe modulaire.</b> Un dépôt, un backend Laravel, une base. Les modules sont séparés par le code, pas par le réseau.",
                "<b>YAGNI.</b> Aucun service n’entre dans la pile avant d’avoir un besoin mesuré : pas de moteur de recherche externe, pas de file d’attente, pas de conteneur.",
                "<b>Le serveur décide.</b> Validation, permissions et transitions sont exécutées côté PHP, dans des services testés.",
                "<b>Versions figées.</b> composer.lock et pubspec.lock sont versionnés ; les montées se font volontairement, avec les tests.",
                "<b>Une personne suffit.</b> Chaque composant doit pouvoir être installé, sauvegardé et réparé par une seule personne.",
            ]
        ),
        h1("2. Vue d’ensemble"),
        Architecture(),
        spacer(4),
        p(
            "Le navigateur charge une application Flutter compilée en JavaScript et WebAssembly, "
            "servie en fichiers statiques par Apache. Les données viennent de l’API Laravel, sur la "
            "même origine. Le panneau d’administration est rendu par Laravel en HTML, avec une "
            "session par cookie. Les courriels partent par Mailjet ; les sauvegardes sont copiées "
            "vers un stockage compatible S3 quand un seau est configuré.",
            "small",
        ),
        h1("3. Couche interface"),
        h2("3.1 Cadre et langage"),
        table(
            ["Élément", "Choix", "Version constatée", "Rôle"],
            [
                ["Cadre", "Flutter (canal stable)", "3.47.7", "Une base de code pour le web et Android."],
                ["Langage", "Dart", "SDK 3.13.5", "Langage de l’interface."],
                ["Cible web", "Compilation JavaScript + WebAssembly", "Build release", "Site servi en statique, sans serveur Node."],
                ["Police", "Inter, embarquée (400, 600, 700)", "Fichiers locaux", "Rendu identique partout, aucun CDN."],
            ],
            [78, 172, 106, 143],
            style="cell_small",
        ),
        h2("3.2 Dépendances de l’application"),
        table(
            ["Paquet", "Version", "Usage"],
            [
                ["go_router", "^18.1.2", "Routes nommées et adresses propres (/statistiques plutôt que #/statistiques)."],
                ["http", "^1.6.0", "Appels JSON vers /api/v1, erreurs centralisées."],
                ["shared_preferences", "^2.3.3", "Favoris, historique et réglages de lecture, sur l’appareil."],
                ["url_launcher", "^6.3.1", "Ouverture des liens de partage (WhatsApp, X, Facebook, LinkedIn)."],
                ["intl", "^0.20.3", "Formats de dates et de nombres en français."],
                ["pdf", "^3.13.1", "Export d’un article en PDF, avec ses sources."],
                ["file_saver", "^0.7.0", "Enregistrement du PDF exporté."],
                ["cupertino_icons", "^1.0.8", "Icônes de complément."],
            ],
            [118, 74, 307],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Toute nouvelle dépendance doit être justifiée dans la demande de fusion : besoin, "
            "alternatives, taille et maintenance. Le cadre standard passe avant un paquet.",
            "small",
        ),
        h2("3.3 Découpage du code Flutter"),
        table(
            ["Dossier", "Contenu"],
            [
                ["lib/src/app.dart", "Thème, portée d’authentification, assemblage."],
                ["lib/src/router.dart", "Toutes les routes, avec transition commune."],
                ["lib/src/theme.dart", "Palette, typographie et composants Material."],
                ["lib/src/api.dart, auth.dart, editor_api.dart", "Clients HTTP, session, écriture."],
                ["lib/src/models/", "Modèles de lecture : article, lieu, statistique, source, action de compte."],
                ["lib/src/ui/", "Écrans et widgets ; aucun accès direct à la base."],
                ["test/", "Tests de widgets et de parcours, avec API simulée."],
            ],
            [176, 323],
            style="cell_small",
        ),
    ]

    story += [
        h1("4. Couche serveur"),
        table(
            ["Élément", "Choix", "Version constatée", "Rôle"],
            [
                ["Langage", "PHP", "8.3.33 (poste), 8.4.27 (serveur)", "Exécution de l’API et du panneau."],
                ["Cadre", "Laravel", "13.44.1", "Routage, ORM, validation, courriels, sessions, migrations."],
                ["Serveur web", "Apache (Alwaysdata)", "Configuration du compte", "HTTPS, réécriture, Brotli, en-têtes."],
                ["Panneau", "Blade + session", "Sans Filament ni Livewire", "Écrans d’administration rendus côté serveur."],
            ],
            [78, 168, 136, 117],
            style="cell_small",
        ),
        h2("4.1 Dépendances du backend"),
        table(
            ["Paquet", "Version", "Usage"],
            [
                ["laravel/framework", "^13.17", "Cadre applicatif complet."],
                ["laravel/tinker", "^3.0", "Console d’exploration en développement."],
                ["league/flysystem-aws-s3-v3", "^3.35", "Copie hors-site des sauvegardes vers un stockage compatible S3."],
                ["pestphp/pest", "^4.0", "Tests backend (Unit et Feature)."],
                ["larastan/larastan", "^3.0", "Analyse statique."],
                ["laravel/pint", "^1.27", "Formatage du code PHP."],
            ],
            [172, 68, 259],
            style="cell_small",
        ),
        h2("4.2 Règles de couches"),
        table(
            ["Couche", "Autorisé", "Interdit"],
            [
                ["Contrôleur Api/V1", "Lire la requête validée, appeler un service, renvoyer du JSON.", "Requêtes Eloquent directes, règles métier."],
                ["Service", "Règles métier, permissions, transactions, notifications.", "Dépendre d’une requête HTTP ou d’un widget."],
                ["Modèle Eloquent", "Relations, accès aux données, conversions.", "Règles métier complexes."],
                ["Panneau Blade", "Appeler les mêmes services et politiques.", "Contourner un statut ou la traçabilité."],
            ],
            [96, 218, 185],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Un contrôleur qui écrit un statut directement, sans passer par Workflow, est un défaut "
            "bloquant : le journal éditorial serait troué dès la première semaine.",
            "small",
        ),
    ]

    story += [
        h1("5. Données"),
        table(
            ["Élément", "Choix", "Détail"],
            [
                ["Moteur", "MariaDB", "Servi par Alwaysdata ; éviter les fonctions propres à un moteur."],
                ["Bases", "ivoirepedia_dev et ivoirepedia_prod", "Deux bases distinctes, deux jeux d’identifiants."],
                ["Schéma", "25 migrations, 21 tables applicatives", "La migration fait foi ; aucune modification manuelle en production."],
                ["Contenu riche", "Colonne JSON (Delta)", "Aucun HTML stocké ; le rendu est fait par l’application."],
                ["Tests", "SQLite en mémoire", "Aucun test ne touche la base distante."],
                ["Sauvegardes", "Quotidiennes, base et fichiers", "Restauration testée dans la base de développement."],
            ],
            [74, 176, 249],
            style="cell_small",
        ),
        h2("5.1 Répartition des tables"),
        table(
            ["Groupe", "Tables", "Nombre"],
            [
                ["Comptes", "users, api_tokens, verification_tokens, account_actions", "4"],
                ["Contenu", "categories, articles, article_versions, tags, article_tag, article_references, media, article_slug_redirects", "8"],
                ["Traçabilité", "editorial_actions", "1"],
                ["Données du pays", "country_indicators, country_indicator_points, census_divisions, climate_cities, climate_months, climate_years, history_stories", "7"],
                ["Support", "contact_messages", "1"],
                ["Technique", "cache, cache_locks, jobs, job_batches, failed_jobs, sessions", "6"],
            ],
            [96, 348, 55],
            style="cell_small",
        ),
        h2("5.2 Contenu publié"),
        Bars(
            [
                ("Biographies", 403, "403"),
                ("Territoires", 54, "54"),
                ("Sujets", 30, "30"),
                ("Institutions", 5, "5"),
                ("Références citées", 656, "656"),
            ],
            label_width=150,
        ),
        p("Chiffres constatés au 2 décembre 2026 : 492 articles publiés et 656 références.", "caption"),
    ]

    story += [
        h1("6. Authentification et sécurité"),
        p(
            "L’authentification de l’API repose sur un modèle maison de jeton porteur : le jeton "
            "est tiré au hasard, haché en base, révocable, et l’application le conserve dans le "
            "stockage local du navigateur ou dans le stockage protégé de l’appareil. Le panneau "
            "utilise une session Laravel classique, par cookie.",
        ),
        table(
            ["Mesure", "Mise en œuvre"],
            [
                ["Mots de passe", "Hash::make (bcrypt, 12 tours), 10 caractères minimum, jamais journalisés."],
                ["Jetons", "Hachés en base, révocation à la déconnexion et à la suspension, expiration."],
                ["Liens à usage unique", "Vérification d’adresse, réinitialisation, changement d’adresse ; hachés et expirants."],
                ["Limitation de débit", "Connexion 10/min, inscription 5/min, réinitialisation 5/min, contact 5/min, recherche 60/min."],
                ["En-têtes HTTP", "CSP bloquante, HSTS, nosniff, X-Frame-Options, Referrer-Policy, HTTPS forcé."],
                ["Permissions", "Politiques Laravel par ressource ; cas « A accède à B » couvert par des tests."],
                ["Dépendances", "Dependabot et composer audit à chaque envoi."],
                ["Secrets", ".env hors dépôt et hors racine web ; configuration mise en cache."],
            ],
            [130, 369],
            style="cell_small",
        ),
        spacer(6),
        p(
            "L’écart assumé avec la documentation d’origine : Sanctum n’est pas installé. Le jeton "
            "maison est plus simple à auditer pour une personne et couvre le besoin web et mobile. "
            "La décision est consignée dans le contexte du projet et peut être révisée.",
            "small",
        ),
    ]

    story += [
        h1("7. Hébergement et exploitation"),
        table(
            ["Sujet", "Réalité du service"],
            [
                ["Hébergeur", "Alwaysdata, compte dédié à IVOIREPEDIA (pas de root, PHP réglé au niveau du compte)."],
                ["Adresse", "https://ivoirepedia.alwaysdata.net — site, API et panneau sur une seule origine."],
                ["Racine servie", "backend/public : coquille Flutter, articles pré-rendus, API, panneau, .htaccess."],
                ["Accès", "SSH par clé, dossier ~/ivoirepedia/backend, commandes artisan disponibles."],
                ["Compression", "Fichiers .br précompressés, servis avec Content-Encoding: br par .htaccess."],
                ["Médias", "Disque local storage/app/public ; stockage objet et CDN prévus en phase 2."],
                ["Tâches", "Commandes artisan lancées par SSH ; pas de worker permanent."],
                ["Limites", "Pas de file d’attente obligatoire, pas de démon, mémoire PHP bornée."],
            ],
            [104, 395],
            style="cell_small",
        ),
        h2("7.1 Procédure de déploiement"),
        table(
            ["Étape", "Commande ou action"],
            [
                ["1. Envoyer le code", "git push origin main, puis git pull sur le serveur."],
                ["2. Dépendances", "composer install --no-dev --optimize-autoloader."],
                ["3. Schéma", "php artisan migrate --force (les migrations sont additives)."],
                ["4. Caches", "config:cache, route:cache, view:cache."],
                ["5. Site web", "flutter build web --release, précompression Brotli, envoi de build/web vers public/."],
                ["6. Contrôle", "Page /health, article témoin, en-têtes HTTP, empreintes des fichiers compressés."],
            ],
            [112, 387],
            style="cell_small",
        ),
    ]

    story += [
        h1("8. Courriels et services externes"),
        table(
            ["Service", "Usage", "Limite ou coût"],
            [
                ["Mailjet (SMTP)", "Vérification d’adresse, réinitialisation, changement d’adresse, notifications de compte.", "Plan gratuit : 6 000 courriels/mois, 200/jour."],
                ["Stockage compatible S3", "Copie hors-site des sauvegardes (backup:offsite).", "Optionnel ; seau non ouvert à ce jour."],
                ["GitHub", "Dépôt, intégration continue, Dependabot.", "Gratuit pour le projet."],
                ["Alwaysdata", "Site, base, courriels, sauvegardes.", "Abonnement mensuel fixe."],
            ],
            [124, 245, 130],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Aucun autre service n’est appelé en production. Les images d’articles hébergées par "
            "Wikimedia sont autorisées par la politique de sécurité de contenu, mais aucun script "
            "tiers n’est chargé.",
            "small",
        ),
    ]

    story += [
        h1("9. Intégration et livraison continues"),
        p(
            "Deux tâches GitHub Actions s’exécutent à chaque envoi. Aucune ne déploie "
            "automatiquement : la mise en ligne reste une décision, avec les commandes ci-dessus.",
        ),
        table(
            ["Tâche backend", "Tâche Flutter"],
            [
                ["PHP 8.3 et extensions (mbstring, pdo_mysql, sqlite, gd, intl).", "Flutter 3.47.7, cache des paquets activé."],
                ["composer test", "flutter pub get"],
                ["composer format:check (Pint)", "dart format --set-exit-if-changed lib test"],
                ["composer analyse (Larastan)", "flutter analyze"],
                ["composer audit --locked", "flutter test"],
                ["—", "flutter build web --release"],
            ],
            [250, 249],
            style="cell_small",
        ),
        h1("10. Tests et qualité"),
        table(
            ["Niveau", "Outil", "Volume", "Ce qui est couvert"],
            [
                ["Backend", "Pest 4", "Plus de 300 tests, plus de 6 400 assertions", "Workflow, permissions, validation, routes HTTP, courriels, comptes."],
                ["Interface", "flutter_test", "Près de 100 tests", "Widgets, parcours de connexion, éditeur, historique, recherche."],
                ["Style PHP", "Pint", "228 fichiers", "Aucun écart de formatage."],
                ["Statique PHP", "Larastan", "Tout app/", "Aucune erreur."],
                ["Style Dart", "dart format", "lib et test", "Aucun écart."],
                ["Statique Dart", "flutter analyze", "Tout le projet", "Aucun problème."],
            ],
            [78, 84, 132, 205],
            style="cell_small",
        ),
        spacer(6),
        p(
            "La priorité de test est explicite : permissions, workflow et validation d’entrée. Un "
            "test d’une méthode privée sans route ni écran ne compte pas comme preuve.",
            "small",
        ),
    ]

    story += [
        h1("11. Performance"),
        table(
            ["Mesure", "Valeur constatée", "Levier"],
            [
                ["Code principal compressé", "712 421 octets (Brotli)", "Tree-shaking, --no-web-resources-cdn, précompression."],
                ["Site complet compressé", "10 531 592 octets", "Fichiers .br servis directement par Apache."],
                ["Réduction après précompression", "69,5 %", "Un fichier .br par fichier texte ou JavaScript."],
                ["Police", "Embarquée, aucun appel externe", "Aucune latence vers un CDN de polices."],
                ["Images", "WebP pour la marque, Wikimedia pour les couvertures", "Dimensions déclarées, texte alternatif."],
                ["Cache API", "Statistiques : 6 heures", "Évite de recalculer des séries stables."],
            ],
            [124, 156, 219],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Le budget de poids est un critère de recette : une livraison qui ajoute plus de 500 Ko "
            "compressés doit être justifiée. La mesure se fait sur les fichiers réellement servis, "
            "pas sur le dossier de build.",
            "small",
        ),
    ]

    story += [
        h1("12. Environnements et configuration"),
        table(
            ["Environnement", "Usage", "Base", "Particularités"],
            [
                ["Développement", "Poste de travail, http://127.0.0.1:8082 et :8000", "ivoirepedia_dev (distante)", "MAIL_MAILER=log possible, CORS local explicite."],
                ["Production", "https://ivoirepedia.alwaysdata.net", "ivoirepedia_prod", "APP_DEBUG=false, caches actifs, HTTPS forcé."],
                ["Test", "Intégration continue", "SQLite en mémoire", "Aucun accès réseau à la base."],
            ],
            [82, 186, 120, 111],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Les variables sensibles (DB_*, MAIL_*, APP_KEY, BACKUP_OFFSITE_*) ne sont jamais "
            "versionnées. Le fichier .env.example décrit les clés attendues, sans valeur.",
            "small",
        ),
        h1("13. Versions de référence"),
        table(
            ["Composant", "Version", "Où"],
            [
                ["Laravel", "13.44.1", "backend/composer.lock"],
                ["PHP", "8.3.33 sur le poste, 8.4.27 sur le serveur", "php -v"],
                ["Flutter", "3.47.7 (canal stable)", "flutter --version, CI"],
                ["Dart SDK", "3.13.5", "app/pubspec.yaml"],
                ["Pest", "4.x", "backend/composer.json"],
                ["PHPUnit", "12.5", "backend/composer.json"],
                ["Larastan", "3.x", "backend/composer.json"],
                ["MariaDB", "Servi par Alwaysdata (10.11 à 11.8 selon le compte)", "Panneau Alwaysdata"],
            ],
            [104, 220, 175],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Les numéros de version ne se recopient pas d’un document à l’autre : ils se lisent "
            "dans les fichiers de verrouillage. Ce tableau est daté du 9 décembre 2026.",
            "small",
        ),
    ]

    story += [
        h1("14. Décisions d’architecture"),
        table(
            ["Réf.", "Décision", "Raison principale"],
            [
                ["ADR-001", "Un dépôt, deux applications : Flutter et Laravel.", "Une seule base de code pour le web puis Android."],
                ["ADR-002", "MariaDB hébergée, développement et production.", "Même moteur partout, relations et transactions."],
                ["ADR-003", "Pas de MongoDB, Elasticsearch ni Meilisearch au MVP.", "Une seule base à sauvegarder et à apprendre."],
                ["ADR-004", "Authentification par jeton révocable (Sanctum non installé).", "Un mécanisme simple, auditable, commun au web et au mobile."],
                ["ADR-005", "Versionnage par jalons, pas à chaque sauvegarde.", "Un historique lisible, sans milliers de versions."],
                ["ADR-006", "Code en anglais, interface et documentation en français.", "Lisibilité du code et confort des lecteurs."],
                ["ADR-007", "API REST versionnée et couche Service.", "Règles métier testables, panneau et API cohérents."],
                ["ADR-008", "Hébergement mutualisé Alwaysdata dès le développement.", "Pas d’écart entre le poste et la production."],
                ["ADR-009", "Courriels par SMTP Mailjet.", "Pas de SDK à maintenir, quota gratuit suffisant."],
            ],
            [52, 246, 201],
            style="cell_small",
        ),
        h1("15. Alternatives écartées"),
        table(
            ["Option", "Pourquoi elle a été écartée"],
            [
                ["NestJS, MongoDB, Elasticsearch, Kubernetes (vision 2025)", "Quatre briques à exploiter pour une personne ; aucun besoin mesuré au MVP."],
                ["Filament pour le panneau", "Dépendance supplémentaire ; le panneau Blade maison couvre le besoin."],
                ["VPS Nginx et PHP-FPM", "Coût et charge d’exploitation supérieurs au mutualisé pour le trafic actuel."],
                ["Sanctum", "Non installé ; le jeton maison couvre web et mobile avec moins de pièces."],
                ["Cloudinary pour les médias", "Service payant à l’usage ; le disque local suffit tant qu’il n’y a pas de téléversement."],
                ["Redis", "Aucun besoin hors limitation de débit, fournie par Laravel."],
                ["Application mobile native séparée", "Deux bases de code à maintenir ; Flutter couvre les deux cibles."],
            ],
            [200, 299],
            style="cell_small",
        ),
    ]

    story += [
        h1("16. Coûts d’exploitation"),
        table(
            ["Poste", "Nature", "Commentaire"],
            [
                ["Hébergement", "Abonnement mensuel fixe", "Site, base, courriels, sauvegardes, HTTPS et SSH inclus."],
                ["Nom de domaine", "Annuel", "Adresse publique du projet."],
                ["Courriels", "Plan gratuit Mailjet", "6 000 courriels/mois ; suffisant pour les comptes et notifications."],
                ["Stockage hors-site", "Optionnel, à l’usage", "Sauvegardes ; seau non ouvert à ce jour."],
                ["Outils de développement", "Gratuits", "Git, Flutter, PHP, Composer, GitHub Actions."],
            ],
            [120, 130, 249],
            style="cell_small",
        ),
        spacer(6),
        callout(
            "Principe de coût",
            "Aucun service n’est facturé à la requête. Le coût reste fixe et prévisible, ce qui "
            "protège le projet d’un pic de trafic ou d’une facture surprise.",
        ),
    ]

    story += [
        h1("17. Évolution de la pile"),
        table(
            ["Horizon", "Ajout", "Condition de déclenchement"],
            [
                ["V1", "Recherche plein texte MySQL", "Volume ou qualité de recherche insuffisants avec LIKE."],
                ["V1", "Médias téléversés et redimensionnés", "Besoin réel de dépôt d’images par les auteurs."],
                ["V1", "2FA pour les éditeurs", "Ouverture de la publication à des tiers."],
                ["V1", "Copie hors-site active", "Ouverture d’un seau compatible S3."],
                ["V2", "Stockage objet et CDN", "Trafic et poids des médias devenus significatifs."],
                ["V2", "Application Android publiée", "Validation du web et des parcours de lecture."],
                ["Étudié", "Moteur de recherche externe", "Plusieurs milliers d’articles ou tolérance aux fautes exigée."],
            ],
            [62, 200, 237],
            style="cell_small",
        ),
        h1("18. Risques techniques"),
        table(
            ["Risque", "Effet", "Parade"],
            [
                ["Limite de mémoire PHP sur le mutualisé", "Échec d’un import ou d’un téléversement", "Imports par lots, mesure avant ouverture des médias."],
                ["Version de PHP imposée par l’hébergeur", "Écart avec le poste", "Compatibilité 8.3+, contrôle avant montée."],
                ["Perte du compte ou de la base", "Arrêt du service", "Sauvegardes quotidiennes, copie hors-site, procédure de restauration."],
                ["Dépendance abandonnée", "Faille ou blocage de montée", "Dependabot, audit, bibliothèques officielles d’abord."],
                ["Poids du build web", "Chargement lent", "Budget de poids, précompression, mesure à chaque livraison."],
            ],
            [150, 140, 209],
            style="cell_small",
        ),
        h1("19. Glossaire"),
        table(
            ["Terme", "Définition"],
            [
                ["Brotli", "Algorithme de compression des fichiers texte, plus efficace que gzip."],
                ["CDN", "Réseau de serveurs qui rapproche les fichiers des lecteurs."],
                ["CSP", "Politique de sécurité de contenu : liste ce que le navigateur a le droit de charger."],
                ["Delta", "Format JSON d’un texte structuré."],
                ["Jeton porteur", "Chaîne secrète qui identifie une personne connectée."],
                ["Migration", "Fichier versionné qui fait évoluer le schéma de la base."],
                ["Monolithe modulaire", "Une seule application déployée, découpée en modules internes."],
                ["Pré-rendu", "Page HTML complète générée côté serveur pour les moteurs de recherche."],
                ["SMTP", "Protocole d’envoi de courriels."],
                ["YAGNI", "Ne pas construire une fonction avant d’en avoir besoin."],
            ],
            [130, 369],
            style="cell_small",
        ),
    ]

    render(doc, cfg, story, target)
    return target


# ==========================================================================
# 3. CHARTE GRAPHIQUE
# ==========================================================================


def build_charte() -> Path:
    cfg = {
        "ref": "IP-CHG-01",
        "short": "Charte graphique",
        "kicker": "IDENTITÉ VISUELLE",
        "title": "Charte graphique",
        "subtitle": "Marque, couleurs, typographie et composants de l’interface IVOIREPEDIA",
        "date": "9 décembre 2026",
        "meta": [
            ("Version", "1.0"),
            ("Statut", "En vigueur"),
            ("Périmètre", "Web, Android, documents"),
        ],
        "tagline": TAGLINE,
        "lockup": True,
    }
    target = DOCS / "CHARTE_GRAPHIQUE_IVOIREPEDIA_v1.pdf"
    doc = Document(str(target), cfg)

    emblem = png("marque.webp")
    lockup = png("logo.webp")
    wordmark = png("logo-mot.webp")

    def logo_grid(mark: str, word: str, full: str, block) -> Table:
        labels = [
            Paragraph('<b>Emblème</b><br/>marque.webp', st("cell_small")),
            Paragraph('<b>Mot-symbole</b><br/>logo-mot.webp', st("cell_small")),
            Paragraph('<b>Signature</b><br/>logo.webp', st("cell_small")),
        ]
        grid = Table(
            [[*labels], [block(mark, 62, ""), block(word, 26, ""), block(full, 40, "")]],
            colWidths=[CONTENT_W / 3] * 3,
        )
        grid.setStyle(
            TableStyle(
                [
                    ("BACKGROUND", (0, 1), (-1, 1), SAND),
                    ("BOX", (0, 0), (-1, -1), 0.5, LINE_SOFT),
                    ("INNERGRID", (0, 0), (-1, -1), 0.5, LINE_SOFT),
                    ("VALIGN", (0, 1), (-1, 1), "MIDDLE"),
                    ("LEFTPADDING", (0, 0), (-1, -1), 8),
                    ("RIGHTPADDING", (0, 0), (-1, -1), 8),
                    ("TOPPADDING", (0, 0), (-1, -1), 6),
                    ("BOTTOMPADDING", (0, 0), (-1, -1), 6),
                ]
            )
        )
        return grid

    def logo_block(path: str, height: float, _caption: str) -> Table:
        w, h = sized(path, height=height)
        max_w = CONTENT_W / 3 - 36
        if w > max_w:
            w, h = sized(path, width=max_w)
        box = Table(
            [[Image(path, width=w, height=h)]],
            colWidths=[CONTENT_W / 3 - 12],
            rowHeights=[86],
        )
        box.setStyle(
            TableStyle(
                [
                    ("BACKGROUND", (0, 0), (-1, -1), SAND),
                    ("BOX", (0, 0), (-1, -1), 0.5, LINE_SOFT),
                    ("ALIGN", (0, 0), (-1, -1), "CENTER"),
                    ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
                ]
            )
        )
        return box

    story = cover_story()
    story += [
        h1("Fiche du document"),
        p(
            "Cette charte fixe l’identité visuelle d’IVOIREPEDIA : ce que la marque évoque, comment "
            "elle s’écrit, quelles couleurs et quelle typographie l’incarnent, et comment composer "
            "les écrans. Elle s’adresse à toute personne qui produit une page, une image, un "
            "document ou une annonce pour le projet.",
            "lead",
        ),
        spacer(4),
        kv(
            [
                ("Objet", "Marque, couleurs, typographie, motifs, composants et règles d’usage."),
                ("Périmètre", "Site web, application Android, documents PDF, courriels, icônes."),
                ("Source de vérité", "app/lib/src/theme.dart et app/lib/src/ui/ pour l’exécution ; ce document pour les règles."),
                ("Documents liés", "IP-CDC-02 Cahier des charges · IP-STK-02 Stack technique."),
                ("Version", "1.0, 9 décembre 2026."),
            ]
        ),
        spacer(8),
        callout(
            "Une seule promesse",
            "Le site doit donner l’impression d’un livre sérieux posé sur une table claire : du "
            "papier ivoire, une encre franche, un filet tissé aux couleurs du drapeau, et rien qui "
            "détourne l’attention du texte.",
        ),
        PageBreak(),
    ]

    story += [h1("Sommaire"), toc(), PageBreak()]

    # 1. Marque
    story += [
        h1("1. La marque"),
        h2("1.1 Nom et devise"),
        p(
            "Le nom s’écrit <b>IVOIREPEDIA</b> en capitales dans le logo, les titres et les "
            "mentions de source. Dans une phrase courante, il s’écrit <b>Ivoirepedia</b>, avec une "
            "majuscule initiale seulement. On ne l’abrège pas, on ne l’accole pas à un autre mot, "
            "et on ne traduit pas la devise.",
        ),
        table(
            ["Élément", "Forme officielle", "À éviter"],
            [
                ["Nom, usage institutionnel", "IVOIREPEDIA", "IvoirePedia, IvoirPedia, IP"],
                ["Nom, dans une phrase", "Ivoirepedia", "IVOIREPEDIA au milieu d’une phrase"],
                ["Devise", "Ivoirepedia, l’encyclopédie libre de la Côte d’Ivoire", "Autre formulation, traduction"],
                ["Accroche courte", "L’encyclopédie libre de la Côte d’Ivoire", "Le Wikipédia ivoirien"],
            ],
            [140, 236, 123],
        ),
        h2("1.2 Ce que la marque évoque"),
        table(
            ["Idée", "Traduction visuelle"],
            [
                ["L’ivoire et le papier", "Fonds ivoire et sable, encre vert-noir, filets fins."],
                ["Le drapeau, sans littéralité", "Orange et vert employés comme accents, jamais en aplats dominants."],
                ["L’éléphant et le livre", "L’emblème : un « I » de bois vert, un éléphant, un livre ouvert."],
                ["Le tissage", "Bandeau kente et filet orange, or, vert pour les accents et les séparateurs."],
                ["La rigueur", "Une seule police, des espacements réguliers, aucune ombre décorative."],
            ],
            [130, 369],
        ),
        h2("1.3 Personnalité"),
        p(
            "Sobre, chaleureuse, précise. La marque ne plaisante pas avec les faits, ne crie pas, "
            "et ne se met pas en scène. Elle accompagne la lecture : elle signale, elle sépare, "
            "elle oriente.",
        ),
    ]

    # 2. Logo
    story += [
        h1("2. Le logo"),
        p(
            "Trois fichiers composent l’identité. Ils sont détourés et se posent directement sur le "
            "papier du thème, sans rectangle blanc.",
        ),
        logo_grid(emblem, wordmark, lockup, logo_block),

        spacer(4),
        p(
            "L’emblème sert seul dans l’en-tête, les icônes et les petits formats. Le mot-symbole "
            "sert quand le nom doit être lu sans la devise. La signature complète — emblème, nom "
            "et devise — est réservée aux grands formats : couverture, pied de page, écran de "
            "chargement. En dessous de 120 px de haut, la devise devient illisible.",
            "small",
        ),
        h2("2.1 Zone de respiration"),
        logo_clearspace(emblem, height=78),
        p(
            "La marge minimale autour du logo vaut un quart de la hauteur de l’emblème (x). Aucun "
            "texte, filet ou bord d’écran n’entre dans cette zone.",
            "caption",
        ),
        h2("2.2 Tailles minimales"),
        table(
            ["Support", "Emblème", "Signature"],
            [
                ["Écran", "24 px de haut", "120 px de large"],
                ["Icône d’application", "512 px (source)", "—"],
                ["Document imprimé", "10 mm de haut", "35 mm de large"],
            ],
            [150, 170, 179],
        ),
        h2("2.3 Fonds autorisés"),
        table(
            ["Fond", "Usage", "Variante"],
            [
                ["Ivoire #FDFBF6", "Fond principal, en-tête, documents", "Logo en couleurs"],
                ["Sable #F3EDE0", "Encarts, couvertures", "Logo en couleurs"],
                ["Sépia clair", "Thème de lecture sépia", "Logo en couleurs"],
                ["Nuit #171D16", "Thème de lecture nuit", "Logo en couleurs, sans ombre"],
            ],
            [150, 240, 109],
        ),
        h2("2.4 Usages interdits"),
        logo_misuse(emblem),
        spacer(2),
        *bullets(
            [
                "Ne pas poser le logo sur un aplat orange, vert ou photographique.",
                "Ne pas l’étirer, le comprimer ni modifier ses proportions.",
                "Ne pas le réduire sous la taille minimale.",
                "Ne pas ajouter d’ombre, de contour, de dégradé ni de rotation.",
                "Ne pas recomposer la signature : l’emblème reste à gauche, la devise sous le nom.",
            ]
        ),
    ]

    # 3. Couleurs
    story += [
        h1("3. Couleurs"),
        p(
            "La palette est chaude et retenue. Le vert porte l’action principale, l’orange l’accent "
            "éditorial, l’or et la terre cuite les détails de tissage. Les neutres occupent "
            "l’essentiel de la surface : la couleur doit rester un signal, pas un décor.",
        ),
        h2("3.1 Couleurs de marque"),
        Swatches(
            [
                ("Vert", GREEN, "action, liens, titres"),
                ("Vert profond", GREEN_DEEP, "titres, survol"),
                ("Orange", ORANGE, "accent éditorial"),
                ("Orange profond", ORANGE_DEEP, "petites capitales"),
                ("Or", GOLD, "filets, tissage"),
                ("Terre cuite", TERRACOTTA, "rubriques, citations"),
            ],
            columns=3,
        ),
        h2("3.2 Neutres"),
        Swatches(
            [
                ("Encre", INK, "texte principal"),
                ("Texte discret", MUTED, "légendes, aides"),
                ("Texte effacé", FAINT, "mentions, pieds"),
                ("Ivoire", IVORY, "papier"),
                ("Sable", SAND, "encarts, en-têtes"),
                ("Filet", LINE, "bordures"),
            ],
            columns=3,
        ),
        h2("3.3 Contrastes mesurés"),
        p(
            "Les valeurs ci-dessous sont calculées selon la formule WCAG 2.2. Le seuil est de "
            "4,5 : 1 pour le texte courant et de 3 : 1 pour le grand texte et les éléments "
            "d’interface.",
            "small",
        ),
        table(
            ["Association", "Rapport", "Verdict"],
            [
                ["Encre sur ivoire", ratio(contrast(INK, IVORY)), "Texte courant conforme"],
                ["Encre sur sable", ratio(contrast(INK, SAND)), "Texte courant conforme"],
                ["Texte discret sur ivoire", ratio(contrast(MUTED, IVORY)), "Légendes conformes"],
                ["Vert sur ivoire", ratio(contrast(GREEN, IVORY)), "Liens conformes"],
                ["Blanc sur vert", ratio(contrast(HexColor("#FFFFFF"), GREEN)), "Boutons conformes"],
                ["Blanc sur orange", ratio(contrast(HexColor("#FFFFFF"), ORANGE)), "Réservé au grand texte"],
                ["Orange profond sur ivoire", ratio(contrast(ORANGE_DEEP, IVORY)), "Petites capitales conformes"],
                ["Terre cuite sur ivoire", ratio(contrast(TERRACOTTA, IVORY)), "Rubriques conformes"],
            ],
            [200, 84, 215],
        ),
        spacer(6),
        callout(
            "Règle des trois couleurs",
            "Une page combine au maximum un neutre de fond, une encre et un accent. Deux accents "
            "ne se touchent pas : le vert et l’orange sont séparés par du papier ou par l’or du "
            "filet tissé.",
        ),
    ]

    # Thèmes
    story += [
        h2("3.4 Thèmes de lecture"),
        p(
            "Trois thèmes changent les fonds, l’encre et les filets. Les accents de marque restent "
            "identiques : la nuit ne dépaysera pas le lecteur.",
        ),
        table(
            ["Rôle", "Papier", "Sépia", "Nuit"],
            [
                ["Fond de page", "#F7F4ED", "#F1E7D6", "#10150F"],
                ["Papier", "#FFFFFF", "#F8F1E3", "#171D16"],
                ["Encre", "#16211B", "#2C2418", "#EDE9DC"],
                ["Texte discret", "#5B6459", "#6A5B45", "#B3BCAD"],
                ["Filet", "#D9D3C5", "#DCCFB8", "#2E362C"],
                ["Accent", "#FFF3E0", "#F6E7C9", "#2A3324"],
            ],
            [130, 123, 123, 123],
        ),
        spacer(6),
        p(
            "Le vert, l’orange, l’or et la terre cuite ne changent pas d’un thème à l’autre. Un "
            "accent posé sur un fond nuit garde son code, sans éclaircissement automatique.",
            "small",
        ),
    ]

    # 4. Typographie
    story += [
        h1("4. Typographie"),
        p(
            "Une seule famille : <b>Inter</b>, embarquée dans l’application en trois graisses "
            "(400, 600, 700). Aucun appel à un service de polices externe : le rendu est identique "
            "partout, et le site ne dépend d’aucun tiers pour afficher son texte.",
        ),
        TypeSpecimen(),
        spacer(6),
        h2("4.1 Échelle"),
        table(
            ["Usage", "Graisse", "Taille / interligne", "Remarque"],
            [
                ["Titre de page", "700", "32 / 1,15", "Un seul par écran."],
                ["Titre de section", "700", "26 / 1,25", "Sections d’accueil."],
                ["Sous-titre", "700", "21 / 1,25", "Blocs et encadrés."],
                ["Titre de carte", "600", "18 / 1,25", "Listes éditoriales."],
                ["Titre de bloc", "600", "16 / 1,3", "Formulaires, panneaux."],
                ["Corps de lecture", "400", "15,5 / 1,7", "Article, page de confiance."],
                ["Corps courant", "400", "14 / 1,65", "Interface, tableaux."],
                ["Libellé", "600", "13,5", "Boutons, onglets."],
                ["Petites capitales", "700", "11 / 1,2", "Rubrique, domaine, type."],
            ],
            [122, 68, 148, 161],
        ),
        h2("4.2 Règles de composition"),
        *bullets(
            [
                "La longueur de ligne vise 60 à 75 caractères ; au-delà, la colonne se resserre.",
                "Pas d’italique pour le corps : la graisse et la couleur suffisent à hiérarchiser.",
                "Les titres s’écrivent en phrase, sans point final ; les petites capitales sont réservées aux rubriques.",
                "Les chiffres restent en chiffres arabes ; les dates s’écrivent « 9 décembre 2026 ».",
                "Les espaces insécables s’appliquent avant « : », « ; », « ! », « ? » et à l’intérieur des guillemets français.",
            ]
        ),
    ]

    # 5. Grille
    story += [
        h1("5. Grille et espacement"),
        p(
            "L’interface repose sur une grille de douze colonnes et une unité d’espacement de "
            "4 pixels. Les marges sont de 24 px sur mobile et de 48 px sur bureau.",
        ),
        GridDemo(),
        spacer(6),
        table(
            ["Espace", "Valeur", "Usage"],
            [
                ["xs", "4 px", "Séparation d’un libellé et de sa valeur"],
                ["s", "8 px", "Icône et texte, puces"],
                ["m", "16 px", "Blocs d’un même groupe"],
                ["l", "24 px", "Sections d’une page"],
                ["xl", "40 px", "Séparation de grands blocs"],
                ["xxl", "64 px", "Haut et bas d’une page éditoriale"],
            ],
            [80, 80, 339],
        ),
        h2("5.1 Rayons et bordures"),
        table(
            ["Élément", "Rayon", "Bordure"],
            [
                ["Carte", "14 px", "1 px #EAE5D9, aucune ombre"],
                ["Bouton principal", "24 px (pilule)", "aucune"],
                ["Bouton secondaire", "20 px", "1 px #D9D3C5"],
                ["Champ de saisie", "24 px", "1 px #D9D3C5, 1,6 px vert au focus"],
                ["Étiquette", "14 px", "1 px #EAE5D9"],
            ],
            [150, 140, 209],
        ),
    ]

    # 6. Motifs
    story += [
        h1("6. Motifs et iconographie"),
        h2("6.1 Bandeau tissé"),
        p(
            "Le bandeau kente est peint en code, sans image. Ses blocs suivent un rythme "
            "irrégulier qui imite un pagne : 14 px orange, 4 px encre, 22 px vert, 5 px or, "
            "10 px orange, 18 px or, 5 px encre, 14 px vert, 6 px ivoire. Il ne dépasse pas 10 px "
            "de haut et ne porte jamais de texte.",
        ),
        h2("6.2 Filet d’accent"),
        p(
            "Le filet orange, or, vert sépare deux blocs ou souligne un titre. Il mesure 3 px de "
            "haut et 140 px de long au maximum. C’est le seul dégradé autorisé avec le tissage.",
        ),
        h2("6.3 Séparateur à losanges"),
        p(
            "Trois losanges terre cuite, reliés par un filet fin, marquent les pieds de page et les "
            "changements de section. Il ne sert pas de décoration dans une carte.",
        ),
        h2("6.4 Icônes"),
        *bullets(
            [
                "Jeu Material en trait fin (outlined), 20 à 22 px, couleur du texte environnant.",
                "Une icône accompagne toujours un libellé lisible : jamais seule pour une action importante.",
                "Pas d’icône décorative dans un titre de section ; le filet et la rubrique suffisent.",
                "Un pictogramme de domaine peut remplacer une image absente, jamais un portrait.",
            ]
        ),
        h2("6.5 Photographies et illustrations"),
        table(
            ["Règle", "Exigence"],
            [
                ["Licence", "Réutilisation autorisée ; la licence est affichée sous l’image."],
                ["Crédit", "Auteur et page d’origine nommés, avec un lien vers la source."],
                ["Texte alternatif", "Obligatoire, descriptif, jamais « image » ou « photo »."],
                ["Cadrage", "Sujet lisible sur un écran de 390 px ; pas de texte incrusté."],
                ["Image absente", "Aucun portrait générique ni carte décorative : un pictogramme de domaine."],
            ],
            [130, 369],
        ),
    ]

    # 7. Composants
    story += [
        h1("7. Composants"),
        p(
            "Les composants sont décrits par leur apparence et leur état. Les valeurs exactes "
            "vivent dans app/lib/src/theme.dart.",
        ),
        h2("7.1 Boutons"),
        table(
            ["Type", "Apparence", "Usage"],
            [
                ["Principal", "Fond vert, texte blanc, pilule 24 px, 14 px de marge verticale.", "Action unique d’un écran : publier, se connecter, enregistrer."],
                ["Secondaire", "Fond papier, bordure 1 px, texte vert, rayon 20 px.", "Action de complément : annuler, revenir, filtrer."],
                ["Texte", "Sans fond ni bordure, texte vert.", "Lien d’action discret dans une phrase ou une carte."],
                ["Désactivé", "Opacité réduite, curseur par défaut.", "Action indisponible, avec une explication à proximité."],
            ],
            [90, 240, 169],
        ),
        h2("7.2 Champs et étiquettes"),
        table(
            ["Élément", "Apparence"],
            [
                ["Champ", "Fond #F5F1E8, rayon 24 px, texte de 14 px, placeholder effacé."],
                ["Focus", "Bordure verte de 1,6 px, sans ombre."],
                ["Erreur", "Message en terre cuite sous le champ, bordure de la même couleur."],
                ["Étiquette de domaine", "Fond subtil, texte vert, rayon 14 px, 13 px."],
                ["Étiquette de statut", "Même forme, couleur du statut : vert livré, orange partiel, gris prévu."],
            ],
            [150, 349],
        ),
        h2("7.3 Cartes et listes"),
        *bullets(
            [
                "Une carte a un fond papier, un filet de 1 px et aucun relief ; elle ne flotte pas.",
                "Une liste éditoriale montre la rubrique, le titre, le résumé sur deux lignes, puis la date.",
                "Une ligne d’historique montre le libellé, la précision éventuelle, l’auteur et la date.",
                "Un état vide dit ce qui manque et propose une action, jamais un simple « aucun résultat ».",
            ]
        ),
        h2("7.4 Encadrés"),
        p(
            "L’encadré d’information a un fond crème (#FFF3E0) et un filet orange de 2,6 px à "
            "gauche. L’encadré d’alerte reprend la forme avec la terre cuite. Aucun encadré ne "
            "dépasse un tiers d’écran sans être replié.",
        ),
    ]

    # 8. Mise en page éditoriale
    story += [
        h1("8. Mise en page éditoriale"),
        p(
            "Un article se lit dans un ordre constant. Ce plan vaut pour le web comme pour le PDF "
            "exporté.",
        ),
        table(
            ["Ordre", "Élément", "Règle"],
            [
                ["1", "Rubrique et type", "Petites capitales terre cuite, au-dessus du titre."],
                ["2", "Titre", "32 px, deux lignes au maximum sur mobile."],
                ["3", "Chapô", "Résumé de 500 caractères au plus, 18 px, encre."],
                ["4", "Métadonnées", "Date de publication, temps de lecture, actions de partage."],
                ["5", "Image de couverture", "Crédit, licence et texte alternatif sous l’image."],
                ["6", "Sommaire", "Masquable, présent dès trois sections."],
                ["7", "Corps", "15,5 px, interligne 1,7, notes numérotées."],
                ["8", "Presse datée", "Frise des jalons, quand l’article en porte."],
                ["9", "Sources", "Liste numérotée, avec institution et date de consultation."],
                ["10", "Actions", "Signaler une erreur, exporter, partager."],
            ],
            [42, 148, 309],
        ),
        spacer(6),
        p(
            "L’accueil, lui, se compose de bandeaux : une manchette, les domaines, une sélection "
            "éditoriale, l’histoire du jour et les données du pays. Chaque bandeau porte une "
            "rubrique en petites capitales et un filet tissé.",
            "small",
        ),
    ]

    # 9. Ton
    story += [
        h1("9. Ton et écriture"),
        p(
            "Le ton est celui d’un livre de référence : direct, précis, sans emphase. On écrit "
            "« vous » pour s’adresser au lecteur, sauf dans les légendes et les notes.",
        ),
        table(
            ["Règle", "Exemple"],
            [
                ["Phrase courte, verbe actif.", "« Le recensement de 2021 donne 1 234 habitants. »"],
                ["Un fait, une source.", "« Selon le RGPH 2021 (INS), la région compte… »"],
                ["Pas de superlatif.", "« Une des plus anciennes villes du pays » se remplace par une date."],
                ["Pas de jargon sans explication.", "« Jeton » est expliqué à la première occurrence."],
                ["Noms propres respectés.", "« Gbagbo », « Yamoussoukro », « Baoulé » avec leurs accents."],
                ["Date complète.", "« 9 décembre 2026 », jamais « 09/12/26 » dans un article."],
                ["Devise", "« Ivoirepedia, l’encyclopédie libre de la Côte d’Ivoire »."],
                ["Erreur assumée", "« Une donnée manquante reste manquante » ; pas d’estimation présentée comme un fait."],
            ],
            [150, 349],
        ),
    ]

    # 10. Accessibilité
    story += [
        h1("10. Accessibilité"),
        table(
            ["Exigence", "Mise en œuvre"],
            [
                ["Contraste", "4,5 : 1 minimum pour le texte courant, 3 : 1 pour le grand texte."],
                ["Taille du texte", "Réglage de 86 % à 149 %, sans perte de contenu ni chevauchement."],
                ["Clavier", "Tout parcours se fait au clavier ; le focus est visible."],
                ["Lecteur d’écran", "Titres hiérarchisés, libellés explicites, images décrites."],
                ["Animations", "Respect du réglage système « réduire les animations » ; bandeau figé."],
                ["Mouvement", "Aucun clignotement, aucun défilement automatique de texte."],
                ["Couleur seule", "Un statut ne se distingue jamais par la couleur seule : un libellé l’accompagne."],
                ["Lecture seule", "Mode qui masque menu et pied de page pour ne garder que le texte."],
            ],
            [130, 369],
        ),
        spacer(6),
        p(
            "La conformité visée est WCAG 2.2 niveau AA sur les parcours clés : accueil, "
            "recherche, article, connexion, écriture d’un brouillon.",
            "small",
        ),
    ]

    # 11. Déclinaisons
    story += [
        h1("11. Déclinaisons"),
        table(
            ["Support", "Règle"],
            [
                ["Icône d’onglet", "Emblème centré sur papier ivoire opaque, marges de 10 % ; 32, 64, 180, 192 et 512 px."],
                ["Icône maskable", "Emblème à 62 % du carré, fond plein, zone sûre circulaire de 80 %."],
                ["Carte de partage", "Fond ivoire, emblème, titre de l’article, nom du site, filet tissé."],
                ["Courriel", "Fond ivoire, en-tête avec la signature, texte de 15 px, un seul bouton vert."],
                ["Document PDF", "Couverture ivoire, bandeau tissé, titres vert profond, tableaux sable."],
                ["Réseaux sociaux", "Emblème seul, fond ivoire ou nuit ; jamais de texte ajouté sur l’emblème."],
                ["Impression", "Papier blanc accepté ; les aplats sable et ivoire restent lisibles en niveaux de gris."],
            ],
            [130, 369],
        ),
        h2("11.1 Fichiers de référence"),
        table(
            ["Fichier", "Format", "Usage"],
            [
                ["app/assets/images/marque.webp", "WebP, 880 px de haut", "Emblème, en-tête, icônes."],
                ["app/assets/images/logo-mot.webp", "WebP, 150 px de haut", "Mot-symbole seul."],
                ["app/assets/images/logo.webp", "WebP, 1 200 px de large", "Signature complète."],
                ["app/web/icons/Icon-512.png", "PNG 512 × 512", "Icône d’application et de bureau."],
                ["app/web/favicon.ico", "ICO multi-tailles", "Onglet du navigateur."],
            ],
            [224, 130, 145],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Les visuels se régénèrent avec <b>python tools/build_brand_assets.py</b>, à partir des "
            "originaux fournis par le propriétaire du site. Aucun fichier de marque ne se retouche "
            "à la main.",
            "small",
        ),
    ]

    # 12. Checklist
    story += [
        h1("12. Contrôle avant publication"),
        p("Avant de publier une page, une image ou un document, vérifier :"),
        table(
            ["Point", "Question"],
            [
                ["Nom", "Le nom est-il écrit dans sa forme officielle ?"],
                ["Logo", "Est-il détouré, à sa taille minimale, avec sa zone de respiration ?"],
                ["Couleurs", "La page tient-elle avec un fond, une encre et un accent ?"],
                ["Contraste", "Le texte courant atteint-il 4,5 : 1 ?"],
                ["Typographie", "Une seule famille, trois graisses, échelle respectée ?"],
                ["Espacement", "Les blocs suivent-ils l’unité de 4 px ?"],
                ["Image", "Licence, crédit, texte alternatif et dimensions sont-ils renseignés ?"],
                ["Ton", "Les phrases sont-elles courtes, sans superlatif, avec leurs sources ?"],
                ["Accessibilité", "Le parcours fonctionne-t-il au clavier et à 149 % de taille ?"],
                ["Mobile", "La page est-elle lisible à 390 px de large ?"],
            ],
            [96, 403],
        ),
        spacer(10),
        callout(
            "Fin du document",
            "Cette charte évolue avec le produit. Toute nouvelle couleur, tout nouveau composant "
            "s’ajoute ici et dans app/lib/src/theme.dart dans la même livraison, avec son contraste "
            "mesuré.",
        ),
    ]

    render(doc, cfg, story, target)
    return target


# --------------------------------------------------------------------------


def main() -> None:
    register_fonts()
    build_styles()
    DOCS.mkdir(parents=True, exist_ok=True)

    outputs = [build_cdc(), build_stack(), build_charte()]
    for path in outputs:
        print(f"{path.relative_to(ROOT)}  {path.stat().st_size:,} octets")

    try:
        import pymupdf

        for path in outputs:
            document = pymupdf.open(path)
            print(f"  {path.name}: {document.page_count} pages")
    except ImportError:
        pass


if __name__ == "__main__":
    main()
