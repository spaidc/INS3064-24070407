<?php
session_start();
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 10 — In-Class Exercises A, B, and C (Bonus)
 * Date:         2026-11-20
 */

// ============================================================================
// 1. DATABASE CONNECTION (PDO with ERRMODE_EXCEPTION & FETCH_ASSOC)
// ============================================================================
$host     = 'localhost';
$dbname   = 'store_db';
$username = 'root';
$password = '';

$pdo = null;
$dbError = '';

try {
    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    $dbError = 'Unable to connect to the store database. Please make sure MySQL is running and setup.sql has been imported.';
}

// ============================================================================
// 2. HELPERS & FLASH MESSAGING
// ============================================================================
$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

function setFlash(string $type, string $message): void
{
    $_SESSION['ex10_flash'] = ['type' => $type, 'message' => $message];
}

function popFlash(): ?array
{
    if (!isset($_SESSION['ex10_flash'])) {
        return null;
    }
    $flash = $_SESSION['ex10_flash'];
    unset($_SESSION['ex10_flash']);
    return $flash;
}

function validateProductInput(array $post): array
{
    $name        = trim((string) ($post['name'] ?? ''));
    $description = trim((string) ($post['description'] ?? ''));
    $priceRaw    = trim((string) ($post['price'] ?? ''));
    $stockRaw    = trim((string) ($post['stock'] ?? '0'));
    $category    = trim((string) ($post['category'] ?? ''));

    $errors = [];

    if ($name === '') {
        $errors[] = 'Product name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Product name must be 100 characters or fewer.';
    }

    if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
        $errors[] = 'Price must be a valid number greater than 0.';
    }

    $stockInt = filter_var($stockRaw, FILTER_VALIDATE_INT);
    if ($stockInt === false || $stockInt < 0) {
        $errors[] = 'Stock must be a non-negative whole number.';
    }

    if (mb_strlen($category) > 50) {
        $errors[] = 'Category must be 50 characters or fewer.';
    }

    return [
        'errors' => $errors,
        'data'   => [
            'name'        => $name,
            'description' => $description,
            'price'       => $priceRaw,
            'stock'       => $stockRaw,
            'category'    => $category,
        ],
    ];
}

// ============================================================================
// 3. ROUTING (?action=list|add|edit|delete)
// ============================================================================
$action = $_GET['action'] ?? 'list';
if (!in_array($action, ['list', 'add', 'edit', 'delete'], true)) {
    $action = 'list';
}

$formErrors = [];
$formData = [
    'name'        => '',
    'description' => '',
    'price'       => '',
    'stock'       => '0',
    'category'    => '',
];
$editId = null;

