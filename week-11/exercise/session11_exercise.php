<?php
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Exercise A: ProductModel Test Runner
 * Date:         2026-12-01
 */

require_once __DIR__ . '/product_model.php';

$steps = [];
$products = [];
$validationError = '';
$dbError = '';

try {
    // Self-contained test_db setup so Exercise A runs immediately without manual SQL import
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS test_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE test_db');
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            name        VARCHAR(120)   NOT NULL,
            description TEXT           NULL,
            price       DECIMAL(10, 2) NOT NULL,
            stock       INT            NOT NULL DEFAULT 0,
            created_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB'
    );

    $productModel = new ProductModel($pdo);

    // 1. Seed initial row if empty
    if (count($productModel->findAll()) === 0) {
        $productModel->create([
            'name'        => 'Starter USB-C Dock',
            'description' => 'Initial seeded product',
            'price'       => 59.99,
            'stock'       => 15,
        ]);
    }

    // 2. Test create()
    $newId = (int) $productModel->create([
        'name'        => 'Wireless Presenter',
        'description' => 'Slide controller for class demos',
        'price'       => 34.50,
        'stock'       => 20,
    ]);
    $steps[] = "create() succeeded — inserted product ID #{$newId}.";

    // 3. Test findById()
    $fetched = $productModel->findById($newId);
    $steps[] = 'findById(' . $newId . ') fetched: ' . ($fetched ? "{$fetched['name']} (\${$fetched['price']})" : 'not found');

    // 4. Test update()
    $productModel->update($newId, [
        'name'        => 'Wireless Presenter Pro',
        'description' => 'Updated laser presenter',
        'price'       => 42.00,
        'stock'       => 18,
    ]);
    $updated = $productModel->findById($newId);
    $steps[] = "update({$newId}) verified: " . ($updated ? "{$updated['name']} (\${$updated['price']}, stock {$updated['stock']})" : 'missing');

    // 5. Test validation exception on invalid input
    try {
        $productModel->create([
            'name'  => '   ',
            'price' => -10,
            'stock' => -2,
        ]);
    } catch (InvalidArgumentException $ex) {
        $validationError = $ex->getMessage();
        $steps[] = 'InvalidArgumentException caught for invalid product payload.';
    }

    // 6. Test delete()
    $productModel->delete($newId);
    $afterDelete = $productModel->findById($newId);
    $steps[] = "delete({$newId}) verified — findById returned: " . ($afterDelete === false ? 'false (deleted)' : 'still present');

    // 7. Final findAll()
    $products = $productModel->findAll();
} catch (PDOException $ex) {
    $dbError = 'Database connection or query failed: ' . $ex->getMessage();
}

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProductModel Test — Week 11 Exercise A</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f1f5f9; color: #1e293b; padding: 32px 20px; line-height: 1.6; }
        .container { max-width: 860px; margin: 0 auto; display: grid; gap: 20px; }
        .card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px 26px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06); }
        h1 { font-size: 1.6rem; color: #0f172a; margin-bottom: 4px; }
        .sub { color: #64748b; font-size: 0.9rem; margin-bottom: 16px; }
        .steps { list-style: none; display: grid; gap: 8px; }
        .steps li { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 10px 14px; border-radius: 8px; font-size: 0.92rem; }
        .alert-warn { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 10px; font-size: 0.92rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 0.92rem; }
        th { background: #f8fafc; color: #475569; font-size: 0.8rem; text-transform: uppercase; }
        .nav-pill { display: inline-block; margin-top: 8px; padding: 8px 14px; background: #1e3a8a; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.88rem; font-weight: 600; }
    </style>
</head>
<body>
    <main class="container">
        <section class="card">
            <h1>Exercise A: OOP Model &amp; ProductModel Verification</h1>
            <p class="sub">INS3064 · Week 11 · Tests <code>findAll()</code>, <code>create()</code>, <code>findById()</code>, <code>update()</code>, <code>delete()</code>, and <code>InvalidArgumentException</code></p>
            <a class="nav-pill" href="mvc_app/index.php">Open Exercise B &amp; C: MVC Mini Project &rarr;</a>
        </section>

        <?php if ($dbError !== ''): ?>
            <div class="alert-warn"><?= $e($dbError) ?></div>
        <?php else: ?>
            <section class="card">
                <h2 style="font-size: 1.15rem; margin-bottom: 12px;">Execution Trace</h2>
                <ul class="steps">
                    <?php foreach ($steps as $step): ?>
                        <li>✓ <?= $e($step) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <?php if ($validationError !== ''): ?>
                <section class="card">
                    <h2 style="font-size: 1.15rem; margin-bottom: 10px;">Caught Validation Exception</h2>
                    <div class="alert-warn"><?= $e($validationError) ?></div>
                </section>
            <?php endif; ?>

            <section class="card">
                <h2 style="font-size: 1.15rem;">Current Products in <code>test_db.products</code> (<?= count($products) ?>)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $row): ?>
                            <tr>
                                <td><?= $e($row['id']) ?></td>
                                <td><strong><?= $e($row['name']) ?></strong></td>
                                <td><?= $e($row['description'] ?? '—') ?></td>
                                <td>$<?= $e(number_format((float) $row['price'], 2)) ?></td>
                                <td><?= $e($row['stock']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
