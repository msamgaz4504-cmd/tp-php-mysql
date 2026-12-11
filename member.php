<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_AUTH');
header('Cache-Control: no-store, no-cache, must-revalidate, private');
header('Pragma: no-cache');
header('Expires: 0');
if (empty($_SESSION['user_id'])) redirect_to('index.php');
try {
    $pdo = db_connect(__DIR__);
    $stmt = $pdo->prepare('SELECT nom, email FROM utilisateurs WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (Throwable $e) { http_response_code(503); exit('Espace membre temporairement indisponible.'); }
if (!$user) { unset($_SESSION['user_id']); redirect_to('index.php'); }
page_start('Espace membre', 'Les informations ci-dessous proviennent du compte connecté.', 5);
?><section class="panel card-narrow"><div class="panel-head"><div><h2>Bienvenue, <?= h($user['nom']) ?></h2><p>Cette page est réservée aux membres connectés.</p></div></div><div class="panel-body"><div class="profile-row"><span>Nom</span><strong><?= h($user['nom']) ?></strong></div><div class="profile-row"><span>E-mail</span><strong><?= h($user['email']) ?></strong></div><form method="post" action="logout.php" class="form-actions"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><button class="btn btn-secondary">Se déconnecter</button></form></div></section>
<?php page_end();
