<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Homework 11: Front-Controller Router
 * Date:         2026-12-01
 */

namespace App\Core;

class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = [];

    /**
     * Register a route for an HTTP method and path.
     *
     * @param array{0: class-string, 1: string} $handler
     */
    public function add(string $method, string $path, array $handler): void
    {
        $upperMethod = strtoupper($method);
        $normalizedPath = $this->normalizePath($path);
        $this->routes[$upperMethod][$normalizedPath] = $handler;
    }

    /**
     * Register a GET route.
     *
     * @param array{0: class-string, 1: string} $handler
     */
    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /**
     * Register a POST route.
     *
     * @param array{0: class-string, 1: string} $handler
     */
    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /**
     * Resolve the incoming request route and dispatch it to the matched controller action.
     */
    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = $this->resolveCurrentPath();

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo '<h1>404 — Page Not Found</h1><p><a href="index.php">Return to Contact Directory</a></p>';
            return;
        }

        [$controllerClass, $action] = $this->routes[$method][$path];
        $controller = new $controllerClass();
        $controller->$action();
    }

    /**
     * Determine the active route path from ?route=... or PATH_INFO / REQUEST_URI.
     */
    private function resolveCurrentPath(): string
    {
        if (isset($_GET['route']) && is_string($_GET['route'])) {
            return $this->normalizePath($_GET['route']);
        }

        if (!empty($_SERVER['PATH_INFO'])) {
            return $this->normalizePath((string) $_SERVER['PATH_INFO']);
        }

        $uriPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

        if ($scriptDir !== '' && str_starts_with($uriPath, $scriptDir)) {
            $uriPath = substr($uriPath, strlen($scriptDir));
        }
        if (str_starts_with($uriPath, '/index.php')) {
            $uriPath = substr($uriPath, strlen('/index.php'));
        }

        return $this->normalizePath($uriPath);
    }

    /**
     * Normalize paths and support optional /contacts/* aliases.
     */
    private function normalizePath(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        if ($trimmed === '/contacts') {
            return '/';
        }
        if (str_starts_with($trimmed, '/contacts/')) {
            return substr($trimmed, strlen('/contacts'));
        }
        return $trimmed === '' ? '/' : $trimmed;
    }
}
