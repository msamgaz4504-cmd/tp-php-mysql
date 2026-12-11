# TP 02 — CAPTCHA pédagogique

**Notion :** génération d’un défi côté serveur et contrôle de sa réponse en session.

## Fonctionnalités et fichiers

`index.php` présente le nom, l’e-mail, une addition de deux nombres de 1 à 9, le renouvellement et la validation. `common.php` gère une session propre au TP, le CSRF et l’échappement. `assets/style.css` contient le style responsive. Aucun MySQL ni e-mail réel n’est utilisé.

## Lancer

Placer cette branche dans `C:\xampp\htdocs\tp-php-mysql`, démarrer Apache, puis ouvrir `http://localhost/tp-php-mysql/`. L’extension `mbstring` doit être active.

## Démonstration

Saisir un nom et un e-mail, puis cliquer sur **Renouveler** : le calcul change et les deux champs restent renseignés. Envoyer une mauvaise réponse, puis la bonne réponse du nouveau calcul.

**Saisie valide :** message de succès et nouveau défi. **Saisie invalide :** erreur proche de la réponse ou des champs, et nouveau défi. La réponse attendue reste dans la session PHP ; elle n’est pas exposée au navigateur.
