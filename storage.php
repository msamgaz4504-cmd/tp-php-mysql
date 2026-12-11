<?php
declare(strict_types=1);
const STORE_DIR = __DIR__ . '/storage';
const META_FILE = STORE_DIR . '/metadata.json';

function records_open(int $lock): mixed
{
    $handle = fopen(META_FILE, 'c+');
    if (!$handle || !flock($handle, $lock)) throw new RuntimeException('Stockage indisponible.');
    return $handle;
}

function records_read($handle): array
{
    rewind($handle);
    $text = stream_get_contents($handle);
    if ($text === '' || $text === false) return [];
    $data = json_decode($text, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($data)) throw new RuntimeException('Métadonnées invalides.');
    return $data;
}

function records_write($handle, array $records): void
{
    $text = json_encode($records, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    rewind($handle);
    if (!ftruncate($handle, 0) || fwrite($handle, $text) !== strlen($text) || !fflush($handle)) throw new RuntimeException('Écriture impossible.');
}

function records_close($handle): void { flock($handle, LOCK_UN); fclose($handle); }

function file_record(string $id): ?array
{
    if (!preg_match('/^[a-f0-9]{32}$/', $id)) return null;
    $handle = records_open(LOCK_SH);
    try {
        foreach (records_read($handle) as $record) if (($record['id'] ?? '') === $id) return $record;
        return null;
    } finally { records_close($handle); }
}

function stored_path(array $record): ?string
{
    $id = $record['id'] ?? '';
    $ext = $record['ext'] ?? '';
    if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/', $id) || !in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) return null;
    return STORE_DIR . '/' . $id . '.' . $ext;
}
