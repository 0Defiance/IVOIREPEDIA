# Feuille de route — vers une encyclopédie inclusive complète

> **Version** : 1.0 · **Date** : 13 décembre 2026 · **Statut** : proposition, aucune phase n'est engagée.
> **Portée** : sept phases ordonnées, de la mesure de complétude à la diffusion, avec pour chacune les livrables, les tests et le critère de fin.
> **Sources** : `IVOIREPEDIA_CONTEXT.md` (règles et périmètre), `docs/IVOIREPEDIA_Document_de_Contextualisation.md` (vision : langues, oralité, faible connexion), `docs/SUIVI_DEVELOPPEMENT.md` (état réel au 12 décembre 2026).
> **Règle de lecture** : une estimation en « séances » vaut un bloc de travail comparable aux entrées du SUIVI (une séance = un sujet, testé et documenté). Ce sont des ordres de grandeur, pas des engagements.

---

## 1. Point de départ vérifié

Ce qui existe au 12 décembre 2026, constaté dans le code et le journal :

| Élément | État |
|---|---|
| Articles publiés | **492** : 403 biographies, 54 territoires, 30 sujets, 5 institutions |
| Références | **990** contrôlées par requête HTTP, aucune adresse morte ; contrôle rejouable par `php artisan articles:check-sources` |
| Workflow | brouillon → soumis → en relecture → approuvé → publié, avec versions aux jalons et journal append-only |
| Rôles | READER, CONTRIBUTOR, EDITOR, ADMIN ; panneau `/admin` en Blade |
| Public | accueil, catégories, étiquettes, article, recherche + suggestions, lieux, statistiques, histoires, chronologie, sources, export, contact |
| Lecture machine | pages article pré-rendues en Blade, `sitemap.xml`, API `/api/v1` en lecture |
| Données du pays | RGPH 2021 (districts, régions, villes), climat 1991-2020, indicateurs annuels, récits historiques |
| Qualité | 358 tests backend, 97 tests Flutter, Pint, Larastan, CI |
| Surveillance | erreurs 500, disque, base, rapport des sources, tâche planifiée : cinq signaux et alertes courriel |

Ce qui manque, constaté de la même façon :

- **Une seule langue** : aucun champ de variante linguistique dans `articles`, aucune interface traduite. C'est l'écart le plus large avec la vision du document de contextualisation.
- **Aucun audio** : pas de modèle, pas de lecteur, pas d'enregistrement.
- **Aucun hors-ligne** : pas de cache d'articles, pas de pack téléchargeable ; l'application Flutter Web reste lourde pour la 2G.
- **Aucun outil communautaire** : pas de page de discussion, pas de liste de suivi, pas de proposition de modification par un lecteur.
- **Aucune mesure de complétude** : personne ne sait quels districts ou quels domaines n'ont aucun article.

---

## 2. Comparaison avec Wikipédia

Wikipédia est une encyclopédie générale, ouverte et mondiale. IVOIREPEDIA est une encyclopédie thématique, relue et dédiée à un pays. La comparaison sert à choisir les bons combats, pas à copier.

