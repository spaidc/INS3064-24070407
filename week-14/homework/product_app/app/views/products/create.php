<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Create Product View
 */
?>

<section class="card form-card">
    <div class="title-row">
        <h1>Add New Product</h1>
    </div>

    <form method="post" action="index.php?route=/products/store" enctype="multipart/form-data" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="name">Product Name *</label>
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
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="<?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                <option value="">-- Uncategorized --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $e($cat['id']) ?>" <?= (string) $formData['category_id'] === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= $e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?><span class="field-error"><?= $e($errors['category_id']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="price">Price (USD) *</label>
            <input
                type="text"
                id="price"
                name="price"
                class="<?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                value="<?= $e($formData['price']) ?>"
                required
            >
            <?php if (isset($errors['price'])): ?><span class="field-error"><?= $e($errors['price']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?= $e($formData['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="image">Product Image (JPEG, PNG, GIF, WEBP — max 2 MB)</label>
            <input type="file" id="image" name="image" accept="image/*">
            <?php if (isset($errors['image'])): ?><span class="field-error"><?= $e($errors['image']) ?></span><?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Product</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
