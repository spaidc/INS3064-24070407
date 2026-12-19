<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - Exercise B (Hardened Upload Handler)
 * Date:         2026-12-19
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: uploads_form.php');
    exit;
}

verifyCSRF();

if (!isset($_FILES['image']) || !is_array($_FILES['image'])) {
    $_SESSION['flash_error'] = 'No file was received.';
    header('Location: uploads_form.php');
    exit;
}

$file = $_FILES['image'];
$maxBytes = 2 * 1024 * 1024; // 2 MB

if ($file['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload_max_filesize limit.',
        UPLOAD_ERR_FORM_SIZE  => 'File exceeds maximum form upload size.',
        UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
        UPLOAD_ERR_NO_FILE    => 'Please choose an image file to upload.',
        UPLOAD_ERR_NO_TMP_DIR => 'Server temporary upload folder is missing.',
        UPLOAD_ERR_CANT_WRITE => 'Server failed to write uploaded file to disk.',
        UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload.',
    ];
    $_SESSION['flash_error'] = $errorMessages[$file['error']] ?? 'Unknown file upload error.';
    header('Location: uploads_form.php');
    exit;
}

if ($file['size'] <= 0 || $file['size'] > $maxBytes) {
    $_SESSION['flash_error'] = 'Image must be between 1 byte and 2 MB.';
    header('Location: uploads_form.php');
    exit;
}

if (!is_uploaded_file($file['tmp_name'])) {
    $_SESSION['flash_error'] = 'Invalid upload source.';
    header('Location: uploads_form.php');
    exit;
}

// Inspect actual file bytes with finfo_file instead of trusting browser MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$detectedMime = $finfo->file($file['tmp_name']);

$allowedMimeMap = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png'  => ['png'],
    'image/gif'  => ['gif'],
    'image/webp' => ['webp'],
];

if (!is_string($detectedMime) || !array_key_exists($detectedMime, $allowedMimeMap)) {
    $_SESSION['flash_error'] = 'Invalid file content. Only real JPEG, PNG, GIF, or WebP images are permitted.';
    header('Location: uploads_form.php');
    exit;
}

$originalName = basename((string) $file['name']);
$clientExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$validExtensionsForMime = $allowedMimeMap[$detectedMime];

if (!in_array($clientExt, $validExtensionsForMime, true)) {
    $_SESSION['flash_error'] = 'File extension does not match the detected image content.';
    header('Location: uploads_form.php');
    exit;
}

// Extra sanity check to ensure the file parses as a real raster image
if (@getimagesize($file['tmp_name']) === false) {
    $_SESSION['flash_error'] = 'Uploaded file is not a valid image.';
    header('Location: uploads_form.php');
    exit;
}

if (!is_dir(SECURE_UPLOAD_DIR)) {
    mkdir(SECURE_UPLOAD_DIR, 0750, true);
}

$canonicalExt = $validExtensionsForMime[0];
$storedName = bin2hex(random_bytes(16)) . '.' . $canonicalExt;
$destination = SECURE_UPLOAD_DIR . '/' . $storedName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    $_SESSION['flash_error'] = 'Failed to save uploaded image securely.';
    header('Location: uploads_form.php');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare(
    'INSERT INTO uploaded_files (user_id, original_name, stored_name, mime_type, file_size)
     VALUES (:user_id, :original_name, :stored_name, :mime_type, :file_size)'
);
$stmt->execute([
    ':user_id'       => (int) $user['id'],
    ':original_name' => mb_substr($originalName, 0, 255),
    ':stored_name'   => $storedName,
    ':mime_type'     => $detectedMime,
    ':file_size'     => (int) $file['size'],
]);

$_SESSION['flash_success'] = 'Image uploaded safely as ' . $storedName . '.';
header('Location: dashboard.php');
exit;
