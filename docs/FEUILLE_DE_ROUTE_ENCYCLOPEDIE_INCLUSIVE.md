# Feuille de route — vers une encyclopédie inclusive complète

> **Version** : 2.0 · **Date** : 13 décembre 2026 · **Statut** : proposition à long terme, aucune phase n'est engagée.
> **Objet** : décrire où va IVOIREPEDIA, dans quel ordre, avec quels moyens, et comment savoir si l'objectif est atteint.
> **Sources** : `IVOIREPEDIA_CONTEXT.md` (règles et périmètre), `docs/IVOIREPEDIA_Document_de_Contextualisation.md` (vision : langues, oralité, faible connexion), `docs/SUIVI_DEVELOPPEMENT.md` (état réel au 12 décembre 2026), `docs/DEPLOIEMENT.md`, `docs/SECURITE.md`, `docs/SOURCES_INFORMATION.md`.
> **Convention** : ✅ existe et vérifié · 🟡 proposition, à valider · ❓ question ouverte, décision humaine requise.
> **Règle de lecture** : une « séance » est un bloc de travail comparable aux entrées du SUIVI (un sujet, testé, documenté). Les estimations sont des ordres de grandeur, pas des engagements. Aucun chiffre financier n'est avancé : chaque poste demande un devis.

---

## 1. Résumé exécutif

IVOIREPEDIA est en ligne, avec 492 articles publiés, 990 références contrôlées, un workflow de relecture et un panneau éditorial. C'est un socle solide. Ce n'est pas encore une encyclopédie inclusive complète.

Trois écarts comptent plus que les autres :

1. **La langue.** Le projet promet « un article, plusieurs langues ». Le code ne connaît qu'une langue : le français.
2. **L'oral.** La vision fait de la parole une source de plein droit. Aucun audio n'existe.
3. **L'accès.** Le public visé lit sur un téléphone d'entrée de gamme, en 2G. L'application est lourde et rien n'est disponible hors-ligne.

Le plan proposé traite ces trois écarts dans un ordre qui évite de refaire le travail : mesurer, stabiliser la confiance, traduire, oraliser, alléger, ouvrir, diffuser. Il tient en quatre horizons sur cinq ans, avec une règle simple : une phase = un écran visible, testé, documenté, jamais deux chantiers ouverts.

Le document décrit aussi le modèle éditorial, l'architecture cible, la gouvernance, les partenariats, l'économie du projet, le cadre juridique, les indicateurs et les risques. Il se veut utilisable par une personne seule aujourd'hui, et par une petite équipe demain.

---

## 2. Ce que « inclusive complète » veut dire

« Complète » ne veut pas dire « tout ». Cela veut dire : **aucun domaine majeur et aucun territoire ne reste vide**, et chaque article est sourcé et relu. « Inclusive » veut dire : **aucune barrière d'accès ni de contribution** pour les publics visés.

Définition opérationnelle proposée 🟡, en six critères mesurables :

| # | Critère | Mesure |
|---|---|---|
| I1 | Couverture territoriale | chaque district a au moins un article de territoire, un lieu et une personnalité |
| I2 | Couverture thématique | chaque domaine de la taxonomie a un article de synthèse et un minimum d'articles |
| I3 | Langues | chaque article majeur a une version en langue locale, ou une raison écrite de son absence |
| I4 | Oralité | les savoirs oraux sont enregistrés, datés, consentis et cités |
| I5 | Accès | lecture possible en mode texte ≤ 50 Ko, sans réseau, et en audio |
| I6 | Contribution | une personne qui n'écrit pas bien le français peut contribuer par la parole |

Un article « complet » n'est pas un article long. C'est un article qui répond aux questions essentielles de son type, cite ses sources et indique sa date de dernière vérification.

---

## 3. Point de départ vérifié

État au 12 décembre 2026, constaté dans le code et le journal.

| Élément | État |
|---|---|
| Articles publiés | **492** : 403 biographies, 54 territoires, 30 sujets, 5 institutions |
| Références | **990** contrôlées par requête HTTP, aucune adresse morte ; `php artisan articles:check-sources` rejoue le contrôle |
| Workflow | brouillon → soumis → en relecture → approuvé → publié ; versions aux jalons ; journal append-only |
| Rôles | READER, CONTRIBUTOR, EDITOR, ADMIN ; panneau `/admin` en Blade |
| Public | accueil, catégories, étiquettes, article, recherche + suggestions, lieux, statistiques, histoires, chronologie, sources, export, contact |
| Lecture machine | pages article pré-rendues, `sitemap.xml`, API `/api/v1` en lecture |
| Données du pays | RGPH 2021, climat 1991-2020, indicateurs annuels, récits historiques, normales par ville |
| Qualité | 358 tests backend (6 686 assertions), 97 tests Flutter, Pint, Larastan, CI |
| Surveillance | erreurs 500, disque, base, rapport des sources, tâche planifiée : cinq signaux, alertes courriel |
| Exploitation | Alwaysdata mutualisé, MySQL/MariaDB, HTTPS, sauvegardes quotidiennes, clé SSH dédiée |

Absences constatées :

- **Langue** : aucun champ de variante linguistique dans `articles` ; interface en français uniquement.
- **Audio** : aucun modèle, aucun lecteur, aucun enregistrement.
- **Hors-ligne** : aucun cache d'articles, aucun pack téléchargeable ; l'application Flutter Web reste lourde pour la 2G.
- **Communauté** : pas de page de discussion, pas de liste de suivi, pas de proposition de correction par un lecteur.
- **Mesure de complétude** : personne ne sait quels districts ou domaines n'ont aucun article.
- **Tâche planifiée du panneau** : non créée ; seul le propriétaire du compte peut le faire (`docs/DEPLOIEMENT.md` §3).

---

## 4. Comparaison avec Wikipédia

Wikipédia est une encyclopédie générale, ouverte, mondiale et mature. IVOIREPEDIA est thématique, relue et dédiée à un pays. La comparaison sert à choisir les bons combats.

