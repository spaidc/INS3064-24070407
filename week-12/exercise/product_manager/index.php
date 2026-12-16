<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Exercise A & B: Product List
 */

require_once __DIR__ . '/config.php';

$stmt = $pdo->prepare(
    'SELECT p.id, p.name, p.price, p.stock, p.image, c.name AS category_name
     FROM products p
     INNER JOIN categories c ON p.category_id = c.id
     ORDER BY p.id DESC'
);
$stmt->execute();
$products = $stmt->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager — Week 12 Exercise</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">Product Manager</a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link is-active">Products</a>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="create.php" class="btn btn-primary">+ Add New Product</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if ($flash !== null): ?>
            <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="card">
            <div class="title-row">
                <h1>Product Inventory</h1>
                <span class="count-pill">Total Products: <?= count($products) ?></span>
            </div>

            <?php if (empty($products)): ?>
                <p style="color:#64748b;">No products found. Click "+ Add New Product" to get started.</p>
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
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= e($product['id']) ?></td>
                                    <td>
                                        <?php if (!empty($product['image']) && file_exists(UPLOAD_DIR . '/' . $product['image'])): ?>
                                            <img src="uploads/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" class="thumb">
                                        <?php else: ?>
                                            <span class="thumb-placeholder">No Img</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= e($product['name']) ?></strong></td>
                                    <td><?= e($product['category_name']) ?></td>
                                    <td>$<?= e(number_format((float) $product['price'], 2)) ?></td>
                                    <td>
                                        <?= e($product['stock']) ?>
                                        <?php if ((int) $product['stock'] < 10): ?>
                                            <span class="low-badge">Low</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= e($product['id']) ?>" class="btn btn-accent btn-sm">Edit</a>
                                        <a href="delete.php?id=<?= e($product['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container">INS3064 · Week 12 Exercise · Product Manager (CRUD + Image Upload + Dashboard)</div>
    </footer>
</body>
</html>
