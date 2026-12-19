<?php
session_start();
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 13 — Homework 13: Product App + Authentication Front Controller
 * Date:         2026-12-19
 */

use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Core\Router;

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

$router->dispatch();
