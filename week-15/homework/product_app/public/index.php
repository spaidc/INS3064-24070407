<?php
declare(strict_types=1);
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 15 — Homework 15: Product App + jQuery AJAX Front Controller
 * Date:         2026-12-19
 */

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Core\Router;
use App\Core\Security;

spl_autoload_register(static function (string $className): void {
    $prefix = 'App\\';
    if (!str_starts_with($className, $prefix)) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $parts = explode('\\', $relativeClass);
    $fileName = array_pop($parts);
    $subDir = strtolower(implode('/', $parts));

    $filePath = dirname(__DIR__) . '/app/' . ($subDir !== '' ? $subDir . '/' : '') . $fileName . '.php';
    if (file_exists($filePath)) {
        require_once $filePath;
    }
});

// Send HTTP security headers on every response before output
Security::sendHeaders();

// Harden session cookie attributes before starting session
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

$router = new Router();

// Authentication routes (guest/logout)
$router->get('/login',     [AuthController::class, 'showLogin']);
$router->post('/login',    [AuthController::class, 'login']);
$router->get('/register',  [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout',    [AuthController::class, 'logout']);
$router->post('/logout',   [AuthController::class, 'logout']);

// Protected user profile & password routes
$router->get('/profile',                 [UserController::class, 'profile']);
$router->post('/profile/update',         [UserController::class, 'updateProfile']);
$router->get('/change-password',         [UserController::class, 'showChangePassword']);
$router->post('/change-password/update', [UserController::class, 'changePassword']);

// Protected product routes
$router->get('/',                 [ProductController::class, 'index']);
$router->get('/products',         [ProductController::class, 'index']);
$router->get('/products/show',    [ProductController::class, 'show']);
$router->get('/products/create',  [ProductController::class, 'create']);
$router->post('/products/store',  [ProductController::class, 'store']);
$router->get('/products/edit',    [ProductController::class, 'edit']);
$router->post('/products/update', [ProductController::class, 'update']);
$router->get('/products/delete',  [ProductController::class, 'delete']);
$router->post('/products/delete', [ProductController::class, 'delete']);

// Protected category routes
$router->get('/categories',         [CategoryController::class, 'index']);
$router->get('/categories/create',  [CategoryController::class, 'create']);
$router->post('/categories/store',  [CategoryController::class, 'store']);
$router->get('/categories/edit',    [CategoryController::class, 'edit']);
$router->post('/categories/update', [CategoryController::class, 'update']);
$router->get('/categories/delete',  [CategoryController::class, 'delete']);
$router->post('/categories/delete', [CategoryController::class, 'delete']);

// Authenticated JSON API routes (Week 15 AJAX endpoints)
$router->get('/api/products',         [ApiController::class, 'productsIndex']);
$router->post('/api/products',        [ApiController::class, 'productsStore']);
$router->delete('/api/products/{id}', [ApiController::class, 'productsDestroy']);
$router->get('/api/categories',       [ApiController::class, 'categoriesIndex']);

$router->dispatch();
