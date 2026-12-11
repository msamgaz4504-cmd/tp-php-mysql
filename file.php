<?php
declare(strict_types=1);
require __DIR__ . '/storage.php';
$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
try { $record = file_record($id); }
catch (Throwable $e) { http_response_code(503); exit('Fichier temporairement indisponible.'); }
$path = $record ? stored_path($record) : null;
if ($path === null || !is_file($path)) { http_response_code(404); exit('Fichier introuvable.'); }
$inline = isset($_GET['view']) && str_starts_with($record['mime'], 'image/');
header('Content-Type: ' . $record['mime']);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . "; filename=\"fichier.{$record['ext']}\"; filename*=UTF-8''" . rawurlencode($record['name']));
readfile($path);
