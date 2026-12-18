# IVOIREPEDIA — Protocole de réponse en cas de cyberattaque

> **Objet :** ce qu'il faut faire, dans l'ordre, selon la nature de l'attaque.
> Ce document s'adresse au responsable du projet, qui exploite seul le compte
> alwaysdata et le panneau `/admin`.
>
> **Version :** 1.0 · **Dernière mise à jour :** 18 décembre 2026
>
> **Liens :** [`SECURITE.md`](SECURITE.md), [`DEPLOIEMENT.md`](DEPLOIEMENT.md),
> [`SUIVI_DEVELOPPEMENT.md`](SUIVI_DEVELOPPEMENT.md).

---

## 1. À quoi sert ce document

Une attaque peut venir de partout : hébergeur, mot de passe volé, clé SSH
exposée, fichier malveillant, courriel frauduleux, ordinateur perdu. Le bon
réflexe change selon la nature de l'incident. Ce document donne une fiche par
situation.

**Principe de base : on ne répare pas avant d'avoir constaté.** Une action
rapide mais aveugle efface souvent les preuves et laisse l'attaquant revenir.

---

## 2. Les quatre règles d'or

1. **Ne pas paniquer et ne rien supprimer.** Les journaux, les fichiers et les
   messages reçus sont des preuves. On les copie avant de toucher au serveur.
2. **Couper l'accès de l'attaquant d'abord.** Changer le mot de passe ou la clé
   concernée avant de nettoyer le contenu.
3. **Un secret exposé est un secret perdu.** On le remplace, même si l'on pense
   qu'il n'a pas servi.
4. **Ne jamais écrire un mot de passe ou une clé dans un chat, un ticket ou un
   courriel.** On le change directement dans le panneau ou le `.env`.

**Noter chaque étape** avec l'heure, la date et ce qui a été fait. Ce carnet
servira pour le journal, pour l'hébergeur et, si besoin, pour les autorités.

---

## 3. Les 30 premières minutes

| Ordre | Action | Pourquoi |
|---|---|---|
| 1 | **Constater** : que voit-on ? site modifié, connexion refusée, courriel envoyé par l'hébergeur, fichier inconnu, compte supprimé ? | La fiche à suivre dépend de la nature. |
| 2 | **Préserver** : copier les journaux, captures d'écran, courriels reçus, sortie de `git status` sur le serveur, liste des fichiers récents. | Une preuve effacée ne revient pas. |
| 3 | **Isoler** : changer le mot de passe ou la clé concernée (voir §4 et §5). | On coupe l'accès sans attendre. |
| 4 | **Mesurer l'étendue** : compte `/admin`, jetons API, sessions, articles modifiés, fichiers du site, autres comptes. | On ne répare que ce qui est touché. |
| 5 | **Informer** : hébergeur, et autorités si des données personnelles sont concernées (§4.13, §7). | Les délais de déclaration courent vite. |

Après ces cinq étapes, passer à la fiche correspondante, puis à la remise en
ligne (§6) et au bilan (§8).

---

## 4. Fiches par nature d'attaque

### 4.1 Compte d'hébergement ou serveur compromis

**Signes** : courriel de l'hébergeur annonçant un incident, connexion SSH
refusée, fichiers modifiés sans intervention, nouveau compte inconnu, site
modifié, sauvegardes anormales. C'est le cas de l'incident alwaysdata du
15 décembre 2026 (voir `SECURITE.md` §5).

**À faire, dans l'ordre :**

1. Changer le mot de passe du compte alwaysdata et activer la double
   authentification (2FA).
2. Changer le mot de passe MySQL de `ivoirepedia_app`, puis reporter la valeur
   dans `~/ivoirepedia/backend/.env` et dans `backend/.env` local.
3. Changer le mot de passe de la boîte `ivoirepedia@alwaysdata.net`.
4. Remplacer la clé SSH : nouvelle paire dans `.deploy/`, ajout de la clé
   publique dans le panneau, test, retrait de l'ancienne clé publique.
5. Renouveler `APP_KEY` sur le serveur
   (`php artisan key:generate --force`), vider la table `sessions`, reconstruire
   le cache (`php artisan optimize:clear && php artisan config:cache`).
6. Changer le mot de passe du compte `ADMIN` sur `/admin`.
7. Lire les journaux d'accès et les journaux de l'hébergeur s'ils sont
   disponibles ; demander à l'hébergeur la fenêtre exacte de l'intrusion.
