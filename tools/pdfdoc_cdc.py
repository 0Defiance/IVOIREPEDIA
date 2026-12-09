"""Cahier des charges IVOIREPEDIA — édition 2.1 (décembre 2026).

Le document décrit le produit livré, ses règles réelles et ses critères de
recette. Il est produit par `build_pdf_documents.py` ; les faits viennent du
dépôt (code, migrations, tests, journal de développement).
"""

from __future__ import annotations

from pathlib import Path

from pdfdoc_common import (
    CONTENT_W,
    ORANGE_DEEP,
    GREEN_DEEP,
    MUTED,
    SUBTLE,
    TERRACOTTA,
    Document,
    FONT_SEMI,
    PageBreak,
    Paragraph,
    code_block,
    cover_story,
    bullets,
    callout,
    figures,
    h1,
    h2,
    kicker,
    kv,
    numbered,
    p,
    render_document,
    spacer,
    state_table,
    table,
    toc,
)

ROOT = Path(__file__).resolve().parent.parent
DOCS = ROOT / "docs"
TAGLINE = "Ivoirepedia, l’encyclopédie libre de la Côte d’Ivoire"


def use_case(
    code: str,
    title: str,
    actor: str,
    goal: str,
    before: str,
    steps: list[str],
    after: str,
    variants: list[str] | None = None,
) -> list:
    story: list = [
        h2(f"{code} — {title}"),
        p(f"<b>Acteur</b> : {actor}. <b>But</b> : {goal}.", "small"),
        p(f"<b>Avant</b> : {before}", "small"),
        *numbered(steps),
        p(f"<b>Après</b> : {after}", "small"),
    ]
    if variants:
        story.append(p("<b>Variantes et erreurs</b> :", "small"))
        story += bullets(variants)
    return story


