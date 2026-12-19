<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Delete Product Confirmation View
 */
?>

<section class="card form-card">
    <?php if (empty($product)): ?>
        <div class="flash flash-error">Product not found.</div>
        <a href="index.php" class="btn btn-secondary">&larr; Back to Products</a>
    <?php else: ?>
        <div class="title-row">
            <h1>Delete Product</h1>
        </div>

        <p>Are you sure you want to delete <strong><?= $e($product['name']) ?></strong>?</p>

        <div class="confirm-details">
            <p><strong>Category:</strong> <?= $e($product['category_name'] ?? 'Uncategorized') ?></p>
            <p><strong>Price:</strong> $<?= $e(number_format((float) $product['price'], 2)) ?></p>
            <p><strong>Description:</strong> <?= $e($product['description'] ?: '—') ?></p>
        </div>

        <form method="post" action="index.php?route=/products/delete" class="form-actions">
            <?= \App\Core\Csrf::field() ?>
            <input type="hidden" name="id" value="<?= $e($product['id']) ?>">
            <button type="submit" class="btn btn-danger">Confirm Delete</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>
</section>
