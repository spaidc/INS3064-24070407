<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - In-Class Exercise A & B (Secure App Configuration)
 * Date:         2026-12-19
 *
 * Configures secure sessions, security headers, PDO database connection
 * (with real prepared statements), output escaping, and CSRF token helpers.
 */

declare(strict_types=1);

error_reporting(E_ALL);

/**
 * Send defensive HTTP security headers on every response.
 */
function sendSecurityHeaders(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; img-src 'self' data:");
}

sendSecurityHeaders();

// Secure session configuration before session_start()
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

const DB_HOST = '127.0.0.1';
const DB_NAME = 'week14_secure_app';
const DB_USER = 'root';
const DB_PASS = '';
const SECURE_UPLOAD_DIR = __DIR__ . '/secure_uploads';

/**
 * Create and return a hardened PDO connection, initializing schema on first run.
 */
function getDB(): PDO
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

    try {
        $serverDsn = sprintf('mysql:host=%s;charset=utf8mb4', DB_HOST);
        $bootstrap = new PDO($serverDsn, DB_USER, DB_PASS, $options);
        $bootstrap->exec(
            'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );

        $dbDsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
        $pdo = new PDO($dbDsn, DB_USER, DB_PASS, $options);

        initializeSchema($pdo);
    } catch (PDOException $ex) {
        error_log('Week 14 secure_app DB error: ' . $ex->getMessage());
        http_response_code(500);
        exit('Service temporarily unavailable. Please try again later.');
    }

    return $pdo;
}

/**
 * Ensure required tables and demo account exist.
 */
function initializeSchema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            bio VARCHAR(255) NOT NULL DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS uploaded_files (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            stored_name VARCHAR(100) NOT NULL UNIQUE,
            mime_type VARCHAR(100) NOT NULL,
            file_size INT UNSIGNED NOT NULL,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_uploaded_user FOREIGN KEY (user_id)
                REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO users (username, email, password_hash, bio) VALUES (:username, :email, :hash, :bio)'
        );
        $stmt->execute([
            ':username' => 'alice',
            ':email'    => 'alice@example.com',
            ':hash'     => password_hash('SecurePass123!', PASSWORD_DEFAULT),
            ':bio'      => 'Demo security student account.',
        ]);
    }
}

/**
 * Escape HTML special characters safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate a fresh cryptographically random CSRF token in session.
 */
function generateCSRFToken(): string
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

/**
 * Return the active CSRF token, creating one if absent.
 */
function getCSRFToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return generateCSRFToken();
    }

    return $_SESSION['csrf_token'];
}

/**
 * Validate a submitted CSRF token in constant time.
 */
function validateCSRFToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token) || !is_string($token)) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Render a hidden CSRF input field for HTML forms.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(getCSRFToken()) . '">';
}

/**
 * Enforce CSRF validation on POST requests and abort with 403 on failure.
 */
function verifyCSRF(): void
{
    $submitted = $_POST['csrf_token'] ?? null;
    if (!is_string($submitted) || !validateCSRFToken($submitted)) {
        http_response_code(403);
        exit('<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>403 Forbidden</title></head><body><h1>403 Forbidden</h1><p>Invalid or missing CSRF token.</p></body></html>');
    }
}

/**
 * Require an authenticated user session or redirect to login.
 */
function requireLogin(): array
{
    if (empty($_SESSION['user']['id'])) {
        $_SESSION['flash_error'] = 'Please log in to access this page.';
        header('Location: login.php');
        exit;
    }

    return $_SESSION['user'];
}
