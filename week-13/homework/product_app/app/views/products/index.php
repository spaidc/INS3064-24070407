<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Product List View (Search, Filter, Pagination)
 */

$buildPageUrl = static function (int $targetPage) use ($search, $categoryId): string {
    $params = ['route' => '/', 'page' => $targetPage];
    if ($search !== '') {
        $params['search'] = $search;
    }
    if ($categoryId !== null && $categoryId > 0) {
        $params['category_id'] = $categoryId;
    }
    return 'index.php?' . http_build_query($params);
};
?>

<section class="card">
    <div class="title-row">
        <h1>Product Catalog</h1>
        <span class="count-badge">
            <?php if ($totalProducts > 0): ?>
                Showing <?= $showFrom ?>–<?= $showTo ?> of <?= $totalProducts ?> products
            <?php else: ?>
                Showing 0 of 0 products
            <?php endif; ?>
        </span>
    </div>

    <form method="get" action="index.php" class="filter-bar">
        <input type="hidden" name="route" value="/">
        <input
            type="text"
            name="search"
            placeholder="Search products by name..."
            value="<?= $e($search) ?>"
            aria-label="Search products by name"
        >
        <select name="category_id" aria-label="Filter by category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $e($cat['id']) ?>" <?= (int) ($categoryId ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                    <?= $e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-accent">Filter</button>
        <?php if ($search !== '' || ($categoryId !== null && $categoryId > 0)): ?>
            <a href="index.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($products)): ?>
        <p style="color:#64748b; padding: 12px 0;">No products matched your current search or category filter.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $e($product['id']) ?></td>
                            <td>
                                <?php if (!empty($product['image']) && is_file(dirname(__DIR__, 3) . '/public/uploads/' . basename((string) $product['image']))): ?>
                                    <img src="uploads/<?= $e($product['image']) ?>" alt="<?= $e($product['name']) ?>" class="thumb">
                                <?php else: ?>
                                    <span class="thumb-placeholder">No Img</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?route=/products/show&amp;id=<?= $e($product['id']) ?>" style="color:#0f172a; font-weight:700; text-decoration:none;">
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
                                    <a href="index.php?route=/products/show&amp;id=<?= $e($product['id']) ?>" class="btn btn-secondary btn-sm">View</a>
                                    <a href="index.php?route=/products/edit&amp;id=<?= $e($product['id']) ?>" class="btn btn-accent btn-sm">Edit</a>
                                    <a href="index.php?route=/products/delete&amp;id=<?= $e($product['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Product pagination">
                <?php if ($page > 1): ?>
                    <a class="page-link" href="<?= $e($buildPageUrl($page - 1)) ?>">&laquo; Previous</a>
                <?php endif; ?>

                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a class="page-link <?= $p === $page ? 'is-active' : '' ?>" href="<?= $e($buildPageUrl($p)) ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a class="page-link" href="<?= $e($buildPageUrl($page + 1)) ?>">Next &raquo;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
