<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 15 — Homework 15: Product List View (AJAX Live Search, Modal Add & Fallback)
 */

use App\Core\Csrf;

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

<section class="card" id="product-catalog-app">
    <div class="title-row">
        <h1>Product Catalog</h1>
        <div class="title-actions">
            <span class="count-badge" id="product-count-badge">
                <?php if ($totalProducts > 0): ?>
                    Showing <?= $showFrom ?>–<?= $showTo ?> of <?= $totalProducts ?> products
                <?php else: ?>
                    Showing 0 of 0 products
                <?php endif; ?>
            </span>
            <button type="button" id="open-add-product-modal" class="btn btn-primary btn-sm">
                + Quick Add (AJAX)
            </button>
        </div>
    </div>

    <div id="ajax-error-banner" class="flash flash-error ajax-error-banner" style="display: none;" role="alert">
        <span id="ajax-error-banner-text">Something went wrong. Please try again.</span>
        <button type="button" id="ajax-retry-btn" class="btn btn-secondary btn-sm">Retry</button>
    </div>

    <form method="get" action="index.php" class="filter-bar" id="product-filter-form">
        <input type="hidden" name="route" value="/">
        <input
            type="text"
            id="search-input"
            name="search"
            placeholder="Search products by name (300ms live search)..."
            value="<?= $e($search) ?>"
            aria-label="Search products by name"
            autocomplete="off"
        >
        <select id="category-filter" name="category_id" aria-label="Filter by category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $e((string) $cat['id']) ?>" <?= (int) ($categoryId ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                    <?= $e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-accent">Filter</button>
        <a href="index.php" id="clear-filters-btn" class="btn btn-secondary">Clear</a>
    </form>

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
            <tbody id="product-table-body">
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748b; padding:18px;">
                            No products matched your current search or category filter.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <?php include __DIR__ . '/_product_row.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" id="server-pagination" aria-label="Product pagination">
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
</section>

<!-- AJAX Add Product Modal -->
<div id="add-product-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="add-modal-title" style="display: none;">
    <div class="modal-box">
        <div class="modal-box-header">
            <h2 id="add-modal-title">Add New Product (AJAX)</h2>
            <button type="button" class="modal-close-btn js-close-modal" aria-label="Close modal">&times;</button>
        </div>

        <form id="ajax-add-product-form" enctype="multipart/form-data" novalidate>
            <?= Csrf::field() ?>
            <div class="modal-box-body">
                <div id="modal-form-alert" class="flash flash-error" style="display: none;"></div>

                <div class="form-group">
                    <label for="modal-name">Product Name *</label>
                    <input type="text" id="modal-name" name="name" maxlength="200" required>
                    <span class="field-error" data-error-for="name"></span>
                </div>

                <div class="form-group">
                    <label for="modal-category">Category</label>
                    <select id="modal-category" name="category_id">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $e((string) $cat['id']) ?>"><?= $e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="field-error" data-error-for="category_id"></span>
                </div>

                <div class="form-group">
                    <label for="modal-price">Price (USD) *</label>
                    <input type="number" id="modal-price" name="price" step="0.01" min="0.01" required>
                    <span class="field-error" data-error-for="price"></span>
                </div>

                <div class="form-group">
                    <label for="modal-description">Description</label>
                    <textarea id="modal-description" name="description" rows="3"></textarea>
                    <span class="field-error" data-error-for="description"></span>
                </div>

                <div class="form-group">
                    <label for="modal-image">Product Image (JPG, PNG, GIF, WEBP — max 2 MB)</label>
                    <input type="file" id="modal-image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                    <span class="field-error" data-error-for="image"></span>
                </div>
            </div>

            <div class="modal-box-footer">
                <button type="submit" id="modal-submit-btn" class="btn btn-primary">Save Product</button>
                <button type="button" class="btn btn-secondary js-close-modal">Cancel</button>
            </div>
        </form>
    </div>
</div>
