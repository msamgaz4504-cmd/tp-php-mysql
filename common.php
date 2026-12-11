<?php
declare(strict_types=1);

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function start_tp_session(string $name): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name($name);
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'path' => '/',
    ]);
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_valid(): bool
{
    $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

function require_csrf(): void
{
    if (!csrf_valid()) {
        http_response_code(403);
        exit('Action refusée : jeton de sécurité invalide. Rechargez la page.');
    }
}

function redirect_to(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function page_start(string $title, string $description, int $active): void
{
    $numbers = ['CRUD', 'CAPTCHA', 'CHAT', 'FORMULAIRE', 'SESSION', 'UPLOAD'];
    ?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> · PHP Lab</title><link rel="stylesheet" href="assets/style.css"></head>
<body><div class="app-shell">
<aside class="sidebar"><a class="brand" href="index.php"><svg class="brand-mark" viewBox="0 0 34 34" aria-hidden="true" focusable="false"><rect width="34" height="34" rx="9" fill="#2563eb"/><path d="m13 11-5 6 5 6m8-12 5 6-5 6m-2-15-4 18" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>PHP Lab<small>Atelier <?= sprintf('%02d', $active) ?></small></span></a>
<nav aria-label="Navigation de l’atelier"><a class="nav-link active" aria-current="page" href="index.php"><span class="nav-number"><?= sprintf('%02d', $active) ?></span><?= h($numbers[$active - 1] ?? $title) ?></a><a class="nav-link" href="README.md">Guide du TP</a></nav>
<div class="sidebar-foot">PHP 8.2 · <?= in_array($active, [1, 3, 5], true) ? 'MySQL / MariaDB' : 'Sans base de données' ?></div></aside>
<div class="main-wrap"><header class="topbar"><a class="mobile-brand" href="index.php">PHP Lab</a><span>Travaux pratiques · <?= sprintf('%02d', $active) ?></span></header>
<main class="content"><div class="page-heading"><div><div class="eyebrow">ATELIER <?= sprintf('%02d', $active) ?></div><h1><?= h($title) ?></h1><p><?= h($description) ?></p></div></div>
<?php
}

function page_end(): void
{
    echo '</main></div></div></body></html>';
}

function db_connect(string $directory): PDO
{
    $file = $directory . '/config.php';
    if (!is_file($file)) throw new RuntimeException('Configuration absente : copiez config.example.php en config.php.');
    $cfg = require $file;
    return new PDO(
        sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $cfg['host'], $cfg['port'], $cfg['database']),
        $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
}
