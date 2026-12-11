<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_CHAT');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function answer(int $status, array $body): never { http_response_code($status); echo json_encode($body, JSON_UNESCAPED_UNICODE); exit; }
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) answer(405, ['error' => 'Méthode non autorisée.']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) answer(403, ['error' => 'Session expirée. Rechargez la page.']);
    $pseudo = is_string($_POST['pseudo'] ?? null) ? trim($_POST['pseudo']) : '';
    $contenu = is_string($_POST['contenu'] ?? null) ? trim($_POST['contenu']) : '';
    if (mb_strlen($pseudo) < 2 || mb_strlen($pseudo) > 30) answer(422, ['error' => 'Le pseudonyme doit contenir de 2 à 30 caractères.']);
    if ($contenu === '' || mb_strlen($contenu) > 1000) answer(422, ['error' => 'Le message doit contenir de 1 à 1 000 caractères.']);
}
try {
    $pdo = db_connect(__DIR__);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $pdo->prepare('INSERT INTO messages (pseudo, contenu) VALUES (?, ?)');
        $stmt->execute([$pseudo, $contenu]);
        answer(201, ['ok' => true]);
    }
    $stmt = $pdo->query('SELECT id, pseudo, contenu, DATE_FORMAT(created_at, "%d/%m %H:%i") AS heure FROM (SELECT * FROM messages ORDER BY id DESC LIMIT 50) AS derniers ORDER BY id ASC');
    answer(200, ['messages' => $stmt->fetchAll()]);
} catch (Throwable $e) { answer(503, ['error' => 'Le salon est indisponible. Vérifiez MySQL et la configuration.']); }
