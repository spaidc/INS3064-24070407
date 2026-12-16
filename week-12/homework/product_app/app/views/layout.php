<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Shared Responsive Layout
 */
$currentRoute = (string) ($_GET['route'] ?? '/');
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
                <a href="index.php" class="nav-link <?= !str_starts_with($currentRoute, '/categories') ? 'is-active' : '' ?>">Products</a>
                <a href="index.php?route=/categories" class="nav-link <?= str_starts_with($currentRoute, '/categories') ? 'is-active' : '' ?>">Categories</a>
                <a href="index.php?route=/products/create" class="btn btn-primary">+ Add Product</a>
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
            <p>INS3064 · Week 12 Homework 12 · Product Management System (MVC + PDO + Uploads) · Giang Anh Tu (24070407)</p>
        </div>
    </footer>
</body>
</html>
