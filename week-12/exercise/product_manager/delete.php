<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Exercise A: Delete Product Confirmation & Handler
 */

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($deleteId === false || $deleteId === null || $deleteId <= 0) {
        setFlash('error', 'Invalid product ID.');
        redirect('index.php');
    }

    $find = $pdo->prepare('SELECT image FROM products WHERE id = :id LIMIT 1');
    $find->execute([':id' => $deleteId]);
    $row = $find->fetch();

    $del = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $del->execute([':id' => $deleteId]);

    if ($del->rowCount() > 0) {
        if ($row && !empty($row['image']) && file_exists(UPLOAD_DIR . '/' . $row['image'])) {
            unlink(UPLOAD_DIR . '/' . $row['image']);
        }
        setFlash('success', 'Product deleted successfully!');
    } else {
        setFlash('error', 'Product not found.');
    }
    redirect('index.php');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;
if ($id !== false && $id !== null && $id > 0) {
    $stmt = $pdo->prepare(
        'SELECT p.id, p.name, p.price, p.stock, c.name AS category_name
         FROM products p
         INNER JOIN categories c ON p.category_id = c.id
         WHERE p.id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product — Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">Product Manager</a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link">Products</a>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="card form-card">
            <?php if (!$product): ?>
                <div class="flash flash-error">Product not found.</div>
                <a href="index.php" class="btn btn-secondary">&larr; Back to Products</a>
            <?php else: ?>
                <h1 style="margin-bottom: 10px;">Delete Product</h1>
                <p style="margin-bottom: 16px;">Are you sure you want to delete <strong><?= e($product['name']) ?></strong>?</p>
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px; margin-bottom:18px;">
                    <p><strong>Category:</strong> <?= e($product['category_name']) ?></p>
                    <p><strong>Price:</strong> $<?= e(number_format((float) $product['price'], 2)) ?></p>
                    <p><strong>Stock:</strong> <?= e($product['stock']) ?></p>
                </div>

                <form method="post" action="delete.php" style="display:flex; gap:10px;">
                    <input type="hidden" name="id" value="<?= e($product['id']) ?>">
                    <button type="submit" class="btn btn-danger">Confirm Delete</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container">INS3064 · Week 12 Exercise · Product Manager</div>
    </footer>
</body>
</html>
