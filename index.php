<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_CRUD');
$error = null;
$errors = [];
$values = ['nom' => '', 'email' => '', 'filiere' => ''];
$mode = 'list';
$id = 0;
try { $pdo = db_connect(__DIR__); }
catch (Throwable $e) { $error = 'Base indisponible. Vérifiez config.php, MySQL et l’import de database.sql.'; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = (string)($_POST['action'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
    if ($action === 'save' && isset($_POST['id']) && $_POST['id'] !== '' && !$id) $errors['nom'] = 'Identifiant invalide.';
    if ($error === null && $action === 'delete' && $id) {
        try {
            $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = $stmt->rowCount() ? 'Étudiant supprimé.' : 'Étudiant introuvable.';
            redirect_to('index.php');
        } catch (Throwable $e) { $error = 'Suppression impossible. Réessayez.'; }
    }
    if ($action === 'save') {
        $mode = $id ? 'edit' : 'create';
        foreach ($values as $key => $_) $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
        if ($values['nom'] === '' || mb_strlen($values['nom']) > 100) $errors['nom'] = 'Saisissez un nom de 1 à 100 caractères.';
        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email']) > 190) $errors['email'] = 'Saisissez une adresse e-mail valide (190 caractères maximum).';
        if ($values['filiere'] === '' || mb_strlen($values['filiere']) > 100) $errors['filiere'] = 'Saisissez une filière de 1 à 100 caractères.';
        if (!$errors && $error === null) {
            try {
                if ($id) {
                    $check = $pdo->prepare('SELECT id FROM etudiants WHERE id = ?');
                    $check->execute([$id]);
                    if (!$check->fetch()) $errors['nom'] = 'Cet étudiant n’existe plus.';
                }
                $check = $pdo->prepare('SELECT id FROM etudiants WHERE email = ? AND id <> ?');
                $check->execute([$values['email'], $id]);
                if ($check->fetch()) $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
                if (!$errors) {
                    if ($id) {
                        $stmt = $pdo->prepare('UPDATE etudiants SET nom = ?, email = ?, filiere = ? WHERE id = ?');
                        $stmt->execute([$values['nom'], $values['email'], $values['filiere'], $id]);
                    } else {
                        $stmt = $pdo->prepare('INSERT INTO etudiants (nom, email, filiere) VALUES (?, ?, ?)');
                        $stmt->execute([$values['nom'], $values['email'], $values['filiere']]);
                    }
                    $_SESSION['flash'] = $id ? 'Étudiant modifié.' : 'Étudiant ajouté.';
                    redirect_to('index.php');
                }
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
                else $error = 'Enregistrement impossible. Réessayez.';
            }
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['new'])) $mode = 'create';
    if (isset($_GET['edit'])) {
        $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
        if ($id && $error === null) {
            try {
                $stmt = $pdo->prepare('SELECT nom, email, filiere FROM etudiants WHERE id = ?');
                $stmt->execute([$id]);
                $row = $stmt->fetch();
                if ($row) { $values = $row; $mode = 'edit'; }
                else $error = 'Étudiant introuvable.';
            } catch (Throwable $e) { $error = 'Impossible de charger cet étudiant.'; }
        } else $error = 'Identifiant invalide.';
    }
}
$search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 190) : '';
$students = [];
if ($mode === 'list' && $error === null) {
    try {
        if ($search !== '') {
            $stmt = $pdo->prepare('SELECT * FROM etudiants WHERE nom LIKE ? OR email LIKE ? ORDER BY id DESC');
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $stmt->execute([$like, $like]);
        } else $stmt = $pdo->query('SELECT * FROM etudiants ORDER BY id DESC');
        $students = $stmt->fetchAll();
    } catch (Throwable $e) { $error = 'Impossible de charger la liste.'; }
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
page_start('Gestion des étudiants', 'Ajouter, rechercher, modifier et supprimer des fiches persistantes.', 1);
if ($flash): ?><div class="notice success" role="status"><?= h($flash) ?></div><?php endif;
if ($error): ?><div class="notice error" role="alert"><?= h($error) ?></div><?php endif;
if ($mode !== 'list'): ?>
<section class="panel card-narrow"><div class="panel-head"><h2><?= $mode === 'edit' ? 'Modifier un étudiant' : 'Ajouter un étudiant' ?></h2></div><div class="panel-body">
<form method="post" action="index.php" novalidate><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $id ?: '' ?>">
<div class="field"><label for="nom">Nom</label><input id="nom" name="nom" maxlength="100" required value="<?= h($values['nom']) ?>" <?= isset($errors['nom']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['nom'])): ?><p class="field-error"><?= h($errors['nom']) ?></p><?php endif; ?></div>
<div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" maxlength="190" required value="<?= h($values['email']) ?>" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['email'])): ?><p class="field-error"><?= h($errors['email']) ?></p><?php endif; ?></div>
<div class="field"><label for="filiere">Filière</label><input id="filiere" name="filiere" maxlength="100" required value="<?= h($values['filiere']) ?>" <?= isset($errors['filiere']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['filiere'])): ?><p class="field-error"><?= h($errors['filiere']) ?></p><?php endif; ?></div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Enregistrer</button><a class="btn btn-secondary" href="index.php">Annuler</a></div></form></div></section>
<?php else: ?>
<div class="toolbar"><form method="get" action="index.php" role="search"><input name="q" aria-label="Rechercher par nom ou e-mail" placeholder="Rechercher par nom ou e-mail" value="<?= h($search) ?>"><button class="btn btn-secondary">Rechercher</button><?php if ($search !== ''): ?><a class="btn btn-quiet" href="index.php">Effacer</a><?php endif; ?></form><a class="btn btn-primary" href="?new=1">Ajouter un étudiant</a></div>
<section class="panel"><div class="panel-head"><h2>Liste des étudiants</h2><span class="subtle"><?= count($students) ?> résultat(s)</span></div>
<?php if (!$students): ?><div class="empty"><h3>Aucun étudiant trouvé</h3><p><?= $search !== '' ? 'Essayez un autre nom ou e-mail.' : 'Ajoutez un premier étudiant pour commencer.' ?></p></div>
<?php else: ?><div class="table-scroll"><table class="data-table"><thead><tr><th>Nom</th><th>E-mail</th><th>Filière</th><th>Ajouté le</th><th style="text-align:right">Actions</th></tr></thead><tbody>
<?php foreach ($students as $student): ?><tr><td><strong><?= h($student['nom']) ?></strong></td><td><?= h($student['email']) ?></td><td><?= h($student['filiere']) ?></td><td><?= h(date('d/m/Y', strtotime($student['created_at']))) ?></td><td><div class="actions"><a class="btn btn-quiet" href="?edit=<?= (int)$student['id'] ?>">Modifier</a><form method="post" action="index.php" onsubmit="return confirm('Supprimer cet étudiant ?');"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$student['id'] ?>"><button class="btn btn-danger">Supprimer</button></form></div></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php endif; page_end();
