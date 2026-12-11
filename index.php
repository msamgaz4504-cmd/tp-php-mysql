<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/storage.php';
start_tp_session('PHP_LAB_UPLOAD');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    try {
        if (($_POST['action'] ?? '') === 'delete') {
            $id = is_string($_POST['id'] ?? null) ? $_POST['id'] : '';
            if (!preg_match('/^[a-f0-9]{32}$/', $id)) throw new RuntimeException('Identifiant invalide.');
            $handle = records_open(LOCK_EX);
            try {
                $records = records_read($handle);
                $found = false;
                foreach ($records as $key => $record) {
                    if (($record['id'] ?? '') !== $id) continue;
                    $path = stored_path($record);
                    if ($path === null || (is_file($path) && !unlink($path))) throw new RuntimeException('Suppression du fichier impossible.');
                    unset($records[$key]);
                    records_write($handle, array_values($records));
                    $found = true;
                    break;
                }
                if (!$found) throw new RuntimeException('Fichier introuvable.');
            } finally { records_close($handle); }
            $_SESSION['flash'] = 'Fichier supprimé.';
            redirect_to('index.php');
        }
        if (($_POST['action'] ?? '') !== 'upload') throw new RuntimeException('Action inconnue.');
        $file = $_FILES['file'] ?? null;
        if (!is_array($file) || !is_int($file['error'] ?? null)) throw new RuntimeException('Sélectionnez un fichier.');
        if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException(match ($file['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la limite configurée dans PHP.',
            UPLOAD_ERR_NO_FILE => 'Sélectionnez un fichier.',
            default => 'Le téléversement a échoué. Réessayez.',
        });
        if (!is_int($file['size']) || $file['size'] < 1 || $file['size'] > 2 * 1024 * 1024) throw new RuntimeException('Le fichier doit peser au plus 2 Mio.');
        $original = basename(str_replace('\\', '/', (string)$file['name']));
        if ($original === '' || mb_strlen($original) > 255) throw new RuntimeException('Nom de fichier invalide.');
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];
        if (!isset($allowed[$ext])) throw new RuntimeException('Format interdit : utilisez JPEG, PNG ou PDF.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if ($mime !== $allowed[$ext]) throw new RuntimeException('Le contenu du fichier ne correspond pas à son extension.');
        $id = bin2hex(random_bytes(16));
        $path = STORE_DIR . '/' . $id . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $path)) throw new RuntimeException('Impossible d’enregistrer le fichier.');
        try {
            $handle = records_open(LOCK_EX);
            try {
                $records = records_read($handle);
                $records[] = ['id' => $id, 'name' => $original, 'ext' => $ext, 'mime' => $mime, 'size' => $file['size'], 'date' => date('Y-m-d H:i:s')];
                records_write($handle, $records);
            } finally { records_close($handle); }
        } catch (Throwable $e) { unlink($path); throw $e; }
        $_SESSION['flash'] = 'Fichier ajouté.';
        redirect_to('index.php');
    } catch (Throwable $e) { $error = $e instanceof RuntimeException ? $e->getMessage() : 'Opération impossible. Vérifiez les droits du dossier storage.'; }
}
$records = [];
try { $handle = records_open(LOCK_SH); try { $records = array_reverse(records_read($handle)); } finally { records_close($handle); } }
catch (Throwable $e) { $error = 'Impossible de lire la liste des fichiers. Vérifiez les droits de storage.'; }
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
page_start('Gestion des fichiers', 'Téléverser, consulter et supprimer des images et PDF de 2 Mio maximum.', 6);
if ($flash): ?><div class="notice success" role="status"><?= h($flash) ?></div><?php endif; ?>
<?php if ($error): ?><div class="notice error" role="alert"><?= h($error) ?></div><?php endif; ?>
<div class="split"><section class="panel"><div class="panel-head"><div><h2>Envoyer un fichier</h2><p>JPEG, PNG ou PDF · 2 Mio maximum</p></div></div><div class="panel-body"><form method="post" action="index.php" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="upload"><div id="drop-zone" class="upload-zone"><span class="field-label">Glissez un fichier ici ou</span><input class="visually-hidden" id="file" type="file" name="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required><label class="btn btn-secondary file-picker" for="file">Parcourir les fichiers</label><p id="selected">Aucun fichier sélectionné</p></div><div class="form-actions"><button class="btn btn-primary">Téléverser</button></div></form></div></section>
<aside class="panel side-note"><h2>Fichiers autorisés</h2><p>Le serveur vérifie la taille, l’extension et le type réel du contenu. Les fichiers sont renommés avant stockage.</p><p>Le dossier de stockage est bloqué à l’accès HTTP direct par Apache ; seul le script de consultation sert un fichier identifié.</p></aside></div>
<section class="panel" style="margin-top:20px"><div class="panel-head"><h2>Fichiers envoyés</h2><span class="subtle"><?= count($records) ?> fichier(s)</span></div>
<?php if (!$records): ?><div class="empty"><h3>Aucun fichier pour le moment</h3><p>Choisissez une image ou un PDF pour alimenter cette liste.</p></div><?php else: ?><ul class="file-list"><?php foreach ($records as $record): ?><li class="file-row"><?php if (str_starts_with($record['mime'], 'image/')): ?><img class="file-preview" src="file.php?id=<?= h($record['id']) ?>&amp;view=1" alt="Miniature de <?= h($record['name']) ?>"><?php else: ?><span class="file-preview" aria-hidden="true">PDF</span><?php endif; ?><div class="file-details"><strong><?= h($record['name']) ?></strong><small><?= h(number_format($record['size'] / 1024, 1, ',', ' ')) ?> Kio · <?= h($record['date']) ?></small></div><div class="file-actions"><a class="btn btn-secondary" href="file.php?id=<?= h($record['id']) ?>">Télécharger</a><form method="post" action="index.php" onsubmit="return confirm('Supprimer ce fichier ?');"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= h($record['id']) ?>"><button class="btn btn-danger">Supprimer</button></form></div></li><?php endforeach; ?></ul><?php endif; ?></section>
<script>const zone=document.getElementById('drop-zone'),input=document.getElementById('file'),selected=document.getElementById('selected');input.addEventListener('change',()=>selected.textContent=input.files[0]?`${input.files[0].name} · ${(input.files[0].size/1024).toFixed(1)} Kio`:'Aucun fichier sélectionné');['dragenter','dragover'].forEach(type=>zone.addEventListener(type,event=>{event.preventDefault();zone.classList.add('dragover')}));['dragleave','drop'].forEach(type=>zone.addEventListener(type,event=>{event.preventDefault();zone.classList.remove('dragover')}));zone.addEventListener('drop',event=>{if(event.dataTransfer.files.length){input.files=event.dataTransfer.files;input.dispatchEvent(new Event('change'))}});</script>
<?php page_end();