if ($pdo instanceof PDO) {
    // Handle Delete (POST only to protect against GET link crawlers)
    if ($action === 'delete') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            setFlash('error', 'Delete requests must be submitted via POST.');
            header('Location: session10_exercise.php');
            exit;
        }

        $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($deleteId === false || $deleteId === null || $deleteId <= 0) {
            setFlash('error', 'Invalid product ID for deletion.');
            header('Location: session10_exercise.php');
            exit;
        }

        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);

        if ($stmt->rowCount() > 0) {
            setFlash('success', 'Product deleted successfully.');
        } else {
            setFlash('error', 'Product not found or already deleted.');
        }
        header('Location: session10_exercise.php');
        exit;
    }

    // Handle Add (GET form / POST insert)
    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $result = validateProductInput($_POST);
        $formErrors = $result['errors'];
        $formData   = $result['data'];

        if (empty($formErrors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO products (name, description, price, stock, category)
                 VALUES (:name, :description, :price, :stock, :category)'
            );
            $stmt->execute([
                ':name'        => $formData['name'],
                ':description' => $formData['description'],
                ':price'       => round((float) $formData['price'], 2),
                ':stock'       => (int) $formData['stock'],
                ':category'    => $formData['category'] !== '' ? $formData['category'] : null,
            ]);

            setFlash('success', "Product '{$formData['name']}' added successfully.");
            header('Location: session10_exercise.php');
            exit;
        }
    }

    // Handle Edit (GET prefill / POST update)
    if ($action === 'edit') {
        $editId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($editId === false || $editId === null || $editId <= 0) {
            setFlash('error', 'Invalid product ID.');
            header('Location: session10_exercise.php');
            exit;
        }

        $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category FROM products WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $existing = $stmt->fetch();

        if (!$existing) {
            setFlash('error', 'Product not found.');
            header('Location: session10_exercise.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = validateProductInput($_POST);
            $formErrors = $result['errors'];
            $formData   = $result['data'];

            if (empty($formErrors)) {
                $upd = $pdo->prepare(
                    'UPDATE products
                     SET name = :name,
                         description = :description,
                         price = :price,
                         stock = :stock,
                         category = :category
                     WHERE id = :id'
                );
                $upd->execute([
                    ':name'        => $formData['name'],
                    ':description' => $formData['description'],
                    ':price'       => round((float) $formData['price'], 2),
                    ':stock'       => (int) $formData['stock'],
                    ':category'    => $formData['category'] !== '' ? $formData['category'] : null,
                    ':id'          => $editId,
                ]);

                setFlash('success', "Product '{$formData['name']}' updated successfully.");
                header('Location: session10_exercise.php');
                exit;
            }
        } else {
            $formData = [
                'name'        => (string) $existing['name'],
                'description' => (string) ($existing['description'] ?? ''),
                'price'       => (string) $existing['price'],
                'stock'       => (string) $existing['stock'],
                'category'    => (string) ($existing['category'] ?? ''),
            ];
        }
    }

    // Handle List with Search + Pagination (Exercise A + C Bonus)
    $search  = trim((string) ($_GET['search'] ?? ''));
    $perPage = 10;
    $page    = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page    = ($page !== false && $page !== null && $page > 0) ? $page : 1;

    $products = [];
    $totalProducts = 0;
    $totalPages = 1;
    $showFrom = 0;
    $showTo = 0;

    if ($action === 'list') {
        $whereSql = '';
        $searchParam = '%' . $search . '%';
        if ($search !== '') {
            $whereSql = 'WHERE name LIKE :search';
        }

        // Count matching products
        $countStmt = $pdo->prepare("SELECT COUNT(*) AS total FROM products {$whereSql}");
        if ($search !== '') {
            $countStmt->bindValue(':search', $searchParam, PDO::PARAM_STR);
        }
        $countStmt->execute();
        $totalProducts = (int) $countStmt->fetch()['total'];

        $totalPages = max(1, (int) ceil($totalProducts / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;

        // Fetch paginated products sorted by name ascending using PDO::PARAM_INT
        $listSql = "SELECT id, name, description, price, stock, category, created_at
                    FROM products
                    {$whereSql}
                    ORDER BY name ASC
                    LIMIT :offset, :perPage";
        $listStmt = $pdo->prepare($listSql);
        if ($search !== '') {
            $listStmt->bindValue(':search', $searchParam, PDO::PARAM_STR);
        }
        $listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $listStmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
        $listStmt->execute();
        $products = $listStmt->fetchAll();

        if ($totalProducts > 0) {
            $showFrom = $offset + 1;
            $showTo   = $offset + count($products);
        }
    }
}

$flash = popFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Product Manager — Week 10 Exercise</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 32px 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
            display: grid;
            gap: 20px;
        }

        .header-bar {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 24px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .header-bar h1 { font-size: 1.6rem; margin-bottom: 2px; }
        .header-bar p  { color: #bfdbfe; font-size: 0.9rem; }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px 26px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-primary   { background: #0d9488; color: #ffffff; }
        .btn-primary:hover { background: #0f766e; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }
        .btn-edit      { background: #dbeafe; color: #1e40af; padding: 6px 12px; font-size: 0.84rem; }
        .btn-danger    { background: #fee2e2; color: #b91c1c; padding: 6px 12px; font-size: 0.84rem; }

        .alert {
            border-radius: 10px;
            padding: 13px 16px;
            font-size: 0.92rem;
        }

        .alert-success { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
        .alert-error   { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        .alert-error ul { margin-left: 18px; margin-top: 6px; }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .search-form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-form input[type="text"] {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            min-width: 240px;
            font-size: 0.92rem;
        }

        .count-info {
            font-size: 0.9rem;
            color: #475569;
            font-weight: 600;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        th, td {
            padding: 11px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 0.92rem;
        }

        thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr:nth-child(even) { background: #f8fafc; }

        .actions-cell {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .page-link {
            padding: 7px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            text-decoration: none;
            color: #1e293b;
            font-size: 0.88rem;
            font-weight: 600;
            background: #ffffff;
        }

        .page-link.is-active {
            background: #1e3a8a;
            border-color: #1e3a8a;
            color: #ffffff;
        }

        .form-group { margin-bottom: 15px; }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 5px;
            color: #334155;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.94rem;
            font-family: inherit;
        }

        .form-group textarea { min-height: 90px; resize: vertical; }
    </style>
</head>
<body>
    <main class="container">
        <header class="header-bar">
            <div>
                <h1>Store Product Manager (PDO)</h1>
                <p>INS3064 · Week 10 · Exercises A, B &amp; C (CRUD, Search &amp; Pagination)</p>
            </div>
            <div>
                <?php if ($action === 'list'): ?>
                    <a href="session10_exercise.php?action=add" class="btn btn-primary">+ Add Product</a>
                <?php else: ?>
                    <a href="session10_exercise.php" class="btn btn-secondary">&larr; Back to List</a>
                <?php endif; ?>
            </div>
        </header>

        <?php if ($dbError !== ''): ?>
            <div class="alert alert-error" role="alert"><?= $e($dbError) ?></div>
        <?php else: ?>
            <?php if ($flash !== null): ?>
                <div class="alert alert-<?= $e($flash['type']) ?>" role="status">
                    <?= $e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <?php if ($action === 'add' || $action === 'edit'): ?>
                <section class="card">
                    <h2 style="margin-bottom: 14px;">
                        <?= $action === 'add' ? 'Add New Product' : 'Edit Product #' . $e($editId) ?>
                    </h2>

                    <?php if (!empty($formErrors)): ?>
                        <div class="alert alert-error" style="margin-bottom: 16px;" role="alert">
                            <strong>Please fix the following errors:</strong>
                            <ul>
                                <?php foreach ($formErrors as $err): ?>
                                    <li><?= $e($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="session10_exercise.php?action=<?= $e($action) ?><?= $action === 'edit' ? '&id=' . $e($editId) : '' ?>" novalidate>
                        <div class="form-group">
                            <label for="name">Product Name *</label>
                            <input type="text" id="name" name="name" value="<?= $e($formData['name']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"><?= $e($formData['description']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="price">Price (USD) *</label>
                            <input type="text" id="price" name="price" value="<?= $e($formData['price']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="stock">Stock Quantity</label>
                            <input type="number" id="stock" name="stock" min="0" value="<?= $e($formData['stock']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="category">Category</label>
                            <input type="text" id="category" name="category" value="<?= $e($formData['category']) ?>">
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary">
                                <?= $action === 'add' ? 'Create Product' : 'Save Changes' ?>
                            </button>
                            <a href="session10_exercise.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </section>
            <?php else: ?>
                <section class="card">
                    <div class="toolbar">
                        <form method="get" action="session10_exercise.php" class="search-form">
                            <input type="hidden" name="action" value="list">
                            <input
                                type="text"
                                name="search"
                                placeholder="Search products by name..."
                                value="<?= $e($search) ?>"
                            >
                            <button type="submit" class="btn btn-primary">Search</button>
                            <?php if ($search !== ''): ?>
                                <a href="session10_exercise.php" class="btn btn-secondary">Clear</a>
                            <?php endif; ?>
                        </form>

                        <div class="count-info">
                            <?php if ($totalProducts > 0): ?>
                                Showing <?= $showFrom ?>–<?= $showTo ?> of <?= $totalProducts ?> products
                            <?php else: ?>
                                Showing 0 of 0 products
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (empty($products)): ?>
                        <p style="color: #64748b;">No products found.</p>
                    <?php else: ?>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Category</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?= $e($product['id']) ?></td>
                                            <td><strong><?= $e($product['name']) ?></strong></td>
                                            <td>$<?= $e(number_format((float) $product['price'], 2)) ?></td>
                                            <td><?= $e($product['stock']) ?></td>
                                            <td><?= $e($product['category'] ?? '—') ?></td>
                                            <td>
                                                <div class="actions-cell">
                                                    <a href="session10_exercise.php?action=edit&id=<?= $e($product['id']) ?>" class="btn btn-edit">Edit</a>
                                                    <form
                                                        method="post"
                                                        action="session10_exercise.php?action=delete"
                                                        onsubmit="return confirm('Delete this product?');"
                                                    >
                                                        <input type="hidden" name="id" value="<?= $e($product['id']) ?>">
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($totalPages > 1): ?>
                            <?php $searchQuery = $search !== '' ? '&search=' . urlencode($search) : ''; ?>
                            <nav class="pagination" aria-label="Product pagination">
                                <?php if ($page > 1): ?>
                                    <a class="page-link" href="session10_exercise.php?action=list&page=<?= $page - 1 ?><?= $searchQuery ?>">&laquo; Previous</a>
                                <?php endif; ?>

                                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                    <a
                                        class="page-link <?= $p === $page ? 'is-active' : '' ?>"
                                        href="session10_exercise.php?action=list&page=<?= $p ?><?= $searchQuery ?>"
                                    >
                                        <?= $p ?>
                                    </a>
                                <?php endfor; ?>

                                <?php if ($page < $totalPages): ?>
                                    <a class="page-link" href="session10_exercise.php?action=list&page=<?= $page + 1 ?><?= $searchQuery ?>">Next &raquo;</a>
                                <?php endif; ?>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
