<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_FORM');
$values = ['nom' => '', 'email' => ''];
$accepted = false;
$errors = [];
$result = $_SESSION['result'] ?? null;
unset($_SESSION['result']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    foreach ($values as $key => $_) $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    $accepted = ($_POST['conditions'] ?? '') === '1';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmation = is_string($_POST['confirmation'] ?? null) ? $_POST['confirmation'] : '';
    if (mb_strlen($values['nom']) < 2 || mb_strlen($values['nom']) > 100) $errors['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email']) > 190) $errors['email'] = 'Saisissez une adresse e-mail valide.';
    if (mb_strlen($password) < 8 || !preg_match('/[a-zA-Z]/', $password) || !preg_match('/[0-9]/', $password)) $errors['password'] = 'Au moins 8 caractères, avec une lettre et un chiffre.';
    if ($confirmation !== $password) $errors['confirmation'] = 'Les mots de passe ne correspondent pas.';
    if (!$accepted) $errors['conditions'] = 'Vous devez accepter les conditions de cette démonstration.';
    if (!$errors) {
        $_SESSION['result'] = $values;
        redirect_to('index.php');
    }
}
page_start('Formulaire d’inscription', 'Valider une saisie complète et afficher des erreurs près de chaque champ.', 4);
if ($result): ?><section class="panel card-narrow"><div class="panel-head"><h2>Inscription validée</h2></div><div class="panel-body"><div class="notice success" role="status">Le formulaire a été validé avec succès.</div><div class="profile-row"><span>Nom complet</span><strong><?= h($result['nom']) ?></strong></div><div class="profile-row"><span>E-mail</span><strong><?= h($result['email']) ?></strong></div><p class="muted" style="margin-top:18px">Cette démonstration ne crée aucun compte et ne stocke aucune donnée en base.</p><a class="btn btn-secondary" href="index.php">Nouvelle saisie</a></div></section>
<?php else: ?><div class="split"><section class="panel"><div class="panel-head"><div><h2>Vos informations</h2><p>Tous les champs sont obligatoires.</p></div></div><div class="panel-body"><form method="post" action="index.php" novalidate><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
<div class="form-grid"><div class="field"><label for="nom">Nom complet</label><input id="nom" name="nom" autocomplete="name" maxlength="100" value="<?= h($values['nom']) ?>" required <?= isset($errors['nom']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['nom'])): ?><p class="field-error"><?= h($errors['nom']) ?></p><?php endif; ?></div>
<div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" autocomplete="email" maxlength="190" value="<?= h($values['email']) ?>" required <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['email'])): ?><p class="field-error"><?= h($errors['email']) ?></p><?php endif; ?></div></div>
<div class="form-grid"><div class="field"><label for="password">Mot de passe</label><div class="password-wrap"><input id="password" type="password" name="password" autocomplete="new-password" required <?= isset($errors['password']) ? 'aria-invalid="true"' : '' ?>><button type="button" class="toggle-password" data-target="password" aria-label="Afficher le mot de passe">Afficher</button></div><p class="field-help">8 caractères minimum, une lettre et un chiffre.</p><?php if (isset($errors['password'])): ?><p class="field-error"><?= h($errors['password']) ?></p><?php endif; ?></div>
<div class="field"><label for="confirmation">Confirmer le mot de passe</label><div class="password-wrap"><input id="confirmation" type="password" name="confirmation" autocomplete="new-password" required <?= isset($errors['confirmation']) ? 'aria-invalid="true"' : '' ?>><button type="button" class="toggle-password" data-target="confirmation" aria-label="Afficher la confirmation">Afficher</button></div><?php if (isset($errors['confirmation'])): ?><p class="field-error"><?= h($errors['confirmation']) ?></p><?php endif; ?></div></div>
<div class="field"><label class="checkbox-row" for="conditions"><input id="conditions" type="checkbox" name="conditions" value="1" <?= $accepted ? 'checked' : '' ?>><span>J’accepte les conditions de cette démonstration pédagogique.</span></label><?php if (isset($errors['conditions'])): ?><p class="field-error"><?= h($errors['conditions']) ?></p><?php endif; ?></div>
<button class="btn btn-primary">Valider l’inscription</button></form></div></section><aside class="panel side-note"><h2>Validation côté serveur</h2><p>Les valeurs sont vérifiées en PHP, même si le navigateur possède déjà ses propres contrôles.</p><p>En cas d’erreur, le nom, l’e-mail et la case sont conservés. Les mots de passe sont vidés.</p></aside></div>
<script>document.querySelectorAll('.toggle-password').forEach(button=>button.addEventListener('click',()=>{const input=document.getElementById(button.dataset.target);const visible=input.type==='text';input.type=visible?'password':'text';button.textContent=visible?'Afficher':'Masquer';button.setAttribute('aria-label',(visible?'Afficher':'Masquer')+' le mot de passe');}));</script>
<?php endif; page_end();
