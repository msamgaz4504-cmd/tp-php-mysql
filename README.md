# TP 01 — CRUD : gestion des étudiants

**Notion :** les quatre opérations CRUD (créer, lire, modifier, supprimer), avec PDO et requêtes préparées.

## Fonctionnalités et fichiers

`index.php` affiche la liste, recherche par nom ou e-mail, ajoute, modifie et supprime après confirmation. `common.php` fournit la session, le jeton CSRF, l’échappement HTML et la connexion PDO. `assets/style.css` contient l’interface responsive. `database.sql` crée `tp01_crud`, la table `etudiants` et trois étudiants fictifs. `config.example.php` donne les paramètres de connexion.

## Lancer

1. Placer cette branche dans `C:\xampp\htdocs\tp-php-mysql` et démarrer Apache et MySQL dans XAMPP.
2. Dans phpMyAdmin, importer `database.sql`.
3. Copier `config.example.php` en `config.php` et adapter hôte, port, base, utilisateur et mot de passe.
4. Ouvrir `http://localhost/tp-php-mysql/`.

## Démonstration

Ajouter « Sara Karim » avec `sara@example.com` et la filière « Informatique » ; vérifier sa présence, modifier sa filière, la rechercher par nom ou e-mail, puis la supprimer avec le bouton de sa ligne. Les changements persistent après actualisation. Une recherche sans correspondance affiche un état vide.

**Saisie valide :** retour à la liste avec message de succès. **Saisie invalide :** erreur sous le champ concerné, notamment pour un e-mail mal formé ou déjà utilisé. Conserver son e-mail lors d’une modification est autorisé. Les suppressions utilisent POST et un jeton CSRF.
