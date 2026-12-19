<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Product Detail View
 */
?>

<section class="card">
    <?php if (empty($product)): ?>
        <div class="flash flash-error">Product not found.</div>
        <a href="index.php" class="btn btn-secondary">&larr; Back to Products</a>
    <?php else: ?>
        <div class="detail-layout">
            <div>
                <?php if (!empty($product['image']) && is_file(dirname(__DIR__, 3) . '/public/uploads/' . basename((string) $product['image']))): ?>
                    <img src="uploads/<?= $e($product['image']) ?>" alt="<?= $e($product['name']) ?>" class="detail-img">
                <?php else: ?>
                    <div class="detail-placeholder">No Image</div>
                <?php endif; ?>
            </div>

            <div>
                <div class="title-row" style="margin-bottom:8px;">
                    <h1><?= $e($product['name']) ?></h1>
                </div>
                <p style="margin-bottom:12px;">
                    <span class="cat-pill"><?= $e($product['category_name'] ?? 'Uncategorized') ?></span>
                </p>
                <p style="font-size:1.5rem; font-weight:800; color:#0f766e; margin-bottom:14px;">
                    $<?= $e(number_format((float) $product['price'], 2)) ?>
                </p>
                <p style="margin-bottom:16px; color:#334155;">
                    <?= nl2br($e($product['description'] ?: 'No description provided.')) ?>
                </p>
                <p style="font-size:0.85rem; color:#64748b; margin-bottom:20px;">
                    Created: <?= $e($product['created_at']) ?> · Updated: <?= $e($product['updated_at']) ?>
                </p>

                <div class="actions-group">
                    <a href="index.php?route=/products/edit&amp;id=<?= $e($product['id']) ?>" class="btn btn-accent">Edit Product</a>
                    <a href="index.php?route=/products/delete&amp;id=<?= $e($product['id']) ?>" class="btn btn-danger">Delete</a>
                    <a href="index.php" class="btn btn-secondary">&larr; Back to Catalog</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
