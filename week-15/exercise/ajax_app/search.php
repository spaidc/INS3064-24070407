<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 15 - Exercise C Bonus (Live Search JSON Endpoint)
 * Date:         2026-12-19
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

try {
    $pdo = getAjaxDB();
    $query = trim((string) ($_GET['q'] ?? ''));

    $total = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

    if ($query === '') {
        $stmt = $pdo->query('SELECT id, name, price, stock, created_at FROM products ORDER BY id DESC');
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, name, price, stock, created_at FROM products WHERE name LIKE :query ORDER BY id DESC'
        );
        $stmt->execute([':query' => '%' . $query . '%']);
    }

    $products = $stmt->fetchAll();

    echo json_encode([
        'success'  => true,
        'query'    => $query,
        'products' => $products,
        'count'    => count($products),
        'total'    => $total,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $ex) {
    error_log('Week 15 ajax_app search.php error: ' . $ex->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Search failed due to a server error.',
    ], JSON_UNESCAPED_UNICODE);
}
