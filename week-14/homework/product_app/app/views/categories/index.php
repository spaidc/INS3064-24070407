<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Category List View
 */
?>

<section class="card">
    <div class="title-row">
        <h1>Categories</h1>
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <span class="count-badge">Total Categories: <?= count($categories) ?></span>
            <a href="index.php?route=/categories/create" class="btn btn-primary">+ Add Category</a>
        </div>
    </div>

    <?php if (empty($categories)): ?>
        <p style="color:#64748b;">No categories defined yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= $e($cat['id']) ?></td>
                            <td><strong><?= $e($cat['name']) ?></strong></td>
                            <td><?= $e($cat['description'] !== null && $cat['description'] !== '' ? $cat['description'] : '—') ?></td>
                            <td><span class="cat-pill"><?= $e($cat['product_count']) ?> item(s)</span></td>
                            <td>
                                <div class="actions-group">
                                    <a href="index.php?route=/categories/edit&amp;id=<?= $e($cat['id']) ?>" class="btn btn-accent btn-sm">Edit</a>
                                    <a href="index.php?route=/categories/delete&amp;id=<?= $e($cat['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