### 4.1 Tableau de comparaison

| Sujet | Wikipédia | IVOIREPEDIA aujourd'hui | Ce qu'IVOIREPEDIA peut faire mieux |
|---|---|---|---|
| Étendue | monde entier, millions d'articles | 492 articles, un pays | couvrir **tout** le pays, domaine par domaine |
| Langues | un projet par langue, articles séparés | français seulement | **un article, plusieurs langues** |
| Écriture | ouverte, anonyme | revue par un éditeur | responsabilité et traçabilité claires |
| Sources | modèles de citation, surtout écrites | références typées, contrôlées par robot | **l'oral comme source de plein droit**, avec consentement |
| Communauté | discussion, suivi, patrouille, votes, arbitrage | aucun outil | petite communauté, échanges ciblés |
| Accès | web lourd, applications, Kiwix | Flutter Web + pages article légères | **mode texte, audio, hors-ligne** |
| Données | Wikidata, Commons | infobox, données du pays | données ivoiriennes reliées aux articles |
| Qualité | bandeaux, labels, bots, IA | contrôle des liens, workflow | **étiquettes de confiance lisibles** |
| Neutralité | doctrine écrite, débats publics | charte, validation interne | débats à ouvrir progressivement |
| Gouvernance | comités, votes, arbitrage | fondateur seul | règles écrites avant la croissance |
| Économie | dons, fondation, pas de publicité | un compte mutualisé | coûts sobres, pas de publicité |
| Droit | règles mondiales, juristes | licence prévue, cadre oral à écrire | consentement explicite, savoirs restreints |
| Bias connu | sous-représentation de l'Afrique et de l'oral | centré sur la Côte d'Ivoire | le sujet même du projet |

### 4.2 Trois leçons à retenir

1. **Ne pas copier l'ouverture totale.** Wikipédia passe des milliers d'heures à surveiller. Une personne seule ne peut pas. La relecture fermée reste la règle, et l'ouverture se fait par étapes contrôlées (phase 6).
2. **Copier la stabilité des citations.** Une encyclopédie citée doit produire des adresses qui ne changent pas. C'est peu coûteux et très utile aux enseignants.
3. **Ne pas copier la course au volume.** Un article de plus sans source n'apporte rien. La couverture se mesure par territoire et par domaine, pas par compteur global.

### 4.3 Trois terrains de différenciation

- **Langue locale** : un article lisible en baoulé ou en dioula, pas seulement en français.
- **Oralité** : un témoignage enregistré, daté, consenti, cité — ce que Wikipédia accepte mal.
- **Faible connexion** : une page utile à 50 Ko et un article qui s'écoute.

Le volume d'articles n'est pas un terrain à disputer.

---

## 5. Principes de conception

1. **Fiabilité avant volume.** Aucun article publié sans relecture et sans source.
2. **Une seule application backend.** Monolithe modulaire Laravel ; pas de microservice.
3. **Le mobile et la 2G d'abord.** Toute fonctionnalité se juge d'abord sur un téléphone lent.
4. **La langue locale n'est pas une traduction secondaire.** Elle a ses relecteurs et son statut.
5. **L'oral est une source, pas une illustration.** Consentement, date, lieu, langue, transcripteur.
6. **Rien sur les personnes sans leur accord quand c'est sensible.** Savoirs restreints : refus par défaut.
7. **Pas de publicité, pas de revente de données.**
8. **Chaque ajout se mesure.** Poids, temps, coût. Sinon on ne sait pas s'il aide.
9. **Une phase = un écran visible, des tests, une entrée au SUIVI.**
10. **Ce qui n'est pas maintenable par une personne ne se construit pas.**

---

## 6. Modèle éditorial cible

### 6.1 Niveaux de relecture

| Niveau | Qui | Ce qu'il vérifie | Statut produit |
|---|---|---|---|
| 1. Rédaction | CONTRIBUTOR | texte, structure, sources déclarées | DRAFT |
| 2. Relecture éditoriale | EDITOR | exactitude, style, neutralité | IN_REVIEW → APPROVED |
| 3. Validation culturelle | validateur de cercle 🟡 | usages, noms, sensibilités locales | avis joint à la décision |
| 4. Publication | ADMIN ou EDITOR | mise en ligne, date, version | PUBLISHED |

Le niveau 3 n'existe pas encore dans le code. Il peut démarrer comme **avis écrit** dans le journal éditorial, sans nouveau rôle, avant de devenir un rôle.

### 6.2 Règles de fond à écrire

- **Neutralité** : pas de prise de position politique, religieuse ou commerciale ; les controverses sont décrites avec leurs sources.
- **Biographies de personnes vivantes** : droit de réponse, prudence sur les accusations, sources de qualité obligatoires.
- **Contenus sensibles** : savoirs sacrés, initiatiques, genrés ou familiaux ; refus par défaut, accord explicite du détenteur.
- **Corrections** : toute correction est datée et visible ; une erreur signalée est traitée sous sept jours.
- **Recherche originale** : interdite. Un témoignage inédit devient une source, pas une conclusion.
- **Images** : licence et crédit obligatoires ; pas d'image sans ayant droit identifié.
- **Publicité et conflits d'intérêts** : déclaration obligatoire pour un contributeur qui écrit sur son employeur ou sa famille.

### 6.3 Parcours de contribution

| Profil | Chemin | Outil |
|---|---|---|
| Élève, étudiant | propose une correction, rédige un brouillon encadré | formulaire, éditeur |
| Enseignant | relit, propose un article, suit une classe | panneau, ateliers |
| Détenteur de savoir | enregistre un témoignage, avec consentement | relais de terrain (phase 4) |
| Relais de terrain | enregistre, transcrit, prépare un brouillon | rôle FIELD_RELAY (phase 6) |
| Chercheur | cite, signale une erreur, propose une source | export, contact |
| Diaspora | traduit, relit, finance | traduction, dons |

---

## 7. Architecture cible

### 7.1 Forme générale

