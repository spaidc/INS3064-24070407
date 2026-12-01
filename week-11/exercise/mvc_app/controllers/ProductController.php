<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise B & C: ProductController
 */

require_once dirname(__DIR__) . '/models/Product.php';
require_once dirname(__DIR__) . '/views/ProductListView.php';
require_once dirname(__DIR__) . '/views/ProductDetailView.php';
require_once dirname(__DIR__) . '/views/ErrorView.php';

class ProductController
{
    private Product $productModel;

    public function __construct(PDO $pdo)
    {
        $this->productModel = new Product($pdo);
    }

    /**
     * Display all products using ProductListView (Exercise C).
     */
    public function list(): void
    {
        $products = $this->productModel->getAll();
        $view = new ProductListView();
        echo $view->render(['products' => $products]);
    }

    /**
     * Display a single product using ProductDetailView (Exercise C).
     */
    public function detail(int $id): void
    {
        $product = $id > 0 ? $this->productModel->getById($id) : null;
        if ($product === null) {
            http_response_code(404);
        }
        $view = new ProductDetailView();
        echo $view->render(['product' => $product]);
    }

    /**
     * Render a 404 error page for unknown routes using ErrorView.
     */
    public function notFound(string $message = 'Page not found'): void
    {
        http_response_code(404);
        $view = new ErrorView();
        echo $view->render(['code' => 404, 'message' => $message]);
    }
}
