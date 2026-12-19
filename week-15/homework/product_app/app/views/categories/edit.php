<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Edit Category View
 */
?>

<section class="card form-card">
    <?php if (empty($category)): ?>
        <div class="flash flash-error">Category not found.</div>
        <a href="index.php?route=/categories" class="btn btn-secondary">&larr; Back to Categories</a>
    <?php else: ?>
        <div class="title-row">
            <h1>Edit Category #<?= $e($category['id']) ?></h1>
        </div>

        <form method="post" action="index.php?route=/categories/update&amp;id=<?= $e($category['id']) ?>" novalidate>
            <?= \App\Core\Csrf::field() ?>
            <input type="hidden" name="id" value="<?= $e($category['id']) ?>">

            <div class="form-group">
                <label for="name">Category Name *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                    value="<?= $e($formData['name']) ?>"
                    required
                >
                <?php if (isset($errors['name'])): ?><span class="field-error"><?= $e($errors['name']) ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= $e($formData['description']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-accent">Update Category</button>
                <a href="index.php?route=/categories" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</section>