8. Vérifier le contenu : comptes, jetons API, articles publiés, fichiers du
   site. Comparer le serveur au dépôt Git.

**Points de contrôle IVOIREPEDIA** :

- comptes : `users` (un seul `ADMIN` en production) ;
- jetons API : table `api_tokens`, hachés en SHA-256, jamais relisibles ;
- sessions : table `sessions` ; la rotation d'`APP_KEY` les invalide toutes ;
- fichiers suivis : `git status` et `git log` dans `~/ivoirepedia` ;
- santé : `curl https://ivoirepedia.alwaysdata.net/api/v1/health` → `200`.

**Ne pas** : supprimer le compte ou les sauvegardes, réinstaller avant d'avoir
copié les preuves.

---

### 4.2 Compte `/admin` compromis ou suspect

**Signes** : article modifié ou supprimé sans souvenir, nouveau compte,
changement de rôle, message de contact anormal, journal des comptes montrant
une action inconnue.

**À faire :**

1. Changer immédiatement le mot de passe du compte concerné.
2. Vider la table `sessions` pour déconnecter toutes les sessions :
   `php artisan tinker --execute='DB::table("sessions")->delete();'`
   (sur le serveur).
3. Lire le **journal des comptes** dans `/admin` : rôle, suspension,
   réactivation, auteur et date de chaque action.
4. Vérifier les comptes (`users`) : rôle, adresse de courriel, date de création.
   Suspendre tout compte inconnu.
5. Parcourir les articles modifiés récemment et leurs versions
   (`article_versions`) ; restaurer ou dépublier ce qui a été altéré.
6. Vérifier les jetons API (`api_tokens`) et supprimer ceux qui ne sont pas
   connus (en production : aucun au 18 décembre 2026).
7. Vérifier les messages de contact et les courriels envoyés depuis la boîte
   `ivoirepedia@alwaysdata.net`.

**Si le compte `ADMIN` est le seul compte** : ne pas le supprimer avant d'avoir
un autre administrateur, sinon le panneau devient inaccessible.

---

### 4.3 Secret exposé (clé SSH, `.env`, `APP_KEY`, mot de passe MySQL)

**Signes** : fichier `.env` copié ou publié, clé privée dans un dépôt ou un
message, capture d'écran montrant un mot de passe, dépôt Git rendu public par
erreur, courriel de l'hébergeur annonçant une fuite de secrets.

**Un secret exposé se remplace, sans exception.** Voir le tableau de rotation
au §5.

**À faire :**

1. Identifier précisément quel secret a fuité et pendant combien de temps.
2. Remplacer ce secret (et lui seul d'abord, puis les autres si le doute
   persiste).
3. Vérifier les conséquences propres au secret :
   - clé SSH → retirer l'ancienne clé publique dans le panneau, vérifier les
     fichiers récents et les sauvegardes ;
   - `APP_KEY` → vider `sessions` et prévenir que tout le monde est déconnecté ;
   - mot de passe MySQL → vérifier les données, changer le mot de passe ;
   - mot de passe `/admin` → lire le journal des comptes et les versions
     d'articles ;
   - jeton API → supprimer la ligne dans `api_tokens`.
4. Vérifier que le secret n'est pas resté dans Git : `.env` et `.deploy/` sont
   ignorés, et aucun secret n'est présent dans l'historique au 18 décembre 2026.
   Ne jamais forcer l'ajout d'un `.env` dans le dépôt.
5. Noter la date de rotation.

---

### 4.4 Site défiguré ou contenu malveillant publié

**Signes** : page d'accueil remplacée, article ajouté ou modifié sans
validation, texte injurieux ou publicitaire, lien vers un site inconnu.

**À faire :**

1. Dépublier ou masquer l'article, ou restaurer la version saine depuis
   l'historique des versions (`article_versions`).
2. Vérifier les articles récemment publiés et les comptes qui ont agi.
3. Si le contenu a été injecté dans les fichiers du site : comparer le serveur
   au dépôt (`git status`, `git diff`) et remettre les fichiers du dépôt.
4. Si rien n'explique la modification : considérer que le serveur est compromis
   et suivre la fiche §4.1.
5. Conserver une capture d'écran du contenu malveillant avant de l'effacer.

