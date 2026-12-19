<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - Exercise B (Authenticated Image Streaming Endpoint)
 * Date:         2026-12-19
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = requireLogin();

$fileId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($fileId === false || $fileId === null || $fileId <= 0) {
    http_response_code(400);
    exit('Invalid file identifier.');
}

$pdo = getDB();
$stmt = $pdo->prepare(
    'SELECT original_name, stored_name, mime_type, file_size
     FROM uploaded_files
     WHERE id = :id AND user_id = :user_id
     LIMIT 1'
);
$stmt->execute([
    ':id'      => $fileId,
    ':user_id' => (int) $user['id'],
]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('File not found.');
}

$safeStoredName = basename($record['stored_name']);
$filePath = SECURE_UPLOAD_DIR . '/' . $safeStoredName;

if (!is_file($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    exit('Stored file missing on disk.');
}

$safeOriginal = str_replace(['"', "\r", "\n"], '', basename($record['original_name']));

header('Content-Type: ' . $record['mime_type']);
header('Content-Length: ' . (string) filesize($filePath));
header('Content-Disposition: inline; filename="' . $safeOriginal . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=300');

readfile($filePath);
exit;
