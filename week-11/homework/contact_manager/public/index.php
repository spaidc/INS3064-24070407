<?php
session_start();
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Homework 11: Front Controller & Autoloader
 * Date:         2026-12-01
 */

use App\Controllers\ContactController;
use App\Core\Router;

// PSR-4 style autoloader mapping App\* namespaces to ../app/* directories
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

// Register Contact Manager routes
$router->get('/',       [ContactController::class, 'index']);
$router->get('/create', [ContactController::class, 'create']);
$router->post('/store', [ContactController::class, 'store']);
$router->get('/edit',   [ContactController::class, 'edit']);
$router->post('/update',[ContactController::class, 'update']);
$router->get('/delete', [ContactController::class, 'delete']);
$router->post('/delete',[ContactController::class, 'delete']);

$router->dispatch();