```
Flutter Web / Android  ──►  API /api/v1  ──►  Services  ──►  MySQL
Pages Blade pré-rendues ─────────────────────┘         │
Panneau /admin (Blade) ────────────────────────────────┘
                                │
                        stockage local (images, audio)
                        marqueurs de surveillance (fichiers)
```

Règles inchangées (ADR-001 à 009) : un dépôt, deux applications, une base, une couche Service. Toute écriture passe par un Service.

### 7.2 Ajouts de données, par phase

| Phase | Table ou champ | Rôle |
|---|---|---|
| 1 | `coverage_targets.php` (fichier) | liste curatée des articles attendus |
| 2 | aucun | versions et actions suffisent |
| 3 | `article_locales` | une ligne par langue et par article |
| 4 | `oral_sources`, `ReferenceKind::ORAL` | source orale et son consentement |
| 5 | aucun | cache local et pages texte |
| 6 | `article_proposals`, `article_follows`, `article_discussions`, `discussion_posts`, rôle `FIELD_RELAY` | contribution et suivi |
| 7 | `articles.wikidata_id` | lien vers les données ouvertes |

Chaque ajout suit la règle du projet : migration versionnée, `FormRequest`, Policy, test HTTP.

### 7.3 Recherche

- Aujourd'hui : `LIKE` insensible à la casse, plafonné, avec suggestions.
- À partir de quelques milliers d'articles : index `FULLTEXT` MySQL sur un champ texte aplati, avec prise en charge des accents.
- Meilisearch seulement si le besoin de tolérance aux fautes est démontré. Décision à documenter dans un ADR.

### 7.4 Médias et stockage

- Images : disque local, variantes redimensionnées, crédit et licence en base.
- Audio : Opus ou AAC court, bitrate voix, durée plafonnée 🟡, chemin privé pour les contenus restreints.
- Seuil de bascule vers un stockage objet (R2 ou équivalent) : quand le disque du compte mutualisé approche de son quota, ou quand la bande passante devient un coût visible. Mesurer avant.

### 7.5 Exploitation

- Sauvegardes quotidiennes, contrôle de restauration deux fois par an.
- Surveillance existante : cinq signaux, alertes courriel, carte « À traiter ».
- Tâche planifiée du panneau : à créer par le propriétaire du compte ; sans elle, les commandes planifiées ne tournent pas.
- Déploiement : `git pull` serveur, caches reconstruits, tests avant, `/up` après.

---

## 8. Quatre horizons

### Horizon 1 — Rendre le socle complet et citable (6 mois, 2027)

**Objectif** : savoir ce qui manque, citer une version stable, ouvrir la première langue.

| Phase | Livrable phare | Effort |
|---|---|---|
| 1. Mesure de complétude | carte « Couverture » + `GET /api/v1/coverage` | 2 séances |
| 2. Confiance lisible | version figée + étiquettes de confiance | 2 séances |
| 3. Multilingue | un article en français et en baoulé | 4 à 6 séances |

**Résultat attendu** : un élève peut citer une version précise ; un lecteur baouléphone lit un article dans sa langue ; le panneau montre les trous de couverture.

**Dépendances** : décisions Q-A à Q-F ; deux relecteurs natifs pour la langue choisie.

### Horizon 2 — Faire entrer l'oral et l'accès léger (12 à 18 mois, 2027-2028)

| Phase | Livrable phare | Effort |
|---|---|---|
| 4. Oralité | source orale consentie, lecteur, article à deux voix | 3 à 5 séances |
| 5. Accès léger | pages texte ≤ 50 Ko, cache hors-ligne | 2 à 4 séances |

**Résultat attendu** : un témoignage s'écoute sur l'article ; un téléphone en 2G lit une page ; un article déjà lu s'ouvre sans réseau.

**Dépendances** : quota de stockage audio mesuré ; formulaire de consentement validé ; budget de poids écrit.

### Horizon 3 — Ouvrir la communauté et diffuser (2 à 3 ans, 2028-2029)

| Phase | Livrable phare | Effort |
|---|---|---|
| 6. Contribution | correction proposée, discussion, liste de suivi, relais de terrain | 4 à 6 séances |
| 7. Diffusion | exports PDF/EPUB, API documentée, liens Wikidata, ateliers | 2 à 3 séances |

**Résultat attendu** : une correction arrive depuis l'application et devient une version ; un article s'exporte et se cite ; une classe suit un article.

**Dépendances** : gouvernance écrite ; modération capable de tenir ; partenariat scolaire.

### Horizon 4 — Tenir l'échelle (3 à 5 ans, 2029-2031)

Objectifs 🟡 :

- **Cinq à huit langues** ouvertes, avec statut de relecture par langue.
- **Application Android native** ou PWA installable, avec packs par territoire.
- **Recherche plein texte** et, si le volume l'exige, un moteur dédié.
- **Assistant « Griot »** : réponses citées, uniquement depuis le corpus publié, avec budget d'inférence et garde-fous.
- **Hébergement** : étude de rapatriement ou de réplication en Afrique de l'Ouest ; sauvegardes hors-site déjà prévues.
- **Équipe** : un mainteneur, deux à trois éditeurs, un conseil culturel par aire culturelle.

Aucun de ces points n'est construit aujourd'hui. Ils servent à vérifier que les choix actuels ne les rendent pas impossibles.

---

## 9. Phase 1 — Mesurer la complétude

**But** : savoir ce qui manque, par domaine et par territoire, et le montrer publiquement.

**Pourquoi maintenant** : c'est le seul moyen de rendre « complète » vérifiable, et cela oriente tout le contenu des phases suivantes.

**Livrables**

- `database/data/coverage-targets.php` : liste curatée, une entrée par article attendu.

```php
return [
    ['key' => 'district-des-montagnes', 'kind' => 'territory', 'level' => 'DISTRICT'],
    ['key' => 'roi-ghibli', 'kind' => 'person', 'category' => 'personnalites'],
];
```

