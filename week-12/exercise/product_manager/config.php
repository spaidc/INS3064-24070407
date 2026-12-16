<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 12 — In-Class Exercise: Product Manager Config & Helpers
 * Date:         2026-12-16
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);

define('UPLOAD_DIR', __DIR__ . '/uploads');
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024); // 2 MB

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS week12_product_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE week12_product_manager');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS categories (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(100) NOT NULL UNIQUE,
            created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT            NOT NULL,
            name        VARCHAR(150)   NOT NULL,
            description TEXT           NULL,
            price       DECIMAL(10, 2) NOT NULL,
            stock       INT            NOT NULL DEFAULT 0,
            image       VARCHAR(255)   DEFAULT NULL,
            created_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_w12_ex_products_category
                FOREIGN KEY (category_id) REFERENCES categories(id)
                ON DELETE RESTRICT
                ON UPDATE CASCADE
        ) ENGINE=InnoDB'
    );

    // Seed 4 categories and 5 sample products once if empty
    $catCount = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    if ($catCount === 0) {
        $catStmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
        foreach (['Electronics', 'Books', 'Accessories', 'Home & Desk'] as $catName) {
            $catStmt->execute([':name' => $catName]);
        }
    }

    $prodCount = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($prodCount === 0) {
        $prodStmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, description, price, stock, image)
             VALUES (:category_id, :name, :description, :price, :stock, NULL)'
        );
        $samples = [
            [1, 'MacBook Pro 14',        'M3 Pro laptop for web and multimedia development', 1999.00, 7],
            [1, 'Sony WH-1000XM5',       'Wireless noise-cancelling studio headphones',       349.00, 18],
            [2, 'Modern PHP & MySQL',    'Practical guide to PDO, OOP, and SQL security',      42.50, 25],
            [3, 'Logitech MX Master 3S', 'Ergonomic wireless productivity mouse',              99.00, 6],
            [4, 'LED Monitor Light Bar', 'Glare-free USB-C desk lamp for late coding',         59.00, 14],
        ];
        foreach ($samples as [$catId, $name, $desc, $price, $stock]) {
            $prodStmt->execute([
                ':category_id' => $catId,
                ':name'        => $name,
                ':description' => $desc,
                ':price'       => $price,
                ':stock'       => $stock,
            ]);
        }
    }
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database error: unable to initialize week12_product_manager.');
}

function e(mixed $val): string
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['w12_ex_flash'] = ['type' => $type, 'message' => $message];
}

/**
 * @return array{type: string, message: string}|null
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['w12_ex_flash']) || !is_array($_SESSION['w12_ex_flash'])) {
        return null;
    }
    $flash = $_SESSION['w12_ex_flash'];
    unset($_SESSION['w12_ex_flash']);
    return $flash;
}

function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

/**
 * Validate product inputs and optional image upload (MIME + size + random hex filename).
 *
 * @return array{errors: array<string, string>, data: array<string, mixed>, uploadedFile: string|null}
 */
function validateAndProcessProduct(PDO $pdo, array $post, array $files): array
{
    $name        = trim((string) ($post['name'] ?? ''));
    $categoryId  = filter_var($post['category_id'] ?? null, FILTER_VALIDATE_INT);
    $priceRaw    = trim((string) ($post['price'] ?? ''));
    $stockRaw    = trim((string) ($post['stock'] ?? '0'));
    $description = trim((string) ($post['description'] ?? ''));

    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Product name is required.';
    } elseif (mb_strlen($name) > 150) {
        $errors['name'] = 'Product name must not exceed 150 characters.';
    }

    if ($categoryId === false || $categoryId === null || $categoryId <= 0) {
        $errors['category_id'] = 'Please select a valid category.';
    } else {
        $catCheck = $pdo->prepare('SELECT id FROM categories WHERE id = :id LIMIT 1');
        $catCheck->execute([':id' => $categoryId]);
        if (!$catCheck->fetch()) {
            $errors['category_id'] = 'Selected category does not exist.';
        }
    }

    if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
        $errors['price'] = 'Price must be greater than 0.';
    }

    $stockInt = filter_var($stockRaw, FILTER_VALIDATE_INT);
    if ($stockInt === false || $stockInt < 0) {
        $errors['stock'] = 'Stock must be a non-negative integer.';
    }

    $uploadedFile = null;

    // Validate image upload if a file was provided
    if (isset($files['image']) && $files['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $files['image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                $errors['image'] = 'Image file exceeds the 2 MB maximum size limit.';
            } else {
                $errors['image'] = 'File upload failed. Please try again.';
            }
        } elseif ($file['size'] > MAX_UPLOAD_BYTES) {
            $errors['image'] = 'Image file size must be 2 MB or less.';
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo !== false ? finfo_file($finfo, $file['tmp_name']) : false;
            if ($finfo !== false) {
                finfo_close($finfo);
            }

            $mimeToExt = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
            ];

            if ($mime === false || !array_key_exists($mime, $mimeToExt)) {
                $errors['image'] = 'Invalid image type. Only JPEG, PNG, GIF, and WEBP are allowed.';
            } elseif (empty($errors)) {
                $safeFilename = bin2hex(random_bytes(16)) . '.' . $mimeToExt[$mime];
                $destination = UPLOAD_DIR . '/' . $safeFilename;

                if (!move_uploaded_file($file['tmp_name'], $destination)) {
                    $errors['image'] = 'Unable to save uploaded image on the server.';
                } else {
                    $uploadedFile = $safeFilename;
                }
            }
        }
    }

    return [
        'errors'       => $errors,
        'uploadedFile' => $uploadedFile,
        'data'         => [
            'name'        => $name,
            'category_id' => $categoryId !== false && $categoryId !== null ? (int) $categoryId : 0,
            'price'       => $priceRaw,
            'stock'       => $stockRaw,
            'description' => $description,
        ],
    ];
}
