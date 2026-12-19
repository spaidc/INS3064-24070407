<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - Exercise A (Secure User Registration)
 * Date:         2026-12-19
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user']['id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();

    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Username must be 3 to 50 alphanumeric or underscore characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Password confirmation does not match.';
    }

    if (empty($errors)) {
        $pdo = getDB();
        $checkStmt = $pdo->prepare(
            'SELECT COUNT(*) FROM users WHERE username = :username OR email = :email'
        );
        $checkStmt->execute([
            ':username' => $username,
            ':email'    => $email,
        ]);

        if ((int) $checkStmt->fetchColumn() > 0) {
            $errors[] = 'That username or email is already registered.';
        } else {
            $insertStmt = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, bio) VALUES (:username, :email, :hash, :bio)'
            );
            $insertStmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':hash'     => password_hash($password, PASSWORD_DEFAULT),
                ':bio'      => '',
            ]);

            $_SESSION['flash_success'] = 'Account created successfully. Please log in.';
            header('Location: login.php');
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
    <title>Register — Week 14 Secure App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Create Account</h1>
        <p class="muted">Registration validates all inputs, hashes passwords with bcrypt/Argon2, and verifies CSRF.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php">
            <?= csrfField() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" required maxlength="50">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required maxlength="120">
            </div>
            <div class="form-group">
                <label for="password">Password (min 8 chars)</label>
                <input type="password" id="password" name="password" required minlength="8">
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
            </div>
            <button type="submit" class="btn">Register</button>
            <a href="login.php" class="btn btn-secondary">Back to Login</a>
        </form>
    </div>
</div>
</body>
</html>