- `app/Support/CoverageReport.php` : rapproche cibles et articles publiés (slug, territoire, catégorie), calcule couverture par domaine et par district.
- `php artisan coverage:report` : écrit `storage/app/private/monitoring/coverage.json`, avec date, sur le modèle de `SourceCheckReport`.
- Carte « Couverture » dans `/admin`, avec les cinq districts les plus incomplets et la date du calcul.
- `GET /api/v1/coverage`, en lecture, cache 1 h.
- Page publique « Ce qui manque » dans l'application, avec lien vers la contribution.

**Données** : aucune migration. On s'appuie sur `articles`, `categories`, `census_divisions` et les slugs.

**Tests** : cible couverte, cible manquante, mauvais territoire, route API (statut et forme), commande (fichier écrit, date lisible).

**Fini quand** : la carte affiche des chiffres réels, une cible manquante est cliquable, le rapport se rejoue sans réseau.

**Estimation** : 2 séances.

---

## 10. Phase 2 — Rendre la confiance lisible

**But** : qu'un enseignant cite une version précise, et qu'un lecteur voie la qualité d'un coup d'œil.

**Livrables**

- Page publique `/articles/{slug}/versions/{number}` : contenu figé, bandeau « version du … », avertissement si une version plus récente existe, lien vers la version courante.
- `GET /api/v1/articles/{slug}?version=N`, même règle : version publiée seulement.
- `app/Support/ArticleTrust.php` : quatre marques calculées sur des données réelles — **sourcé**, **relu**, **vérifié**, **traduit**.
- Bloc « Citer cet article » : auteur collectif, titre, date de version, URL stable.
- Aide au toucher qui explique chaque marque en une phrase.

**Tests** : version inconnue → 404 ; version d'un article non publié → 404 ; la page de version ne montre pas le texte courant ; les quatre marques sur quatre cas.

**Fini quand** : une version citée reste identique après modification de l'article.

**Estimation** : 2 séances.

---

## 11. Phase 3 — Multilingue

**But** : un article, plusieurs langues, sans dupliquer l'article.

**Pourquoi maintenant** : c'est la promesse centrale ; tout ce qui suit s'y rattache.

**Livrables**

- Migration `article_locales` :

```sql
CREATE TABLE article_locales (
  id            CHAR(36) PRIMARY KEY,
  article_id    CHAR(36) NOT NULL,
  locale        VARCHAR(10) NOT NULL,
  title         VARCHAR(255) NOT NULL,
  summary       VARCHAR(500) NOT NULL,
  content       JSON NOT NULL,
  source_locale VARCHAR(10) NULL,
  status        VARCHAR(20) NOT NULL,   -- DRAFT | REVIEWED | PUBLISHED
  author_id     CHAR(36) NOT NULL,
  reviewer_id   CHAR(36) NULL,
  reviewed_at   TIMESTAMP NULL,
  content_hash  CHAR(64) NOT NULL,
  UNIQUE (article_id, locale)
);
```

- `config/locales.php` : code, nom, sens d'écriture, statut (ouverte, en préparation).
- `TranslationService` : créer depuis le français, enregistrer, soumettre, publier. Mêmes policies que le workflow.
- Sélecteur de langue sur la page article ; repli sur le français, avec mention « non traduit ».
- Panneau « Traductions » dans `/admin` : à faire, en relecture, publiées, par langue.
- `GET /api/v1/articles/{slug}?lang=bci` et champ `available_locales`.

**Règles** : le français reste la référence ; pas de publication sans relecteur ; une variante partielle le dit clairement.

**Tests** : repli quand la variante manque ; publication refusée sans relecteur ; unicité (article, langue) ; permissions ; API avec `lang`.

**Fini quand** : un article se lit en deux langues, avec une adresse par langue, et le panneau montre l'état des traductions.

**Estimation** : 4 à 6 séances, plus la relecture native, hors code.

---

## 12. Phase 4 — Oralité

**But** : faire de l'oral une source de plein droit, avec consentement et traçabilité.

**Livrables**

- Migration `oral_sources` :

```sql
CREATE TABLE oral_sources (
  id                CHAR(36) PRIMARY KEY,
  article_id        CHAR(36) NULL,
  speaker_name      VARCHAR(200) NOT NULL,
  speaker_role      VARCHAR(100) NULL,
  territory_id      CHAR(36) NULL,
  language          VARCHAR(10) NOT NULL,
  recorded_at       DATE NOT NULL,
  recorded_by       CHAR(36) NOT NULL,
  duration_seconds  INT NULL,
  audio_path        VARCHAR(500) NOT NULL,
  transcript        MEDIUMTEXT NULL,
  transcript_status VARCHAR(20) NOT NULL,  -- NONE | DRAFT | REVIEWED
  consent_at        TIMESTAMP NOT NULL,
  consent_note      VARCHAR(500) NULL,
  diffusion         VARCHAR(20) NOT NULL,  -- PUBLIC | RESTRICTED
  created_at        TIMESTAMP NULL
);
```

- `ReferenceKind::ORAL` : la source orale apparaît dans la section des sources comme les autres.
- Téléversement dans `/admin` : fichier, métadonnées, consentement obligatoire, durée et format contrôlés.
- Lecteur audio sur la page article et dans l'application, avec téléchargement séparé.
- `RESTRICTED` : fichier jamais servi publiquement, route signée avec contrôle de rôle.
- Article à deux voix : le texte, puis sa lecture par un habitant, créditée.

**Contraintes** : consentement obligatoire ; refus de diffusion prioritaire ; quota de stockage mesuré avant ouverture.

**Tests** : téléversement refusé sans consentement ; source restreinte invisible pour un anonyme (403) ; source publique listée ; référence ORAL dans la bonne section.

**Fini quand** : un article affiche une source orale avec son consentement, et une source restreinte ne fuit pas.

**Estimation** : 3 à 5 séances.

---

## 13. Phase 5 — Accès léger et hors-ligne

**But** : lire en 2G, et lire sans réseau.

**Livrables**

