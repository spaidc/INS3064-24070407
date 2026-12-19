<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 15 - Exercise B (AJAX Product JSON API)
 * Date:         2026-12-19
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

/**
 * Emit a structured JSON response and exit cleanly.
 *
 * @param array<string, mixed> $payload
 */
function sendJson(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = getAjaxDB();
    $action = (string) ($_GET['action'] ?? $_POST['action'] ?? 'list');
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($action === 'list' && $method === 'GET') {
        $stmt = $pdo->query('SELECT id, name, price, stock, created_at FROM products ORDER BY id DESC');
        $products = $stmt->fetchAll();

        sendJson([
            'success'  => true,
            'products' => $products,
            'count'    => count($products),
        ]);
    }

    if ($action === 'add' && $method === 'POST') {
        $name     = trim((string) ($_POST['name'] ?? ''));
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $stockRaw = trim((string) ($_POST['stock'] ?? ''));

        $errors = [];

        if ($name === '') {
            $errors[] = 'Product name is required.';
        } elseif (mb_strlen($name) > 150) {
            $errors[] = 'Product name must not exceed 150 characters.';
        }

        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
            $errors[] = 'Price must be a number greater than 0.';
        }

        $stockVal = filter_var($stockRaw, FILTER_VALIDATE_INT);
        if ($stockVal === false || $stockVal < 0) {
            $errors[] = 'Stock must be a non-negative integer.';
        }

        if (!empty($errors)) {
            sendJson([
                'success' => false,
                'errors'  => $errors,
                'message' => implode(' ', $errors),
            ], 400);
        }

        $stmt = $pdo->prepare('INSERT INTO products (name, price, stock) VALUES (:name, :price, :stock)');
        $stmt->execute([
            ':name'  => $name,
            ':price' => round((float) $priceRaw, 2),
            ':stock' => $stockVal,
        ]);

        sendJson([
            'success' => true,
            'id'      => (int) $pdo->lastInsertId(),
            'message' => 'Product added successfully.',
        ], 201);
    }

    if ($action === 'delete' && $method === 'POST') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            sendJson([
                'success' => false,
                'error'   => 'Valid product ID is required.',
            ], 400);
        }

        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() === 0) {
            sendJson([
                'success' => false,
                'error'   => 'Product not found.',
            ], 404);
        }

        sendJson([
            'success' => true,
            'message' => 'Product deleted successfully.',
        ]);
    }

    sendJson([
        'success' => false,
        'error'   => 'Unsupported API action or HTTP method.',
    ], 400);
} catch (Throwable $ex) {
    error_log('Week 15 ajax_app api.php error: ' . $ex->getMessage());
    sendJson([
        'success' => false,
        'error'   => 'Internal server error. Please try again later.',
    ], 500);
}
