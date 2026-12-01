<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise B & C: MVC Database Configuration (mvc_store)
 */

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS mvc_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE mvc_store');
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

    // Seed sample products once if table is empty
    $count = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($count === 0) {
        $seed = $pdo->prepare(
            'INSERT INTO products (name, description, price, stock) VALUES (:name, :description, :price, :stock)'
        );
        $samples = [
            ['MacBook Air M3',    'Lightweight 13-inch developer laptop with 16GB unified memory.', 1199.00, 12],
            ['Keychron K2 Pro',   'Wireless QMK/VIA hot-swappable mechanical keyboard.',             109.00, 24],
            ['Dell UltraSharp',   '27-inch 4K IPS USB-C hub monitor for crisp code readability.',    499.00,  8],
            ['Sony WH-1000XM5',   'Active noise-cancelling headphones for deep focus.',              329.00, 19],
        ];
        foreach ($samples as [$name, $desc, $price, $stock]) {
            $seed->execute([
                ':name'        => $name,
                ':description' => $desc,
                ':price'       => $price,
                ':stock'       => $stock,
            ]);
        }
    }
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database setup error: unable to connect to mvc_store.');
}
