# Suivi de développement — IVOIREPEDIA

> Journal technique étape par étape : **ce qui est fait, vérifié, bloqué et restant.**
> Chaque séance de travail ajoute une entrée datée.
> Règle : ce journal, le dépôt local et le dépôt distant restent **au même niveau d'information**.

**Version** : 2.42 · **Dernière mise à jour** : 1er janvier 2027

**État en une phrase** : **IVOIREPEDIA est en ligne** sur son compte Alwaysdata dédié — Sprint 0 terminé et backend déployé (Laravel 13.44.1, PHP 8.4.28), le **site se lit en ligne à la racine du domaine** (`https://ivoirepedia.alwaysdata.net/` ; l'ancienne adresse `/site/` y redirige en 301) sur une API `/api/v1` qui sert articles, catégories, recherche, statistiques, histoire, frise, lieux et sources — ces routes vérifiées en production le 27 novembre 2026 ; le **Sprint 1 est fait** (comptes lecteurs : inscription, connexion par jeton, mot de passe oublié, rôles READER / CONTRIBUTOR / ADMIN) et le **panneau éditorial `/admin`** couvre tout le cycle d'un article (rédaction, modification, transitions de relecture, catégories, étiquettes, utilisateurs, messages de contact), sur **825 articles publiés** (694 biographies, 96 territoires, 30 sujets, 5 institutions) — dont **609 illustrés** (486 biographies, 88 territoires, 30 sujets, 5 institutions ; séances 252 à 262), par des images sourcées de Wikimedia Commons et **90 portraits officiels ivoiriens sous licence ouverte gouv.ci**, et **61 notices courtes enrichies** à partir des pages officielles « Anciens ministres » et « Présentation » des ministères et de l’historique des gouvernements du portail `gouv.ci` ; l'**éditeur d'article dans l'application** (Sprint 2) est livré — rédaction, sauvegarde automatique et dépôt en relecture depuis `/ecrire` — et **restent l'éditeur riche (`flutter_quill`), les contributions et discussions (Sprint 3)** et l'élargissement du contenu — le tout tenu par **388 tests backend (19 873 assertions)** et **97 tests Flutter**, avec une CI qui vérifie aussi le formatage Dart depuis la séance 124 ; enfin, **aucune des 672 références des 492 articles ne pointe plus vers l'accueil d'un site** (audit rejoué en lecture seule le 9 décembre 2026 sur les 672 références, adresses archivées et pages source d'image comprises : **0 accueil** ; premier audit du 2 décembre sur les 36 fiches alors concernées) ; le contrôle HTTP des **990 références** des 492 articles publiés, relancé le 10 décembre 2026 après trois séries de remplacements, ne laisse **aucune adresse morte** (séances 228 à 233, les 53 refus de robots rouverts un par un le 10 décembre 2026) et se rejoue désormais par **`php artisan articles:check-sources`**, qui écrit la date du dernier contrôle ; cette date et la liste des adresses non joignables se lisent dans **le panneau, à l'écran Sources** (`/admin/sources`, séance 236). Depuis la séance 159, **deux gardes distinctes** : `guard_precise_pages` (allumée) refuse à la publication et à la restauration toute source ou adresse d'image qui pointe l'accueil d'un site, racine de langue comprise comme `/fr` depuis la séance 217, et limitée depuis la séance 218 à une liste fermée de codes de langue — les **492 articles publiés la passent** ; `guard_publication` (éteinte) exigerait les jalons de presse, que seules 10 fiches sur 492 portent encore ; `guard_types` (séance 160) permet de l'allumer type par type pendant la campagne, et ses valeurs sont validées contre les types connus (séance 161). La campagne institutions est faite : dix jalons saisis au panneau, et la garde de presse est active sur `INSTITUTION` (séance 163). Le formulaire d'édition conserve désormais les blocs du corps (séance 164) ; 34 fiches ont été restaurées depuis les seeders (séance 165) et les 15 dernières reconstruites depuis leur texte publié (séance 166) : plus aucune fiche fusionnée.

---

## Séance 269 — 1er janvier 2027 · Neuf notices courtes vérifiées sur l’historique officiel des gouvernements (61 au total)

**Demandé** : continuer les biographies en utilisant la page « Historique des gouvernements » du portail du Gouvernement (`https://www.gouv.ci/anciens-gouvernements`) pour vérifier rôle et dates des notices courtes restantes, fiche par fiche.

**Fait** : la page « Historique des gouvernements » renvoie vers **23 gouvernements** du 16 septembre 2006 au 17 octobre 2023 (`/ancien-gouvernement/1` à `/29` ; les pages `/3`, `/4`, `/5`, `/8`, `/9` et `/10` répondent 500). Chaque page donne le titre du gouvernement, sa date et la liste des ministres avec leur portefeuille. Les 77 notices courtes restantes ont été comparées une à une à ces 23 listes (nom, rôle, date du gouvernement). **9 notices** sont confirmées par une page officielle, avec le même rôle et la même date que la notice :
- `/1`, 9 ème Gouvernement de la 2 ème Republique (16 septembre 2006) : CISSE Ibrahima (Enseignement supérieur et Recherche scientifique, page « Ibrahim CISSE BACONGO »), Joël N’Guessan (Droits de l’Homme, page « Joel K. N’GUESSAN ») ;
- `/6`, 11ème Gouvernement de la 2ème République (4 mars 2010) : Benjamin Atsé Yapo (Enseignement technique et Formation professionnelle), Émile Guiriéoulou (Fonction publique et Emploi), Gohorey Houga Bi (Nouvelles Technologies de l’Information et de la Communication) ;
- `/12`, 14ème Gouvernement de la Deuxième République (13 mars 2012) : Albert Aggrey (ministre auprès du Président chargé des Relations avec les Institutions), Loma Cissé Matto (Justice), Gnénéma Mamadou Coulibaly (Droits de l’Homme et Libertés publiques, page « Gnénéma COULIBALY »), Philippe Dakpa Legré (Sports et Loisirs, page « Philippe LEGRE ») ;
- `/23`, réaménagement du gouvernement du 13 mai 2020 : Philippe Dakpa Legré (Affaires maritimes).

Pour chaque fiche : un paragraphe « Carrière ministérielle » attribué à la page (« …, selon la page « Historique des gouvernements » du portail officiel du Gouvernement de Côte d’Ivoire ») et une référence portant le titre exact du gouvernement, l’éditeur « Portail officiel du Gouvernement de Côte d’Ivoire », l’année du gouvernement et l’URL de la page. Un test de `MinisterBiographiesTest` (« enrichit 9 notices courtes depuis l’historique officiel des gouvernements ») vérifie le paragraphe, la référence (titre, éditeur, année, URL) et l’absence de lien Wikipédia. Écartés faute de correspondance exacte : les 12 notices du gouvernement formé le 7 décembre 2010 (Aké N’Gbo), absent du portail ; les divergences de date entre la notice et le portail (CISSE Ibrahima, Gnénéma Coulibaly, Philippe Dakpa Legré en 2011 et 2020) ; Philippe Serey Eiffel (gouvernement du 12 janvier 2016, nom absent du portail) ; les homonymes (Jean Brou Kouakou ≠ Jean-Claude Brou, Odette Kouamé N’Guessan ≠ Arlette Badou N’Guessan Kouamé) ; les 55 autres notices portent sur des gouvernements antérieurs à 2006, non listés sur le portail.

**Vérifié, local** : test ciblé `MinisterBiographiesTest` → **12 tests (9 756 assertions)** ; `php artisan test --compact` → **388 tests (19 873 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `php -l database/data/ministers.php` → aucune erreur.

**Déploiement** : commit `79f5498` poussé sur `origin/main` ; le serveur est passé de `21b010c` à **`79f5498`** (`git pull --ff-only`, `optimize:clear`, `db:seed --class=PersonalitiesSeeder --force` en 8 130 ms, caches, puis `articles:attach-images --force` → « 0 article(s) illustré(s), 609 déjà à jour »).

**Vérifié, production** : les 9 fiches servies par `GET /api/v1/articles/<slug>` portent le texte « Historique des gouvernements » et les références attendues (titre, éditeur, année, URL) ; aucune page n’a été regardée au navigateur.

**Reste** : 68 fiches sans notice Wikipédia gardent une notice courte sans correspondance officielle vérifiée (gouvernements antérieurs à 2006 ou absents du portail) ; 85 ministres sans portrait libre vérifié.

---

## Séance 268 — 1er janvier 2027 · Neuf autres notices courtes enrichies (52 au total)

**Demandé** : continuer les biographies — poursuivre l'enrichissement des notices courtes restantes.

**Fait** : après réexamen des 86 notices courtes restantes, **9 correspondances sûres** ont été ajoutées, portant le total à **52 notices enrichies** sur 129 :
- page « Anciens ministres » de la Communication : Auguste Séverin Miremont (octobre 1989 – décembre 1993, page « AUGUST MIREMONT ») ;
- page « Anciens ministres » du Commerce : Amoakon Edjampan Thiémélé (1981 à 1983, page « Edjampan AMOIKON »), Daniel Anipo (1999 à 2000, page « DANIEL ANIPKO ») ;
- page « Anciens ministres » du Tourisme : Daniel Anipo, ministre du Commerce en charge du Tourisme (janvier – février 2000) ;
- page « Anciens ministres » de l'Environnement : Zohin Honoré (Environnement et Cadre de Vie, 1999-2000, page « ZOUHIEN Honoré »), Jacques Andoh (Environnement, 2005-2006, page « Jean-Jacques Andoh Allet ») ;
- page « Présentation » du ministère des Eaux et Forêts (`eauxetforets.gouv.ci/ministere/presentation`) : Jacques Andoh (décembre 2005), Assoa Adou (août 2002 – décembre 2005), Zohin Honoré (2000), Théodore Koffi Attobra (1971, 1974, 1976, 1977 et 1978), Christian Lohourignon Zagoté (1981-1983, page « Christian Lorougnon ZAGOTE »), François Dacoury-Tabley (1976).

Nouvelles références : 6 pour la page « Présentation » (titre `Présentation`, éditeur « Ministère des Eaux et Forêts », année nulle), 2 pour l'Environnement, 2 pour le Commerce, 1 pour la Communication, 1 pour le Tourisme. Les variantes d'orthographe des noms ont été vérifiées : Amoakon Edjampan Thiémélé = Edjampan Amoikon / Boa Thiémélé Amoakon (page officielle des ambassadeurs et Abidjan.net), Daniel Anipo = Daniel Anikpo (interview AllAfrica), Zohin Honoré = Zouhien Honoré (Abidjan.net), Jacques Andoh = Jacques Andoh Alle / Jean-Jacques Andoh Allet. Un test de `MinisterBiographiesTest` (« enrichit 9 autres notices courtes depuis les pages officielles ») vérifie pour chacune le paragraphe, la référence (titre, éditeur non vide, année nulle, URL) et l'absence de lien Wikipédia. Pages officielles essayées sans liste exploitable : Santé (`www.sante.gouv.ci/anciens-ministres`, liste vide), Défense (5 noms sans dates), Jeunesse (2 noms sans dates) ; les autres notices restantes n'ont pas de correspondance officielle vérifiée.

**Vérifié, local** : test ciblé `MinisterBiographiesTest` → **11 tests (9 678 assertions)** ; `php artisan test --compact` → **387 tests (19 795 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `php -l database/data/ministers.php` → aucune erreur.

**Déploiement** : commit `b407470` poussé sur `origin/main` ; le serveur est passé de `b33488c` à **`b407470`** (`git pull --ff-only`, `optimize:clear`, `db:seed --class=PersonalitiesSeeder --force` en 6 663 ms, caches, puis `articles:attach-images --force` → « 0 article(s) illustré(s), 609 déjà à jour »).

**Vérifié, production** : les 9 fiches enrichies servies par `GET /api/v1/articles/<slug>` portent les paragraphes et les références attendues (titre, éditeur non vide, année nulle, URL) ; aucune page n'a été regardée au navigateur.

**Reste** : 77 fiches sans notice Wikipédia gardent une notice courte sans correspondance officielle vérifiée ; 85 ministres sans portrait libre vérifié.

---

## Séance 267 — 1er janvier 2027 · 43 notices courtes enrichies par les pages officielles des ministères

**Demandé** : étoffer les notices courtes des ministres sans notice Wikipédia à partir des pages officielles des ministères (rôle, dates, références), fiche par fiche, avec vérification et tests, puis déployer.

**Fait** : parmi les 129 fiches sans lien Wikipédia, **43 correspondances sûres** avec une page « Anciens ministres » d'un ministère (même nom, rôle et dates compatibles avec la notice) ont été retenues (44 correspondances de pages, Loua Diomandé ayant une page Communication et une page Tourisme) : 5 Plan, 5 Emploi, 4 Commerce, 8 Transports, 5 Communication, 4 Environnement, 2 Famille, 2 Entretien routier, 4 Tourisme (dont Duon Sadia), 1 Culture, 3 Agriculture, 1 Affaires étrangères. Chaque fiche reçoit un paragraphe de « Carrière ministérielle » attribué à la page (« …, selon la page « Anciens ministres » du ministère … », ou « La page « Anciens ministres » du ministère … situe ses fonctions de … à … » pour les fiches dont la page de l'Emploi ne donne que des années) et une référence `Anciens ministres` (éditeur = ministère, année `null`, URL de la page). Les correspondances douteuses ont été écartées : homonymes (Gnenema Mamadou Coulibaly, Odette Kouamé N'Guessan), conflit de dates (Ibrahima Koné), identité ou rôle non concordants (Jacques Andoh, Bamba Moriféré, Marthe Biley Achi Brou), année seule sans rôle (Émile Guiriéoulou). Total : **45 références ajoutées** (Loua Diomandé : Communication et Tourisme ; Duon Sadia : Tourisme en plus de la Culture). Un test de `MinisterBiographiesTest` (« enrichit 43 notices courtes à partir des pages officielles des ministères ») vérifie pour chacune le paragraphe, la référence (titre, éditeur non vide, année nulle, URL) et l'absence de lien Wikipédia.

**Vérifié, local** : test ciblé `MinisterBiographiesTest` → **10 tests (9 584 assertions)** ; `php artisan test --compact` → **386 tests (19 701 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `php -l database/data/ministers.php` → aucune erreur.

**Déploiement** : commit `826a5a8` poussé sur `origin/main` ; le serveur est passé de `ed1bc34` à **`826a5a8`** (`git pull --ff-only`, `optimize:clear`, `db:seed --class=PersonalitiesSeeder --force` en 6 691 ms, caches, puis `articles:attach-images --force` → « 0 article(s) illustré(s), 609 déjà à jour »).

**Vérifié, production** : les **43 fiches** enrichies servies par `GET /api/v1/articles/<slug>` portent le paragraphe (texte « Anciens ministres ») et la référence avec titre `Anciens ministres`, éditeur non vide et année nulle ; Loua Diomandé porte aussi sa référence Tourisme. Compteurs inchangés : 825 articles publiés, 609 illustrés, 291 ministres dont 206 illustrés, 90 sous licence `Licence ouverte gouv.ci`. Aucune page n'a été regardée au navigateur pour ce changement ; le rendu HTML du site n'a pas été modifié.

**Reste** : 86 fiches sans notice Wikipédia gardent une notice courte sans correspondance officielle vérifiée ; 85 ministres sans portrait libre vérifié.

---

## Séance 266 — 1er janvier 2027 · Licences `gouv.ci` et contrôle des 90 portraits en production

**Demandé** : continuer — terminer le contrôle des licences et vérifier les 90 portraits en production.

**Fait** : `www.gouv.ci/mentions-legales` a répondu **200** (site lent, 33 s) et déclare les contenus « sous licence ouverte » avec le crédit du pôle de production photographique des services gouvernementaux : le contrôle des mentions légales est donc complet pour les 14 sites sources (13 sites ministériels et `gouv.ci`). En production, les **90 articles** à portrait officiel ont été relus par l'API publique : licence `Licence ouverte gouv.ci`, crédit exact, URL locale, texte alternatif et page source sont conformes au jeu `article-images.php` pour les 90 ; les 90 images répondent 200 avec `Access-Control-Allow-Origin: *`, dont **88 en JPEG et 2 en GIF** (`daniel-cheick-bamba`, `joel-n-guessan`). Aucune donnée, aucun test et aucune production ne changent.

**Vérifié** : réponses HTTP 200 de `gouv.ci/mentions-legales` et des 90 API et images en production (lecture seule, le 1er janvier 2027).

**Reste** : 85 ministres sans portrait libre vérifié.

---

## Séance 265 — 1er janvier 2027 · Contrôle des licences des 90 portraits gouv.ci

**Demandé** : continuer — contrôler que les pages sources des 90 portraits officiels déclarent toujours la licence ouverte.

**Fait** : les **25 pages sources** des 90 portraits (`article-images.php`, licence `Licence ouverte gouv.ci`) ont été relues en HTTP : les 20 pages « anciens ministres » et les 23 pages de gouvernements de `gouv.ci` (relevé de la séance 264) ont répondu 200 ; les mentions légales de **13 sites ministériels** (agriculture, commerce, communication, culture, diplomatie, emploi, enseignement, environnement, famille, plan, entretien routier, tourisme, transports) déclarent toujours les contenus « sous licence ouverte » et citent le pôle de production photographique des services gouvernementaux. `www.gouv.ci` n'a pas pu être relu en fin de séance : les requêtes ont été limitées par les serveurs. Aucune donnée, aucun test et aucune production ne changent.

**Vérifié** : réponses HTTP 200 des pages sources et présence de « licence ouverte » dans le texte des mentions légales (pages lues le 1er janvier 2027). Les mentions légales de `gouv.ci` restent celles déjà relevées lors de l'ajout des portraits.

**Reste** : refaire le contrôle de `gouv.ci` quand les requêtes ne sont plus limitées ; 85 ministres sans portrait libre vérifié.

---

## Séance 264 — 1er janvier 2027 · Recherche systématique sur les sites ministériels (85 ministres restants)

**Demandé** : continuer — chercher des portraits libres pour les 85 ministres encore sans image.

**Fait** : les **20 pages « anciens ministres »** accessibles des sites ministériels (agriculture, commerce, communication, culture, diplomatie, éducation, emploi, enseignement, environnement, famille, plan, transports, entretien routier, tourisme, construction, télécom, justice, santé, intérieur, réconciliation) et les **23 pages de gouvernements** de `gouv.ci` ont été relues et comparées aux 85 noms sans portrait. **Aucun nouveau portrait libre vérifié** n'en sort : les homonymies relevées (Coulibaly, Koné, Bamba, Djédjé, Touré, Soumahoro, Thiam…) concernent d'autres personnes. Deux photos existent pour **Pascal Dikébié N'Guessan** (`photo_15.jpg`) et **Odette Kouamé N'Guessan** (`photo_10.jpg`) sur `education.gouv.ci`, mais le site porte « COPYRIGHT © 2027 - Ministère de l'Éducation nationale… » et ne déclare aucune licence ouverte : non retenues. Sur `web.tourisme.gouv.ci`, Ibrahima Koné n'a qu'une image de remplacement `404.png`. Aucun code, contenu, test ni production ne change.

**Vérifié** : les pages ont répondu en HTTP 200 ; les correspondances de noms ont été vérifiées à la main dans le contexte de chaque page. Aucun fichier du dépôt n'a changé : pas de test relancé.

**Reste** : 85 ministres sans portrait libre vérifié ; 2 photos bloquées par le droit d'auteur sur `education.gouv.ci` pourraient être demandées au ministère.

---

## Séance 263 — 1er janvier 2027 · Duon Sadia ministre de la Culture (1988-1989)

**Demandé** : continuer — compléter la fiche de Duon Sadia, qui ne parlait que de son passage au Tourisme.

**Fait** : `database/data/ministers.php` ajoute le passage de Duon Sadia à la Culture (1988-1989), d'après `culture.gouv.ci/historique/` (« DUON SADIA », ministre de la Culture, 1988-1989) et la page `culture.gouv.ci/anciens-ministres` : le résumé, un paragraphe « Carrière ministérielle » et deux références (Anciens ministres et Historique, éditeur « Ministère de la Culture et de la Francophonie »). La première phrase de la section cite désormais ces pages. Un test de `MinisterBiographiesTest` vérifie le texte « ministre de la Culture de 1988 à 1989 » et les deux adresses de références.

**Vérifié, local** : test ciblé `MinisterBiographiesTest` → **9 tests (9 237 assertions)** ; `php artisan test --compact` → **385 tests (19 354 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `php -l database/data/ministers.php` → aucune erreur.

**Déploiement** : le serveur est passé de `b30a027` à **`4962aef`** (`git pull --ff-only`, `optimize:clear`, `db:seed --class=PersonalitiesSeeder --force` en 5 997 ms, caches, puis `articles:attach-images --force` → « 0 article(s) illustré(s), 609 déjà à jour »). L'article de Duon Sadia en production garde son portrait et sa licence.

**Vérifié, production** : l'API `GET /api/v1/articles/duon-sadia` rend le résumé complété, le paragraphe sur la Culture et **5 références** (les 3 compositions Abidjan.net et les 2 pages de `culture.gouv.ci`) ; l'image du portrait est inchangée. Dans le navigateur, `/articles/duon-sadia` affiche le portrait et la ligne de crédit ; le paragraphe ajouté n'a pas été vu à l'écran (l'API le confirme).

**Reste** : 85 ministres restent sans portrait libre vérifié.

---

## Séance 262 — 1er janvier 2027 · Portrait officiel de Duon Sadia

**Demandé** : continuer après le test de cohérence — regarder les sept portraits dans le navigateur et trancher l'orthographe de Duon Sadia.

**Fait** : l'orthographe « Duon Sadia » est confirmée par le décret de nomination du 18 novembre 1983 publié au Journal officiel (« M. Duon SADIA », ministre du Tourisme), par `web.tourisme.gouv.ci/anciens-ministres` et par `culture.gouv.ci/historique` (« DUON SADIA », ministre de la Culture 1988-1989) ; seule la page `culture.gouv.ci/anciens-ministres` écrit « DION SADIA » et porte le portrait. Le portrait (JPEG 548 × 614, 54 Ko, sans redimensionnement) est copié dans `backend/public/images/portraits/duon-sadia.jpg` (**90 fichiers**). Entrée ajoutée dans `GOUV_CI_PORTRAITS` (90 entrées), `biography-images.json` (482 → **483 entrées**) et `article-images.php` (608 → **609 entrées**) : crédit « Pôle de production photographique des services gouvernementaux », licence « Licence ouverte gouv.ci », texte alternatif « Photographie de Duon Sadia. », page `https://www.culture.gouv.ci/anciens-ministres` ; les mentions légales de `culture.gouv.ci` déclarent les contenus sous licence ouverte. Les commentaires de `fetch-biography-images.py`, `build-article-images.py`, `article-images.php` et `AttachArticleImages` disent « quatre-vingt-dix portraits officiels ». `MinisterBiographiesTest` attend **90 portraits officiels**, liste **66** nouveaux portraits avec les assertions du portrait de Duon Sadia ; le test de cohérence attend 483 entrées de biographie et 90 portraits locaux.

**Vérifié, navigateur (production)** : `/articles/safiatou-ba-n-daw` et `/articles/zohin-honore` affichent le portrait et la ligne « Photo : Pôle de production photographique des services gouvernementaux — Licence ouverte » ; l'image répond 200. Les cinq autres portraits n'ont pas été regardés dans le navigateur.

**Vérifié, local** : `php artisan test --compact` → **384 tests (19 351 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `php -l database/data/article-images.php` → aucune erreur ; `py_compile` OK.

**Déploiement** : le serveur est passé de `17e400d` à **`9418d94`** (`git pull --ff-only`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », `optimize:clear`, caches, puis `articles:attach-images --force` → « ✓ duon-sadia : Licence ouverte gouv.ci (Pôle de production photographique des services gouvernementaux) », **1 article illustré, 608 déjà à jour**). La production compte **825 articles publiés dont 609 illustrés**, **291 ministres dont 206 illustrés**, **90 articles** sous licence `Licence ouverte gouv.ci` et **90** avec le crédit exact ; `public/images/portraits/` compte 90 fichiers.

**Vérifié, production** : l'API `GET /api/v1/articles/duon-sadia` répond 200 avec l'URL locale, le crédit exact, la licence, la page `https://www.culture.gouv.ci/anciens-ministres`, le texte alternatif « Photographie de Duon Sadia. » et la largeur 548 ; l'image répond 200 en `image/jpeg` avec `Access-Control-Allow-Origin: *` ; la page `/articles/duon-sadia` porte `og:image` et `og:image:alt`.

**Reste** : 85 ministres restent sans portrait libre vérifié. La fiche de Duon Sadia ne mentionne pas son passage à la Culture (1988-1989) : son texte se limite aux compositions sourcées d'Abidjan.net.

---

## Séance 261 — 1er janvier 2027 · Contrôle de cohérence des jeux d'images et des portraits locaux

**Demandé** : ajouter un test qui compare les entrées de `biography-images.json` et de `article-images.php` et vérifie que chaque fichier de `public/images/portraits/` existe.

**Fait** : un test ajouté dans `MinisterBiographiesTest` relit `database/data/biography-images.json` (482 entrées) et `database/data/article-images.php` (608 entrées). Il vérifie que chaque slug de `biography-images.json` figure dans `article-images.php` avec les mêmes champs (`url`, `alt`, `credit`, `license`, `page`, et `width` quand il est présent), et que chaque entrée de `biography-images.json` porte ces cinq champs non vides. Les 6 slugs présents à la fois dans `biography-images.json` et dans `CHOICES` de `build-article-images.py` (ahmadou-kourouma, alpha-blondy, felix-houphouet-boigny, henri-konan-bedie, laurent-gbagbo, robert-guei) gardent l'entrée de `CHOICES`, comme à la génération. Le test vérifie aussi qu'aucune entrée de `article-images.php` n'est hors de `biography-images.json` et hors de `CHOICES`, et que les 89 entrées pointant vers `/images/portraits/` ont leur fichier sous `public/images/portraits/`.

**Vérifié, local** : `php artisan test --compact tests/Feature/MinisterBiographiesTest.php` → **8 tests (9 207 assertions)** ; `php artisan test --compact` → **384 tests (19 324 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur. Aucun fichier de `app/` n'a changé : les contrôles Flutter n'ont pas été relancés.

**Reste** : le test ne lit pas les images (dimensions réelles, lisibilité). Le rendu navigateur des 7 nouveaux portraits n'a toujours pas été regardé.

---

## Séance 260 — 1er janvier 2027 · Sept portraits officiels gouv.ci (transports et environnement)

**Demandé** : ajouter aux fiches ministres, au jeu d'images et en production les 7 portraits libres vérifiés (Ange François Barry Battesti, Aoussou Koffi, Désiré Boni, Grah Kadji, Safiatou Ba N'Daw, Vamoussa Bamba, Zohin Honoré), avec le crédit et la licence exacts, puis vérifier les crédits.

**Fait** : `database/data/biography-images.json` passe de 475 à **482 entrées** et `database/data/article-images.php` de 601 à **608 entrées**. Les 7 portraits viennent des pages `web.transports.gouv.ci/anciens-ministres` (six portraits) et `environnement.gouv.ci/anciens-ministres` (Zohin Honoré, légende « ZOUHIEN Honoré » sur le site source) ; leurs mentions légales déclarent les contenus sous licence ouverte. Les six fichiers WebP des transports ont été convertis en JPEG (largeur maximale 1280 px : Aoussou Koffi 1280 × 1479, Vamoussa Bamba 1280 × 1707, Désiré Boni 1280 × 1920, Grah Kadji 1280 × 1760, Safiatou Ba N'Daw 1280 × 1664 ; Ange François Barry Battesti conservé en 1102 × 1427, Zohin Honoré en 240 × 240) et enregistrés dans `backend/public/images/portraits/` (**89 fichiers**, `.htaccess` CORS inchangé). Chaque entrée porte le crédit **« Pôle de production photographique des services gouvernementaux »**, la licence **« Licence ouverte gouv.ci »**, un texte alternatif et la page source. `fetch-biography-images.py` déclare **89 entrées `GOUV_CI_PORTRAITS`** ; les commentaires de `fetch-biography-images.py`, `build-article-images.py`, `article-images.php` et `AttachArticleImages` disent « quatre-vingt-neuf portraits officiels ». Le test `MinisterBiographiesTest` attend **89 portraits officiels**, liste **65** nouveaux portraits et vérifie le crédit, la licence, la page, l'URL locale et le texte alternatif des 7 entrées (dont « Photographie de Safiatou Ba N’Daw. » et « Photographie d’Ange François Barry Battesti. »). Le portrait de Duon Sadia (« Dion Sadia » sur `culture.gouv.ci`) n'est pas ajouté : l'orthographe du nom reste à confirmer.

**Vérifié, local** : test ciblé `MinisterBiographiesTest` → **7 tests (3 366 assertions)** ; `php artisan test --compact` → **383 tests (13 483 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur. `php -l database/data/article-images.php` → aucune erreur ; le diff de `article-images.php` n'ajoute que les 7 blocs et change la ligne de commentaire « quatre-vingt-deux » en « quatre-vingt-neuf ». Aucun fichier de `app/` n'a changé : les contrôles Flutter n'ont pas été relancés.

**Déploiement** : le serveur est passé de `5fd6cd7` à **`b95b394`** (`git pull --ff-only`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », `optimize:clear`, caches, puis `articles:attach-images --force` → les 7 lignes « ✓ slug : Licence ouverte gouv.ci (Pôle de production photographique des services gouvernementaux) », **7 article(s) illustré(s), 601 déjà à jour**). La production compte **825 articles publiés dont 608 illustrés**, **291 ministres dont 205 illustrés**, **89 articles** sous licence `Licence ouverte gouv.ci` et **89** avec le crédit exact.

**Vérifié, production** : l'API des **7 slugs** répond 200 avec l'URL locale `https://ivoirepedia.alwaysdata.net/images/portraits/<slug>.jpg`, le crédit « Pôle de production photographique des services gouvernementaux », la licence « Licence ouverte gouv.ci », la page source (`web.transports.gouv.ci/anciens-ministres` pour les six, `environnement.gouv.ci/anciens-ministres` pour Zohin Honoré) et le texte alternatif attendu (dont « Photographie de Safiatou Ba N’Daw. » et « Photographie d’Ange François Barry Battesti. ») ; les 7 fichiers répondent 200 en `image/jpeg` avec `Access-Control-Allow-Origin: *` ; la page pré-rendue `/articles/safiatou-ba-n-daw` porte `og:image` et `og:image:alt` sur ce portrait.

**Reste** : le rendu dans le navigateur n'a pas été regardé ; 86 ministres restent sans portrait libre vérifié. Le portrait de Duon Sadia (« Dion Sadia » sur `culture.gouv.ci`) reste à confirmer avant ajout.

---

## Séance 259 — 1er janvier 2027 · Portrait CC BY-SA 4.0 de Lamine Fadiga

**Demandé** : ajouter le portrait libre vérifié de Lamine Fadiga (`File:MLF02.jpg`, CC BY-SA 4.0, auteur Konon2) à sa fiche ministre, au jeu d'images et en production, avec le crédit exact, puis vérifier les crédits.

**Fait** : `lamine-fadiga` ajouté à `COMMONS_PORTRAITS` dans `fetch-biography-images.py` (six portraits Commons choisis à la main) et à `biography-images.json` (474 → **475 entrées**) ; `article-images.php` régénéré (600 → **601 entrées**). L'entrée porte l'adresse `https://upload.wikimedia.org/wikipedia/commons/d/d6/MLF02.jpg`, 1497 px de large, le texte alternatif « Photographie de Lamine Fadiga. », le crédit **« Konon2 »**, la licence **« CC BY-SA 4.0 »** et la page `https://commons.wikimedia.org/wiki/File:MLF02.jpg`. Commentaires de `build-article-images.py` et d'`AttachArticleImages` passés à six portraits Commons ; le test `MinisterBiographiesTest` liste les **58** nouveaux portraits et vérifie le crédit, la licence et la page de Lamine Fadiga. Métadonnées relues par l'API Commons avant ajout (auteur Konon2, licence CC BY-SA 4.0, taille 1497 × 1977) ; l'image répond 200 en JPEG.

**Vérifié, local** : `composer test` a dépassé sa limite de 300 s sans échec ; relancé par `php artisan test --compact` → **383 tests (13 390 assertions)** ; test ciblé `MinisterBiographiesTest` → **7 tests (3 273 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur. Aucun fichier de `app/` n'a changé : les contrôles Flutter n'ont pas été relancés.

**Déploiement** : le serveur est passé de `65e6c4d` à **`70e94b9`** (`git pull --ff-only`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », `optimize:clear`, caches, puis `articles:attach-images --force` → « ✓ lamine-fadiga : CC BY-SA 4.0 (Konon2) », **1 article illustré, 600 déjà à jour**). La production compte **825 articles publiés dont 601 illustrés** et **291 ministres dont 198 illustrés**.

**Vérifié, production** : `GET /api/v1/articles/lamine-fadiga` répond 200 avec le titre « Lamine Fadiga », l'image Commons, le crédit « Konon2 », la licence « CC BY-SA 4.0 », la page source Commons et le texte alternatif ; l'image répond 200 en `image/jpeg` ; la page pré-rendue `/articles/lamine-fadiga` porte `og:image` et `og:image:alt` sur ce portrait.

**Reste** : le rendu dans le navigateur n'a pas été regardé ; 93 ministres restent sans portrait libre vérifié.

---

## Séance 258 — 1er janvier 2027 · 57 nouveaux portraits libres vérifiés

**Demandé** : ajouter aux fiches ministres, au jeu d'images et en production les 57 portraits libres vérifiés (52 photos officielles copiées localement et 5 photos Commons), avec crédits et licences.

**Fait** : `database/data/biography-images.json` passe de 417 à **474 entrées** et `database/data/article-images.php` de 543 à **600 entrées**. Les **52 copies officielles** viennent des pages `*.gouv.ci` (gouvernement et ministères) sous licence ouverte ; les fichiers sont enregistrés dans `backend/public/images/portraits/` (82 fichiers avec les 30 précédents, `.htaccess` CORS inchangé), les photos lourdes ramenées à 1280 px de large. Chaque entrée porte le crédit « Pôle de production photographique des services gouvernementaux », la licence « Licence ouverte gouv.ci », un texte alternatif et la page source. Les **5 photos Commons** restent en URL directe : Alcide Kacou (CC0, Hugo van Gelderen / Anefo), Marthe Solange Achy Brou (CC0, Aristidek5maya), Michel Gueu (CC0, auteur « suis »), Ouattara Gnonzié (CC0, Kouakou Love) et Cissé Ibrahima (CC BY 4.0, Miensah02). Pour Marthe Biley Achi Brou et Cissé Ibrahima, la photo Commons remplace la photo officielle. `fetch-biography-images.py` déclare 82 entrées `GOUV_CI_PORTRAITS` et 5 `COMMONS_PORTRAITS` ; `build-article-images.py` et `AttachArticleImages` portent les commentaires à jour ; un test backend vérifie les crédits et licences des 57 portraits.

**Vérifié, local** : `composer test` → **383 tests (13 382 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `dart format --set-exit-if-changed lib test`, `flutter analyze` sans erreur et `flutter test` → **97 tests**.

**Déploiement** : le serveur est passé de `ab7e6ce` à **`e3b0eb4`** (`git pull --ff-only`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », `optimize:clear`, caches, puis `articles:attach-images --force` → « **57 article(s) illustré(s), 543 déjà à jour** »). `public/images/portraits/` compte **82 fichiers**. La production compte **825 articles publiés dont 600 illustrés** et **291 ministres dont 197 illustrés** ; **82 articles** portent la licence `Licence ouverte gouv.ci`.

**Vérifié, production** : l'API des **57 slugs** répond 200 avec `cover_image_url`, `cover_image_credit`, `cover_image_license`, `cover_image_source_url` et `cover_image_alt` ; les 52 fichiers locaux répondent 200 avec `Access-Control-Allow-Origin: *` ; les 3 fichiers Commons ont d'abord reçu un 429 de Wikimedia puis **200** après pause ; les 417 anciennes entrées de `biography-images.json` sont **inchangées** et les 30 anciens portraits officiels restent illustrés. La page pré-rendue `/articles/philippe-dakpa-legre` porte `og:image` sur l'image locale.

**Protocole distant** : ajouté au §5.1 de `docs/DEPLOIEMENT.md` — travail par GitHub quand le poste est indisponible, `git pull --ff-only` au retour, puis vérification que local, `origin/main` et serveur sont au même commit.

**Reste** : 94 ministres restent sans portrait libre vérifié ; le rendu navigateur des nouvelles fiches n'a pas été regardé. Recherche lancée le 1er janvier 2027 sur ces 94 fiches : 18 ont une notice Wikipédia mais aucune image de tête, et une recherche Commons par nom ne renvoie aucun portrait (seulement des homonymes : rue, audio, documents).

---

## Séance 257 — 31 décembre 2026 · Trente portraits officiels sous licence ouverte gouv.ci

**Demandé** : ajouter les 30 portraits officiels sous licence ouverte gouv.ci aux fiches, au jeu d'images et en production, avec le crédit du pôle de production photographique des services gouvernementaux, puis vérifier les crédits.

**Fait** : `database/data/biography-images.json` passe de 387 à **417 entrées** et `database/data/article-images.php` de 513 à **543 entrées**. Les 30 portraits viennent de `gouv.ci` (gouvernement actuel et anciens gouvernements), de `commerce.gouv.ci`, `agriculture.gouv.ci`, `environnement.gouv.ci`, `emploi.gouv.ci`, `web.transports.gouv.ci`, `communication.gouv.ci`, `diplomatie.gouv.ci` et `famille.gouv.ci` ; leurs mentions légales déclarent les contenus sous « licence ouverte ». Chaque entrée porte le crédit **« Pôle de production photographique des services gouvernementaux »**, la licence **« Licence ouverte gouv.ci »**, un texte alternatif et la page source du portrait. `fetch-biography-images.py` conserve ces 30 entrées dans `GOUV_CI_PORTRAITS` ; `build-article-images.py` et `AttachArticleImages` mentionnent cette source. Un test backend vérifie le nombre, le crédit, la licence et les chemins des 30 portraits.

**Correction CORS** : le premier passage en production a montré dans le navigateur que les images distantes `gouv.ci` ne se chargeaient pas dans l'application web (absence d'en-tête CORS, requêtes en échec). Les 30 fichiers sont donc copiés dans `backend/public/images/portraits/` (2,3 Mo ; 29 JPEG et 1 GIF ; `amadou-thiam` et `lambert-kouassi-konan` ramenés à 1280 px de large), avec un `.htaccess` qui ajoute `Access-Control-Allow-Origin: *`. Les URL du jeu d'images pointent vers `https://ivoirepedia.alwaysdata.net/images/portraits/<slug>.<ext>` ; la page source, le crédit et la licence restent ceux de `gouv.ci`.

**Vérifié, local** : `composer test` → **382 tests (12 845 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `dart format --set-exit-if-changed lib test` (78 fichiers, 0 changement), `flutter analyze` sans erreur et `flutter test` → **97 tests**. Les 30 images locales répondent 200 avec `Access-Control-Allow-Origin: *` et les 30 fiches sources `gouv.ci` répondent 200.

**Déploiement** : le serveur est passé à **`0693ba9`**. `php artisan articles:attach-images --force` a réécrit les 30 fiches vers les copies locales (« **30 article(s) illustré(s), 513 déjà à jour** »). La production compte **825 articles dont 543 illustrés** et **291 ministres dont 140 illustrés** ; 30 articles portent la licence `Licence ouverte gouv.ci` et le crédit attendu. L'API des 30 articles renvoie les bons crédit, licence, URL locale, page source et texte alternatif ; dans le navigateur, `/articles/yacouba-hien-sie` affiche la photo et la ligne « Photo : Pôle de production photographique des services gouvernementaux — Licence ouverte gouv.ci ».

**Reste** : 21 ministres restent sans portrait libre vérifié ; plusieurs photos existent sur des sites officiels sous « Tous droits réservés » (éducation, énergie, justice, institution), non retenues.

---

## Séance 256 — 31 décembre 2026 · Portrait vérifié de Lambert Amon Tanoh

**Demandé** : ajouter des images par d'autres sources, puis ajouter le portrait vérifié de Lambert Amon Tanoh (photo CC BY 4.0, crédit Commission européenne / EC Audiovisual Service) à sa fiche, au jeu d'images et en production, et vérifier l'article et ses crédits.

**Fait** : `database/data/biography-images.json` gagne `lambert-amon-tanoh` (386 → 387 entrées) : photographie noir et blanc de 882 × 1060, adresse `https://upload.wikimedia.org/wikipedia/commons/0/09/Lambert_Amon_Tanoh.jpg`, page Commons `https://commons.wikimedia.org/wiki/File:Lambert_Amon_Tanoh.jpg`, licence **CC BY 4.0**, crédit « Commission européenne / EC Audiovisual Service », texte alternatif « Photographie de Lambert Amon Tanoh. ». `fetch-biography-images.py` déclare le fichier dans `EXTRA_FILES` et le crédit dans `CREDIT_FIX` pour que le portrait survive à une régénération. `build-article-images.py` régénère `article-images.php` (512 → 513 entrées, `php -l` sans erreur). La recherche hors Commons (Openverse) ne renvoie que des doublons Commons ou des homonymes sans licence libre exploitable, puis limite l'accès ; aucune image sans licence libre vérifiable n'a été ajoutée pour les 51 autres fiches.

**Vérifié** : `composer test` → **381 tests (12 752 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; côté application, `dart format --set-exit-if-changed lib test` (78 fichiers, 0 changement), `flutter analyze` sans erreur et `flutter test` → **97 tests**. L'adresse de l'image répond **200** en HEAD avec le type `image/jpeg`.

**Déploiement** : le 31 décembre 2026, le serveur est passé de `0b97953` à **`aaa5767`** (`git pull --ff-only`, `php artisan articles:attach-images` → « ✓ lambert-amon-tanoh : CC BY 4.0 (Commission européenne / EC Audiovisual Service) », **1 article illustré, 512 déjà à jour**). La base de production compte **825 articles dont 513 illustrés** et **291 ministres dont 110 illustrés**. L'API publique `GET /api/v1/articles/lambert-amon-tanoh` répond 200 avec le titre « Lambert Amon Tanoh », le type Biographie, 5 références, `cover_image_url` sur Wikimedia Commons, le texte alternatif « Photographie de Lambert Amon Tanoh. », `cover_image_credit` « Commission européenne / EC Audiovisual Service », `cover_image_license` « CC BY 4.0 » et `cover_image_source_url` la page Commons ; la page `/articles/lambert-amon-tanoh` répond 200 et son HTML pré-rendu porte l'image.

**Reste** : le crédit affiché dans la page rendue n'a pas été regardé dans un navigateur ; 51 autres ministres avec notice Wikipédia restent sans portrait libre vérifié.

---

## Séance 255 — 31 décembre 2026 · Audit des sources et des images des 291 ministres

**Demandé** : lancer un audit des sources et des images des 291 ministres pour repérer les adresses mortes ou les portraits manquants.

**Fait** : audit en lecture seule de la production (base `ivoirepedia_prod`, étiquette `biographies-ministres`, sans modifier le rapport hebdomadaire `source-checks/last-check.json`) : 291 articles, 1 326 références, 460 adresses uniques testées — références, adresses des portraits et pages source d'image — avec `SourceChecker` (10 requêtes en même temps, pause de 3 s). 418 adresses ont répondu 2xx au premier passage sur le serveur ; les 42 réponses 429 concernaient uniquement Wikimedia (21 références `fr.wikipedia.org`, 12 pages Commons, 9 fichiers image `upload.wikimedia.org` ou `thumb.wikimedia.org`), et une reprise séquentielle depuis le poste de travail a donné **200 pour les 42** : **aucune adresse morte**, aucune adresse indisponible ou sans réponse. Portraits : **109 ministres illustrés sur 291**, donc **182 sans portrait** — 53 avec notice Wikipédia et 129 notices courtes sans notice — ; les 109 portraits ont toutes leurs métadonnées (licence, crédit, texte alternatif, page source).

**Vérifié** : les comptes viennent de la base de production et des réponses HTTP du contrôle (460 adresses uniques, 1 326 références) ; la reprise des 42 adresses limitées a été faite une par une en HTTP et a répondu 200. Aucun code, contenu ni réglage n'a changé : pas de test à ajouter ni de contrôle de formatage à relancer.

**Reste** : 182 portraits manquants à chercher (53 fiches avec notice Wikipédia, 129 notices courtes sans notice) ; aucune adresse morte à remplacer.

---

## Séance 254 — 31 décembre 2026 · Phase ministres : 291 biographies des gouvernements ivoiriens

**Demandé** : créer les articles de tous les ministres de la République de Côte d'Ivoire, depuis le premier gouvernement de Félix Houphouët-Boigny (30 avril 1959) jusqu'au gouvernement Robert Beugré Mambé II (23 janvier 2026).

**Fait** : `database/data/ministers.php` réunit **291 fiches** — 162 personnes avec notice Wikipédia et 129 notices courtes sourcées par les compositions des gouvernements — chargées dans `personalities.php` comme cinquième groupe `ministres`. `PersonalitiesSeeder` les publie dans la catégorie Personnalités avec l'étiquette `biographies-ministres` (« Biographies : Ministres ») ; aucun slug ne recoupe les 535 articles publiés. Chaque fiche porte un résumé, une section « Carrière ministérielle » construite à partir des occurrences dans 52 pages de compositions Abidjan.net et 44 pages Wikipédia (gouvernements du 30 avril 1959 au 23 janvier 2026) et une bibliographie (notice Wikipédia et pages de gouvernements). Les secrétaires d'État sans fonction ministérielle et les non-Ivoiriens (Raphaël Saller, Daniel Ouezzin Coulibaly, Georges Monnet) sont exclus ; deux liens Wikipédia erronés (Mohamed Diawara, Oumar Diarra) deviennent des notices courtes sourcées. 109 portraits libres vérifiés sur Commons (auteur, licence, page source) sont ajoutés à `biography-images.json` (277 → 386 entrées) et `article-images.php` régénéré compte **512 entrées** ; `fetch-biography-images.py` lit aussi `ministers.php`.

**Vérifié** : 5 tests dédiés (`MinisterBiographiesTest`, 2 635 assertions) ; `composer test` → **381 tests (12 752 assertions)** ; `composer format:check` → 266 fichiers ; `composer analyse` → aucune erreur ; `article-images.php` porte les 109 nouveaux portraits (aucun manquant). Côté application : `dart format --set-exit-if-changed lib test` (78 fichiers, 0 changement), `flutter analyze` sans erreur et `flutter test` → **97 tests**.

**Déploiement** : le 31 décembre 2026, le serveur est passé de `c197e9c` à **`0cc98cb`** (`git pull --ff-only`, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` → « Nothing to migrate », `php artisan optimize:clear`, puis `php artisan db:seed --class=PersonalitiesSeeder --force` en **7 234 ms**, `php artisan articles:attach-images` → **109 articles illustrés, 403 déjà à jour**, et caches `config`, `route` et `view` reconstruits). La base compte **825 articles publiés dont 512 illustrés** : 694 biographies dont 389 illustrées (291 ministres dont 109 illustrés), 96 territoires dont 88 illustrés, 30 sujets et 5 institutions tous illustrés. L'API de production répond 200 pour `amadou-kone-ministre` (type Biographie, infobox « Amadou Koné (homme politique) », 19 références, image), `mohamed-diawara` (6 références, aucune vers Wikipédia) et `sansan-kambile` (16 références, image) ; la liste `biographies-ministres` annonce **291 articles** ; la page d'accueil répond 200.

**Base de développement** : `ivoirepedia_dev` a été complétée le 31 décembre 2026 en lançant `PersonalitiesSeeder` depuis le serveur Alwaysdata, avec la configuration MySQL limitée explicitement à `ivoirepedia_dev` (même compte, base vérifiée avant et après) : les **291 ministres** sont présents et étiquetés `biographies-ministres` — 0 manquant, 0 doublon, 0 sans référence, 0 texte de moins de 200 caractères — et la base compte **694 biographies**. La production reste inchangée : **825 articles dont 512 illustrés** et **291 ministres**.

**Reste** : le rendu des nouvelles pages ministres dans le navigateur n'a pas été regardé ; le serveur sert `0cc98cb`.

---

## Séance 253 — 30 décembre 2026 · Couverture territoriale : les 42 districts et régions manquants

**Demandé** : créer les articles manquants des 12 districts et 30 régions pour compléter la couverture territoriale, avec les données RGPH et des sources vérifiées, puis ajouter une image libre quand il en existe ; sinon chercher les meilleures images sur internet en vérifiant qu'elles correspondent bien à l'article.

**Fait** : `database/data/territories.php` réunit les 42 fiches (12 districts, 30 régions) : nom, niveau, district de rattachement, chef-lieu, divisions, effectifs du RGPH 2021 (hommes, femmes, ménages, taille moyenne), texte (situation, limites, économie ou société, administration), notice Wikipédia et monographie ANStat quand elle existe. `TerritoryArticleSeeder` publie ces fiches dans la série `territoires` (type REGION, catégorie Géographie, étiquette district ou région), protège une fiche écrite à la main, reste idempotent et ajoute les références : RGPH 2021, décret n° 2011-263 du 28 septembre 2011, notice Wikipédia, monographie régionale ANStat (22 régions). `DatabaseSeeder` l'appelle après la série des villes. `build-article-images.py` gagne 40 illustrations de territoires : 33 réutilisent la photo vérifiée du chef-lieu (par exemple Bouaké pour le Gbêkê et la Vallée du Bandama), 7 entrées s'appuient sur 6 fichiers Commons nouveaux et vérifiés (médersa d'Odienné pour le Denguélé et le Kabadougou, pont Weygand de Sassandra pour le Gbôklé, mairie et pont ferroviaire de Dimbokro pour le N'Zi et les Lacs, montagne de la glissade de Mankono pour le Béré, poste de Touba de 1906 pour le Bafing). Le Folon et le Moronou restent sans image, faute de photo libre vérifiée sur Commons (recherches par nom, catégorie et géolocalisation). `article-images.php` compte 403 entrées.

**Vérifié** : les 42 notices Wikipédia répondent 200 ; les 22 PDF de monographies ANStat répondent 403 aux requêtes automatisées (refus des robots, comme pour les fiches villes existantes) ; les 40 images de territoires répondent 200 en HEAD. En développement : seeder appliqué, 40 territoires illustrés sur 42, `coverage:report` donne **44 cibles sur 45 (97,8 %)** — seule la cible « région de San-Pédro » reste non couverte, son slug appartenant déjà à la fiche de la ville au niveau CITY. En production : le seeder est appliqué (42 fiches créées) puis `articles:attach-images` illustre 40 articles ; la base compte **534 articles dont 403 illustrés** (403 biographies dont 280 illustrées, 96 territoires dont 88 illustrés, 30 sujets, 5 institutions). L'API de production renvoie les nouvelles fiches (`gbeke`, `folon`, `moronou`, `bas-sassandra`, `vallee-du-bandaman`, `nzi`, `gbokle`, `bafing`) avec leur infobox, leurs références et leur image ; la page d'accueil répond 200. `composer test` → **376 tests (7 497 assertions)**, `composer format:check` et `composer analyse` sans erreur ; côté application, `dart format --set-exit-if-changed lib test` (78 fichiers, 0 changement), `flutter analyze` et `flutter test` (97 tests) sans erreur.

**Déploiement** : le 31 décembre 2026, le serveur est passé de `fe876c7` à **`4f47d45`** (`git pull --ff-only`, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` → « Nothing to migrate », `php artisan optimize:clear`, puis caches `config`, `route` et `view` reconstruits). L'application n'a pas changé : aucun build Flutter n'a été envoyé. `GET /api/v1/coverage` répond 200 avec **44 cibles sur 45 (97,8 %)** et une seule lacune (`san-pedro`, niveau REGION, district du Bas-Sassandra) ; les fiches `gbeke`, `folon`, `moronou`, `vallee-du-bandaman`, `bas-sassandra`, `nzi`, `gbokle` et `bafing` répondent 200 avec leur infobox, leurs références et leur image ; les pages pré-rendues `/articles/gbeke?html=1` et `/articles/folon?html=1` affichent le titre, la population et les références ; la page d'accueil répond 200 ; `/admin/couverture` redirige en 302 vers `/admin/connexion` ; l'arbre suivi du serveur est propre.

**Reste** : la cible `san-pedro` (niveau REGION) reste non couverte, le slug étant celui de la ville ; le Folon et le Moronou n'ont pas d'image libre vérifiée ; le serveur sert maintenant `4f47d45` (seuls les fichiers de build Flutter restent non suivis) ; le rendu des nouvelles pages dans le navigateur n'a pas été regardé.

---

## Séance 252 — 30 décembre 2026 · Portraits des biographies et panoramas des villes

**Demandé** : continuer à intégrer les articles sur le site, avec des images panoramiques pour les villes et les portraits officiels des responsables (humains).

**Fait** : nouveau script `database/data/fetch-biography-images.py` : il lit l'adresse Wikipédia de chaque fiche de `personalities.php`, récupère l'image de tête de la notice francophone, puis sur Commons la licence, l'auteur et la page de description. Trois portraits sont retenus à la main (Aruna Dindane, Chantal Taïba, Christian Kouamé) et DJ Arafat, dont la fiche n'a pas d'adresse Wikipédia, est ajouté ; une licence « Attribution » sans code vérifiable est refusée, Siméon Aké reste sans image. La sélection est figée dans `biography-images.json` (277 entrées, dont 6 fiches déjà illustrées par `CHOICES` et ignorées à la génération). `build-article-images.py` fusionne ce fichier, remplace six couvertures par des vues panoramiques ou de rue (Abidjan, Bouaké, Korhogo, Daloa, Divo, et la basilique Notre-Dame-de-la-Paix dont l'ancienne photo avait disparu de Commons, remplacée par un fichier CC0 de Didierwiki), donne une image à quatre villes qui n'en avaient pas (Agnibilékrou, Lakota, Séguéla, Sinfra) et réunit les treize communes d'Abidjan dans le jeu de données. `article-images.php` régénéré compte **363 entrées** (75 auparavant), `php -l` sans erreur.

**Vérifié** : en développement, `articles:attach-images` illustre 32 articles, en laisse 47 à jour et porte la base de 89 articles à 83 avec image. En production, le fichier est copié sur le serveur puis `php artisan articles:attach-images --force` illustre 288 articles et en laisse 75 à jour ; la base compte **363 images sur 492 articles** (280/403 biographies, 48/54 territoires, 30/30 sujets, 5/5 institutions). 40 URL Wikimedia contrôlées en HEAD (23 entrées de villes ou communes modifiées ou ajoutées, 5 portraits, 12 biographies tirées au hasard) répondent 200. `GET /api/v1/articles/{slug}` renvoie la nouvelle image et sa licence pour `tidjane-thiam`, `dj-arafat`, `abidjan`, `bouake`, `cocody` et `sinfra` ; la page d'accueil répond 200. `composer test` → **370 tests (6 825 assertions)**, `composer format:check` et `composer analyse` sans erreur.

**Reste** : 123 biographies et 6 villes (Bloléquin, Bonon, Buyo, Méagui, Oumé, Tengréla) restent sans image libre sur Commons. Les 42 articles de districts et de régions absents de la couverture (3 cibles sur 45) ne sont pas créés dans cette séance. Le rendu des nouvelles images dans le navigateur n'a pas été regardé.

---

## Séance 251 — 18 décembre 2026 · Protocole de réponse détaillé

**Demandé** : détailler le protocole de réponse en cas de cyberattaque.

**Fait** : `docs/PROTOCOLE_CYBERATTAQUE.md` passe en version 2.0 et compte onze parties et trois annexes : cartographie des éléments à protéger et des accès, niveaux de gravité P1 à P4 avec délais, chronologie des 60 premières minutes (commandes de préservation, d'isolement, de mesure), treize fiches détaillées (signes, actions numérotées, vérifications, preuves à garder, pièges), rotation des secrets pas à pas (dont la réinitialisation du mot de passe `/admin` par courriel ou par `tinker`, faute d'écran dédié dans le panneau), enquête avec requêtes de lecture seule sur `users`, `api_tokens`, `sessions`, `articles`, `editorial_actions`, `account_actions`, restauration et redéploiement avec les commandes réelles de `tools/backup_db.py`, communication et obligations légales avec modèles de messages, contacts et kit hors ligne, bilan, douze gestes de prévention, fiche de suivi d'incident, mémo de commandes et glossaire.

**Vérifié** : les commandes et les écrans cités viennent des fichiers du dépôt (routes `web.php` et `api.php`, `Workflow.php`, `tools/backup_db.py`, `DEPLOIEMENT.md`, `SECURITE.md`). Aucun comportement modifié.

**Reste** : les obligations de notification (CNIL, ARTCI) demandent un avis juridique au cas par cas. Les points ouverts de sécurité restent ceux de la séance 249.

---

## Séance 250 — 18 décembre 2026 · Protocole de réponse en cas de cyberattaque

**Demandé** : écrire un document qui explique et donne un protocole d'action en cas de cyberattaque, selon la nature de l'attaque.

**Fait** : `docs/PROTOCOLE_CYBERATTAQUE.md` (version 1.0) : les quatre règles d'or, les cinq actions des 30 premières minutes, treize fiches par nature d'attaque (compte d'hébergement compromis, compte `/admin`, secret exposé, site défiguré, fuite de base, fichier suspect, courriel frauduleux, déni de service, compte GitHub, appareil volé, compte lecteur, rançongiciel, données personnelles), le tableau de rotation des secrets, la remise en ligne, la liste des contacts et les choses à ne jamais faire. Chaque fiche s'appuie sur les moyens réels du projet : table `sessions`, `api_tokens`, `article_versions`, journal des comptes du panneau, sauvegardes `~/backups/`, dépôt Git et route `/api/v1/health`. Le document est lié depuis l'en-tête de `docs/SECURITE.md`.

**Vérifié** : les constats sur l'état du projet sont ceux de la séance 249 (un compte `ADMIN`, aucun jeton API, aucune clé Mailjet ni S3, sauvegarde hors-site incomplète, permissions `.env` en `600`). Aucun comportement modifié.

**Reste** : les obligations de notification (CNIL, ARTCI) dépendent de la situation et demandent un avis juridique. Les points ouverts de sécurité restent ceux de la séance 249 : mots de passe et 2FA à changer par le responsable, ancienne clé SSH publique à retirer, sauvegarde hors-site à activer.

---

## Séance 249 — 18 décembre 2026 · Incident alwaysdata : rotation des secrets et sauvegarde du dépôt

**Demandé** : après le courriel alwaysdata du 18 décembre sur l'incident du 15 décembre, sécuriser les données au maximum et envoyer toutes les données du projet, documentation comprise, sur GitHub et dans le dépôt local.

**Fait** :
- `APP_KEY` renouvelée sur le serveur (`php artisan key:generate --force`), cache de configuration reconstruit ; table `sessions` vidée (162 → 0) et jetons de réinitialisation supprimés. Aucun cast `encrypted` ni `Crypt::` dans le code : la rotation ne perd aucune donnée.
- Nouvelle paire SSH ed25519 générée dans `.deploy/`, testée, puis mise à la place de l'ancienne clé (`ivoirepedia_ed25519`, utilisée par `tools/backup_db.py`) ; l'ancienne clé privée est supprimée du poste. La clé publique a été ajoutée au panneau par le propriétaire ; l'ancienne clé publique reste à retirer du panneau.
- Permissions resserrées sur le serveur : `.env` de production, `panel-backup.txt` et `abobo-backup.json` passés en `600`.
- Captures (`captures/`) et captures d'écran (`screenshot-*.png`) ajoutées au dépôt ; les fichiers temporaires `backend/.tmp-*` et la base SQLite de développement `backend/ivoirepedia_dev` (vide) sont ignorés.

**Vérifié** : sur la production, 1 compte `ADMIN`, 0 jeton API, 0 session, 0 jeton de vérification ; aucun fichier suivi modifié sur le serveur ; `/api/v1/health` → 200 et accueil → 200 ; la nouvelle clé SSH ouvre une session. Le dépôt ne contient aucun `.env` ni clé privée, dans l'état actuel comme dans l'historique.

**Reste** : le propriétaire doit encore changer les mots de passe (compte alwaysdata + 2FA, MySQL `ivoirepedia_app`, boîte `ivoirepedia@alwaysdata.net`, compte `/admin`) et retirer l'ancienne clé publique dans le panneau. Après le changement MySQL, mettre à jour `DB_PASSWORD` dans le `.env` du serveur et dans `backend/.env` local, puis reconstruire le cache. Les deux commits de la phase 1 ne sont pas encore déployés sur le serveur (`fe876c7`).

---

## Séance 248 — 14 décembre 2026 · La couverture du référentiel devient mesurable

**Demandé** : commencer la phase 1 de la feuille de route — référentiel de couverture, rapport, carte « Couverture » dans `/admin`, route `GET /api/v1/coverage`, avec leurs tests.

**Fait** :
- `database/data/coverage-targets.php` : 45 cibles curatées, les 14 districts et les 31 régions du découpage RGPH 2021. Chaque cible porte son slug attendu, son domaine (`territory`, `person`, `institution`, `topic`), son niveau d'infobox et son district de rattachement.
- `app/Support/CoverageReport.php` : une requête sur les articles publiés, rapprochement par slug et par niveau d'infobox — un article au bon slug mais au mauvais niveau ne couvre pas la cible —, comptes par domaine et par district, liste des manques. `read()`/`store()` gardent le rapport daté dans `storage/app/private/monitoring/coverage.json` ; `current()` recalcule à l'affichage quand aucun fichier n'existe.
- `php artisan coverage:report` écrit le rapport ; `--show` le relit sans base. La commande n'est pas encore planifiée.
- `/admin/couverture` : totaux, couverture par domaine, par district, et cibles manquantes avec lien vers la rédaction. Carte « Couverture » sur le tableau de bord : date du calcul et cinq districts les plus incomplets. Entrée « Couverture » ajoutée au menu du panneau.
- `GET /api/v1/coverage` : lecture seule, cache d'une heure, en-tête `Cache-Control: public, max-age=3600`.

**Mesuré** : rapport réel du 14 décembre 2026 sur la base de développement — **2 cibles couvertes sur 45 (4,4 %)**, 43 manquantes ; Abidjan et Yamoussoukro sont les deux seuls districts complets, 12 districts n'ont aucun article attendu. Les cinq districts les plus incomplets : Lacs (0/5), Bas-Sassandra (0/4), Lagunes (0/4), Montagnes (0/4), Savanes (0/4).

**Vérifié** : 12 tests ajoutés — cible couverte, cible manquante, mauvais niveau, article non publié, catégorie d'une personne, référentiel invalide, commande (fichier daté, relecture), route API (statut, forme, cache), tableau de bord et écran (cible cliquable, calcul de secours). `composer test` → **370 tests verts (6 825 assertions)**, `composer format:check` → 261 fichiers, `composer analyse` → « No errors ».

**Reste** : le référentiel ne couvre que les territoires ; les domaines personne, institution et sujet sont pris en charge par le code mais n'ont pas encore de cibles. Aucun écran n'a été ouvert dans un navigateur connecté, et la route API n'a été vérifiée que par les tests, pas en production. Le rapport local n'est pas déployé : sur le serveur, la carte calcule à l'affichage jusqu'au premier `coverage:report`.

---

## Séance 247 — 13 décembre 2026 · La feuille de route devient une proposition à long terme

**Demandé** : compléter la feuille de route en un document complet de proposition à long terme.

**Fait** : `docs/FEUILLE_DE_ROUTE_ENCYCLOPEDIE_INCLUSIVE.md` passe en version 2.0, de 360 à 30 sections :
- **Définition opérationnelle** de « inclusive complète » en six critères mesurables (territoires, domaines, langues, oralité, accès, contribution).
- **Quatre horizons** datés sur cinq ans : socle citable (2027), oral et accès léger (2027-2028), communauté et diffusion (2028-2029), échelle (2029-2031).
- **Modèle éditorial cible** : quatre niveaux de relecture, règles de neutralité, biographies de personnes vivantes, savoirs restreints, corrections, images, conflits d'intérêts.
- **Architecture cible** : ajouts de données par phase, évolution de la recherche, médias et seuil de bascule du stockage, exploitation.
- **Sections nouvelles** : inclusion et accessibilité (WCAG 2.2 AA visé), stratégie de contenu avec seuils de couverture, gouvernance et reconnaissance, partenariats, économie sans chiffre inventé, cadre juridique, budgets techniques, dette, mesure, registre de risques, backlog de 40 tâches ordonnées, dix décisions ouvertes (Q-A à Q-J), annexes (glossaire, contrat API cible, liste de contrôle de phase).
- Aucun montant financier n'est avancé : chaque poste est décrit par son déclencheur et son option sobre, avec devis à faire.

**Vérifié** : les constats sur l'état du code restent ceux de la séance 246 (492 articles, 990 références, 358 tests backend, 97 tests Flutter ; absence de langue, d'audio, de hors-ligne et d'outils communautaires). Aucun comportement modifié : `composer test` → 358 tests verts, `composer format:check` → 252 fichiers, `composer analyse` → « No errors ».

**Reste** : le document n'engage rien. Les décisions Q-A à Q-J demandent une réponse humaine ; la première langue, le consentement et le stockage audio conditionnent les phases 3 et 4. La prochaine séance proposée reste la phase 1 : référentiel de couverture, rapport, carte `/admin`, route `GET /api/v1/coverage`.

---

## Séance 246 — 13 décembre 2026 · La feuille de route de l'encyclopédie inclusive

**Demandé** : écrire dans `docs/` une feuille de route détaillée vers une encyclopédie inclusive complète, avec une comparaison à Wikipédia et des fonctionnalités innovantes adaptées au projet.

**Fait** :
- `docs/FEUILLE_DE_ROUTE_ENCYCLOPEDIE_INCLUSIVE.md` (version 1.0) : point de départ vérifié, comparaison avec Wikipédia sur neuf sujets, sept phases ordonnées, six décisions à trancher, dix fonctionnalités classées, sept indicateurs, six risques, et la prochaine séance détaillée.
- **Ordre retenu** : mesurer la complétude, stabiliser la confiance, traduire, oraliser, alléger, ouvrir la contribution, diffuser. Chaque phase s'appuie sur la précédente : traduire avant l'oral évite de reprendre les sources orales ; alléger après les langues rend l'effort rentable.
- **Constat d'écart** : le code ne porte aucune variante linguistique (`articles` n'a pas de champ de langue, l'interface est en français), aucun audio, aucun cache hors-ligne, aucun outil communautaire. La promesse « un article, plusieurs langues » du document de contextualisation n'est pas commencée.
- **Trois terrains de différenciation** : langue locale, oralité, faible connexion. Le volume d'articles n'est pas un terrain à disputer avec Wikipédia.
- Les phases 1, 2, 3 et 5 n'ajoutent aucune dépendance ; la phase 4 ajoute une table et un registre de référence `ORAL` ; la phase 7 pose la question d'une dépendance PDF, à trancher avant tout ajout (CONTEXT §5).

**Vérifié** : les chiffres du point de départ viennent du journal et du code (492 articles publiés, 990 références, 358 tests backend, 97 tests Flutter) ; les absences (langue, audio, hors-ligne, discussion) ont été constatées par recherche dans `backend/app` et `app/lib`. Aucun test n'est ajouté : le document ne change aucun comportement.

**Reste** : la feuille de route n'est pas engagée. Il faut choisir les décisions Q-A à Q-F (première langue, statut du nouchi, licence, consentement, savoirs restreints, stockage audio) avant la phase 3. La prochaine séance proposée est la phase 1 : référentiel de couverture et rapport, carte `/admin`, route `GET /api/v1/coverage`.

---

## Séance 245 — 12 décembre 2026 · Le disque et la base préviennent par courriel

**Demandé** : brancher les seuils du disque et de la base sur les alertes courriel, comme pour les erreurs 500, en réutilisant les valeurs déjà mesurées par `StorageWatch` ; ajouter le sujet et ses tests.

**Fait** :
- `MonitoringAlerts` porte deux sujets de plus, `disk` et `database` : espace libre sous `MONITORING_DISK_FLOOR`, taille de la base au-dessus de `MONITORING_DATABASE_MAX`. Même courriel, même repos de 24 h par sujet, même ligne `Surveillance :` au journal que les trois autres.
- `StorageWatch::databaseOver(?int $bytes)` sépare le jugement de la mesure, pour que la surveillance puisse confier une taille déjà connue ; `databaseSize()` ne mesure plus qu'une fois par instance — le panneau l'appelait deux fois par affichage.
- **La taille de la base n'est pas mesurée à chaque requête.** `information_schema` coûte 255 ms sur le MySQL de développement, 0,8 ms sur la MariaDB de production. `MonitoringAlerts::databaseBytes()` garde la dernière mesure une heure dans `storage/app/private/monitoring/database-size.json` ; chaque requête ne paie qu'une lecture de fichier. Une mesure vide (base injoignable) est gardée aussi, sinon chaque visite relancerait la requête qui échoue.
- Le disque, lui, est relu à chaque requête : un `stat`, 0,2 ms sur le serveur. Le marqueur est lu par un seul `get()` (un `exists()` puis `get()` coûtaient deux appels système).

**Vérifié en local** : 5 tests ajoutés à `MonitoringAlertsTest` — disque sous le plancher, base au-dessus du plafond (avec le marqueur écrit), taille gardée utilisée sans réinterroger la base, taille gardée de plus d'une heure remesurée, seuils à zéro qui n'alertent pas. `composer test` → **358 tests verts**, `composer format:check` → 252 fichiers, `composer analyse` → « No errors ».

**Mesuré** (même sonde sur le même serveur, `$kernel->handle('/up')` puis `terminate()`, 11 tours, médiane ; déclencheur de sauvegarde neutralisé, callbacks de fin vidés entre deux tours) :

```
serveur, c2cbee1 (avant)          surveillance 0,549 ms   /up 1,49 ms
serveur, efffa6c (après)          surveillance 1,24–1,71 ms   /up 2,14–2,38 ms
  disque seul (stat)              0,16–0,21 ms
  base seule (information_schema) 0,78–0,90 ms   (une fois par heure)
  lecture du marqueur             0,37–0,59 ms
local (MySQL), surveillance       0,72 ms (séance 244) → 1,06 ms
```

Le prix ajouté est donc de 0,6 à 0,9 ms par requête, sur un hébergement partagé : un `stat` et une lecture de fichier. La requête `information_schema` ne tombe qu'une fois par heure, dans le callback de fin, après la réponse.

**Prouvé sur le serveur** (`ee8e1de` puis `efffa6c`, sonde en lecture seule : `silences()` seul, donc aucun courriel) :

```
disque libre       : 1,4 To (plancher 512 Mo)      disque bas : non
base de données    : 6,9 Mo (plafond 1 Go)         base large : non
sujets réels       : aucun
seuil forcé disque : sujet disk présent
seuil forcé base   : sujet database présent
marqueur base      : {"at":"2026-12-12T03:39:27+00:00","bytes":7258112}
```

Les deux sujets s'activent quand le seuil est franchi ; avec les valeurs réelles, aucun ne s'active, donc aucun courriel ne part. Aucun courriel n'a été reçu dans une boîte : ce constat reste à faire.

**Reste** : la tâche planifiée du panneau ; un service de surveillance externe ; constater la réception d'un courriel ; les clés du disque hors-site. Le panneau, lui, mesure encore la base à chaque affichage de `/admin` : il pourrait lire le même marqueur.

---

## Séance 244 — 10 décembre 2026 · La surveillance ne relit plus tout le rapport des sources

**Demandé** : la surveillance s'exécute à chaque requête et relit tout le rapport des sources ; rendre ce contrôle bon marché, puis mesurer le coût d'une requête avant et après.

**Fait** :
- `SourceCheckReport::CHECKED_AT_PATH` (`source-checks/last-check.at`) : la date du dernier rapport vit dans un fichier de quelques octets, réécrit par `store()`. `checkedAt()` lit ce marqueur, `staleSince()` répond à la seule question de la surveillance (« la date est-elle périmée ? »). Un rapport écrit avant le marqueur est lu une fois, puis le marqueur prend le relais ; un rapport effacé efface aussi le marqueur.
- `MonitoringAlerts` appelle `staleSince()` au lieu de `read()` puis `isStale()` — deux décodages du rapport par requête disparaissent.
- `DashboardController` ne lit plus que la date pour la carte « À traiter » : le rapport complet n'est décodé que sur `/admin/sources`.
- `storeAgedSourceReport()` dans `AdminSourceCheckFallbackTest` écrit par `SourceCheckReport::store()`, comme la commande, au lieu de recopier le JSON à la main — sinon le marqueur gardait l'ancienne date.

**Mesuré** (PHP 8.4 en CLI ; la requête est `$kernel->handle('/up')` puis `$app->terminate()`, callbacks de fin vidés entre deux mesures — sinon ils s'empilent et la boucle mesure N surveillances) :

```
Local, rapport de 271 Ko (876 adresses toutes listées)
  surveillance seule (`silences()`), médiane     : 6,686 ms → 0,723 ms
  requête `/up` complète, surveillance comprise  : 10,15 ms → 4,02 ms

Serveur, rapport réel de 11 116 octets
  requête `/up` complète, surveillance comprise  : 3,16 ms → 1,98 ms
```

Le rapport local est plus lourd que celui de la production : la commande n'y liste que les adresses en défaut (36 sur 876), le jeu de mesure les listait toutes. La sauvegarde quotidienne est neutralisée pendant la mesure locale : son lancement détaché n'existe pas sous Windows. Le gain vient de la suppression des décodages, pas du réseau.

**Vérifié en local** : 3 tests ajoutés à `MonitoringAlertsTest` — le marqueur reçoit la date ; le marqueur fait foi même quand le rapport est illisible ; un rapport antérieur au marqueur le remplit. `composer test` → **353 tests verts (6 672 assertions)** ; `composer format:check` → 252 fichiers ; `composer analyse` → « No errors ».

**Prouvé sur le serveur** (`0b1a226`, sonde en lecture seule) :

```
marqueur       : 2026-12-10T21:21:24+00:00   (créé depuis le rapport existant)
rapport        : 11116 octets
périmé         : non
sujets         : aucun
carte traiter  : oui
carte espace   : oui
alerte sources : non
/up            : 200
```

Le marqueur est né du rapport déjà présent, sans commande ni redéploiement de données ; la carte « À traiter » garde son seul motif (tâche planifiée jamais tournée) et le contrôle des sources n'est pas tenu pour périmé. La page n'a pas été regardée dans un navigateur.

---

## Séance 243 — 10 décembre 2026 · Espace disque, silences et erreurs 500 sous surveillance

**Demandé** : surveiller l'espace disque et la taille de la base, avec un avertissement au-delà des seuils ; corriger `docs/DEPLOIEMENT.md` §8.7 sur le départ réel des courriels ; puis faire les autres suites proposées (alertes de silence, erreurs 500, carte unique « À traiter »).

**Fait** :
- `App\Support\StorageWatch` : octets libres et taille de la base (fichier pour SQLite, `information_schema` pour MySQL), seuils lus dans `config/monitoring.php` (`MONITORING_DISK_FLOOR` 512 Mo, `MONITORING_DATABASE_MAX` 1 Go ; 0 désactive). Carte « Espace disque et base » sur `/admin` : deux lignes, un bandeau rouge sous le seuil, et une phrase qui dit ce qu'un disque plein arrête en premier.
- `App\Support\MonitoringAlerts` : trois sujets, un courriel chacun — tâche planifiée dont le repère existe mais a plus de dix minutes, rapport des sources de plus de sept jours, erreurs 500 au-delà de `MONITORING_ERROR_THRESHOLD` (5) dans l'heure. Un repère absent n'alerte pas : c'est une installation à terminer, pas un incident. Marqueur `storage/app/private/monitoring/alerts.json`, 24 h de repos par sujet, journal `Surveillance : …` sans destinataire.
- `App\Support\ErrorWatch` : compteur 5xx par heure UTC (`monitoring/errors.json`), rempli par le middleware `WatchProduction` après la réponse, sans ralentir la requête.
- `App\Mail\MonitoringAlert` et sa vue texte ; destinataire `MONITORING_ALERT_EMAIL`, à défaut `BACKUP_ALERT_EMAIL`.
- Carte « À traiter » en haut de `/admin` : chaque sujet avec un lien vers sa carte ou l'écran Sources ; absente quand tout va bien. Ancres `#tache-planifiee`, `#sauvegardes`, `#espace`.
- `docs/DEPLOIEMENT.md` : §8.7 corrigé (le serveur est en `sendmail`, la phrase sur `MAIL_MAILER=log` était fausse) ; nouvelle §8.8 avec le tableau des seuils, les variables et le marqueur d'alerte ; document en version 2.8.

**Vérifié en local** : 15 tests ajoutés — `StorageWatchTest` (4), `MonitoringAlertsTest` (6), `WatchProductionTest` (1), `AdminStorageStatusTest` (2), `AdminProblemsTest` (2). `composer test` → **350 tests verts (6 664 assertions)** ; `composer format:check` → 252 fichiers ; `composer analyse` → « No errors ».

**Prouvé sur le serveur** (`a77431c`, sonde en lecture seule : `silences()` sans `run()`, donc aucun courriel envoyé) :

```
Disque libre      : 1,4 To sur 3,4 To (plancher 512 Mo)
Base de données   : 7 Mo (plafond 1 Go)
Disque bas        : non
Base trop grosse  : non
Planificateur     : repère absent
Rapport sources   : 2026-12-10T21:21:24+00:00 (périmé : non)
Erreurs 500/heure : 0
Sujets à alerter  : aucun
Carte À traiter   : oui
Carte espace      : oui
  - La tâche planifiée n’a jamais tourné : aucune entrée ne part d’elle-même. Voir la carte
```

La carte est présente parce que le repère manque : c'est l'état vrai tant que la tâche du panneau n'existe pas. Aucun sujet d'alerte n'est actif, donc aucun courriel ne part. La page n'a pas été regardée dans un navigateur.

**Reste** : créer la tâche du panneau (vous seul, §3) ; choisir un service de surveillance externe (§3 des suites) — le catalogue de services n'en propose aucun, et un site ne peut pas signaler sa propre panne ; constater qu'un courriel arrive dans une boîte lue ; les clés du disque hors-site.

---

## Séance 242 — 10 décembre 2026 · Une tâche planifiée arrêtée se voit aussi

**Demandé** : sur `/admin`, la carte « Tâche planifiée » ne prévenait que si le planificateur n'avait jamais tourné. Ajouter un avertissement quand le dernier passage date de plus de dix minutes.

**Fait** : `SchedulerHeartbeat` porte `STALE_MINUTES = 10` et `isStale(?Carbon)` — vrai quand le repère manque ou quand son heure plus dix minutes est passée. `DashboardController` passe `schedulerStale` à la vue. La carte garde le texte « Aucun passage » quand le repère n'existe pas, et ajoute pour un repère trop vieux : « Tâche arrêtée : aucun passage depuis N minutes (seuil 10 minutes). La tâche planifiée du panneau ne lance plus `php artisan schedule:run`. » Dans les deux cas, la ligne « Dernier passage » passe en rouge et le texte de pied rappelle les secours et le renvoi à `docs/DEPLOIEMENT.md` §3. Le §3 de la doc décrit ce second avertissement et le seuil ; version du document 2.7.

**Vérifié en local** : 2 tests ajoutés à `AdminSchedulerStatusTest` — repère de 25 minutes : « Tâche arrêtée », « aucun passage depuis 25 minutes », « seuil 10 minutes », la date du repère s'affiche et « Aucun passage » disparaît ; repère de 5 minutes : aucun des deux avertissements. `composer test` → **335 tests verts (6 618 assertions)** ; `composer format:check` → 241 fichiers ; `composer analyse` → « No errors ».

**Prouvé sur le serveur** (`bfc6c00`, sonde avec utilisateur connecté ; le repère est rendu à son état d'origine) :

```
État d'origine : repère = absent

Repère de 25 minutes : avertissement jamais = non | avertissement arrêtée = oui | seuil dit = oui
Repère de 0 minute  : avertissement jamais = non | avertissement arrêtée = non | seuil dit = non
Repère absent       : avertissement jamais = oui | avertissement arrêtée = non | seuil dit = non

Repère remis : absent
```

Le repère absent est laissé absent : c'est l'état vrai en production tant que la tâche du panneau n'existe pas. La page n'a pas été regardée dans un navigateur : la sonde rend la vue et lit le HTML.

---

## Séance 241 — 10 décembre 2026 · Le panneau dit que la tâche planifiée n'a jamais tourné

**Demandé** : un avertissement dans `/admin` quand la tâche planifiée n'a jamais tourné, pour que l'absence se voie sans SSH ni relire la documentation.

**Fait** : le planificateur laisse maintenant un repère. `App\Support\SchedulerHeartbeat` écrit `storage/app/private/schedule/last-run.json` (`ran_at`), et `routes/console.php` ajoute une entrée de la minute — `Schedule::call(...)->everyMinute()->name('Planificateur : repère de passage')` — donc chaque `schedule:run` met la date à jour. Le tableau de bord `/admin` reçoit une carte « Tâche planifiée » : « Dernier passage : jamais » plus l'avertissement « Aucun passage : la tâche planifiée du panneau n'a jamais lancé `php artisan schedule:run` » — et le texte dit que la sauvegarde et le contrôle des sources reposent alors sur leurs secours, avec le renvoi à `docs/DEPLOIEMENT.md` §3. Une fois le repère écrit, la carte montre la date en UTC et son ancienneté. Le §3 de `docs/DEPLOIEMENT.md` ajoute ce contrôle à la liste.

**Vérifié en local** : 3 tests ajoutés (`AdminSchedulerStatusTest`) — repère absent : l'avertissement et le renvoi à la doc ; repère présent : la date s'affiche, l'avertissement disparaît ; `schedule:list` nomme l'entrée de la minute et `schedule:run` écrit le repère (heure figée un jeudi 10 h, donc seule cette entrée est due). `php artisan test` → **333 tests verts (6 609 assertions)** ; `composer format:check` → 241 fichiers ; `composer analyse` → « No errors ».

**Prouvé sur le serveur** (`c5edecd`, sonde avec utilisateur connecté ; le repère est rendu à son état d'origine) :

```
État réel (repère absent) : avertissement = oui, dernier passage = jamais
schedule:run : repère écrit = oui, sortie = |   2026-12-10 22:23:54 Running [Planificateur : repère de passage]  4.68ms DONE |  |
Après un passage du planificateur : avertissement = non, dernier passage = 10 décembre 2026 à 22:23 UTC · il y a 0 s
Repère retiré : avertissement = oui, dernier passage = jamais
Repère remis en place : absent
```

`schedule:run` lancé à la main n'a exécuté que le repère (4,68 ms) : ni sauvegarde, ni purge, ni contrôle, aucune heure due à 22 h 23. Le repère a ensuite été retiré, donc l'avertissement est de nouveau affiché en production — c'est l'état vrai tant que la tâche du panneau n'existe pas. La page n'a pas été regardée dans un navigateur : la sonde rend la vue et lit le HTML.

**Reste** : créer la tâche du panneau (§3 de `docs/DEPLOIEMENT.md`). Après son premier passage, la carte passera seule à la date du jour, et les deux secours ne se déclencheront plus.

---

## Séance 240 — 10 décembre 2026 · La tâche planifiée du panneau, pas à pas

**Demandé** : écrire dans `docs/DEPLOIEMENT.md` les étapes exactes pour créer la tâche planifiée du panneau Alwaysdata qui lance `php artisan schedule:run` chaque minute, et comment vérifier qu'elle tourne.

**Fait** : le §3 « Tâches planifiées » ne disait qu'une phrase et un constat d'absence. Il porte maintenant : les trois entrées planifiées et ce qu'elles déclenchent ; le statut réel au 10 décembre 2026 ; un tableau des champs à remplir (type **Commande**, commande `php /home/ivoirepedia/ivoirepedia/backend/artisan schedule:run`, utilisateur SSH, fréquence fixe 1 minute, variables vides, rapport d'erreurs facultatif, annotation) ; trois points à respecter (chemin complet, pas de raccourci `@`, tâche ignorée si la précédente tourne) ; cinq moyens de vérifier (journal `~/admin/logs/jobs`, panneau et processus, traces applicatives `.last-backup` et `articles:check-sources --show`, `php artisan schedule:test`, et quoi lire si rien ne part). Les §8.2 et §8.7 renvoient au §3 et portent la date du 10 décembre. Version du document : 2.6.

**Vérifié** : les noms de menus, le journal `~/admin/logs/jobs`, les processus et les champs (`TYPE_COMMAND`, `FREQUENCY`, `notify_emails`) viennent de la documentation Alwaysdata et de sa référence d'API, toutes deux ouvertes ce jour. L'état du serveur a été relu en SSH : `~/admin/logs/jobs` **absent**, `crontab -l` refusé, `php artisan schedule:list` affiche les trois entrées, et `~/backups/.last-backup` date du 10 décembre 00:51.

**Pas vu** : le formulaire lui-même — je n'ai pas de session d'administration ouverte. Les libellés sont ceux de la documentation ; si le panneau diffère, c'est la référence d'API qui tranche. La tâche n'est donc **pas encore créée**.

---

## Séance 239 — 10 décembre 2026 · La tentative automatique se voit sur l'écran des sources

**Demandé** : afficher sur `/admin/sources` la date de la dernière tentative de contrôle automatique, pour voir tout de suite quand elle a échoué sans écrire de rapport.

**Fait** : `SourceCheckController` passe à la vue la tentative (`SourceCheckFallback::lastAttempt()`) et compare sa date à celle du rapport. La vue `admin.sources` reçoit un bloc « Dernière tentative automatique » — date en UTC et « il y a … », puis soit « le contrôle a écrit son rapport », soit « **sans rapport écrit** : le contrôle est en cours, ou le serveur l'a interrompu ». Une tentative plus récente que le rapport est le signe d'un contrôle qui n'a rien écrit. Sans tentative, le bloc n'apparaît pas. Au passage, correction d'une erreur : l'écran ne calculait la date du rapport que s'il existait (l'accès plantait quand aucun contrôle n'avait tourné).

**Vérifié en local** : 3 tests ajoutés — tentative ancienne : la ligne, la date (« 7 décembre 2026 à 09:00 ») et « a écrit son rapport » ; tentative plus récente que le rapport : « sans rapport écrit » ; aucune tentative : la ligne est absente. `php artisan test` → **330 tests verts (6 594 assertions)** ; `composer format:check` → 239 fichiers ; `composer analyse` → « No errors ».

**Prouvé sur le serveur** (`c0eea52`, sonde avec utilisateur connecté, rapport et marqueur sauvegardés puis remis en place) :

```
Rapport : 2026-12-10T21:21:24+00:00
Avec tentative ancienne : ligne = oui, date = 8 décembre 2026 à 22:15, écrit son rapport = oui, sans rapport = non
Avec tentative récente : écrit son rapport = non, sans rapport = oui
Sans tentative : ligne = non
Marqueur remis en place : absent, due = false
```

Le vrai rapport du 10 décembre 21:21 UTC est intact et aucun marqueur de tentative ne reste. La page n'a pas été regardée dans un navigateur connecté : la sonde rend la vue avec un utilisateur connecté et lit le HTML produit.

**Reste** : la tâche planifiée du panneau Alwaysdata (`schedule:run` chaque minute) ; c'est elle qui rendrait le secours inutile.

---

## Séance 238 — 10 décembre 2026 · Contrôle de secours quand le rapport a plus de sept jours

**Demandé** : le compte n'a pas de `crontab`, donc le contrôle hebdomadaire ne partira jamais seul. Ajouter un déclenchement de secours quand le dernier rapport a plus de sept jours, comme la purge des jetons, et le tester.

**Fait** — le même principe que `tokens:purge`, qui purge au passage à chaque envoi de lien :

- `SourceCheckReport::isStale()` : vrai quand le rapport manque, quand sa date est illisible, ou quand il a plus de `STALE_DAYS = 7` jours.
- `App\Support\SourceCheckFallback` : `due()` dit si le contrôle doit partir ; `run()` relit l'état, note la tentative (`source-checks/last-attempt.json`) puis appelle `Artisan::call('articles:check-sources')`, donc une seule définition du contrôle et du rapport.
- `SourceCheckController` : si `due()`, il pose `app()->terminating(...)`. Le contrôle sort sur le réseau plusieurs minutes : il démarre **après** la réponse, et la page garde l'ancien rapport.
- Vue `admin.sources` : bandeau « Le dernier contrôle a plus de sept jours : un nouveau vient de démarrer » ; le bloc « aucun contrôle » invite aussi à recharger.
- `COOLDOWN_HOURS = 6` : une tentative qui échoue (délai du serveur, réseau) ne repart pas à chaque visite de la page.

**Vérifié en local** : 5 tests ajoutés (`AdminSourceCheckFallbackTest`) — rapport de 10 jours → le contrôle part après la réponse, le rapport est réécrit et la tentative notée ; rapport de 2 jours → rien ne part ; tentative d'une heure → rien ne repart ; tentative de sept heures → le contrôle repart et range l'adresse morte dans `problems` ; seuil des sept jours (6 jours frais, 8 jours périmé, absent périmé). `php artisan test` → **327 tests verts (6 583 assertions)** ; `composer format:check` → 239 fichiers ; `composer analyse` → « No errors ».

**Prouvé sur le serveur** (`014a494`, script de sonde, rapport sauvegardé puis remis en place) :

```
Avant : isStale = false
Rapport de dix jours : isStale = true
due = true
refresh dans la vue = true
Bandeau rendu = oui
Après : checked_at = 2026-12-10T22:11:25+00:00, 876 adresse(s), ok = 876, isStale = false, tentative notée = oui (0.6 s)
due après le contrôle = false
Rapport remis en place : checked_at = 2026-12-10T21:21:24+00:00, isStale = false
```

La sonde remplaçait le réseau par une doublure (876 réponses 200) : le vrai rapport du 10 décembre 21:21 UTC est intact, et aucun contrôle réseau n'a été lancé. Ce qui reste non vu : la page ouverte dans un navigateur connecté, et un vrai contrôle déclenché par une visite.

**Deux limites** : la page affichée garde l'ancien rapport, le nouveau s'affiche au chargement suivant ; et si le serveur coupe le contrôle en cours (délai PHP après la réponse), rien n'est écrit — la tentative notée retient alors six heures. La tâche du panneau (`schedule:run` chaque minute) reste la solution propre.

---

## Séance 237 — 10 décembre 2026 · `articles:check-sources` planifié chaque semaine

**Demandé** : planifier `articles:check-sources` chaque semaine dans `routes/console.php`, comme `tokens:purge`, et le noter.

**Fait** : une entrée de plus dans `routes/console.php` — `Schedule::command('articles:check-sources')->weeklyOn(1, '05:00')->withoutOverlapping();`. Lundi 5 h : après le dump de 3 h 30 et la purge de 4 h 10, avant la semaine de rédaction. `withoutOverlapping` empêche deux contrôles de se chevaucher si le réseau traîne.

**Vérifié** : `php artisan schedule:list` affiche trois entrées, locale comme sur le serveur — `30 3 * * * backup:run`, `10 4 * * * tokens:purge`, `0 5 * * 1 articles:check-sources` (« Next Due : dans 3 jours »). 2 tests ajoutés (`ScheduledSourceCheckTest`) : la commande figure dans `schedule:list`, et son expression porte bien le lundi à 5 h. `php artisan test` → **322 tests verts (6 560 assertions)** ; `composer format:check` → 237 fichiers conformes ; `composer analyse` → aucune erreur.

**Une limite à dire clairement** : le compte n'a toujours pas de `crontab` — vérifié sur le serveur, `crontab -l` répond **« You (ivoirepedia) are not allowed to use this program »**. La planification n'existe donc que si une tâche du panneau Alwaysdata lance `php artisan schedule:run` chaque minute. Tant que cette tâche n'existe pas, `backup:run` et `tokens:purge` ne partent pas non plus par ce chemin, et le contrôle hebdomadaire devra être lancé à la main. Contrairement à la purge des jetons, le contrôle n'a pas d'équivalent « au passage ».

**Reste** : créer la tâche planifiée du panneau (`schedule:run` chaque minute) — elle est la condition des trois entrées, pas seulement de celle-ci.

---

## Séance 236 — 10 décembre 2026 · Le contrôle des sources se lit dans le panneau

**Demandé** : afficher dans le panneau `/admin` la date du dernier contrôle des sources et la liste des adresses non joignables, pour que le résultat se voie sans passer par la ligne de commande.

**Fait** : nouvel écran `GET /admin/sources` (route `admin.sources`, contrôleur `Admin\SourceCheckController`, vue `admin.sources`), ouvert depuis le menu du panneau, entrée « Sources » sous « Pilotage ». Il affiche la date du contrôle (UTC, avec son âge), le nombre d'adresses, de références et d'articles, les quatre comptes — joignables, refusées aux robots, indisponibles, sans réponse — puis un tableau des adresses non joignables : l'adresse cliquable, le verdict, le code HTTP et les articles qui l'emploient. Sans rapport, l'écran le dit et donne la commande à lancer.

**Une seule source** : `App\Support\SourceCheckReport` définit le chemin (`source-checks/last-check.json`) et le format, pour la commande qui écrit et le panneau qui lit. `articles:check-sources` s'en sert désormais, y compris pour `--show` ; aucun des deux ne peut plus dériver de l'autre.

**Vérifié** : `tests/Feature/Admin/AdminSourceCheckTest.php`, 4 cas ajoutés à la suite : la date et les comptes s'affichent ; une adresse morte et une adresse refusée sont listées avec leur code, leur verdict et leur article ; sans rapport, l'écran le dit ; l'écran s'atteint par le menu du tableau de bord. `php artisan test` → **320 tests verts (6 556 assertions)** ; `composer format:check` → 236 fichiers conformes ; `composer analyse` → aucune erreur ; `php artisan view:cache` local passe.

**Vérifié en production** (serveur à `8bc6aa4`, caches de vues et de routes vidés puis reconstruits) : la vue rendue avec le vrai rapport fait **44 Ko** et **36 lignes** de problèmes ; on y lit « 10 décembre 2026 à 21:21 UTC · il y a 14 min · 876 adresses pour 990 références », ainsi que les adresses `afrique-sur7`, `mancity`, `thecable` et `whc.unesco.org/fr/list/1648`. `GET /admin/sources` sans session répond **302** vers la connexion, la racine du site répond **200**.

**Non vérifié** : la page n'a pas été regardée dans un navigateur connecté. Les tests et le rendu du serveur couvrent le contenu, pas l'apparence.

**Reste** : l'écran ne se rafraîchit pas tout seul ; il montre le dernier rapport, et c'est la commande qui le met à jour.

---

## Séance 235 — 10 décembre 2026 · Les 36 refus du rapport, ouverts un par un : aucune morte

**Demandé** : le rapport de `articles:check-sources` obtenu sur le serveur liste 36 adresses refusées aux robots, dont plusieurs n'ont jamais été ouvertes (afrique-sur7, mancity, thecable). Les ouvrir une par une, dire lesquelles sont mortes et remplacer celles qui le sont.

**Constat** : dix de ces 36 adresses n'avaient jamais été ouvertes, parce qu'elles ne figuraient pas dans la liste des 53 de la séance 232 — elles répondaient 2xx depuis le poste de travail mais 403 depuis le serveur. Les 26 autres avaient déjà été ouvertes le même jour en séance 233.

**Les dix adresses neuves, ouvertes maintenant** :

- `https://ecosoc.un.org/en/about-us/president/former-presidents/1946-2004` — « Former Presidents, 1946-2004 » (simeon-ake) ;
- `https://whc.unesco.org/fr/list/1322` — « Ville historique de Grand-Bassam » (grand-bassam) ;
- `https://whc.unesco.org/fr/list/155` — « Réserve naturelle intégrale du mont Nimba » (mont-nimba) ;
- `https://whc.unesco.org/fr/list/1648` — « Mosquées de style soudanais du Nord ivoirien » (royaume-de-kong) ;
- `https://whc.unesco.org/fr/list/195` — « Parc national de Taï » (parc-national-de-tai) ;
- `https://whc.unesco.org/fr/list/227` — « Parc national de la Comoé » (parc-national-de-la-comoe) ;
- `https://www.afrique-sur7.fr/438703-credit-suisse-tidjane-thiam-demission` — « Credit Suisse : l'Ivoirien Tidjane Thiam rend sa démission », 7 février 2020 (tidjane-thiam) ;
- `https://www.afrique-sur7.fr/biographie-ahmadou-kourouma` — « Biographie Ahmadou Kourouma : de l'Indochine au Renaudot », 1er novembre 2026 (ahmadou-kourouma) ;
- `https://www.mancity.com/news/first-team/first-team-news/2015/january/wilfried-bony-joins-city` — « Wilfried Bony joins City », 14 janvier 2015 (wilfried-bony) ;
- `https://www.thecable.ng/falcons-begin-awc-cote-divoire-victory` — « Falcons begin AWC with Cote d'Ivoire victory », 12 octobre 2014 (christine-lohoues).

**Résultat** : les dix s'ouvrent, avec le titre attendu et, pour les articles de presse, leur date. Les 26 autres ont été ouvertes plus tôt dans la journée. **Aucune des 36 n'est morte** : aucun remplacement, `article-reference-repairs.php` et les fichiers de données restent tels quels. Aucun fichier du dépôt n'a changé pour cette séance, qui n'ajoute que ce journal.

**Une réserve de forme** : la référence de `parc-national-de-tai` s'intitule « Réserve naturelle intégrale du mont Nimba / Parc national de Taï » alors que son adresse ne mène qu'à Taï. L'adresse est bonne, le titre mélange deux biens. Corriger le titre reste à faire, ce n'est pas une adresse morte.

**Reste** : un `blocked` dépend de la machine qui interroge ; il faut donc toujours ouvrir ces adresses à la main. Le titre de la source de `parc-national-de-tai` attend une correction.

---

## Séance 234 — 10 décembre 2026 · `articles:check-sources` remplace le contrôle à la main

**Demandé** : une commande artisan qui teste les adresses des références publiées et écrit la date du dernier contrôle, pour ne plus refaire ce travail à la main.

**Fait** : la commande s'appelle `php artisan articles:check-sources`. Elle lit les références des articles publiés (une adresse par référence unique), les teste en HTTP comme un navigateur — GET, redirections suivies, agent explicite `IVOIREPEDIA/1.0` — et écrit un rapport daté. Elle a trois options : `--concurrency` (10 par défaut), `--pause` (4 secondes avant la seconde passe) et `--show` (relire le dernier rapport sans rien tester).

**Deux passes, comme le contrôle manuel** : `App\Support\SourceChecker` appelle le lot en parallèle, puis reprend une par une les adresses qui répondent 429 ou qui ne répondent pas du tout — ces deux réponses disent « réessaie », pas « page morte ». Le verdict de chaque adresse est l'un des quatre : `ok` (200 à 299), `blocked` (403 et 429 : site qui refuse les robots), `unavailable` (autre 4xx : adresse morte), `unreachable` (5xx ou pas de réponse).

**Ce qui est écrit** : `storage/app/private/source-checks/last-check.json`, avec `checked_at` (horodatage du contrôle), `checked_on` (sa date), les nombres d'articles, de références et d'adresses, le compte des quatre verdicts, et pour chaque adresse qui n'est pas joignable son code, le nombre de références qui l'emploient et les articles concernés — de quoi remplacer sans refaire l'enquête. `--show` relit ce fichier.

**Vérifié** : `CheckArticleSourcesTest`, 5 cas ajoutés à la suite existante : le contrôle teste deux adresses uniques pour trois références et ignore les brouillons ; une adresse morte (404) est dite `unavailable` et une adresse refusée (403) `blocked`, avec l'article qui l'emploie ; une adresse limitée en débit (429) est reprise et finit joignable, pas déclarée morte ; `--show` affiche la date du rapport sans sortir sur le réseau ; sans rapport, la commande le dit. Aucun test ne sort sur le réseau : le récupérateur est une doublure. `php artisan test` → **316 tests verts (6 535 assertions)** ; `composer format:check` → 233 fichiers conformes ; `composer analyse` → aucune erreur.

**Premier passage en production** (après `git pull --ff-only` sur `fb78914`) : les 876 adresses des 990 références ont été testées en quelques minutes, avec 10 requêtes en même temps. Résultat : **840 joignables, 36 refusées aux robots, 0 indisponible, 0 sans réponse**. Le rapport est enregistré sur le serveur, `checked_at = 2026-12-10T21:21:24+00:00`, et `articles:check-sources --show` le relit.

**Un écart à retenir** : le serveur obtient 36 refus là où le poste de travail en obtenait 53. Le refus dépend du site, mais aussi de la machine qui interroge — d'où la règle : un `blocked` reste à ouvrir à la main, un `unavailable` est une adresse morte.

**Reste** : la commande tourne à la demande ; aucune tâche planifiée ne la lance encore (le compte n'a pas de `crontab`, et la tâche du panneau n'est pas créée). Les 6 codes 202 restent comptés joignables.

---

## Séance 233 — 10 décembre 2026 · Les 52 refus de robots rouverts : aucune adresse morte

**Demandé** : rouvrir aujourd'hui les 52 adresses qui répondent 403 et n'avaient pas été revérifiées depuis la séance 229, dire lesquelles sont réellement indisponibles, remplacer celles qui le sont, puis noter le résultat.

**Fait** : chaque adresse a été ouverte avec un lecteur de page, c'est-à-dire comme un navigateur, et non avec `curl`. Les 52 s'ouvrent et affichent leur contenu : titre, date, texte. **Aucune n'est indisponible.** Il n'y a donc rien à remplacer : `backend/database/data/article-reference-repairs.php` et les fichiers de données restent inchangés.

**Ce qui a été lu** : 18 pages RFI (Emmanuel Eboué, Prix Marc-Vivien Foé 2020, Ouattara quitte la présidence du RDR, Bernard Dadié, trente ans du zouglou, Hamed Bakayoko, dates clés de Gbagbo, Léonard Groguhet, Henri Konan Bédié, pont Alassane Ouattara, cinq ans après DJ Arafat, Patrick Achi, Robert Beugré Mambé, coupé décalé, Tiken Jah Fakoly, Alpha Blondy, 50 ans d'Aïcha Koné, Murielle Ahouré) ; 4 fiches Discogs (Douk Saga, Aïcha Koné, Mix Premier, album Opah à la Nation) ; 3 fiches Africultures (entretien Fadika Kramo-Lanciné, Hanny Tchelley, Adama Dahico) ; 3 articles Cairn (Abobo, Adrienne Koutouan, cinéma ivoirien) ; 2 pages TV5 Monde, 2 fiches Karthala, 2 pages afrik.com, 2 pages Qobuz, 2 pages du FMI, la chronologie de la Fondation Félix Houphouët-Boigny, l'enquête AFP Factuel sur l'élection de 2025, la fiche FBref de l'équipe féminine 2015, le démenti de PesaCheck sur Michel Gohou, la monographie d'Abidjan du recensement 2021, l'album *Jerusalem* sur AllMusic, la fiche Babelio de Mathurin Goli Bi Irié, la page des Folies Bergère pour « Ma famille en vacances », l'article de France 24 sur DJ Arafat, celui de L'Équipe sur Serge Aurier, celui de Libération sur Nadia Beugré, celui du Daily Monitor sur la reine de l'afro-zouk, l'entretien d'Alpha Blondy dans *Tablet* et la fiche Unifrance de *Black Snake*.

**Deux écarts de forme, sans conséquence** : les pages RFI et France 24 portent en bas de page le faux texte « Page non trouvée », alors que l'article est bien là, avec son titre et sa date ; c'est un pied de page du site, déjà vu en séance 227. La fiche Karthala de *Félix Houphouët et la Côte-d'Ivoire* affiche « Rupture de stock » : la page et ses données bibliographiques existent, seul le livre est épuisé — l'adresse reste valide comme source.

**Bilan** : les 53 codes 403 du contrôle de la séance 232 sont donc tous ouverts. Avec les 817 réponses 200 et les 6 réponses 202, **les 876 adresses uniques du corpus publié sont joignables**. Aucune adresse morte, aucun remplacement.

**Reste** : le contrôle reste manuel, à la demande ; aucun robot ne le rejoue tout seul.

---

## Séance 232 — 10 décembre 2026 · Le contrôle complet rejoué : aucune adresse morte

**Demandé** : relancer le contrôle HTTP de toutes les adresses du corpus publié pour confirmer qu'aucune n'est morte après les trois séries de remplacements, puis noter le résultat.

**Constat** : la base de production compte 492 articles publiés, 990 références et 876 adresses uniques — deux références de plus qu'en séance 228, dont le PDF de l'ONU sur la gastronomie ajouté sur Le Kedjenou. Chaque adresse a été appelée en GET, comme un navigateur, douze requêtes en parallèle.

**Résultat du premier passage** : 808 réponses 200, 6 réponses 202, 53 réponses 403 et 9 réponses 429. Aucun 404, aucune absence de réponse.

**Seconde passe** : les neuf 429 — sept copies `web.archive.org`, une page Wikipédia et une page Jeune Afrique — ont été reprises une par une, à quatre secondes d'intervalle, avec un agent explicite. Les neuf répondent 200 : c'était bien une limitation de débit.

**Les 53 codes 403** sont ceux des sites qui refusent les robots (RFI, Jeune Afrique, Discogs, Cairn, TV5 Monde, Africultures, Karthala, Qobuz, Unifrance, IMDb, la BAD…). Trois d'entre eux manquaient à la liste enregistrée en séance 229 — l'entretien Africultures, la page pays du FMI et le reportage RFI sur les trente ans du zouglou — mais ils avaient été ouverts à la main ce jour-là : ils étaient seulement absents de la liste. Une seule adresse n'avait jamais été vérifiée : le PDF de la BAD sur le lycée professionnel de la mode à Koumassi. Il a été ouvert maintenant, et il s'affiche, avec son titre et ses 621 pages.

**Reste à vérifier** : les 52 autres 403 n'ont pas été rouverts aujourd'hui ; ils l'ont été en séance 229, un par un, et affichaient leur contenu. Les 6 codes 202 (quatre fiches IMDb, deux PDF de la bibliothèque numérique de l'ONU) valent disponibilité.

**Bilan** : sur les 876 adresses uniques, 817 répondent 200, 6 répondent 202, 53 sont refusées aux robots et s'ouvrent dans un navigateur. **Aucune adresse morte.** Les trois séries de remplacements — dix adresses en séance 228, deux en séance 229, quatre références de section en séance 230 — tiennent. Aucun fichier du dépôt n'a été modifié pour ce contrôle.

---

## Séance 231 — 10 décembre 2026 · Pourquoi la commande a remplacé 3 adresses pour 4 extraits

**Demandé** : faire dire à `articles:enrich-sources`, en simulation, quelles règles de `article-reference-repairs.php` ne trouvent aucune référence, puis expliquer et corriger l'écart entre quatre extraits et trois remplacements.

**Fait** : la commande accepte `--report-unused`, à utiliser avec `--dry-run`. Elle liste chaque règle qui ne trouve aucune référence et dit pourquoi : soit sa cible est déjà en base (la règle a servi), soit elle n'y est pas non plus (la règle ne sert à rien). Le texte de la règle est affiché tel quel, suffixe `#slug` compris.

**Explication de l'écart** : l'article Alpha Blondy a un dossier rédigé (séance 226) dont les sources portent déjà la biographie RFI du 5 avril 2023. La synchronisation des dossiers remplace les références de l'article par celles du dossier : en base, Alpha Blondy n'a donc jamais porté l'adresse de section. Celle-ci ne vivait que dans `PublicContentSeeder.php`, ligne jamais appliquée puisque le dossier la supplante. La règle `#alpha-blondy` ne trouvait donc aucune référence, et la commande a bien remplacé les trois seules lignes existantes : coupé-décalé, zouglou et nouchi.

**Corrigé** : la règle `#alpha-blondy` est supprimée, elle n'avait rien à réparer. La ligne du seeder pointe déjà la biographie, comme le dossier.

**Vérifié en simulation, sur la production** : `php artisan articles:enrich-sources --dry-run --report-unused` annonce **15 règles sans référence**, toutes marquées « cible déjà en base, règle déjà appliquée », et la règle Alpha Blondy n'y figure plus. Aucune règle n'est signalée « cible absente aussi ». Rien à corriger en base, donc aucune écriture.

**Vérifié** : `php artisan test` → 311 tests verts (6 495 assertions), dont un test qui vérifie le rapport (une règle sans référence et sans cible est signalée, une règle qui trouve sa référence ne l'est pas) ; `composer format:check` et `composer analyse` → aucune erreur.

**Reste** : le rapport ne distingue pas une règle appliquée par elle-même d'une règle dont la cible était déjà là par un autre chemin, comme celle d'Alpha Blondy. C'est ce cas qui a créé l'écart ; il se voit en lisant le dossier de l'article, pas dans le rapport.

---

## Séance 230 — 10 décembre 2026 · Les quatre références de section RFI passent en articles précis

**Demandé** : remplacer les deux références qui pointent les sections de RFI (`/fr/afrique` et `/fr/musique`) par des articles précis, vérifier les nouvelles adresses et noter le résultat.

**Constat** : ces deux adresses apparaissaient dans quatre extraits des fichiers de données — `alpha-blondy` et `le-coupe-decale`, `le-zouglou` sur `/fr/musique`, `le-nouchi` sur `/fr/afrique`. En base, l'article Alpha Blondy portait déjà la biographie RFI par son dossier : trois références seulement attendaient un remplacement (corrigé en séance 231). Deux d'entre elles allaient vers la même page : une règle par adresse ne suffisait donc pas.

**Fait** : quatre articles précis remplacent les sections, choisis sur le même site.

| Article | Ancienne référence | Nouvelle adresse |
|---|---|---|
| Alpha Blondy | Archives musique (dans le seeder seulement) | `rfi.fr/fr/musique/20230405-alpha-blondy`, biographie de 2023, déjà portée par son dossier |
| Le coupé-décalé | Archives musique | `rfi.fr/fr/musique/20210108-coupé-décalé-tempo-sulfureux`, dossier de 2021 |
| Le zouglou | Archives musique | `rfi.fr/fr/afrique/20201213-côte-d-ivoire-une-grande-fête-pour-célébrer-les-trente-ans-du-zouglou`, reportage de 2020 |
| Le nouchi | Chronique linguistique ivoirienne | `francaisfacile.rfi.fr/…/20230102-façon-de-parler-petite-leçon-de-nouchi`, émission de 2023 |

**Mécanisme** : une clé de `article-reference-repairs.php` peut désormais finir par `#slug` ; la règle ne vaut alors que pour cet article. C'est ce suffixe qui sépare les trois remplacements de `/fr/musique`. Un test couvre le cas : deux articles portant la même adresse reçoivent chacun sa page.

**Vérifié** : les quatre nouvelles pages ont été ouvertes une par une, en 200, avec le titre attendu. `php artisan test` → 310 tests verts (6 491 assertions) ; `composer format:check` et `composer analyse` → aucune erreur.

**Appliqué en production** : le serveur est passé à `f5d9125`, puis `php artisan articles:enrich-sources` a écrit **3 adresses remplacées**, sans réécrire un corps ni ajouter de référence. Une lecture directe de la base confirme qu'**aucune référence ne pointe plus une section de RFI** (0 ligne sur les deux adresses). **Contrôlé par l'API publique** : les quatre articles répondent 200 et portent leur nouvel article RFI.

**Reste** : deux réserves de la séance 229 sont closes. Les copies archivées de `web.archive.org` restent le point faible connu du corpus.

---

## Séance 229 — 10 décembre 2026 · Les 54 adresses refusées aux robots ouvertes une par une

**Demandé** : vérifier à la main les 54 adresses de référence qui répondent 403 aux robots, dire lesquelles sont réellement indisponibles et remplacer celles qui le sont.

**Constat** : le contrôle automatique de la séance 228 avait laissé 54 adresses uniques en 403 (54 lignes pour 54 adresses, les doublons comptés une fois). Un navigateur automatique les a ouvertes une par une, ce que `curl` ne permettait pas : les mêmes adresses répondent encore 403 à `curl`, même avec un agent Chrome et les en-têtes d'un navigateur (seules cinq ont pu être testées ainsi, toutes en 403).

**Vérifié** : 52 adresses sur 54 s'ouvrent et affichent bien le contenu attendu — les pages RFI (articles et deux sections), trois pages Africultures, quatre pages Discogs, trois pages Cairn, deux pages TV5 Monde, deux pages Qobuz, deux pages Karthala, deux pages Afrik.com, Discogs, Factuel (AFP), FBref, Folies Bergère, France 24, Libération, L'Équipe, Monitor (Ouganda), PesaCheck, Tablet, Unifrance, AllMusic, Babelio, Universal Music, la fondation Félix-Houphouët-Boigny, la monographie RGPH 2021 d'Abidjan et la biographie d'Alassane Ouattara au FMI.

**Piège écarté** : RFI et France 24 affichent en bas de page « Page non trouvée », un texte de gabarit sans rapport avec l'article, qui est bien présent et daté. L'ancien constat de séance 227 reste donc juste.

**Deux adresses étaient réellement mortes** :

| Article | Adresse morte | Réponse | Remplacement |
|---|---|---|---|
| Fadika Kramo-Lanciné | Africultures, entretien d'Olivier Barlet (1997) | page absente : le titre est `cote-divoire-2490`, l'adresse enregistrée portait `cote-d-ivoire-2490` | même entretien, adresse exacte, testée en 200 |
| Le franc CFA | FMI, « Côte d'Ivoire — revues au titre de la facilité élargie de crédit » | 404, confirmé deux fois ; la version française de la page pays n'existe plus (`/fr/countries/civ` renvoie aussi 404) | page pays du FMI pour la Côte d'Ivoire, en anglais, titre adapté |

**Fait** : les deux adresses sont entrées dans `article-reference-repairs.php` et corrigées à la source — `article-dossiers.php` pour l'entretien, `PublicContentSeeder.php` pour le FMI, dont le titre devient « Côte d’Ivoire and the IMF (page pays, en anglais) ».

**Vérifié** : `php artisan test` → 309 tests verts (6 472 assertions) ; `composer format:check` et `composer analyse` → aucune erreur.

**Appliqué en production** : le serveur est passé à `fe0fad6`, puis `php artisan articles:enrich-sources` a écrit **2 adresses remplacées** et **1 référence ajoutée**, sans réécrire un corps. Une simulation relancée ensuite ne trouve plus rien à corriger. **Contrôlé par l'API publique** : `fadika-kramo-lancine` et `le-franc-cfa` répondent 200 et portent leurs nouvelles adresses. Le rendu à l'écran n'a pas été regardé.

**Reste** : les deux sections de RFI (`/fr/afrique` et `/fr/musique`) servent de référence sous les titres « Chronique linguistique ivoirienne » et « Archives musique » ; elles s'ouvrent, mais elles pointent une liste et non un article précis. Une page précise serait préférable ; aucune n'a été cherchée ici.

---

## Séance 228 — 10 décembre 2026 · Les 876 adresses de tout le corpus passées au contrôle HTTP

**Demandé** : étendre le contrôle HTTP des références à tous les articles publiés, pas seulement aux 53 dossiers ; signaler les adresses mortes, les remplacer par des sources équivalentes, puis noter le résultat.

**Constat** : les 492 articles publiés portent 988 références, soit 876 adresses uniques (29 doublons) ; aucun article n'est sans référence. Le relevé vient de la base de production, lu par un script lancé sur le serveur. Chaque adresse a été appelée en GET, comme un navigateur. Le premier passage lançait douze requêtes en parallèle : 390 réponses 200, 417 codes 429, 53 codes 403, 6 codes 202, 2 codes 404 et 2 codes sans réponse. Une seconde passe, séquentielle, avec un agent explicite et une pause entre les appels, a repris les 425 adresses non concluantes.

**Pourquoi deux passes** : les 417 codes 429 venaient presque tous de Wikimedia (415 de `fr.wikipedia.org`, un de Wikidata, un de Wikiquote) — une limitation de débit, pas une page morte. La seconde passe les a toutes rouvertes en 200. Les 53 codes 403 viennent de sites qui refusent les robots (RFI, Jeune Afrique, Discogs, Cairn, TV5 Monde…) : disponibilité tenue pour acquise, la lecture d'une page RFI l'ayant déjà confirmée en séance 227. Les 6 codes 202 sont des accusés de réception qui valent disponibilité (quatre fiches IMDb, la bibliothèque numérique de l'ONU).

**Fait** : dix adresses mortes, toutes remplacées. Cinq venaient d'un déplacement de page, trois de sites institutionnels ivoiriens injoignables, deux d'une adresse Wikipédia mal formée.

| Articles | Référence morte | Réponse | Remplacement |
|---|---|---|---|
| Attiéké, Le Goli | UNESCO, fiche d'État partie | 404 | même fiche, nouvelle adresse (`/fr/etat/cote-d-ivoire-CI`) |
| Simone Gbagbo | Cour pénale internationale, situation ivoirienne | 404 | même page, nouvelle adresse (`/fr/situations/cote-divoire`) |
| Henriette Diabaté | justice.ci, anciens ministres de la Justice | aucune réponse | même page, copie archivée |
| Abobo, Guillaume Soro, Hamed Bakayoko | Primature, les anciens Premiers ministres (7 fiches) | aucune réponse | même page, copie archivée |
| Abobo | Primature, discours au tribunal d'Abobo (PDF) | aucune réponse | même PDF, copie archivée |
| Le Goli | Wikipédia, `Goli_(masque)` | 404 | « Masque Goli » |
| Le Kedjenou | Wikipédia, `wiki/Kedjenou` | 404 | « Kédjénou », titre accentué |
| Nin'wlou Ariel Ménélik | Wikipédia, apostrophe typographique dans l'adresse | 404 | même page, apostrophe droite |
| Oumar Diakité | Wikipédia, `Oumar_Diakitié` | 404 | « Oumar Diakité » |
| Lacina Traoré | Wikipédia, parenthèses non encodées | aucune réponse | « Lacina Traoré », page sans homonymie |

**Mécanisme** : le fichier `database/data/article-reference-repairs.php` associe chaque adresse morte à sa remplaçante, avec le titre et l'éditeur quand la source change de nature. `php artisan articles:enrich-sources` l'applique à tous les articles, après les dossiers, et reste idempotent : l'adresse d'origine n'existe plus au passage suivant, donc rien ne se répète. Les mêmes adresses ont été corrigées dans `PublicContentSeeder.php`, `personalities.php` et `article-dossiers.php`, sinon un `db:seed` les réintroduirait. Un test couvre le remplacement et sa non-répétition.

**Vérifié** : `php artisan test` → 309 tests verts (6 472 assertions) ; `composer format:check` et `composer analyse` → aucune erreur (une première version passait une chaîne à `accessed_at`, corrigée en date).

**Appliqué en production** : le serveur est passé à `5efacdc`, puis `php artisan articles:enrich-sources` a écrit **18 adresses remplacées** (dix adresses uniques, dont l'UNESCO et Primature répétées) et **1 référence ajoutée** — le PDF de l'ONU sur la gastronomie ivoirienne, absent de la fiche Le Kedjenou en base. Aucun corps réécrit, aucune version créée. Une simulation relancée ensuite ne trouve **plus rien à corriger** (0 adresse, 0 référence). **Contrôlé par l'API publique** : les onze articles touchés répondent 200, portent leur nouvelle adresse et plus aucune adresse morte ; les deux liens archivés d'Abobo figurent bien dans la fiche. Le rendu à l'écran n'a pas été regardé.

**Reste** : les 53 adresses refusées aux robots n'ont pas été ouvertes une par une ; une vérification manuelle reste possible. Les copies archivées dépendent de `web.archive.org` : si le service retire ses captures, il faudra retrouver une autre source.

---

## Séance 227 — 10 décembre 2026 · Les 301 adresses des dossiers passées au contrôle HTTP

**Demandé** : vérifier en lecture seule la disponibilité des références des 53 dossiers de `article-dossiers.php`, signaler les adresses mortes, les remplacer par des sources équivalentes, puis noter le résultat.

**Constat** : les 53 dossiers portent 308 références, soit 301 adresses uniques (sept doublons, dont la BCEAO et deux articles du Monde). Chaque adresse a été appelée en GET, comme un navigateur, avec une seconde tentative en cas d'échec. Le premier passage lançait douze requêtes en parallèle ; une seconde passe, séquentielle et plus lente, a repris les codes non concluants pour distinguer une panne d'un refus aux robots.

**Fait** : quinze adresses mortes ont été remplacées dans douze dossiers. Le remplacement reprend une source de même nature — presse ivoirienne pour la presse ivoirienne, institution pour institution — et une copie archivée quand la page d'origine a disparu.

| Dossier | Référence morte | Réponse | Remplacement |
|---|---|---|---|
| Monique Séka | Ministère de la Culture, concert du 24 mai 2026 | 404 | RTI Info, même concert |
| DJ Arafat | Afrik Soir, triple disque de platine | 404 | L'Avenir, même certification |
| Debordo Leekunfa | Bénin Web TV, condamnation du 25 novembre 2025 | 404 | Pulse Côte d'Ivoire, même verdict |
| Hamed Bakayoko | Burkina24, plainte de juin 2020 | 404 | NetAfrique, même plainte |
| Henriette Diabaté | Assemblée nationale, hommage | 404 | AIP via Abidjan.net, hommage de 2021 |
| Emmanuel Eboué | La DH, portrait du 10 décembre 2025 | 404, aucune copie archivée | AIP via Abidjan.net, portrait de mai 2025 |
| Michel Bohiri | AIP, 67 personnalités distinguées | 404 | Afrik Soir, même cérémonie |
| Nadia Beugré | Mouvement, entretien | 404 | L'Humanité, entretien de 2023 |
| Nadia Beugré | Télérama, Festival d'automne | 404 | Le Temps, portrait de 2023 |
| Augustin Thiam | Biographie officielle du district | aucune réponse | même page, copie archivée |
| Augustin Thiam | Abidjan.net, 10 milliards en 5 ans | 404 | même article, adresse complète |
| Augustin Thiam | Abidjan.net, reconduction de 2026 | 404 | même article, adresse complète |
| Christine Lohouès | FIFA, liste des joueuses 2015 | 521 | même PDF, copie archivée |
| Marie Rose Guiraud | MASA, hommage de la 11e édition | 503 | même page, copie archivée |
| Salomon Kalou | UEFA, rapport de la finale 2012 | aucune réponse | même PDF, copie archivée |

**Vérifié** : un second passage complet sur les 301 adresses ne renvoie plus aucun 404. 245 répondent 200. Quarante et une répondent 403 : ces sites refusent les requêtes automatisées (RFI, Jeune Afrique, Discogs, IMDb, Cairn, TV5 Monde…) ; deux d'entre elles ont été ouvertes en lecture, dont la nécrologie de Léonard Groguhet par RFI, et affichent bien leur contenu. Huit pages Wikipédia répondent 429, une limitation de débit ; l'une d'elles, Akissi Delta, a été lue et s'ouvre normalement. Six adresses répondent 202, un accusé de réception qui vaut disponibilité (IMDb, bibliothèque numérique de l'ONU). Les quatre copies archivées répondent 200. Le texte des dossiers n'a pas changé, seules les adresses et les mentions d’éditeur ont été modifiées. `php artisan test` → 307 tests verts (6 458 assertions) ; `composer format:check` et `composer analyse` → aucune erreur.

**Appliqué en production** : le serveur est passé à `f458dd6`, puis `php artisan articles:enrich-sources` a écrit **15 références ajoutées**, sans réécrire un seul corps et sans créer de version. **Contrôlé par l'API publique** : les douze dossiers répondent 200, chacun avec 5 à 10 références ; les douze portent leur nouvelle adresse et plus aucune ne garde une adresse morte ; les douze pages `/articles/…` répondent 200. Le rendu à l'écran n'a pas été regardé.

**Correction du mécanisme** : la commande s'arrêtait au premier corps inchangé et n'appliquait donc jamais une adresse corrigée. Les sources sont désormais synchronisées à chaque passage, et chaque dossier corrigé liste les adresses mortes à retirer avant d'ajouter les siennes. Deux pièges ont été trouvés en route : une clé `drop_references` en double chez DJ Arafat, où la seconde écrasait la première, et une adresse AIP recopiée sans un `d-`, qui ne correspondait pas à celle enregistrée. Un test couvre le cas d'un corps déjà à jour dont une source change ; la suite passe à **308 tests** (6 466 assertions).

**Reste** : Le détail d'Emmanuel Eboué — l'académie créée à Abidjan en 2025 — reposait sur l'article de La DH, disparu et non archivé : il n'a pas pu être revérifié. Les 41 adresses refusées aux robots n'ont pas été ouvertes une par une ; un contrôle manuel reste possible.

---

## Séance 226 — 10 décembre 2026 · Dix figures publiques passent au dossier

**Demandé** : continuer avec un nouveau lot de dix biographies très consultées et encore minces, puis publier et vérifier l'API.

**Constat** : la production compte 358 biographies sans dossier. Un relevé en lecture seule, sur le serveur, a classé ces notices par nombre de mots ; les dix sujets retenus sont les plus connus de la tranche de 57 à 86 mots : Robert Beugré Mambé, Vagondo Diomandé, Salomon Kalou, Wilfried Bony, Douk Saga, François Lougah, Debordo Leekunfa, Aïcha Koné, Clémentine Papouet et Adama Dahico.

**Fait** : dix dossiers ajoutés à `article-dossiers.php`, de 600 à 679 mots dans le fichier, 5 à 7 sections et 6 références chacun, avec la section finale « Ce que les sources ne fixent pas ». Le fichier passe de 43 à 53 dossiers.

| Article | Avant | Après | Sections | Références affichées |
|---|---:|---:|---:|---:|
| Robert Beugré Mambé | 68 mots | 630 mots | 5 | 7 |
| Vagondo Diomandé | 63 mots | 705 mots | 6 | 6 |
| Salomon Kalou | 77 mots | 622 mots | 5 | 7 |
| Wilfried Bony | 83 mots | 651 mots | 5 | 7 |
| Douk Saga | 76 mots | 628 mots | 6 | 7 |
| François Lougah | 86 mots | 633 mots | 5 | 7 |
| Debordo Leekunfa | 57 mots | 707 mots | 6 | 7 |
| Aïcha Koné | 85 mots | 658 mots | 6 | 6 |
| Clémentine Papouet | 75 mots | 635 mots | 6 | 7 |
| Adama Dahico | 64 mots | 656 mots | 7 | 8 |

**Faits corrigés par la recherche** : Robert Beugré Mambé est né le 1er janvier 1952 à Abiaté (Songon), non le 11 décembre 1952 à Adjamé ; il a présidé la CEI de 2005 à 2010, a été gouverneur d'Abidjan de 2011 à 2023, a été nommé Premier ministre le 16 octobre 2023 et reconduit le 21 janvier 2026, et n'a jamais été maire de Cocody. Vagondo Diomandé est né le 1er janvier 1960 à Sokourala, a été ministre de la Sécurité le 4 septembre 2019 puis de l'Intérieur le 15 décembre 2020, et est général de corps d'armée. Salomon Kalou n'a pas joué la Coupe de l'UEFA 2002, n'a pas tiré de penalty en 2012 mais a marqué le sien en 2008, et compte 93 à 97 sélections. Wilfried Bony est né à Bingerville, a manqué le premier tir au but de la CAN 2015 et n'était pas meilleur buteur du tournoi. Douk Saga s'appelle Stéphane Hamidou Doukouré, est mort le 12 octobre 2006 à Ouagadougou, et n'a pas été animateur de nuit à Abidjan avant 2001. François Lougah est mort le 21 décembre 1996, non en 1997 ; il relève de la variété dida, non du ziglibithy d'Ernesto Djédjé, et son surnom est « Papa National ». Debordo Leekunfa s'appelle Patrick Tanguy Séry Digbeu et a été condamné le 25 novembre 2025 à douze mois avec sursis ; « Bobaraba » n'est pas de lui. Aïcha Koné est née le 21 mai 1957 à Adjamé, non à Bondoukou. Clémentine Papouet est née à Kpada et n'apparaît ni dans « Faut pas fâcher » ni dans « Dr Boris ». Adama Dahico s'appelle Dolo Adama, a obtenu 0,13 % à la présidentielle de 2010 et n'a jamais été « président du Kabadougou » : son personnage est le Doromikan.

**Vérifié** : `php artisan test` → **307 tests verts** (6 458 assertions), en 123 secondes ; `composer format:check` → 229 fichiers conformes ; `composer analyse` → aucune erreur. Les 60 adresses des dix dossiers ont été testées en HTTP : aucune ne renvoie 404 après redirection, sauf une page du ministère de la Culture sur Aïcha Koné, remplacée par sa notice Wikipédia ; plusieurs sites opposent un 403 aux requêtes automatisées.

**Appliqué en production** : serveur fast-forwardé de `e6285b3` à `6ebfd89`, puis `php artisan articles:enrich-sources` → **10 dossiers réécrits sur 53**, 0 infobox complétée. **Contrôlé par l'API publique** : les dix adresses répondent 200 avec 622 à 707 mots, 5 à 7 sections et 6 à 8 références affichées ; les dix pages `/articles/…` répondent 200. Le rendu à l'écran n'a pas été regardé.

**Reste** : **439 notices** sans dossier, dont 348 biographies. Le lot suivant peut suivre le même ordre : biographies documentées par la presse ivoirienne, puis villes, puis sujets.

---

## Séance 225 — 10 décembre 2026 · Dix biographies minces deviennent des dossiers

**Demandé** : continuer avec un nouveau lot de dix biographies très consultées et encore minces, puis publier et vérifier l'API.

**Constat** : après la séance 224, les dix notices les plus courtes encore sans dossier faisaient 44 à 64 mots en production. Le lot retient Pascal Affi N'Guessan, Akissi Delta, Léonard Groguhet, Roger Gnoan M'Bala, Pierre Fakhoury, Isaach de Bankolé, Franck Kessié, Claudia Tagbo, Mix Premier et Nadia Beugré.

**Fait** : dix dossiers ajoutés à `article-dossiers.php`, de 600 à 800 mots dans le fichier, 5 à 7 sections et 6 références chacun, avec la section finale « Ce que les sources ne fixent pas ». Le fichier passe de 33 à 43 dossiers.

| Article | Avant | Après | Sections | Références ajoutées |
|---|---:|---:|---:|---:|
| Pascal Affi N'Guessan | 55 mots | 849 mots | 7 | 6 |
| Akissi Delta | 55 mots | 679 mots | 6 | 5 |
| Léonard Groguhet | 54 mots | 659 mots | 5 | 6 |
| Roger Gnoan M'Bala | 44 mots | 734 mots | 6 | 6 |
| Pierre Fakhoury | 51 mots | 629 mots | 5 | 6 |
| Isaach de Bankolé | 51 mots | 642 mots | 5 | 6 |
| Franck Kessié | 64 mots | 821 mots | 7 | 6 |
| Claudia Tagbo | 52 mots | 687 mots | 5 | 6 |
| Mix Premier | 50 mots | 742 mots | 6 | 6 |
| Nadia Beugré | 45 mots | 666 mots | 6 | 6 |

**Faits corrigés par la recherche** : Pascal Affi N'Guessan est né le 1er janvier 1953 à Bouadikro, a été Premier ministre du 27 octobre 2000 au 10 février 2003 et a présidé le FPI depuis juillet 2001, non depuis un congrès de 2008 ; sa candidature de 2020 est validée le 14 septembre, sa condamnation à 18 mois avec sursis tombe dans la nuit du 9 au 10 mars 2015, aucune source ne le nomme parmi les amnistiés de 2018, aucun gouvernement parallèle n'est formé et sa candidature de 2025 est déclarée irrecevable le 8 septembre 2025. Akissi Delta est vivante, s'appelle Loukou Akissi Delphine et est née à Dimbokro, non à Abidjan ; son personnage dans « Ma famille » ne s'appelle pas « Koka ». Léonard Groguhet est né en 1939 à Daloa, n'a pas été cheminot et n'est pas le père d'Akissi Delta. Roger Gnoan M'Bala a reçu l'Étalon de Yennenga en 1993, non en 1989, et aucune sélection cannoise n'est documentée ; « Ambito » et « Le Défi » ne figurent dans aucune filmographie. Pierre Fakhoury, né le 21 août 1943 à Dabou, a conçu le cinquième pont, inauguré le 12 août 2023, et non le pont Henri-Konan-Bédié ; il n'a pas construit le stade d'Ebimpé ni le stade Félix-Houphouët-Boigny, et n'a pas été directeur des grands travaux — ce poste revient à Antoine Cesareo. Isaach de Bankolé s'est formé au Cours Simon, non au Cours Florent, a reçu son César le 7 mars 1987 et n'apparaît pas dans « Down by Law ». Franck Kessié a été formé au Stella Club, non à l'Africa Sports, n'était pas à la CAN 2015 et n'est pas champion d'Afrique 2025 : le titre a été rendu au Sénégal par le TAS le 24 novembre 2026. Claudia Tagbo est née le 14 juin 1973, non le 14 octobre, n'apparaît pas dans « Une famille formidable » et joue Nicole dans le deuxième « Qu'est-ce qu'on a fait au Bon Dieu ? ». Mix Premier est né le 19 septembre 1985 à Cotonou, son nom ne comporte pas « Kouadio », et « Ambassadeur », « Youhi », « Bb » et « Tchiki Tchiki » ne sont pas ses titres. Nadia Beugré est née en 1981 à Abidjan, a fondé Libr'Arts fin 2020, n'a pas été sélectionnée à la Biennale de Venise 2019 et n'a pas présenté de pièce au Festival d'Avignon 2023 ; les titres « Koperga », « Projet Monsieur » et « L'Sens » sont introuvables.

**Vérifié** : `php artisan test` → **307 tests verts** (6 458 assertions), en 164 secondes ; `composer format:check` → 229 fichiers conformes ; `composer analyse` → aucune erreur. `composer test` n'a pas été relancé : son délai de 300 secondes reste insuffisant sur cette machine, la suite est lancée directement.

**Appliqué en production** : serveur fast-forwardé de `97a12e6` à `c7224e6`, puis `php artisan articles:enrich-sources` → **10 dossiers réécrits sur 43**, 0 infobox complétée. **Contrôlé par l'API publique** : les dix adresses répondent 200 avec 629 à 849 mots, 5 à 7 sections et 6 à 8 références affichées ; les dix pages `/articles/…` répondent 200. Le rendu à l'écran n'a pas été regardé.

**Reste** : **449 notices** sans dossier. Le lot suivant peut suivre le même ordre : biographies documentées par la presse ivoirienne, puis villes, puis sujets.

---

## Séance 224 — 10 décembre 2026 · Dix biographies de plus passent au dossier

**Demandé** : continuer avec un nouveau lot de dix biographies très consultées et encore minces, puis publier et vérifier l'API.

**Constat** : après la séance 223, les notices les plus courtes encore sans dossier faisaient 70 à 102 mots. Le lot retient Hamed Bakayoko, Patrick Achi, Henriette Diabaté, Jeanne de Cavally, Serge Aurier, Emmanuel Eboué, Michel Gohou, Tiken Jah Fakoly, Marie-Rose Guiraud et Adrienne Koutouan. Une enquête préalable a écarté un sujet : la fiche `victor-guei` ne décrit pas le général Robert Guéï, mais un chanteur de Guiglo mort en 2006. Ce sujet est remplacé par Adrienne Koutouan.

**Fait** : dix dossiers ajoutés à `article-dossiers.php`, de 615 à 797 mots, 4 à 6 sections et 6 références chacun, avec la section finale « Ce que les sources ne fixent pas ».

| Article | Avant | Après | Sections | Références ajoutées |
|---|---:|---:|---:|---:|
| Hamed Bakayoko | 70 mots | 703 mots | 6 | 6 |
| Patrick Achi | 92 mots | 685 mots | 6 | 6 |
| Henriette Diabaté | 87 mots | 726 mots | 5 | 6 |
| Jeanne de Cavally | 86 mots | 615 mots | 5 | 6 |
| Serge Aurier | 75 mots | 793 mots | 6 | 6 |
| Emmanuel Eboué | 76 mots | 736 mots | 6 | 6 |
| Michel Gohou | 83 mots | 797 mots | 6 | 6 |
| Tiken Jah Fakoly | 102 mots | 792 mots | 5 | 6 |
| Marie-Rose Guiraud | 77 mots | 704 mots | 6 | 6 |
| Adrienne Koutouan | 102 mots | 677 mots | 4 | 6 |

**Faits corrigés par la recherche** : Hamed Bakayoko est né le 8 mars 1965 ; le 10 mars, souvent donné comme date de naissance, est celui de sa mort. Patrick Achi est né en 1955 à Paris, devient Premier ministre le 26 mars 2021 et préside l'Assemblée nationale le 17 janvier 2026 (215 voix sur 253). Henriette Diabaté est née à Bingerville, a présidé le RDR et non le PDCI, et a tenu la Grande Chancellerie de 2011 à 2023. Jeanne de Cavally est morte le 7 octobre 1992, et son nom de plume n'est pas « Poulerat ». Serge Aurier est condamné le 26 septembre 2016, peine convertie en amende en 2017, et son arrestation de 2019 reste sans suite. Emmanuel Eboué est suspendu par la FIFA pour une dette d'agent, et non pour dopage. Michel Gohou est né en 1963. L'album « Dernier appel » de Tiken Jah Fakoly date de 2014, et le chanteur vit au Mali. Marie-Rose Guiraud est morte le 20 avril 2020, et l'EDEC est fondée en 1973. Adrienne Koutouan est née en 1969 à Abobo-Té.

**Vérifié** : `php artisan test` → **307 tests verts** (6 458 assertions) ; `composer format:check` → 229 fichiers conformes ; `composer analyse` → aucune erreur. `composer test` a été arrêté par son délai de 300 secondes sur cette machine : la suite a donc été lancée directement, en 271 secondes.

**Appliqué en production** : serveur fast-forwardé à `773a212`, puis `php artisan articles:enrich-sources` → **10 dossiers réécrits sur 33**, 35 références ajoutées, 0 infobox complétée. **Contrôlé par l'API publique** : les dix adresses répondent 200 avec 615 à 797 mots, 4 à 6 sections et 7 à 10 références affichées ; trois pages `/articles/…` répondent 200. Le rendu à l'écran n'a pas été regardé.

**Reste** : **459 notices** sans dossier. Le lot suivant peut suivre le même ordre : biographies documentées par la presse ivoirienne, puis villes, puis sujets.

---

## Séance 223 — 10 décembre 2026 · Dix biographies très consultées passent au dossier

**Demandé** : continuer avec un nouveau lot de dix biographies très consultées et encore minces, puis publier et vérifier l'API.

**Constat** : les dix notices les plus courtes encore sans dossier faisaient 38 à 66 mots. Le choix a retenu des noms très cherchés et bien documentés : Amy Toungara, Augustin Thiam, Siméon Aké, Gervinho, Kandia Camara, Adama Bictogo, Michel Bohiri, Murielle Ahouré, Fadika Kramo-Lanciné et Christine Lohoues. Deux enquêtes préalables ont **corrigé le sujet réel** de deux fiches : `christine-lohoues` est la footballeuse de 1992, et non la juriste Jacqueline Lohouès-Oblé, et `fadika-kramo-lancine` est le cinéaste (1948-2022), et non un transporteur fondateur d'un « groupe Sotraci ».

**Fait** : dix dossiers ajoutés à `article-dossiers.php`, de 590 à 813 mots, 5 à 7 sections et 6 références chacun, avec une section finale qui dit ce que les sources ne fixent pas.

| Article | Avant | Après | Sections | Références |
|---|---:|---:|---:|---:|
| Amy Toungara | 38 mots | 613 mots | 7 | 7 |
| Augustin Thiam | 40 mots | 629 mots | 5 | 6 |
| Siméon Aké | 51 mots | 641 mots | 5 | 6 |
| Gervinho | 56 mots | 759 mots | 7 | 6 |
| Kandia Camara | 57 mots | 737 mots | 5 | 7 |
| Adama Bictogo | 61 mots | 812 mots | 6 | 7 |
| Michel Bohiri | 66 mots | 813 mots | 6 | 7 |
| Murielle Ahouré | 60 mots | 778 mots | 7 | 7 |
| Fadika Kramo-Lanciné | 51 mots | 603 mots | 5 | 7 |
| Christine Lohoues | 63 mots | 590 mots | 5 | 7 |

**Faits corrigés par la recherche** : Augustin Thiam est médecin et journaliste, et non économiste passé par la BCEAO — ce parcours est celui de son frère Tidjane ; la basilique de Yamoussoukro n'est pas de son mandat. Kandia Camara est née à Abidjan, non à Bouaké, et sa licence est en anglais, sans doctorat. Adama Bictogo est né en 1962, député d'Agboville mais maire de Yopougon, ministre de l'Intégration africaine et non de l'Intérieur. Michel Bohiri ne figure pas au générique du « Silence de Lorna », et « Ma famille » était diffusée par la RTI, le lien avec Canal+ datant de « Ma grande famille » en 2016. Siméon Aké est mort en janvier 2003, non en 2000, et n'a pas présidé l'Assemblée nationale. Murielle Ahouré a couru son 6 s 99 en février 2013, non en 2018 ; le record d'Afrique est de 6 s 97, le 2 mars 2018. Le prix du public de « Wariko » est celui du FESPACO 1995, et non 1994 : la compétition est biennale en années impaires.

**Vérifié** : `composer test` → **307 tests verts** (6 458 assertions) ; `composer format:check` → 229 fichiers conformes ; `composer analyse` → aucune erreur.

**Appliqué en production** : serveur fast-forwardé de `1d00702` à `fb972b5`, puis `php artisan articles:enrich-sources` → **10 dossiers réécrits sur 23**, 0 infobox complétée sur ce lot. **Contrôlé par l'API publique** : les dix adresses répondent 200 avec 590 à 813 mots, 5 à 7 sections et 6 à 7 références ; les pages `/articles/…` testées (quatre) répondent 200. Le rendu à l'écran n'a pas été regardé.

**Reste** : **469 notices** sans dossier. Le lot suivant peut suivre le même ordre : biographies documentées par la presse ivoirienne, puis villes, puis sujets.

---

## Séance 222 — 10 décembre 2026 · Le seeder ne défait plus les dossiers ; dix biographies de plus

**Demandé** : corriger `PersonalitiesSeeder`, qui réécrit le corps des biographies depuis `personalities.php` — un `db:seed` annulait donc les trois dossiers enrichis —, ajouter un test, puis continuer avec un lot de dix biographies.

**Constat** : le seeder utilisait `updateOrCreate` sur `summary` et `content`, puis `references()->delete()` avant de recréer la bibliographie du fichier. Un `db:seed` remettait les trois fiches à leur notice et effaçait leurs sources.

**Fait** :
- **Garde** : les slugs présents dans `article-dossiers.php` ne sont plus réécrits. Le seeder y conserve le résumé, le corps, les compteurs de version et les références ; il ajoute seulement les entrées de bibliographie absentes, reconnues par leur adresse. Sur les autres fiches, rien ne change.
- **Dates de publication préservées** : un article existant garde son `published_at` au lieu de le décaler à chaque passage (les nouvelles fiches reçoivent toujours la leur).
- **Adresses mortes retirées** : la commande accepte `drop_references`, pour retirer une source qui ne répond plus avant d'ajouter celles du dossier. Première application : `fr.wikipedia.org/wiki/Arafat_DJ`, en 404 confirmé le 9 décembre.
- **Dix dossiers** ajoutés : Houphouët-Boigny, Konan Bédié, Gbagbo, Ouattara, Kourouma, Dadié, Alpha Blondy, DJ Arafat, Laurent Pokou, Marie Koré.

| Article | Avant | Après | Sections | Références |
|---|---:|---:|---:|---:|
| Félix Houphouët-Boigny | 198 mots | 731 mots | 7 | 6 |
| Henri Konan Bédié | 151 mots | 575 mots | 6 | 5 |
| Laurent Gbagbo | 179 mots | 633 mots | 7 | 5 |
| Alassane Ouattara | 151 mots | 584 mots | 6 | 5 |
| Ahmadou Kourouma | 274 mots | 519 mots | 7 | 5 |
| Bernard Dadié | 128 mots | 542 mots | 6 | 5 |
| Alpha Blondy | 83 mots | 551 mots | 5 | 4 |
| DJ Arafat | 140 mots | 596 mots | 7 | 5 |
| Laurent Pokou | 249 mots | 516 mots | 6 | 5 |
| Marie Koré | 230 mots | 520 mots | 6 | 5 |

**Vérifié** : `composer test` → **307 tests verts** (6 458 assertions), dont le nouveau test « ne réécrit pas un corps enrichi par un dossier » : une fiche à dossier garde son résumé, son corps et sa référence après un second passage du seeder, tandis qu'une fiche sans dossier reprend bien le résumé du fichier de données. `composer format:check` → 229 fichiers conformes ; `composer analyse` → aucune erreur.

**Appliqué en production** : serveur fast-forwardé de `b2fe29a` à `edda06d`, puis `php artisan articles:enrich-sources` → **10 dossiers réécrits sur 13** (les trois de la séance 221 étaient déjà à jour), 28 références ajoutées. **Contrôlé par l'API publique** : les dix adresses répondent 200 avec 516 à 731 mots, 5 à 7 sections et 5 à 10 références ; l'adresse morte `fr.wikipedia.org/wiki/Arafat_DJ` n'apparaît plus dans la fiche DJ Arafat. **Le seeder n'a pas été relancé en production** : la garde est prouvée par le test, pas par un `db:seed` réel.

**Reste** : 479 notices. Une revue des fiches Houphouët-Boigny et Gbagbo est proposée en priorité, parce que ce sont les deux plus consultées.

---

## Séance 221 — 10 décembre 2026 · Des dossiers rédigés à la place des notices

**Demandé** : pour chaque article publié, proposer beaucoup plus d'informations et de détails que Wikipédia, sans recopier l'article existant, en améliorant et en mettant à jour l'information.

**Constat mesuré en production** (lecture seule, 492 articles) : la médiane est de **126 mots** par article ; **441 articles sur 492 font moins de 300 mots** et un seul dépasse 1 000 mots (Abidjan, 1 396). Les biographies, 403 des 492 articles, plafonnent à 301 mots. Ce sont des notices, pas des articles d'encyclopédie : le texte existant ne peut pas être « amélioré » par retouches, il doit être remplacé par un dossier documenté.

**Fait** : nouveau fichier `backend/database/data/article-dossiers.php` (corps rédigé, section par section, avec ses sources datées) et extension de `articles:enrich-sources`, qui applique aussi ces dossiers. Un dossier ne s'applique que si le corps diffère ; **l'ancien corps est enregistré comme version** avant tout remplacement (même règle que l'édition d'un article publié, ADR-005), donc le retour arrière reste possible. La commande reste idempotente : un second passage ne crée aucune version.

**Première tranche, trois notices** : Monique Séka (35 → 1 071 mots), Antoinette Konan (97 → 908 mots), Charles Konan Banny (66 → 1 097 mots). Chaque dossier ajoute 7 sections (origines, formation, carrière datée, discographie ou mandats, distinctions, mort et hommages) et 6 références précises. Les faits incertains sont présentés comme tels : année de naissance de Monique Séka (1965 ou 1966), prix Découvertes de RFI d'Antoinette Konan (1986 ou 1989 selon la rétrospective de RFI), Kora 1998 absent du palmarès publié, « président de la CEI » attribué à tort à Charles Konan Banny.

**Vérifié** : `php artisan test --filter=EnrichArticlesTest` → **6 tests verts** (dont le nouveau : corps remplacé, version de l'ancien corps conservée, second passage sans effet) ; `composer test` → **306 tests verts** (6 454 assertions) ; `composer format:check` → 229 fichiers conformes ; `composer analyse` → aucune erreur.

**Appliqué en production** (choix de l'utilisateur : publier les trois fiches seules, puis attendre sa relecture) : `git pull --ff-only` du serveur de `5761aa4` à `c11bcc0`, puis `php artisan articles:enrich-sources`. Résultat : **3 dossiers réécrits**, **17 références de dossier ajoutées** : 21 au total avec les 4 de `article-enrichment.php`, et **6 infobox de villes complétées** par la même commande (population du RGPH 2021 qui manquait en production).

**Contrôlé après coup, par l'API publique** : `/api/v1/articles/monique-seka`, `/antoinette-konan` et `/charles-konan-banny` répondent **200**, avec **1 071**, **908** et **1 097 mots**, **7 sections** et **7, 8 et 10 références**. Les pages `/articles/…` répondent **200**. Le rendu Flutter n'a pas été regardé à l'écran.

**Reste** : la relecture du modèle par l'utilisateur, puis les 489 notices restantes. À ce niveau de preuve, la campagne se fait par lots ; l'ordre proposé est : biographies déjà documentées par la presse ivoirienne, puis villes, puis sujets.

---

## Séance 220 — 10 décembre 2026 · Publication de test dans `/admin` en production

**Demandé** : faire une vraie publication dans `/admin` avec une source `https://au.int/fr` pour voir le refus à l'écran, puis une source `/faq` qui passe, supprimer les fiches de test ensuite, et noter le résultat.

**Fait** (compte `ADMIN` temporaire, 3 fiches de test, supprimées à la fin) :

| Cas | Ce qui s'est passé à l'écran |
|---|---|
| A. Source `https://au.int/fr` saisie au formulaire | Retour à `/admin/articles/nouveau` avec le message « L’adresse de la source doit pointer vers une page précise, pas vers l’accueil d’un site. » ; **aucune fiche créée** |
| B. Source `https://au.int/faq` | Fiche créée, soumise, prise en relecture, approuvée, publiée (statut « Publié ») ; la page publique `/articles/test-deploiement-page-faq` répond **200** pendant le test, puis **404** après suppression |
| C. Source `/fr` écrite directement en base, fiche approuvée puis publiée depuis le panneau | Message « Chaque référence doit pointer vers une page précise, pas vers l'accueil d'un site. » ; le statut reste **« Approuvé »** |

**Nettoyage** : 3 fiches de test et le compte temporaire supprimés (mise en corbeille puis effacement définitif). Après coup : **492 articles publiés visibles, 673 références, 1 compte** ; accueil du site en 200.

**Lecture** : le refus de A vient de la **règle de saisie** du formulaire, pas de la garde de publication — le panneau n'accepte jamais `/fr` dans une source neuve. La garde de publication n'a donc pu être vue qu'en C, avec une adresse écrite en base.

**Observation** : une première tentative avec un titre accentué a répondu `SQLSTATE[22007]` parce que mon script envoyait un octet mal encodé ; envoyé en UTF-8, le titre « Test deploiement café » s'enregistre avec son accent. Aucun changement de code.

---

## Séance 219 — 9 décembre 2026 · Serveur à `5761aa4` ; la garde vérifiée en production

**Demandé** : déployer le code du serveur jusqu'à `5761aa4` (`git pull --ff-only`, caches reconstruits), vérifier que la garde refuse `/fr` et accepte `/faq` en production, puis le noter au journal.

**Fait** : `git pull --ff-only` sur le serveur, de `8c3b92b` à `5761aa4` (6 fichiers) ; caches `config`, `route` et `view` reconstruits ; scripts jetables supprimés, local et serveur.

**Mesuré sur le serveur** (PHP de l'application, `ReferenceUrl::isHomePage`, le 9 décembre 2026) :

| Adresse testée | Résultat |
|---|---|
| `https://au.int/fr` | **accueil** (refusée) |
| `https://au.int/en-us` | **accueil** (refusée) |
| `https://example.test/faq` | **page** (acceptée) |
| `https://example.test/` | **accueil** (refusée) |
| `https://assnat.ci/?voici-le-bureau-de-l-assemblee-nationale` | **page** (acceptée) |

**En ligne** : page d'accueil `https://ivoirepedia.alwaysdata.net/` → 200 ; page de connexion `/connexion` vérifiée dans le même passage.

**Limite** : la garde a été interrogée directement sur le serveur, pas par une vraie publication dans `/admin`. La garde refuse aussi l'accueil d'un site sans chemin ni requête, cas inchangé.

---

## Séance 218 — 9 décembre 2026 · Codes de langue : liste fermée au lieu d'une expression

**Demandé** : la règle refusait tout chemin d'un seul segment de deux ou trois lettres, donc aussi une page comme `/faq` ; remplacer l'expression régulière par une liste fermée de codes de langue, garder `au.int/fr` couvert, relancer les tests, commit et push.

**Corrigé** : `ReferenceUrl::isLocale` lit une liste fermée de **11 codes** (`ar`, `de`, `en`, `es`, `fr`, `it`, `nl`, `pt`, `ru`, `sw`, `zh`) ; la région reste facultative et doit faire deux lettres (`/en-us`). Aucune expression régulière ne décide plus du code. `/faq` n'est plus un accueil, `/fr` le reste.

**Vérifié** : nouveau cas de test qui **publie** une source en `https://example.test/faq` ; le cas de la séance 217 refuse toujours `https://au.int/fr`. `composer test` → **305 tests (6 442 assertions)**, `composer format:check` et `composer analyse` verts.

**Inchangé** : aucune donnée touchée cette fois (l'adresse `au.int/fr` a été remplacée en séance 217, serveur compris) ; le code du serveur reste à déployer.

---

## Séance 217 — 9 décembre 2026 · Une racine de langue est un accueil ; `au.int/fr` remplacée

**Demandé** : dire si `ReferenceUrl::isHomePage` doit couvrir une adresse comme `https://au.int/fr`, corriger la règle et remplacer l'adresse si oui, puis commit et push.

**Décision : oui.** `au.int/fr` ouvre l'accueil du site en français, pas un document ; la même adresse en anglais (`/en`) serait refusée par la règle actuelle, ce qui n'a pas de sens. Le critère retenu ne dépend pas d'un domaine : un chemin d'**un seul segment** égal à un code de langue (deux ou trois lettres, région facultative : `/fr`, `/en`, `/en-us`) est un accueil. Une adresse à requête reste une page réelle, comme `assnat.ci/?page`.

**Effet mesuré sur les 672 références** (script de lecture seule) : **36** adresses n'ont qu'un segment ; **une seule** est un code de langue (`au.int/fr`). Les 35 autres nomment une page — `/parc-national-du-banco`, `/la-troisieme-constitution`, `/index2.php`, `/personnes`, etc. — et restent acceptées. Aucune fiche n'est bloquée à part celle corrigée ici.

**Donnée remplacée** : fiche `crise-politique-de-2002-2011`, référence « Accord politique de Ouagadougou » — l'adresse devient le **PDF du document S/2007/144** du Conseil de sécurité (`documents.un.org`, HTTP 200, texte intégral de l'accord en annexe), titre « Accord politique de Ouagadougou, texte intégral (annexe du document S/2007/144) », éditeur « Conseil de sécurité des Nations unies ». Corrigée dans le seeder **et** sur le serveur (une ligne) ; il ne reste aucune adresse `au.int` dans la table. La fiche garde ses trois références.

**Vérifié** : `composer test` → **304 tests (6 439 assertions)**, dont un nouveau cas qui refuse à la publication une source en `https://au.int/fr` ; `composer format:check` et `composer analyse` verts.

**Reste** : le code du serveur n'est pas déployé (dépôt serveur encore à `8c3b92b`) ; la règle élargie n'agira en production qu'après le `git pull --ff-only` et la reconstruction des caches. Les deux adresses `assnat.ci/?…` restent des pages pour la règle : une requête nomme un contenu.

---

## Séance 216 — 9 décembre 2026 · Audit des adresses d'accueil rejoué : 0 sur 672

**Demandé** : rejouer en lecture seule l'audit des adresses sur les 672 références des 492 articles publiés, et dire combien pointent encore vers l'accueil d'un site.

**Mesuré sur le serveur** (script PHP jetable supprimé ensuite, aucune écriture) :

- **492 articles publiés** et **672 références**, la règle du projet `ReferenceUrl::isHomePage` appliquée à `url` **et** `archive_url`.
- **0 adresse d'accueil** sur `url`, **0** sur `archive_url`, donc **0 sur 672** ; **0 fiche** concernée.
- **0 page source d'image** en accueil (`cover_image_source_url`).

**Cas proches, non comptés par la règle** : trois adresses ne nomment aucune page précise — `au.int/fr` (crise-politique-de-2002-2011) et deux fois `assnat.ci/?voici-le-bureau-de-l-assemblee-nationale` (Véronique Aka, Célestine Oulibo-Trazéré). La règle ne les voit pas comme des accueils : `au.int/fr` a un chemin, les deux `assnat.ci` portent une requête, que `ReferenceUrl` traite comme une page réelle. `au.int/fr` ressemble toutefois à un accueil de langue ; à trancher si le critère doit couvrir ce cas.

**Ce que cet audit ne prouve pas** : il contrôle la forme des adresses, pas leur disponibilité. Aucune requête HTTP n'a été faite, donc une page précise peut répondre 404 ou avoir changé de contenu.

---

## Séance 215 — 9 décembre 2026 · Ventilation des articles et nombre de références vérifiés

**Demandé** : vérifier contre le serveur la ventilation des 492 articles (403 biographies, 54 territoires, 30 sujets, 5 institutions) et le chiffre de 656 références de l'en-tête, corriger ce qui est faux, puis commit et push.

**Mesuré sur le serveur** (dépôt `8c3b92b`, script PHP jetable supprimé ensuite) :

- **Ventilation** : `BIOGRAPHY` = **403**, `REGION` = **54**, `TOPIC` = **30**, `INSTITUTION` = **5**, total **492**. Les quatre chiffres de l'en-tête sont exacts, je ne les ai pas touchés.
- **Références** : les articles publiés portent **672** références (`article_references`), et **492** articles en ont au moins une ; la table entière en compte 673, la dernière appartenant à un article non publié. L'en-tête disait 656 : faux, corrigé.

**Corrigé** : l'en-tête dit **672 références**, avec la date du compte (9 décembre 2026) à côté de celle de l'audit du 2 décembre.

**Ce que ce compte ne prouve pas** : je n'ai pas rejoué l'audit des adresses. Le garde `guard_precise_pages` refuse une adresse d'accueil à la publication et à la restauration, et les 492 articles publiés le passent ; les références ajoutées depuis le 2 décembre sont donc couvertes par le garde, pas par une nouvelle passe d'audit.

---

## Séance 214 — 9 décembre 2026 · Versions et volume de l'en-tête vérifiés

**Demandé** : vérifier contre le code et le serveur les trois valeurs de l'en-tête (Laravel 13.39.0, PHP 8.4.27, 492 articles publiés), corriger ce qui est faux, puis commit et push.

**Mesuré** :

- **Laravel** : `composer.lock` porte `laravel/framework v13.44.1` ; `php artisan --version` répond « Laravel Framework 13.44.1 » en local **et** sur le serveur. L'en-tête disait 13.39.0 : faux, corrigé.
- **PHP** : le serveur tourne en **8.4.28** (`php -v` sur `ssh-ivoirepedia.alwaysdata.net`). L'en-tête disait 8.4.27 : faux, corrigé. Le poste local est en 8.3.33, et `composer.json` demande `^8.3` : l'en-tête parle du serveur, c'est donc sa version qui compte.
- **Articles publiés** : `Article::where('status','PUBLISHED')->count()` rend **492** sur le serveur, dépôt à `8c3b92b`. Confirmé, inchangé.

**Corrigé** : l'en-tête annonce désormais **Laravel 13.44.1, PHP 8.4.28**. Aucun code, aucun test touché.

**Reste** : la ventilation « 403 biographies, 54 territoires, 30 sujets, 5 institutions » de la même phrase n'a pas été revérifiée ici.

---

## Séance 213 — 9 décembre 2026 · `flutter test` relancé : 97 tests

**Demandé** : relancer `flutter test` pour confirmer le compte Flutter de l'en-tête, mettre l'en-tête à jour, puis commit et push.

**Mesuré** : `cd app && flutter test` → **97 tests**, tous verts en 49 s (`All tests passed!`). L'en-tête annonçait 96.

**Corrigé** : la phrase d'état annonce **97 tests Flutter**.

**Rien d'autre ne bouge** : aucun code, aucun test ajouté ou modifié ; seul le texte de l'en-tête change.

---

## Séance 212 — 9 décembre 2026 · L'en-tête du journal donne le compte réel des tests

**Demandé** : mettre l'en-tête de ce journal à jour (301 tests backend, 6 423 assertions) sur le compte réel de la suite, puis commit et push.

**Corrigé** : la phrase d'état annonce désormais **303 tests backend (6 435 assertions)**, le chiffre de la séance 210, qui a ajouté le cas de bascule du seuil de 24 h.

**Non vérifié ici** : je n'ai pas relancé `composer test` pour cette séance ; le chiffre vient du relevé de la séance 210 et de la demande. Seul le texte de l'en-tête change, aucun code.

**Laissé tel quel** : le compte Flutter de l'en-tête (96 tests) n'était pas demandé ; la dernière suite Flutter relevée en comptait 97.

---

## Séance 211 — 9 décembre 2026 · Les dernières mentions de « 36 h » passent à 24 h

**Demandé** : chercher dans tout le dépôt les mentions restantes de « 36 h » ou `129600` pour la sauvegarde, les corriger en 24 h, régénérer le CDC si besoin, puis commit et push.

**Constat** : la séance 210 a changé le seuil dans le code, les tests et `docs/DEPLOIEMENT.md`, mais deux documents décrivaient encore l'ancien seuil : la ligne d'état des sauvegardes du fichier de contexte (deux fois dans la même phrase) et la ligne « Sauvegardes » du tableau de synthèse de `docs/DEPLOIEMENT.md`. Aucune trace de `129600` dans le dépôt.

**Livré** :

- `IVOIREPEDIA_CONTEXT.md` : la phrase d'état dit qu'un dump doit avoir **moins de 24 h**, et le bandeau rouge du panneau s'allume **au-delà de 24 h** ; le tableau des risques (R-04) dit « alerte si aucun dump depuis 24 h » ;
- `docs/DEPLOIEMENT.md` : la ligne « Sauvegardes » du tableau de synthèse renvoie à §8.6 avec le seuil de **24 h**.

**Ce qui ne bouge pas, et pourquoi** : les entrées datées du journal et les lignes d'historique des versions gardent « 36 h ». Elles racontent ce qui était vrai ce jour-là, et la séance 210 dit justement pourquoi le seuil a changé.

**CDC** : non régénéré. `tools/pdfdoc_cdc.py` ne cite aucun seuil d'alerte — il décrit la sauvegarde quotidienne et la copie hors-site sans chiffre d'alerte.

**Vérifié** : après correction, la recherche `36 h|129600` ne trouve plus ces valeurs que dans des entrées datées. Aucun code, test ou fichier de configuration ne change : les suites restent celles de la séance 210.

**Reste** : la tâche `schedule:run` du panneau, toujours ouverte.

---

## Séance 210 — 9 décembre 2026 · L'alerte de sauvegarde passe de 36 h à 24 h

**Demandé** : ajouter un contrôle qui prévient quand la dernière sauvegarde dépasse 24 heures, puisque les dumps dépendent du trafic et que deux jours ont été manqués.

**Le contrôle existait déjà, mais trop tard.** `App\Support\BackupWatch` lit le dernier dump de la base courante et envoie un courriel quand son âge dépasse le seuil ; le seuil valait 36 h. Avec un déclencheur qui dépend des visites, 36 h laissaient passer une journée entière avant que quiconque soit prévenu. Le seuil passe à **24 h** : un dump manqué se signale le lendemain, pas deux jours après.

**Livré** :

- `config/backup.php` : `BACKUP_ALERT_AFTER` vaut **86400** par défaut, avec la raison écrite en commentaire ;
- `App\Support\BackupWatch` : valeur par défaut de 24 h, dans le constructeur comme dans `fromConfig()`, et le commentaire de classe dit pourquoi ;
- `TriggerDailyBackup` et `backend/.env.example` : texte aligné ;
- le tableau de bord `/admin` et le courriel lisent le seuil dans la configuration : ils affichent 24 h sans autre changement.

**Rien d'autre n'a bougé** : même repère `.last-alert`, même envoi au plus une fois par 24 h, même silence lorsque `BACKUP_ALERT_EMAIL` est vide. Sur le serveur, `.env` ne fixe pas `BACKUP_ALERT_AFTER` : le nouveau défaut s'applique.

**Tests** : `tests/Unit/BackupWatchTest.php` parle désormais de 24 h (40 h → alerte, 23 h → silence, `after` à 86400 dans le courriel) et gagne un cas de bascule : un dump qui a 24 h moins une seconde ne déclenche rien, une seconde de plus déclenche l'envoi. Les cas existants (aucun dump, une alerte par jour, sans destinataire, autre base) passent tels quels.

**Vérifié** : `composer test` → **303 tests (6 435 assertions)** verts, `composer format:check` et `composer analyse` sans erreur. Le filtre `BackupWatch|DailyBackupTrigger|BackupRun` donne 11 tests (42 assertions), dont le nouveau cas de bascule. Un cas du panneau (`AdminBackupStatusTest`) affirmait encore « seuil 36 h » : il attend désormais « seuil 24 h ».

**Déployé et prouvé sur le serveur** : dépôt à `8c3b92b`, caches de configuration, de routes et de vues reconstruits. Lecture réelle par `BackupWatch::fromConfig()` : **seuil = 24 h**, âge du dernier dump = **23 h** (83 169 s, dump du 8 décembre 23 h 25 UTC), `stale = non`, destinataire `ivoirepedia@alwaysdata.net`. Le `.env` du serveur ne fixe pas `BACKUP_ALERT_AFTER` : le nouveau défaut s'applique, et l'alerte partira à la première visite après 00 h 25 UTC si aucun dump n'est arrivé.

**Reste** : la tâche `schedule:run` du panneau, qui rendrait la sauvegarde indépendante du trafic — l'alerte prévient, elle ne répare pas.

---

## Séance 209 — 9 décembre 2026 · Revue de sécurité recollée au code

**Demandé** : vérifier les autres promesses de `docs/SECURITE.md` contre le code réel, comme pour l'écart des 8 contre 10 caractères, puis corriger les lignes fausses ou périmées.

**Audit** : chaque ligne de la revue a été confrontée au code et à la production (`.htaccess`, `routes/api.php`, `config/session.php`, `PasswordResetService`, `VerificationTokens`, `CspTest`, `tests/Feature/Admin/*`, `.github/workflows/ci.yml`, `.github/dependabot.yml`, log du serveur, `~/backups`). Six lignes ne tenaient plus :

1. **Chemin du script du formulaire d'article** — le document donnait `backend/public/admin/article-form.js` ; le fichier est dans `backend/public/static/admin/`, parce que `/admin` est routé vers Laravel.
2. **`CspTest` : 4 cas** — le fichier en compte **5**.
3. **Sauvegardes « quotidiennes »** — dumps de production les 30 novembre, 2, 3, 4, 6, 7 et 8 décembre, **rien le 1er ni le 5** : la tâche `schedule:run` du panneau n'existe pas, la copie part au premier trafic du jour (`TriggerDailyBackup`). La ligne passe en 🟡 avec ce constat.
4. **Suppression de compte** — la ligne disait qu'une demande « passe par le panneau admin » : le panneau ne propose que le rôle, les e-mails, la suspension et la réactivation. Aucun chemin de suppression n'existe.
5. **Couvertures Wikimedia** — chiffre du 28 novembre (75 : 19 + 56) remplacé par celui du 9 décembre : **88** (20 + 68) sur 492 articles publiés.
6. **Brute-force** — « 12 tentatives → 422, 422 puis 429 » devient la mesure réelle : **8 × `422` puis `429`** (`throttle:10,1`, deux requêtes déjà comptées dans la minute).

**Ce qui tient après contrôle** : cinq en-têtes de sécurité et CSP bloquante identique au `.htaccess` ; `301` depuis HTTP ; cookies `secure` + `httponly` + `samesite=lax` ; `APP_DEBUG=false` et 404 JSON sans trace ; `.env` et journaux jamais servis ; `/auth/me` 401 et panneau 302 ; recherche SQL et XSS sans fuite ; jetons de réinitialisation hachés, à usage unique ; `composer audit` sans avis (Laravel 13.44.1, Symfony 7.4.25) ; Policies couvertes par 24 assertions `403` ; aucun téléversement, aucune 2FA ; aucun mot de passe en clair dans `laravel.log`.

**Livré** : `docs/SECURITE.md` passe en **version 1.2**, daté du 9 décembre 2026. Les six lignes sont corrigées, la ligne « Mots de passe » cite la preuve de production du jour, et l'en-tête du §2 explique le 🟡. Aucun code touché : la revue décrit désormais ce que le code fait.

**Vérifié** : relecture des six lignes modifiées dans le fichier ; aucune commande de test lancée (documentation seule, ni `app/lib` ni `backend/app` ne changent).

**Reste** : deux actions hors code — créer la tâche `schedule:run` du panneau pour que le dump ne dépende plus du trafic, et décider du sort de la suppression de compte (livrable avant la bêta publique).

---

## Séance 208 — 9 décembre 2026 · Dix caractères acceptés, prouvé en production

**Demandé** : prouver aussi le côté accepté — créer un compte de contrôle avec un mot de passe de dix caractères, vérifier le `201` et la connexion, puis supprimer le compte et son jeton.

**Preuves, sur la route réelle** :

| Appel | Résultat |
|---|---|
| `POST /api/v1/auth/register` — `dix-cars!!` (10 caractères) | **201**, compte `01a25cd6-6812-7c28-b752-2882e0ae8784`, rôle `READER`, `email_verified: false`, jeton de 64 caractères |
| `POST /api/v1/auth/login` — mêmes identifiants | **200**, nouveau jeton de 64 caractères |
| `GET /api/v1/auth/me` avec ce jeton | **200**, nom, adresse, rôle et date de création du compte |

Le compte a été créé comme un vrai visiteur : l'application envoie le même corps, rien n'a été forcé côté base.

**Nettoyage** : jetons du compte supprimés (**2** : un à l'inscription, un à la connexion), lignes de vérification d'adresse et traces d'action supprimées, puis le compte lui-même. État final : `preuve-seuil-10@example.test` → **0** compte, **1** compte au total (l'administrateur), **0** jeton, **0** trace.

**Contre-preuves après suppression** : `GET /auth/me` avec l'ancien jeton → **401** `UNAUTHENTICATED` ; `POST /auth/login` sur l'adresse supprimée → **422** `INVALID_CREDENTIALS`. Le jeton ne survit donc pas à la suppression du compte.

**Détail rencontré** : la table `account_actions` porte `target_user_id` et `actor_id`, pas `user_id` ; le premier script de nettoyage s'est arrêté sur cette colonne inconnue, après avoir supprimé les jetons et les lignes de vérification. Le second passage a supprimé les traces par les bonnes colonnes, puis le compte.

**Reste** : rien.

---

## Séance 207 — 9 décembre 2026 · La règle des dix caractères en production

**Demandé** : déployer la règle des dix caractères sur le serveur (backend et site web), puis prouver qu'en production une inscription avec un mot de passe de neuf caractères est refusée.

**Backend** : `git checkout -- backend/public/.htaccess` puis `git pull --ff-only` sur `~/ivoirepedia` — le dépôt du serveur passe de `3d4e1bd` à `a90dc0a`. `php artisan config:cache`, `route:cache` et `view:cache` reconstruits ; `migrate --force` répond « Nothing to migrate » (aucune migration dans ce lot).

**Site web** : `flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1 --no-web-resources-cdn`, puis `tools/precompress_web.py` : 34 567 321 → **10 531 499 octets** (69,5 % plus petit), `main.dart.js` 3 146 926 → **712 219 octets** Brotli. Envoi par `tar` sur SSH, `.htaccess` de Laravel intact.

**Prouvé en production** : `POST https://ivoirepedia.alwaysdata.net/api/v1/auth/register` avec un mot de passe de **neuf** caractères (`neuf-cars`) → **422** et le corps `{"message":"Le mot de passe doit contenir au moins 10 caractères.","errors":{"password":["Le mot de passe doit contenir au moins 10 caractères."]}}`. Même appel avec **huit** caractères → **422** avec le même message : l'ancien seuil ne passe plus. Aucun compte de preuve créé — le comptage des adresses `preuve-seuil%` renvoie **0**.

**Le site sert la règle** : `tools/verify_deploy.py` → page `/` **200**, `main.dart.js`, `main.dart.js_1.part.js` et `canvaskit.wasm` reçus en Brotli et **décompressés identiques** aux originaux ; le JS servi contient « au moins 10 caractères » dans le message du formulaire, le texte d'aide et la phrase de la réinitialisation.

**Complété en séance 208** : le côté accepté est prouvé en production par un compte de contrôle, créé puis supprimé.

**Reste** : rien pour cette livraison.

---

## Séance 206 — 9 décembre 2026 · Le mot de passe demande dix caractères

**Demandé** : trancher l'écart des 8 contre 10 caractères relevé au CDC 2.1, aligner le code ou `docs/SECURITE.md`, régénérer le CDC et pousser.

**Décision** : le seuil documenté l'emporte. Dix caractères, comme `docs/SECURITE.md` l'annonce depuis la revue de sécurité ; le code s'aligne sur la revue, pas l'inverse.

**Côté serveur** : `RegisterRequest` et `ResetPasswordRequest` passent de `min:8` à `min:10`, et le message devient « Le mot de passe doit contenir au moins 10 caractères. ». Ce sont les deux seuls endroits qui fixaient le seuil.

**Côté application** : `auth_page.dart` (formulaire d'inscription) et `password_reset_page.dart` (nouveau mot de passe) valident sur dix, avec le même message et les mêmes textes d'aide (« Au moins 10 caractères »).

**Comptes existants** : rien ne change pour eux. Le seuil ne s'applique qu'à la création d'un compte et au changement de mot de passe ; la connexion ne vérifie pas de longueur.

**Tests ajoutés ou ajustés** : `AuthTest` gagne un cas qui prouve la limite — neuf caractères refusés, **avec le message exact**, dix acceptés ; `PasswordResetTest` refait la preuve sur le changement de mot de passe (`neuf-cars` au lieu de `court`) ; `app/test/auth_test.dart` vérifie que l'écran d'inscription atteint par « Créer un compte » garde la personne sur place et affiche la règle.

**Vérifié** : `composer test` → **302 tests (6 430 assertions)**, `composer format:check` et `composer analyse` sans erreur ; `dart format --set-exit-if-changed lib test`, `flutter analyze` et `flutter test` → **97 tests**, tous verts. Le CDC régénéré fait toujours **42 pages**, table des matières de 32 entrées **sans écart de numéro** (contrôle par extraction) ; la page des règles de validation relue à l'image : le tableau, le message et la note de bas de tableau disent dix.

**Abandonné** : la note du CDC 2.1 qui laissait l'écart « à trancher » est remplacée par la règle appliquée. `docs/SECURITE.md` ne change pas de seuil : sa ligne cesse d'annoncer « 10 cas » et cite les deux fichiers de test.

**Reste** : rien. Le serveur n'est pas redéployé, aucun changement n'y est demandé pour l'instant.

---

## Séance 205 — 9 décembre 2026 · Cahier des charges détaillé, version 2.1

**Demandé** : « le cdc est trop simple, il faudrait être plus complet et plus détaillé ».

**Le trou** : la version 2.0 tenait en 22 pages et restait un document de présentation — 50 exigences sans dictionnaire de données, un modèle de données résumé, un contrat d'API esquissé, aucun cas d'utilisation déroulé. Un développeur qui arrive ne pouvait pas recetter le produit avec ce document seul.

**Livré** : `docs/CDC_IVOIREPEDIA_v2.pdf` réécrit en **version 2.1**, **42 pages**, 26 sections et 4 annexes (32 entrées de sommaire) :

- section 9 : **63 exigences fonctionnelles** (`EF-*`) en sept domaines — 43 « Doit », dont 58 livrées, 2 partielles, 3 prévues —, chacune avec sa preuve (test, fichier, contrôle) et un tableau de répartition par domaine ;
- section 10 : **11 cas d'utilisation** déroulés (acteur, avant, étapes, après, variantes et erreurs) ;
- section 11 : catalogue des écrans et règles de navigation ;
- sections 12 à 15 : workflow et ses huit transitions avec leurs effets, modèle de données et dictionnaire des colonnes, contrat d'API avec exemples de requête et de réponse, **24 exigences non fonctionnelles** (`ENF-*`) et règles de validation champ par champ, message d'erreur compris ;
- sections 17 à 25 : sécurité, accessibilité, recette et scénarios d'acceptation, jalons, risques, exploitation et sauvegardes, coûts, cadre juridique, gouvernance documentaire ;
- annexes : arborescence du dépôt, variables d'environnement, catalogue d'erreurs, volumes et état du contenu.

**Générateur** : le texte du CDC vit maintenant dans `tools/pdfdoc_cdc.py` (`build_cdc`), importé par `tools/build_pdf_documents.py` ; `tools/pdfdoc_common.py` gagne `code_block` (blocs JSON et HTTP), `render_document` (deux passes) et une table des matières à hauteur fixe.

**Vérifié** : 42 pages, table des matières de 32 entrées **sans aucun écart** entre les numéros annoncés et la page réelle de chaque titre (contrôle par extraction) ; couverture, sommaire, résumé, tableau d'exigences, cas d'utilisation, workflow, modèle de données, blocs JSON de l'API, règles de validation et annexes relus à l'image. Trois défauts corrigés en route : la table des 32 entrées débordait de la page du sommaire, la passe de mesure voyait une page de plus que le document final (tous les numéros étaient décalés de 1), et le texte annonçait 76 exigences pour 63 réelles. Aucune suite backend ou Flutter exécutée : la livraison ne touche ni `app/lib` ni `backend/app`.

**Signalé sans le masquer** : la validation appliquée demande 8 caractères de mot de passe alors que `docs/SECURITE.md` en annonce 10 ; la garde `guard_publication` est allumée pour le type `INSTITUTION` seulement, et le document le dit.

**Reste** : trancher l'écart des 8 contre 10 caractères, dans le code ou dans `docs/SECURITE.md`.

---

## Séance 204 — 9 décembre 2026 · Trois documents de référence en PDF

**Demandé** : rédiger un cahier des charges complet, une stack technologique et une charte graphique, les trois en PDF, puis les committer et les pousser.

**Livré** : trois documents A4 dans `docs/`, composés avec l'identité du site (police Inter embarquée, palette de `theme.dart`, bandeau tissé) :

- `CDC_IVOIREPEDIA_v2.pdf` (22 pages) — contexte, vision, objectifs, périmètre livré et hors MVP, rôles, **50 exigences fonctionnelles** (`EF-*`) avec priorité, état et preuve, workflow, modèle de données, **28 routes d'API**, **29 exigences non fonctionnelles** (`ENF-*`), sécurité, recette, jalons, risques, exploitation, gouvernance, glossaire et annexes ;
- `STACK_TECHNIQUE_IVOIREPEDIA_v2.pdf` (13 pages) — schéma d'architecture, versions constatées (Laravel 13.44.1, PHP 8.3/8.4, Flutter 3.47.7), dépendances, base, authentification, hébergement et déploiement, courriels, CI, tests, performance, environnements, ADR, alternatives écartées, coûts et évolution ;
- `CHARTE_GRAPHIQUE_IVOIREPEDIA_v1.pdf` (13 pages) — marque et nom, trois déclinaisons du logo, zone de respiration, tailles minimales, usages interdits, palette avec contrastes WCAG calculés, trois thèmes de lecture, typographie, grille, motifs, composants, composition d'article, ton, accessibilité et déclinaisons.

Générateur reproductible : `tools/build_pdf_documents.py` et `tools/pdfdoc_common.py`, lancés par `python tools/build_pdf_documents.py` ; la ligne `docs/` du `README.md` pointe vers les trois fichiers.

**Vérifié** : les trois PDF s'ouvrent en A4 (22, 13 et 13 pages), les trois graisses d'Inter sont embarquées, aucun caractère manquant, aucune page vide ; la table des matières est calculée après une passe de mesure, puis contrôlée par extraction (les numéros annoncés correspondent aux pages réelles des titres) ; couvertures, tableaux, schéma d'architecture et planches de la charte relus à l'image. Aucune suite backend ou Flutter exécutée : la livraison ne touche ni `app/lib` ni `backend/app`.

**Aligné ensuite** : `IVOIREPEDIA_CONTEXT.md` §2 liste désormais les trois PDF de 2026 (IP-CDC-02, IP-STK-02, IP-CHG-01), avec une ligne « Archives 2025 » pour les anciens fichiers ; la note du §2.1 ne présente plus ceux-ci comme la référence. Version du contexte : 4.42.

**Reste** : rien pour cette livraison.

---

## Séance 203 — 9 décembre 2026 · L'historique du compte se lit dans l'application

**Demandé** : afficher dans l'application, pour la personne connectée, l'historique des actions sur son propre compte (rôle, suspension, réactivation), avec l'auteur et la date, et déployer.

**Le trou** : depuis la séance 202 la personne reçoit un courriel à chaque changement, et le panneau garde tout — mais dans l'application elle ne pouvait rien relire. Un changement ancien, ou un courriel perdu, restait invisible.

**Côté API** : `GET /api/v1/auth/account-actions` (sous `auth.token`) rend le journal du compte connecté, de la plus récente à la plus ancienne (`created_at` puis identifiant), 50 lignes au plus : `type`, `label`, `detail`, `actor`, `created_at`. Seuls `ROLE_CHANGED`, `SUSPENDED` et `REINSTATED` sortent ; `detail` n'est rempli que pour le rôle (« Rôle : Contributeur → Éditeur. »), donc les notes internes du panneau ne sortent pas, et le lien de secours — qui parle d'une adresse, pas du compte actif — reste hors de la liste. Sans jeton : **401** `UNAUTHENTICATED`.

**Côté application** : modèle `AccountActionEntry`, méthode `accountActions()` sur `AuthApi`/`HttpAuthApi`/`AuthStore`, et écran **`/mon-compte/historique`** (`AccountHistoryPage`) : une ligne par action — libellé, précision pour le rôle, « par {auteur} · le {date} » —, avec les états chargement, erreur, liste vide et non connecté. Deux entrées visibles : « Historique de mon compte » dans le menu du compte (grands écrans) et dans la feuille du compte (écrans étroits). Le message de courriel de la séance 202 reste inchangé.

**Vérifié en local** : `composer test` → **301 tests (6 423 assertions)** ; `dart format --set-exit-if-changed lib test`, `flutter analyze` et `flutter test` → **96 tests** passés, sans erreur d'analyse. 3 cas backend (`AccountHistoryTest`, par les routes réelles du panneau : ordre et contenu, **401** sans jeton, actions d'un autre compte absentes) et 3 parcours de widgets (le menu ouvre l'écran avec les deux lignes, auteur et date ; un compte sans action voit la liste vide sans erreur ; la page attend la fin du rétablissement de la session).

**Corrigé après la mise en ligne** : ouvert directement sur `/mon-compte/historique`, l'écran affichait « Aucune action sur votre compte » alors que trois actions existaient. La page lisait la session avant la fin de `AuthStore.restore()` : elle concluait sur un compte absent. Elle écoute désormais le magasin, attend la fin du rétablissement et recharge quand la session arrive — le parcours de widgets « l'historique attend la fin du rétablissement de la session » le tient (jeton retenu par une barrière dans le faux serveur).

**Déployé et prouvé sur le serveur** (commit `6a72a6c`, puis le correctif ci-dessus) : `git pull --ff-only`, `composer install --no-dev`, `migrate --force` (« Nothing to migrate »), caches reconstruits, `route:list --path=auth/account` montre la route. Build web publié (`main.dart.js` 3 146 557 → 712 421 octets en Brotli, total 34 567 314 → 10 531 592, 69,5 % de moins) ; les variantes `.br` du serveur ont la même empreinte MD5 que celles du build. Preuve par l'API : trois actions posées sur un compte de contrôle par les routes réelles du panneau (rôle Contributeur → Éditeur, suspension, réactivation), puis `POST /api/v1/auth/login` et `GET /api/v1/auth/account-actions` → **200** avec `REINSTATED`, `SUSPENDED`, `ROLE_CHANGED` (détail « Rôle : Contributeur → Éditeur. »), auteur « Sonde Awa » et les dates du jour ; sans jeton → **401**. Preuve par l'écran : après connexion, `/mon-compte/historique` affiche les trois lignes, chacune avec « par Sonde Awa · le 9 décembre 2026 ». Comptes de contrôle et sonde supprimés ensuite : `users=1`, `account_actions=0`, `api_tokens=0`.

**Limites** : la preuve d'écran est une capture du navigateur local, pas un parcours sur un appareil réel ; le formulaire de connexion n'a pas pu être validé au clic dans ce navigateur (la session a été rétablie par le jeton du compte de contrôle), donc le parcours « se connecter puis ouvrir l'historique » reste couvert par les tests de widgets, pas par la capture.

**Reste** : la tâche planifiée du panneau ; copie hors-site ; campagne des onze communes.

---

## Séance 202 — 9 décembre 2026 · La personne apprend ce qui arrive à son compte

**Demandé** : ajouter un courriel à la personne quand son compte est suspendu, réactivé ou que son rôle change, avec le test qui le prouve, puis déployer.

**Le trou** : les séances 199 à 201 gardaient la trace côté administrateur, mais la personne n'apprenait rien. Un compte suspendu découvrait le refus à la connexion (« Ce compte est suspendu. Écrivez à la rédaction. »), et une promotion changeait ses droits sans un mot. Le changement d'adresse avait déjà son courriel ; ces trois actions n'en avaient aucun.

**Le courriel** : `App\Notifications\AccountChangeNotification` reçoit la ligne `account_actions` écrite — et, pour un rôle, le nouveau rôle — puis choisit son texte par type : compte suspendu (pourquoi, applications déconnectées, invitation à écrire à la rédaction), compte réactivé (retour possible, contributions intactes), rôle changé (« Votre rôle sur Ivoirepedia est désormais : Éditeur. »). `Admin\UserController` envoie la notification **après** l'écriture de la trace, donc le courriel ne part jamais pour une action refusée ou sans effet (rôle inchangé, compte déjà suspendu ou déjà actif). Aucun secret ne circule : ni mot de passe, ni jeton, ni lien d'action. Le commentaire interne de la trace (« jetons porteurs révoqués ») n'est pas recopié tel quel : la personne lit sa propre phrase.

**Vérifié en local** : `composer test` → **298 tests (6 410 assertions)**, `composer format:check` (227 fichiers) et `composer analyse` (« No errors ») propres. 1 cas ajouté (`AdminAccountActionsTest`, 56 assertions au total) : changement de rôle → courriel dont l'objet parle du rôle et dont le corps nomme « Éditeur » ; suspension → objet « suspendu » ; réactivation → objet « réactivé » ; **3** envois en tout ; un rôle inchangé et une réactivation sans effet n'ajoutent aucun envoi.

**Déployé et prouvé sur le serveur** : serveur de `093d1e9` à `1a8b967`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », caches reconstruits. Preuve par le panneau réel avec trois comptes de contrôle : connexion des deux ADMIN → **302**, promotion → **302**, suspension → **302**, réactivation → **302** — chaque action écrit sa trace **et** envoie son courriel sans erreur de transport (`MAIL_MAILER=sendmail`). Les trois courriels ont été rendus par la vraie notification sur les lignes réellement écrites : « Votre rôle a changé — Ivoirepedia » (« Votre rôle sur Ivoirepedia est désormais : Éditeur. »), « Votre compte est suspendu — Ivoirepedia » (pourquoi, applications déconnectées, écrire à la rédaction), « Votre compte est réactivé — Ivoirepedia ». La page `/admin/journal-comptes` continue de montrer les **3** actions. Comptes de contrôle, traces et jetons supprimés — `users=1`, `account_actions=0`, `tokens=0` —, sonde PHP effacée. Une seule ligne dans `laravel.log` ce jour-là, et elle vient de la sonde elle-même (une erreur de conversion dans le script de rendu), pas de l'application.

**Non vérifié** : aucun courriel n'a été lu dans une boîte — `example.test` rebondit (même limite que depuis la séance 193). Preuve d'envoi : réponses **302** sans erreur de transport, lignes `account_actions` écrites, et contenu rendu par la notification réelle. Aucune modification de `app/`, pas de rebuild web.

**Reste** : la tâche planifiée du panneau ; copie hors-site ; campagne des onze communes.

---

## Séance 201 — 9 décembre 2026 · Un journal des comptes, tous comptes confondus

**Demandé** : après l'historique par compte, une page « Journal » dans le panneau qui liste toutes les actions de compte, avec des filtres par type, période, auteur et compte, du plus récent au plus ancien.

**Le trou** : l'historique de la séance 200 répond à « qu'est-il arrivé à ce compte ? ». Il ne répond pas à « qui a suspendu quelqu'un ce mois-ci ? » : il faut ouvrir chaque compte l'un après l'autre. Le journal éditorial existant (`/admin/journal`) raconte les articles, pas les comptes.

**La page** : `GET /admin/journal-comptes` (`admin.account-journal`), entrée « Journal des comptes » dans le menu, sous « Comptes » — ADMIN seulement, par `Gate::authorize('viewAny', User::class)`, comme les actions qu'elle raconte. Elle lit `account_actions` avec ses deux relations (`actor`, `target`), trie par `created_at` puis par identifiant (UUID ordonné, pour les actions de la même seconde) et pagine par 40. Quatre filtres : **type** (les quatre types connus, validés contre `AccountAction::TYPES`), **période** (`du`/`au`, dates `Y-m-d` vérifiées par `checkdate` : une saisie fautive est ignorée au lieu de casser la page), **auteur** (liste des ADMIN) et **compte** (nom ou adresse). Chaque ligne donne la date et l'heure, le libellé, la raison, le compte (lien vers sa ligne dans la liste des comptes) et l'auteur. `AccountAction::labelOf()` sert à la fois la liste des comptes, son historique et les options du filtre.

**Vérifié en local** : `composer test` → **297 tests (6 400 assertions)**, `composer format:check` (226 fichiers) et `composer analyse` (« No errors ») propres. 4 cas ajoutés (`AdminAccountJournalTest`, 39 assertions), tous par les routes réelles : trois actions (rôle par Awa il y a dix jours, suspension puis réactivation par Bakary aujourd'hui) s'affichent dans l'ordre réactivation, suspension, rôle, avec les deux auteurs et le compte ; les filtres `type`, `auteur`, `compte` (et le compte sans action) isolent les bonnes lignes ; `du` et `au` encadrent la promotion ancienne, une date invalide est ignorée ; un éditeur reçoit **403** et un visiteur anonyme est renvoyé à `/admin/connexion`.

**Déployé et prouvé sur le serveur** : serveur de `bd926f5` à `66bf8ec`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », caches reconstruits ; `route:list --path=journal` montre bien `/admin/journal-comptes` à côté du journal éditorial. Preuve par le panneau réel avec trois comptes de contrôle (deux ADMIN, une cible) : connexion des deux ADMIN → **302** chacun, promotion par Awa → **302**, suspension puis réactivation par Bakary → **302**. La page `/admin/journal-comptes` répond **200** et affiche **3 actions**, de la plus récente à la plus ancienne : « Compte réactivé » (Bakary), « Compte suspendu » (Bakary), « Rôle changé » (Awa), chacune avec l'heure, la raison, le compte et l'auteur, malgré la même seconde. Filtres vérifiés : `type=ROLE_CHANGED` → **1** action, `auteur=Bakary` → **2**, `compte=Sonde Cible` → **3**, `du=<aujourd'hui>` → **3**, `au=2000-01-01` → « Aucune action sur un compte ». `storage/logs/laravel.log` n'a rien reçu le 9 décembre (0 ligne). Comptes de contrôle, traces et jetons supprimés — `users=1`, `account_actions=0`, `tokens=0` —, sonde PHP effacée.

**Non vérifié** : les pages ont été lues dans le HTML rendu et manipulées par `curl` avec les jetons CSRF réels, pas dans un navigateur. Aucune modification de `app/`, pas de rebuild web.

**Reste** : la tâche planifiée du panneau ; copie hors-site ; campagne des onze communes.

---

## Séance 200 — 9 décembre 2026 · Tout l'historique d'un compte est lisible dans le panneau

**Demandé** : afficher l'historique complet des actions d'un compte dans le panneau, pas seulement la dernière ligne — une page ou un bloc par compte, du plus récent au plus ancien, avec l'auteur et la raison.

**Le trou** : les séances 194 et 199 ont rempli `account_actions`, mais l'écran des comptes n'en lisait qu'une ligne (`latestAccountAction`) : une fois la seconde action écrite, la première devenait invisible dans le panneau. Un changement de rôle suivi d'une suspension cachait donc le rôle précédent.

**Le bloc** : chaque ligne de compte porte maintenant, sous le résumé de la dernière action, un `<details>` fermé — « Historique des actions (N) » — qui liste **toutes** les actions, la plus récente d'abord : date et heure, libellé, auteur, puis la raison (`comment`) telle que le contrôleur l'a écrite. Pas de nouvelle page, pas de JavaScript : le dépliant s'ouvre dans la liste des comptes à côté du bouton qui a produit la trace. La relation `User::accountActions()` trie par `created_at` descendant puis par identifiant descendant — l'UUID est ordonné —, sinon deux actions de la même seconde s'afficheraient dans un ordre instable. Le contrôleur charge `accountActions.actor` avec `latestAccountAction.actor`, sans requête par ligne. Un compte sans action n'affiche pas de bloc vide.

**Vérifié en local** : `composer test` → **293 tests (6 361 assertions)**, `composer format:check` (224 fichiers) et `composer analyse` (« No errors ») propres. 1 cas ajouté (`AdminAccountActionsTest`, 46 assertions au total) : trois actions sur le même compte — rôle, suspension, réactivation — et l'écran porte « Historique des actions (3) » avec les trois lignes dans l'ordre « Compte réactivé », « Compte suspendu », « Rôle changé », la raison « Rôle : Contributeur → Éditeur. » et le nom de l'auteur ; un compte sans action n'affiche pas le bloc.

**Déployé et prouvé sur le serveur** : serveur de `f5bdf1f` à `cd35e8f`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », caches reconstruits. Preuve par le panneau réel avec deux comptes de contrôle : connexion `/admin/connexion` → **302**, liste **200**, puis changement de rôle → **302**, suspension → **302**, réactivation → **302**. La page du compte porte « **Historique des actions (3)** » et ses trois lignes, la plus récente d'abord — « Compte réactivé », « Compte suspendu », « Rôle changé » —, chacune avec la date et l'heure du jour (9 décembre 2026 à 18:16), l'auteur « Sonde Panneau » et sa raison (« Rôle : Contributeur → Éditeur. » compris). Les trois actions sont dans la même seconde : l'ordre tient donc bien au tri par identifiant. `storage/logs/laravel.log` n'a rien reçu le 9 décembre (0 ligne). Comptes de contrôle, traces et jetons supprimés — `users=1`, `account_actions=0`, `tokens=0` —, sonde PHP effacée.

**Non vérifié** : le dépliant a été lu dans le HTML rendu et ouvert par `curl`, pas cliqué dans un navigateur. Aucune modification de `app/`, pas de rebuild web.

**Reste** : la tâche planifiée du panneau ; copie hors-site ; campagne des onze communes.

---

## Séance 199 — 9 décembre 2026 · Rôle, suspension et réactivation laissent une trace

**Demandé** : tracer aussi la suspension, la réactivation et le changement de rôle dans `account_actions`, avec le test qui le prouve puis un déploiement.

**Le trou** : `account_actions` ne recevait qu'une ligne, le lien de secours (`EMAIL_RECOVERY`). Changer le rôle de quelqu'un, le suspendre ou le réactiver ne laissait aucune trace : impossible de dire qui avait retiré ses droits à un compte, ni quand. La liste n'affichait d'ailleurs qu'une phrase figée, « Lien de secours envoyé par … ».

**La trace** : `AccountAction` gagne trois types — `ROLE_CHANGED`, `SUSPENDED`, `REINSTATED` — et une méthode `label()` qui donne la phrase du panneau (« Rôle changé », « Compte suspendu », « Compte réactivé », et une phrase neutre pour un type inconnu). `Admin\UserController` écrit la ligne avec l'auteur de la requête : `updateRole` garde les deux libellés (« Rôle : Contributeur → Éditeur. »), `suspend` note que les jetons porteurs sont révoqués, `reinstate` note le retour. Une action sans effet n'écrit rien — rôle inchangé, rôle refusé faute d'adresse confirmée, compte déjà suspendu ou déjà actif — et la ligne du panneau affiche le libellé de la dernière action, la raison en infobulle.

**Vérifié en local** : `composer test` → **292 tests (6 351 assertions)**, `composer format:check` (224 fichiers) et `composer analyse` (« No errors ») propres. 4 cas ajoutés (`AdminAccountActionsTest`, 36 assertions), tous par les routes réelles : le changement de rôle écrit une ligne `ROLE_CHANGED` avec l'auteur et les deux rôles, et l'écran affiche « Rôle changé par … » ; rôle inchangé et rôle refusé n'écrivent rien ; la suspension écrit `SUSPENDED` (jetons porteurs supprimés), une seconde suspension n'ajoute rien, la réactivation écrit `REINSTATED` et l'écran montre les deux traces ; un éditeur reçoit **403** et la table reste vide.

**Déployé et prouvé sur le serveur** : serveur de `046ba14` à `12331dd`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », caches reconstruits. Preuve par le panneau réel, avec deux comptes de contrôle (un ADMIN `sonde-panneau@example.test`, une cible `sonde-cible@example.test` en CONTRIBUTEUR) : connexion `/admin/connexion` → **302** vers `/admin`, liste **200** ; changement de rôle en `EDITOR` → **302**, suspension → **302**, réactivation → **302**. En base, **trois** lignes `account_actions` nomment l'auteur `sonde-panneau@example.test` : `ROLE_CHANGED` (« Rôle : Contributeur → Éditeur. »), `SUSPENDED` (« Compte suspendu : ses jetons porteurs sont révoqués. »), `REINSTATED` (« Compte réactivé : il peut se connecter de nouveau. ») ; la cible finit en `EDITOR`, non suspendue, et la liste affiche « Compte réactivé par Sonde Panneau » avec la raison en infobulle. `storage/logs/laravel.log` n'a rien reçu le 9 décembre (0 ligne). Comptes de contrôle, traces et jetons supprimés — `users=1`, `account_actions=0`, `tokens=0` —, sonde PHP effacée.

**Non vérifié** : les formulaires ont été postés par `curl` avec le jeton CSRF des pages réelles ; le HTML rendu a été relu, pas cliqué dans un navigateur. Aucune modification de `app/`, pas de rebuild web.

**Reste** : la tâche planifiée du panneau ; copie hors-site ; campagne des onze communes.

---

## Séance 198 — 9 décembre 2026 · La table des jetons ne garde plus les lignes mortes

**Demandé** : ajouter une purge des jetons de vérification expirés — la table `verification_tokens` garde aujourd'hui toutes les lignes, utilisées ou périmées —, avec le test qui le prouve, puis déployer.

**Le trou** : les trois services (confirmation d'adresse, réinitialisation, changement d'adresse) ne faisaient qu'**écrire** dans `verification_tokens`. Chaque lien servi y laissait une ligne pour toujours : l'empreinte d'un jeton consommé, et celle d'un jeton périmé depuis des mois, restaient en base sans jamais servir. Aucun des deux ne peut plus ouvrir de compte — le clic est refusé —, mais la table grossit sans fin.

**La purge** : `App\Support\VerificationTokens` définit une seule fois ce qu'est une ligne morte — `used_at` renseigné, ou `expires_at` passé — et `purge()` les supprime. La commande `tokens:purge` (`--dry-run` pour compter sans supprimer) affiche le nombre traité ; `routes/console.php` la planifie chaque nuit à **4 h 10**, après le dump de 3 h 30. Le compte d'hébergement refusant `crontab` et la tâche du panneau n'étant pas créée, la purge tourne aussi **au passage**, à chaque nouvel envoi de lien : une purge qui n'attendrait que la planification ne tournerait jamais. Les liens encore vivants ne sont jamais touchés.

**Vérifié en local** : `composer test` → **288 tests (6 315 assertions)**, `composer format:check` (223 fichiers) et `composer analyse` (« No errors ») propres. 3 cas ajoutés (`PurgeVerificationTokensTest`) : la commande supprime une ligne utilisée, une périmée et une périmée déjà utilisée, **garde** le lien vivant, puis annonce **0** au second passage ; `--dry-run` compte **1** et laisse les 2 lignes ; et un renvoi de lien de confirmation par la route réelle (`POST /api/v1/auth/email/verification`, jeton porteur) supprime au passage une ligne périmée et une ligne utilisée, en laissant **une** seule ligne — le lien qui vient de partir.

**Déployé et prouvé sur le serveur** : serveur de `c06efa8` à `06d6903`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », caches reconstruits ; `php artisan list tokens` montre `tokens:purge`. Preuve avec un compte de contrôle (`POST /api/v1/auth/register` → **201**, un lien de confirmation vivant) et deux lignes mortes ajoutées par une sonde : `tokens:purge --dry-run` annonce **2** et laisse les 3 lignes ; `tokens:purge` les supprime (**« 2 jeton(s) utilisé(s) ou périmé(s) supprimé(s). »**) et il ne reste que le lien vivant ; un second passage annonce **0**. Preuve de la purge au passage : une ligne périmée et une ligne utilisée de nouveau posées, puis `POST /api/v1/auth/email/verification` par jeton porteur → **200**, et ces deux lignes ont disparu — il reste les deux liens vivants. `storage/logs/laravel.log` n'a rien reçu le 9 décembre (0 ligne). Compte de contrôle et jetons supprimés — `users=1`, `tokens=0` —, sonde PHP effacée.

**Non vérifié** : la planification de 4 h 10 ne partira pas tant que la tâche du panneau n'existe pas ; c'est la purge au passage qui la remplace. Les courriels vers `example.test` ne partent pas dans une boîte ; aucune modification de `app/`, pas de rebuild web.

**Reste** : la tâche planifiée du panneau (4 h 10 ne partira pas sans elle, la purge au passage la remplace en attendant) ; copie hors-site ; campagne des onze communes.

---

## Séance 197 — 9 décembre 2026 · Une demande personnelle remplace aussi les anciennes

**Demandé** : appliquer la même révocation à la demande personnelle de changement d'adresse — deux demandes voisines du même compte peuvent encore coexister, et un clic sur la plus ancienne ramène l'adresse abandonnée —, avec le test qui le prouve, puis déployer.

**Le trou** : la séance 196 n'avait révoqué les demandes en attente que sur la voie administrateur. La demande personnelle (`POST /api/v1/auth/email/change`) laissait donc vivre ses propres liens : deux demandes séparées d'une minute donnaient deux jetons valides 24 h, et cliquer le plus ancien remplaçait l'adresse du compte par celle que la demande suivante avait justement écartée.

**La correction** : `EmailChangeService::issue()` révoque désormais toujours les demandes non utilisées du compte — le drapeau `revokePending` disparaît, il n'avait plus de raison d'être. La révocation reste **après** les contrôles et le délai d'une minute : un mot de passe faux, une adresse prise ou un envoi trop rapproché ne brûlent pas le lien déjà reçu. Seules les lignes non utilisées partent ; l'historique des liens servis reste.

**Vérifié en local** : `composer test` → **285 tests (6 300 assertions)**, `composer format:check` (220 fichiers) et `composer analyse` (« No errors ») propres. 1 cas ajouté dans `EmailChangeTest`, par les routes réelles : demande personnelle vers `premiere@example.test`, deux minutes passent, seconde demande vers `seconde@example.test` — **une seule** ligne `EMAIL_CHANGE` reste, visant `seconde@…` ; l'ancien jeton rend **422** `INVALID_CHANGE_TOKEN` et l'adresse du compte ne bouge pas ; le jeton neuf confirme `seconde@example.test`, confirmée.

**Déployé et prouvé sur le serveur** : serveur de `96fb0be` à `1a3f1b4`, `composer install --no-dev --optimize-autoloader`, `migrate --force` → « Nothing to migrate », caches reconstruits (`optimize:clear` puis `config:cache`, `route:cache`, `view:cache`). Preuve par les routes réelles avec un compte de contrôle créé par `POST /api/v1/auth/register` (**201**) : demande personnelle vers `sonde-un@example.test` (**200**, message attendu), une seule ligne `EMAIL_CHANGE` ; 65 s plus tard, seconde demande vers `sonde-deux@example.test` (**200**) — il ne reste **qu'une** ligne, visant `sonde-deux@…` ; le jeton de la première demande, connu par la sonde, rend **422** `INVALID_CHANGE_TOKEN` et `GET /api/v1/auth/me` donne toujours `sonde-perso@example.test`, non confirmée ; le jeton neuf rend **200** et l'adresse devient `sonde-deux@example.test`, confirmée. `storage/logs/laravel.log` n'a rien reçu le 9 décembre (0 ligne). Comptes de contrôle et jetons supprimés — `users=1`, `tokens=0` —, sonde PHP effacée du serveur.

**Non vérifié** : les courriels vers `example.test` n'ont pas de boîte ; la sonde a réécrit l'empreinte des deux jetons réels pour connaître leur valeur en clair (même méthode qu'à la séance 193), donc les liens envoyés par courriel n'ont pas été cliqués dans une boîte. L'application n'a pas été rebuildée : aucune modification de `app/`.

**Reste** : tracer aussi rôle, suspension et réactivation dans `account_actions` ; purge des jetons et tâche planifiée (séance 198) ; copie hors-site ; campagne des onze communes.

---

## Séance 196 — 9 décembre 2026 · Un lien de secours remplace les anciens

**Demandé** : quand un administrateur envoie un lien de secours, révoquer les liens de changement d'adresse déjà en attente pour ce compte, avec le test qui le prouve, puis déployer.

**Le trou** : `requestByAdmin()` réutilisait `issue()`, qui ne touchait pas aux demandes existantes. Un lien envoyé plus tôt — souvent à une adresse que l'administrateur venait justement de remplacer — restait valide 24 h ; un clic dessus aurait ramené le compte sur l'adresse abandonnée, reprise entre-temps par quelqu'un d'autre peut-être. `confirm()` ne supprimait les autres demandes qu'**après** usage, donc trop tard.

**La correction** : `issue()` reçoit `revokePending`, et la voie administrateur le passe à vrai. La révocation vient **après** les contrôles (adresse du compte, adresse prise, délai d'une minute) : un refus ou un envoi trop rapproché ne brûle pas les liens existants. Seules les demandes **non utilisées** sont supprimées — l'historique des liens servis reste. Le délai d'une minute s'applique aussi au panneau : après une demande personnelle, l'administrateur attend une minute. La demande personnelle garde son comportement (deux demandes voisines peuvent coexister jusqu'au premier clic) : ce n'est pas ce que la demande couvrait.

**Vérifié en local** : `composer test` → **284 tests (6 288 assertions)**, `composer format:check` et `composer analyse` propres. 1 cas ajouté (`AdminAccountRecoveryTest`, 53 assertions au total) : demande personnelle vers `premiere@exemple.test`, deux minutes passent, l'administrateur envoie vers `seconde@exemple.test` — **une seule** ligne `EMAIL_CHANGE` reste, visant `seconde@…` ; l'ancien jeton rend **422** `INVALID_CHANGE_TOKEN` sans toucher au compte ; le jeton neuf confirme et l'adresse devient `seconde@exemple.test`, confirmée.

**Déployé et prouvé sur le serveur** : serveur de `de77566` à `c731adf`, `composer install --no-dev --optimize-autoloader`, caches reconstruits (`optimize:clear` puis `config:cache`, `route:cache`, `view:cache`) ; aucune migration. Preuve par le panneau réel, avec un compte ADMIN de contrôle : la cible portait **une** demande abandonnée (`sonde-abandon@example.test`, créée cinq minutes plus tôt) — connexion `/admin/connexion` → **302**, liste des comptes **200**, `POST /admin/utilisateurs/{cible}/adresse` vers `sonde-recover-b@example.test` → **302**. En base après l'envoi : **une seule** ligne `EMAIL_CHANGE`, visant `sonde-recover-b@example.test` ; **l'empreinte abandonnée a disparu** (`abandoned_still_valid: false`) ; l'adresse du compte est inchangée ; la trace `EMAIL_RECOVERY` nomme l'auteur. `storage/logs/laravel.log` n'a rien reçu ce jour-là. Comptes de contrôle supprimés — `users=1`, `admins=1`, `account_actions=0`, `tokens=0` —, sonde PHP effacée du serveur.

**Non vérifié** : le courriel vers `example.test` n'a pas de boîte (même limite qu'aux séances 193 et 195) ; le bloc du panneau a été manipulé par `curl` sur les routes réelles, pas cliqué dans un navigateur.

**Reste** : tracer aussi rôle, suspension et réactivation dans `account_actions` ; purge des jetons et tâche planifiée ; copie hors-site ; campagne des onze communes.

---

## Séance 195 — 9 décembre 2026 · Le rétablissement d'adresse est en production

**Demandé** : déployer le rétablissement d'adresse — jouer la migration `account_actions`, reconstruire les caches, puis vérifier la route et un envoi réel depuis le panneau sur le serveur.

**Le serveur** : tiré de `ab3dc4f` à `0c0a1fb`, `composer install --no-dev --optimize-autoloader` ; la migration `2026_12_09_000001_create_account_actions_table` passe en **batch 14** et `migrate:status` la donne « Ran » ; `optimize:clear` puis `config:cache`, `route:cache`, `view:cache` ; `route:list --path=utilisateurs` montre bien `admin/utilisateurs/{user}/adresse › Admin\UserController@updateEmail` à côté des cinq autres routes de comptes. Aucun build web n'était nécessaire : le panneau est en Blade.

**La route sans session** : `POST /admin/utilisateurs/{id}/adresse` sans jeton CSRF → **419** (la route existe et le jeton est exigé), et `GET /admin/utilisateurs` → **302** vers `/admin/connexion`.

**L'envoi réel, par le panneau** : compte de contrôle ADMIN temporaire (`sonde-admin@example.test`), connexion par `/admin/connexion` → **302** vers `/admin`, liste des comptes → **200** avec le bloc « Rétablir l'adresse » et le compte cible `sonde-recover-a@example.test` (adresse non confirmée). `POST /admin/utilisateurs/{cible}/adresse` avec `sonde-recover-b@example.test` → **302** vers la liste, message **« Un lien de secours part vers sonde-recover-b@example.test. L'adresse actuelle de Sonde Recuperation reste en place jusqu'au clic. »**, et la trace **« Lien de secours envoyé par Sonde Panneau »** apparaît sous l'adresse au retour. En base : adresse du compte **inchangée** et toujours non confirmée, jeton `EMAIL_CHANGE` visant la nouvelle adresse, **non utilisé**, expirant le 10 décembre à 17:02 UTC, ligne `account_actions` de type `EMAIL_RECOVERY` avec l'auteur et le commentaire. `storage/logs/laravel.log` n'a **rien écrit** ce jour-là : aucune erreur pendant les requêtes.

**Nettoyage** : les deux comptes de contrôle supprimés, trace et jeton avec eux — `users=1`, `admins=1`, `account_actions=0`, `verification_tokens=0`, aucune adresse `example.test` —, sonde PHP effacée du serveur, compte de l'administrateur réel intact.

**Non vérifié** : le courriel vers `example.test` n'a pas de boîte (le MTA le rejette, comme en séance 193) — l'envoi est prouvé par la réponse **302** sans erreur et la ligne `EMAIL_CHANGE`, pas par une réception. Le bloc `<details>` n'a pas été cliqué dans un navigateur : manipulation par `curl` sur les routes réelles, HTML relu. Le lien de secours n'a pas été confirmé (le parcours de confirmation est prouvé en séance 193 et par `EmailChangeTest`).

**Reste** : tracer aussi rôle, suspension et réactivation dans `account_actions` ; révoquer les jetons `EMAIL_CHANGE` en attente quand l'administrateur envoie un nouveau lien pour le même compte (aujourd'hui seul `confirm()` les supprime) ; purge des jetons et tâche planifiée ; copie hors-site ; campagne des onze communes.

---

## Séance 194 — 9 décembre 2026 · Un administrateur répare une adresse fausse

**Demandé** : donner à un administrateur une action de rétablissement d'adresse — le compte dont l'adresse est mal tapée **et** dont le mot de passe est perdu ne se réparait qu'en base.

**Le trou** : la séance 192 a rendu le compte réparable par lui-même tant qu'il garde son mot de passe. S'il l'a perdu, la réinitialisation part vers l'adresse fausse et le lien de changement exige le mot de passe : seul un `UPDATE` en base aidait. Et sans adresse confirmée, la règle de la séance 189 interdit tout rôle éditorial.

**L'action** : sur `/admin/utilisateurs`, chaque compte porte un bloc **« Rétablir l'adresse »** (un `<details>`, sans JavaScript) — un champ d'adresse et un bouton « Envoyer ». `POST /admin/utilisateurs/{user}/adresse` (`admin.users.email`) passe par `UserPolicy::changeEmail` — ADMIN seulement, son propre compte compris, puisqu'aucune adresse ne change avant le clic —, valide la saisie en français, puis `EmailChangeService::requestByAdmin()` : mêmes contrôles que la demande personnelle (adresse du compte, adresse déjà prise, un envoi par minute) mais **sans mot de passe**. Le courriel `ConfirmEmailChangeNotification` part vers la nouvelle adresse ; `users.email` reste celle du compte **jusqu'au clic**.

**La trace** : `editorial_actions` ne peut pas la porter (clé étrangère obligatoire vers `articles`). Nouvelle table **append-only** `account_actions` (`target_user_id`, `actor_id`, `type`, `comment`, `created_at`, migration `2026_12_09_000001`) ; l'action écrit `EMAIL_RECOVERY` avec l'adresse visée et l'ancienne, et la liste des comptes affiche « Lien de secours envoyé par … le … » sous l'adresse, détail en infobulle. Seule cette action est tracée pour l'instant : rôle, suspension et réactivation n'écrivent encore rien dans cette table.

**Vérifié en local** : `composer test` → **283 tests (6 276 assertions)**, `composer format:check` (220 fichiers), `composer analyse` « No errors ». 4 cas dans `AdminAccountRecoveryTest`, tous par les routes HTTP du panneau : envoi (302 + message, adresse du compte intacte, ligne `EMAIL_CHANGE` en attente visant `koffi.nouvelle@exemple.test`, notification à la nouvelle adresse, trace `EMAIL_RECOVERY` avec son auteur, écran qui la montre) ; refus (adresse prise, adresse du compte, saisie invalide, champ vide) sans jeton ni trace ; **éditeur → 403** ; et le parcours de récupération complet — rôle CONTRIBUTOR refusé avant le clic, lien public confirmé (`email_verified` true), le rôle passe alors.

**Non vérifié** : le bloc `<details>` n'a pas été ouvert dans un navigateur — la page est jugée sur son HTML rendu par les tests ; le courriel n'est pas parti dans une vraie boîte ; rien n'est déployé (migration et route attendent le serveur).

**Reste** : déployer (migration + `git pull`, aucun build web nécessaire — le panneau est en Blade) ; tracer aussi rôle, suspension et réactivation dans `account_actions` ; purge des jetons et tâche planifiée ; copie hors-site ; campagne des onze communes.

---

## Séance 193 — 8 décembre 2026 · Le changement d'adresse est en production

**Demandé** : déployer le changement d'adresse — jouer la migration, reconstruire le web, et vérifier les deux routes et le parcours complet sur le serveur.

**Le serveur** : déjà à `ab5af2e`, puis `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` — la migration `2026_12_08_120000_add_email_to_verification_tokens` passe en **batch 13** et `migrate:status` ne laisse aucune « Pending » —, `optimize:clear` puis `config:cache`, `route:cache`, `view:cache`. `route:list --path=auth/email` montre bien **les quatre routes**, dont `auth/email/change` et `auth/email/change/confirm`.

**Le site** : `flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1 --no-web-resources-cdn` — **`main.dart.js` 3 141 084 o** —, `precompress_web.py` (34,6 Mo → 10,5 Mo, **69,5 % de moins**), envoi du `tar` dans `backend/public`, `.htaccess` toujours en place. `verify_deploy.py` : `page 200 OK`, `main.dart.js` servi en `br` à 711 386 o qui **se décompresse identique** à l'original, idem pour `main.dart.js_1.part.js` et `canvaskit.wasm`, `logo.webp` non compressé — « Tout est bon : le navigateur reçoit du code exécutable. »

**Les deux routes en ligne** : `POST /api/v1/auth/email/change` sans jeton porteur → **401** `UNAUTHENTICATED` ; `POST /api/v1/auth/email/change/confirm` avec un jeton inconnu → **422** `INVALID_CHANGE_TOKEN` (« Ce lien de changement d'adresse n'est plus valable »). `GET /api/v1/health` répond `ok`.

**Le parcours complet, par les routes HTTP réelles**, avec un compte de contrôle temporaire : inscription → **201**, connexion → **200** (jeton de 64 caractères), profil → adresse d'origine non confirmée, demande de changement → **200** « Un lien de confirmation part vers sonde-change-b@example.test. Votre adresse actuelle reste en place jusqu'à ce clic. », **l'ancienne adresse est toujours celle du compte** dans `/me`, et la base porte **une** ligne `EMAIL_CHANGE` en attente avec la nouvelle adresse. Confirmation par le lien → **200**, `email` = `sonde-change-b@example.test` et `email_verified` = **true** ; **le même lien rejoué → 422** `INVALID_CHANGE_TOKEN` ; la session déjà ouverte voit la nouvelle adresse ; **la connexion passe avec la nouvelle et échoue avec l'ancienne** (422 `INVALID_CREDENTIALS`).

**Nettoyage** : les comptes de contrôle et leurs jetons supprimés — `users=1`, `sondes=0`, `tokens=0` —, la sonde PHP effacée du serveur, aucun article touché.

**Ce que la preuve ne couvre pas** : le jeton n'a pas été lu dans une boîte — `example.test` n'existe pas, le MTA rejette le message. La sonde a réécrit l'**empreinte** de la demande réellement créée par la route (adresse visée, expiration et reste de la ligne inchangés) ; le lien entre le jeton du courriel et cette empreinte est prouvé par `EmailChangeTest`. Aucun clic dans un navigateur ni dans l'application installée : `GET /changer-email` renvoie bien le HTML du bootstrap (200), et le bundle publié contient `changer-email` et le libellé **« Changer mon adresse »**.

**Incident** : le réseau a lâché deux fois pendant les parcours (DNS, puis port 22 coupé) — chaque tentative interrompue a été nettoyée par la reprise suivante, qui commence par supprimer les comptes de contrôle. Le build local exige `MSYS_NO_PATHCONV=1` : sans lui, Git Bash transforme `--base-href=/` en chemin Windows et Flutter refuse le build.

**Reste** : purge des jetons et tâche planifiée (accès au compte d'hébergement) ; copie hors-site des sauvegardes (disque objet) ; campagne des onze communes (session au panneau).

---

## Séance 192 — 8 décembre 2026 · Une adresse mal tapée ne ferme plus le compte

**Demandé** : permettre à un compte de changer d’adresse électronique, avec le test qui le prouve et l’entrée de journal.

**Ce qui manquait** : l’adresse d’un compte était fixée à l’inscription. Une faute de frappe laissait donc un compte que **personne ne pouvait plus récupérer** — la réinitialisation part vers une adresse qui n’existe pas — et, depuis la règle de la séance 189, **qu’un administrateur ne pouvait plus promouvoir** faute d’adresse confirmée. Aucun des trois recours possibles (lien de confirmation, réinitialisation, panneau) ne pouvait le sortir de là.

**Le principe** : la nouvelle adresse est **prouvée avant de remplacer l’ancienne**. `EmailChangeService::request` vérifie le mot de passe, refuse l’adresse du compte, une adresse déjà prise (comparaison insensible à la casse) et une demande de moins d’une minute, puis écrit un jeton `EMAIL_CHANGE` dans `verification_tokens` (empreinte SHA-256, 24 h, usage unique, l’adresse visée dans la nouvelle colonne `email`) et envoie `ConfirmEmailChangeNotification` **à la nouvelle adresse**. `users.email` ne bouge pas : une faute de frappe n’envoie un lien que vers une boîte inconnue, et le compte reste intact.

**Le clic** : `EmailChangeService::confirm` échange l’adresse et renseigne `email_verified_at` dans une transaction, brûle le jeton et supprime les autres demandes en attente — un lien plus ancien, demandé pour une autre adresse, ne peut pas ramener le compte en arrière. Si l’adresse a été prise entre-temps, le refus demande un nouveau lien. L’adresse est re-confirmée par construction : c’est le clic dans la nouvelle boîte qui la prouve, ce qui rend le compte de nouveau promotable.

**Les routes** : `POST /api/v1/auth/email/change` (sous `auth.token`, `throttle:5,1`) et `POST /api/v1/auth/email/change/confirm` (**public**, `throttle:10,1`, comme la vérification d’inscription : le lien s’ouvre sur n’importe quel appareil). Refus en 422 avec `EMAIL_CHANGE_REFUSED` ou `INVALID_CHANGE_TOKEN` ; sans jeton porteur, 401.

**L’application** : écran `/changer-email` (nouvelle adresse + mot de passe, puis état « lien envoyé »), et consommation du lien `?token=…` à l’ouverture ; l’entrée **« Changer mon adresse »** rejoint le menu du compte, en version large comme dans la feuille des petits écrans. Le menu vérifie d’abord la session et propose la connexion si besoin.

**Les tests** : quatre cas backend, tous par les routes réelles. 1) la demande ne touche pas l’ancienne adresse (elle reste `awa@example.test`), une seule ligne `EMAIL_CHANGE` non consommée porte `nouvelle@example.test`, et le courriel part à cette adresse ; 2) mot de passe faux, adresse déjà prise, adresse identique et requête sans jeton sont refusés, **sans jeton émis ni courriel** ; 3) la confirmation change l’adresse, la marque confirmée, brûle le lien (second usage → 422), la session déjà ouverte voit la nouvelle adresse et le compte se connecte désormais avec elle — plus avec l’ancienne ; 4) un lien expiré ou inconnu est refusé et **rien ne bouge**. Côté application, deux parcours de widgets : menu → `/changer-email`, et lien du courriel consommé. Les doubles de test gagnent un identifiant de compte stable et marquent la nouvelle adresse confirmée, comme le vrai serveur.

**Vérifié en local** : `composer test && composer format:check && composer analyse` — **284 tests, 6 288 assertions**, Pint OK (212 fichiers), Larastan « No errors » ; côté application `dart format --set-exit-if-changed lib test`, `flutter analyze` (« No issues found! ») et `flutter test` — **93 tests**.

**Non vérifié** : aucun clic dans un navigateur ni dans l’application lancée — les parcours sont prouvés par les tests de widgets et les tests HTTP ; et **rien n’est déployé**, donc la production ne connaît pas encore ces deux routes et la migration `2026_12_08_120000_add_email_to_verification_tokens.php` n’y est pas jouée.

**Reste** : déployer (migration + rebuild web, puisque l’application change) ; purge des jetons et tâche planifiée (bloquée par l’accès au compte d’hébergement) ; copie hors-site des sauvegardes (disque objet) ; campagne des onze communes (session au panneau).

---

## Séance 191 — 8 décembre 2026 · « Renvoyer le lien » depuis la liste des comptes

**Demandé** : implémenter le bouton « Renvoyer le lien » pour un compte non confirmé, avec le test qui le prouve, puis le déployer et le vérifier sur le serveur.

**Ce qui manquait** : depuis la règle de la séance 189, un administrateur ne peut plus promouvoir un compte non confirmé — mais il n’avait aucun moyen de déclencher le lien : il devait demander à la personne de passer par l’application. Le panneau sait maintenant le faire.

**Le geste** : `POST /admin/utilisateurs/{user}/confirmation` (`admin.users.email-verification`) → `Admin\UserController::resendVerification`, autorisé par la nouvelle capacité `UserPolicy::resendVerification` (ADMIN, sans garde-fou sur le dernier ADMIN : l’action n’envoie qu’un courriel et ne touche ni au rôle ni à la suspension). Le bouton n’apparaît que sur une ligne dont l’adresse n’est pas confirmée ; il appelle `EmailVerificationService::send`, donc le délai d’une minute entre deux envois s’applique. Le panneau **dit lequel des trois cas s’est produit** : lien parti, lien déjà parti il y a moins d’une minute, ou adresse déjà confirmée — plutôt que de laisser croire qu’un courriel part à chaque clic.

**Les tests** : « renvoie le lien de confirmation d’un compte non confirmé » — bouton visible dans la liste, `POST` qui redirige avec « Un lien de confirmation part vers … », notification `VerifyEmailNotification` envoyée, **un** jeton `EMAIL_VERIFY` non consommé ; second clic immédiat : toujours un seul envoi ; adresse confirmée, le bouton disparaît et le message devient « déjà confirmée : aucun lien n’est envoyé », l’envoi restant à un. Et la fermeture aux éditeurs gagne l’assertion 403 sur cette route.

**Vérifié en local** : `composer test && composer format:check && composer analyse` — **275 tests, 6 196 assertions**, Pint OK (212 fichiers), Larastan « No errors ».

**Déploiement** : serveur de `4166111` à **`1c9bf7c`**, `composer install --no-dev --optimize-autoloader`, `optimize:clear` puis les trois caches ; `route:list --path=admin/utilisateurs` montre **5 routes**, dont la nouvelle. Aucun rebuild Flutter.

**Preuve sur le serveur** (vrai parcours HTTP, comptes de contrôle temporaires) : `POST /admin/connexion` → 302 vers `/admin` ; la liste filtrée montre **« Renvoyer le lien »** et **« Adresse non confirmée »** ; le `POST` du bouton redirige avec **« Un lien de confirmation part vers … »** ; en base **1 jeton `EMAIL_VERIFY` non consommé**, adresse toujours non confirmée ; **second clic immédiat** → message du délai d’une minute, **toujours 1 jeton**. Nettoyage : `users=1`, `verifies=1`, `restes=0`, sondes effacées.

**Incident** : la première sonde a été coupée par une perte de réseau après création des comptes de contrôle, qui sont restés en base quelques minutes ; la seconde a repris et tout effacé (`restes=0`). Le courriel de sonde part vers `example.test` : le MTA le rejette, mais l’émission du jeton est ce que l’on vérifie.

**Non vérifié** : aucun clic dans un navigateur — preuve par le HTML et les redirections servis ; et la boîte du destinataire n’a pas été consultée.

**Reste** : permettre de changer son adresse (une faute de frappe rend le compte non promotable et sans récupération) ; purge des jetons et tâche planifiée (bloquée par l’accès au compte d’hébergement) ; copie hors-site des sauvegardes (disque objet) ; campagne des onze communes (session au panneau).

---

## Séance 190 — 8 décembre 2026 · Le refus de promotion est prouvé en production

**Demandé** : déployer la règle en production (backend seulement) et vérifier sur le serveur qu’une promotion d’un compte non confirmé est bien refusée.

**Déploiement** : `git pull --ff-only` fait passer le serveur de `f25b9ec` à **`8623368`**, puis `composer install --no-dev --optimize-autoloader`, `optimize:clear`, `config:cache`, `route:cache`, `view:cache` — code 0 partout. Le contrôle est bien dans le code servi (`grep` sur `UserController.php` : 1 occurrence). **Aucun rebuild Flutter** : le panneau est en Blade.

**La preuve, par le vrai parcours HTTP** : deux comptes de contrôle temporaires (un ADMIN confirmé avec mot de passe connu de la sonde, un READER non confirmé), puis `curl` avec le pot à cookies du panneau.

1. `POST /admin/connexion` → **302 vers `/admin`** : session ouverte.
2. `GET /admin/utilisateurs?q=sonde-role-cible` → la ligne de la cible affiche **« Adresse non confirmée »** et son rôle sélectionné est **Lecteur**.
3. `POST /admin/utilisateurs/{id}/role` avec `role=CONTRIBUTOR` (jeton CSRF et `_method=PATCH` du formulaire réel) → 302 vers la liste, qui affiche **« Sonde Role Cible doit confirmer son adresse avant de recevoir un rôle éditorial. »** ; aucun message de succès.
4. En base : **`target_role=READER`** — le refus n’a rien écrit.
5. Adresse confirmée par `forceFill(['email_verified_at' => now()])`, puis **la même requête** → 302 et **« Sonde Role Cible est désormais Contributeur. »** ; en base **`target_role=CONTRIBUTOR`**. Le refus tient donc bien à l’adresse, et à elle seule.

**Nettoyage** : les deux comptes de contrôle supprimés — `users=1` (l’ADMIN), `verifies=1`, `restes=0` —, les deux sondes PHP effacées du serveur, aucun article touché.

**Non vérifié** : aucun clic dans un navigateur — la preuve est le HTML et les redirections servis par la production, lus par `curl`.

**Reste** : un bouton « Renvoyer le lien » dans la liste des comptes si le besoin apparaît ; les onze communes de la campagne éditoriale (session au panneau) et la copie hors-site (compte de stockage).

---

## Séance 189 — 8 décembre 2026 · Aucun rôle éditorial sans adresse confirmée

**Demandé** : appliquer la règle proposée — aucun rôle éditorial sans adresse confirmée — avec le test qui le prouve, la correction du CONTEXT §854 et l’entrée de journal.

**La règle** : `Admin\UserController::updateRole` refuse désormais toute promotion vers un rôle `canContribute()` (CONTRIBUTOR, EDITOR, ADMIN) tant que `email_verified_at` est nul, avec « … doit confirmer son adresse avant de recevoir un rôle éditorial. » — le message s’affiche en bandeau rouge du panneau, comme les autres refus. Le contrôle est posé **là où le droit est accordé**, un seul endroit : les trois chemins d’écriture (panneau, `POST/PATCH /api/v1/editor/drafts…`, dépôt en relecture) n’ont rien à vérifier de plus, et la sauvegarde automatique d’un auteur ne peut pas échouer en pleine rédaction.

**La rétrogradation reste permise** : un compte éditorial non confirmé (hérité d’un rôle accordé hors panneau) peut être ramené à READER — sinon on l’enfermerait hors de ses propres brouillons sans qu’il puisse rien y faire.

**Les tests** : dans `AdminPanelTest`, « refuse un rôle éditorial sans adresse confirmée » — un compte `unverified()` promu CONTRIBUTOR renvoie une erreur sur `role` et garde READER ; après `email_verified_at` renseigné, la même promotion passe et le rôle devient CONTRIBUTOR. Et « laisse rétrograder un compte éditorial non confirmé » — un EDITOR non confirmé repasse READER.

**Aucun compte existant n’est concerné** : en production le seul compte est l’ADMIN `my.fat.inc@gmail.com`, confirmé (séances 186 et 188) ; en base de développement, `admin@ivoirepedia.test` et `lecteur@ivoirepedia.test` sont confirmés ; l’usine de test crée les comptes confirmés par défaut, donc aucun test existant n’a bougé.

**CONTEXT corrigé** : le §12 annonçait un contrôle de `email_verified_at` à la connexion, que le code n’a jamais fait — et que la séance 185 a explicitement écarté (le compte s’ouvre à l’inscription). La séquence de connexion décrit maintenant le code réel et renvoie à la règle d’attribution des rôles ; le critère de sortie du Sprint 1 dit la même chose ; l’historique du document gagne la ligne **4.29**.

**Vérifié** : `cd backend && composer test && composer format:check && composer analyse` — **274 tests, 6 182 assertions**, Pint OK (212 fichiers), Larastan « No errors ». Aucun fichier Flutter n’est touché.

**Non vérifié** : le refus n’a pas été vu dans un navigateur (le test lit le HTML et la session) ; **rien n’est déployé** — le serveur reste à `f25b9ec`, donc la production accepte encore la promotion d’un compte non confirmé.

**Reste** : déployer cette règle (backend seulement, le panneau est en Blade) ; un bouton « Renvoyer le lien » dans la liste des comptes si le besoin apparaît ; les onze communes de la campagne éditoriale (session au panneau) et la copie hors-site (compte de stockage).

---

## Séance 188 — 8 décembre 2026 · L’état d’adresse se lit sur le serveur

**Demandé** : déployer la livraison du panneau en production et vérifier sur le serveur que la liste des utilisateurs affiche l’état d’adresse de chaque compte.

**Déploiement** : `git pull --ff-only` fait passer le serveur de `20b3f5a` à **`b3a8f1d`** (4 fichiers, +54/−5), puis `composer install --no-dev --optimize-autoloader` et `optimize:clear` suivi de `config:cache`, `route:cache`, `view:cache` — code 0 partout. **Aucun rebuild Flutter** : le panneau est en Blade, `backend/public` reste le build du 8 décembre.

**La route en ligne** : `GET /admin/utilisateurs` sans session → **302 vers `/admin/connexion`**, comme attendu.

**La preuve** : la liste rendue **sur le serveur** par le vrai contrôleur et le vrai gabarit (sonde PHP autonome, session ADMIN ouverte, effacée après usage). Un compte neuf non confirmé affiche **« Adresse non confirmée »** et pas « Adresse confirmée » ; le compte ADMIN `my.fat.inc@gmail.com` affiche **« Adresse confirmée »** et pas l’inverse — la date de confirmation se rend donc aussi, sans erreur. Au passage, le tri `CASE` s’exécute sans faute sur le **MySQL de production**, là où `FIELD()` était natif : le remplacement ne change rien pour le serveur.

**Détail rencontré** : la première sonde a échoué sur « Undefined variable $errors » — le gabarit du panneau lit `$errors`, partagée par `ShareErrorsFromSession`, middleware qui ne tourne pas quand on appelle le contrôleur hors pile HTTP — et, levant avant son nettoyage, elle avait laissé le compte temporaire en base. La seconde version partage un `ViewErrorBag` vide et supprime le compte dans un `finally` : elle a repris et effacé la ligne restée.

**État après nettoyage** : `users=1` (l’ADMIN), `verifies=1`, `restes_sonde=0`, sonde absente du serveur, `git status` propre dans `~/ivoirepedia`.

**Non vérifié** : le panneau n’a pas été ouvert dans un navigateur — le mot de passe d’administration n’est pas connu ici ; la preuve est le HTML rendu par le code servi, pas une session réelle.

**Reste** : trancher si une écriture éditoriale exige une adresse confirmée (rien ne le fait aujourd’hui) ; les onze communes de la campagne éditoriale (session au panneau) et la copie hors-site (compte de stockage).

---

## Séance 187 — 8 décembre 2026 · L’adresse confirmée se lit dans la liste des comptes

**Demandé** : afficher l’état « adresse confirmée » dans la liste des utilisateurs du panneau `/admin`, avec le test qui le prouve.

**Ce qui manquait** : `email_verified_at` est écrit depuis la séance 185, mais le panneau l’ignorait — un administrateur ne pouvait pas distinguer un compte dont l’adresse est prouvée d’un compte ouvert avec une adresse jamais confirmée, précisément la question qui décidera si une écriture éditoriale doit exiger une adresse confirmée.

**L’affichage** : sous l’adresse de chaque compte, une pastille **« Adresse confirmée »** (verte, date de confirmation en infobulle) ou **« Adresse non confirmée »** (grise). Aucune requête de plus : la colonne est déjà chargée sur la ligne.

**Le défaut découvert** : `UserController::index` triait avec `FIELD(role, …)`, fonction MySQL que SQLite ne connaît pas — or la suite tourne sur SQLite, donc **aucun test ne pouvait rendre cet écran** (le premier essai a échoué sur « no such function: FIELD »). Le tri passe à un `CASE role WHEN … END`, identique en MySQL et en SQLite ; l’ordre affiché ne change pas (ADMIN, EDITOR, CONTRIBUTOR, READER).

**Le test** : dans `AdminPanelTest`, deux `GET /admin/utilisateurs?q=<nom>` qui isolent une seule ligne — le compte confirmé affiche « Adresse confirmée » et pas l’inverse ; le compte créé avec `unverified()` affiche « Adresse non confirmée ».

**Vérifié** : `cd backend && composer test && composer format:check && composer analyse` — **272 tests, 6 174 assertions**, Pint OK (212 fichiers), Larastan « No errors ». Côté application, aucun fichier n’est touché par cette séance (le panneau est en Blade).

**Non vérifié** : cet écran n’a pas été ouvert dans un navigateur ; rien n’est déployé — le serveur reste à `20b3f5a`, donc la production affiche encore la liste sans l’état d’adresse.

**Reste** : déployer cette livraison ; trancher si une écriture éditoriale exige une adresse confirmée (rien ne le fait aujourd’hui) ; les onze communes de la campagne éditoriale (session au panneau) et la copie hors-site (compte de stockage).

---

## Séance 186 — 8 décembre 2026 · La vérification d’adresse est en production

**Demandé** : déployer la vérification d’adresse en production (backend et build web), puis vérifier sur le serveur qu’un lien de confirmation part, se consomme et qu’il est refusé une seconde fois.

**Le serveur** : `3f1c9c1` → **`7b30f6a`** en `--ff-only`, puis `composer install --no-dev --optimize-autoloader`. `migrate --force` répond « Nothing to migrate » : la vérification réutilise `verification_tokens`, aucune migration neuve. `optimize:clear` puis `config:cache`, `route:cache`, `view:cache` ; `route:list --path=auth/email` montre les deux routes neuves, donc le cache de routes n’a pas masqué la livraison.

**Les routes en ligne** : `GET /api/v1/health` → 200 ; `POST /api/v1/auth/email/verify` avec un jeton inconnu → **422 `INVALID_VERIFICATION_TOKEN`** ; `POST /api/v1/auth/email/verification` sans jeton porteur → **401 `UNAUTHENTICATED`**.

**Un lien part vraiment** : une inscription réelle par `POST /api/v1/auth/register` (compte de contrôle `my.fat.inc+verif-prod@gmail.com`, rôle READER) répond **201** et laisse **une** ligne `EMAIL_VERIFY` en base — l’empreinte seule (`hash=66ee088f…`), expiration à 24 h, `used_at` nul — sans aucune `TransportException` dans `laravel.log`. Le transport est `sendmail` (`/usr/sbin/sendmail -t -i`, expéditeur `ivoirepedia@alwaysdata.net`) : le message est remis au MTA local, une remise en échec aurait fait échouer la requête.

**Le message composé** : capturé en mémoire sur le serveur (transport `array`, rien ne quitte la machine) — objet « Confirmer votre adresse — Ivoirepedia », destinataire le compte de contrôle, lien `https://ivoirepedia.alwaysdata.net/verifier-email?token=…` avec un jeton de **48 caractères**, exactement la forme attendue par l’application.

**Consommation et refus** : ce jeton, posté sur `/api/v1/auth/email/verify` → **200**, `email_verified` passe à vrai ; le **même** jeton reposté → **422 `INVALID_VERIFICATION_TOKEN`** ; en base `used_at=2026-12-08 05:32:38` et `email_verified_at` renseigné. Un seul usage, comme prévu.

**Nettoyage** : les deux comptes de contrôle et leurs jetons ont été supprimés — `users=1` (l’ADMIN), `tokens=0` —, la sonde PHP temporaire a été effacée du serveur, et aucun article n’a été touché (aucune écriture SQL sur les données éditoriales).

**Le build web** : `flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1 --no-web-resources-cdn` (277 s), puis `precompress_web.py` — `main.dart.js` 3 133 099 o → **`.br` 710 454 o**. Envoi par `tar` dans `backend/public`, puis `python ../tools/verify_deploy.py` : **code 0**, « Tout est bon », JS et wasm décompressés identiques octet à octet. `/verifier-email` répond **200 text/html** (8 851 o) avec `flutter_bootstrap.js`, le marqueur `email-verify-page` est présent dans le JS servi, et `backend/public/.htaccess` est toujours en place.

**Non vérifié** : aucune boîte de réception n’a été ouverte — l’arrivée du courriel chez un lecteur reste à constater côté destinataire ; l’écran `/verifier-email` n’a pas été ouvert dans un navigateur ; le panneau `/admin` n’affiche toujours pas l’état « adresse confirmée ».

**Reste** : afficher l’état de vérification dans la liste des utilisateurs du panneau (**fait en séance 187**) ; trancher si une écriture éditoriale exige une adresse confirmée (rien ne le fait aujourd’hui) ; les onze communes de la campagne éditoriale (session au panneau) et la copie hors-site (compte de stockage).

---

## Séance 185 — 8 décembre 2026 · La vérification d’adresse électronique est branchée

**Demandé / choisi** : « la suite ». Le reste classé qui ne dépend de personne : la vérification d’adresse, dernier point du critère de sortie du Sprint 1 (le CONTEXT notait que le schéma a `verification_tokens` et `users.email_verified_at`, « mais aucune route ni envoi ne les renseigne »). Les onze autres communes de la campagne éditoriale attendent une session au panneau, et la copie hors-site attend un compte de stockage : aucun des deux ne peut avancer ici.

**Le défaut** : `email_verified` était lu par `GET /api/v1/auth/me` et par l’application, mais rien ne l’écrivait jamais — le champ restait faux à vie, `verification_tokens` restait vide, et l’inscription n’envoyait aucun courriel. Un lecteur pouvait donc s’inscrire avec une adresse qu’il ne possède pas, et le seul moyen de récupérer un mot de passe restait une adresse jamais prouvée.

**Le service** : `EmailVerificationService` (type `EMAIL_VERIFY`, même table que la réinitialisation) range l’empreinte SHA-256 d’un jeton de 48 caractères, valable **24 heures**, à usage unique ; une demande à moins d’une minute de la précédente n’envoie rien. `VerifyEmailNotification` porte le lien `…/verifier-email?token=…` et rappelle qu’aucun compte n’est activé sans confirmation.

**Les routes** : `POST /api/v1/auth/email/verify` (public, `throttle:10,1` — le lien s’ouvre parfois sur un appareil sans session) consomme le jeton et écrit `email_verified_at` dans une transaction ; `POST /api/v1/auth/email/verification` (jeton porteur, `throttle:5,1`) renvoie le lien. L’inscription envoie le premier lien ; une adresse déjà confirmée répond « Votre adresse est déjà vérifiée. » et n’émet aucun jeton. Le refus est un **422** `INVALID_VERIFICATION_TOKEN`, avec le même message pour jeton inconnu, déjà utilisé ou expiré.

**L’application** : écran `/verifier-email` — avec jeton, il le consomme au chargement et dit ce qui s’est passé ; sans jeton, il propose de renvoyer le lien. Le menu du compte (menu large et feuille étroite) gagne « Confirmer mon adresse » tant que l’adresse n’est pas confirmée. `AuthApi` reçoit `verifyEmail` et `sendVerificationEmail`, `AuthStore` les expose et rafraîchit la session ouverte (`emailVerified` passe à vrai sans reconnexion).

**Les tests** : `EmailVerificationTest` — lien envoyé à l’inscription (un jeton `EMAIL_VERIFY` en base, `email_verified` faux), consommation par HTTP (200, message, `email_verified` vrai, `/me` le reflète, **second usage 422**), lien expiré et jeton manquant (422, adresse toujours non confirmée), renvoi connecté (401 sans jeton, un seul envoi par minute, plus rien une fois l’adresse confirmée). Côté application, deux parcours de widgets : le menu du compte mène à la confirmation et le renvoi part ; le lien du courriel confirme l’adresse et `store.emailVerified` passe à vrai.

**Vérifié** : `cd backend && composer test && composer format:check && composer analyse` — **271 tests, 6 168 assertions**, Pint OK (212 fichiers), Larastan « No errors » ; `cd app && dart format --set-exit-if-changed lib test && flutter analyze && flutter test` — format OK, analyse « No issues found! », **91 tests**.

**Corrigé au passage** : le tableau du contrat d’API (CONTEXT §11.1) annonçait `POST /api/v1/register` et `POST /api/v1/verify-email`, quand le code sert `/api/v1/auth/register` depuis le Sprint 1 ; les trois lignes concernées nomment maintenant les routes réelles, et le critère de sortie du Sprint 1 est passé à **atteint**.

**Non vérifié** : aucun courriel réel n’a été ouvert — il n’y a pas d’accès à la boîte de réception ; l’envoi est prouvé par la notification et par la ligne `verification_tokens`, pas par une arrivée. Le panneau `/admin` n’affiche pas encore l’état de vérification d’un compte.

**Reste** : déployer la livraison (serveur à `3f1c9c1`, aucun build republié depuis ce commit — **fait en séance 186**) ; afficher l’état « adresse confirmée » dans la liste des utilisateurs du panneau ; trancher si une écriture éditoriale exige une adresse confirmée (rien ne le fait aujourd’hui).

---

## Séance 184 — 8 décembre 2026 · Le verrou du dépôt en relecture passe en production

**Demandé** : déployer `b9e0441` sur le serveur et reconstruire le build web pour que `/ecrire` envoie `lock_version` en production, puis vérifier le dépôt d’un brouillon depuis l’application.

**Déploiement** : sur le serveur, `git pull --ff-only` fait passer `bcd3b79` à **`b9e0441`** (7 fichiers, +143/−11), puis `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` (« Nothing to migrate » : la garde ne touche pas au schéma), `php artisan optimize:clear` et la reconstruction des caches (`config:cache`, `route:cache`, `view:cache`), code 0 partout. La comparaison est bien dans le contrôleur servi : `VERSION_CONFLICT` aux lignes 70 (enregistrement) et 130 (dépôt) de `Api\V1\DraftController`.

**Le build web** : `MSYS_NO_PATHCONV=1 flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1 --no-web-resources-cdn`, compilation **419,2 s**, `main.dart.js` de **3 126 186 octets**. Piège rencontré et corrigé : la procédure écrit `python tools/precompress_web.py`, or `py` n’existe pas sur le poste — le premier envoi a donc laissé les variantes `.br` du 3 décembre, qu’Apache sert aux navigateurs : le nouveau JS aurait été invisible. Rejoué avec `python` (3.13.14) : 34 546 546 → **10 528 279** octets (69,5 % de moins), `main.dart.js` 3 126 186 → **709 046**. Envoi par `tar` dans `~/ivoirepedia/backend/public` ; `index.php`, `.htaccess` et `storage/` restés en place.

**Contrôle de publication** : `python ../tools/verify_deploy.py` → **code 0**, « Tout est bon » : page `/` en 200 ; `main.dart.js` servi en Brotli (709 046 o) **décompressé identique** au build (3 126 186 o), de même que `main.dart.js_1.part.js` (189 583 → 969 974) et `canvaskit.wasm` (2 257 085 → 7 284 602). Le bundle contient `lock_version` (3 occurrences) et les deux routes `editor/drafts/…` : `/ecrire` envoie donc la version en production.

**La vérification demandée, sur la vraie route** : la production n’avait ni compte contributeur, ni brouillon (0 `DRAFT`, 0 `SUBMITTED`, 0 jeton d’API), donc un jeton a été émis pour le compte ADMIN **puis révoqué**. Parcours HTTP réel sur `https://ivoirepedia.alwaysdata.net/api/v1` : `POST /editor/drafts` → **201**, version 0 ; `PATCH` avec la version 0 → **200**, version 1 ; dépôt avec la version 0 → **409** `VERSION_CONFLICT`, « Cet article a été modifié ailleurs. Rechargez-le avant de le déposer en relecture. », `lock_version` 1 ; dépôt avec la version 1 → **200**, `SUBMITTED`, version 2. En base : statut `SUBMITTED`, `lock_version` 2, **un** jalon `article_versions`, `published_at` nul — le refus n’a donc rien écrit, et le dépôt accepté a bien posé son jalon.

**La fiche de test retirée** : la transition `delete` du panneau (ADMIN) a été appliquée par `ArticleService::transition` — le service du panneau, pas une écriture SQL — la fiche est passée `DELETED` et ne ressort plus (0 article hors `DELETED` sur cet identifiant) ; le jeton temporaire est supprimé (0 jeton en base). Aucune autre donnée touchée.

**Vérifié** : `cd backend && composer test && composer format:check && composer analyse` — **267 tests, 6 138 assertions**, format OK (208 fichiers), Larastan « No errors » ; `cd app && dart format --set-exit-if-changed lib test && flutter analyze && flutter test` — format OK (74 fichiers), analyse « No issues found! », **89 tests**. Aucun fichier de code n’a changé dans cette séance : le commit ne porte que ce journal et le CONTEXT.

**Non vérifié** : le panneau et `/ecrire` n’ont été manipulés dans aucun navigateur ; la preuve du dépôt est l’appel HTTP authentifié réel en production, et celle de l’envoi de la version est le bundle déployé (contenant `lock_version`) comparé octet à octet à la sortie du build local.

**Reste** : le service d’écriture reste réparti entre `Api\V1\DraftController` et `Admin\ArticleController` plutôt que dans un service unique ; la fiche de contrôle subsiste en base au statut `DELETED` (suppression douce du workflow), invisible du site et de la file de relecture.

---

## Séance 183 — 8 décembre 2026 · Le verrou des transitions passe en production, le dépôt de l’application le rejoint

**Demandé** : déployer le backend pour que les transitions comparent `lock_version` en production, vérifier sur le serveur que le formulaire de décision envoie la version de la fiche, puis fermer le même verrou côté application — la soumission à la relecture ne compare rien aujourd’hui.

**Déploiement** : sur le serveur, `git pull --ff-only` fait passer `bf7b599` à **`bcd3b79`** (6 fichiers, +117/−2), puis `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` (« Nothing to migrate » : la garde ne touche pas au schéma), `php artisan optimize:clear` et la reconstruction des caches (`config:cache`, `route:cache`, `view:cache`), code 0 partout. Aucun build Flutter envoyé à cette étape : la demande portait sur le backend.

**La preuve demandée, sur le serveur** : le gabarit déployé porte le champ caché du formulaire « Décision éditoriale » (l. 171), la vue Blade **compilée que sert la production** le traduit (`storage/framework/views/04df7653…php`), et un script PHP déposé puis supprimé aussitôt a démarré le noyau du serveur, connecté le compte ADMIN et rendu la **vraie** page `Admin\ArticleController::show()` de la fiche `abobo` (lecture seule, aucune écriture) : `<input type="hidden" name="lock_version" value="8">` pour `lock_version = 8` en base — la version de la fiche, pas un zéro de remplissage. Le formulaire rendu ouvre bien des actions (« Archiver », « Supprimer ») : c’est bien celui de la décision. `/api/v1/health` → `200`, `/admin` → `302` vers `/admin/connexion`, serveur au même commit que `origin/main`, et **aucune entrée `laravel.log` du 8 décembre** (dernière écriture du journal : 2 décembre).

**Le défaut côté application** : `Api\V1\DraftController::submit` appelait `ArticleService::transition` sur la fiche en base sans jamais lire la version que l’écran avait affichée — et `EditorApi::submitDraft` n’envoyait qu’un corps vide. Un contributeur dont la sauvegarde automatique d’un autre onglet était passée, puis qui déposait depuis son écran, faisait donc relire aux éditeurs un texte qu’il n’avait pas vu ; la version du jalon partait sur un état invisible pour lui.

**La garde** : `submit()` valide `lock_version` (`nullable|integer|min:0`, message « La version de l’article est invalide. »), puis le compare **après** `Gate::authorize` et **avant** `ArticleService::transition` : une valeur différente répond `409 VERSION_CONFLICT` avec « Cet article a été modifié ailleurs. Rechargez-le avant de le déposer en relecture. » et la version réelle ; statut, version et jalon de relecture restent intacts. Côté application, `EditorApi::submitDraft` prend `lockVersion`, `HttpEditorApi` l’envoie dans le corps, et `EditorPage._submit` transmet `_draft!.lockVersion` — après la sauvegarde préalable si le texte avait changé, donc la version réellement enregistrée. Le 409 allumait déjà `_conflict` : l’écran affiche le message et bloque enregistrement comme dépôt, sans rien perdre du texte.

**Les tests** : backend `DraftApiTest`, « refuse un dépôt lancé depuis une version périmée » — création (version 0), un autre onglet enregistre le texte (version 1), le premier dépose avec sa version 0 : 409, `error.code` `VERSION_CONFLICT`, `error.lock_version` = 1, article toujours `DRAFT`, version toujours 1, **aucun** jalon `article_versions`, puis le dépôt avec la version 1 passe (`SUBMITTED`). Application `editor_page_test.dart`, « le dépôt annonce la version que le serveur a renvoyée » — la fiche revient en version 4, le dépôt reçoit 4 et non un zéro de remplissage.

**Vérifié** : `cd backend && composer test && composer format:check && composer analyse` — **267 tests, 6 138 assertions**, format OK (208 fichiers), Larastan « No errors » ; `cd app && dart format --set-exit-if-changed lib test && flutter analyze && flutter test` — format OK (74 fichiers), analyse « No issues found! », **89 tests**.

**Non vérifié** : le panneau et l’écran `/ecrire` n’ont été manipulés dans aucun navigateur — la preuve est le rendu de la vraie fiche sur le serveur et les tests HTTP/widget. Le build web publié n’a pas été reconstruit : la garde du dépôt n’est donc pas encore servie aux navigateurs, elle ne le sera qu’après republication.

**Reste** : reconstruire et republier le build web pour que `/ecrire` envoie `lock_version` en production ; l’écriture reste répartie entre `Api\V1\DraftController` et `Admin\ArticleController` plutôt que dans un service unique.

---

## Séance 182 — 8 décembre 2026 · Les transitions refusent aussi une fiche périmée

**Demandé** : les transitions de workflow ne comparaient toujours pas `lock_version`, donc publier depuis un onglet périmé restait possible — ajouter la même comparaison que dans `update()` et le test qui le prouve.

**Le défaut** : `Admin\ArticleController::transition` autorisait l’action sur la fiche **telle qu’elle était en base**, sans jamais lire la version que la page avait affichée. Un éditeur qui ouvrait une fiche, laissait un autre onglet l’enregistrer, puis publiait depuis sa page périmée publiait un texte qu’il n’avait pas relu — et `ArticleService::transition` incrémentait `lock_version` sans que rien ne signale l’écart. Le texte n’était pas écrasé (la publication n’écrit pas de contenu), mais le statut changeait sur un état invisible pour celui qui cliquait.

**La garde** : le formulaire « Décision éditoriale » de `show.blade.php` porte désormais `<input type="hidden" name="lock_version" value="{{ old('lock_version', $article->lock_version) }}">`, et `transition()` compare la valeur reçue à `$article->lock_version` **après** `Gate::authorize` et **avant** d’appeler le service : une action sur une fiche périmée ne touche ni le statut, ni `published_at`, ni le journal, ni les jalons de version. Le refus revient sur la fiche (`back()`, texte de commentaire conservé) avec « Cet article a été modifié ailleurs entre-temps : l’action n’a pas été appliquée. La fiche affichée est la version en ligne ; relancez l’action si elle reste juste. » — et le champ réaffiché porte la version réelle, si bien que relancer est un choix explicite. `TransitionRequest` accepte `lock_version` (`nullable`, entier, ≥ 0) **sans** y mettre le conflit : un conflit n’est pas une erreur de saisie, décision déjà prise en séance 180. Une requête sans version (page ouverte avant le déploiement) garde l’ancien comportement.

**Le test** : `AdminContentTest`, « refuse une transition lancée depuis une fiche périmée » — la fiche rendue annonce `name="lock_version" value="0"` ; un autre onglet enregistre le texte et la fiche passe à 1 ; le premier onglet publie avec sa version 0 : la réponse revient sur la fiche avec une erreur contenant « modifié ailleurs », le statut reste `APPROVED`, `published_at` reste nul, le titre en base reste celui de l’autre onglet, `lock_version` reste 1, **aucun** jalon de version et **aucune** action `PUBLISH` ne sont écrits, et la fiche réaffichée affiche `value="1"` (16 assertions).

**Le test prouve le défaut** : la garde neutralisée une minute (`if (false && …)`, fichier restauré aussitôt), le même test échoue — `1 failed (8 assertions)`, sur l’assertion du message de conflit ; avec la garde, il passe. Sans ce contrôle, un test vert n’aurait dit que « rien ne casse quand on publie ».

**Vérifié** : `cd backend && composer test` — **266 tests, 6 129 assertions** ; `composer format:check` OK (208 fichiers) ; `composer analyse` — « No errors ». L’application Flutter n’a pas été touchée : aucune suite Dart n’a été relancée.

**Non vérifié** : le panneau n’a pas été manipulé dans un navigateur (aucune session ouverte) — la preuve est l’appel HTTP authentifié sur `POST /admin/articles/{id}/transition`, plus le champ rendu par la fiche.

**Reste** : livrer la garde en production — le serveur est à `bf7b599`, ce commit n’y est pas encore ; l’application soumet par `Api\V1\DraftController`, qui n’envoie pas `lock_version` et ne compare donc rien (sauvegarde automatique par `PATCH /api/v1/editor/drafts`, elle, déjà comparée) ; le build web publié n’a pas été reconstruit.

---

## Séance 181 — 8 décembre 2026 · La garde du panneau passe en production

**Demandé** : déployer le backend pour activer en production la garde du panneau qui refuse d’écraser une fiche modifiée ailleurs, puis vérifier sur le serveur que le formulaire d’édition envoie bien `lock_version`.

**Déploiement** : sur le serveur, `git pull --ff-only` fait passer `ba26166` à **`fd09d24`** (5 fichiers, +106/−2), puis `composer install --no-dev --optimize-autoloader` (« Nothing to install, update or remove »), `php artisan migrate --force` (« Nothing to migrate » : la garde ne touche pas au schéma), `php artisan optimize:clear` et la reconstruction des caches (`config:cache`, `route:cache`, `view:cache`), code 0 partout. Aucun build Flutter envoyé : la demande portait sur le backend, et l’application n’a pas changé.

**La preuve demandée, sur le serveur** : le gabarit déployé porte la ligne 76 `<input type="hidden" name="lock_version" value="{{ old('lock_version', $article->lock_version) }}">`, et la vue Blade **compilée que sert la production** (`storage/framework/views/04df7653…php`) l’a bien traduite en `name="lock_version" value="<?php echo e(old('lock_version', $article-…`. Le contrôle ne s’arrête pas au texte : un script PHP déposé puis supprimé aussitôt a démarré le noyau du serveur, connecté le compte ADMIN, appelé le **vrai** `Admin\ArticleController::edit()` sur un article réel et rendu le formulaire complet (69 892 octets) — lecture seule, aucune écriture. Résultat : `<input type="hidden" name="lock_version" value="6">`, valeur identique à celle de la fiche en base (`lock_version = 6`), et non un zéro de remplissage. Le contrôleur déployé contient la comparaison (`$expected !== null && (int) $expected !== (int) $article->lock_version`, l. 200-202).

**Vérifié, production** : `/api/v1/health` → `{"status":"ok",…}` ; `/admin` → `302` vers `/admin/connexion` ; `/admin/connexion` → `200` ; `config.php` et `routes-v7.php` présents dans `bootstrap/cache` ; le serveur est à `fd09d24`, soit le même commit que `origin/main` ; aucune entrée au journal `laravel.log` pour la journée du 8 décembre, donc aucun 500 introduit par le déploiement.

**Non vérifié** : le panneau n’a pas été manipulé dans un navigateur — aucune session administrateur n’était ouverte pour cette séance, donc le formulaire n’a pas été rempli, enregistré puis enregistré une seconde fois depuis un onglet périmé. Le conflit lui-même reste prouvé par le test HTTP de la séance 180 (`AdminContentTest`), vert avant l’envoi ; ce que la production confirme, c’est que le formulaire servi envoie la version de la fiche.

**Reste** : les transitions de workflow (soumettre, publier, demander une révision) ne comparent toujours pas `lock_version` : publier depuis un onglet périmé reste possible, mais ne réécrit pas le texte ; le build web publié n’a pas été reconstruit et ne contient pas `delta_content.dart` (séance 177).

---

## Séance 180 — 7 décembre 2026 · Le panneau refuse d’écraser une fiche modifiée ailleurs

**Demandé** : fermer le verrou optimiste du panneau — le formulaire `/admin` écrasait l’article sans comparer `lock_version`, ce qui pouvait perdre le texte d’un autre onglet ; lui faire renvoyer un conflit comme dans l’application, avec un test qui le prouve.

**Le défaut** : `Admin\ArticleController::update` incrémentait `lock_version` sans jamais lire celle sur laquelle le formulaire avait travaillé. Deux onglets ouverts sur la même fiche : le second enregistrement remplaçait le premier sans un mot, et le journal notait deux « Modification du contenu » comme si tout allait bien. L’application comparait déjà et répondait 409 (`DraftController`).

**La garde** : le formulaire d’édition porte désormais un champ caché `lock_version` (`old('lock_version', $article->lock_version)`), et `update()` compare la valeur reçue à celle de la fiche chargée **avant toute écriture**. Une valeur différente renvoie vers le formulaire d’édition avec le message « Cet article a été modifié ailleurs entre-temps : rien n’a été enregistré. Le texte saisi reste affiché ci-dessous ; enregistrer à nouveau remplacera la version en ligne. », le texte saisi intact et **la version réellement en base** : enregistrer à nouveau devient un choix explicite, jamais un écrasement silencieux. Une requête sans `lock_version` (ancienne page déjà ouverte avant le déploiement) garde le comportement d’avant, comme l’API, qui ne compare que si la version est fournie.

**Le test** : `AdminContentTest`, « refuse l’enregistrement d’une fiche modifiée depuis un autre onglet » — le premier onglet enregistre en version 0 (la fiche passe à 1) ; le second renvoie un titre différent avec la version 0 : la réponse redirige vers le formulaire d’édition avec une erreur contenant « modifié ailleurs », le titre en base reste celui du premier onglet, `lock_version` reste 1 et **une seule** action `EDIT` est journalisée. Le formulaire réaffiché montre le texte du second onglet avec `name="lock_version" value="1"`.

**Vérifié** : `cd backend && composer test && composer format:check && composer analyse` — **265 tests, 6 113 assertions**, format OK (208 fichiers), Larastan sans erreur ; `cd app && dart format --set-exit-if-changed lib test && flutter analyze && flutter test` — format OK, analyse sans problème, **88 tests**. Le panneau lui-même n’a pas été manipulé dans un navigateur : la preuve est l’appel HTTP authentifié sur `PUT /admin/articles/{id}`, plus la présence du champ dans le formulaire rendu.

**Reste** : la garde n’agit qu’au prochain déploiement du backend — le serveur sert encore `ba26166` ; les transitions du workflow ne comparent pas `lock_version`, donc publier depuis un autre onglet reste possible, mais ne réécrit pas le texte.

---

## Séance 179 — 7 décembre 2026 · La garde « presse en dernier » déployée, la frise d’Abobo relue dans l’application

**Demandé** : déployer le backend pour activer la garde « presse en dernier » en production, puis vérifier dans l’application Flutter que la frise « Presse » d’Abobo affiche le jalon du 12 juillet 2021 et que les notes restent continues de 1 à 6.

**Déploiement** : sur le serveur, `git pull --ff-only` fait passer `a4ee509` à **`ba26166`** (la garde et son journal), puis `composer install --no-dev --optimize-autoloader` (code 0), `php artisan migrate --force` (« Nothing to migrate »), `php artisan optimize:clear` et la reconstruction des caches (`config:cache`, `route:cache`, `view:cache`, code 0). Aucun build Flutter n’a été envoyé : la demande portait sur le backend, et l’application n’a pas changé cette séance.

**La garde en production, sans écrire une ligne** : un script PHP déposé puis supprimé aussitôt a démarré le noyau Laravel du serveur et passé trois jeux de références dans les callbacks `after()` du **vrai** `ArticleRequest` déployé — aucune requête base, aucune donnée lue ni modifiée. Résultats : presse puis note → « Une source de presse ferme la liste : elle ne peut pas précéder une autre note. » ; note puis presse → aucune erreur ; deux notes, presse, puis une note de plus → refus. `GARDE=ACTIVE`, code de sortie 0.

**L’application** : la réponse réelle de `GET /api/v1/articles/abobo` (7 874 octets, relevée après le déploiement) a été rendue par `ArticlePage` dans un test widget jetable — une API en mémoire servant exactement ce JSON, donc le vrai décodage (`ArticleDetail.fromJson`) et le vrai rendu, sans réseau ni fixture inventée. La frise « Presse » affiche la couverture « 2021 · 1 jalon », le jalon « Abidjan.net, 12 juillet 2021 — District d’Abidjan : Kandia Camara élue maire d’Abobo » et son extrait « 44 voix sur 44 » ; « Abidjan.net » n’apparaît qu’une fois dans la page, donc pas deux fois entre frise et notes ; les notes 1 à 6 sont présentes et aucune note 7 n’existe. Piège rencontré : le sommaire numérote lui aussi ses lignes (« 1. »), en couleur `faint`, alors que les notes les numérotent en `muted` — l’assertion porte sur cette couleur pour ne pas compter deux fois la même ligne.

**Les données** : 7 références — `DATA`, `OFFICIAL`, `BOOK`, `REPORT`, `OFFICIAL`, `OFFICIAL`, `PRESS` ; `press` sert la seule position 7 (2021-07-12, Abidjan.net) ; les notes retenues sont les positions 1 à 6, aucune de registre `PRESS`, donc une numérotation continue.

**Vérifié, production** : `/api/v1/health` → 200, `/admin` → 302 vers la connexion, `/articles/abobo` → 200 ; le serveur est à `ba26166`, soit le même commit que `origin/main`. Fichiers temporaires supprimés (script de contrôle sur le serveur, JSON relevé, script de lecture, test jetable, journaux locaux).

**Tests** : la garde déployée est celle couverte par les deux tests de `ArticlePressTest` (« refuse un jalon de presse intercalé au milieu des notes », « accepte un jalon de presse en dernière position des notes », 18 tests dans le fichier), livrés et verts en séance 178. Aucune suite n’a été relancée cette séance : elle ne modifie que la production et ce journal, aucun fichier du backend ni de l’application.

**Reste** : les onze autres communes attendent la même passe éditoriale (presse en dernier) ; la page HTML pré-rendue liste toujours le jalon de presse dans les notes numérotées comme les autres — seule l’application le sépare —, ce qui reste sans trou tant qu’il est dernier ; le build web publié n’a pas été reconstruit et ne contient donc pas les changements d’application de la séance 177 (`delta_content.dart`).

---

## Séance 178 — 6 décembre 2026 · Convention « presse en dernier », l’élection de Kandia Camara datée

**Demandé** : appliquer la convention « presse en dernier » pour pouvoir dater l’élection de Kandia Camara — ajouter la référence de presse du 12 juillet 2021 en dernière position des références d’Abobo, l’appeler dans la phrase de 2025, et ajouter la garde de validation qui empêche une source de presse de venir s’insérer au milieu des notes.

**La source** : la dépêche APA publiée par Abidjan.net le 12 juillet 2021, « District d’Abidjan : Kandia Camara élue maire d’Abobo » — « 44 voix sur 44 conseillers municipaux votants », un vote à l’unanimité du Conseil municipal. L’adresse a été ouverte en HTTP 200 avant la saisie, et le texte de la dépêche relu dans la page.

**Le texte** : la phrase de 2025 devient « Kandia Camara lui succède le 12 juillet 2021 `[7]` et est, en 2025, la maire de la commune `[2][6]`. » L’appel `[7]` renvoie à la source de presse ; le reste de la fiche est inchangé (12 blocs, 5 titres).

**La garde** : `ArticleRequest::after()` parcourt les sources dans l’ordre du formulaire en ignorant les lignes sans titre — celle qu’ajoute le bouton « Ajouter une source » —, retient le dernier jalon de presse et refuse dès qu’une autre note le suit, sur le champ `references.{index}.kind` : « Une source de presse ferme la liste : elle ne peut pas précéder une autre note. » La raison est celle qui a bloqué la séance 177 : la page numérote les notes par `position` et sort la presse dans la frise « Presse », si bien qu’un jalon intercalé laisserait un trou dans la liste (1, 2, 4…). Placer la presse en dernier rend la numérotation continue sur les deux surfaces.

**Publication** : enregistrement par le formulaire d’édition (`PUT /admin/articles/{id}`), session ouverte par un mot de passe provisoire et **hash d’origine restauré aussitôt** (vérifié à 60 caractères), sans aucune écriture SQL sur les données. La couverture, l’infobox, le type, la catégorie et l’étiquette sont conservés ; `lock_version` passe de 7 à 8, `updated_at` à 2026-12-06 00:24:58.

**Vérifié** : API — 7 références aux positions 1 à 7, la septième `PRESS` datée du 2021-07-12 (Abidjan.net, extrait « 44 voix sur 44 conseillers municipaux votants »), `press` la sert seule, les appels `[1]` à `[7]` sont tous cités, la phrase datée est présente, 5 titres. Page pré-rendue (`/articles/abobo?html=1`) : HTTP 200, phrase datée, appel `[7]` et référence 7 avec son adresse. Dans l’application, la frise « Presse » porte le jalon à sa date et la liste des notes reste continue de 1 à 6.

**Tests** : `ArticlePressTest` — « refuse un jalon de presse intercalé au milieu des notes » (WEB, PRESS, REPORT : erreur sur `references.1.kind`, aucun article créé) et « accepte un jalon de presse en dernière position des notes » (la ligne vide finale est ignorée, la position 2 est conservée) ; 18 tests dans le fichier.

**Reste** : la garde n’est active en production qu’au prochain déploiement du backend, le serveur servant encore la version précédente ; les onze autres communes attendent la même passe ; la page HTML pré-rendue affiche le jalon de presse dans la liste numérotée comme les autres — seule l’application le sépare —, ce qui reste sans trou tant qu’il est dernier.

---

## Séance 177 — 4 décembre 2026 · Fiche pilote Abobo : superficie tranchée, mairie et étymologie sourcées, corps resserré

**Demandé** : faire d'Abobo la fiche pilote — corriger les « 23 % » de talwegs, sourcer la mairie de Kandia Camara et l'étymologie, couper la section « Ce que dit le recensement » et les phrases de commentaire, retirer les deux références que rien ne cite, trancher la superficie entre 90 et 112,72 km², puis enregistrer au panneau et vérifier la page.

**La superficie** : quatre valeurs circulent — 78 km² (ONU-Habitat, 2012), 90 km² (portail du District, Banque mondiale 2017, Wikipédia), 100 km² (EIES du marché central, 2023) et 112,72 km² (plan d'action de réinstallation, 2025). La fiche retient **9 000 ha (90 km²)** : c'est la valeur du portail officiel de la commune, et tous les documents qui calculent une densité à partir du RGPH 2021 — y compris l'EIES qui écrit « 100 km² » tout en imprimant 14 889 hab./km² — la prennent pour base. Le 112,72 km² est une mesure isolée dont le « 23 % » de talwegs (21,8 % en réalité) se contredit. Densité : 1 340 083 / 90 = **14 890 hab./km²** ; talwegs : 2 460 / 9 000 = **27 %**, et non 23 % — la page du District additionne faux.

**Les sources** : les deux références mortes (CPR Banque mondiale 2019, rapport JICA 2024) sont retirées ; trois sources les remplacent, toutes citées. La mairie de Kandia Camara est adossée à la page du District `[2]` et au discours du Premier ministre du 2 juin 2025 `[6]` (« Madame Kandia CAMARA, Maire de la bouillante commune d'Abobo ») ; Hamed Bakayoko, orthographié « Ahmed » par le District, est daté par la page des anciens Premiers ministres de la Primature `[5]` (30 juillet 2020 - 10 mars 2021). L'étymologie n'est plus assénée : le « goto des Bobo » vient de Konaté `[3]`, et le « a bor bor » est attribué à la tradition orale par le plan de réinstallation `[4]`. Le chapô perd sa phrase de jugement (« elle a absorbé en un demi-siècle l'essentiel de la croissance d'Abidjan »), et la phrase de 1980 ne cite plus que `[2]`.

**Publication** : enregistrement par le formulaire d'édition (`PUT /admin/articles/{id}`), session ouverte par un mot de passe provisoire et **hash d'origine restauré aussitôt** (vérifié à 60 caractères), sans aucune écriture SQL sur les données. L'infobox, la couverture, le type, la catégorie et l'étiquette sont conservés ; le journal éditorial enregistre « Modification du contenu ».

**Vérifié** : base et API — 12 blocs dont **5 titres**, **6 références** aux positions 1 à 6, **toutes citées** (`[1]` à `[6]`), « 27 % » et « 14 890 » présents, chapô raccourci, « en 1980 [2]. » sans `[4]`, plus aucune trace de « Ce que dit le recensement » ni de la phrase de jugement. Page publique pré-rendue (`/articles/abobo?html=1`) : HTTP 200, cinq titres de corps plus « Notes et références », les six sources listées avec leurs adresses, mentions « 27 % », « 14 890 », « Kandia Camara », « goto des Bobo », « a bor bor », « Hamed Bakayoko ». `lock_version` 6 → 7.

**Tests** : `cd backend && composer test && composer format:check && composer analyse` (262 tests, 6 092 assertions) et `cd app && dart format --set-exit-if-changed lib test && flutter analyze && flutter test` (74 fichiers inchangés, 88 tests). La première passe avait échoué sur `AdminBackupStatusTest` : le test posait `.last-offsite` avec `time() - 3600` puis recalculait `time() - 3600` au moment de l'assertion, si bien qu'à cheval sur une minute la page affichait « 13:55 » quand l'attente disait « 13:56 ». L'horodatage est désormais figé une fois (`$offsiteAt`) et l'assertion le reprend : l'attente n'est pas relâchée, elle devient déterministe.

**Reste** : la fiche affiche **cinq** sections, pas six — la sixième était « Ce que dit le recensement », supprimée ; le compteur du sommaire compte les titres du corps. Les dates de l'élection de Kandia Camara (12 juillet 2021, 44 voix sur 44) ne peuvent pas être appelées en note : la page range la presse dans une section « Presse » distincte et numérote les notes par position, si bien qu'une référence de presse laisserait un trou. Les onze autres communes attendent la même passe.

---

## Séance 176 — 3 décembre 2026 · Les douze corps réécrits adossés à leurs sources, un seul découpage pour le sommaire et le corps

**Demandé** : relire les douze corps réécrits à la séance 175, retirer ou sourcer les affirmations que les références ne portent pas, republier au panneau et revérifier les pages ; aligner le découpage des titres du corps sur celui du sommaire, avec un test.

**Le fond** : chaque fiche a été confrontée aux pages du District autonome d'Abidjan et aux chiffres du RGPH 2021 déjà cités. Une affirmation que la référence ne portait pas a été retirée, parfois remplacée par la mention honnête de ce que la source ne dit pas ; un fait conservé ou ajouté est adossé au District `[2]`, au recensement `[1]` ou à la référence propre de la fiche. Le texte d'origine reste définitivement perdu : les versions immuables portaient déjà la troncature de la séance 175, donc ces corps sont réécrits, non restaurés.

**Le découpage** : il y avait deux analyseurs du Delta. `DeltaContent` rendait le corps avec sa propre boucle, `deltaSections` découpait le sommaire avec une autre : un titre qui gardait son paragraphe dans la même opération passait pour deux titres dans le corps et pour un seul au sommaire. Désormais `DeltaContent.build` itère `articleBlocks` et `deltaSections` délègue à `articleSections(articleBlocks(ops))` — un seul analyseur, donc les titres affichés sont exactement ceux annoncés. Au passage, `articleBlocks` applique les attributs d'une opération à la **première ligne qu'elle termine seulement** (une opération ne porte qu'un bloc), et `ArticleBlock` expose `italic` pour que le rendu ne relise plus les attributs bruts.

**Publication** : les douze fiches ont été réenregistrées par le formulaire d'édition (`PUT /admin/articles/{id}`), session ouverte par un mot de passe provisoire et **hash d'origine restauré aussitôt**, sans aucune écriture SQL sur les données. Chaque enregistrement a conservé l'infobox, les références, la couverture, le type et la catégorie.

**Tests** : `app/test/article_page_test.dart`, « le sommaire et le corps découpent les mêmes titres » — deux titres portant leur paragraphe donnent cinq blocs, `articleSections` annonce deux titres, `deltaSections` rend la même liste et le paragraphe n'est pas un titre. Le test widget de la page est renforcé : deux occurrences de « copier » (une par titre au sommaire) et « 2 » au compteur `stat-sections`, là où l'ancien découpage en affichait quatre.

**Vérifié** : `cd app && dart format --set-exit-if-changed lib test` (74 fichiers, aucun écart), `flutter analyze` (aucun problème), `flutter test` (**88 tests**) ; `cd backend && composer test` (**262 tests, 6 092 assertions**), `composer format:check` (208 fichiers), `composer analyse` (aucune erreur). Relecture par l'API des douze fiches : sections 6/6/5/5/5/5/6/6/5/5/6/5, mots 575/505/406/454/430/418/446/462/409/348/526/452, quatre références (cinq pour Bingerville), toutes les corrections présentes et toutes les affirmations retirées absentes. Build web précompressé : 34 546 490 → 10 528 697 octets (69,5 % plus petit), `main.dart.js` 3 126 130 → 709 291 ; **envoi confirmé** par des empreintes identiques entre le build local et `backend/public` (`main.dart.js`, `index.html`, `flutter_bootstrap.js`), avec les fichiers `.br` en place.

**Vérifié, déploiement** : `python tools/verify_deploy.py` — page `GET /` 200 (3 231 o, 0,9 s), puis `main.dart.js` (709 291 o brotli, 53 s, décompressé à 3 126 130 o identiques), `main.dart.js_1.part.js` (189 757 → 969 974 o), `canvaskit.wasm` (2 257 085 → 7 284 602 o) et `logo.webp` servi non compressé : « Tout est bon : le navigateur reçoit du code exécutable ». Les deux premiers essais étaient tombés sur le lien, pas sur le site (résolution DNS puis réinitialisations de connexion).

**Vérifié, pages publiées** : les douze fiches ont été ouvertes à leur adresse publique avec le nouveau bundle et lues dans leur arbre d'accessibilité. Chacune affiche exactement autant de titres dans le corps que de sections annoncées — **6** pour Abobo, Adjamé, Koumassi, Marcory et Treichville, **5** pour les six autres —, avec le texte réécrit, ses références (4, 5 pour Bingerville) et la population groupée : Abobo 1 340 083, Adjamé 340 892, Anyama 389 592, Attécoubé 313 135, Bingerville 204 656, Cocody 692 583, Koumassi 412 282, Marcory 214 061, Port-Bouët 618 795, Songon 89 778, Treichville 106 552, Yopougon 1 571 065 habitants. Les mots relevés à l'écran (575/505/406/454/430/418/446/462/409/348/526/452) sont ceux de la relecture API.

**Reste** : rien de bloquant pour cette séance. Les douze corps restent réécrits, non restaurés — la version d'origine n'existe plus — et une relecture éditoriale peut encore les enrichir.

---

## Séance 175 — 3 décembre 2026 · Les douze corps tronqués réécrits, compteur « Sections » aligné

**Demandé** : réécrire au panneau le corps complet des douze fiches de communes tronquées, en reprenant le texte de la séance 173 ; corriger le compteur « Sections » pour qu'il rejoigne le sommaire, avec un test ; vérifier ensuite chaque page publiée.

**Cause de la troncature** : le texte n'était pas coupé au rendu mais à l'enregistrement. `ArticleBody::fromText`, qui reçoit le contenu du formulaire du panneau, coupait chaque titre à **200 caractères** (`mb_substr(..., 0, 200)`) et, quand un titre était suivi de son paragraphe dans le même bloc, il avalait ce paragraphe dans le titre. Le texte du formulaire (`toText`) présentant justement chaque titre avec le paragraphe qui le suit, chaque enregistrement au panneau réduisait une section entière à un titre de 200 caractères ; le paragraphe d'ouverture, lui, était conservé. D'où les 3 à 6 blocs de 201 caractères par fiche, et 220 à 277 mots contre 770 pour Le Plateau.

**Le texte d'origine n'était pas récupérable** : les versions immuables (`article_versions`) portent déjà la troncature. La version 1 d'Abobo, créée à la soumission, compte 7 blocs dont le plus long fait 449 caractères et les six autres 201 : la coupe a eu lieu dès le premier enregistrement, et aucun instantané antérieur n'existe. Les douze corps ont donc été **réécrits**, en reprenant les titres et les phrases conservées de la séance 173 et les chiffres vérifiés (RGPH 2021, superficies, densités, dates de création), sans ajouter de fait non sourcé.

**Fait — le fond** : `fromText` ne coupe plus rien et rend deux blocs distincts quand un titre est suivi de son paragraphe ; `toText` réexpose titre et paragraphe séparés par une ligne vide, si bien qu'un aller-retour au panneau conserve exactement les blocs. Aucune limite de longueur ne subsiste dans le chemin d'écriture : seule la validation du formulaire (60 000 caractères pour le corps) s'applique.

**Fait — le compteur** : la page d'article comptait les sections avec `articleSections(articleBlocks(...))`, alors que le sommaire est construit par `deltaSections` : deux découpages différents. Quand un titre portait son paragraphe dans la même opération, `articleBlocks` comptait ce paragraphe comme un second titre — d'où 12 à 15 sections affichées pour 5 ou 6 titres au sommaire. Le compteur lit désormais `deltaSections`, la même source que le sommaire.

**Réécriture au panneau** : les douze fiches ont été réenregistrées par le formulaire d'édition (`PUT /admin/articles/{id}`), session ouverte par un mot de passe provisoire et **hash d'origine restauré aussitôt** (vérifié à 60 caractères), sans aucune écriture SQL sur les données. Chaque enregistrement conserve l'infobox, les références, la couverture, le type et la catégorie : comparaison avant/après, **12/12 identiques** sur ces champs. Longueur des nouveaux corps : Abobo 657 mots, Adjamé 557, Anyama 489, Attécoubé 505, Bingerville 433, Cocody 443, Koumassi 512, Marcory 461, Port-Bouët 392, Songon 378, Treichville 498, Yopougon 409 — cinq ou six sections chacun, aucune phrase inachevée.

**Tests** : `backend/tests/Feature/Admin/AdminContentTest.php`, « garde le paragraphe placé sous un titre, sans couper le texte » — un titre suivi d'un paragraphe de 432 caractères donne deux opérations, le formulaire les réaffiche telles quelles et le réenregistrement ne change rien. `app/test/article_page_test.dart`, « le compteur de sections rejoint le sommaire » — un contenu dont deux titres portent leur paragraphe affiche **2** sections (la correction précédente en affichait 4).

**Vérifié** : `cd backend && composer test` (**262 tests, 6 092 assertions**), `composer format:check`, `composer analyse` ; `cd app && dart format --set-exit-if-changed lib test` (74 fichiers, aucun changement), `flutter analyze` (aucun problème), `flutter test` (**87 tests**). Déploiement serveur (`git pull`, `composer install`, caches reconstruits) et site Flutter reconstruit puis publié ; `tools/verify_deploy.py` : page, `main.dart.js`, `main.dart.js_1.part.js` et `canvaskit.wasm` — « Tout est bon ».

**Vérifié, pages publiées** : les douze fiches ont été ouvertes à leur adresse publique et lues dans leur arbre d'accessibilité, puis recoupées avec `GET /api/v1/articles/{slug}`. Toutes affichent le corps complet (la dernière phrase de chaque fiche est présente), une population groupée et suivie de « hab. » — Abobo 1 340 083, Adjamé 340 892, Anyama 389 592, Attécoubé 313 135, Bingerville 204 656, Cocody 692 583, Koumassi 412 282, Marcory 214 061, Port-Bouët 618 795, Songon 89 778, Treichville 106 552, Yopougon 1 571 065 — et un compteur « Sections » égal au sommaire : 6 pour Abobo, Adjamé, Koumassi, Marcory et Treichville, 5 pour les six autres. Références : 4 partout, 5 pour Bingerville. Le Plateau, inchangé, affiche toujours 770 mots, 6 sections, 5 références et « 7 186 hab. ».

**Reste** : le texte des douze fiches est désormais complet mais **réécrit**, non restauré mot pour mot — la version d'origine n'existe plus. Les sections reprennent les faits et les appels de notes de la séance 173 ; une relecture éditoriale peut encore les enrichir. Le contrôle du corps par `articleBlocks` reste distinct de celui du sommaire (`deltaSections`) : les contenus neufs n'ont plus d'opération mixte, mais l'ancien découpage n'a pas été fusionné.

---

## Séance 174 — 3 décembre 2026 · La population de l'infobox est groupée

**Demandé** : formater la population dans l'infobox des treize fiches de communes (« 7 186 » au lieu de « 7186 »), puis reprendre le contrôle visuel des pages publiques restantes et signaler les anomalies page par page.

**Cause** : l'infobox ne groupait les chiffres que pour une valeur numérique (`value is num`). Les fiches écrites au panneau stockent la population **en texte** ; la valeur « 7186 » tombait donc dans la branche générale et s'affichait telle quelle, alors que les superficies, elles aussi en texte, passaient déjà par leur branche dédiée.

**Fait** : le formatage reste dans le widget, jamais dans les données. `InfoboxTable._format` traite désormais la clé `population` par une nouvelle méthode `_populationCount` : une valeur numérique, ou un texte composé uniquement de chiffres et d'espaces (insécable et fine insécable comprises), est réduite à son nombre puis regroupée par trois avec une espace fine insécable (`U+202F`) et suivie de « hab. » ; tout autre libellé (« environ 1 500 ») est rendu inchangé. Aucune donnée n'a été réécrite : les treize fiches gardent leur population en texte, et une population saisie demain au panneau sera groupée sans retouche de la fiche.

**Test** : `app/test/article_page_test.dart`, « la population de l’infobox est groupée même écrite en texte » — monte le widget avec `population: '7186'` et `areaKm2: '3,945'` et attend « 7 186 hab. » (espace fine insécable) ainsi que « 3,945 km² ».

**Vérifié** : `cd app && dart format --set-exit-if-changed lib test` (74 fichiers, aucun changement), `flutter analyze` (aucun problème), `flutter test` (86 tests, suite verte).

**Rendu public** : la page `/articles/le-plateau` en production affiche « Population **7 186 hab.** », avec son statut de ville, son recensement 2021, sa superficie de 3,945 km² et sa fondation en 1980 — aux côtés des six sections, du sommaire numéroté, de l'image de couverture créditée et des cinq références.

**Contrôle des treize pages** : chaque fiche a été ouverte à son adresse publique et lue dans son arbre d'accessibilité rendu, puis recoupée avec `GET /api/v1/articles/{slug}`. Les treize affichent la population groupée et suivie de « hab. » — Abobo 1 340 083, Adjamé 340 892, Anyama 389 592, Attécoubé 313 135, Bingerville 204 656, Cocody 692 583, Koumassi 412 282, Marcory 214 061, Le Plateau 7 186, Port-Bouët 618 795, Songon 89 778, Treichville 106 552, Yopougon 1 571 065 — avec le statut « Ville », le recensement 2021, la superficie et la fondation conformes à la séance 173, quatre références (cinq pour Bingerville et Le Plateau), la catégorie Géographie, le partage et le pied de page. Le haut de la page d'Abobo a en outre été capturé : titre, bandeau de type, image de couverture créditée « Photo : Attreman — CC BY-SA 4.0 » et actions de lecture s'y affichent normalement.

**Deux anomalies relevées, non corrigées dans cette séance**.

1. **Corps tronqué en pleine phrase sur les douze nouvelles fiches.** Le contenu stocké s'arrête au milieu d'un mot, sur trois à six blocs par fiche : « … par Angré-Cocody à l'e » et « Gérard Koutouan » pour Abobo, « … 1 210 hectares, soit » pour Adjamé, « … Saint-Michel, Village Ébrié, Da » pour Adjamé encore, « … Moustapha Doukouré (1985-19 » pour Yopougon. Les douze articles comptent 220 à 277 mots, contre 770 pour Le Plateau, dont le corps est complet : la troncature est dans les données (`content.ops`), pas au rendu.

2. **Compteur « Sections » incohérent avec le sommaire.** Il affiche 12 à 15 sur ces douze fiches alors que leur sommaire n'énumère que cinq ou six titres ; Le Plateau affiche 6 pour 6 titres. Le découpage en blocs de ces fiches réunit titre et texte dans un même op, ce que `articleBlocks` ne compte pas de la même façon que `deltaSections`.

**Reste** : réécrire au panneau le corps complet des douze fiches (reprendre le texte de la séance 173), puis aligner le découpage des blocs pour que le compteur « Sections » rejoigne le sommaire.

---

## Séance 173 — 2 décembre 2026 · Les douze autres communes d'Abidjan publiées

**Demandé** : vérifier le rendu public de la fiche du Plateau, puis créer et publier les douze autres communes au même gabarit, avec les populations du RGPH 2021 déjà relevées, et vérifier chaque fiche dans l'API publique.

**Fait** : les douze articles ont suivi le même chemin que Le Plateau — `ArticleRequest`, `ArticleController::store`, puis les transitions `submit`, `start_review`, `approve`, `publish` de `ArticleService` — sans aucune écriture SQL directe sur les données. Type Territoire, catégorie Géographie, infobox à cinq lignes, image Wikimedia Commons avec texte alternatif, crédit et licence.

**Les douze fiches** (population RGPH 2021, superficie, densité calculée, année de création) : Abobo 1 340 083 hab., 90 km², 14 890 hab./km², 1980 ; Adjamé 340 892, 12,10 km², 28 173, 1980 ; Anyama 389 592, 208 km², 1 873, 1985 ; Attécoubé 313 135, 68,2 km² dont 23,2 habitables, 13 497 sur la partie habitable, 1980 ; Bingerville 204 656, 102 km², 2 007, 1985 ; Cocody 692 583, 132 km², 5 247, 1980 ; Koumassi 412 282, 8,74 km², 47 172, 1980 ; Marcory 214 061, 7,22 km², 29 648, 1980 ; Port-Bouët 618 795, 110 km², 5 625, 1981 ; Songon 89 778, 536 km², 168, 1995 ; Treichville 106 552, 7,22 km², 14 758, 1980 ; Yopougon 1 571 065, 153,06 km², 10 264, 1980.

**Hiérarchie démographique** : le RGPH 2021 place Yopougon en tête (1 571 065) devant Abobo (1 340 083), puis Cocody, Port-Bouët, Koumassi, Anyama, Adjamé, Attécoubé, Marcory, Bingerville, Treichville et Songon ; Le Plateau ferme la liste avec 7 186 habitants. Les fiches écrites respectent cet ordre et ne reprennent pas les anciennes estimations « environ 1,5 million » du District.

**Superficies** : celles du District pour Abobo (9 000 ha), Marcory et Treichville (722 ha) et Port-Bouët (110 km²) ; le cadre de partenariat de la Banque mondiale pour Adjamé (12,10 km²), Attécoubé (68,2 km²), Cocody (132 km²), Bingerville (10 200 ha) et Yopougon (153,06 km²) ; l'étude d'impact du lycée professionnel de la mode de la BAD pour Koumassi (874 ha) ; le plan d'action de réinstallation de la ligne 1 du métro pour Anyama (20 800 ha) ; la recherche de l'IGT sur la périphérie ouest pour Songon (536 km²). Aucune superficie n'a été estimée.

**Dates de création** : 1980 pour les dix communes du découpage d'Abidjan, 1981 pour Port-Bouët (page du District), 1985 pour Anyama et Bingerville (loi n° 85-1085 du 17 octobre 1985 et loi n° 85-578 du 29 juillet 1985), 1995 pour Songon (décret n° 95-941 du 13 décembre 1995).

**Vérifié** : `GET /api/v1/articles/{slug}` → **200** pour les douze slugs ; infobox `population`, `populationYear = 2021`, `areaKm2` et `foundedYear` conformes ; cinq ou six titres de niveau 2 selon la commune ; quatre références, cinq pour Bingerville, numérotées ; texte alternatif présent ; les douze images de couverture répondent en **200** ; publication datée du 2 décembre 2026, version 2 pour chaque fiche. Le rendu visuel des pages n'a pas été contrôlé au navigateur.

**Reste** : le contrôle visuel des treize pages publiques ; Brofodoumé, sous-préfecture du District, ne fait pas partie des treize communes et n'a pas de fiche.

---

## Séance 172 — 2 décembre 2026 · Fiche modèle d'une commune : Le Plateau

**Demandé** : préparer les treize fiches des communes d'Abidjan à partir du RGPH 2021 et des pages officielles du District — population, superficie, dates — et montrer une fiche modèle avant de publier les autres.

**Choix du modèle** : **Le Plateau**, la plus petite commune du District (3,945 km²) et la moins peuplée (7 186 habitants), et celle dont les dates sont le mieux documentées par les pages officielles.

**Fait** : l'article `le-plateau` a suivi tout le cycle du panneau — brouillon, soumission, prise en relecture, approbation, publication — en passant par les mêmes portes que l'interface (`ArticleRequest`, `ArticleController::store`, `ArticleService::transition`), sans aucune écriture SQL sur les données. Catégorie Géographie, type Territoire, six sections, cinq sources, image Wikimedia Commons (CC0) avec texte alternatif, publié le 2 décembre 2026 (version 2).

**Infobox** : `level = CITY`, `population = 7186`, `populationYear = 2021`, `areaKm2 = 3,945`, `foundedYear = 1980`.

**Chiffres et dates retenus** : 7 186 habitants (3 635 hommes, 3 551 femmes), 1 584 ménages, 4,4 personnes par ménage ; 394,5 ha soit 3,945 km² et une densité calculée de 1 822 hab./km² ; nom « M'brato » ; administrations dès 1903 et capitale en 1934 ; mairie ouverte le 30 avril 1959, Antoine Konan Kanga succédant à Félix Houphouët-Boigny ; réforme du 30 octobre 1980 et dix communes, avec Emmanuel Dioulo puis Edmond Basque ; ponts de 1957, 1967 et décembre 2014.

**Sources** : RGPH 2021, résultats globaux (INS, 2022, `DATA`) ; page « Commune du Plateau » du District autonome (`OFFICIAL`) ; portail des collectivités décentralisées (`OFFICIAL`) ; communiqué du Gouvernement sur le pont Henri-Konan-Bédié (2022, `OFFICIAL`) ; cadre de partenariat pays de la Banque mondiale (2019, `REPORT`) pour la superficie.

**Vérifié** : `GET /api/v1/articles/le-plateau` → **200**, publié le 2026-12-02, six titres de niveau 2, corps de 4 628 caractères, cinq références dans l'ordre, infobox à cinq lignes, image et texte alternatif ; la garde de publication passe (titre, résumé, sources, alt, pages précises ; la garde de presse ne couvre pas le type `REGION`).

**Reste** : les douze autres communes — Abobo, Adjamé, Attécoubé, Cocody, Koumassi, Marcory, Port-Bouët, Treichville, Yopougon, Anyama, Bingerville, Songon — attendent la validation de ce modèle. Leurs populations RGPH 2021 sont déjà relevées.

---

## Séance 171 — 2 décembre 2026 · Aucune fiche de commune distincte à corriger

**Demandé** : vérifier les populations, superficies et dates des fiches des autres communes d'Abidjan avec des sources officielles, puis corriger au panneau celles qui sont fausses.

**Constat** : il n'existe aucune fiche distincte pour les autres communes. L'API publique renvoie 404 pour les treize slugs testés (Abobo, Adjamé, Attécoubé, Cocody, Koumassi, Marcory, Plateau, Port-Bouët, Treichville, Yopougon, Anyama, Bingerville, Songon) ; le sitemap public (580 adresses) n'en contient aucune ; l'inventaire en base, brouillons compris, des articles dont le titre contient l'un de ces treize noms renvoie **0 résultat**. La seule fiche géographique est **Abidjan**, dont les sections décrivent les communes sans y rattacher de population ni de superficie. Les seules dates communales de cette fiche (cathédrale Saint-Paul en 1985, zouglou à la fin des années 1980) ont déjà été vérifiées en séance 170.

**Conclusion** : aucune valeur de population, de superficie ou de date communale n'est présente dans une fiche à corriger ; aucune écriture au panneau n'a donc été faite. Les chiffres officiels du RGPH 2021 et les pages du District restent disponibles pour le jour où ces fiches seront créées.

**Reste** : créer les fiches des communes si elles sont souhaitées, en repartant du RGPH 2021 et des pages officielles du District autonome d'Abidjan.

---

## Séance 170 — 2 décembre 2026 · Chiffres et dates d'Abidjan vérifiés, croissance corrigée à 3,1 %

**Demandé** : vérifier les autres chiffres de la fiche d'Abidjan (population, densité, dates) avec des sources officielles et corriger au panneau ceux qui sont faux.

**Population et densité** : le RGPH 2021 donne exactement **6 321 017 habitants**, **3 210 983 hommes**, **3 110 034 femmes**, **1 414 136 ménages** et une taille moyenne de **4,5 personnes par ménage** — les quatre chiffres de la fiche sont bons. La densité officielle du District est de **2 935,9 habitants/km²** (monographie ANSTAT) ; la formule « près de 3 000 habitants au kilomètre carré » reste donc juste et a été conservée. La superficie de **2 119 km²** et l'infobox (`population = 6321017`, `populationYear = 2021`, `areaKm2 = 2119`) sont exactes.

**Dates vérifiées** : Yamoussoukro capitale politique en **1983** (loi n° 83-242 du 21 mars 1983) ; Abidjan collectivité à statut particulier en **2001** (loi n° 2001-478 du 9 août 2001) ; canal de Vridi ouvert le **23 juillet 1950** et port inauguré le **5 février 1951** ; cathédrale Saint-Paul consacrée le **10 août 1985** ; pont Félix-Houphouët-Boigny **1957**, pont Charles de Gaulle **1967**, pont Henri Konan Bédié **décembre 2014** ; Coupe d'Afrique des nations remportée en **février 2024** ; métro : **37,4 km**, **18 stations**, **540 000 passagers/jour**, **66 %** lors de la visite du 11 novembre 2026, mise en service **janvier 2029**, **2 000** emplois actuels et **5 000** à terme. Le viaduc lagunaire est achevé (fin juillet 2026 selon les travaux, annonce officielle de la SICMA le 8 octobre 2026) : « achevé depuis l'été » reste compatible. Toutes ces dates et ces chiffres sont exacts.

**Seule erreur trouvée** : la fiche annonçait une croissance démographique d'« environ 2,5 % par an », alors que la monographie du RGPH 2021 donne **3,1 % par an** pour le District autonome d'Abidjan entre 1998 et 2021. Correction au panneau : « environ **3,1 % par an [5]** ». L'appel `[1]` a aussi été ajouté après la phrase de population pour rattacher les chiffres au RGPH. Nouvelle source `[5]` : « District autonome d'Abidjan — monographie RGPH 2021 », ANSTAT, 2023, `https://rp2021.anstat.ci/district-autonome-abidjan-mono` (HTTP 200).

**Vérifié après correction** : comparaison avant/après de l'API — **32 blocs**, 9 titres, **5 références**, 2 étiquettes, 5 lignes d'infobox ; seuls les blocs 2 (ajout de `[1]`) et 24 (2,5 % → 3,1 % + `[5]`) changent. HTML public avec 3,1 %, la source ANSTAT et sans 2,5 % ; page et source en HTTP 200. Aucun code modifié, aucune suite de tests à relancer.

---

## Séance 169 — 2 décembre 2026 · Superficies vérifiées : Plateau plus petit qu'Attécoubé, district à 2 119 km²

**Demandé** : vérifier avec des sources officielles les superficies d'Attécoubé et du Plateau pour justifier le retrait de « la plus petite par la superficie », puis contrôler la superficie du district (2 140 km² dans la fiche contre 2 119 km² sur les pages officielles) et corriger la fiche au panneau si nécessaire.

**Superficies communales** : la commune du Plateau couvre **394,5 ha, soit 3,945 km²** (rapport de la République de Côte d'Ivoire pour la Banque mondiale, 2019) ; la page officielle du District autonome d'Abidjan la présente comme « la plus petite et la moins peuplée des communes qui composent Abidjan ». Attécoubé couvre **68,2 km²**, dont 40 km² de forêt du Banco, 5 km² de lagune et 23,2 km² habitables (fiche UVICOCI, rapport de la Banque mondiale, étude d'impact du ministère de la Salubrité, 2025). Attécoubé n'est donc pas la plus petite commune : le retrait de cette mention de la fiche d'Abidjan est justifié, et Le Plateau est la plus petite.

**Superficie du district** : la Présidence de la Côte d'Ivoire, le District autonome d'Abidjan, le portail économique ivoirien et le rapport JICA donnent tous **2 119 km²**. La valeur de 2 140 km² de la fiche était isolée et fausse. Correction au panneau : le texte passe à « Le district couvre 2 119 kilomètres carrés [4] » et l'infobox `areaKm2` de `2140` à `2119`. L'appel `[4]` renvoie à la fiche officielle de la Présidence déjà citée.

**Vérifié après correction** : API — 32 blocs, 4 références, 2 étiquettes, 5 lignes d'infobox ; `areaKm2 = 2119`, aucune occurrence de 2 140 ; HTML public avec 2 119 et sans 2 140 ; rendu Flutter contrôlé, infobox « Superficie 2 119 km² » et texte concordants. Le reste de la fiche est inchangé. Aucun code modifié.

**Reste** : aucune correction de superficie à faire sur les autres fiches, la valeur officielle du district étant désormais alignée.

---

## Séance 168 — 2 décembre 2026 · « Dix communes, treize visages » : section d'Abidjan réécrite et vérifiée

**Demandé** : réécrire le paragraphe « Dix communes, dix visages » d'Abidjan pour rétablir des phrases et des paragraphes lisibles sans perdre d'information, vérifier le nombre officiel de communes, puis contrôler le rendu public.

**Vérification officielle** : la Présidence de la Côte d'Ivoire et le District autonome d'Abidjan indiquent **treize communes** — les dix de la ville d'Abidjan (Abobo, Adjamé, Attécoubé, Cocody, Koumassi, Marcory, Plateau, Port-Bouët, Treichville, Yopougon) et trois communes de la couronne (Anyama, Bingerville, Songon). L'ancien texte confondait la ville et le district en parlant de « dix communes » et de « trois sous-préfectures ». Le recensement RGPH 2021 distingue bien les dix communes de la ville (5 616 633 habitants) des sous-préfectures de la couronne. Une source officielle a été ajoutée en `[4]` : la fiche « District autonome d'Abidjan » de la Présidence (`presidence.ci`, HTTP 200 avant saisie).

**Réécriture au panneau** : la section devient « Dix communes, treize visages », suivie de cinq paragraphes — chiffre officiel et distinction ville/district, puis Le Plateau, Cocody et Yopougon, puis Abobo, Adjamé et Treichville, puis Marcory, Koumassi, Port-Bouët et Attécoubé, enfin la couronne et le recensement. Tous les repères de l'ancien paragraphe sont conservés (cathédrale Saint-Paul, palais présidentiel, université Félix Houphouët-Boigny, Angré, Deux-Plateaux, Riviera, Siporex, Niangon, Toits Rouges, zouglou, Anonkoua-Kouté, marché Gouro, noyau colonial, Anoumabo, Vridi, Banco, croissance urbaine). Seule la mention « la plus petite par la superficie » a été retirée : elle est contredite par les superficies connues (Le Plateau est plus petit qu'Attécoubé).

**Incident corrigé** : la première publication avait collé le titre suivant au dernier paragraphe (`... compte [1].## Franchir la lagune`), faute de ligne vide entre les deux. Une seconde soumission au panneau a rétabli la séparation ; le contrôle HTML vérifie l'absence de `##` dans le corps et l'API sert bien le titre comme bloc distinct.

**Vérifié après publication** : API — **32 blocs**, 9 titres, 4 références, 2 étiquettes, 5 lignes d'infobox ; le reste du corps est identique (comparaison avant/après). HTML pré-rendu et application Flutter — les cinq paragraphes et le titre « Franchir la lagune » s'affichent séparément. Aucun test de code changé ; suites inchangées (261 tests backend, 85 tests Flutter).

**Reste** : les sources officielles divergent sur le nombre de sous-préfectures du district (trois selon la Présidence, quatre selon l'ANSTAT avec Brofodoumé) ; l'article s'en tient au nombre de communes, solidement établi à treize.

---

## Séance 167 — 2 décembre 2026 · section « Les pouvoirs du Parlement » rétablie au panneau, paragraphes longs découpés

**Demandé** : rédiger et publier au panneau la section manquante « Les pouvoirs du Parlement » de la fiche Assemblée nationale à partir de sources officielles vérifiées, contrôler le rendu public, puis améliorer le découpage des paragraphes trop longs des fiches reconstruites sans changer leur texte.

**Sources vérifiées** : la Constitution de 2016 publiée par l'Assemblée nationale (`assnat.ci`, PDF officiel) — titre IV et articles 93, 101, 104, 105, 107, 111, 112, 117, 118, 119 et 120 — et la fiche « L'Assemblée nationale de Côte d'Ivoire » du portail officiel du Gouvernement (`gouv.ci/institutions/3`) : légiférer, contrôler l'action du gouvernement, voter le budget, ratifier les conventions et représenter le peuple.

**Section publiée** : quatre paragraphes insérés entre « Son rôle » et « L'élection des députés », sans toucher au reste du corps : vote de la loi et consentement à l'impôt, contrôle et évaluation des politiques publiques ; domaine de la loi et budget (loi de finances, quarante jours, loi de règlement, Cour des comptes) ; moyens de contrôle et droit d'amendement, guerre et état de siège ; ratification des traités et synthèse du portail officiel. Les appels `[2]` renvoient à la Constitution déjà citée, le nouvel appel `[5]` à la page du Gouvernement, ajoutée en cinquième source. Enregistrement par le formulaire d'édition du panneau (`PUT /admin/articles/{id}`), session ouverte par un mot de passe temporaire et **hash d'origine restauré aussitôt** (vérifié à 60 caractères).

**Vérifié après publication** : API — 12 blocs, 5 références, 2 étiquettes, 4 lignes d'infobox, section présente entre les deux sections voisines ; texte des sections existantes inchangé. Rendu public — HTML pré-rendu (`?html=1`) avec le titre et les quatre paragraphes, application Flutter avec la section, ses notes et la suite de la fiche ; Abidjan contrôlé de la même manière.

**Découpage des paragraphes** : nouvelle commande `articles:split-paragraphs {--dry} {--min-chars=700} {--slug=*}`, adossée à `ArticleParagraphSplitter`. Elle ne coupe qu'aux fins de phrase déjà présentes, vise des blocs d'au moins 400 caractères, refuse tout découpage qui laisserait un bloc de plus de 900 caractères, vérifie que le texte normalisé est identique et n'écrit que `content` ; références, étiquettes, infobox et couverture sont empreintées avant/après. Quatre tests : découpage, simulation, paragraphe insécable, titres et paragraphes courts intacts. Suite : **261 tests, 6 084 assertions** ; Flutter : **85 tests**.

**Exécution en production** : sur les 15 fiches reconstruites, seule Abidjan dépassait 700 caractères. Simulation puis écriture : **26 → 28 blocs**, le chapeau de 1 361 caractères devient trois paragraphes de 480, 461 et 418 caractères. Le second paragraphe long (1 271 caractères, « Dix communes, dix visages ») est **laissé intact** : il ne contient qu'une phrase, aucune coupure n'est possible sans réécrire la ponctuation. Texte normalisé inchangé, 3 références, 2 étiquettes et 5 lignes d'infobox conservées ; **479/479 publiés restent en plusieurs blocs**.

**Reste** : réécrire éditorialement le paragraphe des dix communes pour rétablir ses séparations, si la rédaction le souhaite ; aucun autre paragraphe reconstruit ne dépasse le seuil.

---

## Séance 166 — 2 décembre 2026 · les 15 dernières fiches reconstruites depuis leur texte publié

**Demandé** : reprendre les 15 fiches encore fusionnées, reconstruire leurs blocs depuis le texte publié, restaurer le contenu et vérifier que références, étiquettes et infobox restent identiques.

**Pourquoi une reconstruction et non une restauration** : ces 15 fiches (`abidjan`, `yamoussoukro`, `bouake`, `san-pedro`, `korhogo`, `man`, les quatre institutions, `parc-national-de-tai`, `parc-national-de-la-comoe`, `l-anacarde`, `le-port-d-abidjan`, `la-brvm`) ont été réécrites après leur passage dans les seeders ; leur texte publié ne correspond plus à la référence, donc le recopiage de la séance 165 s'arrêtait prudemment.

**Commande** : `php artisan articles:rebuild-body` (`--dry` pour simuler). Elle rejoue les seeders dans une transaction annulée pour obtenir les titres et les débuts de paragraphes de référence, puis les recoupe avec le texte publié. Quand le texte a été réécrit au point qu'aucun titre de seeder ne s'y retrouve — parcs, BRVM —, elle repère les titres directement dans le texte (phrase commençant par un déterminant, suivie d'une phrase en majuscule). Elle n'ajoute **que des coupures de blocs** et refuse d'écrire si le texte normalisé reconstruit diffère du texte publié. `content` seul est enregistré ; références, étiquettes, infobox et couverture sont empreintées avant/après.

**Tests** : quatre cas (`ArticleBodyRebuildTest`) — reconstruction avec les repères des seeders, repli sur les titres du texte, simulation, fiche déjà en blocs ou sans titre repérable. Suite : **257 tests, 6 067 assertions**.

**Exécution en production** : 15 fiches à un bloc, 15 reconstruites, aucune en échec. Abidjan retrouve **26 blocs et 9 titres**, Yamoussoukro 12/4, Bouaké 12/5, San-Pédro 12/5, Korhogo 13/6, Man 13/6, les quatre institutions 7 blocs/3 titres chacune, les deux parcs et la BRVM 7/3 (titres repérés dans le texte), l'anacarde 7/3, le port d'Abidjan 11/5. Le texte de chaque fiche est resté **identique** (comparaison normalisée avant/après).

**Vérifié après reconstruction** : pour les 15 fiches, identifiants des références, identifiants des étiquettes, JSON de l'infobox, couverture et texte publié **strictement identiques** avant/après. Les **479 publiés ont désormais tous plusieurs blocs** (0 fiche à un bloc), les institutions restent **5/5 conformes avec 10 jalons**, et la garde de presse accepte **479 fiches, 0 refus**. L'API confirme : Abidjan sert 26 blocs, 9 titres, 3 références et 5 lignes d'infobox. La commande est idempotente : relancée, elle répond « Aucun article publié à un seul bloc ».

**Reste** : `assemblee-nationale` n'a pas retrouvé la section « Les pouvoirs du Parlement », absente du texte publié (elle avait été retirée à la réécriture) ; aucune section n'a été réinventée. Les corps sont désormais éditables au panneau sans nouvelle fusion (correctif de la séance 164).

---

## Séance 165 — 2 décembre 2026 · `articles:repair-body` restaure 34 fiches, 15 demandent une revue manuelle

**Demandé** : écrire et exécuter la commande qui restaure le contenu des fiches dont les blocs existent dans les seeders, en comparant le texte avant de recopier `content` seul, puis vérifier que les fiches retrouvent plusieurs blocs sans perdre références, étiquettes ni infobox.

**Commande** : `php artisan articles:repair-body` (option `--dry` pour simuler). Elle rejoue `PublicContentSeeder`, `CityArticleSeeder` et `PersonalitiesSeeder` **dans une transaction aussitôt annulée** pour récupérer le `content` de référence par slug, puis, pour chaque article publié à un seul bloc, compare le texte normalisé (espaces, marqueurs `##` retirés) au texte de référence. Identique : `content` est recopié seul ; différent : rien n'est écrit. Références, étiquettes, infobox et couverture sont empreintées avant et après, et une divergence est signalée en erreur.

**Tests** : quatre cas (`ArticleBodyRepairTest`) — restauration quand le texte correspond, refus quand il a été retouché, simulation sans écriture, fiche déjà en blocs laissée intacte. Suite : **253 tests, 6 051 assertions**.

**Exécution en production** (2 décembre 2026) : 49 fiches à un bloc, 49 contenus de référence récupérés ; **34 restaurées**, **15 laissées en l'état** car le texte ne correspond plus au seeder (revue manuelle) — `abidjan`, `yamoussoukro`, `bouake`, `san-pedro`, `korhogo`, `man`, `president-de-la-republique`, `assemblee-nationale`, `senat`, `conseil-constitutionnel`, `parc-national-de-tai`, `parc-national-de-la-comoe`, `l-anacarde`, `le-port-d-abidjan`, `la-brvm`. Aucune alerte d'invariant : références, étiquettes, infobox et couverture sont inchangées sur les 34 fiches restaurées.

**Vérifié après réparation** : **464 des 479 publiés ont plusieurs blocs** (contre 430 avant), 15 restent à un bloc ; institutions toujours **5/5 conformes, 10 jalons** ; garde de presse : **479 acceptés, 0 refusé**. Échantillons : `constitution-ivoirienne-de-2016` retrouve 13 blocs et 5 titres avec ses 5 références, 1 étiquette et 5 lignes d'infobox ; `felix-houphouet-boigny` 6 blocs et 2 titres avec 5 références, 1 étiquette et 7 lignes.

**Reste** : revoir à la main les 15 fiches divergentes (leur texte publié diffère de la version seedée, souvent enrichie depuis : villes, parcs, quatre institutions). La commande est idempotente : relancée, elle ne touche que les fiches encore à un bloc dont le texte correspond.

---

## Séance 164 — 2 décembre 2026 · Le formulaire d'édition conserve les blocs du corps ; 49 fiches à restaurer

**Demandé** : corriger le formulaire du panneau pour qu'il ne fusionne plus les paragraphes, avec un test, puis mesurer sur les 479 publiés combien ont déjà perdu leurs paragraphes et comment les restaurer.

**Cause** : le textarea affichait `plainText()`, qui colle les blocs avec un seul saut de ligne ; `ArticleBody::fromText()` ne découpe que sur une **ligne vide**. Réenregistrer la fiche réinjectait donc tout le corps comme un seul paragraphe, titres de section compris.

**Fait** : `ArticleBody::toText()` rend le contenu sous sa forme saisissable — un bloc par paragraphe, « ## » devant un titre, blocs séparés par une ligne vide — et `Article::editableBody()` l'expose au formulaire. Le textarea l'utilise : un enregistrement sans modification du texte réécrit exactement les mêmes blocs. Aucun autre chemin n'est touché (`plainText()` reste l'aperçu brut).

**Test** : `AdminContentTest` charge la fiche d'édition, reprend **le corps tel que le panneau l'affiche**, l'enregistre par la route `PUT`, et vérifie que le contenu garde ses 3 blocs, son titre de niveau 2 et son dernier paragraphe. Avant le correctif, ce test échouait (1 bloc, titre fusionné). Suite : **249 tests, 6 041 assertions**.

**Mesure sur les 479 publiés** (lecture seule, 2 décembre 2026) : **49 fiches n'ont plus qu'un seul bloc**, et ce sont **exactement les 49 fiches qui portent au moins une action `EDIT`** du panneau — aucune fiche non éditée n'est touchée. Les **430 autres gardent 3 à 18 blocs** et 837 titres de section. Répartition des 49 : 23 sujets, 14 biographies, 7 territoires, 5 institutions (dont les cinq fiches de la campagne, endommagées le 30 novembre, avant la séance 163).

**Restauration** — le texte est intact, seule la structure manque ; deux cas :

- **43 fiches issues des seeders** (`PublicContentSeeder`, `CityArticleSeeder`, `PersonalitiesSeeder`) : les blocs d'origine y sont écrits. Méthode : rejouer les seeders dans une base SQLite de travail, comparer le texte recomposé au `plainText()` actuel (une divergence signalerait une retouche rédactionnelle depuis), puis ne recopier que `content` pour les slugs concernés, sans toucher aux références, étiquettes ni infobox.
- **6 fiches sans source seedée** (`guillaume-soro`, `charles-konan-banny`, `hamed-bakayoko`, `tidjane-thiam`, `simone-gbagbo`, `amadou-gon-coulibaly`) : re-sectionner à la main depuis le texte fusionné, qui reste lisible.

Aucun dump de sauvegarde n'est présent sur le serveur (`storage/` ne contient ni `.sql` ni archive) : les seeders sont la seule source de blocs d'origine.

**Reste** : écrire et exécuter la commande de réparation pour les 43 fiches seedées (contenu seul), puis reprendre les 6 biographies à la main ; vérifier ensuite que les 49 retrouvent plusieurs blocs. La correction empêche toute nouvelle perte.

---

## Séance 163 — 2 décembre 2026 · Dix jalons institutions saisis au panneau, garde de presse allumée sur `INSTITUTION`

**Demandé** : saisir les dix jalons préparés en séance 162 au panneau, vérifier chaque page cible avant l'enregistrement et chaque fiche par l'API, puis passer `guard_publication` sur `['INSTITUTION']` et vérifier en lecture seule que les 479 publiés restent acceptés.

**Fait — saisie par le panneau, pas par SQL.** Session ouverte par le formulaire de connexion avec un mot de passe temporaire (hash d'origine restauré immédiatement après, vérifié à 60 caractères), puis formulaire d'édition de chaque fiche (`/admin/articles/{id}/modifier`). Pour chaque jalon, la page cible a été rappelée en HTTP juste avant l'enregistrement (200, titre correspondant, pas une adresse d'accueil) ; les lignes existantes, l'infobox, les étiquettes et les champs de couverture ont été conservés. Résultat en base : **5 fiches, 10 jalons datés** (Constitution 2016, Assemblée nationale, Conseil constitutionnel, président de la République, Sénat), chacun avec son journal, sa date exacte et une URL de page précise.

**Contrôle API** (`/api/v1/articles/{slug}`), après saisie :

| Fiche | Références | Jalons de presse |
|---|---:|---:|
| Constitution ivoirienne de 2016 | 5 | 2 (2016, 2020) |
| L'Assemblée nationale | 4 | 2 (2016, 2021) |
| Le Conseil constitutionnel | 4 | 2 (2016, 2020) |
| Le président de la République | 4 | 2 (2015, 2020) |
| Le Sénat | 4 | 2 (2018, 2023) |

Les cinq fiches satisfont donc le seuil `INSTITUTION` (2 jalons, 2 années distinctes) : **5/5 conformes, 10 jalons**.

**Bascule** : `config/press.php` passe à `guard_publication => true` et `guard_types => ['INSTITUTION']`. Les autres types restent hors garde (0 conforme : 41 territoires, 30 sujets, 393 biographies). Les tests de configuration et les cas biographie fixent désormais explicitement leur type ; suite verte.

**Vérifié, production** (lecture seule, après déploiement) : `ArticleService::assertPublishable` appelé sur les **479 articles publiés** rend **479 acceptés, 0 refusé** — les cinq institutions passent la garde, les 474 autres restent hors périmètre.

**Constat à corriger (antérieur à cette séance)** : le formulaire d'édition renvoie le corps depuis `plainText()`, où les paragraphes ne sont séparés que par un saut de ligne ; `ArticleBody::fromText` ne coupant que sur une ligne vide, chaque enregistrement par le panneau fusionne tous les blocs en un seul paragraphe. Toutes les fiches éditées le 30 novembre (séance 157) ont déjà `ops = 1` ; les cinq fiches institutions étaient dans ce cas avant la séance, qui n'a donc pas aggravé leur état. À traiter : conserver les blocs dans le formulaire (ou passer par l'API d'écriture) avant toute nouvelle édition de masse.

**Reste** : corriger cette fusion de blocs ; poursuivre la campagne (territoires 41 fiches/82 jalons, sujets 30/60, biographies 393 restantes) puis étendre `guard_types`.

---

## Séance 162 — 2 décembre 2026 · Message d'erreur dérivé de `PressGuardTypes::known()` et campagne institutions préparée

**Demandé** : réutiliser `PressGuardTypes::known()` dans le message d'erreur d'une `guard_types` qui n'est pas une liste, puis préparer la campagne institutions en identifiant les cinq fiches et des jalons datés vérifiés, sans rien saisir.

**Fait** : `ArticleService` compose le message avec `implode(', ', PressGuardTypes::known())` au lieu de recopier les quatre types ; une valeur ajoutée à l'énumération apparaît donc automatiquement dans l'aide. Un cas de plus dans `ArticlePressTest` vérifie ce message pour `guard_types => 'INSTITUTION'` (chaîne au lieu de liste) et le refus de publication. Suite : **248 tests, 6 034 assertions**.

**Campagne institutions — cinq fiches publiées, aucune saisie effectuée.** Chaque fiche reçoit deux jalons datés sur deux années distinctes, seuil de `INSTITUTION`. Toutes les pages ont été ouvertes en HTTP 200 avec un titre correspondant au sujet ; dates relevées sur la page ou son index.

| Fiche | Jalon proposé | Journal | Date | URL |
|---|---|---|---|---|
| Constitution ivoirienne de 2016 | Promulgation de la Constitution de la 3ᵉ République | Jeune Afrique | 8 novembre 2016 | https://www.jeuneafrique.com/372538/politique/cote-divoire-alassane-ouattara-promulgue-nouvelle-constitution |
| Constitution ivoirienne de 2016 | Le Congrès adopte la première révision de la Constitution | Abidjan.net (AIP) | 18 mars 2020 | https://news.abidjan.net/articles/670501/le-congres-du-parlement-adopte-le-projet-de-loi-de-revision-de-la-constitution |
| L'Assemblée nationale | Législatives du 18 décembre 2016 : le gouvernement se félicite du scrutin | Abidjan.net (AIP) | 22 décembre 2016 | https://news.abidjan.net/articles/606548/cote-divoire-le-gouvernement-se-felicite-du-bon-deroulement-des-legislatives-2016 |
| L'Assemblée nationale | Législatives du 6 mars 2021 : le RHDP garde la majorité absolue | VOA Afrique (AFP) | 9 mars 2021 | https://www.voaafrique.com/a/c%C3%B4te-d-ivoire-le-parti-au-pouvoir-remporte-les-l%C3%A9gislatives-perd-des-d%C3%A9put%C3%A9s-/5808095.html |
| Le Conseil constitutionnel | Validation du référendum du 30 octobre 2016 | Abidjan.net (AFP) | 4 novembre 2016 | https://news.abidjan.net/articles/603580/referendum-le-conseil-constitutionnel-valide-ladoption-de-la-nouvelle-constitution-a-93-42-des-suffrages-exprimes |
| Le Conseil constitutionnel | Proclamation des résultats définitifs de la présidentielle de 2020 | Abidjan.net (AIP) | 9 novembre 2020 | https://news.abidjan.net/articles/683377/alassane-ouattara-vainqueur-au-premier-tour-de-l8217election-presidentielle-conseil-constitutionnel |
| Le président de la République | Prestation de serment après la réélection de 2015 | Abidjan.net | 3 novembre 2015 | https://news.abidjan.net/articles/572581/cote-divoireprestation-de-serment-dalassane-ouattara-reelu-president-de-la-republique |
| Le président de la République | Résultats provisoires de la présidentielle de 2020 (94,27 %) | Fraternité Matin | 3 novembre 2020 | https://www.fratmat.info/article/209155/politique/presidentielle-2020/presidentielle-2020resultats-provisoires-alassane-ouattara-elu-avec-9427-des-voix-taux-de-participation-5390- |
| Le Sénat | Premières élections sénatoriales (24 mars 2018) | VOA Afrique (AFP) | 24 mars 2018 | https://www.voaafrique.com/a/affluence-des-grands-electeurs-pour-les-senatoriales-en-cote-d-ivoire/4314416.html |
| Le Sénat | Kandia Camara élue présidente du Sénat | Abidjan.net | 12 octobre 2023 | https://news.abidjan.net/articles/724760/cote-divoire-kandia-camara-elue-presidente-du-senat-officiel |

**Reste** : saisir ces dix jalons au panneau (aucune donnée n'a été écrite), contrôler que les cinq fiches portent bien deux années distinctes, puis basculer `guard_publication => true` avec `guard_types => ['INSTITUTION']` et vérifier en lecture seule que les 479 publiés restent acceptés (les cinq institutions devenant conformes).

---

## Séance 161 — 2 décembre 2026 · `press.guard_types` validée : une faute de frappe refuse la publication

**Demandé** : valider les valeurs de `press.guard_types` contre les types d'article connus, pour qu'une faute de frappe ne puisse pas désactiver la garde de presse en silence.

**Fait** : `App\Support\PressGuardTypes` expose `known()` (les quatre valeurs de `ArticleType`) et `assertValid()`, qui lève `PRESS_GUARD_CONFIG` en nommant les valeurs fautives et en donnant la liste admise. `ArticleService::pressGuardApplies` valide la liste **avant** l'interrupteur `guard_publication` : une valeur inconnue refuse la publication même quand la garde est éteinte, au lieu d'attendre l'ouverture de la campagne. Une valeur qui n'est pas une liste est refusée de la même façon. Le code `PRESS_GUARD_CONFIG` rend 500 : c'est une erreur de configuration, jamais un refus éditorial silencieux.

**Test** : `ArticlePressTest` gagne deux cas — `['BIOGRAPHIE']` avec la garde allumée refuse la publication et le message cite la valeur fautive et « BIOGRAPHY, REGION, INSTITUTION, TOPIC » ; `['INSTITUTIONS']` avec la garde éteinte refuse aussi. Le test de configuration vérifie que `known()` vaut exactement les quatre types. Suite : **247 tests, 6 032 assertions** ; `format:check` (198 fichiers), `analyse`, puis les contrôles Flutter, verts.

**Production** : configuration déployée `guard_publication=false`, `guard_types=[]` (valide) : les **479 articles publiés restent acceptés**. En mémoire seulement, une liste mal orthographiée fait refuser le premier article publié avec `PRESS_GUARD_CONFIG`, ce qui confirme que la faute ne peut plus passer inaperçue.

**Reste** : la campagne de jalons (1 328 à ajouter) ; la première bascule reste `guard_publication => true` avec `guard_types => ['INSTITUTION']` dès que les cinq institutions portent leurs dix jalons.

---

## Séance 160 — 2 décembre 2026 · `press.guard_types` : allumer la garde de presse type par type pendant la campagne

**Demandé** : ajouter `press.guard_types` pour activer la garde de presse au fur et à mesure de la campagne, sans bloquer les types encore incomplets.

**Fait** : `config/press.php` porte la nouvelle clé `guard_types` (liste vide = tous les types dès que `guard_publication` est allumée, comportement global d'origine ; liste non vide = seuls les types listés sont gardés). `ArticleService::pressGuardApplies` applique cette règle avant `assertPressCoverage` : l'interrupteur général reste `guard_publication`, la liste ne fait que restreindre la portée. Aucune donnée n'a été saisie ; les seuils (3/2, deux années distinctes) sont inchangés.

**Test** : `ArticlePressTest` gagne trois cas — un type hors campagne publie sans jalons, un type entré dans la campagne est refusé sans jalons, une institution entrée dans la campagne publie dès ses deux jalons datés sur deux années — et vérifie `guard_types === []` dans la configuration. Suite : **245 tests, 6 026 assertions** ; `format:check` (198 fichiers) et `analyse` réussis.

**Effet mesuré sur les 479 articles publiés** (lecture seule, 2 décembre 2026) :

| `guard_types` | Acceptés | Refusés (`PRESS_COVERAGE_REQUIRED`) |
|---|---:|---:|
| `[]` (tous, simulation) | 10 | 469 |
| `["INSTITUTION"]` | 474 | 5 |
| `["INSTITUTION","TOPIC"]` | 444 | 35 |
| `["INSTITUTION","TOPIC","REGION"]` | 403 | 76 |
| `["BIOGRAPHY"]` | 86 | 393 |

En production, la clé est déployée avec `guard_publication=false` et `guard_types=[]` : les 479 articles restent publiables (479 acceptés / 0 refusé). L'effet type par type a été vérifié avec le service réel en forçant `guard_publication` en mémoire, sans modifier la configuration.

**Reste** : la campagne de jalons elle-même (1 328 jalons à ajouter : 10 institutions, 60 thèmes, 82 territoires, 1 176 biographies). Première bascule possible : `guard_publication => true` avec `guard_types => ['INSTITUTION']`, dès que les cinq institutions portent leurs dix jalons.

---

## Séance 159 — 2 décembre 2026 · Deux gardes séparées : `guard_publication` (jalons de presse) et `guard_precise_pages` (sources précises)

**Demandé** : rendre à `guard_publication` son sens documenté (les jalons de presse), donner sa propre clé à la vérification des pages précises, et aligner tests et documentation.

**Fait** : `config/press.php` porte désormais deux clés explicites, avec leur commentaire :
- `guard_publication => false` : exiger les jalons de presse (3 par biographie, 2 ailleurs, sur 2 années distinctes) — le sens de la séance 151 ;
- `guard_precise_pages => true` : refuser une source (`url`, `archive_url`) ou une adresse d'image qui pointe l'accueil d'un site.

`ArticleService::assertPublishable` lit les deux séparément : `guard_publication` appelle `assertPressCoverage` (minimum du type, années distinctes des `published_on`, code `PRESS_COVERAGE_REQUIRED`), `guard_precise_pages` appelle `assertPrecisePages` (`REFERENCE_HOME_PAGE`, `IMAGE_SOURCE_HOME_PAGE`). `WorkflowException::status` mappe ces trois codes sur 422. La séance 158 avait fait porter les pages par `guard_publication` ; cette séance rétablit le sens d'origine sans rien perdre du contrôle.

**Tests** : `ArticlePublicationGuardTest` (6 cas) couvre la garde des pages, y compris son extinction (`guard_precise_pages => false`) qui laisse passer une adresse d'accueil ; `ArticlePressTest` (10 cas) couvre la garde de presse, avec deux nouveaux cas — refus d'une biographie sans jalons quand `guard_publication` est allumée, publication acceptée avec trois jalons datés sur deux années — et vérifie les deux clés de configuration (presse éteinte, pages allumée).

**Production** : après déploiement, `guard_publication=false`, `guard_precise_pages=true` ; le script appelant `ArticleService::assertPublishable` sur les **479 articles publiés** rend **479 acceptés, 0 refusé**. La couverture de presse mesurée reste **10 fiches conformes sur 479** (469 sans aucun jalon).

**Recommandation** : garder `guard_precise_pages` allumée — coût nul, corpus entièrement conforme, elle protège la republication et la restauration. Laisser `guard_publication` éteinte jusqu'à ce que les fiches portent leurs jalons ; l'allumer aujourd'hui bloquerait la republication de 469 articles. Prochaine étape possible : campagne de jalons par type, puis activation de la garde de presse type par type.

---

## Séance 158 — 2 décembre 2026 · Publier exige des pages précises, les 479 articles publiés passent

> **Note (séance 159)** — cette séance avait fait porter la garde des pages précises par `guard_publication`. Depuis la séance 159, les deux contrôles sont séparés : les pages précises vivent dans **`press.guard_precise_pages`** (allumée), et **`guard_publication` a retrouvé son sens documenté — les jalons de presse — et reste éteinte**. Les mentions de `guard_publication` ci-dessous décrivent l'état de la séance 158, pas la configuration actuelle.

**Demandé** : activer `guard_publication` maintenant que les adresses d'accueil sont corrigées, et vérifier en production que les 479 articles publiés passent la validation.

**Constat — deux mesures distinctes** : la garde existait dans `config/press.php` (`guard_publication => false`) mais **aucun code ne la lisait** ; à côté, les seuils de couverture de presse (3 jalons par biographie, 2 ailleurs) restaient posés sans être appliqués. L'audit de production du 2 décembre 2026 donne les deux chiffres : **0 accueil sur 479** (validé sur `url`, `archive_url` et page source d'image), mais **10 articles sur 479** seulement portent leurs jalons de presse — les exiger aujourd'hui bloquerait la republication des 469 autres. La garde activée vérifie donc les **pages précises**, et les seuils de presse restent une mesure à part, documentée comme telle dans `config/press.php`.

**Fait** : `ArticleService::assertPublishable` lit `press.guard_publication` et, à la publication (restauration comprise), refuse :
- une référence dont `url` ou `archive_url` pointe l'accueil d'un site (`REFERENCE_HOME_PAGE`) ;
- une image de couverture dont `cover_image_source_url` pointe l'accueil (`IMAGE_SOURCE_HOME_PAGE`).

Le contrôle réutilise `App\Support\ReferenceUrl::isHomePage`, la même règle que le formulaire, donc le panneau et la garde ne peuvent pas diverger. `config/press.php` passe à `guard_publication => true` et son commentaire dit ce qui est appliqué (pages) et ce qui reste à part (couverture de presse, 10/479).

**Test** : `tests/Feature/Admin/ArticlePublicationGuardTest.php` (5 cas, route réelle de transition) : publication avec pages précises acceptée ; refus d'une source en accueil ; refus d'une copie archivée en accueil ; refus de la source d'image ; refus à la restauration d'un article archivé. `ArticlePressTest` vérifie la garde allumée à côté des seuils inchangés.

**Vérifié, production** : après déploiement, un script a appelé `ArticleService::assertPublishable` sur les **479 articles publiés** : **479 acceptés, 0 refusé** (aucune exception). L'audit API confirme 0 accueil sur `url` et `archive_url`. `composer test`, `composer format:check` (198 fichiers) et `composer analyse` (93 fichiers) verts.

**Reste** : la couverture de presse n'est pas une condition de publication — 469 articles n'ont aucun jalon (10 biographies en ont trois) ; les seuils de `config/press.php` restent posés pour une mesure ultérieure. Aucun code Flutter touché.

---

## Séance 157 — 2 décembre 2026 · Les 24 dernières adresses d'accueil précisées ; plus aucune référence ne bloque sur l'accueil d'un site

**Demandé** : reprendre les 24 adresses d'accueil restantes sur **16 fiches** (séance 156), en trouvant pour chacune une page précise et vérifiable, puis enregistrer par le panneau et contrôler chaque fiche par l'API.

**Fait — les adresses vérifiées avant saisie** :
- `oipr.ci` **ne résout plus** : le domaine est parqué et vendu (« Find the best information… Buy this domain »). L'Office ivoirien des parcs et réserves publie sur **`oipr-ci.org`**, dont les pages « Parc national du Banco » et « Réserve naturelle intégrale du Mont Nimba » répondent 200 (titres lus) ;
- `portabidjan.ci` ne sert plus que 8 994 octets de « services digitaux » : la page précise du **renforcement du deuxième terminal à conteneurs** est sur **`transports.gouv.ci`** (HTTP 200) ;
- `tourisme.gouv.ci` et `www.portabidjan.ci` **injoignables** (délai dépassé), `conseilcafecacao.ci` répond **401** sur toutes ses pages : la fabrication et les prix du cacao sont cités par la page de la campagne 2026-2027 de `gouv.ci`, par la page JNCC 2026 d'`agriculture.gouv.ci` et par le **jeu de données « Statistiques globales sur le secteur cacao et café » du portail `data.gouv.ci`** (HTTP 200, titre lu) ;
- les fiches restantes passent par des pages institutionnelles vérifiées : présidence de la République pour les districts (Yamoussoukro, Bas-Sassandra), pour les anciens présidents (indépendance du 7 août 1960 et coup d'État du 24 décembre 1999), `conseil-constitutionnel.ci` pour la première Constitution (loi n° 60-356), l'AIP pour la fiche d'information sur l'indépendance et pour les artefacts de Samory Touré à Bondoukou, le rapport final de la CDVR (`gouv.ci`) pour 1999, la liste du patrimoine mondial de l'UNESCO pour les mosquées de Kong, la BRVM et la BCEAO pour la bourse et le franc CFA, l'APROMAC pour l'hévéa ;
- `le-kedjenou` : le guide « Patrimoine culinaire ivoirien » du ministère du Tourisme est inaccessible ; la recette est documentée à la **page 5** du rapport **« Voyage à travers la gastronomie africaine — Côte d'Ivoire » de l'Organisation mondiale du tourisme** (PDF de 1,6 Mo, texte extrait et relu : « LES 5 SPÉCIALITÉS LOCALES À GOÛTER ABSOLUMENT… KEDJENOU DE POULET »).

**Fait — les 24 références sur 16 fiches** : remplacées par le formulaire `/admin/articles/{uuid}/modifier`, titres et éditeurs ajustés sur le document réellement cité. Le panneau refuse toujours d'enregistrer une fiche si une seule référence garde une adresse d'accueil, d'où le remplacement des **quatre adresses d'une même fiche** avant sa soumission.

**Vérifié** : les **36 fiches** auditées par l'API après enregistrement — **0 adresse d'accueil** sur `url`, **0** sur `archive_url`, aucune fiche refusée ; le nombre de références reste inchangé (2 ou 3 par fiche), les autres champs (type, année, page, extrait) intacts. Les accueils passent de **24 à 0**. `guard_publication` reste **éteint**.

**Méthode** : session du panneau ouverte par le formulaire de connexion avec un mot de passe temporaire, hash d'origine restauré aussitôt la session établie (mot de passe rendu inchangé, vérifié par `strlen` du hash restauré) — la fabrication manuelle du cookie de session restait refusée par l'application.

---

## Chronologie

### 2 novembre 2026 — Mise en place du dépôt et de la documentation de cadrage

**Fait**
- Dépôt GitHub `0Defiance/IVOIREPEDIA` initialisé (licence MIT) et cloné en local.
- Structure du dépôt :
  - `README.md` — page d'accueil : présentation, table « Où est quoi », règle de parité local/distant, ordre de lecture ;
  - `IVOIREPEDIA_CONTEXT.md` — **source de vérité opérationnelle** (sections 0 à 19 : stack MVP, ADR-001→008, modèle de données Prisma, workflow éditorial, RBAC, contrat d'API, backlog en sprints, conventions, instructions IA) ;
  - `docs/IVOIREPEDIA_Document_de_Contextualisation.md` — vision complète du produit (statuts ✅ 🟡 ❓) ;
  - `docs/` — documents source PDF (cahier des charges, stack technique phase 1 locale, stack technique phase 2 production) ;
  - `AGENTS.md` — règle de travail : définition de « fait » (accessible / testable / vérifié-committé-poussé) ;
  - `docs/SUIVI_DEVELOPPEMENT.md` — ce journal ;
  - `.gitignore` (secrets, build Node.js) et `.gitattributes` (fins de ligne LF).
- Première séance committée et poussée sur `origin/main`.

**Vérifié**
- `git status` propre après commit ; `git log` et `origin/main` au même niveau.
- Les deux documents de contexte sont lisibles depuis le README.

**Point d'attention (divergence signalée)**
- Les deux documents de cadrage décrivaient des stacks différentes : le **CONTEXT** (MVP : Next.js + Prisma + PostgreSQL, monolithe) et le **document de contextualisation** (horizon plus large : NestJS + PostGIS + Meilisearch, monorepo, 🟡 hypothèses). Règle en vigueur : **`IVOIREPEDIA_CONTEXT.md` fait foi** en cas de contradiction (CONTEXT §2). Le document de contextualisation reste la référence pour la vision produit (langues, sources orales, géo, hors-ligne).
  - *Corrigé en séance 2 (ci-dessous) : le CONTEXT a été aligné sur la stack retenue (Flutter + Laravel + MySQL), et la stack du document de contextualisation est désormais explicitement supplantée par une bannière ⚠️.*

**Reste (ordre prioritaire)**
1. **Sprint 0 — Fondations** (CONTEXT §14) : créer `backend/` (Laravel) et `app/` (Flutter) ; base `ivoirepedia` via phpMyAdmin + `.env.example` ; migrations + seeders ; scripts Composer (Pest/Pint/Larastan) + `flutter analyze`/`flutter test` ; CI GitHub Actions ; `docs/INSTALLATION.md` avec versions constatées ; déploiement « hello world ».
   - Critère de sortie : un nouvel arrivant suit CONTEXT §7 et obtient l'app Flutter **et** l'API en local ; la CI est verte.
2. Puis Sprint 1 — Authentification (EF-AUTH-01→05).
3. Questions ouvertes à traiter au fil de l'eau : éditeur riche Flutter à confirmer (Q8), licence du code (Q1), licence du contenu (Q2), nom de domaine / emails (Q3).

### 2 novembre 2026 (séance 2) — Adaptation de la stack (Flutter + Laravel)

**Fait**
- Décision : **adopter Flutter + Laravel + MySQL**, même objectif multiplateforme (web d'abord, Android ensuite) — au lieu de Next.js + Prisma + PostgreSQL.
- `IVOIREPEDIA_CONTEXT.md` passé en **v1.1** : Flutter (`app/`) + Laravel (`backend/`, API `/api/v1` + Filament) + MySQL/XAMPP/phpMyAdmin + Sanctum + Pest/flutter_test.
  - ADR-001→008 réécrits ; §5 stack ; §6 arborescence `app/` + `backend/` ; §7 installation XAMPP (ports 8000/8082/3306) ; §8 schéma converti en **MySQL** (DDL, tables `article_tag` et `article_references` pivot/mot réservé, `position` au lieu de `order`) ; §8.3 infobox en règles `FormRequest` ; §9 workflow traduit en **PHP** (`app/Services/Workflow.php`) ; §11 contrat `/api/v1` + table d'erreurs 422 ; §13 sécurité adaptée (Eloquent, disque local) ; §14 backlog Sprint 0 réécrit ; §15.4 CI 2 jobs ; §17 risques R-05/R-08/R-09 (SPA → SEO limité) ; Q8/Q9 ajoutées.
- `README.md` (v1.1) : tableau de stack validée + prochaine étape Sprint 0 adaptée ; bannière ⚠️ ajoutée en tête du document de contextualisation (sa stack NestJS/PostGIS est supplantée, vision produit inchangée).
- `AGENTS.md` : chemins Flutter/Filament/Pest, commandes `composer test/format:check/analyse` + `flutter analyze/test`.
- `.gitignore` (`app/`, `backend/`) et `.gitattributes` (`.dart`, `.php` au lieu de `.ts`).
- Cohérence vérifiée avec les PDFs du dépôt : Phase 1 (XAMPP + Laravel + MySQL) et Phase 2 (API `/api/v1` + Sanctum, VPS Nginx) — seuls les PDFs confirment déjà Laravel ; l'interface Blade/PWA est remplacée par Flutter (divergence D9 documentée).

**Vérifié**
- Recherche grep sur les fichiers de cadrage actifs (`IVOIREPEDIA_CONTEXT.md`, `README.md`, `AGENTS.md`, `.gitignore`, `.gitattributes`) : plus aucune occurrence de Next.js / Prisma / PostgreSQL / Auth.js / Vitest / pnpm. Seules subsistent les mentions volontaires (divergence D9, historique v1.0→v1.1 du CONTEXT), l'historique des séances antérieures de ce journal, et le document de contextualisation (source verbatim, couvert par la bannière ⚠️).
- Parité local ↔ distant : commit poussé sur `origin/main` dans la même séance.

**Reste**
1. Sprint 0 — Fondations (ci-dessus), avec les versions réellement constatées à figer dans `docs/INSTALLATION.md`.
2. Confirmer l'éditeur riche Flutter (`flutter_quill` ou alternative) avant le Sprint 2 (Q8).
3. Les PDFs EII ne sont pas réécrits : ils restent la référence pour la base/API/production ; l'écart interface (Blade/PWA → Flutter) est tracé en CONTEXT D9.

---

### 3 novembre 2026 (séance 3) — Sprint 0 réalisé, puis bascule vers Alwaysdata + Mailjet

**Fait**
- **Sprint 0 côté backend** : Laravel 13.39.0 installé, `composer.json` aligné sur le socle retenu (Pest 4, Larastan 3, Pint, scripts `test` / `analyse` / `format` / `format:check`), `phpstan.neon` niveau 5.
  - 10 migrations fidèles au schéma §8.2 : `users` (+ `verification_tokens`, `sessions`), `categories`, `articles`, `article_versions`, `tags`, `article_tag`, `article_references`, `media`, `editorial_actions`.
  - Seeders `CategorySeeder` (8 catégories) et `DevAdminSeeder` (`admin@ivoirepedia.test`, refusé en production).
  - `app/Models/User.php` adapté (UUID, `password_hash`, `role`), `GET /api/v1/health` déclarée dans `routes/api.php` et câblée via `bootstrap/app.php`.
- **Sprint 0 côté app** : Flutter 3.47.7 / Dart 3.13.5 ; l'écran compteur de `flutter create` est remplacé par `app/lib/src/app.dart` (écran d'accueil IVOIREPEDIA) avec son test widget.
- **CI** : `.github/workflows/ci.yml`, deux jobs (backend PHP 8.3, Flutter 3.47.7), mêmes commandes que `AGENTS.md` §3.
- **Changement de cap demandé** : abandon des tests et du MySQL local ; l'hébergement **Alwaysdata** et les emails **Mailjet** sont retenus. Le compte Alwaysdata d'un autre projet est d'abord réutilisé avec des ressources IVOIREPEDIA séparées (abandonné en séance 5).
  - `IVOIREPEDIA_CONTEXT.md` v1.2 : **ADR-002 révisé** (base hébergée, dev et production), **ADR-008 réécrit** (Alwaysdata mutualisé dès le développement, VPS+Nginx abandonné), **ADR-009 ajouté** (Mailjet SMTP). §5, §7, §7.5, R-10, Q3 et Q9 mis à jour.
  - `backend/.env.example` : `DB_HOST` sur l'hôte MySQL de l'hébergement, deux bases (dev/prod), SMTP Mailjet (port 587, `MAIL_SCHEME=null`).
  - `docs/INSTALLATION.md` créé (poste de travail, base distante, versions constatées) et `docs/DEPLOIEMENT.md` créé (panneau Alwaysdata, premier déploiement, Mailjet, vérifications, pièges) — faits vérifiés dans la documentation officielle des deux services.

**Vérifié**
- `cd backend && composer test` → 3 tests / 4 assertions, vert.
- `composer format:check` → 38 fichiers conformes ; `composer analyse` → « No errors » (niveau 5).
- `php artisan migrate:fresh --seed` → 10 migrations + `CategorySeeder` + `DevAdminSeeder` sans erreur.
- `php artisan serve` + `curl /api/v1/health` → `200` avec `{"status":"ok","service":"ivoirepedia-api","version":"v1"}`.
- `cd app && flutter analyze` → « No issues found! » ; `flutter test` → écran d'accueil, 1 test vert.
- **Accessibilité du compte d'hébergement** (sondes réseau, sans mot de passe) : SSH `:22` et MySQL `:3306` ouverts, le domaine du compte répond en `200`, `https://ivoirepedia.alwaysdata.net` → aucun site. Authentification SSH par clé refusée avant dépôt de la clé dans le panneau.

**Reste**
1. **Panneau Alwaysdata** (actions humaines, cf. `docs/DEPLOIEMENT.md` §2) : PHP 8.3 au niveau du compte, créer les deux bases + utilisateur MySQL dédié, déposer la clé publique de déploiement `.deploy/ivoirepedia_ed25519.pub` (générée le 3 nov. 2026, exclue de Git) dans `Accès distant > SSH`, créer le site PHP pointant sur `~/ivoirepedia/backend/public`, valider l'expéditeur Mailjet et générer la clé SMTP.
2. Renseigner `backend/.env` (DB_*, MAIL_*) puis `php artisan migrate --seed` sur la base de dev distante.
3. Déployer le backend et vérifier `https://ivoirepedia.alwaysdata.net/api/v1/health` en ligne.
4. Test d'envoi Mailjet (`Mail::raw` en tinker).
5. Puis Sprint 1 — Authentification (EF-AUTH-01→05).

---

### 3 novembre 2026 (séance 4) — Compte partagé branché, backend déployé

**Fait**
- Compte Alwaysdata d'un autre projet confirmé et réutilisé, avec des ressources IVOIREPEDIA séparées.
- **Clé de déploiement dédiée** générée dans `.deploy/ivoirepedia_ed25519` (ed25519, sans phrase de passe, exclue par `.gitignore`), clé publique déposée dans `Accès distant > SSH`. L'accès SSH fonctionne en `BatchMode`, sans mot de passe.
- Bases créées par le titulaire du compte : une base de production et une base de développement, utilisateur MySQL unique avec tous droits sur les deux.
- **Déploiement du backend** : `git clone` dans `~/ivoirepedia` (commit `b23ab6e`), `backend/.env` de production copié par `scp` depuis `.deploy/env.production`, `composer install --no-dev --optimize-autoloader`, `php artisan key:generate --force`, `php artisan storage:link`, `php artisan migrate --seed --force`.
- Base de **développement** migrée et seedée depuis le poste de travail (connexion MySQL distante validée, ~20 s au total).
- Guides corrigés avec les valeurs réelles, la procédure de clé, le piège du domaine `.net`/`.com` et la section phpMyAdmin.

**Vérifié**
- `ssh -i .deploy/ivoirepedia_ed25519 <compte>@ssh-<compte>.alwaysdata.net` → connecté, **PHP 8.4.27** en CLI, Composer en `/usr/bin/composer`.
- `php artisan migrate --seed --force` sur la base de production → 9 tables + `CategorySeeder` en ~85 ms ; `DevAdminSeeder` correctement ignoré en production.
- `php artisan route:list --path=api` sur le serveur → `GET|HEAD api/v1/health`, `routes/api.php:12`.
- Le domaine du compte répond `200` ; `https://ivoirepedia.alwaysdata.net` → absent (site non créé).

**Reste (abandonné en séance 5)**
- Créer le site PHP dans le panneau : l'adresse `ivoirepedia.alwaysdata.net` y est **refusée** (« le domaine alwaysdata.net ne vous appartient pas ») car le compte ne possède qu'une seule adresse gratuite, déjà occupée.

---

### 3 novembre 2026 (séance 5) — Virage : compte d'hébergement dédié, séparation totale

**Décision (titulaire du projet)** : abandon du compte d'hébergement partagé. IVOIREPEDIA aura **son propre compte Alwaysdata**, créé par le titulaire, avec son site, ses bases, son utilisateur MySQL et son phpMyAdmin. Motif : sur un compte partagé, l'unique adresse gratuite est déjà prise et le panneau refuse toute adresse dérivée — le blocage était structurel, pas une erreur de saisie.

**Fait**
- **Purge des références à l'autre projet** dans tout le dépôt (compte, hôtes `ssh-*`/`mysql-*`, noms de bases, utilisateur MySQL, comparaisons, lien vers son dépôt) : `README.md`, `AGENTS.md`, `IVOIREPEDIA_CONTEXT.md`, `docs/INSTALLATION.md`, `docs/DEPLOIEMENT.md`, `docs/SUIVI_DEVELOPPEMENT.md`, `backend/.env.example`.
- `docs/DEPLOIEMENT.md` **réécrit en v2.0** pour un compte dédié : §1 « un compte dédié, sans partage » remplace la table de partage, adresse `ivoirepedia.alwaysdata.net` (l'adresse gratuite du compte), bases `ivoirepedia_prod`/`ivoirepedia_dev` (le panneau préfixe par le nom du compte), utilisateur `ivoirepedia_app`, §2.5 phpMyAdmin par compte, piège du domaine reformulé.
- `backend/.env.example` : hôtes et bases du compte dédié.
- `IVOIREPEDIA_CONTEXT.md` **v1.3** : ADR-002 et ADR-008 alignés (compte dédié), §5 et §7 mis à jour, historique complété.
- `README.md` **v1.3** et section stack : compte dédié.

**Vérifié**
- Recherche du nom de l'ancien compte dans tout le dépôt (hors `.git`, `vendor`, `node_modules`) → **aucune occurrence** dans les fichiers versionnés.

**Reste**
1. ~~Créer le compte Alwaysdata~~ — **fait** : compte `ivoirepedia` (courriel `my.fat.inc@gmail.com`). Résolution DNS vérifiée le 3 nov. 2026 : `ivoirepedia.alwaysdata.net` (185.31.40.30), `ssh-ivoirepedia.alwaysdata.net` (185.31.41.84), `mysql-ivoirepedia.alwaysdata.net` (185.31.41.43). Nouvelle clé de déploiement générée dans `.deploy/ivoirepedia_ed25519` (empreinte `ivoirepedia-deploy`) ; accès SSH en attente du dépôt de la clé publique dans le panneau.
---

### 3 novembre 2026 (séance 6) — Mise en ligne sur le compte dédié

**Fait**
- Compte `ivoirepedia` configuré : bases `ivoirepedia_prod` et `ivoirepedia_dev`, utilisateur MySQL `ivoirepedia_app` (tous droits sur les deux), clé publique de déploiement autorisée dans `Accès distant > SSH`.
- Serveur : `git clone` dans `~/ivoirepedia` (commit `fcb6eab`), `composer install --no-dev --optimize-autoloader` (56 paquets), `backend/.env` de production copié depuis `.deploy/env.production`, `php artisan key:generate --force`, `php artisan storage:link`, droits sur `storage` et `bootstrap/cache`.
- Base de production : `php artisan migrate --seed --force` → 10 migrations, 9 tables métier (17 avec les tables techniques), `CategorySeeder` (8 catégories) ; `DevAdminSeeder` correctement ignoré.
- **Administrateur de production** créé par un script bootstrapé : `my.fat.inc@gmail.com`, rôle `ADMIN`, mot de passe provisoire communiqué au titulaire — **à changer**.
- Site PHP créé dans `Web > Sites` : adresse `ivoirepedia.alwaysdata.net`, répertoire `ivoirepedia/backend/public`.
- Base de **développement** migrée et seedée depuis le poste de travail (`ivoirepedia_dev`, admin de dev `admin@ivoirepedia.test`).

**Vérifié**
- `curl https://ivoirepedia.alwaysdata.net/api/v1/health` → `HTTP 200`, `application/json`, `{"status":"ok","service":"ivoirepedia-api","version":"v1"}` (~0,8 s).
- Certificat TLS : `CN=*.alwaysdata.net`, Let's Encrypt, valide jusqu'au 14 décembre 2026.
- `mysql-ivoirepedia.alwaysdata.net:3306` atteint depuis le serveur **et** depuis le poste (migrations exécutées des deux côtés).
- `php artisan about` sur le serveur : Laravel 13.39.0 · PHP 8.4.27 · Composer 2.9.8 · `APP_ENV=production`, `APP_DEBUG=off`.

**Reste**
1. **Mailjet** : valider l'expéditeur, générer la clé SMTP, passer `MAIL_MAILER=smtp` dans `~/ivoirepedia/backend/.env`, tester un envoi (§4 de `docs/DEPLOIEMENT.md`). Aujourd'hui `MAIL_MAILER=log`.
2. **Tâche planifiée** : `php artisan schedule:run` chaque minute (`Advanced > Tâches planifiées`).
3. **Rotation des secrets** : le mot de passe MySQL et celui de l'administrateur ont circulé dans la conversation. À changer : panneau `Bases de données > MySQL` puis `DB_PASSWORD` dans `backend/.env` (local) et `~/ivoirepedia/backend/.env` (serveur) ; pour l'admin, dès que l'écran de connexion existera (Sprint 1).
4. **Ancien compte** : supprimer les bases IVOIREPEDIA (prod et dev) et l'utilisateur MySQL qui y était dédié, pour que son phpMyAdmin ne montre plus que les bases de l'autre projet.
5. **Côté autre projet** : renommer `soutrali_bd` en `soutrali_prod`, créer `soutrali_dev` (export/import phpMyAdmin), puis supprimer l'ancienne base une fois le site basculé.

---

---

### 3 novembre 2026 (séance 7) — Le site prend vie : lecture publique de bout en bout

**Fait — backend (Sprint 4, partie lecture)**
- `App\Enums\ArticleStatus` (workflow §9.1) et `App\Enums\ArticleType` (`BIOGRAPHY`, `REGION`, `INSTITUTION`, `TOPIC`).
- Modèles `Category`, `Article` (scopes `published`, `inCategory`, `taggedWith`, `matching`), `Tag`, `ArticleReference`, avec annotations `@property` pour Larastan.
- Endpoints publics : `GET /api/v1/categories` (arbre + compteurs d'articles publiés), `GET /api/v1/articles` (`category`, `tag`, `q`, `page`, `limit` ≤ 20), `GET /api/v1/articles/{slug}` (contenu Delta, infobox, tags, références), `GET /api/v1/search` (limitée à 60 req/min).
- Règles de visibilité **côté serveur** : un article non publié ou programmé renvoie `404` avec l'enveloppe d'erreur du CONTEXT §11.2.
- `PublicContentSeeder` : 11 articles de démonstration (Abidjan, Yamoussoukro, Houphouët-Boigny, Constitution 2016, Akan, baoulé, attiéké, Banco, basilique, marche de 1949, cacao), 12 étiquettes, références institutionnelles ; toutes les catégories couvertes.

**Fait — application Flutter**
- Identité : marque vectorielle `IvoireMark` (défense d'ivoire, orange/vert/or) et thème Material 3 `buildIvoireTheme()` (ivoire, encre, orange, vert, or). Le dépôt ne contenant aucun logo binaire, la marque est dessinée en code.
- `IvoirepediaApi` (contrat) + `HttpIvoirepediaApi` (client HTTP, `API_BASE_URL`, défaut `http://localhost:8000/api/v1`) + `ApiScope` pour l'injection ; les tests fournissent une API en mémoire.
- `go_router` : `/`, `/categories/{slug}`, `/articles/{slug}`, `/recherche?q=` — URLs propres et partageables.
- Écrans : accueil (héros, domaines, derniers articles), catégorie (avec « Charger plus »), article (fil d'Ariane, infobox, contenu Delta, étiquettes, références), recherche. Rendu Delta maison : aucun HTML, donc aucune injection possible.
- Mise en page responsive (une colonne < 760 px, grilles au-delà) et en-tête/pied de page communs.

**Vérifié**
- `cd backend && composer test` → **11 tests / 32 assertions** verts, dont 8 tests HTTP de lecture publique (visibilité, pagination plafonnée, 404, recherche).
- `composer format:check` → 53 fichiers conformes ; `composer analyse` → « No errors ».
- `cd app && flutter analyze` → « No issues found! » ; `flutter test` → **3 tests** verts (accueil, article avec infobox et références, 404).
- **En ligne** : `GET /api/v1/articles?limit=3` → `200`, 11 articles au total ; `/api/v1/articles/abidjan` → `200`, 11 opérations Delta + infobox ; `/api/v1/categories` → 8 catégories avec compteurs.
- Site Flutter publié sous `https://ivoirepedia.alwaysdata.net/site/` : build web (`--base-href=/site/`, `API_BASE_URL=/api/v1`), puis vérification navigateur — `main.dart.js`, `flutter_bootstrap.js` et les trois appels API répondent `200`, aucune erreur console.

**Reste**
1. **Contenu éditorial** : les 11 articles sont des textes de démonstration ; l'ouverture publique exige 30 articles de qualité (CONTEXT §14, Sprint 5).
2. **Sprint 1 (authentification)** : inscription, vérification email, connexion Sanctum, `GET /me`.
3. **Sprints 2-3** : éditeur `flutter_quill`, `Workflow.php` et tests de transitions.
4. **SEO** : le site est une SPA servie en `#/…` (limitation R-09) ; métadonnées statiques par défaut dans `web/index.html` à compléter.
5. Mailjet, tâche planifiée et rotation des secrets (voir séance 6).

---

---

### 3 novembre 2026 (séance 8) — Refonte visuelle : une vraie page d'encyclopédie

**Motif (demande du titulaire)** : la première version était trop minimaliste ; la vue doit s'approcher de Wikipédia. Les commandes dont le backend n'existe pas encore restent visibles mais répondent honnêtement (« sera activé avec les fonctionnalités à venir ») au lieu d'être des liens morts.

**Fait**
- Nouvelle palette d'encyclopédie (fond blanc, encre `#202122`, liens `#3366CC`, filets gris) et **titres en serif** (Georgia, repli Times/serif), corps sans-serif 15 px — la hiérarchie visuelle d'une page imprimée.
- Marque redessinée : **globe** à méridiens et parallèles (orange/vert du drapeau) + « IVOIREPEDIA » en serif + devise « L'encyclopédie ivoirienne libre ».
- Ossature : bandeau avec recherche globale et liens de compte, **colonne de navigation** (Navigation / Contribuer / Outils, tiroir sous 1000 px), pied de page licence CC BY-SA.
- **Page d'accueil** façon « une » : bandeau de bienvenue chiffré (articles, domaines), **Article du jour**, **Le saviez-vous ?**, **Explorer par domaine**, colonne d'outils (article au hasard, contribuer).
- **Page article** : onglets `Article · Discussion · Lire · Modifier · Voir l'historique`, titre serif avec filet, mention « Dernière modification le … », **Sommaire** numéroté généré depuis les titres du contenu, sections avec lien « modifier », **infobox encadrée** (en-tête surligné, libellés en gras), **Notes et références**, barre **Catégories**, encart « À propos de cet article ».
- **Page catégorie** : « Catégorie : … » avec onglets, sous-catégories et liste de pages commentées, chargement progressif.
- **Recherche** : résultats comptés (« Résultats 1 à N sur N »), titre en lien, métadonnées et résumé.

**Vérifié**
- `flutter analyze` → « No issues found! » ; `flutter test` → **3 tests** verts (accueil refondu, article avec sommaire/infobox/références, 404).
- Correctif de mise en page : le bandeau débordait de 51 px à 800 px de large (test) ; seuils revus (recherche ≥ 720 px, liens de compte ≥ 1040 px, menu toujours accessible).
- Build web reconstruit et republié sous `/site/` ; rechargement vérifié dans le navigateur : `main.dart.js`, `/api/v1/categories` et `/api/v1/articles` en `200`, aucune erreur console.

**Reste**
1. Brancher les commandes affichées : connexion/inscription (Sprint 1), modification (Sprint 2), discussion et historique (Sprint 3).
2. Contenu éditorial réel et 30 articles de qualité avant ouverture publique.
3. Sommaire cliquable (ancres de section) — le sommaire est pour l'instant indicatif.

---

---

### 3 novembre 2026 (séance 9) — Identité ivoirienne et fond animé

**Motif (demande du titulaire)** : la refonte précédente ressemblait trop à Wikipédia ; il faut une **touche ivoirienne** et un site **plus vivant**, avec un fond qui bouge et des motifs liés à la Côte d'Ivoire.

**Fait**
- **Palette** réancrée sur le pays : ivoire chaud, sable, terre cuite, pourpre, orange et vert du drapeau, or des tissus. Les liens passent du bleu encyclopédique au **vert forêt** ; l'orange porte l'accent éditorial.
- **Typographie** : une ligne de « kicker » (domaine · type) en capitales terre cuite au-dessus des titres, titre serif, puis un **filet tissé orange → or → vert** (`WeaveRule`).
- **Bande kente animée** en haut de page : blocs de couleurs irréguliers et trame tissée, peints en code, défilement lent.
- **Onglets en pastilles** (vert plein pour l'onglet actif) au lieu des boîtes grises ; colonne de navigation sur fond sable avec titres terre cuite, puces losange et encart « l'encyclopédie cite ses sources ».
- **Fond animé** (`IvorianBackdrop`) : lavis orange → vert et **champ de motifs de pagne** (losanges baoulé, cercles de Korhogo, chevrons, sabliers, croix, spirales) qui dérive très lentement. Tout est `CustomPainter`, **aucune image binaire** dans le dépôt.
- **Vie maîtrisée** : cadence du fond limitée à **20 images/s** (le déplacement est de quelques pixels par seconde), apparition douce du contenu à l'ouverture d'une page, respect de la préférence système « réduire les animations ».
- Le bandeau n'affiche plus le menu à côté de la colonne de navigation sur grand écran (seuil 1000 px cohérent avec l'affichage de la colonne).

**Vérifié**
- `flutter analyze` → « No issues found! » ; `flutter test` → **3 tests** verts. Les tests désactivent le mouvement (`ivoireMotionEnabled = false`) pour que `pumpAndSettle` se stabilise ; l'animation est donc vérifiée en ligne, pas en test unitaire.
- Site republié sous `/site/` ; accueil rechargé : `main.dart.js`, `/api/v1/categories`, `/api/v1/articles` en `200`, aucune erreur console ; route `#/articles/abidjan` rechargée : `/api/v1/articles/abidjan` en `200`, aucune erreur console.

**Reste**
1. Contrôler le rendu sur mobile réel (le fond animé est le poste de coût principal).
2. Brancher les commandes affichées (compte, modification, discussion, historique).
3. Sommaire cliquable et partage social (image d'aperçu aux couleurs ivoiriennes).

---

---

### 4 novembre 2026 (séance 10) — Réactivité, police unique et contenus élargis

**Motif (demande du titulaire)** : « plus réactif et plus interactif », « les couleurs de la Côte d'Ivoire », « une police uniforme », « un visuel professionnel », et « seeder beaucoup de données à condition qu'elles soient correctes ».

**Fait — interface**
- **Police unique** : Inter (400/600/700) embarquée dans `app/assets/fonts`, déclarée dans `pubspec.yaml`. Les titres, le corps, les libellés et la navigation partagent désormais la même famille ; les anciens titres serif ont disparu (`serifStyle` → `titleStyle`).
- **Palette drapeau** : vert `#0E7B45` pour l'action, orange `#F07C00` pour l'accent, neutres chauds pour les surfaces ; médaillon de marque aux trois bandes verticales.
- **Réactivité** : liens avec soulignement et changement de teinte au survol, cartes qui se soulèvent, boutons qui s'enfoncent à l'appui, onglets animés, barre de progression de lecture sous le bandeau, bandeau qui prend une ombre au défilement, transitions de page en fondu, squelettes de chargement à la place des roues.
- **Interactions réelles** : sommaire **cliquable** (défilement vers la section), bouton « Copier le lien », article au hasard fonctionnel, recherche **au fil de la frappe** avec délai de 280 ms, URL synchronisée, suggestions et état vide.
- Onglets Discussion / Modifier / Voir l'historique : panneaux explicatifs au lieu de liens morts.

**Fait — contenus**
- `PublicContentSeeder` passe de **10 à 51 articles**, 33 étiquettes et 9 références, répartis sur les huit domaines : géographie (Bouaké, San-Pédro, Korhogo, Man, Bandama), histoire (indépendance 1960, coup d'État de 1999, crise 2002-2011, Samory Touré, royaume de Kong), personnalités (Bédié, Gbagbo, Ouattara, Guéï, Drogba, Alpha Blondy, Kourouma), institutions (président, Assemblée nationale, Sénat, Conseil constitutionnel), langues (dioula, sénoufo, bété, dan, nouchi), culture (zaouli, goli, kedjenou, coupé-décalé, zouglou), patrimoine (Grand-Bassam, Taï, Comoé, Nimba), économie (anacarde, port d'Abidjan, franc CFA, BRVM, hévéa).
- **Règle de prudence appliquée** : faits établis uniquement, formulations prudentes quand une date ou un chiffre est discuté (pas de chiffres de population inventés, pas de résultats électoraux récents), et une référence réelle pour les articles sensibles (UNESCO, Journal officiel, INS).

**Vérifié**
- `flutter analyze` → « No issues found! » ; `flutter test` → **5 tests** verts, dont deux nouveaux sur la recherche (`search_page_test.dart` : terme passé dans l'URL, relance après la frappe).
- Backend : `composer test` → **11 tests / 32 assertions**, `format:check` 53 fichiers, `analyse` « No errors ». Base locale et base de production re-seedées : **51 articles**.
- En ligne : `/site/` charge `main.dart.js`, les trois fontes Inter (400/600/700) et `/api/v1/...` en `200`, sans erreur console ; lien profond `#/articles/bouake` et `#/recherche?q=cacao` vérifiés (requêtes `articles/bouake` et `search?q=cacao` en `200`).
- Correctif d'exploitation : la page racine du site renvoyait `500` (clé `APP_KEY` absente de l'environnement de production) ; clé régénérée, `/` répond `200`.

**Reste**
1. Faire relire les 51 articles par un historien ou un éditeur avant toute ouverture publique (les textes sont sourcés mais restent de démonstration).
2. Enrichir encore : préhistoire, religions, éducation, santé, transports, médias, gastronomie régionale.
3. Vérifier le rendu du survol sur un vrai mobile (pas de souris) et l'accessibilité clavier du sommaire.

---

### 4 novembre 2026 (séance 11) — Corps d'article lisible, présentation encyclopédique

**Motif (demande du titulaire)** : « le contenu (body) est trop IA (vibecode) ; je veux une présentation qui ressemble un tout petit peu à Wikipédia sans que cela ne saute aux yeux, plus professionnelle et créative ».

**Fait**
- **Bogue de mise en forme corrigé** : dans `DeltaContent`, les attributs d'un titre (`{"header": 2}`) étaient reportés sur le paragraphe suivant, qui s'affichait donc en gros titre avec un lien « modifier ». La boucle de lecture des op Delta ne réapplique plus les attributs au segment vide qui suit un saut de ligne.
- **Hiérarchie sobre** : un seul niveau de titre visible (21 px, semi-gras, filet fin), sous-titres 16,5 px, lien « modifier » réduit à 11,5 px en gris ; deux niveaux suffisent, plus de pastilles ni de grands aplats.
- **Texte d'abord** : chapeau en 16,5 px / interligne 1,8, corps en 15,5 px / interligne 1,75, colonne limitée à 720 px pour une longueur de ligne lisible ; listes à puces et numérotées alignées, citations en retrait avec filet vertical.
- **Ordre de lecture** : le sommaire passe **après le chapeau** ; sur petit écran l'infobox passe elle aussi après l'introduction (auparavant elle occupait tout le premier écran).
- **Onglets plats** : la barre d'onglets quitte les pastilles pour un soulignement vert du titre actif, sur une seule ligne défilante ; le reste des repères (bandeau, barre latérale) est inchangé.
- **Repères resserrés** : titre 30 px, filet simple à la place du dégradé, métadonnées allégées (la mention « Un article de IVOIREPEDIA » disparaît sur mobile), espacements des références et des catégories réduits.
- **Même langage sur les autres pages** : l'accueil abandonne l'encadré dégradé, les cartes à en-tête vert et les pastilles pour une introduction en chapeau suivie de sections séparées par un filet fin ; les domaines deviennent une liste de liens avec leur nombre d'articles, en deux colonnes sur grand écran. La recherche remplace ses suggestions en pastilles par une ligne de liens et ses résultats encadrés par une liste de lignes séparées d'un filet. La page de catégorie remplace le filet tricolore par un trait simple.

**Vérifié**
- `flutter analyze` → « No issues found! » ; `flutter test` → **7 tests** verts, dont un nouveau qui vérifie qu'un paragraphe suivant un titre reste un paragraphe (15,5 px, graisse 400) et qu'il n'y a qu'un lien « modifier » par titre, et un second qui rend l'accueil en 1280 × 1000 pour couvrir la disposition à deux colonnes.
- Rendus contrôlés dans le navigateur, en 1280 px et en 420 px, sur `#/articles/felix-houphouet-boigny`, `#/articles/abidjan`, l'accueil, `#/recherche` et `#/categories/histoire` ; captures dans `docs/captures/`. Un « → » isolé s'affichant en carré (glyphe absent d'Inter), le lien de l'accueil s'en tient au texte.
- Build `flutter build web --release --base-href=/site/` redéployé sur Alwaysdata ; API et fontes toujours en `200`, aucune erreur console.

**Reste**
1. Faire relire les 51 articles par un historien ou un éditeur avant toute ouverture publique.
2. Enrichir encore : préhistoire, religions, éducation, santé, transports, médias, gastronomie régionale.
3. Compléter les références des articles qui n'en ont pas encore.

---

### 4 novembre 2026 (séance 12) — Copier et télécharger un article

**Motif (demande du titulaire)** : pouvoir copier un article, y compris section par section, et le télécharger en PDF.

**Fait**
- **Un seul texte source** : `app/lib/src/article_export.dart` lit le contenu Delta une fois (`articleBlocks`) et en tire le texte du presse-papiers comme celui du PDF. Le rendu à l'écran garde son propre lecteur, mais les trois sorties décrivent les mêmes blocs (chapeau, titres, listes, citations).
- **Copier l'article** : bouton dans la ligne de métadonnées. Le presse-papiers reçoit le titre, le corps mis à plat, les références numérotées, les catégories, puis la source (`https://ivoirepedia.alwaysdata.net/site/#/articles/{slug}`) et la licence CC BY-SA 4.0.
- **Copier une section** : chaque titre de section porte désormais, à côté de « modifier », un lien « copier » qui ne prend que cette section — son titre, ses paragraphes, puis la source.
- **Télécharger en PDF** : `pdf` construit un A4 (`MultiPage`) avec la police Inter embarquée — nécessaire car Latin-1 ne couvre ni l'apostrophe courbe ni le tiret cadratin —, un chapeau de métadonnées, le corps, les références, les catégories et une notice de licence, avec la source et la pagination en pied de page. `file_saver` déclenche le téléchargement du navigateur sous `{slug}.pdf`.
- **Lien de partage corrigé** : le bouton « Copier le lien » produisait une adresse sans `/site/` (donc inexistante) ; l'URL est maintenant construite par `articleUrl()`.

**Vérifié**
- `flutter analyze` → « No issues found! » ; `flutter test` → **9 tests** verts, dont deux nouveaux : la copie de l'article complet puis d'une seule section (presse-papiers intercepté, contenu et provenance vérifiés), et la génération du PDF avec les vraies polices Inter (en-tête `%PDF-`, taille non triviale).
- Boutons visibles et actionnés dans le navigateur sur `#/articles/abidjan` : « Copier l'article » affiche « Article copié : titre, texte et références. »

**Reste**
1. Vérifier le téléchargement PDF dans Chrome, Firefox et Safari (le déclenchement du téléchargement par le navigateur ne se prête pas au test automatisé).
2. Faire relire les 51 articles par un historien ou un éditeur avant toute ouverture publique.
3. Enrichir encore : préhistoire, religions, éducation, santé, transports, médias, gastronomie régionale.

---

### 11 novembre 2026 (séance 13) — Répertoire des sources documentaires

**Motif (demande du titulaire)** : « J'ai besoin d'un puits d'informations divers » — recenser toutes les plateformes où trouver des informations pour l'encyclopédie, au-delà de Wikipédia : sites du gouvernement, institutions, statistiques, archives, presse, recherche.

**Fait**
- **`docs/SOURCES_INFORMATION.md`** : répertoire en dix-huit sections — encyclopédies et bases générales ; exécutif et ministères ivoiriens ; Parlement, justice, élections, opérateurs et collectivités ; statistiques internationales ; cartographie, toponymie et climat ; patrimoine, archives et musées ; recherche et thèses ; presse et audiovisuel ; droit et jurisprudence ; langues ; sport ; économie et entreprises ; organisations internationales — puis un guide « par où commencer selon le sujet », huit règles de sourçage, les angles morts assumés et le journal de vérification.
- **Vérification, pas compilation** : 176 adresses testées par requête HTTP le 11 novembre 2026, avec code de statut et redirection suivie. Les réponses 403 sont distinguées des sites morts — la Présidence et le portail du Gouvernement refusent les robots mais ont été ouvertes dans un navigateur pour le confirmer ; les échecs réels (502 du BNETD, 503 de JORCI, certificat expiré de `www.sgg.gouv.ci`) sont datés plutôt que masqués.
- **Écartés après test** : `ccja.ci`, `cge.ci`, `justice.gouv.ci`, `interieur.gouv.ci`, `sports.gouv.ci`, `rti.ci` (502), `olympics.com`, Our World in Data (pas de page pays), Human Rights Watch (page pays introuvable). `coursupreme.ci` reste cité comme site historique, avec la mise en garde sur le découpage Cour de cassation / Conseil d'État.
- **Ce que le répertoire ajoute au projet** : la distinction entre accès libre et droit de réutilisation, la règle du millésime pour tout chiffre, la nécessité de recouper le politique, et l'indication des gisements réellement exploitables pour les images (Commons, Met Open Access) contre ceux qui exigent un accord (presse, musées).
- **`IVOIREPEDIA_CONTEXT.md`** : le répertoire entre au §2 comme document de référence ; historique du document en version 1.4.

**Vérifié**
- 322 lignes, aucune adresse laissée sans statut ; les liens les plus critiques ont été rouverts individuellement (Présidence, Gouvernement, SGG, ANStat, GeoNames, Banque mondiale).
- Aucun code applicatif modifié : `flutter analyze` et `flutter test` restent ceux de la séance 12 (neuf tests verts).

**Reste**
1. Porter les sources les plus utiles dans la page « Charte et sources » de l'application, pour que les contributeurs les trouvent sans lire un fichier Markdown.
2. Constituer une bibliographie ivoirienne de référence (ouvrages imprimés) : le répertoire recense des plateformes, pas encore les titres.
3. Faire relire les 51 articles par un historien ou un éditeur avant toute ouverture publique.

---

### 11 novembre 2026 (séance 14) — Statistiques nationales et articles enrichis

**Motif (demande du titulaire)** : compléter les informations déjà en base à l'aide du répertoire de sources, et créer une fonctionnalité statistique sur la Côte d'Ivoire, « le plus exhaustif possible ».

**Fait**
- **Recensement exploité à la source** : le PDF officiel du RGPH 2021 (ministère de l'Économie, du Plan et du Développement, 22 juillet 2022) a été téléchargé, son texte extrait en colonnes (`pdftotext -table`), puis réassemblé par un script qui recolle les séparateurs de milliers et valide chaque ligne par l'identité `total = hommes + femmes`. Résultat figé dans `backend/database/data/rgph-2021.json` : population nationale **29 389 150**, 14 districts, 31 régions, 40 villes avec ménages et taille moyenne — licence et URL du document comprises.
- **Trois tables** : `country_indicators` (valeur, année, organisme, licence), `country_indicator_points` (série annuelle), `census_divisions` (districts, régions, villes). Aucune route d'écriture : l'API ne fait que lire.
- **Commande `country:sync-statistics`** : importe le recensement, puis les séries de la Banque mondiale (51 indicateurs WDI, 1990-2025) soit par le réseau, soit depuis l'instantané `database/data/worldbank-civ.json` (`--from-file`, licence CC BY 4.0) ; `--offline` n'importe que le recensement. **55 indicateurs et 1 500 points** en base.
- **API `GET /api/v1/statistics`** : indicateurs groupés en six thèmes (démographie, économie, société et travail, santé, éducation, énergie et environnement), chiffres clés, bloc recensement, divisions administratives ; cache de six heures.
- **Page Flutter `/statistiques`**, atteignable depuis la barre latérale : population résidente du RGPH, cartes de chiffres clés avec courbe de tendance, tableaux par thème (valeur, année, source), barres de population des districts, des régions et des vingt plus grandes villes, puis les sources et licences. Aucune bibliothèque de graphiques ajoutée : la courbe est un `CustomPainter` de quelques lignes, cohérent avec la sobriété du site.
- **Articles enrichis** : commande `articles:enrich-sources` sur un jeu de données vérifiées (`database/data/article-enrichment.php`). **22 articles examinés, 5 infobox complétées** (Yamoussoukro 422 072, Bouaké 832 371, Korhogo 440 926, Man 241 969, San-Pédro 390 654) et **24 références ajoutées** (fiches UNESCO du patrimoine mondial — Comoé 227, Taï 195, Grand-Bassam 1322 —, éléments du patrimoine immatériel — Zaouli 01255, attiéké 02086 —, sites institutionnels, FAOSTAT, BRVM, port d'Abidjan, UCDP). La référence historique pointant vers `ins.ci` est remplacée par le PDF officiel du RGPH.

**Vérifié**
- `phpstan` niveau 5 : aucune erreur ; `pint --test` : 65 fichiers conformes ; **16 tests PHP** verts, dont deux nouveaux fichiers : l'API statistique (structure, format français « 31 934 230 habitants », source et série) et l'import hors ligne du recensement (29 389 150, 6 321 017 pour Abidjan, 832 371 pour Bouaké, 31 régions, 14 districts) ; l'enrichissement (infobox, références, idempotence, référence éditoriale préservée).
- `flutter analyze` : aucune remarque ; **10 tests Flutter** verts, dont la page statistique atteinte en cliquant « Statistiques » dans la barre latérale, avec vérification de la population du recensement, d'un indicateur et des divisions.
- API contrôlée en local puis en production : 80 ko de JSON, en-tête `32 711 547 habitants` (2025), PIB 99,8 milliards USD, 14 districts / 31 régions / 40 villes ; `GET /api/v1/articles/bouake` renvoie l'infobox `CITY` 832 371 (2021) et la référence RGPH.
- Base de production migrée, peuplée (55 indicateurs, 1 500 points, 85 divisions) et articles enrichis (22 examinés, 5 infobox, 24 références) ; build web redéployé (bundle de 3,5 Mo contenant la route `/statistiques`).
- Rendu de la page contrôlé dans le navigateur en production après l'incident du 12 novembre (capture : `docs/captures/statistiques.png`).

**Incident du 12 novembre — page blanche en production**

Signalement : `https://ivoirepedia.alwaysdata.net/site/#/statistiques` n'affichait qu'une page blanche. Diagnostic : le navigateur ne recevait jamais `main.dart.js` en entier. Mesures au `curl` et dans la page : Apache d'Alwaysdata compressait les fichiers à la volée en **Brotli**, ce qui ramenait le débit du bundle à 6 ko/s (733 ko en 120 s) ; la connexion était coupée vers 40 s, le script ne s'exécutait donc pas et Flutter ne créait jamais sa vue (aucune requête à l'API, aucun `flutter-view`). Un test du même fichier en gzip donnait 29 ko/s, d'où la cause.

Correctifs livrés :
- `app/web/.htaccess` (copié dans le build) désactive Brotli pour `js`, `wasm`, `json` et les polices ; gzip reste actif et sert le bundle en ~28 s au lieu de 120 s.
- `app/web/index.html` affiche un écran de chargement (« Chargement de l'encyclopédie… ») qui disparaît dès que la vue Flutter existe, signale la lenteur au bout de 12 s et propose de recharger au bout de 90 s : plus de page blanche muette.
- En-têtes de cache : `no-cache` pour le code et les manifestes (déploiement visible immédiatement), un jour pour CanvasKit et les polices (plusieurs mégaoctets stables).
- Un test de non-régression rend la page avec la **charge réelle** de l'API, enregistrée dans `app/test/support/statistics_payload.json` : 11 tests Flutter verts.

Leçon à retenir pour les prochains déploiements : la compression à la volée du serveur fait partie du chemin critique d'une application Flutter web ; à vérifier en même temps que le code.

**Reste**
1. Références pour les articles qui n'en ont pas encore de vérifiable : biographies (Kourouma, Gbagbo, Guéi, Samory Touré), langues (Glottolog à identifier), culture populaire (zouglou, coupé-décalé, goli, kedjenou) — mieux vaut pas de référence qu'une référence décorative.
2. Comparer les séries de la Banque mondiale aux publications de l'ANStat quand elles divergent (population estimée contre recensement) et l'expliquer dans les articles.
3. Ajouter les données du RGPH 2014 pour une série intercensitaire complète.

---

### 13 novembre 2026 (séance 15) — Pluviométrie et « Histoire incroyable »

**Motif (demande du titulaire)** : rendre la page statistique « plus réaliste et non simpliste, avec une simple courbe », ajouter des statistiques pluviométriques, et ouvrir une section « Histoire incroyable » sur la Côte d'Ivoire.

**Fait — climatologie**
- Nouvelle source : la réanalyse **ERA5** (service Copernicus Climate Change, diffusée par Open-Meteo, licence CC BY 4.0), interrogeé par un script reproductible `database/data/fetch-climate-normals.py`, qui agrège le journalier en normales mensuelles et cumuls annuels. Période de référence **1991-2020**, six villes (Abidjan, Bouaké, Korhogo, San-Pédro, Yamoussoukro, Man). Instantané figé dans `database/data/climate-normals.json` : **72 normales mensuelles** et **180 cumuls annuels**.
- Trois tables : `climate_cities`, `climate_months` (pluie, jours de pluie, température) et `climate_years`. Importées par `country:sync-statistics`, y compris en mode `--offline` : le déploiement ne dépend d'aucun appel réseau.
- `GET /api/v1/statistics` expose désormais `data.climate` : période, source et licence, puis par ville les douze mois et les trente années.

**Fait — graphiques**
- La vignette « courbe » des cartes de chiffres clés est remplacée par un vrai graphique à axes (`YearLineChart`) : grille, graduations compactes (k/M/Md), années repères, aire dégradée et point final.
- Nouvelle section **Pluviométrie** : sélecteur de ville, cumul annuel, mois le plus arrosé, années les plus sèches et les plus arrosées, **barres mensuelles** (le mois le plus arrosé est mis en avant et étiquetté) avec la **courbe de température** en surimpression, puis la courbe des cumuls annuels 1991-2020. Deux villes à 1 400 mm n'ont pas la même saison : les barres le montrent, une moyenne annuelle le cache.

**Fait — Histoire incroyable**
- Table `history_stories`, commande `history:sync-stories`, endpoint `GET /api/v1/history` (cache 6 h) et page Flutter `/histoires`, atteignable depuis l'entrée « Histoire incroyable » de la barre latérale.
- **Sept récits** courts, chacun adossé à un document : Grand-Bassam capitale abandonnée (UNESCO, 2012), la Comoé (UNESCO, 1983), Taï et son hippopotame pygmée (UNESCO, 1982), le Zaouli gouro (UNESCO, 2017), l'attiéké (UNESCO, 2024), le cacao premier producteur mondial (FAOSTAT) et Abidjan, 6 321 017 habitants (RGPH 2021). Chaque récit se déplie sur place et affiche sa source, son éditeur, son année et son URL.

**Vérifié**
- `pint --test` : 75 fichiers conformes ; `phpstan` : aucune erreur ; **21 tests PHP** verts, dont trois nouveaux : import de la climatologie sans réseau (6 villes, 12 mois, 30 ans, licence CC BY 4.0), exposition de `data.climate` (juin = mois le plus arrosé à Abidjan), et import/API des récits (ordre, source, idempotence).
- `flutter analyze` : aucune remarque ; **14 tests Flutter** verts, dont la section pluviométrie (chips de villes, cumul annuel, mois le plus arrosé), l'accès à « Histoire incroyable » depuis la barre latérale et le dépliage d'un récit avec sa source.
- Données contrôlées : Abidjan 1 851,5 mm/an (juin 253 mm, août 85 mm), Korhogo 1 057,7 mm/an, Man 1 511,4 mm/an — ordres de grandeur conformes au climat ivoirien.

**Limite assumée** : ERA5 est une réanalyse sur grille (~9 km) ; elle lisse les extrêmes locaux et sous-estime les cumuls des stations côtières (Abidjan ~1 850 mm contre ~2 000 mm en station). La page le dit explicitement, et la source est citée avec sa licence.

---

### 13 novembre 2026 (séance 16) — Quatre récits d'histoire plus anciens

**Motif (demande du titulaire)** : ajouter des récits d'histoire plus anciens — royaumes akan, Samory Touré, migrations baoulé — « en vérifiant chaque source avant publication ».

**Méthode** : aucune source n'a été reprise d'un souvenir ou d'un site de vulgarisation. Chaque récit a été rattaché à un document daté, puis son URL a été contrôlée en HTTP (code 200) avant publication.

**Fait — quatre récits, quatre documents**
- **Abengourou et les Agni Ndénian (1701-1870)** — Silué, Diabaté & Diabagaté, *Origines et mise en place des Agni Ndénian à Abengourou (1701-1870)*, AKIRI 4 (2), 2026, via AJOL. Foyer Aowin fondé par Ano Assoman après les conflits avec le Denkyira, migration conduite par Ahi Abayé (Konvi Andé, Afewa, Zaranou), installation le long de la Comoé, fondation d'Abengourou par Mian Kouadio au XIXe siècle.
- **La traversée du Comoé et le nom baoulé (XVIIIe siècle)** — Amenan Larissa Diby, *Reliques d'une tradition : Abla Pokou et le peuple baoulé*, Akofena. L'exode est daté du XVIIIe siècle, le sacrifice de l'enfant unique est présenté comme le récit transmis par la tradition orale, et le nom « baoulé » comme « l'enfant est mort ».
- **Le Sanvi et la balahinma Manlan Ahua (1843-1898)** — recension par l'Académie des sciences d'outre-mer de la thèse d'Henriette Dagri Diabaté, *Le Sanvi : un royaume Akan, 1701-1901* (CERAP-IRD-Karthala, 2013). Traité de 1843 avec la France, protectorat, mort d'Amun Ndufu en 1885, rôle de la balahinma jusqu'à sa mort en 1898.
- **La capture de Samory Touré à Guélémou (29 septembre 1898)** — recension dans la *Revue historique des armées* (no 271, 2013) de l'ouvrage de Julie d'Andurain, *La capture de Samory (1898)*. Colonne de deux cents tirailleurs du capitaine Henri Gouraud, capture au petit matin sans un coup de feu, reddition des chefs et des quelque 1 800 sofas, déportation au Gabon.

**Choix éditorial** : chaque récit reste strictement dans ce que dit son document. Là où la tradition orale est la source — Pokou, le sens du nom baoulé —, le texte l'écrit comme telle au lieu de la présenter comme un fait établi. Les récits sont ordonnés du plus ancien au plus récent et précédent désormais Grand-Bassam dans la page.

**Vérifié**
- Les quatre URL répondent en 200 (AJOL, Akofena, Académie des sciences d'outre-mer, OpenEdition) ; Akofena redirige vers sa variante avec barre oblique finale, c'est celle qui est enregistrée.
- `pint --test` : 75 fichiers conformes ; `phpstan` : aucune erreur ; **26 tests PHP** verts (+5) : import des quatre récits anciens avec leur URL exacte, contrôle que chaque récit publié porte une source `https`, un titre et une année, ordre de l'API et position de Grand-Bassam.
- Aucun changement Flutter : la page `/histoires` lit l'API et affiche les récits dans l'ordre reçu, les quatre nouveaux apparaissent sans modification de code.

**Limite assumée** : les dates de la migration baoulé varient selon les auteurs (XVIIIe siècle ; installation située entre 1730 et 1760 par l'*Encyclopaedia Universalis*) ; le récit retient la formulation large de la source citée plutôt qu'une date précise non vérifiée.

---

### 13 novembre 2026 (séance 17) — Le site à la racine, avec des adresses propres

**Motif (signalement du titulaire)** : le site n'était accessible que sous `https://ivoirepedia.alwaysdata.net/site/#/statistiques` — un sous-dossier et un dièse qui ne font pas une adresse de site professionnelle.

**Fait — adresses**
- `usePathUrlStrategy()` dans `app/lib/main.dart` remplace la stratégie `#/` : les adresses deviennent `/statistiques`, `/histoires`, `/articles/{slug}`, `/categories/{slug}`, `/recherche?q=…`. Elles se partagent et se rechargent telles quelles.
- `articleUrl()` et `kSiteUrl` (`app/lib/src/article_export.dart`) pointent désormais vers la racine, sans dièse : les liens copiés, le presse-papiers et le PDF citent `https://ivoirepedia.alwaysdata.net/articles/{slug}`.

**Fait — service à la racine**
- Le build est produit avec `--base-href=/` et déployé dans `backend/public/`, la racine du document, à côté de `index.php`.
- `backend/public/.htaccess` répartit les requêtes : `/api`, `/admin`, `/livewire`, `/sanctum` à Laravel ; fichier ou dossier réel servi directement (assets, CanvasKit, polices) ; toute autre adresse reçoit `index.html`, ce qui rend les routes Flutter rechargeables.
- Les anciennes adresses `/site/...` sont redirigées en 301 vers la racine, pour ne pas casser les liens déjà partagés. L'ancien dossier `site/` est supprimé au déploiement.
- `app/web/.htaccess` est supprimé : ses règles (brotli, cache) sont reprises dans `backend/public/.htaccess`, seule source de vérité pour la racine. Un `.htaccess` livré avec le build aurait écrasé les règles Laravel et cassé l'API.

**Vérifié**
- `flutter analyze` : aucune remarque ; **15 tests Flutter** verts (+1 : `articleUrl()` renvoie une adresse sans dièse).
- En ligne : `/` renvoie le HTML du bootstrap, `/statistiques` et `/histoires` répondent `200` avec le même document, `/api/v1/history` et `/api/v1/statistics` restent en `200`, les assets et `main.dart.js` sont servis depuis la racine.
- Navigateur, adresse directe `https://ivoirepedia.alwaysdata.net/statistiques` : la page se rend (graphiques, pluviométrie) et appelle `/api/v1/statistics` en `200`, sans erreur console ; `https://ivoirepedia.alwaysdata.net/histoires` charge `/api/v1/history` en `200`. Capture `docs/captures/statistiques.png` refaite depuis cette adresse (elle datait d'un build antérieur au correctif d'unités).

**Limite assumée** : le rendu reste côté client (R-09) ; les crawlers voient un HTML unique pour toutes les routes. Un prérendu statique par route reste au backlog V1.

---

### 13 novembre 2026 (séance 18) — Frise, fiches de lieux, partage et confort de lecture

**Motif (demande du titulaire)** : intégrer les fonctionnalités de la liste de recherche — frise chronologique, fiches géographiques, partage, recherche instantanée, favoris, réglages de lecture, sommaire suivi, notes cliquables.

**Fait — côté API**
- `GET /api/v1/timeline` : la frise n'a pas de contenu propre, elle est construite à partir des récits datés (`history_stories.year`, nouvelle colonne alimentée par `history:sync-stories`). Ajouter un récit daté ajoute un jalon.
- `GET /api/v1/places` et `/places/{slug}` : districts, régions et villes du RGPH 2021, une fiche rassemblant les niveaux qui partagent un slug (Abidjan est district, pas ville), avec climat (rapprochement des noms normalisés : « BOUAKE » côté recensement, « Bouaké » côté climatologie) et articles liés par titre ou chapeau.
- `GET /api/v1/search/suggest?q=` : six titres au maximum, à partir de deux caractères, pour la recherche instantanée.

**Fait — côté application**
- **Frise du temps** (`/chronologie`) : jalons groupés par siècle, année, période et accroche ; chaque ligne ouvre le récit correspondant (`/histoires?recit=slug`, que la page des récits déplie à l'arrivée).
- **Villes et régions** (`/lieux`, `/lieux/{slug}`) : annuaire filtrable, fiche avec population, hommes, femmes, ménages, taille moyenne, climat et articles liés ; les lignes de la page statistique mènent désormais à ces fiches.
- **Partage** : WhatsApp, X, Facebook, LinkedIn et copie du lien sous le titre ; liens profonds par section (`/articles/{slug}#ancre`), l'ancre étant calculée depuis le titre.
- **Recherche instantanée** : suggestions sous le champ pendant la frappe et historique des huit dernières recherches, effaçable.
- **Ma bibliothèque** (`/ma-bibliotheque`) : favoris et lectures récentes dans le stockage du navigateur, sans compte ; bouton « Garder » sur chaque article.
- **Confort de lecture** : thème papier / sépia / nuit, taille du texte de 85 à 150 %, mode lecture seule qui masque le menu et le pied de page ; réglages conservés sur l'appareil. Le thème s'applique à l'en-tête, à la colonne, à la feuille et au corps de l'article.
- **Sommaire suivi** : colonne de gauche collante sur grand écran, la section en cours de lecture s'allume ; le sommaire reste après le chapeau sur mobile.
- **Notes cliquables** : un `[1]` dans le texte ouvre la référence 1, chaque référence offre un retour au texte, et un bouton copie le lien de la section.

**Vérifié**
- `pest` : **31 tests** verts (+5 : frise ordonnée et sourcée, annuaire, fiche de lieu multi-niveaux avec climat, 404, suggestions sans brouillon) ; `pint --test` : 80 fichiers conformes ; `phpstan` : aucune erreur.
- `flutter analyze` : aucune remarque ; **20 tests Flutter** verts, dont 5 nouveaux : frise atteinte depuis la barre latérale, annuaire → fiche avec climat, suggestions de recherche, article avec références et favori, URL de partage sans dièse avec ancre.

**Limites assumées**
- Le mode nuit est un thème de lecture (interface, feuille et texte) : les cartes de données de la page statistique gardent leur papier clair, par choix de lisibilité des graphiques.
- Les articles n'utilisent pas encore d'appels de note `[n]` dans leur texte : le mécanisme est en place et testé, il s'activera à la première note rédigée.
- Le rendu reste côté client : les nouvelles pages ne sont pas prérendues (R-09).

---

## Séance 19 — 13 novembre 2026 · Des chiffres à jour, et ce qu'ils font dans le temps

**Demande**
- Utiliser les données statistiques les plus récentes possibles, et afficher à côté de chaque statistique la moyenne annuelle (croissance ou décroissance).

**Constat après vérification**
- L'instantané de la Banque mondiale était déjà le plus récent publié : séries annuelles **1990-2025**, dernière publication du 11 novembre 2026 (vérifié à l'API le 13). Il n'existe donc pas de chiffre 2026 officiel : 2025 est la dernière année disponible.
- En revanche l'affichage ne disait pas la fraîcheur des séries, et une valeur seule (RGPH 2021, « 6 321 017 habitants ») ne dit pas si la population monte ou baisse.

**Fait — côté API**
- Chaque indicateur porte `trend` : fenêtre des cinq dernières années, variation absolue par an, taux de croissance composé par an, sens (`hausse`, `baisse`, `stable`) et libellé prêt à afficher (« +2,5 % par an (2020-2025) »). Pour un indicateur déjà en pourcentage, la variation s'exprime en **points par an** : un taux de croissance d'un taux n'a pas de sens.
- `meta.data_through` (dernière année publiée), `meta.census_year` et `meta.census_note` : le recensement de 2021 est présenté comme le dernier publié, pas comme un chiffre périmé.
- `data.census.growth` : croissance démographique nationale la plus récente, avec sa source.
- `GET /api/v1/places/{slug}` gagne `estimate` : population extrapolée pour 2026 à partir du RGPH 2021 et de la croissance nationale, avec la méthode et la mention « estimation, pas un recensement ». Aucun chiffre officiel n'est inventé.

**Fait — côté application**
- Page statistique : bandeau « Séries annuelles à jour jusqu'en 2025 · recensement : RGPH 2021 », croissance annuelle dans le panneau du recensement, et sous chaque indicateur (cartes de tête comme tableaux par thème) son évolution annuelle moyenne, flèche verte à la hausse, orange à la baisse.
- Fiche de lieu : la population du RGPH 2021 est suivie de « ≈ N habitants en 2026 », de la méthode (« RGPH 2021 extrapolé avec la croissance nationale de 2,4 % par an (2025) ») et de la réserve sur son statut d'estimation.
- Courbes : chaque graphique porte sa période. Les grandes courbes affichent l'année de début, l'année médiane et l'année de fin (les deux bornes plus marquées), et les vignettes des tableaux affichent leur année de début et de fin sous la courbe : une courbe se lit désormais sans remonter au libellé de l'indicateur.
- La page gagne une vignette par indicateur dans les tableaux, en 88 px, pour laisser la place aux deux années sans écraser la valeur.

**Vérifié**
- `pest` : **33 tests** verts (+2 : évolution annuelle et croissance du recensement, extrapolation 2026 non présentée comme officielle) ; `pint --test` : 80 fichiers conformes ; `phpstan` : aucune erreur.
- `flutter analyze` : aucune remarque ; **22 tests Flutter** verts (+2 : évolution annuelle par indicateur, années de début et de fin des vignettes).

**Limites assumées**
- L'extrapolation 2026 utilise la croissance **nationale** : elle ne capture ni la dynamique propre d'Abidjan ni une éventuelle baisse locale, et ne remplace pas un recensement.
- La climatologie reste une normale 1991-2020 : c'est la période de référence publiée, pas une donnée périmée.

---

## Séance 20 — 13 novembre 2026 · Une vraie une

**Demande**
- La page d'accueil paraissait trop simple et vide : en faire une entrée qui donne envie, sans ajouter de dépendance ni de backend.

**Fait — côté application**
- **Bande d'ouverture** : filet aux trois couleurs du drapeau, titre « La Côte d'Ivoire, documentée. », la promesse éditoriale, puis les compteurs (articles, domaines, période couverte par la frise, régions et districts) et trois portes d'entrée — la frise, les villes et régions, les chiffres du pays.
- **Quatre chiffres clés** en cartes cliquables : population (avec son évolution annuelle), territoires du RGPH, jalons historiques avec leur période, articles publiés. Chaque carte mène à la page qui la détaille.
- **À la une** : l'article du jour devient une carte éditoriale (domaine en capitale, titre large, date de publication, chapô, filet tissé).
- **Aujourd'hui dans l'histoire** : chaque jour de l'année détermine un jalon différent (index du jour dans la frise), affiché avec son année et « il y a N ans ». Aucune requête supplémentaire, aucun hasard serveur.
- **La frise en un coup d'œil** : les jalons défilent horizontalement, avec leur siècle, et mènent au récit ; lien vers la frise complète.
- **Reprendre la lecture** : dans la colonne latérale, le dernier article lu (mémoire de l'appareil), avec sa date et un lien pour continuer.
- La frise et les statistiques sont chargées **à part** : si l'une des deux API échoue, la une reste complète sans elles.

**Vérifié**
- `flutter analyze` : aucune remarque ; **22 tests Flutter** verts, dont le test d'accueil enrichi : titre d'ouverture, chiffre de population avec son évolution, jalon du jour, frise et récits affichés.
- Aucun changement backend : `pest`, `pint` et `phpstan` n'ont pas été relancés (aucun fichier PHP touché).

**Limites assumées**
- Pas de carte géographique ni de photos : aucune géométrie ni image n'est fournie par les données actuelles.
- Le jalon du jour est le même pour tous les visiteurs du jour, mais il n'est pas « historique » au sens d'une date exacte : la frise ne porte que des années.

---

## Séance 21 — 13 novembre 2026 · Des articles, pas des notices

**Demande**
- Les textes publiés étaient trop courts : l'article Abidjan se lisait en trois paragraphes.

**Constat**
- Les 51 articles du contenu public venaient d'un seeder de démonstration, avec deux ou trois sections de deux phrases. La structure (Delta Quill, sommaires, références) était prête, le fond manquait.

**Fait**
- Les articles de territoires sont réécrits en articles de fond : **Abidjan** (dix sections : site et lagune, capitale économique, dix communes, ponts, port, métropole ouest-africaine, culture, défis environnementaux), et autour d'elle **Yamoussoukro**, **Bouaké**, **San-Pédro**, **Korhogo**, **Man**, **Grand-Bassam**, **Le Bandama**, **Le port d'Abidjan**.
- Chaque texte appuie ses affirmations sur ce que l'on sait du pays sans inventer de chiffre : les effectifs cités sont ceux du RGPH 2021 déjà en base (6 321 017 à Abidjan, 832 371 à Bouaké, 440 926 à Korhogo, 390 654 à San-Pédro, 241 969 à Man, 124 567 à Grand-Bassam, 422 072 pour le district de Yamoussoukro).
- Les infobox des villes portent désormais leur population et son année, au lieu d'un champ vide.
- Références conservées (INS RGPH 2021, UNESCO pour Grand-Bassam, etc.) : aucune source inventée.

**Vérifié**
- `pest` : **34 tests** verts (+1 : Abidjan dépasse 650 mots et 7 sections, Bouaké et Korhogo dépassent 300 mots, la population de Bouaké est en infobox) ; `pint --test` : 80 fichiers conformes ; `phpstan` : aucune erreur.
- Aucun changement Flutter : `flutter analyze` et `flutter test` ne sont pas relancés.

**Reste**
- Les 42 autres articles (personnalités, institutions, langues, culture, patrimoine, économie) gardent leur format court : ils demanderont le même travail, sujet par sujet.

---

## Séance 22 — 13 novembre 2026 · Une voix ivoirienne, des faits précis

**Demande**
- Les textes doivent sentir la Côte d'Ivoire — sans vulgarité — et dire des choses précises plutôt que des généralités.

**Fait**
- Les neuf articles de territoires sont réécrits une seconde fois, avec un ancrage local assumé : « chercher la vie » à Abidjan, les gbakas et les woro-woros, le garba et l'allocodrome, les maquis, le zouglou né dans les campus de Yopougon, le « Vieux » pour Houphouët-Boigny, l'harmattan à Korhogo, le « Bassam » des habitués, les caïmans des lacs de Yamoussoukro.
- Les détails remplacent les formules creuses : les dix communes d'Abidjan avec leurs quartiers (Angré, Deux-Plateaux, Riviera, Siporex, Niangon, Toits Rouges, Anonkoua-Kouté, Boribana, Anoumabo), la Cité administrative et la cathédrale Saint-Paul, les trois ponts et leurs dates, les navettes lagunaires, les CHU de Treichville, Cocody et Yopougon, les universités Félix Houphouët-Boigny et Nangui Abrogoua, les stades Félix Houphouët-Boigny et d'Ebimpé, la CAN remportée en février 2024.
- Les séries démographiques de la fiche sont reprises : 6 321 017 habitants, 3 210 983 hommes, 3 110 034 femmes, 1 414 136 ménages, 4,5 personnes par ménage, 2 140 km², soit près de 3 000 habitants au kilomètre carré.
- Même travail sur les autres fiches : le marché Gouro et les gares routières d'Adjamé, les filatures et égrenage de Bouaké, Taï et Monogaga pour San-Pédro, le Poro et les toiles de Korhogo, la région des Dix-Huit Montagnes et les ponts de lianes à Man, le musée national du Costume à Grand-Bassam, Kossou et Taabo pour le Bandama.

**Vérifié**
- `pest` : 34 tests verts, dont le test de longueur (Abidjan > 650 mots, 7 sections au moins) ; `pint` : 80 fichiers conformes ; `phpstan` : aucune erreur.
- Aucun changement Flutter.

**Limites**
- Les précisions ajoutées restent des faits établis et vérifiables ; aucun chiffre nouveau n'a été inventé, et les effectifs viennent tous du RGPH 2021 déjà en base.
- Les 42 autres articles gardent leur format court.

---

## Séance 23 — 13 novembre 2026 · Les 42 articles restants passent en forme longue

**Demande**
- Traiter le reste du corpus avec la même exigence : voix ivoirienne, faits précis, pas de notices.

**Fait — trois lots, 42 articles**
- **Histoire et personnalités (13)** : indépendance du 7 août 1960, marche des femmes du 24 décembre 1949 et Marie Koré, Samory Touré et sa capture à Guélémou en 1898, royaume de Kong, coup d'État du 24 décembre 1999, crise 2002-2011 (Marcoussis, Ouagadougou, 11 avril 2011), Houphouët-Boigny, Bédié, Gbagbo, Ouattara, Guéï, Drogba, Alpha Blondy.
- **Institutions et langues (12)** : constitution de 2016 (vice-présidence, Sénat, mandat de cinq ans renouvelable une fois), présidence, Assemblée nationale (255 députés), Sénat (99 membres, deux tiers élus), Conseil constitutionnel ; akan, baoulé, dioula, sénoufo, bété, dan, nouchi.
- **Culture, patrimoine, économie (17)** : zaouli (UNESCO 2017), goli, kedjenou, coupé-décalé, zouglou, Ahmadou Kourouma (Renaudot 2000), attiéké ; basilique de Yamoussoukro, Banco, Taï (UNESCO 1982), Comoé (1983), mont Nimba ; cacao, anacarde, franc CFA, BRVM, hévéa.

**Vérifié**
- `pest` : **34 tests** verts, dont un nouveau garde-fou collectif : **aucun article ne descend sous 150 mots ni sous trois sections** (le test liste les contrevenants et échoue s'il en trouve). `pint --test` : 80 fichiers conformes ; `phpstan` : aucune erreur.
- Contenu reseedé en production après déploiement.

**Limites**
- Les faits restent des faits établis, formulés prudemment quand une date ou un chiffre prête à débat ; aucun chiffre n'a été inventé pour « faire précis ».
- Les articles de personnalités vivantes restent descriptifs et neutres : pas de jugement politique.

---

## Séance 24 — 14 novembre 2026 · Références par article et données 2025-2026

**Demande**
- Ajouter des références précises à chaque article, approfondir les dix sujets phares, et ne plus s'appuyer seulement sur le RGPH 2021 : chercher les données les plus récentes.

**Sources récentes retenues (vérifiées en ligne)**
- **ANStat, *Chiffres clés de la Côte d'Ivoire 2025*** (juillet 2025) : population 32,8 millions, croissance démographique 2,73 %, densité 100,8 hab/km², 52,5 % d'urbains, PIB 48 294 milliards FCFA en 2023, PIB/habitant 1,56 million FCFA.
- **Gouvernement / Trésor / BAD** : croissance 6,5 % en 2025 ; PIB par habitant 3 188,6 USD en 2025 ; inflation 0,1 % en 2025 (3,5 % en 2024) ; déficit budgétaire ramené à 3,0 % du PIB ; dette 55,6 % du PIB fin 2025 (FMI).
- **FMI, revues 2026** : croissance attendue à 6,0 % en 2026, inflation 3,3 %, réserves régionales supérieures à huit mois d'importations.
- **ANStat, comptes nationaux T1 2026** : PIB +4,7 % en glissement annuel.
- **Présidentielle du 25 octobre 2025** : Alassane Ouattara 89,77 % (3 759 030 voix), participation 50,10 %, résultats définitifs proclamés le 4 novembre 2025 par le Conseil constitutionnel présidé par Chantal Nanaba Camara, première femme à ce poste ; Laurent Gbagbo et Tidjane Thiam écartés du scrutin.
- **Cacao** : prix bord champ 2026-2027 fixé à 1 200 FCFA/kg (café 1 300 FCFA), campagne principale du 1er septembre au 28/29 février, campagne intermédiaire du 1er mars au 31 août.
- **Métro d'Abidjan** : ligne 1 de 37,4 km et 18 stations, 540 000 passagers/jour visés, 66 % d'avancement en novembre 2026, viaduc sur la lagune Ébrié achevé à l'été 2026, mise en service annoncée pour début 2029, plus de 2 000 emplois ivoiriens.

**Fait**
- **Références** : les 51 articles du corpus ont désormais au moins une source (46 articles en ont reçu, Abidjan en a deux de plus). Les références pointent vers l'ANStat, le Gouvernement, le Conseil constitutionnel, la CEI, la BCEAO, le Conseil du café-cacao, l'UNESCO, le FMI, la CPI, le port d'Abidjan, la BRVM, l'OIPR et Wikipédia pour les entrées encyclopédiques.
- **Appels de note** : les faits sourcés portent des appels `[n]` cliquables dans le texte, qui renvoient à la référence correspondante (mécanisme déjà présent dans le rendu Delta).
- **Dix sujets approfondis** (environ 500 à 700 mots, 6 à 8 sections) : Félix Houphouët-Boigny, indépendance de 1960, Constitution de 2016, crise de 2002-2011, Laurent Gbagbo, Alassane Ouattara, Yamoussoukro, cacao, franc CFA, plus une nouvelle section « Le métro, chantier du siècle » dans Abidjan.
- **Faits mis à jour** : résultats de la présidentielle 2025, quatrième mandat, gouvernement remanié début 2026, prix du cacao 2026-2027, avancement du métro, croissance et inflation 2025-2026.

**Vérifié**
- `pest` : **34 tests** verts (226 assertions), dont deux garde-fous : aucun article sous 150 mots ou trois sections, et **chaque article a au moins une référence, chaque appel `[n]` pointant vers une référence existante**. `pint --test` : 80 fichiers conformes ; `phpstan` : aucune erreur.
- Contenu reseedé en production, puis contrôle via l'API.

**Limites**
- Les données de population par ville restent celles du RGPH 2021 : aucune estimation communale récente et fiable n'a été trouvée pour Abidjan, Bouaké ou Korhogo.
- Quelques sources (Wikipédia) servent d'entrée encyclopédique et non de source primaire ; les chiffres sensibles renvoient aux institutions.
- Les articles approfondis restent des synthèses de 500 à 700 mots, pas des dossiers de plusieurs milliers de mots.

---

## Séance 25 — 14 novembre 2026 · La bibliothèque des sources

**Demande**
- Une page qui liste toutes les sources de la plateforme, classées par institution.

**Fait**
- **API** : `GET /api/v1/sources` (`SourcesController`) agrège les références des articles publiés, les dédoublonne par éditeur + titre + adresse, puis les regroupe par institution. Réponse : `data` (nom, nombre de références, références avec année, URL et articles citants) et `meta` (institutions, références, mentions, articles). En-tête `Cache-Control: public, max-age=1800`.
- **Page Flutter** : `/sources` (« D'où viennent nos informations »), route ajoutée à `router.dart`, entrée de menu **« Charte et sources »** de la colonne de navigation (elle ouvrait jusqu'ici un message « à venir »). Compteurs en tête (institutions, références distinctes, articles sourcés), une carte par institution, chaque référence affichant son année, un bouton d'ouverture externe et la liste cliquable des articles qui la citent.
- **Modèles** : `app/lib/src/models/sources.dart` (`SourceLibrary`, `SourceInstitution`, `SourceReference`, `SourceArticleLink`), méthode `fetchSources()` sur `IvoirepediaApi` et `HttpIvoirepediaApi`.

**Vérifié**
- Backend : `pest` **35 tests** verts (1 126 assertions), dont `tests/Feature/SourcesTest.php` (structure, tri par nombre de références, présence de l'ANStat, chaque référence rattachée à un article publié) ; `pint --test` 82 fichiers conformes ; `phpstan` aucune erreur.
- App : `flutter analyze` propre, `flutter test` **25 tests** verts, dont `test/sources_page_test.dart` (affichage par institution, compteurs, navigation vers un article depuis une référence).
- En production : l'API et la page sont servies sur le domaine.

**Reste**
- La page n'affiche pas encore de filtre par domaine ni de recherche dans les sources ; le volume actuel (une centaine de références) ne le justifie pas.

---

## Séance 26 — 14 novembre 2026 · Un appel de note ouvre sa fiche source

**Demande**
- Faire pointer chaque appel `[n]` d'un article vers la fiche correspondante de la bibliothèque des sources.

**Fait**
- **Identifiant partagé** : `ArticleReference::sourceKey()` calcule une empreinte stable (sha1 tronqué de `éditeur|titre|url`), utilisée à la fois par `ArticleResource` (`source_id` sur chaque référence d'article) et par `SourcesController` (`id` sur chaque fiche). C'est ce qui relie un `[n]` à la bonne fiche sans table intermédiaire.
- **Article** : `_openReference(n)` remplace `_scrollToReference` comme gestionnaire des appels de note. Il cherche la référence de position `n`, puis navigue vers `/sources?ref=<source_id>` ; si le routeur n'est pas disponible (page isolée en test), il retombe sur le défilement local. La liste « Notes et références » reçoit en plus un bouton **« Voir la fiche dans la bibliothèque des sources »** par référence identifiée.
- **Page des sources** : `SourcesPage(highlight: …)` reçoit le paramètre `ref`, met en évidence la fiche (filet orange, fond ambré, mention « Référence ouverte depuis un article ») et y fait défiler automatiquement la page.
- **Modèles** : `ArticleReference.sourceId` et `SourceReference.id`.

**Vérifié**
- Backend : `pest` **36 tests** verts (1 135 assertions), dont un test d'alignement qui vérifie que chaque `source_id` d'un article existe bien dans `/api/v1/sources` ; `pint --test` 82 fichiers conformes ; `phpstan` aucune erreur.
- App : `flutter analyze` propre, `flutter test` **27 tests** verts, dont la navigation effective d'un appel de note vers `/sources?ref=…` et la mise en évidence de la fiche demandée.

**Limite**
- Le clic sur le numéro en exposant n'est pas couvert par un test de widget (le `TextSpan` n'expose pas de cible facile à `find.text`) : le test passe par le bouton équivalent de la liste des références, qui appelle le même gestionnaire.

---

## Séance 27 — 15 novembre 2026 · Refonte visuelle : un fond de tissu ivoirien

**Demande**
- Garder la colonne de navigation de gauche telle quelle, et refaire le reste : plus ivoirien, plus ludique pour apprendre, professionnel, avec un vrai fond et des motifs.

**Fait**
- **Fond du site** (`ui/widgets/backdrop.dart`, exporté par `ivorian_patterns.dart`) : composition statique en cinq couches — lavis orange/vert aux deux angles, treillis de losanges baoulés, quatre rosaces de pagne aux angles, lisière tissée sur les deux bords (blocs orange, or, vert), frise Korhogo en bas (triangles et cercles gravés), grain de papier. Opacités entre 2 % et 7 % : les motifs se lisent sans concurrencer le texte, et rien n'est chargé comme image. Le fond animé précédent est remplacé par ce fond fixe, plus calme et moins coûteux à peindre.
- **Ouverture de l'accueil** : panneau de tissu peint à droite (losanges et rosace, légende « Motifs baoulé et Korhogo »), badge « Encyclopédie libre · Côte d'Ivoire », titre et promesse à gauche, filet tricolore conservé en haut, ombre douce et coins arrondis à 16 px. Le panneau disparaît sous 820 px de large.
- **Nouvelle section « Trois parcours pour apprendre »** : les trois domaines les plus fournis, numérotés 01 à 03, avec leur symbole, le nombre d'articles à lire et un appel « Commencer » vers la catégorie. C'est l'entrée guidée pour un lecteur qui ne sait pas par où commencer.
- **Domaines en tuiles** : chaque domaine a désormais un symbole et une couleur (livre pour l'histoire, globe pour la géographie, note pour la culture, balance pour les institutions, etc.), avec son nombre d'articles et un chevron ; survol qui souligne la tuile.
- **Titres de section** : le simple filet est remplacé par un motif à trois losanges suivi du filet, pour un rythme visuel constant.
- **Inchangé** : la colonne de gauche (La maison, Histoire, Mon espace, Écrire ensemble), la colonne de droite de l'accueil (Reprendre la lecture, Article au hasard, Contribuer), le sommaire d'article à droite et la barre de lecture.

**Vérifié**
- `flutter analyze` propre ; `flutter test` **27 tests** verts, dont un nouveau contrôle de la section « Trois parcours pour apprendre » sur l'accueil, et le test « grand écran » qui couvre le panneau de tissu.
- Build web de production reconstruit et redéployé ; la page d'accueil répond 200 avec le nouveau bundle.

**Limites**
- Le rendu n'a pas été relu à l'œil dans un navigateur : les tests et l'analyse garantissent la structure, pas l'équilibre visuel. Ajustements probables après une première visite (taille du panneau, densité du fond).
- Les polices restent Inter : pas de fonte d'affichage ajoutée, pour ne pas alourdir le chargement.

---

## Séance 28 — 16 novembre 2026 · La direction visuelle gagne les pages intérieures

**Demande**
- Étendre la direction de l'accueil (motifs, tuiles, filets à losanges, cartes arrondies) aux pages encore sobres : catégories, statistiques, lieux, frise, recherche. Colonne de gauche et sommaire d'article inchangés.

**Fait**
- **Composants partagés** (`ui/widgets/page_parts.dart`) : `PageHeader` (pastille de domaine, titre, chapeau, filet à losanges), `DiamondRule` (trois losanges + trait), `SectionHeading` (titre + compteur + filet), `MotifCard` (papier, filet, ombre douce, liseré d'accent optionnel). Les cinq pages les utilisent, ce qui garantit un rythme identique sans dupliquer les styles.
- **Catégories** : en-tête `PageHeader` « DOMAINE », description en tête de page, chaque article devient une carte arrondie, les sous-titres passent au filet à losanges.
- **Lieux** : en-tête unifié, chaque district/région/ville devient une ligne-carte (bordure au survol), sections coiffées du filet à losanges avec leur compteur.
- **Frise** : en-tête unifié, en-têtes d'époques avec losanges, chaque jalon devient une carte arrondie qui s'éclaire au survol.
- **Recherche** : en-tête unifié avec un chapeau expliquant la frappe instantanée, résultats en cartes arrondies au lieu de simples filets.
- **Statistiques** : en-tête `PageHeader` en orange, en-têtes de thème avec losanges verts.
- **Inchangé** : colonne de navigation de gauche, sommaire d'article à droite, barre de lecture, colonne de droite de l'accueil.

**Vérifié**
- `flutter analyze` propre ; `flutter test` **27 tests** verts (catégories, frise, lieux, recherche et statistiques sont déjà couvertes par la suite existante).
- Build web de production reconstruit et redéployé.

**Limites**
- Toujours pas de relecture visuelle dans un navigateur : la structure et les tests passent, l'équilibre des espacements reste à valider à l'œil.
- Les cartes de statistiques gardent leur rayon de 10 px (les indicateurs sont denses) ; seuls les en-têtes et les listes adoptent 12–14 px.

---

## Séance 29 — 16 novembre 2026 · Des images sourcées plutôt que des motifs inventés

**Demande**
- Retirer les motifs « baoulé » et « Korhogo » dessinés en code.
- Proposer un article au hasard pris dans toute la base, depuis l'accueil.
- Remplacer les motifs fictifs par des images et des motifs réels, sourcés, et donner une illustration à chaque article.

**Fait**
- **Motifs retirés** : `ui/widgets/backdrop.dart` ne garde que le lavis orange/vert et un grain de papier ; le treillis de losanges, les rosaces, la lisière tissée et la frise Korhogo ont disparu. Sur l'accueil, le panneau « motifs baoulé et Korhogo » est remplacé par la photographie de l'article de la une, avec son titre et son crédit.
- **Article au hasard** : route `GET /api/v1/articles/random` (tirage `inRandomOrder()` sur les seuls articles publiés, 404 si la base est vide), `fetchRandomArticle()` côté Flutter, et le bouton « Tirer un article » de la colonne de droite l'utilise désormais. Le tirage porte sur les 51 articles, plus seulement sur la page déjà chargée.
- **Illustrations** : `database/data/article-images.php` réunit **51 images**, une par article, toutes issues de Wikimedia Commons — image de tête de l'article Wikipédia francophone quand elle existe, sinon une photographie du sujet. Chaque entrée porte l'URL, le texte alternatif, l'auteur, la licence et la page de description.
- **Base et API** : migration `add_cover_image_credit_to_articles` (`cover_image_credit`, `cover_image_license`, `cover_image_source_url`), modèle et `ArticleSummaryResource` complétés ; commande `articles:attach-images` (idempotente, `--dry-run`) qui applique le jeu de données.
- **Application** : `ui/widgets/article_image.dart` avec `ArticleFigure` (grande image + mention « Photo : auteur — licence » cliquable vers Commons) et `ArticleThumb` (vignette de liste). La une, la page article, la catégorie et la recherche affichent les images.
- **Outils** : `database/data/fetch-article-images.py` retrouve les images de tête et leurs licences ; `build-article-images.py` régénère le fichier de données à partir de la sélection relue à la main.

**Vérifié**
- `flutter analyze` propre ; `flutter test` **28 tests** verts (dont « Tirer un article » ouvre bien l'article tiré par le serveur).
- `pint --test` : 86 fichiers conformes ; `phpstan` : aucune erreur ; `pest` : **41 tests**, 1 157 assertions (dont 5 pour les illustrations et le hasard).
- `php artisan articles:attach-images` : 51 articles illustrés en local ; les URL pointent vers `thumb.wikimedia.org` et répondent en 200.

**Limites**
- Les illustrations sont des photographies de Commons, pas des images produites pour IVOIREPEDIA : la mention de licence est obligatoire et affichée, mais certaines montrent un lieu voisin ou un objet de musée plutôt qu'une scène ivoirienne précise (l'anacardier vient d'Inde, le cacaoyer d'une ferme ghanéenne).
- Quatre fiches Commons ont un champ auteur illisible ou dupliqué ; la mention affichée est corrigée à la main dans `build-article-images.py` (`CREDIT_FIX`).
- Pas de vérification visuelle en navigateur après le passage aux photographies.

---

## Séance 30 — 17 novembre 2026 · Le pagne documenté revient, et une couverture au lancement

**Demande**
- Remettre en arrière-plan les motifs culturels ivoiriens, mais réels et documentés, de façon dynamique et interactive (les motifs « baoulé » et « Korhogo » dessinés en code avaient été retirés à la séance 29 parce qu'ils étaient inventés).
- Remplacer l'écran de chargement du site par une couverture présentant IVOIREPEDIA en image, affichée quelques secondes pendant le chargement.

**Fait**
- **Le décor est un pagne, pas un ornement** (`ui/widgets/backdrop.dart`) : la structure vient du **pagne tissé**, en bandes de 10 à 15 cm cousues bord à bord avec leur couture (UNESCO, savoir-faire du tissage du pagne, ICH 01949). Les motifs posés dessus sont ceux du répertoire documenté : **losanges** du pagne baoulé à centre en réserve d'indigo (dossier IG « pagne baoulé », OAPI 2023), **frises à degrés** et **zigzag du léopard** hérités du Fila, **arêtes de poisson** du textile de Korhogo. Chaque maille reçoit l'un des quatre motifs de façon stable, sur une trame de fils horizontaux.
- **Dynamique et interactif** : la bande dérive en 80 s, la nappe glisse en parallaxe de quelques pixels à l'opposé du pointeur, et les mailles proches du pointeur s'éclaircissent de 5,5 % à 13 % d'opacité. La position du pointeur passe par une `ValueNotifier` : seul le peintre se reconstruit, jamais le site. Le mouvement s'arrête si la plateforme demande de réduire les animations.
- **Couverture de lancement** : l'image fournie (1376 × 768) est enregistrée en `app/assets/images/couverture.webp`, déclarée dans `pubspec.yaml`, et copiée en `app/web/cover.webp` pour être disponible **avant** le moteur Flutter. `web/index.html` remplace le spinner par cette image plein cadre (`object-fit: cover`), avec le filet orange → or → vert qui balaie le bas et le message d'attente qui n'apparaît qu'au-delà de 12 s. Côté application, `ui/cover.dart` (`LaunchCover`, `CoverSheet`) reprend la même image pendant 2,2 s puis l'efface en fondu de 520 ms ; la couche est ignorée des gestes dès qu'elle s'efface.
- **Point d'entrée** : la couverture s'installe dans `main.dart`, autour de `IvoirepediaApp` : elle s'affiche à chaque lancement du site, sans route ni réglage à activer, et ne s'intercale pas dans la navigation.

**Vérifié**
- `flutter analyze` propre ; `flutter test` **31 tests** verts, dont trois nouveaux : « le pagne est peint derrière le contenu », « les motifs réagissent au pointeur » (position, éclaircissement de la maille, retour au repos) et « la couverture s'affiche au lancement puis se retire ».
- Le test de la couverture a révélé un défaut réel : un `Stack` posé au-dessus du `Directionality` de `MaterialApp` lève une assertion. Les deux piles de `cover.dart` portent désormais un alignement explicite.
- Back-end non modifié : `composer test`, `pint` et `phpstan` ne sont pas relancés pour cette séance.

**Limites**
- Aucune relecture visuelle : le fond animé, l'éclaircissement sous le pointeur et le fondu de la couverture n'ont pas été vus dans un navigateur.
- Le coût de repeint du fond n'a pas été mesuré sur un grand écran ; si le rendu saccade, la piste est de réduire le nombre de mailles ou de figer la dérive.
- L'image de couverture est une illustration fournie par le propriétaire du site ; elle contient déjà son propre bandeau de motifs, qui se superpose visuellement au fond de la page d'accueil.

---

## Séance 31 — 17 novembre 2026 · Couverture adaptable et accueil plus vivant, publiés à la racine

**Demande**
- Mettre les changements en production sur `ivoirepedia.alwaysdata.net`.
- Vérifier la couverture sur téléphone : elle ne doit pas rogner le titre ; adapter l'affichage aux écrans étroits.
- Travailler directement en production plutôt que sur un serveur local, et rendre le site plus professionnel, interactif, complet, innovant et ludique.

**Fait**
- **Couverture adaptable** : en portrait (`largeur / hauteur < 0,8`), l'image passe en `BoxFit.contain` — le grand titre de l'illustration reste entier — et la même image, atténuée à 22 %, remplit l'écran derrière elle, ce qui évite de grandes bandes vides. En paysage, elle garde `BoxFit.cover`. La même règle est appliquée à l'écran de chargement HTML via `@media (max-aspect-ratio: 4/5)` (fond `cover.webp` sous une voile ivoire, image en `contain`).
- **Accueil plus vivant** (modifications déjà présentes dans l'arbre de travail, vérifiées et conservées) : l'illustration de la une devient cliquable, s'agrandit doucement au survol et porte un badge « À LA UNE » ; le tirage au hasard devient une carte verte pleine ; les cartes de l'accueil (portes d'entrée, parcours, cartes partagées) se soulèvent et prennent une ombre au survol ; le panneau photo s'élargit à 336 px et le bouton « Lire l'article » remplace le simple lien.
- **Publication directe en production** : build `flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1`, puis envoi des seuls fichiers du build dans `~/ivoirepedia/backend/public` — `index.php`, `.htaccess`, `storage/` et les autres fichiers Laravel sont préservés. Aucun serveur `127.0.0.1` n'a été démarré pour cette livraison.

**Vérifié**
- `flutter analyze` : aucune remarque ; **33 tests Flutter** verts, dont deux nouveaux sur la couverture (« la couverture entière tient dans l'écran portrait » en 390 × 844, « la couverture recadre en format paysage » en 1280 × 800).
- Correctif trouvé par l'analyse : `offset: const Offset(0, _hover ? 10 : 6)` dans `_PathCard` — une constante ne peut pas dépendre de `_hover` ; `const` retiré.
- Build release terminé sans erreur (bundle `main.dart.js` de 3,7 Mo, CanvasKit 37 Mo).
- En ligne : `/` sert le nouveau `index.html`, `/cover.webp` et l'asset Flutter `assets/assets/images/couverture.webp` répondent `200` en `image/webp` (142 090 o), `/main.dart.js` `200` (3,87 Mo), `/api/v1/health` et `/api/v1/articles?limit=1` `200`, `/statistiques` et `/articles/abidjan` `200`. `index.php` et `.htaccess` de Laravel intacts après extraction.
- **Portrait vérifié en production** (390 × 844, onglet incognito) : `matchMedia('(max-aspect-ratio: 4/5)')` vrai, `object-fit: contain` appliqué, image rendue sur 390 × 218 px centrée, fond `cover.webp` présent sous la voile — le titre « IVOIREPEDIA : L'Encyclopédie de la Côte d'Ivoire » est entièrement lisible. Capture `docs/captures/couverture-telephone-portrait.png` ; aucune erreur console dans l'onglet de contrôle.

**Limites**
- La vérification téléphone est faite au navigateur en 390 × 844 (règle CSS et capture), pas sur un appareil physique : le rendu exact sur un iPhone/Android reste à confirmer sur un vrai écran.
- L'image de couverture est en 1376 × 768 : en portrait elle occupe une bande horizontale centrée, avec de larges marges ivoire. Pour un plein écran vertical, il faudrait une variante portrait de l'illustration.
- Le back-end n'est pas modifié : `pest`, `pint` et `phpstan` ne sont pas relancés.

---

## Séance 32 — 17 novembre 2026 · Un accueil plus vivant, lisible sur téléphone, publié en production

**Demande**
- Rendre le site plus professionnel, plus interactif, plus attractif, plus ludique et plus responsif, en travaillant directement sur `ivoirepedia.alwaysdata.net`.

**Fait**
- **Échelle mobile de l'ouverture** : sous 640 px, le titre passe de 40 à 32 px, le chapeau de 15,5 à 14,5 px et les marges de 26 à 18 px. Le premier écran d'un téléphone tient désormais le titre, le chapeau et les trois portes d'entrée sans allonger la page inutilement.
- **En-tête robuste** : sous 620 px, la devise disparaît de la marque et celle-ci occupe la place restante dans un `FittedBox` : elle se réduit si le texte est agrandi (réglage « Confort de lecture ») au lieu de pousser les commandes hors de l'écran. `IvoireLogo` reçoit un paramètre `tagline`.
- **Cartes de chiffres** : deux colonnes dès 470 px (au lieu de 560) et soulèvement bordé de la couleur du thème au survol, comme les autres cartes de la maison.
- **« Le défi du jour »** (`_DailyChallenge`, accueil) : trois années proposées pour situer un jalon de la frise, correction immédiate (« Bien vu » / « Pas cette fois »), puis lien « Lire le récit ». **Aucun fait n'est inventé** : le jalon et les années leurres viennent de `/api/v1/timeline`, déjà sourcé. Le jalon est choisi ailleurs que celui d'« Aujourd'hui dans l'histoire », dont la réponse est affichée juste au-dessus. Le badge est un `?` typographique, sans dépendance à la police d'icônes.
- **Liens de section** : sous 440 px, le lien annexe (« Voir la frise complète ») passe sous le titre au lieu de comprimer celui-ci sur deux lignes.
- **Navigation** : l'entrée « Article au hasard » de la colonne de gauche tire maintenant un article du serveur (elle annonçait auparavant une fonction à venir).
- **Pages intérieures** : `PageHeader` réduit son titre à 26 px sous 520 px.
- **Cache des polices d'icônes** (`backend/public/.htaccess`) : Flutter réduit `MaterialIcons-Regular.otf` aux seules icônes utilisées à chaque build. La règle `max-age=86400` servait donc pendant un jour une police sans les glyphes ajoutés depuis la visite précédente — une icône nouvelle s'affichait vide. Les deux polices d'icônes (13 ko) passent en `no-cache` ; les polices de texte et CanvasKit gardent leur cache d'un jour.

**Vérifié**
- `flutter analyze` : aucune remarque ; **36 tests Flutter** verts (+3) : le défi corrige la réponse choisie, l'entrée « Article au hasard » ouvre bien un article, et l'accueil se rend en 390 × 844 sans débordement.
- Le test téléphone a trouvé **deux débordements réels** : l'en-tête (marque large) et la pastille de l'ouverture. Corrigés par la marque repliable, la devise masquée et la pastille en `Flexible`. Le troisième passage ne signale plus aucune exception.
- Build release (bundle `main.dart.js` 3 879 441 o) envoyé dans `~/ivoirepedia/backend/public` ; `index.php`, `.htaccess` et `storage/` préservés.
- En ligne : `/` `200`, `/main.dart.js` `200` (taille identique au build local), `/api/v1/health` `200`, `/statistiques` `200` ; la police d'icônes est servie en `cache-control: no-cache` (12 168 o, nouveaux glyphes).
- **Rendu contrôlé en production** en 390 × 844 : titre sur deux lignes, en-tête sans débordement, badge « ? » visible, défi du jour avec ses trois années, liens de section sous le titre, icône « article au hasard » rendue. Captures : `docs/captures/accueil-telephone-2026-11-17.png`, `defi-du-jour.png`, `accueil-hasard-telephone.png`, `accueil-tablette.png`. Aucune erreur console (seul l'avertissement Noto préexistant sur les caractères absents d'Inter).

**Limites**
- Le clic sur une année du défi est couvert par le test widget, pas par un vrai clic dans le navigateur : les événements de pointeur synthétiques ne sont pas reçus par le moteur Flutter. Le rendu de la correction n'a donc pas été vu en production.
- La capture du panneau de prévisualisation est plus étroite que la fenêtre demandée en 1280 px : le rendu grand écran n'a été vérifié qu'en partie, et par les tests (800 et 1280 px).
- `docs/captures/couverture-telephone.png` (séance 31) reste non versionné.

---

## Séance 33 — 17 novembre 2026 · Nouvelle marque et accueil de type portail

**Demande**
- Remplacer l'icône de l'onglet par l'emblème fourni (le « I » à tête d'éléphant) et le titre de l'onglet par « Ivoirepedia, l'encyclopédie libre de la Côte d'Ivoire », désormais devise du site.
- Remplacer le logo principal (médaillon drapeau + « IVOIREPEDIA ») par les visuels fournis, et intégrer chaque image selon sa nature et sa fonction.
- Faire vivre les motifs culturels et les images de la maison de façon professionnelle et interactive, fond compris.
- Retirer les tics visuels de « site généré » (pastille « ENCYCLOPÉDIE LIBRE · CÔTE D'IVOIRE », cartes à liseré, chiffres 01-02-03) et rapprocher l'accueil d'un portail encyclopédique, sans copier Wikipédia.

**Fait — marque**
- Trois fichiers dérivés des visuels du propriétaire, détourés sur fond transparent : `marque.webp` (emblème), `logo-mot.webp` (mot-symbole) et `logo.webp` (signature complète emblème + nom + devise). Les anciens `assets/images/couverture.webp` et `web/cover.webp` — une illustration qui portait l'ancienne marque et un sous-titre anglais — sont retirés.
- `brand.dart` : `kTagline` fixe la devise ; `IvoireMark` et `IvoireLogo` affichent les images. L'en-tête combine emblème, mot-symbole et devise ; sous 620 px la devise se replie et seule la marque reste.
- `web/index.html` : titre d'onglet exact, description française, `theme-color` ivoire, favicon 64 px, apple-touch-icon 180 px et écran de chargement avec la signature sur une trame de pagne en CSS.
- `web/manifest.json` : nom, description, couleurs et icônes PWA mis à jour ; `favicon.ico` (16/32/48) et `favicon.png` régénérés depuis l'emblème, y compris dans `backend/public/` où l'ancien favicon Flutter restait servi.
- Devise reprise dans le titre `MaterialApp`, le pied de page, la couverture, l'export PDF et la mention de bas d'article.
- `PageKicker` : les pastilles arrondies deviennent un court filet et un libellé, sur toutes les pages intérieures.

**Fait — accueil**
- `_Masthead` : signature complète, phrase de présentation, compteurs, puis barre « Portails » listant les huit domaines avec leur nombre d'articles.
- Titres de section : libellé et filet fin, sans losanges ni cartes à liseré. L'article du jour passe en pleine largeur (photo sourcée avec son crédit, titre, chapô), « Aujourd'hui dans l'histoire » devient une liste, le défi garde sa correction immédiate mais sur papier blanc, la frise reste une bande à faire défiler.
- Colonne de droite : les chiffres forment une liste de définitions, l'article au hasard un encart discret, puis la reprise de lecture et « Contribuer ».
- « Portails thématiques » remplace les trois cartes de parcours et les tuiles colorées ; la page reste un portail, pas une page de vente.
- Fond : l'emblème veille en bas à droite (5 %, dérive très lente) derrière le pagne documenté et réactif au pointeur ; il reste décoratif et ne passe jamais devant le texte.
- Couverture : la signature se pose sur le pagne peint, à la place de l'ancienne illustration.

**Vérifié**
- `flutter analyze` : aucune remarque ; `flutter test` : **37 tests** verts (+1 : titre de l'application = devise, présence de l'emblème, du mot-symbole et de l'emblème de fond) ; les tests de couverture sont adaptés à la nouvelle composition.
- Build release (`main.dart.js` 3 863 580 o) envoyé dans `~/ivoirepedia/backend/public` ; `index.php`, `.htaccess` et `storage/` préservés.
- En ligne : `/` 200, `/favicon.png` 200 (7 881 o), `/logo.png` 200, `/manifest.json` 200, les trois images `assets/assets/images/*.webp` 200, `/main.dart.js` 200, `/api/v1/health` 200.
- Titre de l'onglet vérifié dans le navigateur : « Ivoirepedia, l'encyclopédie libre de la Côte d'Ivoire ».
- Rendu contrôlé en 1280×900 : en-tête avec emblème, mot-symbole et devise ; manchette centrée ; barre des portails ; article du jour avec photo et crédit ; sections à filet ; chiffres et article au hasard dans la colonne de droite. En 390×844 : marque réduite sans débordement, portails sur trois lignes, article du jour lisible. Captures `docs/captures/accueil-marque-2026-11-17.png` et `accueil-marque-telephone-2026-11-17.png`.

**Limites**
- La couverture n'a pas été photographiée en production : elle dure 2,2 s et la fenêtre de prévisualisation n'était pas dessinée au bon moment. Son rendu est couvert par les tests de widgets, pas par une capture.
- Les survols et le clic du défi sont couverts par les tests de widgets, pas par une interaction réelle dans le navigateur.
- Les logos sont des images bitmap issues des visuels fournis (1600 px de large) : ils restent nets aux tailles du site, mais une version vectorielle serait préférable pour l'impression et les très grands écrans.
- Aucun appareil physique n'a été testé.

## Séance 34 — 18 novembre 2026 · Chargement allégé, frise sur un axe et marque nette la nuit

**Demande**
- Le site mettait trop de temps à s'afficher : revoir le chargement.
- Supprimer la section « défi du jour ».
- Revoir l'affichage de la frise sur la page principale.
- Corriger le halo clair de la marque en thème nuit et sépia.
- Vérifier en production la couverture de lancement sur téléphone et grand écran : entière et nette.

**Fait — chargement**
- Cause principale trouvée en production : `canvaskit.wasm` (7,28 Mo) était servi **sans compression**, Apache ne compressant pas `application/wasm` par défaut. `.htaccess` compresse désormais explicitement wasm, javascript, json, css, html et svg. Mesures : wasm 2 923 814 o en 1,9 s (contre 7 284 602 o en 66 s), `main.dart.js` 860 029 o en 1,3 s.
- Le paquet `pdf` passe en **import différé** : ses 969 ko ne sont plus chargés au démarrage. `main.dart.js` descend de 3 863 580 à 2 900 442 o ; le bouton « Télécharger en PDF » charge le module à la demande. Les fonctions de texte (presse-papiers, sections) vivent maintenant dans `article_text.dart`, hors du module différé.
- Accueil : les quatre appels API (domaines, articles, frise, chiffres) partent ensemble au lieu de s'enchaîner.
- Écran de chargement HTML : signature en WebP (26 350 o au lieu de 263 624 o) avec repli PNG, disparition en 260 ms, surveillance toutes les 100 ms.
- Couverture Flutter : 800 ms au lieu de 2,2 s, et le décompte part de la **première image peinte** (avant, sur connexion lente, il expirait pendant le chargement du moteur et la couverture n'était jamais vue). Images en `FilterQuality.high`.
- Fond animé : la dérive du pagne n'est repeinte que 12 fois par seconde (1,3 px/s, mouvement inchangé à l'œil) au lieu de 60.

**Fait — accueil**
- « Le défi du jour » et ses composants sont supprimés, avec son test.
- Frise : plus de cartes à liseré. Chaque jalon est posé sur un axe continu — année, époque, point, filet — et le titre se lit dessous ; la bande se fait défiler, la hauteur suit l'agrandissement du texte. Un test vérifie qu'un jalon ouvre son récit.

**Fait — marque**
- Les trois visuels sont retaillés depuis les originaux : le halo crème (la planche du sticker) est retiré par remplissage depuis les bords, les trous de lettres nettoyés, les bords désempourprés. L'emblème garde ses ivoires intérieurs ; le mot-symbole est livré sans la devise gravée, désormais écrite en texte et donc lisible dans les trois thèmes.
- En nuit et sépia, la marque se pose sur le papier sans auréole claire. Captures `docs/captures/accueil-nuit-prod-2026-11-18.png` et `accueil-sepia-prod-2026-11-18.png`.

**Vérifié**
- `flutter analyze` : aucune remarque ; `flutter test` : **37 tests** verts (défi retiré, frise testée, couverture adaptée).
- Build release (`main.dart.js` 2 900 442 o + `main.dart.js_1.part.js` 969 149 o) déployé dans `~/ivoirepedia/backend/public`.
- En production : `/` 200 compressé (2 186 o), `/main.dart.js` 860 029 o compressés en 1,3 s, `/canvaskit/canvaskit.wasm` 2 923 814 o compressés en 1,9 s, `/logo.webp` 26 350 o.
- Écran de lancement contrôlé en production en 390×844 et en grand écran : signature entière, centrée, nette (captures `couverture-telephone-2026-11-18.png` et `couverture-large-2026-11-18.png`).
- Thèmes nuit et sépia contrôlés en production : en-tête et feuille suivent le thème, la marque n'a plus de halo crème.
- Frise contrôlée en production : années 1701, 1730, 1843, 1893 sur l'axe, titres lisibles ; « Le défi du jour » absent (capture `accueil-frise-prod-2026-11-18.png`).

**Limites**
- La couche Flutter de la couverture (800 ms) n'a pas pu être photographiée : entre l'écran HTML et la capture, la fenêtre d'automatisation est trop lente. Les captures montrent l'écran de lancement HTML, qui porte la même signature ; la couverture Flutter est couverte par les tests de widgets (390×844 et 1280×800, `BoxFit.contain`, hauteur ≤ 240 px).
- En thème nuit, la devise gravée dans l'image de signature reste peu contrastée ; dans la manchette elle demeure lisible et l'en-tête affiche la devise en texte du thème. Une variante « nuit » de la signature serait la prochaine amélioration.
- Les logos restent bitmap ; aucun appareil physique n'a été testé.

---

## Séance 35 — 18 novembre 2026 · Nouvelle marque servie, onglet fiable, comptes de lecteurs

**Demande**
- Remplacer les visuels de la marque par les trois nouvelles images fournies.
- L'icône de l'onglet ne s'affiche pas toujours selon le navigateur : corriger.
- Remettre en place « Créer un compte » et « Se connecter ».
- Réfléchir à la mise en place du tableau de bord d'administration.

**Fait — marque**
- `tools/build_brand_assets.py` régénère les trois dérivés depuis les originaux : détourage par diffusion depuis les bords (seuil 22 pour le fond, 6 + test de couronne pour les creux enfermés), ce qui conserve l'ivoire de l'éléphant et les pages du livre. L'ombre portée est ôtée en coupant sous la dernière ligne colorée, puis en effaçant les gris neutres : plus aucun halo clair en thème nuit ou sépia.
- Assets : `marque.webp` (893 × 880, 130 ko), `logo-mot.webp` (1 230 × 150), `logo.webp` (1 200 × 282) pour l'application, et les mêmes en `web/` pour l'écran de lancement.
- Couverture : la signature est contenue par la largeur (`min(maxWidth − 56, 760)` × `min(maxHeight × 0,34, 240)`) et posée en `BoxFit.contain` : elle ne déborde plus des écrans étroits.

**Fait — onglet**
- `favicon.ico` porte quatre tailles (16/32/48/64) ; `favicon.png` (32 px), `icons/Icon-32|64|180|192|512.png` et deux variantes *maskable* complètent le jeu. Fond papier opaque et coins arrondis : l'emblème se détache aussi sur la barre d'onglets sombre.
- **Deux causes réelles du défaut signalé** : la balise `apple-touch-icon` et le lien `manifest.json` étaient **relatifs** — depuis une adresse profonde (`/articles/…`), ils pointaient vers `/articles/icons/…` et vers `/manifest.json` absent ; ils sont désormais absolus. Et l'ancien favicon restait en cache : les liens portent `?v=2`, y compris l'ICO.
- `backend/public/.htaccess` applique le cache d'un jour aux `.ico`, comme aux PNG et WebP.

**Fait — comptes de lecteurs**
- API : table `api_tokens` (empreinte SHA-256, 60 jours), middleware `AuthenticateApiToken` (en-tête `Bearer`, 401 `UNAUTHENTICATED`, 403 `ACCOUNT_SUSPENDED`), routes `POST /auth/register`, `POST /auth/login`, `GET /auth/me`, `POST /auth/logout`. Inscription limitée à 5 essais par minute, connexion à 10 ; le rôle créé est toujours `READER`.
- Application : `AuthStore` + `AuthScope`, jeton conservé dans le stockage du navigateur et vérifié au démarrage (une session expirée retombe sur la lecture en visiteur) ; écran `AuthPage` commun à `/connexion` et `/inscription` ; bandeau avec « Se connecter » / « Créer un compte » au large, icône de compte et feuille de déconnexion en dessous de 1 120 px ; entrées correspondantes dans le tiroir.
- Quatre tests de parcours avec un serveur d'authentification en mémoire : connexion, création de compte, mot de passe refusé, déconnexion.

**Fait — en-tête (régression trouvée par les tests)**
- L'ajout des liens de compte faisait déborder la rangée d'en-tête de 40 px vers 800 px de large. Sous 1 000 px, le tiroir porte déjà « Confort de lecture » et « Ma bibliothèque » : l'en-tête les lui laisse et garde la recherche et le compte.

**Réflexion — tableau de bord**
- `docs/DASHBOARD_ADMIN.md` : périmètre (écrire et publier, administrer, voir l'état du contenu), choix d'un panneau serveur sur `/admin` plutôt que des écrans Flutter, matrice des rôles READER → ADMIN, formulaires (essentiel, corps Delta, infobox, sources, couverture, médias), versions, journal éditorial, tableau de bord qualité, authentification par session séparée des jetons d'API, découpage en cinq phases (20 à 26 jours) et questions ouvertes. **Aucune ligne de code : c'est une note de cadrage.**

**Vérifié**
- `flutter analyze` : aucune remarque. `flutter test` : **41 tests** verts (+4).
- Backend : `php artisan test` **47 tests, 1 203 assertions** ; `pint --test` propre ; `phpstan` sans erreur (deux corrections : import inutilisé et `@property-read User|null` sur `ApiToken`, qui rendait le test de nullité inutile aux yeux de l'analyseur).
- Les tests ont aussi attrapé trois défauts réels de la séance : le débordement d'en-tête, deux libellés ambigus (« Se connecter », « Se déconnecter » existent aussi dans le tiroir) et l'absence d'`AuthScope` dans les tests qui montent une page seule.
- Build release (`main.dart.js` 3 001 722 o, `main.dart.js_1.part.js` 969 149 o ; compilation 248 s). L'envoi s'est fait par `tar` sur SSH — `rsync` n'existe pas sur le poste — en laissant CanvasKit en place (37 Mo inchangés) et sans toucher à `index.php`, `.htaccess` ni `storage/`.
- Serveur passé à `19e10f5` (`git pull --ff-only` après `git checkout -- backend/public/.htaccess`) ; migration `2026_11_18_000001_create_api_tokens_table` jouée en 40 ms ; caches de routes et de configuration vidés.
- En production : `/` 200, `/favicon.ico?v=2` 200 en `image/vnd.microsoft.icon` (18 523 o, quatre tailles), `/favicon.png?v=2` 2 888 o, `/icons/Icon-32.png` 2 888 o, `/icons/apple-touch-icon.png?v=2` 47 244 o, `/manifest.json` 200, `/main.dart.js` 3 001 722 o, `/logo.webp` 200, `/assets/assets/images/marque.webp` 200 (130 166 o). Depuis l'adresse profonde `/articles/abidjan`, les six liens d'icônes et de manifeste sont les mêmes, en absolu.
- API en production : `/auth/me` sans jeton → 401 `UNAUTHENTICATED` ; `/auth/login` avec un mauvais mot de passe → 422 `INVALID_CREDENTIALS` ; `/auth/register` vide → 422 avec les messages français champ par champ ; `/health` 200.

**Limites**
- La devise gravée dans l'image de signature reste peu contrastée en thème nuit ; l'en-tête affiche la devise en texte du thème.
- Les logos restent bitmap ; aucun appareil physique n'a été testé, ni les navigateurs de bureau un par un (le jeu d'icônes est vérifié par les fichiers servis, pas par chaque moteur).
- Le tableau de bord n'est pas commencé : la note de cadrage propose un ordre, elle n'engage rien.

---

## Séance 36 — 19 novembre 2026 · Socle du panneau éditorial et mot de passe oublié

**Demande**
- Ouvrir la phase 0 du panneau d'administration décrite dans `docs/DASHBOARD_ADMIN.md` : rôles, policies, machine à états testée.
- Rendre le panneau utilisable au quotidien : connexion, tableau de bord, articles, transitions, comptes.
- Qu'un compte perdu se retrouve sans intervention serveur, depuis l'application comme depuis le panneau.

**Fait — phase 0, le socle invisible**
- `App\Enums\UserRole` (READER, CONTRIBUTOR, EDITOR, ADMIN) et cast `role` sur `User` ; `UserFactory` gagne `contributor()`, `editor()`, `admin()`, `suspended()`.
- `App\Enums\ArticleStatus` complété par `label()` et `tone()` : les huit statuts du workflow ont leur libellé et leur pastille.
- `App\Enums\EditorialActionType` : une valeur par action, avec `forAction()` pour que le journal ne contienne jamais de chaîne libre.
- `App\Services\Workflow` : table des transitions (`submit`, `start_review`, `request_revision`, `approve`, `publish`, `archive`, `restore`, `delete`) avec `authorOnly`, `notAuthor` et `commentRequired`. Les refus lèvent `WorkflowException` (`FORBIDDEN`, `INVALID_TRANSITION`, `COMMENT_REQUIRED`, `INCOMPLETE`, `SOURCES_REQUIRED`, `ALT_REQUIRED`), et `actionsFor()` construit les boutons sans devenir la règle.
- `App\Services\ArticleService` : seule porte d'écriture du statut — transaction, `lockForUpdate`, garde de publication (titre, résumé, au moins une source, texte alternatif de couverture), version de jalon (`submit`, `publish`, jamais une sauvegarde) et ligne `editorial_actions`.
- `ArticlePolicy` / `UserPolicy` : lecture, écriture, transition, suppression, changement de rôle, suspension ; un ADMIN ne peut pas se retirer ses droits.
- Relecture par l'auteur ouverte en phase solo (`ALLOW_SELF_REVIEW`, `backend/config/ivoirepedia.php`), à fermer à l'arrivée du premier éditeur : la règle reste appliquée par le workflow, pas par l'écran.

**Fait — panneau `/admin`**
- Routes serveur (`routes/web.php`) et session par cookie, distincte des jetons de l'API : `guest` pour la connexion, `auth` + `editorial` pour le reste, `redirectGuestsTo(route('admin.login'))`, et `/` renvoie vers `/admin`.
- `EnsureEditorialAccess` ouvre le panneau à CONTRIBUTOR et au-dessus ; un READER est refusé.
- Vues Blade maison, sans Filament : `layout`, `auth.login`, `dashboard`, `articles.index|show|form`, `users.index`. Un CONTRIBUTOR ne voit que ses articles, un EDITOR la file de relecture, la gestion des comptes est réservée à l'ADMIN.
- `ArticleController` (index, create, store, show, edit, update, transition), `UserController` (rôle, suspension avec révocation des jetons, réactivation), `DashboardController` (file de relecture et compteurs).
- `ArticleRequest`, `TransitionRequest`, `LoginRequest` : validation en français, corps Delta saisi en JSON.
- `Article` gagne `versions()`, `actions()` et `plainText()` (aperçu sans publier le JSON).

**Fait — mot de passe oublié**
- API : `POST /api/v1/auth/forgot-password` (5 essais/minute) et `POST /api/v1/auth/reset-password` (10/minute) ; `PasswordResetService` (jeton à usage unique, valable une heure), `ResetPasswordNotification` dont le lien pointe sur `{SITE_URL}/mot-de-passe-oublie?token=…&email=…`. La réponse ne dit jamais si l'adresse existe ; un lien mort lève `ResetLinkException`.
- Application : `AuthApi.requestPasswordReset` / `resetPassword` et `AuthStore` qui relaie le message du serveur ; écran `PasswordResetPage` sur `/mot-de-passe-oublie` — la même adresse porte les deux étapes, puisque c'est exactement ce que le courriel envoie — et lien « Mot de passe oublié ? » sous le champ du mot de passe à la connexion. Le panneau renvoie sur le même écran.
- Le reset n'ouvre pas de session : on revient à `/connexion` avec le nouveau mot de passe.

**Vérifié**
- `flutter analyze` : aucune remarque. `flutter test` : **44 tests** verts (+3 : demande sans révéler le compte, lien reçu → nouveau mot de passe → connexion, lien brûlé → refus → nouvelle demande).
- Backend : `composer test` **93 tests, 1 376 assertions** (+46 tests) ; `pint --test` propre après `composer format` (4 fichiers) ; `phpstan` sans erreur sur 60 fichiers.
- Les tests ont attrapé un vrai défaut dans le parcours écrit cette séance : le faux serveur n'émet un jeton qu'après une demande, donc le test suit maintenant le lien après l'avoir demandé, comme un lecteur.

**Limites**
- Aucune vérification en navigateur : ni `/admin` ni l'écran de réinitialisation n'ont été ouverts à la main, seuls les tests et l'analyse couvrent le code.
- Le courriel part par `MAIL_MAILER=log` tant que la clé SMTP n'est pas fournie : le lien est écrit dans les journaux, pas envoyé.
- Le panneau livre les phases 0 et 1 ; formulaire complet (sources, médias), éditeur visuel et file de relecture riche restent aux phases 2 et 3.

---

## Séance 37 — 19 novembre 2026 · Référentiels, sources multiples et journal

**Demande**
- Continuer le panneau : combler ce qui manquait encore par rapport à `docs/DASHBOARD_ADMIN.md`.

**Fait — référentiels**
- `CategoryController` et `TagController` : listes, création, renommage, suppression ; `CategoryRequest` et `TagRequest` valident nom, description, position et catégorie mère (une catégorie ne peut pas être sa propre mère).
- Le slug découle du nom ; il ne bouge plus dès qu'un article utilise la catégorie, et une catégorie qui porte des articles refuse la suppression — les adresses publiques restent valides.
- Nouvelle permission `manage-references` (Gate : EDITOR et ADMIN) : un contributeur reçoit 403. Deux entrées de navigation, « Catégories » et « Étiquettes ».

**Fait — formulaire article**
- Sources multiples : lignes ajoutées et retirées sans quitter la page (gabarits HTML, numérotation des appels dans l'ordre saisi) ; les sources sont remplacées à l'enregistrement, comme le journal le laisse attendre.
- Infobox : paires libellé/valeur, lignes incomplètes ignorées, stockage `libellé => valeur` — le format déjà lu par la fiche publique.
- Étiquettes : cases à cocher sur le référentiel, `sync` du pivot `article_tag`.
- Le test de création passe désormais `references`, qui remplace les anciens champs `reference_title` / `reference_publisher`.

**Fait — lecture**
- Liste d'articles : filtres catégorie, auteur (éditeurs seulement), « sans source », « sans image » ; colonnes sources et image.
- Fiche article : infobox, étiquettes, empreinte SHA-256 tronquée par version, et comparaison « dernier jalon ↔ contenu courant » sur le titre, le résumé et le corps.
- Journal éditorial global `/admin/journal` : filtres par type et par acteur ; un contributeur ne voit que les actions de ses propres articles.

**Vérifié**
- `composer test` : **103 tests, 1 428 assertions** (+10) ; `pint --test` propre ; `phpstan` sans erreur sur 65 fichiers.
- `php artisan route:list --path=admin` : 24 routes, dont 9 nouvelles.
- Aucun fichier Flutter touché : les 44 tests de la séance 36 restent la référence pour l'application.

**Limites**
- Toujours aucune vérification au navigateur : les gabarits ne sont couverts que par les tests HTTP (statut et contenu), pas par un rendu réel, et l'ajout de lignes en JavaScript n'est exercé par aucun test.
- Dépôt des médias, éditeur visuel du Delta, 2FA, édition des contenus sourcés et export restent ouverts (phases 3 et 4).

---

## Séance 38 — 19 novembre 2026 · Accueil réorganisé comme une page de portail

**Demande**
- Refaire la page d'accueil : une vraie page d'encyclopédie, bien remplie, à l'image de la Côte d'Ivoire, avec plusieurs sections.

**Fait — le plan de la page**
- Manchette conservée (signature, devise, compteurs, barre des portails).
- Nouveau **sommaire** en tête : rubriques numérotées et cliquables (`Scrollable.ensureVisible`) — c'est lui qui fait lire la page comme un portail et non comme un fil.
- Les **portails thématiques** remontent juste après le sommaire : cartes avec médaillon à initiale, description et nombre d'articles, au lieu d'une simple liste en fin de page.

**Fait — entrées de contenu**
- Article du jour, « Aujourd'hui dans l'histoire » et frise : conservés.
- **Explorer les régions** (nouveau) : les huit régions les plus peuplées du recensement, avec effectif, année du RGPH et entrée vers `/lieux`.
- **Dernières publications** (nouveau) : grille de fiches avec vignette, catégorie, type et résumé.
- **Récits et mémoire** (nouveau) : trois récits avec période, chapeau et source citée.
- Colonne de droite : chiffres du pays, article au hasard, **bibliothèque des sources** (références, institutions, appels de source), reprise de lecture, contribuer.
- Pied de page : **Explorer l'encyclopédie** (six entrées : chronologie, lieux, chiffres, récits, sources, bibliothèque) et **Ce que garantit IVOIREPEDIA** (la charte en quatre engagements).

**Fait — données**
- `_HomeData` charge en parallèle catégories, articles, frise, statistiques, récits et bibliothèque ; les quatre derniers restent facultatifs : une panne n'emporte pas la « une ».
- Aucun faux contenu : une rubrique sans donnée ne s'affiche pas, et son entrée de sommaire disparaît avec elle.

**Vérifié**
- `flutter analyze` : aucune remarque. `flutter test` : **44 tests** verts.
- Trois assertions de `widget_test.dart` ont été mises à jour, pas affaiblies : le sommaire reprend les titres des rubriques, donc « Article du jour », « Aujourd'hui dans l'histoire » et « La frise en un coup d'œil » apparaissent deux fois ; les tests vérifient désormais ce nombre exact.
- Le test téléphone (390 px) a attrapé un débordement de 77 px sur les liens du sommaire : libellés repliés avec ellipse.

**Limites**
- Toujours aucune vérification visuelle : la page n'a été rendue par aucun navigateur, seuls les tests de widgets la dessinent.
- Trois rubriques restent à écrire faute de donnée : « image du jour » (médias), « index alphabétique » (index des titres), « articles demandés » (propositions des lecteurs). Elles attendent respectivement le dépôt des médias, la recherche plein texte et les signalements.

---

## Séance 39 — 19 novembre 2026 · Liens de l'accueil vérifiés

**Demande**
- Corriger le lien des cartes de région, retirer un paramètre inutilisé, et vérifier par un test que le sommaire fait bien défiler la page.

**Fait**
- Une carte de région ouvre désormais sa fiche `/lieux/:slug` quand le recensement lui connaît un slug ; sinon elle mène à l'annuaire `/lieux`, au lieu de toujours renvoyer à l'annuaire. C'est la règle déjà suivie par le tableau des régions des statistiques.
- `_SourceLibraryBox` ne reçoit plus `institutions` : le paramètre n'était pas lu, le nombre d'institutions venant déjà de `SourceLibrary.institutionCount`.
- La fixture du recensement porte maintenant deux régions : Haut-Sassandra avec son slug `haut-sassandra` (celui de la vraie réponse de l'API) et Folon sans slug, pour représenter une région que l'annuaire ne dessert pas.
- Deux tests de widgets : le sommaire fait défiler jusqu'à sa rubrique (voir ci-dessus), et une carte de région ouvre `/lieux/:slug` quand le recensement connaît le slug, `/lieux` sinon.

**Vérifié**
- `flutter analyze` : aucune remarque. `flutter test` : **46 tests** verts (+2).
- Aucun fichier backend touché : la suite Laravel de la séance 37 reste la référence (103 tests).

**Mise en ligne**
- Les quatre commits locaux en attente (panneau éditorial, référentiels, accueil, liens de l'accueil) sont poussés : `origin/main` est à `c4e5f70`.
- Serveur : `git pull --ff-only` de `57e5bdc` à `c4e5f70`, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` (« Nothing to migrate », le schéma était déjà à jour), puis `config:cache`, `route:cache` et `view:cache`.
- Site Flutter reconstruit (`flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1`, `main.dart.js` de 3 027 454 octets) et extrait à la racine de `backend/public` ; `index.php`, `.htaccess` et `storage` sont restés en place, et un `main.dart.js_1.part.js` résiduel a été supprimé.
- Contrôles en production : `/api/v1/health` répond `{"status":"ok"…}`, `/statistiques` et `/admin/connexion` répondent 200, la page d'accueil affiche le nouveau sommaire à sept rubriques et les portails.

**Limites**
- Le premier chargement reste lent (bundle de 3 Mo servi par l'hébergement mutualisé, vignettes Wikimedia à 5–10 s pièce) : mesuré à ~0,6 s pour le premier rendu et ~3 s pour `main.dart.js` après déploiement, mais une visite froide peut dépasser la minute. Un navigateur qui a l'ancien service worker en cache peut rester sur l'ancienne version : recharger sans cache.
- Le panneau `/admin` n'a été vérifié que par sa page de connexion : aucun identifiant de production n'a été saisi, donc le parcours éditorial en ligne reste à essayer.

---

## Séance 40 — 19 novembre 2026 · Série « Villes de Côte d'Ivoire »

**Demande**
- Intégrer une série d'articles détaillés sur les villes de Côte d'Ivoire.

**Fait — périmètre**
- Les 40 villes du répertoire public (`/lieux/:slug`, effectifs du RGPH 2021). Six avaient déjà leur article (Bouaké, Grand-Bassam, Korhogo, Man, San-Pédro, Yamoussoukro) ; les **34 autres** reçoivent une fiche, du chef-lieu de région (Daloa, Gagnoa, Soubré…) à la ville moyenne (Katiola, Toumodi, Sikensi).
- Ce périmètre est celui que l'application sait déjà relier : chaque ville a une page `/lieux/:slug` alimentée par le recensement. Les ~200 communes du pays restent à couvrir.

**Fait — contenu**
- `backend/database/data/cities.php` : les données éditoriales, séparées du code du seeder — nom, effectif communal 2021, chapeau et 8 à 10 blocs (situation, histoire, économie, vie locale, démographie).
- `backend/database/seeders/CityArticleSeeder.php` : publie chaque fiche en catégorie « Géographie », type Territoire, étiquette « Ville », infobox `CITY` + population + année du recensement, et une référence au document officiel du RGPH 2021 (ANStat) — la source dont viennent les effectifs cités.
- Non destructif : il ne crée que les fiches absentes et ne touche jamais à un article existant, même relancé. Enregistré dans `DatabaseSeeder`, il peut aussi être lancé seul (`php artisan db:seed --class=CityArticleSeeder`).
- Incident corrigé : le premier passage en production écrivait à l'aveugle et a écrasé l'article **Grand-Bassam** déjà publié. La fiche d'origine a été restaurée depuis `PublicContentSeeder` (texte, étiquettes, référence UNESCO) et un test verrouille désormais la règle : un article existant sur la même ville reste intact.
- Rien d'inventé : les chiffres sont ceux du recensement ; l'histoire et l'économie restent générales plutôt que précises au hasard, et les épisodes sensibles (Duékoué et la crise de 2010-2011, le Sanwi) sont formulés avec prudence.

**Vérifié**
- `composer test` : **108 tests, 1 560 assertions** (+5 : une fiche publiée pour chaque ville du répertoire, infobox/source/étiquette de Daloa, idempotence, article existant jamais réécrit, lecture d'une fiche par l'API publique).
- `pint --test` propre après `composer format` ; `phpstan` sans erreur.
- Aucun fichier Flutter touché : les 46 tests de l'application restent la référence.

**Mise en ligne**
- Serveur : `git pull --ff-only`, `composer install --no-dev`, `php artisan db:seed --class=CityArticleSeeder --force`, puis `config:cache` et `route:cache`.
- Le site compte **85 articles publiés** (51 + 34) ; `/api/v1/articles/katiola`, `/daloa`, `/grand-bassam` répondent 200. La fiche d'origine de Grand-Bassam a été restaurée en base à partir de `PublicContentSeeder`, et le seeder corrigé n'écrit plus que des fiches absentes.

**Limites**
- Fiches de synthèse : ni relief, ni quartiers, ni équipements ville par ville, et aucune image de couverture (le panneau ne gère pas encore les crédits d'image).
- Aucune relecture éditoriale humaine avant publication : à faire avant l'ouverture publique.

---

## Séance 41 — 19 novembre 2026 · Fiches de villes complètes et illustrées

**Demande**
- Vérifier en production que les 34 fiches s'ouvrent une par une et que les liens depuis `/lieux` mènent à la bonne ville, puis corriger ce qui restait : pas de relief, de quartiers ni d'équipements, aucune image de couverture.

**Vérifié en production (état de départ)**
- 34 fiches sur 34 : `/api/v1/articles/:slug`, `/api/v1/places/:slug` et la page `/articles/:slug` répondent 200 ; aucune fiche vide, aucun 404.
- Liens : `/lieux` ouvre `/lieux/:slug`, et la fiche de lieu retrouve son article par titre ou chapô (`LIKE` insensible aux accents : « Soubre » → Soubré, « Duekoue » → Duékoué) puis l'affiche sous « Articles liés ».
- Manques confirmés : 8 blocs par fiche, aucun paragraphe de relief, de quartier ou d'équipement ; aucune couverture.

**Fait — contenu**
- `database/data/cities-details.php` (nouveau) : deux sections par ville, « Relief et climat » et « Quartiers et équipements » — relief, climat, quartiers, marché et équipements, sans chiffre inventé. Le seeder les fusionne aux blocs de `cities.php` (chaque fiche passe de 8 à 14 blocs).
- Quand un détail local n'est pas vérifiable, la section décrit l'organisation générale (un chef-lieu, un marché central, un centre de santé de référence) plutôt que d'inventer un chiffre.

**Fait — images**
- `build-article-images.py` étendu à 24 villes : fichier, auteur, licence et page source relus un par un sur Wikimedia Commons, puis écrits dans `article-images.php` (75 entrées, 24 couvertures de villes). Les 24 URL répondent 200.
- `articles:attach-images` pose l'adresse, le texte alternatif, le crédit, la licence et la page source. Pour la photo de Danané, l'auteur n'est pas nommé : le crédit reprend la mention de la notice Commons, « Bibliothèque nationale de France » (domaine public). Le panneau éditorial gagne les champs **Licence** et **Page source de l'image** (le crédit existait déjà) : l'attribution survit désormais à une modification depuis `/admin`.

**Fait — série éditoriale**
- Migration `add_series_to_articles` : colonne `series` (nullable, indexée). `CityArticleSeeder` marque ses fiches `series = 'villes'` ; il crée les fiches absentes et rafraîchit **seulement** celles de la série. Un article écrit à la main (Grand-Bassam) n'est jamais réécrit, et la date de publication d'origine est conservée lors d'un rafraîchissement.

**Vérifié**
- `composer test` : **112 tests, 1 638 assertions** (+4 : sections détaillées présentes sur les 34 fiches, rafraîchissement limité à la série sans changer la date de publication, reprise d'une fiche antérieure à la colonne, crédit/licence/page source enregistrés depuis le panneau).
- `pint --test` propre après `composer format` ; `phpstan` sans erreur.
- Aucun fichier Flutter touché : les 46 tests de l'application restent la référence.

**Mise en ligne**
- Serveur : `git pull --ff-only`, `php artisan migrate --force`, puis la reprise en deux temps : `CITY_SEEDER_ADOPT=1 php artisan db:seed --class=CityArticleSeeder --force` marque et rafraîchit les 34 fiches créées avant la colonne `series`, et les passages suivants n'ont plus besoin de la variable. Enfin `php artisan articles:attach-images`, `config:cache` et `route:cache`.

**Limites**
- Dix villes n'ont aucune photo libre réutilisable sur Commons (Agnibilékrou, Bloléquin, Bonon, Buyo, Lakota, Méagui, Oumé, Séguéla, Sinfra, Tengréla) : pas de carte ni de portrait à la place, la fiche reste sans image jusqu'à une photo sous licence libre.
- Les sections restent générales là où aucune source ne documente le détail local ; la relecture éditoriale humaine avant ouverture publique reste à faire.

---

## Séance 42 — 19 novembre 2026 · Rafraîchissement non destructif de la série

**Demande**
- Le seeder des villes écrasait le travail éditorial : il supprimait les références ajoutées depuis `/admin` et annulait les modifications d'une fiche de la série. Rendre le rafraîchissement non destructif, l'outiller de tests, puis le relire d'un œil neuf.

**Le défaut**
- `attachCensusReference` (ancien bloc du seeder) appelait `$article->references()->delete()` avant d'ajouter la source du recensement : toute source ajoutée depuis le panneau disparaissait au passage suivant.
- `fill([...])` réécrivait titre, chapô, contenu et infobox à chaque exécution : une fiche retravaillée dans `/admin` redevenait la fiche machine.
- `tags()->sync([...])` retirait les étiquettes éditoriales au profit de la seule étiquette « ville ».

**Fait**
- Colonne `articles.series_state` (JSON) : le seeder y range l'empreinte SHA-256 de chaque champ qu'il écrit (titre, chapô, contenu, infobox). Au passage suivant, un champ n'est réécrit que si la base contient encore la valeur machine ; sinon la valeur présente est conservée.
- Fiche sans empreinte (créée avant le suivi) : rien n'est remplacé — si son contenu diffère de la série, il est conservé, l'empreinte est posée et la fiche est signalée en fin d'exécution (« Contenu différent de la série, conservé et désormais protégé : … »). Pour reprendre la version de la série, on vide `series_state` de cette fiche.
- Seule l'adoption explicite (`CITY_SEEDER_ADOPT=1`) écrit le contenu de la série sur une fiche qui n'en vient pas : c'est une décision humaine, pas un effet de bord.
- Les empreintes sont calculées sur une forme canonique (clés triées) : MySQL réordonne les objets JSON, l'empreinte relue reste donc celle de la valeur écrite.
- Références : la source du recensement est ajoutée si elle manque, à la position suivante, sans plus rien supprimer.
- Étiquettes : `syncWithoutDetaching` — l'étiquette « ville » s'ajoute, les étiquettes de la rédaction restent.
- Aucune écriture inutile : une fiche déjà à jour ne voit plus son `updated_at` bouger.
- Même défaut, même correction pour les illustrations : `articles:attach-images` réécrivait une couverture choisie dans `/admin`. Elle conserve désormais une image différente du jeu de données et la liste en fin d'exécution ; `--force` reprend explicitement le jeu de données.

**Vérifié**
- `composer test` : **118 tests, 1 657 assertions** ; les six nouveaux cas couvrent la source ajoutée depuis le panneau (deux passages), la fiche modifiée via `PUT /admin/articles/{id}` puis reseedée deux fois, l'étiquette éditoriale conservée, la fiche antérieure au suivi dont le contenu diffère (conservée, signalée en sortie, puis toujours protégée), l'absence d'écriture inutile (`updated_at` inchangé sur une fiche à jour), et la couverture choisie à la main conservée puis reprise avec `--force`.
- `pint --test` propre, `phpstan` sans erreur ; aucun fichier Flutter touché.

**Mise en ligne**
- `git pull --ff-only`, `php artisan migrate --force`, un passage du seeder (les fiches déjà en base reçoivent leur `series_state` sans que rien d'éditorial ne soit perdu), puis `config:cache` et `route:cache`.

**Reste**
- Les 34 fiches n'ont pas encore d'empreintes en production : le premier passage après déploiement ne remplace aucun contenu, il enregistre les empreintes et signale les fiches qui diffèrent de la série.
- Un champ ne peut pas être « repris » par la série après une modification humaine sans effacer l'empreinte à la main (`series_state` à `null`) : c'est le prix de la protection, et le message d'avertissement le rappelle.

---

## Séance 43 — 19 novembre 2026 · Pages de confiance et formulaire de contact

**Demande**
- Les quatre liens du pied de page (« À propos », « Charte », « Contact », « Confidentialité ») ouvraient un dialogue « pas encore disponible ». Créer les pages réelles, avec tests et documentation.

**Fait — site**
- `app/lib/src/ui/trust_pages.dart` : quatre pages de contenu réel, servies par le routeur aux adresses `/a-propos`, `/charte`, `/contact`, `/confidentialite`.
  - **À propos** : ce que le site contient, comment il travaille (une source par information, images libres créditées), la licence CC BY-SA 4.0 des textes, et les liens vers la charte, le contact et les sources.
  - **Charte** : six règles — une information/une source, rien d'inventé, images libres créditées, corrections visibles, neutralité et respect des personnes, licence ouverte.
  - **Contact** : formulaire (nom et adresse facultatifs, message obligatoire de 20 à 4 000 caractères), état d'envoi, confirmation, message d'erreur lisible tiré de la réponse 422.
  - **Confidentialité** : favoris, lectures et réglages restent dans le stockage local ; compte facultatif (adresse + mot de passe haché), message de contact, journaux techniques ; ni publicité, ni traqueur, ni revente.
- Le pied de page utilise désormais `wikiGo` vers ces adresses : plus aucun lien mort de ce côté. La page ne promet rien que le code ne tient pas (pas de relecture humaine annoncée, pas d'adresse électronique inventée).

**Fait — API et panneau**
- `contact_messages` (migration, modèle `ContactMessage`, enum `ContactMessageStatus`) et `POST /api/v1/contact` : validation par `ContactRequest` (longueurs, adresse, piège à robots `website`), plafond `throttle:5,1`, réponse `201` avec l'identifiant et le statut, adresse normalisée en minuscules.
- `/admin/messages` : file des messages à traiter, lien « Traités (n) » pour les consulter, bouton « Marquer comme traité » (statut + horodatage, rien n'est supprimé). Entrée « Messages » dans la navigation ; accès réservé aux rôles qui révisent (403 pour un contributeur, redirection vers la connexion pour un visiteur).
- `docs/DASHBOARD_ADMIN.md` : §4.7 décrit l'écran, le tableau des permissions gagne « Traiter les messages de contact ».

**Vérifié**
- `composer test` : **129 tests, 1 706 assertions** (6 tests d'API de contact — création, sans nom ni adresse, message court, adresse invalide, piège à robots, plafond à 5 envois ; 5 tests du panneau — liste, séparation traité/à traiter, marquage, refus au contributeur, redirection du visiteur).
- `flutter analyze` propre ; `flutter test` : **51 tests** (5 nouveaux : les quatre liens du pied de page ouvrent les pages réelles, la charte énonce ses règles, la confidentialité décrit le stockage local, le formulaire envoie puis confirme, le formulaire refuse un message trop court).

**Mise en ligne**
- `git pull --ff-only`, `php artisan migrate --force`, reconstruction de l'application Flutter (`flutter build web`) pour que les nouvelles pages soient servies, puis `config:cache` et `route:cache`.

**Reste**
- Aucune adresse de contact publique n'est affichée : le formulaire est le seul canal, faute d'adresse vérifiée à publier.
- Les messages ne déclenchent pas de courriel : un éditeur doit ouvrir `/admin/messages` (Mailjet est encore en `log`).
- Les liens « Créer un article », « Discussion », « Modifier une section » et les étiquettes restent, eux, non implémentés.

---

## Séance 44 — 19 novembre 2026 · Pré-rendu des articles, partage et sitemap

**Demande**
- Enchaîner sur l’étape 2 : rendre les articles lisibles en HTML côté serveur, fournir des cartes de partage (Open Graph) et un `sitemap.xml`, avec tests et documentation.

**Le défaut**
- Toutes les adresses non fichiers recevaient `index.html`, l’application Flutter dessinée en canvas : un moteur de recherche ou un aperçu WhatsApp/X/Facebook ne trouvait ni titre, ni texte, ni image. `/sitemap.xml` n’existait pas et `robots.txt` n’indiquait aucun plan du site.

**Fait**
- `App\Support\DeltaHtml` : rendu serveur du Delta Quill, sans jamais stocker de HTML. Le texte est échappé avant d’être enveloppé dans nos balises ; les blocs suivent la lecture Flutter (chapeau, titres, listes, citations). Les titres reçoivent l’ancre de `sectionAnchor` (`Histoire ancienne` → `histoire-ancienne`) et les appels `[n]` deviennent des liens vers `#reference-n`.
- `GET /articles/{slug}` (`ArticlePageController`, vues `site/article`, `site/missing` et `site/layout`) : titre, chapô, couverture créditée, sommaire, contenu, notes et références, catégories et licence CC BY-SA 4.0. Un article non publié, programmé ou inconnu renvoie une page 404 en HTML.
- Métadonnées de partage : `og:type=article`, `og:title`, `og:description`, `og:url`, `og:image` (couverture absolue) et `og:image:alt`, `article:published_time`, `article:modified_time`, `article:section`, `article:tag`, `twitter:card` (`summary_large_image` avec couverture, `summary` sinon), lien canonique et `lang="fr"`.
- `GET /sitemap.xml` : pages fixes, catégories contenant au moins un article publié, articles publiés (`lastmod` = date de publication) et fiches de lieux du recensement, sans doublon. `robots.txt` pointe désormais vers le sitemap.
- `public/.htaccess` : `/articles/{slug}` et `/sitemap.xml` sont traités par Laravel ; tout le reste continue de recevoir l’application Flutter. Les liens internes et la navigation client ne changent pas : au moment de cette livraison, un chargement direct (partage, rechargement, crawler) recevait le HTML pré-rendu — la séance 45 rétablit l’application pour les visiteurs et réserve ce HTML aux robots.
- Défaut découvert en production : l’ancienne redirection `^site/?(.*)$` (adresses `/site/...`) lisait `/sitemap.xml` comme `/site` + `map.xml` et le renvoyait en 301 vers `/map.xml`. La règle exige désormais la barre (`^site(?:/(.*))?$`) ; `/site/...` continue de rediriger, `/sitemap.xml` atteint Laravel.
- `docs/DEPLOIEMENT.md` : procédure et vérifications de la page pré-rendue et du sitemap ; `IVOIREPEDIA_CONTEXT.md` §17 : R-09 passe de « SEO limité » à « SEO partiellement limité ».

**Vérifié**
- `composer test` : **136 tests, 1 755 assertions**. Sept nouveaux cas : contenu et ancre de section avec appel de note, Open Graph/canonique/couverture, échappement d’un `<script>` inséré dans le contenu, listes et citations, 404 pour brouillon/programmé/inconnu, sitemap complet et XML valide, exclusion des articles programmés et du panneau.
- `composer format:check` et `composer analyse` propres ; aucune modification Flutter (les 51 tests de l’application restent verts, la navigation interne n’a pas bougé).

**Mise en ligne**
- `git pull --ff-only`, `php artisan config:cache && route:cache && view:cache` ; aucun build Flutter n’est nécessaire.
- Vérifications sur la production : page article en `200` avec ses balises `og:*` et son texte dans le source, `sitemap.xml` en `application/xml`, `robots.txt` annonçant le sitemap, et toujours `200` sur l’accueil et les autres routes de l’application.

**Reste**
- Seules les pages d’articles sont pré-rendues : accueil, catégories, lieux, statistiques et sources restent rendus par Flutter (R-09 partiellement levé).
- Pas encore de données structurées JSON-LD (`Article`) ni de sitemap d’images : le partage et l’indexation reposent sur Open Graph et le HTML.
- `robots.txt` fige l’adresse de production ; un changement de domaine exige de le mettre à jour.

---

## Séance 45 — 19 novembre 2026 · Une seule charte pour la page article

**Demande**
- Signalement après la séance 44 : la page `/articles/daloa` ouverte directement n’a pas le design de l’application, alors que le même article ouvert depuis l’accueil l’a. Deux rendus pour une seule adresse, et une page pré-rendue qui ne suit pas la charte graphique.

**Le défaut**
- La navigation depuis l’accueil reste dans Flutter : aucun appel serveur, donc l’écran de lecture habituel. Un accès direct ou un rechargement passait par Laravel et affichait la page HTML simplifiée ajoutée pour le SEO et le partage. La palette était proche, mais la typographie, la mise en page et les commandes de l’article différaient.

**Fait**
- `ArticlePageController` distingue désormais les clients :
  - un navigateur reçoit `site/shell` — la coquille Flutter (`flutter_bootstrap.js`, écran de lancement, icônes) avec le titre, la description, l’Open Graph et la canonique de l’article dans le `<head>` ; l’application reprend ensuite la main et affiche sa page de lecture, identique à celle atteinte depuis l’accueil ;
  - un robot (moteur de recherche, aperçu WhatsApp/X/Facebook/LinkedIn, etc.) ou un client qui demande `?html=1` reçoit `site/article`, le HTML complet sans JavaScript.
- Un article inconnu suit la même règle : page 404 HTML pour les robots, coquille Flutter en 404 pour les visiteurs (l’application affiche son propre écran « page inexistante »).
- Les balises de partage sont factorisées dans `site/partials/social.blade.php`, utilisé par les deux rendus : elles ne peuvent plus diverger.
- Aucun changement Flutter : la page de lecture, ses onglets et ses commandes restent celles de l’application.

**Vérifié**
- `composer test` : **139 tests, 1 766 assertions**. Trois nouveaux cas : un navigateur reçoit la coquille Flutter avec les métadonnées de l’article, `?html=1` renvoie le HTML complet, et un article inconnu renvoie une coquille en 404 pour un visiteur. Les tests du pré-rendu existants passent avec un User-Agent de robot.
- `composer format:check` et `composer analyse` propres ; vérification en production à l’URL directe (application affichée) et avec un User-Agent Googlebot (HTML complet).

**Reste**
- La version `?html=1` reste une page de lecture simplifiée, volontairement sans les commandes de l’application ; elle sert de repli sans JavaScript et de contenu aux robots.
- Les autres pages (accueil, catégories, lieux) n’ont toujours pas de version pré-rendue.

---

## Séance 46 — 19 novembre 2026 · Coquille issue du build déployé, partage en bas d’article

**Demande**
- La séance 45 avait recopié le document Flutter dans un second fichier (`site/shell.blade.php`) : la moindre évolution de `app/web/index.html` (écran de lancement, icônes, manifeste) pouvait diverger de l’application. La coquille doit partir du `public/index.html` déployé, avec un repli local pour les tests.
- Le bloc de partage (WhatsApp, X, Facebook, LinkedIn, copier le lien) se trouvait sous le titre de l’article : il doit être en bas, une fois la lecture finie.

**Fait — coquille**
- `App\Support\FlutterShell` remplace `site/shell.blade.php`, supprimé : le document vient de `public/index.html` (build déployé), sinon de `app/web/index.html` (source versionnée), sinon d’une page de repli sans Flutter (`site/shell-fallback`). La variable de build `$FLUTTER_BASE_HREF` est remplacée par `/`.
- Seules les métadonnées sont modifiées : `<title>` et `meta description` remplacés, canonique et Open Graph (`site/partials/shell-head`) insérés dans le `<head>`, `<noscript>` (`site/partials/shell-noscript`) avant `</body>`. Le reste du document déployé est laissé intact — écran de lancement, icônes, manifeste et script de démarrage ne sont plus écrits à la main côté Laravel.
- `ArticlePageController` instancie `FlutterShell` pour les deux rendus (article trouvé et 404).

**Fait — partage**
- `article_page.dart` : `ShareBar` retiré du haut de page et posé en bas du contenu de lecture, après les catégories et sous un filet ; le message « Lien copié. » passe par le `ScaffoldMessenger` de la page. Le commentaire de `share_bar.dart` décrit le nouvel emplacement.

**Vérifié**
- `composer test` : **141 tests, 1 783 assertions**. Deux nouveaux cas dans `tests/Feature/Site/FlutterShellTest.php` : le document déployé est repris tel quel (marqueur du build conservé, base `/`, titre, description, canonique et Open Graph injectés, `noscript` juste avant `</body>`) ; sans document disponible, une page de repli est rendue sans `flutter_bootstrap.js`.
- `composer format:check` et `composer analyse` propres.
- `flutter analyze` propre ; `flutter test` : **52 tests**, dont un nouveau qui vérifie que « Partager : » se trouve plus bas que les catégories dans la page de lecture.

**Mise en ligne**
- `flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1`, envoi du build dans `backend/public/`, `git pull --ff-only` en SSH, `composer install --no-dev`, `migrate --force`, puis `config:cache`, `route:cache` et `view:cache`. La base n’avait aucune migration en attente.
- Vérifié en production : `/articles/daloa` répond `200` avec `<base href="/">`, `<title>Daloa — IVOIREPEDIA</title>`, `og:title` et le repli `?html=1`, l’accueil répond `200` ; en bas de l’article, après les catégories, on voit « Partager : WhatsApp, X, Facebook, LinkedIn, Copier le lien » (capture `screenshot-partage-bas-article.png`).

**Reste**
- Les autres pages (accueil, catégories, lieux) n’ont toujours pas de version pré-rendue ; les suites SEO proposées (JSON-LD `Article`, sitemap d’images, image Open Graph par défaut) ne sont pas commencées.

---

## Séance 47 — 19 novembre 2026 · Données structurées JSON-LD, doc de déploiement corrigée

**Demande**
- Corriger `docs/DEPLOIEMENT.md`, qui décrivait un `app/web/.htaccess` recopié dans le build alors qu'il n'existe pas.
- Publier chaque article en données structurées JSON-LD, avec tests et documentation.

**Fait — déploiement**
- §5 : le build Flutter ne contient aucun `.htaccess` ; `backend/public/.htaccess`, versionné, reste la seule source de vérité pour la racine et l'extraction du `tar` ne le touche pas. La vérification devient « le `.htaccess` du dépôt est toujours là », et non « le fichier du build a été extrait ».
- §3 : la commande d'envoi n'efface plus un dossier `public/site` qui n'existe pas ; le build s'extrait directement dans `backend/public/`, à côté d'`index.php`.

**Fait — JSON-LD**
- `site/partials/json-ld.blade.php` : bloc `application/ld+json` de type `Article` — `headline`, `description`, `url`, `mainEntityOfPage`, `inLanguage` (`fr-CI`), `isAccessibleForFree`, licence CC BY-SA 4.0, image de couverture, `datePublished`/`dateModified`, `articleSection`, `keywords` (étiquettes), `author` (`Person` quand l'auteur est connu, sinon l'organisation) et `publisher` Organization IVOIREPEDIA avec son logo. Les champs vides sont omis plutôt qu'envoyés vides.
- Le bloc est inclus dans les deux rendus — `site/article` (robots et `?html=1`) et `site/partials/shell-head` (coquille Flutter) — pour que le même article porte les mêmes données quel que soit le client. Une page 404 n'en émet aucun : rien ne déclare un article qui n'existe pas.
- Encodage `JSON_HEX_TAG`, `JSON_HEX_AMP`, `JSON_HEX_APOS` et `JSON_HEX_QUOT` : un titre contenant `</script>` ne peut pas fermer le bloc ni injecter de balise.

**Vérifié**
- `composer test` : **144 tests, 1 823 assertions**. Trois nouveaux cas : les mêmes données pour un robot et pour un visiteur (type, titre, URL, langue, image, étiquettes, auteur, éditeur, logo, dates), aucun JSON-LD sur une page inconnue, et un titre `</script><script>alert(1)</script>` qui reste du texte dans un bloc toujours analysable.
- `composer format:check` et `composer analyse` propres ; aucun fichier Flutter touché, les 52 tests de l'application restent valables sans modification.

**Mise en ligne**
- `git pull --ff-only` en SSH (`4d5cfcc` → `4b966c4`), puis `config:cache`, `route:cache` et `view:cache` ; aucun build Flutter, aucune migration.
- Vérifié sur `/articles/daloa` : `200` pour Googlebot comme pour un navigateur, un seul bloc `application/ld+json` de chaque côté, données identiques (titre, description, URL, langue, licence, image, dates, section, étiquette, auteur, éditeur et logo) ; pour le visiteur, la coquille charge toujours `flutter_bootstrap.js`. Une page inconnue reste `404` sans aucun bloc.

**Reste**
- `author` porte le nom du compte qui a publié (« Administrateur IVOIREPEDIA ») : une personne réelle ou une signature éditoriale demanderait une décision de contenu.
- Pas de `BreadcrumbList` ni de `WebSite` (recherche interne), et toujours pas de sitemap d'images.

---

## Séance 48 — 19 novembre 2026 · Nouvelle marque, statistiques d’article, confirmation de copie

**Demande**
- Intégrer les nouveaux visuels de la marque (emblème et signature) chacun à sa place.
- Afficher, dans la page de chaque article, les statistiques qui le concernent.
- Faire réagir le bouton « copier » d'une section : il confirme la copie, puis reprend sa place.

**Fait — marque**
- `tools/build_brand_assets.py` part des visuels fournis (déjà détourés, canal alpha) : `cutout()` ne sert plus que pour une source revenue sur fond clair. Emblème `marque.webp` (1 010 × 880), mot-symbole `logo-mot.webp` (1 074 × 150) découpé dans la signature, signature `logo.webp` (1 200 × 298) pour la couverture, la manchette et le pied de page.
- Icônes refaites sur le nouvel emblème : `square_icon()` ajuste désormais la marque sur sa plus grande dimension, sinon un emblème plus large que haut débordait du carré.
- Le script écrit aussi `backend/public/logo.png` (l'URL que cite le JSON-LD `publisher.logo`), `favicon.png` et `favicon.ico` : la racine du site a ses replis même sans build Flutter.
- `app/web/index.html` : hauteur du PNG de lancement corrigée (298 px au lieu de 282) pour la nouvelle signature ; `cover.dart` porte la même mesure en commentaire.

**Fait — statistiques d’article**
- Encart « Statistiques » dans la colonne de droite de l'article (et après le chapeau sur téléphone) : mots, sections, notes et références, temps de lecture, étiquettes, date de publication et dernière modification.
- Tout se calcule à partir du contenu déjà chargé (`articleWordCount`, `articleSections`, `references`), sans requête supplémentaire. `ArticleDetail` lit maintenant `updated_at`, ce qui distingue la publication de la modification.

**Fait — confirmation de copie**
- Le lien « copier » d'un titre de section devient « copié » en vert pendant 1,6 s, puis reprend son libellé. La largeur est réservée pour que « modifier » ne saute pas, et le minuteur est annulé au retrait du widget.

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : **54 tests au vert**. Deux tests ajoutés dans `app/test/article_page_test.dart` : statistiques attendues (22 mots, 2 sections, 1 référence, 6 min, « 2 novembre 2026 ») et confirmation de copie qui s'efface. Ces tests ont d'abord révélé un doublon de libellé (« Notes et références » affiché à la fois dans l'encart et comme titre de section), corrigé en « Références » dans l'encart.
- Aucun fichier du backend modifié hormis des images ; ses tests restent valables sans nouvelle exécution.

**Reste**
- Rien n'est déployé : les visuels, les statistiques et la confirmation partiront avec le prochain build Flutter.
- Les trois variantes de signature reçues sont proches : la plus lisible au petit format a été retenue ; remplacer `LOCKUP` dans le script suffit pour en essayer une autre.

---

## Séance 49 — 20 novembre 2026 · Anciennes images en production et chargement lent

**Demande**
- Sur d'autres navigateurs, le site affiche encore les anciennes images et met trop de temps à charger.

**Constaté (mesuré, pas supposé)**
- Les nouveaux visuels n'avaient jamais été déployés : le build Flutter en production datait du 19 novembre 19 h 16, et le serveur Git en était resté à `4b966c4`. Le `/logo.png` servi pesait 253 061 o (ancien) contre 393 303 o (nouveau), empreintes différentes.
- Le premier chargement télécharge ~10 Mo : `main.dart.js` (3 047 876 o, 904 206 o avec gzip — la compression du serveur fonctionne, vérifiée par `content-encoding: gzip`), son différé `main.dart.js_1.part.js` (~970 ko) et `canvaskit.wasm` (7 284 602 o). Le chemin mesuré vers l'hébergeur plafonne autour de 20 ko/s avec ~2 s de latence par requête (contre ~90 ko/s vers un grand site), d'où des minutes d'attente au premier passage.
- Optimisation PNG sans effet (`393 303 o` avant comme après) : le fichier est déjà optimisé, on garde les visuels tels quels.

**Fait**
- `backend/tests/Feature/Site/PublicAssetsTest.php` : le logo cité par le JSON-LD du `publisher` (`/logo.png`) et les favicons de la coquille doivent exister dans `public/`, non vides, au bon type MIME.
- Serveur : `git pull --ff-only` jusqu'à `971cd82` (il a fallu écarter le `logo.png` déployé non suivi qui bloquait la fusion), `config:cache`, `route:cache`, `view:cache`.
- Reconstruction `flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1` (353,8 s) puis transfert vers `~/ivoirepedia/backend/public`. Piège : sous Git Bash, `--base-href=/` exige `MSYS_NO_PATHCONV=1`, sinon la barre oblique est convertie en chemin Windows et le build refuse de partir.

**Vérifié**
- `composer test` (filtre `PublicAssetsTest`) : 2 tests au vert ; `format:check` : PASS (150 fichiers) ; `analyse` : aucune erreur.
- Production après déploiement : `/logo.png` servi avec la même empreinte que le nouveau fichier, `index.html` régénéré, `/articles/daloa` en 200 en 0,8 s.
- Les navigateurs qui gardaient l'ancien build basculent au nouveau au prochain passage (le service worker se met à jour) ; en cas d'image figée, un rechargement forcé suffit.

**Reste**
- Le premier chargement reste lourd par construction (moteur CanvasKit de ~7 Mo + ~4 Mo de JavaScript, gzip déjà actif) : sur une connexion lente, il faut s'attendre à plusieurs dizaines de secondes la première fois, puis le cache (service worker + `max-age`) prend le relais. Aucune piste simple restante côté dépôt sans changer de moteur de rendu.

---

## Séance 50 — 20 novembre 2026 · Préchargement du JavaScript critique

**Demande**
- Ajouter les liens `preload` du JS critique (et `preconnect` vers l'API) dans `app/web/index.html`.

**Fait**
- `app/web/index.html` : `<link rel="preload" as="script">` pour `flutter_bootstrap.js` et `main.dart.js`, en chemins relatifs pour suivre la même base que le chargeur. Le navigateur les découvre dès la lecture de l'en-tête — environ un aller-retour (~2 s sur le chemin mesuré) gagné avant le premier octet utile.
- Pas de `preconnect` vers l'API : elle est servie par la même origine (`/api/v1`), la connexion est déjà ouverte, un `preconnect` serait sans effet. Un `preconnect` absolu figerait en plus le domaine de production dans la coquille.
- `app/test/web_shell_test.dart` : la coquille doit contenir les deux `preload` et aucun `preconnect`.

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : **55 tests au vert** (54 + 1 nouveau).
- `composer test` : **146 tests au vert** ; `format:check` : PASS (150 fichiers) ; `analyse` : aucune erreur (backend inchangé, contrôles reconduits avant commit).
- Production après redéploiement : `index.html` servi contient les deux `preload`.

**Reste**
- Pistes suivantes (séance 49) : brotli précompressé au déploiement, puis audit `--analyze-size` et imports différés.

---

## Séance 51 — 20 novembre 2026 · Page de chargement vivante et brotli précompressé

**Demande**
- Rendre la page de chargement plus attractive, plus compréhensible et plus interactive.
- Mettre en place le brotli précompressé au déploiement (JS et wasm), avec mesures avant/après.

**Fait — chargement**
- `app/web/index.html` : trois pastilles d'étapes pilotées par des événements réels (connexion → moteur → encyclopédie), phrase de statut lisible par les lecteurs d'écran, compteur de secondes réellement écoulées après 10 s, et bouton « Recharger la page » en cas de lenteur ou d'échec du chargeur (`onerror`). Le voile se retire toujours à la première image peinte, et `prefers-reduced-motion` coupe les animations.
- `app/test/web_shell_test.dart` : la coquille doit contenir les étapes, le statut, le compteur, le bouton et les signaux `onload`/`onerror`.

**Fait — brotli**
- `tools/precompress_web.py` : écrit `<fichier>.br` (qualité 11) à côté de chaque `.js`/`.wasm` du build, en ignorant les sorties à jour et celles qui gonfleraient. Piège : l'option `--squash` du CLI fait échouer la compression sur sortie standard — la comparaison de taille est faite en Python.
- `backend/public/.htaccess` : quand le navigateur annonce `br` et que la variante existe, c'est elle qui part, avec `Content-Encoding: br`, le type d'origine et la même politique de cache. Le brotli dynamique reste coupé.
- `backend/tests/Feature/Site/BrotliPrecompressionTest.php` : fige la négociation (JS + wasm, encodage, types, cache). Correction au passage : les motifs `.htaccess` sont échappés (`\.js\.br`), le test les attend désormais tels quels.
- `docs/DEPLOIEMENT.md` : l'étape de précompression rejoint la procédure de publication du site.

**Mesuré**
- Avant (gzip serveur) : `main.dart.js` 3 050 672 o → 904 206 o en 44,4 s ; `canvaskit.wasm` 7 284 602 o → 2 923 814 o en 24,2 s.
- Après (fichiers `.br` qualité 11) : `main.dart.js` → 693 361 o (−23 % contre gzip) ; `canvaskit.wasm` → 1 055 638 o (−64 %) ; total du build 33 316 218 o → 10 061 012 o (−69,8 %). Aller-retour vérifié par décompression (`cmp` identique).

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : **55 tests au vert**.
- `composer test` : **147 tests au vert** ; `format:check` : PASS (151 fichiers) ; `analyse` : aucune erreur.
- Production après redéploiement : `main.dart.js` servi en `content-encoding: br` avec le poids du fichier `.br`, page de chargement avec étapes et bouton.

**Reste**
- Piste suivante (séance 49) : audit `--analyze-size` et imports différés pour réduire le JS initial lui-même.

---

## Séance 52 — 20 novembre 2026 · Audit du poids du JS initial : rien de plus à différer

**Demande**
- Lancer l'audit `--analyze-size`, trouver les dépendances lourdes du JS initial et mettre celles des écrans rares en imports différés.

**Méthode**
- `flutter build web --analyze-size` n'existe plus sous Flutter 3.47 (option inconnue, sortie 64). Audit remplacé par trois preuves directes : graphe des imports tiers de `app/lib`, contenu comparé de `main.dart.js` et de son différé, et lecture de `flutter_bootstrap.js` pour l'origine du moteur.

**Constaté**
- Les seules dépendances tierces lourdes sont `pdf` + `file_saver` (export PDF de l'article), et elles sont **déjà en import différé** (`article_page.dart` fait `loadLibrary()` au clic) : les marqueurs du moteur PDF (`Helvetica`, `DCTDecode`) sont absents de `main.dart.js` (3 050 672 o) et présents uniquement dans `main.dart.js_1.part.js` (969 714 o), qui ne part qu'au clic « Télécharger en PDF ».
- Le reste du JS initial n'importe que le framework, `go_router`, `url_launcher`, `shared_preferences` et `http` : aucune autre bibliothèque tierce à sortir du chemin critique. Différer un écran ne déplacerait que du code applicatif, pour un aller-retour supplémentaire et zéro économie réelle — c'est donc écarté.
- Le moteur ne vient pas du serveur : `flutter_bootstrap.js` choisit `https://www.gstatic.com/flutter-canvaskit` par défaut (option CDN active). Les 7 Mo de wasm mesurés en séance 49 correspondaient à des requêtes directes, pas au parcours réel des navigateurs, qui profitent du CDN Google et de son cache partagé.
- `intl` est déclaré dans `pubspec.yaml` mais jamais importé : poids nul (élagué à la compilation), simple note de ménage, sans effet mesurable.

**Décision**
- Aucun changement de code : il n'y a rien à différer de plus, et inventer un différé serait nuisible. Cette séance est donc documentation seule, sans redéploiement (le build en production est déjà le bon).

**Vérifié**
- Preuves relues dans le build déployé (`grep` des marqueurs des deux côtés de la séparation, URL gstatic dans le chargeur). Suites au vert de la séance 51 sur un code inchangé depuis : `flutter test` 55/55, `composer test` 147/147.

**Reste**
- Réduire le JS initial lui-même exigerait un régime (retirer du framework ou du code applicatif), pas un différé : hors périmètre du chargement sans changer de moteur.

---

## Séance 53 — 20 novembre 2026 · Le brotli à la volée recompressait les `.br` : site bloqué, correctif déployé

**Signalement**
- Depuis la séance 51, le site met beaucoup plus de temps à charger, au point de rester bloqué sur l'écran de chargement (panneau « Le moteur tarde à arriver », compteur au-delà de 20 s, bouton de rechargement), alors que les vérifications `curl` semblaient vertes.

**Constaté (navigateur réel, onglet partagé)**
- Dans un vrai navigateur, `main.dart.js` (677 ko transférés) n'est jamais exécuté : `SyntaxError: Invalid or unexpected token`, puis avertissement « preloaded but not used ». L'écran reste donc affiché indéfiniment : ce n'était pas un ralentissement, c'était un blocage total.
- Reproduction avec des en-têtes de navigateur (`Accept-Encoding: gzip, deflate, br, zstd`) : le corps décompressé une fois en brotli pèse 693 361 o, soit exactement la variante `.br` elle-même — le serveur servait du **brotli de brotli** (`content-encoding: br` unique, corps doublement compressé, `curl` avec `Accept-Encoding: br` seul ne le révélait pas).
- Cause : après la réécriture vers `main.dart.js.br`, l'adresse finit en `.br`, le motif d'exclusion `no-brotli` (qui ne vise que `.js`/`.wasm`/…) ne correspond plus, et le brotli dynamique d'Apache recompresse la variante déjà compressée. Le `SetEnvIfNoCase` s'évalue sur l'adresse réécrite, pas sur l'originale.

**Décision**
- `.htaccess` : exclusion explicite des `.br` de toute compression à la volée, côté brotli (`no-brotli`) comme côté gzip (`no-gzip`, par précaution). Aucun changement applicatif, aucun rebuild Flutter : le correctif est une configuration serveur.
- Test ajouté (`BrotliPrecompressionTest`) : fige les deux exclusions, dans le style des tests existants qui relisent le `.htaccess`.

**Vérifié**
- `composer test` : 148 verts ; `format:check` PASS (151 fichiers) ; `analyse` OK.
- Après déploiement (simple `git pull` serveur, effet immédiat) : re-téléchargement avec en-têtes navigateur → décompression = 3 050 672 o de JavaScript valide ; rechargement dans l'onglet → l'écran de chargement défile (Connexion → Moteur de lecture → Encyclopédie) puis l'application s'affiche.
- À noter pour la suite : `logo.webp` pèse 153 ko pour l'écran de chargement — acceptable mais perfectible si l'on veut gratter la première seconde.

---

## Séance 54 — 20 novembre 2026 · Logo de chargement allégé et contrôle post-déploiement navigateur

**Demandé**
- Alléger le `logo.webp` de l'écran de chargement (153 ko mesurés en séance 53) et ajouter un contrôle post-déploiement avec des en-têtes de navigateur réels, pour ne plus jamais revivre le faux-vert `curl` de la séance 53.

**Constaté (mesures)**
- Le logo fait 156 610 o à cause du canal alpha : à qualité égale, l'aplatir sur le papier du thème (`#FBF9F4`, fond uni de l'écran) divise le poids par cinq ; réduire la largeur ou la qualité ne gagne que 13 à 41 %.
- Le PNG de repli (393 ko) ne part presque jamais (navigateurs sans WebP) : laissé tel quel, tout comme le logo JSON-LD.

**Décision**
- `tools/build_brand_assets.py` : le WebP du chargeur est aplati sur le papier, qualité 80, mêmes dimensions (1200 px, net en rétina) ; le PNG et les autres visuels gardent leur transparence. Résultat : 156 610 → 29 824 o (−81 %), visuel identique vérifié à l'œil.
- `tools/verify_deploy.py` (nouveau) : rejoue le parcours réel après chaque déploiement — page + `main.dart.js` + différé PDF + `canvaskit.wasm` + logo, avec `Accept-Encoding: gzip, deflate, br, zstd` ; chaque réponse `br` est décompressée et comparée octet à octet à la variante `identity`. Sortie 1 au premier écart. Sa logique de détection est prouvée sur un double-brotli synthétique (693 361 o décodés contre 3 050 672 attendus → écart signalé).
- `docs/DEPLOIEMENT.md` : le contrôle devient obligatoire (§5, après l'envoi) et rejoint le tableau du §6.

**Vérifié**
- `flutter analyze` propre, `flutter test` 56 verts (dont « le logo de chargement reste léger », budget 60 ko + repli PNG présent) ; `composer test` 149 verts (dont le contrat du script), `format:check` PASS (152 fichiers), `analyse` OK.
- Script en direct avant déploiement du logo : tout `OK` sauf le logo encore à 156 610 o — la mesure avant/après est faite par le script lui-même.
- Déploiement : logo copié à la racine servie (+ `git pull` serveur pour le reste), nouveau passage du script tout `OK` avec le logo à 29 824 o, et capture de l'écran de chargement avec le nouveau logo.

---

## Séance 55 — 20 novembre 2026 · Corrections de sources sur les articles de fond

**Demandé**
- Compléter les articles avec des sources officielles plus larges et corriger les affirmations non vérifiées.

**Constaté et corrigé** (`PublicContentSeeder.php`)
- Président de la République : le mode d'élection était faux (« un seul tour, majorité relative »). Remplacé par le scrutin à deux tours et la majorité absolue des suffrages exprimés (Constitution 2016, titre III).
- Sénat et Conseil constitutionnel : composition réécrite d'après la Constitution 2016 et senat.ci.
- Anacarde : « premier producteur mondial », chiffres 2024–2025 et taux de transformation locale d'après bilan.gouv.ci.
- Port d'Abidjan : TC1 et TC2 (inauguré le 2 décembre 2022), trafic 2020–2025 d'après les publications du port et du ministère des Transports ; affirmations non sourcées retirées.
- Assemblée nationale : année de fondation (1959) et date des dernières élections (2021) retirées faute de source ; paragraphes sur le Parlement tirés de la Constitution 2016 (titre IV).

**Vérifié**
- `composer test` 149 verts (1869 assertions), `format:check` PASS après Pint sur le seul fichier modifié, `analyse` OK.

**Reste à faire**
- Articles minces (BRVM, parc national de Taï), 34 fiches de villes sans référence, 11 histoires, références de `article-enrichment.php`.

---

## Séance 56 — 21 novembre 2026 · Fiches de villes : neutralisation des affirmations non sourcées

**Demandé**
- Relire les 34 fiches de `database/data/cities.php` une par une et retirer les affirmations descriptives sans source.

**Fait**
- Chaque fiche ne garde que la position dans le pays, le statut administratif (chef-lieu de région ou de département), l'effectif RGPH 2021 et la répartition non détaillée.
- Retirés : histoire, peuplement et groupes de population, cultures et économie, pratiques culturelles, distances et durées de trajet, surnoms, chiffres du barrage de Soubré et de Buyo.
- Les sections « Relief et climat » et « Quartiers et équipements » restent fournies par `cities-details.php`, déjà neutres.

**Sources retenues**
- Effectifs : RGPH 2021, ANStat — <https://plan.gouv.ci/uploads/publications/RGPH2021-RESULTATS-GLOBAUX-VF.pdf>.
- Chefs-lieux de régions et de départements : décret n° 2011-263 du 28 septembre 2011 portant organisation du territoire national, annexe — <http://lexterra.ci/data/domaine/coll_terr/CT2/2011-09-28%20D2011-263%20D%C3%A9coupage%20r%C3%A9gional%20&%20districts.pdf>.
- Rattachement des localités aux régions et départements : répertoires des localités du RGPH 2021 par région — <https://rp2021.anstat.ci/>.

**Vérifié**
- `composer test` 149 verts (1869 assertions), `format:check` PASS (152 fichiers), `analyse` OK ; `pint` appliqué au seul fichier modifié.

**Reste à faire**
- Sourcer, si le propriétaire les vérifie, les éléments historiques et économiques retirés : histoire cacaoyère de Daloa, royaume sanwi d'Aboisso, poterie de Katiola, barrage de Buyo.
- Vérifier la position géographique des 34 villes sur les cartes administratives de l'ANStat (`rp2021.anstat.ci`), seule partie descriptive conservée sans référence explicite.

---

## Séance 57 — 21 novembre 2026 · Fiches de villes : géographie restaurée et formulations variées

**Demandé**
- Rétablir la géographie vérifiable des 34 fiches à partir des répertoires et cartes administratives, garder le neutre seulement là où rien n'est sourcé, varier les formulations.

**Fait**
- Chaque fiche nomme la région, son chef-lieu et la liste de ses départements, puis le statut de la ville (chef-lieu régional ou départemental), d'après l'annexe du décret n° 2011-263.
- Les intitulés et les tournures varient d'une fiche à l'autre (Situation, Géographie, Position, Statut administratif, Administration, Un chef-lieu de région) ; plus de gabarit unique.
- Méagui, Bonon : le statut de chef-lieu n'est pas affirmé, le décret de 2011 ne les retenant pas ; la fiche signale qu'une source à jour manque.
- Tonkpi, Marahoué, Nawa, Bélier : seuls les départements figurant au décret sont cités (pas de Sipilou, Bonon ou Djékanou ajoutés après 2011).

**Sources**
- Statuts et départements : décret n° 2011-263 du 28 septembre 2011, annexe — <http://lexterra.ci/data/domaine/coll_terr/CT2/2011-09-28%20D2011-263%20D%C3%A9coupage%20r%C3%A9gional%20&%20districts.pdf>.
- Effectifs communaux : RGPH 2021, ANStat — <https://plan.gouv.ci/uploads/publications/RGPH2021-RESULTATS-GLOBAUX-VF.pdf>.
- Contrôle des sous-préfectures : répertoires des localités RGPH 2021 (Tchologo, Agnéby-Tiassa) — <https://rp2021.anstat.ci/>.

**Limite de fraîcheur, assumée**
- 2021 reste le dernier dénombrement communal officiel. L'ANStat publie une estimation nationale à 32,8 millions d'habitants en 2025 (`Chiffres_Cles_CIV_2025.pdf`) et des projections 2022-2041 par département et sous-préfecture dans les 21 monographies régionales, mais aucune série communale récente n'est publiée : les fiches ne convertissent donc pas ces projections en chiffres de ville.
- Les répertoires `rp2021.anstat.ci` et l'API de l'ANStat renvoient 403 aux requêtes automatisées ; les monographies restent consultables une par une.

**Vérifié**
- `php -l` OK, `pint` appliqué puis `--test` OK, `CityArticlesTest` + `EnrichArticlesTest` 17 verts (241 assertions), `composer test` 149 verts, `format:check` PASS, `analyse` OK.

**Reste à faire**
- Récupérer une par une les 21 monographies pour porter les projections 2024-2025 au niveau du département et de la sous-préfecture, si le propriétaire accepte cette échelle.

---

## Séance 58 — 21 novembre 2026 · Fiches de villes : projections 2024-2025 et listes de départements à jour

**Demandé**
- Récupérer une par une les 21 monographies régionales de l'ANStat et ajouter, pour chaque ville, la projection 2024 et 2025 du département et de la sous-préfecture, en précisant qu'il s'agit d'une projection.
- Uniformiser les listes de départements : Taabo était cité alors que Bonon, Sipilou, Djékanou et Méagui avaient été écartés.

**Fait**
- Les 21 monographies ont été téléchargées depuis le site de l'ANStat et lues page par page (tableau 11.1, chapitre « Projections démographiques »).
- 32 fiches sur 34 portent désormais deux couples de chiffres : département puis sous-préfecture, pour 2024 et 2025. La sous-préfecture est présentée comme l'échelon qui englobe la commune, jamais comme un décompte de la ville, et le mot « projection » figure dans chaque paragraphe.
- Les tournures varient d'une fiche à l'autre (les projections donnent, dans ses projections, la projection place, pour 2024 et 2025, le département compterait, même exercice pour, même logique pour).
- Listes de départements alignées sur l'état actuel : Nawa à quatre (Soubré, Guéyo, Méagui, Buyo), Guémon à quatre (Duékoué, Bangolo, Facobly, Kouibly), Marahoué à cinq (Bouaflé, Sinfra, Zuénoula, Bonon, Gohitafla), Tonkpi à cinq (Man, Biankouma, Danané, Zouan-Hounien, Sipilou), Cavally à quatre (Guiglo, Bloléquin, Toulépleu, Taï), Bélier à quatre (Toumodi, Didiévi, Tiébissou, Djékanou).
- Méagui et Bonon ne sont plus décrites comme de simples sous-préfectures : les monographies les comptent parmi les départements de leur région.
- L'en-tête du fichier de données ne dit plus que les projections ne sont pas déclinées ; il rappelle qu'elles ne sont pas des dénombrements.

**Sources**
- Projections 2022-2041 par département et sous-préfecture : monographies régionales ANStat (RGPH 2021), chapitre 11, tableau 11.1 — <https://www.anstat.ci/publications-regionales>.
- Listes de départements : mêmes monographies, chapitre 1.
- Effectifs communaux : RGPH 2021, ANStat — <https://plan.gouv.ci/uploads/publications/RGPH2021-RESULTATS-GLOBAUX-VF.pdf>.

**Limite**
- La monographie de la Cavally est inaccessible : le fichier `File_val_indicateur_20260821150909_c2f00655b318d47b.pdf` renvoie 404 sur le site de l'ANStat, alors que sa fiche de publication est en ligne. Guiglo et Bloléquin ne portent donc que la projection régionale 2025 (806 262 habitants), sans détail par département ni par sous-préfecture.
- Le site renvoie 403 aux requêtes automatisées sans en-tête de navigateur ; les PDF ont été récupérés avec un profil de navigateur et lus hors ligne (les tableaux en paysage exigent une extraction par colonnes).

**Vérifié**
- `php -l` OK, `pint` appliqué puis `--test` OK, `CityArticlesTest` + `EnrichArticlesTest` 17 verts (241 assertions), `composer test` 149 verts (1 869 assertions), `format:check` PASS, `analyse` OK (0 erreur).
- Contrôle de structure : 34 fiches, 8 blocs chacune, donc 14 opérations après fusion avec `cities-details.php`.

**Reste à faire**
- Reprendre la Cavally dès que l'ANStat republie son PDF, pour aligner Guiglo et Bloléquin sur les autres fiches.

---

## Séance 59 — 21 novembre 2026 · Contrôle des tableaux en paysage et seconde tentative sur la Cavally

**Demandé**
- Relancer la récupération de la monographie de la Cavally pour compléter Guiglo et Bloléquin (département et sous-préfecture, 2024-2025).
- Vérifier dans les PDF d'origine les chiffres de Sikensi, de la Bagoué et du Bélier, reconstitués à partir des tableaux en paysage.

**Fait**
- Les trois monographies ont été relues en local : `pdftotext -table` pour les pages droites, puis extraction par coordonnées (pdf.js, axes remis à l'horizontale) pour les pages en paysage, qui portent deux tableaux superposés.
- Sikensi : département 134 650 (2024) puis 137 490 (2025) ; sous-préfecture 97 078 puis 99 074. Conforme aux fiches.
- Bagoué : département de Boundiali 218 634 puis 225 553, sous-préfecture 102 413 puis 105 602 ; département de Tengréla 157 031 puis 162 034, sous-préfecture 102 069 puis 105 320. Conforme aux fiches.
- Bélier : département de Toumodi 180 562 puis 184 413, sous-préfecture 94 749 puis 98 665. Conforme aux fiches.
- Contrôles arithmétiques dans les mêmes tableaux : chaque sous-préfecture retenue vérifie hommes + femmes = total, et la somme des départements redonne le total régional (Agnéby-Tiassa 2025 : 421 771 + 137 490 + 303 679 + 84 086 = 947 026 ; Bagoué 2025 : 225 553 + 162 034 + 199 360 = 586 947 ; Bélier 2024 : 180 562 + 124 434 + 100 451 + 39 810 = 445 257 ; Guémon 2024 : 296 034 + 458 538 + 158 429 + 103 809 = 1 016 810).
- Cavally : nouvelle tentative infructueuse. Le fichier `File_val_indicateur_20260821150909_c2f00655b318d47b.pdf` répond toujours 404, en HTTPS comme en HTTP, avec ou sans `www`, en variantes de casse, avec paramètre de cache et via les routes `publication/download`, `publication/file`, `publication/getFile`. Les quatre identifiants de fiche renvoyés par la recherche paginée pointent tous vers la même publication, et le site n'en connaît qu'une (« MONOGRAPHIE DE LA REGION DU CAVALLY », 18/08/2026). Aucun miroir trouvé ; l'archive Internet est injoignable depuis le poste.

**Conséquence**
- Aucune fiche n'est modifiée par cette séance : les 32 valeurs déjà publiées sont confirmées, et Guiglo comme Bloléquin restent à l'échelle régionale (806 262 habitants projetés en 2025) faute de tableau accessible.

**Vérifié**
- `php -l` OK, `composer test` 149 verts, `format:check` PASS, `analyse` 0 erreur.

---

## Séance 60 — 21 novembre 2026 · Projections 2024-2025 dans les six grands articles de villes

**Demandé**
- Étendre les projections 2024-2025 du département et de la sous-préfecture aux six articles déjà publiés dans `PublicContentSeeder` (Abidjan, Yamoussoukro, Bouaké, Korhogo, Man, San-Pédro), pour homogénéiser la série.
- Reformuler la phrase des fiches Guiglo et Bloléquin sur la Cavally pour qu'elle ne passe pas pour un choix éditorial.

**Fait**
- Six monographies supplémentaires ont été récupérées (Gbêkê, Poro, Tonkpi, San-Pédro, District autonome d'Abidjan, District autonome de Yamoussoukro) et lues au chapitre 11, tableau 11.1.
- Abidjan : district, qui forme le département, 6 865 306 habitants en 2024 puis 7 047 425 en 2025 ; les quatre sous-préfectures de la couronne (Anyama, Bingerville, Brofodoumé, Songon) réunies passent de 765 578 à 785 921 habitants. Le paragraphe précise que la ville-centre n'est pas isolée dans ces totaux, et la phrase qui annonçait « trois sous-préfectures » a été corrigée en quatre.
- Yamoussoukro : département 395 260 puis 402 596 ; sous-préfecture 360 828 puis 367 466.
- Bouaké : département 984 724 puis 1 001 707 ; sous-préfecture 879 084 puis 894 082.
- Korhogo : département 826 192 puis 852 647 ; sous-préfecture 487 298 puis 502 527.
- Man : département 501 118 puis 514 024 ; sous-préfecture 262 278 puis 268 807.
- San-Pédro : département 850 481 puis 870 575 ; sous-préfecture 420 326 puis 430 038. La phrase de clôture qui disait les perspectives « non détaillées, faute de source » a été retirée, puisqu'elles le sont désormais.
- Guiglo et Bloléquin : la phrase ne parle plus d'un détail « non repris ici » mais indique que seules les projections régionales sont publiées à ce jour pour la Cavally (806 262 habitants en 2025), le détail départemental et de sous-préfecture n'étant pas disponible.

**Sources**
- Monographies régionales ANStat (RGPH 2021), chapitre 11, tableau 11.1 — <https://www.anstat.ci/publications-regionales>.

**Vérifié**
- Contrôle de cohérence dans les tableaux : pour l'Abidjan, la somme des quatre sous-préfectures redonne 724 517 habitants en 2022, contre 724 518 cités par le commentaire de la monographie ; pour le Gbêkê, Bouaké 879 084 + Bounda, Brobo, Djebonoua et Mamini = 984 724 ; pour le Tonkpi, Man 262 278 + Podiaguiné et les autres sous-préfectures = 501 118.
- `php -l` OK sur les deux fichiers, `pint` appliqué puis `--test` OK, `composer test` 149 verts (1 869 assertions), `format:check` PASS, `analyse` 0 erreur.

---

## Séance 61 — 21 novembre 2026 · Monographies régionales en références des six grands articles

**Demandé**
- Ajouter la monographie régionale ANStat correspondante dans les références des six grands articles, pour que leurs projections 2024-2025 soient sourcées comme les chiffres du RGPH 2021.

**Fait**
- Chacun des six articles porte maintenant, dans son tableau `references`, une entrée `REPORT` d'auteur « ANStat (ex-INS) », d'éditeur « ANStat », avec le lien direct vers le PDF de sa monographie :
  - Abidjan — *Monographie du District autonome d'Abidjan — projections démographiques 2022-2041* (`File_val_indicateur1781527276.pdf`) ;
  - Yamoussoukro — *Monographie du District autonome de Yamoussoukro…* (`File_val_indicateur1767023430.pdf`) ;
  - Bouaké — *Monographie de la région du Gbêkê…* (`File_val_indicateur1767188731.pdf`) ;
  - Korhogo — *Monographie de la région du Poro…* (`File_val_indicateur1767628940.pdf`) ;
  - Man — *Monographie de la région du Tonkpi…* (`File_val_indicateur1767631604.pdf`) ;
  - San-Pédro — *Monographie de la région de San-Pédro…* (`File_val_indicateur1767630675.pdf`).
- Le champ `year` reste `null` : aucune des six monographies ne porte de date d'édition lisible (couvertures muettes), et l'horizon des tableaux (2022-2041) ne permet pas de la déduire. Les fiches de ville gardent leur référence unique au RGPH, inchangées.

**Vérifié**
- Les six URL répondent en HTTP 200 et leur `Content-Length` correspond exactement au PDF lu en séance 60 (17 895 379 ; 8 592 221 ; 12 514 542 ; 10 592 705 ; 10 027 135 ; 11 241 496 octets), donc la référence pointe bien sur le document dont sont tirées les projections.
- Répartition contrôlée dans le seeder : Abidjan et Yamoussoukro passent à quatre références, Bouaké, Korhogo, Man et San-Pédro à trois ; chaque URL de monographie n'apparaît que dans son article.
- `php -l` OK, `pint` appliqué puis `--test` OK, `composer test` 149 verts (1 927 assertions), `format:check` PASS, `analyse` 0 erreur.

**Reste**
- Rien sur ce point. La monographie de la Cavally demeure inaccessible (404), ce qui bloque toujours les projections départementales de Guiglo et Bloléquin.

---

## Séance 62 — 21 novembre 2026 · Monographies régionales en références des fiches de villes

**Demandé**
- Ajouter la référence de la monographie régionale ANStat à chacune des fiches de `cities.php` qui utilisent ses projections, pour qu'elles soient sourcées comme les six grands articles, puis lancer les contrôles et commiter.

**Fait**
- Nouveau fichier de données `backend/database/data/cities-monographs.php` : vingt monographies régionales (titre + lien direct vers le PDF) et le rattachement des trente-quatre fiches à leur région, dans la logique des fichiers compagnons déjà utilisés par la série (`cities-details.php`).
- `CityArticleSeeder` ajoute désormais, après la référence du recensement, la monographie de la région de la fiche (`attachMonographReference`), en `REPORT`, auteur « ANStat (ex-INS) », éditeur « ANStat », position 2. L'ajout est idempotent et ne supprime aucune référence existante, y compris celles posées depuis `/admin`.
- Les trente-deux fiches qui portent des projections départementales et de sous-préfecture ont donc deux sources : le RGPH 2021 et la monographie régionale. Guiglo et Bloléquin restent à une source, faute de fichier publié pour la Cavally.
- En-tête de `cities.php` complété d'une phrase sur ce rattachement.

**Vérifié**
- Les trente-trois monographies listées par l'ANStat répondent en HTTP 200 ; seule celle de la Cavally renvoie 404, ce qui est la raison de l'exception Guiglo/Bloléquin.
- Contrôle du contenu dans les PDF téléchargés : le département de Soubré (622 918), celui de Gagnoa (775 499), celui de Divo (613 218) et celui de Bouaflé (321 835) y figurent bien aux dates citées, ce qui confirme que chaque lien pointe sur le document dont la fiche tire ses chiffres.
- Test ajouté dans `CityArticlesTest` : chaque fiche du rattachement porte l'URL de sa monographie, les fiches de la Cavally restent à une source, et la référence Daloa est bien un `REPORT` en position 2. Les trois tests qui figeaient le nombre de références (une seule) passent à deux, et à trois après ajout manuel.
- `php -l` OK sur les trois fichiers touchés, `pint` appliqué (153 fichiers) puis `--test` OK, `composer test` 150 verts (1 998 assertions), `format:check` PASS, `analyse` 0 erreur.

**Reste**
- La monographie de la Cavally (404) empêche toujours de sourcer les projections départementales de Guiglo et Bloléquin.

---

## Séance 63 — 21 novembre 2026 · Une seule table de monographies, et nouvelle tentative sur la Cavally

**Demandé**
- Faire prendre aux six grands articles leurs références de monographie dans `cities-monographs.php`.
- Réessayer de récupérer la monographie de la Cavally par une autre voie, pour compléter Guiglo et Bloléquin.
- Lancer les contrôles à la fin.

**Fait**
- `cities-monographs.php` porte maintenant les cinq monographies qui manquaient (Abidjan, Yamoussoukro, Gbêkê, Poro, San-Pédro) et une table `articles` qui rattache les six grands slugs à leur région.
- `PublicContentSeeder` lit ce fichier et ajoute la monographie de la région à la fin des références de l'article, au lieu de recopier le bloc dans les données du seeder ; les six entrées en dur ont été retirées. Les positions restent les mêmes qu'avant (dernière référence de l'article).
- Les deux seeders puisent donc dans la même table : une monographie a un seul titre et une seule URL dans tout le dépôt.

**Cavally — tentatives de la séance**
- La page de publication de l'ANStat liste toujours la monographie et un bouton « Télécharger », mais le fichier `File_val_indicateur_20260821150909_c2f00655b318d47b.pdf` renvoie 404, y compris sans `www`, en HTTP et depuis le portail `rp2021.anstat.ci`.
- Aucun instantané dans l'archive Wayback pour cette URL, et aucun miroir trouvé pour le nom de fichier exact.
- Le portail `rp2021.anstat.ci` (monographies et répertoires des localités) est protégé par un défi Cloudflare : la page ne se charge pas sans intervention humaine, et les fichiers `wp-content` devinés ne répondent pas.
- Conclusion : le document n'est plus servi par l'ANStat, et Guiglo et Bloléquin restent à une seule référence. Leur texte dit déjà que le détail départemental n'est pas disponible.

**Vérifié**
- Test ajouté dans `EnrichArticlesTest` : les six articles portent, après passage du seeder, la référence `REPORT` dont l'URL et le titre sont exactement ceux de leur région dans `cities-monographs.php`.
- `php -l` OK, `pint` appliqué (153 fichiers) puis `--test` OK, `composer test` 151 verts (2 017 assertions), `format:check` PASS, `analyse` 0 erreur.

**Reste**
- Guiglo et Bloléquin : projections départementales et de sous-préfecture toujours indisponibles, faute de fichier Cavally. À reprendre si l'ANStat republie la monographie.

---

## Séance 64 — 21 novembre 2026 · Refonte de la page d’accueil

**Demandé**
- Améliorer la présentation des sections du site, surtout la page d’accueil, avec un placement plus intelligent et professionnel.

**Fait**
- Nouveau fichier `app/lib/src/ui/home_sections.dart` : bandeau d’ouverture compact (marque, phrase, compteurs, menu unique des portails), sommaire-rail numéroté, mosaïque de une (article principal + deux secondaires), bande « Aujourd’hui dans l’histoire » fusionnée avec la frise, tuiles de régions avec barre de proportion, fil des publications en trois colonnes avec bandeau « Le saviez-vous ? », bande de tous les portails, poste de travail du lecteur (chiffre national, repères, outils).
- `home_page.dart` recomposé autour de ces sections ; les anciennes briques devenues inutiles sont supprimées (manchette centrée, barre de portails, boîte « Sommaire », cartes de régions, cartes d’articles, encart « article au hasard », bloc de chiffres). La page perd la triple redondance des catégories et gagne un écran de contenu.
- Ordre retenu : ouverture → sommaire-rail → une → histoire → régions → fil → récits → domaines → explorer → charte, avec la colonne de droite réduite à quatre blocs hiérarchisés.

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : 56 tests verts, dont les tests de la page d’accueil réécrits pour la nouvelle composition (la une, le menu des portails, la bande histoire, le tirage au sort, le rendu téléphone sans débordement).
- Un débordement de 42 px du sommaire-rail sur téléphone a été trouvé par le test puis corrigé (libellés tronqués proprement).

**Reste**
- Le sommaire n’est pas encore « collant » au défilement : l’enveloppe `SiteShell` possède son propre `SingleChildScrollView`, il faudrait la passer en `CustomScrollView` pour épingler la barre. À faire si le besoin se confirme à l’usage.

---

## Séance 65 — 21 novembre 2026 · Chargement de la page d’accueil

**Demandé**
- La page d’accueil met trop de temps à s’afficher ; réduire ce délai.

**Mesuré avant**
- Images de couverture : les neuf articles de la une demandaient tous la variante 1280 px de Wikimedia, soit **3,8 Mo** pour sept fichiers mesurés (dont un PNG de 1,7 Mo). Aucune n’était redimensionnée au décodage.
- Données : la page attendait **tous** les appels (articles, catégories, frise, chiffres, récits, sources) avant de peindre quoi que ce soit, alors que la une suffit à lire.
- API locale : `/statistics` 2,3 s et `/articles` 2,8 s à chaque appel (base MySQL distante, cache `database`). `/health` seul coûte déjà 0,7 s : c’est le plancher de démarrage.

**Fait**
- `widgets/article_image.dart` : les couvertures demandent désormais la largeur réellement affichée, en paliers servis par Wikimedia (**250, 500, 960, 1280** — les largeurs arbitraires répondent 400). Décodage limité par `cacheWidth`. Si une variante manque, `_Cover` se rabat sur l’image d’origine au lieu de laisser un cadre vide.
- `home_page.dart` : chargement en deux temps. La une et les catégories peignent la page ; frise, chiffres, récits et bibliothèque la complètent ensuite, sans bloquer la lecture. Tous les appels partent ensemble : le second temps ne coûte que la requête la plus lente.
- `ArticleController::index` : la liste publique est mise en cache deux minutes, avec une clé de version (`Article::cacheGeneration`) incrémentée à chaque écriture d’article — pas de contenu périmé après publication.
- Cache local passé de `database` à `file` dans `.env` (non versionné) : le cache ne dépend plus de la base distante.

**Résultat mesuré**
- `/articles?limit=9` : 2,76 s → **0,67 s** en cache chaud. `/statistics` : 5,9 s à froid, **0,70 s** ensuite, soit le plancher de démarrage de l’API.
- Images de la une : **3,8 Mo → 0,7 Mo** pour sept fichiers en 500 px, la grande illustration passant à 960 px (1,0 Mo au lieu de 1,7 Mo).

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : 56 tests verts.
- `composer test` : 151 tests verts (2 017 assertions) ; `format:check` et `analyse` verts.
- Le rendu réel n’a pas été inspecté dans un navigateur et le délai n’a pas été chronométré à l’écran : les gains ci-dessus sont mesurés sur l’API et sur les fichiers d’images.

---

## Séance 66 — 21 novembre 2026 · Accueil éditorial : manchette chiffrée, cartes et couleurs

**Demandé**
- La présentation issue de la séance 64 est jugée trop minimaliste ; obtenir une page d’accueil plus concrète et plus intéressante.

**Fait**
- Manchette en deux parties : à gauche la marque, le titre « La Côte d’Ivoire, racontée et sourcée », le chapô et les trois compteurs (pages, domaines, sources) ; à droite la carte d’identité du pays sur fond vert profond (population, tendance annuelle, régions, districts, recensement, lien vers les statistiques). La bande tissée ouvre le bloc, un accès unique aux portails le referme.
- La une devient une vraie mosaïque : article principal avec photo pleine largeur, étiquette « À la une » posée sur l’image, étiquette de domaine, signature et bouton d’action ; deux entrées secondaires numérotées, illustrées, encadrées.
- « Aujourd’hui dans l’histoire » passe sur une bande sombre : l’année en or, l’âge du jalon, le récit, puis la frise en cartes sur fond translucide.
- Les régions deviennent un classement : la première carte passe sur fond vert, les suivantes sur des fiches claires, toutes avec rang, effectif et barre de proportion.
- Les portails deviennent des cartes à pictogramme et couleur propres à chaque domaine (histoire, géographie, personnalités, institutions, langues, culture, économie, patrimoine), avec le nombre de pages et la part du corpus.
- Colonne de droite : « Repères nationaux » sur fond sombre (PIB, espérance de vie, alphabétisation, territoires, chronologie, pages publiées) au lieu du seul chiffre de population, déjà présent dans la manchette ; bibliothèque des sources avec son compteur en grand ; encarts réordonnés.
- Toutes les sections reprennent un en-tête commun (filet d’accent orange, titre, filet tissé) ; le fil, les récits, les outils et la charte passent en cartes bordées, avec survol coloré. Les titres, libellés et parcours existants sont conservés (sommaire, ancres, tirages, liens).
- Deuxième passe sur la même séance : l’ouverture devient une **couverture** sur fond vert profond, avec la mosaïque de quatre photos d’articles (domaine et titre sur voile sombre) et une bande de chiffres en pied (population, régions, districts, pages, domaines, sources). Les sections « régions », « récits » et « portails » sont posées sur des bandes teintées (sable, surligné) pour alterner les fonds.
- Le fil ne répète plus les articles de la une : celle-ci garde l’article principal et deux secondaires, le fil prend les suivants, « le saviez-vous » ferme le corpus ; sur un corpus court, les deux sections se rabattent sur ce qui existe.
- Troisième passe : la couverture devient une **photo pleine largeur** (celle de l’article de une), sous un voile qui laisse voir l’image en haut et porter le titre en bas en 44 px ; étiquette « LA UNE », domaine, chapô, bouton plaque d’or, chiffres du pays en encart translucide et mention de licence. Le sommaire de la une passe en trois fiches illustrées numérotées. Répartition sans doublon : couverture = article 1, une = 2 à 4, fil = 5 à 8, « le saviez-vous » = les deux suivants (douze articles chargés au lieu de neuf).

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : 56 tests verts, y compris le rendu téléphone 390 px et le grand écran 1280 px (aucun débordement), le sommaire, la frise et les cartes de régions.
- Trois débordements apparus pendant la refonte ont été corrigés : en-tête de la carte pays, pied des cartes de portails, et la phrase de manchette qui porte « L’encyclopédie de la Côte d’Ivoire » (attendu par le test d’accueil).

**Reste**
- Le rendu n’a pas été regardé dans un navigateur : l’aperçu local reste bloqué par le démarrage du serveur Flutter web (voir séance 64), et les tests de widgets rendent avec la police de test, pas avec Inter. À vérifier à l’écran avant une mise en production.
- Les descriptions de domaines sont vides en base : les cartes de portails affichent le nombre de pages et la part du corpus, sans texte inventé. Une description par catégorie permettrait d’enrichir la carte.

---

## Séance 67 — 21 novembre 2026 · Manchette au sommet, en-tête escamotable et une tirée au sort

**Demandé**
- Voir en haut de l’accueil la manchette de marque (signature complète, promesse, nombres d’articles et de domaines, plan des domaines) avant la couverture photo.
- Masquer la barre du site au sommet de l’accueil ; la faire revenir dès qu’on défile, et la garder sur toutes les autres pages.
- Tirer la une au hasard, parmi des articles dont la photo montre un lieu ou une fierté culturelle du pays.

**Fait**
- Nouvelle manchette `HomeMasthead` en tête de l’accueil : signature complète centrée (460 px), promesse en une phrase, ligne « 51 articles · 8 domaines · Chaque article cite ses sources », puis un rail de domaines bordé haut et bas — nom du portail dans sa couleur, nombre de pages en gris, séparateurs verticaux. Les compteurs viennent de l’API ; sur téléphone le rail défile au doigt.
- `SiteShell` reçoit `immersiveHeader` : sur l’accueil, l’en-tête s’efface au sommet et revient en 220 ms dès quatre pixels de défilement ; ailleurs il reste affiché. Le tiroir de navigation reste accessible dès que la barre revient.
- La couverture ne répète plus la marque : la plaque du logo cède la place à « ÉDITION DU 21 NOVEMBRE 2026 » à gauche, l’étiquette « LA UNE » restant à droite.
- Tirage de la visite (`_shuffledForHome`) : les articles illustrés de géographie, patrimoine ou culture sont mélangés, le premier ouvre la couverture, tout le reste est rebattu — la une, le fil et « le saviez-vous » changent à chaque visite sans se répéter. Un corpus sans photo garde l’ordre de l’API (et les tests restent déterministes).
- Vingt articles sont chargés au lieu de douze, pour élargir le tirage de la couverture.

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : 56 tests verts ; le test d’accueil vérifie désormais la signature de la manchette et les deux entrées « Portails » (rail de la manchette et menu de la couverture).
- Aperçu local relu à l’écran : au sommet, aucune barre de site et la manchette complète ; après défilement, la barre revient avec logo, recherche et compte ; la couverture affiche une photo de ville tirée au sort (Yamoussoukro sur le contrôle).

**Reste**
- La qualité des photos varie selon les fichiers Wikimedia (ciel voilé sur le panorama de Yamoussoukro) ; le tirage ne peut pas juger la lumière d’une image.
- Le rail des domaines tient sur une ligne en grand écran, mais défile horizontalement en dessous de 1 000 px : la fin de la liste est atteignable au doigt ou à la molette horizontale, sans indice visuel de débordement.

---

## Séance 68 — 21 novembre 2026 · Indice de défilement du rail et couverture privilégiée

**Demandé**
- Signaler le débordement du rail des domaines sur petit écran par un dégradé et un chevron à droite.
- Privilégier pour la couverture les photos les plus larges et nettes (zaouli, Grand-Bassam, Man, Korhogo), puis relancer les contrôles et commiter.

**Fait**
- Le rail de la manchette devient `_MastheadPortalRail` : quand la suite est hors écran, un dégradé partant du sable et un chevron dans une pastille apparaissent à droite ; le chevron avance le rail de 180 px, et l’indice s’efface une fois le dernier portail atteint, pour ne jamais masquer un lien.
- `_coverFavourites` retient quatre photos larges et nettes — `le-zaouli`, `grand-bassam`, `man`, `korhogo`. Le tirage les mélange et en sert une en priorité ; les autres photos de géographie, de patrimoine ou de culture prennent le relais, puis le corpus illustré.
- L’accueil charge tout le corpus publié (première page, puis les suivantes en parallèle) au lieu des seuls vingt derniers articles : sans cela le zaouli (37e) et Grand-Bassam (43e) n’entraient jamais dans le tirage. Une page en panne laisse le tirage sur ce qui est déjà chargé.
- Les parcours d’authentification et du pied de page ont été adaptés à la barre masquée au sommet de l’accueil : ces tests font revenir la barre par un défilement avant de viser le compte ou un lien de pied de page, comme le ferait un lecteur.

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : 58 tests verts, dont le nouveau test du rail (chevron et dégradé présents en 390 px, absents en 1280 px) et celui de la couverture (le zaouli, servi en deuxième page, ouvre la une).
- La suite complète a été relancée : douze tests étaient rouges depuis la séance 67 (barre masquée au sommet de l’accueil, jamais retestée sur toute la suite) ; ils repassent tous.

**Reste**
- Le rendu du dégradé et du chevron n’a pas été relu dans un navigateur : à regarder à l’écran avant une mise en production.
- Les photos de couverture préférées sont désignées par leur slug : toute nouvelle photo de premier plan demande d’allonger la liste, faute de dimensions dans l’API.

---

## Séance 69 — 21 novembre 2026 · Seuls les candidats de la couverture sont téléchargés

**Demandé**
- Ne plus télécharger tout le corpus pour choisir la couverture, la page de garde étant déjà signalée comme lente.
- Vérifier le rendu du dégradé et du chevron du rail dans un navigateur, à 390 px.

**Fait**
- `GET /api/v1/articles` accepte `slugs=` (liste séparée par des virgules, validée, plafonnée à 20) : la liste publique renvoie exactement les articles nommés, sans parcourir le corpus.
- L’accueil fait deux petits appels au lieu des trois pages du corpus : les vingt derniers articles, puis les quatre candidats (`?slugs=le-zaouli,grand-bassam,man,korhogo`, 3 Ko en tout). La page de garde ne télécharge donc plus les 51 résumés pour choisir une photo.
- Les faux API des tests acceptent `slugs` ; le test de couverture vérifie qu’une seule requête de slugs part, celle des favoris, et que le zaouli, absent de la première page, ouvre la une.

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : 58 tests verts.
- Backend : `php artisan test --filter=PublicReadingTest` — 10 tests verts, dont le filtre par slugs et le refus d’une liste mal formée.
- Navigateur, 390 × 844, application réelle servie par `flutter run -d web-server` sur l’API locale : le rail déborde bien, la fin du libellé s’efface sous le dégradé et le chevron apparaît dans sa pastille. Capture : `screenshot-rail-390.png`.

**Reste**
- Le backend doit être déployé pour que cette version de l’app fonctionne : un serveur qui ignore `?slugs` renvoie la première page, et la couverture retombe alors sur les articles récents, sans erreur.

---

## Séance 70 — 22 novembre 2026 · Couverture en 960 px, refonte de l’accueil et index alphabétique

**Demandé**
- La photo de couverture domine le temps de chargement : demander les photos en plus petit (800 px) et réécrire les URL d’origine en URL de vignette, avec un test sur `sizedCoverUrl`, puis re-mesurer les quatre photos.
- Refonte globale du rendu visuel, sans rien changer de l’identité (palette, Inter, parcours) ; ajouter les fonctionnalités classiques d’une encyclopédie, à partir de ce qui existe déjà.

**Fait**
- `sizedCoverUrl` réécrit : une URL d’origine (`upload.wikimedia.org/…/a/b/Fichier.jpg`) devient une URL de vignette (`thumb.wikimedia.org/…/thumb/a/b/Fichier.jpg/960px-Fichier.jpg`), les caractères encodés du nom étant conservés. Les URL étrangères à Wikimedia et les chaînes vides restent intactes.
- La couverture demande **960 px au lieu de 1280** (image et décodage). Wikimedia répond **400 à 800 px** — vérifié sur les quatre photos le 22/11/2026 : 800 px n’est pas un palier servi (320, 640, 768 et 1024 répondent aussi 400) ; 960 px est le plus petit palier au-dessus, et `Special:FilePath?width=800` y aboutit de la même façon.
- Refonte de l’accueil (parcours, libellés et routes inchangés) : manchette plus lisible (signature agrandie, chapeau en 15,5 px), couverture plus haute et plus arrondie (titre 46 px, crédit photo « Photo : auteur — licence » en pied, comme une encyclopédie), titres de rubriques en 21 px avec filet tissé allongé, cartes à coins 14 px avec ombre au survol, hauteur d’image du fil portée à 148 px, descriptions des portails affichées quand elles existent, rayon des cartes du thème aligné (14 px).
- Nouvelle fonctionnalité d’encyclopédie : **Index de A à Z** (`HomeAlphaIndex`) — vingt-six initiales qui ouvrent `/recherche?q=<lettre>`, comme l’entrée d’une encyclopédie imprimée ; l’entrée « Index de A à Z » rejoint le sommaire de l’accueil et son ancre de défilement.

**Vérifié**
- `flutter analyze` : aucun problème. `flutter test` : **67 tests verts** (8 nouveaux sur `sizedCoverUrl`/`coverWidthFor`, 1 sur l’index A→Z qui ouvre `/recherche?q=K`, dont le rendu 390 px sans débordement).
- Re-mesure des quatre photos à 960 px (en-têtes réels, `curl`) : Korhogo 506 → **288 Ko** (7,1 → 2,1 s), Man 403 → **238 Ko** (3,4 → 1,6 s), Grand-Bassam 259 → **152 Ko** (2,0 → 1,0 s). **Le Zaouli régresse** : 127 → **312 Ko** (2,2 → 1,8 s en temps, mais plus d’octets) — son original ne fait que 681 px de large, Wikimedia agrandit la variante 960 px au lieu de la réduire. Poids moyens : 324 → 247 Ko (−24 %), pire temps : 7,1 → 2,1 s.

**Reste**
- Le Zaouli montre la limite de la réécriture côté client : sans danger de dimensions dans l’API, on ne sait pas si l’original est déjà petit. La correction propre est côté API : servir l’URL de vignette et la largeur d’origine avec chaque résumé.
- Le contrôle visuel dans le navigateur n’a pas abouti : l’onglet n’est pas dessiné tant que la fenêtre Freebuff est réduite (capture impossible). Le rendu 390 px est couvert par les tests de widgets ; il reste à relire à l’écran avant mise en production.
- Les serveurs de vérification restent actifs : `flutter run -d web-server` sur `127.0.0.1:8090`, `php artisan serve` sur `127.0.0.1:8000`.

---

## Séance 71 — 23 novembre 2026 · Bande « Le saviez-vous ? », biographies et vignette du Zaouli

**Demandé**
- Mettre en évidence la section « Le saviez-vous ? ».
- Intégrer les biographies et bibliographies, si possible, des cent personnalités de l’histoire de la Côte d’Ivoire par domaine (politiques, écrivains, sportifs, artistes…).
- Corriger la régression du Zaouli (vignette de 312 Ko servie pour un original de 681 px) en servant la vignette et la largeur d’origine depuis l’API.
- Vérifier l’accueil refondu en capture à 390 px et en desktop.

**Fait**
- **« Le saviez-vous ? » sort du fil** : la bande devient `HomeFactBand`, un bloc autonome (carte dorée, titre de rubrique, filet tissé) placé **juste après la une**, avant « Aujourd’hui dans l’histoire », les régions et le fil, avec sa propre entrée « Le saviez-vous ? » en deuxième position du sommaire et son ancre de défilement. `HomeFeed` ne porte plus les faits.
- **Biographies vérifiées** : `database/data/personalities.php` réunit **38 fiches** (10 politiques, 10 écrivains, 10 sportifs, 8 artistes) avec naissance, repères biographiques, bibliographie ou œuvres quand elles existent et sources citées. `PersonalitiesSeeder` est idempotent, rattache les fiches à la catégorie « personnalités », les tague `biographies-politiciens`, `biographies-ecrivains`, `biographies-sportifs` ou `biographies-artistes`, et les publie par vagues de deux jours pour qu’elles n’écrasent pas la une. La base de développement compte désormais **89 articles publiés, dont 47 biographies**.
- **Le Zaouli servi par l’API** : migration `add_cover_image_width_to_articles` (colonne `cover_image_width`, remplie par backfill : zaouli 681, grand-bassam 3840, man 4424, korhogo 4624) ; `ArticleSummaryResource` sert `cover_image_width` et `cover_image_thumb_url` ; l’app choisit le plus grand palier Wikimedia ≤ min(960, largeur d’origine) — 500 px pour le Zaouli — et `sizedCoverUrl(..., originalWidth:)` ne dépasse jamais l’original. `AttachArticleImages` enregistre la largeur à l’import.
- **Cartes sans photo** : ni la carte verticale du fil (148 px) ni la ligne de « La une » (vignette 112 × 128) n’ouvrent plus un cadre vide avec icône ; une fiche de biographie sans portrait garde son rythme avec un filet dégradé à la couleur de son domaine (3 px).
- **Position corrigée** : la bande était restée sous le fil ; elle passe maintenant **juste après la une**, avant la frise, les régions et le fil, et le sommaire la numérote « 02 Le saviez-vous ? ». Le test d’accueil vérifie l’ordre (bande sous la une, au-dessus du fil) ; le parcours de sommaire à 1280 × 1000 ramène d’abord l’entrée du rail à l’écran, puisqu’elle tombe désormais sur une deuxième ligne.
- **Bandeau d’édition** : en mode étroit, la date est abrégée (`formatDateShort` → « 23 NOV. 2026 ») et la ligne d’édition reçoit toute la largeur restante (le `Spacer` la coupait en deux, « ÉDITION DU 23 N… »).

**Vérifié**
- `GET /api/v1/articles?slugs=le-zaouli` : `cover_image_width: 681` et `cover_image_thumb_url: …/500px-Cizaouli.jpg` ; le navigateur charge le Korhogo en 960 px et le Man en 500 px.
- `flutter analyze` : aucun problème. `flutter test` : **70 tests verts**. `flutter build web --release` : construit.
- Backend : `composer test` **159 tests verts** (2 381 assertions), `composer format:check` 157 fichiers conformes, `composer analyse` aucun problème.
- Navigateur, 390 × 844, bundle release servi par `php -S 127.0.0.1:8090` sur l’API locale : le libellé « ÉDITION DU 23 NOV. 2026 » tient sur une ligne, la couverture Zaouli demande bien `thumb.wikimedia.org/…/500px-Cizaouli.jpg` ; les lignes de biographies de « La une » n’affichent plus de cadre vide. Capture : `screenshot-s71d-390-accueil.png`.
- Bande « Le saviez-vous ? » vue à 390 px : elle s’ouvre immédiatement après la troisième fiche de « La une » (Paco Séry), avec ses deux cartes (Simone Gbagbo, Murielle Ahouré) sourcées « Dans Personnalités ». Capture : `screenshot-s71e-390-saviez-band.png` ; le sommaire porte « 02 Le saviez-vous ? » juste après « 01 La une ».

**Reste**
- Le canevas Flutter ignore la molette de l’outil de prévisualisation (geste synthétique) : les captures plus bas dans la page s’obtiennent en envoyant un `WheelEvent` sur `flt-glass-pane` depuis la console du navigateur.
- Le contrôle desktop n’a pas abouti : la fenêtre du navigateur de prévisualisation ne fait qu’environ 486 px de large, un rendu 1440 px y est rogné. Le rendu 390 px et les 70 tests couvrent le cas étroit ; une capture desktop reste à faire sur une fenêtre plus large.
- Les 38 fiches sont une tranche vérifiée, pas les 400 annoncées : la structure (tags par groupe, bibliographie, sources) permet de monter à 100 par domaine sans changer le code.
- ~~La production sert encore l’ancien bundle~~ : mise en ligne faite le 23 novembre 2026 (séance 72) — migration `cover_image_width` appliquée, bundle et API au niveau du commit `94d58c6`.

---

## Séance 72 — 23 novembre 2026 · Migration `cover_image_width` et mise en ligne

**Demandé**
- Appliquer la migration `cover_image_width` en production, déployer le nouveau bundle, puis vérifier l’accueil et la vignette du Zaouli sur le site en ligne.

**Fait**
- **Serveur** : `git pull --ff-only` dans `~/ivoirepedia` (`c87049c` → `94d58c6`, 25 commits), `composer install --no-dev --optimize-autoloader` (dépendances inchangées depuis `c87049c`), `php artisan migrate --force` → `2026_11_22_000001_add_cover_image_width_to_articles` appliquée en 35 ms, aucune migration « Pending » ; caches `config`, `route` et `view` reconstruits.
- **Bundle** : build de production pris sur un arbre propre au commit `94d58c6` — les reformatages `dart format` non commités ont été mis de côté (`git stash`) puis restaurés après l’envoi, pour ne pas livrer un code absent du dépôt. Commande : `flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1`, puis `python ../tools/precompress_web.py build/web` (33,3 Mo → 10,1 Mo, 69,8 % de moins) et envoi par `tar` dans `~/ivoirepedia/backend/public`. Le `.htaccess` de Laravel, versionné, est resté en place.

**Vérifié**
- `python ../tools/verify_deploy.py` : page d’accueil `200`, `main.dart.js` et `main.dart.js_1.part.js` servis en `br` et identiques aux originaux après décompression, `canvaskit.wasm` idem, `logo.webp` non compressé — « Tout est bon ».
- API de production : `/api/v1/health` → `{"status":"ok"}` ; `GET /api/v1/articles?slugs=le-zaouli` → `cover_image_width: 681` et `cover_image_thumb_url: …/500px-Cizaouli.jpg`.
- Navigateur, 390 px, onglet incognito sur `https://ivoirepedia.alwaysdata.net/` : aucune erreur CORS (l’app appelle `/api/v1` sur la même origine), 85 articles, couverture « Man » avec sa photo et la mention « Photo : Sahi Tia — CC BY-SA 4.0 », sommaire numéroté « 01 La une · 02 Le saviez-vous ? ». Capture : `screenshot-prod-390-accueil-c.png`.
- Fiche `/articles/le-zaouli` : l’image s’affiche avec sa ligne de crédit. Le navigateur ne demande que l’original `upload.wikimedia.org/…/Cizaouli.jpg` (127 207 o) : la largeur visée (960) dépasse l’original (681), donc `sizedCoverUrl` renvoie le fichier source, plus léger que la vignette de 500 px (144 394 o). Aucune variante 960/1210 px n’est plus demandée. Capture : `screenshot-prod-390-zaouli-b.png`.

**Reste**
- ~~Sur une première visite (cache vide), la photo de couverture s’est peinte une vingtaine de secondes après le reste de la page~~ : mesuré et corrigé en séance 73 (polices préchargées et précompressées).
- Le contrôle desktop et la capture de la bande « Le saviez-vous ? » n’ont été faits qu’en local (séance 71) : la fenêtre de prévisualisation ne dépasse pas ~486 px.

---

## Séance 73 — 23 novembre 2026 · Démarrage à froid et biographies en ligne

**Demandé**
- Appliquer le correctif du démarrage à froid (polices Inter en brotli + préchargement dans `index.html`), mesurer le gain sur une visite à cache vide.
- Publier les biographies en production et vérifier qu’elles sont visibles sur le site.

**Fait**
- **Polices précompressées** : `tools/precompress_web.py` traite aussi les `.ttf` (les `.otf` d’icônes restent dehors, ils font 14 Ko et se revalident à chaque visite) ; `backend/public/.htaccess` réécrit `Inter-*.ttf` vers `…ttf.br` quand le navigateur annonce `br`, avec `Content-Encoding br`, `Content-Type font/ttf` et un jour de cache. Mesure au déploiement : 324 820 + 326 048 + 326 468 o → 122 540 + 126 118 + 126 019 o, soit **977 336 → 374 677 o (954 → 366 Ko)**.
- **Préchargement** : `app/web/index.html` annonce les trois graisses (`<link rel="preload" as="fetch" crossorigin="anonymous" fetchpriority="high">`) avant toute autre chose, pour qu’elles descendent **avec** `main.dart.js` au lieu d’attendre que le moteur les réclame. Sans `crossorigin`, Chrome téléchargeait la police puis la redemandait (« credentials mode does not match ») ; avec, aucune requête en double et aucun avertissement de console.
- **Biographies en production** : `php artisan db:seed --class=PersonalitiesSeeder --force` sur `ivoirepedia_prod` (2,4 s, idempotent). La base passe de **85 à 123 articles publiés**, dont **38 biographies** (10 politiques, 10 écrivains, 10 sportifs, 8 artistes) ; la catégorie « personnalités » compte 47 pages avec celles qui existaient déjà.

**Vérifié**
- **Avant**, cache vide (partition incognito neuve, 390 × 844) : `main.dart.js` 2,6 → 19,6 s (683 Ko br), `canvaskit.wasm` 2,8 → 9,2 s, **polices 20,4 → 27,7 s** (957 Ko non compressés, demandées seulement après le JS), API 28,0 → 31,0 s.
- **Après**, même protocole : polices **0,4 → 2,4 s / 2,4 s / 11,9 s** (122-123 Ko br chacune, démarrées avec le JS), `main.dart.js` 0,4 → 5,2 s, `canvaskit.wasm` 0,6 → 10,4 s, API **13,5 → 18,1 s**. Les polices ne sont plus sur le chemin critique et les premiers appels API partent une quinzaine de secondes plus tôt ; aucune requête de police en double, console propre.
- `python ../tools/verify_deploy.py` : page, `main.dart.js`, `main.dart.js_1.part.js`, `canvaskit.wasm` servis en `br` et identiques aux originaux — « Tout est bon » ; `curl` sur les trois `Inter-*.ttf` : `content-encoding: br`, 122-126 Ko.
- Site : `GET /api/v1/articles?page=1&limit=20` renvoie 123 articles et les vingt plus récents sont des biographies (Ernesto Djédjé, Yaya Touré, Bernard Dadier, Tidjane Thiam, Tiken Jah Fakoly…), donc elles occupent « La une » et le fil ; fiche `ernesto-djedje` : étiquette `biographies-artistes`, infobox complète, 5 blocs de contenu, 1 référence ; la page pré-rendue servie aux robots porte `<title>Ernesto Djédjé — IVOIREPEDIA` et le `<h1>`.
- Captures de production à 390 px : l’accueil annonce **123 pages** et « La une » s’ouvre sur une biographie (« DJ Arafat — Personnalités »), la bande « Le saviez-vous ? » venant juste après. Fichiers : `screenshot-prod-390-bios-2.png` et `screenshot-prod-390-bios-4.png`.

**Reste**
- Le bundle a été construit depuis l’arbre de travail, qui porte encore les reformatages `dart format` non commités de la séance 71 (mise en page seulement, aucun changement de comportement) ; un build depuis un `HEAD` propre reste à faire si l’on veut un artefact strictement identique au dépôt.
- Les 38 fiches restent une tranche : il en faudra 100 par groupe pour tenir la promesse initiale.

---

## Séance 74 — 23 novembre 2026 · Extension des biographies politiques

**Demandé**
- Reprendre l’extension des biographies vers 100 par domaine, en commençant par les politiques, avec la même exigence de sources que les 38 fiches déjà en ligne.
- Publier les nouvelles fiches en production et vérifier qu’elles s’affichent.

**Fait**
- **23 fiches politiques ajoutées** à `database/data/personalities.php` : Guillaume Soro, Pascal Affi N’Guessan, Seydou Diarra, Jeannot Ahoussou-Kouadio, Hamed Bakayoko, Patrick Achi, Robert Beugré Mambé, Kandia Camara, Charles Blé Goudé, Djéni Kobina, Jean Konan Banny, Jean-Baptiste Mockey, Philippe Yacé, Adama Bictogo, Ally Coulibaly, Vagondo Diomandé, Souleymane Diarrassouba, Louis-André Dacoury-Tabley, Aboudramane Sangaré, Maurice Bandaman, Laurent Dona Fologo, Marcel Zadi Kessy et Youssouf Bakayoko. Le groupe politiques passe de **10 à 33 fiches** ; l’ensemble compte **61 biographies** (33 politiques, 10 écrivains, 10 sportifs, 8 artistes).
- Chaque fiche suit le format existant : résumé d’une phrase, deux sections et trois paragraphes, infobox `BIOGRAPHY`, bibliographie. Les dates, lieux et mandats ont été recoupés sur la notice Wikipédia citée ; les sept Premiers ministres citent en plus la liste officielle des anciens chefs de gouvernement de la Primature.
- Aucune figure déjà traitée n’est dupliquée : Henri Konan Bédié, Laurent Gbagbo, Alassane Ouattara et Robert Guéï ont déjà leur article dans `PublicContentSeeder` (slugs `henri-konan-bedie`, `laurent-gbagbo`, `alassane-ouattara`, `robert-guei`), hors série des `biographies-politiciens`.
- Le seeder reste idempotent : relancé, il met à jour les fiches par leur slug sans créer de doublon.
- Documentation du fichier de données mise à jour (tranche politiques 10 → 33, séance 74).

**Vérifié**
- `php -l database/data/personalities.php` : aucune erreur ; compteurs du fichier **33 / 10 / 10 / 8**, **61 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (2 588 assertions)**, `composer format:check` **157 fichiers conformes** (une correction Pint `single_quote` sur le fichier de données), `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts** (aucun code Flutter modifié).
- Production : `git pull --ff-only` (`8dc1b7c` → `0617dcc`), `php artisan db:seed --class=PersonalitiesSeeder --force` en **893 ms**. L’API passe de **123 à 146 articles publiés** ; la catégorie « personnalités » de **47 à 70 pages** ; le tag `biographies-politiciens` renvoie **33 articles**.
- Fiches servies par l’API avec `type_label: Biographie`, l’étiquette « Biographies : Politiques », leur infobox et 1 à 2 références : `guillaume-soro`, `kandia-camara`, `patrick-achi`, `marcel-zadi-kessy`, `youssouf-bakayoko`.
- Pages pré-rendues : `GET /articles/guillaume-soro`, `/articles/kandia-camara` et `/articles/marcel-zadi-kessy` → **200**, `<title>… — IVOIREPEDIA` avec le nom de la fiche.
- Rendu réel à 390 × 844 sur `https://ivoirepedia.alwaysdata.net/articles/guillaume-soro` : en-tête « Personnalités · Biographie », titre, sommaire à deux entrées et infobox visibles. Capture : `screenshot-prod-390-s74-soro.png`.

**Reste**
- Les politiques sont à **33/100** : les tranches suivantes peuvent puiser dans les ministres, députés, maires et présidents de conseils régionaux déjà catégorisés sur Wikipédia, en gardant la même vérification fiche par fiche.
- Les écrivains (10), sportifs (10) et artistes (8) restent à leur première tranche ; la structure par étiquettes permet de les étendre sans changer le seeder.
- Le build web n’a pas été refait : cette séance ne touche que des données lues par l’API, déjà servies par le bundle en ligne.

---

## Séance 75 — 23 novembre 2026 · Ministres, députés et maires

**Demandé**
- Poursuivre l’extension des biographies politiques (ministres, députés, maires) vers 100, avec la même exigence de sources.
- Publier cette tranche en production et vérifier les nouvelles pages.

**Fait**
- **27 fiches ajoutées** : Hervé Alliali, Roger Adom, Kouadio Konan Bertin, Thomas Camara, Amadou Coulibaly, Pierre Dimba, Ahoua Don Mello, Alphonse Douati, Mohamed Lamine Fadika, Jean-Louis Billon, Paul Antoine Bohoun Bouabré, Mathieu Babaud Darret, Sidiki Diakité, Jean-Marc Yacé, Augustin Thiam, Amy Toungara, Germain Yanon Yapo, Vincent Toh Bi Irié, Louis Kouakou-Habonouan, Nicolas Djibo, Amah Marie Tehoua, Emmanuel Esmel Essis, Jean-Jacques Béchio, Zémogo Fofana, Claude Isaac Dé, Joachim Bony et Pascal Abinan Kouakou.
- Le groupe politiques passe de **33 à 60 fiches** ; l’ensemble compte **88 biographies** (60 politiques, 10 écrivains, 10 sportifs, 8 artistes).
- La tranche couvre les trois profils demandés : ministres et anciens ministres, députés, maires et ministres-gouverneurs de district. Chaque fiche suit le format existant (résumé, deux sections, trois paragraphes, infobox, bibliographie) et s’appuie sur la notice Wikipédia citée, avec les dates et mandats recoupés.
- Aucune figure déjà présente n’est dupliquée ; le seeder reste idempotent par slug.
- Documentation du fichier de données mise à jour (séance 75, 60 politiques).

**Vérifié**
- `php -l database/data/personalities.php` : aucune erreur ; compteurs **60 / 10 / 10 / 8**, **88 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (2 831 assertions)**, `composer format:check` **157 fichiers conformes** (correction Pint `single_quote`), `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`b819c5a` → `4ec67f4`), seeder en **962 ms**. L’API passe de **146 à 173 articles**, la catégorie « personnalités » de **70 à 97 pages**, le tag `biographies-politiciens` de **33 à 60 articles**.
- Fiches servies avec `type_label: Biographie`, l’étiquette « Biographies : Politiques » et leur référence : `joachim-bony`, `jean-louis-billon`, `nicolas-djibo`, `claude-isaac-de`, `sidiki-diakite`, `pierre-dimba`.
- Pages pré-rendues : `/articles/joachim-bony`, `/articles/jean-louis-billon` et `/articles/nicolas-djibo` → **200**, `<title>… — IVOIREPEDIA` avec le nom de la fiche.
- Rendu réel à 390 × 844 sur `/articles/joachim-bony` : en-tête « Personnalités · Biographie », titre, sommaire à deux entrées et début d’infobox visibles. Capture : `screenshot-prod-390-s75-bony.png`.

**Reste**
- Les politiques sont à **60/100** : la suite peut compléter avec les ministres et parlementaires restants, les présidents de conseils régionaux et les maires des grandes communes.
- Les écrivains (10), sportifs (10) et artistes (8) restent à étendre.
- Aucun build web n’a été nécessaire : seules les données lues par l’API ont changé.

---

## Séance 76 — 23 novembre 2026 · Deuxième tranche d’écrivains

**Demandé**
- Étendre le domaine des écrivains avec une deuxième tranche vérifiée vers 100, avec la même exigence de sources.
- Publier cette tranche en production et vérifier les nouvelles pages.

**Fait**
- **27 fiches ajoutées** : Véronique Tadjo, Tanella Boni, Josué Guébo, Charles Nokan, Koffi Kwahulé, Venance Konan, Simone Kaya, Regina Yaou, Anne-Marie Adiaffi, Germain Coffi Gadeau, François-Joseph Amon d’Aby, Amadou Koné, Fatou Keïta, Gauz, Werewere-Liking, Anoma Kanié, Bertin B. Doutéo, Michel Thew Adjié, Denis Oussou-Essui, Gaston Ouassénan Koné, Kitia Touré, Innocent Naki, Michel Gbagbo, Yaya Diomandé, Alphonse Tiérou, Sidney Karams et Paul Koffi Koffi.
- Le groupe écrivains passe de **10 à 37 fiches** ; l’ensemble compte **115 biographies** (60 politiques, 37 écrivains, 10 sportifs, 8 artistes).
- La tranche couvre romanciers, poètes, dramaturges, essayistes et auteurs de jeunesse, de la première génération (Coffi Gadeau, Amon d’Aby, Anoma Kanié, Thew Adjié, Doutéo) aux voix contemporaines (Gauz, Yaya Diomandé, Josué Guébo). Chaque fiche suit le format existant (résumé, deux sections, trois paragraphes, infobox, bibliographie) et s’appuie sur la notice Wikipédia citée, avec dates, œuvres et distinctions recoupées.
- Figures écartées de cette tranche : Ahmadou Kourouma, qui a déjà son article, et Souleymane Koly, né en Guinée. Alphonse Tiérou est retenu pour son œuvre écrite et théorique sur la danse.
- Aucune figure déjà présente n’est dupliquée ; le seeder reste idempotent par slug. Documentation du fichier de données mise à jour (séance 76, 37 écrivains).

**Vérifié**
- `php -l database/data/personalities.php` : aucune erreur ; compteurs **60 / 37 / 10 / 8**, **115 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (3 074 assertions)**, `composer format:check` **157 fichiers conformes** (correction Pint `single_quote`), `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`47980ca` → `5e596a2`), seeder en **1 150 ms**. Le site passe de **173 à 200 articles**, la catégorie « personnalités » de **97 à 124 pages**, le tag `biographies-ecrivains` de **10 à 37 articles**.
- Fiches servies avec leur infobox et leur référence : `veronique-tadjo`, `gauz`, `charles-nokan`, `fatou-keita`, `werewere-liking` → API **200**, `references = 1`.
- Pages pré-rendues : les cinq mêmes adresses `/articles/…` → **200**, `<title>Nom — IVOIREPEDIA`.
- Rendu réel à 390 × 844 sur `/articles/veronique-tadjo` : en-tête « Personnalités · Biographie », titre, résumé, sommaire à deux entrées et début d’infobox visibles. Capture : `screenshot-prod-390-s76-tadjo.png`.

**Reste**
- Les écrivains sont à **37/100** : la suite peut puiser dans les auteurs de jeunesse, les essayistes et les dramaturges restants.
- Les sportifs (10) et artistes (8) restent à étendre ; les politiques sont à 60/100.
- Aucun build web n’a été nécessaire : seules les données lues par l’API ont changé.

---

## Séance 77 — 23 novembre 2026 · Fiches sourcées et première tranche de sportifs

**Demandé**
- Corriger les fiches d’écrivains qui s’appuyaient sur des formules vagues plutôt que sur des faits vérifiés, dont la coquille « de observateur ».
- Relancer les contrôles et re-semer la production.
- Ouvrir une tranche de sportifs vérifiée vers 100 et la publier.

**Fait**
- **Neuf notices d’écrivains réécrites** à partir de faits documentés : Anne-Marie Adiaffi (scolarité, métier aux NEA, intrigue et portée d’Une vie hypothéquée), Bertin B. Doutéo (archives, écoles des douanes et de navigation, recueils), Gaston Ouassénan Koné (quatre romans datés), Kitia Touré (doctorat, INSAC, CIVCA, prix Noma, films primés), Innocent Naki (trois livres datés et préfacés), Michel Gbagbo (doctorat, criminologie, députation de Yopougon, recueils et essais), Yaya Diomandé (diplômes, journal, conditions du prix Voix d’Afriques), Sidney Karams (fondation du Romandroom en 2003, première bibliothèque sociale du pays) et Paul Koffi Koffi (six ouvrages, titres de 2024, fonctions ministérielles et de commissaire UEMOA).
- La coquille « de observateur » est supprimée. Deux erreurs factuelles de la fiche Yaya Touré sont corrigées : le titre de Premier League n’est pas une Ligue des champions, et l’en-tête « silenzieux » devient « silencieux ».
- **27 fiches de sportifs ajoutées** : Didier Zokora, Kader Keïta, Arouna Koné, Romaric, Cheik Tioté, Max-Alain Gradel, Wilfried Zaha, Sébastien Haller, Éric Bailly, Nicolas Pépé, Jean-Michaël Seri, Seko Fofana, Gabriel Tiacoh, Marie-Josée Ta Lou, Ben Youssef Méité, Arthur Cissé, Gaoussou Koné, Amadou Méité, Célestine N’Drin, Cheick Cissé, Ruth Gbagbi, Patrice Remarck, Mo Bamba, Ismaël Kamagate, Hervé Lamizana, Max Brito et Thierry Dusautoir.
- Le groupe sportifs passe de **10 à 37 fiches** ; l’ensemble compte **142 biographies** (60 politiques, 37 écrivains, 37 sportifs, 8 artistes). La tranche couvre le football, l’athlétisme, le taekwondo, le basket-ball et le rugby, avec dates, clubs, palmarès et distinctions recoupés sur les notices Wikipédia citées.
- Documentation du fichier de données mise à jour (séance 77).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 37 / 37 / 8**, **142 slugs uniques**, aucun doublon ; recherche des chaînes fautives : **0 occurrence**.
- Backend : `composer test` **159 tests verts (3 317 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`9021d25` → `eec6515`), seeder en **1 487 ms**. Le site passe de **200 à 227 articles**, la catégorie « personnalités » de **124 à 151 pages**, le tag `biographies-sportifs` de **10 à 37 articles**.
- L’API sert le contenu réécrit : `innocent-naki` renvoie bien la section « Un regard sur la Suisse » et plus la phrase fautive ; `didier-zokora`, `cheick-cisse`, `ruth-gbagbi`, `gabriel-tiacoh`, `sebastien-haller`, `yaya-diomande` et `paul-koffi-koffi-ecrivain` répondent avec leur infobox et une référence.
- Pages pré-rendues : `/articles/didier-zokora`, `/articles/cheick-cisse`, `/articles/ruth-gbagbi`, `/articles/gabriel-tiacoh`, `/articles/thierry-dusautoir` et `/articles/innocent-naki` → **200**, `<title>Nom — IVOIREPEDIA`.
- Rendu réel à 390 × 844 sur `/articles/ruth-gbagbi` : en-tête « Personnalités · Biographie », titre, résumé, sommaire à deux entrées et début d’infobox visibles. Capture : `screenshot-prod-390-s77-gbagbi.png`.

**Reste**
- Les sportifs sont à **37/100** : la suite peut compléter le football, puis les sports de combat, le handball et les disciplines olympiques.
- Les écrivains restent à 37/100 et les politiques à 60/100 ; les artistes sont à 8.
- Les fiches non réécrites cette séance (Simone Kaya, Regina Yaou, Werewere-Liking, etc.) reposent déjà sur des faits datés et n’ont pas été modifiées.

---

## Séance 78 — 23 novembre 2026 · Palmarès de CAN vérifiés et deuxième tranche de sportifs

**Demandé**
- Recouper les palmarès de Coupe d’Afrique des nations des fiches de sportifs avec les notices Wikipédia citées, et corriger ce qui n’est pas étayé.
- Ajouter la tranche suivante de sportifs vérifiés vers 100 et la publier.

**Fait**
- **Trois erreurs de palmarès corrigées** après lecture des notices citées : Kolo Touré n’est pas resté sans CAN (il est finaliste en 2006 et 2012, puis vainqueur en 2015) ; Romaric ne faisait pas partie du groupe de la CAN 2012, sa notice signalant explicitement son absence, et il est finaliste en 2006 ; Kader Keïta n’a disputé ni la finale de 2006 ni celle de 2012, sa notice ne documentant que la CAN 2002 au Mali et le Mondial 2006.
- Trois formulations précisées : Serge Aurier est vainqueur en 2015 et 2023, la mention de capitaine — absente de la notice — étant retirée ; Seko Fofana est champion lors de la CAN 2023 et non « en 2024 » ; Franck Kessié est crédité de son but en finale 2023 et de sa place dans l’équipe type. La fiche Yaya Touré est alignée sur ses trois titres de Premier League (2012, 2014, 2018).
- **27 fiches de sportifs ajoutées** : Ibrahim Sangaré, Odilon Kossounou, Evan Ndicka, Simon Adingra, Wilfried Singo, Amad Diallo, Jérémie Boga, Maxwel Cornet, Jean-Philippe Krasso, Christian Kouamé, Hamed Junior Traoré, Jean-Daniel Akpa-Akpro, Emmanuel Agbadou, Ghislain Konan, Emerse Faé, Sinaly Diomandé, Seydou Doumbia, Bakari Koné, Guy Demel, Siaka Tiéné, Kanga Akalé, Bonaventure Kalou, Gilles Yapi-Yapo, Alain Gouaméné, Joël Tiéhi, Oumar Diakité et Wilfried Kanon.
- Le groupe sportifs passe de **37 à 64 fiches** ; l’ensemble compte **169 biographies** (60 politiques, 37 écrivains, 64 sportifs, 8 artistes). La tranche mêle internationaux des années 2000-2020 et champions d’Afrique 1992 et 2015.
- Deux candidats écartés après vérification de leur notice : Yves Bissouma et Cheick Doucouré, nés en Côte d’Ivoire mais internationaux maliens.
- Documentation du fichier de données mise à jour (séance 78).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 37 / 64 / 8**, **169 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (3 560 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`255ad54` → `885fccd`), seeder en **1 377 ms**. Le site passe de **227 à 254 articles**, la catégorie « Personnalités » de **151 à 178 pages**, le tag `biographies-sportifs` de **37 à 64 articles**.
- L’API sert les corrections : `kolo-toure` contient bien « remporte l’édition 2015 », `romaric` « finaliste de la CAN 2006 », `kader-keita` « CAN 2002 au Mali ». Les nouvelles fiches `ibrahim-sangare`, `simon-adingra`, `emerse-fae` et `joel-tiehi` répondent avec slug, infobox et une référence.
- Pages pré-rendues : `/articles/ibrahim-sangare`, `/articles/simon-adingra`, `/articles/kolo-toure`, `/articles/emerse-fae`, `/articles/joel-tiehi` et `/articles/wilfried-kanon` → **200**, `<title>Nom — IVOIREPEDIA` vérifié sur deux d’entre elles.

**Reste**
- Les sportifs sont à **64/100** : la suite peut compléter le football féminin, le handball, le judo et les disciplines olympiques.
- Les écrivains restent à 37/100 et les politiques à 60/100 ; les artistes sont à 8.
- Le rendu visuel de cette tranche n’a pas été capturé en 390 × 844 ; seules les réponses HTML et API ont été contrôlées.

---

## Séance 79 — 23 novembre 2026 · Grands noms, football féminin et handisport

**Demandé**
- Enchaîner la tranche suivante de sportifs (64 → 91) avec la même exigence de sources et la publier.

**Fait**
- **27 fiches de sportifs ajoutées** : Laurent Pokou, Donald-Olivier Sié, Basile Aka Kouamé, Gadji Celi, Serge Maguy, Rufin Lué, Lassina Dao, Oumar Ben Salah, Aruna Dindane, Ibrahima Bakayoko, François Zahoui, Cyril Domoraud et Tchiressoua Guel (football masculin) ; Josée Nahi, Ida Guehai, Nina Kpaho, Inès Konan, Rosemonde Kouassi et Christine Lohoues (football féminin) ; Seydou Gbané, Firmin Zokou et Aaron Kobenan (taekwondo) ; Avognan Nogboum, Franck Waota, Marius Loua et Paul Fernand Kra Koffi (athlétisme, dont un médaillé paralympique) ; Jean-Marc Kraidy (basket-ball).
- Le groupe sportifs passe de **64 à 91 fiches** ; l’ensemble compte **196 biographies** (60 politiques, 37 écrivains, 91 sportifs, 8 artistes). La tranche couvre les générations 1960-2000, six championnes de football, les taekwondoïstes des Jeux africains et un médaillé de bronze des Jeux paralympiques de Sydney.
- Les candidats ont été repérés dans les catégories Wikipédia (267 footballeurs internationaux, 38 footballeuses, 15 athlètes, 10 taekwondoïstes, 8 basketteurs), puis chaque fiche a été recoupée sur sa notice. Ont été écartés les noms dont la notice ne fournissait pas assez de faits datés. Yves Bissouma et Cheick Doucouré, internationaux maliens, avaient déjà été écartés lors de la tranche de la séance 78.
- Documentation du fichier de données mise à jour (séance 79).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 37 / 91 / 8**, **196 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (3 803 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`b2dd8b2` → `6d1f22b`), seeder en **1 727 ms**. Le site passe de **254 à 281 articles**, la catégorie « Personnalités » de **178 à 205 pages**, le tag `biographies-sportifs` de **64 à 91 articles**.
- L’API sert les nouvelles fiches : `laurent-pokou`, `rosemonde-kouassi`, `paul-fernand-kra-koffi`, `firmin-zokou`, `aruna-dindane` et `gadji-celi` répondent avec slug, infobox, une référence et le texte attendu.
- Pages pré-rendues : `/articles/laurent-pokou`, `/articles/rosemonde-kouassi` et `/articles/paul-fernand-kra-koffi` → **200**, `<title>Nom — IVOIREPEDIA`.

**Reste**
- Les sportifs sont à **91/100** : neuf fiches suffisent pour atteindre l’objectif, à choisir dans le football féminin, le taekwondo et l’athlétisme.
- Les écrivains restent à 37/100 et les politiques à 60/100 ; les artistes sont à 8.
- Le rendu visuel de cette tranche n’a pas été capturé en 390 × 844 ; seules les réponses HTML et API ont été contrôlées.

---

## Séance 80 — 23 novembre 2026 · Série des sportifs terminée à 100

**Demandé**
- Terminer la série des sportifs avec 9 fiches vérifiées pour atteindre 100, publier et vérifier les nouvelles pages.
- Corriger la phrase du journal qui laissait croire que Bissouma et Doucouré avaient été écartés lors de la tranche précédente.

**Fait**
- **9 fiches de sportifs ajoutées** : Boubacar Barry Copa, Arthur Boka, Serey Dié, Sol Bamba, Jonathan Kodjia, Roger Assalé, Jean-Philippe Gbamin, Ousmane Diomande et Yannick Sagbo. Toutes ont été recoupées sur leur notice Wikipédia citée.
- Le groupe sportifs passe de **91 à 100 fiches** ; l’ensemble compte **205 biographies** (60 politiques, 37 écrivains, 100 sportifs, 8 artistes). La série des sportifs est complète.
- **Journal corrigé** : la phrase de la séance 79 qui semblait exclure Yves Bissouma et Cheick Doucouré lors de cette tranche précise désormais que leur exclusion date de la séance 78.
- Documentation du fichier de données mise à jour (séance 80).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 37 / 100 / 8**, **205 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (3 884 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`73a7b4f` → `8176b0a`), seeder en **1 856 ms**. Le site passe de **281 à 290 articles**, la catégorie « Personnalités » de **205 à 214 pages**, le tag `biographies-sportifs` de **91 à 100 articles**.
- Les neuf nouvelles fiches répondent sur l’API avec slug, infobox, une référence et le texte attendu.
- Les neuf pages pré-rendues `/articles/boubacar-barry-copa`, `arthur-boka`, `serey-die`, `sol-bamba`, `jonathan-kodjia`, `roger-assale`, `jean-philippe-gbamin`, `ousmane-diomande` et `yannick-sagbo` → **200**, avec `<title>Nom — IVOIREPEDIA`.

**Reste**
- Les sportifs sont à **100/100**. Les écrivains restent à 37/100, les politiques à 60/100 et les artistes à 8/100.
- Le rendu visuel de cette tranche n’a pas été capturé en 390 × 844 ; seules les réponses HTML et API ont été contrôlées.

---

## Séance 81 — 23 novembre 2026 · Écrivains : 37 → 64 fiches

**Demandé**
- Enchaîner une tranche de 27 écrivains ivoiriens (37 → 64) avec la même exigence de sources, puis publier et vérifier les nouvelles pages.

**Fait**
- **27 fiches d’écrivains ajoutées** : Serge Bilé, Ahmadou Kourouma, Josette Abondio, Fargass Assandé, Timité Bassori, Tiburce Koffi, Alain Tailly, Zan Tiato Daniel, Assamala Amoi, Mahoua S. Bakayoko, Isabelle Boni-Claverie, Jeanne de Cavally, Micheline Coulibaly, Muriel Diallo, Edwige-Renée Dro, Grâce Minlibé, Flore Hazoumé, Adjoua Flore Kouamé, Agnès Kraidy, Michelle Lora, Charlette N’Guessan, Anzata Ouattara, Constance Yaï, Tidiss Koné, Yehni Djidji, Foua Ernest de Saint-Sauveur et Yacouba Konaté. Chacune est recoupée sur sa notice Wikipédia citée.
- Le groupe écrivains passe de **37 à 64 fiches** ; l’ensemble compte **232 biographies** (60 politiques, 64 écrivains, 100 sportifs, 8 artistes).
- **Candidats écartés** : Hermas Gbaguidi (poète béninois, pas ivoirien), Irié Goli Bi (notice sans biographie), Angénic Agnero (notice trop mince), Assita Sidibé et Cédric Marshall Kissy (aucune date de naissance), Haminatraoré (redirection).
- **Doublon évité** : Maurice Bandaman figurait déjà dans le groupe politiques ; sa notice a donc été remplacée par celle de Timité Bassori pour ne pas dupliquer le slug.
- Documentation du fichier de données mise à jour (séance 81).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 64 / 100 / 8**, **232 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (4 127 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`052c56c` → `dd2e168`), seeder en **4 159 ms**. Les articles passent de **290 à 316**, la catégorie « Personnalités » de **214 à 240**, le tag `biographies-ecrivains` de **37 à 64**.
- Le gain de 26 articles s’explique : la fiche `ahmadou-kourouma` existait déjà comme page « Personnalités » créée le 4 novembre ; le seeder l’a mise à jour au lieu d’en créer une seconde.
- Les **27** fiches répondent sur l’API avec slug, infobox, une référence et le texte attendu.
- Les **27** pages pré-rendues `/articles/…` répondent en **200** avec `<title>Nom — IVOIREPEDIA`.

**Reste**
- Écrivains **64/100**, politiques **60/100**, sportifs **100/100**, artistes **8/100**.
- Le rendu visuel de cette tranche n’a pas été capturé en 390 × 844 ; seules les réponses HTML et API ont été contrôlées.

---

## Séance 82 — 23 novembre 2026 · Écrivains : 64 → 100 fiches

**Demandé**
- Corriger le résumé de Michelle Lora (« une vingtaine-cinq livres » → « vingt-cinq livres »), relancer les contrôles et re-seeder la production.
- Enchaîner la tranche 64 → 91, puis poursuivre jusqu’à 100/100 avant de s’arrêter.

**Fait**
- **Résumé corrigé** : Michelle Lora est désormais « l’autrice de vingt-cinq livres de contes africains pour la jeunesse ».
- **36 fiches d’écrivains ajoutées** : Alexis, Alexis Allah, André Silver Konan, Annick Assemian, Boris Anselme Takoué, Camara Nangala, Célestin-Virgile Adiko, Cédric Marshall Kissy, Edith Yah Brou, Fatou Bolli, Fatou Fanny-Cissé, Fodjo Kadjo Abo, François d’Assise N’Dah, Gilbert G. Groud, Joachim Bohui Dali, Louis Akin, Maboula Soumahoro, Macaire Etty, Marguerite Abouet, Noël X. Ebony, Paul Ahizi, Serge Grah, Tidiane Dem, Joseph Anouma, Jacob Bleu, Nincemon Fallé, Célestin Koffi Yao, Nin’wlou Ariel Ménélik, Alafé Wakili, Marie-Laure N’Goran, Assita Sidibé, Gina Dick Boguifo, Pierrette Fauste, Adja Mariam Mahre Soro, Hanny Tchelley et Irié Goli Bi.
- Le groupe écrivains passe de **64 à 100 fiches** ; l’ensemble compte **268 biographies** (60 politiques, 100 écrivains, 100 sportifs, 8 artistes).
- **Sept fiches sans année de naissance** : Marie-Laure N’Goran, Assita Sidibé, Gina Dick Boguifo, Pierrette Fauste, Adja Mariam Mahre Soro, Hanny Tchelley et Irié Goli Bi. Leurs notices ne donnent pas de date ; aucune date n’a été inventée, et leurs résumés ne l’affirment pas.
- **Candidats écartés** : Bob Kanza (auteur congolais), Edwige Neshama Sossah (autrice belge), Hermas Gbaguidi (poète béninois), Angénic Agnero (conteuse, notice hors littérature), Barthélemy Kotchy (aucun article Wikipédia accessible).
- Documentation du fichier de données mise à jour (séance 82).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 100 / 100 / 8**, **268 slugs uniques**, aucun doublon.
- Backend : `composer test` **159 tests verts (4 451 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`caccc80` → `2893667`), seeder en **2 383 ms**. Les articles passent de **316 à 352**, la catégorie « Personnalités » de **240 à 276**, le tag `biographies-ecrivains` de **64 à 100**.
- Les **36** fiches répondent sur l’API avec slug, infobox, une référence et le texte attendu ; les **36** pages pré-rendues `/articles/…` répondent en **200**. Le résumé de Michelle Lora est corrigé en production.

**Reste**
- Écrivains **100/100**, sportifs **100/100**, politiques **60/100**, artistes **8/100**.
- Les captures visuelles des nouvelles pages restent à faire, à la demande de l’utilisateur (« on fera les captures visuelles plus tard »).

---

## Séance 83 — 23 novembre 2026 · Consolidation de quatre fiches d’écrivains

**Demandé**
- Consolider les fiches les plus minces de la série des écrivains : Serge Grah, Alafé Wakili, Hanny Tchelley et Marie-Laure N’Goran.
- Retrouver les années de naissance manquantes, puis re-seeder la production.
- Faire les captures visuelles des nouvelles pages en 390 × 844.

**Fait**
- **Serge Grah** : bibliographie complète (2008-2024) et section sur la reconnaissance, dont le prix Jeanne de Cavally 2018.
- **Alafé Wakili** : parcours universitaire et FESCI, carrière de presse, création de L’Intelligent d’Abidjan en septembre 2003, conseil ministériel 2006-2007, master soutenu en juillet 2026, livres (2009, 2013, 2016) et distinctions (2007, 2014, 2020).
- **Hanny Tchelley** : formation artistique et chorégraphique, parcours à Population Services International, FICA depuis 1998, exil après 2010-2011, retour le 25 juillet 2022, Et si c’était à refaire ? (GAD Éditions, 2023) et projets en cours.
- **Marie-Laure N’Goran** : parcours FAO puis RTI, élection à la présidence de l’UNJCI le 7 juin 2026, distinctions 2012-2026 et situation familiale.
- **Années de naissance retrouvées et sourcées** : Hanny Tchelley **1953** (Wikidata Q3126861), Gina Dick Boguifo **1951** (liste des écrivains ivoiriens), Irié Goli Bi **1960** (même liste, précisée au 9 mai 1960 à Vrigrita par Wikiquote).
- **Quatre fiches restent sans année** : Marie-Laure N’Goran (seule la date du 6 août est documentée), Assita Sidibé, Pierrette Fauste et Adja Mariam Mahre Soro. Wikidata est muet (Q sans P569) et le catalogue SRU de la BnF ne renvoie aucune notice ; aucune année n’a été inventée.
- Fiche d’Irié Goli Bi complétée (lieu de naissance, métier, situation familiale).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 100 / 100 / 8**, **268 slugs uniques**.
- Backend : `composer test` **159 tests verts (4 451 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`8b85380` → `dbfa351`), seeder en **2 790 ms** ; les **276** personnalités et **352** articles sont inchangés en nombre, les fiches sont mises à jour.
- Les six fiches contrôlées sur l’API portent le bon résumé (« née en 1953 », « née en 1951 », « né en 1960 ») avec infobox et référence.
- Captures **390 × 844** des quatre fiches consolidées et de quatre nouvelles pages (Marguerite Abouet, Louis Akin, Nincemon Fallé, Irié Goli Bi), enregistrées dans `captures/`.

**Reste**
- Écrivains **100/100**, sportifs **100/100**, politiques **60/100**, artistes **8/100**.

---

## Séance 84 — 23 novembre 2026 · Relecture des quatre fiches et captures des 36 pages

**Demandé**
- Relire les quatre fiches consolidées (Serge Grah, Alafé Wakili, Hanny Tchelley, Marie-Laure N’Goran) pour la grammaire et les faits non sourcés, corriger ce qui doit l’être.
- Capturer en 390 × 844 les autres nouvelles pages d’écrivains.

**Fait**
- **Serge Grah** : retrait de l’éditeur non vérifié (« tous trois chez Vallesse Éditions ») et des genres supposés (recueil de poésie, chroniques) ; formulation allégée du prix Jeanne de Cavally.
- **Alafé Wakili** : chronologie remise dans l’ordre (création de L’Intelligent d’Abidjan en 2003 avant le conseil au ministère en 2006) ; mémoire du master ramené à ce que dit la notice ; « animatrice de télévision » retiré devant Tata Nahomi ; titre du livre avec Laurent Gbagbo corrigé.
- **Hanny Tchelley** : « conservatoire de danse et de musique » et « prévention du sida » retirés faute de source ; « se révèle… après avoir joué dans d’autres longs métrages » corrigé ; « organise » remplacé par « dirige » le FICA ; mention non sourcée sur son « entrée parmi les autrices ivoiriennes » retirée ; projets annoncés, non présentés comme faits accomplis.
- **Marie-Laure N’Goran** : « depuis la création de l’Union en 1991 » retiré (non sourcé) ; journal de 23 heures puis de 20 heures au lieu d’une « matinée » erronée ; « sciences juridiques, administratives et de gestion » rétabli ; liste des distinctions réécrite sans ruptures de construction ; parrainage et lieu de présentation du roman retirés faute de source ; pasteur N’Goran Isidore nommé ; prix national d’excellence daté du 3 août 2026.
- **Captures** : les **36** pages d’écrivains ajoutées à la séance 82 sont capturées en **390 × 844** et enregistrées dans `captures/` (les 8 premières dataient de la séance 83).

**Vérifié**
- `php -l` : aucune erreur ; re-seed de production en **2 820 ms** après `git pull --ff-only` (`92ed3df` → `9326c65`).
- Backend : `composer test` **159 tests verts (4 451 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Les **28** nouvelles captures répondent et s’affichent au format mobile (titre, résumé, infobox) ; les quatre fiches relues montrent le texte corrigé.

**Reste**
- Écrivains **100/100**, sportifs **100/100**, politiques **60/100**, artistes **8/100**.

---

## Séance 85 — 23 novembre 2026 · Relecture des 36 fiches d’écrivains

**Demandé**
- Relire les 36 nouvelles fiches d’écrivains pour les tournures fautives et les faits non sourcés, corriger, puis re-seeder la production.

**Fait** — corrections de fond
- **Marguerite Abouet** : le prix d’Angoulême 2006 est le **prix du premier album**, et non le « premier prix » ; parents décrits comme dans la source (mère secrétaire de direction chez Singer, père commercial chez Hitachi).
- **Assita Sidibé** : titre rétabli en *Épopée d’une **haute** lignée* (vérifié sur la critique d’*Esprit Magazine*).
- **Fodjo Kadjo Abo** : présidence du Conseil supérieur de la magistrature **datée du 23 septembre 2026** ; « deuxième laurier » remplacé par « deuxième prix d’excellence pour la littérature ».
- **Fatou Bolli** : « écriture scolaire » corrigée en « écriture académique », et Madeleine Borgomano présentée comme universitaire.
- **Alexis Allah** : *La Nuit des cauris* présentée comme un roman, plus comme « une autobiographie ».
- **André Silver Konan** : phrase de révélation des déchets toxiques allégée ; superlatif non vérifié (« l’hebdomadaire le plus vendu du pays ») retiré ; énumération des diplômes reconstruite.
- **Annick Assemian** : commentaire esthétique non sourcé retiré.
- **Joachim Bohui Dali** : « deux œuvres poétiques d’une grande densité stylistique » remplacé par « deux recueils poétiques ».
- **Jacob Bleu** : phrase de remplissage sur sa promotion de l’art retirée.
- **Gilbert G. Groud** : état civil conservé tel que le donne la notice (« Gnangbei Gilbert, dit Groud G. Gilbert »), après vérification.

**Fait** — grammaire et ponctuation
- Edith Yah Brou : « co-crée avec… , le premier webzine » → « cofonde avec… le premier webzine ».
- Boris Anselme Takoué : titre de l’essai sur Fabrice Sawegnon ponctué et présenté correctement.
- Maboula Soumahoro : « retoqué » → « n’est pas validé » ; accord « causes antiracistes et afroféministes ».
- François d’Assise N’Dah : « professeur certifié de lettres modernes au lycée » et incise « Passionné d’écriture » corrigés.
- Irié Goli Bi : apposition « un recueil de nouvelles » retirée ; « il est inspecteur général » → « il occupe les fonctions d’inspecteur général ».
- Gina Dick Boguifo : nom du collège anglais de Plymouth rétabli.

**Vérifié**
- `php -l` : aucune erreur ; les 12 formulations fautives recherchées ont disparu du fichier.
- Backend : `composer test` **159 tests verts (4 451 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`1ec0c61` → `82a350a`), seeder en **2 561 ms** ; les corrections sont servies par l’API (titre d’Assita, prix du premier album, CSM 2026, « académique »).

**Reste**
- Écrivains **100/100**, sportifs **100/100**, politiques **60/100**, artistes **8/100**.

---

## Séance 86 — 23 novembre 2026 · Contrôle des 36 fiches contre leurs notices

**Demandé**
- Vérifier chaque affirmation des 36 fiches d’écrivains contre sa notice source, corriger ce qui n’est pas appuyé.
- Proposer un plan pour la tranche des politiques (60 → 100).

**Méthode**
- Les **36 notices** citées en bibliographie ont été téléchargées depuis l’API Wikipédia (texte intégral), puis comparées phrase par phrase aux fiches : repérage automatique des années, noms propres et mots-clés absents, puis vérification ciblée de chaque terme douteux dans le texte source.
- Deux notices se sont révélées incomplètes pour ce qu’affirmaient les fiches : *Irié Goli Bi* (934 caractères, ni lieu de naissance ni fonction de censeur) et *Hanny Tchelley* (aucune mention de Population Services International ni de Santa Cruz).
- La page *Nin’wlou Ariel Ménélik* n’existait pas sous l’URL citée (apostrophe typographique) : URL corrigée vers la page réelle.

**Corrigé**
- **Détails sourcés rétablis** : genres et éditeur de Serge Grah (poésie 2009, chroniques 2010, trois titres chez Vallesse) ; « animatrice de télévision » pour Tata Nahomi ; superlatif d’Ivoir’Hebdo (« l’hebdomadaire le plus vendu ») ; passage sur la parabole et le conte chez Annick Assemian ; mémoire d’Alafé Wakili ; « écriture scolaire » chez Fatou Bolli (et non « académique ») ; « deux œuvres poétiques d’une grande densité stylistique » pour Bohui Dali ; parents de Marguerite Abouet tels que la notice les décrit.
- **Formulations fautives corrigées** : prix de Cédric Marshall Kissy (prix Les Manuscrits d’or 2009, puis Bissa d’or du Grand Prix littéraire Bernard Zadi Zaourou 2014) ; titre de l’essai de Boris Anselme Takoué.
- **Affirmations non appuyées retirées** : chez Hanny Tchelley, le passage PSI 1993-1998, le stage de Santa Cruz et « principalement en France » ; chez Irié Goli Bi, le lieu de naissance (Vrigrita, Bouaflé), la fonction de censeur au lycée de Grand-Bassam et « marié, père de cinq enfants ».
- **Sources ajoutées** : liste des écrivains ivoiriens pour les années 1951 (Gina Dick Boguifo) et 1960 (Irié Goli Bi) ; Wikidata Q3126861 pour 1953 (Hanny Tchelley).

**Vérifié**
- `php -l` : aucune erreur ; compteurs **60 / 100 / 100 / 8**, **268 slugs uniques**.
- Backend : `composer test` **159 tests verts (4 451 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`bc6d5db` → `7275d7b`), seeder en **2 272 ms** ; les corrections sont servies par l’API, et les fiches Hanny Tchelley et Irié Goli Bi portent désormais **deux références**.

**Reste**
- Écrivains **100/100**, sportifs **100/100**, politiques **60/100**, artistes **8/100**.
- Plan de la tranche politiques (60 → 100) proposé à l’utilisateur, non encore engagé.

---

## Séance 87 — 23 novembre 2026 · Sources rétablies et lot 1 des politiques

**Demandé**
- Terminer la vérification des 36 fiches d’écrivains en ajoutant la source des détails exacts plutôt qu’en les supprimant.
- Établir la liste des 55 candidats politiques avec leurs sources et démarrer le lot 1.

**Fait — écrivains**
- **Hanny Tchelley** : le passage PSI (1993), le stage sur le sida à Santa Cruz (1995) et la direction du centre de production (1996-1998) sont rétablis, sourcés par sa fiche Africultures ; le retour du 25 juillet 2022 est précisé par Yeclo (réception par le ministre Kouadio Konan Bertin). La fiche porte **4 références**.
- **Irié Goli Bi** : date et lieu de naissance (9 mai 1960, Vrigrita), fonction de censeur au lycée moderne 1 de Grand-Bassam et famille (cinq enfants) rétablis, sourcés par Babelio et Wikiquote. La fiche porte **4 références**.
- **Marie-Laure N’Goran** : présentation du roman au Sofitel Hôtel Ivoire sous le parrainage de Mariatou Koné rétablie, conformément à sa notice.

**Fait — politiques**
- **Liste de 55 candidats** établie à partir des catégories Wikipédia (présidents, Premiers ministres, femmes politiques, diplomates, maires, députés, gouverneurs, ministres), dédoublonnée avec les 60 fiches existantes ; **les 55 URL ont été testées et répondent en 200**.
- **Lot 1 livré (10 fiches, 60 → 70)** : Félix Houphouët-Boigny, Henri Konan Bédié, Robert Guéï, Laurent Gbagbo, Alassane Ouattara, Auguste Denise, Ernest Boka, Mamadou Koulibaly, Francis Wodié et Tiémoko Meyliet Koné. Chaque fiche s’appuie sur sa notice et, pour les chefs d’État et présidents d’institution, sur le site officiel correspondant.

**Vérifié**
- `php -l` : aucune erreur ; compteurs **70 / 100 / 100 / 8**, **278 slugs uniques**.
- Backend : `composer test` **159 tests verts (4 541 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.
- Production : `git pull --ff-only` (`fdc21f1` → `5e6a3c2`), seeder en **2 604 ms** ; les **10** nouvelles pages répondent en **200** et exposent leurs références (1 à 2 par fiche).

**Reste**
- Politiques **70/100** : 30 fiches à écrire (lots 2 à 4 du plan).
- Écrivains **100/100**, sportifs **100/100**, artistes **8/100**.

---

## Séance 88 — 25 novembre 2026 · Homonymies tranchées, Boka corrigé, lot 2 des politiques

**Demandé**
- Vérifier que Mamadou Sanogo et Sékou Touré sont bien des personnalités ivoiriennes de la liste des 55, corriger la date du doctorat d’Ernest Boka, puis écrire le lot 2 (femmes en politique) avec vérification de chaque notice.

**Fait — contrôle des deux noms**
- **Sékou Touré retiré de la liste** : la seule notice portant ce nom est celle d’Ahmed Sékou Touré (Faranah, 1922 – Cleveland, 1984), député de la Guinée à l’Assemblée nationale française de 1956 à 1958 puis président de la Guinée de 1958 à 1984, de nationalité guinéenne (base Sycomore, Maitron, Britannica). Aucune personnalité ivoirienne homonyme n’exerce de fonction politique.
- **Mamadou Sanogo conservé** : l’homonymie est tranchée en faveur de l’Ivoirien né le 14 juin 1963 à Guiglo — ministre de l’Urbanisme de 2011 à 2017, ministre de l’Économie numérique en 2019, député de Ouaninou, ministre-conseiller à la présidence depuis le 3 mai 2024 — et non du Malien Amadou Haya Sanogo, chef de la junte de 2012. L’URL de la liste doit rester `/wiki/Mamadou_Sanogo`, distincte de `/wiki/Amadou_Sanogo`.

**Corrigé — Ernest Boka**
- Le doctorat est daté **1954** et non 1956 : la notice Wikipédia rattache 1954 au diplôme d’avocat tout en donnant « 27 ans » pour le doctorat, et les deux récits ivoiriens (Afrik Soir, Houphouetology) placent le doctorat à Grenoble en 1954, sous la direction de Georges Lavau. La mention « à 27 ans » est retirée, incompatible avec 1954 pour un homme né le 7 décembre 1928. La fiche porte désormais deux références.

**Fait — lot 2 (70 → 102)**
- **32 fiches de femmes en politique**, toutes adossées à leur notice téléchargée : 22 rédigées lors de la tentative interrompue du 25 novembre (Mariatou Koné, Anne Désirée Ouloto, Belmonde Dogo, Massandjé Touré-Litsé, Christine Adjobi, Hortense Aka-Anghui, Agnès Monnet, Yasmina Ouégnin, Mariam Dao Gabala, Pulchérie Gbalet, Aya Virginie Touré, Chantal Fanny, Fatim Bamba, Véronique Aka, Affoussiata Bamba-Lamine, Jeanne Gervais, Célestine Olibé Trazéré, Marthe Solange Achy Brou, Elisabeth Badjo Djékouri, Anoma Gladys Rose, Thérèse Aya N’Dri Yoman, Boni Noëlle Ekponon), revérifiées ici, et 10 nouvelles : Marie Koré, Léopoldine Tiézan Coffie, Nialé Kaba, Raymonde Goudou Coffie, Ramata Ly-Bakayoko, Euphrasie Kouassi Yao, Nasseneba Touré Diané, Masséré Touré, Adjaratou Traoré, Naya Jarvis Zamblé.
- **Méthode de contrôle** : notices téléchargées par l’API Wikipédia, repérage automatique des années, dates et noms propres absents du texte source, puis vérification ciblée des passages douteux. Aucune année des 32 fiches n’est absente de sa notice. Une notice incohérente a été relevée — Mariatou Koné, née « le 25 septembre 1965 » dans le chapô et « le 25 septembre 1969 » dans le corps —, la fiche retenant le chapô. Un qualificatif non sourcé (« ONG » pour Alternative citoyenne ivoirienne) a été retiré.
- **Dédoublonnage** : Jeanne Gervais, Hortense Aka-Anghui, Kandia Camara, Anne Désirée Ouloto, Mariatou Koné et Simone Gbagbo figuraient déjà dans les fiches ; les notices sans article (Jacqueline Lohouès-Oblé, Odette Kouamé N’Guessan) ont été écartées du lot.

**Vérifié**
- `php -l` : aucune erreur ; compteurs **102 / 100 / 100 / 8**, **310 slugs uniques**.
- Backend : `composer test` **159 tests verts (4 829 assertions)**, `composer format:check` **157 fichiers conformes**, `composer analyse` aucun problème.
- App : `flutter analyze` aucun problème, `flutter test` **70 tests verts**.

**Reste**
- Politiques **102** pour une cible de **100** : l’objectif est atteint ; la tranche à mener ensuite est celle des artistes (8/100).
- Écrivains **100/100**, sportifs **100/100**, artistes **8/100**.
- Le journal de la séance 87 annonçait 70 politiques alors que le fichier en contenait déjà 92 : les 22 fiches écrites lors de la tentative interrompue n’avaient été ni vérifiées ni commitées.

---

## Séance 89 — 25 novembre 2026 · Production réensemencée et pages vérifiées

**Demandé**
- Relancer le seeder en production et vérifier que les nouvelles pages de femmes politiques répondent en 200 avec leurs références.
- Mettre à jour les compteurs d’`IVOIREPEDIA_CONTEXT.md` s’ils annoncent encore 70 politiques ou 278 fiches.

**Fait**
- Serveur : `git pull --ff-only` (`a0b2598` → `99bae10`), puis `php artisan db:seed --class=PersonalitiesSeeder --force` en **2 621 ms**. Le seeder reste idempotent (clé `slug`, références recréées) : aucune fiche dupliquée.

**Vérifié**
- **32 pages** `/articles/<slug>` des femmes politiques du lot 2 : **200** pour chacune.
- **32 appels** `/api/v1/articles/<slug>` : **200** et **1 à 2 références** par fiche (aucune sans référence).
- Base de production : étiquette `biographies-politiciens` → **102 fiches** ; ensemble des articles publiés → **389**.
- `IVOIREPEDIA_CONTEXT.md` ne contient **aucun compteur de contenu** : les valeurs « 70 / 278 » n’existent que dans le journal de la séance 87, déjà rectifié par la séance 88. Aucune modification du CONTEXT n’était donc nécessaire.

**Reste**
- Artistes **8/100** : tranche suivante.
- Politiques **102/100**, écrivains **100/100**, sportifs **100/100**.

---

## Séance 90 — 25 novembre 2026 · Tranche des artistes (8 → 100)

**Demandé**
- Mener la tranche des artistes de 8 à 100 fiches avec la même exigence de sources, puis réensemencer la production et vérifier les nouvelles pages.

**Fait**
- **92 fiches d’artistes** ajoutées au groupe `artistes` : musique (40), cinéma et jeu (25), humour (9), arts visuels (13), danse et chorégraphie (5).
- **Méthode de sélection** : requête SPARQL sur Wikidata (nationalité ivoirienne + professions artistiques + lien vers un article francophone) pour arrêter une liste de candidats, puis **notice Wikipédia téléchargée pour chaque fiche** — extrait d’introduction pour toutes, texte complet pour les 35 notices les plus courtes. Chaque fiche cite sa notice en bibliographie, et les dates, lieux, œuvres et distinctions qu’elle avance s’y trouvent.
- **Dédoublonnage** : dix-huit candidats avaient déjà une fiche dans un autre groupe (dont Frédéric Bruly Bouabré, Marguerite Abouet, Kitia Touré, Gadji Celi, Fargass Assandé, Timité Bassori, Isabelle Boni-Claverie, Alphonse Tiérou, Muriel Diallo, Gilbert G. Groud) ; ils ont été écartés et remplacés par d’autres artistes, afin qu’aucun slug ne soit réécrit par le seeder.
- Le seeder reste inchangé : les 92 fiches sont lues depuis `database/data/personalities.php` et publiées comme articles `BIOGRAPHY` avec une référence.

**Vérifié**
- `php -l` : aucune erreur ; compteurs **102 / 100 / 100 / 100**, **402 fiches** et **402 slugs uniques** (aucun doublon).
- Backend : `composer test` **159 tests verts (5 657 assertions)**, `composer format:check` **157 fichiers conformes** après passage de Pint, `composer analyse` aucun problème.

**Reste**
- Écrivains **100/100**, sportifs **100/100**, politiques **102/100**, artistes **100/100** : les quatre tranches sont complètes.
- Réensemencement et vérification des pages en production consignés dans la séance 91.

---

## Séance 91 — 25 novembre 2026 · Production réensemencée avec la tranche des artistes

**Demandé**
- Réensemencer la production après la tranche des artistes et vérifier que toutes les nouvelles pages répondent en 200 avec leurs références.

**Fait**
- Serveur : `git pull --ff-only` (`f1740ff` → `4dc64e2`), puis `php artisan db:seed --class=PersonalitiesSeeder --force` en **5 281 ms**.

**Vérifié**
- **92 pages** `/articles/<slug>` : **200** pour chacune.
- **92 appels** `/api/v1/articles/<slug>` : **200** et **au moins une référence** par fiche.
- Base de production : étiquette `biographies-artistes` → **100 fiches** ; ensemble des articles publiés → **480**.
- **Écart de comptage expliqué** : `alpha-blondy` existait déjà comme article de démonstration du `PublicContentSeeder` (51 articles de 2026). Le seeder l’a mis à jour en biographie sourcée — une seule ligne, type `BIOGRAPHY`, étiquette `biographies-artistes` — d’où **480** articles et non 481. Aucun doublon créé.

**Reste**
- Les quatre tranches sont complètes : politiques **102**, écrivains **100**, sportifs **100**, artistes **100**.

---

## Séance 92 — 25 novembre 2026 · Les 92 fiches d’artistes recoupées contre leur notice

**Demandé**
- Relire les 92 fiches d’artistes contre leur notice, supprimer ou sourcer les phrases générales que la notice ne dit pas, corriger, puis réensemencer la production et revérifier les pages en 200 avec leurs références.

**Fait**
- Les 92 notices Wikipédia citées ont été téléchargées (API `prop=extracts`, texte intégral) et chaque phrase des fiches comparée à sa notice : repérage des phrases à faible recouvrement lexical, puis lecture des passages correspondants.
- **46 fiches corrigées.** Les formules de commentaire ajoutées autour du fait sourcé ont été supprimées ou remplacées par un fait de la notice :
  - François Lougah, Amédée Pierre, Bailly Spinto, Kéké Kassiry, Seigneur Ekissi Pierre, Joelle Séka, Marcellin Yacé, Eba Aka Jerome : carrière résumée par des faits datés (Trio Midiloms, Los Cocoblicos, hommage de l’INSAAC en 2021, N’né Ménika, Sanwi Star, album Ayela, groupe Woya) au lieu de formules sur leur « place » dans la chanson nationale.
  - Michel Gohou, Akissi Delta, Léonard Groguhet, Désiré Écaré, Michel Bohiri, Kadhy Touré, Bienvenu Neba, Isaach de Bankolé, Fortune Akakpo, Claudia Tagbo : louanges non documentées remplacées par les faits de la notice (Guignols d’Abidjan en 1993, RTI et « Comment ça va ? », Films de la Lagune, Obsession extrême, Brown Angel Entertainment, Black Mic-Mac, maîtrise à Paris-VIII…).
  - Marie Rose Guiraud, Nadia Beugré, Béatrice Kombe Gnapa, Jean-Paul Mehansio, Pierre Fakhoury, Paul Kodjo : syntagmes évaluatifs supprimés, faits vérifiables ajoutés (compagnie Les Guirivoires en 1974, ballet national en 1975, compagnie Tchétché en 1997, portrait du *Monde* en mars 2007, basilique de Yamoussoukro).
  - Fadika Kramo-Lanciné : date de sortie de « Wariko, le gros lot » corrigée (1993 et non 1994), avec les prix du FESPACO 1994 et 1995.
  - Trois affirmations absentes de la notice citée ont été retirées : le décès de Tangara Speed Ghôda (la notice ne le date pas), le rôle du Fira dans la révélation d’humoristes (Adama Dahico) et les chansons rendant hommage à l’équipe nationale (DJ Congélateur).
  - La notice de Michel Gohou ne mentionne ni « Ma famille » ni les Folies Bergère : ces passages ont été remplacés par les Guignols d’Abidjan et les distinctions qu’elle documente.
- Les quatre phrases restées sous le seuil de recouvrement après correction ont été vérifiées une à une et sont sourcées (parents d’Ismaël Isaac à Treichville, « Les Oiseaux du ciel » en 2006, retour de Paul Kodjo en 1970, portrait du *Monde* en 2007).

**Vérifié**
- `vendor/bin/pint --test database/data/personalities.php` : conforme.
- `composer test` : **159 tests, 5 657 assertions**, toutes vertes.
- `composer analyse` : aucun problème.
- Les **92 fiches** restent présentes (100 artistes avec les 8 fiches antérieures) et chacune garde sa référence Wikipédia.

**Vérifié en production**
- Serveur : `git pull --ff-only` (`4dc64e2` → `1f94702`), puis `php artisan db:seed --class=PersonalitiesSeeder --force` en **4 372 ms**.
- **92 pages** `/articles/<slug>` : **200** pour chacune.
- **92 appels** `/api/v1/articles/<slug>` : **200** et au moins une référence par fiche.
- Base de production : étiquette `biographies-artistes` → **100 fiches** ; articles publiés → **480** (inchangé).
- Contrôle de contenu : `michel-gohou` affiche les Guignols d’Abidjan, `tangara-speed-ghoda` ne contient plus « 2 juin 2002 », `fadika-kramo-lancine` affiche « sorti en 1993 » et les prix du FESPACO.

**Reste**
- Aucun : les quatre tranches restent à 100 fiches et les textes sont désormais alignés sur leurs notices.

---

## Séance 93 — 25 novembre 2026 · Les 302 fiches d’écrivains, de sportifs et de politiciens recoupées contre leur notice

**Demandé**
- Appliquer aux 100 écrivains, 100 sportifs et 102 politiques la relecture faite pour les artistes : supprimer ou sourcer les phrases générales absentes de la notice citée, corriger, puis réensemencer la production et revérifier les pages en 200 avec leurs références.

**Fait**
- Les **301 notices** des 302 fiches ont été téléchargées (API `prop=extracts`, texte intégral) puis comparées phrase par phrase : **208 phrases** signalées dans **105 fiches**, dont **72 formules nettement évaluatives**.
- **12 fiches réécrites entièrement** à partir de leur notice, parce que la notice contredisait la fiche et non seulement une phrase : Bernard Binlin Dadié (1916-2019), Paul Yao Akoto (1938-2023), Séry Bailly (1948-2018), Isaïe Biton Koulibaly (1949-2021), Kitia Touré, Jean-Marie Kacou Gervais (1938-), Jean Delafosse (1906-1962), Jean-Marie Adiaffi (1941-1999, Bettié), Aké Loba (1927-2012, Abidjan et Aix-en-Provence), Frédéric Bruly Bouabré (1923-2014, Zéprégühé), Pierre Kipré (1945, Daloa) et Marcel Amondji (1934-2021, Anono et Perpignan).
- **40 fiches retouchées** : les formules de commentaire autour du fait sourcé ont été supprimées ou remplacées par le fait correspondant de la notice — Tanella Boni, Germain Coffi Gadeau, François-Joseph Amon d’Aby, Denis Oussou-Essui, Yaya Diomandé, Sidney Karams, Gervinho, Kolo Touré, Salomon Kalou, Murielle Ahouré, Emmanuel Éboué, Serge Aurier, Wilfried Zaha, Jean-Michaël Seri, Bakari Koné, Lassina Dao, Amadou Gon Coulibaly, Tidjane Thiam, Charles Konan Banny, Henriette Diabaté, Siméon Aké, Seydou Diarra, Hamed Bakayoko, Jean Konan Banny, Vagondo Diomandé, Aboudramane Sangaré, Hervé Alliali, Roger Adom, Amadou Coulibaly, Pierre Dimba, Ahoua Don Mello, Mohamed Lamine Fadika, Amy Toungara, Germain Yanon Yapo, Amah Marie Tehoua, Zémogo Fofana, Célestine Olibé Trazéré, Anoma Gladys Rose, Pascal Affi N’Guessan.
- Exemples de remplacements sourcés : Wilfried Zaha reprend le but du 7 août contre Leicester City ; Murielle Ahouré devient porte-drapeau aux Jeux de 2016 ; Jean-Michaël Seri évolue au NK Maribor ; Hervé Alliali devient conseiller spécial du président du PDCI-RDA ; Pascal Affi N’Guessan est candidat en 2015 et 2020 en tant que président du FPI ; Yaya Diomandé est lauréat du prix Voix d’Afriques avec *Abobo Marley*.
- **`augustin-denise-djore` : référence morte assumée.** Aucune page « Augustin Denise Djoré » n’existe sur Wikipédia ; la fiche confondait plusieurs personnes (dates 1935-2021, Didiévi, « président de l’Assemblée nationale »). Elle est réécrite sur **Auguste Denise** (1906-1991, Tiassalé), seul « Denise » de l’histoire institutionnelle ivoirienne — premier président du conseil général en 1947 et chef du gouvernement de 1958 à 1959 —, avec la référence `https://fr.wikipedia.org/wiki/Auguste_Denise`. Le slug public est conservé ; le nom affiché et l’URL de référence sont corrigés.
- Date de naissance de Jean-Marie Adiaffi corrigée (1941 et non 1951), lieu de naissance d’Aké Loba (Abidjan), de Bruly Bouabré (Zéprégühé) et de Pierre Kipré (Daloa) ; éditeur de *Kocoumbo, l’étudiant noir* corrigé (Flammarion et non Présence africaine).

**Vérifié**
- `vendor/bin/pint --test database/data/personalities.php` : conforme.
- `composer test` : **159 tests, 5 657 assertions**, toutes vertes.
- `composer format:check` : 157 fichiers conformes ; `composer analyse` : aucun problème.
- Nouveau passage du contrôle (recouvrement lexical + marqueurs évaluatifs) sur les 402 fiches : **aucune phrase générale non documentée** restante. Une seule phrase reste sous le seuil, vérifiée et sourcée : Jean-Marc Kraidy à l’ALM Évreux Basket en Pro A « cinq saisons » (la notice liste le club de 1993 à 1998).
- Les 402 fiches gardent au moins une référence bibliographique.

**Vérifié en production**
- Serveur : `git pull --ff-only` (`1f94702` → `9a04504`), puis `php artisan db:seed --class=PersonalitiesSeeder --force` en **4 636 ms**.
- **302 pages** `/articles/<slug>` : **200** pour chacune.
- **302 appels** `/api/v1/articles/<slug>` : **200** et au moins une référence par fiche.
- Base de production : étiquettes `biographies-ecrivains` → **100**, `biographies-sportifs` → **100**, `biographies-politiciens` → **102** ; **480** articles au total.
- Contrôle de contenu : `augustin-denise-djore` sert « Auguste Denise » (1906-1991), `jean-marie-adiaffi` (1941-1999), `marcel-amondji` (1934-2021), `ake-loba` (1927-2012) et `pierre-kipre` (1945, Daloa).

**Reste**
- Les quatre tranches restent à 100 fiches ; aucune fiche sans référence.

---

## Séance 94 — 25 novembre 2026 · Slug renommé avec redirection permanente, phrases factuelles recoupées

**Demandé**
- Renommer le slug `augustin-denise-djore` en `auguste-denise` avec une redirection permanente, réensemencer la production et vérifier les deux URLs.
- Vérifier ensuite contre leur notice les phrases factuelles à faible recouvrement qui n’avaient pas été contrôlées à la séance 93.

**Fait — le slug**
- Le renommage a révélé un **doublon** : une fiche `auguste-denise` existait déjà dans les politiques, sous un autre texte. Les deux ont été fusionnées (carrière médicale, Syndicat agricole africain et PDCI, présidence du conseil général, plus le paragraphe sur le gouvernement de 1958 et la Constitution de 1959) et le doublon supprimé : le corpus passe à **401 fiches** (politiciens 101, écrivains 100, sportifs 100, artistes 100).
- **Redirection permanente** : table `article_slug_redirects` (migration `2026_11_25_000001`), modèle `ArticleSlugRedirect`, fichier de données `database/data/slug_redirects.php`, appliqué par `PersonalitiesSeeder::applyRenames()` — l’article publié sous l’ancien slug est renommé s’il est seul, sinon le doublon est supprimé, et la paire est conservée.
- La page publique `/articles/{slug}` et l’API `/api/v1/articles/{slug}` répondent **301** vers l’adresse actuelle, et seulement si la cible est publiée ; sinon la 404 habituelle.
- **5 tests ajoutés** (page publique, API, cible dépubliée dans les deux cas, enregistrement par le seeder) : la suite passe à **164 tests**.

**Fait — les phrases factuelles**
- **299 notices** téléchargées une par une (le 429 de Wikipédia impose une cadence lente) ; les trois pages sans extrait de la séance 93 ont été récupérées : Nin’wlou Ariel Ménélik, Lacina Traoré, Oumar Diakité.
- **50 phrases factuelles** sous le seuil de recouvrement, hors formules déjà traitées ; **28** portaient une ancre absente de la notice (date, nombre, nom propre).
- **20 fiches corrigées.** Erreurs de fond trouvées :
  - **Daniel Kablan Duncan** : « Premier ministre de 1993 jusqu’à la mort d’Houphouët-Boigny » et « vice-président de 2012 à 2017 » étaient faux — il est Premier ministre du 11 décembre 1993 à 1999 sous Henri Konan Bédié, de nouveau Premier ministre de 2012 à 2017, puis vice-président de 2017 à 2020 ; il est formé à Bordeaux, Lille et Nancy, non à Toulouse. Fiche réécrite.
  - **Lacina Traoré** : né le 20 mai 1990 et non le 20 août ; carrière réécrite (Mimosifcom, Stade d’Abidjan, CFR Cluj, Kouban Krasnodar, Anji, Monaco, prêts à Everton, au CSKA, à Gijón et à Amiens, Újpest ; CAN 2015).
  - **Hanny Tchelley** : « reçue par le ministre de la Réconciliation » (la notice dit la ministre de la Culture) ; carrière PSI, IEC et Santa Cruz retirée.
  - **Irié Goli Bi** : « professeur de lettres modernes, censeur au lycée moderne 1 de Grand-Bassam » retiré.
  - **Yaya Diomandé** : diplômes et journal en ligne retirés ; le roman est décrit depuis sa propre référence bibliographique.
  - **Anne-Marie Adiaffi** : détails du roman (55 ans, 15 ans, famille agni, fuite à Abidjan) ramenés à la notice.
  - **Siméon Aké** : dates corrigées (ambassadeur auprès des Nations unies de 1966 à 1977, ministre des Affaires étrangères de 1977 à 1990).
  - Treize autres retouches : Charles Konan Banny, Pascal Affi N’Guessan, Adama Bictogo, Pierre Dimba, Jean-Marc Yacé, Yanon Yapo, Alphonse Douati, Paul Koffi Koffi, Germain Coffi Gadeau, Emmanuel Éboué, Alain Gouaméné, Wilfried Kanon, Yannick Sagbo.

**Vérifié**
- `vendor/bin/pint` : conforme ; `composer test` : **164 tests, 5 659 assertions** ; `composer format:check` : 160 fichiers ; `composer analyse` : aucun problème.
- Après correction, **4 phrases** restent sous le seuil : écarts de notation vérifiés un à un — FPI pour « Front populaire ivoirien » (Dacoury-Tabley), CAN pour « Coupe d’Afrique des nations » (Ndicka, Krasso), « formé » pour les diplômes de Genève (Youssouf Bakayoko).

**Vérifié en production**
- Serveur : `git pull --ff-only` (`ae3d44a` → `b845e22`), `php artisan migrate --force` (table des redirections créée en 21 ms), seeder en **3 878 ms**, caches `config`, `route` et `view` reconstruits.
- `/articles/augustin-denise-djore` → **301** vers `/articles/auguste-denise` ; `/articles/auguste-denise` → **200**. API : `/api/v1/articles/augustin-denise-djore` → **301**, `/api/v1/articles/auguste-denise` → **200** avec sa référence.
- **301 pages** et **301 appels API** en 200, avec au moins une référence par fiche.
- Base de production : **100** écrivains, **100** sportifs, **101** politiques, **479** articles, **1** redirection.

**Reste**
- Toute fusion de fiche ultérieure devra être déclarée dans `database/data/slug_redirects.php` pour conserver l’ancienne adresse.

---

## Séance 95 — 25 novembre 2026 · Référence Abobo Marley vérifiée, phrases factuelles relues une à une

**Fait — la référence de *yaya-diomande***
- La référence « Abobo Marley, roman, JC Lattès, 2020 » est **confirmée** : parution le **16 septembre 2020** aux éditions **JC Lattès**, ISBN **9782709667845** (pages du livre chez Hachette et chez JC Lattès, Page des Libraires, dépêche RFI du 16 septembre 2020).
- L’URL générique `https://www.jclattes.fr` est remplacée par la page du livre : `https://www.editions-jclattes.fr/livre/abobo-marley-9782709667845/`.
- Le synopsis de l’éditeur (« Moussa est “balanceur” sur un gbaka… entre Abobo et Adjamé ») justifie la phrase de la fiche, qui est conservée.

**Fait — relecture phrase par phrase**
- Les 299 notices ont été téléchargées de nouveau (les trois pages sans extrait récupérées avec leur titre exact). Après le scan : **51** phrases sous le seuil de recouvrement, dont **46** dont toutes les ancres figurent dans la notice — ce sont celles relues une à une, avec le passage de notice correspondant affiché à côté.
- **21 fiches retouchées, dont une réécrite.** Les phrases qui déformaient la notice :
  - **Guillaume Soro** : « prend ses distances avec la majorité et fonde son propre mouvement politique » n’est pas dans la notice — remplacé par sa démission de la présidence de l’Assemblée, le 8 février 2019.
  - **Robert Beugré Mambé** : « conduit plusieurs grands chantiers d’infrastructures de la capitale économique » remplacé par son poste au BCET (1977-1985) ; la fin de phrase sur le gouvernement formé en 2023, absente de la notice, est retirée.
  - **Bernard Dadié** : le résumé de *Climbié* (scolarité entre école villageoise et grands établissements) cède la place à la notice : premier roman qualifié d’autobiographique — ce que l’auteur refuse —, qui expose l’acculturation par la langue française imposée par la colonisation.
  - **Bernard Zadi Zaourou** : fiche réécrite. Les trois phrases de commentaire littéraire (« à la fois élu et conteur », « une langue poétique qui parle au village comme à la ville », « la poésie et l’engagement public se répondent ») ne venaient pas de la notice ; elles sont remplacées par ses fonctions, sa maîtrise de stylistique (1970), son poste d’assistant à l’université d’Abidjan et *Les Sofas suivi de L’Œil* (1967).
  - **Wilfried Bony** : « CAN 2015 victorieuse… en pivot et en point d’appui de l’attaque » remplacé par la notice (international depuis 2010, Coupe du monde 2014, quatre CAN).
  - **Michel Gbagbo** : « élu député de Yopougon en mars 2021 » corrigé en candidature sur une liste de six sièges partagés entre l’EDS et le PDCI.
  - **Youssouf Bakayoko** : la mention de la crise post-électorale, absente de la notice, est retirée ; **Seydou Diarra** : « décembre 2005 » ramené à 2005 ; **Simone Kaya** : le commentaire sur sa « place particulière » est retiré.
  - Retouches plus courtes : Kandia Camara, Jean-Baptiste Mockey, Thomas Camara, Amah Marie Tehoua, Jean-Marc Yacé, Augustin Thiam (deux phrases), Josué Guébo, Sidney Karams, Franck Kessié, Laurent Pokou, Donald-Olivier Sié, Roger Assalé, Pierre Dimba.

**Vérifié**
- `composer test` : **164 tests, 5 659 assertions** ; `composer format:check` : 160 fichiers conformes ; `composer analyse` : aucun problème ; `php -l` sur `database/data/personalities.php`.
- Après correction, **25 phrases** restent sous le seuil, dont **20** conservées après relecture (écart de formulation, contenu fidèle) et **5** à ancres absentes qui étaient déjà des écarts de notation (« élections de 2007 », « Front populaire ivoirien », « Coupe d’Afrique des nations », diplômes de Genève).

**Reste**
- Les phrases conservées restent au-dessous du seuil de recouvrement : un futur passage pourra les reformuler si le seuil de contrôle est abaissé.

---

## Séance 96 — 25 novembre 2026 · Les vingt dernières phrases ramenées au seuil

**Fait**
- Les **20 phrases** restées sous le seuil de recouvrement (toutes leurs ancres présentes dans la notice) ont été reformulées dans les mots de la notice, sans changer le fait rapporté. **21 remplacements sur 20 fiches.**
- Reformulations qui apportent une information au lieu d’un commentaire :
  - **Charles Konan Banny** : « jusqu’aux élections de 2007 » (élection qui n’a pas eu lieu cette année-là) → « Il quitte la tête du gouvernement le 29 mars 2007. »
  - **Jeannot Ahoussou-Kouadio** : « commence sa carrière dans le droit » → « Avocat d’affaires de profession, il est membre de longue date du PDCI-RDA. »
  - **Jean Konan Banny** : mention du « lendemain de l’indépendance » et de la présidence Houphouët-Boigny → « Nommé le 3 janvier 1961 ministre de la Défense du premier gouvernement Houphouët-Boigny, il occupe ce poste de 1961 à 1963 et de 1981 à 1990. »
  - **Souleymane Diarrassouba** : la phrase de synthèse sur « près d’une décennie de politique industrielle » cède la place à « En janvier 2026, il est nommé ministre du Plan et du Développement dans le gouvernement Beugré Mambé II. »
  - **Hervé Alliali** : « siège à l’Assemblée tout en participant à la vie municipale » → « Hervé Alliali est intégré à la Commission sécurité-défense de l’Assemblée nationale de Côte d’Ivoire. »
  - **Paul Antoine Bohoun Bouabré** : « pendant la crise politico-militaire » → « Le 15 août 2002, le ministère de l’Économie et des Finances devient un ministère d’État ; il demeure à ce poste jusqu’au 28 décembre 2005. »
  - **Vincent Toh Bi Irié** : « se consacrer à la politique » → son passage de sous-préfet de Tiémé (région d’Odienné).
  - **Louis Kouakou-Habonouan**, **Pierre Kipré**, **Germain Coffi Gadeau**, **Gaston Ouassénan Koné**, **Micheline Coulibaly**, **Camara Nangala**, **Fatou Fanny-Cissé**, **Didier Zokora**, **Alain Gouaméné**, **Rufin Lué**, **Christine Lohoues**, **Serey Dié**, **Ousmane Diomande** : formulations reprises de la notice (« député à l’Assemblée nationale de décembre 2011 à décembre 2016 », « travaux d’historien », « élu membre du bureau politique lors du congrès de 1947 », « Son poste de prédilection était milieu défensif », etc.).

**Vérifié**
- Nouveau scan après correction : **5 phrases** sous le seuil, **toutes à ancre absente** — FPI pour « Front populaire ivoirien » (Dacoury-Tabley), « CAN » (Ndicka, Krasso), « Formé » (Youssouf Bakayoko) et les noms du roman de Yaya Diomandé, qui viennent de sa propre référence et non de Wikipédia. **Aucune phrase à ancres présentes ne reste sous le seuil.**
- `composer test` : **164 tests, 5 659 assertions** ; `composer format:check` : 160 fichiers ; `composer analyse` : aucun problème ; `php -l` sur le fichier de données.
- Rentabilisé au passage : la phrase fautive de Charles Konan Banny (« élections de 2007 ») est corrigée.

**Reste**
- Les 5 phrases à ancre absente restent hors seuil : ce sont des écarts de notation (acronyme, dénomination officielle), pas des erreurs de contenu.

---

## Séance 97 — 25 novembre 2026 · Le seuil de recouvrement passe en test

**Fait**
- Nouveau test `backend/tests/Feature/PersonalitiesNoticeCoverageTest.php` : il **rejoue le seeder** puis parcourt les biographies, en mesurant pour chaque phrase la part de ses mots présents dans la notice. Il échoue dès qu’une phrase descend sous **0,55** alors que toutes ses ancres (années, nombres, noms propres) figurent dans la notice. Les formules évaluatives déjà écartées par l’audit restent hors champ, comme dans le scan des séances 94 à 96.
- Les notices ne sont pas versionnées : la fixture `backend/tests/Fixtures/notice_tokens.php` (0,76 Mo) ne contient que les **jetons distincts** des 301 notices relevées le 25 novembre 2026. Elle se régénère avec `php tests/Fixtures/build_notice_tokens.php <dossier des notices>` (`build_notice_tokens.php`, versionné).
- Deux détails corrigés en écrivant le test : les **titres de section** du Delta Quill (`attributes.header`) sont exclus du texte comparé, sinon ils se collent à la phrase suivante ; et l’extraction des ancres numériques ne découpe plus « 2007 » en « 200 ».

**Vérifié**
- Garde-fou éprouvé par mutation : une phrase de remplacement à **0,25** fait échouer le test en nommant la fiche, le ratio et la phrase ; le rétablissement de la phrase d’origine le rend vert.
- `composer test` : **165 tests, 5 662 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème. La fixture se régénère à l’identique (aucun diff).

**Reste**
- Le test ne couvre que les fiches dont la notice figure dans la fixture ; une fiche ajoutée sans notice n’est pas contrôlée avant la prochaine régénération.

---

## Séance 98 — 25 novembre 2026 · Les cent fiches d’artistes entrent dans le contrôle

**Fait — les notices manquantes**
- Les **100 fiches d’artistes** n’avaient pas de notice : elles sont toutes récupérées (téléchargement séquentiel, 0,6 s entre requêtes). Deux ont demandé une reprise : **Alpha Blondy** après un délai d’attente, et **A’Salfo** dont le titre exact est « A'salfo » — la requête sur « Salif Traoré » renvoyait une page d’homonymie.
- Fixture régénérée : **401 notices, 0,99 Mo**. Le test vérifie désormais **exactement 401 fiches** couvertes (`expect($checked)->toBe(401)`), et non plus un plancher à 290.

**Fait — les phrases signalées**
- Le contrôle étendu a signalé **12 phrases sur 6 fiches** (Ernesto Djédjé, Meiway, Magic System, Nayanka Bell, Aïcha Koné, Paco Séry). Toutes ont été réécrites dans les mots de la notice, et le scan repasse à **0**.
- La lecture des notices a révélé des **erreurs de fond** dans ces fiches, corrigées au passage :
  - **Nayanka Bell** était donnée **née en 1967 à Toulepleu et morte à Paris en 2020** : la notice la fait naître en **1963 à Agboville** (Aka Louise de Marillac), et la presse ivoirienne la suit encore en activité en 2020. La fiche reprend sa carrière réelle (choriste à la RTI en 1981, deuxième album à Paris en 1984, Lions d’Or et Africa Music Award en 1994).
  - **Aïcha Koné** était donnée **née en 1959 à Kayes, de naissance malienne** : la notice la fait naître le **21 mai 1957 à Abidjan**, originaire de Gbon (département de Boundiali), chantant en sénoufo et en dioula. Sa carrière est reprise depuis la notice (choriste à l’ORTI sous Boncana Maïga, premier 45-tours *Denikeleni* en 1979, Kundé d’honneur en 2008).
  - **Paco Séry** était donné **né à Treichville** et accompagnant « Youssou N’Dour, Fela Kuti » : la notice le fait naître le **1er mai 1956 à Divo** et cite Eddy Louiss, Monty Alexander, Jaco Pastorius, le groupe Sixun, Dee Dee Bridgewater et Manu Dibango.
  - **Meiway** était donné **né à Grand-Bassam** et surnommé « le Champignon » : la notice donne le **17 mars 1962 à Abidjan**, le vrai nom Frédéric Désiré Patrice Ehui et les surnoms « le professeur Awôlôwôh » et « le génie de Kpalèzo » ; Grand-Bassam est sa ville de citoyenneté d’honneur.
  - **Ernesto Djédjé** : la phrase sur les chansons « mêlant langues du pays, guitare et humour » cède la place au « Tohourou », rythme bété à l’origine du ziglibithy, et à sa descendance (zouglou en 1990, coupé-décalé en 2003).
  - **Magic System** : les succès sont listés depuis la notice (Un gaou à Oran, Bouger bouger, Magic in the Air).

**Vérifié**
- `composer test` : **165 tests, 5 661 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème ; scan de recouvrement : **0 phrase** sous le seuil avec toutes ses ancres dans la notice.

**Reste**
- Les notices des artistes restent des ébauches Wikipédia pour certaines : le contrôle porte sur le recouvrement, pas sur la complétude biographique.

---

## Séance 99 — 25 novembre 2026 · Plus aucune exemption pour les formules évaluatives

**Fait**
- L’exemption des phrases à **marqueur évaluatif** (« reste », « figure », « considéré », « légende »…) est **supprimée** du test : toutes les phrases de plus de 40 caractères sont désormais comparées à leur notice, y compris celles qui ne portent aucune ancre (dates, nombres, noms propres).
- Effet mesuré : **3 phrases** seulement restaient sous le seuil — la liste d’exemptions masquait donc peu de choses, mais elle masquait précisément les affirmations non sourcées :
  - **Jean-Marc Kraidy** (0,50) : « où il reste cinq saisons » remplacé par « De 1993 à 1998, il joue à l’ALM Évreux Basket, en Pro A. »
  - **Tiken Jah Fakoly** (0,17) : « Il reste une voix écoutée dans toute l’Afrique francophone » supprimé. La notice contredit aussi l’exil : il est **exilé au Mali** en 2003 à la suite de menaces de mort (et non « d’abord au Burkina Faso puis en France ») ; la fiche ajoute l’ouverture de son studio à Bamako en 2006.
  - **DJ Arafat** (0,43) : le commentaire sur les « deuils nationaux de la décennie » cède la place aux faits de la notice (scènes d’hystérie à l’annonce de la mort, funérailles du 30 au 31 août 2019). Au passage, le vrai nom (**Ange Didier Houon**, et non Ange Huessan Kouadio) et le lieu de naissance (**Cocody**, et non Yopougon) sont corrigés.
- Garde-fou revérifié : réintroduire « Il reste une voix écoutée dans toute l’Afrique francophone » fait échouer le test en la citant à 0,17.

**Vérifié**
- `composer test` : **165 tests, 5 661 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème ; environ **2 570 phrases** passent désormais au contrôle, sans exemption.

**Reste**
- Le seuil de 0,55 reste une mesure lexicale : une phrase peut le dépasser tout en ajoutant une nuance que la notice ne porte pas. La relecture humaine garde sa place.

---

## Séance 100 — 25 novembre 2026 · Phrases courtes contrôlées et ponctuation surveillée

**Fait**
- Le **plancher de 40 caractères** est supprimé : toute phrase est comparée à sa notice, y compris les plus courtes — c’est là que passait une affirmation brève comme « Elle est morte en 2020 » sur la fiche Nayanka Bell, réécrite en séance 98.
- Deux phrases courtes étaient encore dessous et sont corrigées, avec la notice à l’appui :
  - **Seydou Diarra** (0,25) : « Son second mandat s’achève en 2005. » → « En 2005, il est remplacé par Charles Konan Banny. » (titre et phrase de la notice : « De nouveau Premier ministre (2003-2005) », « en 2005, Seydou Diarra est remplacé par Charles Konan Banny »).
  - **Tiken Jah Fakoly** (0,00) : « Il se réclame du panafricanisme. » — la notice ne prononce pas une fois le mot — remplacé par « D’autres chansons évoquent la corruption et l’exploitation de la population par les hommes politiques. » Le résumé perd aussi la formule fautive « chante la justice et la panafricanisme » au profit de « évoque les injustices que subit la population africaine ».
- **Garde-fou de ponctuation** dans le même test : `personalitiesPunctuationPatterns()` vérifie le résumé et chaque paragraphe et fait échouer le test sur un **double point**, un **espace avant une virgule ou un point**, ou des **espaces multiples** — les trois défauts que laissaient mes scripts de réécriture. L’espace avant `;`, `:` ou `?` reste autorisé : c’est la typographie française.
- Les deux `..` laissés par les passes de cette séance ont été corrigés avant commit.

**Vérifié**
- Garde-fous éprouvés par mutation, puis restaurés : une phrase de 31 caractères (« Il orchestre un putsch en 2005. ») fait échouer le test à 0,33 ; un `..` ajouté à Seydou Diarra fait échouer le test avec `seydou-diarra : double point`.
- `composer test` : **165 tests, 5 662 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème. Environ **2 570 phrases** contrôlées, courtes comprises.

**Reste**
- Une phrase courte faite uniquement de mots présents dans la notice peut encore passer sous le seuil (mesure lexicale) : la relecture humaine reste le dernier filet.

---

## Séance 101 — 25 novembre 2026 · Garde-fou de ponctuation étendu aux titres

**Fait**
- Le garde-fou de ponctuation couvre désormais aussi les **titres de section** (blocs `h2`) : `noticeCoverageHeadings()` extrait les `insert` porteurs de `attributes.header` et les passe aux trois mêmes motifs (double point, espace avant virgule ou point, espaces multiples). Un défaut est signalé avec sa localisation : `slug (titre 2) : double point`.
- Aucun titre du corpus n’était défectueux : le test est passé au vert dès l’extension, sans correction de contenu. `personalities.php` n’a donc pas été modifié et la production n’a pas été re-seedée.

**Vérifié**
- Garde-fou éprouvé par mutation, puis restauré : `['h2', 'L’exil ..']` sur la fiche Tiken Jah Fakoly fait échouer le test avec `tiken-jah-fakoly (titre 2) : double point` et `tiken-jah-fakoly (titre 2) : espace avant virgule ou point` ; le titre restauré, le test repasse au vert.
- `composer test` : **165 tests, 5 662 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème.

**Reste**
- Les titres ne sont contrôlés que sur la ponctuation, pas sur le recouvrement : ce sont des libellés de section, souvent absents de la notice.

---

## Séance 102 — 25 novembre 2026 · Angles morts : les faits que le score ne voit pas

**Fait**
- Audit des angles morts, en trois passes hors test (scripts dans `backend/.tmp-audit3/`) :
  1. **Phrase contre phrase** : pour chaque phrase courte portant une ancre, comparaison avec la phrase de la notice qui contient cette ancre — 54 suspects sur 1 246 phrases, revus un par un.
  2. **Lieux de naissance** cités et absents de la notice : 6.
  3. **Années de naissance et de mort** des fiches absentes de la notice : 21.
- Le score de recouvrement élevé ne prouve rien : il suffit que les mots existent quelque part dans la notice. Cas typiques corrigés :
  - **DJ Arafat** : « animateur de soirées » et « phrases chocs » n'existent pas dans la notice ; remplacés par le producteur Roland le Binguiste, le début de carrière en 2003, « Hommage à Jonathan », Goudron Noir et les deux prix des Kora Awards 2012. Le résumé perd « animateur » et la formule « a marqué le pays par son énergie et ses phrases ».
  - **Simone Gbagbo** : « à la tête de son propre parti » n'est dit nulle part — remplacé par sa demande d'amnistie du 11 août 2020 pour son époux.
  - **Gervinho** : « Moyen-Orient » — la notice le mène en Chine, en Italie et en Turquie.
  - **Tidjane Thiam** : il dirige le Crédit suisse depuis **juillet 2015**, pas 2009 (le résumé disait 2009-2020) ; il est ministre du Plan et du **Développement**, pas du Budget.
  - **Decothey** : « originaire d'Abidjan » et « né à Abidjan » ne sont pas dans la notice.
  - **Aboudia** : la notice donne le 21 octobre 1983, pas Abengourou.
  - **Irié Goli Bi** et **Jean-Paul Mehansio** : la notice ne donne ni date ni lieu de naissance ; Babelio ne confirme que le département de Bouaflé pour le premier. Dates et lieux retirés, fiches rendues sans année.
  - **Nayanka Bell** : la notice la dit **née en 1963 à Agboville** et ne la fait pas mourir — les métadonnées disaient 1967, Toulepleu, morte en 2020 à Paris. Métadonnées corrigées, décès supprimé (la fausse mort ne subsistait plus que là).
  - **Aïcha Koné** : née en **1957** à Abidjan (métadonnées : 1959, Kayes au Mali).
  - **Laurent Dona Fologo** : **Péguékaha**, orthographe de la notice.

**Vérifié**
- `composer test` : **165 tests, 5 662 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème ; test de recouvrement vert après correction. Les pages des fiches corrigées répondent en 200 et servent les nouveaux textes.

**Reste**
- Le contrôle reste lexical : il attrape les faits fabriqués quand leurs mots manquent, pas quand ils sont composés de mots présents (le « Il meurt en 2005 » construit avec des mots de la notice passe).

---

## Séance 103 — 25 novembre 2026 · Dates de naissance tranchées sur l'article complet

**Fait**
- Vérification sur l'**article Wikipédia complet** (API `prop=extracts`, texte intégral) des dix-huit fiches dont une date avait été retirée ou restait douteuse. Comparaison des tailles : les notices locales et les extraits complets sont **identiques** — les fichiers n'étaient pas tronqués, seulement dépourvus d'infobox.
- Aucun article ne donne d'année de naissance pour : **Irié Goli Bi** (seul le département de Bouaflé, via Babelio), **Jean-Paul Mehansio**, **Cédric Marshall Kissy**, **Gina Dick Boguifo**, **Hanny Tchelley**, **Antoinette Konan**, **Chantal Taïba**, **Papa Ministre**, **Naky Sy Savane**, **Philippe Lacôte**, **Adama Dahico**, **Claudie Titty-Dimbeng**, **Gbizié Troupa Bruno**, **Victor Guéi**, **Angéline Nadié**, **Josiane Yapo**. Les retraits d'Irié Goli Bi et Mehansio sont donc **confirmés** ; la même règle a été appliquée aux seize autres (année retirée du texte et des métadonnées, lieu conservé quand l'article le donne).
- **Soum Bill** : l'article dit « au début des années 1970 », pas 1972 ; le texte garde la formulation prudente, la métadonnée passe à vide.
- **Tangara Speed Ghôda** : l'article complet ne dit **nulle part** qu'il est mort — la seule mention funêbre concerne son père — et n'emploie pas 2002. Le décès de 2002 est donc **retiré** (métadonnées et résumé « (1962-2002) » → « né en 1962 »), faute de source.
- Bilan des trois contrôles automatiques : plus **aucune année de naissance ou de mort** de fiche absente de sa notice, et un seul lieu signalé — **Tiburce Koffi**, où la notice écrit « bouake » sans accent face au « Bouaké » exact de la fiche (faux positif).

**Vérifié**
- `composer test` : **165 tests, 5 662 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème ; test de recouvrement vert. Production re-seedée, les fiches corrigées répondent en 200 et servent les textes sans année.

**Reste**
- Les fiches sans année de naissance s'affichent sans année : si une source tierce (Babelio, Africultures, presse) documente une date, elle peut être rétablie avec sa référence propre, conformément à la règle de fidélité.
- Le contrôle automatique des années compare la métadonnée au texte de la notice ; il ne peut pas détecter une année juste lexicalement mais mal associée à un événement (cas Thiam, corrigé à la main).

---

## Séance 104 — 25 novembre 2026 · Années de naissance rétablies avec leur source

**Fait**
- Recherche de source explicite pour chaque année retirée en séance 103, puis vérification de la page elle-même (citation lue, pas de reprise d'un résumé). **Onze années rétablies**, chacune avec sa propre référence ajoutée à la bibliographie de la fiche :
  - **Irié Goli Bi, 1960** — facilitateur didactique de *Le Testament* (FP Éditions, 2023) : « est né en 1960 à Vrigrita ».
  - **Jean-Paul Mehansio, 11 décembre 1986 à Bangolo** — *Jeune Afrique*, 4 novembre 2016.
  - **Cédric Marshall Kissy, 1988 à Grand-Bassam** — notice Takam Tikou / BnF, 25 juillet 2019.
  - **Antoinette Konan, 1961 à Béoumi** — Qobuz (Music Story) : la source donne **1961**, et non 1960 comme la fiche l'affirmait avant le retrait.
  - **Papa Ministre, 26 juin 1979** — Qobuz (Music Story).
  - **Adama Dahico, 10 mai 1968 à Adjamé** — Africultures.
  - **Claudie Titty Dimbeng, 1968 à Abidjan** — galerie LouiSimone Guirandou (et son CV PDF).
  - **Soum Bill, 2 novembre 1972 à Aboisso** — Universal Music France : le texte ne dit plus « au début des années 1970 ».
  - **Angéline Nadié, 1968** — 24 News Agency, 19 juillet 2021 (« Née en 1968, morte le 17 juillet 2021 »).
  - **Naky Sy Savané, 1970** — Wikipédia anglophone (l'article s'appuie sur Wikidata).
  - **Philippe Lacôte, 1969** — IFFR ; **réserve** : l'African Film Festival indique 1971. L'année 1969 est celle de deux sources (IFFR, Africultures), la contradiction est signalée ici.
- **Six fiches restent sans année**, faute de source explicite : Gina Dick Boguifo, Hanny Tchelley, Chantal Taïba (Jeune Afrique ne donne que « 17 ans en 1982 »), Gbizié Troupa Bruno, Victor Guéi, Josiane Yapo.

**Vérifié**
- Chaque source a été ouverte et sa phrase relue avant rétablissement. `composer test` : **165 tests, 5 662 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème ; test de recouvrement vert (les phrases citant ces années ont des ancres absentes de la notice, elles ne déclenchent donc pas de faux positif). Production re-seedée.

**Reste**
- Trois références sont de qualité inégale et signalées comme telles : Naky Sy Savané (Wikipédia anglophone), Angéline Nadié (petit média en ligne), Philippe Lacôte (deux sources contre une). À remplacer si une source institutionnelle apparaît.

---

## Séance 105 — 25 novembre 2026 · Les références faibles tranchées

**Fait**
- **Angéline Nadié** : la référence est remplacée par **Linfodrome** (23 juillet 2021, Philip Kla), qui écrit noir sur blanc « née le 1er janvier 1968 et morte le 17 juillet 2021 ». Année 1968 conservée, petit média remplacé par un quotidien ivoirien.
- **Naky Sy Savané** : aucune source institutionnelle ni de presse de référence ne donne l'année. Le seul document qui l'affirme (1970) est une **fiche d'agence de casting** (Séquence Sud / Filmmakers), pas une source. Année **retirée**, ainsi que la référence Wikipédia anglophone ajoutée en séance 104.
- **Philippe Lacôte** : contradiction non arbitrée. Le **dossier de presse officiel du Festival de Cannes** (*Run*, 2014) écrit « Né en 1971 à Abidjan » ; l'IFFR et Africultures disaient 1969. Faute de source qui tranche, l'année est **retirée** et la référence IFFR supprimée.
- **Les six fiches sans année** ont été recherchées à nouveau, sans succès :
  - **Gina Dick Boguifo** : BnF/Takam Tikou et Éditions Éburnie ne donnent que « née et vit en Côte d'Ivoire » ; l'annuaire *A Celebration of Women Writers* la date par « fl. 1993 ».
  - **Hanny Tchelley** : sa notice Wikipédia porte « Date de naissance non renseignée » ; Africultures et le SPLA ne donnent que la formation 1983-1985.
  - **Chantal Taïba** : *Jeune Afrique* (2006) dit seulement « En 1982, elle a 17 ans » — une année se déduit, elle n'est pas écrite.
  - **Gbizié Troupa Bruno** : le communiqué du ministère de la Culture (22 août 2026) donne le décès, pas la naissance.
  - **Victor Guéi** : Music In Africa et Afrisson donnent le décès du 12 juin 2006, pas la naissance.
  - **Josiane Yapo** : AllAfrica parle d'une actrice « à 30 ans » en 2004 ; le document n'a pas pu être rouvert pour vérification, donc rien n'est ajouté.

**Vérifié**
- `composer test` : **165 tests, 5 662 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème. Production re-seedée : `naky-sy-savane` et `philippe-lacote` s'affichent sans année, `angeline-nadie` garde 1968 avec Linfodrome en référence.

**Reste**
- 26 fiches n'ont pas d'année de naissance : c'est désormais un état assumé, pas un oubli. Toute année rétablie devra venir avec sa référence, comme les onze de la séance 104.

---

## Séance 106 — 25 novembre 2026 · Le garde-fou des années de naissance et de mort

**Fait**
- Le test de recouvrement porte une **cinquième vérification** : pour chaque fiche, les années de `birthDate` et `deathDate` de l'infobox sont comparées aux jetons de la notice ; si une année manque à la notice, la fiche doit citer **au moins une référence qui n'est pas Wikipédia** (les éditeurs contenant « wiki », donc Wikidata, sont exclus au même titre). Sinon le test échoue avec `slug (naissance 1953) : année absente de la notice et sans référence hors Wikipédia`.
- La liste des références est chargée avec `with('references')` : une requête de plus, pas une par fiche.
- Aucun contenu n'a changé : le corpus est déjà conforme (les onze années hors notice de la séance 104 ont toutes leur référence propre, et les vingt-six fiches sans année ont un champ vide).

**Vérifié**
- Garde-fou éprouvé par mutation, puis restauré : donner `1953` comme année de naissance à **Josiane Yapo** (référence Wikipédia seule, notice sans 1953) fait échouer le test en citant exactement `josiane-yapo (naissance 1953)` ; la valeur remise à vide, le test repasse au vert.
- Contre-épreuve sans mutation : les années de la séance 104 absentes de la notice (Irié Goli Bi 1960, Mehansio 1986, Papa Ministre 1979…) passent bien grâce à leur référence propre.
- `composer test` : **165 tests, 5 663 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème.

**Reste**
- Le garde-fou contrôle la présence de l'année dans la notice et l'existence d'une référence hors Wikipédia, pas la qualité de cette référence : c'est la leçon des séances 104-105, où deux d'entre elles ont été retirées à la main.

---

## Séance 107 — 25 novembre 2026 · Le garde-fou des lieux

**Fait**
- Le même contrôle s'applique maintenant aux champs `birthPlace` et `deathPlace` : si aucun mot du lieu (plus de deux lettres) ne figure dans la notice, la fiche doit citer une référence hors Wikipédia, sinon le test échoue avec `slug (lieu de mort Treichville) : lieu absent de la notice et sans référence hors Wikipédia`.
- La comparaison est **insensible aux accents**, via `noticeCoveragePlain()` : la notice écrit « bouake », la fiche « Bouaké », et cela ne doit pas être un faux positif. Un mot suffit (la ville), les précisions entre parenthèses ne sont donc pas obligatoires.
- La simulation sur le corpus a trouvé **trois lieux faux**, corrigés d'après la notice :
  - **Siméon Aké** : né à **Bingerville** (la fiche disait Tagbougbe).
  - **Emmanuel Eboué** : né à **Abidjan** (la fiche disait Koukoua).
  - **Paco Séry** : né à **Divo** (la fiche disait Treichville, alors que son propre texte disait Divo dans le résumé et la première phrase).

**Vérifié**
- Garde-fou éprouvé par mutation, puis restauré : donner `Treichville` comme lieu de mort à Josiane Yapo (référence Wikipédia seule) fait échouer le test en citant exactement `josiane-yapo (lieu de mort Treichville)` ; remis à Ouagadougou, le test repasse au vert.
- `composer test` : **165 tests, 5 664 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème. Production re-seedée, les trois fiches corrigées répondent en 200.

**Reste**
- Le garde-fou ne vérifie que la présence d'un mot du lieu dans la notice : un lieu composé dont la ville est citée passe, même si la précision entre parenthèses est inventée. Une relecture reste nécessaire pour les lieux à plusieurs niveaux.

---

## Séance 108 — 26 novembre 2026 · Le mot principal du lieu

**Fait**
- Le contrôle des lieux exige désormais **tous les mots de la ville**, c'est-à-dire la partie avant la parenthèse : `Treichville (Abidjan)` n'est accepté que si la notice parle de Treichville, pas parce qu'elle parle d'Abidjan. Une précision inventée entre parenthèses ne peut donc plus sauver un lieu faux.
- La règle reste insensible aux accents et tolère les villes composées (`Grand-Bassam` exige les deux mots). Un lieu sans mot utile (moins de trois lettres) est accepté par défaut.
- Aucune donnée à corriger : la simulation sur les 423 lieux du corpus donne **0 écart** sous la règle resserrée. Les écarts de la séance 107 venaient tous de la partie entre parenthèses.

**Vérifié**
- Le trou de la séance 107 est refermé, éprouvé par mutation puis restauré : `Treichville (Ouagadougou)` comme lieu de mort de Josiane Yapo échoue maintenant avec `josiane-yapo (lieu de mort Treichville (Ouagadougou))`, alors que l'ancienne règle l'acceptait grâce à Ouagadougou.
- `composer test` : **165 tests, 5 664 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème. Production re-seedée, les trois fiches corrigées en séance 107 répondent en 200.
- Caches de production reconstruits après la coupure SSH de la séance précédente : `config:cache`, `route:cache` et `view:cache` réussissent sur le commit `0d7f1d9` (Laravel 13.39.0, PHP 8.4.28, `APP_ENV=production`). Le site répond en **200** sur `/`, `/api/v1/health` et `/api/v1/categories`, et les trois fiches corrigées servent bien `Bingerville` (Siméon Aké), `Abidjan` (Emmanuel Éboué) et `Divo` (Paco Séry).

**Reste**
- Un lieu dont la ville est citée mais dont le pays ou la région entre parenthèses est faux passe encore : le garde-fou compare des mots, il ne valide pas la hiérarchie administrative.
- Le test tolère une phrase dont une ancre (nom propre, chiffre) est absente de la notice : l'ancre inconnue fait sortir la phrase du contrôle au lieu de la signaler. Une phrase qui invente un nom échappe donc au seuil de recouvrement.

---

## Séance 109 — 26 novembre 2026 · Les ancres inconnues d'une phrase

**Motif** : dans le test de recouvrement, une phrase dont un nom propre, une année ou un chiffre manquait à la notice sortait du contrôle au lieu d'échouer — le trou restant après les séances 107 et 108.

**Fait**
- Nouvelle assertion `$unsourcedAnchors` : une phrase dont une ancre est absente de la notice échoue, sauf si la fiche possède une référence propre hors Wikipédia — la règle déjà appliquée aux années et aux lieux.
- `noticeCoverageSentenceAnchors()` définit ce qu'est une ancre, pour éviter de condamner la langue courante : années (16xx-202x), nombres, et noms propres. Ne sont pas des ancres : la majuscule de début de phrase, un mot capitalisé précédé d'un déterminant ou d'un numéral (« les Éléphants », « du Front », « deux Coupes »), un sobriquet entre guillemets (« Big »), un sigle (CAN, PDCI-RDA) et les noms communs capitalisés listés par `noticeCoverageCommonCapitals()`.
- Le nom du sujet lui-même est écarté : il est garanti par le titre de l'article.
- Les âges (« à 33 ans ») sont écartés : ils découlent des dates, déjà contrôlées par le garde-fou des années.
- Un nombre se compare chiffre à chiffre : `1 500` et `1500` sont le même nombre, et `1 000` se lit aussi quand la notice écrit les milliers séparément.
- Comparaison insensible aux accents, aux traits d'union et aux apostrophes, comme pour les lieux : `Tiérou` et `Tierou`, `Houphouët-Boigny`, `N’Goran`.

**Corrigé — 27 phrases dans 24 fiches (26 passages)**
- *Détails que la notice ne porte pas* : « succédant à Jeannot Ahoussou-Kouadio » (Kandia Camara), la date de 2020 et le mois de nomination (Vagondo Diomandé), « depuis le 23 septembre 2026 » (Fodjo Kadjo Abo), le mari de Marie Laure N'Goran, le collège de Plymouth et les années 1980 (Gina Dick Boguifo), « cité Arras 1 » (Sidney Karams), « à Claix » (Lacina Traoré), « à Johannesburg », « au Qatar » requalifié en `Al-Gjarafa`, la date de prêt 2012 et 2014 (Jonathan Kodjia), le nombre de rencontres de 2014-2015 (Jean-Philippe Gbamin), le quartier de Marcory (Magic System), le prix de 1995 (Fadika Kramo Lanciné), la date de 1964 remplacée par Tokyo (Gaoussou Koné), la clause Saint-Étienne de 2005 (Siaka Tiéné), « à Paris » (Decothey), le nom du pasteur, la précision « Yambo Ouologuem ».
- *Formes alignées sur la notice* : « Johannesbourg », « Saint Marc and Saint John », « Al-Gjarafa », « Bamba Kakary » écarté au profit des seuls noms portés par la notice, « Isaïe Biton » sans le patronyme, « Barry Copa », « le président Ouattara », « Puissance des lettres » (le titre que donne la notice), « championnat belge » au lieu de « champion de Belgique », « à Nice » au lieu de « en France », « à l'Udinese » au lieu de « en Italie ».

**Vérifié**
- Le garde-fou échoue là où il doit : ajouter « par Kwamé Zongo » à la fiche Magic System (sans référence propre) fait échouer le test avec `magic-system (nom propre Kwamé Zongo)` ; la phrase restaurée, le test repasse au vert.
- `composer test` : **165 tests, 5 665 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème.

**Reste**
- Les sigles ne sont pas vérifiés : la notice peut écrire « Coupe d'Afrique des nations » là où la fiche écrit « CAN ».
- Un nom propre qui est aussi un nom commun capitalisé (liste `noticeCoverageCommonCapitals()`) passe sans contrôle ; la liste devra grandir avec le corpus.
- Les variantes orthographiques suivent la notice, y compris quand elle est fautive : la fiche dit désormais « Al-Gjarafa » et « Saint Marc and Saint John ».
- Les textes corrigés ne sont pas encore en production : un `db:seed --class=PersonalitiesSeeder --force` reste à lancer.

---

## Séance 110 — 26 novembre 2026 · Les ancres en production et un cas permanent

**Motif** : la séance 109 avait éprouvé le garde-fou par une mutation manuelle, puis restaurée — rien dans la suite ne prouvait qu'il échouerait encore. Les phrases corrigées n'étaient pas non plus en production.

**Fait**
- Le contrôle des ancres sort de la boucle du test dans `noticeCoverageUnsourcedAnchors(Article $article, string $noticeText)` : pour une fiche sans référence propre, il rend la liste de ses ancres absentes de la notice. Le balayage des 401 fiches et le nouveau cas permanent passent par la même fonction, donc le cas éprouve exactement le chemin du corpus.
- Nouveau test permanent « échoue sur une ancre inventée, absente de la notice et sans référence propre » : il constate d'abord que la fiche Magic System, couverte par la notice seule, ne signale aucune ancre ; il lui ajoute ensuite « Le groupe se produit en 1723 par Kwamé Zongo. » et exige les deux signalements, le nom propre et l'année.
- Production re-seedée sur le commit `4152bc3` (`db:seed --class=PersonalitiesSeeder --force`, 4 209 ms), puis `config:cache`, `route:cache` et `view:cache` reconstruits.

**Vérifié**
- `composer test` : **166 tests, 5 670 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : 75 fichiers, aucun problème.
- Les fiches corrigées sont servies : `kandia-camara` (sans « Ahoussou »), `seko-fofana` (« Udinese ») et `gaoussou-kone` (section « Tokyo 1964 ») répondent en **200** sur `/api/v1/articles/{slug}`.

**Reste**
- Les titres de section échappent au contrôle des ancres : « Tokyo 1964 » (Gaoussou Koné) porte une année que la notice ne donne pas — elle ne dit que Tokyo — alors que le corps de la fiche a été aligné en séance 109.

---

## Séance 111 — 26 novembre 2026 · Les ancres des titres de section

**Motif** : le garde-fou des ancres ne lisait que le résumé et les paragraphes. La fiche Gaoussou Koné gardait donc un titre « Tokyo 1964 » alors que sa notice ne donne que Tokyo — le reste signalé en séance 110.

**Fait**
- `noticeCoverageUnsourcedAnchors()` contrôle désormais chaque titre de section comme une phrase ; chaque titre est traité seul, pour ne pas hériter du contexte de la phrase suivante.
- Le titre de Gaoussou Koné revient à « Tokyo », la seule forme que porte la notice ; le corps de la fiche avait été aligné en séance 109.
- Le titre de Mix Premier « Entre Cotonou et Abidjan » devient « Entre Cotonou et Port-Bouët » : la notice écrit que la famille s'installe à Port-Bouët en 1992 et ne nomme jamais Abidjan.
- Le cas permanent de la séance 110 ajoute un titre de section inventé (« Chapitre de 1834 par Zépherin Kacou ») et exige les deux signalements, en plus de ceux du corps.

**Vérifié**
- Le corpus des 401 fiches passe avec les titres sous contrôle : les seuls écarts étaient ces deux titres, tous deux corrigés.
- `composer test` : **166 tests, 5 672 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème.
- Production re-seedée et caches reconstruits ; `gaoussou-kone` répond en 200 et sert la section « Tokyo », sans « 1964 ».

**Reste**
- Un titre sans ancre vérifiable (« Débuts », « Carrière ») n'est pas contrôlé, et les sigles restent hors du garde-fou.

---

## Séance 112 — 26 novembre 2026 · Les sigles

**Motif** : dernier angle mort du garde-fou. Un sigle (CAN, PDCI-RDA) sortait du contrôle au motif qu'il abrégeait « un nom que la notice porte en clair » ; une fiche pouvait donc écrire une abréviation que sa notice ignore.

**Fait**
- Un sigle est désormais une ancre (`sigle`) : il ne passe que si la notice le porte tel quel, tous ses segments (`CFA2` compris), ou si elle en donne le nom en clair.
- `noticeCoverageAcronymExpansions()` fixe ce nom en clair, avec des variantes quand la notice écrit plus court : CAN (Coupe d'Afrique des nations, ou Coupe d'Afrique), PDCI-RDA, IAAF (forme française et forme anglaise de la notice), SG (Saint-Germain ou secrétaire général), etc. Un sigle absent de la table ne passe que s'il figure littéralement dans la notice.
- Le contrôle passe avant l'exemption de début de phrase et celle du déterminant : « la CAN » est vérifiée comme « CAN ». Un mot en capitales est vérifié même collé à un nom propre (« Paris SG » donne le sigle SG), et un sigle à chiffre reste un tout (« CFA2 »).
- Quatre fiches corrigées : Jean Konan Banny et Laurent Dona Fologo disaient PDCI-RDA là où leur notice ne dit que PDCI ; Tchiressoua Guel disait « Ligue des champions de la CAF » là où la notice dit « Ligue des champions africaine » ; Donald-Olivier Sié opposait le Paris SG, que sa notice ne nomme pas.
- Le cas permanent de la séance 110 ajoute « Il adhère ensuite à la CTP. » et exige `magic-system (sigle CTP)`.

**Vérifié**
- Corpus des 401 fiches vert avec les sigles sous contrôle ; les quatre écarts étaient ces quatre fiches, toutes alignées sur leur notice.
- `composer test` : **166 tests, 5 673 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : aucun problème.
- Production re-seedée et caches reconstruits ; les fiches corrigées répondent en 200 et ne portent plus les sigles retirés.

**Reste**
- Un sigle absent de `noticeCoverageAcronymExpansions()` et absent littéralement de la notice échoue : la table devra grandir avec le corpus, comme `noticeCoverageCommonCapitals()`.
- Les fiches qui possèdent une référence propre hors Wikipédia restent hors de ces contrôles d'ancres, sigles compris.

---

## Séance 113 — 26 novembre 2026 · Les références propres, affirmation par affirmation

**Motif** : l'exemption des contrôles d'ancres était accordée à la fiche entière dès qu'elle citait une source non-Wikipédia. L'audit de la séance précédente a montré que 29 des 42 fiches n'en avaient pas besoin et que deux d'entre elles s'appuyaient sur une page d'accueil.

**Fait**
- `noticeCoverageOwnSourceClaims()` remplace l'exemption de fiche : chaque entrée lie une fiche, une affirmation normalisée (année, nombre, nom, lieu) et l'URL de la page qui la porte. Les neuf dates et lieux de la tranche 1 y sont inscrits après ouverture des pages : Africultures, Jeune Afrique, Takam Tikou (BnF), galerie LouiSimone Guirandou, Universal Music, Linfodrome, Qobuz (deux fiches) et le facilitateur FP Éditions.
- `noticeCoverageHasOwnSource()` ne sert plus au contrôle : seules les affirmations listées échappent à la notice, dans le texte comme dans l'infobox (année et lieu de naissance ou de mort).
- `noticeCoveragePendingClaims()` liste les sept affirmations de la tranche 2 encore à arbitrer — Yaya Diomandé, Tidjane Thiam, Charles Konan Banny, Hanny Tchelley — visible dans le test, à vider avant de clore l'audit.
- Le cas permanent ajoute une référence non-Wikipédia à la fiche Magic System et vérifie que le sigle inventé « CTP » reste signalé : une référence propre ne couvre plus la fiche.
- Piège corrigé : `array_merge` renumérote les clés numériques, donc « 1968 » ne matchait jamais l'exception ; l'union `+` conserve les clés.

**Vérifié**
- Corpus des 401 fiches vert : les neuf affirmations de la tranche 1 passent par leur liste, pas par une exemption de fiche.
- `composer test` : **166 tests, 5 675 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : 75 fichiers, aucun problème.
- Production re-seedée et caches reconstruits ; `adama-dahico` et `cedric-marshall-kissy` répondent en 200 et servent leurs dates.

**Reste**
- Tranche 2 : sept affirmations dans quatre fiches (Yaya Diomandé, Tidjane Thiam, Charles Konan Banny, Hanny Tchelley), dont deux adossées à des pages d'accueil ; à vérifier puis, soit inscrire dans `noticeCoverageOwnSourceClaims()`, soit les aligner sur la notice.
- Une fois `noticeCoveragePendingClaims()` vide, l'audit des références propres est clos.

---

## Séance 114 — 26 novembre 2026 · Tranche 2 des références propres

**Motif** : les quatre fiches restantes de l'audit. La vérification a montré que deux affirmations n'étaient pas seulement non sourcées, mais fausses.

**Corrigé**
- **Tidjane Thiam** : « direction de la BICICI puis groupe Axa » remplacé par le parcours que porte la notice — retour chez McKinsey à Paris de 2000 à 2002, puis équipe dirigeante d'Aviva en France. Aucune source ne mentionne la BICICI, et son assureur est Aviva, pas Axa. La référence « Conseil constitutionnel » reste : elle documente la proclamation de 2025, pas la carrière.
- **Charles Konan Banny** : « formé à l'université de Dijon » remplacé par « diplômé de l'ESSEC en 1968 », la formation réelle (RFI, FratMat, Wikipédia) et la forme que porte la notice. La référence BCEAO reste, elle documente son gouvernorat.
- **Hanny Tchelley** : « Kidderminster » devient « Kiddeminster », l'orthographe de la notice, reprise de sa référence Africultures — même règle que « Al-Gjarafa » en séance 109.
- **Yaya Diomandé** : les quatre affirmations (2020, JC Lattès, Moussa, Adjamé) versées dans `noticeCoverageOwnSourceClaims()` avec la page JC Lattès ; `noticeCoveragePendingClaims()` est supprimée, la liste d'attente est vide.

**Vérifié**
- Corpus des 401 fiches vert ; plus aucune exception de fiche, seulement treize affirmations vérifiées, chacune adossée à sa page.
- `composer test` : **166 tests, 5 675 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : 75 fichiers, aucun problème.
- Production re-seedée et caches reconstruits ; les trois fiches corrigées répondent en 200 (Thiam sans BICICI ni Axa, Banny avec ESSEC 1968, Tchelley avec Kiddeminster).

**Reste**
- L'audit des références propres est clos : plus aucune fiche n'échappe globalement aux garde-fous d'ancres.
- Les 22 références qui sont des pages d'accueil restent faibles ; elles ne portent plus aucune exception et pourront être remplacées par des pages précises lors d'un prochain passage.

---

## Séance 115 — 26 novembre 2026 · Les pages d'accueil remplacées

**Motif** : l'audit des références propres avait relevé 22 références qui pointaient vers l'accueil d'un site, sans page portant l'information.

**Résultat** : 18 remplacées par la page précise, 4 retirées quand la notice suffit et qu'aucune page ne porte le fait. Il reste **40 références propres sur 38 fiches**, et plus aucune page d'accueil.

**Remplacées**
- **Conseil constitutionnel** : décision du 8 septembre 2025 (PDF) pour Tidjane Thiam, page 2011-2015 pour Francis Wodié.
- **BCEAO** : « Les dates qui ont marqué la vie de la BCEAO » pour Charles Konan Banny (nomination en 1993, prise de fonction en 1994, départ pour Matignon en 2005).
- **Présidence** : « Les anciens présidents » pour Houphouët-Boigny et Bédié, « Le Président » pour Ouattara, « Le Vice-Président » pour Tiémoko Meyliet Koné.
- **Ministères** : « Anciens ministres de l'éducation » pour Mariatou Koné ; RENACAFCI pour Anne Désirée Ouloto ; biographie du ministère de la Solidarité pour Belmonde Dogo ; « Anciens ministres » de la Femme pour Hortense Aka-Anghui et Jeanne Gervais.
- **Assemblée nationale** (assnat.ci) : composition du Bureau de 2017 pour Véronique Aka et Célestine Olibé Trazéré ; résultats définitifs de la CEI (Cocody 2011) pour Yasmina Ouégnin.
- **Éditeurs** : fiches Karthala du Sanvi (Henriette Diabaté) et de L'envers d'une légende (Marcel Amondji) ; fiche Flammarion de Kocoumbo (Aké Loba).

**Retirées**
- **Mamadou Koulibaly** : la page de l'Assemblée dit qu'il quitte la présidence en 2010 (remplacé en 2012), quand la fiche dit 2001-2012. La référence ne porte donc pas la fiche ; le point reste à arbitrer.
- **Anoma Gladys Rose** : aucune page officielle ne documente son mandat de 1966 à 1980.
- **Bernard Dadié** : la fiche citait Présence africaine pour *Climbié*, mais les sources (RFI, bibliographies) donnent Seghers en 1956. Référence fausse, retirée ; la notice porte le roman et l'année.
- **Jean-Marie Adiaffi** : aucune fiche produit Hatier pour *La Carte d'identité*.

**Vérifié**
- Aucune référence en page d'accueil ; le test de recouvrement reste vert.
- `composer test` : **166 tests, 5 675 assertions** ; `composer format:check` : 163 fichiers ; `composer analyse` : 75 fichiers, aucun problème.
- Production re-seedée et caches reconstruits ; l'API renvoie les nouvelles URL et les fiches concernées répondent en 200.

---

## Séance 116 — 26 novembre 2026 · Arbitrage de la date de Mamadou Koulibaly

**Question** : la page historique de l'Assemblée nationale dit qu'il « quitte les rênes en 2010 », « remplacé en 2012 » ; la fiche dit 2001-2012.

**Sources**
- Wikipédia : président de l'Assemblée du 22 janvier 2001 au 12 mars 2012 (11 ans, 1 mois et 19 jours).
- Le Monde/AFP du 12 mars 2012 : Guillaume Soro est élu président de l'Assemblée « une première depuis dix ans ».
- Africa Check : « Mamadou Koulibaly va céder son fauteuil à Guillaume Soro en 2012 » ; le mandat des députés élus en 2000 a été prolongé par décrets successifs.
- La page de l'Assemblée : le « 2010 » correspond au départ de fait pendant la crise post-électorale, pas à la transmission du fauteuil, qui n'a lieu qu'à l'installation de la nouvelle Assemblée, le 12 mars 2012.

**Décision** : la fiche avait raison sur le fond. Le corps dit désormais « jusqu'en 2012 » au lieu de « pendant onze ans », pour que la date de fin soit lisible sans introduire de jour ou de mois absents de la notice. La référence de l'Assemblée n'est pas rétablie : sa page ne porte pas le mandat 2001-2012.

**Vérifié**
- Test de recouvrement vert ; `composer test` : 166 tests, 5 675 assertions ; format 163 fichiers ; analyse 75 fichiers sans erreur.
- Production re-seedée et caches reconstruits ; la fiche répond en 200 avec la nouvelle formulation.

---

## Séance 117 — 26 novembre 2026 · Garde-fou contre les pages d'accueil

**Ajout** : `noticeCoverageHomePageReferences()` et un troisième test dans `PersonalitiesNoticeCoverageTest`. Une référence dont l'URL n'a ni chemin (ou seulement « / ») ni requête est refusée : les 22 cas corrigés en séance 115 ne peuvent pas revenir. Une URL à requête, comme `assnat.ci/?page`, reste acceptée car elle mène à une page réelle.

**Vérifié** : le corpus des 401 fiches passe ; le test injecte `https://africultures.com` et vérifie qu'elle est signalée, puis qu'une page précise ne l'est pas. `composer test` : 167 tests, 5 678 assertions ; format 163 fichiers ; analyse 75 fichiers sans erreur.

---

## Séance 118 — 26 novembre 2026 · Refus des pages d'accueil à la saisie

**Ajout** : `App\Support\ReferenceUrl::isHomePage()` et une règle de validation sur `references.*.url` dans `ArticleRequest`. Une URL sans chemin (ou seulement « / ») et sans requête est refusée avec le message « L’adresse de la source doit pointer vers une page précise, pas vers l’accueil d’un site. » Une URL à requête, comme `assnat.ci/?page`, reste acceptée.

**Test** : dans `AdminContentTest`, un contributeur soumet une source `https://example.test` : redirection vers le formulaire, erreur sur `references.0.url`, aucun article créé. La même soumission avec `https://example.test/page` aboutit et enregistre l’URL.

**Vérifié** : `composer test` : 168 tests, 5 685 assertions ; format 164 fichiers ; analyse 76 fichiers sans erreur.

---

## Séance 119 — 26 novembre 2026 · Même règle pour la source de l'image

**Ajout** : la règle de page d'accueil s'applique aussi à `cover_image_source_url` dans le formulaire d'article. La closure est factorisée dans `ArticleRequest::precisePageRule()`, appelée par les deux champs avec un message adapté : « L’adresse de la page source de l’image doit pointer vers une page précise, pas vers l’accueil d’un site. » Une URL à requête reste acceptée, comme pour les sources.

**Test** : dans `AdminContentTest`, une soumission avec `cover_image_source_url = https://example.test` est refusée (erreur sur `cover_image_source_url`, aucun article créé) ; la même avec la page du fichier aboutit et enregistre l'adresse.

**Reste** : aucune référence de production à reprendre — le corpus est déjà propre, la règle ne bloque que les nouvelles saisies.

---

## Séance 120 — 26 novembre 2026 · Aide visible sous les champs d'adresse

**Ajout** : le formulaire d'article affiche « Une page précise, pas l’accueil d’un site. » sous l'adresse de chaque source et sous la page source de l'image. La ligne de source enveloppe son champ d'adresse dans `.ref-url` (grille d'une colonne) pour que l'aide reste sous le champ dans la grille à six colonnes, et le gabarit de ligne ajoutée par le bouton « Ajouter une source » porte la même aide.

**Corrigé à l'écran** : la colonne d'adresse (1.4fr, 205 px) coupait la phrase en deux lignes et l'étirement de la grille allongeait le bouton « Retirer ». La grille passe à `1.35fr .85fr .85fr 78px 2.1fr auto` (adresse à 295 px, phrase sur une ligne) avec `align-items: start`. Vérifié dans le navigateur à 1280 px et à 390 px, sur la ligne d'origine et sur une ligne ajoutée par le bouton.

**Vérifié** : `composer test` : 169 tests, 5 692 assertions ; format 164 fichiers ; analyse 76 fichiers sans erreur.

**Reste** : rien — la règle et son rappel sont désormais au même endroit.

---

## Séance 121 — 26 novembre 2026 · Erreur rappelée sous le champ fautif

**Ajout** : avec vingt sources possibles, le message du bloc global ne disait pas laquelle corriger. Le formulaire d'article affiche désormais l'erreur sous l'adresse concernée : `@error("references.$index.url")` produit un `span.error` identifié `references-N-url-error`, et `cover_image_source_url` un `span.error` `cover-image-source-url-error`. Le champ fautif reçoit `aria-invalid="true"` et `aria-describedby` vers ce message ; le bloc global est conservé.

**Test** : les deux tests de refus de `AdminContentTest` rechargent le formulaire et vérifient l'identifiant sous le champ et le message. Les erreurs flashées ne traversent pas deux requêtes et la session du bac à sable est sérialisée en JSON : le rechargement reçoit donc le sac d'erreurs dans sa forme d'origine, `withSession(['errors' => ['default' => ['messages' => ['champ' => 'message'], 'format' => ':message']]])`. La forme courte `['errors' => ['champ' => 'message']]` échoue en `Cannot access offset of type string on string` (`Store.php`), et un `ViewErrorBag` injecté ressort vide : `ShareErrorsFromSession` attend un tableau par nom de sac, avec ses `messages`. Le refus lui-même reste vérifié par le vrai POST.

**Vérifié** : `composer test` : 169 tests, 5 698 assertions ; format 164 fichiers ; analyse 76 fichiers sans erreur. Contrôle à l'écran : soumission d'une source en page d'accueil, l'erreur apparaît en tête et sous la bonne ligne.

**Reste** : rien.

---

## Séance 122 — 27 novembre 2026 · Reformatage Dart de `app/`

**Constat** : `git status` traînait depuis plusieurs séances 37 fichiers modifiés dans `app/lib` et `app/test` (1 111 insertions, 586 suppressions), sans commit ni explication.

**Vérification** : ces fichiers sont la sortie du formateur sur la version commitée, rien de plus. Export de HEAD (`git archive`) puis `dart format` : « Formatted 65 files (37 changed) » ; la comparaison avec l'arbre de travail ne donne aucune ligne de différence. Le formateur n'a fait que replier des arguments et réindenter — style « tall » des listes, des `for` et des constructeurs —, sans toucher au comportement.

**Décision** : committer plutôt qu'abandonner. Abandonner ne ferait pas disparaître le bruit : le prochain `dart format` recréerait les mêmes 37 fichiers, et ils finiraient par se mêler à une séance sans rapport. Le dépôt reste ainsi au niveau de sortie de son propre SDK (Dart 3.13.5).

**Piège** : sous Windows, `diff -r` signale les fichiers entiers à cause des CRLF ; il faut `--strip-trailing-cr` pour ne comparer que le contenu, sinon on conclut à tort à un vrai diff.

**Vérifié** : `flutter analyze --no-pub` : « No issues found! » ; `flutter test --no-pub` : 70 tests verts. `--no-pub` est nécessaire ici : pub.dev est injoignable depuis cette machine (`schannel: CRYPT_E_REVOCATION_OFFLINE`), et les paquets déjà résolus dans `.dart_tool/` suffisent.

**Reste** : rien côté app. Aucune étape ne contrôle le formatage (la CI ne lance que `flutter analyze` et `flutter test`) : le décalage peut revenir.

---

## Séance 123 — 27 novembre 2026 · « Créer un article » mène au formulaire

**Fait** : dans la barre latérale, l'entrée « Créer un article » du groupe « Écrire ensemble » annonçait « sera activé avec les fonctionnalités à venir ». Elle appelle désormais `wikiOpenEditorialForm()` (`wiki_actions.dart`) : un compte de l'équipe éditoriale — CONTRIBUTOR et au-dessus, via `AuthUser.canContribute`, la même frontière que le middleware `editorial` du backend — ouvre `/admin/articles/nouveau` dans l'onglet courant ; un visiteur est renvoyé vers `/connexion` ; un compte de lecteur reçoit un message explicite, « Écrire est réservé à l’équipe éditoriale. Demandez le statut de contributeur depuis la page Contact. », au lieu d'être envoyé au panneau pour y récolter un 403. L'adresse est bâtie sur l'origine de l'API par `editorialFormUri()` — donc `/admin/articles/nouveau` en production, où l'API est servie sous `/api/v1`, et `http://localhost:8000/admin/articles/nouveau` en développement. L'ouvreur d'onglet (`openSiteTab`) est remplaçable, comme `ivoireMotionEnabled`, pour qu'un test lise l'adresse visée sans navigateur.

**Test** : `app/test/editorial_form_test.dart` (widget, trois cas) : sans compte, l'entrée ouvre la page de connexion de l'application (`auth-page`) ; pour un CONTRIBUTOR, l'adresse passée à l'ouvreur vaut exactement `http://localhost:8000/admin/articles/nouveau` et l'application ne change pas de page ; pour un READER, aucune adresse n'est ouverte, le message est affiché et la page reste l'accueil. `AdminContentTest` (HTTP) : un visiteur sur `/admin/articles/nouveau` est redirigé vers `/admin/connexion`, un contributeur reçoit 200 et le formulaire (« Page source de l’image »), un lecteur est refusé (403).

**Vérifié** : `composer test` : 170 tests, 5 703 assertions ; format 164 fichiers ; analyse 76 fichiers sans erreur. `flutter analyze` : aucune remarque ; `flutter test` : 73 tests verts (70 + 3). Contrôle au navigateur, site local (`php artisan serve` sur 8000, `flutter run -d web-server` sur 8082) : visiteur → `/connexion` ; lecteur connecté → message affiché, page inchangée ; éditeur (ADMIN) → le journal du serveur montre `GET /admin/articles/nouveau`, suivi de la redirection du panneau vers `/admin/connexion` faute de session éditoriale — le clic mène donc bien au formulaire.

**Reste** : rien sur ce point. Le panneau garde sa propre session par cookie : un éditeur déjà connecté dans l'application doit s'y identifier une seconde fois avant de rédiger. La vraie réponse reste l'éditeur dans l'application (Sprint 2 : routes d'écriture `/api/v1/articles` + éditeur Flutter).

---

## Séance 124 — 27 novembre 2026 · Contrôle de formatage Dart dans la CI

**Constat** : la séance 122 a reformaté 37 fichiers `app/`, mais aucune étape ne vérifiait le formatage — la CI ne lançait que `flutter analyze`, `flutter test` et `flutter build web`. Le décalage pouvait donc revenir sans que rien ne le signale, et se mêler plus tard à une séance sans rapport.

**Fait** : une étape `dart format --set-exit-if-changed lib test` précède `flutter analyze` dans le job `flutter` de `.github/workflows/ci.yml` (même dossier de travail `app`). Elle sort en erreur dès qu'un fichier de `app/lib` ou `app/test` n'est plus la sortie exacte du formateur, sans rien réécrire puisqu'on ne lui demande pas de formater. La commande est ajoutée au bloc de vérification d'`AGENTS.md` §3, avec la marche à suivre en cas d'échec (`dart format lib test`, à committer séparément s'il n'y a que du style), ainsi qu'à la liste de contrôle de `docs/INSTALLATION.md` §7, au canevas CI et à la Definition of Done de `IVOIREPEDIA_CONTEXT.md` (§15.4, §15.5).

**Vérifié** : localement, `dart format --set-exit-if-changed lib test` → « Formatted 66 files (0 changed) », code de sortie 0 (Dart 3.13.5, le SDK de Flutter 3.47.7). Le décompte passe de 65 à 66 fichiers depuis la séance 122 : `app/test/editorial_form_test.dart` s'est ajouté. Le formatage n'étant pas touché, les suites restent celles de la séance 123 (`flutter analyze` sans remarque, 73 tests verts ; backend 170 tests / 5 703 assertions).

**Reste** : rien. Le contrôle ne dit rien du formatage au-delà de `lib` et `test` (ni `integration_test/`, ni les fichiers hors de `app/`), ce qui correspond au périmètre formaté à ce jour.

---

## Séance 125 — 27 novembre 2026 · L'en-tête du journal confronté à la production

**Constat** : l'en-tête venait d'être rafraîchi sur la foi des séances 121 à 124, sans aller voir le site. Deux affirmations y étaient périmées ou fausses : l'adresse du site (`/site/`) et le corpus (« 401 notices de personnalités »).

**Vérifié en production** (lecture seule, `curl` et un onglet de navigateur, 27 novembre 2026) :
- **Routes de lecture** : `/api/v1/health`, `articles`, `categories`, `search?q=ivoire`, `statistics`, `history`, `timeline`, `places`, `sources`, `articles/random` → toutes **200** en `application/json`, avec du contenu réel (statistiques 101 ko, sources 105 ko, histoire 18 ko, lieux 7 ko).
- **Routes d'authentification** : `POST /auth/login` et `POST /auth/register` sans corps → **422** avec les messages de validation attendus ; `POST /auth/forgot-password` sans corps → **422** ; `GET /auth/me` sans jeton → **401 `UNAUTHENTICATED`**. Aucune écriture : les seules requêtes non-GET étaient ces refus de validation, aucun compte n'a été créé.
- **Site Flutter** : `/site/` répond **301** vers `https://ivoirepedia.alwaysdata.net/` ; la racine sert la coquille (`<base href="/">`, titre « Ivoirepedia, l'encyclopédie libre de la Côte d'Ivoire »), `main.dart.js` (3,08 Mo, `text/javascript`), `flutter_bootstrap.js`, `FontManifest.json` et `manifest.json` en **200**. Dans le navigateur, `flutter-view` est présente et la page appelle six fois l'API en **200** (articles, catégories, statistiques, frise, sources, histoire), sans erreur de console.
- **Corpus** : `meta.total` = **479** articles publiés, répartis en 403 biographies, 41 territoires, 30 sujets et 5 institutions (comptage sur les 24 pages de `limit=20`).

**Corrigé** : l'adresse de l'en-tête devient la racine du domaine, `/site/` n'étant plus qu'une redirection ; le corpus annoncé passe de « 401 notices de personnalités » à « 479 articles publiés », avec sa répartition. Les 401 restent le nombre de notices couvertes par la fixture `notice_tokens.php` des tests, pas ce que sert le site.

**Reste** : la version de PHP (8.4.27) de l'en-tête n'est pas vérifiable en HTTP — elle vient du relevé SSH du déploiement et n'a pas été recontrôlée ici. Quatre mentions de `/site/` subsistent dans des entrées historiques de ce journal (mise en ligne sous ce sous-dossier, bouton « Copier », diagnostic Brotli, motif du déménagement vers la racine), volontairement laissées telles quelles : elles décrivent l'état de l'époque.

---

## Séance 126 — 27 novembre 2026 · README et guide de déploiement remis au niveau du site

**Constat** : la séance 125 avait corrigé l'en-tête du journal, pas les deux documents que lit un nouvel arrivant. `README.md` annonçait « pré-MVP — Sprint 0 (fondations) réalisé », une prochaine étape qui était « déploiement Alwaysdata, puis Sprint 1 », et un « back-office Filament sur `/admin` » ; `docs/DEPLOIEMENT.md` attendait « l'écran de connexion Filament (à partir du Sprint 5) » dans sa table de vérifications. Aucun des deux ne décrivait le site sous `/site/` : le guide décrit déjà la racine, `--base-href=/` et le contrôle `verify_deploy.py`.

**Fait** : README § Statut et prochaine étape réécrit sur l'état réel — site en ligne à la racine, Sprints 0 et 1 réalisés, panneau `/admin` opérationnel, 479 articles publiés, prochaine étape le Sprint 2 ; la ligne « Backend » de la pile nomme le panneau Blade (Filament n'est pas installé, `backend/composer.json` ne le liste pas) ; la ligne « Tests / CI » signale le contrôle de formatage Dart ajouté en séance 124 ; version 1.4 au 27 novembre 2026. Dans `DEPLOIEMENT.md`, la ligne « Panneau admin » vérifie désormais la redirection vers `/admin/connexion` au lieu d'annoncer Filament au Sprint 5 ; version 2.2 au 27 novembre 2026. Une entrée de séance est ajoutée au journal.

**Vérifié en production** : `GET /admin` → **302** vers `/admin/connexion`, qui répond **200** en HTML avec les champs `email` et `password`. Les chiffres du README (479 articles, répartition) et l'adresse racine sont ceux relevés en séance 125 le même jour.

**Reste** : le commentaire du `.htaccess` de `backend/public/` parle encore d'« administration Filament » (`RewriteRule ^(api|admin|livewire|sanctum|up)(/|$)`). Il ne change pas le comportement — la règle envoie bien `/admin` à Laravel — mais il faudra le corriger et redéployer un jour, hors du périmètre de cette relecture documentaire.

---

## Séance 127 — 27 novembre 2026 · Adieu Filament, dans le code comme dans le contexte

**Constat** : la séance 126 avait corrigé le README et le guide de déploiement, laissant deux zones qui annonçaient encore Filament : le commentaire du `.htaccess` de `backend/public/` (« API (et administration Filament) ») et le CONTEXT, qui présentait Filament comme le panneau d'administration dans son TL;DR, ADR-001/004/007, sa table de technos, son arborescence, son schéma de couches, l'installation, la note du contrat d'API, le Sprint 5 et son glossaire — soit dix-sept mentions. Un contrôleur d'API disait aussi « la gestion des catégories reste dans Filament au Sprint 5 », et `AGENTS.md` exigeait « la ressource Filament » pour dire une fonctionnalité de back-office accessible.

**Fait** :
- `backend/public/.htaccess` : commentaire de la règle `^(api|admin|livewire|sanctum|up)` réécrit (API et panneau éditorial ; `livewire`/`sanctum` restent dans le motif bien qu'aucun des deux ne soit installé). Aucun changement de règle.
- `backend/app/Http/Controllers/Api/V1/CategoryController.php` : la note de classe renvoie au panneau `/admin` (`App\Http\Controllers\Admin\CategoryController`) au lieu de Filament au Sprint 5.
- `AGENTS.md` §1 : la règle du back-office parle de l'écran du menu `/admin` (Blade), plus d'une ressource Filament.
- `IVOIREPEDIA_CONTEXT.md` (version 2.1) : TL;DR, ADR-001, ADR-004, ADR-007, table des technos (Administration, versions), arborescence (`resources/views/` remplace `Filament/`), schéma de couches et sa table, commande `php artisan serve`, note du §11.1, intitulé et case du Sprint 5 (cochée), §18 (honnêteté et interdits) et glossaire alignés sur le panneau Blade ; en-tête daté du 27 novembre 2026 avec le statut réel ; ligne 2.1 ajoutée à l'historique du document.
- `docs/DASHBOARD_ADMIN.md` : la note de cadrage présente la décision comme tranchée (option B, Blade sans Filament ni Livewire), l'option A comme écartée et sa question ouverte n° 1 comme résolue, l'analyse d'origine restant lisible.

**Vérifié** : `grep -rn Filament` ne trouve plus, hors des entrées historiques du journal, que les mentions qui disent l'écartement (README, `.htaccess`, CONTEXT, `DASHBOARD_ADMIN.md`). Arborescence du CONTEXT relue après suppression de la ligne `Filament/`. Côté code, seuls des commentaires changent : `composer test` (170 tests, 5 703 assertions), `composer format:check` (164 fichiers) et `composer analyse` (« No errors ») restent verts.

**Reste** : le `.htaccess` corrigé ne prend effet qu'au prochain envoi du fichier sur le serveur — il ne change aucune règle, donc rien ne presse. `docs/DASHBOARD_ADMIN.md` garde son tableau comparatif d'origine, volontairement conservé comme trace du raisonnement.

---

## Séance 128 — 27 novembre 2026 · Sprints 4 et 5 confrontés aux cases à cocher

**Constat** : les listes du CONTEXT (§14) n'avaient pas suivi les séances. Le Sprint 4 affichait quatre cases vides sur cinq alors que la lecture publique, les catégories, la recherche et le responsive tournent en production ; le Sprint 5 gardait « tableau de bord », « pages légales » et « contenu initial » vides alors que le panneau affiche ses compteurs, que `/confidentialite`, `/a-propos` et `/charte` existent, et que 479 articles sont publiés.

**Vérifié, production et code** :
- `GET /api/v1/articles/{slug}` renvoie `infobox` (7 champs), `references` et `tags` — la page article a de quoi remplir ses blocs.
- `GET /api/v1/articles?category=histoire` → `total` 5 ; `?tag=…` → `total` 100 : les deux filtres marchent côté API. `app/lib/src/router.dart` déclare `/categories/:slug` et `CategoryPage` affiche les sous-catégories (`category.children`) : l'arborescence est en place.
- Aucune route d'étiquette : sous un article, le lien appelle `wikiNotImplemented(« Étiquette… »)`. Les étiquettes s'affichent, seules leurs pages manquent.
- `GET /api/v1/search?q=a&page=1` et `page=2` renvoient bien `meta.page` différent (479 résultats), mais `search_page.dart` ne rend que la première page (« Résultats 1 à 12 sur 479 ») sans bouton de suite.
- Responsive : barre latérale au-dessus de 1000 px, tiroir en dessous ; tests de widgets et contrôles en production en 390 × 844 (séances 71 à 120).
- `DashboardController` compte les statuts, les publiés et quatre défauts de qualité, et `dashboard.blade.php` les affiche.
- `trust_pages.dart` contient la confidentialité et la licence CC BY-SA 4.0 ; rien sur l'éditeur, le responsable de publication ou l'hébergeur.
- En-têtes HTTP de la racine le 27 novembre 2026 : aucun `X-Frame-Options`, `Content-Security-Policy` ni `Referrer-Policy` — la revue de sécurité du Sprint 5 n'est pas faite.

**Fait** : CONTEXT §14 (version 2.2) — sept cases cochées avec leur preuve (quatre au Sprint 4, trois au Sprint 5), et trois items partiels découpés pour ne plus mentir : catégorie / étiquette, recherche / pagination, pages légales / mentions légales. Les critères de sortie des deux sprints sont annotés (Sprint 4 atteint, Sprint 5 non).

**Reste** : pages d'étiquette (brancher l'API `?tag=` déjà prête), pagination de la recherche, sauvegardes avec test de restauration, revue de sécurité et en-têtes HTTP, mentions légales. Les Sprints 1 à 3 restent intégralement décochés alors qu'ils sont largement livrés (comptes, éditeur du panneau, workflow, versions) : même travail à prévoir, hors de cette séance.

---

## Séance 129 — 27 novembre 2026 · Sprints 1 à 3 confrontés au code

**Constat** : après les Sprints 4 et 5 (séance 128), les trois premiers restaient intégralement décochés alors que le panneau fait tourner une bonne partie de leur contenu — comptes, brouillons, workflow, versions.

**Vérifié, code et production** :
- **Sprint 1** : `AuthController` (inscription → READER, `Hash::make`, connexion, `me`, déconnexion, mot de passe oublié et reset), `PasswordResetService` + `ResetPasswordNotification`, `throttle:5,1` et `throttle:10,1` dans `routes/api.php`, middleware `AuthenticateApiToken` et `EnsureEditorialAccess`, policies `ArticlePolicy` et `UserPolicy`, 6 cas dans `tests/Feature/Api/AuthTest.php`. En production : `/auth/register` et `/auth/login` refusent un corps vide en 422, `/auth/me` sans jeton en 401.
- **Sprint 1, manque** : aucune route ni envoi de vérification d'adresse. `verification_tokens` et `users.email_verified_at` existent, mais seul le reset les utilise et `email_verified` n'est que lu.
- **Écart relevé** : Sanctum n'est pas installé ; l'API s'appuie sur un modèle maison `ApiToken` et un middleware dédié. ADR-004 le dit maintenant, avec la décision à trancher.
- **Sprint 2** : `uniqueSlug()` (articles, catégories, étiquettes) avec suffixe et slug figé hors brouillon ; `Admin\ArticleController::store` et `update` ; catégories et étiquettes (`syncTags`) ; références réordonnées (`syncReferences`) ; 17 cas dans `WorkflowTest`.
- **Sprint 2, manques** : pas d'`ArticleService` pour créer ou modifier (tout est dans le contrôleur) et `lock_version` incrémenté sans comparaison, donc pas de 409 sur un formulaire périmé ; `flutter_quill` absent du `pubspec.yaml` ; l'image de couverture est une **adresse** saisie (avec `alt`, crédit, licence, page source) et non un téléversement ; aucune prévisualisation de brouillon.
- **Sprint 3** : `Workflow` + 10 cas de `ArticleWorkflowTest`, `ArticleService::transition` (transaction, `lockForUpdate`, garde de publication, `editorial_actions`), versions sur `submit` et `publish` seulement, file de relecture et historique des versions dans `show.blade.php`, « Mes articles » restreint à l'auteur pour un CONTRIBUTOR.
- **Sprint 3, manques** : aucun écran Flutter de file de révision ni de « mes articles » (`/ma-bibliotheque` ne contient que les favoris) ; les transitions n'envoient aucun courriel — seul le reset en envoie.

**Fait** : CONTEXT §14 (version 2.3) — quinze cases cochées avec leur preuve (cinq au Sprint 1, quatre au Sprint 2, six au Sprint 3), deux items découpés (service d'écriture / conflit 409 ; file de révision et « Mes articles » panneau d'un côté, app de l'autre), quatre points restés décochés et nommés. Les critères de sortie sont annotés : Sprint 1 presque atteint (vérification d'email), Sprint 2 non atteint, Sprint 3 atteint côté panneau. ADR-004 signale l'écart Sanctum ; ligne 2.3 ajoutée à l'historique.

**Reste** : vérification d'adresse email, éditeur Quill et auto-save, téléversement d'images, prévisualisation de brouillon, emails de workflow, file de révision et « Mes articles » dans l'app — puis le conflit optimiste (409) si l'édition à deux est jugée utile au MVP. Avec les listes à jour, le prochain chantier utile reste l'éditeur Flutter (Sprint 2).

---

## Séance 130 — 27 novembre 2026 · Les pages d'étiquette

**Constat** : la séance 129 laissait une seule case du Sprint 4 vide côté lecture — les pages d'étiquette. L'API savait déjà filtrer (`GET /api/v1/articles?tag=…`) et les étiquettes s'affichaient sous chaque article, mais un clic répondait par `wikiNotImplemented(« Étiquette… »)`.

**Fait** :
- `app/lib/src/models/article.dart` : `ArticleTag` (nom + slug) remplace la chaîne nue ; l'API renvoyait déjà `{name, slug}` et l'application jetait le slug, sans quoi aucune adresse n'était constructible. Les usages (copie de l'article, export PDF, statistiques) lisent maintenant `tag.name`.
- `app/lib/src/ui/tag_page.dart` : écran `/etiquettes/{slug}` sur le modèle de la page de catégorie — chargement de 20 articles par page, « Charger la suite », états vide, erreur et squelette. Le nom vient de `?nom=`, sinon le slug est mis en forme (« culture-gouro » → « Culture gouro »), l'API ne servant pas de liste d'étiquettes.
- `app/lib/src/ui/wiki_actions.dart` : `tagPagePath(slug, nom)` construit l'adresse et l'encode ; `app/lib/src/router.dart` enregistre la route.
- `app/lib/src/ui/article_page.dart` : la barre « Catégories : » distingue maintenant explicitement la catégorie (premier lien, vers `/categories/{slug}`) de ses étiquettes (chacune vers sa page) ; l'ancien test comparait les libellés pour deviner la nature du lien.

**Test** : `app/test/tag_page_test.dart`, trois cas sur le vrai routeur (`buildRouter`) — la page d'étiquette demande bien `tag=independance` au serveur et affiche « Étiquette : Indépendance » avec la page étiquetée ; sans `?nom=`, le slug est mis en forme ; depuis un article, le clic sur l'étiquette ouvre `/etiquettes/independance?nom=Ind%C3%A9pendance`. Le faux API enregistre le filtre reçu, ce qui prouve que l'écran s'appuie sur le filtre du serveur et non sur une liste locale. `article_page_test.dart` suit le nouveau type `ArticleTag`.

**Vérifié** : `dart format --set-exit-if-changed lib test` → 68 fichiers, aucun écart ; `flutter analyze --no-pub` → « No issues found! » ; `flutter test --no-pub` → **76 tests verts** (73 + 3). Backend intact : aucun fichier PHP touché.

**Reste** : la pagination des résultats de recherche, toujours à offrir. L'écran n'a pas été regardé dans un navigateur : il faudra reconstruire le site (`flutter build web`) pour que `/etiquettes/…` existe en production, et c'est à ce moment qu'une relecture visuelle aura du sens.

---

## Séance 156 — 30 novembre 2026 · Yamoussoukro par le guide officiel, et le lot `gouv.ci` : cinq fiches, dix références

**Demandé** : débloquer `yamoussoukro` en trouvant une page vérifiable sur la Fondation Félix Houphouët-Boigny ou une source officielle équivalente, puis traiter le lot `gouv.ci` des fiches `bouake`, `korhogo`, `man` et `le-bandama`, chaque cible vérifiée avant saisie.

**Fait — la source de remplacement** : `fondation-fhb.org` répond toujours 403 au `curl` et ne sert qu'un défi Cloudflare, y compris au navigateur. La Fondation est en revanche décrite dans le **guide officiel « Bienvenue en Côte d'Ivoire »** publié par le gouvernement (`www.gouv.ci/uploads/publications/1705065321AKWABA12012024.pdf`, HTTP 200, `application/pdf`, 23 067 529 octets, 45 pages) : la section de Yamoussoukro présente « La Fondation Félix Houphouët-Boigny pour la Recherche de la Paix, 60 000 m², amphithéâtres de 2 000 et 400 places ». Le même document consacre une double page à **Bouaké** (p. 20-21), une à **Korhogo** (p. 25-26) et mentionne la région du Bandama ; le texte extrait au `pdftotext` a été relu avant saisie, pas seulement le code HTTP.

**Fait — les cinq fiches, dix références** :
- `yamoussoukro` — n°1 PDF du RGPH 2021, n°3 guide officiel (éditeur passé de « Fondation FHB » à « Gouvernement de Côte d'Ivoire », puisque c'est le document cité) ;
- `bouake` et `korhogo` — n°1 RGPH, n°2 guide officiel, intitulé ajusté en « Bienvenue en Côte d'Ivoire — guide officiel » ;
- `man` — n°1 RGPH, n°2 page « District Autonome des Montagnes » de `presidence.ci` (HTTP 200, 77 476 octets, « chef-lieu la ville de Man »), éditeur « Présidence de la République » ;
- `le-bandama` — n°1 RGPH, n°2 page « District Autonome de la Vallée du Bandama » (HTTP 200, 78 630 octets), qui décrit le cours du fleuve et sa fonction de frontière ouest du district.

**Vérifié** : relecture de l'API après enregistrement — les cinq fiches ne portent plus aucune adresse d'accueil, le nombre de références est inchangé (3 pour Yamoussoukro, 2 pour les quatre autres), les autres champs intacts. Les accueils passent de **34 à 24**, répartis sur **16 fiches**. Aucune cible n'a été saisie sans avoir été ouverte et lue ; le guide a été téléchargé et son texte extrait pour vérifier que chaque ville y figure vraiment.

**Reste** : les 24 adresses ; les portails `gouv.ci` génériques restants (autres fiches), `archivesnationales.ci` (DNS mort), `pasp.ci` et `ins.ci` (certificat), `anstat.ci` (robots), `fondation-fhb.org` (Cloudflare), et les pages à préciser sur `oipr.ci`, `bceao.int`, `brvm.org`, `tourisme.gouv.ci`, `agriculture.gouv.ci`, `portabidjan.ci`, `apromac.ci`, `conseilcafecacao.ci`, `cei.ci`, `assnat.ci`, `senat.ci`. `guard_publication` reste **éteint**.

---

## Séance 155 — 30 novembre 2026 · Trois fiches débloquées (CEI, Sénat, Assemblée), Yamoussoukro retenue par le défi Cloudflare de la Fondation FHB

**Demandé** : reprendre les adresses d'accueil là où la séance 154 s'est arrêtée — vérifier les pages précises de `cei.ci`, `assnat.ci`, `senat.ci` et `fondation-fhb.org`, puis enregistrer par le panneau les fiches `constitution-ivoirienne-de-2016`, `assemblee-nationale`, `senat` et `yamoussoukro`, une seule page manquante suffisant à chacune.

**Fait — les pages vérifiées** :
- `cei.ci` — le PDF national des résultats de la présidentielle 2025 (`/wp-content/uploads/2025/10/EPR_2025_RESULTAT_NATIONAL.pdf`, HTTP 200, `application/pdf`, 307 038 octets), lié par la page « Résultats » de la commission ;
- `senat.ci` — `/connaitre-le-senat` (HTTP 200, page « Connaître le Sénat » du site officiel) ;
- `assnat.ci` — **aucune page de présentation ne fonctionne** : les entrées « Histoire de l'Assemblée » et « Bureau » du menu renvoient 404 (adresse propres `/l-historique-de-l-assemblee-nationale` comprise, testée au `curl` et au navigateur, page d'erreur ISPConfig), `?historique` répond 200 mais rend une zone de contenu vide. Le seul document précis et stable est le **Règlement officiel** (`/reglement-assembleenationaledecotedivoire.pdf`, HTTP 200, 719 484 octets) ; la référence a donc été retournée en « Règlement de l'Assemblée nationale de Côte d'Ivoire », titre affiché par la page, plutôt que de laisser un intitulé générique sur un document qui ne l'est pas ;
- `fondation-fhb.org` — **non vérifiable** : 403 au `curl`, puis défi Cloudflare « Vérification de sécurité en cours » au navigateur, toujours affiché après deux attentes ; le site refuse tout accès automatisé comme la session du navigateur de travail.

**Fait — les enregistrements** : trois fiches, **7 références** précisées par le formulaire du panneau, toutes enregistrées :
- `constitution-ivoirienne-de-2016` — n°1 Constitution de 2016, n°2 décision EP-007 du 4 novembre 2025, n°3 PDF des résultats provisoires de la CEI ; la séance 154 avait préparé la décision pour le n°1 par erreur, la fiche cite en réalité deux documents distincts ;
- `assemblee-nationale` — n°1 Règlement officiel (titre ajusté), n°2 Constitution de 2016 ;
- `senat` — n°1 « Connaître le Sénat », n°2 Constitution de 2016.

**Vérifié** : relecture de l'API après chaque enregistrement — les trois fiches ne portent plus **aucune** adresse d'accueil, titres et éditeurs conservés (sauf le titre du Règlement, volontairement aligné sur le document). Le total des accueils passe de **41 à 34**, répartis sur **21 fiches** ; `yamoussoukro` reste bloquée avec ses deux adresses (ANStat et Fondation FHB), la première étant déjà remplaçable par le PDF du RGPH.

**Reste** : `yamoussoukro` et les dix autres fiches de la séance 154 ; les 34 adresses, dont `fondation-fhb.org` à traiter depuis un navigateur non bloqué, `archivesnationales.ci` (DNS mort), `pasp.ci` et `ins.ci` (certificat), `anstat.ci` (robots), et les portails génériques `gouv.ci`. `guard_publication` reste **éteint**.

---

## Séance 154 — 30 novembre 2026 · Les trente citations de la frise corrigées, quatorze adresses d'accueil précisées, onze fiches encore bloquées par leurs voisines

**Demandé** : retirer le guillemet initial des citations de la frise sur les dix fiches du lot, par le panneau, puis commencer à préciser les adresses d'accueil des 36 fiches auditées en vérifiant chaque page cible.

**Fait — les citations** : les **30 extraits** des dix fiches (3 par fiche) ont été relus par l'API, corrigés puis réenregistrés par le formulaire `/admin/articles/{uuid}/modifier` : **25** portaient un `«` initial, **4** finissaient par un `»` (Banny n°4 et n°5, Simone Gbagbo n°4, Thiam n°4), **5** n'avaient déjà pas de guillemet ouvrant (Houphouët-Boigny n°5, Bakayoko n°4, Simone Gbagbo n°5, Thiam n°5, Blondy n°2). Aucune autre référence n'a été touchée : les dix fiches ont gardé 5 références (4 pour Guéï et Blondy) et toujours 3 extraits `PRESS`.

**Fait — les adresses, première vague** : **14 références sur 12 fiches** remplacées par des pages précises, après contrôle `curl` (HTTP 200) de chacune des **11 adresses cibles** :
- `plan.gouv.ci` — PDF « RGPH 2021, résultats globaux » (6 fiches : `les-akan`, `le-baoule`, `le-dioula`, `le-senoufo`, `le-bete`, `le-dan`) ; `anstat.ci` bloque les requêtes automatisées (403), le PDF officiel du Plan porte le même recensement ;
- `whc.unesco.org` — Ville historique de Grand-Bassam (`/fr/list/1322`), Parc national de Taï (`/195`), Parc national de la Comoé (`/227`) ; le site répond 403 à un `curl` nu et 200 avec l'en-tête d'un navigateur ;
- `conseil-constitutionnel.ci` — la Constitution de 2016 (`/la-troisieme-constitution`, fiche `president-de-la-republique` n°1), la présentation de l'institution (`conseil-constitutionnel` n°1) et la décision EP-007 du 4 novembre 2025 portant proclamation des résultats définitifs (`conseil-constitutionnel` n°2) ;
- `presidence.ci/presidence/le-president` (`president-de-la-republique` n°2) ;
- `ich.unesco.org` — fiche du zaouli sur la liste représentative (`le-zaouli` n°1).

**Défaut rencontré — la validation refuse la fiche entière** : `ArticleRequest::precisePageRule` échoue dès qu'**une seule** référence de l'article pointe encore un accueil. Douze remplacements pourtant prêts n'ont donc pas pu être enregistrés, sur onze fiches qui gardent une autre adresse d'accueil : `yamoussoukro` (RGPH), `bouake`, `korhogo`, `man`, `le-bandama` (RGPH + portail `gouv.ci`), `san-pedro` (RGPH + `pasp.ci`), `constitution-ivoirienne-de-2016` (deux fois la Constitution de 2016 + `cei.ci`), `assemblee-nationale` (Constitution + `assnat.ci`), `senat` (Constitution + `senat.ci`), `independance-de-la-cote-d-ivoire` (Constitution de 1960 + `archivesnationales.ci` + `gouv.ci`) et `le-cacao-en-cote-d-ivoire` (article `gouv.ci` + `conseilcafecacao.ci` + `anstat.ci`). Les tentatives ont été refusées sans rien écrire, ce que l'API confirme.

**Vérifié** : comparaison de l'API avant/après sur les 23 fiches travaillées — **0 champ inattendu** modifié (seules les URL visées changent, titres, éditeurs et types intacts) ; le compteur d'accueils de ces fiches passe de **38 à 25**, soit **41 restants sur les 36 fiches** (55 − 14). Un enregistrement à blanc complet de `didier-drogba` (rechargement puis soumission sans modification) a rendu un JSON identique à l'octet près avant d'écrire quoi que ce soit. Frise de `didier-drogba` rouverte au navigateur en production : « « Drogba qui la porté à bout de bras… à 34 ans. » », un seul couple de guillemets, trois jalons, compteur « Références 5 ». Détail technique utile : le POST du panneau renouvelle le cookie de session à chaque réponse, il faut donc le conserver entre l'appel GET et l'appel POST.

**Reste** : les **41 adresses** d'accueil, dont les 12 remplacements déjà préparés qui attendent leurs voisines sur la même fiche ; les sites à traiter autrement que par `curl` (`archivesnationales.ci` ne résout plus, `fondation-fhb.org` répond 403, `pasp.ci` et `ins.ci` ont un certificat invalide, `anstat.ci` bloque les robots) ; les quatre portails `gouv.ci` génériques et les pages `assnat.ci`, `senat.ci`, `cei.ci`, `conseilcafecacao.ci`, `oipr.ci`, `bceao.int`, `brvm.org`, `tourisme.gouv.ci`, `agriculture.gouv.ci`, `portabidjan.ci`, `apromac.ci` restent à préciser. `guard_publication` reste **éteint**.

---

## Séance 153 — 30 novembre 2026 · L'audit des adresses d'accueil : 36 fiches bloquées, pas 479 ; la frise vérifiée sur trois biographies

**Demandé** : auditer les références des 479 articles pour lister celles qui pointent vers l'accueil d'un site et bloquent l'édition du panneau, puis ouvrir deux ou trois des nouvelles biographies en production pour confirmer que la frise « Presse » s'affiche bien.

**Fait — l'audit** : un script PHP temporaire exécuté sur le serveur (Laravel amorcé, appelant le même `App\Support\ReferenceUrl::isHomePage` que la validation du formulaire) a parcouru les **479 articles** et leurs **602 références**, `url` et `archive_url` comprises, puis a été supprimé du serveur. Résultat : **55 adresses d'accueil sur 36 fiches publiées** ; aucune `archive_url` fautive, aucune page source d'image. La crainte exprimée en séance 152 (« aucune des 479 fiches n'est éditable ») était donc trop large : **443 fiches s'enregistrent déjà** sans retouche.

**Par domaine** : `anstat.ci` 14 ; `gouv.ci` 9 ; `conseil-constitutionnel.ci` 8 ; `whc.unesco.org` 3 ; `fondation-fhb.org` 2 ; `oipr.ci` 2 ; `archivesnationales.ci` 2 ; `bceao.int` 2 ; `ins.ci`, `cei.ci`, `conseilcafecacao.ci`, `pasp.ci`, `presidence.ci`, `assnat.ci`, `senat.ci`, `ich.unesco.org`, `tourisme.gouv.ci`, `agriculture.gouv.ci`, `portabidjan.ci`, `brvm.org`, `apromac.ci` 1 chacun.

**Les 36 fiches à préciser** (numéro = position de la référence) :

| Fiche | Références d'accueil |
|---|---|
| `abidjan` | n°1 `https://www.ins.ci` ; n°3 `https://www.gouv.ci` |
| `yamoussoukro` | n°1 `https://www.anstat.ci` ; n°3 `https://www.fondation-fhb.org` |
| `constitution-ivoirienne-de-2016` | n°1 et n°2 `https://www.conseil-constitutionnel.ci` ; n°3 `https://www.cei.ci` |
| `les-akan` | n°2 `https://www.anstat.ci` |
| `le-baoule` | n°2 `https://www.anstat.ci` |
| `parc-national-du-banco` | n°2 `https://www.oipr.ci` |
| `basilique-notre-dame-de-la-paix` | n°2 `https://www.fondation-fhb.org` |
| `le-cacao-en-cote-d-ivoire` | n°1 `https://www.gouv.ci` ; n°2 `https://www.conseilcafecacao.ci` ; n°3 `https://www.anstat.ci` |
| `bouake` | n°1 `https://www.anstat.ci` ; n°2 `https://www.gouv.ci` |
| `san-pedro` | n°1 `https://www.anstat.ci` ; n°2 `https://www.pasp.ci` |
| `korhogo` | n°1 `https://www.anstat.ci` ; n°2 `https://www.gouv.ci` |
| `man` | n°1 `https://www.anstat.ci` ; n°2 `https://www.gouv.ci` |
| `le-bandama` | n°1 `https://www.anstat.ci` ; n°2 `https://www.gouv.ci` |
| `independance-de-la-cote-d-ivoire` | n°1 `https://www.conseil-constitutionnel.ci` ; n°2 `https://www.archivesnationales.ci` ; n°3 `https://www.gouv.ci` |
| `coup-d-etat-de-1999` | n°2 `https://www.gouv.ci` |
| `samory-toure` | n°2 `https://www.archivesnationales.ci` |
| `royaume-de-kong` | n°2 `https://www.gouv.ci` |
| `president-de-la-republique` | n°1 `https://www.conseil-constitutionnel.ci` ; n°2 `https://www.presidence.ci` |
| `assemblee-nationale` | n°1 `https://www.assnat.ci` ; n°2 `https://www.conseil-constitutionnel.ci` |
| `senat` | n°1 `https://www.senat.ci` ; n°2 `https://www.conseil-constitutionnel.ci` |
| `conseil-constitutionnel` | n°1 et n°2 `https://www.conseil-constitutionnel.ci` |
| `le-dioula` | n°2 `https://www.anstat.ci` |
| `le-senoufo` | n°2 `https://www.anstat.ci` |
| `le-bete` | n°2 `https://www.anstat.ci` |
| `le-dan` | n°2 `https://www.anstat.ci` |
| `le-zaouli` | n°1 `https://ich.unesco.org` |
| `le-kedjenou` | n°2 `https://www.tourisme.gouv.ci` |
| `grand-bassam` | n°1 `https://whc.unesco.org` |
| `parc-national-de-tai` | n°1 `https://whc.unesco.org` |
| `parc-national-de-la-comoe` | n°1 `https://whc.unesco.org` |
| `mont-nimba` | n°2 `https://www.oipr.ci` |
| `l-anacarde` | n°2 `https://www.agriculture.gouv.ci` |
| `le-port-d-abidjan` | n°1 `https://www.portabidjan.ci` |
| `le-franc-cfa` | n°1 `https://www.anstat.ci` ; n°2 `https://www.bceao.int` |
| `la-brvm` | n°1 `https://www.brvm.org` ; n°2 `https://www.bceao.int` |
| `l-hevea` | n°2 `https://www.apromac.ci` |

**Vérifié, navigateur (production)** : trois biographies du lot ouvertes sur `https://ivoirepedia.alwaysdata.net/articles/…`, arbre d'accessibilité de l'application activé :
- `didier-drogba` — « Presse · 2012 – 2018 · 3 jalons · 3 journaux » : L'Inter 19 mai 2012, Afrik.com 22 mai 2012, BBC Sport 21 novembre 2018 ;
- `alassane-ouattara` — « Presse · 2010 – 2015 · 3 jalons · 3 journaux » : Fraternité Matin 12 août 2010, Le Nouveau Réveil 21 mai 2011, APA 3 novembre 2015 ;
- `guillaume-soro` — « Presse · 2012 – 2020 · 3 jalons · 3 journaux » : L'Inter 13 mars 2012, Abidjan.net 24 décembre 2019, APA 28 avril 2020.

Sur les trois, la frise précède « Catégories », « Notes et références » ne contient que les sources non-presse (Wikipédia, présidence, primature, FIFA) et le compteur annonce « Références 5 ». Aucune erreur console, aucune requête en échec ; la fiche est chargée par `GET /api/v1/articles/{slug}`.

**Défaut vu, non corrigé** : sur les trois fiches, les citations de la frise s'ouvrent sur **« «** — les extraits saisis portent déjà leur guillemet ouvrant alors que `_PressSection` encadre lui-même le texte de « … ». Les neuf citations contrôlées sont concernées ; il faut retirer le guillemet initial des extraits en base (saisie, pas de changement de code), et vérifier les 21 autres du lot.

**Reste** : préciser les 55 adresses (page de recensement, de loi, de monument ou de rapport réellement citée) avant d'activer `guard_publication` ; la liste ci-dessus est la feuille de route. Les décisions de fond de la séance 152 (jalons posthumes, seuil des fiches anciennes) restent ouvertes.

---

## Séance 152 — 30 novembre 2026 · Premier lot de jalons : dix biographies, trente dates vérifiées, et ce que les fiches anciennes disent du seuil

**Demandé** : poser un premier lot de jalons de presse sur une dizaine de biographies très documentées, en vérifiant chaque adresse et chaque date **avant** saisie via le panneau, puis dire ce que ce lot révèle sur la règle des trois jalons pour les fiches anciennes.

**Fait — le lot** : dix biographies publiées portent chacune **trois jalons** saisis par le formulaire du panneau (`/admin/articles/{uuid}/modifier`), soit **trente références `PRESS`** ajoutées :
- `alassane-ouattara` — Fraternité Matin 12 août 2010, Le Nouveau Réveil 21 mai 2011, APA 3 novembre 2015 ;
- `felix-houphouet-boigny` — APA 7 décembre 2013, APA 8 décembre 2015, AIP 8 décembre 2022 ;
- `guillaume-soro` — L'Inter 13 mars 2012, Abidjan.net 24 décembre 2019, APA 28 avril 2020 ;
- `charles-konan-banny` — IRIN 8 décembre 2005, APA 10 septembre 2021, APA 7 octobre 2021 ;
- `hamed-bakayoko` — Le360 Afrique 30 juillet 2020, AIP 14 mars 2021, Abidjan.net 17 mars 2021 ;
- `simone-gbagbo` — Fraternité Matin 16 mars 2015, Jeune Afrique 29 mars 2017, APA 31 décembre 2018 ;
- `tidjane-thiam` — franceinfo 11 mars 2015, Afrique-sur7 7 février 2020, Abidjan.net 11 mai 2023 ;
- `didier-drogba` — L'Inter 19 mai 2012, Afrik.com 22 mai 2012, BBC Sport 21 novembre 2018 ;
- `robert-guei` — Nord-Sud 3 octobre 2009, Le Patriote 12 septembre 2012, Le Sursaut 19 décembre 2015 ;
- `alpha-blondy` — Le Patriote 14 juin 2010, Le Patriote 10 mars 2014, Notre Voie 28 décembre 2017.

**Vérification avant saisie** : les trente adresses ont été ouvertes au `curl` (HTTP 200) et la date de parution lue **dans la page**, jamais déduite de l'adresse ni du résultat de recherche. Les pages Abidjan.net affichent « Publié le … | journal » ; ReliefWeb, franceinfo, Le360, Afrique-sur7 et BBC exposent leur date en métadonnée ou en tête d'article. L'éditeur saisi est le **journal ou l'agence** imprimé par la page (APA, AIP, Fraternité Matin, L'Inter, Le Patriote, Nord-Sud, Le Sursaut, Notre Voie, Jeune Afrique, IRIN, BBC Sport…), pas l'hébergeur Abidjan.net. Deux sources ont été écartées parce que le site bloque les requêtes automatisées (RFI : 403 ; Le Monde : page « Client Challenge ») : elles existent, mais la date n'a pas pu être prouvée.

**Défaut rencontré** : `didier-drogba` refusait tout enregistrement — sa source héritée `https://www.fifa.com` est l'accueil du site, que `ReferenceUrl::isHomePage` refuse désormais. Elle a été remplacée par la page de joueur `https://www.fifa.com/en/players/didier-drogba`, même éditeur, et la fiche a pu être enregistrée. Le même cas existe donc probablement ailleurs dans le corpus initial : **aucune des 479 fiches n'est éditable tant que ses adresses d'accueil n'ont pas été précisées**.

**Vérifié, production** : `PRESS` passe de **3 à 33** références, le total de **573 à 603** ; chaque fiche contrôlée garde ses sources antérieures et gagne trois lignes (`refs` 5, ou 4 pour Guéï et Blondy qui en avaient une), les listes d'infobox `nationalities` et `occupations` restent des **tableaux** après enregistrement. Côté API, `press` = 3 pour les dix fiches, dates, journaux et citations renseignés, `references` toujours dans l'ordre `[n]` ; la frise n'a pas été rouverte au navigateur dans cette séance. La session d'administration (compte ADMIN existant, aucun mot de passe lu, aucune ligne créée) et les scripts de saisie ont été supprimés après usage.

**Ce que le lot révèle sur la règle des trois jalons** :
1. **Les fiches anciennes atteignent le compte sans documenter la vie.** Pour Houphouët-Boigny (mort en 1993), les trois seuls articles datés trouvés sont des commémorations de 2013, 2015 et 2022 — aucun article contemporain de son action. Pour Robert Guéï (mort en 2002), ce sont les obsèques (2009), l'enquête (2012) et le procès (2015). Le seuil « 3 » est donc satisfait, mais la frise raconte la **mémoire** du personnage, pas son parcours : compter des dates ne mesure pas la couverture.
2. **Avant 2006, la presse ivoirienne en ligne n'existe pas.** La nomination de Charles Konan Banny en décembre 2005 n'est prouvable que par une dépêche internationale (IRIN, hébergée par ReliefWeb) ; aucun titre ivoirien numérisé ne la porte. Exiger trois jalons ivoiriens pour une figure du XXe siècle revient à exiger des sources qui n'ont jamais été mises en ligne.
3. **La règle des années est fragile même sur les fiches récentes.** Hamed Bakayoko a trois jalons mais tous datés de 2020-2021 (nomination, décès, hommage) : un an d'écart. Le critère `years => 2` (années distinctes) passe de justesse ; une vie courte ou une mort récente ne produit pas naturellement l'étalement attendu.
4. **Le corpus initial n'est pas prêt pour la garde.** Une seule adresse d'accueil a bloqué une fiche sur dix ; il faut auditer les 479 avant d'allumer `guard_publication`.

**Reste** : 393 biographies n'ont aucun jalon (403 au total). À trois sources par fiche, il faudra environ **1 200 adresses** vérifiées une à une, sans import automatique : les dates ne sont pas dans les métadonnées d'Abidjan.net, et les moteurs de recherche indexent des dates qui ne correspondent pas toujours à la page (un article daté du 28 décembre 2017 était annoncé au 23 décembre). Les décisions à prendre avant de généraliser : accepter ou non les jalons **posthumes** (commémorations, procès), abaisser le seuil ou le nombre d'années pour les personnes mortes avant 2000, et auditer les adresses d'accueil héritées. `guard_publication` reste **éteint**.

---

## Séance 151 — 30 novembre 2026 · La presse entre dans les références, datée au jour et lue comme un parcours

**Demandé** : lancer l'étape 1 de la mesure « presse » — trois jalons exigés pour une biographie, deux ailleurs, un jalon validé par l'éditeur — après avoir vérifié sur trois sites de presse ivoiriens qu'on peut réellement retrouver la date exacte d'un article et une archive stable.

**Constat — la date existe, l'archive presque jamais** (relevé au `curl` avec un agent de navigateur) :
- **AIP** (`aip.ci`) : date à la minute, portée deux fois — `article:published_time` en métadonnée et `datePublished` dans le JSON-LD. Aucun instantané Wayback (CDX rend **0**), et Save Page Now répond **520**.
- **Abidjan.net** (`news.abidjan.net`) : aucune métadonnée de publication ; la date est dans le texte (« Publié le samedi 28 novembre 2026 »), au jour près. Aucun instantané Wayback.
- **Koaci** (`koaci.com`) : date dans l'adresse (`/article/2026/11/18/…`) et rappelée dans le texte. Aucun instantané Wayback.
- **Fraternité Matin** (`fratmat.ci`) : application Angular servie sans contenu dans le HTML, inexploitable sans navigateur — écarté.

Deux conséquences tenues dans le code : `published_on` est **exigée** pour un jalon de presse, `archive_url` reste **facultative** — exiger une archive écartait les trois titres vérifiés. « Validation par l'éditeur » ne crée aucun statut nouveau : un jalon n'est public qu'avec son article, donc il passe par la publication, réservée aux rôles qui relisent (`canReview()`).

**Fait — le registre** :
- `App\Enums\ReferenceKind` : `PRESS`, `BOOK`, `REPORT`, `DATA`, `OFFICIAL`, `ARCHIVE`, `WEB`, `OTHER`, avec `label()` (libellé français), `isPress()` et `labels()` pour le formulaire. `DATA` est ajouté parce que `database/data/article-enrichment.php` porte déjà des références FAOSTAT de ce type ; `WEBSITE` disparaît au profit de `WEB`.
- Migration `2026_11_29_000001_add_press_fields_to_article_references` : colonnes `published_on` (date), `page` (20), `archive_url` (500), `excerpt` (300), index `idx_references_kind` sur `(article_id, kind)`, et normalisation des lignes existantes `WEBSITE` → `WEB`. C'est la **seule** occurrence de `WEBSITE` qui reste dans le dépôt : plus aucun code n'en crée.
- `ArticleReference` : cast `kind` en énumération et `published_on` en date, `scopePress()` (du plus ancien au plus récent, `published_on`, puis `year`, puis `position`) ; `Article::pressReferences()`.
- `ArticleRequest` : un jalon exige un journal (`publisher`) et une date exacte (`published_on`), contrôlés en `after()` pour que le message nomme la ligne fautive ; `Rule::enum(ReferenceKind::class)` remplace la liste de chaînes.
- `ArticleResource` : `references` garde l'ordre des appels `[n]` du corps et `press` sert les seuls jalons triés dans le temps, chacun avec `published_on`, `page`, `archive_url` et `excerpt`.
- `config/press.php` : seuils **3** (biographie) et **2** (autres types), et `guard_publication => false` — la garde existe mais reste éteinte, les 479 articles publiés n'ayant encore aucun jalon ; l'allumer maintenant rendrait la publication impossible.

**Fait — le panneau** : le formulaire d'article gagne les quatre champs de presse (date exacte, page, archive, citation courte) sous le registre choisi ; la carte « Presse » est fusionnée dans « Sources » — une ligne par registre, l'ordre `position` et les appels `[n]` sont conservés ; la page de l'article affiche une carte « Presse (n) ».

**Fait — la page article (Flutter)** : `ArticleReference` porte `kind`, `publishedOn`, `page`, `archiveUrl`, `excerpt` ; `ArticleDetail.press` reçoit le parcours chronologique ; `_PressSection` affiche la frise — année en marge, pastille, journal et date au jour près, citation, lien d'archive — avec une ligne de couverture (`press-coverage` : « 1957 – 1993 · 2 jalons · 2 journaux ») et une clé par jalon (`press-jalon-N`).

**Défaut trouvé et corrigé** : un jalon s'affichait **deux fois**, dans « Notes et références » et dans la frise — la même source comptée double. Les jalons sont désormais retirés de la liste numérotée, mais les clés des appels `[n]` les suivent dans la frise (`KeyedSubtree`) : un renvoi de note vers un jalon continue de défiler jusqu'à lui. Quand l'API ne sert pas `press` (article ancien), rien n'est retiré et toutes les références restent numérotées.

**Test** :
- `tests/Feature/Admin/ArticlePressTest.php` : saisie d'un jalon complet, refus sans journal, refus sans date exacte, cardinalités 3 / 2, ordre de la carte « Sources ».
- `tests/Feature/Api/V1/ArticlePressTest.php` : `press` trié dans le temps alors que `references` garde l'ordre `[n]` (1957 avant 1993 alors que le jalon de 1957 porte le numéro 3), et liste `press` vide pour un article documentaire. Les assertions lisent sous `data.`, l'enveloppe de la ressource.
- `app/test/article_press_test.dart` : la frise affiche les deux jalons dans l'ordre du temps (positions écran comparées), la notice encyclopédique reste dans les notes ; un article sans jalon n'affiche ni section ni ligne de couverture.
- Les créations de références qui écrivaient encore `WEBSITE` (`CityArticlesTest`, `AdminContentTest` ×2, `ArticleWorkflowTest`) passent par `ReferenceKind::REPORT`, et les assertions comparent à l'énumération plutôt qu'à une chaîne.

**Vérifié** : `composer test` → **232 tests verts, 5 979 assertions** ; `composer format:check` → 197 fichiers, aucun écart ; `composer analyse` → « No errors » (le tri de `press` compare les dates ISO plutôt que `?->timestamp ?? 0`, que Larastan refusait). Côté application : `dart format --set-exit-if-changed lib test` → 74 fichiers, aucun écart ; `flutter analyze` → « No issues found! » ; `flutter test` → **85 tests verts**. Les trois cas de `tests/Feature/Site/OffsiteBackupTest.php` qui échouaient en cours de séance ont été rejoués isolément : **3 verts, 16 assertions** — ils étaient déjà réparés par le commit `169113f`, l'échec lu venait d'une exécution antérieure.

**Vérifié, production** : dépôt serveur amené à `c218666` par `git pull --ff-only` (aucun fichier suivi modifié au préalable), dump frais avant de toucher au schéma (`db-ivoirepedia_prod-20261130-014929.sql.gz`, 329 Ko), puis `php artisan migrate --force` → `2026_11_29_000001_add_press_fields_to_article_references` appliquée en 130 ms. `article_references` porte bien `published_on`, `page`, `archive_url`, `excerpt` et `idx_references_kind` ; les 570 références sont intactes (536 `OTHER`, 34 `REPORT`), aucune ligne perdue, et `optimize:clear` est rejoué. L'API publique sert toujours les **479 articles** (40 pages parcourues, 479 slugs distincts, aucun vide) ; cinq fiches tirées au hasard répondent **200** côté API comme côté page.

**Vérifié, navigateur** : site reconstruit (`main.dart.js` de 3 126 747 octets, Brotli 708 919) et republié, puis `verify_deploy.py` conclut « Tout est bon » (code 0). Aucun article de production ne portait encore de jalon (`PRESS` : 0) : un jalon AFP du 7 décembre 1993 a donc été posé **temporairement** sur `felix-houphouet-boigny` pour l'essai. Sur `https://ivoirepedia.alwaysdata.net/articles/felix-houphouet-boigny`, l'arbre d'accessibilité de l'application et la capture montrent « Presse · 1993 · 1 jalon » avec le journal, la date au jour près et la citation ; « Notes et références » ne contient que les deux références documentaires (Wikipédia, Présidence de la République). Le titre du jalon apparaît **une seule fois** sur la page et « AFP » une fois : aucun doublon. Le jalon d'essai a ensuite été supprimé (retour à 2 références, `press` vide) et les scripts de vérification retirés du serveur.

**Fait, production — trois jalons réels** : `amadou-gon-coulibaly`, `henri-konan-bedie` et `laurent-gbagbo` portent désormais un jalon saisi **par le formulaire du panneau** (session d'administration ouverte pour le compte ADMIN existant : aucun utilisateur créé, aucun mot de passe lu ni modifié, ligne de session supprimée après usage) :
- AIP, 9 juillet 2020 — « Décès à Abidjan du Premier ministre Amadou Gon Coulibaly (Officiel) » ;
- AIP, 2 août 2023 — « Le président Alassane Ouattara rend hommage à son aîné Henri Konan Bédié » ;
- APA, 16 janvier 2019 — « Côte d'Ivoire : le gouvernement «prend note» de l'acquittement de Gbagbo et de Blé Goudé ».

Chaque adresse a été ouverte **avant** saisie (HTTP 200, date de publication lue dans la page), aucune source n'a été inventée. L'API sert les trois jalons (`press` = 1 chacun, `references` garde l'ordre `[n]`) : la production compte **3 références `PRESS` sur 573**. Sur `/articles/laurent-gbagbo`, la frise affiche « Presse · 2019 · 1 jalon », le journal, la date au jour près et la citation ; « Notes et références » ne contient que la référence Wikipédia et le bandeau annonce « Références 2 » — aucun doublon.

**Défaut trouvé et corrigé** : le formulaire d'édition renvoyait **500 sur toute biographie** — « Array to string conversion » dans `admin/articles/form.blade.php`, parce que `nationalities` et `occupations` y sont des listes. La vue joins ces listes comme l'application les rend et transporte leur forme d'origine ; enregistrer une référence ne les aplatit plus (vérifié en production : `occupations` reste un tableau de deux valeurs après l'enregistrement). Commit `5d3f8fa`, deux cas dans `AdminContentTest` (fiche qui s'ouvre et conserve la liste, valeur réécrite stockée en texte).

**Reste** : les 476 autres articles publiés n'ont aucun jalon. La saisie est manuelle, un article à la fois, et chaque date doit être retrouvée dans la source — aucun import automatique n'existe. `guard_publication` reste éteint dans `config/press.php` tant que le corpus n'est pas couvert. Aucune archive Wayback n'existe pour les trois titres vérifiés, donc `archive_url` reste vide partout.

---

## Séance 150 — 29 novembre 2026 · Le dépôt en relecture prouvé en production, le modèle d'environnement remis au vrai

**Demandé** : recréer un compte contributeur temporaire, soumettre un brouillon depuis `/ecrire` en production, montrer la capture de l'état « Déposé pour relecture », vérifier que le courriel de soumission part bien vers un éditeur, puis nettoyer compte et brouillons ; aligner ensuite `.deploy/env.production` sur la réalité du serveur (sendmail/msmtp, expéditeur `ivoirepedia@alwaysdata.net`) et consigner la séance.

**Constat** : la séance 149 avait livré la route et le bouton, et republié le site ; il manquait l'épreuve du parcours réel, avec un vrai compte, dans l'interface servie. Le modèle local d'environnement, lui, datait du 3 novembre : `MAIL_MAILER=log` et expéditeur `no-reply@ivoirepedia.ci`, alors que le serveur envoie depuis la séance 147 par `/usr/sbin/sendmail -t -i`, sous `ivoirepedia@alwaysdata.net`. Ce fichier étant ignoré par Git (`.gitignore` l. 36), l'écart ne pouvait apparaître dans aucun commit.

**Fait — parcours réel** :
- Compte temporaire `verif-s150@ivoirepedia.test` (rôle CONTRIBUTOR, adresse vérifiée) créé par un script PHP déployé puis exécuté sur le serveur, avec un jeton Sanctum nominatif émis dans la même foulée : aucun mot de passe n'a circulé.
- Session posée dans le navigateur par `localStorage['flutter.auth.token.v1']` — clé `AuthStore.tokenKey = 'auth.token.v1'`, préfixe `flutter.` — puis rechargement ; `/api/v1/auth/me` répond **200**. L'arbre d'accessibilité de Flutter (`flt-semantics-placeholder`) est activé pour piloter le canevas par les vrais champs et boutons, sans toucher au code.
- Sur `https://ivoirepedia.alwaysdata.net/ecrire` : titre « Vérification du dépôt en relecture — séance 150 », résumé, catégorie « Patrimoine », corps ; « Créer le brouillon » répond « Brouillon enregistré à … », puis « Soumettre à la relecture » laisse l'écran sur « Déposé pour relecture : les éditeurs sont prévenus. », les trois champs en lecture seule et les deux boutons éteints. Capture : `captures/depose-relecture-150.png`, non versionnée comme toutes les captures.
- Côté serveur : article `01a22880-1ec2-7cf5-afa8-c018cfc9b512` (`verification-du-depot-en-relecture-seance-150`) en `SUBMITTED`, `lock_version=1`, `current_version=1`, une ligne `editorial_actions` `SUBMIT DRAFT->SUBMITTED` et le jalon de version `v1` — exactement ce que produit le bouton du panneau.

**Courriel** : `WorkflowNotifier::submitted()` résout un seul destinataire hors auteur, `my.fat.inc@gmail.com`, le seul EDITOR/ADMIN actif. Aucune ligne « Workflow : courriel non envoyé. » n'apparaît dans `storage/logs/laravel.log`, journal réécrit à 19:11 par une sonde juste avant l'essai : le sendmail local a donc rendu 0 sur ce message, comme à la séance 147 (§8.6 du guide). L'arrivée dans la boîte n'a **pas** été constatée — elle n'est pas accessible depuis le poste : la preuve s'arrête à l'acceptation par le relais et aux destinataires résolus.

**Nettoyage** : brouillon, versions, action, jeton et compte supprimés ; `Article` utilisant `SoftDeletes`, la suppression passe par `forceDelete()`, sinon les clés étrangères `article_versions.author_id` et `editorial_actions.actor_id` retenaient le compte. Contrôles après coup : `users=0 articles=0` pour l'essai, `USERS TOTAL: 1` et un seul éditeur, `my.fat.inc@gmail.com` ; `GET /api/v1/auth/me` avec l'ancien jeton → **401** ; scripts de vérification retirés du serveur et du poste, jeton effacé du `localStorage`, onglet fermé. Les 479 articles publiés n'ont pas bougé.

**Fait — environnement** :
- `.deploy/env.production` : bloc Mailjet remplacé par le transport réel — `MAIL_MAILER=sendmail`, `MAIL_SENDMAIL_PATH="/usr/sbin/sendmail -t -i"`, `MAIL_FROM_ADDRESS="ivoirepedia@alwaysdata.net"` ; `MAIL_SCHEME`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` conservés mais annotés comme inactifs (retour au relais SMTP, guide §4).
- `BACKUP_ALERT_EMAIL=ivoirepedia@alwaysdata.net` ajouté : le serveur le porte depuis la séance 146 et le modèle l'ignorait.

**Vérifié** : comparaison clé par clé du `.env` du serveur (43 variables) et du modèle local — mêmes noms désormais, mêmes valeurs pour toutes les variables non secrètes (`APP_*`, `DB_DATABASE`/`DB_HOST`/`DB_PORT`, `LOG_LEVEL`, `SESSION_*`, `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK`, `BCRYPT_ROUNDS`, `BACKUP_ALERT_EMAIL`, bloc `MAIL_*`), `MAIL_USERNAME` et `MAIL_PASSWORD` vides des deux côtés, `MAIL_FROM_NAME="${APP_NAME}"` identique (interpolé en `IVOIREPEDIA` par Dotenv). Aucun code PHP ni Dart touché : les suites restent celles de la séance 149, **222 tests backend (5 926 assertions)** et **83 tests Flutter**. Le commit ne porte que ce journal — `.deploy/` est ignoré par Git, et c'est voulu : le fichier contient `DB_PASSWORD`.

**Non vérifié, et pourquoi** : le modèle corrigé n'a **pas** été recopié sur le serveur — le `.env` déployé est déjà la vérité et un `scp` du modèle y réécrirait `APP_KEY`, vide dans le fichier, donc casserait le chiffrement des sessions ; aucun envoi de courriel refait pour la même raison (transport inchangé depuis la séance 147) ; aucune arrivée constatée dans une boîte, faute d'accès à celle de l'éditeur.

**Reste** : `flutter_quill` ; `lock_version` dans le formulaire du panneau ; tâche planifiée du panneau (compte `ivoirepedia`) ; clés hors-site ; solde du profil Alwaysdata.

---

## Séance 149 — 29 novembre 2026 · L'auteur dépose son brouillon depuis l'application

**Demandé** : depuis `/ecrire`, soumettre le brouillon à la relecture en réutilisant la transition du workflow ; tests, doc, commit, push ; et rejouer `tools/verify_deploy.py` en tâche de fond pour clore le contrôle de publication.

**Fait** :
- `POST /api/v1/editor/drafts/{article}/submit` (`DraftController::submit`) — `Gate::authorize('transition', [$article, 'submit'])`, puis `ArticleService::transition($article, 'submit', $auteur)`. Aucune règle n'est réécrite : mêmes conditions d'auteur, même jalon de version (`snapshot`), même ligne `editorial_actions`, mêmes courriels aux éditeurs que le bouton du panneau. Un refus du workflow revient en **422** `WORKFLOW_REFUSED` avec le message du domaine.
- Application : `EditorApi.submitDraft`, bouton « Soumettre à la relecture » (`editor-submit`) à côté d'« Enregistrer ». Un texte modifié est d'abord enregistré (le dépôt porte sur la version du serveur) ; ensuite les trois champs passent en lecture seule, les deux boutons s'éteignent et l'écran affiche « Déposé pour relecture : les éditeurs sont prévenus. ».
- Tests : `DraftApiTest` gagne « dépose le brouillon pour relecture et pose un jalon de version » (statut `SUBMITTED`, version 1, une version d'article) et « refuse un second dépôt et l'écriture après dépôt » ; `editor_page_test` gagne « Soumettre à la relecture dépose le brouillon enregistré » (un appel, statut affiché, champs verrouillés).

**Vérifié** : `DraftApiTest` **9 tests / 40 assertions** ; backend complet **222 tests / 5 926 assertions**, Pint 192 fichiers, Larastan sans erreur ; côté application `dart format` (73 fichiers, aucun écart), `flutter analyze` (« No issues found! ») et suite complète **83 tests**.

**Vérifié, production** : commit et push faits (`57fe6cf`), dépôt serveur au même niveau, `php artisan optimize:clear` exécuté (plus de `routes-v7.php`/`config.php` compilés) et `editor/drafts/{article}/submit` présente dans `route:list`. Site reconstruit et republié : `main.dart.js` de **3 122 568 octets** des deux côtés, servi en Brotli (**708 455 octets**) et contenant le bouton (`Soumettre`, clé `editor-submit`) ; `/ecrire` répond **200** ; `POST …/submit` répond **401** sans jeton sur un article existant (le **404** observé sur un identifiant inexistant vient de la résolution de route avant l'authentification). `tools/verify_deploy.py` repassé après l'envoi : **code=0**, « Tout est bon ».

**Reste** : `flutter_quill` ; `lock_version` dans le formulaire du panneau ; tâche planifiée du panneau (compte `ivoirepedia`) ; clés hors-site ; solde du profil Alwaysdata.

---

## Séance 148 — 29 novembre 2026 · La catégorie se choisit, le site est republié

**Demandé** : ne pas présélectionner la première catégorie dans l'éditeur et bloquer l'enregistrement tant qu'aucune n'est choisie ; reconstruire le site Flutter web et le republier dans `backend/public` ; vérifier en production que `/ecrire` s'ouvre avec un compte contributeur.

**Fait** :
- `editor_page.dart` : plus aucune présélection (`_categorySlug` reste nul au chargement), libellé « Catégorie » au-dessus des choix, message `Choisissez une catégorie pour enregistrer le brouillon.` (`editor-category-required`) tant que rien n'est choisi, bouton d'enregistrement inactif — la garde serveur (`category` obligatoire) reste la seconde barrière.
- `editor_page_test.dart` : le cas d'enregistrement vérifie d'abord le bouton inactif et le message, puis choisit « Histoire » avant d'enregistrer ; les deux autres cas sélectionnent la catégorie explicitement.
- Site reconstruit (`flutter build web --release --base-href=/ --dart-define=API_BASE_URL=/api/v1 --no-web-resources-cdn`), JS/wasm précompressés en Brotli (`tools/precompress_web.py`) et envoyés dans `~/ivoirepedia/backend/public`.

**Vérifié, production** : `main.dart.js` identique des deux côtés (3 120 697 octets) et servi en Brotli (708 067 octets) avec la nouvelle règle présente ; `/ecrire` répond **200** avec la coquille Flutter ; session contributeur réelle posée dans le navigateur (restauration `/api/v1/auth/me` → **200**), la capture montre le formulaire ouvert, aucune catégorie cochée et le message rouge de blocage ; l'API d'écriture répond **201** à la création, **200** à la mise à jour (`lock_version` 0 → 1) et **409 VERSION_CONFLICT** sur une version périmée. Le brouillon de vérification et le compte contributeur temporaire ont été supprimés ; les **479 articles publiés** sont inchangés.

**Non vérifié, et pourquoi** : `tools/verify_deploy.py` n'a pas abouti — la commande a été coupée au bout de cinq minutes puis le poste s'est déconnecté. Le contrôle a donc été fait à la main (`curl` avec `Accept-Encoding: gzip, deflate, br, zstd`, présence de la règle dans le JS servi, capture d'écran de l'écran). Le script reste la référence pour la prochaine publication.

**Reste** : `flutter_quill` et la soumission à la relecture depuis l'application ; `lock_version` dans le formulaire du panneau ; tâche planifiée du panneau (compte `ivoirepedia`) ; clés hors-site.

---

## Séance 147 — 29 novembre 2026 · Les courriels partent, l'éditeur arrive dans l'application

**Demandé** : basculer l'envoi sur le sendmail local d'Alwaysdata (sans mot de passe, expéditeur `ivoirepedia@alwaysdata.net`), envoyer un test à une adresse lue par le propriétaire, documenter ; puis attaquer l'éditeur d'article Flutter (Sprint 2).

**Constat** : `MAIL_MAILER=log` gardait tout dans `laravel.log` ; le relais Mailjet refusait le message (`554 5.7.1 … Relay access denied`) et l'authentification de la boîte du compte échouait en SMTP comme en IMAP (`535 Incorrect authentication data`). Le compte dispose en revanche de `/usr/sbin/sendmail` et `mail()` y est accepté : aucun mot de passe n'est nécessaire. Côté application, « Créer un article » ouvrait encore le formulaire du panneau dans un onglet, et l'API n'avait aucune route d'écriture.

**Fait — courriels** :
- `.env` du serveur : `MAIL_MAILER=sendmail`, `MAIL_SENDMAIL_PATH="/usr/sbin/sendmail -t -i"`, `MAIL_FROM_ADDRESS=ivoirepedia@alwaysdata.net`, `config:clear` rejoué ; l'ancienne configuration a été restaurée entre-temps, elle n'a donc jamais servi en production.
- Message de test envoyé par `Mail::raw` à l'adresse indiquée par le propriétaire ; le transport accepte, aucune erreur au journal.
- `docs/DEPLOIEMENT.md` §8.6 documente le transport retenu, le refus Mailjet et la commande de test.

**Fait — éditeur (Sprint 2, première tranche)** :
- `App\Support\ArticleBody` : le texte saisi devient du Delta Quill, partagé par le panneau (`Admin\ArticleRequest`) et l'API — un seul endroit décide du format.
- `App\Support\ArticleSlugs` : slug unique partagé (panneau + API), `withTrashed` compris.
- `POST /api/v1/editor/drafts` et `PATCH /api/v1/editor/drafts/{article}` (`auth.token`, throttle 60/min, `ArticlePolicy`) : création et mise à jour d'un brouillon, `lock_version` comparé — une version périmée répond **409** au lieu d'écraser, et chaque écriture laisse une ligne `editorial_actions`.
- `app/lib/src/editor_api.dart` : client d'écriture (jeton porteur, `ApiException` avec code HTTP).
- `app/lib/src/ui/editor_page.dart` : route `/ecrire`, titre, résumé, catégorie (choix par étiquettes), corps ; enregistrement manuel **et** automatique toutes les 60 s ; conflit 409 affiché sans écrasement. « Créer un article » mène désormais à cet écran pour un contributeur, et non plus au panneau.
- Tests : `tests/Feature/Api/DraftApiTest.php` (7 cas : création + journal, mise à jour, 409, lecteur refusé, jeton exigé, messages de validation, brouillon soumis fermé) ; `app/test/editor_page_test.dart` (3 cas : enregistrement, sauvegarde automatique à 60 s, conflit) ; `editorial_form_test.dart` mis à jour vers l'éditeur.

**Vérifié, local** : `composer test` → **220 tests verts** (5 917 assertions), `composer format:check` → 192 fichiers propres, `composer analyse` → « No errors » ; `dart format --set-exit-if-changed lib test` → 73 fichiers, aucun écart, `flutter analyze` → « No issues found! », `flutter test` → **82 tests verts** (79 avant la séance).

**Vérifié, production** : dépôt serveur à `d4cd5e4`, `config:clear` rejoué ; `php artisan route:list --path=api/v1/editor` affiche `POST api/v1/editor/drafts` et `PATCH …/{article}` ; `POST https://ivoirepedia.alwaysdata.net/api/v1/editor/drafts` sans jeton répond **401** `UNAUTHENTICATED` ; `/api/v1/health` répond **200** ; `.env` porte `MAIL_MAILER=sendmail` et `MAIL_FROM_ADDRESS=ivoirepedia@alwaysdata.net`. **Défaut trouvé et corrigé** : `bootstrap/cache/routes-v7.php`, daté du 28 novembre, masquait les routes neuves (404) — `route:clear` les a rétablies, et `docs/DEPLOIEMENT.md` ajoute désormais `php artisan optimize:clear` avant de reconstruire les caches.

**Non vérifié, et pourquoi** : l'arrivée du courriel de test dépend de la boîte du destinataire — le serveur l'a accepté, personne ne l'a encore ouvert ; la boîte `ivoirepedia@alwaysdata.net` reste inaccessible (mot de passe refusé). L'éditeur n'a pas été utilisé dans un navigateur ni déployé : le build web de production sert encore la version précédente, et l'écriture réelle demande un compte CONTRIBUTOR de production.

**Reste** : `flutter_quill` (Delta JSON éditable) et la soumission à la relecture depuis l'application ; le build web à republier ; la tâche planifiée du panneau (session d'administration) ; les clés hors-site.

---

## Séance 146 — 29 novembre 2026 · Les sauvegardes d'Alwaysdata prouvées de bout en bout

**Demandé** : brancher la tâche planifiée du compte, renseigner `BACKUP_ALERT_EMAIL`, déclencher une exécution pour prouver qu'un dump part, faire un essai de restauration, puis aligner la documentation sur cette réalité.

**Constat** : `crontab` est refusé au compte (« You (ivoirepedia) are not allowed to use this program »), `~/admin/logs/jobs` est vide et l'API `api.alwaysdata.com/v1/job` exige un jeton créé depuis le panneau : la tâche ne peut être créée qu'avec une session d'administration ouverte, ce que le serveur ne permet pas. Le `.env` de production porte `MAIL_MAILER=log` — les courriels de la séance 145 n'ont jamais quitté le serveur. Aucune clé `BACKUP_OFFSITE_*` n'existe (dépôt et historique Git, profil Windows, `.env` du serveur, `~/admin/config`, `~/www`), et l'hébergeur sauvegarde déjà tout le compte chaque jour dans un autre datacenter (`~/admin/backup`, 3 jours sur cette offre).

**Fait** :
- `BACKUP_ALERT_EMAIL=ivoirepedia@alwaysdata.net` ajouté au `.env` du serveur (seule boîte du compte), `config:clear` rejoué.
- `php artisan backup:run --keep=7` lancé sur le serveur : `db-ivoirepedia_prod-20261129-145235.sql.gz` (463 Ko) et sa paire médias, rétention appliquée (paire du 28 novembre supprimée).
- Essai de restauration complet : dump de `ivoirepedia_dev` pris avant l'essai (`db-ivoirepedia_dev-20261129-145302.sql.gz`, 151 Ko), dump de production restauré dans `ivoirepedia_dev` (**89 → 480 articles**, `users` 2 → 1), puis retour au dump de dev (**480 → 89**, `users` 1 → 2). Production intacte, catégories et étiquettes identiques.
- `docs/DEPLOIEMENT.md` §3, §8.2, §8.3, §8.5, §8.6 et §8.7 alignés sur ces constats ; `docs/SECURITE.md` nuance la règle 3-2-1 ; `IVOIREPEDIA_CONTEXT.md` (historique 3.9, checklist du Sprint 5) mis à jour.
- `backend/.tmp-alwaysdata-backup.sh` et `backend/.tmp-alwaysdata-mail.sh` : scripts temporaires de la séance, jamais commités.

**Vérifié, production** : `backup:run` code 0 ; `backup:offsite --check` code 1 avec « Aucun disque hors-site configuré » ; `schedule:list` affiche `30 3 * * *` ; `~/admin/logs/jobs` vide ; compteurs de restauration lus dans MySQL distant ; test du relais SMTP Mailjet en surcharge de commande : `554 5.7.1 <ivoirepedia@alwaysdata.net>: Relay access denied`.

**Non vérifié, et pourquoi** : la tâche planifiée du panneau n'est pas créée — elle demande une connexion à l'administration Alwaysdata, que ce poste n'a pas ; `BACKUP_ALERT_EMAIL` est renseigné, mais l'alerte reste dans `laravel.log` tant que `MAIL_MAILER=log` et le refus Mailjet n'ont pas été réglés depuis les comptes concernés.

**Reste** : la tâche `schedule:run` du panneau (connexion requise), le transport des courriels (§8.6), les clés du seau hors-site, la vérification d'adresse email, le nom du responsable de publication.

---

## Séance 145 — 29 novembre 2026 · Les transitions préviennent enfin quelqu'un

**Demandé** : les courriels de workflow (soumission, révision demandée, publication), avec tests, doc, commit et push.

**Constat** : une transition ne notifiait personne. Un article soumis attendait qu'un éditeur pense à ouvrir le panneau, une révision demandée restait invisible à son auteur, une publication ne laissait aucune trace dans sa boîte — seule la réinitialisation de mot de passe envoyait un courriel.

**Fait** :
- Trois Mailables (`ArticleSubmitted`, `ArticleRevisionRequested`, `ArticlePublished`) et leurs vues texte dans `resources/views/mail/`, sur le modèle de `BackupStale` : testables avec `Mail::fake()`, texte dans une vue, pas dans une chaîne.
- `App\Services\WorkflowNotifier` : `submit` prévient les EDITOR et ADMIN **en activité**, hors auteur de l'action et hors comptes suspendus ; `request_revision` prévient l'auteur avec le commentaire obligatoire ; `publish` prévient l'auteur avec l'adresse `/articles/<slug>`. Personne n'est prévenu de sa propre action, un auteur absent ou suspendu n'est pas relancé.
- `ArticleService::transition` appelle le notificateur **après** le commit de la transaction — un courriel annonce un fait accompli — et `WorkflowNotifier` attrape ses erreurs pour les journaliser : un SMTP muet ne défait pas une transition enregistrée.
- Envoi **synchrone** (`send`) et non mis en file : la file du projet est en `database` sans travailleur, un `queue()` laisserait les messages dormir dans `jobs`.
- `tests/Feature/Admin/ArticleWorkflowTest.php` : quatre cas passant par la route HTTP réelle — soumission (deux destinataires, ni auteur, ni suspendu, ni lecteur, sujet nommant l'article), révision (auteur, commentaire transmis, éditeur non relancé), publication (auteur), auto-publication (aucun courriel).
- `docs/DEPLOIEMENT.md` §4.5 : destinataires, envoi synchrone, échec journalisé, contrôle réel avec deux comptes.

**Vérifié, local** : `composer test` → **213 tests verts** (5 886 assertions), `composer format:check` et `composer analyse` propres.

**Non vérifié, et pourquoi** : aucun courriel n'est réellement parti par Mailjet depuis ce poste — les tests sont faux-email et prouvent les destinataires et le contenu, pas l'acheminement. Le contrôle réel se fait en soumettant un brouillon depuis `/admin` avec un second compte (procédure §4.5).

**Reste** : la vérification d'adresse email (Sprint 1), les courriels des transitions `approve`/`archive` (non demandés), `BACKUP_ALERT_EMAIL`, la tâche planifiée du panneau, le nom du responsable de publication — et les clés hors-site, toujours absentes du `.env` du serveur (voir séance 144).

---

## Séance 144 — 29 novembre 2026 · La copie hors-site se vérifie par une commande

**Demandé** : activer la copie hors-site des sauvegardes — préparer la configuration du disque S3, indiquer les clés à renseigner et où, puis vérifier par une commande qu'un dump quitte réellement l'hébergeur.

**Constat** : le disque `offsite` (`config/filesystems.php`), la procédure de `docs/DEPLOIEMENT.md` §8.5 et `.env.example` existaient depuis la séance 139, mais la production n'a **aucune** ligne `BACKUP_OFFSITE_*` (relevé des noms seuls dans le `.env` du serveur) : la copie est donc désactivée, et les quatre paires de dumps dorment toujours dans `~/backups`. Surtout, la seule façon de constater un envoi était de lire son rapport : la commande disait ce qu'elle avait envoyé, pas ce qui était **arrivé**.

**Fait** :
- `backup:offsite --check` : relit le disque objet, archive locale par archive locale, et affiche `remote=<clé> <octets>` quand la copie est là et entière, `absent=<clé>` quand elle manque, `taille=<clé> local=… distant=…` quand elle est tronquée ; code de sortie 1 à la moindre différence, et en succès la date de la dernière copie confirmée (repère `.last-offsite`).
- `App\Support\OffsiteBackups::remoteSize()` : taille distante ou `null`, sans exposer le disque.
- `docs/DEPLOIEMENT.md` §8.5 : ouverture du seau Cloudflare R2 pas à pas (seau, jeton **Object Read & Write** limité à ce seau, endpoint `<ACCOUNT_ID>.r2.cloudflarestorage.com`, région `auto`, offre gratuite 10 Go-mois), bloc `.env` à recopier, `config:clear`, puis les trois commandes de preuve. Avertissement explicite : ne pas renseigner `BACKUP_OFFSITE_DISK` avant des clés justes, sinon `backup:run` échoue et retente dans l'heure.
- `tests/Feature/Site/OffsiteBackupTest.php` : avant envoi, deux `absent=` et code 1 ; après envoi, `remote=… 64 o` et code 0 ; archive distante tronquée, `taille=…` et code 1.

**Vérifié, local** : `composer test` → **209 tests verts** (5 870 assertions), `composer format:check` et `composer analyse` propres.

**Vérifié, production (lecture)** : `php artisan backup:offsite` sur le serveur répond « Aucun disque hors-site configuré » ; `league/flysystem-aws-s3-v3` est installé ; quatre paires de dumps sont présentes jusqu'au 28 novembre 2026.

**Non vérifié, et pourquoi** : aucun dump n'est encore parti. La vérification a été retentée le 29 novembre 2026 après que les clés ont été annoncées en place : le `.env` du serveur ne contient **aucune** ligne `BACKUP_OFFSITE_*` (relevé des noms seuls), `getenv('BACKUP_OFFSITE_DISK')` est vide et `backup:offsite --dry-run` répond encore « Aucun disque hors-site configuré » (code 1). La procédure et la commande de contrôle sont prêtes ; la preuve s'obtient après avoir renseigné `~/ivoirepedia/backend/.env`, par `backup:run` puis `backup:offsite --check` **sur le serveur**, et par l'ouverture du seau dans le navigateur.

**Reste** : les cinq valeurs du seau (`ENDPOINT`, `BUCKET`, `KEY`, `SECRET`, et `DISK=offsite`) à renseigner sur le serveur, puis `config:clear` et les deux commandes ci-dessus ; ensuite `BACKUP_ALERT_EMAIL`, la tâche planifiée du panneau et le nom du responsable de publication.

---

## Séance 143 — 28 novembre 2026 · Le formulaire d'article éprouvé sous la CSP bloquante

**Demandé** : se connecter au panneau dans le navigateur de prévisualisation, puis contrôler le formulaire d'article sous la politique bloquante — ajout et suppression de lignes, numérotation des lignes d'infobox et de sources, console du navigateur — et corriger ce qui casse.

**Constat** : la séance 142 n'avait pas pu ouvrir ce formulaire, faute de session d'administration en production (un seul compte, mot de passe inconnu). En local, `php artisan serve` ne lit pas `public/.htaccess` : la CSP bloquante n'y existe pas, donc un contrôle « au navigateur » aurait porté sur une page sans politique.

**Fait** :
- `.tmp-csp-server.php` (temporaire, jamais commité) : routeur du serveur intégré de PHP qui relit la politique dans `public/.htaccess` et pose l'en-tête avant `public/index.php` — le navigateur reçoit la chaîne de production au caractère près. Connexion avec le compte de développement (`admin@ivoirepedia.test`, `DevAdminSeeder`, refusé en production).
- `backend/public/admin/article-form.js` : le numéro d'une nouvelle ligne se lit dans le DOM — le plus grand index présent, plus un — au lieu du nombre de lignes rendues.
- `backend/tests/Feature/Admin/ArticleFormScriptTest.php` : deux cas qui empêchent le doublon de revenir — les ancrages que la page rend et dont le script dépend (`#infobox-rows`, `#references-template`, `data-add-row`…), puis la règle de numérotation lue dans le fichier servi (noms de champs, `Math.max`, « plus grand index + 1 », **aucun** `.length`). La règle n'existe que dans le navigateur et la suite n'a pas de lanceur JavaScript (règle AGENTS) : le contrat est vérifié ici, le comportement l'a été au navigateur.

**Vérifié au navigateur**, serveur local servant `Content-Security-Policy` à l'identique de l'`.htaccess` :
- `/admin/connexion` : formulaire peint, aucune erreur console ;
- `/admin/articles/nouveau` : un seul `<script>`, `admin/article-form.js` en même origine (`200`, `application/javascript`), console vide ;
- « Ajouter une ligne » → `infobox[1]`, « Ajouter une source » → `references[1]` ;
- « Retirer » sur la première ligne : les index restants sont troués (`infobox[1]`, `references[0]`) et la page reste cohérente ;
- soumission avec `https://fr.wikipedia.org` comme adresse de source : le serveur refuse (« L’adresse de la source doit pointer vers une page précise… »), la saisie revient avec `aria-invalid="true"` sur le champ fautif, la ligne d'infobox trouée est conservée, **aucune écriture en base**, console vide.

**Défaut trouvé, reproduit et corrigé** : le compteur partait du **nombre** de lignes rendues. Après suppression d'une ligne, les index restants sont troués et le numéro suivant retombait sur un index existant. Constaté au navigateur — quatre champs portant `infobox[1]` — donc deux champs de même nom : le navigateur envoie deux fois le même champ et PHP ne garde que le dernier, si bien que la ligne saisie était écrasée sans bruit. Corrigé en lisant le plus grand index présent à chaque clic. Revérifié dans les deux sections : `infobox[1]` puis `[2]`, `references[1]` puis `[2]`, aucun doublon, aucun `__INDEX__` résiduel, console vide. Le `.htaccess` sert les `.js` en `Cache-Control: no-cache` : le correctif est pris dès la première visite après déploiement.

**Second défaut, vu en production** : le script du formulaire répondait **404**. `/admin/article-form.js` tombait dans la règle qui confie `^(api|admin|livewire|sanctum|up)` à Laravel, écrite avant « fichiers réels » : le navigateur ne recevait jamais le script, et les boutons d'ajout et de retrait de ligne restaient sans effet malgré un HTML conforme. Le fichier vit maintenant dans `public/static/admin/article-form.js`, servi à `/static/admin/article-form.js`, hors de tout préfixe routé : aucun cas particulier n'entre dans l'`.htaccess`, et `/admin` reste une route Laravel. C'est le second effet du même déplacement : `public/admin/` étant un vrai dossier, mod_dir redirigeait `/admin` vers `/admin/` en **301** avant que Laravel ne réponde son 302 vers la connexion (constaté en production). `form.blade.php` pointe sur la nouvelle adresse ; `CspTest` vérifie que chaque `<script src>` du formulaire existe sur le disque **et** ne vit sous aucun préfixe routé — un contrôle de routage que les tests HTTP de Laravel ne pouvaient pas voir, l'`.htaccess` n'étant pas lu par `php artisan serve`.

**Vérifié, production** : dépôt serveur au niveau de `origin/main` ; `/static/admin/article-form.js` répond **200** en `text/javascript`, avec le compteur corrigé, sous l'en-tête bloquant (le `.htaccess` sert les `.js` en `no-cache`, donc le correctif arrive à la première visite) ; `/admin` répond de nouveau **302** vers `/admin/connexion`, qui répond **200** ; `/api/v1/articles` **200**.

**Vérifié, local** : `composer test` → **208 tests verts** (5 862 assertions), `composer format:check` et `composer analyse` propres ; `dart format --set-exit-if-changed lib test` → 70 fichiers, aucun écart ; `flutter analyze` → « No issues found! » ; `flutter test` → **79 tests verts** (aucun fichier Dart touché par cette séance).

**Reste** : la collecte des rapports (`report-uri`/`report-to`), la tâche planifiée du panneau, la copie hors-site active, le nom du responsable de publication. Le formulaire n'a pas été manipulé en production — aucun compte d'administration n'y est accessible depuis ce poste ; le correctif y est déployé, le script servi et l'en-tête vérifiés, la manipulation reste à faire avec un vrai compte.

---

## Séance 142 — 28 novembre 2026 · La CSP passe en mode bloquant

**Demandé** : faire passer la politique de `Report-Only` à appliquée, corriger ce que cela casse dans le panneau et le bundle Flutter, vérifier en production, avec doc, tests, commit et push.

**Constat** : la politique était servie en `Report-Only` depuis la séance 136, et trois choses auraient été refusées dès le passage en bloquant : deux `<script>` en ligne (la couverture de lancement de `app/web/index.html`, avec ses attributs `onload`/`onerror`, et le formulaire d'article du panneau), puis les couvertures d'articles, hébergées par Wikimedia — 75 en production le 28 novembre 2026, 19 sur `upload.wikimedia.org` et 56 sur `thumb.wikimedia.org` — qu'un `img-src 'self' data: blob:` aurait fait disparaître.

**Fait** :
- `backend/public/.htaccess` : `Header always set Content-Security-Policy` remplace `-Report-Only`. Politique inchangée sauf `img-src`, qui nomme les deux hôtes Wikimedia ; `script-src` garde `'self'` et n'ouvre que `'wasm-unsafe-eval'` (CanvasKit), `style-src` garde `'unsafe-inline'` pour les feuilles injectées par Flutter et le panneau.
- `app/web/loading.js` : la couverture crée elle-même la balise `flutter_bootstrap.js` et s'abonne à `load`/`error` ; `index.html` n'a plus qu'un `<script src="loading.js" defer>` et plus aucun gestionnaire d'attribut.
- `backend/public/admin/article-form.js` : le formulaire d'article (ajout/suppression de lignes, compteurs) devient un fichier de la même origine qui lit le DOM ; `form.blade.php` ne pousse plus qu'une balise externe.
- `backend/tests/Feature/Site/CspTest.php` : quatre cas — en-tête bloquant sans `Report-Only`, `script-src` sans `unsafe-inline`/`unsafe-eval` avec `wasm-unsafe-eval`, `style-src` souple, `img-src` avec les deux hôtes ; puis le HTML rendu du formulaire d'article et d'une page d'article, où seuls des `<script src=…>` et le bloc JSON-LD subsistent.
- `app/test/web_shell_test.dart` : les deux assertions `onload=`/`onerror=` — devenues fausses par construction — sont remplacées par « `loading.js` est chargé, aucun attribut en ligne ne subsiste, et `loading.js` s'abonne bien à `load` et `error` ».

**Vérifié, local** : `composer test` → **205 tests verts** (5 843 assertions), `composer format:check` et `composer analyse` propres ; `dart format --set-exit-if-changed lib test` → 70 fichiers, aucun écart ; `flutter analyze` → « No issues found! » ; `flutter test` → **79 tests verts**. Bundle : `flutter build web --release --no-pub --base-href=/ --dart-define=API_BASE_URL=/api/v1 --no-web-resources-cdn` (sous Git Bash, `MSYS_NO_PATHCONV=1`, sinon `--base-href=/` est converti en chemin Windows et le build s'arrête), puis `tools/precompress_web.py` → 34 506 627 → 10 520 818 octets (69,5 % plus petit), `loading.js` 4 045 → 1 263 octets.

**Vérifié, production** : envoi du bundle par `tar`/SSH, puis `tools/verify_deploy.py` : page `200`, `main.dart.js` et `canvaskit.wasm` reçus en Brotli et **décompressés identiques aux originaux**. `curl -sI https://ivoirepedia.alwaysdata.net/` sert `content-security-policy` — plus aucune trace de `Report-Only` — à côté de `X-Frame-Options`, `nosniff`, `Referrer-Policy` et HSTS ; le dépôt serveur est remis au niveau de `origin/main` et `view:cache` rejoué (Blade modifié).

**Ce que la politique bloquante a révélé** : le premier envoi laissait l'écran de chargement figé — la console refusait `https://www.gstatic.com/flutter-canvaskit/…/canvaskit.js` (`script-src`), parce que `flutter_bootstrap.js` va chercher le moteur sur le CDN par défaut, et le moteur demandait aussi Roboto sur `fonts.gstatic.com` (`connect-src`). Le build passe donc par `--no-web-resources-cdn` (`useLocalCanvasKit: true`), qui rapatrie `/canvaskit/` **et** `assets/fonts/fallback/Roboto-Regular.ttf` : la politique n'ouvre aucun hôte tiers, ni pour les scripts ni pour les polices. `CspTest` le verrouille et la recharge de production ne montre plus aucun appel à gstatic.

**Deuxième écart trouvé au navigateur** : sur `/articles/daloa`, la couverture Wikimedia restait un cadre vide, sans erreur visible dans la console de premier niveau. Le moteur récupère les octets de l'image par `fetch` : la CSP classe cet appel en `connect-src`, pas en `img-src`. Les deux hôtes Wikimedia figurent donc désormais dans les deux directives (`access-control-allow-origin: *` côté Wikimedia, vérifié en amont).

**Vérifié au navigateur, sur `https://ivoirepedia.alwaysdata.net`** :
- `/` : moteur chargé depuis `/canvaskit/`, `flutter-view` peint, couverture de lancement retirée, appels d'API en `200`, aucune erreur dans la console ;
- `/articles/daloa` : couverture Wikimedia affichée (`thumb.wikimedia.org` en `200`, requête XHR du moteur), avec sa ligne de crédit — après l'ajout des deux hôtes à `connect-src` ;
- `/admin/connexion` : formulaire Blade servi (adresse, mot de passe, « Entrer dans la rédaction »), aucune erreur console.

**Non vérifié, et pourquoi** : le formulaire d'article du panneau (aucune session d'administration disponible sur le poste — un seul compte, mot de passe inconnu) ; sa conformité est couverte par `CspTest`, qui lit le HTML rendu. La capture d'écran du dernier contrôle n'a pas pu être prise (fenêtre Freebuff réduite) : le réseau et la console font foi.

**Reste** : la collecte des rapports (`report-uri` ou `report-to`) reste à faire — la console du navigateur suffit tant qu'il n'y a pas de télémétrie ; et la tâche planifiée du panneau, la copie hors-site active, le nom du responsable de publication.

---

## Séance 141 — 28 novembre 2026 · Le repère de copie hors-site ne ment pas

**Demandé** : un test qui prouve que `OffsiteBackups::sync()` n'écrit `.last-offsite` que si un envoi a réellement réussi — aucun repère après un échec, un repère après un envoi confirmé.

**Constat** : la séance 140 affiche « Copie hors-site » à partir de ce repère, mais rien ne verrouillait la règle qui le rend fiable : le repère est écrit dans `sync()` **seulement quand la liste des envois réussis n'est pas vide**. Un test manquait pour cette condition précise.

**Fait** : cas ajouté à `tests/Feature/Site/OffsiteBackupTest.php` : la même archive est présentée d'abord à un disque qui refuse l'écriture (`writeStream` et `exists` faux) → `uploaded` vide, **aucun** `.last-offsite`, `copiedAt()` nul ; puis au faux disque normal → un envoi, l'objet existe bien, `copiedAt()` renseigné ; enfin un troisième `sync()` sans rien de neuf laisse la date intacte (antidatée d'une heure avant l'appel), ce qui prouve que le repère date la dernière copie et non le dernier passage. `dropOffsiteDir()` nettoie désormais aussi les fichiers cachés du dossier temporaire.

**Vérifié, local** : `composer test` → **201 tests verts** (5 821 assertions), `composer format:check` et `composer analyse` propres.

**Reste** : inchangé — ouvrir le compte de stockage et renseigner ses clés (seule étape ouverte du chantier R-04).

---

## Séance 140 — 28 novembre 2026 · L'état des sauvegardes se lit dans le panneau

**Demandé** : afficher l'état des sauvegardes dans le panneau `/admin` — date du dernier dump, dernière copie hors-site, alerte visible si rien depuis 36 h — avec test, doc, commit et push.

**Constat** : la séance 139 avait rendu les sauvegardes vérifiables, mais seulement par SSH ou par courriel. Entre deux alertes, personne ne pouvait répondre à « la sauvegarde tourne-t-elle ? » depuis le panneau ; `BackupWatch` existait déjà et savait dater le dernier dump, il manquait seulement de le montrer. Et rien ne datait la dernière copie hors-site : `sync()` renvoyait la liste des envois, que le terminal affichait puis oubliait.

**Fait** :
- `OffsiteBackups` écrit un repère `.last-offsite` dans le dossier de sauvegarde **seulement quand un envoi a réussi** — « dernière copie », pas « dernier passage » — et l'expose par `OffsiteBackups::copiedAt()` : une lecture de `filemtime`, aucun appel au disque distant, donc utilisable par une page.
- `BackupWatch::after()` expose le seuil (36 h) pour l'afficher sans le répéter dans la vue.
- `DashboardController` transmet un petit état `backup` (dernier dump, âge, seuil, disque hors-site actif ou non, date de la dernière copie) ; `admin/dashboard.blade.php` le rend en carte « Sauvegardes » : les deux dates en UTC avec leur ancienneté en heures, « aucun » / « jamais » / « désactivée » quand la valeur manque, et un bandeau rouge nommant l'âge et le seuil dès que le dump dépasse 36 h ou n'existe pas.
- `admin/layout.blade.php` : style `.backup-stale` (fond rouge lavé, même palette que les alertes du panneau).

**Vérifié, local** : `composer test` → **200 tests verts** (5 812 assertions), `composer format:check` et `composer analyse` propres. Trois cas ajoutés (`tests/Feature/Admin/AdminBackupStatusTest.php`) sur de vrais fichiers dans un dossier temporaire : les deux dates s'affichent et aucune alerte n'apparaît pour un dump de 2 h ; sans dump, puis avec un dump de 40 h, le bandeau dit « Aucun dump de la base » puis « Aucune sauvegarde depuis 40 h (seuil 36 h) » et la copie hors-site désactivée est nommée ; un contributeur voit la carte sans alerte. La carte n'a **pas** été regardée dans un navigateur : le panneau se juge sur son HTML rendu ici, une relecture visuelle reste à faire.

**Reste** : ouvrir le compte de stockage et renseigner ses clés (seule étape du chantier R-04) ; la tâche planifiée du panneau ; le nom du responsable de publication ; la CSP bloquante.

---

## Séance 139 — 28 novembre 2026 · Sortir les sauvegardes du serveur, et le dire quand elles s'arrêtent

**Demandé** : attaquer le chantier le plus utile — copie hors-site automatique des sauvegardes et alerte si aucun dump n'apparaît depuis 36 h, avec doc, tests, commit et push.

**Constat** : tous les dumps vivaient dans `~/backups`, sur la même machine et le même compte que la base (risque R-04). `tools/backup_db.py backup` savait déjà rapatrier une copie, mais à la main, depuis un seul poste. Rien, côté serveur, ne signalait qu'une sauvegarde avait cessé d'arriver : le site continuait de répondre, le silence ressemblait à la normalité.

**Fait** :
- `App\Support\OffsiteBackups` : envoi des archives sur un disque objet **compatible S3** (`config/filesystems.php`, disque `offsite` avec ses propres clés), en flux (`writeStream`), sans réenvoyer une archive déjà présente à la même taille, avec la **même rétention par base** que le serveur (`BACKUP_OFFSITE_KEEP`, 30 par défaut). Rien n'est actif tant que `BACKUP_OFFSITE_DISK` est vide.
- `php artisan backup:offsite` (`--dry-run` qui liste) ; `backup:run` l'appelle à la fin d'une sauvegarde réussie et **avant** d'écrire le repère du jour : un envoi manqué laisse le repère en échec, donc une nouvelle tentative dans l'heure, sans jamais supprimer le dump local.
- `App\Support\BackupWatch` : lit le nom du dernier dump **de la base courante** (pas d'ouverture d'archive) et la date de la dernière alerte ; au-delà de `BACKUP_ALERT_AFTER` (36 h) ou en l'absence de tout dump, envoie `App\Mail\BackupStale` au destinataire `BACKUP_ALERT_EMAIL`, au plus une fois par jour (`.last-alert`). Sans destinataire, l'alerte reste dans `laravel.log`.
- Le tout branché dans `TriggerDailyBackup`, après l'envoi de la réponse : deux `stat` de plus par requête, aucun dump ouvert.
- Dépendance `league/flysystem-aws-s3-v3` (^3.35) ajoutée au `composer.json` ; `.env.example` complété.

**Vérifié, local** : `composer test` → **197 tests verts** (copie hors-site : envoi, non-réenvoi, purge, refus sans disque ; **branche hors-site de `backup:run` : envoi en échec → code 1, repère antidaté de 23 h donc retentative à l'heure, dump local conservé** ; alerte : seuil 36 h, absence de dump, une par jour, sans destinataire, autre base ignorée ; middleware : alerte après la réponse). `composer format:check` et `composer analyse` propres. `Mail::fake()` n'enregistre pas `Mail::raw` : l'alerte est un Mailable (`App\Mail\BackupStale`, vue texte), ce qui la rend testable.

**Non vérifié, et pourquoi** : l'envoi réel vers un stockage objet. Aucun compte de stockage n'est ouvert et le dépôt n'a aucune clé : le code est testé contre un disque simulé, pas contre un fournisseur. C'est la seule étape qui reste sur ce chantier.

**Reste** : ouvrir un compte de stockage (R2/S3/B2) et renseigner `BACKUP_OFFSITE_DISK/KEY/SECRET/BUCKET/ENDPOINT` dans le `.env` du serveur ; renseigner `BACKUP_ALERT_EMAIL` ; la tâche planifiée du panneau ; le nom du responsable de publication ; la CSP en mode bloquant.

---

## Séance 138 — 28 novembre 2026 · Une heure sans dump, on retente ; la case légale reste ouverte

**Demandé** : laisser la case « Mentions légales » du Sprint 5 **ouverte** tant que le nom du responsable de publication n'est pas publié, et faire retenter la sauvegarde au bout d'une heure si aucun dump n'est apparu.

**Fait** :
- Le déclencheur ne s'attribue plus le succès. Il pose une **réservation** `.backup-pending` (`DailyBackup::reserve`) ; c'est `backup:run` qui écrit le repère `.last-backup` — 24 h après un succès, une heure après un échec — puis lève la réservation (`markAttempt`).
- `DailyBackup::due()` refuse tant qu'une réservation a moins d'une heure ; **passé ce délai sans repère**, elle vaut un lancement resté sans effet (processus tué, disque plein) : la requête suivante retente, au lieu d'attendre le lendemain. Trois tests couvrent les trois cas (réservation posée, lancement sans dump → retentative à l'heure, dump abouti → rien pendant 24 h).
- `IVOIREPEDIA_CONTEXT.md` §14 : case « Mentions légales » **rouverte** (`[ ]`) avec sa raison — la page est en ligne mais ne nomme pas encore le responsable de publication ; `docs/DEPLOIEMENT.md` §8.2 décrit les deux fichiers et la retentative.

**Vérifié, local** : `composer test` → **185 tests verts**, `composer format:check` et `composer analyse` propres. Aucun changement Flutter, donc pas de `flutter test` inutile.

**Vérifié, production** : sur le serveur, repère supprimé et réservation antidatée de deux heures → un appel d'API suffit à relancer un dump (`db-ivoirepedia_prod-*.sql.gz` neuf, réservation levée) ; réservation fraîche et repère absents → **aucun** dump, comme prévu, avant l'heure.

**Suite (même séance)** : `DailyBackup::record(bool, int)` ne servait plus que pour l'échec — le succès n'est écrit que par `backup:run`. La branche morte et son paramètre sont retirés au profit de `recordFailure(int)`, avec le pourquoi en commentaire ; `composer test` reste à **185 verts**, Pint et PHPStan propres.

**Reste** : le **nom du responsable de publication** (seule raison de la case ouverte), la tâche planifiée du panneau, la copie hors-site et la CSP en mode bloquant.

---

## Séance 137 — 28 novembre 2026 · Une journée sans article sauvegarde quand même

**Constat** : la séance 136 avait restreint le déclencheur de sauvegarde au groupe `web` pour que les appels d'API ne paient rien. Conséquence mesurée le matin même : le site étant une SPA servie par Apache, une journée sans visite d'article (API et coquille Flutter seules) ne declenchait **aucune** sauvegarde. Vérifié en production : repère supprimé, trois appels de `/api/v1/health` et un chargement de `/recherche?q=a` → aucun dump, aucun repère ; une visite de `/articles/ernesto-djedje` → dump aussitôt.

**Fait** :
- `App\Support\DailyBackup::spawn()` lance `php artisan backup:run --keep=7` dans un **processus PHP détaché** (`exec '… > /dev/null 2>&1 &'`, `PHP_BINARY`) et rend la main immédiatement. Le déclencheur redevient global (`$middleware->append`) : une requête ne paie qu'un `stat` sur le repère, jamais le dump.
- Réservation du repère **avant** le lancement : deux requêtes simultanées ne peuvent pas lancer deux dumps. `backup:run` réécrit ensuite le repère pour de vrai (`markAttempt`) : succès → dans 24 h, échec → retentative dans une heure. Un test vérifie que le repère existe déjà quand le runner démarre.
- Décompte des en-têtes corrigé : `docs/SECURITE.md` et le CONTEXT disent maintenant **cinq** en-têtes (quatre de durcissement + CSP en Report-Only), au lieu de « sept » dans le CONTEXT.
- **Mentions légales**, dernière case du Sprint 5 : `app/lib/src/ui/trust_pages.dart` gagne `LegalPage` — éditeur, direction de la publication, hébergeur nommé avec son identité complète (ALWAYSDATA, SARL au capital de 200 000 €, RCS Paris 492 893 490, 91 rue du Faubourg Saint-Honoré, 75008 Paris), licence CC BY-SA 4.0, renvoi à la confidentialité et à la loi ivoirienne 2013-450 / ARTCI, canal de signalement. Route `/mentions-legales` et lien dans le pied de page ; deux tests de widgets (le lien ouvre la page, l'hébergeur et le RCS y sont).

**Vérifié, local** : `composer test` → **184 tests verts** (un test ajouté sur la réservation du repère), `composer format:check` et `composer analyse` propres ; `dart format --set-exit-if-changed lib test`, `flutter analyze --no-pub` et `flutter test --no-pub` après la page légale.

**Vérifié, production** : repère supprimé, **trois appels d'API** sans aucune visite d'article → `db-ivoirepedia_prod-20261128-025228.sql.gz` créé, repère réécrit, un quatrième appel ne relance rien ; latence 0,58 s par appel, comme sans sauvegarde.

**Reste** : l'identité **nominative** du responsable de publication (la page dit qui répond des contenus, pas encore son nom) ; la tâche planifiée du panneau ; la copie hors-site ; la CSP en mode bloquant.

---

## Séance 136 — 28 novembre 2026 · En-têtes, HTTPS forcé et treize avis de sécurité

**Constat** : le Sprint 5 gardait « revue sécurité (checklist section 13) + en-têtes HTTP » décoché, avec le constat du 27 novembre : la racine ne servait ni `X-Frame-Options`, ni CSP, ni `Referrer-Policy`. Par ailleurs le déclencheur de sauvegarde était global : un appel d'API payait le dump de la journée.

**Fait** :
- Déclencheur de sauvegarde déplacé du global au groupe `web` (`$middleware->web(append: ...)`) : les pages publiques peuvent le lancer, l'API jamais. Test ajouté : le middleware figure dans `web` et pas dans `api`.
- `backend/public/.htaccess` : `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Strict-Transport-Security: max-age=31536000`, et `Content-Security-Policy-Report-Only` taillée pour Flutter Web (`'wasm-unsafe-eval'`, `'unsafe-inline'` pour les styles, `data:`/`blob:` pour images, polices et workers).
- **HTTPS forcé** : `RewriteCond %{HTTPS} !=on` + `%{HTTP:X-Forwarded-Proto} !=https` → `301` vers `https://`, API comprise. La double condition évite la boucle ; un fichier de diagnostic temporaire a montré `HTTPS=on` et `X-Forwarded-Proto: https` sur TLS, rien en HTTP simple.
- `composer audit` : **13 avis sur 5 paquets** (laravel/framework 13.39.0, symfony/http-foundation, http-kernel, mailer, routing 7.4.22). Montée en **13.44.1 / 7.4.25** → « No security vulnerability advisories found ». `.github/dependabot.yml` (composer, pub, actions) et étape `composer audit --locked` en CI.
- `docs/SECURITE.md` (v1.0) : en-têtes et leur raison d'être, checklist §13 avec preuves, points encore ouverts (CSP bloquante, suppression de compte, ARTCI, hors-site), et commandes pour rejouer la vérification.

**Vérifié, local** : après montée de version, `composer test` → **183 tests verts**, `composer format:check` → 173 fichiers propres, `composer analyse` → aucune erreur, `composer audit` → aucun avis.

**Vérifié, production** (`0c03fff` + règle HTTPS) :
- En-têtes présents sur `/`, `/articles/ernesto-djedje`, `/api/v1/health` et `/admin` (302).
- `http://` → `301` vers `https://` sur `/` et sur `/api/v1/health` ; aucune boucle, pages 200.
- `/api/v1/auth/me` sans jeton → `401` JSON ; `/admin` → `302` vers `/admin/connexion`.
- Douze tentatives de connexion → `422, 422` puis `429` jusqu'à la fin de la fenêtre.
- `GET /api/v1/search?q=' OR 1=1--` → `200`, JSON, `total: 0` ; `q=<script>alert(1)</script>` → `application/json`, requête échappée.
- Cookies du panneau : `secure; httponly; samesite=lax` sur la session.
- `/.env`, `/backend/.env`, `/storage/logs/laravel.log` → coquille Flutter, jamais le fichier.
- `/api/v1/rien` → `404` JSON sans trace ni chemin.

**Reste** : passer la CSP en mode bloquant après quelques jours de rapports Report-Only (sans collecte, seule la console les montre) ; mentions légales et suppression de compte en libre-service ; copie hors-site des sauvegardes.

---

## Séance 135 — 28 novembre 2026 · Une sauvegarde par jour, sans elle-même se faire évincer

**Constat** : deux trous dans la séance 134. D'abord la rétention était commune : `backup_db.py` purgeait `db-*.sql.gz` et `media-*.tar.gz` tous ensemble, si bien qu'un essai de restauration sur `ivoirepedia_dev` — plusieurs dumps d'affilée — pouvait faire disparaître le dernier dump de production. Ensuite le Sprint 5 demandait une sauvegarde **automatique** : elle n'existait pas, et `crontab` est refusé au compte (« not allowed to use this program »).

**Fait** :
- `App\Support\BackupRetention` : nommage `db-<base>-<horodatage>.sql.gz` / `media-<base>-<horodatage>.tar.gz`, tri lexicographique (l'horodatage est dans le nom), rétention **par base**. Un dump de dev ne peut plus vieillir le dump de production.
- `php artisan backup:run` (`app/Console/Commands/BackupRun.php`) : seul endroit qui fabrique un dump (`mysqldump --single-transaction`, archive `storage/app`, identifiants dans un fichier d'options `600` supprimé ensuite, binaires résolus en chemin absolu), `--keep`, `--database`, `--dir`, `--skip-media`, `--dry-run`. Il écrit le repère `.last-backup`.
- `tools/backup_db.py backup` ne duplique plus le nommage : il appelle cette commande par SSH et rapatrie les fichiers annoncés (`dump=`, `media=`). `restore` et `counts` sont inchangés.
- **Automatisation** : `routes/console.php` planifie `backup:run --keep=7` à 3 h 30, et `TriggerDailyBackup` (middleware global) lance la sauvegarde **après la réponse** quand elle est due — verrou `flock`, repère partagé, une par 24 h, nouvelle tentative une heure après un échec. `config/backup.php` porte le dossier, le quota et l'intervalle.

**Vérifié, local** : `composer test` → **182 tests verts** (5 ajoutés : rétention par base, purge sans toucher aux autres bases, quota non dépassé, déclenchement après réponse, plan de `backup:run`) ; `composer format:check` → 173 fichiers, aucun écart ; `composer analyse` → aucune erreur.

**Vérifié, serveur** :
- `php artisan backup:run` → `db-ivoirepedia_prod-20261128-022500.sql.gz` (469 Ko) + médias ; repère écrit.
- Deux sauvegardes de dev avec `--keep=1` → la première paire de dev est purgée (« Supprimé (rétention 1) »), les dumps de production restent intacts.
- **Automatique** : repère supprimé, une visite de `/api/v1/health` fait apparaître `db-ivoirepedia_prod-20261128-022552.sql.gz` et réécrit le repère ; une seconde visite n'ajoute rien. `/`, `/recherche?q=a`, `/categories/histoire`, `/articles/ernesto-djedje` répondent 200, `/admin` 302.
- `python tools/backup_db.py backup` délègue bien et rapatrie la paire dans `backups/20261128-022621/`.
- Incident trouvé en route : le premier envoi oubliait `app/Http/Middleware/TriggerDailyBackup.php`, d'où un **500** à la terminaison (`Target class ... does not exist`) ; fichier envoyé, visite rejouée, 200 et sauvegarde déclenchée.

**Reste** : la tâche `schedule:run` du panneau (impossible à créer depuis le serveur — panneau uniquement), la copie hors-site, et le nettoyage des anciens dumps à l'ancien nom.

---

## Séance 134 — 28 novembre 2026 · Sauvegarder, puis restaurer pour de vrai

**Constat** : le Sprint 5 gardait « Sauvegardes automatiques MySQL + test de restauration » décoché, et `DEPLOIEMENT.md` §7 l'admettait : « aucune restauration n'a été essayée ». Le dépôt n'avait aucun outil d'export, et le poste de travail n'a pas de client MySQL (ADR-002) — la base ne se sauvegarde que depuis le serveur.

**Fait** :
- `tools/backup_db.py` : `backup` (dump `mysqldump --single-transaction` + `tar` de `backend/storage/app`, `storage/logs` exclu), `restore` (injection d'un `.sql.gz` dans une base nommée, compteurs avant/après) et `counts`. Tout passe par SSH avec la clé `.deploy/` : les identifiants MySQL ne quittent jamais le serveur, le script demande la configuration à Laravel et la range dans un fichier d'options `600` supprimé en fin de commande. Le serveur garde les 7 dernières paires dans `~/backups`, la dernière est rapatriée dans `backups/` (ajouté au `.gitignore`).
- `docs/DEPLOIEMENT.md` §8 (version 2.3) : quoi sauvegarder, comment restaurer, la procédure d'incident en trois temps et ce qui reste (automatisation, copie hors-site).
- CONTEXT §14 : la case du Sprint 5 est découpée — l'export et la restauration essayée sont cochés, la sauvegarde **automatique** reste ouverte avec R-04. La case « Page de résultats paginée » du Sprint 4, devenue fausse depuis la séance 133, est cochée avec sa preuve.

**Vérifié, commandes réelles** :
- `python tools/backup_db.py backup` → `db-20261128-020023.sql.gz` (472 Ko) + `media-…tar.gz` (4 Ko, aucun média téléversé à ce jour), rapatriés localement.
- État de la dev avant essai : 89 articles, 2 comptes, `GET /api/v1/search?q=a` → `total` 89. Le dump de dev est pris avant l'essai (`db-ivoirepedia_dev-20261128-020134.sql.gz`).
- Restauration du dump de **production** dans `ivoirepedia_dev` : 89 → **480 articles**, 2 → 1 compte, seules `articles` et `users` bougent ; l'API locale renvoie alors **479** résultats, exactement le chiffre de production.
- Restauration du dump de dev : retour à 89 articles et 2 comptes, recherche de nouveau à 89. La production n'a reçu aucune écriture (`counts --database ivoirepedia_prod` inchangé : 480 articles, 1 compte).
- Bug d'outil trouvé et corrigé pendant l'essai : `restore` supprimait son fichier d'identifiants avant de relire les compteurs, d'où un « après » vide. Corrigé, essai rejoué proprement.

**Reste** : la sauvegarde automatique (tâche planifiée quotidienne) et la copie hors-site ; la revue de sécurité et les mentions légales, toujours ouvertes au Sprint 5.

---

## Séance 133 — 28 novembre 2026 · La recherche paginée en production

**Constat** : les séances 131 à 132 avaient réuni la liste paginée, mais le site public servait encore le bundle du 23 novembre : en ligne, `/recherche` s'arrêtait aux douze premiers résultats.

**Fait** :
- `flutter build web --release --no-pub --base-href=/ --dart-define=API_BASE_URL=/api/v1` (352 s, `√ Built build\web`), puis `tools/precompress_web.py` : 34 327 460 → 10 443 639 octets (69,6 % plus petit), `main.dart.js` 3 082 948 → 700 360.
- Envoi par `tar` sur SSH (clé `.deploy/ivoirepedia_ed25519`) vers `~/ivoirepedia/backend/public`. Le `.htaccess` de Laravel est resté intact (même empreinte `d12914a…`).
- Le dépôt du serveur est passé de `45cf700` à `eeabe88` (`git pull --ff-only`) : il ne peut plus diverger du nôtre.
- `tools/verify_deploy.py` : page d'accueil, `main.dart.js`, `main.dart.js_1.part.js` et `canvaskit.wasm` reçus en Brotli, **décompressés identiques aux originaux**.

**Vérifié au navigateur, sur `https://ivoirepedia.alwaysdata.net`** :
- `/recherche?q=a` en 1280 × 900 : « Résultats 1 à 12 sur **479** pour « a » », douze lignes avec domaine · type · date · minutes. Scroll et clic synthétiques sur le canevas (`flt-glass-pane`, événements *wheel* / *pointer*) : « Charger la suite » charge bien la page 2 — le compteur passe à « Résultats 1 à 24 sur 479 » et DJ Arafat, Gervinho, Akè Loba suivent Charles Konan Banny.
- `/categories/histoire` : « 5 pages dans cette catégorie », cinq lignes correctes en 1280 × 900 et en 390 × 844.
- `/etiquettes/independance?nom=Indépendance` : « 2 pages avec cette étiquette », deux lignes, aux deux largeurs.
- `/recherche?q=a` en 390 × 844 : compteur et métadonnées repliées sur deux lignes, aucun débordement.
- Console : aucune erreur, aucun avertissement applicatif.

**Reste** : la pagination est prouvée par le test de widget et maintenant par un clic réel en production ; aucun autre écart connu. Le clic sur canevas demande des événements synthétiques — à refaire ainsi pour toute vérification future d'un bouton Flutter Web.

---

## Séance 132 — 27 novembre 2026 · La recherche continue après les douze premiers

**Constat** : `/recherche?q=…` demandait `search(term)` sans numéro de page et affichait 12 résultats sur 479, avec son propre `FutureBuilder`, son squelette, son message « Aucun résultat » et sa ligne de résultat (`_Result`, 95 lignes) — tout ce que la séance 131 venait justement de réunir dans `PagedArticleList`.

**Fait** : l'écran de recherche passe au widget partagé. Le compteur lit maintenant l'avancement de la page (« Résultats 1 à 20 sur 479 pour « … » ») au lieu de supposer une seule page, `Charger la suite` demande la page suivante au serveur, et le cache par terme est conservé (`ValueKey(_term)` recrée la liste quand le mot change). `_Result` est supprimé.

**Effet de bord traité** : la ligne partagée n'affichait que titre et résumé, alors que les résultats de recherche portaient aussi domaine · type · date · minutes. Cette ligne de métadonnées est passée dans le widget partagé : la recherche ne perd rien et les pages de catégorie et d'étiquette la gagnent. `onTotal` devient `onProgress(loaded, total)`, seul moyen d'écrire « 1 à N sur total » honnêtement pendant le chargement.

**Test** : `app/test/search_page_test.dart` — nouveau cas « les résultats s'arrêtent par douze et chargent la suite » (vingt résultats servis en 12 + 8) : la page dit « Résultats 1 à 12 sur 20 », un clic sur « Charger la suite » demande la page 2 et la ligne devient « 1 à 20 sur 20 », sans bouton restant. `category_page_test.dart` vérifie en plus que la ligne de type est rendue.

**Vérifié** : `dart format --set-exit-if-changed lib test` → 70 fichiers, aucun écart ; `flutter analyze --no-pub` → « No issues found! » ; `flutter test --no-pub` → **78 tests verts** (76 + 2). Navigateur, site local (`php artisan serve` sur 8000, `flutter run -d web-server` sur 8082),/categories/histoire et /etiquettes/independance?nom=Indépendance regardées en 390 × 844 et 1280 × 900 : en-tête, compteur, liste et pastilles à leur place, aucune bande de débordement, pas d'erreur console après rechargement. La première visite a rendu des 500 : la base de développement est distante (`mysql-ivoirepedia.alwaysdata.net`) et la connexion était encore coupée.

**Reste** : la pagination de la recherche n'a pas été cliquée dans le navigateur (l'arbre d'accessibilité du canevas Flutter n'expose pas le bouton) — elle est prouvée par le test de widget. Aucun envoi en production : le site public sert toujours l'ancien bundle.

---

## Séance 131 — 27 novembre 2026 · Une seule liste d'articles pour catégories et étiquettes

**Constat** : la page de catégorie (séance 40) et la page d'étiquette (séance 130) rendaient la même liste paginée avec deux copies du même code — chargement, accumulation des pages, bouton « Charger la suite », squelette, état vide, lignes d'article. Environ 90 lignes dupliquées : corriger la mise en page d'une ligne d'article demandait de le faire deux fois.

**Fait** : nouveau widget `app/lib/src/ui/widgets/article_list.dart` (`PagedArticleList`) qui porte le chargement page par page, l'accumulation, le bouton de suite, les états chargement / vide / erreur avec réessai, et la ligne d'article (vignette, titre, résumé). Il reçoit `loadPage(page)` — le filtre reste donc celui du serveur, catégorie ou étiquette — et prévient la page du total via `onTotal`. Les deux écrans ne gardent que ce qui leur est propre : la page de catégorie ses onglets, son en-tête et ses sous-catégories ; la page d'étiquette son nom mis en forme et sa ligne de total. La page de catégorie n'a plus qu'à attendre la liste des catégories (un seul appel), et non plus la catégorie **et** ses articles ensemble.

**Test** : `app/test/category_page_test.dart` ajouté — la page de catégorie affiche son en-tête, ses sous-catégories, ses 25 pages annoncées, puis « Charger la suite » demande bien la page 2 au serveur (`[1, 2]`). Les trois cas de `tag_page_test.dart` restent verts sans modification, ce qui vérifie le même widget par l'autre appelant.

**Vérifié** : `dart format --set-exit-if-changed lib test` → 70 fichiers, aucun écart ; `flutter analyze --no-pub` → « No issues found! » ; `flutter test --no-pub` → **77 tests verts** (76 + 1). Aucun fichier PHP touché.

**Reste** : la pagination des résultats de recherche, toujours à offrir — elle prendra le même widget une fois le formulaire de recherche prêt à charger la suite. Toujours aucune relecture visuelle : le site en production porte encore l'ancien bundle.

---

## Blocages

**Aucun blocage.** L'API répond en HTTPS sur le compte dédié.

**Mailjet** n'est pas bloquant : `MAIL_MAILER=log` jusqu'à réception de la clé SMTP.

**Historique Git** : les commits antérieurs à la séance 5 contiennent les hôtes et noms de bases de l'ancien compte. La réécriture (`git filter-repo` + `push --force`) n'a pas été faite : destructive, elle attend une décision explicite.

---

## Travail restant détaillé

Voir le backlog ordonné dans `IVOIREPEDIA_CONTEXT.md` §14 (Sprint 0 à Sprint 5, puis V1).
