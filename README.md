# TP 03 — Chat commun

**Notion :** messages persistants en MySQL et actualisation périodique avec `fetch`, sans WebSocket.

## Fonctionnalités et fichiers

`index.php` fournit l’interface de messagerie. `chat.js` envoie et actualise sans effacer le texte en cours. `api.php` valide, enregistre et renvoie les 50 derniers messages. `common.php` fournit PDO, CSRF et session propre au TP. `database.sql` crée la base `tp03_chat` et la table `messages`. `assets/style.css` contient le style responsive.

## Lancer

1. Placer cette branche dans `C:\xampp\htdocs\tp-php-mysql`, démarrer Apache et MySQL.
2. Importer `database.sql` avec phpMyAdmin.
3. Copier `config.example.php` en `config.php` et adapter les paramètres.
4. Ouvrir `http://localhost/tp-php-mysql/`.

## Démonstration

Ouvrir le TP dans deux fenêtres, saisir deux pseudonymes, puis envoyer un message depuis chacune. Les messages apparaissent dans les deux fenêtres sous environ trois secondes, sans rechargement. Le bouton **Actualiser** fonctionne également. Faire défiler vers les anciens messages : l’actualisation conserve la position. Le texte en rédaction reste dans le champ.

**Saisie valide :** message enregistré et affiché avec pseudo et heure. **Saisie invalide :** erreur pour pseudo hors de 2 à 30 caractères ou message vide / de plus de 1 000 caractères. Le HTML saisi est affiché comme texte. Une panne réseau affiche une erreur lisible.
