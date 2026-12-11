<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_AUTH');
header('Cache-Control: no-store, no-cache, must-revalidate, private');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Méthode non autorisée.'); }
require_csrf();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $params['path'], 'domain' => $params['domain'], 'secure' => $params['secure'], 'httponly' => $params['httponly'], 'samesite' => $params['samesite']]);
}
session_destroy();
redirect_to('index.php');