---

### 4.5 Fuite ou perte de base de données

**Signes** : base inaccessible, tables vidées, données publiées ailleurs,
erreur SQL à répétition, sauvegardes manquantes ou trop anciennes.

**À faire :**

1. Changer le mot de passe MySQL (`ivoirepedia_app`) et vérifier les droits.
2. Identifier la dernière sauvegarde saine dans `~/backups/` (dump SQL et
   archive des médias, écrits par `backup:run`) et dans les sauvegardes de
   l'hébergeur (`~/admin/backup`, trois jours sur cette offre).
3. Tester la restauration dans la base de développement locale
   (`ivoirepedia_dev`, SQLite), jamais directement en production.
4. Restaurer ensuite en production, puis vider le cache et vérifier
   `/api/v1/health` et l'accueil.
5. Si des données personnelles (comptes lecteurs, messages de contact) sont
   concernées, appliquer la fiche §4.13.
6. Rendre la copie hors-site obligatoire après l'incident : `backup:offsite`
   existe mais n'est pas configuré au 18 décembre 2026.

**Rappel** : la sauvegarde quotidienne part au premier trafic du jour
(`TriggerDailyBackup`) tant que la tâche planifiée du panneau n'existe pas. Un
jour sans visite est un jour sans sauvegarde.

---

### 4.6 Fichier suspect ou code modifié sur le serveur

**Signes** : fichier inconnu dans `backend/public/`, `index.php` ou route
modifiée, `git status` montre des fichiers suivis modifiés, processus ou
requêtes anormales dans les journaux.

**À faire :**

1. Copier le fichier suspect et les journaux (`storage/logs/`) avant de les
   supprimer.
2. Comparer le serveur au dépôt Git et remettre les fichiers suivis à l'état du
   dépôt (`git fetch && git reset --hard origin/main`, après avoir copié les
   preuves).
3. Chercher l'origine : faille de dépendance (`composer audit --locked`),
   compte `/admin` compromis, clé SSH exposée, injection via un formulaire.
4. Si l'origine n'est pas identifiée, suivre la fiche §4.1 (rotation complète).
5. Vérifier que les fichiers de build Flutter non suivis dans `backend/public/`
   sont bien ceux du déploiement habituel.

---

### 4.7 Courriel frauduleux ou usurpation d'identité

**Signes** : courriel qui semble venir d'IVOIREPEDIA mais demande un mot de
passe, un paiement ou un clic, faux compte sur un réseau social, message de
contact menaçant.

**À faire :**

1. Ne pas cliquer sur les liens et ne pas répondre. Copier l'en-tête complet du
   courriel.
2. Si le message vient de la boîte `ivoirepedia@alwaysdata.net`, suivre la fiche
   §4.2 : la boîte est peut-être compromise.
3. Signaler le message à l'hébergeur ou au service utilisé (Mailjet n'est pas
   configuré au 18 décembre 2026).
4. Prévenir les lecteurs si l'usurpation est large (message sur le site ou sur
   les réseaux du projet).
5. Vérifier les messages de contact reçus dans `/admin`.

---

### 4.8 Site saturé ou indisponible (déni de service)

**Signes** : site très lent, erreurs 500 ou 503, trafic anormal, compte
d'hébergement suspendu pour dépassement.

**À faire :**

1. Vérifier `curl https://ivoirepedia.alwaysdata.net/api/v1/health` et
   l'accueil.
2. Lire les journaux d'accès et contacter le support alwaysdata.
3. Les limites de débit existent déjà sur la connexion et l'inscription
   (`throttle`), et la route `GET /api/v1/coverage` est en cache une heure :
   ne pas les désactiver.
4. Si le trafic vient d'un seul pays ou d'une seule adresse, demander le
   blocage à l'hébergeur.
5. Après le retour à la normale, vérifier qu'aucun compte ni fichier n'a été
   ajouté.

---

### 4.9 Compte GitHub compromis

**Signes** : commit inconnu, branche supprimée, clé de déploiement ajoutée,
alerte de connexion, site publié modifié depuis GitHub.

**À faire :**

1. Changer le mot de passe GitHub et activer la double authentification.
2. Révoquer les clés SSH et jetons d'accès (Personal Access Tokens) inconnus.
3. Lire l'historique des commits et restaurer l'état sain
   (`git log`, `git reflog` local, puis `git push --force-with-lease` si
   nécessaire, avec accord du responsable).
