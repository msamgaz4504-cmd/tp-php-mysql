# TP 05 — Session et authentification

**Notion :** authentification avec `password_verify` et protection d’une page par session.

## Fonctionnalités et fichiers

`index.php` est la connexion, `member.php` l’espace protégé, `logout.php` la déconnexion POST. `common.php` fournit PDO, CSRF et les paramètres du cookie de session. `database.sql` crée `tp05_session`, la table `utilisateurs` et un compte fictif avec hash du mot de passe. `assets/style.css` fournit l’interface.

## Lancer

1. Placer cette branche dans `C:\xampp\htdocs\tp-php-mysql`, démarrer Apache et MySQL.
2. Importer `database.sql` avec phpMyAdmin.
3. Copier `config.example.php` en `config.php` et adapter les paramètres.
4. Ouvrir `http://localhost/tp-php-mysql/`.

Compte : `demo@example.com` / `Demo1234!`.

## Démonstration

Ouvrir directement `member.php` avant la connexion : redirection. Essayer un mauvais mot de passe : message générique. Se connecter avec le compte fictif : nom et e-mail s’affichent depuis la base. Se déconnecter, puis réessayer `member.php` : redirection vers la connexion. Les pages privées demandent au navigateur de ne pas les mettre en cache.

**Saisie valide :** accès membre avec identifiant de session régénéré. **Saisie invalide :** message « E-mail ou mot de passe incorrect. » sans divulguer quel champ est erroné.