- Mesure d'abord : accueil, article, catégorie, recherche — poids transféré sur profil « Slow 3G », chiffres au SUIVI.
- Pages **mode texte** servies par Laravel : `/texte`, `/texte/categories/{slug}`, `/texte/recherche`, dans le style de la page article pré-rendue. Budget cible ≤ 50 Ko.
- Lien « version texte » depuis l'application et depuis la page article.
- Cache local des derniers articles lus, avec page « Mes lectures hors-ligne ».
- `GET /api/v1/offline-pack?district=…` 🟡 : archive par territoire, taille annoncée avant téléchargement.
- `Save-Data` : bascule automatique vers le mode texte.

**Tests** : pages texte (statut, contenu, absence de script lourd) ; repli quand le cache est vide ; budget de poids vérifié.

**Fini quand** : un téléphone en 2G ouvre un article en mode texte, et un article déjà lu s'ouvre sans réseau.

**Estimation** : 2 à 4 séances.

---

## 14. Phase 6 — Communauté et contribution inclusive

**But** : permettre aux lecteurs de corriger, discuter et suivre, et aux détenteurs de savoirs de contribuer sans écrire.

**Livrables**

- `article_proposals` : correction proposée (section, texte, justification) ; l'éditeur accepte ou refuse avec un motif ; l'acceptation passe par le Service, donc crée une version.
- `article_follows` : liste de suivi ; notification groupée hebdomadaire, jamais un courriel par modification.
- `article_discussions` + `discussion_posts` : une page par article, comptes vérifiés, débit limité, masquage par un ADMIN.
- Rôle `FIELD_RELAY` : crée un brouillon de source orale et un brouillon d'article, ne publie jamais.
- Écran « Proposer une correction » dans l'application, depuis chaque article.
- Panneaux « Propositions » et « Discussions » dans `/admin`, avec compteur sur « À traiter ».

**Garde-fous** : pas de commentaire anonyme ; pas de fil social ; un sujet par page ; tout est modérable et daté.

**Tests** : proposition refusée à un anonyme ; acceptation qui crée une version et une action ; masquage d'un message ; relais qui ne peut pas publier.

**Fini quand** : une correction proposée depuis l'application arrive au panneau et devient une version après acceptation.

**Estimation** : 4 à 6 séances.

---

## 15. Phase 7 — Diffusion

**But** : sortir l'encyclopédie de son site.

**Livrables**

- Export par article : PDF (mise en page simple, sources incluses) et EPUB ; décider de la dépendance avant de l'ajouter (CONTEXT §5).
- `docs/API.md` et page publique qui résume l'API.
- `articles.wikidata_id` : lien sortant, contrôle de cohérence (dates, lieu).
- `sitemap.xml` étendu aux versions et aux langues, avec `hreflang`.
- Pack hors-ligne global, au format lisible par Kiwix si le format est stable.
- Page « Ateliers » et suivi des classes adoptantes.

**Tests** : export non vide et sourcé ; `hreflang` correct ; sitemap valide.

**Fini quand** : un article s'exporte, se cite et se retrouve depuis un moteur, en français et en langue locale.

**Estimation** : 2 à 3 séances, hors partenariats.

---

## 16. Fonctionnalités innovantes

| # | Fonctionnalité | Ce qu'elle apporte | Phase | Effort | Risque |
|---|---|---|---|---|---|
| 1 | Carte des trous de savoir | montre publiquement ce qui manque | 1 | faible | référentiel à tenir |
| 2 | Étiquettes de confiance | qualité lisible sans lire l'historique | 2 | faible | simplifier à l'excès |
| 3 | Version citable figée | usage scolaire et citation | 2 | faible | aucun |
| 4 | Glossaire nouchi au toucher | compréhension immédiate | 3 | faible | dictionnaire à valider |
| 5 | Article à deux voix | lecture enregistrée par un habitant | 4 | moyen | qualité audio, consentement |
| 6 | Passeport du détenteur de savoir | identité, consentement, diffusion, attribution | 4 | moyen | cadre juridique |
| 7 | Relais de terrain | contribution sans écriture | 4 et 6 | moyen | formation, fraude |
| 8 | Demande d'article votée | la demande guide le contenu | 6 | moyen | votes détournés |
| 9 | Classe adoptante | suivi d'un article par une classe | 6 et 7 | moyen | dépend d'un partenariat |
| 10 | Carte culturelle par district | articles, lieux, audio sur une carte | 5 | moyen | données géographiques à tenir |
| 11 | Itinéraire de lecture | parcours thématique (gastronomie, histoire) | 5 | faible | curation |
| 12 | Mode kiosque | tablette hors-ligne pour atelier ou musée | 5 | moyen | matériel |
| 13 | Veille des sources | alerte quand une source citée change ou meurt | 2 | moyen | déjà amorcé par `check-sources` |
| 14 | Atelier de transcription | plusieurs personnes corrigent un transcript | 4 | moyen | coordination |
| 15 | Assistant « Griot » | réponse citée depuis le corpus validé | après 7 | élevé | coût, erreurs, dépendance |

Les cinq premières se construisent avec le cadre actuel. Les suivantes demandent des décisions et, pour la 15, un budget qui n'existe pas.

---

## 17. Inclusion et accessibilité

Public visé : élève, étudiant, enseignant, grand public urbain, populations rurales, détenteurs de savoirs, chercheurs, diaspora.

| Barrière | Réponse | Phase |
|---|---|---|
| Connexion lente ou chère | mode texte ≤ 50 Ko, images différées, audio compressé | 5 |
| Pas de réseau | cache des articles lus, packs par territoire | 5 |
| Faible alphabétisation | audio, article à deux voix, interface simple | 4 |
| Langue | variantes par langue, repli clair | 3 |
| Handicap visuel | contraste, taille de police, lecteur d'écran, textes alternatifs | 2 et continue |
| Handicap auditif | transcriptions des sources orales | 4 |
| Handicap moteur | cibles tactiles larges, navigation clavier | continue |
| Téléphone ancien | budget de performance testé sur profil lent | 5 |
| Genre et territoires | cibles de couverture par district et par domaine | 1 |
| Contribution sans écrire | enregistrement guidé, relais de terrain | 4 et 6 |