4. Vérifier les workflows GitHub Actions et `.github/dependabot.yml`.
5. Si le dépôt a été rendu public : vérifier qu'aucun secret n'y figure
   (`.env`, `.deploy/` sont ignorés ; l'historique a été contrôlé le
   18 décembre 2026).

---

### 4.10 Ordinateur ou téléphone volé ou perdu

**Signes** : appareil disparu, session ouverte dessus, clé SSH ou `.env`
présents sur le disque.

**À faire :**

1. Retirer la clé publique SSH de l'appareil dans le panneau alwaysdata, puis
   générer une nouvelle paire si l'appareil détenait `.deploy/ivoirepedia_ed25519`.
2. Changer les mots de passe enregistrés sur l'appareil : alwaysdata, MySQL,
   boîte courriel, `/admin`, GitHub.
3. Si `backend/.env` ou `.deploy/env.production` était sur l'appareil : suivre
   la fiche §4.3 et remplacer `APP_KEY`, `DB_PASSWORD` et les clés concernées.
4. Vider les sessions si `APP_KEY` a été remplacée.
5. Vérifier les journaux de connexion des services concernés.

---

### 4.11 Compte lecteur piraté, spam ou menaces

**Signes** : contributions hors sujet, messages de contact menaçants, compte
qui publie du spam, tentatives de connexion répétées.

**À faire :**

1. Suspendre le compte depuis `/admin` (le journal des comptes garde la trace).
2. Supprimer ou dépublier le contenu produit.
3. Vérifier que le compte n'a pas changé un article ou un rôle.
4. Conserver les messages menaçants ; si la menace est grave, prévenir les
   autorités compétentes.
5. Si le compte est un compte `ADMIN`, appliquer la fiche §4.2.

---

### 4.12 Rançongiciel

**Signes** : fichiers chiffrés ou renommés, message de rançon, accès refusé,
demande de paiement.

**À faire :**

1. **Déconnecter l'ordinateur ou le serveur touché du réseau** sans l'éteindre
   (on préserve la mémoire et les preuves).
2. Ne rien payer et ne pas réinitialiser le système avant d'avoir copié les
   journaux si c'est possible.
3. Prévenir l'hébergeur alwaysdata et le support de l'appareil.
4. Restaurer depuis une sauvegarde saine, après avoir vérifié qu'elle ne
   contient pas le rançongiciel.
5. Déposer plainte et contacter les autorités (§7). Conserver tous les messages
   de rançon.

---

### 4.13 Données personnelles exposées

**Signes** : liste de comptes, adresses de courriel, messages de contact ou
données de lecteurs publiés ou perdus ; ou fuite annoncée par l'hébergeur

**À faire :**

1. Constater quelles données sont concernées et combien de personnes (en
   production au 18 décembre 2026 : un seul compte `ADMIN`, aucun jeton API,
   aucun jeton de vérification).
2. Sécuriser l'accès (fiches §4.1 à §4.5 selon la cause).
3. Demander un avis juridique sur les obligations de notification. En France,
   l'autorité de contrôle est la CNIL (déclaration sous 72 heures en cas de
   violation de données personnelles) ; en Côte d'Ivoire, c'est l'ARTCI (loi
   n° 2013-450). L'obligation dépend des personnes concernées et du risque.
4. Documenter l'incident, même s'il n'y a pas de notification à faire : nature,
   données, dates, mesures.
5. Si des faits pénalement répréhensibles sont constatés, déposer plainte.

---

## 5. Tableau de rotation des secrets

| Secret | Où le changer | Conséquence |
|---|---|---|
| Mot de passe du compte alwaysdata | Panneau alwaysdata + 2FA | Toutes les sessions du panneau sont fermées. |
| Mot de passe MySQL `ivoirepedia_app` | Panneau > Bases de données, puis `~/ivoirepedia/backend/.env` et `backend/.env` local | Reconstruire le cache (`php artisan optimize:clear && php artisan config:cache`). |
| Mot de passe de la boîte `ivoirepedia@alwaysdata.net` | Panneau > Courriels | Vérifier les courriels envoyés et le carnet d'adresses. |
| Clé SSH de déploiement | Nouvelle paire dans `.deploy/`, clé publique dans le panneau, retrait de l'ancienne | Tester la connexion avant de supprimer l'ancienne. |
| `APP_KEY` | `php artisan key:generate --force` sur le serveur | Toutes les sessions `/admin` sont déconnectées ; aucune donnée chiffrée dans le code, donc pas de perte. |
| Mot de passe `/admin` | `/admin` | Lire le journal des comptes et les versions d'articles. |
| Jeton API | Supprimer la ligne dans `api_tokens` | L'application cliente perd l'accès ; les jetons sont hachés, on ne peut pas les relire. |
| Clé Mailjet / seau S3 | Panneau du service, puis `.env` | Non configurés au 18 décembre 2026 : rien à renouveler aujourd'hui. |

