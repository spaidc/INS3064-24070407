<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: Auth Helper Class
 */

namespace App\Core;

use App\Models\UserModel;

class Auth
{
    private const COOKIE_NAME = 'remember_me';
    private const COOKIE_DAYS = 30;

    /**
     * Log a user in and regenerate the session ID & CSRF token to prevent fixation.
     *
     * @param array<string, mixed> $user
     */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        Csrf::generate();
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
    }

    /**
     * Log out the current user, clear remember token in DB & cookie, and destroy session.
     */
    public static function logout(): void
    {
        if (isset($_SESSION['user_id'])) {
            $userModel = new UserModel();
            $userModel->updateRememberToken((int) $_SESSION['user_id'], null);
        }

        self::clearRememberCookie();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Return true if the visitor has an active session or a valid remember-me cookie.
     */
    public static function check(): bool
    {
        if (isset($_SESSION['user_id'])) {
            return true;
        }
        return self::validateRememberMe();
    }

    /**
     * Return the currently authenticated user's record (without password hash).
     *
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        $userModel = new UserModel();
        return $userModel->findById((int) $_SESSION['user_id']);
    }

    /**
     * Issue a secure random remember-me token, store SHA-256 hash in DB, and set cookie.
     */
    public static function rememberMe(int $userId): void
    {
        $rawToken  = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        $userModel = new UserModel();
        $userModel->updateRememberToken($userId, $tokenHash);

        setcookie(self::COOKIE_NAME, $rawToken, [
            'expires'  => time() + (86400 * self::COOKIE_DAYS),
            'path'     => '/',
            'domain'   => '',
            'secure'   => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Validate remember_me cookie against hashed DB token and rotate token on auto-login.
     */
    public static function validateRememberMe(): bool
    {
        if (empty($_COOKIE[self::COOKIE_NAME]) || !is_string($_COOKIE[self::COOKIE_NAME])) {
            return false;
        }

        $cookieHash = hash('sha256', $_COOKIE[self::COOKIE_NAME]);
        $userModel = new UserModel();
        $user = $userModel->findByRememberTokenHash($cookieHash);

        if ($user === null || empty($user['remember_token']) || !hash_equals((string) $user['remember_token'], $cookieHash)) {
            self::clearRememberCookie();
            return false;
        }

        self::login($user);
        self::rememberMe((int) $user['id']);
        return true;
    }

    /**
     * Enforce authentication on protected routes.
     */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Please sign in to access that page.'];
            header('Location: index.php?route=/login');
            exit;
        }
    }

    /**
     * Redirect already authenticated users away from guest-only pages (/login, /register).
     */
    public static function requireGuest(): void
    {
        if (self::check()) {
            header('Location: index.php');
            exit;
        }
    }

    private static function clearRememberCookie(): void
    {
        setcookie(self::COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'domain'   => '',
            'secure'   => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private static function isHttps(): bool
    {
        return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    }
}
