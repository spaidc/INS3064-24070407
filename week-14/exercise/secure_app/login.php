<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - Exercise A (Secure Login with CSRF & Session Regeneration)
 * Date:         2026-12-19
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user']['id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$usernameInput = '';
$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();

    $usernameInput = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($usernameInput === '' || $password === '') {
        $errors[] = 'Please enter both username and password.';
    } else {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT id, username, email, password_hash, bio FROM users WHERE username = :username LIMIT 1'
        );
        $stmt->execute([':username' => $usernameInput]);
        $user = $stmt->fetch();

        // Generic error message prevents user enumeration
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Invalid username or password.';
        } else {
            // Prevent session fixation
            session_regenerate_id(true);
            generateCSRFToken();

            $_SESSION['user'] = [
                'id'       => (int) $user['id'],
                'username' => $user['username'],
                'email'    => $user['email'],
                'bio'      => $user['bio'],
            ];

            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Week 14 Secure App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Sign In</h1>
        <p class="muted">Protected with CSRF token verification, prepared statements, password hashing, and session regeneration.</p>

        <?php if ($flashSuccess !== ''): ?>
            <div class="alert alert-success"><?= e($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if ($flashError !== ''): ?>
            <div class="alert alert-error"><?= e($flashError) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <?= csrfField() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($usernameInput) ?>" required maxlength="50">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Log In</button>
            <a href="register.php" class="btn btn-secondary">Create Account</a>
        </form>

        <p class="muted" style="margin-top: 1rem;">
            Demo account: <code>alice</code> / <code>SecurePass123!</code>
        </p>
    </div>
</div>
</body>
</html>
