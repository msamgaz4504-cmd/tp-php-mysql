<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_CAPTCHA');
function new_challenge(): void { $_SESSION['challenge'] = [random_int(1, 9), random_int(1, 9)]; }
if (!isset($_SESSION['challenge'])) new_challenge();
$values = ['nom' => '', 'email' => ''];
$errors = [];
$success = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    foreach ($values as $key => $_) $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    if (($_POST['action'] ?? '') === 'renew') new_challenge();
    else {
        if ($values['nom'] === '' || mb_strlen($values['nom']) > 100) $errors['nom'] = 'Saisissez un nom de 1 à 100 caractères.';
        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email']) > 190) $errors['email'] = 'Saisissez une adresse e-mail valide.';
        $answer = $_POST['answer'] ?? null;
        if (!is_string($answer) || !preg_match('/^\d{1,2}$/', trim($answer)) || (int)$answer !== array_sum($_SESSION['challenge'])) $errors['answer'] = 'Réponse incorrecte. Essayez avec le nouveau calcul.';
        new_challenge();
        if (!$errors) {
            $_SESSION['flash'] = 'Formulaire validé : le calcul et les champs sont corrects.';
            redirect_to('index.php');
        }
    }
}
page_start('CAPTCHA pédagogique', 'Un calcul aléatoire vérifié sur le serveur avant de valider le formulaire.', 2);
if ($success): ?><div class="notice success" role="status"><?= h($success) ?></div><?php endif; ?>
<div class="split"><section class="panel card-narrow"><div class="panel-head"><div><h2>Vérification du formulaire</h2><p>Les champs et la réponse sont contrôlés côté PHP.</p></div></div><div class="panel-body">
<form method="post" action="index.php" novalidate><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
<div class="field"><label for="nom">Nom</label><input id="nom" name="nom" maxlength="100" autocomplete="name" value="<?= h($values['nom']) ?>" required <?= isset($errors['nom']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['nom'])): ?><p class="field-error"><?= h($errors['nom']) ?></p><?php endif; ?></div>
<div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" maxlength="190" autocomplete="email" value="<?= h($values['email']) ?>" required <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['email'])): ?><p class="field-error"><?= h($errors['email']) ?></p><?php endif; ?></div>
<div class="challenge"><div><small>Votre défi</small><strong><?= (int)$_SESSION['challenge'][0] ?> + <?= (int)$_SESSION['challenge'][1] ?> = ?</strong></div><button class="btn btn-secondary" type="submit" name="action" value="renew" formnovalidate>Renouveler</button></div>
<div class="field"><label for="answer">Réponse au calcul</label><input id="answer" name="answer" type="number" min="2" max="18" inputmode="numeric" required <?= isset($errors['answer']) ? 'aria-invalid="true" aria-describedby="answer-error"' : '' ?>><?php if (isset($errors['answer'])): ?><p id="answer-error" class="field-error" role="alert"><?= h($errors['answer']) ?></p><?php endif; ?></div>
<button class="btn btn-primary" name="action" value="validate">Valider le formulaire</button></form></div></section>
<aside class="panel side-note"><h2>Comment ça marche ?</h2><p>Le serveur crée deux nombres et conserve la réponse attendue dans une session propre à ce TP.</p><p>La réponse n’est envoyée ni dans un champ caché ni dans du JavaScript. Après chaque tentative, le défi change.</p><p class="muted">Démonstration pédagogique : aucun e-mail n’est envoyé.</p></aside></div>
<?php page_end();
