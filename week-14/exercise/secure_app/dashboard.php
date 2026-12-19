<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - Exercise A & B (Authenticated Dashboard with CSRF Bio Update)
 * Date:         2026-12-19
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = requireLogin();
$pdo = getDB();
$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_bio') {
    verifyCSRF();
    $bio = trim((string) ($_POST['bio'] ?? ''));

    if (mb_strlen($bio) > 255) {
        $_SESSION['flash_error'] = 'Bio must not exceed 255 characters.';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET bio = :bio WHERE id = :id');
        $stmt->execute([
            ':bio' => $bio,
            ':id'  => (int) $user['id'],
        ]);
        $_SESSION['user']['bio'] = $bio;
        $_SESSION['flash_success'] = 'Profile bio updated safely.';
    }

    header('Location: dashboard.php');
    exit;
}

$filesStmt = $pdo->prepare(
    'SELECT id, original_name, mime_type, file_size, uploaded_at
     FROM uploaded_files
     WHERE user_id = :user_id
     ORDER BY uploaded_at DESC'
);
$filesStmt->execute([':user_id' => (int) $user['id']]);
$files = $filesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Week 14 Secure App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <h1>Welcome, <?= e($user['username']) ?></h1>
            <p class="muted">Email: <?= e($user['email']) ?></p>
        </div>
        <div class="nav-links">
            <a href="uploads_form.php" class="btn">Upload Image</a>
            <form method="post" action="logout.php" style="display:inline;">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-danger">Log Out</button>
            </form>
        </div>
    </div>

    <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success"><?= e($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if ($flashError !== ''): ?>
        <div class="alert alert-error"><?= e($flashError) ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Update Profile Bio (CSRF Protected)</h2>
        <form method="post" action="dashboard.php">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="update_bio">
            <div class="form-group">
                <label for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="3" maxlength="255"><?= e($_SESSION['user']['bio'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn">Save Bio</button>
        </form>
    </div>

    <div class="card">
        <h2>Your Securely Uploaded Images (<?= count($files) ?>)</h2>
        <?php if (empty($files)): ?>
            <p class="muted">No files uploaded yet. Use <a href="uploads_form.php">Upload Image</a> to test Exercise B.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>Preview</th>
                    <th>Original Name</th>
                    <th>MIME Type</th>
                    <th>Size</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($files as $file): ?>
                    <tr>
                        <td>
                            <img class="thumb" src="view_file.php?id=<?= (int) $file['id'] ?>" alt="<?= e($file['original_name']) ?>">
                        </td>
                        <td><?= e($file['original_name']) ?></td>
                        <td><code><?= e($file['mime_type']) ?></code></td>
                        <td><?= number_format((int) $file['file_size']) ?> bytes</td>
                        <td><a class="btn btn-secondary" href="view_file.php?id=<?= (int) $file['id'] ?>" target="_blank" rel="noopener">View</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