| Sujet | Wikipédia | IVOIREPEDIA aujourd'hui | Ce qu'IVOIREPEDIA peut faire mieux |
|---|---|---|---|
| Étendue | monde entier, millions d'articles | 492 articles, un pays | couvrir **tout** le pays, domaine par domaine |
| Langues | un projet par langue, articles séparés | français seulement | **un article, plusieurs langues** (vision d'origine) |
| Écriture | ouverte, anonyme | revue par un éditeur | traçabilité et responsabilité claires |
| Sources | modèles de citation, surtout écrites | références typées et contrôlées par robot | **l'oral comme source de plein droit**, avec consentement |
| Communauté | discussion, suivi, patrouille, votes | aucun outil | petite communauté, échanges ciblés |
| Accès | web lourd, applications, Kiwix | Flutter Web + pages article légères | **mode texte et audio** pour la 2G et les non-lecteurs |
| Données | Wikidata, Commons | infobox, données du pays | données ivoiriennes reliées aux articles |
| Qualité | bandeaux, labels, bots | contrôle des liens, workflow | **étiquettes de confiance lisibles** |
| Neutralité | doctrine écrite, débats publics | charte, validation interne | débats à ouvrir progressivement |

Trois terrains de différenciation, dans cet ordre : **la langue locale, l'oral, l'accès à faible connexion**. Le volume n'est pas un terrain à disputer.

---

## 3. Ordre des phases et raison de cet ordre

1. **Mesurer** avant d'affirmer « complète ». Sans référentiel, le mot reste une intention et le travail de contenu se disperse.
2. **Stabiliser la confiance** avant d'ouvrir : une encyclopédie qui cite doit produire des liens stables.
3. **Traduire** avant d'enregistrer : une source orale se rattache à un article et à une langue ; si le modèle multilingue arrive après, tout est repris.
4. **Oraliser** : poser la source orale et son consentement une seule fois, puis l'utiliser partout (article, audio, validation).
5. **Alléger** : une fois qu'il y a plus à lire (langues, audio), rendre l'accès possible en 2G devient rentable.
6. **Ouvrir** la contribution : les outils communautaires n'ont de sens qu'avec un corpus et des règles stables.
7. **Diffuser** : exports, API documentée, partenariats, une fois le reste tenu.

Chaque phase produit un écran accessible, des tests ajoutés à la suite existante et une entrée au SUIVI — les trois conditions d'`AGENTS.md`.

---

## 4. Décisions à trancher avant la phase 3

| # | Question | Options | Recommandation |
|---|---|---|---|
| Q-A | Première langue d'article | baoulé (bci), dioula (dyu), autre | **baoulé**, le plus grand nombre de locuteurs ; valider les codes avec des locuteurs |
| Q-B | Statut du nouchi | langue d'article, variante de lecture, glossaire | **glossaire et variante de lecture**, pas un article séparé |
| Q-C | Licence du contenu | CC BY-SA 4.0 (prévue) | confirmer avant d'ouvrir les contributions |
| Q-D | Consentement oral | écrite, enregistré, les deux | **enregistré + trace écrite**, avec portée de diffusion |
| Q-E | Savoirs restreints | publication partielle, accès sur demande, refus | **refus par défaut**, sauf accord explicite du détenteur |
| Q-F | Coût de stockage audio | disque Alwaysdata, stockage objet | mesurer avant la phase 4 ; le disque mutualisé a un quota |

---

## 5. Phase 1 — Mesurer la complétude

**But** : savoir ce qui manque, par domaine et par territoire, et le montrer publiquement.

**Pourquoi maintenant** : c'est le seul moyen de rendre « complète » vérifiable ; cela oriente aussi tout le contenu des phases suivantes.

**Livrables**

- `database/data/coverage-targets.php` : liste curatée d'articles attendus, une entrée par sujet attendu, avec son domaine et son territoire. Format proposé :

```php
return [
    ['key' => 'district-des-montagnes', 'kind' => 'territory', 'level' => 'DISTRICT', 'expected' => true],
    ['key' => 'roi-ghibli', 'kind' => 'person', 'category' => 'personnalites', 'expected' => true],
];
```

- `app/Support/CoverageReport.php` : rapproche les cibles des articles publiés (slug, territoire, catégorie) et calcule : cibles couvertes, manquantes, taux par domaine, taux par district.
- `php artisan coverage:report` : écrit `storage/app/private/monitoring/coverage.json`, sur le modèle de `SourceCheckReport`.
- Carte « Couverture » dans `/admin` (fait / manquant, par district et domaine), avec la date du dernier calcul.
- `GET /api/v1/coverage` : même chiffres, en lecture, cache 1 h.
- Page publique « Ce qui manque » dans l'application Flutter : liste des cibles manquantes, avec lien vers le formulaire de contribution (phase 6) ou vers le contact.

**Données** : aucune migration. On s'appuie sur `articles`, `categories`, `census_divisions` et les slugs.

**Tests** : calcul du rapport sur un jeu de cibles et d'articles de test (couvert, manquant, mauvais territoire) ; route API (statut et forme) ; commande (fichier écrit, date lisible).

**Fini quand** : la carte affiche des chiffres réels, une cible manquante est cliquable, le rapport se rejoue sans réseau.

**Estimation** : 2 séances.

---

## 6. Phase 2 — Rendre la confiance lisible

**But** : qu'un enseignant puisse citer une version précise, et qu'un lecteur voie d'un coup d'œil la qualité d'un article.

**Pourquoi maintenant** : les articles existent et sont sourcés ; il manque la preuve visible et l'adresse stable.

**Livrables**

- `POST`/route publique `/articles/{slug}/versions/{number}` : page pré-rendue d'une version figée, avec bandeau « version du … », avertissement si une version plus récente existe, et lien vers la version courante.
- `GET /api/v1/articles/{slug}?version=N` : même contenu, même règle (version publiée uniquement).
- `app/Support/ArticleTrust.php` : calcule quatre marques à partir des données réelles — **sourcé** (au moins une référence), **relu** (dernière transition par un EDITOR), **vérifié** (dernier contrôle des adresses réussi), **traduit** (au moins une variante publiée, phase 3).
- Affichage des marques sur la page article (Blade et Flutter), avec une aide au toucher qui explique chaque marque en une phrase.
- `citation` : bloc « citer cet article » avec auteur collectif, titre, date de version, URL stable.

**Données** : rien de neuf ; `article_versions` et `editorial_actions` suffisent.

**Tests** : version inexistante → 404 ; version d'un article non publié → 404 ; page de version qui ne montre pas le contenu courant ; calcul des marques sur quatre cas.

**Fini quand** : une version citée reste identique après une modification de l'article.

**Estimation** : 2 séances.

---

## 7. Phase 3 — Multilingue

**But** : un article, plusieurs langues, sans dupliquer l'article.

**Pourquoi maintenant** : c'est la promesse centrale du projet ; tout ce qui suit (oral, audio, export) s'y rattache.

**Livrables**

- Migration `article_locales` :

```sql
CREATE TABLE article_locales (
  id            CHAR(36) PRIMARY KEY,
  article_id    CHAR(36) NOT NULL,
  locale        VARCHAR(10) NOT NULL,      -- fr, bci, dyu
  title         VARCHAR(255) NOT NULL,
  summary       VARCHAR(500) NOT NULL,
  content       JSON NOT NULL,             -- Delta Quill, comme articles.content
  source_locale VARCHAR(10) NULL,          -- langue de départ de la traduction
  status        VARCHAR(20) NOT NULL,      -- DRAFT | REVIEWED | PUBLISHED
  author_id     CHAR(36) NOT NULL,
  reviewer_id   CHAR(36) NULL,
  reviewed_at   TIMESTAMP NULL,
  content_hash  CHAR(64) NOT NULL,
  UNIQUE (article_id, locale)
);
```

- `config/locales.php` : liste des langues ouvertes (code, nom, sens d'écriture, statut).
- Service `TranslationService` : créer une traduction depuis le français, enregistrer, soumettre à relecture, publier. Mêmes règles de permission que le workflow.
- Sélecteur de langue sur la page article ; repli sur le français quand la variante manque, avec mention « non traduit ».
- Panneau « Traductions » dans `/admin` : à faire, en relecture, publiées, par langue.
- `GET /api/v1/articles/{slug}?lang=bci` + champ `available_locales` dans la réponse.

**Règles** : la variante française reste la référence ; une traduction ne se publie pas sans relecteur ; une variante peut être partielle (résumé traduit, corps en français) et doit le dire.

**Tests** : repli quand la variante n'existe pas ; publication refusée sans relecteur ; unicité (article, langue) ; permission d'écriture ; API avec `lang`.

**Fini quand** : un article se lit en français et en baoulé, avec une adresse par langue, et le panneau montre l'état des traductions.

**Estimation** : 4 à 6 séances, plus le travail de relecture native, hors code.

---

## 8. Phase 4 — Oralité

**But** : faire de l'oral une source de plein droit, avec consentement et traçabilité.

**Pourquoi maintenant** : le modèle d'article et de langue est stable ; l'oral s'y rattache.

**Livrables**

- Migration `oral_sources` :

```sql
CREATE TABLE oral_sources (
  id               CHAR(36) PRIMARY KEY,
  article_id       CHAR(36) NULL,
  speaker_name     VARCHAR(200) NOT NULL,
  speaker_role     VARCHAR(100) NULL,      -- griot, ancien, artisan…
  territory_id     CHAR(36) NULL,          -- census_divisions
  language         VARCHAR(10) NOT NULL,
  recorded_at      DATE NOT NULL,
  recorded_by      CHAR(36) NOT NULL,      -- user
  duration_seconds INT NULL,
  audio_path       VARCHAR(500) NOT NULL,
  transcript       MEDIUMTEXT NULL,
  transcript_status VARCHAR(20) NOT NULL,  -- NONE | DRAFT | REVIEWED
  consent_at       TIMESTAMP NOT NULL,
  consent_note     VARCHAR(500) NULL,
  diffusion        VARCHAR(20) NOT NULL,   -- PUBLIC | RESTRICTED
  created_at       TIMESTAMP NULL
);
```

- Nouveau registre de référence `ORAL` dans `ReferenceKind`, relié à `oral_sources` : la source orale apparaît dans la section des sources comme les autres.
- Téléversement dans `/admin` (fichier, métadonnées, consentement obligatoire) ; validation du format et de la durée.
- Lecteur audio sur la page article et dans l'application ; téléchargement séparé pour l'écoute hors-ligne.
- `diffusion = RESTRICTED` : le fichier n'est jamais servi publiquement, seulement à un utilisateur connecté autorisé (route signée, contrôle de rôle).
- Article « à deux voix » : le texte, puis sa lecture par un habitant, enregistrée et créditée.

**Contraintes** : le consentement est un champ obligatoire, pas une case décorative ; un refus de diffusion prime sur tout le reste ; le stockage audio se mesure avant d'ouvrir (quota du compte mutualisé).

**Tests** : téléversement refusé sans consentement ; source restreinte invisible pour un anonyme (403) ; source publique listée sur la page ; référence ORAL affichée dans la bonne section.

**Fini quand** : un article affiche une source orale avec son consentement, et une source restreinte ne fuit pas.

**Estimation** : 3 à 5 séances.

---

## 9. Phase 5 — Accès léger et hors-ligne

**But** : lire en 2G, et lire sans réseau.

**Pourquoi maintenant** : il y a désormais plus à lire (langues, audio) ; l'effort d'allègement devient rentable.

**Livrables**

- Mesure d'abord : page d'accueil, article, catégorie, recherche — poids transféré, sur profil « Slow 3G ». Écrire les chiffres dans le SUIVI.
- Pages **mode texte** servies par Laravel : `/texte`, `/texte/categories/{slug}`, `/texte/recherche`, dans le style déjà utilisé par la page article pré-rendue. Aucune police web, aucune image non demandée, budget cible ≤ 50 Ko.
- Lien « version texte » visible depuis l'application et depuis la page article.
- Cache hors-ligne côté Flutter : derniers articles lus conservés localement, page « Mes lectures hors-ligne ».
- `GET /api/v1/offline-pack?district=…` (plus tard) : archive des articles d'un territoire, avec taille annoncée avant téléchargement.
- `Save-Data` : bascule automatique vers le mode texte quand l'en-tête est présent.

**Tests** : pages texte (statut, contenu, absence de script lourd) ; repli quand le cache est vide ; taille sous le budget vérifiée par un test de rendu.

**Fini quand** : un téléphone en 2G ouvre un article en mode texte, et un article déjà lu s'ouvre sans réseau.

**Estimation** : 2 à 4 séances.

---

## 10. Phase 6 — Communauté et contribution inclusive

**But** : permettre aux lecteurs de corriger, discuter et suivre, et aux détenteurs de savoirs de contribuer sans écrire.

**Pourquoi maintenant** : le corpus, les règles et les langues sont stables ; ouvrir plus tôt produirait du bruit.

**Livrables**

- `article_proposals` : un lecteur vérifié propose une correction (section, texte proposé, justification) ; l'éditeur accepte ou refuse avec un motif ; l'acceptation passe par le service d'article, donc crée une version.
- `article_follows` : liste de suivi ; notification groupée hebdomadaire, jamais un courriel par modification.
- `article_discussions` + `discussion_posts` : une page par article, ouverte aux comptes vérifiés, avec limitation de débit et masquage par un ADMIN.
- Rôle `FIELD_RELAY` : peut créer un brouillon de source orale (phase 4) et un brouillon d'article, jamais publier. C'est le canal des relais de terrain.
- Écran « Proposer une correction » dans l'application, atteignable depuis chaque article.
- Panneau « Propositions » et « Discussions » dans `/admin`, avec compteur sur la carte « À traiter ».

**Garde-fous** : pas de commentaire anonyme ; pas de fil social ; un seul sujet par page de discussion ; tout est modérable et daté.

**Tests** : proposition refusée à un anonyme ; acceptation qui crée une version et une action ; masquage d'un message ; relais qui ne peut pas publier.

**Fini quand** : une correction proposée depuis l'application arrive dans le panneau et devient une version après acceptation.

**Estimation** : 4 à 6 séances.

---

## 11. Phase 7 — Diffusion

**But** : sortir l'encyclopédie de son site.

**Pourquoi maintenant** : le contenu est relu, traduit en partie, citable.

**Livrables**

- Export par article : PDF (mise en page simple, sources incluses) et EPUB ; décider de la dépendance avant de l'ajouter (règle de `CONTEXT` §5).
- Documentation de l'API publique (`docs/API.md`) et page publique qui la résume.
- Champ `wikidata_id` sur `articles`, avec lien sortant et contrôle de cohérence (dates, lieu).
- `sitemap.xml` étendu aux versions et aux langues, avec `hreflang`.
- Pack hors-ligne global, au format lisible par Kiwix si le format est stable.
- Convention types avec écoles et universités : page « Ateliers », suivi des classes adoptantes.

**Tests** : export non vide et sourcé ; `hreflang` correct ; sitemap valide.

**Fini quand** : un article s'exporte, se cite et se retrouve depuis un moteur, en français et en langue locale.

**Estimation** : 2 à 3 séances, hors partenariats.

---

## 12. Fonctionnalités innovantes, classées

| # | Fonctionnalité | Ce qu'elle apporte | Phase | Effort | Risque |
|---|---|---|---|---|---|
| 1 | **Carte des trous de savoir** | montre publiquement ce qui manque, par district et domaine | 1 | faible | référentiel à tenir à jour |
| 2 | **Étiquettes de confiance** | qualité lisible sans lire l'historique | 2 | faible | simplifier à l'excès |
| 3 | **Version citable figée** | usage scolaire et citation | 2 | faible | aucune |
| 4 | **Article à deux voix** | lecture enregistrée par un habitant | 4 | moyen | qualité audio, consentement |
| 5 | **Passeport du détenteur de savoir** | identité, consentement, diffusion, attribution | 4 | moyen | cadre juridique |
| 6 | **Relais de terrain** | contribution sans écriture, par enregistrement | 4 et 6 | moyen | formation, fraude |
| 7 | **Glossaire nouchi au toucher** | compréhension immédiate | 3 | faible | dictionnaire à valider |
| 8 | **Demandes d'articles votées** | la demande guide le contenu | 6 | moyen | votes détournés |
| 9 | **Classe adoptante** | suivi d'un article par une classe | 6 et 7 | moyen | dépend d'un partenariat |
| 10 | **Assistant « Griot »** | réponse citée depuis le corpus validé | après 7 | élevé | coût, erreurs, dépendance |

Les cinq premières se construisent avec le cadre actuel. Les suivantes demandent des décisions (Q-A à Q-F) et, pour la 10, un budget d'inférence qui n'existe pas aujourd'hui.

---

## 13. Indicateurs de réussite

Mesurables avec les données du projet, sans outil d'analytique :

| Indicateur | Source | Cible indicative |
|---|---|---|
| Taux de couverture des cibles | `coverage.json` | 60 % à la fin de la phase 1, 80 % un an plus tard |
| Articles avec au moins une référence | `article_references` | 100 % (déjà la règle) |
| Articles avec audio | `oral_sources` | 50 articles à la fin de la phase 4 |
| Articles traduits | `article_locales` | 100 articles en baoulé à la fin de l'année suivante |
| Poids d'une page en mode texte | mesure CI | ≤ 50 Ko |
| Corrections proposées puis acceptées | `article_proposals` | 1 sur 3 acceptée |
| Délai de relecture | `editorial_actions` | moins de 7 jours |

---

## 14. Ce qu'on ne fait pas

- Commentaires ouverts et anonymes.
- Fil social, messagerie privée, publicité, revente de données.
- Gamification lourde (points, classements).
- Modération par IA, assistant génératif avant la phase 7.
- 3D, visites virtuelles, place de marché.
- Microservices, Elasticsearch, Kubernetes : le monolithe tient.

---

## 15. Risques

| Risque | Effet | Réponse |
|---|---|---|
| Développeur seul | phases qui s'étalent | une phase = un écran visible, jamais deux chantiers ouverts |
| Relecture en langue locale | traductions non publiables | recruter deux relecteurs avant la phase 3 |
| Stockage audio | quota du compte mutualisé | mesurer, compresser en Opus, plafonner la durée |
| Consentement et savoirs restreints | atteinte aux personnes | refus par défaut, trace écrite, retrait possible |
| Référentiel de couverture | liste arbitraire | publier la méthode, la réviser chaque trimestre |
| Communauté naissante | propositions sans suite | un seul relecteur suffit au début ; suivre le délai |

---

## 16. Prochaine séance (phase 1, premier bloc)

**Sujet** : le référentiel de complétude et son rapport.

1. `database/data/coverage-targets.php` avec les 14 districts et une première liste de 40 à 60 cibles (personnalités, institutions, pratiques).
2. `app/Support/CoverageReport.php` : rapprochement par slug et par territoire, totaux par domaine et par district.
3. `php artisan coverage:report` : écrit `monitoring/coverage.json` avec la date.
4. Carte « Couverture » dans `/admin`, avec les cinq districts les plus incomplets.
5. `GET /api/v1/coverage`, en lecture, cache 1 h.
6. Tests : couvert, manquant, mauvais territoire, route API, commande.

**Fini quand** : la carte affiche des chiffres réels, le rapport se rejoue, un test le prouve.

---

## 17. Journal des versions

| Date | Version | Changement |
|---|---|---|
| 2026-12-13 | 1.0 | Première feuille de route : état des lieux, comparaison avec Wikipédia, sept phases, dix fonctionnalités, indicateurs et risques. |
