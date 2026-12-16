<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Exercise C (Bonus): Dashboard Stats
 */

require_once __DIR__ . '/config.php';

// 1. Summary KPIs
$summaryStmt = $pdo->prepare(
    'SELECT
        COUNT(*) AS total_products,
        COALESCE(SUM(price * stock), 0) AS total_value,
        COALESCE(AVG(price), 0) AS avg_price,
        SUM(CASE WHEN stock < 10 THEN 1 ELSE 0 END) AS low_stock_count
     FROM products'
);
$summaryStmt->execute();
$summary = $summaryStmt->fetch();

// 2. Products per Category (LEFT JOIN + GROUP BY)
$catStatsStmt = $pdo->prepare(
    'SELECT c.name AS category_name,
            COUNT(p.id) AS product_count,
            COALESCE(SUM(p.price * p.stock), 0) AS category_value
     FROM categories c
     LEFT JOIN products p ON c.id = p.category_id
     GROUP BY c.id, c.name
     ORDER BY product_count DESC, c.name ASC'
);
$catStatsStmt->execute();
$categoryStats = $catStatsStmt->fetchAll();

// 3. Low Stock Items (stock < 10)
$lowStockStmt = $pdo->prepare(
    'SELECT p.id, p.name, p.stock, p.price, c.name AS category_name
     FROM products p
     INNER JOIN categories c ON p.category_id = c.id
     WHERE p.stock < 10
     ORDER BY p.stock ASC'
);
$lowStockStmt->execute();
$lowStockItems = $lowStockStmt->fetchAll();

// 4. Most Expensive Product
$maxProdStmt = $pdo->prepare(
    'SELECT p.name, p.price, p.stock, c.name AS category_name
     FROM products p
     INNER JOIN categories c ON p.category_id = c.id
     ORDER BY p.price DESC
     LIMIT 1'
);
$maxProdStmt->execute();
$mostExpensive = $maxProdStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard — Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">Product Manager</a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link">Products</a>
                <a href="dashboard.php" class="nav-link is-active">Dashboard</a>
                <a href="create.php" class="btn btn-primary">+ Add New Product</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="title-row">
            <h1>Inventory Analytics Dashboard</h1>
        </div>

        <!-- 4 Stat Cards -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Products</div>
                <div class="stat-value"><?= e(number_format((int) $summary['total_products'])) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Inventory Value</div>
                <div class="stat-value">$<?= e(number_format((float) $summary['total_value'], 2)) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Average Product Price</div>
                <div class="stat-value">$<?= e(number_format((float) $summary['avg_price'], 2)) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Low Stock Items (&lt; 10)</div>
                <div class="stat-value stat-warn"><?= e(number_format((int) $summary['low_stock_count'])) ?></div>
            </div>
        </section>

        <!-- Most Expensive Product Highlight -->
        <?php if ($mostExpensive): ?>
            <section class="highlight-card">
                <div style="font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em; opacity:0.85;">Most Expensive Product</div>
                <h2 style="color:#fff; margin-top:4px;"><?= e($mostExpensive['name']) ?> — $<?= e(number_format((float) $mostExpensive['price'], 2)) ?></h2>
                <p style="opacity:0.9; font-size:0.92rem;">Category: <?= e($mostExpensive['category_name']) ?> · Stock: <?= e(number_format((int) $mostExpensive['stock'])) ?> units</p>
            </section>
        <?php endif; ?>

        <!-- Products per Category -->
        <section class="card">
            <h2 style="margin-bottom: 12px;">Products per Category</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Product Count</th>
                            <th>Category Inventory Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categoryStats as $cat): ?>
                            <tr>
                                <td><strong><?= e($cat['category_name']) ?></strong></td>
                                <td><?= e(number_format((int) $cat['product_count'])) ?></td>
                                <td>$<?= e(number_format((float) $cat['category_value'], 2)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Low Stock Alert Table -->
        <section class="card">
            <h2 style="margin-bottom: 12px;">Low Stock Alert (Stock &lt; 10)</h2>
            <?php if (empty($lowStockItems)): ?>
                <p style="color:#64748b;">All products are adequately stocked.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Remaining Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStockItems as $item): ?>
                                <tr>
                                    <td><strong><?= e($item['name']) ?></strong></td>
                                    <td><?= e($item['category_name']) ?></td>
                                    <td>$<?= e(number_format((float) $item['price'], 2)) ?></td>
                                    <td><span class="low-badge"><?= e(number_format((int) $item['stock'])) ?> left</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container">INS3064 · Week 12 Exercise C · Inventory Dashboard</div>
    </footer>
</body>
</html>
