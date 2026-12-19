<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 15 - Exercise B & C (AJAX App Database Config)
 * Date:         2026-12-19
 */

declare(strict_types=1);

error_reporting(E_ALL);

const AJAX_DB_HOST = '127.0.0.1';
const AJAX_DB_NAME = 'week15_ajax_app';
const AJAX_DB_USER = 'root';
const AJAX_DB_PASS = '';

/**
 * Connect to MySQL via PDO, creating database and sample products if needed.
 */
function getAjaxDB(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $serverPdo = new PDO(sprintf('mysql:host=%s;charset=utf8mb4', AJAX_DB_HOST), AJAX_DB_USER, AJAX_DB_PASS, $options);
    $serverPdo->exec(
        'CREATE DATABASE IF NOT EXISTS `' . AJAX_DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', AJAX_DB_HOST, AJAX_DB_NAME),
        AJAX_DB_USER,
        AJAX_DB_PASS,
        $options
    );

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INT UNSIGNED NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $count = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($count === 0) {
        $seed = $pdo->prepare('INSERT INTO products (name, price, stock) VALUES (:name, :price, :stock)');
        $samples = [
            ['Ergonomic Laptop Stand', 39.99, 25],
            ['Mechanical Keyboard RGB', 89.50, 14],
            ['USB-C 7-in-1 Hub', 44.00, 32],
            ['1080p Studio Webcam', 64.90, 18],
        ];
        foreach ($samples as [$name, $price, $stock]) {
            $seed->execute([
                ':name'  => $name,
                ':price' => $price,
                ':stock' => $stock,
            ]);
        }
    }

    return $pdo;
}
