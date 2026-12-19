<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Exercise A & B: Login + Remember Me
 */

require_once __DIR__ . '/config.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Login';
$username = '';
$rememberChecked = false;
$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = trim((string) ($_POST['username'] ?? ''));
    $password        = (string) ($_POST['password'] ?? '');
    $rememberChecked = isset($_POST['remember_me']);

    $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, (string) $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['role']     = (string) $user['role'];

        if ($rememberChecked) {
            issueRememberToken($pdo, (int) $user['id']);
        }

        setFlash('success', "Welcome back, {$user['username']}!");
        redirect('dashboard.php');
    } else {
        $loginError = 'Invalid username or password.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card auth-card">
    <h1>Sign In</h1>
    <p class="sub">Demo accounts: <code>admin / admin123</code> (admin) · <code>student / student123</code> (user)</p>

    <?php if ($loginError !== ''): ?>
        <div class="flash flash-error" role="alert"><?= e($loginError) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <label class="checkbox-row">
            <input type="checkbox" name="remember_me" value="1" <?= $rememberChecked ? 'checked' : '' ?>>
            <span>Remember Me for 30 days</span>
        </label>

        <button type="submit" class="btn btn-accent btn-block">Sign In</button>
    </form>

    <p style="margin-top:16px; text-align:center; font-size:0.9rem; color:#64748b;">
        Need an account? <a href="register.php" style="color:#0d9488; font-weight:600;">Register here</a>.
    </p>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