Cible d'accessibilité 🟡 : WCAG 2.2 niveau AA pour les pages publiques, vérifiée à chaque phase, pas une fois pour toutes.

---

## 18. Stratégie de contenu

### 18.1 Seuils de couverture

Proposition 🟡, à réviser chaque trimestre :

- **14 districts** : un article de territoire, trois lieux, cinq personnalités chacun.
- **Chaque domaine** de la taxonomie : un article de synthèse sourcé.
- **Patrimoine** : un article par pratique culturelle majeure recensée (danse, fête, instrument, plat).
- **Langues** : une fiche par langue documentée, avec son statut.
- **Histoire** : une frise continue, sans trou de plus de dix ans.

### 18.2 Qualité par type

| Type | Questions minimales |
|---|---|
| Biographie | naissance, mort, origine, formation, œuvre, sources |
| Territoire | statut, population et année, superficie, limites, langues |
| Institution | nom officiel, création, missions, siège, sources |
| Sujet | définition, histoire, usages, controverses, sources |

### 18.3 Sourçage

- Deux sources indépendantes pour un fait contesté.
- Une source officielle pour un chiffre.
- L'oral est cité avec locuteur, date, lieu, langue et consentement.
- Une adresse morte est remplacée ou archivée ; `articles:check-sources` le vérifie chaque semaine.

### 18.4 Images

- Commons ou ayant droit identifié, crédit et licence en base.
- Pas d'image de personne sans accord quand elle est identifiable et le sujet sensible.
- Variantes redimensionnées, jamais l'original servi à un téléphone.

---

## 19. Communauté et gouvernance

### 19.1 Étapes

| Étape | Quand | Règle |
|---|---|---|
| Fondateur seul | aujourd'hui | `ALLOW_SELF_REVIEW=true`, à désactiver au premier éditeur |
| Premier éditeur | dès maintenant | deux personnes pour publier un sujet sensible 🟡 |
| Comité éditorial | 3 éditeurs ou plus | décisions écrites, majorité simple |
| Conseil culturel | phase 4 | avis par aire culturelle, joint à la décision |
| Médiation | phase 6 | un médiateur, mandat d'un an |

### 19.2 Règles écrites à produire

- Charte éditoriale (neutralité, sources, corrections) : existe en page publique, à compléter.
- Règles de contribution et de modération (phase 6).
- Politique de confidentialité et de données personnelles (existe, à vérifier).
- Politique de retrait d'un contenu (personne concernée, savoir restreint).
- Registre des décisions : `docs/adr/` pour la technique, SUIVI pour le produit.

### 19.3 Reconnaissance

- Page contributeur publique : articles rédigés, relus, traduits, sources apportées.
- Remerciement automatique après une publication.
- Badges sobres, pas de classement.
- Attestation de contribution pour un étudiant ou un relais de terrain, sur demande.

---

## 20. Partenariats

| Partenaire | Apport | Contrepartie | Quand |
|---|---|---|---|
| Écoles et lycées | articles, relecture, ateliers | visibilité, attestations | phase 6 |
| Universités | expertise, relecture académique | stage, recherche | phase 3 |
| Institutions culturelles | archives, images, salles | mention, accès | phase 4 |
| Bibliothèques et archives | fonds numérisés, droits | valorisation | phase 7 |
| Médias | vérification, diffusion | crédit de source | continu |
| Communauté Wikimedia locale 🟡 | images libres, méthode, relecture | lien, partage | phase 7 |
| Bailleurs culturels et éducatifs | financement | rapport d'usage | continu |

Chaque partenariat demande une convention écrite : objectif, livrables, droits sur les contenus, durée, sortie.

---

## 21. Économie du projet

Aujourd'hui : un compte mutualisé, un domaine, une boîte courriel, un dépôt Git. Coût faible, porté par une personne.

Postes à venir, sans chiffre tant qu'il n'y a pas de devis :

| Poste | Déclencheur | Option sobre |
|---|---|---|
| Stockage audio | phase 4 | compression, durée plafonnée, quota surveillé |
| Hébergement plus large | trafic ou base qui grandit | changement d'offre chez le même hébergeur |
| Sauvegarde hors-site | déjà prévu, désactivé | stockage objet à bas coût |
| Relecture native | phase 3 | indemnités ponctuelles, pas de salariat |
| Juriste | phase 4 | consultation unique, modèles de consentement |
| Design et accessibilité | phase 5 | prestation courte |
| Bandwidth vidéo | jamais au programme | pas de vidéo lourde |

Ressources possibles 🟡 : dons, subventions culturelles ou éducatives, prestations d'ateliers, soutien institutionnel. Interdits maintenus : publicité, revente de données, contenus sponsorisés non signalés.

Règle : aucun engagement pluriannuel sans trésorerie identifiée. Un poste non financé reste dans « reste à faire ».

---

## 22. Cadre juridique et éthique

- **Licence du contenu** : CC BY-SA 4.0 (prévue) ; à confirmer avant d'ouvrir les contributions.
- **Code** : licence du dépôt, à vérifier et afficher.
- **Droit à l'image** : accord écrit pour toute personne identifiable ; exceptions documentées.
- **Consentement oral** : formulaire lisible, portée de diffusion, droit de retrait.
- **Données personnelles** : loi ivoirienne sur la protection des données (2013-450) et principes RGPD ; à confirmer avec un juriste ; registre des traitements.
- **Mineurs** : contribution scolaire encadrée, pas de données personnelles inutiles.
- **Savoirs restreints** : refus par défaut, accord explicite, retrait possible.
- **Droit de réponse** : procédure écrite pour une personne mise en cause.
- **Archives** : une version publiée reste accessible ; une correction ajoute, elle n'efface pas.

---

## 23. Technique, qualité et exploitation

### 23.1 Règles inchangées

- Tests avant commit : `composer test`, `composer format:check`, `composer analyse` ; côté Flutter, format, analyse, tests.
- Une entrée datée au SUIVI par séance.
- Conventional Commits en anglais ; `origin/main` au même niveau.
- Pas de dépendance sans justification écrite.