Après chaque rotation : reconstruire le cache, vérifier `/api/v1/health` (200) et
l'accueil (200), puis noter la date dans le journal.

---

## 6. Remettre le site en ligne proprement

1. **Vérifier le dépôt** : local et GitHub au même commit, `git status` propre.
2. **Déployer depuis le dépôt** (jamais depuis une copie douteuse du serveur) :
   `git pull`, `composer install --no-dev --optimize-autoloader`, migrations si
   besoin, puis `php artisan optimize:clear` et les caches.
3. **Vérifier** : `/api/v1/health` → 200, accueil → 200, une page d'article,
   `/admin/connexion`.
4. **Surveiller trois jours** : journaux, fichiers modifiés, nouveaux comptes,
   sessions, jetons API.
5. **Consigner** l'incident et la remise en ligne dans
   `docs/SUIVI_DEVELOPPEMENT.md` ; mettre à jour `docs/SECURITE.md` si l'état
   de sécurité change.

---

## 7. Qui contacter

| Situation | Contact |
|---|---|
| Incident sur le serveur, l'hébergement, la base, les sauvegardes | Support alwaysdata depuis le panneau |
| Incident sur le dépôt GitHub | Support GitHub |
| Courriel frauduleux utilisant le nom du projet | Hébergeur du courriel, service concerné, lecteurs |
| Atteinte aux données personnelles | Autorité de contrôle (CNIL en France, ARTCI en Côte d'Ivoire) et avis juridique |
| Faits pénalement répréhensibles (menaces, rançongiciel, intrusion) | Autorités de police ou de gendarmerie, plainte |
| Aide générale en France | Cybermalveillance.gouv.fr |

**À garder hors ligne** (papier ou gestionnaire de mots de passe) : identifiants
du panneau alwaysdata, codes de secours 2FA, identifiants GitHub, contact du
support alwaysdata. Un carnet papier reste lisible même si le serveur est hors
service.

---

## 8. Après l'incident

- Rédiger une entrée datée dans `docs/SUIVI_DEVELOPPEMENT.md` : nature, heure de
  début et de fin, ce qui a été constaté, les actions faites et restantes.
- Mettre à jour `docs/SECURITE.md` si une mesure ou un écart change.
- Tirer les leçons : quel secret a fuité, par où, quel contrôle l'a détecté (ou
  ne l'a pas détecté).
- Fermer les points ouverts : mots de passe changés, 2FA activée, ancienne clé
  SSH retirée, sauvegarde hors-site activée, tâche planifiée du panneau créée.

**État au 18 décembre 2026** (après l'incident alwaysdata du 15 décembre) :
`APP_KEY` renouvelée, sessions vidées, nouvelle clé SSH active, permissions
`.env` en `600`. Restent ouverts : changement des mots de passe et 2FA par le
responsable, retrait de l'ancienne clé publique, sauvegarde hors-site.

---

## 9. Ce qu'il ne faut jamais faire

- **Ne pas supprimer les journaux** ni les courriels d'alerte.
- **Ne pas éteindre brutalement** un serveur suspect : le déconnecter d'abord.
- **Ne pas payer de rançon.**
- **Ne pas publier les détails techniques** avant d'avoir sécurisé les accès.
- **Ne pas réutiliser** un mot de passe déjà utilisé ailleurs.
- **Ne pas envoyer de mot de passe** dans un chat, un ticket ou un courriel
  non chiffré.
- **Ne pas committer** un `.env`, une clé privée ou un fichier de sauvegarde.
- **Ne pas désactiver la CSP, le HTTPS forcé ou les limites de débit** pour
  « arranger » les choses sans corriger la cause.
