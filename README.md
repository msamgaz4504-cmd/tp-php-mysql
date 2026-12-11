# PHP Lab — six travaux pratiques PHP et MySQL

Ce dépôt pédagogique contient six applications indépendantes. La branche `main` présente le parcours ; **chaque branche `tp…` contient un seul TP à la racine**. Les branches partent toutes de `main` et ne sont pas fusionnées entre elles.

| Branche | Notion | Objectif |
| --- | --- | --- |
| [`tp01-crud`](../../tree/tp01-crud) | CRUD | Gérer des étudiants avec PDO et une recherche. |
| [`tp02-captcha`](../../tree/tp02-captcha) | CAPTCHA | Vérifier un calcul aléatoire conservé en session. |
| [`tp03-chat`](../../tree/tp03-chat) | Chat | Échanger des messages avec MySQL et `fetch`. |
| [`tp04-formulaire`](../../tree/tp04-formulaire) | Formulaire | Valider une inscription pédagogique sans créer de compte. |
| [`tp05-session`](../../tree/tp05-session) | Session | Se connecter et protéger un espace membre. |
| [`tp06-upload`](../../tree/tp06-upload) | Upload | Téléverser et gérer des fichiers validés côté PHP. |

## Prérequis

- Windows avec XAMPP (Apache, PHP 8.2 ou plus récent, MySQL 8 ou MariaDB de XAMPP).
- Extensions PHP `pdo_mysql`, `mbstring` et `fileinfo` activées ; `session` et `json` sont utilisées.
- Un navigateur récent. Aucun Composer, Node.js, framework ou service externe n’est nécessaire.

## Installation dans XAMPP

1. Cloner le dépôt, puis choisir **une seule branche** : `git switch tp01-crud` (remplacer le nom selon le TP).
2. Placer le dossier du dépôt dans `C:\xampp\htdocs\tp-php-mysql`. Si le clone est ailleurs, le copier dans `htdocs` ou configurer un hôte virtuel Apache.
3. Dans le panneau XAMPP, démarrer Apache et MySQL.
4. Pour `tp01-crud`, `tp03-chat` ou `tp05-session`, ouvrir `http://localhost/phpmyadmin/`, choisir **Importer**, puis sélectionner le `database.sql` de la branche. Chaque TP crée sa propre base : `tp01_crud`, `tp03_chat` ou `tp05_session`.
5. Pour ces trois branches, copier `config.example.php` en `config.php`, puis renseigner hôte, port, base, utilisateur et mot de passe. Sous XAMPP local par défaut, `root` a souvent un mot de passe vide ; adapter à votre installation.
6. Ouvrir `http://localhost/tp-php-mysql/` dans le navigateur. Le `README.md` de la branche donne un scénario de démonstration précis.

Pour essayer plusieurs branches simultanément, utiliser plusieurs clones ou plusieurs dossiers de travail distincts dans `htdocs`. Changer de branche dans un même dossier remplace l’application active.

## Compte de démonstration

Sur `tp05-session` : `demo@example.com` / `Demo1234!`. Le SQL stocke uniquement un hash du mot de passe.

## Dépannage

- **Page PHP affichée comme du texte / erreur 404** : vérifier qu’Apache est démarré et que le dossier est sous `htdocs`. Ouvrir l’URL `localhost`, pas le fichier avec `file://`.
- **Connexion à la base impossible** : démarrer MySQL, importer le SQL de la branche active, vérifier `config.php` et le port (souvent 3306).
- **« could not find driver »** : activer `extension=pdo_mysql` dans le `php.ini` utilisé par Apache puis le redémarrer.
- **Erreur `mb_*` ou `finfo`** : activer `mbstring` ou `fileinfo` dans `php.ini`, puis redémarrer Apache.
- **Téléversement refusé** : utiliser JPEG, PNG ou PDF de 2 Mio maximum ; vérifier aussi `upload_max_filesize` et `post_max_size` dans `php.ini`, ainsi que les droits d’écriture du dossier `storage`.
- **Session ou cookies incohérents** : utiliser toujours le même hôte (`localhost` ou `127.0.0.1`) et autoriser les cookies du navigateur.

GitHub Pages est un hébergement statique : il **n’exécute pas PHP ni MySQL**. Pour présenter ces TP en fonctionnement, utiliser XAMPP ou un hébergement PHP/MySQL approprié.
