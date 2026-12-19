<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Exercise A & C: Protected User Dashboard
 */

require_once __DIR__ . '/config.php';
requireLogin();

$pageTitle = 'Dashboard';

$stmt = $pdo->prepare('SELECT id, username, email, role, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => (int) $_SESSION['user_id']]);
$currentUser = $stmt->fetch();

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>Welcome, <?= e($_SESSION['username']) ?>!</h1>
    <p class="sub">You are signed in to the protected dashboard.</p>

    <?php if ($currentUser): ?>
        <div class="stats-row">
            <div class="stat-box">
                <div class="lbl">Username</div>
                <div class="val" style="font-size:1.15rem;"><?= e($currentUser['username']) ?></div>
            </div>
            <div class="stat-box">
                <div class="lbl">Email</div>
                <div class="val" style="font-size:1.05rem;"><?= e($currentUser['email']) ?></div>
            </div>
            <div class="stat-box">
                <div class="lbl">Assigned Role</div>
                <div style="margin-top:6px;">
                    <span class="role-badge role-<?= e($currentUser['role']) ?>"><?= e(strtoupper($currentUser['role'])) ?></span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:10px;">
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="admin_dashboard.php" class="btn btn-accent">Open Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
