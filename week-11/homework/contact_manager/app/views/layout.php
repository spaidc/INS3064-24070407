<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Homework 11: Shared Layout Template
 */
$currentRoute = (string) ($_GET['route'] ?? '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle ?? 'Contact Manager') ?> — MVC</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">
                <span class="brand-icon" aria-hidden="true">📇</span>
                <span>Contact Manager <small style="font-size: 0.72rem; opacity: 0.85;">MVC</small></span>
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                <a href="index.php" class="nav-link <?= $currentRoute === '/' ? 'is-active' : '' ?>">All Contacts</a>
                <a href="index.php?route=/create" class="btn btn-primary">+ Add New Contact</a>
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
            <p>INS3064 · Week 11 Homework 11 · Contact Manager (OOP &amp; MVC) · Giang Anh Tu (24070407)</p>
        </div>
    </footer>
</body>
</html>
