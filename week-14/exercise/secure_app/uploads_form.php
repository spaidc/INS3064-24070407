<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - Exercise B (Secure File Upload Form)
 * Date:         2026-12-19
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = requireLogin();
$flashError = $_SESSION['flash_error'] ?? '';
$flashSuccess = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Upload — Week 14 Exercise B</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <h1>Secure Image Upload</h1>
            <p class="muted">Logged in as <?= e($user['username']) ?></p>
        </div>
        <div class="nav-links">
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($flashError !== ''): ?>
        <div class="alert alert-error"><?= e($flashError) ?></div>
    <?php endif; ?>
    <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success"><?= e($flashSuccess) ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Upload an Image File</h2>
        <p class="muted">
            Validation enforced server-side: CSRF check, max size 2 MB, true MIME check via
            <code>finfo_file()</code> (JPEG, PNG, GIF, WebP), image dimension check, random hex filename,
            and protected storage inside <code>secure_uploads/</code>.
        </p>

        <form method="post" action="uploads_handler.php" enctype="multipart/form-data">
            <?= csrfField() ?>
            <div class="form-group">
                <label for="image">Select Image (JPG, PNG, GIF, WebP — max 2 MB)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
            </div>
            <button type="submit" class="btn">Upload Securely</button>
        </form>
    </div>
</div>
</body>
</html>
