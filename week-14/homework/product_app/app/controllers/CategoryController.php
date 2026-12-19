<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: CategoryController
 */

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\CategoryModel;

class CategoryController extends Controller
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        Auth::requireAuth();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void
    {
        $categories = $this->categoryModel->getAllWithProductCount();
        $this->render('categories/index', [
            'pageTitle'  => 'Categories',
            'categories' => $categories,
        ]);
    }

    public function create(): void
    {
        $this->render('categories/create', [
            'pageTitle' => 'Add Category',
            'errors'    => [],
            'formData'  => ['name' => '', 'description' => ''],
        ]);
    }

    public function store(): void
    {
        Csrf::verifyOrAbort();
        $validation = $this->categoryModel->validate($_POST);
        $errors     = $validation['errors'];
        $formData   = $validation['data'];

        if (!empty($errors)) {
            $this->render('categories/create', [
                'pageTitle' => 'Add Category',
                'errors'    => $errors,
                'formData'  => $formData,
            ]);
            return;
        }

        $this->categoryModel->create($formData);
        $this->setFlash('success', "Category '{$formData['name']}' created successfully!");
        $this->redirect('index.php?route=/categories');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $category = ($id !== false && $id !== null && $id > 0)
            ? $this->categoryModel->findById($id)
            : null;

        $this->render('categories/edit', [
            'pageTitle' => 'Edit Category',
            'category'  => $category,
            'errors'    => [],
            'formData'  => [
                'name'        => (string) ($category['name'] ?? ''),
                'description' => (string) ($category['description'] ?? ''),
            ],
        ]);
    }

    public function update(): void
    {
        Csrf::verifyOrAbort();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id <= 0) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        }

        $category = ($id !== false && $id !== null && $id > 0)
            ? $this->categoryModel->findById($id)
            : null;

        if ($category === null) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect('index.php?route=/categories');
        }

        $validation = $this->categoryModel->validate($_POST, (int) $category['id']);
        $errors     = $validation['errors'];
        $formData   = $validation['data'];

        if (!empty($errors)) {
            $this->render('categories/edit', [
                'pageTitle' => 'Edit Category',
                'category'  => $category,
                'errors'    => $errors,
                'formData'  => $formData,
            ]);
            return;
        }

        $this->categoryModel->update((int) $category['id'], $formData);
        $this->setFlash('success', "Category '{$formData['name']}' updated successfully!");
        $this->redirect('index.php?route=/categories');
    }

    public function delete(): void
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verifyOrAbort();
            $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($deleteId === false || $deleteId === null || $deleteId <= 0) {
                $this->setFlash('error', 'Invalid category ID.');
                $this->redirect('index.php?route=/categories');
            }

            if ($this->categoryModel->delete($deleteId)) {
                $this->setFlash('success', 'Category deleted successfully! Any linked products now have no category.');
            } else {
                $this->setFlash('error', 'Category not found.');
            }
            $this->redirect('index.php?route=/categories');
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $category = ($id !== false && $id !== null && $id > 0)
            ? $this->categoryModel->findById($id)
            : null;

        $this->render('categories/delete', [
            'pageTitle' => 'Delete Category',
            'category'  => $category,
        ]);
    }
}