### 23.2 Budgets techniques 🟡

| Élément | Budget | Vérifié par |
|---|---|---|
| Page article en mode texte | ≤ 50 Ko | mesure, phase 5 |
| Page standard | ≤ 500 Ko hors médias | mesure |
| Réponse API lue | < 300 ms au 95e centile | sonde |
| Surveillance par requête | < 3 ms | déjà mesurée (1,2–1,7 ms) |
| Audio d'une source | ≤ 10 min, ≤ 1 Mo | contrôle à l'envoi |
| Image de couverture | ≤ 200 Ko par variante | contrôle à l'envoi |

### 23.3 Dette et robustesse

- Purge des articles supprimés après 90 jours (prévue, non faite).
- Tests qui écrivent dans `storage/app/private/source-checks/` : hygiène à traiter.
- `ALLOW_SELF_REVIEW` à désactiver dès le premier éditeur.
- Tâche planifiée du panneau : à créer.
- Sauvegarde hors-site : clés à fournir.
- Surveillance externe : service à choisir.
- Sanctum : écart ADR-004 à trancher (jeton maison ou retour à Sanctum).

### 23.4 Sécurité

- En-têtes HTTP vérifiés (`docs/SECURITE.md`), à revérifier après chaque changement d'infrastructure.
- Validation serveur sur toute entrée, policies sur toute action.
- Limitation de débit sur connexion, inscription, recherche, contact, propositions.
- Téléversements : type contrôlé, taille plafonnée, nom aléatoire, chemin hors racine web.
- Journalisation sans données sensibles.

---

## 24. Mesure et apprentissage

| Indicateur | Source | Cible indicative |
|---|---|---|
| Taux de couverture des cibles | `coverage.json` | 60 % fin phase 1, 80 % un an plus tard |
| Articles avec au moins une référence | `article_references` | 100 % |
| Articles avec audio | `oral_sources` | 50 à la fin de la phase 4 |
| Articles traduits | `article_locales` | 100 en baoulé la première année |
| Poids d'une page texte | mesure CI | ≤ 50 Ko |
| Corrections proposées acceptées | `article_proposals` | 1 sur 3 |
| Délai de relecture | `editorial_actions` | moins de 7 jours |
| Sources mortes | `check-sources` | 0 en attente |
| Langues ouvertes | `config/locales.php` | 1 en 2027, 3 en 2029 |

Sans outil d'analytique : on mesure avec les données du projet, les journaux du serveur et des sondes ponctuelles. Pas de traceur tiers, pas de cookie publicitaire.

Rythme : revue trimestrielle de la feuille de route, mise à jour du SUIVI à chaque séance, bilan annuel écrit.

---

## 25. Risques

| Risque | Probabilité | Effet | Réponse |
|---|---|---|---|
| Développeur seul | forte | phases qui s'étalent | une phase à la fois, écran visible |
| Relecture en langue locale | forte | traductions non publiables | deux relecteurs avant la phase 3 |
| Stockage audio | moyenne | quota dépassé | mesurer, compresser, plafonner |
| Consentement mal recueilli | moyenne | atteinte aux personnes | formulaire, trace, retrait |
| Référentiel de couverture arbitraire | moyenne | objectif contesté | publier la méthode, réviser |
| Communauté naissante | forte | propositions sans suite | un relecteur suffit, suivre le délai |
| Dépendance à l'hébergeur | moyenne | migration coûteuse | sauvegardes, schéma standard, pas de service propriétaire |
| Coût de l'IA | certaine | assistant impossible | phase tardive, budget séparé |
| Partenariat qui échoue | moyenne | ateliers annulés | ne rien construire qui en dépende |
| Usurpation ou vandalisme | moyenne | confiance atteinte | comptes vérifiés, journal, masquage |

---

## 26. Ordre de travail proposé (backlog)

Taille : S (une séance ou moins), M (deux à trois), L (quatre et plus).

| # | Tâche | Phase | Taille | Dépend de |
|---|---|---|---|---|
| 1 | Référentiel de couverture (fichier) | 1 | S | — |
| 2 | `CoverageReport` + commande | 1 | M | 1 |
| 3 | Carte « Couverture » dans `/admin` | 1 | S | 2 |
| 4 | `GET /api/v1/coverage` | 1 | S | 2 |
| 5 | Page publique « Ce qui manque » | 1 | M | 4 |
| 6 | Page de version figée | 2 | M | — |
| 7 | API `?version=` | 2 | S | 6 |
| 8 | `ArticleTrust` et étiquettes | 2 | M | — |
| 9 | Bloc « Citer cet article » | 2 | S | 6, 8 |
| 10 | Décisions Q-A à Q-F | 3 | S | humain |
| 11 | Table et service de traductions | 3 | L | 10 |
| 12 | Sélecteur de langue | 3 | M | 11 |
| 13 | Panneau « Traductions » | 3 | M | 11 |
| 14 | API `lang` et `available_locales` | 3 | S | 11 |
| 15 | Glossaire nouchi au toucher | 3 | M | 11 |
| 16 | Formulaire de consentement | 4 | S | juriste |
| 17 | Table `oral_sources` et envoi | 4 | L | 16 |
| 18 | Lecteur audio (web et app) | 4 | M | 17 |
| 19 | Route protégée pour source restreinte | 4 | S | 17 |
| 20 | Article à deux voix | 4 | M | 18 |
| 21 | Mesure de poids des pages | 5 | S | — |
| 22 | Pages texte (accueil, catégorie, recherche) | 5 | L | 21 |
| 23 | Cache hors-ligne des articles lus | 5 | M | 22 |
| 24 | Bascule `Save-Data` | 5 | S | 22 |
| 25 | Pack hors-ligne par district | 5 | M | 23 |
| 26 | Table et écran des propositions | 6 | L | — |
| 27 | Liste de suivi et notification groupée | 6 | M | — |
| 28 | Discussions par article | 6 | L | — |
| 29 | Rôle `FIELD_RELAY` | 6 | M | 17 |
| 30 | Exports PDF et EPUB | 7 | M | décision |
| 31 | Documentation de l'API | 7 | M | — |
| 32 | `wikidata_id` et lien | 7 | S | — |
| 33 | `hreflang` et sitemap par langue | 7 | S | 11 |
| 34 | Page « Ateliers » | 7 | S | partenariat |
| 35 | Purge des articles supprimés | dette | S | — |
| 36 | Hygiène des tests et du stockage | dette | S | — |
| 37 | Désactiver `ALLOW_SELF_REVIEW` | dette | S | premier éditeur |
| 38 | Tâche planifiée du panneau | dette | S | propriétaire |
| 39 | Sauvegarde hors-site | dette | M | clés |
| 40 | Surveillance externe | dette | S | service |

