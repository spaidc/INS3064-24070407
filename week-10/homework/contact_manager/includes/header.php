<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 10 — Homework 10: Shared Header Layout
 */
$flash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Contact Manager') ?> — INS3064</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">
                <span class="brand-icon" aria-hidden="true">📇</span>
                <span>Contact Manager</span>
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                <a href="index.php" class="nav-link <?= $currentPage === 'index.php' ? 'is-active' : '' ?>">All Contacts</a>
                <a href="add.php" class="btn btn-primary">+ Add New Contact</a>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <?php if ($flash !== null): ?>
            <div class="flash flash-<?= e($flash['type']) ?>" role="status">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
