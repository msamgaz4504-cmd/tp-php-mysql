# TP 04 — Formulaire d’inscription pédagogique

**Notion :** validation côté PHP et retour d’erreurs par champ.

## Fonctionnalités et fichiers

`index.php` contrôle le nom, l’e-mail, le mot de passe, sa confirmation et l’acceptation des conditions. Il propose l’affichage temporaire des mots de passe et un récapitulatif après succès. `common.php` gère CSRF, session distincte et échappement ; `assets/style.css` fournit l’interface. Aucun compte n’est créé et aucune base n’est nécessaire.

## Lancer

Placer cette branche dans `C:\xampp\htdocs\tp-php-mysql`, démarrer Apache et ouvrir `http://localhost/tp-php-mysql/`.

## Démonstration

Envoyer le formulaire incomplet, puis corriger les erreurs. Vérifier que nom, e-mail et case sont conservés, alors que les mots de passe sont vidés. Saisir un nom de 2 à 100 caractères, un e-mail valide, un mot de passe d’au moins 8 caractères avec lettre et chiffre, la même confirmation, puis accepter les conditions.

**Saisie valide :** confirmation et récapitulatif du nom et de l’e-mail. **Saisie invalide :** erreur sous chaque champ concerné. Les mots de passe ne sont ni affichés dans le récapitulatif, ni enregistrés, ni journalisés.
