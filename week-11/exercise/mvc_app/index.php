<?php
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Exercise B & C: MVC Front Controller & Router
 * Date:         2026-12-01
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

$controller = new ProductController($pdo);
$action = $_GET['action'] ?? 'list';

match ($action) {
    'list'   => $controller->list(),
    'detail' => $controller->detail((int) ($_GET['id'] ?? 0)),
    default  => $controller->notFound('Page not found'),
};
