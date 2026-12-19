<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 15 — Homework 15: Product Table Row Partial (Progressive Enhancement)
 */
$productId = (int) ($product['id'] ?? 0);
$imageFile = !empty($product['image']) ? basename((string) $product['image']) : '';
$imageExists = $imageFile !== '' && is_file(dirname(__DIR__, 3) . '/public/uploads/' . $imageFile);
?>
<tr data-product-id="<?= $productId ?>">
    <td><?= $e((string) $productId) ?></td>
    <td>
        <?php if ($imageExists): ?>
            <img src="uploads/<?= $e($imageFile) ?>" alt="<?= $e($product['name']) ?>" class="thumb">
        <?php else: ?>
            <span class="thumb-placeholder">No Img</span>
        <?php endif; ?>
    </td>
    <td>
        <a href="index.php?route=/products/show&amp;id=<?= $productId ?>" class="product-title-link">
            <?= $e($product['name']) ?>
        </a>
    </td>
    <td>
        <?php if (!empty($product['category_name'])): ?>
            <span class="cat-pill"><?= $e($product['category_name']) ?></span>
        <?php else: ?>
            <span class="cat-pill cat-none">Uncategorized</span>
        <?php endif; ?>
    </td>
    <td>$<?= $e(number_format((float) $product['price'], 2)) ?></td>
    <td>
        <div class="actions-group">
            <a href="index.php?route=/products/show&amp;id=<?= $productId ?>" class="btn btn-secondary btn-sm">View</a>
            <a href="index.php?route=/products/edit&amp;id=<?= $productId ?>" class="btn btn-accent btn-sm">Edit</a>
            <a href="index.php?route=/products/delete&amp;id=<?= $productId ?>"
               class="btn btn-danger btn-sm js-ajax-delete"
               data-id="<?= $productId ?>"
               data-name="<?= $e($product['name']) ?>">Delete</a>
        </div>
    </td>
</tr>
