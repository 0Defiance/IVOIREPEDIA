# IVOIREPEDIA — Fichier de contexte (équipe dev + assistants IA)

> **À placer à la racine du dépôt.** Peut être renommé `CONTEXT.md`, `CLAUDE.md` ou `AGENTS.md` selon l'outil IA utilisé.
> Dernière mise à jour : 1er janvier 2027 · Statut : **en ligne, développement solo** — Sprints 0 et 1 réalisés, panneau éditorial `/admin` en service, contenu publié ; Sprint 2 (éditeur dans l'app) en cours

---

## 0. Comment utiliser ce fichier

**Si tu es un développeur humain** : lis les sections 1 à 6 (30 min), puis va directement à la section 14 (backlog) pour trouver ta première tâche.

**Si tu es une IA (assistant de code)** : ce fichier est ta source de vérité. Lis la section 0.1 ci-dessous avant toute réponse, puis les sections 4 à 12 avant d'écrire du code.

### 0.1 TL;DR pour les IA

| Sujet | Règle |
|---|---|
| Projet | Encyclopédie web libre dédiée à la Côte d'Ivoire (articles structurés, validés par des éditeurs, versionnés). |
| Équipe actuelle | **1 seul développeur, niveau junior/intermédiaire en progression.** Pas encore de contributeurs externes. |
| Stack MVP | **Flutter** (`app/` : web d'abord, Android ensuite) + **Laravel** (`backend/` : API REST `/api/v1` + panneau éditorial maison sur `/admin`, en Blade) + **MySQL hébergé sur Alwaysdata** (dev et production) + **Mailjet** pour les emails. **Rien d'autre sans ADR.** |
| Architecture | **Monolithe modulaire** : un seul dépôt, un seul backend Laravel, une seule base. Pas de microservices. |
| Périmètre | **MVP uniquement** (section 3). Ne jamais implémenter une fonctionnalité V1/V2 sans demande explicite. |
| Langue | Code, commits, noms de variables et tables : **anglais**. Interface utilisateur et docs : **français**. |
| Pédagogie | Le dev est en apprentissage : **explique chaque terme technique en une phrase**, propose de petits changements (diffs courts), justifie tes choix. |
| Sécurité | Valider toute entrée côté serveur (Laravel `FormRequest`), vérifier les permissions côté serveur (Policies), ne jamais faire confiance au client (section 13). |
| Logique métier | Dans `backend/app/Services/*`, **jamais** dans les contrôleurs Laravel ni dans les widgets Flutter. |
| En cas de doute | Pose **une** question de clarification plutôt que d'inventer. Signale toute divergence avec ce fichier. |

---

## 1. Présentation du projet

**IVOIREPEDIA** est une encyclopédie numérique libre et open source consacrée exclusivement à la documentation, la structuration et la valorisation du savoir ivoirien : histoire, géographie, personnalités, institutions, langues, culture, économie, patrimoine.

**Devise officielle** (17 novembre 2026) : « Ivoirepedia, l’encyclopédie libre de la Côte d’Ivoire ». Elle sert de titre à l’onglet du navigateur, de signature de la marque et de mention de source dans les exports.

### 1.1 Problème résolu
- Savoir ivoirien dispersé, peu sourcé, souvent rédigé depuis un regard extérieur.
- Pas de modèle de données unifié pour les biographies, régions, institutions.
- Peu de traçabilité éditoriale (qui a écrit quoi, sur quelle source).

### 1.2 Principes directeurs
1. **Fiabilité avant volume** : tout article publié est relu par un éditeur et cite ses sources.
2. **Traçabilité totale** : chaque modification est versionnée et attribuée.
3. **Simplicité technique** : le projet doit rester maintenable par une personne seule.
4. **Ouverture** : code open source, contenu sous licence libre (CC BY-SA 4.0 prévue), API et exports à terme.
5. **Évolutivité maîtrisée** : on prévoit la croissance, on ne la construit pas avant d'en avoir besoin (principe YAGNI).

### 1.3 Public cible
Élèves et étudiants, enseignants, grand public ivoirien, diaspora (priorité 1) ; chercheurs, journalistes, institutions (priorité 2).

---

## 2. Documents de référence et ordre de priorité

| Document | Rôle | Fichier |
|---|---|---|
| **Ce fichier** | Source de vérité opérationnelle | `IVOIREPEDIA_CONTEXT.md` |
| Cahier des charges 2.1 (IP-CDC-02) | Acteurs, périmètre, 63 exigences fonctionnelles (`EF-*`) et 24 non fonctionnelles (`ENF-*`) avec leur preuve, 11 cas d'utilisation, écrans, workflow, dictionnaire de données, contrat d'API, validation, recette, jalons, risques | `docs/CDC_IVOIREPEDIA_v2.pdf` |
| Stack technique (IP-STK-02) | Architecture, versions constatées, dépendances, exploitation, intégration continue, coûts, ADR | `docs/STACK_TECHNIQUE_IVOIREPEDIA_v2.pdf` |
| Charte graphique (IP-CHG-01) | Marque, logo, palette et contrastes, typographie, grille, motifs, composants, accessibilité visuelle | `docs/CHARTE_GRAPHIQUE_IVOIREPEDIA_v1.pdf` |
| Archives 2025 (supplantées) | Cahier des charges et stacks phases 1 et 2 d'origine (XAMPP, VPS Nginx, SMS/USSD) — conservés pour l'histoire du projet | `docs/CDC_Encyclopedie_Inclusive_Ivoirienne.pdf`, `docs/EII_Stack_Technique_Phase1_Local.pdf`, `docs/EII_Stack_Technique_Phase2_Production.pdf` |
| Vision produit | Multilingue, sources orales, géolocalisation, hors-ligne (statuts ✅ 🟡 ❓) | `docs/IVOIREPEDIA_Document_de_Contextualisation.md` |
| Revue de sécurité | En-têtes HTTP servis, checklist du §13 vérifiée en production, ce qui reste ouvert | `docs/SECURITE.md` |
| Répertoire des sources | Où chercher l'information : institutions ivoiriennes, statistiques, patrimoine, archives, recherche, presse, droit, langues, images ; statut de chaque adresse | `docs/SOURCES_INFORMATION.md` |
| Feuille de route | Vers une encyclopédie inclusive complète : comparaison avec Wikipédia, sept phases ordonnées, fonctionnalités, indicateurs, risques | `docs/FEUILLE_DE_ROUTE_ENCYCLOPEDIE_INCLUSIVE.md` |
| Règle de travail | Définition de « fait », vérifications avant commit | `AGENTS.md` |

### 2.1 Divergences connues entre les documents (⚠️ à lire)

Les documents ont été rédigés successivement. **En cas de contradiction, ce fichier fait foi.**

| # | Sujet | Ce que disent les anciens docs | **Décision en vigueur** |
|---|---|---|---|
| D1 | Stack | Vision : NestJS + MongoDB + Elasticsearch + Kubernetes | **MVP : Flutter (`app/`) + Laravel (`backend/`) + MySQL seul** (ADR-001→004, 2 nov. 2026). NestJS / microservices = horizon V2+. |
| D2 | Contenu des articles | Vision : stocké dans MongoDB | **Colonne `JSON` dans MySQL** contenant le Delta de l'éditeur Quill (ADR-003). |
| D3 | Noms des statuts | UML : français (`BROUILLON`, `SOUMIS`…) | **Enums PHP anglais** (`DRAFT`, `SUBMITTED`…), libellés français côté Flutter (ADR-006). |
| D4 | Statut après demande de révision | UML séquence 2.4 : `IN_REVISION` | **`REVISION_REQUESTED`** (section 8). |
| D5 | Versions | UML : une version à chaque sauvegarde | **Une version = un jalon** (soumission, édition d'un article publié, publication, rollback). L'auto-save ne crée pas de version (ADR-005). |
| D6 | Recherche | UML : `LIKE '%terme%'` | MVP : `LIKE` insensible à la casse ; **V1 : full-text MySQL** (`FULLTEXT`, parseur `ngram` si besoin français). |
| D7 | Rôles admin | CDC : Admin Contenu + Admin Technique | **Un seul rôle applicatif `ADMIN`.** « Admin technique » = accès infrastructure (serveur, BDD), pas un rôle en base. |
| D8 | Rôle à l'inscription | CDC : « Lecteur inscrit » | Inscription → `READER`. Promotion en `CONTRIBUTOR` par un `ADMIN`. |
| D9 | Interface | PDFs EII : Blade + Tailwind (Phase 1), PWA Android (Phase 2) | **Flutter Web d'abord, Android ensuite** — une seule base de code pour les deux cibles (ADR-001). Blade/PWA abandonnés. |

> Les PDFs EII de 2025 restent archivés pour l'histoire du projet, mais **ils ne font plus référence** : XAMPP, le VPS Nginx et Sanctum sont abandonnés (ADR-002, ADR-004, ADR-008). La référence est `docs/STACK_TECHNIQUE_IVOIREPEDIA_v2.pdf` (IP-STK-02), avec `docs/CDC_IVOIREPEDIA_v2.pdf` (IP-CDC-02) pour le périmètre et les exigences, et `docs/CHARTE_GRAPHIQUE_IVOIREPEDIA_v1.pdf` (IP-CHG-01) pour l'identité visuelle.

---

## 3. Périmètre

### 3.1 MVP (à construire maintenant)
Site web **Flutter Web** · Inscription / connexion / vérification email / reset mot de passe · Création et édition d'articles (brouillon, auto-save) · Éditeur riche · Catégories, tags · Image de couverture · Références bibliographiques · Soumission → révision → approbation → publication · Historique des versions · Recherche simple · Pages publiques (accueil, article, catégorie, résultats) · Admin minimal (utilisateurs, catégories, file de validation) · SEO de base (pages d'articles pré-rendues pour les robots et sitemap ; les visiteurs gardent l'application, voir §17 R-09).

### 3.2 Hors MVP (ne pas implémenter sans demande)
Elasticsearch / Meilisearch · Publication Android/iOS (le code Flutter est partagé d'emblée ; la cible mobile vient **après validation du web**, cf. ADR-001) · API publique · Multilingue (langues locales) · IA de modération · Cartes interactives · Commentaires · 2FA · OAuth Google/Facebook · Export chercheurs · Temps réel (WebSocket) · Kubernetes · Microservices · Redis (hors rate-limiting).

> Règle : si une demande touche à la section 3.2, **demander confirmation** avant d'écrire du code.

---

## 4. Décisions d'architecture (ADR)

Chaque décision est numérotée. Pour en changer : ouvrir une PR qui ajoute un nouvel ADR dans `docs/adr/` et met à jour ce fichier.

### ADR-001 — Un dépôt, deux applications : Flutter (`app/`) + Laravel monolithe modulaire (`backend/`)
- **Décision** : `app/` Flutter/Dart pour toute l'interface (site web d'abord, Android ensuite) ; `backend/` Laravel pour l'API REST `/api/v1` **et** le panneau d'administration maison sur `/admin` (écrans Blade servis par Laravel, pas de paquet Filament). Une seule base, un seul déploiement backend.
- **Pourquoi** : objectif multiplateforme — une seule base de code pour le web puis Android ; backend et base indépendants des interfaces ; le monolithe limite les composants à installer, surveiller et maintenir pour un dev seul.
- **Risque** : deux langages (Dart, PHP) pour une personne seule → **le backend est l'unique source des règles métier**, l'app n'affiche et n'appelle que l'API ; couplage → respecter la séparation en couches (section 6.2).
- **Sortie** : si un module devient un goulot (recherche, médias), il pourra être extrait en service indépendant.

### ADR-002 — MySQL + Eloquent (hébergé sur Alwaysdata, développement **et** production)
- **Décision** : MySQL comme unique base de données, Eloquent comme ORM, migrations versionnées. **La base de développement est hébergée sur Alwaysdata**, comme celle de production (révision du 3 nov. 2026 : XAMPP et phpMyAdmin locaux sont abandonnés). Deux bases distinctes sur le serveur dédié : `ivoirepedia_dev` et `ivoirepedia_prod`.
- **Pourquoi** : un seul moteur, donc plus d'écart entre le poste et le serveur ; relations fortes (utilisateurs ↔ articles ↔ versions) et transactions ACID indispensables au workflow ; Eloquent = l'ORM intégré à Laravel (traduit le PHP en requêtes SQL).
- **Conséquences** : le développement du backend exige une connexion Internet ; **les tests n'y touchent jamais** (`phpunit.xml` force SQLite en mémoire) ; la création des bases et des utilisateurs passe obligatoirement par le panneau Alwaysdata, qui interdit `CREATE DATABASE` depuis un client tiers. Procédures : `docs/INSTALLATION.md` §1 et `docs/DEPLOIEMENT.md` §2.
- **⚠️ Moteur réel** : Alwaysdata sert **MariaDB** (10.11 / 11.4 / 11.8). Éviter les fonctions propres à un moteur ; consigner la version réelle dans `docs/INSTALLATION.md`.

### ADR-003 — Pas de MongoDB, Elasticsearch ni Meilisearch au MVP
- **Décision** : le contenu riche est stocké en colonne `JSON` de MySQL.
- **Pourquoi** : une seule base à sauvegarder, administrer et apprendre. La recherche utilise `LIKE` au MVP ; full-text MySQL en V1 ; Meilisearch sera réévalué au seuil défini dans le PDF Phase 2 (plusieurs milliers d'articles ou tolérance aux fautes avancée).

### ADR-004 — Laravel Sanctum (session web + jeton révocable Android)
- **Décision** : authentification par email + mot de passe. Côté web (Flutter Web), session par **cookie** (`HttpOnly`, `SameSite=Lax`) ; côté Android plus tard, **jeton personnel révocable** dans `flutter_secure_storage`. Mêmes comptes et rôles pour l'app, l'API et le panneau `/admin`.
- **Pourquoi** : brique officielle de Laravel, évite d'écrire de la cryptographie maison ; un seul système d'authentification pour les trois surfaces.
- **Sécurité** : mots de passe hachés avec `Hash::make()` (bcrypt, ≥ 12 rounds), jamais stockés ni loggés en clair.
- **⚠️ Écart constaté (27 nov. 2026)** : Sanctum n'est pas installé. L'API utilise un modèle maison `ApiToken` (jeton porteur haché, révocable, conservé par l'app dans le stockage du navigateur) et le middleware `AuthenticateApiToken` ; seule la session du panneau `/admin` reste une session Laravel par cookie. Décision à trancher : revenir à Sanctum pour la session web, ou réviser ADR-004.

### ADR-005 — Versionnage par jalons
- **Décision** : le champ `articles.content` (JSON) contient toujours le contenu courant. Une ligne `article_versions` (snapshot immuable) est créée à : soumission, chaque sauvegarde d'un article **publié**, publication, rollback.
- **Pourquoi** : l'auto-save toutes les 60 s créerait des centaines de versions inutiles.
- **Intégrité** : `content_hash` (SHA-256) pour détecter les doublons.

### ADR-006 — Convention de langue
- **Code, schéma BDD, API, commits, branches** : anglais.
- **Interface, messages d'erreur utilisateur, documentation** : français.
- Les enums PHP sont en anglais (`App\Enums\*`) ; les libellés français vivent côté Flutter (`app/lib/`, fichiers de libellés).

### ADR-007 — API REST versionnée `/api/v1` + couche Service
- **Décision** : toute écriture passe par `backend/routes/api.php` → contrôleur `Api/V1` (mince) → `backend/app/Services/*`. Les contrôleurs du panneau `/admin` appellent les **mêmes** Services. Les widgets Flutter lisent et écrivent uniquement via l'API.
- **Pourquoi** : API testable avec Pest, prête pour une future API publique, logique métier isolée ; une action d'administration ne peut pas contourner les règles de statut ni la traçabilité.

### ADR-008 — Hébergement : Alwaysdata (mutualisé), dès le développement
- **Décision (révisée le 3 nov. 2026)** : **Alwaysdata** héberge l'application **dès le développement**, sur un **compte dédié à IVOIREPEDIA**. Un site PHP (`ivoirepedia.alwaysdata.net`), un dossier `~/ivoirepedia/`, des bases MySQL dédiées et un utilisateur MySQL propre. Le compte d'un autre projet n'est jamais réutilisé : son unique adresse gratuite y est déjà prise et les données, quotas et identifiants doivent rester séparés. Le VPS + Nginx du PDF Phase 2 est abandonné pour le MVP.
- **Pourquoi** : arrêter de maintenir un environnement local (XAMPP) qui divergera de la production ; l'hébergeur fournit PHP 8.3+, Composer, MySQL sauvegardé, HTTPS et tâches planifiées ; le coût est celui d'un compte mutualisé unique. Cela supprime le risque R-08 et réduit R-04.
- **Médias** : disque local (`storage/app/public`) au MVP ; stockage objet + CDN (type Cloudflare R2) en Phase 2.
- **Souveraineté** : hébergement hors Côte d'Ivoire (latence ≈ 150 ms acceptable). Rapatriement des données étudié à moyen terme (voir roadmap).
- **Limites assumées** : pas d'accès root, pas de worker permanent, version de PHP réglée au niveau du compte. Procédure et pièges : `docs/DEPLOIEMENT.md`.

### ADR-009 — Emails transactionnels par Mailjet (SMTP)
- **Décision** : Laravel Mail avec le **relais SMTP Mailjet** (`in-v3.mailjet.com`, port 587 en STARTTLS, `MAIL_SCHEME=null`). Identifiant = clé API, mot de passe = clé secrète SMTP **dédiée à IVOIREPEDIA**.
- **Pourquoi** : la vérification d'adresse, la réinitialisation de mot de passe et les notifications éditoriales en dépendent dès le Sprint 1 ; le SMTP évite un paquet supplémentaire (aucun SDK à maintenir) ; le plan gratuit (6 000 emails/mois, 200/jour) couvre le MVP. L'API REST v3 est écartée pour le MVP (YAGNI).
- **Contraintes** : l'adresse d'expédition doit être **validée** dans Mailjet (domaine recommandé, avec SPF/DKIM), sinon l'envoi est refusé en 403. Le domaine et l'adresse d'expédition restent la question ouverte Q3. En développement hors ligne, `MAIL_MAILER=log` évite de consommer le quota.

---

## 5. Stack technique

| Couche | Choix | Rôle |
|---|---|---|
| Interface | Flutter, langage Dart, canal stable | Une base de code : site web d'abord, application Android ensuite |
| Navigation Flutter | `go_router` | Routes nommées, redirections selon l'état de connexion |
| Appels HTTP Flutter | `dio` | API JSON, erreurs centralisées, délais d'attente |
| État de l'interface | Gestion simple par fonctionnalité ; `flutter_riverpod` seulement si besoin confirmé | Éviter une architecture d'état disproportionnée |
| Stockage de session mobile | `flutter_secure_storage` | Jetons Android dans le stockage protégé de l'appareil, jamais en clair |
| Éditeur riche | `flutter_quill` (Delta JSON) — **choix de référence, à confirmer avant le Sprint 2 (Q8)** | Édition structurée ; le Delta JSON est le contenu stocké |
| Backend / API | PHP 8.3+ avec Laravel, monolithe modulaire | API REST `/api/v1` JSON, règles métier testables côté serveur |
| Administration | Panneau maison en Blade sur `/admin` (Laravel, session par cookie) | Utilisateurs, catégories, étiquettes, articles et transitions, messages — accès protégé par rôle et Policy |
| Authentification | Laravel Sanctum | Session cookie pour le web, jeton révocable pour Android |
| Base de données | MySQL/MariaDB hébergé sur **Alwaysdata** — base de dev et base de production distinctes | Stockage relationnel, migrations versionnées |
| Hébergement | **Alwaysdata** : site PHP + SSH, MySQL, HTTPS — compte dédié à IVOIREPEDIA (ADR-008) | Développement et production sur le même moteur (ADR-008) |
| Validation des entrées | Laravel validation (`FormRequest`) | Validation **faisant foi** côté serveur (remplace les schémas Zod) |
| Emails | Laravel Mail via **SMTP Mailjet** (`in-v3.mailjet.com`, port 587) | Vérification email, reset, notifications éditoriales (ADR-009) |
| Médias | Disque local `storage/app/public` (R2 + CDN en Phase 2) | Images de couverture et futures pièces jointes |
| Rate-limiting | `RateLimiter` intégré à Laravel | Anti-brute-force sur login / inscription / reset |
| Tests backend | Pest (tests `Unit` + `Feature`) | Règles métier, permissions, routes HTTP |
| Tests Flutter | `flutter_test` | Widgets critiques et parcours essentiels |
| Qualité | Pint (formatage), Larastan (analyse statique), `flutter analyze` | Style et erreurs détectées avant exécution |
| CI | GitHub Actions — 2 jobs (backend, flutter) | Tests, analyse et build web à chaque PR |
| Gestionnaire de dépendances | Composer (backend), `pub` (Flutter) | Fichiers de verrouillage `composer.lock`, `pubspec.lock` |

**Versions** : utiliser les versions stables courantes à l'initialisation, puis **figer via les lockfiles** (`composer.lock`, `pubspec.lock`). Versions constatées sur ce poste le 3 novembre 2026 : Laravel 13 / PHP 8.3 / Sanctum 4 / Pest 4 (Filament écarté : panneau en Blade) ; Flutter stable récent (Dart ≥ 3.13). **Ne pas copier de numéros de version depuis ce document** — les figer dans `docs/INSTALLATION.md` après exécution réelle.

> **Règle d'ajout de dépendance** : toute nouvelle librairie doit être justifiée dans la PR (besoin, alternatives, taille, maintenance). Préférer le cadre standard (fonctions natives de Laravel, packages `flutter_*`) quand c'est suffisant.

---

## 6. Organisation du code

### 6.1 Arborescence cible

```
ivoirepedia/
├─ app/                      # Flutter/Dart — interface partagée (web puis Android)
│  ├─ lib/
│  │  ├─ main.dart
│  │  └─ src/
│  │     ├─ app.dart          # thème, routes (go_router)
│  │     ├─ core/            # client HTTP (dio), configuration, erreurs communes
│  │     └─ features/
│  │        ├─ auth/           # connexion, inscription, session
│  │        ├─ articles/       # lecture publique, recherche, catégories
│  │        ├─ editor/         # rédaction : éditeur Quill, auto-save
│  │        ├─ editorial/      # file de révision, relecture
│  │        └─ account/        # mes articles, profil
│  ├─ test/                   # tests flutter_test
│  ├─ web/                    # index.html, manifest
│  └─ pubspec.yaml
├─ backend/                   # Laravel — API /api/v1 + panneau /admin (Blade)
│  ├─ app/
│  │  ├─ Enums/               # Role, ArticleStatus, ArticleType… (anglais)
│  │  ├─ Exceptions/          # WorkflowException…
│  │  ├─ Http/
│  │  │  ├─ Controllers/Api/V1/   # contrôleurs minces
│  │  │  └─ Requests/             # validation FormRequest
│  │  ├─ Models/              # modèles Eloquent et relations
│  │  ├─ Policies/            # autorisations par ressource
│  │  └─ Services/            # LOGIQUE MÉTIER (ArticleService, Workflow…)
│  ├─ database/
│  │  ├─ migrations/          # schéma versionné (source de vérité du schéma)
│  │  ├─ seeders/             # catégories de base + admin de dev
│  │  └─ factories/
│  ├─ resources/views/        # écrans Blade : panneau /admin, pages pré-rendues
│  ├─ routes/api.php
│  ├─ storage/                # médias locaux (Phase 1)
│  ├─ tests/{Feature,Unit}/   # tests Pest
│  ├─ .env.example
│  └─ composer.json
├─ docs/                      # adr/, INSTALLATION, SUIVI, documents source
├─ .github/workflows/ci.yml   # créé au Sprint 0
├─ AGENTS.md
└─ IVOIREPEDIA_CONTEXT.md
```

### 6.2 Architecture en couches (règle d'or)

```
Flutter (app/) ──HTTP JSON /api/v1──► routes/api.php ──► Contrôleur ──► Service ──► Eloquent ──► MySQL
                                          │ FormRequest       │ règles métier + Policies
                                          │ Sanctum (session) │ transactions
Panneau /admin (Blade) ──────────────────────────────────► mêmes Services
```

| Couche | Autorisé | Interdit |
|---|---|---|
| Contrôleur `Api/V1` | Recevoir la requête validée (FormRequest), récupérer l'utilisateur Sanctum, appeler un service, renvoyer JSON | Requêtes Eloquent directes, règles métier |
| Service (`app/Services`) | Règles métier, vérification des permissions (Policies), transactions, notifications | Dépendre des objets HTTP (`Request`) ou d'un widget Flutter |
| Model Eloquent | Relations, accès aux données, casts | Règles métier complexes |
| Panneau `/admin` (Blade) | Écrans d'administration qui appellent les Services et les Policies | Contourner les règles de statut ou de traçabilité |
| Widget Flutter | Affichage, état d'UI, appels API via `dio` | Logique métier, accès direct à la base |

---

## 7. Installation locale (onboarding)

> Guides pas-à-pas : `docs/INSTALLATION.md` (poste de travail, base distante) et `docs/DEPLOIEMENT.md` (Alwaysdata + Mailjet). Résumé ici.

### 7.1 Prérequis
**PHP CLI 8.3+**, Composer, Flutter SDK (stable), Git, et un **compte Alwaysdata** pour la base MySQL — plus de MySQL local (ADR-002).

**Leçons tirées du premier montage, à vérifier ici aussi :**
- Laravel 13 exige PHP 8.3+ en CLI ; le PHP livré par XAMPP est en 8.2 et ne doit plus servir.
- Composer peut être installé **hors du PATH** : si `composer --version` échoue alors que `backend/vendor/` existe, appeler `php <chemin>/composer.phar <commande>`.
- La base distante exige une connexion Internet ; les tests n'en dépendent pas (SQLite en mémoire, `phpunit.xml`).

### 7.2 Démarrage

```bash
git clone <url-du-depot> ivoirepedia && cd ivoirepedia

# 1. Base de données — créée dans le panneau Alwaysdata (Databases > MySQL), jamais en SQL :
#    ivoirepedia_dev + utilisateur dédié — cf. docs/DEPLOIEMENT.md §2

# 2. Backend Laravel (terminal 1)
cd backend
composer install
cp .env.example .env             # puis compléter DB_* et MAIL_* (jamais versionné)
php artisan key:generate
php artisan migrate --seed       # tables + catégories + admin de dev
php artisan serve --port 8000    # API /api/v1 + panneau /admin

# 3. Application Flutter (terminal 2)
cd app
flutter pub get
flutter run -d web-server --web-port 8082   # site sur http://127.0.0.1:8082
```

### 7.3 Ports de développement

| Service | Port | Adresse | Rôle |
|---|---:|---|---|
| API Laravel | `8000` | `http://127.0.0.1:8000` | Routes `/api/v1`, sessions Sanctum, panneau `/admin` |
| Flutter Web | `8082` | `http://127.0.0.1:8082` | Site IVOIREPEDIA |
| MySQL Alwaysdata | `3306` | `mysql-ivoirepedia.alwaysdata.net:3306` | Consommée uniquement par Laravel, jamais par Flutter |

Les deux origines (`:8000` et `:8082`) sont distinctes **par conception** : Sanctum, cookies CSRF et CORS doivent autoriser explicitement `127.0.0.1:8082` (`SANCTUM_STATEFUL_DOMAINS` + `config/cors.php` dans `backend/`). En production, servir app, API et `/admin` sous une seule origine HTTPS.

### 7.4 Commandes utiles

| Commande | Effet |
|---|---|
| `php artisan serve --port 8000` | Serveur de développement backend (+ `/admin`) |
| `cd backend && composer test` | Tests Pest (`php artisan test`) |
| `cd backend && composer format:check` / `composer analyse` | Pint (style) / Larastan (statique) |
| `php artisan migrate` / `migrate:rollback` | Appliquer / annuler les migrations |
| `php artisan db:seed` | Seed (catégories, admin de dev) |
| `php artisan tinker` | Console d'exploration de la base |
| `flutter run -d web-server --web-port 8082` | Site en développement |
| `flutter analyze` / `flutter test` | Analyse Dart / tests Flutter |
| `flutter build web --release` | Build web de production |

### 7.5 Variables d'environnement (`backend/.env.example`)

```bash
# Application
APP_NAME=IVOIREPEDIA
APP_URL=http://127.0.0.1:8000
APP_ENV=local

# Base de données — hébergée sur Alwaysdata (créée dans le panneau, jamais en SQL)
DB_CONNECTION=mysql
DB_HOST="mysql-ivoirepedia.alwaysdata.net"
DB_PORT=3306
DB_DATABASE="ivoirepedia_dev"
DB_USERNAME="ivoirepedia_app"
DB_PASSWORD=                       # mot de passe choisi dans le panneau, jamais commité

# Origines autorisées pour Sanctum / CORS (Flutter Web)
FRONTEND_URL=http://127.0.0.1:8082
SANCTUM_STATEFUL_DOMAINS=127.0.0.1:8082,localhost:8082

# Phase solo : un ADMIN peut valider ses propres articles (à désactiver dès le 1er éditeur)
ALLOW_SELF_REVIEW=true

# Emails — SMTP Mailjet (ADR-009) ; mettre MAIL_MAILER=log pour travailler hors ligne
MAIL_MAILER=smtp
MAIL_HOST=in-v3.mailjet.com
MAIL_PORT=587
MAIL_SCHEME=null
MAIL_USERNAME=                     # clé API Mailjet
MAIL_PASSWORD=                     # clé secrète SMTP
MAIL_FROM_ADDRESS="no-reply@ivoirepedia.ci"
```

> **Règle** : aucun secret dans le dépôt. `backend/.env` est dans `.gitignore` (seul `.env.example` est versionné). Les mots de passe SQL sont choisis par la personne qui installe et ne figurent jamais dans un commit, un ticket ou une capture.

---

## 8. Modèle de données

### 8.1 Correspondance des noms (documents UML → code)

| UML (français) | Modèle Eloquent | Table MySQL |
|---|---|---|
| Utilisateur | `User` | `users` |
| Article | `Article` | `articles` |
| VersionArticle | `ArticleVersion` | `article_versions` |
| ActionEditoriale | `EditorialAction` | `editorial_actions` |
| Catégorie | `Category` | `categories` |
| Tag | `Tag` | `tags` (+ pivot `article_tag`) |
| Référence | `Reference` | `article_references`* |
| Média | `Media` | `media` |

*\* `references` et `order` sont des **mots réservés MySQL** : tables `article_references` et colonne `position`.*

### 8.2 Schéma MySQL de référence (source d'exécution : `backend/database/migrations/`)

```sql
-- DDL de référence. Les migrations Laravel font foi pour l'historique du schéma.
SET NAMES utf8mb4;

CREATE TABLE users (
  id               CHAR(36)      NOT NULL PRIMARY KEY,        -- UUID
  name             VARCHAR(100)  NOT NULL,
  email            VARCHAR(255)  NOT NULL,
  password_hash    VARCHAR(255)  NOT NULL,                    -- Hash::make (bcrypt)
  role             VARCHAR(20)   NOT NULL DEFAULT 'READER',   -- enum PHP Role
  email_verified_at TIMESTAMP    NULL,
  bio              VARCHAR(500)  NULL,
  avatar_url       VARCHAR(500)  NULL,
  suspended_at     TIMESTAMP     NULL,
  created_at       TIMESTAMP     NULL,
  updated_at       TIMESTAMP     NULL,
  UNIQUE KEY uniq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE verification_tokens (
  id          CHAR(36)     NOT NULL PRIMARY KEY,
  user_id     CHAR(36)     NOT NULL,
  type        VARCHAR(20)  NOT NULL,        -- EMAIL_VERIFY | PASSWORD_RESET | EMAIL_CHANGE
  email       VARCHAR(255) NULL,            -- adresse visée par un EMAIL_CHANGE, nulle sinon
  token_hash  CHAR(64)     NOT NULL,        -- HASH du token, jamais le token brut
  expires_at  TIMESTAMP    NOT NULL,
  used_at     TIMESTAMP    NULL,
  created_at  TIMESTAMP    NULL,
  UNIQUE KEY uniq_tokens_hash (token_hash),
  KEY idx_tokens_user_type (user_id, type),
  CONSTRAINT fk_tokens_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id          CHAR(36)      NOT NULL PRIMARY KEY,
  name        VARCHAR(100)  NOT NULL,
  slug        VARCHAR(120)  NOT NULL,
  description TEXT          NULL,
  position    INT           NOT NULL DEFAULT 0,   -- ex. « order » (mot réservé)
  parent_id   CHAR(36)      NULL,
  created_at  TIMESTAMP     NULL,
  updated_at  TIMESTAMP     NULL,
  UNIQUE KEY uniq_categories_name (name),
  UNIQUE KEY uniq_categories_slug (slug),
  KEY idx_categories_parent (parent_id),
  CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE articles (
  id               CHAR(36)      NOT NULL PRIMARY KEY,
  title            VARCHAR(255)  NOT NULL,
  slug             VARCHAR(255)  NOT NULL,
  summary          VARCHAR(500)  NOT NULL,
  content          JSON          NOT NULL,     -- Delta Quill (source de vérité, ADR-003)
  infobox          JSON          NULL,         -- données structurées selon `type` (cf. 8.3)
  type             VARCHAR(20)   NOT NULL,     -- enum PHP ArticleType
  status           VARCHAR(20)   NOT NULL DEFAULT 'DRAFT',  -- enum PHP ArticleStatus
  cover_image_url  VARCHAR(500)  NULL,
  cover_image_alt  VARCHAR(255)  NULL,         -- OBLIGATOIRE si image (accessibilité, ENF-UX-04)
  lock_version     INT           NOT NULL DEFAULT 0,   -- verrou optimiste (cf. 9.4)
  current_version  INT           NOT NULL DEFAULT 0,   -- dernier numéro d'article_versions
  author_id        CHAR(36)      NOT NULL,
  category_id      CHAR(36)      NOT NULL,
  created_at       TIMESTAMP     NULL,
  updated_at       TIMESTAMP     NULL,
  published_at     TIMESTAMP     NULL,
  deleted_at       TIMESTAMP     NULL,         -- suppression douce (SoftDeletes)
  UNIQUE KEY uniq_articles_slug (slug),
  KEY idx_articles_status_published (status, published_at),
  KEY idx_articles_category (category_id),
  KEY idx_articles_author (author_id),
  CONSTRAINT fk_articles_author   FOREIGN KEY (author_id)   REFERENCES users (id),
  CONSTRAINT fk_articles_category FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE article_versions (
  id           CHAR(36)      NOT NULL PRIMARY KEY,
  article_id   CHAR(36)      NOT NULL,
  number       INT           NOT NULL,
  title        VARCHAR(255)  NOT NULL,
  summary      VARCHAR(500)  NOT NULL,
  content      JSON          NOT NULL,
  content_hash CHAR(64)      NOT NULL,         -- SHA-256 du JSON canonique
  author_id    CHAR(36)      NOT NULL,
  reason       VARCHAR(255)  NULL,
  created_at   TIMESTAMP     NULL,
  UNIQUE KEY uniq_version (article_id, number),
  CONSTRAINT fk_versions_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE,
  CONSTRAINT fk_versions_author  FOREIGN KEY (author_id)  REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tags (
  id         CHAR(36)     NOT NULL PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  slug       VARCHAR(120) NOT NULL,
  created_at TIMESTAMP    NULL,
  updated_at TIMESTAMP    NULL,
  UNIQUE KEY uniq_tags_name (name),
  UNIQUE KEY uniq_tags_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE article_tag (            -- table pivot (relation plusieurs-à-plusieurs)
  article_id CHAR(36) NOT NULL,
  tag_id     CHAR(36) NOT NULL,
  PRIMARY KEY (article_id, tag_id),
  CONSTRAINT fk_pivot_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE,
  CONSTRAINT fk_pivot_tag     FOREIGN KEY (tag_id)     REFERENCES tags (id)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE article_references (     -- « references » est un mot réservé MySQL
  id          CHAR(36)      NOT NULL PRIMARY KEY,
  article_id  CHAR(36)      NOT NULL,
  position    INT           NOT NULL,          -- ex. « order » (mot réservé)
  kind        VARCHAR(10)   NOT NULL DEFAULT 'OTHER',  -- enum PHP ReferenceKind (PRESS | BOOK | REPORT | DATA | OFFICIAL | ARCHIVE | WEB | OTHER)
  authors     VARCHAR(255)  NULL,
  title       VARCHAR(255)  NOT NULL,
  publisher   VARCHAR(255)  NULL,             -- journal pour un jalon de presse
  year        SMALLINT      NULL,
  published_on DATE         NULL,             -- date exacte de parution (jalon de presse)
  page        VARCHAR(20)   NULL,
  url         VARCHAR(500)  NULL,
  archive_url VARCHAR(500)  NULL,             -- copie archivée : facultative
  excerpt     VARCHAR(300)  NULL,             -- courte citation, jamais le texte
  accessed_at DATE          NULL,
  note        TEXT          NULL,
  KEY idx_references_article (article_id, position),
  KEY idx_references_kind (article_id, kind),
  CONSTRAINT fk_references_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE media (
  id         CHAR(36)      NOT NULL PRIMARY KEY,
  article_id CHAR(36)      NOT NULL,
  type       VARCHAR(10)   NOT NULL,           -- enum PHP MediaType (IMAGE | AUDIO)
  path       VARCHAR(500)  NOT NULL,           -- clé de stockage (disque local ; remplace l'ID Cloudinary)
  alt        VARCHAR(255)  NOT NULL,           -- OBLIGATOIRE (accessibilité, ENF-UX-04)
  credit     VARCHAR(255)  NULL,
  license    VARCHAR(100)  NULL,
  size_bytes INT           NULL,
  created_at TIMESTAMP     NULL,
  CONSTRAINT fk_media_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE editorial_actions (      -- append-only : jamais d'UPDATE ni de DELETE
  id          CHAR(36)     NOT NULL PRIMARY KEY,
  article_id  CHAR(36)     NOT NULL,
  actor_id    CHAR(36)     NOT NULL,
  type        VARCHAR(20)  NOT NULL,           -- enum PHP EditorialActionType
  from_status VARCHAR(20)  NULL,
  to_status   VARCHAR(20)  NULL,
  comment     TEXT         NULL,
  created_at  TIMESTAMP    NULL,
  KEY idx_actions_article (article_id, created_at),
  CONSTRAINT fk_actions_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE,
  CONSTRAINT fk_actions_actor   FOREIGN KEY (actor_id)   REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Tables statistiques (séance 14)** — hors périmètre éditorial, alimentées par commande :

| Table | Rôle | Alimentation |
|---|---|---|
| `country_indicators` | Dernière valeur connue d'un indicateur national + provenance (organisme, URL, licence) | `php artisan country:sync-statistics` |
| `country_indicator_points` | Série annuelle d'un indicateur (une ligne par année) | idem |
| `census_divisions` | Districts, régions et villes du RGPH 2021 (population, ménages, taille moyenne) | idem, depuis `database/data/rgph-2021.json` |
| `climate_cities`, `climate_months`, `climate_years` | Normales mensuelles et cumuls annuels 1991-2020 par ville (réanalyse ERA5, CC BY 4.0) | idem, depuis `database/data/climate-normals.json` |
| `history_stories` | Récits de la section « Histoire incroyable », avec leur source datée | `php artisan history:sync-stories`, depuis `database/data/history-stories.php` |

Ces tables sont en **lecture seule** pour l'API publique (`GET /api/v1/statistics`, cache 6 h) ; aucune route d'écriture n'existe. Les données du recensement sont figées dans `backend/database/data/rgph-2021.json`, avec l'URL et la licence du document officiel, pour que l'import soit reproductible sans réseau.

**Règles de données**
- `editorial_actions` est **append-only** : jamais de `update` ni `delete` (hors purge programmée).
- `articles.deleted_at` = suppression douce (trait Laravel `SoftDeletes`). Purge définitive après 90 jours (tâche V1).
- Le `slug` est généré depuis le titre (`Str::slug`, sans accents, minuscules, tirets), suffixé en cas de doublon. Seul un `ADMIN` peut le modifier après publication (les URLs publiées doivent rester stables).
- Quand un slug publié doit malgré tout changer (nom affiché fautif, fiche en doublon), le renommage est déclaré dans `backend/database/data/slug_redirects.php` : `PersonalitiesSeeder` renomme l'article et enregistre la paire dans `article_slug_redirects`, puis `/articles/{ancien}` et `/api/v1/articles/{ancien}` répondent **301** vers la nouvelle adresse (seulement si la cible est publiée). Une URL publiée ne tombe donc jamais en 404 du fait d'un renommage.
- Le rendu se fait **depuis le JSON Delta côté Flutter** : aucun HTML n'est stocké ni injecté (l'ancienne colonne `contentHtml` disparaît avec le changement de stack — voir D9). Si un rendu serveur est ajouté en V1 (SEO), le HTML devra être généré **et sanitisé côté serveur**.
- Recherche V1 : colonne générée ou champ aplatî en texte + index `FULLTEXT` MySQL (parseur `ngram` si la tokenisation française est insuffisante).

### 8.3 Infobox structurée par type d'article (validation Laravel)

```php
// backend/app/Http/Requests/ArticleRequest.php (règles d'infobox par type)
// Un type sans ligne ici n'a pas d'infobox au MVP.
$infoboxRules = [
    'BIOGRAPHY' => [
        'infobox' => ['required', 'array'],
        'infobox.fullName'      => ['required', 'string', 'max:200'],
        'infobox.birthDate'     => ['nullable', 'string', 'max:20'],  // ISO ou partielle : "1905", "1905-10"
        'infobox.birthPlace'    => ['nullable', 'string', 'max:200'],
        'infobox.deathDate'     => ['nullable', 'string', 'max:20'],
        'infobox.deathPlace'    => ['nullable', 'string', 'max:200'],
        'infobox.nationalities' => ['sometimes', 'array', 'max:10'],
        'infobox.nationalities.*' => ['string', 'max:100'],
        'infobox.occupations'   => ['sometimes', 'array', 'max:20'],
        'infobox.occupations.*' => ['string', 'max:100'],
    ],
    'REGION' => [
        'infobox' => ['required', 'array'],
        'infobox.level'          => ['required', \Illuminate\Validation\Rule::in(
            ['DISTRICT', 'REGION', 'DEPARTMENT', 'SUB_PREFECTURE', 'VILLAGE'])],
        'infobox.population'     => ['nullable', 'integer', 'min:0'],
        'infobox.populationYear' => ['nullable', 'integer', 'min:1800', 'max:2100'],
        'infobox.areaKm2'        => ['nullable', 'numeric', 'min:0'],
        'infobox.ethnicGroups'   => ['sometimes', 'array'],
        'infobox.ethnicGroups.*' => ['string', 'max:100'],
        'infobox.languages'      => ['sometimes', 'array'],
        'infobox.languages.*'    => ['string', 'max:100'],
    ],
    'INSTITUTION' => [
        'infobox' => ['required', 'array'],
        'infobox.officialName'  => ['required', 'string', 'max:200'],
        'infobox.acronym'       => ['nullable', 'string', 'max:20'],
        'infobox.institutionType' => ['required', 'string', 'max:100'], // Université, Ministère, ONG…
        'infobox.foundedYear'   => ['nullable', 'integer', 'min:1000', 'max:2100'],
        'infobox.headquarters'  => ['nullable', 'string', 'max:200'],
    ],
    // autres types : infobox absente au MVP
];
```

> La validation serveur (`FormRequest`) est **la référence**. Flutter n'anticipe les erreurs que pour le confort d'usage : il ne doit jamais être la seule barrière.

---

## 9. Workflow éditorial (machine à états)

### 9.1 Diagramme

```
                    ┌──────────────── request_revision ────────────────┐
                    ▼                                                   │
  DRAFT ──submit──► SUBMITTED ──start_review──► IN_REVIEW ──approve──► APPROVED ──publish──► PUBLISHED
    ▲                  ▲                                                                        │  │
    │                  └── (submit après correction) ── REVISION_REQUESTED ◄───────────────────┘  │
    │                                                                    (depuis IN_REVIEW)        │
    │                                                                         archive │            │ restore
    │                                                                                 ▼            │
    └─────────────────────────────── DELETED (ADMIN, depuis n'importe quel état) ◄── ARCHIVED ─────┘
```

### 9.2 Table des transitions (source de vérité)

| Action | De | Vers | Rôles autorisés | Contraintes |
|---|---|---|---|---|
| `submit` | `DRAFT`, `REVISION_REQUESTED` | `SUBMITTED` | CONTRIBUTOR, EDITOR, ADMIN | Seul **l'auteur** ; titre, résumé, contenu non vide, catégorie requis ; crée une `article_versions` |
| `start_review` | `SUBMITTED` | `IN_REVIEW` | EDITOR, ADMIN | Pas l'auteur (sauf `ALLOW_SELF_REVIEW`) |
| `request_revision` | `IN_REVIEW` | `REVISION_REQUESTED` | EDITOR, ADMIN | **Commentaire obligatoire** ; notifie l'auteur |
| `approve` | `IN_REVIEW` | `APPROVED` | EDITOR, ADMIN | — |
| `publish` | `APPROVED` | `PUBLISHED` | EDITOR, ADMIN | Renseigne `published_at` ; crée une version ; (raccourci UI « Approuver et publier » = `approve` + `publish` dans **une** transaction) |
| `archive` | `PUBLISHED` | `ARCHIVED` | EDITOR, ADMIN | — |
| `restore` | `ARCHIVED` | `PUBLISHED` | EDITOR, ADMIN | — |
| `delete` | tout sauf `DELETED` | `DELETED` | ADMIN | Suppression douce (`deleted_at`) |

**Règles d'édition par statut**

| Statut | Qui peut modifier le contenu |
|---|---|
| `DRAFT`, `REVISION_REQUESTED` | L'auteur ; ADMIN |
| `SUBMITTED` | Personne (verrouillé) |
| `IN_REVIEW` | EDITOR / ADMIN (corrections mineures, tracées) |
| `PUBLISHED` | EDITOR / ADMIN uniquement (chaque sauvegarde = nouvelle version + action `EDITED_PUBLISHED`) |
| `ARCHIVED`, `DELETED` | ADMIN |

> Les contributeurs ne peuvent pas modifier directement un article publié au MVP. La « proposition de modification » est une fonctionnalité V1.

### 9.3 Implémentation de référence (`backend/app/Services/Workflow.php`, classe pure)

```php
<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Enums\Role;
use App\Exceptions\WorkflowException;

/**
 * Machine à états du workflow éditorial — classe pure, aucun accès BDD.
 * Règles : cf. CONTEXT §9.2 (source de vérité).
 */
final class Workflow
{
    public const RULES = [
        'submit' => [
            'from' => [ArticleStatus::DRAFT, ArticleStatus::REVISION_REQUESTED],
            'to' => ArticleStatus::SUBMITTED,
            'roles' => [Role::CONTRIBUTOR, Role::EDITOR, Role::ADMIN],
            'authorOnly' => true,
        ],
        'start_review' => [
            'from' => [ArticleStatus::SUBMITTED],
            'to' => ArticleStatus::IN_REVIEW,
            'roles' => [Role::EDITOR, Role::ADMIN],
            'notAuthor' => true,
        ],
        'request_revision' => [
            'from' => [ArticleStatus::IN_REVIEW],
            'to' => ArticleStatus::REVISION_REQUESTED,
            'roles' => [Role::EDITOR, Role::ADMIN],
            'commentRequired' => true,
        ],
        'approve' => [
            'from' => [ArticleStatus::IN_REVIEW],
            'to' => ArticleStatus::APPROVED,
            'roles' => [Role::EDITOR, Role::ADMIN],
        ],
        'publish' => [
            'from' => [ArticleStatus::APPROVED],
            'to' => ArticleStatus::PUBLISHED,
            'roles' => [Role::EDITOR, Role::ADMIN],
        ],
        'archive' => [
            'from' => [ArticleStatus::PUBLISHED],
            'to' => ArticleStatus::ARCHIVED,
            'roles' => [Role::EDITOR, Role::ADMIN],
        ],
        'restore' => [
            'from' => [ArticleStatus::ARCHIVED],
            'to' => ArticleStatus::PUBLISHED,
            'roles' => [Role::EDITOR, Role::ADMIN],
        ],
        'delete' => [
            'from' => [
                ArticleStatus::DRAFT, ArticleStatus::SUBMITTED, ArticleStatus::IN_REVIEW,
                ArticleStatus::REVISION_REQUESTED, ArticleStatus::APPROVED,
                ArticleStatus::PUBLISHED, ArticleStatus::ARCHIVED,
            ],
            'to' => ArticleStatus::DELETED,
            'roles' => [Role::ADMIN],
        ],
    ];

    /**
     * @throws WorkflowException code FORBIDDEN | INVALID_TRANSITION | COMMENT_REQUIRED
     */
    public static function assertTransition(array $args): ArticleStatus
    {
        $rule = self::RULES[$args['action']];

        if (!in_array($args['actorRole'], $rule['roles'], true)) {
            throw new WorkflowException('FORBIDDEN', 'Rôle insuffisant.');
        }
        if (!in_array($args['status'], $rule['from'], true)) {
            throw new WorkflowException(
                'INVALID_TRANSITION',
                "Impossible de faire « {$args['action']} » depuis le statut {$args['status']->value}."
            );
        }
        if (($rule['authorOnly'] ?? false) && $args['actorId'] !== $args['authorId']) {
            throw new WorkflowException('FORBIDDEN', "Seul l'auteur peut effectuer cette action.");
        }
        if (($rule['notAuthor'] ?? false)
            && $args['actorId'] === $args['authorId']
            && !($args['allowSelfReview'] ?? false)) {
            throw new WorkflowException('FORBIDDEN', 'Vous ne pouvez pas réviser votre propre article.');
        }
        if (($rule['commentRequired'] ?? false) && trim((string) ($args['comment'] ?? '')) === '') {
            throw new WorkflowException('COMMENT_REQUIRED', 'Un commentaire est obligatoire.');
        }

        return $rule['to'];
    }
}
```

> **Première tâche de test recommandée** : écrire les tests Pest de `Workflow::assertTransition` (classe pure, aucun mock nécessaire) : un test par ligne du tableau 9.2, plus les cas d'échec. C'est le meilleur entraînement du projet.

### 9.4 Service de transition (squelette)

```php
// backend/app/Services/ArticleService.php  (squelette — à compléter)
public function transition(Article $article, string $action, User $actor, ?string $comment = null): Article
{
    return DB::transaction(function () use ($article, $action, $actor, $comment) {
        $fresh = Article::query()->lockForUpdate()->findOrFail($article->id);

        $toStatus = Workflow::assertTransition([/* … voir 9.3 … */]);

        $fresh->update([
            'status' => $toStatus,
            'published_at' => $toStatus === ArticleStatus::PUBLISHED && $fresh->published_at === null
                ? now() : $fresh->published_at,
            'deleted_at' => $toStatus === ArticleStatus::DELETED ? now() : null,
            'lock_version' => $fresh->lock_version + 1,
        ]);

        // 1. snapshot si submit / publish (ADR-005)
        // 2. editorial_actions (append-only) : fromStatus, toStatus, comment
        // 3. notification email APRÈS la transaction (dispatch d'un job) :
        //    ne pas bloquer ni annuler la transition si l'email échoue

        return $fresh->refresh();
    });
}
```

**Verrou optimiste** : `PATCH /api/v1/articles/{id}` exige `lock_version` dans le corps. Si la valeur en base diffère → réponse **409 CONFLICT** (« L'article a été modifié entre-temps »). Évite que deux personnes s'écrasent mutuellement.

---

## 10. Rôles et permissions (RBAC)

*RBAC = Role-Based Access Control : les droits dépendent du rôle de l'utilisateur.*

| Action | Anonyme | READER | CONTRIBUTOR | EDITOR | ADMIN |
|---|:-:|:-:|:-:|:-:|:-:|
| Lire articles publiés | ✅ | ✅ | ✅ | ✅ | ✅ |
| Créer un compte | ✅ | — | — | — | — |
| Créer / éditer son brouillon | ❌ | ❌ | ✅ | ✅ | ✅ |
| Soumettre son article | ❌ | ❌ | ✅ | ✅ | ✅ |
| Voir la file de révision | ❌ | ❌ | ❌ | ✅ | ✅ |
| Approuver / demander révision / publier / archiver | ❌ | ❌ | ❌ | ✅ | ✅ |
| Éditer un article publié | ❌ | ❌ | ❌ | ✅ | ✅ |
| Gérer catégories | ❌ | ❌ | ❌ | ❌ | ✅ |
| Gérer utilisateurs (rôles, suspension) | ❌ | ❌ | ❌ | ❌ | ✅ |
| Supprimer (soft delete) | ❌ | ❌ | ❌ | ❌ | ✅ |

**Règles transverses**
- Un utilisateur `suspended_at != null` ne peut plus se connecter.
- Les vérifications de permission sont **toujours côté serveur** (Services + Policies Laravel). Masquer un bouton dans Flutter n'est **pas** une protection.
- Un article non publié n'est visible que par son auteur, les EDITOR et les ADMIN.
- Phase solo : le fondateur est `ADMIN` et utilise `ALLOW_SELF_REVIEW=true`. **Le désactiver dès l'arrivée du premier éditeur.**

---

## 11. Contrat d'API (MVP)

Base : `/api/v1`. Format JSON. Authentification : session Sanctum (cookie) côté web. Validation `FormRequest` sur **toutes** les entrées.

### 11.1 Endpoints

| Méthode | Route | Accès | Description | EF |
|---|---|---|---|---|
| POST | `/api/v1/auth/register` | public | Inscription (crée `READER`, envoie l'email de vérification) | AUTH-01/02 |
| POST | `/api/v1/auth/email/verify` | public | Consomme le lien de confirmation (`{ token }`, 24 h, usage unique) | AUTH-02 |
| POST | `/api/v1/auth/email/verification` | authentifié | Renvoie le lien de confirmation (un envoi par minute au plus) | AUTH-02 |
| POST | `/api/v1/auth/email/change` | authentifié | Demande un changement d'adresse (`{ email, password }`) : le lien part vers la **nouvelle** adresse, l'ancienne reste en place | AUTH-02 |
| POST | `/api/v1/auth/email/change/confirm` | public | Consomme le lien reçu (`{ token }`) : l'adresse devient celle du compte et se marque confirmée | AUTH-02 |
| GET | `/api/v1/auth/account-actions` | authentifié | Journal du compte : rôle, suspension, réactivation, avec auteur et date, du plus récent au plus ancien | AUTH-03 |
| POST | `/api/v1/auth/forgot-password` | public | Envoie un lien de réinitialisation (réponse identique que l'email existe ou non) | AUTH-05 |
| POST | `/api/v1/auth/reset-password` | public | Définit un nouveau mot de passe | AUTH-05 |
| POST | `/api/v1/login` | public | Connexion (session web / jeton Android) | AUTH-03 |
| POST | `/api/v1/logout` | authentifié | Déconnexion | AUTH-04 |
| GET | `/api/v1/me` | authentifié | Profil courant (sanctionne les sessions invalides) | AUTH-04 |
| GET | `/api/v1/articles` | public | Liste des articles **publiés** (`?category=&tag=&page=&limit=`) | RCH-02/05 |
| GET | `/api/v1/articles/{slug}` | public* | Détail (publié ; sinon auteur/éditeur/admin) | ART |
| POST | `/api/v1/articles` | CONTRIBUTOR+ | Crée un brouillon | ART-01 |
| PATCH | `/api/v1/articles/{id}` | selon statut (9.2) | Met à jour (auto-save inclus) ; exige `lock_version` | ART-02/03 |
| POST | `/api/v1/articles/{id}/transition` | selon 9.2 | Corps : `{ action, comment? }` | WF |
| GET | `/api/v1/articles/{id}/versions` | EDITOR+ / auteur | Historique des versions | ART-10 |
| GET | `/api/v1/me/articles` | CONTRIBUTOR+ | Mes articles et statuts | WF-05 |
| GET | `/api/v1/review/queue` | EDITOR+ | Articles `SUBMITTED` / `IN_REVIEW` | WF-01 |
| GET | `/api/v1/search?q=&page=` | public | Recherche dans les articles publiés | RCH-01 |
| GET | `/api/v1/categories` | public | Arbre des catégories | CAT |
| GET | `/api/v1/statistics` | public | Indicateurs du pays par thème, divisions du RGPH 2021 et climatologie des villes (cache 6 h) | STAT |
| GET | `/api/v1/history` | public | Récits sourcés de la section « Histoire incroyable » (cache 6 h) | HIS |
| POST | `/api/v1/articles/{id}/cover` | CONTRIBUTOR+ | Upload d'image (multipart) : MIME vérifié côté serveur, `alt` obligatoire | ART-06 |

*Gestion des catégories et des utilisateurs : **panneau `/admin`** (écrans Blade + Policies), pas de routes API admin dédiées au MVP.*
*V1 : `POST /api/v1/articles/{id}/rollback`, signalements, logs d'activité.*

### 11.2 Format d'erreur unique

Laravel renvoie `422 { message, errors }` pour la validation ; un handler d'exception unique (requete non transformée) adapte **toutes** les erreurs vers cette enveloppe :

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Le titre est obligatoire.",
    "details": [{ "path": ["title"], "message": "Required" }]
  }
}
```

| HTTP | `code` | Cas |
|---|---|---|
| 401 | `UNAUTHENTICATED` | Pas de session |
| 403 | `FORBIDDEN` | Permission refusée |
| 404 | `NOT_FOUND` | Ressource absente ou non visible |
| 409 | `CONFLICT`, `INVALID_TRANSITION` | Verrou optimiste, transition interdite |
| 422 | `VALIDATION_ERROR`, `COMMENT_REQUIRED` | Entrée invalide (FormRequest) ou commentaire manquant |
| 429 | `RATE_LIMITED` | Trop de requêtes |
| 500 | `INTERNAL_ERROR` | Erreur serveur (message générique, détails dans les logs) |

### 11.3 Pagination
`?page=1&limit=20` (limite maximale 20 : ENF-PERF-05). Réponse : `{ data: [...], meta: { page, limit, total } }`.

---

## 12. Séquences clés (résumé)

**Inscription** : formulaire Flutter → `POST /api/v1/register` → `FormRequest` → email unique ? → `Hash::make` (bcrypt) → `INSERT users` → création `verification_tokens` (hash) → email de vérification → réponse 201.

**Connexion** : `POST /api/v1/login` → recherche user par email → contrôle de suspension → `Hash::check` → **session Sanctum en cookie HttpOnly / Secure / SameSite=Lax** (web) ou jeton dans `flutter_secure_storage` (Android, plus tard). `email_verified_at` n'entre pas dans la connexion : le compte s'ouvre dès l'inscription ; c'est l'attribution d'un rôle éditorial qui exige une adresse confirmée (§10, séance 189). Message d'erreur **identique** pour « email inconnu » et « mauvais mot de passe ».

**Rédaction → publication** : `POST /api/v1/articles` (DRAFT) → auto-save `PATCH` toutes les 60 s → `transition: submit` (snapshot v1, notification aux éditeurs) → `start_review` → `approve` + `publish` (snapshot, `published_at`) → l'article apparaît dans les pages publiques de l'app.

**Changement d'adresse** : `POST /api/v1/auth/email/change` (`{ email, password }`, mot de passe revérifié, adresse unique et différente de l'actuelle) → jeton `EMAIL_CHANGE` dans `verification_tokens` portant l'adresse visée, envoi à la **nouvelle** adresse → `POST /api/v1/auth/email/change/confirm` (`{ token }`, public : le lien s'ouvre sur n'importe quel appareil) remplace `users.email` et renseigne `email_verified_at`, brûle le jeton et supprime les autres demandes en attente. Tant que le lien n'est pas cliqué, l'ancienne adresse reste celle du compte : une faute de frappe ne peut pas fermer le compte. Un envoi par minute au plus.

**Demande de révision** : `request_revision` avec commentaire → statut `REVISION_REQUESTED` → email à l'auteur → l'auteur corrige et re-soumet (`submit`).

---

## 13. Sécurité (règles non négociables)

| Menace | Règle |
|---|---|
| Injection SQL | Eloquent / Query Builder uniquement (requêtes paramétrées). Si `DB::raw` est nécessaire : **uniquement avec des liaisons (`?`)**, jamais de concaténation de chaînes. |
| XSS | Le contenu est du **JSON Delta rendu par des widgets Flutter** : aucun HTML n'est injecté. Si un HTML est généré côté serveur (exports, rendu SEO V1), il passe par une liste blanche de balises/attributs (`strip_tags` durci ou purifier dédié) avant stockage ou affichage. |
| CSRF | Cookies de session `SameSite=Lax` + tokens CSRF Laravel sur les mutations ; vérifier `Origin`/`Referer`. Les appels API depuis Android utiliseront un jeton Authorization (pas de cookie). |
| Mots de passe | `Hash::make` (bcrypt ≥ 12 rounds), longueur minimale 10 caractères, jamais loggés. |
| Brute-force | `RateLimiter` de Laravel sur `/login`, `/register`, `/forgot-password` (par IP et par email). |
| Énumération de comptes | Réponses identiques pour « email existe / n'existe pas » (reset, inscription). |
| Tokens (vérif. email, reset) | Aléatoires (≥ 32 octets), **stockés hachés** (`token_hash`), usage unique, expiration courte. |
| Upload | Validation MIME et taille **côté serveur** (jpeg/png/webp uniquement) ; stockage hors de la racine web via le disque `public` de Laravel ; `alt` obligatoire. |
| Autorisation | Vérifiée dans chaque Service et Policy (jamais seulement dans Flutter). Tester le cas « utilisateur A accède à la ressource de B ». |
| Secrets | `backend/.env` hors dépôt (`.gitignore`), jamais dans le code ni les logs ; `php artisan config:cache` en production. |
| En-têtes HTTP | HTTPS forcé (prod), HSTS, `Content-Security-Policy` raisonnable, `X-Content-Type-Options: nosniff`. **En place** dans `backend/public/.htaccess` (Apache) : `301` depuis HTTP simple, HSTS un an, `X-Frame-Options`, `Referrer-Policy`, `nosniff`, et CSP **bloquante** depuis le 28 novembre 2026 (séance 142) : `script-src 'self' 'wasm-unsafe-eval'` — les deux scripts en ligne, couverture de lancement et formulaire d'article, sont devenus des fichiers de la même origine —, `style-src` tolérant les feuilles injectées, `img-src` **et** `connect-src` ouverts aux deux hôtes Wikimedia qui hébergent les couvertures (le moteur en récupère les octets par `fetch`) et **aucun hôte tiers** pour les scripts ni les polices : le moteur Flutter et la police de secours Roboto sont servis par le site (`--no-web-resources-cdn`). Détail et preuves : `docs/SECURITE.md`. |
| Dépendances | Dependabot activé ; `composer audit` en CI. |
| Sauvegardes | Sauvegarde MySQL quotidienne **dès la première semaine de prod** ; **tester une restauration** au moins une fois avant le lancement public. |

**Données personnelles** : le traitement de données personnelles (email, nom) est encadré en Côte d'Ivoire par la loi n° 2013-450 relative à la protection des données à caractère personnel, sous le contrôle de l'ARTCI. Prévoir avant le lancement public : politique de confidentialité, mentions légales, possibilité de suppression de compte. *Ce document n'est pas un avis juridique : faire valider les obligations exactes (déclarations, hébergement) par un juriste.*

---

## 14. Backlog ordonné du MVP

Durées **indicatives** pour un développeur seul à temps partiel ; ajuster selon la disponibilité réelle. Chaque ticket = une branche + une PR. Les codes `EF-*` renvoient au cahier des charges.

### Sprint 0 — Fondations (≈ 1 semaine)
- [ ] Créer `backend/` (projet Laravel, Composer) et `app/` (projet Flutter, `flutter create`)
- [ ] Base `ivoirepedia` via phpMyAdmin + utilisateur SQL dédié ; `backend/.env.example` complet (§7.5)
- [ ] Migrations du schéma §8.2 + `seeders` (catégories de base, admin de dev)
- [ ] Scripts Composer : `test` (Pest), `format:check` (Pint), `analyse` (Larastan) ; `analysis_options.yaml` Flutter (flutter_lints)
- [ ] CI GitHub Actions (2 jobs : backend + flutter — canevas §15.4)
- [ ] `docs/INSTALLATION.md` avec les versions **réellement constatées**
- [ ] Déploiement « hello world » (API qui répond + site Flutter affiche un écran)
- **Critère de sortie** : un nouvel arrivant suit §7 et obtient l'app Flutter **et** l'API en local ; la CI est verte.

### Sprint 1 — Authentification (≈ 2 semaines) · EF-AUTH-01→05
- [x] Inscription + hash du mot de passe — `POST /api/v1/auth/register` (`Hash::make`, rôle READER forcé) ; refus de validation vérifié en production (422), couvert par `tests/Feature/Api/AuthTest.php`
- [x] Vérification email (token haché, expiration) — `EmailVerificationService` écrit `verification_tokens` (type `EMAIL_VERIFY`, empreinte SHA-256 seule, 24 h, usage unique) et `users.email_verified_at` ; le courriel `VerifyEmailNotification` mène à `/verifier-email?token=…`, que l'application consomme par `POST /api/v1/auth/email/verify` (public : le lien peut s'ouvrir sans session) ; le renvoi exige le jeton et se limite à un envoi par minute. Séance 185
- [x] Connexion / déconnexion + `GET /api/v1/auth/me` — jeton porteur (modèle `ApiToken`, pas Sanctum — écart d'ADR-004 noté ci-dessus), 401 sans jeton en production ; le panneau `/admin` ouvre en plus une session par cookie
- [x] Reset du mot de passe — `POST /auth/forgot-password` et `/auth/reset-password`, réponse identique quel que soit le compte, `PasswordResetService` et `ResetPasswordNotification`
- [x] Rate-limiting sur routes sensibles — `throttle:5,1` (inscription, demande de reset) et `throttle:10,1` (connexion, consommation du jeton)
- [x] Middleware d'authentification + Policies — `AuthenticateApiToken`, `EnsureEditorialAccess`, `ArticlePolicy`, `UserPolicy`
- **Critère de sortie** : **atteint** — inscription, vérification d'adresse, connexion, reset et rôles fonctionnent ; la promotion d'un compte se fait depuis le panneau `/admin` (séance 60), plus par phpMyAdmin. La confirmation ne conditionne pas l'accès en lecture (le compte s'ouvre à l'inscription) ; elle conditionne l'attribution d'un rôle éditorial : le panneau refuse de promouvoir un compte dont l'adresse n'est pas confirmée (séance 189).

### Sprint 2 — Articles & éditeur (≈ 2-3 semaines) · EF-ART-01→09
- [x] Génération de slug (`Str::slug` + suffixe anti-doublon) — `uniqueSlug()` sur articles, catégories et étiquettes, suffixes `-2`, `-3`…, et slug figé dès qu'un article quitte le brouillon
- [x] Création, lecture et mise à jour d'un brouillon **dans le panneau** — `Admin\ArticleController::store` et `update`, formulaire complet, testé par `AdminContentTest`
- [~] Service d'écriture + conflit optimiste : l'API d'écriture de l'application (`POST`/`PATCH /api/v1/editor/drafts`, séance 147) **compare** `lock_version` et répond 409 sur une version périmée ; depuis la séance 180, le formulaire du panneau renvoie aussi la version qu'il a affichée et refuse d'écrire si elle a changé — retour au formulaire d'édition, texte saisi conservé, version réellement en base réaffichée ; depuis la séance 182, **les transitions du workflow** (soumettre, publier, demander une révision…) comparent aussi la version avant d'agir : une fiche périmée ne change ni statut, ni `published_at`, ni journal, et la relance devient un choix explicite ; depuis la séance 183, le **dépôt en relecture de l'application** (`POST /api/v1/editor/drafts/{id}/submit`) annonce lui aussi la version affichée et répond 409 sur un brouillon modifié ailleurs, l'écran `/ecrire` envoyant la version renvoyée par le serveur. Les écritures vivent dans `Api\V1\DraftController` et `Admin\ArticleController`, pas encore dans un `ArticleService` unique
- [~] Éditeur + auto-save 60 s — **l'éditeur existe dans l'application** depuis la séance 147 : route `/ecrire`, atteinte par « Créer un article », titre, résumé, catégorie, corps, enregistrement manuel et **sauvegarde automatique toutes les 60 s**, conflit 409 affiché, brouillon journalisé côté serveur. Aucune catégorie n'est présélectionnée : l'enregistrement reste bloqué tant que l'auteur n'a pas choisi, et le serveur refuse aussi (`category` obligatoire, séance 148). Le build web est publié et `/ecrire` vérifié en production avec un compte contributeur. La soumission à la relecture est branchée depuis l'application (transition `submit` partagée avec le panneau, séance 149). Il reste `flutter_quill` (édition riche du Delta) ; le panneau écrit toujours en texte simple
- [x] Sélection catégorie + étiquettes — `form.blade.php` et `syncTags()`
- [x] Références bibliographiques (ajout, position, suppression) — `syncReferences()` remplace et réordonne ; refus des pages d'accueil et URL signalée sous le champ fautif (séances 113 à 121)
- [ ] Upload d'image de couverture (disque local, MIME vérifié) — le panneau saisit une **adresse** d'image, avec `alt`, crédit, licence et page source obligatoires ; aucun téléversement
- [ ] Prévisualisation d'un brouillon — aucune route : l'API ne sert que les articles publiés
- **Critère de sortie** : **non atteint** — un CONTRIBUTOR rédige et soumet depuis le panneau, pas depuis Flutter Web ; il manque l'éditeur, le téléversement d'images et la prévisualisation.

### Sprint 3 — Workflow & versions (≈ 2-3 semaines) · EF-WF-01→06, EF-ART-10
- [x] `app/Services/Workflow.php` + **tests Pest exhaustifs** — 17 cas dans `tests/Unit/WorkflowTest.php`, 10 dans `tests/Feature/Admin/ArticleWorkflowTest.php` (transitions, rôles, auto-relecture, statut illégal)
- [x] `ArticleService::transition` avec transaction + `editorial_actions` — `lockForUpdate`, garde de publication (titre, résumé, source, `alt`), ligne `editorial_actions` à chaque action
- [x] `article_versions` aux jalons (ADR-005) — version écrite sur `submit` et `publish`, jamais sur une sauvegarde
- [x] Page de relecture **dans le panneau** — file de relecture du tableau de bord et écran d'article avec ses transitions et son historique
- [ ] File de révision **dans l'app Flutter** — aucune route ni écran : la file n'existe que dans `/admin`
- [x] Emails de notification (soumission, révision demandée, publication) — `App\Services\WorkflowNotifier` : la soumission prévient les EDITOR et ADMIN en activité (jamais l'auteur de l'action, ni un compte suspendu), la révision demandée et la publication préviennent l'auteur ; le commentaire de relecture est transmis, et la publication donne l'adresse publique. Envoi synchrone (la file n'a pas de travailleur), erreur SMTP journalisée sans défaire la transition ; quatre cas dans `ArticleWorkflowTest` (séance 145)
- [x] « Mes articles » avec statuts **dans le panneau** — la liste est déjà restreinte à ses propres articles pour un CONTRIBUTOR, avec statut, recherche et filtres qualité
- [ ] « Mes articles » **dans l'app Flutter** — `/ma-bibliotheque` ne contient que les favoris et les lectures locales
- [x] Historique des versions en lecture seule — `show.blade.php` liste les jalons avec leur auteur et leur date
- **Critère de sortie** : **atteint dans le panneau** — cycle brouillon → publié avec traçabilité, couvert par les tests d'intégration Pest ; côté app, il reste l'éditeur et les écrans de rédaction.

### Sprint 4 — Lecture publique, navigation, recherche (≈ 2 semaines) · EF-RCH-01→05, 08
- [x] Accueil (la une, récents, article au hasard) et page article (infobox, références, étiquettes, sommaire) — en production, `GET /api/v1/articles/{slug}` renvoie bien `infobox`, `references` et `tags`
- [x] Pages catégorie avec leur arborescence : `/categories/{slug}` liste les sous-catégories puis les articles ; `GET /api/v1/articles?category=histoire` répond (5 articles)
- [x] Pages **étiquette** : `/etiquettes/{slug}` liste les articles filtrés par `?tag=` et le clic sous un article y mène (`tagPagePath()`), le nom voyageant dans `?nom=` — trois tests de widgets dans `app/test/tag_page_test.dart`
- [x] Recherche simple : `/recherche?q=`, suggestions pendant la frappe, `GET /api/v1/search` (479 résultats pour « a » le 27 novembre 2026)
- [x] Page de résultats **paginée** : `/recherche` passe à `PagedArticleList` et « Charger la suite » demande `GET /api/v1/search?page=…` ; le compteur suit ce qui est chargé (« Résultats 1 à 24 sur 479 »). Cliqué sur le site public le 28 novembre 2026 (séance 133), cas « les résultats s'arrêtent par douze et chargent la suite » dans `app/test/search_page_test.dart`
- [x] Navigation `go_router` avec URLs propres ; pages d'articles pré-rendues côté Laravel (`/articles/{slug}`), Open Graph et `sitemap.xml` (séance 44) — les autres pages restent côté client (§17 R-09)
- [x] Responsive mobile-first : barre latérale au-dessus de 1000 px, tiroir en dessous, colonne unique sur téléphone ; tests de widgets en 390 × 844 et contrôles en production à cette largeur (séances 71 à 120)
- **Critère de sortie** : **atteint** — un visiteur anonyme trouve et lit un article publié depuis un mobile (390 × 844), et parcourt les 479 résultats de recherche page par page.

### Sprint 5 — Panneau d'administration & durcissement (≈ 2 semaines) · EF-ADM-01→03,05,08
- [x] Panneau `/admin` en **Blade** (pas Filament) : utilisateurs (rôle, suspension), catégories, étiquettes, articles et transitions du workflow, messages de contact
- [x] Tableau de bord (compteurs) : effectifs par statut, publiés, défauts de qualité (sans source, sans image, sans texte alternatif, résumé court), file de relecture et dernières actions
- [x] Export base + médias et **restauration essayée** : `php artisan backup:run` (dump `--single-transaction` + archive `storage/app`, identifiants MySQL jamais quittés du serveur) piloté par `tools/backup_db.py` ; le dump de production restauré dans `ivoirepedia_dev` redonne 480 articles et 479 résultats, puis le retour arrière rend ses 89 articles à la dev (séances 134-135, `DEPLOIEMENT.md` §8)
- [x] Sauvegarde **automatique** quotidienne : `TriggerDailyBackup` la déclenche sur toute requête (le dump tourne dans un processus détaché), verrou `.backup.lock`, réservation `.backup-pending` et repère `.last-backup` écrit par `backup:run` (succès : 24 h ; échec ou lancement sans dump : nouvelle tentative au bout d'une heure), et `backup:run --keep=7` est planifié à 3 h 30 dans `routes/console.php`. Rétention **par base** : un dump de `ivoirepedia_dev` ne peut pas évincer celui de production. Vérifié en production le 28 novembre 2026 : trafic d'API seul → `db-ivoirepedia_prod-20261128-025228.sql.gz`, et réservation périmée → relance. **Copie hors-site** : `backup:run` envoie chaque paire sur un disque objet S3 (`App\Support\OffsiteBackups`, `backup:offsite`, rétention par base 30 par défaut) avant d'écrire le repère du jour — en échec, la tentative revient dans l'heure. **Alerte** : `App\Support\BackupWatch` vérifie après la réponse qu'un dump de la base a moins de 24 h et envoie un courriel (`App\Mail\BackupStale`, un par jour au plus) ; sans `BACKUP_ALERT_EMAIL`, l'alerte reste dans les journaux ; le tableau de bord `/admin` en affiche l'état (date du dernier dump et ancienneté, date de la dernière copie hors-site via `.last-offsite`, bandeau rouge au-delà de 24 h ou sans dump), sans SSH et sans interroger le disque distant
- [ ] Tâche planifiée `schedule:run` du panneau + copie hors-site **active** — le compte refuse `crontab` et la tâche du panneau n'est pas créée, donc la sauvegarde nocturne repose sur le déclencheur opportuniste. La copie hors-site est livrée et testée (`backup:offsite`, disque `offsite` S3, envoi automatique à la fin de `backup:run`, rétention par base), mais **aucun compte de stockage n'est encore ouvert** : aucun dump ne quitte l'hébergeur, la règle 3-2-1 n'est donc pas encore satisfaite (risque R-04). `backup:offsite --check` (séance 144) établira la preuve par la présence et la taille de chaque objet, dès que les clés seront en place. Le 29 novembre 2026 : `BACKUP_ALERT_EMAIL=ivoirepedia@alwaysdata.net` est renseigné, mais `MAIL_MAILER=log` et le refus Mailjet (`554 Relay access denied`) gardent l'alerte dans `laravel.log` ; la tâche du panneau reste à créer (session d'administration requise) ; un nouvel essai de restauration sur la paire du jour (dump de production restauré dans `ivoirepedia_dev`, 89 → 480 → 89 articles) confirme qu'elle est restaurable ; le compte de stockage hors-site n'est toujours pas ouvert, et l'hébergeur sauvegarde déjà le compte chaque jour dans un autre datacenter
- [x] Revue sécurité (checklist section 13) + en-têtes HTTP — `docs/SECURITE.md` : cinq en-têtes et `301` HTTPS en place, checklist rejouée en production le 28 novembre 2026 (`429` après quota, JSON sans trace, `.env` jamais servi), et `composer audit` qui trouvait treize avis ramené à zéro par une montée de version (séance 136)
- [x] CSP en mode bloquant — la politique est servie par `Content-Security-Policy`, plus de `Report-Only`, depuis le 28 novembre 2026 ; les deux scripts en ligne sont externalisés, `img-src` nomme les deux hôtes Wikimedia des couvertures, et `CspTest` verrouille l'en-tête comme l'absence de script en ligne (séance 142) ; le formulaire d'article a été manipulé au navigateur sous cette politique le 28 novembre 2026 (séance 143). La **collecte** des rapports (`report-uri`) reste à faire : la console du navigateur suffit tant qu'il n'y a pas de télémétrie
- [x] Pages légales — confidentialité (`/confidentialite`) et licence du contenu (CC BY-SA 4.0, pages « À propos » et « Charte »)
- [ ] **Mentions légales** : la page `/mentions-legales` est en ligne (éditeur, hébergeur ALWAYSDATA — SARL au capital de 200 000 €, RCS Paris 492 893 490, 91 rue du Faubourg Saint-Honoré, 75008 Paris —, direction de la publication décrite, licence CC BY-SA, confidentialité, signalement ; test dans `app/test/trust_pages_test.dart`). **La case reste ouverte tant que le nom du responsable de publication n'est pas publié** : la page dit qui répond des contenus et par où le joindre, sans nommer la personne (docs/SECURITE.md §3)
- [x] Contenu initial : **479 articles publiés** au 27 novembre 2026 (403 biographies, 41 territoires, 30 sujets, 5 institutions) — bien au-delà des 30 attendus
- **Critère de sortie** : bêta privée avec 5-10 testeurs — **pas encore** ; restent les sauvegardes, la revue de sécurité et les mentions légales.

### Après le MVP (V1)
Rollback · Recherche full-text MySQL · Commentaires éditoriaux · Signalements · Logs d'activité · Autocomplétion · Wiki-links `[[Terme]]` · Audio · API publique en lecture · Publication Android (packaging du code Flutter partagé) · Premiers contributeurs externes (voir `CONTRIBUTING.md` à rédiger).

---

## 15. Conventions de développement

### 15.1 Code
- **Dart** : `flutter analyze` sans erreur (règles `flutter_lints`) ; fichiers en `snake_case.dart`, classes en `PascalCase`.
- **PHP** : style **PSR-12** via Pint, analyse Larastan ; classes en `PascalCase`, méthodes en `camelCase` (autoload PSR-4 `App\`).
- Fonctions courtes, une responsabilité. Les noms disent **ce que ça fait**, pas comment.
- Commentaires : expliquer le **pourquoi**, pas le **quoi**. Les règles métier non évidentes sont commentées avec une référence (`// cf. CONTEXT §9.2`).
- Pas de logique dupliquée Flutter/backend : la validation `FormRequest` du backend est la référence, Flutter n'anticipe que pour l'UX.

### 15.2 Git
- Branche principale `main` toujours déployable. Branches courtes : `feat/ef-art-01-create-draft`, `fix/…`, `docs/…`, `chore/…`.
- **Conventional Commits** : `feat(article): add autosave`, `fix(auth): normalize email`, `test(workflow): cover revision path`.
- Une PR = un sujet, relue (même en solo : relire sa propre PR sur GitHub avant de merger).
- Chaque PR référence un code `EF-*` ou `ENF-*` quand c'est pertinent.

### 15.3 Tests

| Niveau | Outil | Fichiers | Cible minimale MVP |
|---|---|---|---|
| Unit (règles pures) | Pest | `backend/tests/Unit/…` | `Workflow`, RBAC/Policies, slug, règles d'infobox |
| Feature (HTTP) | Pest | `backend/tests/Feature/…` | Services `article` et `workflow` (transitions complètes), permissions, validation |
| Widgets / parcours Flutter | `flutter_test` | `app/test/…` | Écrans critiques : connexion, éditeur, file de révision |
| E2E | `integration_test` | V1 : parcours inscription → publication |

> Priorité absolue de test : **permissions, workflow, validation d'entrées**. Ce sont les zones où un bug = faille ou corruption de contenu.
> Un seul outil par couche : on n'ajoute jamais un second framework de test.

### 15.4 CI (`.github/workflows/ci.yml` — canevas, créé au Sprint 0)

```yaml
name: CI

on: [push, pull_request]

permissions:
  contents: read

jobs:
  backend:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
          extensions: mbstring, pdo_mysql, sqlite3, xml, curl, zip, bcmath, gd, intl
          coverage: none
      - uses: ramsey/composer-install@v3
        with:
          working-directory: backend
      - name: Préparer la clé d'application de test
        working-directory: backend
        run: |
          cp .env.example .env
          php artisan key:generate
      - run: composer test
        working-directory: backend
      - run: composer format:check
        working-directory: backend
      - run: composer analyse
        working-directory: backend

  flutter:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: subosito/flutter-action@v2
        with:
          channel: stable
          cache: true
      - run: flutter pub get
        working-directory: app
      - run: dart format --set-exit-if-changed lib test
        working-directory: app
      - run: flutter analyze
        working-directory: app
      - run: flutter test
        working-directory: app
      - run: flutter build web --release
        working-directory: app
```

*(Vérifier les versions actuelles des actions GitHub à la mise en place, et figer la version de Flutter constatée.)*

### 15.5 Definition of Done (une tâche est terminée quand…)
- [ ] Le comportement correspond à l'exigence `EF-*` citée
- [ ] Entrées validées (`FormRequest`) et permissions vérifiées côté serveur (Services/Policies)
- [ ] Tests ajoutés pour la logique métier touchée (Pest ou flutter_test selon la couche)
- [ ] `composer test`, `composer format:check`, `composer analyse`, `dart format --set-exit-if-changed lib test`, `flutter analyze`, `flutter test` passent en local et en CI
- [ ] Aucun secret ni donnée personnelle dans le code ou les logs
- [ ] Textes d'interface en français, accessibles (alt, labels, contraste)
- [ ] Ce fichier et/ou un ADR mis à jour si une décision a changé

### 15.6 Performance de chargement (web)
- Le premier écran ne charge que le nécessaire : tout paquet lourd qui ne sert pas au démarrage (génération PDF, exports) passe en `import ... deferred`.
- Le serveur compresse explicitement `application/wasm` (CanvasKit pèse 7,3 Mo) ainsi que javascript, json, css, html et svg : `AddOutputFilterByType DEFLATE` dans `backend/public/.htaccess`.
- Les appels de la page d'accueil partent en parallèle (`Future` lancés avant le premier `await`).
- Aucun défilement décoratif plein écran à 60 images/s : les animations de fond sont avancées à basse fréquence.
- Une couverture de lancement ne retient jamais l'écran plus d'une seconde et son décompte part de la première image peinte.
- Toute optimisation se mesure (`curl` : taille transférée et durée) et se note dans `docs/SUIVI_DEVELOPPEMENT.md`.

---

## 16. Instructions spécifiques aux assistants IA

### 16.1 Comportement attendu
1. **Lire avant d'écrire** : consulter les sections 4, 6, 8, 9, 10, 13 avant de proposer du code.
2. **Respecter le périmètre** : MVP seulement (section 3). Signaler gentiment toute demande hors périmètre.
3. **Petits pas** : proposer des changements courts et vérifiables (un fichier ou une fonction à la fois), avec la commande pour les tester.
4. **Pédagogie** : le développeur est en apprentissage. Pour chaque concept non trivial (ORM, transaction, Policy, verrou optimiste, Delta Quill…), donner une définition en une phrase et le *pourquoi*.
5. **Cohérence** : réutiliser les noms de la section 8.1, les codes d'erreur de 11.2, les conventions de 15.
6. **Honnêteté** : si une information dépend de la version d'une librairie (Laravel, Sanctum, Flutter, Quill…), **dire de vérifier la documentation officielle** plutôt que d'affirmer de mémoire.
7. **Tests d'abord pour la logique métier** : proposer les tests Pest de `Workflow`/`Policies` avant ou avec l'implémentation.

### 16.2 À ne jamais faire
- Ajouter une dépendance, un service cloud ou un changement d'architecture sans ADR.
- Mettre de la logique métier dans un contrôleur Laravel, un écran du panneau `/admin` ou un widget Flutter.
- Écrire une requête SQL par concaténation de chaînes.
- Insérer du HTML non sanitisé ; accepter un contenu ou un `content` non validé depuis le client.
- Contourner `Workflow::assertTransition` pour changer un statut.
- Modifier ou supprimer des lignes d'`editorial_actions`.
- Stocker un token ou un mot de passe en clair.
- Introduire du code mort « pour plus tard » (YAGNI).
- Réécrire de gros pans du projet sans demande explicite.

### 16.3 Modèles de prompts utiles (pour le dev)

**Implémenter un ticket**
> Contexte : IVOIREPEDIA (voir IVOIREPEDIA_CONTEXT.md). Ticket : « EF-ART-01 Créer un brouillon ». Respecte les couches de la section 6.2 et le schéma 8.2. Donne : (1) le `FormRequest`, (2) le Service, (3) le contrôleur `Api/V1`, (4) les tests Pest. Explique chaque concept nouveau en une phrase.

**Revue de code**
> Relis ce diff selon la Definition of Done (15.5) et la checklist sécurité (13). Liste d'abord les problèmes bloquants, puis les améliorations. Explique chaque remarque.

**Comprendre une erreur**
> Voici l'erreur et le fichier concerné. Explique la cause en termes simples, propose la correction minimale, puis dis comment éviter ce type d'erreur à l'avenir.

**Écrire des tests**
> Écris les tests Pest de `Workflow::assertTransition` : un test par ligne du tableau 9.2, plus les cas d'échec (mauvais rôle, mauvais statut, commentaire manquant, auto-révision).

---

## 17. Risques et questions ouvertes

### 17.1 Risques principaux

| # | Risque | Gravité | Mitigation |
|---|---|---|---|
| R-01 | Surcharge / abandon du projet solo | Élevée | Sprints courts, périmètre MVP strict, 1 fonctionnalité à la fois, publier tôt |
| R-02 | Dérive de périmètre (scope creep) | Élevée | Section 3.2 ; toute addition passe par un ticket explicite |
| R-03 | Faille de sécurité (XSS, contrôle d'accès) | Élevée | Section 13, tests Pest ciblés, Services comme unique point d'écriture |
| R-04 | Perte de données | Élevée | Sauvegardes MySQL dès S0 (prod) + test de restauration + copie hors-site S3 (`backup:offsite`, clés à renseigner) + alerte si aucun dump depuis 24 h |
| R-05 | Charge cognitive : deux langages (Dart, PHP) pour un dev seul | Moyenne | Backend = unique source des règles métier ; l'app reste une couche d'affichage ; pédagogie du CONTEXT |
| R-06 | Plateforme vide au lancement | Moyenne | ≥ 30 articles de qualité avant ouverture ; recruter 2-3 éditeurs de confiance |
| R-07 | Qualité éditoriale / vandalisme | Moyenne | Workflow strict, pas de modification directe des articles publiés par les contributeurs |
| R-08 | Fragmentation moteur MySQL/MariaDB (XAMPP) | Moyenne | Migrations sans fonctions propriétaires, CI sur MySQL, moteur réel consigné dans INSTALLATION |
| R-09 | **SEO partiellement limité (Flutter Web = SPA côté client)** | Moyenne | Depuis les séances 44-45, `/articles/{slug}` sert aux robots et à `?html=1` un HTML pré-rendu par Laravel (texte, Open Graph, canonique, 404) ; un visiteur reçoit la coquille Flutter avec les mêmes métadonnées, donc la charte graphique reste identique partout. `/sitemap.xml` est servi. Les pages d'index (accueil, catégories, lieux, statistiques, sources) restent rendues par Flutter. URLs propres depuis la version 1.8, à la racine du domaine. Poursuivre le pré-rendu des pages d'index si la visibilité le demande |
| R-10 | Dépendance à l'hébergeur (Alwaysdata mutualisé) | Moyenne | Code portable (MySQL standard, médias derrière un `MediaService`), dépôt Git = source de vérité permettant de redéployer ailleurs ; limites assumées dans `docs/DEPLOIEMENT.md` §7 (ADR-008) |

### 17.2 Questions ouvertes (à trancher avant la bêta publique)

| # | Question | Échéance |
|---|---|---|
| Q1 | **Licence du code** (MIT, Apache-2.0, AGPL-3.0…) | Avant le 1ᵉʳ contributeur externe |
| Q2 | **Licence du contenu** : confirmer CC BY-SA 4.0 et rédiger la charte éditoriale | Avant la bêta privée |
| Q3 | Nom de domaine et adresse d'expédition des emails (SPF/DKIM) — **Mailjet retenu (ADR-009)**, le domaine d'expédition reste à trancher | Sprint 1 |
| Q4 | Charte éditoriale : critères de notoriété, sources acceptées, neutralité, traitement de la tradition orale | Sprint 3 |
| Q5 | Politique de modération (vandalisme, contenus sensibles, droit de réponse) | Sprint 5 |
| Q6 | Conformité données personnelles : déclarations ARTCI, hébergement, durée de conservation | Avant la bêta publique |
| Q7 | Stratégie de recrutement des premiers éditeurs et contributeurs | Sprint 4 |
| Q8 | **Éditeur riche Flutter** : confirmer `flutter_quill` (choix de référence §5) ou alternative avant de coder le Sprint 2 | Avant le Sprint 2 |
| Q9 | ~~Hébergeur de production~~ — **tranché le 3 nov. 2026 : Alwaysdata** (ADR-008). Restent les sauvegardes (test de restauration) et la supervision | Avant la bêta publique |

---

## 18. Glossaire

| Terme | Définition |
|---|---|
| **ADR** | *Architecture Decision Record* : note courte qui consigne une décision technique et sa justification. |
| **API REST / route** | Point d'entrée HTTP du serveur (ex. `POST /api/v1/articles`) qui reçoit une requête et renvoie du JSON. |
| **Append-only** | Table où l'on n'ajoute que des lignes, sans jamais modifier ni supprimer (journal fiable). |
| **bcrypt** | Algorithme de hachage lent pour mots de passe : transforme un mot de passe en empreinte non réversible. |
| **CI** | *Continuous Integration* : exécution automatique des vérifications (tests, analyse, build) à chaque modification. |
| **Composer / `pub`** | Gestionnaires de dépendances, respectivement PHP (backend) et Dart (Flutter). |
| **CRUD** | Create, Read, Update, Delete : les 4 opérations de base sur les données. |
| **CSP** | *Content Security Policy* : en-tête HTTP limitant les sources de scripts autorisées (défense contre XSS). |
| **Delta (Quill)** | Format JSON de l'éditeur `flutter_quill` : le contenu d'un article est stocké sous cette forme. |
| **Eloquent** | L'ORM de Laravel : traduit les objets PHP en requêtes SQL paramétrées. |
| **Filament** | Framework d'administration pour Laravel ; **écarté ici** : le panneau `/admin` est fait d'écrans Blade maison. |
| **Hash / empreinte** | Résultat d'une fonction à sens unique appliquée à une donnée (ex. SHA-256). |
| **MVP** | *Minimum Viable Product* : plus petite version utilisable du produit. |
| **Pest / PHPUnit** | Frameworks de tests PHP ; le projet retient **Pest** (un seul outil de test). |
| **Pint / Larastan** | Outils de qualité PHP : formatage (PSR-12) et analyse statique. |
| **Rate limiting** | Limitation du nombre de requêtes par période pour contrer abus et brute-force. |
| **RBAC** | *Role-Based Access Control* : contrôle d'accès fondé sur les rôles. |
| **Sanctum** | Brique d'authentification de Laravel : sessions cookies (web) et jetons révocables (mobile). |
| **Slug** | Version « URL » d'un titre : `felix-houphouet-boigny`. |
| **Soft delete** | Suppression logique : la ligne est marquée supprimée (`deleted_at`) mais conservée un temps. |
| **Transaction** | Groupe d'opérations BDD exécutées « tout ou rien ». |
| **Verrou optimiste** | Détection de modifications concurrentes via un numéro de version (`lock_version`) ; conflit → 409. |
| **XAMPP** | Distribution locale Apache + PHP + MySQL/MariaDB + phpMyAdmin, pour le développement sans configuration serveur. |
| **XSS** | *Cross-Site Scripting* : injection de script malveillant dans une page vue par d'autres utilisateurs. |
| **YAGNI** | *You Aren't Gonna Need It* : ne pas construire ce dont on n'a pas encore besoin. |

---

## 19. Historique du document

| Date | Version | Changement |
|---|---|---|
| 2027-01-01 | 4.66 | **9 autres notices courtes enrichies** : Auguste Séverin Miremont (Communication, 1989-1993), Amoakon Edjampan Thiémélé (Commerce, 1981-1983), Daniel Anipo (Commerce 1999-2000, Tourisme janvier-février 2000), Jacques Andoh (Environnement 2005-2006, Eaux et Forêts décembre 2005), Assoa Adou (Eaux et Forêts août 2002-décembre 2005), Zohin Honoré (Environnement 1999-2000, Eaux et Forêts 2000), Théodore Koffi Attobra (Eaux et Forêts 1971-1978), Christian Lohourignon Zagoté (Eaux et Forêts 1981-1983), François Dacoury-Tabley (Eaux et Forêts 1976). 12 références ajoutées (pages « Anciens ministres » et « Présentation » du ministère des Eaux et Forêts). Un test couvre ces 9 fiches ; suite à 387 tests (19 795 assertions). Déployé par `PersonalitiesSeeder` (commit `b407470`) ; les 9 fiches et leurs références sont vérifiées sur l'API de production. |
| 2027-01-01 | 4.67 | **9 notices courtes vérifiées sur l'historique officiel des gouvernements** (page `gouv.ci/anciens-gouvernements`, 23 gouvernements du 16 septembre 2006 au 17 octobre 2023) : CISSE Ibrahima et Joël N'Guessan (gouvernement du 16 septembre 2006), Benjamin Atsé Yapo, Émile Guiriéoulou et Gohorey Houga Bi (4 mars 2010), Albert Aggrey, Loma Cissé Matto, Gnénéma Mamadou Coulibaly et Philippe Dakpa Legré (13 mars 2012), Philippe Dakpa Legré aussi au réaménagement du 13 mai 2020. 11 références ajoutées (titre exact du gouvernement, éditeur « Portail officiel du Gouvernement de Côte d'Ivoire », année, URL de la page) et un paragraphe par fiche. Test ajouté ; suite à 388 tests (19 873 assertions). Déployé par `PersonalitiesSeeder` (commit `79f5498`) ; les 9 fiches vérifiées sur l'API de production. 61 notices enrichies sur 129 ; 68 restantes sans correspondance officielle (gouvernements antérieurs à 2006 ou absents du portail). |
| 2027-01-01 | 4.65 | **43 notices courtes enrichies** : parmi les 129 fiches ministres sans notice Wikipédia, 43 correspondances sûres avec les pages officielles « Anciens ministres » (Plan, Emploi, Commerce, Transports, Communication, Environnement, Famille, Entretien routier, Tourisme, Culture, Agriculture, Affaires étrangères) ajoutent un paragraphe sourcé (rôle, dates) et une référence `Anciens ministres` dans `ministers.php` (45 références avec Loua Diomandé et Duon Sadia). Les homonymes, conflits de dates et rôles non concordants sont écartés. Un test de `MinisterBiographiesTest` couvre les 43 fiches ; suite à 386 tests (19 701 assertions). Déployé par `PersonalitiesSeeder` (commit `826a5a8`) ; les 43 fiches et leurs références sont vérifiées sur l'API de production. |
| 2027-01-01 | 4.64 | **Contrôle des 90 portraits en production** : `www.gouv.ci/mentions-legales` répond 200 et déclare la licence ouverte (contrôle complet des 14 sites sources) ; les 90 articles à portrait officiel portent en production la licence, le crédit, l'URL locale, le texte alternatif et la page source attendus, et les 90 images répondent 200 avec CORS (88 JPEG, 2 GIF : Daniel Cheick Bamba, Joël N'Guessan). Aucun changement de données ni de production. |
| 2027-01-01 | 4.63 | **Contrôle des licences gouv.ci** : les 25 pages sources des 90 portraits officiels relues ; les mentions légales de 13 sites ministériels déclarent toujours la licence ouverte avec le crédit du pôle de production photographique ; `www.gouv.ci` non relu en fin de séance (requêtes limitées). Aucun changement de données ni de production. |
| 2027-01-01 | 4.62 | **Recherche sur les 85 ministres restants** : 20 pages « anciens ministres » de sites ministériels et 23 pages de gouvernements de `gouv.ci` relues ; aucun nouveau portrait libre vérifié. Deux photos de `education.gouv.ci` (Pascal Dikébié N'Guessan, Odette Kouamé N'Guessan) non retenues faute de licence (site sous copyright). Aucun changement de données ni de production. |
| 2027-01-01 | 4.61 | **Fiche Duon Sadia complétée** : le passage à la Culture (1988-1989), absent de la fiche, est ajouté au résumé, au corps et aux références (`culture.gouv.ci/historique/`, `culture.gouv.ci/anciens-ministres`) dans `ministers.php`. Un test vérifie le texte et les deux références ; suite à 385 tests (19 354 assertions). Déployé par `PersonalitiesSeeder` (commit `4962aef`) ; l'API de production rend 5 références. |
| 2027-01-01 | 4.60 | **Portrait de Duon Sadia** : orthographe confirmée par le décret du 18 novembre 1983 (« M. Duon SADIA ») et par `culture.gouv.ci/historique` ; portrait de `culture.gouv.ci/anciens-ministres` (548 × 614, crédit « Pôle de production photographique des services gouvernementaux », licence ouverte gouv.ci) ajouté à `biography-images.json` (483 entrées) et `article-images.php` (609 entrées) ; 90 fichiers dans `public/images/portraits/`. Déployé le 1er janvier 2027 (commit `9418d94`) : 825 articles publiés dont 609 illustrés, 291 ministres dont 206 illustrés, 90 articles sous licence `Licence ouverte gouv.ci` avec le crédit exact. |
| 2027-01-01 | 4.59 | **Contrôle des jeux d'images** : un test de `MinisterBiographiesTest` compare `biography-images.json` (482 entrées) et `article-images.php` (608 entrées) — chaque portrait de biographie garde les mêmes `url`, `alt`, `credit`, `license`, `page` et `width` (sauf les 6 slugs repris de `CHOICES`), aucune entrée n'est hors des deux sources, et les 89 entrées `/images/portraits/` ont leur fichier sous `public/images/portraits/`. Suite backend à 384 tests (19 324 assertions). Aucun changement de données ni de production. |
| 2027-01-01 | 4.58 | **Sept portraits officiels gouv.ci** : Ange François Barry Battesti, Aoussou Koffi, Désiré Boni, Grah Kadji, Safiatou Ba N'Daw et Vamoussa Bamba (`web.transports.gouv.ci/anciens-ministres`) et Zohin Honoré (`environnement.gouv.ci/anciens-ministres`) ajoutés aux fiches ministres sous licence ouverte gouv.ci, crédit « Pôle de production photographique des services gouvernementaux ». Fichiers convertis en JPEG dans `public/images/portraits/` (89 fichiers). `biography-images.json` : 482 entrées ; `article-images.php` : 608 entrées. Déployé le 1er janvier 2027 (commit `b95b394`) : 825 articles publiés dont 608 illustrés, 291 ministres dont 205 illustrés, 89 articles sous licence `Licence ouverte gouv.ci` avec le crédit exact ; le test des nouveaux portraits en couvre 65. Le portrait de Duon Sadia n'est pas ajouté : orthographe du nom à confirmer. |
| 2027-01-01 | 4.57 | **Portrait de Lamine Fadiga** : `File:MLF02.jpg` de Wikimedia Commons (CC BY-SA 4.0, crédit « Konon2 », page `https://commons.wikimedia.org/wiki/File:MLF02.jpg`) ajouté à sa fiche ministre. `biography-images.json` : 475 entrées ; `article-images.php` : 601 entrées. Déployé le 1er janvier 2027 (commit `70e94b9`) : 825 articles publiés dont 601 illustrés, 291 ministres dont 198 illustrés ; le test des nouveaux portraits en couvre 58. |
| 2027-01-01 | 4.56 | **57 portraits libres vérifiés** : 52 copies officielles locales (`*.gouv.ci`, licence ouverte, crédit « Pôle de production photographique des services gouvernementaux ») et 5 photos Commons (Alcide Kacou, Marthe Solange Achy Brou, Michel Gueu, Ouattara Gnonzié en CC0 ; Cissé Ibrahima en CC BY 4.0) ajoutées aux fiches ministres. `biography-images.json` : 474 entrées ; `article-images.php` : 600 entrées ; `backend/public/images/portraits/` : 82 fichiers avec `Access-Control-Allow-Origin: *`. Déployé le 1er janvier 2027 (commit `e3b0eb4`) : 825 articles publiés dont 600 illustrés, 291 ministres dont 197 illustrés, 82 articles sous licence `Licence ouverte gouv.ci`. Protocole de travail distant via GitHub écrit au §5.1 de `docs/DEPLOIEMENT.md`. |
| 2026-12-31 | 4.55 | **Portraits officiels gouv.ci** : 30 portraits de ministres ajoutés depuis `gouv.ci` et les sites ministériels du programme gouv.ci (licence ouverte, crédit « Pôle de production photographique des services gouvernementaux ») à `biography-images.json` (417 entrées) et `article-images.php` (543 entrées). Les images sources n'ayant pas d'en-tête CORS, les fichiers sont copiés dans `backend/public/images/portraits/` (2,3 Mo) et servis par notre domaine avec `Access-Control-Allow-Origin: *`. Déployé le 31 décembre 2026 (commits `e1dcffb`, `0693ba9`) : 825 articles publiés dont 543 illustrés, 291 ministres dont 140 illustrés ; un test backend vérifie le crédit et la licence des 30 portraits. |
| 2026-12-31 | 4.54 | **Phase ministres** : `database/data/ministers.php` réunit **291 biographies** (162 avec notice Wikipédia, 129 notices courtes sourcées par les compositions des gouvernements), chargées comme cinquième groupe `ministres` de `personalities.php` et publiées par `PersonalitiesSeeder` avec l'étiquette `biographies-ministres`. Les gouvernements vont du premier gouvernement Houphouët-Boigny (30 avril 1959) au gouvernement Beugré Mambé II (23 janvier 2026), à partir de 52 pages Abidjan.net et 44 pages Wikipédia ; les secrétaires d'État sans fonction ministérielle et les non-Ivoiriens sont exclus. 109 portraits Commons vérifiés rejoignent `biography-images.json` (386 entrées) et `article-images.php` passe à 512 entrées. Déployé le 31 décembre 2026 (commit `0cc98cb`) : 825 articles publiés dont 512 illustrés, 291 ministres dont 109 illustrés. Aucun changement de modèle, d'API ni d'application. |
| 2026-12-10 | 4.53 | **Publication de test faite dans le panneau de production** (séance 220). Le formulaire refuse `https://au.int/fr` à la saisie (« L’adresse de la source doit pointer vers une page précise… ») ; `https://au.int/faq` se publie (page publique en 200) ; une source `/fr` écrite en base est refusée à la publication (« Chaque référence doit pointer vers une page précise… »), statut inchangé. Les 3 fiches et le compte temporaire ont été supprimés : retour à 492 articles publiés, 673 références, 1 compte. |
| 2026-12-09 | 4.52 | **Production à `5761aa4`** — le serveur a reçu la règle des codes de langue (`git pull --ff-only` de `8c3b92b` à `5761aa4`, caches `config`, `route` et `view` reconstruits). Garde interrogée sur le serveur : `au.int/fr` et `au.int/en-us` sont des accueils, `example.test/faq` et `assnat.ci/?…` sont des pages. Accueil du site en 200. La garde n'a pas été essayée par une vraie publication dans `/admin`. |
| 2026-12-09 | 4.51 | **Les codes de langue sont une liste fermée** — la règle de la 4.50 acceptait tout segment de deux ou trois lettres, donc une page comme `/faq` aurait été refusée à la publication. `ReferenceUrl::isLocale` lit maintenant **11 codes** (`ar`, `de`, `en`, `es`, `fr`, `it`, `nl`, `pt`, `ru`, `sw`, `zh`), avec région facultative de deux lettres (`/en-us`) ; plus d'expression régulière sur le code. `/fr` reste un accueil, `/faq` non. Un cas de test publie une source en `/faq` (305 tests). |
| 2026-12-09 | 4.50 | **Une racine de langue compte comme un accueil** — `ReferenceUrl::isHomePage` ne refusait que l'adresse sans chemin ; `au.int/fr` (fiche `crise-politique-de-2002-2011`) passait, alors qu'elle n'ouvre aucun document. La règle refuse maintenant une adresse dont le chemin n'a **qu'un segment** égal à un code de langue (deux ou trois lettres, région facultative : `/fr`, `/en-us`), hors requête. L'audit des 672 références ne trouve qu'une racine de langue sur 36 chemins d'un seul segment : les autres nomment une page (`/parc-national-du-banco`, `/index2.php`). La référence est remplacée par le PDF du document S/2007/144 (Conseil de sécurité, HTTP 200), titre et éditeur ajustés, sur le serveur comme dans le seeder. Un cas de test ajouté (304 tests). |
| 2026-12-09 | 4.49 | **Plus aucune mention courante de « 36 h »** — après le passage du seuil à 24 h (4.48), deux documents décrivaient encore l'ancien délai : la ligne d'état des sauvegardes du Sprint 5 (deux fois dans la même phrase) et le tableau des risques R-04 du fichier de contexte, plus la ligne « Sauvegardes » du tableau de synthèse de `docs/DEPLOIEMENT.md`. Ces quatre mentions disent **24 h**. Aucun `129600` dans le dépôt. Les entrées datées du journal et l'historique des versions gardent « 36 h » : elles décrivent l'état d'alors. CDC non régénéré : il ne cite aucun seuil d'alerte. |
| 2026-12-09 | 4.48 | **L'alerte de sauvegarde passe de 36 h à 24 h** — le déclencheur dépend du trafic et deux jours de décembre sont passés sans dump (1er et 5) ; à 36 h, l'alerte arrivait une journée trop tard. `BACKUP_ALERT_AFTER` vaut **86400** par défaut (`config/backup.php`, `App\Support\BackupWatch`, `.env.example`), et le panneau comme le courriel lisent le seuil dans la configuration. Nouveau cas de bascule : 24 h moins une seconde reste silencieux, une seconde de plus envoie. `AdminBackupStatusTest` attend « seuil 24 h ». Suite backend à **303 tests (6 435 assertions)**. Déployé (`8c3b92b`) : sur le serveur, `BackupWatch` lit seuil 24 h, âge 23 h, destinataire renseigné. |
| 2026-12-09 | 4.47 | **La revue de sécurité est recollée au code, version 1.2** — six lignes ne tenaient plus : le script du formulaire d'article est dans `backend/public/static/admin/` (et non `public/admin/`), `CspTest` compte 5 cas et non 4, les sauvegardes ne sont pas garanties quotidiennes (dumps les 30 novembre, 2, 3, 4, 6, 7 et 8 décembre, rien le 1er ni le 5, faute de tâche `schedule:run`), le panneau **ne supprime aucun compte** (la ligne laissait croire l'inverse), les couvertures Wikimedia sont 88 (20 + 68) et non 75, et le limiteur de connexion donne 8 `422` puis `429`. Le reste du document est confirmé en production le même jour : en-têtes, cookies, 401/302, SQL et XSS, jetons, dépendances, Policies, journaux sans mot de passe. La ligne Sauvegardes passe en 🟡. |
| 2026-12-09 | 4.46 | **Dix caractères acceptés, prouvé en production** — compte de contrôle `preuve-seuil-10@example.test` créé par `POST /api/v1/auth/register` avec `dix-cars!!` : **201**, rôle `READER`, jeton de 64 caractères ; `POST /auth/login` → **200** ; `GET /auth/me` avec le jeton → **200**. Puis nettoyage complet : 2 jetons, lignes de vérification, traces d'action et compte supprimés — retour à **1** compte (l'administrateur) et **0** jeton. Contre-preuves : l'ancien jeton → **401**, la connexion au compte supprimé → **422** `INVALID_CREDENTIALS`. À noter : `account_actions` porte `target_user_id` et `actor_id`, pas `user_id`. |
| 2026-12-09 | 4.45 | **La règle des dix caractères est en production** — dépôt du serveur de `3d4e1bd` à `a90dc0a` (`git pull --ff-only`), caches de configuration, de routes et de vues reconstruits, aucune migration. Site rebâti et envoyé (`main.dart.js` 712 219 octets Brotli, total 10 531 499), `verify_deploy.py` tout OK. Preuve par la route réelle : `POST /api/v1/auth/register` avec neuf puis huit caractères → **422** « Le mot de passe doit contenir au moins 10 caractères. », aucun compte créé. Le seuil n'est donc plus une intention de document. |
| 2026-12-09 | 4.44 | **Le mot de passe demande dix caractères, dans le code comme dans la revue** — l'écart relevé au CDC 2.1 est tranché en faveur du seuil documenté : `RegisterRequest` et `ResetPasswordRequest` passent de `min:8` à `min:10`, avec le message « Le mot de passe doit contenir au moins 10 caractères. », et les deux formulaires de l'application (inscription, réinitialisation) valident sur dix. Les comptes existants ne sont pas touchés : la règle ne s'applique qu'à la création et au changement. `AuthTest` prouve la limite (neuf refusés avec ce message, dix acceptés), `PasswordResetTest` la refait pour le changement, `app/test/auth_test.dart` vérifie l'écran d'inscription. `docs/SECURITE.md` ne change pas de règle : sa ligne cesse d'annoncer « 10 cas » et cite les deux fichiers de test. CDC 2.1 régénéré (42 pages) : EF-CPT-01, le tableau de validation du §15.1 et les trois mentions du §16 et §17 disent dix. |
| 2026-12-09 | 4.43 | **Le cahier des charges passe en version 2.1, 42 pages** — la 2.0 tenait en 22 pages et restait un document de présentation : 50 exigences sans dictionnaire de données, modèle de données résumé, contrat d'API esquissé, aucun cas d'utilisation déroulé. La 2.1 porte **63 exigences fonctionnelles** (43 « Doit » ; 58 livrées, 2 partielles, 3 prévues) avec leur preuve et un tableau de répartition, **11 cas d'utilisation**, le catalogue des écrans, les huit transitions du workflow et leurs effets, le dictionnaire des colonnes, le contrat d'API avec exemples de requête et de réponse, les règles de validation champ par champ et **24 exigences non fonctionnelles**. Le texte vit dans `tools/pdfdoc_cdc.py` ; le fichier garde son nom `docs/CDC_IVOIREPEDIA_v2.pdf` et affiche « Version 2.1 » en couverture. Deux écarts sont écrits noir sur blanc dans le document : 8 caractères exigés pour le mot de passe contre 10 annoncés dans `docs/SECURITE.md`, et `guard_publication` allumée pour `INSTITUTION` seulement. Sommaire de 32 entrées vérifié par extraction, sans écart de numéro. |
| 2026-12-09 | 4.42 | **Les trois documents de référence sont les PDF de 2026** — la table du §2 ne citait que les PDF de juillet 2025 (cahier des charges EII, stacks phases 1 et 2), alors que XAMPP, le VPS Nginx et Sanctum sont abandonnés depuis les ADR-002, 004 et 008, et que la charte graphique n'y figurait pas. Elle liste désormais `CDC_IVOIREPEDIA_v2.pdf` (IP-CDC-02 : périmètre, 50 `EF-*`, 29 `ENF-*`, recette), `STACK_TECHNIQUE_IVOIREPEDIA_v2.pdf` (IP-STK-02 : architecture, versions, exploitation, coûts) et `CHARTE_GRAPHIQUE_IVOIREPEDIA_v1.pdf` (IP-CHG-01 : marque, palette, typographie, composants), avec une ligne « Archives 2025 » pour les anciens fichiers, conservés mais supplantés. La note du §2.1 dit la même chose : les PDF de 2025 ne font plus référence. Aucune décision technique ne change, aucun code ni test touché. |
| 2026-12-09 | 4.41 | **L'historique du compte se lit dans l'application** — la personne recevait un courriel par changement et le panneau gardait tout, mais elle ne pouvait rien relire dans l'application. `GET /api/v1/auth/account-actions` (sous `auth.token`) rend son journal — `ROLE_CHANGED`, `SUSPENDED`, `REINSTATED` seulement — de la plus récente à la plus ancienne, 50 lignes au plus, avec `type`, `label`, `detail` (rôle seulement), `actor` et `created_at` ; les notes internes et le lien de secours restent dehors, et l'absence de jeton donne 401. L'application gagne `AccountActionEntry`, `AuthStore.accountActions()` et l'écran `/mon-compte/historique`, atteint par « Historique de mon compte » dans le menu du compte et dans la feuille des écrans étroits. 3 cas backend + 3 parcours de widgets ; suite backend à **301 tests (6 423 assertions)**, application à **96 tests**. La page attend la fin de `AuthStore.restore()` avant de conclure : ouverte directement, elle annonçait sinon « aucune action » alors que le journal existait. Déployé et prouvé sur le serveur (API **200** avec les trois actions, écran avec auteur et date, **401** sans jeton). |
| 2026-12-09 | 4.40 | **La personne apprend ce qui arrive à son compte** — les traces restaient côté administrateur : un compte suspendu ne l'apprenait qu'en essayant de se connecter, une promotion passait sans un mot. `App\Notifications\AccountChangeNotification` prend la ligne `account_actions` (et le nouveau rôle s'il y en a un) et choisit son texte par type — suspension (pourquoi, applications déconnectées, écrire à la rédaction), réactivation, rôle changé avec son libellé. `Admin\UserController` l'envoie après l'écriture de la trace, donc jamais pour une action refusée ou sans effet ; aucun secret ne circule et le commentaire interne n'est pas recopié. 1 cas ajouté ; suite backend à **298 tests (6 410 assertions)**. Déployé le 9 décembre 2026 (serveur `1a8b967`, aucune migration, caches reconstruits) et prouvé par le panneau réel : promotion, suspension et réactivation en 302 avec envoi sans erreur, les trois courriels rendus par la vraie notification portent le bon objet et le bon texte. Limite : `example.test` n'a pas de boîte, la preuve est la réponse 302 sans erreur plus le contenu rendu. Comptes de contrôle supprimés (`users=1`, `account_actions=0`, `tokens=0`). |
| 2026-12-09 | 4.39 | **Journal des comptes** — l'historique par compte ne disait pas qui avait suspendu quelqu'un ce mois-ci. `GET /admin/journal-comptes` (`admin.account-journal`, ADMIN par `Gate::authorize('viewAny', User::class)`) liste toutes les lignes d'`account_actions` avec leurs relations, de la plus récente à la plus ancienne (`created_at` puis identifiant), 40 par page, et quatre filtres : type (validé contre `AccountAction::TYPES`), période (`du`/`au`, dates vérifiées par `checkdate`), auteur (ADMIN) et compte (nom ou adresse). Chaque ligne donne date et heure, libellé, raison, compte (lien vers la liste) et auteur ; `AccountAction::labelOf()` sert les trois écrans. Entrée « Journal des comptes » dans le menu du panneau. Le journal éditorial `/admin/journal` reste séparé. 4 cas ajoutés ; suite backend à **297 tests (6 400 assertions)**. Déployé le 9 décembre 2026 (serveur `66bf8ec`, aucune migration, caches reconstruits) et prouvé par le panneau réel : trois actions de deux ADMIN sur une cible, la page répond 200 et affiche les trois lignes dans l'ordre, puis `type` → 1, `auteur` → 2, `compte` → 3, `du` → 3 et `au=2000-01-01` → liste vide. Comptes de contrôle supprimés (`users=1`, `account_actions=0`, `tokens=0`). |
| 2026-12-09 | 4.38 | **Tout l'historique d'un compte est lisible dans le panneau** — l'écran des comptes ne lisait que la dernière ligne (`latestAccountAction`) : la seconde action rendait la première invisible. Chaque ligne de compte porte maintenant un dépliant « Historique des actions (N) » qui liste toutes les actions, de la plus récente à la plus ancienne, avec date et heure, libellé, auteur et raison ; `User::accountActions()` trie par `created_at` puis par identifiant (UUID ordonné) pour que deux actions de la même seconde gardent un ordre stable, et `accountActions.actor` est chargé avec la page. Pas de nouvelle page ni de JavaScript, pas de bloc vide pour un compte sans action. 1 cas ajouté ; suite backend à **293 tests (6 361 assertions)**. Déployé le 9 décembre 2026 (serveur `cd35e8f`, aucune migration, caches reconstruits) et prouvé par le panneau réel : trois actions sur le même compte, la page porte « Historique des actions (3) » avec les trois lignes, la plus récente d'abord, leur heure, leur auteur et leur raison, malgré une même seconde pour les trois. Comptes de contrôle supprimés (`users=1`, `account_actions=0`, `tokens=0`). |
| 2026-12-09 | 4.37 | **Rôle, suspension et réactivation laissent une trace** — `account_actions` ne recevait que `EMAIL_RECOVERY` : un rôle changé, un compte suspendu ou réactivé ne laissaient rien, donc aucun moyen de savoir qui avait retiré ses droits à quelqu'un. `AccountAction` gagne `ROLE_CHANGED`, `SUSPENDED`, `REINSTATED` et `label()` (la phrase du panneau, neutre pour un type inconnu) ; `Admin\UserController` écrit la ligne avec l'auteur à chaque changement réel — le changement de rôle garde les deux libellés — et n'écrit rien pour une action sans effet (rôle inchangé ou refusé, compte déjà suspendu ou déjà actif). La liste des comptes affiche le libellé de la dernière action. 4 cas ajoutés ; suite backend à **292 tests (6 351 assertions)**. Déployé le 9 décembre 2026 (serveur `12331dd`, aucune migration, caches reconstruits) et prouvé par le panneau réel avec deux comptes de contrôle : changement de rôle, suspension et réactivation en 302, **trois** lignes `account_actions` nommant l'auteur, cible finalement `EDITOR` et active, « Compte réactivé par … » affiché. Comptes de contrôle supprimés (`users=1`, `account_actions=0`, `tokens=0`). |
| 2026-12-09 | 4.36 | **La table des jetons ne garde plus les lignes mortes** — `verification_tokens` ne recevait que des écritures : chaque lien servi (confirmation, réinitialisation, changement d'adresse) y laissait une ligne, consommée ou périmée, pour toujours. `App\Support\VerificationTokens` définit la ligne morte (`used_at` renseigné ou `expires_at` passé) et la supprime ; la commande `tokens:purge` (`--dry-run` pour compter) la traite et `routes/console.php` la planifie à 4 h 10. Le compte refusant `crontab` et la tâche du panneau n'existant pas, les trois services purgent aussi au passage à chaque envoi de lien ; les liens vivants restent. 3 cas ajoutés ; suite backend à **288 tests (6 315 assertions)**. Déployé le 9 décembre 2026 (serveur `06d6903`, aucune migration, caches reconstruits) et prouvé : `--dry-run` annonce 2, la commande les supprime, un second passage annonce 0, et un renvoi de lien par la route réelle fait disparaître une ligne périmée et une ligne utilisée. Comptes de contrôle supprimés (`users=1`, `tokens=0`). |
| 2026-12-09 | 4.35 | **Une demande personnelle remplace aussi les anciennes** — la révocation de la séance 196 ne couvrait que la voie administrateur : deux demandes personnelles voisines du même compte laissaient deux jetons `EMAIL_CHANGE` valides 24 h, et un clic sur le plus ancien ramenait le compte sur l'adresse abandonnée. `EmailChangeService::issue()` révoque désormais toujours les demandes non utilisées du compte — le drapeau `revokePending` disparaît —, après les contrôles et le délai d'une minute, donc un refus ne brûle pas le lien déjà reçu. 1 cas ajouté (`EmailChangeTest`) ; suite backend à **285 tests (6 300 assertions)**. Déployé le 9 décembre 2026 (serveur `1a3f1b4`, aucune migration, caches reconstruits) et prouvé par les routes réelles : demande vers `sonde-un@example.test`, puis vers `sonde-deux@…` — une seule ligne `EMAIL_CHANGE` reste, le jeton de la première rend **422** et l'adresse du compte ne bouge pas, le jeton neuf confirme `sonde-deux@…`. Comptes de contrôle supprimés (`users=1`, `tokens=0`). |
| 2026-12-09 | 4.34 | **Un lien de secours remplace les anciens** — un lien `EMAIL_CHANGE` envoyé plus tôt pour un compte restait valide 24 h après qu'un administrateur en eut envoyé un autre : un clic dessus ramenait le compte sur l'adresse abandonnée. `EmailChangeService::issue()` reçoit `revokePending`, que seule la voie administrateur active ; la révocation vient **après** les contrôles et le délai d'une minute, donc un refus ne brûle pas les liens existants, et seules les demandes non utilisées sont supprimées. Le délai d'une minute s'applique aussi au panneau. 1 cas de test (5 dans `AdminAccountRecoveryTest`) ; suite backend à **284 tests (6 288 assertions)**. Déployé le 9 décembre 2026 (serveur `c731adf`, caches reconstruits) et prouvé par le panneau réel : la cible portait une demande abandonnée ; après l'envoi il ne reste **qu'une** ligne, visant la nouvelle adresse, et l'empreinte abandonnée a disparu. |
| 2026-12-09 | 4.33 | **Le rétablissement d'adresse est en production** — serveur à `0c0a1fb`, migration `2026_12_09_000001_create_account_actions_table` jouée (batch 14), caches reconstruits, `admin/utilisateurs/{user}/adresse` listée. Route sans session : 419 sans jeton CSRF, `/admin/utilisateurs` → 302 vers la connexion. Envoi réel par le panneau, avec un compte ADMIN de contrôle connecté par `/admin/connexion` : la liste rend le bloc « Rétablir l'adresse », l'envoi vers `sonde-recover-b@example.test` répond **302** avec le message attendu, la trace « Lien de secours envoyé par Sonde Panneau » s'affiche sous l'adresse, et la base garde l'adresse du compte **inchangée** et non confirmée, un jeton `EMAIL_CHANGE` non utilisé expirant le 10 décembre à 17:02 UTC, une ligne `account_actions` `EMAIL_RECOVERY`. `storage/logs/laravel.log` n'a rien reçu ce jour-là. Comptes de contrôle supprimés (`users=1`, `admins=1`, `account_actions=0`, `tokens=0`). Limite : le courriel vers `example.test` n'a pas de boîte, la preuve d'envoi est la réponse 302 sans erreur et la ligne en base. |
| 2026-12-09 | 4.32 | **Rétablissement d'adresse par un administrateur** — un compte dont l'adresse est mal tapée **et** dont le mot de passe est perdu ne se réparait qu'en base : la réinitialisation part vers l'adresse fausse et le lien de changement exige le mot de passe. `/admin/utilisateurs` porte désormais un bloc « Rétablir l'adresse » par compte ; `POST /admin/utilisateurs/{user}/adresse` (`admin.users.email`) est réservé aux ADMIN par `UserPolicy::changeEmail`, puis `EmailChangeService::requestByAdmin()` reprend les contrôles de la demande personnelle (adresse du compte, adresse déjà prise, un envoi par minute) **sans demander le mot de passe** et envoie le même lien à la nouvelle adresse — `users.email` ne bouge pas avant le clic, et le clic confirme l'adresse, ce qui ouvre la réinitialisation du mot de passe et les rôles éditoriaux. `editorial_actions` ne pouvant pas tracer un compte (clé étrangère vers `articles`), une table append-only `account_actions` (`target_user_id`, `actor_id`, `type`, `comment`, `created_at`) garde l'auteur, le compte visé et l'adresse demandée (`EMAIL_RECOVERY`), affichée sous l'adresse dans la liste. 4 cas de test ; suite backend à **283 tests (6 276 assertions)**. Non déployé : la migration et la route attendent le serveur. |
| 2026-12-08 | 4.31 | **Le changement d'adresse est en production** — serveur à `ab5af2e`, migration `add_email_to_verification_tokens` jouée (batch 13), caches reconstruits, site Flutter republié (`main.dart.js` 3 141 084 o, brotli 711 386 o, `verify_deploy.py` tout OK). Parcours complet prouvé par les routes réelles avec un compte de contrôle : demande 200 sans toucher à l'ancienne adresse, confirmation 200 (adresse remplacée, `email_verified_at` renseigné), second usage du lien 422, connexion acceptée avec la nouvelle adresse et refusée avec l'ancienne ; compte de contrôle et sonde effacés (`users=1`, `tokens=0`). Limite consignée : le jeton n'a pas été lu dans une boîte (`example.test` inexistant), la sonde a réécrit l'empreinte de la demande réellement créée. |
| 2026-12-08 | 4.30 | **Changement d'adresse électronique** — l'adresse d'un compte était fixée à l'inscription : une faute de frappe laissait un compte non promotable (séance 189) et sans récupération, puisque la réinitialisation part vers une adresse inexistante. La nouvelle adresse est désormais **prouvée avant de remplacer l'ancienne** : `EmailChangeService` vérifie le mot de passe, refuse l'adresse du compte, une adresse déjà prise et une demande de moins d'une minute, puis émet un jeton `EMAIL_CHANGE` (empreinte SHA-256, 24 h, usage unique, adresse visée dans la nouvelle colonne `email` de `verification_tokens`) et envoie `ConfirmEmailChangeNotification` à la nouvelle adresse — `users.email` ne bouge pas jusque-là. Le clic (`POST /api/v1/auth/email/change/confirm`, public) échange l'adresse dans une transaction, renseigne `email_verified_at`, brûle le jeton et supprime les autres demandes ; la demande (`POST /api/v1/auth/email/change`, sous `auth.token`) est limitée à 5 par minute. L'application gagne l'écran `/changer-email` et l'entrée « Changer mon adresse » du menu du compte. 4 cas backend, 2 parcours de widgets ; suite backend à **279 tests (6 235 assertions)**, application à **93 tests**. Non déployé : la migration et un rebuild web restent à faire. |
| 2026-12-08 | 4.29 | **Aucun rôle éditorial sans adresse confirmée** — le panneau permettait de promouvoir un compte dont l'adresse n'avait jamais été confirmée : la personne recevait alors les courriels de relecture sur une adresse peut-être fausse, et devenait irrécupérable par le lien de réinitialisation. `Admin\UserController::updateRole` refuse désormais tout rôle `canContribute()` tant que `email_verified_at` est nul, avec le message « … doit confirmer son adresse avant de recevoir un rôle éditorial. » ; la rétrogradation reste permise, si bien qu'un compte éditorial non confirmé peut toujours être ramené à `READER` sans perdre l'accès à ses brouillons. Aucun compte existant n'est concerné (production : 1 ADMIN confirmé ; base de développement : 2 comptes confirmés). 2 cas de test ; suite backend à **274 tests**. La séquence de connexion du §12 est corrigée au passage : le code ne consulte jamais `email_verified_at` à la connexion, contrairement à ce que le document annonçait. |
| 2026-12-08 | 4.28 | **Vérification d'adresse électronique** — schéma prêt depuis le Sprint 0 mais jamais branché : `email_verified` était lu, jamais écrit. `EmailVerificationService` émet un jeton `EMAIL_VERIFY` dans `verification_tokens` (empreinte SHA-256, 24 h, usage unique, un envoi par minute) et `VerifyEmailNotification` porte le lien `/verifier-email?token=…` ; `POST /api/v1/auth/email/verify` le consomme sans session, `POST /api/v1/auth/email/verification` le renvoie depuis le compte. L'application gagne l'écran `/verifier-email` (consommation du lien et renvoi) et l'entrée « Confirmer mon adresse » dans le menu du compte tant que l'adresse n'est pas confirmée. 4 cas backend (30 assertions), 2 parcours de widgets ; le critère de sortie du Sprint 1 est atteint. |
| 2026-12-08 | 4.27 | **Le dépôt en relecture est verrouillé en production** : le serveur est à `b9e0441` (garde `lock_version` sur `POST /api/v1/editor/drafts/{id}/submit`) et le site a été reconstruit puis republié (`main.dart.js` 3 126 186 o, servi en Brotli à 709 046 o, vérifié identique par `verify_deploy.py`), de sorte que `/ecrire` envoie la version de la fiche. Preuve sur la route réelle : création 201, `PATCH` 200 (version 1), dépôt avec la version 0 → 409 `VERSION_CONFLICT`, dépôt avec la version 1 → 200 `SUBMITTED` + un jalon ; le refus n'écrit rien. Jeton de vérification révoqué et fiche de contrôle retirée par la transition `delete` du panneau (`DELETED`). Piège consigné : `py` est absent du poste, la précompression doit passer par `python`, sinon les `.br` périmés continuent d'être servis. |
| 2026-12-08 | 4.26 | **Verrou optimiste au dépôt de l'application, garde des transitions déployée** : `POST /api/v1/editor/drafts/{id}/submit` changeait le statut sans lire la version que l'écran affichait — un autre onglet ayant enregistré entre-temps, le dépôt faisait relire aux éditeurs un texte que l'auteur n'avait pas vu. Le contrôleur compare maintenant `lock_version` après `Gate::authorize` et avant `ArticleService::transition` : 409 `VERSION_CONFLICT` avec la version réelle, statut, version et jalons intacts ; l'écran `/ecrire` envoie la version renvoyée par le serveur et affiche le conflit. La garde des transitions du panneau est en production (serveur à `bcd3b79`) : la fiche réelle rendue sur le serveur porte `name="lock_version" value="8"`, identique à la base. 1 cas backend, 1 cas de widget ; suite backend à **267 tests (6 138 assertions)**, application à **89 tests**. |
| 2026-12-08 | 4.25 | **Verrou optimiste sur les transitions** : `transition()` appliquait l'action sur la fiche en base sans lire la version que la page avait affichée — publier depuis un onglet périmé publiait un texte non relu. Le formulaire « Décision éditoriale » porte maintenant `lock_version` en champ caché, et le contrôleur compare après `Gate::authorize`, avant d'appeler `ArticleService::transition` : refus sur la fiche avec « Cet article a été modifié ailleurs entre-temps : l'action n'a pas été appliquée », statut, `published_at`, journal et jalons inchangés, version réelle réaffichée. 1 cas de test, dont l'échec sans la garde a été constaté ; suite backend à **266 tests**. |
| 2026-12-07 | 4.24 | **Conflit optimiste au panneau** : `Admin\ArticleController::update` incrémentait `lock_version` sans jamais comparer celle sur laquelle le formulaire avait travaillé — deux onglets sur la même fiche, et le second écrasait le premier sans un mot. Le formulaire d'édition porte désormais un champ caché `lock_version` ; une valeur différente renvoie vers le formulaire avec le message « Cet article a été modifié ailleurs entre-temps », le texte saisi intact et la version en base réaffichée, si bien qu'enregistrer à nouveau est un choix explicite. Une requête sans version garde l'ancien comportement, comme l'API. 1 cas de test ; suite backend à **265 tests**. |
| 2026-12-06 | 4.23 | **« Presse en dernier »** : la page numérote les notes par `position` et range les jalons de presse dans une frise séparée, si bien qu’un jalon intercalé laissait un trou dans la liste numérotée. `ArticleRequest::after()` refuse désormais tout jalon de presse suivi d’une autre note, sur `references.{index}.kind` (« Une source de presse ferme la liste : elle ne peut pas précéder une autre note. »), les lignes sans titre ajoutées par le formulaire restant ignorées. Première application : Abobo reçoit en position 7 la dépêche APA/Abidjan.net du 12 juillet 2021 (« 44 voix sur 44 »), citée `[7]` dans la phrase de 2025 — 7 références, notes 1 à 7 continues, phrase datée vérifiée par l’API et dans la page pré-rendue. 2 cas de test ; suite backend à **264 tests**. |
| 2026-11-30 | 4.3 | **Presse datée** : un jalon de presse est une référence de registre `PRESS` portant sa date exacte (`published_on`), sa page, une archive facultative et une courte citation — `article_references` gagne quatre colonnes et l'index `(article_id, kind)` ; `DATA` rejoint `ReferenceKind` et `WEBSITE` devient `WEB` (normalisé par la migration). Seuils **3** (biographie) / **2** (autres) dans `config/press.php`, garde de publication **éteinte** tant que les 479 articles publiés n'ont aucun jalon. L'API sert `press` trié dans le temps à côté de `references` resté dans l'ordre `[n]` ; la page article affiche la frise « Presse » et ne duplique plus les jalons dans les notes, les appels de note continuant d'y défiler. Trois titres ivoiriens vérifiés au `curl` : date exacte retrouvable partout, aucune archive Wayback. Migration exécutée en production le 30 novembre 2026 après un dump frais (479 articles toujours servis), site reconstruit et republié, frise vérifiée au navigateur sans doublon dans les notes. Trois jalons réels saisis par le panneau (AIP 2020, AIP 2023, APA 2019, adresses contrôlées avant saisie) ; le formulaire d’article, qui renvoyait 500 sur toute biographie dont l’infobox porte des listes, préserve désormais leur forme au lieu de les aplatir. |
| 2026-11-30 | 4.4 | **Premier lot de jalons de presse** : dix biographies (Ouattara, Houphouët-Boigny, Soro, Banny, Bakayoko, Simone Gbagbo, Thiam, Drogba, Guéï, Blondy) portent **trente** jalons saisis par le panneau, chaque adresse ouverte et chaque date lue dans la page avant saisie ; la production passe à **33** références `PRESS`. Le lot révèle que le seuil de trois est atteint sur les fiches anciennes par des articles **posthumes** (commémorations pour Houphouët-Boigny, obsèques et procès pour Guéï), que rien avant 2006 n'est documenté par la presse ivoirienne en ligne (nomination de Banny en 2005 : dépêche IRIN seulement), et qu'une adresse d'accueil héritée (`fifa.com`) bloque encore l'enregistrement d'une fiche. `guard_publication` reste éteint ; les jalons posthumes et le seuil des fiches anciennes restent à trancher. |
| 2026-11-30 | 4.5 | **Audit des adresses d'accueil** : sur 479 articles et 602 références, **55 URL d'accueil sur 36 fiches** bloquent l'enregistrement du panneau (aucune archive ni page source d'image) — et non les 479 fiches supposées en séance 152, qui reste donc éditable à 443/479. Les domaines dominants sont `anstat.ci` (14), `gouv.ci` (9) et `conseil-constitutionnel.ci` (8) : ce sont des sources de recensement, de loi ou de rapport dont seule la page d'accueil a été citée. La frise « Presse » est vérifiée au navigateur en production sur Drogba (2012–2018), Ouattara (2010–2015) et Soro (2012–2020), trois jalons chacune, sans doublon dans les notes ; les citations s'ouvrent toutefois sur un double guillemet, l'extrait portant déjà le sien. `guard_publication` reste éteint jusqu'à la reprise des 55 adresses. |
| 2026-11-30 | 4.6 | **Citations et adresses d'accueil corrigées** : les **30 extraits** de presse des dix biographies retirés de leur guillemet (25 ouvrants, 4 fermants) par le panneau, la frise n'affichant plus de double guillemet en production ; **14 références sur 12 fiches** passent d'une page d'accueil à la page réellement citée (PDF RGPH 2021 de `plan.gouv.ci`, trois biens UNESCO, Constitution de 2016, présentation et décision EP-007 du Conseil constitutionnel, page du président, fiche du zaouli), chacune contrôlée en HTTP 200 avant saisie et vérifiée après enregistrement. Douze autres remplacements, prêts, sont refusés tant que la fiche garde une autre adresse d'accueil : la validation refuse l'article entier, il reste **41 accueils sur 36 fiches**. `guard_publication` reste éteint. |
| 2026-11-30 | 4.7 | **Trois fiches débloquées** : `constitution-ivoirienne-de-2016`, `assemblee-nationale` et `senat` n'ont plus d'adresse d'accueil, leurs **7 références** pointant vers le PDF des résultats provisoires 2025 de la CEI, le Règlement officiel de l'Assemblée (titre aligné sur le document, faute de page de présentation fonctionnelle) et « Connaître le Sénat », toutes contrôlées en HTTP 200 avant saisie. `yamoussoukro` reste bloquée : `fondation-fhb.org` répond 403 au `curl` et n'offre qu'un défi Cloudflare au navigateur. Les accueils passent de **41 à 34**, sur 21 fiches. |
| 2026-11-30 | 4.8 | **Yamoussoukro et le lot `gouv.ci`** : cinq fiches et **dix références** précisées. La Fondation Félix Houphouët-Boigny, dont le site reste inaccessible (403 et défi Cloudflare), est citée via le guide officiel « Bienvenue en Côte d'Ivoire » de `gouv.ci` (PDF de 45 pages, texte extrait et relu), qui documente aussi Bouaké et Korhogo ; Man et le Bandama renvoient aux pages « district » de `presidence.ci`. Les accueils passent de **34 à 24**, sur 16 fiches. `guard_publication` reste éteint. |
| 2026-12-02 | 4.9 | **Plus aucune référence vers l’accueil d’un site** : les **24 dernières adresses** sur **16 fiches** sont remplacées par des pages précises, titres et éditeurs ajustés sur le document cité. `oipr.ci` est un domaine parqué depuis, l’OIPR publie sur **`oipr-ci.org`** ; `portabidjan.ci` ne sert que des services digitaux et la page du TC2 est sur `transports.gouv.ci` ; `tourisme.gouv.ci` et `www.portabidjan.ci` sont injoignables et `conseilcafecacao.ci` répond 401 : cacao cité par `gouv.ci`, `agriculture.gouv.ci` et le jeu de données `data.gouv.ci`. Kedjenou : rapport « Voyage à travers la gastronomie africaine — Côte d’Ivoire » de l’ONU Tourisme, page 5. Audit final : **36 fiches, 0 accueil** sur `url` comme sur `archive_url`, compteurs de références inchangés. `guard_publication` reste éteint. |
| 2026-12-02 | 4.10 | **`guard_publication` allumée** : la garde de publication ne vérifiait rien (configuration lue nulle part) ; elle lit désormais `press.guard_publication` et refuse à la publication, restauration comprise, une référence (`url` ou `archive_url`) ou une image de couverture (`cover_image_source_url`) qui pointe l’accueil d’un site, via `ReferenceUrl::isHomePage` — codes `REFERENCE_HOME_PAGE` et `IMAGE_SOURCE_HOME_PAGE`. Vérifié en production sur les **479 articles publiés : 479 acceptés, 0 refus**. La couverture de presse reste une mesure à part (10 articles sur 479 portent leurs jalons ; 469 n’en ont aucun), les seuils de `config/press.php` n’étant pas appliqués. 5 cas de test. |
| 2026-12-02 | 4.11 | **Deux gardes séparées** : `press.guard_publication` retrouve son sens (jalons de presse : minimum par type, 2 années distinctes, code `PRESS_COVERAGE_REQUIRED`) et reste **éteinte** ; `press.guard_precise_pages` (nouvelle clé, **allumée**) refuse à la publication et à la restauration une référence `url`/`archive_url` ou une `cover_image_source_url` en accueil (`REFERENCE_HOME_PAGE`, `IMAGE_SOURCE_HOME_PAGE`), les trois codes rendant 422. Vérifié en production : 479 publiés, 479 acceptés sous la garde des pages ; couverture presse 10/479 (469 sans jalon). 16 cas ciblés, suite complète verte. |
| 2026-12-02 | 4.12 | **`press.guard_types`** : la garde de presse peut être allumée type par type pendant la campagne ; liste vide = tous les types dès que `guard_publication` est allumée, liste non vide = seuls les types listés sont gardés (`ArticleService::pressGuardApplies`). Déployée avec `guard_publication=false`, `guard_types=[]` : 479 publiés acceptés. Effet vérifié avec le service réel : INSTITUTION 5 refusés, +TOPIC 35, +REGION 76, BIOGRAPHY 393, tous types 469. 3 cas de test ajoutés (245 tests au total). |
| 2026-12-02 | 4.13 | **`press.guard_types` validée** contre `ArticleType` : `App\Support\PressGuardTypes::assertValid()` refuse toute valeur inconnue avec `PRESS_GUARD_CONFIG` (500), en nommant la faute et les valeurs admises (BIOGRAPHY, REGION, INSTITUTION, TOPIC). La validation précède l’interrupteur `guard_publication`, donc une faute de frappe ne peut pas retirer un type en silence, même garde éteinte. Déployée avec `[]` : 479 publiés acceptés ; liste mal orthographiée en mémoire : premier article refusé. 2 cas de test ajoutés (247 au total). |
| 2026-12-02 | 4.14 | **Message d’erreur dérivé de `PressGuardTypes::known()`** pour une `guard_types` qui n’est pas une liste (plus de recopie des quatre types) ; un cas de test vérifie le message. **Campagne institutions préparée** : les cinq fiches publiées (Constitution 2016, Assemblée nationale, Conseil constitutionnel, président de la République, Sénat) et deux jalons datés sur deux années chacune, pages vérifiées HTTP 200 — aucune saisie effectuée. Après saisie : `guard_publication => true` avec `guard_types => ['INSTITUTION']`. 248 tests au total. |
| 2026-12-02 | 4.15 | **Jalons institutions saisis au panneau** (5 fiches, 10 jalons datés, pages vérifiées HTTP 200 avant enregistrement, session temporaire, hash restauré) et confirmés par l'API (2 presse par fiche, deux années distinctes). **Garde de presse active sur `INSTITUTION`** : `guard_publication => true`, `guard_types => ['INSTITUTION']` ; vérifié en production, 479 publiés acceptés, 0 refusé. Constat : le formulaire d'édition fusionne les blocs de corps (`plainText()` sans ligne vide), défaut antérieur à la séance, à corriger. 248 tests. |
| 2026-12-02 | 4.16 | **Formulaire d'édition réparé** : `ArticleBody::toText()` et `Article::editableBody()` rendent les blocs séparés par une ligne vide et les titres en « ## », donc réenregistrer une fiche conserve sa structure (test de round-trip par la route PUT). **Mesure** : 49 des 479 publiés n'ont plus qu'un bloc — exactement les 49 fiches éditées au panneau ; 430 intactes (3 à 18 blocs, 837 titres). Restauration : 43 fiches ont leurs blocs dans les seeders (rejouer en base de travail, comparer le texte, recopier `content` seul), 6 à re-sectionner à la main ; aucun dump serveur. 249 tests. |
| 2026-12-02 | 4.17 | **`articles:repair-body`** : rejoue les seeders dans une transaction annulée, compare le texte normalisé au contenu de référence et ne recopie que `content` — références, étiquettes, infobox et couverture inchangées (empreintes avant/après). Exécutée en production : 34 fiches restaurées, 15 laissées pour revue manuelle (texte divergent). Résultat : 464 des 479 publiés ont plusieurs blocs (430 avant), institutions 5/5 conformes, garde 479 acceptés. 4 tests ; 253 tests au total. |
| 2026-12-02 | 4.22 | **Chiffres et dates d'Abidjan vérifiés** : population RGPH 2021 (6 321 017 ; 3 210 983 hommes ; 3 110 034 femmes ; 1 414 136 ménages ; 4,5) et densité officielle (2 935,9/km²) exactes ; dates 1983, 2001, 1950/1951, 1985, 1957/1967/2014, 2024 et métro (37,4 km, 18 stations, 540 000/j, 66 %, janvier 2029) exactes. Seule erreur : croissance **2,5 % → 3,1 % par an** (monographie ANSTAT), corrigée au panneau avec la source `[5]` et l'appel `[1]` sur la population. 32 blocs/5 références, HTML vérifié. Aucun code modifié. |
| 2026-12-02 | 4.21 | **Superficies d'Abidjan vérifiées** : Plateau **394,5 ha (3,945 km²)** contre Attécoubé **68,2 km²** ; la page du District qualifie le Plateau de plus petite commune, ce qui justifie le retrait de la mention erronée. District **2 119 km²** (Présidence, District, JICA) et non 2 140 : texte et infobox `areaKm2` corrigés au panneau, appel `[4]` ajouté. API 32 blocs/4 références, HTML et Flutter vérifiés. Aucun code modifié. |
| 2026-12-02 | 4.20 | **Section « Dix communes, treize visages » réécrite dans Abidjan** : vérification officielle (Présidence, District autonome) — le district compte **treize communes**, les dix de la ville et Anyama, Bingerville, Songon ; l'ancien texte confondait ville et district. Cinq paragraphes lisibles remplacent le bloc fusionné, tous les repères conservés, source officielle `[4]` ajoutée, mention de superficie contredite retirée. Titre suivant désolidarisé après un premier collage (`##`), API 32 blocs/4 références, HTML et Flutter vérifiés. Aucun code modifié. |
| 2026-12-02 | 4.19 | **Section « Les pouvoirs du Parlement » rétablie** dans `assemblee-nationale` par le formulaire du panneau, à partir de la Constitution de 2016 (titre IV, art. 93 à 120) et de la fiche officielle `gouv.ci/institutions/3` ; quatre paragraphes, appel `[5]` ajouté, texte des sections existantes inchangé, rendu public vérifié (HTML et Flutter). **`articles:split-paragraphs`** : coupe les paragraphes de plus de 700 caractères aux fins de phrase, sans changer le texte normalisé, en refusant un découpage qui laisserait plus de 900 caractères ; invariants contrôlés. Abidjan passe de 26 à 28 blocs (chapeau 1 361 → 480/461/418), le paragraphe des dix communes reste insécable, 479/479 publiés multi-blocs. 4 tests ; 261 tests au total. |
| 2026-12-02 | 4.18 | **`articles:rebuild-body`** : reconstruit les blocs des 15 fiches réécrites depuis leur texte publié, avec les titres et débuts de paragraphes des seeders ou, à défaut, des titres repérés dans le texte ; seules des coupures sont ajoutées et le texte normalisé doit rester identique. 15 fiches reconstruites (Abidjan 26 blocs/9 titres), références, étiquettes, infobox et couverture identiques, 479/479 publiés en plusieurs blocs, garde 479 acceptés, institutions 5/5. 4 tests ; 257 tests au total. |
| 2026-11-02 | 1.0 | Création : consolidation du cahier des charges, de la conception UML et de la roadmap ; décisions ADR-001 à 008 ; backlog MVP. |
| 2026-11-02 | 1.1 | **Adaptation de la stack au modèle Flutter + Laravel** : Flutter (`app/`) + Laravel (`backend/`) + MySQL/Filament/Sanctum remplacent Next.js + Prisma + PostgreSQL + Auth.js. Schéma converti en MySQL (§8.2), workflow traduit en PHP (§9), API versionnée `/api/v1` (§11), CI à deux jobs (§15.4), divergences D9 et nouveaux risques R-05/R-08/R-09. |
| 2026-11-03 | 1.2 | **Hébergement et emails tranchés** : Alwaysdata remplace XAMPP dès le développement (ADR-002 révisé, ADR-008 réécrit) et Mailjet devient le relais SMTP (ADR-009). §5 stack, §7 installation (base distante, ports), §7.5 variables d'environnement, R-10, Q3/Q9 mis à jour. Guides `docs/INSTALLATION.md` et `docs/DEPLOIEMENT.md`. |
| 2026-11-13 | 2.0 | **Chiffres datés et évolutions** : chaque indicateur expose `trend` (moyenne annuelle sur cinq ans, taux composé ou points par an), `meta.data_through` dit la dernière année publiée, `data.census.growth` la croissance nationale. `GET /api/v1/places/{slug}` ajoute `estimate` : population extrapolée pour 2026 depuis le RGPH 2021, avec sa méthode et son statut d'estimation. |
| 2026-11-13 | 1.9 | **Découverte et lecture** : `GET /api/v1/timeline` (frise construite sur les récits datés, colonne `year`), `GET /api/v1/places` et `/places/{slug}` (districts, régions, villes du RGPH avec climat et articles liés), `GET /api/v1/search/suggest`. Côté app : `/chronologie`, `/lieux`, `/lieux/{slug}`, `/ma-bibliotheque` ; partage WhatsApp/X/Facebook/LinkedIn, liens profonds par section, recherche instantanée avec historique, favoris et lectures locales, thème papier/sépia/nuit, taille du texte, mode lecture seule, sommaire suivi, notes cliquables. |
| 2026-11-13 | 1.8 | **Le site à la racine** : build Flutter servi à la racine du domaine (`--base-href=/`) à côté de `index.php`, `usePathUrlStrategy()` (adresses `/statistiques`, `/articles/{slug}`, sans dièse), `backend/public/.htaccess` qui répartit `/api` et `/admin` vers Laravel, fichiers réels servis directement, reste vers `index.html`, redirection 301 des anciennes adresses `/site/`. `app/web/.htaccess` supprimé au profit de celui de la racine. |
| 2026-11-13 | 1.7 | **Récits anciens** : quatre récits supplémentaires dans `history_stories` — Agni Ndénian et Abengourou (AKIRI 2026), traversée du Comoé et nom baoulé (Akofena), royaume du Sanvi et balahinma Manlan Ahua (Académie des sciences d'outre-mer), capture de Samory Touré à Guélémou (Revue historique des armées 2013). Chaque URL contrôlée avant publication. |
| 2026-11-13 | 1.6 | **Pluviométrie et Histoire incroyable** : trois tables de climatologie (ERA5 1991-2020, six villes), `data.climate` dans l'API statistique, graphiques à axes et barres mensuelles, table `history_stories`, endpoint `/api/v1/history`, page Flutter `/histoires`. §8.2 et §11.1 mis à jour. |
| 2026-11-11 | 1.5 | **Statistiques nationales et articles enrichis** : trois tables (`country_indicators`, `country_indicator_points`, `census_divisions`), endpoint public `GET /api/v1/statistics`, page Flutter `/statistiques`, commandes `country:sync-statistics` (Banque mondiale + RGPH 2021) et `articles:enrich-sources` (infobox et références vérifiées). §8.2 et §11.1 mis à jour. |
| 2026-11-11 | 1.4 | **Répertoire des sources documentaires** : `docs/SOURCES_INFORMATION.md` recense environ 150 plateformes (institutions ivoiriennes, statistiques internationales, cartographie, patrimoine, archives, recherche, presse, droit, langues, images), chacune vérifiée par requête HTTP le 11 novembre 2026 et assortie de son statut, de sa licence et des règles de citation. Ajouté au §2 comme document de référence. |
| 2026-11-29 | 4.2 | **Dépôt pour relecture depuis l'application** : `POST /api/v1/editor/drafts/{article}/submit` réutilise `ArticleService::transition('submit')` — mêmes règles d'auteur, même jalon de version, mêmes courriels que le panneau ; l'écran `/ecrire` enregistre d'abord le texte modifié puis dépose, passe les champs en lecture seule et affiche « Déposé pour relecture : les éditeurs sont prévenus. ». Un refus du workflow revient en 422 `WORKFLOW_REFUSED`. Le site web est reconstruit et republié : le bouton existe aussi dans le navigateur, et `tools/verify_deploy.py` repasse après l'envoi. |
| 2026-11-29 | 4.1 | **Catégorie choisie, site republié** : l'éditeur de l'application ne présélectionne plus aucune catégorie — le message « Choisissez une catégorie pour enregistrer le brouillon » et un bouton inactif bloquent l'enregistrement tant que l'auteur n'a pas tranché (le serveur refuse aussi, `category` obligatoire). Le build Flutter web est reconstruit et republié dans `backend/public` (Brotli précompressé) : `/ecrire` est en ligne et vérifié avec un compte contributeur réel (formulaire ouvert, aucune catégorie cochée, création **201**, mise à jour **200**, version périmée **409**), puis le brouillon et le compte de vérification ont été supprimés. |
| 2026-11-29 | 4.0 | **Courriels par sendmail, éditeur dans l'application** : le serveur envoie par `/usr/sbin/sendmail -t -i` (`MAIL_MAILER=sendmail`, expéditeur `ivoirepedia@alwaysdata.net`), sans mot de passe — Mailjet refusait le relais (`554 Relay access denied`) et la boîte du compte refusait l'authentification (535). Côté Sprint 2, `App\Support\ArticleBody` et `ArticleSlugs` sont partagés par le panneau et l'API, `POST`/`PATCH /api/v1/editor/drafts` écrivent un brouillon avec `lock_version` comparé (**409**, ligne `editorial_actions`), et l'écran `/ecrire` (atteint par « Créer un article ») offre titre, résumé, catégorie, corps, sauvegarde manuelle et automatique toutes les 60 s. 7 cas backend, 3 cas de widgets. Le build web de production n'est pas encore republié. |
| 2026-11-29 | 3.9 | **Sauvegardes d'Alwaysdata prouvées** : `php artisan backup:run --keep=7` lancé sur le serveur écrit `db-ivoirepedia_prod-20261129-145235.sql.gz` (463 Ko) et applique la rétention ; le dump de production restauré dans `ivoirepedia_dev` redonne 480 articles (89 → 480 → 89 après retour arrière), production intacte. `BACKUP_ALERT_EMAIL=ivoirepedia@alwaysdata.net` est renseigné, mais `MAIL_MAILER=log` et le refus Mailjet (`554 Relay access denied`) gardent alerte et courriels de workflow dans `laravel.log`. La tâche planifiée du panneau reste hors de portée du serveur (`crontab` refusé, aucun jeton d'API, `~/admin/logs/jobs` vide) : elle exige une session d'administration. Aucune clé hors-site n'existe ; l'hébergeur sauvegarde déjà le compte chaque jour dans un autre datacenter, ce qui nuance la règle 3-2-1 sans la satisfaire (même compte). |
| 2026-11-29 | 3.8 | **Courriels de workflow** : `App\Services\WorkflowNotifier` envoie trois messages après le commit de la transition — `ArticleSubmitted` aux EDITOR/ADMIN en activité (hors auteur de l'action et comptes suspendus), `ArticleRevisionRequested` à l'auteur avec le commentaire obligatoire, `ArticlePublished` à l'auteur avec l'adresse publique. Envoi synchrone (pas de travailleur de file) ; un SMTP muet est journalisé et ne défait pas la transition. Quatre cas dans `ArticleWorkflowTest`. |
| 2026-11-29 | 3.7 | **Copie hors-site vérifiable** : `backup:offsite --check` interroge le disque objet archive par archive et affiche `remote=<clé> <octets>`, `absent=<clé>` ou `taille=<clé> local=… distant=…`, code 1 à la moindre différence — la preuve ne vient plus du rapport de l'envoi. `OffsiteBackups::remoteSize()` porte la lecture ; `docs/DEPLOIEMENT.md` §8.5 détaille l'ouverture du seau R2 (jeton Object Read & Write limité au seau, endpoint, région `auto`, offre gratuite) et les trois commandes de contrôle. Test : absent avant envoi, confirmé après, tronqué détecté. Le seau n'est pas encore ouvert : aucune copie n'a encore quitté l'hébergeur. |
| 2026-11-28 | 3.6 | **Formulaire d'article éprouvé sous la CSP** : le formulaire du panneau a été manipulé au navigateur, sur un serveur local qui sert la politique de l'`.htaccess` telle quelle — ajout et retrait de lignes, refus serveur rendu en ligne, aucune écriture, console vide. Le compteur de lignes lisait le **nombre** de lignes rendues : après un retrait, les index restants sont troués et la ligne suivante reprenait un index déjà pris (`infobox[1]` deux fois, un seul champ reçu par PHP, saisie écrasée). `backend/public/admin/article-form.js` lit désormais le plus grand index présent (`+ 1`) à chaque clic. En production, ce script répondait **404** (le préfixe `/admin` est confié à Laravel avant « fichiers réels ») et, `public/admin/` étant un vrai dossier, mod_dir redirigeait `/admin` vers `/admin/` **avant** le 302 de Laravel : le script vit désormais dans `backend/public/static/admin/article-form.js`, hors de tout préfixe routé, et `CspTest` vérifie que chaque `<script src>` de la page existe et ne tombe sous aucun de ces préfixes ; `ArticleFormScriptTest` verrouille la règle de numérotation (plus grand index présent + 1, jamais le nombre de lignes) et les ancrages Blade dont le script dépend. |
| 2026-11-28 | 3.5 | **CSP bloquante** : `backend/public/.htaccess` sert `Content-Security-Policy` au lieu de `Report-Only` — aucun script en ligne toléré, `'wasm-unsafe-eval'` seul élargissement de `script-src` pour CanvasKit, `img-src` et `connect-src` ouverts aux deux hôtes Wikimedia des 75 couvertures (chargées par `fetch`), moteur et police de secours Roboto servis par le site (`--no-web-resources-cdn`, sinon les deux CDN de Google sont demandés puis refusés). Les deux scripts en ligne deviennent `app/web/loading.js` (couverture Flutter, qui crée elle-même la balise du chargeur) et `backend/public/admin/article-form.js` (formulaire d'article) ; le JSON-LD des pages pré-rendues reste, non exécuté. `CspTest` (4 cas) lit le `.htaccess` déployé et le HTML rendu. |
| 2026-11-28 | 3.4 | **État des sauvegardes dans le panneau** : carte « Sauvegardes » du tableau de bord `/admin` — date du dernier dump (UTC) avec son ancienneté, date de la dernière copie hors-site (repère `.last-offsite`, écrit au premier envoi réussi, `OffsiteBackups::copiedAt()`), « désactivée »/« jamais »/« aucun » quand la valeur manque, et bandeau rouge nommant l'âge et le seuil dès 36 h. Deux `stat` par affichage, aucun appel au disque distant. Trois tests (`AdminBackupStatusTest`). |
| 2026-11-28 | 3.3 | **Copie hors-site et alerte 36 h** : `App\Support\OffsiteBackups` envoie les archives sur un disque S3 (`backup:offsite`, appelé par `backup:run` avant le repère du jour, rétention par base), `App\Support\BackupWatch` + `App\Mail\BackupStale` alertent après la réponse si le dernier dump dépasse 36 h (un courriel par jour au plus). Le chantier R-04 reste ouvert sur une seule étape : ouvrir un compte de stockage et renseigner ses quatre clés. |
| 2026-11-28 | 3.2 | **Nouvelle tentative au bout d'une heure** : le déclencheur ne s'attribue plus le succès — il pose une réservation `.backup-pending`, `backup:run` écrit le repère `.last-backup` et lève la réservation. Une réservation de plus d'une heure sans repère vaut un lancement sans effet : la requête suivante retente (au lieu d'attendre le lendemain). La case « Mentions légales » reste ouverte tant que le nom du responsable de publication n'est pas publié. |
| 2026-11-28 | 3.1 | **Mentions légales** : page `/mentions-legales` reliée au pied de page — éditeur, direction de la publication, hébergeur (identité complète d'ALWAYSDATA), licence CC BY-SA, données personnelles et signalement ; l'identité nominative du responsable reste la seule case ouverte. Côté sauvegarde, le dump est lancé dans un processus détaché : le déclencheur redevient global (une journée peut n'avoir que du trafic d'API) et une requête ne paie qu'un `stat`. |
| 2026-11-28 | 3.0 | **En-têtes de sécurité et revue du § 13** : `backend/public/.htaccess` sert HTTPS forcé (`301`), HSTS, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy` et une CSP en `Report-Only` taillée pour Flutter Web ; `docs/SECURITE.md` rejoue la checklist en production. `composer audit` (13 avis sur laravel/framework et Symfony) ramené à zéro par une montée en 13.44.1 / 7.4.25 ; `composer audit` rejoint la CI et Dependabot surveille composer, pub et les actions. Le déclencheur de sauvegarde passe du global au groupe `web` : un appel d'API ne paie plus le dump. |
| 2026-11-28 | 2.9 | **Sauvegarde quotidienne et rétention par base** : `php artisan backup:run` (seul fabricant de dumps, nommage `db-<base>-<horodatage>.sql.gz`, rétention `App\Support\BackupRetention` calculée base par base), `tools/backup_db.py` qui délègue et rapatrie, planification à 3 h 30 dans `routes/console.php` et middleware `TriggerDailyBackup` qui sauvegarde après la réponse de la première visite du jour — `crontab` est refusé au compte et la tâche du panneau n'existe pas. |
| 2026-11-28 | 2.8 | **Sauvegardes** : `tools/backup_db.py` exporte la base et les médias (`backup`), les réimporte (`restore`) et compte les tables (`counts`), tout par SSH — les identifiants ne sortent pas du serveur. Essai de restauration réussi dans `ivoirepedia_dev` (480 articles et 479 résultats, puis retour à l'état de dev), procédure dans `DEPLOIEMENT.md` §8. La sauvegarde automatique et la copie hors-site restent ouvertes. |
| 2026-11-28 | 2.7 | **Bundle du 28 novembre en ligne** : le site public sert la liste paginée partout (recherche comprise) — recherche 479 résultats paginés par douze, métadonnées sur les lignes des trois listes. Envoi par `tar`/SSH après `precompress_web.py`, contrôlé par `verify_deploy.py` (JS et wasm identiques après décompression). |
| 2026-11-27 | 2.6 | **Recherche paginée** : `/recherche` passe à `PagedArticleList` — le compteur suit ce qui est chargé (« Résultats 1 à 20 sur 479 »), « Charger la suite » demande la page suivante au serveur, et la ligne partagée porte maintenant domaine · type · date · minutes pour les trois listes (catégorie, étiquette, recherche). |
| 2026-11-27 | 2.5 | **Une seule liste d'articles** : `PagedArticleList` (`app/lib/src/ui/widgets/article_list.dart`) porte le chargement paginé, le bouton « Charger la suite » et les états vide/erreur pour la page de catégorie comme pour celle d'étiquette ; les deux écrans ne gardent que leur en-tête et leurs liens. |
| 2026-11-27 | 2.4 | **Pages d'étiquette** : route `/etiquettes/{slug}` (`TagPage`), filtre `?tag=` de l'API, clic depuis la barre de catégories d'un article, nom passé dans `?nom=`. `ArticleDetail.tags` porte désormais `ArticleTag` (nom + slug) au lieu d'une chaîne. Sprint 4 mis à jour : l'étiquette est cochée, il ne reste que la pagination de la recherche. |
| 2026-11-27 | 2.3 | **Sprints 1 à 3 évalués sur pièces** : cochés pour l'inscription et le hash, la connexion par jeton et le reset, le rate-limiting, les middleware et Policies, les slugs uniques, le brouillon du panneau, catégories/étiquettes, références, `Workflow` et ses tests, `ArticleService::transition`, les versions de jalon, la page de relecture, « Mes articles » et l'historique du panneau. Découpés : « Service article » (aucun conflit `lock_version` détecté), file de révision et « Mes articles » (panneau fait, app absente). Restent : vérification d'email, éditeur Quill et auto-save, téléversement d'images, prévisualisation, emails de workflow. ADR-004 porte désormais l'écart jeton maison / Sanctum. |
| 2026-11-27 | 2.2 | **Sprints 4 et 5 évalués sur pièces** : cases cochées pour l'accueil et la page article, les pages catégorie, la recherche, la navigation, le responsive, le tableau de bord du panneau, la confidentialité, la licence et le corpus (479 articles). Restent décochés, chacun nommé : pages étiquette, pagination des résultats de recherche, sauvegardes avec test de restauration, revue de sécurité et en-têtes HTTP, mentions légales. Critères de sortie annotés. |
| 2026-11-27 | 2.1 | **Le panneau d'administration n'est pas Filament** : le back-office est un panneau maison en Blade sur `/admin` (session par cookie, middleware `editorial`, Policies), en service avec utilisateurs, catégories, étiquettes, articles et transitions, messages. §0.1, §4 (ADR-001/004/007), §5, §6.1-6.2, §7.2, §11.1, Sprint 5 et glossaire alignés. |
| 2026-11-03 | 1.3 | **Compte d'hébergement dédié** : IVOIREPEDIA quitte le compte Alwaysdata partagé (ADR-008) — compte, site `ivoirepedia.alwaysdata.net`, dossier, bases `ivoirepedia_prod`/`ivoirepedia_dev` et utilisateur MySQL propres, phpMyAdmin par compte. §5, §7, ADR-002 et ADR-008 alignés ; aucune référence à un autre projet ne subsiste dans le dépôt. |

> **Règle de maintenance** : tout changement d'architecture, de modèle de données ou de workflow doit mettre à jour ce fichier **dans la même PR**. Un contexte obsolète est pire que pas de contexte.
