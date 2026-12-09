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
from pdfdoc_cdc import build_cdc  # noqa: E402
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
