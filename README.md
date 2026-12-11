# TP 06 — Téléversement de fichiers

**Notion :** validation d’un fichier et stockage privé avec métadonnées JSON.

## Fonctionnalités et fichiers

`index.php` reçoit les fichiers, affiche la liste et supprime après confirmation. `file.php` sert un fichier par identifiant contrôlé, pour l’aperçu des images et le téléchargement. Les images sont affichées en miniature par CSS. `storage.php` lit et modifie `storage/metadata.json` avec verrouillage. `storage/.htaccess` interdit l’accès HTTP direct au dossier sous Apache ; `.gitkeep` conserve le dossier dans Git. `common.php` gère CSRF et session distincte. `assets/style.css` contient l’interface.

Les fichiers envoyés et `metadata.json` sont ignorés par Git. Sous Apache/XAMPP, la règle `.htaccess` fonctionne si `AllowOverride` autorise les directives du dossier (configuration XAMPP usuelle). Vérifier que `storage` est accessible en écriture par Apache. Ne pas publier ce TP sous un serveur qui ignore `.htaccess` sans règle de refus équivalente.

## Lancer

Placer cette branche dans `C:\xampp\htdocs\tp-php-mysql`, démarrer Apache, vérifier l’extension `fileinfo`, puis ouvrir `http://localhost/tp-php-mysql/`. Aucun MySQL n’est nécessaire.

## Démonstration

Sélectionner ou déposer un JPEG, PNG ou PDF de 2 Mio maximum ; vérifier le nom et la taille avant envoi. Après envoi, ouvrir la miniature si c’est une image, télécharger le fichier, puis le supprimer. Essayer un `.txt`, un fichier de plus de 2 Mio et une extension qui ne correspond pas au contenu.

**Fichier valide :** il apparaît dans la liste, reste après actualisation et peut être téléchargé. **Fichier invalide :** message d’erreur, aucun fichier enregistré. Les chemins transmis par l’utilisateur ne sont jamais utilisés pour lire ou supprimer un fichier.