Les tâches 1 à 5 forment le premier bloc. Rien ne dépend d'une décision ouverte.

---

## 27. Ce qu'on ne fait pas

- Commentaires ouverts et anonymes.
- Fil social, messagerie privée, publicité, revente de données.
- Gamification lourde (points, classements).
- Modération par IA, assistant génératif avant la phase 7.
- 3D, visites virtuelles, place de marché.
- Microservices, Elasticsearch, Kubernetes : le monolithe tient.
- Vidéo lourde, NFT, crypto.
- Ouverture de l'écriture à tous avant la phase 6 et une gouvernance écrite.

---

## 28. Décisions ouvertes

| # | Question | Options | Recommandation | Échéance |
|---|---|---|---|---|
| Q-A | Première langue d'article | baoulé (bci), dioula (dyu), autre | baoulé, sous réserve des relecteurs | phase 3 |
| Q-B | Statut du nouchi | langue, variante de lecture, glossaire | glossaire et variante | phase 3 |
| Q-C | Licence du contenu | CC BY-SA 4.0 | confirmer | avant contribution |
| Q-D | Consentement oral | écrit, enregistré, les deux | les deux | phase 4 |
| Q-E | Savoirs restreints | partiel, sur demande, refus | refus par défaut | phase 4 |
| Q-F | Stockage audio | disque, stockage objet | mesurer d'abord | phase 4 |
| Q-G | Ouverture des corrections | tous comptes, comptes vérifiés | vérifiés | phase 6 |
| Q-H | Modération des discussions | éditeur, admin | éditeur, admin en appel | phase 6 |
| Q-I | Rapatriement de l'hébergement | rester, répliquer | répliquer | horizon 4 |
| Q-J | Assistant « Griot » | API externe, modèle hébergé | décider après phase 7 | horizon 4 |

---

## 29. Prochaine séance

**Sujet** : phase 1, premier bloc — le référentiel de complétude et son rapport.

1. `database/data/coverage-targets.php` : les 14 districts et 40 à 60 cibles.
2. `app/Support/CoverageReport.php` : rapprochement par slug et territoire, totaux par domaine et district.
3. `php artisan coverage:report` : écrit `monitoring/coverage.json` avec la date.
4. Carte « Couverture » dans `/admin`, avec les cinq districts les plus incomplets.
5. `GET /api/v1/coverage`, en lecture, cache 1 h.
6. Tests : couvert, manquant, mauvais territoire, route API, commande.

**Fini quand** : la carte affiche des chiffres réels, le rapport se rejoue, un test le prouve.

---

## 30. Annexes

### 30.1 Glossaire

| Terme | Définition |
|---|---|
| Variante linguistique | contenu d'un article dans une langue donnée |
| Source orale | témoignage enregistré, daté, consenti, avec transcripteur |
| Détenteur de savoir | personne reconnue par sa communauté comme dépositaire d'un savoir |
| Savoir restreint | savoir à diffusion limitée (sacré, initiatique, genré, familial) |
| Relais de terrain | contributeur qui enregistre et transmet, sans publier |
| Étiquette de confiance | marque lisible indiquant source, relecture, vérification, traduction |
| Mode texte | rendu quasi pur, cible ≤ 50 Ko |
| Pack hors-ligne | lot d'articles téléchargeable par territoire ou thème |
| Couverture | part des cibles attendues déjà traitées |

### 30.2 Contrat API cible (ajouts)

| Méthode | Route | Accès | Phase |
|---|---|---|---|
| GET | `/api/v1/coverage` | public | 1 |
| GET | `/api/v1/articles/{slug}?version=N` | public | 2 |
| GET | `/api/v1/articles/{slug}?lang=bci` | public | 3 |
| GET | `/api/v1/articles/{slug}/locales` 🟡 | public | 3 |
| GET | `/api/v1/oral-sources/{id}` | public ou authentifié selon diffusion | 4 |
| GET | `/api/v1/offline-pack?district=…` 🟡 | public | 5 |
| POST | `/api/v1/proposals` | authentifié | 6 |
| POST | `/api/v1/articles/{slug}/follow` | authentifié | 6 |

### 30.3 Liste de contrôle d'une phase

- [ ] Décisions ouvertes tranchées.
- [ ] Livrables accessibles par le chemin normal.
- [ ] Tests ajoutés à la suite existante, verts.
- [ ] Format et analyse verts.
- [ ] Mesure écrite (poids, temps, coût).
- [ ] Entrée au SUIVI.
- [ ] Documentation mise à jour.
- [ ] Commit poussé sur `origin/main`.
- [ ] Rien de cassé en production (`/up`, page article, panneau).

### 30.4 Journal des versions

| Date | Version | Changement |
|---|---|---|
| 2026-12-13 | 1.0 | Première feuille de route : état des lieux, comparaison, sept phases, dix fonctionnalités, indicateurs, risques. |
| 2026-12-13 | 2.0 | Version longue : définition de l'inclusion, modèle éditorial, architecture cible, quatre horizons, inclusion et accessibilité, stratégie de contenu, gouvernance, partenariats, économie, juridique, exploitation, backlog de 40 tâches, décisions ouvertes et annexes. |
