<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise B Template: Product List View
 */
$pageTitle = 'Products';
ob_start();
?>
<div class="grid">
    <?php foreach ($products ?? [] as $product): ?>
        <article class="card">
            <h3><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p>$<?= htmlspecialchars(number_format((float) $product['price'], 2), ENT_QUOTES, 'UTF-8') ?></p>
            <a href="index.php?action=detail&amp;id=<?= (int) $product['id'] ?>">View Details</a>
        </article>
    <?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