def build_cdc() -> Path:
    cfg = {
        "ref": "IP-CDC-02",
        "short": "Cahier des charges",
        "kicker": "DOSSIER DE RÉFÉRENCE",
        "title": "Cahier des charges",
        "subtitle": "Spécifications fonctionnelles et techniques de l’encyclopédie libre de la Côte d’Ivoire",
        "date": "9 décembre 2026",
        "meta": [
            ("Version", "2.1"),
            ("Statut", "En vigueur"),
            ("Diffusion", "Équipe et partenaires"),
        ],
        "tagline": TAGLINE,
    }
    target = DOCS / "CDC_IVOIREPEDIA_v2.pdf"
    doc = Document(str(target), cfg)

    story = cover_story()

    # ------------------------------------------------------------------
    # Fiche du document
    # ------------------------------------------------------------------
    story += [
        h1("Fiche du document"),
        p(
            "Ce document définit ce que la plateforme IVOIREPEDIA doit faire, pour qui, "
            "dans quelles limites et avec quelles preuves. Il fixe le périmètre du produit, "
            "les exigences fonctionnelles et non fonctionnelles, le modèle de données, le "
            "contrat d’API, le workflow éditorial et les critères de recette. Il sert de "
            "référence commune entre la maîtrise d’ouvrage, le développement et les partenaires.",
            "lead",
        ),
        spacer(4),
        kv(
            [
                ("Objet", "Spécifications fonctionnelles et techniques de l’encyclopédie."),
                ("Périmètre", "Site web, API, panneau éditorial ; application Android prévue."),
                ("Statut", "Version en vigueur. Remplace la version 2.0 du même jour."),
                ("Source de vérité", "IVOIREPEDIA_CONTEXT.md — en cas de contradiction, ce fichier fait foi."),
                ("Documents liés", "IP-STK-02 Stack technique · IP-CHG-01 Charte graphique · docs/SECURITE.md · docs/SUIVI_DEVELOPPEMENT.md"),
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
                ["2.0", "9 décembre 2026", "Réécriture complète : périmètre livré, exigences numérotées, critères de recette, preuves."],
                ["2.1", "9 décembre 2026", "Version détaillée : 63 exigences, 11 cas d’utilisation, catalogue d’écrans, dictionnaire de données, contrat d’API détaillé, règles de validation, référentiel d’erreurs, plan de recette et d’exploitation."],
            ],
            [44, 82, CONTENT_W - 126],
        ),
        spacer(8),
        callout(
            "Comment lire ce document",
            "Chaque exigence porte un identifiant (EF pour fonctionnel, ENF pour non fonctionnel), "
            "une priorité (Doit, Devrait, Peut), un état (Livré, Partiel, Prévu) et un critère "
            "d’acceptation vérifiable. Une exigence sans preuve n’est pas satisfaite : la section 19 "
            "indique où chaque preuve se trouve. Les chiffres sont datés ; ils décrivent l’état du "
            "dépôt au 2 décembre 2026 pour le contenu, et du 9 décembre 2026 pour le code.",
        ),
        PageBreak(),
    ]

    story += [h1("Sommaire"), toc(), PageBreak()]

    # ------------------------------------------------------------------
    # 1. Résumé
    # ------------------------------------------------------------------
    story += [
        h1("1. Résumé exécutif"),
        p(
            "IVOIREPEDIA est une encyclopédie numérique libre consacrée au savoir ivoirien : "
            "histoire, géographie, personnalités, institutions, langues, culture, économie et "
            "patrimoine. Le site est en ligne depuis novembre 2026 sur son propre compte "
            "d’hébergement. Il se lit sur un téléphone comme sur un ordinateur, sans application "
            "à installer, et il est écrit, relu et publié par une équipe éditoriale outillée.",
        ),
        p(
            "Le produit repose sur trois engagements : une information sourcée, une traçabilité "
            "complète des écritures et une lecture confortable sur des connexions modestes. Ces "
            "engagements ne sont pas des intentions : ils sont portés par le modèle de données, "
            "par le workflow éditorial et par des contrôles automatiques exécutés à chaque "
            "livraison.",
        ),
        spacer(4),
        figures(
            [
                ("492", "articles publiés au 2 décembre 2026"),
                ("656", "références bibliographiques"),
                ("28", "points d’entrée d’API"),
                ("301", "tests backend, 96 tests Flutter"),
            ]
        ),
        spacer(10),
        h2("1.1 Ce que couvre le MVP"),
        table(
            ["Besoin", "Réponse apportée", "Section"],
            [
                ["Lire un article fiable", "Article structuré, infobox, notes, sources datées, crédit et licence des images.", "9.1"],
                ["Trouver une information", "Recherche sur titres et résumés, suggestions, domaines, étiquettes, lieux.", "9.1 et 9.5"],
                ["Écrire et publier", "Brouillon dans l’application, relecture et publication dans le panneau, versions conservées.", "9.3 et 12"],
                ["Vérifier qui a fait quoi", "Journal éditorial et journal des comptes, avec auteur et date.", "12 et 9.2"],
                ["Consulter des données du pays", "Indicateurs, recensement RGPH 2021, climat, fiches de lieux, frise.", "9.5"],
                ["Exploiter sans équipe technique", "Hébergement mutualisé, sauvegardes quotidiennes, déploiement scripté.", "22"],
            ],
            [126, 300, 73],
        ),
        h2("1.2 Ce que le document ne couvre pas"),
        *bullets(
            [
                "La conception détaillée de l’application Android : la cible est prévue, le code est partagé, mais aucun travail Android n’est planifié dans ce périmètre.",
                "Les fonctions de la vision 2025 non retenues au MVP : SMS, USSD, carte interactive, place de marché, badges, multilingue.",
                "Le contenu éditorial lui-même : les articles sont des données, pas des spécifications.",
                "L’infrastructure de l’hébergeur : le document décrit ce que le projet configure et utilise, pas le fonctionnement interne d’Alwaysdata.",
            ]
        ),
        h2("1.3 Chiffres de référence"),
        table(
            ["Grandeur", "Valeur", "Date ou source"],
            [
                ["Articles publiés", "492 (403 biographies, 54 territoires, 30 sujets, 5 institutions)", "2 décembre 2026"],
                ["Références citées", "656", "Audit du 2 décembre 2026"],
                ["Districts, régions, villes, localités", "14, 31, 40, 80", "RGPH 2021, fichier figé dans le dépôt"],
                ["Villes couvertes par la climatologie", "6", "Normales 1991-2020, ERA5"],
                ["Récits « Histoire incroyable »", "11", "backend/database/data/history-stories.php"],
                ["Tables applicatives", "21 (+ 6 tables techniques)", "Migrations Laravel"],
                ["Points d’entrée d’API", "28", "backend/routes/api.php"],
                ["Poids du site compressé", "10,5 Mo (code principal : 712 421 octets)", "Build de production, décembre 2026"],
            ],
            [150, 240, 109],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 2. Contexte
    # ------------------------------------------------------------------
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
        h2("2.1 Constats et conséquences"),
        table(
            ["Constat", "Conséquence pour le lecteur", "Réponse du produit"],
            [
                ["Sources dispersées, non numérisées", "Impossible de vérifier un chiffre", "Références obligatoires, datées, bibliothèque publique"],
                ["Aucune traçabilité", "On ne sait pas qui a écrit quoi", "Versions et journal, auteur et date sur chaque action"],
                ["Sites lourds", "Lecture découragée sur mobile", "10,5 Mo compressés, police embarquée, trois thèmes"],
                ["Regard extérieur", "Noms et récits mal transcrits", "Charte éditoriale, sources ivoiriennes d’abord"],
                ["Données non structurées", "Comparaison impossible", "Infobox, fiches de lieux, séries annuelles"],
            ],
            [130, 190, 179],
            style="cell_small",
        ),
        h2("2.2 Publics concernés et usages"),
        p(
            "Le produit suppose un téléphone récent et une connexion mobile ordinaire, pas un "
            "ordinateur de bureau. Toute décision d’interface se vérifie d’abord à 390 px de "
            "large, puis à 1280 px. Les usages observés ou attendus sont la consultation "
            "ponctuelle (un lieu, une personne), la lecture longue (une biographie, un récit) et "
            "la vérification (un chiffre, une date) avant reprise dans un travail scolaire, un "
            "article ou une décision.",
        ),
        callout(
            "Le problème à résoudre",
            "Rendre le savoir ivoirien consultable, daté et citable, sur un téléphone ordinaire, "
            "par une équipe réduite qui ne peut pas consacrer son temps à l’infrastructure.",
        ),
    ]

    # ------------------------------------------------------------------
    # 3. Vision
    # ------------------------------------------------------------------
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
        h2("3.3 Principes directeurs et portée"),
        table(
            ["Principe", "Ce qu’il impose", "Ce qu’il interdit"],
            [
                ["Fiabilité avant volume", "Un article publié cite au moins une source ; la publication est refusée sinon.", "Publier un texte sans référence vérifiable."],
                ["Traçabilité totale", "Chaque transition écrit une version et une ligne de journal.", "Modifier un statut sans laisser d’auteur ni de date."],
                ["Simplicité technique", "Un dépôt, un backend, une base, aucun service à l’usage obligatoire.", "Ajouter un composant sans besoin mesuré (YAGNI)."],
                ["Ouverture", "Code MIT, textes CC BY-SA 4.0, API de lecture publique.", "Verrouiller les données ou les exports."],
                ["Évolutivité maîtrisée", "Prévoir la croissance, la construire quand elle arrive.", "Anticiper un pic de trafic par une architecture complexe."],
                ["Respect des personnes", "Nommer comme les habitants nomment ; exposer les désaccords de sources.", "Trancher au hasard, promouvoir, discriminer."],
            ],
            [108, 218, 173],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 4. Objectifs
    # ------------------------------------------------------------------
    story += [
        h1("4. Objectifs et indicateurs"),
        p(
            "Les cibles ci-dessous sont des objectifs de pilotage, revus chaque année. Elles ne "
            "conditionnent pas la recette du MVP : elles orientent les choix de contenu et "
            "d’exploitation. La dernière colonne dit comment la valeur est obtenue aujourd’hui.",
        ),
        table(
            ["Objectif", "Indicateur", "2027", "2029", "Mesure"],
            [
                ["Couverture", "Articles publiés", "800", "3 000", "Comptage en base"],
                ["Fiabilité", "Part des articles avec au moins une référence", "100 %", "100 %", "Requête de contrôle, tableau de bord"],
                ["Traçabilité", "Actions éditoriales journalisées", "100 %", "100 %", "Table append-only"],
                ["Audience", "Visiteurs uniques par mois", "20 000", "150 000", "Non instrumenté (à mettre en place)"],
                ["Participation", "Contributeurs actifs par mois", "20", "200", "Comptage des auteurs de brouillons"],
                ["Accessibilité", "Conformité WCAG 2.2 AA sur les parcours clés", "Complète", "Complète", "Audit externe à planifier"],
                ["Performance", "Affichage de l’accueil sur 3G", "Moins de 3 s", "Moins de 2 s", "Mesure manuelle, réseau bridé"],
                ["Disponibilité", "Taux mensuel de service", "99,5 %", "99,9 %", "Supervision à mettre en place"],
            ],
            [82, 178, 52, 58, 129],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Le tableau de bord du panneau mesure en continu trois défauts de qualité : articles "
            "publiés sans source, sans image ou sans texte alternatif, et l’âge des articles en "
            "attente de relecture.",
            "small",
        ),
    ]

    # ------------------------------------------------------------------
    # 5. Positionnement
    # ------------------------------------------------------------------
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
                ["Données structurées", "Infobox par type, fiches de lieux, séries annuelles, normales climatiques.", "Comparer, citer et réutiliser au lieu de lire seulement."],
                ["Traçabilité", "Versions par jalons, journal append-only, auteur et date sur chaque action.", "La confiance se prouve, elle ne se déclare pas."],
                ["Lecture confortable", "Trois thèmes, taille réglable, mode lecture seule, partage, export PDF.", "Lecture longue, écrans modestes, lumière variable."],
                ["Poids maîtrisé", "10,5 Mo compressés, police embarquée, aucun CDN tiers.", "Une connexion lente reste utilisable."],
                ["Ouverture", "Code MIT, textes CC BY-SA 4.0, API de lecture publique.", "Le savoir circule, y compris hors du site."],
            ],
            [100, 240, 159],
            style="cell_small",
        ),
        h2("5.1 Face aux autres sources"),
        table(
            ["Alternative", "Ce qui manque", "Ce qu’IVOIREPEDIA apporte"],
            [
                ["Wikipédia", "Peu de sources ivoiriennes, articles courts, pas de données structurées.", "Corpus ivoirien, infobox, presse datée, bibliothèque de sources."],
                ["Blogs et sites d’actualité", "Pas d’historique, pas de relecture, pas de licence claire.", "Workflow, versions, licence CC BY-SA 4.0."],
                ["Publications PDF", "Non cherchables, non liées, non datées à la page.", "Recherche, liens, références datées, export."],
                ["Réseaux sociaux", "Information non vérifiable et volatile.", "Sources affichées, corrections conservées."],
            ],
            [112, 200, 187],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Les fonctions de la vision 2025 qui ne sont pas dans le MVP — multilingue, SMS et "
            "USSD, carte interactive, place de marché, badges — restent étudiées, mais ne sont "
            "pas vendues comme acquises. La section 7.3 fixe leur horizon.",
            "small",
        ),
    ]

    # ------------------------------------------------------------------
    # 6. Publics et parcours
    # ------------------------------------------------------------------
    story += [
        h1("6. Publics et parcours"),
        h2("6.1 Personas"),
        table(
            ["Persona", "Contexte", "Besoin", "Critère de réussite"],
            [
                ["Awa, 19 ans, étudiante à Abidjan", "Téléphone Android, données limitées", "Citer un fait dans un exposé", "Trouve l’article, lit la source, exporte le PDF en moins de 3 minutes"],
                ["M. Koné, 42 ans, enseignant", "Ordinateur de salle des professeurs", "Préparer un cours avec des sources", "Ouvre une page stable, imprime ou partage le lien"],
                ["Fatou, 31 ans, diaspora", "Navigateur de bureau, soir", "Retrouver un lieu et un récit de famille", "Trouve la fiche de la ville et un récit daté"],
                ["Ibrahim, 27 ans, journaliste", "Téléphone et ordinateur", "Vérifier une date ou un chiffre", "Consulte la presse datée et la fiche de l’institution"],
                ["Mariam, 24 ans, contributrice", "Téléphone, écrit le soir", "Écrire sans connaître la technique", "Dépose un brouillon complet en relecture"],
                ["Sylvain, administrateur", "Ordinateur, panneau /admin", "Publier, modérer, corriger", "Relit, publie et suspend un compte sans accès serveur"],
            ],
            [96, 118, 132, 153],
            style="cell_small",
        ),
        h2("6.2 Trois parcours de référence"),
        p(
            "<b>Parcours de lecture.</b> Depuis l’accueil, le lecteur ouvre une manchette ou cherche "
            "un terme. Il arrive sur l’article, lit le sommaire, descend aux sources, ouvre une "
            "référence, puis revient. S’il perd le réseau, la page déjà chargée reste lisible.",
        ),
        p(
            "<b>Parcours de contribution.</b> Un lecteur inscrit demande le rôle de contributeur. "
            "Il ouvre « Écrire », saisit un titre, un résumé, une catégorie et un corps, "
            "enregistre, puis dépose. Le serveur vérifie la complétude, crée une version et "
            "prévient les éditeurs. L’auteur suit le statut dans ses brouillons.",
        ),
        p(
            "<b>Parcours de publication.</b> Un éditeur ouvre la file de relecture, prend l’article, "
            "lit, demande une révision ou approuve, puis publie. Chaque étape écrit une ligne de "
            "journal et une version au jalon. Une correction après publication crée une nouvelle "
            "version ; l’adresse ne change pas.",
        ),
        h2("6.3 Contraintes d’usage"),
        *bullets(
            [
                "Mobile d’abord : 390 px de large, puis 768 px, puis 1280 px et au-delà.",
                "Connexion ordinaire : le site doit rester utilisable quand l’image de couverture ne charge pas.",
                "Lecture longue : corps de 15,5 px, interligne 1,7, largeur de ligne limitée.",
                "Confidentialité : aucun traceur tiers, aucun cookie publicitaire, réglages stockés sur l’appareil.",
            ]
        ),
    ]

    # ------------------------------------------------------------------
    # 7. Périmètre
    # ------------------------------------------------------------------
    story += [
        h1("7. Périmètre"),
        h2("7.1 Livré et en service"),
        table(
            ["Domaine", "Fonctions livrées", "Où"],
            [
                ["Lecture publique", "Accueil, article, domaines, étiquettes, recherche et suggestions, article au hasard, lieux, statistiques, récits, chronologie, sources, pages de confiance.", "Routes publiques de l’application"],
                ["Comptes", "Inscription, vérification d’adresse, connexion par jeton, mot de passe oublié, changement d’adresse, secours administrateur, historique du compte, suspension.", "/connexion, /inscription, /mot-de-passe-oublie, /verifier-email, /changer-email, /mon-compte/historique"],
                ["Écriture", "Brouillon, sauvegarde avec verrou, dépôt en relecture.", "/ecrire, /api/v1/editor/drafts"],
                ["Édition", "Tableau de bord, articles, transitions, catégories, étiquettes, utilisateurs, messages, journal éditorial, journal des comptes.", "/admin"],
                ["Données du pays", "Indicateurs avec provenance, RGPH 2021, climat, lieux, récits, frise, presse datée.", "/statistiques, /lieux, /histoires, /chronologie, /sources"],
                ["Ouverture", "Pages d’articles pré-rendues, sitemap, API de lecture, export PDF.", "Routes web et /api/v1"],
            ],
            [88, 300, 111],
            style="cell_small",
        ),
        h2("7.2 Hors périmètre du MVP"),
        *bullets(
            [
                "Recherche plein texte indexée, tolérance aux fautes, recherche multilingue.",
                "Téléversement de médias : l’image de couverture est une adresse, pas un fichier déposé.",
                "Commentaires, discussions, notifications en temps réel.",
                "Application Android publiée : le code est partagé, la cible n’est pas ouverte.",
                "Double authentification, connexion par un fournisseur externe.",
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
                ["V2", "Publication Android, interface multilingue, hors-ligne partiel, tableau de bord de fréquentation respectueux de la vie privée.", "2028"],
                ["Étudié", "Canaux SMS et USSD, carte interactive, exports pour la recherche, API d’écriture publique.", "Sans engagement"],
            ],
            [58, 357, 84],
        ),
        h2("7.4 Non-objectifs"),
        p(
            "Le projet ne vend rien, n’affiche pas de publicité, n’ouvre pas de commentaires et ne "
            "collecte pas de données de navigation à des fins commerciales. Ces choix ne sont pas "
            "des manques du MVP : ils protègent la confiance et réduisent la surface technique.",
        ),
    ]

    # ------------------------------------------------------------------
    # 8. Rôles
    # ------------------------------------------------------------------
    story += [
        h1("8. Acteurs, rôles et cycle de vie du compte"),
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
        h2("8.1 Règles de rôle"),
        *bullets(
            [
                "Un contributeur ne publie jamais : le passage à PUBLISHED est réservé à EDITOR et ADMIN.",
                "On ne modifie pas un article publié en place : chaque correction crée une version et un numéro.",
                "La suspension écrit une date et révoque les jetons du compte ; le compte reste visible dans le panneau.",
                "Un administrateur ne peut ni se retirer son propre rôle ADMIN ni suspendre le dernier ADMIN.",
            ]
        ),
        h2("8.2 Cycle de vie d’un compte"),
        table(
            ["État", "Comment on y arrive", "Ce qui reste possible"],
            [
                ["Créé, adresse non vérifiée", "Inscription", "Lire, se connecter, demander un nouveau lien"],
                ["Actif, adresse vérifiée", "Clic sur le lien reçu", "Tout ce que permet le rôle"],
                ["Suspendu", "Décision d’un administrateur, avec motif", "Rien : connexion refusée, jetons révoqués"],
                ["Réactivé", "Décision d’un administrateur", "Connexion et droits du rôle courant"],
                ["Supprimé", "Prévu en V1 (libre-service) ou décision d’administration", "Rien ; les traces restent dans le journal"],
            ],
            [140, 190, 169],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 9. Exigences fonctionnelles
    # ------------------------------------------------------------------
    story += [h1("9. Exigences fonctionnelles")]
    story += [
        p(
            "63 exigences, groupées en sept domaines. La colonne « Preuve » renvoie au test, au "
            "fichier ou au contrôle qui démontre le comportement — pas à une intention. Les "
            "priorités suivent la méthode MoSCoW simplifiée : Doit, Devrait, Peut. Une exigence "
            "sans preuve mesurable n’entre pas dans la liste.",
        ),
        table(
            ["Domaine", "Exigences", "Dont « Doit »", "État au 9 décembre 2026"],
            [
                ["9.1 Lecture publique", "12", "6", "12 livrées"],
                ["9.2 Comptes de lecteurs", "11", "8", "10 livrées, 1 prévue"],
                ["9.3 Écriture et contribution", "7", "6", "6 livrées, 1 partielle"],
                ["9.4 Workflow et traçabilité", "8", "5", "6 livrées, 1 partielle, 1 prévue"],
                ["9.5 Données du pays et sources", "9", "5", "9 livrées"],
                ["9.6 Panneau d’administration", "10", "9", "9 livrées, 1 prévue"],
                ["9.7 Contact et référencement", "6", "4", "6 livrées"],
                ["<b>Total</b>", "<b>63</b>", "<b>43</b>", "<b>58 livrées, 2 partielles, 3 prévues</b>"],
            ],
            [168, 62, 74, 195],
        ),
        spacer(4),
    ]

    W = [62, 232, 38, 38, 129]
    HEAD = ["ID", "Exigence et règles", "Prio.", "État", "Preuve / critère d’acceptation"]

    story += [
        h2("9.1 Lecture publique"),
        state_table(
            HEAD,
            [
                ["EF-LEC-01", "L’accueil présente une manchette, les domaines, une sélection éditoriale, l’article au hasard et les entrées de service. Les sections vides sont masquées, jamais remplacées par un texte générique.", "Doit", "Livré", "HomePage, parcours de widgets, capture de production."],
                ["EF-LEC-02", "Un article affiche rubrique, titre, chapô, sommaire, corps structuré, infobox, notes numérotées, frise de presse, sources, crédit et licence de l’image.", "Doit", "Livré", "ArticlePage, ArticleResource, rendu du Delta."],
                ["EF-LEC-03", "La page d’un domaine liste ses articles publiés, du plus récent au plus ancien, avec pagination et état vide explicite.", "Doit", "Livré", "CategoryPage, CategoryController."],
                ["EF-LEC-04", "La page d’une étiquette liste les articles publiés qui la portent, avec le même comportement.", "Doit", "Livré", "TagPage, filtre tag de l’API."],
                ["EF-LEC-05", "La recherche porte sur le titre et le résumé, sans tenir compte de la casse, avec échappement des caractères % et _.", "Doit", "Livré", "Article::scopeMatching, SearchController."],
                ["EF-LEC-06", "Les suggestions de recherche répondent en moins de 300 ms et se limitent à dix propositions.", "Devrait", "Livré", "SuggestController, throttle 120/min."],
                ["EF-LEC-07", "Un article au hasard est tiré côté serveur parmi tous les articles publiés, pas seulement la première page.", "Devrait", "Livré", "/articles/random, tirage en base."],
                ["EF-LEC-08", "Le lecteur conserve favoris, historique et réglages sur son appareil, sans compte.", "Devrait", "Livré", "AppStorage, LibraryPage."],
                ["EF-LEC-09", "Un article peut être exporté en PDF, avec titre, sources et mention de licence.", "Peut", "Livré", "article_export.dart, paquet pdf."],
                ["EF-LEC-10", "Le confort de lecture offre trois thèmes (papier, sépia, nuit), une taille de 86 % à 149 % et un mode lecture seule.", "Devrait", "Livré", "DisplayPrefs, ToneColors, tests."],
                ["EF-LEC-11", "Un article peut être partagé par lien, sur les réseaux et par copie d’adresse.", "Devrait", "Livré", "ShareBar, url_launcher."],
                ["EF-LEC-12", "Les pages à propos, charte, contact, confidentialité et mentions légales sont accessibles depuis le pied de page de chaque écran.", "Doit", "Livré", "TrustPage, routes /a-propos à /mentions-legales."],
            ],
            W,
        ),
        h2("9.2 Comptes de lecteurs"),
        state_table(
            HEAD,
            [
                ["EF-CPT-01", "L’inscription exige un nom (2 à 100 caractères), une adresse unique et un mot de passe de 10 caractères minimum, confirmé. Le rôle créé est toujours READER ; aucun rôle n’est accepté depuis la requête.", "Doit", "Livré", "RegisterRequest, AuthTest."],
                ["EF-CPT-02", "Un lien de vérification est envoyé à l’inscription ; il est à usage unique, expirant et haché en base.", "Doit", "Livré", "verification_tokens.token_hash, EmailVerificationPage."],
                ["EF-CPT-03", "La connexion délivre un jeton de 64 caractères, stocké haché (SHA-256), valable 60 jours et révocable.", "Doit", "Livré", "ApiToken::issue, middleware auth.token."],
                ["EF-CPT-04", "La déconnexion supprime le jeton utilisé, et seulement celui-là.", "Doit", "Livré", "AuthController::logout, test dédié."],
                ["EF-CPT-05", "La demande de réinitialisation répond de la même façon pour un compte connu et inconnu, et le lien est à usage unique.", "Doit", "Livré", "PasswordResetService, test dédié."],
                ["EF-CPT-06", "Le changement d’adresse exige le mot de passe, envoie le lien à la nouvelle adresse et laisse l’ancienne active jusqu’au clic.", "Doit", "Livré", "EmailChangeService, 9 cas de test."],
                ["EF-CPT-07", "Un administrateur peut corriger une adresse fausse et envoyer un lien de secours ; l’action est tracée.", "Devrait", "Livré", "EMAIL_RECOVERY, panneau utilisateurs."],
                ["EF-CPT-08", "Chaque changement de compte (rôle, suspension, réactivation) déclenche un courriel explicite à la personne concernée.", "Devrait", "Livré", "AccountChangeNotification, 1 cas dédié."],
                ["EF-CPT-09", "La personne connectée lit l’historique de son compte : rôle, suspension, réactivation, avec auteur et date, 50 lignes au plus.", "Doit", "Livré", "GET /auth/account-actions, AccountHistoryPage, 3 cas backend et 3 parcours Flutter."],
                ["EF-CPT-10", "Un compte suspendu ne peut plus agir : ses jetons sont révoqués et l’API répond 403 ACCOUNT_SUSPENDED.", "Doit", "Livré", "AuthenticateApiToken, tests de suspension."],
                ["EF-CPT-11", "La personne peut supprimer son compte elle-même, avec confirmation et délai de rétention.", "Devrait", "Prévu", "V1 ; aujourd’hui la demande passe par le panneau."],
            ],
            W,
        ),
        h2("9.3 Écriture et contribution"),
        state_table(
            HEAD,
            [
                ["EF-EDI-01", "Un contributeur crée un brouillon : titre (3 à 255), résumé (10 à 500), corps (20 à 60 000), catégorie existante.", "Doit", "Livré", "DraftRequest, DraftController::store, /ecrire."],
                ["EF-EDI-02", "La sauvegarde n’écrase jamais une version plus récente : un conflit renvoie 409 VERSION_CONFLICT avec la version courante.", "Doit", "Livré", "lock_version, tests de concurrence."],
                ["EF-EDI-03", "Le corps est saisi dans un éditeur riche et stocké en JSON Delta ; le panneau accepte le même format.", "Devrait", "Partiel", "Saisie structurée livrée ; éditeur visuel riche prévu (Q8)."],
                ["EF-EDI-04", "Les brouillons de la personne sont listés et reprennent à l’endroit laissé.", "Doit", "Livré", "Ma bibliothèque, brouillons du panneau."],
                ["EF-EDI-05", "Le dépôt en relecture exige titre, résumé, contenu non vide, catégorie et au moins une source ; il crée une version.", "Doit", "Livré", "ArticleService::assertPublishable, tests."],
                ["EF-EDI-06", "Une image de couverture porte un texte alternatif obligatoire, un crédit, une licence et l’adresse d’une page source précise.", "Doit", "Livré", "ArticleRequest, garde de publication."],
                ["EF-EDI-07", "L’adresse d’un brouillon suit le titre ; elle ne change plus dès que l’article quitte l’état DRAFT.", "Doit", "Livré", "DraftController, ArticleSlugs::unique."],
            ],
            W,
        ),
        h2("9.4 Workflow et traçabilité"),
        state_table(
            HEAD,
            [
                ["EF-WKF-01", "Huit statuts et leurs transitions sont contrôlés par le serveur ; aucune écriture directe du statut n’est possible.", "Doit", "Livré", "App\\Services\\Workflow, ArticleService."],
                ["EF-WKF-02", "Une demande de révision exige un commentaire non vide et prévient l’auteur.", "Doit", "Livré", "COMMENT_REQUIRED, WorkflowNotifier."],
                ["EF-WKF-03", "Une version est créée à la soumission et à la publication, avec empreinte SHA-256 du contenu.", "Doit", "Livré", "article_versions, content_hash."],
                ["EF-WKF-04", "Le journal éditorial est append-only et attribue chaque action à une personne.", "Doit", "Livré", "editorial_actions, JournalController."],
                ["EF-WKF-05", "Une version antérieure peut être restaurée par un éditeur, en créant une nouvelle version.", "Devrait", "Prévu", "V1 ; les versions sont conservées et consultables."],
                ["EF-WKF-06", "La publication refuse une source ou une image dont l’adresse pointe l’accueil d’un site.", "Doit", "Livré", "guard_precise_pages allumée ; les 492 articles la passent."],
                ["EF-WKF-07", "La publication peut exiger des jalons de presse datés (3 pour une biographie, 2 pour les autres types, sur 2 années), par type d’article.", "Devrait", "Partiel", "guard_publication allumée pour INSTITUTION ; autres types en campagne."],
                ["EF-WKF-08", "Chaque transition notifie les personnes concernées (auteur, éditeurs), sans qu’un échec SMTP ne défasse la transition.", "Devrait", "Livré", "WorkflowNotifier, tests."],
            ],
            W,
        ),
        h2("9.5 Données du pays et sources"),
        state_table(
            HEAD,
            [
                ["EF-DON-01", "Les indicateurs nationaux affichent la dernière valeur, l’année, la tendance et la provenance (organisme, adresse, licence).", "Doit", "Livré", "country_indicators, StatisticsController, cache 6 h."],
                ["EF-DON-02", "Le recensement RGPH 2021 donne 14 districts, 31 régions, 40 villes et 80 localités, avec hommes, femmes, ménages et taille moyenne.", "Doit", "Livré", "census_divisions, fichier figé."],
                ["EF-DON-03", "Chaque ville couverte a ses normales mensuelles 1991-2020 et ses cumuls annuels.", "Devrait", "Livré", "climate_* , 6 villes."],
                ["EF-DON-04", "L’annuaire des lieux liste les trois niveaux, groupés et ordonnés.", "Doit", "Livré", "PlacesPage, GET /places."],
                ["EF-DON-05", "Une fiche de lieu rassemble effectifs, parents, climat, estimation et articles liés, avec sa source.", "Doit", "Livré", "PlaceController, PlacePage."],
                ["EF-DON-06", "Les récits « Histoire incroyable » sont sourcés et datés.", "Devrait", "Livré", "history_stories, HistoryPage."],
                ["EF-DON-07", "La frise chronologique est construite à partir des récits, dans l’ordre du temps.", "Devrait", "Livré", "TimelineController, TimelinePage."],
                ["EF-DON-08", "La bibliothèque des sources regroupe toutes les références des articles publiés par institution, sans doublon.", "Doit", "Livré", "SourcesController, test dédié."],
                ["EF-DON-09", "Un jalon de presse porte sa date exacte, son journal, sa page, une archive facultative et une citation de 300 caractères au plus.", "Devrait", "Livré", "article_references, formulaire du panneau."],
            ],
            W,
        ),
        h2("9.6 Panneau d’administration"),
        state_table(
            HEAD,
            [
                ["EF-ADM-01", "Le tableau de bord montre la file de relecture, les brouillons de la personne, les défauts de qualité et l’activité récente.", "Doit", "Livré", "DashboardController, vue admin/dashboard."],
                ["EF-ADM-02", "Les articles se listent et se filtrent par statut, catégorie, auteur et défaut (sans source, sans image).", "Doit", "Livré", "Admin\\ArticleController::index."],
                ["EF-ADM-03", "Le formulaire d’article couvre l’essentiel, le corps, l’infobox, les sources, la couverture et les étiquettes, avec les mêmes bornes que l’API.", "Doit", "Livré", "Admin\\ArticleRequest, formulaire complet."],
                ["EF-ADM-04", "Les transitions sont proposées selon le rôle et le statut, puis revérifiées à l’exécution.", "Doit", "Livré", "Workflow::actionsFor, ArticleService."],
                ["EF-ADM-05", "Catégories et étiquettes se créent, se renomment et se suppriment avec garde-fous sur les adresses publiées.", "Doit", "Livré", "Admin\\CategoryController, TagController."],
                ["EF-ADM-06", "Un administrateur change un rôle, suspend, réactive, renvoie une vérification et corrige une adresse.", "Doit", "Livré", "Admin\\UserController, 6 routes."],
                ["EF-ADM-07", "Le journal des comptes montre toutes les actions, filtrables par type, période, auteur et compte.", "Doit", "Livré", "AccountJournalController, 40 lignes par page."],
                ["EF-ADM-08", "Les messages de contact arrivent dans une file et peuvent être marqués comme traités sans être supprimés.", "Doit", "Livré", "MessageController, contact_messages."],
                ["EF-ADM-09", "Le panneau est protégé par une session par cookie, distincte des jetons de l’API, et limité aux rôles éditoriaux.", "Doit", "Livré", "middleware editorial, SessionController."],
                ["EF-ADM-10", "La double authentification protège les comptes EDITOR et ADMIN.", "Devrait", "Prévu", "V2, hors MVP."],
            ],
            W,
        ),
        h2("9.7 Contact et référencement"),
        state_table(
            HEAD,
            [
                ["EF-CON-01", "Le formulaire de contact accepte un nom (80 caractères au plus), une adresse facultative et un message de 20 à 4 000 caractères.", "Doit", "Livré", "ContactRequest, ContactController."],
                ["EF-CON-02", "Un champ piège invisible refuse les robots ; le message stocké ne contient que les données utiles.", "Doit", "Livré", "champ website, test dédié."],
                ["EF-CON-03", "Une erreur se signale depuis un article, avec le titre en contexte.", "Devrait", "Livré", "Lien « Signaler une erreur » vers /contact."],
                ["EF-CON-04", "Chaque article publié possède une page pré-rendue avec titre, description, JSON-LD et carte de partage.", "Doit", "Livré", "ArticlePageController, ArticlePageTest."],
                ["EF-CON-05", "Le sitemap liste les pages publiques, les articles datés, les domaines et les lieux.", "Doit", "Livré", "SitemapController, SitemapTest."],
                ["EF-CON-06", "Les adresses sont lisibles et stables : une ancienne adresse d’article renvoie 301 vers la nouvelle si la cible est publiée.", "Devrait", "Livré", "article_slug_redirects, tests."],
            ],
            W,
        ),
    ]

    # ------------------------------------------------------------------
    # 10. Cas d'utilisation
    # ------------------------------------------------------------------
    story += [
        h1("10. Cas d’utilisation"),
        p(
            "Chaque cas décrit un parcours réel, avec son acteur, ses conditions d’entrée et ses "
            "variantes. Les cas sont la base des tests de bout en bout et des scénarios de recette "
            "de la section 19.",
        ),
    ]
    story += use_case(
        "UC-01", "Lire un article et vérifier une source",
        "lecteur, sans compte",
        "comprendre un sujet et citer un fait",
        "le lecteur a ouvert l’accueil ou un lien partagé",
        [
            "Il ouvre la manchette ou utilise la recherche.",
            "La page affiche le titre, le chapô, le sommaire et le corps.",
            "Il descend au bloc « Sources » et ouvre une référence dans un nouvel onglet.",
            "Il revient, partage le lien ou exporte le PDF.",
        ],
        "le fait est vérifié, la source est consultable, l’article reste accessible par son adresse.",
        ["Article introuvable : la page 404 propose de revenir à l’accueil.", "Image indisponible : le texte alternatif et le crédit restent affichés."],
    )
    story += use_case(
        "UC-02", "Chercher une information",
        "lecteur",
        "trouver un article sans connaître son titre exact",
        "le lecteur est sur n’importe quel écran",
        [
            "Il ouvre la recherche et saisit un terme.",
            "Les résultats listent les articles publiés dont le titre ou le résumé contient le terme.",
            "Il filtre par domaine si le résultat est trop large.",
            "Il ouvre un résultat ; la recherche reste accessible pour revenir.",
        ],
        "l’article est ouvert, l’historique de recherche local est conservé.",
        ["Aucun résultat : la page propose de reformuler et affiche les domaines.", "Terme vide : l’API renvoie une liste vide, l’écran invite à saisir un mot."],
    )
    story += use_case(
        "UC-03", "Consulter une fiche de lieu",
        "lecteur",
        "connaître la population et le climat d’une ville",
        "le lecteur a ouvert /lieux",
        [
            "Il choisit un niveau (district, région, ville) et un lieu.",
            "La fiche affiche les effectifs du RGPH 2021, le parent, le climat et l’estimation.",
            "Il lit la méthode de l’estimation et la source.",
            "Il ouvre un article lié au lieu.",
        ],
        "le lieu et ses chiffres sont consultés avec leur provenance.",
        ["Lieu absent du recensement : 404 avec message explicite.", "Ville sans climatologie : la section est masquée, pas remplie par une valeur inventée."],
    )
    story += use_case(
        "UC-04", "Créer un compte et vérifier son adresse",
        "visiteur",
        "disposer d’un compte de lecteur",
        "le visiteur a une adresse électronique valide",
        [
            "Il ouvre /inscription, saisit son nom, son adresse et deux fois son mot de passe.",
            "Le compte est créé en READER, un jeton est délivré et un courriel part.",
            "Il ouvre le lien reçu ; l’adresse est marquée vérifiée.",
            "Il retrouve ses favoris et ses réglages sur le même appareil.",
        ],
        "le compte est actif, l’adresse vérifiée, la session ouverte.",
        ["Adresse déjà utilisée : 422 avec message dédié.", "Lien expiré : l’écran propose d’en demander un nouveau.", "Courriel absent : le renvoi est plafonné à 5 par minute."],
    )
    story += use_case(
        "UC-05", "Se connecter et retrouver sa bibliothèque",
        "lecteur inscrit",
        "retrouver ses favoris et son historique",
        "le lecteur a un compte actif",
        [
            "Il ouvre /connexion et saisit ses identifiants.",
            "Le serveur vérifie le mot de passe et l’état du compte.",
            "Le jeton est conservé dans le stockage du navigateur.",
            "Il ouvre « Ma bibliothèque » et retrouve ses articles enregistrés.",
        ],
        "la session est ouverte, les favoris sont affichés.",
        ["Identifiants faux : 422 INVALID_CREDENTIALS, message identique dans les deux cas.", "Compte suspendu : 403 ACCOUNT_SUSPENDED, avec la marche à suivre."],
    )
    story += use_case(
        "UC-06", "Réinitialiser son mot de passe",
        "lecteur",
        "retrouver l’accès à son compte",
        "le lecteur a oublié son mot de passe",
        [
            "Il demande un lien depuis /mot-de-passe-oublie.",
            "La réponse est la même que le compte existe ou non.",
            "Il ouvre le lien, saisit un nouveau mot de passe deux fois.",
            "Le lien est consommé, il se connecte avec le nouveau mot de passe.",
        ],
        "le mot de passe est changé, l’ancien lien ne fonctionne plus.",
        ["Lien déjà utilisé ou expiré : 422 INVALID_RESET_TOKEN.", "Demandes répétées : 5 par minute, puis 429."],
    )
    story += use_case(
        "UC-07", "Changer d’adresse électronique",
        "lecteur connecté",
        "utiliser une nouvelle adresse sans perdre son compte",
        "le lecteur connaît son mot de passe",
        [
            "Il ouvre /changer-email et saisit la nouvelle adresse et son mot de passe.",
            "Un lien part vers la nouvelle adresse ; l’ancienne reste active.",
            "Il ouvre le lien depuis sa boîte.",
            "L’adresse est remplacée ; un courriel l’annonce.",
        ],
        "le compte garde son historique et ses droits, avec la nouvelle adresse.",
        ["Adresse déjà prise : refus explicite.", "Faute de frappe : l’ancienne adresse reste valide, le compte n’est pas perdu."],
    )
    story += use_case(
        "UC-08", "Écrire un brouillon et le déposer",
        "contributeur",
        "proposer un article",
        "le contributeur est connecté et connaît un domaine",
        [
            "Il ouvre /ecrire et saisit titre, résumé, catégorie et corps.",
            "Il enregistre ; le serveur renvoie la version de verrou.",
            "Il continue plus tard : le brouillon est repris à la même version.",
            "Il dépose en relecture ; le serveur vérifie la complétude et crée une version.",
        ],
        "l’article est SUBMITTED, les éditeurs sont prévenus, l’auteur voit le statut.",
        ["Deux onglets : le second reçoit 409 et doit recharger.", "Corps trop court : 422 avec message par champ.", "Dépôt sans source : refusé avec SOURCES_REQUIRED."],
    )
    story += use_case(
        "UC-09", "Relire, demander une révision et publier",
        "éditeur",
        "amener un article à la publication",
        "un article est déposé et l’éditeur n’en est pas l’auteur",
        [
            "Il ouvre la file de relecture et prend l’article en relecture.",
            "Il lit le corps, les sources, l’infobox et l’image.",
            "Il demande une révision avec un commentaire, ou approuve.",
            "Après approbation, il publie ; la date et la version sont enregistrées.",
        ],
        "l’article est publié, daté, visible par tous et cité dans le sitemap.",
        ["Auto-relecture : refusée sauf ALLOW_SELF_REVIEW.", "Source d’accueil : publication refusée par la garde.", "Presse insuffisante sur un type gardé : refus avec le seuil attendu."],
    )
    story += use_case(
        "UC-10", "Suspendre un compte puis le réactiver",
        "administrateur",
        "protéger la communauté sans perdre la trace",
        "un compte actif pose problème",
        [
            "Il ouvre /admin/utilisateurs et choisit le compte.",
            "Il saisit un motif et suspend ; les jetons sont révoqués.",
            "La personne reçoit un courriel ; la tentative de connexion répond 403.",
            "Il réactive plus tard : la personne peut se reconnecter.",
        ],
        "le compte est revenu à son état antérieur, les deux actions sont dans le journal.",
        ["Dernier ADMIN : suspension refusée.", "Action sans effet (déjà suspendu) : aucune ligne de journal n’est écrite."],
    )
    story += use_case(
        "UC-11", "Consulter l’historique de son compte",
        "personne connectée",
        "savoir ce qui a changé sur son compte",
        "la personne a subi un changement de rôle ou une suspension",
        [
            "Elle ouvre « Historique de mon compte » depuis le menu du compte.",
            "L’écran attend la fin du rétablissement de la session.",
            "Il affiche chaque action avec son libellé, l’auteur et la date.",
            "Sans action, il affiche une liste vide explicite, sans erreur.",
        ],
        "la personne connaît l’auteur et la date du dernier changement.",
        ["Session expirée : invitation à se connecter, pas de page blanche.", "Erreur réseau : message et bouton « Réessayer »."],
    )

    # ------------------------------------------------------------------
    # 11. Écrans
    # ------------------------------------------------------------------
    story += [
        h1("11. Écrans et navigation"),
        p(
            "L’application est une page unique Flutter servie en statique, avec des adresses "
            "lisibles. Le panneau est rendu par Laravel en HTML. Le tableau ci-dessous est le "
            "catalogue des écrans livrés ; les colonnes disent ce qu’on y fait et ce qui se passe "
            "quand tout ne va pas.",
        ),
        table(
            ["Écran et adresse", "Contenu principal", "Actions", "États et erreurs"],
            [
                ["Accueil /", "Manchette, domaines, sélection, article au hasard, chiffres, récits", "Ouvrir un article, chercher, changer de section", "Chargement par blocs ; bloc masqué si la donnée manque"],
                ["Article /articles/{slug}", "Titre, chapô, sommaire, corps, infobox, presse, sources, partage", "Partager, exporter, signaler, ouvrir une source", "404 avec retour à l’accueil"],
                ["Domaine /categories/{slug}", "Liste paginée, description du domaine", "Ouvrir, paginer", "Liste vide explicitée"],
                ["Étiquette /etiquettes/{slug}", "Liste des articles qui portent l’étiquette", "Ouvrir, paginer", "Liste vide explicitée"],
                ["Recherche /recherche", "Champ, résultats, filtres par domaine", "Chercher, filtrer, ouvrir", "Terme vide, aucun résultat, erreur réseau"],
                ["Statistiques /statistiques", "Chiffres clés, thèmes, démographie, climat, divisions", "Changer d’onglet, ouvrir un lieu", "Donnée absente masquée, jamais inventée"],
                ["Lieux /lieux", "Annuaire par niveau", "Filtrer, ouvrir une fiche", "Liste vide, erreur"],
                ["Fiche de lieu /lieux/{slug}", "Effectifs, parent, climat, estimation, articles liés, source", "Ouvrir un article", "404 explicite"],
                ["Récits /histoires", "Récits sourcés, sélection", "Lire un récit", "Chargement, erreur"],
                ["Chronologie /chronologie", "Frise datée", "Filtrer par période", "Liste vide"],
                ["Sources /sources", "Références par institution, recherche", "Ouvrir une source, revenir à l’article", "Liste vide"],
                ["Bibliothèque /ma-bibliotheque", "Favoris et historique locaux", "Retirer, ouvrir", "Vide : explique comment enregistrer"],
                ["Écrire /ecrire", "Titre, résumé, catégorie, corps, statut", "Enregistrer, déposer", "409, 422 par champ, brouillon repris"],
                ["Connexion /connexion", "Adresse, mot de passe", "Se connecter, demander un lien", "422, 403 compte suspendu, 429"],
                ["Inscription /inscription", "Nom, adresse, mot de passe et confirmation", "Créer le compte", "422 par champ"],
                ["Mot de passe /mot-de-passe-oublie", "Demande puis nouveau mot de passe", "Envoyer, changer", "422 lien invalide"],
                ["Vérification /verifier-email", "Confirmation de l’adresse", "Renvoyer le lien", "Lien expiré ou déjà utilisé"],
                ["Changement d’adresse /changer-email", "Nouvelle adresse, mot de passe, confirmation", "Demander, confirmer", "422 adresse prise ou mot de passe faux"],
                ["Historique du compte /mon-compte/historique", "Actions sur le compte, auteur, date", "Recharger", "Non connecté, liste vide, erreur"],
                ["Pages de confiance", "À propos, charte, contact, confidentialité, mentions", "Écrire, revenir", "Formulaire : 422 et 429"],
                ["Panneau /admin", "Tableau de bord, articles, journal, messages, catégories, étiquettes, comptes", "Relire, publier, administrer", "302 vers la connexion si session absente"],
            ],
            [104, 188, 104, 103],
            style="cell_small",
        ),
        h2("11.1 Règles de navigation"),
        *bullets(
            [
                "Chaque écran a une adresse propre, partageable, et un titre de page distinct.",
                "Le menu latéral n’apparaît qu’au-delà de 900 px ; en dessous, une feuille de menu porte les mêmes entrées.",
                "Une transition dure 220 ms (fondu et léger glissement) ; elle est supprimée si le système demande moins d’animation.",
                "Un écran ne conclut jamais avant la fin du rétablissement de la session : il attend le magasin d’authentification.",
                "Le mode lecture seule masque menu et pied de page pour ne garder que le texte.",
            ]
        ),
        h2("11.2 Écran d’article : ordre de lecture"),
        table(
            ["Ordre", "Élément", "Règle"],
            [
                ["1", "Rubrique et type", "Petites capitales terre cuite, au-dessus du titre."],
                ["2", "Titre", "Deux lignes au maximum sur mobile ; pas de point final."],
                ["3", "Chapô", "Résumé de 500 caractères au plus, 18 px."],
                ["4", "Métadonnées", "Date de publication, temps de lecture (200 mots par minute), partage."],
                ["5", "Image de couverture", "Texte alternatif, crédit, licence et page source."],
                ["6", "Sommaire", "Présent dès trois sections, masquable."],
                ["7", "Corps", "15,5 px, interligne 1,7, notes numérotées."],
                ["8", "Presse datée", "Frise chronologique des jalons, quand l’article en porte."],
                ["9", "Sources", "Liste numérotée, institution et date de consultation."],
                ["10", "Actions", "Signaler une erreur, exporter, partager."],
            ],
            [40, 132, 327],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 12. Workflow
    # ------------------------------------------------------------------
    story += [
        h1("12. Workflow éditorial"),
        p(
            "Le statut d’un article est une donnée serveur. L’interface propose des actions, le "
            "service Workflow décide si elles sont permises, et chaque transition écrit une ligne "
            "de journal dans la même transaction. Aucun contrôleur n’écrit le statut directement.",
        ),
        h2("12.1 Statuts"),
        table(
            ["Statut", "Libellé", "Qui peut modifier le contenu"],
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
        h2("12.2 Transitions"),
        table(
            ["Action", "De", "Vers", "Rôles", "Contrainte"],
            [
                ["submit", "DRAFT, REVISION_REQUESTED", "SUBMITTED", "CONTRIBUTOR, EDITOR, ADMIN", "Auteur uniquement ; contrôles de complétude ; crée une version"],
                ["start_review", "SUBMITTED", "IN_REVIEW", "EDITOR, ADMIN", "Pas l’auteur, sauf ALLOW_SELF_REVIEW"],
                ["request_revision", "IN_REVIEW", "REVISION_REQUESTED", "EDITOR, ADMIN", "Commentaire obligatoire ; notifie l’auteur"],
                ["approve", "IN_REVIEW", "APPROVED", "EDITOR, ADMIN", "—"],
                ["publish", "APPROVED", "PUBLISHED", "EDITOR, ADMIN", "Date de publication ; gardes ; crée une version"],
                ["archive", "PUBLISHED", "ARCHIVED", "EDITOR, ADMIN", "—"],
                ["restore", "ARCHIVED", "PUBLISHED", "EDITOR, ADMIN", "Les gardes de publication s’appliquent"],
                ["delete", "Tout sauf DELETED", "DELETED", "ADMIN", "Suppression douce ; purge définitive après 90 jours"],
            ],
            [72, 132, 72, 108, 115],
            style="cell_small",
        ),
        h2("12.3 Effets d’une transition"),
        table(
            ["Effet", "Quand", "Détail"],
            [
                ["Verrou de ligne", "Chaque transition", "La ligne est relue avec lockForUpdate dans une transaction."],
                ["Version", "submit et publish", "Instantané du titre, du résumé et du contenu, empreinte SHA-256, motif."],
                ["Date de publication", "Première publication", "published_at est renseignée une seule fois."],
                ["Suppression douce", "delete", "deleted_at est renseignée ; l’article quitte l’API publique."],
                ["Journal", "Chaque transition", "Type, statut de départ et d’arrivée, commentaire, auteur, date."],
                ["Notification", "Après commit", "Courriel à l’auteur et aux éditeurs ; un échec SMTP ne défait rien."],
            ],
            [120, 120, 259],
            style="cell_small",
        ),
        callout(
            "Versionnage par jalons",
            "Le champ content contient toujours le contenu courant. Une version immuable est créée "
            "à la soumission et à la publication ; la sauvegarde automatique n’en crée pas. "
            "L’historique reste lisible, et chaque correction d’un article publié laisse sa trace.",
        ),
    ]

    # ------------------------------------------------------------------
    # 13. Modèle de données
    # ------------------------------------------------------------------
    story += [
        h1("13. Modèle de données"),
        p(
            "La base est relationnelle (MariaDB), le schéma est versionné par 25 migrations et les "
            "migrations font foi. Vingt et une tables applicatives portent le produit ; six tables "
            "techniques fournies par Laravel complètent l’ensemble (cache, files d’attente, sessions).",
        ),
        h2("13.1 Comptes"),
        table(
            ["Table.colonne", "Type", "Règle"],
            [
                ["users.id", "CHAR(36)", "UUID, clé primaire"],
                ["users.name", "VARCHAR(100)", "2 à 100 caractères"],
                ["users.email", "VARCHAR(255)", "Unique, minuscules, jamais exposé ailleurs qu’au propriétaire"],
                ["users.password_hash", "VARCHAR(255)", "bcrypt ; le nom de colonne est imposé par le modèle"],
                ["users.role", "VARCHAR(20)", "READER par défaut ; CONTRIBUTOR, EDITOR, ADMIN"],
                ["users.email_verified_at", "TIMESTAMP NULL", "Renseignée à la consommation du lien"],
                ["users.suspended_at", "TIMESTAMP NULL", "Suspension ; les jetons sont supprimés"],
                ["users.bio, avatar_url", "VARCHAR", "Réservés au profil, non exposés au MVP"],
                ["api_tokens.token_hash", "CHAR(64)", "SHA-256 du jeton ; la valeur en clair n’est jamais stockée"],
                ["api_tokens.expires_at", "TIMESTAMP", "60 jours après l’émission"],
                ["verification_tokens.type", "VARCHAR(20)", "EMAIL_VERIFY, PASSWORD_RESET, EMAIL_CHANGE"],
                ["verification_tokens.token_hash", "CHAR(64)", "Unique, usage unique, expirant"],
                ["account_actions.type", "VARCHAR(20)", "ROLE_CHANGED, SUSPENDED, REINSTATED, EMAIL_RECOVERY"],
                ["account_actions.actor_id", "CHAR(36)", "Auteur de l’action, jamais nul"],
            ],
            [172, 96, 231],
            style="cell_small",
        ),
        h2("13.2 Contenu"),
        table(
            ["Table.colonne", "Type", "Règle"],
            [
                ["articles.id", "CHAR(36)", "UUID, clé primaire"],
                ["articles.title", "VARCHAR(255)", "3 à 255 caractères"],
                ["articles.slug", "VARCHAR(255)", "Unique, généré depuis le titre, stable après publication"],
                ["articles.summary", "VARCHAR(500)", "10 à 500 caractères ; sert de chapô et de description"],
                ["articles.content", "JSON", "Delta Quill ; aucun HTML stocké"],
                ["articles.infobox", "JSON NULL", "Paires libellé/valeur ou listes, par type"],
                ["articles.type", "VARCHAR(20)", "BIOGRAPHY, REGION, INSTITUTION, TOPIC"],
                ["articles.status", "VARCHAR(20)", "Huit statuts ; PUBLISHED seul est public"],
                ["articles.lock_version", "INT", "Verrou optimiste, incrémenté à chaque écriture"],
                ["articles.current_version", "INT", "Dernier numéro de version"],
                ["articles.published_at", "TIMESTAMP NULL", "Renseignée à la première publication"],
                ["articles.deleted_at", "TIMESTAMP NULL", "Suppression douce"],
                ["article_versions.content_hash", "CHAR(64)", "SHA-256 du JSON canonique"],
                ["article_references.position", "INT", "Ordre des notes ; la presse ferme la liste"],
                ["article_references.kind", "VARCHAR(10)", "PRESS, BOOK, REPORT, DATA, OFFICIAL, ARCHIVE, WEB, OTHER"],
                ["article_references.published_on", "DATE NULL", "Obligatoire pour un jalon de presse, jamais dans le futur"],
                ["article_tag", "pivot", "Clé primaire (article_id, tag_id)"],
                ["article_slug_redirects", "paire", "Ancienne et nouvelle adresse, pour le 301"],
                ["media", "table", "Réservée aux médias téléversés, pas encore utilisée"],
            ],
            [196, 76, 227],
            style="cell_small",
        ),
        h2("13.3 Traçabilité et support"),
        table(
            ["Table.colonne", "Type", "Règle"],
            [
                ["editorial_actions.type", "VARCHAR(20)", "12 types, dont SUBMIT, PUBLISH, EDIT, ROLE_CHANGE"],
                ["editorial_actions.from_status, to_status", "VARCHAR(20)", "Statut avant et après ; identiques pour une modification"],
                ["editorial_actions.comment", "TEXT NULL", "Motif d’une révision, note de modification"],
                ["contact_messages.status", "VARCHAR(10)", "NEW ou HANDLED ; rien n’est supprimé"],
                ["contact_messages.message", "TEXT", "20 à 4 000 caractères"],
                ["cache, cache_locks", "tables", "Cache applicatif (liste d’articles, statistiques)"],
                ["jobs, job_batches, failed_jobs", "tables", "Files d’attente ; aucune tâche permanente au MVP"],
                ["sessions", "table", "Sessions du panneau, par cookie"],
            ],
            [196, 74, 229],
            style="cell_small",
        ),
        h2("13.4 Données du pays"),
        table(
            ["Table", "Contenu", "Alimentation"],
            [
                ["country_indicators", "Dernière valeur d’un indicateur, unité, décimales, provenance", "Commande de synchronisation"],
                ["country_indicator_points", "Série annuelle d’un indicateur", "Idem"],
                ["census_divisions", "14 districts, 31 régions, 40 villes, 80 localités (RGPH 2021)", "Fichier figé dans le dépôt"],
                ["climate_cities, climate_months, climate_years", "Normales 1991-2020 et cumuls annuels, 6 villes", "Fichier figé (ERA5, CC BY 4.0)"],
                ["history_stories", "11 récits sourcés et datés", "Fichier figé"],
            ],
            [166, 233, 100],
            style="cell_small",
        ),
        h2("13.5 Règles de données"),
        *bullets(
            [
                "editorial_actions et account_actions sont append-only : aucune mise à jour, aucune suppression.",
                "articles.deleted_at porte la suppression douce ; un article supprimé n’est jamais servi par l’API.",
                "Le slug reste stable après publication ; un renommage déclaré répond 301 vers la nouvelle adresse.",
                "Le contenu est du JSON Delta, rendu par l’application ; aucun HTML n’est stocké ni injecté.",
                "Les données du recensement et du climat sont figées dans le dépôt, avec leur adresse et leur licence, pour un import reproductible.",
                "Aucune donnée personnelle n’est stockée hors des tables de comptes, de contact et de journal.",
            ]
        ),
    ]

    # ------------------------------------------------------------------
    # 14. API
    # ------------------------------------------------------------------
    story += [
        h1("14. Contrat d’API"),
        p(
            "L’API REST est servie sous /api/v1, en JSON, sur la même origine que le site. Elle "
            "compte 28 points d’entrée. Les routes publiques sont en lecture seule ; les écritures "
            "exigent un jeton porteur et une permission vérifiée côté serveur.",
        ),
        h2("14.1 Conventions"),
        table(
            ["Sujet", "Règle"],
            [
                ["Authentification", "En-tête Authorization: Bearer <jeton> ; middleware auth.token ; 401 UNAUTHENTICATED sans jeton valide."],
                ["Format", "JSON en entrée et en sortie ; erreurs sous {error: {code, message}}."],
                ["Pagination", "page à partir de 1 ; limit de 1 à 20, 12 par défaut ; meta.page, meta.limit, meta.total."],
                ["Tri", "Articles du plus récent au plus ancien (published_at), départage par identifiant."],
                ["Cache", "Liste d’articles : 2 minutes, périmée par une génération incrémentée à chaque écriture. Statistiques et lieux : 6 heures. Sources : 30 minutes."],
                ["Limitation", "Plafond par route : 5 à 10/min sur les comptes, 60/min sur la recherche, 120/min sur les suggestions, 60/min sur l’écriture."],
                ["Fraîcheur", "Un article n’est public que s’il est PUBLISHED et daté dans le passé."],
                ["Compatibilité", "Toute rupture passe par un nouveau préfixe de version, jamais par un changement silencieux."],
            ],
            [112, 387],
            style="cell_small",
        ),
        h2("14.2 Points d’entrée"),
        table(
            ["Méthode", "Chemin", "Accès", "Paramètres et réponse"],
            [
                ["GET", "/health", "Public", "Statut du service et version."],
                ["POST", "/auth/register", "Public", "name, email, password, password_confirmation → 201, user et token."],
                ["POST", "/auth/login", "Public", "email, password → 200, user et token ; 422, 403 si suspendu."],
                ["POST", "/auth/forgot-password", "Public", "email → 200, réponse identique dans tous les cas."],
                ["POST", "/auth/reset-password", "Public", "email, token, password, confirmation → 200 ou 422."],
                ["POST", "/auth/email/verify", "Public", "token → 200, user ; 422 si invalide."],
                ["POST", "/auth/email/change/confirm", "Public", "token → 200, user ; 422 si invalide."],
                ["GET", "/auth/me", "Jeton", "Profil : id, name, email, role, email_verified, created_at."],
                ["POST", "/auth/logout", "Jeton", "Supprime le jeton courant."],
                ["POST", "/auth/email/verification", "Jeton", "Renvoie le lien, 5/min."],
                ["POST", "/auth/email/change", "Jeton", "email, password → 200 ou 422."],
                ["GET", "/auth/account-actions", "Jeton", "50 dernières actions : type, label, detail, actor, created_at."],
                ["GET", "/categories", "Public", "Arbre des domaines et nombre d’articles publiés."],
                ["GET", "/statistics", "Public", "Census, headline, themes, climate, divisions, meta ; cache 6 h."],
                ["GET", "/history", "Public", "Récits sourcés."],
                ["GET", "/timeline", "Public", "Frise construite sur les récits."],
                ["GET", "/places", "Public", "Districts, régions, villes ; cache 6 h."],
                ["GET", "/places/{slug}", "Public", "Fiche : effectifs, climat, estimation, articles liés, source."],
                ["GET", "/sources", "Public", "Références groupées par institution, avec meta."],
                ["GET", "/articles", "Public", "category, tag, q, slugs, page, limit → data et meta."],
                ["GET", "/articles/random", "Public", "Un article publié au hasard ; 404 si le corpus est vide."],
                ["GET", "/articles/{slug}", "Public", "Article complet ; 301 si une redirection existe ; 404 sinon."],
                ["GET", "/search", "Public", "q, category, page, limit ; 60/min."],
                ["GET", "/search/suggest", "Public", "q ; dix suggestions au plus ; 120/min."],
                ["POST", "/contact", "Public", "name, email, message, website vide → 201 ; 422, 429."],
                ["POST", "/editor/drafts", "Jeton", "title, summary, body, category → 201, id, slug, status, lock_version."],
                ["PATCH", "/editor/drafts/{id}", "Jeton", "Mêmes champs et lock_version → 200 ou 409."],
                ["POST", "/editor/drafts/{id}/submit", "Jeton", "lock_version → 200, statut SUBMITTED ; 409 ou 422."],
            ],
            [40, 178, 40, 241],
            style="cell_small",
        ),
        h2("14.3 Exemples"),
        p("Connexion et réponse.", "small"),
        code_block(
            [
                "POST /api/v1/auth/login",
                '{ "email": "lecteur@example.test", "password": "mot-de-passe" }',
                "",
                "200 OK",
                '{ "data": { "user": { "id": "…", "name": "Awa", "role": "READER",',
                '            "email_verified": true }, "token": "64 caractères" } }',
            ]
        ),
        spacer(6),
        p("Conflit d’enregistrement d’un brouillon.", "small"),
        code_block(
            [
                "PATCH /api/v1/editor/drafts/…",
                '{ "title": "…", "summary": "…", "body": "…", "category": "histoire",',
                '  "lock_version": 3 }',
                "",
                "409 Conflict",
                '{ "error": { "code": "VERSION_CONFLICT",',
                '             "message": "Cet article a été modifié ailleurs. Rechargez-le avant d’enregistrer.",',
                '             "lock_version": 4 } }',
            ]
        ),
        spacer(6),
        p("Historique du compte.", "small"),
        code_block(
            [
                "GET /api/v1/auth/account-actions",
                "",
                '{ "data": { "actions": [',
                '  { "type": "ROLE_CHANGED", "label": "Rôle changé",',
                '    "detail": "Rôle : Contributeur → Éditeur.",',
                '    "actor": "Awa Traoré", "created_at": "2026-12-09T19:19:53+00:00" } ] } }',
            ]
        ),
    ]

    # ------------------------------------------------------------------
    # 15. Validation
    # ------------------------------------------------------------------
    story += [
        h1("15. Règles de validation"),
        p(
            "La validation serveur (FormRequest) fait foi. L’interface anticipe les erreurs pour le "
            "confort, mais ne remplace jamais le contrôle serveur. Les messages sont rédigés en "
            "français et nomment le champ concerné.",
        ),
        h2("15.1 Comptes"),
        table(
            ["Champ", "Règle", "Message ou effet"],
            [
                ["name", "Requis, 2 à 100 caractères", "« Indiquez votre nom. »"],
                ["email", "Requis, adresse valide, 255 au plus, unique après normalisation en minuscules", "« Un compte existe déjà avec cette adresse. »"],
                ["password", "Requis, 10 caractères minimum, 255 au plus, confirmé", "« Le mot de passe doit contenir au moins 10 caractères. »"],
                ["password_confirmation", "Identique au mot de passe", "« Les deux mots de passe ne correspondent pas. »"],
                ["token (réinitialisation)", "Requis, 20 à 255 caractères, usage unique", "« Ce lien est incomplet. Demandez-en un nouveau. »"],
                ["email (changement)", "Adresse valide, non utilisée", "Refus explicite si l’adresse est prise"],
                ["password (changement)", "Doit correspondre au compte", "Refus sans révéler l’existence du compte"],
            ],
            [108, 240, 151],
            style="cell_small",
        ),
        spacer(3),
        p(
            "Le seuil est le même partout : inscription et réinitialisation demandent dix "
            "caractères, la validation serveur comme les deux formulaires de l’application ; "
            "`AuthTest` et `PasswordResetTest` vérifient qu’un mot de passe de neuf caractères "
            "est refusé avec ce message. Les comptes existants gardent leur mot de passe : la "
            "règle ne s’applique qu’à la création et au changement.",
            "small",
        ),
        h2("15.2 Article et brouillon"),
        table(
            ["Champ", "Règle", "Où"],
            [
                ["title", "Requis, 3 à 255 caractères", "Panneau et API"],
                ["summary", "Requis, 10 à 500 caractères", "Panneau et API"],
                ["body", "Requis, 20 à 60 000 caractères ; converti en Delta", "Panneau et API"],
                ["type", "Requis, valeur de ArticleType", "Panneau"],
                ["category / category_id", "Requis, catégorie existante (slug ou identifiant)", "Panneau et API"],
                ["cover_image_url", "Adresse valide, 500 au plus", "Panneau"],
                ["cover_image_alt", "Obligatoire dès qu’une image est fournie, 255 au plus", "Panneau"],
                ["cover_image_credit, license", "255 et 60 au plus", "Panneau"],
                ["cover_image_source_url", "Adresse valide d’une page précise, pas une accueil", "Panneau"],
                ["references", "30 lignes au plus ; les lignes vides tombent", "Panneau"],
                ["references.*.kind", "Valeur de ReferenceKind", "Panneau"],
                ["references.*.published_on", "Date AAAA-MM-JJ, jamais future", "Panneau"],
                ["references.*.publisher, page, excerpt", "Requis pour la presse : journal ; 20 et 300 caractères au plus", "Panneau"],
                ["infobox", "20 paires au plus ; libellé 60, valeur 255", "Panneau"],
                ["tags", "12 au plus, identifiants existants", "Panneau"],
                ["lock_version", "Entier positif ou nul", "API"],
            ],
            [140, 250, 109],
            style="cell_small",
        ),
        h2("15.3 Contact"),
        table(
            ["Champ", "Règle"],
            [
                ["name", "Facultatif, 80 caractères au plus"],
                ["email", "Facultatif, adresse valide, 255 au plus, stockée en minuscules"],
                ["message", "Requis, 20 à 4 000 caractères"],
                ["website", "Doit rester vide (piège à robots)"],
            ],
            [120, 379],
            style="cell_small",
        ),
        h2("15.4 Règles croisées"),
        *bullets(
            [
                "Un jalon de presse ferme la liste des références : il ne peut pas précéder une note.",
                "Une date de parution ne peut pas être future.",
                "Un article publié doit avoir au moins une référence, un titre et un résumé.",
                "Une image sans texte alternatif bloque la publication, pas seulement l’enregistrement.",
                "Les adresses d’accueil sont refusées à la saisie et revérifiées à la publication.",
            ]
        ),
    ]

    # ------------------------------------------------------------------
    # 16. ENF
    # ------------------------------------------------------------------
    story += [
        h1("16. Exigences non fonctionnelles"),
        p(
            "Chaque exigence est mesurable. Les valeurs indiquées sont celles constatées, ou la "
            "cible quand la mesure n’existe pas encore ; la colonne État le dit sans ambiguïté.",
        ),
        table(
            ["ID", "Exigence", "Critère mesurable", "État"],
            [
                ["ENF-PERF-01", "Poids du site maîtrisé", "10,5 Mo compressés ; 712 421 octets pour le code principal", "Livré"],
                ["ENF-PERF-02", "Temps de réponse de l’API", "Moins de 400 ms au 95e percentile", "À mesurer"],
                ["ENF-PERF-03", "Affichage de l’accueil", "Moins de 3 s sur réseau 3G bridé", "À mesurer"],
                ["ENF-PERF-04", "Images", "WebP, dimensions déclarées, texte alternatif obligatoire", "Partiel"],
                ["ENF-DISPO-01", "Disponibilité", "99,5 % par mois", "À mesurer"],
                ["ENF-DISPO-02", "Sauvegardes", "Quotidiennes, base et fichiers, restauration testée", "Livré"],
                ["ENF-DISPO-03", "Reprise après incident", "Quatre heures au maximum", "Prévu"],
                ["ENF-SEC-01", "Mots de passe", "bcrypt 12 tours ; 10 caractères minimum appliqués", "Livré"],
                ["ENF-SEC-02", "Jetons", "64 caractères, hachés SHA-256, 60 jours, révocables", "Livré"],
                ["ENF-SEC-03", "Anti-abus", "Plafonds par route sur connexion, inscription, réinitialisation, contact, recherche", "Livré"],
                ["ENF-SEC-04", "En-têtes", "CSP bloquante, HSTS, nosniff, X-Frame-Options, Referrer-Policy", "Livré"],
                ["ENF-SEC-05", "Validation et permissions", "FormRequest et policies côté serveur ; cas « A accède à B » testé", "Livré"],
                ["ENF-SEC-06", "Secrets", "Aucun secret dans le dépôt ; .env hors racine web", "Livré"],
                ["ENF-SEC-07", "Dépendances", "Dependabot et composer audit en intégration continue", "Livré"],
                ["ENF-CONF-01", "Vie privée", "Aucun traceur tiers, aucun cookie publicitaire, données minimales", "Livré"],
                ["ENF-CONF-02", "Droits des personnes", "Accès, rectification, suppression sur demande ; libre-service en V1", "Partiel"],
                ["ENF-A11Y-01", "Accessibilité", "WCAG 2.2 AA sur les parcours clés", "Partiel"],
                ["ENF-A11Y-02", "Lisibilité", "Texte de 86 % à 149 % sans perte de contenu", "Livré"],
                ["ENF-A11Y-03", "Images", "Texte alternatif, crédit et licence affichés", "Livré"],
                ["ENF-A11Y-04", "Animations", "Respect du réglage système « réduire les animations »", "Livré"],
                ["ENF-COMPAT-01", "Navigateurs", "Deux dernières versions de Chrome, Firefox, Safari, Edge ; Chrome Android", "Partiel"],
                ["ENF-RESP-01", "Écrans", "De 320 px à 4K ; points de contrôle 390, 768 et 1280 px", "Livré"],
                ["ENF-I18N-01", "Langues", "Interface et contenus en français ; code, API et commits en anglais", "Livré"],
                ["ENF-SEO-01", "Référencement", "Pages pré-rendues, sitemap, JSON-LD, cartes de partage", "Livré"],
                ["ENF-MAINT-01", "Maintenabilité", "Monolithe, aucune file obligatoire, une personne peut exploiter", "Livré"],
                ["ENF-MAINT-02", "Qualité", "Tests, analyse statique et formatage obligatoires avant fusion", "Livré"],
                ["ENF-OBS-01", "Journalisation", "Journaux serveur, erreurs sans trace en production", "Partiel"],
                ["ENF-LEGAL-01", "Conformité", "Mentions légales, confidentialité, licence CC BY-SA 4.0", "Partiel"],
                ["ENF-COUT-01", "Coût", "Compte mutualisé unique, MailJet gratuit, aucun service facturé à l’usage", "Livré"],
            ],
            [72, 116, 249, 62],
            style="cell_small",
        ),
        h2("16.1 Budget de performance"),
        p(
            "Le budget est un critère de recette : une livraison qui ajoute plus de 500 Ko "
            "compressés doit être justifiée. La mesure se fait sur les fichiers réellement servis, "
            "pas sur le dossier de build. Les images distantes sont servies par Wikimedia aux "
            "largeurs 250, 500, 960 et 1280 px, avec la variante la plus proche sans agrandissement.",
        ),
        h2("16.2 Journalisation et supervision"),
        table(
            ["Sujet", "État actuel", "Cible"],
            [
                ["Erreurs applicatives", "Journaux Laravel, APP_DEBUG=false en production", "Alerte sur erreur 500 répétée"],
                ["Disponibilité", "Page /health", "Sonde externe toutes les 5 minutes"],
                ["Performance", "Non instrumentée", "Mesure du p95 sur les routes principales"],
                ["Audience", "Aucun traceur", "Comptage agrégé, sans cookie, si besoin"],
            ],
            [110, 200, 189],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 17. Sécurité
    # ------------------------------------------------------------------
    story += [
        h1("17. Sécurité"),
        p(
            "La revue complète figure dans docs/SECURITE.md. Le tableau reprend les menaces et "
            "l’état vérifié en production le 28 novembre 2026.",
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
                ["Fuite de secrets", ".env hors dépôt et hors racine web ; configuration en cache", "Vérifié"],
                ["Clickjacking", "CSP bloquante, X-Frame-Options SAMEORIGIN", "Vérifié"],
                ["Contenu mixte", "HTTPS forcé, HSTS un an", "Vérifié"],
                ["Dépendances vulnérables", "Dependabot, composer audit en CI", "Vérifié"],
                ["Perte de données", "Sauvegarde quotidienne, restauration testée", "Vérifié"],
            ],
            [128, 300, 71],
            style="cell_small",
        ),
        h2("17.1 Jetons et sessions"),
        table(
            ["Élément", "Règle"],
            [
                ["Jeton d’API", "64 caractères aléatoires ; seul le SHA-256 est stocké ; 60 jours ; supprimé à la déconnexion et à la suspension."],
                ["Lien de vérification", "32 octets ou plus, haché, usage unique, expiration."],
                ["Lien de réinitialisation", "Usage unique ; toute demande précédente devient inutilisable."],
                ["Session du panneau", "Cookie HttpOnly, Secure, SameSite=Lax ; jeton CSRF conservé pour les formulaires."],
                ["Séparation", "Deux mécanismes distincts : la session du panneau n’ouvre pas l’API, et réciproquement."],
            ],
            [128, 371],
            style="cell_small",
        ),
        h2("17.2 Politique de sécurité de contenu"),
        p(
            "La politique est servie en mode bloquant. Elle autorise uniquement l’origine du site, "
            "les images de Wikimedia (upload et thumb) et les schémas data: et blob: nécessaires au "
            "moteur Flutter. Aucun script en ligne, aucun hôte de police tiers, aucun CDN de "
            "ressources n’est autorisé.",
        ),
        code_block(
            [
                "default-src 'self'; script-src 'self' 'wasm-unsafe-eval';",
                "style-src 'self' 'unsafe-inline';",
                "img-src 'self' data: blob: https://upload.wikimedia.org https://thumb.wikimedia.org;",
                "font-src 'self' data:; connect-src 'self' https://upload.wikimedia.org https://thumb.wikimedia.org;",
                "media-src 'self' blob:; worker-src 'self' blob:; frame-ancestors 'self';",
                "base-uri 'self'; form-action 'self'; object-src 'none'",
            ]
        ),
        spacer(6),
        callout(
            "Points encore ouverts avant une bêta publique",
            "Suppression de compte en libre-service, identité nominative du responsable de "
            "publication, déclaration ARTCI à valider avec un juriste, copie hors-site des "
            "sauvegardes (le code existe, le seau n’est pas ouvert), supervision de la "
            "disponibilité.",
            tint=SUBTLE,
            bar=TERRACOTTA,
        ),
    ]

    # ------------------------------------------------------------------
    # 18. Accessibilité
    # ------------------------------------------------------------------
    story += [
        h1("18. Accessibilité et confort de lecture"),
        p(
            "La cible est WCAG 2.2 niveau AA sur les parcours clés : accueil, recherche, article, "
            "connexion et écriture d’un brouillon. Aucun audit externe n’a encore été mené : l’état "
            "ci-dessous décrit ce qui est implémenté et testé, pas une certification.",
        ),
        table(
            ["Critère", "Niveau", "Mise en œuvre", "État"],
            [
                ["1.1.1 Contenu non textuel", "A", "Texte alternatif obligatoire sur les images d’article ; emblème décoratif exclu de la sémantique", "Livré"],
                ["1.3.1 Information et relations", "A", "Titres hiérarchisés, listes, tableaux de données, libellés associés", "Livré"],
                ["1.4.3 Contraste (texte)", "AA", "Encre sur ivoire et blanc sur vert au-delà de 4,5 : 1", "Livré"],
                ["1.4.4 Redimensionnement", "AA", "Taille de 86 % à 149 %, sans perte de contenu", "Livré"],
                ["1.4.10 Redistribution", "AA", "Aucun défilement horizontal à 320 px", "À vérifier"],
                ["2.1.1 Clavier", "A", "Navigation complète au clavier, focus visible", "Livré"],
                ["2.4.3 Ordre de focus", "A", "Ordre de lecture naturel, pas de piège de focus", "Livré"],
                ["2.4.7 Focus visible", "AA", "Contour vert de 1,6 px sur les champs et boutons", "Livré"],
                ["2.2.2 Mettre en pause", "A", "Bandeau animé figé si le système réduit les animations", "Livré"],
                ["3.3.1 Identification des erreurs", "A", "Message sous le champ, avec le nom du champ", "Livré"],
                ["3.3.3 Suggestion d’erreur", "AA", "Message qui dit quoi corriger (« au moins 10 caractères »)", "Livré"],
                ["4.1.2 Nom, rôle, valeur", "A", "Libellés et rôles fournis par les composants Material", "Partiel"],
            ],
            [150, 44, 246, 59],
            style="cell_small",
        ),
        h2("18.1 Réglages de lecture"),
        table(
            ["Réglage", "Valeurs", "Conservation"],
            [
                ["Thème", "Papier, sépia, nuit", "Sur l’appareil, sans compte"],
                ["Taille du texte", "86 % à 149 %, pas de 10 %", "Sur l’appareil"],
                ["Mode lecture seule", "Masque menu et pied de page", "Sur l’appareil"],
                ["Mouvement", "Suit le réglage système", "Non stocké"],
            ],
            [130, 220, 149],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 19. Recette
    # ------------------------------------------------------------------
    story += [
        h1("19. Recette et critères d’acceptation"),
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
                ["Vérifié et documenté", "Contrôles de qualité passés, journal et contexte mis à jour dans le même commit.", "Commandes de la CI, entrée dans docs/SUIVI_DEVELOPPEMENT.md."],
            ],
            [96, 240, 163],
        ),
        h2("19.1 Contrôles exécutés avant chaque livraison"),
        table(
            ["Commande", "Ce qu’elle garantit"],
            [
                ["cd backend && composer test", "301 tests Pest, 6 423 assertions : workflow, permissions, validation, API, courriels."],
                ["cd backend && composer format:check", "Style PHP conforme (Pint), sans réécriture implicite."],
                ["cd backend && composer analyse", "Analyse statique Larastan, aucune erreur."],
                ["cd app && dart format --set-exit-if-changed lib test", "Formatage Dart exact, sans dérive."],
                ["cd app && flutter analyze", "Aucun avertissement d’analyse."],
                ["cd app && flutter test", "96 tests de widgets et de parcours."],
            ],
            [252, CONTENT_W - 252],
            style="cell_small",
        ),
        h2("19.2 Priorités de test"),
        table(
            ["Priorité", "Ce qui est couvert", "Exemples"],
            [
                ["1. Permissions", "Un rôle ne peut pas faire ce qu’un autre peut", "Contributeur refusé à la publication ; administrateur seul à supprimer"],
                ["2. Workflow", "Chaque transition, ses statuts et ses rôles", "Révision sans commentaire refusée ; publication sans source refusée"],
                ["3. Validation", "Bornes et messages par champ", "Mot de passe court, résumé long, date future"],
                ["4. Parcours", "Écrans et navigation réelle", "Écrire, déposer, lire l’historique, se connecter"],
                ["5. Intégrité", "Auteur, date, version, journal", "Une transition écrit une ligne et une version"],
            ],
            [96, 210, 193],
            style="cell_small",
        ),
        h2("19.3 Scénarios d’acceptation"),
        table(
            ["Réf.", "Étant donné", "Quand", "Alors"],
            [
                ["AC-01", "un article publié avec trois sources", "le lecteur l’ouvre", "les trois notes et la bibliothèque sont visibles, la date est affichée"],
                ["AC-02", "un article déposé sans source", "un éditeur tente de le publier", "la publication est refusée avec SOURCES_REQUIRED"],
                ["AC-03", "un brouillon ouvert dans deux onglets", "le second onglet enregistre", "409 VERSION_CONFLICT, aucune donnée écrasée"],
                ["AC-04", "un compte suspendu avec un jeton valide", "il appelle /auth/me", "403 ACCOUNT_SUSPENDED, le jeton est révoqué"],
                ["AC-05", "un compte connu et un compte inconnu", "chacun demande un lien de réinitialisation", "la réponse est identique, seul le compte connu reçoit un courriel"],
                ["AC-06", "une image sans texte alternatif", "un éditeur enregistre l’article", "422 sur cover_image_alt, l’article n’est pas enregistré"],
                ["AC-07", "une source qui pointe l’accueil d’un site", "un éditeur publie", "REFERENCE_HOME_PAGE, rien n’est publié"],
                ["AC-08", "un article renommé et déclaré", "le lecteur ouvre l’ancienne adresse", "301 vers la nouvelle adresse, si elle est publiée"],
            ],
            [38, 150, 160, 151],
            style="cell_small",
        ),
        h2("19.4 Preuves par exigence"),
        p(
            "Chaque ligne de la section 9 nomme sa preuve : un fichier de test backend, un test de "
            "widgets, ou un contrôle de production. Une exigence dont la preuve manque est "
            "marquée Partiel ou Prévu, jamais Livré.",
        ),
    ]

    # ------------------------------------------------------------------
    # 20. Planning
    # ------------------------------------------------------------------
    story += [
        h1("20. Planning et jalons"),
        table(
            ["Jalon", "Contenu", "Période", "État"],
            [
                ["Sprint 0", "Dépôt, Laravel, Flutter, base distante, intégration continue, guides.", "Novembre 2026", "Livré"],
                ["Sprint 1", "Comptes lecteurs, vérification, réinitialisation, rôles.", "Novembre 2026", "Livré"],
                ["Panneau éditorial", "Tableau de bord, articles, transitions, catégories, étiquettes, utilisateurs, messages.", "Novembre à décembre 2026", "Livré"],
                ["Sprint 2", "Éditeur de brouillon dans l’application, sauvegarde, dépôt en relecture.", "Novembre à décembre 2026", "Livré"],
                ["Contenus sourcés", "Statistiques, recensement, climat, lieux, récits, frise, sources, presse datée.", "Novembre à décembre 2026", "Livré"],
                ["Comptes, étape 2", "Changement d’adresse, secours administrateur, notifications, historique.", "Décembre 2026", "Livré"],
                ["Sprint 3", "Contributions et discussions, propositions de modification.", "2027", "Prévu"],
                ["V1", "Recherche plein texte, médias, restauration de version, 2FA, suppression de compte.", "2027", "Prévu"],
                ["V2", "Android publié, multilingue, hors-ligne partiel.", "2028", "Étudié"],
            ],
            [90, 246, 102, 61],
            style="cell_small",
        ),
        h2("20.1 Ordre recommandé pour la suite"),
        *numbered(
            [
                "Ouvrir la copie hors-site des sauvegardes et la tester : c’est le risque le plus grave encore ouvert.",
                "Instrumenter la disponibilité et le temps de réponse avant d’annoncer une cible.",
                "Reprendre la campagne de jalons de presse, type par type, avant d’élargir la garde.",
                "Traiter la suppression de compte en libre-service et l’identité du responsable de publication avant une bêta.",
                "Ouvrir l’éditeur riche, puis les médias téléversés, sans changer le format stocké.",
            ]
        ),
    ]

    # ------------------------------------------------------------------
    # 21. Risques
    # ------------------------------------------------------------------
    story += [
        h1("21. Risques"),
        table(
            ["ID", "Risque", "Impact", "Réduction", "Signal"],
            [
                ["R-01", "Dépendance à une seule personne", "Fort", "Documentation de contexte, tests, procédures", "Aucun commit pendant deux semaines"],
                ["R-02", "Qualité ou volume de contenu insuffisant", "Fort", "Sources obligatoires, workflow, gardes", "Articles refusés en relecture"],
                ["R-03", "Limites de l’hébergement mutualisé", "Moyen", "Compression, cache, mesure du poids", "Erreurs 500 sur import ou téléversement"],
                ["R-04", "Panne ou perte de données", "Fort", "Sauvegarde quotidienne, restauration testée", "Échec de sauvegarde"],
                ["R-05", "Intrusion ou abus", "Moyen", "En-têtes, plafonds, permissions, audit", "Pic de 429 ou d’erreurs 403"],
                ["R-06", "Dépendance vulnérable", "Faible", "Dependabot, composer audit", "Avis de sécurité"],
                ["R-07", "Vandalisme ou conflit d’édition", "Faible", "Rôles, relecture, versions, journal", "Révisions demandées répétées"],
                ["R-08", "Non-conformité légale", "Moyen", "Pages légales, déclaration ARTCI à instruire", "Demande d’une personne"],
                ["R-09", "Mauvaise indexation d’une application web", "Moyen", "Pages pré-rendues, sitemap, JSON-LD", "Pages absentes de l’index"],
                ["R-10", "Épuisement du quota de courriels", "Faible", "Plan gratuit suffisant, journalisation en développement", "Erreurs SMTP 429"],
            ],
            [34, 160, 46, 146, 113],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 22. Exploitation
    # ------------------------------------------------------------------
    story += [
        h1("22. Exploitation et maintenance"),
        h2("22.1 Procédure de déploiement"),
        table(
            ["Étape", "Commande ou action", "Contrôle"],
            [
                ["1. Code", "git pull --ff-only sur le serveur", "Le commit attendu est en tête"],
                ["2. Dépendances", "composer install --no-dev --optimize-autoloader", "Aucune erreur, autoload reconstruit"],
                ["3. Schéma", "php artisan migrate --force", "Aucune migration en attente après coup"],
                ["4. Caches", "config:cache, route:cache, view:cache", "Le site répond"],
                ["5. Site web", "Build Flutter, précompression, envoi vers public/", "Empreintes des .br identiques au build"],
                ["6. Contrôle", "Page /health, article témoin, en-têtes HTTP", "200, contenu attendu, cinq en-têtes"],
            ],
            [62, 250, 187],
            style="cell_small",
        ),
        h2("22.2 Sauvegarde et restauration"),
        table(
            ["Sujet", "Règle"],
            [
                ["Fréquence", "Quotidienne, automatique, base et fichiers."],
                ["Rétention", "Trois jours chez l’hébergeur sur l’offre actuelle."],
                ["Copie hors-site", "Code livré (backup:offsite) ; aucun seau ouvert à ce jour."],
                ["Restauration", "Testée dans la base de développement ; à refaire chaque trimestre."],
                ["Purge", "Jetons expirés, liens consommés, articles supprimés depuis 90 jours."],
            ],
            [130, 369],
            style="cell_small",
        ),
        h2("22.3 Routine"),
        table(
            ["Tâche", "Fréquence", "Moyen"],
            [
                ["Sauvegarde de la base et des fichiers", "Quotidienne", "Tâche de l’hébergeur"],
                ["Restauration de contrôle", "Trimestrielle", "Base de développement"],
                ["Mise à jour des dépendances", "Mensuelle et sur alerte", "Dependabot, composer audit, flutter pub outdated"],
                ["Déploiement", "À chaque livraison", "Procédure ci-dessus"],
                ["Surveillance", "Ponctuelle", "/health, journaux, article témoin"],
                ["Revue des messages de contact", "Hebdomadaire", "File du panneau"],
            ],
            [160, 110, 229],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 23. Coûts
    # ------------------------------------------------------------------
    story += [
        h1("23. Coûts d’exploitation"),
        table(
            ["Poste", "Nature", "Commentaire"],
            [
                ["Hébergement", "Abonnement mensuel fixe", "Site, base, courriels, sauvegardes, HTTPS et SSH inclus."],
                ["Nom de domaine", "Annuel", "Adresse publique du projet."],
                ["Courriels", "Plan gratuit Mailjet", "6 000 courriels par mois, 200 par jour ; suffisant pour les comptes et notifications."],
                ["Stockage hors-site", "Optionnel, à l’usage", "Sauvegardes ; seau non ouvert à ce jour."],
                ["Outils de développement", "Gratuits", "Git, Flutter, PHP, Composer, GitHub Actions."],
            ],
            [120, 130, 249],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Aucun service n’est facturé à la requête. Le coût reste fixe et prévisible, ce qui "
            "protège le projet d’un pic de trafic ou d’une facture surprise. Les montants exacts "
            "figurent sur la facture de l’hébergeur et ne sont pas reproduits ici.",
            "small",
        ),
    ]

    # ------------------------------------------------------------------
    # 24. Juridique
    # ------------------------------------------------------------------
    story += [
        h1("24. Cadre juridique et licences"),
        table(
            ["Sujet", "Règle appliquée", "État"],
            [
                ["Code source", "Licence MIT (fichier LICENSE).", "Livré"],
                ["Textes", "CC BY-SA 4.0 : réutilisation libre avec attribution et partage à l’identique.", "Annoncé sur le site"],
                ["Images", "Licence propre conservée ; auteur, licence et page d’origine affichés.", "Livré"],
                ["Données du pays", "Sources citées avec leur licence (Licence Ouverte, CC BY 4.0 pour ERA5).", "Livré"],
                ["Données personnelles", "Nom, adresse, mot de passe haché, journal des actions ; aucune donnée de navigation.", "Documenté"],
                ["Droits des personnes", "Accès, rectification et suppression sur demande ; libre-service en V1.", "Partiel"],
                ["Mentions légales", "Éditeur, hébergeur, responsabilité des contenus.", "En ligne, identité nominative à compléter"],
                ["Déclaration ARTCI", "Obligation à instruire avec un juriste.", "À faire"],
            ],
            [140, 300, 59],
            style="cell_small",
        ),
        spacer(6),
        p(
            "Le site publie des informations sur des personnes réelles. Toute demande de "
            "rectification ou de retrait passe par le formulaire de contact et doit être traitée "
            "avec une trace écrite. Une erreur signalée est vérifiée puis corrigée ; la version "
            "antérieure reste dans l’historique de rédaction.",
            "small",
        ),
    ]

    # ------------------------------------------------------------------
    # 25. Gouvernance
    # ------------------------------------------------------------------
    story += [
        h1("25. Gouvernance documentaire"),
        table(
            ["Document", "Rôle", "Quand il change"],
            [
                ["IVOIREPEDIA_CONTEXT.md", "Source de vérité opérationnelle : stack, décisions, modèle, API, backlog.", "À chaque décision d’architecture."],
                ["IP-CDC-02 (ce document)", "Périmètre, exigences, recette.", "À chaque changement de périmètre ou de jalon."],
                ["IP-STK-02", "Architecture, outillage, exploitation, coûts.", "À chaque changement de version ou de service."],
                ["IP-CHG-01", "Identité visuelle et composants.", "À chaque évolution de la marque ou de l’interface."],
                ["docs/SUIVI_DEVELOPPEMENT.md", "Journal des séances : fait, vérifié, reste.", "À chaque séance."],
            ],
            [150, 240, 109],
            style="cell_small",
        ),
        h2("25.1 Règles de changement"),
        *bullets(
            [
                "Un changement de périmètre met à jour ce document et le backlog du contexte dans la même livraison.",
                "Une décision d’architecture nouvelle s’ajoute sous forme d’ADR, jamais en modifiant un ADR existant.",
                "Une exigence ne passe à « Livré » qu’avec sa preuve ; sinon elle reste « Partiel ».",
                "Les commits suivent Conventional Commits en anglais ; une livraison traite un seul sujet.",
            ]
        ),
        h2("25.2 Responsabilités"),
        table(
            ["Rôle", "Qui", "Décide de"],
            [
                ["Maîtrise d’ouvrage", "Propriétaire du site", "Périmètre, priorités, publication"],
                ["Développement", "Une personne", "Mise en œuvre, tests, déploiement"],
                ["Édition", "Éditeurs et administrateurs", "Contenu, relecture, comptes"],
                ["Conseil", "Relecteurs externes", "Avis sur les contenus sensibles"],
            ],
            [130, 160, 209],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # 26. Glossaire
    # ------------------------------------------------------------------
    story += [
        h1("26. Glossaire"),
        table(
            ["Terme", "Définition"],
            [
                ["API REST", "Interface HTTP qui échange du JSON ; sert l’application et les pages pré-rendues."],
                ["ADR", "Note de décision d’architecture, numérotée et conservée."],
                ["Brouillon", "Article non soumis, modifiable par son auteur."],
                ["CSP", "Politique de sécurité de contenu : liste ce que le navigateur peut charger."],
                ["Delta", "Format JSON décrivant un texte structuré, produit par l’éditeur Quill."],
                ["Infobox", "Encadré de données structurées, propre à chaque type d’article."],
                ["Jeton porteur", "Chaîne secrète qui identifie une personne connectée ; révocable et expirante."],
                ["Jalon de presse", "Référence de presse datée, avec journal, page, archive et citation courte."],
                ["Lock version", "Numéro de version d’une ligne, utilisé pour détecter deux écritures concurrentes."],
                ["Migration", "Fichier versionné qui décrit une évolution du schéma de base."],
                ["Panneau", "Interface d’administration sur /admin, réservée aux contributeurs et au-dessus."],
                ["Policy", "Classe Laravel qui décide si une personne a le droit d’agir sur une ressource."],
                ["Pré-rendu", "Page HTML complète générée côté serveur pour les moteurs et le partage."],
                ["RGPH", "Recensement général de la population et de l’habitat, édition 2021."],
                ["Slug", "Identifiant lisible d’une page dans l’adresse, sans accent."],
                ["Statut", "Position d’un article dans le workflow éditorial."],
                ["Version", "Copie immuable du contenu d’un article à un jalon, avec empreinte SHA-256."],
                ["WCAG", "Règles internationales d’accessibilité des contenus web."],
                ["YAGNI", "Ne pas construire une fonction avant d’en avoir besoin."],
            ],
            [104, CONTENT_W - 104],
            style="cell_small",
        ),
    ]

    # ------------------------------------------------------------------
    # Annexes
    # ------------------------------------------------------------------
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
                ["backend/app/Http/Controllers/", "Contrôleurs d’API (Api/V1), panneau (Admin), pages pré-rendues (Site)."],
                ["backend/app/Http/Requests/", "Validation d’entrée, par usage."],
                ["backend/database/migrations/", "Schéma versionné, source d’exécution."],
                ["backend/database/data/", "Données figées et sourcées : recensement, climat, récits, redirections."],
                ["backend/resources/views/admin/", "Écrans du panneau éditorial."],
                ["backend/tests/", "Tests Pest : Feature et Unit."],
                ["app/test/", "Tests flutter_test des écrans et parcours."],
                ["docs/", "Cahier des charges, stack, charte, installation, déploiement, sécurité, suivi."],
                ["tools/", "Scripts : build web, précompression, sauvegarde, vérification, documents PDF."],
                [".github/workflows/ci.yml", "Intégration continue : deux tâches, backend et Flutter."],
            ],
            [188, 311],
            style="cell_small",
        ),
        spacer(10),
        h1("Annexe B. Variables d’environnement"),
        table(
            ["Variable", "Rôle"],
            [
                ["APP_ENV, APP_URL, APP_KEY", "Environnement, adresse publique, clé de chiffrement."],
                ["DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD", "Connexion MariaDB (développement ou production)."],
                ["FRONTEND_URL, SANCTUM_STATEFUL_DOMAINS", "Origines autorisées en développement local."],
                ["ALLOW_SELF_REVIEW", "Autorise un administrateur à relire son propre article (phase solo)."],
                ["MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS", "Relais SMTP Mailjet et adresse d’expédition."],
                ["BACKUP_OFFSITE_DISK", "Seau compatible S3 pour la copie hors-site ; vide tant qu’il n’est pas ouvert."],
            ],
            [286, 213],
            style="cell_small",
        ),
    ]

    story += [
        PageBreak(),
        h1("Annexe C. Catalogue des erreurs"),
        table(
            ["Code", "HTTP", "Sens", "Où"],
            [
                ["UNAUTHENTICATED", "401", "Jeton absent, invalide ou expiré", "Routes sous auth.token, /auth/me"],
                ["INVALID_CREDENTIALS", "422", "Adresse ou mot de passe incorrect", "POST /auth/login"],
                ["ACCOUNT_SUSPENDED", "403", "Compte suspendu", "Connexion et routes authentifiées"],
                ["INVALID_VERIFICATION_TOKEN", "422", "Lien de vérification invalide, expiré ou déjà utilisé", "POST /auth/email/verify"],
                ["INVALID_RESET_TOKEN", "422", "Lien de réinitialisation invalide ou consommé", "POST /auth/reset-password"],
                ["EMAIL_CHANGE_REFUSED", "422", "Adresse prise, mot de passe faux ou demande trop rapprochée", "POST /auth/email/change"],
                ["INVALID_CHANGE_TOKEN", "422", "Lien de changement invalide ou consommé", "POST /auth/email/change/confirm"],
                ["NOT_FOUND", "404", "Article, lieu ou ressource inexistante ou non publiée", "Articles, lieux, aléatoire"],
                ["VALIDATION_ERROR", "422", "Un ou plusieurs champs sont invalides", "Toute écriture"],
                ["VERSION_CONFLICT", "409", "La version envoyée n’est plus la version courante", "PATCH et dépôt de brouillon"],
                ["WORKFLOW_REFUSED", "422", "Transition refusée par la règle métier", "Dépôt de brouillon, panneau"],
                ["FORBIDDEN", "403", "Rôle insuffisant ou auteur non autorisé", "Policies, workflow"],
                ["SOURCES_REQUIRED", "422", "Publication sans référence", "ArticleService"],
                ["ALT_REQUIRED", "422", "Image sans texte alternatif", "ArticleService"],
                ["REFERENCE_HOME_PAGE", "422", "Source qui pointe une page d’accueil", "ArticleService"],
                ["IMAGE_SOURCE_HOME_PAGE", "422", "Page source d’image qui pointe une accueil", "ArticleService"],
                ["PRESS_COVERAGE_REQUIRED", "422", "Jalons de presse insuffisants pour ce type", "ArticleService"],
                ["COMMENT_REQUIRED", "422", "Demande de révision sans commentaire", "Workflow"],
                ["INCOMPLETE", "422", "Titre ou résumé manquant à la publication", "ArticleService"],
                ["429", "429", "Trop de requêtes sur une route plafonnée", "Comptes, contact, recherche"],
            ],
            [172, 40, 198, 89],
            style="cell_small",
        ),
        spacer(10),
        h1("Annexe D. Volumes et état du contenu"),
        table(
            ["Élément", "Volume", "Remarque"],
            [
                ["Articles publiés", "492", "403 biographies, 54 territoires, 30 sujets, 5 institutions"],
                ["Références citées", "656", "Aucune ne pointe l’accueil d’un site depuis l’audit du 2 décembre 2026"],
                ["Jalons de presse", "33 sur 10 fiches", "Campagne en cours ; garde active pour les institutions"],
                ["Divisions du recensement", "14 districts, 31 régions, 40 villes, 80 localités", "RGPH 2021"],
                ["Villes avec climatologie", "6", "Normales 1991-2020"],
                ["Récits", "11", "Sourcés et datés"],
                ["Comptes", "1 administrateur", "Aucun contributeur externe à ce jour"],
                ["Tests", "301 backend (6 423 assertions), 96 Flutter", "Suites exécutées avant chaque livraison"],
            ],
            [140, 190, 169],
            style="cell_small",
        ),
        spacer(10),
        callout(
            "Fin du document",
            "Ce cahier des charges décrit un produit en service, pas une intention. Toute personne "
            "qui doute d’une exigence peut la rejouer : la section 19 indique les commandes, les "
            "scénarios et les preuves.",
        ),
    ]

    render_document(doc, cfg, story, target)
    return target


if __name__ == "__main__":
    print(build_cdc())
