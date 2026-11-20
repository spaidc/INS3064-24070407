<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 10 — Homework 10: Contact Manager Configuration & Helpers
 * Date:         2026-11-20
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'contact_manager');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('CONTACT_GROUPS', ['General', 'Family', 'Friends', 'Work', 'Other']);

// Establish shared PDO connection
try {
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database connection failed. Please ensure MySQL is running and setup.sql has been imported.');
}

/**
 * Escape dynamic strings safely for HTML output.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Store a one-time flash message in the session.
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Retrieve and clear the current flash message if one exists.
 *
 * @return array{type: string, message: string}|null
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Redirect cleanly and terminate execution.
 */
function redirect(string $location): never
{
    header("Location: {$location}");
    exit;
}

/**
 * Validate contact form fields and verify email uniqueness via PDO.
 *
 * @return array{errors: array<string, string>, data: array<string, string>}
 */
function validateContactInput(PDO $pdo, array $input, ?int $excludeId = null): array
{
    $name      = trim((string) ($input['name'] ?? ''));
    $email     = trim((string) ($input['email'] ?? ''));
    $phone     = trim((string) ($input['phone'] ?? ''));
    $groupName = trim((string) ($input['group_name'] ?? 'General'));
    $notes     = trim((string) ($input['notes'] ?? ''));

    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors['name'] = 'Name must not exceed 100 characters.';
    }

    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (mb_strlen($email) > 150) {
        $errors['email'] = 'Email must not exceed 150 characters.';
    } else {
        // Check email uniqueness using a prepared statement
        if ($excludeId !== null) {
            $stmt = $pdo->prepare('SELECT id FROM contacts WHERE email = :email AND id <> :id LIMIT 1');
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $pdo->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
        }

        if ($stmt->fetch()) {
            $errors['email'] = 'This email address is already registered for another contact.';
        }
    }

    if ($phone !== '' && mb_strlen($phone) > 20) {
        $errors['phone'] = 'Phone number must not exceed 20 characters.';
    }

    if (!in_array($groupName, CONTACT_GROUPS, true)) {
        $groupName = 'General';
    }

    return [
        'errors' => $errors,
        'data'   => [
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'group_name' => $groupName,
            'notes'      => $notes,
        ],
    ];
}
