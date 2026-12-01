<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise B Template: Product Detail View
 */
$pageTitle = isset($product['name']) ? (string) $product['name'] : 'Product Not Found';
ob_start();
?>
<?php if (empty($product)): ?>
    <p>Product not found.</p>
<?php else: ?>
    <article class="card">
        <h2><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p>$<?= htmlspecialchars(number_format((float) $product['price'], 2), ENT_QUOTES, 'UTF-8') ?></p>
        <p>Stock: <?= (int) $product['stock'] ?></p>
    </article>
<?php endif; ?>
<p><a href="index.php?action=list">Back to list</a></p>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
