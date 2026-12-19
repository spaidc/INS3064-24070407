<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Delete Category Confirmation View
 */
?>

<section class="card form-card">
    <?php if (empty($category)): ?>
        <div class="flash flash-error">Category not found.</div>
        <a href="index.php?route=/categories" class="btn btn-secondary">&larr; Back to Categories</a>
    <?php else: ?>
        <div class="title-row">
            <h1>Delete Category</h1>
        </div>

        <p>Are you sure you want to delete category <strong><?= $e($category['name']) ?></strong>?</p>

        <div class="confirm-details">
            <p><strong>Linked Products:</strong> <?= $e($category['product_count']) ?> product(s)</p>
            <p style="color:#64748b; font-size:0.88rem; margin-top:4px;">
                Because <code>products.category_id</code> uses <code>ON DELETE SET NULL</code>, deleting this category keeps its products and sets their category to unassigned.
            </p>
        </div>

        <form method="post" action="index.php?route=/categories/delete" class="form-actions">
            <?= \App\Core\Csrf::field() ?>
            <input type="hidden" name="id" value="<?= $e($category['id']) ?>">
            <button type="submit" class="btn btn-danger">Confirm Delete</button>
            <a href="index.php?route=/categories" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>
</section>
