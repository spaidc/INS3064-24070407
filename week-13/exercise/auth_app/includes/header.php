<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Exercise: Shared Header
 */
$flash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Auth System') ?> — Week 13</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= isLoggedIn() ? 'dashboard.php' : 'login.php' ?>" class="brand">Auth &amp; RBAC Portal</a>
            <nav class="nav-links" aria-label="Main navigation">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="nav-link <?= $currentPage === 'dashboard.php' ? 'is-active' : '' ?>">Dashboard</a>
                    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <a href="admin_dashboard.php" class="nav-link <?= $currentPage === 'admin_dashboard.php' ? 'is-active' : '' ?>">Admin Panel</a>
                    <?php endif; ?>
                    <span class="user-chip"><?= e($_SESSION['username']) ?> (<?= e($_SESSION['role']) ?>)</span>
                    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link <?= $currentPage === 'login.php' ? 'is-active' : '' ?>">Login</a>
                    <a href="register.php" class="btn btn-primary btn-sm">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <?php if ($flash !== null): ?>
            <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>
