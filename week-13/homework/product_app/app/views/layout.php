<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: Shared Layout with Auth Navigation
 */
use App\Core\Auth;

$currentRoute = (string) ($_GET['route'] ?? '/');
$isAuthenticated = Auth::check();
$authUsername = (string) ($_SESSION['username'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle ?? 'Product App') ?> — Product Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">
                <span aria-hidden="true">📦</span>
                <span>Product App</span>
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                <?php if ($isAuthenticated): ?>
                    <a href="index.php" class="nav-link <?= (!str_starts_with($currentRoute, '/categories') && !str_starts_with($currentRoute, '/profile') && !str_starts_with($currentRoute, '/change-password')) ? 'is-active' : '' ?>">Products</a>
                    <a href="index.php?route=/categories" class="nav-link <?= str_starts_with($currentRoute, '/categories') ? 'is-active' : '' ?>">Categories</a>
                    <a href="index.php?route=/products/create" class="btn btn-primary">+ Add Product</a>
                    <a href="index.php?route=/profile" class="nav-link <?= (str_starts_with($currentRoute, '/profile') || str_starts_with($currentRoute, '/change-password')) ? 'is-active' : '' ?>">
                        <?= $e($authUsername) ?> (Profile)
                    </a>
                    <a href="index.php?route=/logout" class="btn btn-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="index.php?route=/login" class="nav-link <?= $currentRoute === '/login' ? 'is-active' : '' ?>">Login</a>
                    <a href="index.php?route=/register" class="btn btn-primary btn-sm">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <?php if (!empty($flash)): ?>
            <div class="flash flash-<?= $e($flash['type']) ?>" role="status">
                <?= $e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>INS3064 · Week 13 Homework 13 · Product App + Authentication · Giang Anh Tu (24070407)</p>
        </div>
    </footer>
</body>
</html>
