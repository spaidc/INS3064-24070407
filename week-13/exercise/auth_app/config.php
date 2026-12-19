<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 13 — In-Class Exercises A, B, and C: Auth Config
 * Date:         2026-12-19
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS week13_auth_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE week13_auth_app');

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id            INT AUTO_INCREMENT PRIMARY KEY,
            username      VARCHAR(50)  NOT NULL UNIQUE,
            email         VARCHAR(120) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
            created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB"
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS remember_tokens (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            user_id    INT         NOT NULL,
            token_hash VARCHAR(64) NOT NULL,
            expires_at DATETIME    NOT NULL,
            created_at TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_token_hash (token_hash),
            CONSTRAINT fk_remember_user
                FOREIGN KEY (user_id) REFERENCES users(id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB'
    );

    // Seed default admin and student accounts if missing
    $seedUsers = [
        ['admin',   'admin@vnuis.edu.vn',   'admin123',   'admin'],
        ['student', 'student@vnuis.edu.vn', 'student123', 'user'],
    ];

    $checkStmt = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
    $insertStmt = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)'
    );

    foreach ($seedUsers as [$uname, $uemail, $upass, $urole]) {
        $checkStmt->execute([':username' => $uname]);
        if (!$checkStmt->fetch()) {
            $insertStmt->execute([
                ':username'      => $uname,
                ':email'         => $uemail,
                ':password_hash' => password_hash($upass, PASSWORD_DEFAULT),
                ':role'          => $urole,
            ]);
        }
    }
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database error: unable to initialize week13_auth_app.');
}

// ============================================================================
// HELPER FUNCTIONS
// ============================================================================
function e(mixed $val): string
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['w13_ex_flash'] = ['type' => $type, 'message' => $message];
}

/**
 * @return array{type: string, message: string}|null
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['w13_ex_flash']) || !is_array($_SESSION['w13_ex_flash'])) {
        return null;
    }
    $flash = $_SESSION['w13_ex_flash'];
    unset($_SESSION['w13_ex_flash']);
    return $flash;
}

function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

function isHttpsRequest(): bool
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

function issueRememberToken(PDO $pdo, int $userId): void
{
    $rawToken  = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $rawToken);
    $expiresAt = date('Y-m-d H:i:s', time() + 86400 * 30);

    $stmt = $pdo->prepare(
        'INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (:user_id, :token_hash, :expires_at)'
    );
    $stmt->execute([
        ':user_id'    => $userId,
        ':token_hash' => $tokenHash,
        ':expires_at' => $expiresAt,
    ]);

    setcookie('remember_me', $rawToken, [
        'expires'  => time() + 86400 * 30,
        'path'     => '/',
        'domain'   => '',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clearRememberCookie(): void
{
    setcookie('remember_me', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'domain'   => '',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please sign in to access this page.');
        redirect('login.php');
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        redirect('unauthorized.php');
    }
}

// ============================================================================
// EXERCISE B: AUTO-LOGIN VIA REMEMBER ME COOKIE WITH TOKEN ROTATION
// ============================================================================
if (!isLoggedIn() && !empty($_COOKIE['remember_me']) && is_string($_COOKIE['remember_me'])) {
    $cookieTokenHash = hash('sha256', $_COOKIE['remember_me']);

    $tokStmt = $pdo->prepare(
        'SELECT rt.id AS token_id, u.id AS user_id, u.username, u.role
         FROM remember_tokens rt
         INNER JOIN users u ON rt.user_id = u.id
         WHERE rt.token_hash = :token_hash AND rt.expires_at > NOW()
         LIMIT 1'
    );
    $tokStmt->execute([':token_hash' => $cookieTokenHash]);
    $tokenRow = $tokStmt->fetch();

    if ($tokenRow) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $tokenRow['user_id'];
        $_SESSION['username'] = (string) $tokenRow['username'];
        $_SESSION['role']     = (string) $tokenRow['role'];

        // Rotate token: delete used token and issue a fresh one
        $delTok = $pdo->prepare('DELETE FROM remember_tokens WHERE id = :id');
        $delTok->execute([':id' => (int) $tokenRow['token_id']]);
        issueRememberToken($pdo, (int) $tokenRow['user_id']);
    } else {
        clearRememberCookie();
    }
}
