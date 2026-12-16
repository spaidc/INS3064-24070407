<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: Base Controller
 */

namespace App\Core;

abstract class Controller
{
    /**
     * Render a view template wrapped inside app/views/layout.php.
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): void
    {
        $e = static fn (mixed $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
        $flash = $this->popFlash();

        extract($data, EXTR_SKIP);

        ob_start();
        require dirname(__DIR__) . "/views/{$view}.php";
        $content = ob_get_clean();

        require dirname(__DIR__) . '/views/layout.php';
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * @return array{type: string, message: string}|null
     */
    protected function popFlash(): ?array
    {
        if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function redirect(string $url): never
    {
        header("Location: {$url}");
        exit;
    }
}
