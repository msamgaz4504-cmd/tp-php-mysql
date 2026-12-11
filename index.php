<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_AUTH');
if (!empty($_SESSION['user_id'])) redirect_to('member.php');
$error = null;
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    try {
        $pdo = db_connect(__DIR__);
        $stmt = $pdo->prepare('SELECT id, password_hash FROM utilisateurs WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            redirect_to('member.php');
        }
        $error = 'E-mail ou mot de passe incorrect.';
    } catch (Throwable $e) { $error = 'Connexion indisponible. Vérifiez la configuration de la base.'; }
}
page_start('Connexion membre', 'Une session ouvre l’accès à une page privée après vérification du mot de passe.', 5);
?><div class="account-layout"><section class="panel card-narrow"><div class="panel-head"><h2>Accéder à l’espace membre</h2></div><div class="panel-body">
<?php if ($error): ?><div class="notice error" role="alert"><?= h($error) ?></div><?php endif; ?>
<form method="post" action="index.php"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
<div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" autocomplete="username" maxlength="190" value="<?= h($email) ?>" required></div>
<div class="field"><label for="password">Mot de passe</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
<button class="btn btn-primary">Se connecter</button></form></div></section>
<aside class="identity-panel"><div class="eyebrow">COMPTE DE DÉMONSTRATION</div><h2>Testez l’authentification</h2><p>Utilisez le compte fictif importé avec `database.sql`.</p><div class="profile-row"><span>E-mail</span><strong>demo@example.com</strong></div><div class="profile-row"><span>Mot de passe</span><strong>Demo1234!</strong></div></aside></div>
<?php page_end();
