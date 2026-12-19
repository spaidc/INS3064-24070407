<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 15 — Homework 15: Shared Layout with jQuery 3.7.1, CSRF Meta & AJAX UI
 */
use App\Core\Auth;
use App\Core\Csrf;

$currentRoute = (string) ($_GET['route'] ?? '/');
$isAuthenticated = Auth::check();
$authUsername = (string) ($_SESSION['username'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $e(Csrf::token()) ?>">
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
                    <form method="post" action="index.php?route=/logout" style="display:inline;">
                        <?= Csrf::field() ?>
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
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

        <div id="ajax-toast-container" aria-live="polite"></div>

        <?= $content ?>
    </main>

    <!-- Global AJAX Loading Spinner Overlay -->
    <div id="ajax-loading-overlay" class="ajax-loading-overlay" style="display: none;" aria-hidden="true">
        <div class="ajax-spinner-card">
            <div class="ajax-spinner"></div>
            <span>Loading...</span>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container">
            <p>INS3064 · Week 15 Homework 15 · Product App + jQuery AJAX · Giang Anh Tu (24070407)</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/app.js"></script>
</body>
</html>
