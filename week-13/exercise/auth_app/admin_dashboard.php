<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Exercise C (Bonus): Admin Dashboard (RBAC)
 */

require_once __DIR__ . '/config.php';
requireRole('admin');

$pageTitle = 'Admin Panel';

// Handle POST role updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $newRole  = (string) ($_POST['role'] ?? '');

    if ($targetId === false || $targetId === null || !in_array($newRole, ['user', 'admin'], true)) {
        setFlash('error', 'Invalid user or role selected.');
        redirect('admin_dashboard.php');
    }

    $upd = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
    $upd->execute([':role' => $newRole, ':id' => $targetId]);

    if ($targetId === (int) $_SESSION['user_id']) {
        $_SESSION['role'] = $newRole;
    }

    setFlash('success', "Updated user #{$targetId} role to '{$newRole}'.");
    redirect('admin_dashboard.php');
}

$users = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY id ASC')->fetchAll();
$totalUsers = count($users);
$totalAdmins = count(array_filter($users, static fn ($u) => $u['role'] === 'admin'));

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>Admin Panel — User &amp; Role Management</h1>
    <p class="sub">Restricted to users with the <code>admin</code> role via <code>requireRole('admin')</code>.</p>

    <div class="stats-row">
        <div class="stat-box">
            <div class="lbl">Total Registered Users</div>
            <div class="val"><?= $totalUsers ?></div>
        </div>
        <div class="stat-box">
            <div class="lbl">Total Admins</div>
            <div class="val"><?= $totalAdmins ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Current Role</th>
                <th>Created At</th>
                <th>Change Role</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['id']) ?></td>
                    <td><strong><?= e($u['username']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="role-badge role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                    <td><?= e($u['created_at']) ?></td>
                    <td>
                        <form method="post" action="admin_dashboard.php" style="display:flex; gap:8px; align-items:center;">
                            <input type="hidden" name="user_id" value="<?= e($u['id']) ?>">
                            <select name="role" style="width:auto; padding:6px 10px;">
                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button type="submit" class="btn btn-accent btn-sm">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
