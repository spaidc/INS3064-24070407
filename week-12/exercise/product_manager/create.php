<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Exercise A & B: Create Product with Image Upload
 */

require_once __DIR__ . '/config.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

$errors = [];
$formData = [
    'name'        => '',
    'category_id' => $categories[0]['id'] ?? 0,
    'price'       => '',
    'stock'       => '0',
    'description' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result       = validateAndProcessProduct($pdo, $_POST, $_FILES);
    $errors       = $result['errors'];
    $formData     = $result['data'];
    $uploadedFile = $result['uploadedFile'];

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, description, price, stock, image)
             VALUES (:category_id, :name, :description, :price, :stock, :image)'
        );
        $stmt->execute([
            ':category_id' => $formData['category_id'],
            ':name'        => $formData['name'],
            ':description' => $formData['description'] !== '' ? $formData['description'] : null,
            ':price'       => round((float) $formData['price'], 2),
            ':stock'       => (int) $formData['stock'],
            ':image'       => $uploadedFile,
        ]);

        setFlash('success', "Product '{$formData['name']}' created successfully!");
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product — Product Manager</title>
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
            <div class="title-row">
                <h1>Add New Product</h1>
            </div>

            <form method="post" action="create.php" enctype="multipart/form-data" novalidate>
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
                    <label for="image">Product Image (JPEG, PNG, GIF, WEBP — max 2 MB)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <?php if (isset($errors['image'])): ?><span class="field-error"><?= e($errors['image']) ?></span><?php endif; ?>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-primary">Create Product</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">INS3064 · Week 12 Exercise · Product Manager</div>
    </footer>
</body>
</html>
