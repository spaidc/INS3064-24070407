<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 14 — Homework 14: CSRF Protection Helper
 * Date:         2026-12-19
 */

declare(strict_types=1);

namespace App\Core;

class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    /**
     * Generate and store a fresh cryptographically random 256-bit CSRF token.
     */
    public static function generate(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::SESSION_KEY] = $token;
        return $token;
    }

    /**
     * Return the active session CSRF token, generating one if none exists yet.
     */
    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($_SESSION[self::SESSION_KEY])) {
            return self::generate();
        }

        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Render a hidden HTML input containing the active CSRF token.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8')
            . '">';
    }

    /**
     * Validate a submitted CSRF token against the session token in constant time.
     */
    public static function validate(?string $submittedToken): bool
    {
        if (
            empty($_SESSION[self::SESSION_KEY])
            || !is_string($_SESSION[self::SESSION_KEY])
            || $submittedToken === null
            || $submittedToken === ''
        ) {
            return false;
        }

        return hash_equals($_SESSION[self::SESSION_KEY], $submittedToken);
    }

    /**
     * Require a valid CSRF token on state-changing requests (POST form or X-CSRF-Token header).
     * Returns JSON 403 for AJAX requests or HTML 403 for standard form submissions.
     */
    public static function verifyOrAbort(): void
    {
        $headerToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        $postToken   = $_POST['csrf_token'] ?? null;
        $submitted   = is_string($headerToken) && $headerToken !== '' ? $headerToken : $postToken;

        if (!is_string($submitted) || !self::validate($submitted)) {
            http_response_code(403);

            $isAjax = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                exit(json_encode([
                    'success' => false,
                    'message' => 'Invalid or missing CSRF security token. Please refresh the page.',
                ], JSON_UNESCAPED_UNICODE));
            }

            exit(
                '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>403 Forbidden</title></head>'
                . '<body style="font-family:sans-serif;padding:2rem;">'
                . '<h1>403 Forbidden</h1>'
                . '<p>Invalid or missing CSRF security token. Please reload the form and try again.</p>'
                . '<p><a href="index.php">Return to Product App</a></p>'
                . '</body></html>'
            );
        }
    }
}
