# IVOIREPEDIA — Protocole de réponse en cas de cyberattaque

> **Objet :** expliquer quoi faire, dans quel ordre, selon la nature de
> l'attaque. Ce document s'adresse au responsable du projet, qui exploite seul
> le compte alwaysdata, le panneau `/admin` et le dépôt GitHub.
>
> **Version :** 2.0 · **Dernière mise à jour :** 18 décembre 2026
>
> **Liens :** [`SECURITE.md`](SECURITE.md), [`DEPLOIEMENT.md`](DEPLOIEMENT.md),
> [`SUIVI_DEVELOPPEMENT.md`](SUIVI_DEVELOPPEMENT.md).

---

## Sommaire

1. [Comprendre le terrain](#1-comprendre-le-terrain)
2. [Les 60 premières minutes](#2-les-60-premieres-minutes)
3. [Diagnostic rapide : quelle fiche ?](#3-diagnostic-rapide--quelle-fiche-)
4. [Les fiches par nature d'attaque](#4-les-fiches-par-nature-dattaque)
5. [Rotation des secrets, pas à pas](#5-rotation-des-secrets-pas-a-pas)
6. [Enquêter : où sont les traces](#6-enqueter--ou-sont-les-traces)
7. [Restaurer et remettre en ligne](#7-restaurer-et-remettre-en-ligne)
8. [Communication et obligations légales](#8-communication-et-obligations-legales)
9. [Contacts et kit hors ligne](#9-contacts-et-kit-hors-ligne)
10. [Après l'incident](#10-apres-lincident)
11. [Prévention : les douze gestes](#11-prevention--les-douze-gestes)
- [Annexe A — Fiche de suivi d'incident](#annexe-a--fiche-de-suivi-dincident)
- [Annexe B — Mémo de commandes](#annexe-b--memo-de-commandes)
- [Annexe C — Glossaire](#annexe-c--glossaire)

---

## 1. Comprendre le terrain

### 1.1 Ce qu'il faut protéger

| Élément | Où il vit | Conséquence s'il est touché |
|---|---|---|
| Site public | `https://ivoirepedia.alwaysdata.net` (build Flutter dans `~/ivoirepedia/backend/public`) | Lecteurs trompés, contenu altéré |
| API | `https://ivoirepedia.alwaysdata.net/api/v1` | Données servies à tort, écritures non autorisées |
| Base de production | MySQL `ivoirepedia_prod` (utilisateur `ivoirepedia_app`) | Articles, comptes, messages perdus ou divulgués |
| Panneau éditorial | `/admin` (session par cookie) | Articles publiés, comptes suspendus ou promus |
| Comptes | Table `users` ; production : un seul `ADMIN` au 18 décembre 2026 | Prise de contrôle du site |
| Jetons API | Table `api_tokens` (hachés en SHA-256) | Accès aux routes connectées |
| Boîte courriel | `ivoirepedia@alwaysdata.net` | Courriels lus ou envoyés sous le nom du projet |
| Compte d'hébergement | Panneau `https://admin.alwaysdata.com` | Accès total : fichiers, bases, sauvegardes, courriels |
| Clé SSH de déploiement | `.deploy/ivoirepedia_ed25519` sur le poste (ignorée par Git) | Accès au serveur et aux sauvegardes |
| Dépôt | `https://github.com/0Defiance/IVOIREPEDIA.git` (public) | Code altéré, secret publié |
| Poste de travail | `.env`, `.deploy/env.production`, navigateur, trousseau | Vol de plusieurs secrets à la fois |

### 1.2 Les accès, et où les gérer

| Accès | Identifiant | Où le gérer | Effet d'une rotation |
|---|---|---|---|
| Panneau alwaysdata | compte `ivoirepedia` | `https://admin.alwaysdata.com` | Ferme les sessions du panneau |
| MySQL | `ivoirepedia_app` | Panneau > Bases de données > MySQL | Casse la connexion du site jusqu'à la mise à jour des deux `.env` |
| Boîte courriel | `ivoirepedia@alwaysdata.net` | Panneau > Courriels | Change l'accès webmail/IMAP |
| SSH | clé publique dans le panneau | Panneau > Accès distant > SSH | Retire l'accès SSH à la clé concernée |
| Clé Laravel | `APP_KEY` dans `~/ivoirepedia/backend/.env` | Serveur, `php artisan key:generate --force` | Déconnecte toutes les sessions `/admin` |
| Compte `/admin` | adresse et mot de passe | `/admin` et courriel de réinitialisation | Accès au contenu et aux comptes |
| GitHub | compte `0Defiance` | `https://github.com` | Code, workflows, clés de déploiement |
| Sauvegardes | `~/backups/` et `~/admin/backup/` | Serveur et panneau | - |

### 1.3 Niveaux de gravité et délais

| Niveau | Exemple | Première action | Délai cible |
|---|---|---|---|
| **P1 — Critique** | Intrusion serveur, base exfiltrée, rançongiciel, accès `ADMIN` volé | Couper l'accès (rotation), préserver les preuves, appeler l'hébergeur | Immédiat |
| **P2 — Élevée** | Secret exposé, site défiguré, courriel frauduleux envoyé depuis la boîte, fichier suspect | Rotation du secret concerné, retrait du contenu | Moins d'une heure |
| **P3 — Moyenne** | Compte lecteur piraté, spam, déni de service, dépôt GitHub modifié | Suspendre ou limiter, corriger, vérifier | Dans la journée |
| **P4 — Faible** | Tentative de connexion ratée, message suspect sans suite, alerte de sauvegarde | Vérifier, surveiller, noter | Dans les 48 heures |

**Le doute profite à la gravité.** Si deux fiches s'appliquent, suivre la plus
grave. Si la cause est inconnue, appliquer la fiche §4.1 (compte d'hébergement
compromis).

### 1.4 Les quatre règles d'or

1. **Ne rien supprimer.** Journaux, fichiers, courriels, captures d'écran sont
   des preuves. Copier avant de toucher.
2. **Couper l'accès de l'attaquant d'abord.** Changer le mot de passe ou la
   clé avant de nettoyer le contenu.
3. **Un secret exposé est un secret perdu.** Le remplacer, même sans preuve
   d'utilisation.
4. **Aucun secret dans un chat, un ticket ou un courriel.** Le saisir
   directement dans le panneau ou le `.env`.

**Tenir un carnet d'incident** : une ligne par action, avec la date, l'heure et
le résultat (modèle en annexe A). Ce carnet alimente le journal
`docs/SUIVI_DEVELOPPEMENT.md`, la déclaration éventuelle et la plainte.

---

## 2. Les 60 premières minutes

### 0–10 minutes — Constater et garder les preuves

Ne rien supprimer, ne rien réinitialiser. Créer un dossier **hors du dépôt**
(par exemple `Documents/ivoirepedia-incidents/AAAA-MM-JJ/`) et y ranger :

1. **Une capture d'écran** de ce qui est anormal (page, message, tableau de
   bord).
2. **Le courriel d'alerte** copié en fichier `.eml` depuis la messagerie.
3. **L'état du dépôt** :

   ```bash
   git status --short > etat-git.txt
   git log --oneline -10 > historique-git.txt
   ```

4. **L'état du serveur**, avec la commande SSH habituelle :

   ```bash
   SSH="ssh -i .deploy/ivoirepedia_ed25519 -o IdentitiesOnly=yes ivoirepedia@ssh-ivoirepedia.alwaysdata.net"
   $SSH 'cd ~/ivoirepedia && git status --short && git log --oneline -5' > serveur-git.txt
   $SSH 'ls -la ~/backups; ls -la ~/backups/.last-* 2>/dev/null' > serveur-sauvegardes.txt
   $SSH 'tail -n 200 ~/ivoirepedia/backend/storage/logs/laravel.log' > laravel.log
   $SSH 'ls -la ~/ivoirepedia/backend/public' > serveur-public.txt
   $SSH 'find ~ -maxdepth 3 -newermt "2026-12-14" -not -path "*/backups/*" -not -path "*/vendor/*" -not -path "*/.git/*" -type f' > fichiers-recents.txt
   ```

   (Remplacer la date de `-newermt` par le début de la fenêtre suspecte.)

5. **La réponse HTTP** du site :

   ```bash
   curl -sS -D - https://ivoirepedia.alwaysdata.net/ -o /dev/null > en-tetes.txt
   curl -sS https://ivoirepedia.alwaysdata.net/api/v1/health
   ```

6. **Les journaux locaux** : ne pas fermer le navigateur ni la session SSH
   ouverte ; ne pas vider l'historique.

### 10–20 minutes — Isoler

Choisir la fiche (§3). Si plusieurs fiches s'appliquent ou si la cause est
floue, appliquer l'ordre de rotation complet du §4.1 :

1. mot de passe du compte alwaysdata + 2FA ;
2. clé SSH remplacée ;
3. `APP_KEY` renouvelée et sessions vidées ;
4. mot de passe du compte `/admin` ;
5. mot de passe MySQL `ivoirepedia_app` ;
6. mot de passe de la boîte `ivoirepedia@alwaysdata.net`.

Si le site publie du contenu malveillant, le dépublier sans attendre (fiche
§4.4).

### 20–40 minutes — Mesurer l'étendue

Lancer les contrôles de lecture seule ci-dessous et noter les écarts par
rapport à l'état connu du 18 décembre 2026 (un compte `ADMIN`, aucun jeton API,
aucune session, aucun jeton de vérification).

```bash
cd ~/ivoirepedia/backend
php artisan tinker
```

Puis, dans tinker :

```php
DB::table('users')->select('id','name','email','role','suspended_at','created_at','updated_at')->get();
DB::table('api_tokens')->select('id','user_id','name','last_used_at','expires_at','created_at')->get();
DB::table('sessions')->count();
DB::table('verification_tokens')->count();
DB::table('articles')->where('updated_at', '>', now()->subDays(7))->select('id','slug','status','updated_at')->get();
DB::table('editorial_actions')->latest('created_at')->limit(20)->get();
DB::table('account_actions')->latest('created_at')->limit(20)->get();
DB::table('contact_messages')->latest()->limit(10)->get();
```

Quitter tinker avec `exit`.

Sur le serveur, contrôler aussi :

- `git status --short` : aucun fichier suivi modifié ? (Les fichiers de build
  Flutter non suivis dans `backend/public/` sont normaux : `.last_build_id`,
  `assets/`, `canvaskit/`, `flutter*.js`, `index.html`, `loading.js`,
  `logo.webp`, `main.dart.js*`, `manifest.json`, `version.json`.)
- `ls -la ~/ivoirepedia/backend/.env` : permissions `600`.
- `ls -lh ~/backups/` : sauvegardes récentes et tailles cohérentes.
- `ls -la ~/admin/logs/jobs 2>&1` : tâche planifiée (absente si jamais créée).
- `tail -n 100 ~/ivoirepedia/backend/storage/logs/laravel.log` : erreurs,
  échecs de connexion, envois de courriel.
- Le journal `/admin/journal` (actions éditoriales) et `/admin/journal-comptes`
  (rôles, suspensions, réactivations), accessibles sans SSH.

### 40–60 minutes — Décider, informer, noter

1. Déterminer si l'attaquant est encore présent (compte inconnu, jeton actif,
   fichier modifié, clé SSH ajoutée).
2. Informer le support alwaysdata si l'hébergement, la base, les sauvegardes ou
   la boîte courriel sont concernés (§8.3).
3. Si des données personnelles sont touchées, ouvrir le dossier légal (§4.13).
4. Consigner dans le carnet l'heure de prise de connaissance, les actions et
   les personnes contactées.
5. Passer à la fiche détaillée, puis à la remise en ligne (§7).

---

## 3. Diagnostic rapide : quelle fiche ?

| Ce que vous voyez | Fiche |
|---|---|
| Courriel de l'hébergeur, SSH refusé, fichiers modifiés sans vous, nouvelle sauvegarde anormale | §4.1 Compte d'hébergement ou serveur compromis |
| Article modifié, nouveau compte, rôle changé, action inconnue au journal des comptes | §4.2 Compte `/admin` compromis |
| `.env`, clé privée, `APP_KEY`, mot de passe MySQL montré, copié ou publié | §4.3 Secret exposé |
| Page d'accueil ou article remplacé, texte injurieux ou publicitaire | §4.4 Site défiguré ou contenu malveillant |
| Base inaccessible, vidée, publiée ailleurs, erreur SQL répétée | §4.5 Fuite ou perte de base de données |
| Fichier inconnu dans `backend/public/`, code modifié sur le serveur | §4.6 Fichier suspect ou code modifié |
| Courriel qui demande un mot de passe ou un paiement, faux compte social | §4.7 Courriel frauduleux ou usurpation |
| Site très lent, erreurs 500/503, trafic anormal, compte suspendu | §4.8 Déni de service |
| Commit inconnu, branche supprimée, clé ajoutée sur GitHub | §4.9 Compte GitHub compromis |
| Ordinateur ou téléphone perdu, avec `.deploy/` ou `.env` dessus | §4.10 Appareil volé ou perdu |
| Contributions hors sujet, menaces, compte qui publie du spam | §4.11 Compte lecteur piraté, spam |
| Fichiers chiffrés, message de rançon, accès refusé | §4.12 Rançongiciel |
| Liste de comptes, adresses ou messages exposés | §4.13 Données personnelles exposées |

---

## 4. Les fiches par nature d'attaque

Chaque fiche suit le même plan : **signes**, **à faire**, **vérifier**, **à
conserver**, **pièges**.

### 4.1 Compte d'hébergement ou serveur compromis

**Signes** : courriel de l'hébergeur annonçant un incident, connexion SSH
refusée, fichier modifié sans intervention, compte inconnu dans le panneau,
site altéré, sauvegarde anormale. Cas de référence : incident alwaysdata du
15 décembre 2026 (`SECURITE.md` §5).

**À faire, dans l'ordre :**

1. **Préserver** : copier journaux, courriels, listes de fichiers (§2, 0–10
   minutes). Ne pas supprimer le compte, les sauvegardes ni les journaux.
2. **Changer le mot de passe du compte alwaysdata** et activer la 2FA (§5.2).
3. **Remplacer la clé SSH** (§5.5) : nouvelle paire, clé publique ajoutée au
   panneau, test, puis retrait de l'ancienne clé publique.
4. **Renouveler `APP_KEY`** sur le serveur et vider les sessions (§5.6).
5. **Changer le mot de passe MySQL** de `ivoirepedia_app` et le reporter dans
   les deux `.env` (§5.3).
6. **Changer le mot de passe de la boîte** `ivoirepedia@alwaysdata.net`
   (§5.4).
7. **Changer le mot de passe du compte `/admin`** (§5.7).
8. **Vérifier le contenu** : comptes, jetons API, articles récents, fichiers du
   site, journal des comptes, journal éditorial.
9. **Demander à l'hébergeur** la fenêtre exacte de l'intrusion et les journaux
   d'accès (§8.3).
10. **Comparer le serveur au dépôt** : `git status --short` dans
    `~/ivoirepedia`. Si un fichier suivi est modifié, passer à la fiche §4.6.

**Vérifier ensuite :**

- `users` : un seul compte `ADMIN`, connu ;
- `api_tokens` : 0 ligne (ou seulement des jetons connus) ;
- `sessions` : 0 ligne après rotation ;
- `verification_tokens` : 0 ligne ;
- `git status` serveur : aucun fichier suivi modifié ;
- `/api/v1/health` → `200`, accueil → `200`, `/admin/connexion` → `200` ;
- aucune règle ou fichier inconnu dans `backend/public/`.

**À conserver** : courriel de l'hébergeur, bulletin officiel, liste des
fichiers modifiés pendant la fenêtre, sortie des compteurs avant et après.

**Pièges** : supprimer la sauvegarde « suspecte » avant d'avoir vérifié son
contenu ; réinitialiser le serveur avant d'avoir copié les journaux ; croire
qu'une seule rotation suffit alors que tous les secrets du compte étaient
exposés.

---

### 4.2 Compte `/admin` compromis ou suspect

**Signes** : article modifié ou supprimé sans souvenir, nouveau compte, rôle
changé, suspension inexpliquée, message de contact anormal, action inconnue
dans `/admin/journal-comptes`.

**À faire :**

1. **Changer le mot de passe du compte concerné** (§5.7). Si le compte
   `ADMIN` est touché, le faire depuis un autre appareil de confiance.
2. **Vider les sessions** pour déconnecter l'attaquant :

   ```bash
   cd ~/ivoirepedia/backend
   php artisan tinker --execute='echo DB::table("sessions")->delete();'
   ```

   (Si les deux comptes existent, déconnecter tout le monde est acceptable ;
   chacun se reconnecte avec son mot de passe.)
3. **Lire `/admin/journal-comptes`** : rôle changé, suspension, réactivation,
   lien de secours, avec auteur et date. Comparer aux actions connues.
4. **Lire `/admin/journal`** : actions éditoriales (soumission, relecture,
   approbation, publication, archivage, restauration, suppression).
5. **Lire `/admin/utilisateurs`** : rôle, adresse, date de création. Suspendre
   tout compte inconnu. La suspension révoque aussi ses jetons porteurs.
6. **Parcourir les articles modifiés récemment** (requête du §2 ou tri par date
   dans `/admin/articles`) et la liste des versions de chaque fiche. En cas de
   contenu altéré, corriger, archiver ou supprimer selon la fiche §4.4.
7. **Vérifier les jetons API** (`api_tokens`) et supprimer ceux qui ne sont pas
   connus (§5.8).
8. **Lire `/admin/messages`** : messages de contact éventuellement envoyés ou
   supprimés par l'attaquant.
9. **Changer `APP_KEY`** si l'on soupçonne que le cookie de session a été volé
   (§5.6).

**Vérifier** : une seule adresse connue dans `users` ; aucun nouvel `ADMIN` ;
journal des comptes expliqué ligne par ligne ; articles récents cohérents ;
jetons API supprimés.

**À conserver** : captures des journaux avant modification, liste des articles
touchés, adresses IP ou heures si disponibles.

**Pièges** : supprimer le seul compte `ADMIN` avant d'en avoir un autre ou
avant d'avoir corrigé le contenu ; oublier que la suspension d'un compte
révoque ses jetons mais pas un éventuel mot de passe stocké ailleurs ;
changer le mot de passe sans vider les sessions.

---

### 4.3 Secret exposé (clé SSH, `.env`, `APP_KEY`, mot de passe MySQL)

**Signes** : `.env` copié ou publié, clé privée dans un dépôt ou un message,
capture montrant un mot de passe, dépôt Git passé public par erreur, courriel
de l'hébergeur annonçant une fuite de secrets.

**À faire :**

1. **Identifier** le secret exact, la date d'exposition et la durée.
2. **Remplacer le secret** avec la procédure du §5 :
   - clé SSH → §5.5 ;
   - `APP_KEY` → §5.6 ;
   - mot de passe MySQL → §5.3 ;
   - mot de passe `/admin` → §5.7 ;
   - jeton API → §5.8 ;
   - mot de passe alwaysdata ou boîte courriel → §5.2 ou §5.4.
3. **Vérifier les conséquences** propres au secret :
   - clé SSH : fichiers récents (`find ~ -newermt …`), sauvegardes, `git status`
     dans `~/ivoirepedia`, accès SSH actifs ;
   - `APP_KEY` : sessions vidées, aucune donnée chiffrée dans le code (aucun
     cast `encrypted`, aucun `Crypt::`), donc pas de perte ;
   - MySQL : lectures ou écritures inconnues, comptes, articles ;
   - `/admin` : journal des comptes et journal éditorial ;
   - jeton API : `last_used_at` dans `api_tokens`.
4. **Vérifier le dépôt** : `.env` et `.deploy/` sont ignorés ; l'historique a
   été contrôlé le 18 décembre 2026 et ne contient aucun `.env` réel ni clé
   privée. Si un secret a été poussé, ne pas le supprimer du dépôt avant de
   l'avoir remplacé, puis nettoyer l'historique si nécessaire (décision du
   responsable).
5. **Noter la date de rotation** dans le carnet et le journal.

**À conserver** : copie du message ou du fichier où le secret apparaissait
(sans le republier), heure de découverte, heure de rotation.

**Pièges** : remplacer un secret et laisser l'ancien actif (ex. ajouter la
nouvelle clé SSH sans retirer l'ancienne dans le panneau) ; réutiliser un mot
de passe déjà utilisé ; committer un `.env` « pour ne pas l'oublier ».

---

### 4.4 Site défiguré ou contenu malveillant publié

**Signes** : page d'accueil remplacée, article ajouté ou modifié sans
validation, texte injurieux ou publicitaire, lien vers un site inconnu.

**À faire :**

1. **Copier la preuve** : capture d'écran, adresse exacte, heure.
2. **Retirer le contenu** :
   - article publié : ouvrir la fiche dans `/admin`, puis le **archiver**
     (transition `Archiver`, réservée à `EDITOR` et `ADMIN`) ;
   - brouillon ou contenu non désiré : le **supprimer** (transition
     `Supprimer`, réservée à `ADMIN`) ou le corriger ;
   - attention : la transition `Restaurer` d'un article archivé le remet
     **publié** : ne l'utiliser qu'après avoir vérifié son contenu.
3. **Corriger le texte** : le panneau n'a pas de bouton « revenir à la version
   précédente ». Les versions (`article_versions`) gardent les jalons et les
   empreintes ; pour retrouver un texte sain, rééditer depuis une sauvegarde
   (§7) ou depuis le seeder d'origine.
4. **Chercher la cause** : journal éditorial, journal des comptes, articles
   récemment modifiés, comptes inconnus.
5. **Si le contenu vient d'un fichier du site** (page HTML, `.htaccess`,
   `index.php`) et non de la base : comparer au dépôt et suivre la fiche §4.6.
6. **Si rien n'explique la publication**, considérer le serveur comme compromis
   et suivre la fiche §4.1.

**Vérifier** : l'article n'apparaît plus dans l'API
(`https://ivoirepedia.alwaysdata.net/api/v1/articles`) ni dans le sitemap.

**À conserver** : capture avant suppression, titre et slug de l'article, auteur
et heure de la dernière modification.

**Pièges** : supprimer la preuve sans capture ; archiver puis restaurer par
erreur le même article ; corriger l'article sans chercher comment il a été
publié.

---

### 4.5 Fuite ou perte de base de données

**Signes** : base inaccessible, tables vidées, données publiées ailleurs,
erreur SQL à répétition, sauvegardes manquantes ou trop anciennes.

**À faire :**

1. **Sauvegarder l'état cassé avant tout** : il peut contenir des données
   récupérables à la main.

   ```bash
   cd ~/ivoirepedia/backend
   php artisan backup:run --database ivoirepedia_prod
   ```

2. **Changer le mot de passe MySQL** (§5.3) si une intrusion est possible.
3. **Choisir la sauvegarde saine** : lister `~/backups/` (nom
   `db-<base>-<horodatage>.sql.gz` et `media-<base>-<horodatage>.tar.gz`),
   vérifier l'intégrité du fichier :

   ```bash
   ls -lh ~/backups/
   gzip -t ~/backups/db-ivoirepedia_prod-AAAAMMJJ-HHMMSS.sql.gz && echo OK
   ```

   Retenir la dernière paire **antérieure** à la fenêtre suspecte. En dernier
   recours, les sauvegardes de l'hébergeur sont dans `~/admin/backup/`
   (rétention de 3 jours sur cette offre).
4. **Tester dans la base de développement**, jamais directement en production
   (§7.3) : restaurer le dump dans `ivoirepedia_dev`, vérifier les compteurs de
   tables.
5. **Restaurer la production** (§7.4), vider les caches et vérifier le site
   (§7.6).
6. **Si des données personnelles sont concernées** : fiche §4.13.
7. **Planifier la copie hors-site** : `backup:offsite` existe mais
   `BACKUP_OFFSITE_DISK` est vide au 18 décembre 2026 ; la copie reste dans le
   même compte (risque de perte du compte).

**Vérifier** : compteurs `articles`, `users`, `categories`, `tags`,
`article_versions`, `editorial_actions` avant et après ; `/api/v1/health` ;
ouverture d'un article et d'une recherche.

**À conserver** : dump de l'état cassé, nom du dump restauré, compteurs avant
et après.

**Pièges** : restaurer sans avoir sauvegardé l'état cassé ; restaurer une
sauvegarde postérieure à l'infection ; oublier que la sauvegarde automatique
part au premier trafic du jour tant que la tâche planifiée du panneau n'existe
pas (un jour sans visite = jour sans sauvegarde).

---

### 4.6 Fichier suspect ou code modifié sur le serveur

**Signes** : fichier inconnu dans `backend/public/`, `index.php`, `.htaccess`
ou route modifiée, `git status` montre un fichier suivi modifié, requêtes ou
processus anormaux dans les journaux.

**À faire :**

1. **Copier les preuves** : le fichier suspect, les journaux
   `storage/logs/laravel.log`, la sortie de `git status` et `git diff`.
2. **Lister les modifications suivies** :

   ```bash
   cd ~/ivoirepedia
   git status --short
   git diff --stat
   ```

   Les fichiers de build Flutter non suivis dans `backend/public/` sont
   normaux ; un fichier `.php` inconnu ou un `.htaccess` modifié ne l'est pas.
3. **Remettre le code sain depuis le dépôt**, après la copie des preuves :

   ```bash
   cd ~/ivoirepedia
   git fetch origin
   git status --short
   # Si seuls des fichiers suivis ont été modifiés :
   git checkout -- .
   ```

   Si le serveur a divergé ou si un commit semble modifié, demander l'accord du
   responsable avant toute réécriture d'historique (`git reset --hard`,
   `git push --force-with-lease`).
4. **Vider les caches** : `php artisan optimize:clear` puis reconstruire les
   caches (§7.5).
5. **Chercher l'origine** : faille de dépendance
   (`cd ~/ivoirepedia/backend && composer audit --locked`), compte `/admin`
   compromis, clé SSH exposée, injection via un formulaire.
6. **Si l'origine reste inconnue**, appliquer la fiche §4.1 (rotation
   complète).
7. **Vérifier `backend/public/`** : `index.php` du dépôt, `.htaccess` du dépôt,
   aucun autre fichier `.php` inattendu à la racine.

**Vérifier** : `git status --short` propre côté fichiers suivis ; site et API
répondent ; en-têtes de sécurité présents
(`curl -sI https://ivoirepedia.alwaysdata.net/`).

**À conserver** : copie du fichier suspect, extrait des journaux, diff.

**Pièges** : supprimer le fichier avant de l'avoir copié ; oublier de vider le
cache de routes ou de configuration ; redéployer un build Flutter par-dessus
`.htaccess` sans vérifier qu'il est resté.

---

### 4.7 Courriel frauduleux ou usurpation d'identité

**Signes** : courriel qui semble venir d'IVOIREPEDIA et demande un mot de
passe, un paiement ou un clic ; faux compte sur un réseau social ; message de
contact menaçant.

**À faire :**

1. **Ne pas cliquer**, ne pas répondre, ne pas transmettre le message.
2. **Copier le courriel en `.eml`**, en-têtes complets compris.
3. **Si le message part de la boîte `ivoirepedia@alwaysdata.net`** : la boîte
   est peut-être compromise. Suivre §4.2 et §5.4, vérifier les messages envoyés
   et le carnet d'adresses.
4. **Signaler** le message à l'hébergeur ou au service concerné. Mailjet n'est
   pas configuré au 18 décembre 2026 (l'envoi passe par le `sendmail` local
   d'alwaysdata).
5. **Prévenir les lecteurs** si l'usurpation est large : message court sur le
   site et les réseaux du projet.
6. **Vérifier `/admin/messages`** et les courriels reçus.

**À conserver** : fichier `.eml`, captures, liste des destinataires connus.

**Pièges** : répondre pour « demander des explications » ; cliquer pour
vérifier ; supprimer le message avant de l'avoir copié.

---

### 4.8 Site saturé ou indisponible (déni de service)

**Signes** : site très lent, erreurs 500 ou 503, trafic anormal, compte
d'hébergement suspendu pour dépassement.

**À faire :**

1. **Mesurer** :

   ```bash
   curl -sS -o /dev/null -w "health:%{http_code} %{time_total}s\n" https://ivoirepedia.alwaysdata.net/api/v1/health
   curl -sS -o /dev/null -w "accueil:%{http_code} %{time_total}s\n" https://ivoirepedia.alwaysdata.net/
   ```

2. **Lire les journaux** : `storage/logs/laravel.log` sur le serveur, journaux
   du panneau alwaysdata.
3. **Contacter le support alwaysdata** avec l'heure de début, les adresses ou
   pays concernés si connus.
4. **Ne pas désactiver les protections existantes** : limitation de débit sur
   `/api/v1/auth/login` (10 par minute), `/register` et `/forgot-password`
   (5 par minute), `/api/v1/search` (60 par minute), `/api/v1/contact`
   (5 par minute), cache d'une heure sur `/api/v1/coverage`.
5. **Si une seule adresse ou un seul pays attaque**, demander le blocage à
   l'hébergeur.
6. **Après le retour à la normale**, vérifier qu'aucun compte, jeton ou fichier
   n'a été ajouté pendant la crise.

**À conserver** : heures de début et de fin, codes HTTP, extraits de journaux,
échanges avec le support.

**Pièges** : croire à une attaque alors que le disque est plein ou que la base
a dépassé son quota (lire les cartes « Espace disque et base » et « À
traiter » du tableau de bord `/admin`) ; supprimer les journaux pour gagner de
la place.

---

### 4.9 Compte GitHub compromis

**Signes** : commit inconnu, branche supprimée, clé de déploiement ajoutée,
alerte de connexion, workflow modifié.

**À faire :**

1. **Changer le mot de passe GitHub** et activer la 2FA.
2. **Révoquer** les clés SSH, jetons d'accès personnels et sessions inconnus
   (Settings > Security log, Sessions, SSH and GPG keys, Developer settings >
   Tokens).
3. **Lire l'historique** : `git log --oneline --all`, comparer avec les commits
   connus (dernier connu : `c5177df` au 18 décembre 2026) ; chercher les
   branches, tags, forks et webhooks inconnus.
4. **Vérifier les workflows** GitHub Actions et `.github/dependabot.yml`.
   Désactiver tout workflow inconnu.
5. **Restaurer l'état sain** : si un commit malveillant a été poussé, prévenir
   le responsable avant toute réécriture d'historique ; un commit de
   correction peut suffire s'il n'y a pas de secret dedans.
6. **Le dépôt est public** : vérifier qu'aucun secret n'a été ajouté
   (`.env`, `.deploy/` sont ignorés, et l'historique a été contrôlé le
   18 décembre 2026). Si un secret a été poussé, le considérer comme perdu et
   le remplacer (§5).

**À conserver** : journal de sécurité GitHub, liste des commits suspects,
captures.

**Pièges** : réécrire l'historique sans sauvegarde locale ; oublier les clés de
déploiement et les jetons d'accès ; croire que le dépôt public ne craint rien.

---

### 4.10 Ordinateur ou téléphone volé ou perdu

**Signes** : appareil disparu ou accès non autorisé à l'appareil où se trouvent
`.deploy/`, `backend/.env` ou `.deploy/env.production`.

**À faire :**

1. **Retirer l'accès SSH de l'appareil** : nouvelle paire de clés (§5.5), puis
   retrait de l'ancienne clé publique dans le panneau.
2. **Changer les mots de passe enregistrés sur l'appareil** : alwaysdata
   (+ 2FA), MySQL, boîte courriel, `/admin`, GitHub, messagerie.
3. **Si `backend/.env`, `.deploy/env.production` ou une clé privée était sur
   l'appareil** : remplacer `APP_KEY` (§5.6), `DB_PASSWORD` (§5.3) et toute
   autre clé présente.
4. **Vider les sessions** après rotation d'`APP_KEY` (§5.6).
5. **Effacement à distance** si le service de l'appareil le permet ; à défaut,
   considérer les données comme exposées.
6. **Vérifier les journaux** des services concernés (connexions, actions).

**À conserver** : numéro de série de l'appareil, heure de disparition, liste
des secrets qui s'y trouvaient.

**Pièges** : croire que le verrouillage de l'écran suffit pour une clé SSH sans
phrase de passe ; oublier les identifiants dans le navigateur ; ne pas changer
`APP_KEY` alors que le `.env` était sur l'appareil.

---

### 4.11 Compte lecteur piraté, spam ou menaces

**Signes** : contributions hors sujet, messages de contact menaçants, compte
qui publie du spam, tentatives de connexion répétées.

**À faire :**

1. **Suspendre le compte** dans `/admin/utilisateurs` (action `Suspendre`,
   tracée dans `/admin/journal-comptes`). La suspension révoque les jetons
   porteurs du compte.
2. **Retirer le contenu** : archiver ou supprimer l'article concerné (§4.4).
3. **Vérifier** que le compte n'a pas changé un article, un rôle ou une
   adresse.
4. **Conserver les messages menaçants** ; si la menace est grave, prévenir les
   autorités compétentes (§8).
5. **Si le compte est un `ADMIN`** : appliquer la fiche §4.2.

**Pièges** : supprimer le compte au lieu de le suspendre (le journal des
comptes garde mieux la trace d'une suspension) ; oublier de retirer le contenu
publié.

---

### 4.12 Rançongiciel

**Signes** : fichiers chiffrés ou renommés, message de rançon, accès refusé,
demande de paiement.

**À faire :**

1. **Déconnecter du réseau** l'ordinateur ou le serveur touché, **sans
   l'éteindre** (la mémoire et les journaux sont des preuves).
2. **Ne rien payer**, ne pas réinitialiser avant d'avoir copié ce qui peut
   l'être.
3. **Prévenir l'hébergeur alwaysdata** (pour le serveur) ou le support de
   l'appareil (pour le poste).
4. **Restaurer depuis une sauvegarde saine** après avoir vérifié son contenu
   (§7) sur un appareil propre.
5. **Déposer plainte** et conserver tous les messages de rançon (§8).
6. **Changer les secrets** qui étaient accessibles depuis l'appareil touché
   (§5).

**Pièges** : payer ; réinstaller puis rebrancher la sauvegarde sans vérifier
qu'elle est saine et que l'appareil est nettoyé ; éteindre le serveur et
perdre la mémoire.

---

### 4.13 Données personnelles exposées

**Signes** : liste de comptes, adresses de courriel, messages de contact ou
données de lecteurs publiés ou perdus ; ou fuite annoncée par l'hébergeur.

**Ce que le projet détient au 18 décembre 2026** : un seul compte `ADMIN`,
aucun jeton API, aucun jeton de vérification, des messages de contact et des
comptes lecteurs éventuels (table `users`). Aucun paiement, aucun mot de passe
en clair (hachage bcrypt dans `password_hash`).

**À faire :**

1. **Constater** : quelles tables, combien de personnes, quelles données
   (nom, adresse, messages). Exporter le résultat de la requête comptable dans
   le carnet d'incident, pas dans un fichier public.
2. **Sécuriser l'accès** selon la cause (§4.1 à §4.5).
3. **Demander un avis juridique** sur les obligations de notification :
   - **France** : la CNIL est l'autorité de contrôle ; en cas de violation de
     données personnelles, la notification se fait sous **72 heures** (RGPD,
     article 33) ; les personnes concernées sont informées si le risque est
     élevé.
   - **Côte d'Ivoire** : l'ARTCI est l'autorité de contrôle (loi n° 2013-450
     relative à la protection des données à caractère personnel) ; les
     modalités et délais exacts dépendent du cas et demandent un avis
     juridique.
4. **Informer les personnes** concernées si un risque élevé existe pour elles,
   avec des termes clairs : ce qui s'est passé, quelles données, quoi faire
   (changer le mot de passe, se méfier d'un courriel).
5. **Documenter l'incident**, même sans notification : nature, données, dates,
   mesures, décision.
6. **Déposer plainte** si des faits pénalement répréhensibles sont constatés.

**À conserver** : registre des données concernées, copies des messages envoyés.

**Pièges** : attendre pour prévenir ; donner trop de détails techniques
publiquement ; oublier de notifier parce que « ce ne sont que des adresses
courriel ».

---

## 5. Rotation des secrets, pas à pas

### 5.1 Tableau de synthèse

| Secret | Procédure | Conséquence | Vérification |
|---|---|---|---|
| Mot de passe alwaysdata | §5.2 | Sessions du panneau fermées | Connexion avec le nouveau mot de passe, 2FA active |
| Mot de passe MySQL `ivoirepedia_app` | §5.3 | Site coupé jusqu'à mise à jour des `.env` | `php artisan migrate:status`, `/api/v1/health` |
| Mot de passe boîte `ivoirepedia@alwaysdata.net` | §5.4 | Accès webmail/IMAP changé | Connexion à la boîte, envoi de test |
| Clé SSH | §5.5 | Accès SSH et `tools/backup_db.py` | `ssh … "echo OK"`, `python tools/backup_db.py counts --database ivoirepedia_prod` |
| `APP_KEY` | §5.6 | Toutes les sessions `/admin` sont fermées | Connexion `/admin`, `config('app.key')` aligné sur `.env` |
| Mot de passe `/admin` | §5.7 | Accès panneau changé | Connexion `/admin/connexion` |
| Jetons API | §5.8 | Clients connectés déconnectés | `api_tokens` vide |
| Clés Mailjet / S3 | §5.9 | Non configurées au 18 décembre 2026 | - |

### 5.2 Changer le mot de passe alwaysdata et activer la 2FA

1. Ouvrir `https://admin.alwaysdata.com` dans un navigateur de confiance.
2. Dans le profil du compte, changer le mot de passe : long, unique, différent
   de tous les autres services (gestionnaire de mots de passe recommandé).
3. Activer la double authentification (2FA) et **noter les codes de secours
   hors ligne** (§9).
4. Vérifier que la 2FA est bien active avant de fermer la session.
5. Noter l'heure de la rotation.
6. Si le panneau le propose, fermer les autres sessions ouvertes.

**Point à contrôler** : aucun autre utilisateur n'a accès au compte (panneau >
membres ou équipe selon l'offre).

### 5.3 Changer le mot de passe MySQL `ivoirepedia_app`

1. Dans le panneau alwaysdata : `Bases de données > MySQL`, utilisateur
   `ivoirepedia_app` (nom complet), changer le mot de passe.
2. Sur le serveur, ouvrir `~/ivoirepedia/backend/.env` avec un éditeur
   (`nano ~/ivoirepedia/backend/.env`), remplacer la valeur de
   `DB_PASSWORD` par la nouvelle, enregistrer. Les permissions restent `600`.
3. Sur le poste, ouvrir `backend/.env` (local, ignoré par Git) et remplacer la
   même ligne `DB_PASSWORD`.
4. Sur le serveur, reconstruire la configuration et vérifier :

   ```bash
   cd ~/ivoirepedia/backend
   php artisan optimize:clear
   php artisan config:cache
   php artisan migrate:status
   curl -sS https://ivoirepedia.alwaysdata.net/api/v1/health
   ```

   Si `migrate:status` ou l'API échoue avec une erreur de connexion, la valeur
   du `.env` ne correspond pas à celle du panneau ou le cache n'a pas été
   reconstruit.

**Pièges** : mettre le mot de passe sur la ligne de commande (il reste dans
l'historique du shell) ; oublier le `.env` local ; oublier
`config:cache` (l'ancienne valeur reste lue).

### 5.4 Changer le mot de passe de la boîte `ivoirepedia@alwaysdata.net`

1. Dans le panneau : `Courriels` (ou `Emails`), boîte
   `ivoirepedia@alwaysdata.net`, changer le mot de passe.
2. Vérifier la connexion au webmail et l'envoi vers une autre adresse.
3. Contrôler les messages envoyés et les règles de transfert ou de
   redirection inconnues.
4. Le site utilise le `sendmail` local d'alwaysdata pour ses alertes : changer
   le mot de passe de la boîte ne coupe pas ce transport, mais vérifie tout de
   même qu'un message de test arrive.

### 5.5 Remplacer la clé SSH

1. Générer une nouvelle paire **sans écraser l'ancienne** :

   ```bash
   ssh-keygen -t ed25519 -f .deploy/ivoirepedia_ed25519_next -N "" -C "ivoirepedia-deploy-2026-12"
   cat .deploy/ivoirepedia_ed25519_next.pub
   ```

2. Dans le panneau alwaysdata : `Accès distant > SSH`, ajouter la clé
   publique affichée. **Ne pas supprimer l'ancienne tout de suite.**
3. Tester la nouvelle clé :

   ```bash
   ssh -i .deploy/ivoirepedia_ed25519_next -o IdentitiesOnly=yes \
     ivoirepedia@ssh-ivoirepedia.alwaysdata.net 'echo OK'
   ```

4. Le test affiche `OK` : remplacer les fichiers, puis retirer l'ancienne clé
   publique dans le panneau.

   ```bash
   mv .deploy/ivoirepedia_ed25519_next .deploy/ivoirepedia_ed25519
   mv .deploy/ivoirepedia_ed25519_next.pub .deploy/ivoirepedia_ed25519.pub
   ```

   Les chemins ne changent pas : `tools/backup_db.py` utilise
   `.deploy/ivoirepedia_ed25519`.
5. Tester la sauvegarde et l'accès :

   ```bash
   python tools/backup_db.py counts --database ivoirepedia_prod
   ```

6. Vérifier que l'ancienne clé publique n'apparaît plus dans le panneau.

**Pièges** : écraser la clé avant d'avoir vérifié la nouvelle ; oublier de
retirer l'ancienne dans le panneau ; committer `.deploy/` (ignoré par Git :
vérifier avec `git status`).

### 5.6 Renouveler `APP_KEY`

1. Sur le serveur :

   ```bash
   cd ~/ivoirepedia/backend
   php artisan key:generate --force
   php artisan optimize:clear
   php artisan config:cache
   ```

2. Vider les sessions :

   ```bash
   php artisan tinker --execute='echo DB::table("sessions")->delete();'
   ```

3. Vérifier que la clé en cache correspond au `.env` (afficher les empreintes,
   pas la clé) :

   ```bash
   php artisan tinker --execute='echo md5(config("app.key"));'
   grep '^APP_KEY=' .env | cut -d= -f2- | tr -d '"\r\n' | md5sum
   ```

   Les deux empreintes doivent être identiques.
4. Vérifier `/api/v1/health` et se reconnecter à `/admin`.
5. Si une copie de référence `.deploy/env.production` existe sur le poste,
   mettre à jour sa valeur (fichier local ignoré par Git).

**Conséquence attendue** : toutes les sessions `/admin` sont fermées. Aucune
donnée n'est perdue : le code n'utilise aucun chiffrement applicatif lié à
`APP_KEY` (aucun cast `encrypted`, aucun `Crypt::`).

### 5.7 Changer le mot de passe du compte `/admin`

Le panneau `/admin` n'a pas d'écran de changement de mot de passe. Deux
chemins existent :

1. **Réinitialisation par courriel** : sur le site, utiliser « mot de passe
   oublié » (`POST /api/v1/auth/forgot-password`), puis le lien reçu à
   l'adresse du compte. Vérifier que le courriel arrive (envoi par sendmail
   local) ; sinon, contrôler `storage/logs/laravel.log`.
2. **Secours en SSH**, si le courriel n'arrive pas :

   ```bash
   cd ~/ivoirepedia/backend
   php artisan tinker
   ```

   Puis, en interactif (le mot de passe n'apparaît pas dans l'historique de la
   commande précédente) :

   ```php
   $u = App\Models\User::where('email', 'ADRESSE-DU-COMPTE')->first();
   $u->password_hash = Illuminate\Support\Facades\Hash::make('NOUVEAU-MOT-DE-PASSE');
   $u->save();
   ```

3. Vider ensuite la table `sessions` (§5.6) et se connecter à
   `/admin/connexion` avec le nouveau mot de passe.

**Pièges** : choisir un mot de passe déjà utilisé ailleurs ; oublier de vider
les sessions ; utiliser le même mot de passe que le compte alwaysdata.

### 5.8 Révoquer les jetons API

Les jetons sont hachés en SHA-256 dans `api_tokens` : on ne peut pas les
relire, seulement les supprimer.

```bash
cd ~/ivoirepedia/backend
php artisan tinker
```

```php
DB::table('api_tokens')->select('id','user_id','name','last_used_at','expires_at','created_at')->get();
DB::table('api_tokens')->delete();          // tous les jetons
```

Pour un seul jeton : `DB::table('api_tokens')->where('id', 'IDENTIFIANT')->delete();`

Suspendre un compte dans `/admin/utilisateurs` révoque aussi ses jetons.

### 5.9 Clés Mailjet et disque hors-site

Non configurées au 18 décembre 2026 : `MAIL_USERNAME` et `MAIL_PASSWORD` sont
vides ou absents, `BACKUP_OFFSITE_KEY` est vide, et le courriel passe par le
`sendmail` local. Rien à renouveler aujourd'hui. Si ces clés sont ajoutées plus
tard : les changer chez le fournisseur (Mailjet, stockage compatible S3), puis
dans `~/ivoirepedia/backend/.env`, puis `php artisan config:clear` et
`config:cache`.

---

## 6. Enquêter : où sont les traces

### 6.1 Dans le panneau `/admin`

| Écran ou carte | Ce qu'on y lit |
|---|---|
| Tableau de bord, carte « À traiter » | Tâche planifiée muette, rapport des sources ancien, erreurs 500, disque bas, base trop grande |
| Carte « Sauvegardes » | Date du dernier dump, dernière copie hors-site, bandeau rouge si plus de 24 h |
| Carte « Espace disque et base » | Espace libre et taille de la base mesurés |
| Carte « Tâche planifiée » | Dernier passage de `schedule:run` |
| `/admin/journal` | Actions éditoriales (qui, quoi, quand, commentaire) |
| `/admin/journal-comptes` | Rôles changés, suspensions, réactivations, liens de secours |
| `/admin/articles` | Articles récents, statuts, auteurs |
| `/admin/utilisateurs` | Comptes, rôles, dates |
| `/admin/messages` | Messages du formulaire de contact |
| `/admin/sources` | Dernier contrôle des adresses de référence |
| `/admin/couverture` | Rapport de couverture daté |

### 6.2 Sur le serveur

```bash
cd ~/ivoirepedia/backend

# Journaux de l'application
tail -n 200 storage/logs/laravel.log
grep -nE "ERROR|CRITICAL|ALERT" storage/logs/laravel.log | tail -50

# Sauvegardes et repères
ls -lh ~/backups/
cat ~/backups/.last-backup 2>/dev/null
cat ~/backups/.last-alert 2>/dev/null
cat ~/backups/.last-offsite 2>/dev/null

# Tâche planifiée et sauvegardes de l'hébergeur
ls -la ~/admin/logs/jobs 2>&1
ls -la ~/admin/backup/ 2>&1

# Fichiers modifiés depuis une date (adapter la date)
find ~/ivoirepedia -newermt '2026-12-14 00:00' -type f \
  -not -path '*/vendor/*' -not -path '*/.git/*' | head -100

# Dépôt du serveur
cd ~/ivoirepedia
git status --short
git log --oneline -10
git diff --stat
```

### 6.3 Requêtes de contrôle dans la base (lecture seule)

```bash
cd ~/ivoirepedia/backend
php artisan tinker
```

```php
DB::table('users')->select('id','name','email','role','suspended_at','email_verified_at','created_at')->get();
DB::table('api_tokens')->select('id','user_id','name','last_used_at','expires_at','created_at')->get();
DB::table('sessions')->count();
DB::table('verification_tokens')->count();
DB::table('articles')->where('updated_at', '>', now()->subDays(7))->select('id','slug','status','updated_at')->get();
DB::table('editorial_actions')->latest('created_at')->limit(20)->get();
DB::table('account_actions')->latest('created_at')->limit(20)->get();
DB::table('contact_messages')->latest()->limit(10)->get();
```

### 6.4 Côté alwaysdata

- Panneau > `Logs` : journaux des sites, des courriels et des tâches.
- Panneau > `Accès distant > SSH` : clés publiques enregistrées.
- Panneau > `Sauvegardes` ou `~/admin/backup/` : copies de l'hébergeur
  (3 jours sur cette offre).
- Panneau > `Courriels` : boîtes, redirections, messages envoyés.
- Le support, pour demander : la fenêtre exacte de l'incident, les adresses IP
  de connexion au panneau et en SSH, les fichiers modifiés, et la confirmation
  qu'aucune autre action n'a été faite sur le compte.

### 6.5 Côté GitHub

- Settings > Security log : connexions, changements de mot de passe, clés et
  jetons ajoutés.
- Settings > Sessions : fermer les sessions inconnues.
- Settings > SSH and GPG keys, Developer settings > Personal access tokens :
  révoquer l'inconnu.
- Branches, tags, forks, webhooks, Actions : repérer toute création inconnue.

### 6.6 Côté poste de travail

- Vérifier `.deploy/`, `backend/.env`, `.deploy/env.production` : présents,
  permissions, date de modification.
- Vérifier les mots de passe enregistrés dans le navigateur pour
  `ivoirepedia.alwaysdata.net`, `admin.alwaysdata.com`,
  `phpmyadmin.alwaysdata.com`, GitHub.
- Vérifier les dossiers temporaires et la corbeille : une clé ou un `.env`
  copié par erreur peut y rester.

---

## 7. Restaurer et remettre en ligne

### 7.1 Sauvegarder l'état cassé avant tout

```bash
cd ~/ivoirepedia/backend
php artisan backup:run --database ivoirepedia_prod
```

Le dump est écrit dans `~/backups/` avec le nom
`db-ivoirepedia_prod-AAAAMMJJ-HHMMSS.sql.gz` (et sa paire médias).

### 7.2 Choisir et vérifier la sauvegarde

```bash
ls -lh ~/backups/
gzip -t ~/backups/db-ivoirepedia_prod-AAAAMMJJ-HHMMSS.sql.gz && echo "dump lisible"
```

Choisir une paire **antérieure** à la fenêtre suspecte. Pour tester un dump
sur le poste, le rapatrier si besoin :

```bash
scp -i .deploy/ivoirepedia_ed25519 \
  ivoirepedia@ssh-ivoirepedia.alwaysdata.net:~/backups/db-ivoirepedia_prod-AAAAMMJJ-HHMMSS.sql.gz \
  backups/
```

### 7.3 Répéter la restauration dans la base de développement

Depuis la racine du dépôt :

```bash
python tools/backup_db.py backup --database ivoirepedia_dev --keep=3
python tools/backup_db.py counts --database ivoirepedia_dev
python tools/backup_db.py restore \
  --dump backups/db-ivoirepedia_prod-AAAAMMJJ-HHMMSS.sql.gz \
  --database ivoirepedia_dev --yes
```

Le script imprime les compteurs avant et après. Vérifier que `articles`,
`users`, `categories`, `tags`, `article_versions` et `editorial_actions`
correspondent à l'attendu. La production n'est pas touchée.

### 7.4 Restaurer la production

Après l'essai réussi et la sauvegarde de l'état cassé (§7.1) :

```bash
python tools/backup_db.py restore \
  --dump backups/db-ivoirepedia_prod-AAAAMMJJ-HHMMSS.sql.gz \
  --database ivoirepedia_prod --yes
```

La commande exige le nom de la base et `--yes` : elle **écrase** la base
cible. Vérifier ensuite les compteurs :

```bash
python tools/backup_db.py counts --database ivoirepedia_prod
```

### 7.5 Redéployer le code depuis le dépôt

Jamais depuis une copie douteuse du serveur. Depuis le serveur :

```bash
cd ~/ivoirepedia
git fetch origin
git status --short          # vérifier avant d'écraser des fichiers modifiés
git pull --ff-only
cd backend
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

- `--ff-only` échoue si le serveur a divergé : c'est le signal d'un fichier
  modifié à la main. Copier les preuves, puis décider.
- Médias : vérifier `php artisan storage:link` si `storage/app/public` a été
  vidé.
- Flutter : ne reconstruire et renvoyer le build que si le code de `app/` a
  changé. Après envoi, depuis `app/` :
  `python ../tools/verify_deploy.py` doit afficher `OK` partout, et
  `ls -a ~/ivoirepedia/backend/public | grep htaccess` doit montrer le
  `.htaccess` du dépôt.

### 7.6 Vérifier la remise en ligne

| Test | Commande | Attendu |
|---|---|---|
| API vivante | `curl -sS https://ivoirepedia.alwaysdata.net/api/v1/health` | `{"status":"ok",…}` |
| Accueil | `curl -sS -o /dev/null -w "%{http_code}\n" https://ivoirepedia.alwaysdata.net/` | `200` |
| HTTPS | `curl -sI http://ivoirepedia.alwaysdata.net/` | `301` vers `https://` |
| Panneau | `curl -sI https://ivoirepedia.alwaysdata.net/admin` | `302` vers `/admin/connexion` |
| En-têtes | `curl -sI https://ivoirepedia.alwaysdata.net/` | 5 en-têtes de sécurité (voir `SECURITE.md`) |
| `.env` non servi | `curl -s https://ivoirepedia.alwaysdata.net/.env` | coquille Flutter, jamais le contenu |
| Base | `cd ~/ivoirepedia/backend && php artisan migrate:status` | aucune migration « Pending » |
| Article | `curl -s https://ivoirepedia.alwaysdata.net/articles/<slug> \| grep 'og:title'` | balise présente |
| Sitemap | `curl -sI https://ivoirepedia.alwaysdata.net/sitemap.xml` | `200`, XML |
| Dépendances | `cd ~/ivoirepedia/backend && composer audit --locked` | aucun avis |

### 7.7 Surveiller pendant 72 heures

- Deux fois par jour : `/admin` (carte « À traiter », journal, comptes),
  `~/ivoirepedia/backend/storage/logs/laravel.log`, nouveaux fichiers sur le
  serveur (même commande `find` qu'au §6.2).
- Chaque jour : `git status --short` sur le serveur, compteurs `users`,
  `api_tokens`, `sessions`.
- Garder le dossier de preuves jusqu'à la clôture complète.

---

## 8. Communication et obligations légales

### 8.1 Dans quel ordre informer

1. **Support alwaysdata** dès qu'un doute touche l'hébergement, la base, les
   sauvegardes ou la boîte courriel.
2. **Avis juridique** si des données personnelles sont touchées.
3. **Autorités** (CNIL/ARTCI, plainte) selon l'avis juridique et la gravité.
4. **Personnes concernées** si un risque élevé existe pour elles.
5. **Public** seulement si le contenu a été publiquement altéré ou si des
   courriels frauduleux circulent. Ne pas publier de détail technique ni de
   secret avant que tout soit verrouillé.

### 8.2 Ce qu'on ne dit pas publiquement

- Les secrets, mots de passe, clés, jetons.
- Les failles non corrigées et les chemins internes du serveur.
- Le détail des données exposées avant d'avoir évalué le risque.
- Des hypothèses sur l'attaquant (« c'est sûrement… »).

### 8.3 Modèle de message au support alwaysdata

> Objet : Incident de sécurité sur le compte `ivoirepedia` — demande de
> journaux
>
> Bonjour,
>
> Le [date, heure] j'ai constaté [fait constaté : accès refusé, fichier
> modifié, courriel, etc.] sur le compte `ivoirepedia`.
>
> J'ai déjà fait : [mots de passe changés, clé SSH remplacée, `APP_KEY`
> renouvelée, sessions vidées, permissions `.env` en 600].
>
> Pouvez-vous me confirmer la fenêtre exacte de l'incident, les connexions
> (panneau, SSH) et les fichiers modifiés pendant cette période ?
>
> Merci.

### 8.4 Modèle de message aux lecteurs

> Un incident de sécurité a affecté [le site / nos courriels] le [date].
> [Ce qui a été touché, en une phrase]. Les accès ont été sécurisés et le site
> fonctionne à nouveau. Si vous avez reçu un message suspect au nom
> d'IVOIREPEDIA, ne cliquez sur aucun lien. Pour toute question :
> [adresse de contact].

### 8.5 Modèle de note pour les autorités ou la plainte

- Date et heure de prise de connaissance.
- Nature de l'incident (intrusion, fuite, défiguration, rançongiciel).
- Systèmes touchés et données concernées.
- Mesures prises et dates.
- Preuves conservées (journaux, dumps, captures).
- Coordonnées de l'hébergeur et du support contacté.

---

## 9. Contacts et kit hors ligne

| Situation | Contact |
|---|---|
| Serveur, hébergement, base, sauvegardes, courriels | Support alwaysdata depuis `https://admin.alwaysdata.com` |
| Dépôt et compte GitHub | Support GitHub |
| Courriel frauduleux | Hébergeur du courriel, service concerné, lecteurs |
| Données personnelles | CNIL (France), ARTCI (Côte d'Ivoire), avis juridique |
| Menaces, intrusion, rançongiciel | Police ou gendarmerie, plainte |
| Aide en France | Cybermalveillance.gouv.fr |

**Kit hors ligne** (papier ou gestionnaire de mots de passe, hors du serveur) :

- identifiants du compte alwaysdata et codes de secours 2FA ;
- identifiants GitHub et codes de secours ;
- adresse et accès de la boîte courriel ;
- contact du support alwaysdata ;
- copie de ce protocole.

---

## 10. Après l'incident

1. **Débriefer** : par quoi l'attaquant est-il entré ? Quel signe l'a révélé ?
   Quel contrôle l'a manqué ?
2. **Écrire l'entrée** dans `docs/SUIVI_DEVELOPPEMENT.md` : nature, date et
   heure, ce qui a été constaté, les actions, ce qui reste ouvert.
3. **Mettre à jour `docs/SECURITE.md`** si un écart ou une mesure change.
4. **Fermer les points ouverts** : mots de passe changés, 2FA active, ancienne
   clé publique retirée, sauvegarde hors-site activée, tâche planifiée du
   panneau créée.
5. **Conserver le dossier de preuves** au moins un an (ou selon l'avis
   juridique).
6. **Rejouer les vérifications** de `SECURITE.md` §4 et les tests de
   restauration (§7.3) pour prouver que le dispositif tient.

**Modèle d'entrée dans le journal**

```markdown
## Séance N — date · Incident de sécurité : [nature]

**Demandé** : …

**Constaté** : fait, heure, source de l'alerte.

**Fait** : actions immédiates et rotations.

**Vérifié** : contrôles effectués et résultats.

**Reste** : actions à faire, échéances.
```

---

## 11. Prévention : les douze gestes

1. **Mots de passe uniques** pour alwaysdata, MySQL, boîte courriel, `/admin`
   et GitHub, conservés dans un gestionnaire de mots de passe.
2. **2FA sur alwaysdata et GitHub**. C'est le geste le plus rentable.
3. **Une seule clé SSH par usage**, retirée du panneau dès qu'un appareil est
   perdu ou suspect.
4. **`.env` et `.deploy/` jamais dans Git.** Vérifier `git status` avant chaque
   commit.
5. **Permissions `600`** sur `~/ivoirepedia/backend/.env` et les fichiers
   sensibles du compte.
6. **Tâche planifiée du panneau** : `php artisan schedule:run` chaque minute
   (`DEPLOIEMENT.md` §3) pour que sauvegarde et contrôles ne dépendent plus
   des visites.
7. **Copie hors-site** : ouvrir un disque compatible S3 et renseigner
   `BACKUP_OFFSITE_*` (`DEPLOIEMENT.md` §8.5) ; vérifier avec
   `php artisan backup:offsite --check`.
8. **Tester une restauration** dans `ivoirepedia_dev` après chaque changement
   important du dispositif.
9. **Lire la carte « À traiter »** du tableau de bord `/admin` à chaque
   connexion.
10. **Se déconnecter** de `/admin` sur les appareils partagés et vider les
    sessions en cas de doute.
11. **Sauvegarder les codes de secours 2FA** hors ligne.
12. **Relire ce protocole** et la revue `SECURITE.md` une fois par trimestre.

**État au 18 décembre 2026** (après l'incident alwaysdata du 15 décembre) :
`APP_KEY` renouvelée, sessions vidées, nouvelle clé SSH active, permissions
`.env` en `600`. Restent ouverts : changement des mots de passe et 2FA par le
responsable, retrait de l'ancienne clé publique dans le panneau, création de la
tâche planifiée, copie hors-site.

---

## Annexe A — Fiche de suivi d'incident

Copier ce tableau dans le dossier de preuves et le remplir au fil de l'eau.

| Date | Heure | Action ou constat | Résultat / preuve |
|---|---|---|---|
| | | | |
| | | | |
| | | | |

Ligne d'en-tête à remplir :

- Date de prise de connaissance :
- Source de l'alerte (courriel, lecteur, hébergeur, contrôle) :
- Niveau de gravité (P1 à P4) :
- Fiche suivie (§4.x) :
- Personnes contactées :
- Heure de fin de l'incident :
- Points restant ouverts :

---

## Annexe B — Mémo de commandes

Depuis la racine du dépôt :

```bash
# Connexion SSH
ssh -i .deploy/ivoirepedia_ed25519 -o IdentitiesOnly=yes ivoirepedia@ssh-ivoirepedia.alwaysdata.net

# Santé du site
curl -sS https://ivoirepedia.alwaysdata.net/api/v1/health
curl -sS -o /dev/null -w "%{http_code}\n" https://ivoirepedia.alwaysdata.net/

# État du dépôt
git status --short && git log --oneline -5

# Sauvegarde + rapatriement
python tools/backup_db.py backup
python tools/backup_db.py counts --database ivoirepedia_prod
```

Sur le serveur, dans `~/ivoirepedia/backend` :

```bash
# Sessions
php artisan tinker --execute='echo DB::table("sessions")->delete();'

# Rotation de la clé Laravel
php artisan key:generate --force
php artisan optimize:clear && php artisan config:cache

# Sauvegarde et copie hors-site
php artisan backup:run --database ivoirepedia_prod
php artisan backup:offsite --check

# Tâches et contrôles
php artisan schedule:list
php artisan articles:check-sources --show

# Dépendances
composer audit --locked
```

---

## Annexe C — Glossaire

| Mot | Définition simple |
|---|---|
| **2FA** | Double authentification : en plus du mot de passe, un code à usage unique. |
| **`APP_KEY`** | Clé secrète de Laravel : elle protège les cookies et les sessions. |
| **Dump** | Copie complète de la base de données dans un fichier. |
| **Hachage** | Transformation irréversible d'un mot de passe ou d'un jeton ; on ne peut pas remonter au texte d'origine. |
| **Jeton porteur** | Mot de passe technique pour l'API, envoyé à chaque requête. |
| **Rotation** | Remplacement d'un secret par un nouveau. |
| **Session** | Connexion ouverte au panneau `/admin`, stockée dans la table `sessions`. |
| **`sendmail`** | Programme du serveur qui envoie les courriels du site, sans mot de passe externe. |
