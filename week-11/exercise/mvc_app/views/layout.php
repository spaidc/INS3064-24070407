<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise B Template: Shared Layout
 */
$safeTitle = htmlspecialchars((string) ($pageTitle ?? 'MVC Store'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $safeTitle ?> — MVC Store</title>
</head>
<body>
    <header>
        <nav><a href="index.php?action=list">Products</a></nav>
    </header>
    <main>
        <?= $content ?? '' ?>
    </main>
    <footer>
        <p>INS3064 · Week 11 · MVC Store</p>
    </footer>
</body>
</html>
