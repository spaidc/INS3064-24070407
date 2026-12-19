<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Exercise A & B: Logout & Token Cleanup
 */

require_once __DIR__ . '/config.php';

// Delete remember-me token from DB if present
if (!empty($_COOKIE['remember_me']) && is_string($_COOKIE['remember_me'])) {
    $tokenHash = hash('sha256', $_COOKIE['remember_me']);
    $stmt = $pdo->prepare('DELETE FROM remember_tokens WHERE token_hash = :token_hash');
    $stmt->execute([':token_hash' => $tokenHash]);
}

clearRememberCookie();

$_SESSION = [];
session_destroy();

session_start();
setFlash('success', 'You have been logged out.');
redirect('login.php');
