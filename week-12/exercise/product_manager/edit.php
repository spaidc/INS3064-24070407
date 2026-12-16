<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Exercise A & B: Edit Product & Replace Image
 */

require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    redirect('index.php');
}

$stmt = $pdo->prepare('SELECT id, category_id, name, description, price, stock, image FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$errors = [];
$formData = [
    'name'        => (string) ($product['name'] ?? ''),
    'category_id' => (int) ($product['category_id'] ?? 0),
    'price'       => (string) ($product['price'] ?? ''),
    'stock'       => (string) ($product['stock'] ?? '0'),
    'description' => (string) ($product['description'] ?? ''),
];

if ($product && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $result       = validateAndProcessProduct($pdo, $_POST, $_FILES);
    $errors       = $result['errors'];
    $formData     = $result['data'];
    $uploadedFile = $result['uploadedFile'];

    if (empty($errors)) {
        $finalImage = $product['image'];
        if ($uploadedFile !== null) {
            // Delete previous uploaded image from disk when replaced
            if (!empty($product['image']) && file_exists(UPLOAD_DIR . '/' . $product['image'])) {
                unlink(UPLOAD_DIR . '/' . $product['image']);
            }
            $finalImage = $uploadedFile;
        }

        $upd = $pdo->prepare(
            'UPDATE products
             SET category_id = :category_id,
                 name = :name,
                 description = :description,
                 price = :price,
                 stock = :stock,
                 image = :image
             WHERE id = :id'
        );
        $upd->execute([
            ':category_id' => $formData['category_id'],
            ':name'        => $formData['name'],
            ':description' => $formData['description'] !== '' ? $formData['description'] : null,
            ':price'       => round((float) $formData['price'], 2),
            ':stock'       => (int) $formData['stock'],
            ':image'       => $finalImage,
            ':id'          => $id,
        ]);

        setFlash('success', "Product '{$formData['name']}' updated successfully!");
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product — Product Manager</title>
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
                <div class="title-row">
                    <h1>Edit Product #<?= e($product['id']) ?></h1>
                </div>

                <form method="post" action="edit.php?id=<?= e($product['id']) ?>" enctype="multipart/form-data" novalidate>
                    <div class="form-group">
                        <label for="name">Product Name *</label>
                        <input type="text" id="name" name="name" value="<?= e($formData['name']) ?>" required>
                        <?php if (isset($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e($cat['id']) ?>" <?= (int) $formData['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['category_id'])): ?><span class="field-error"><?= e($errors['category_id']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (USD) *</label>
                        <input type="text" id="price" name="price" value="<?= e($formData['price']) ?>" required>
                        <?php if (isset($errors['price'])): ?><span class="field-error"><?= e($errors['price']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock Quantity *</label>
                        <input type="number" id="stock" name="stock" min="0" value="<?= e($formData['stock']) ?>" required>
                        <?php if (isset($errors['stock'])): ?><span class="field-error"><?= e($errors['stock']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"><?= e($formData['description']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Current Image</label>
                        <?php if (!empty($product['image']) && file_exists(UPLOAD_DIR . '/' . $product['image'])): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="uploads/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" style="max-width:140px; border-radius:8px; border:1px solid #cbd5e1;">
                            </div>
                        <?php else: ?>
                            <p style="color:#64748b; font-size:0.88rem; margin-bottom:8px;">No image uploaded.</p>
                        <?php endif; ?>

                        <label for="image">Replace Image (optional, max 2 MB)</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <?php if (isset($errors['image'])): ?><span class="field-error"><?= e($errors['image']) ?></span><?php endif; ?>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-accent">Save Changes</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container">INS3064 · Week 12 Exercise · Product Manager</div>
    </footer>
</body>
</html>
