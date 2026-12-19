<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: ProductController
 */

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends Controller
{
    private const MAX_UPLOAD_BYTES = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_MIME_EXT = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png'  => ['png'],
        'image/gif'  => ['gif'],
        'image/webp' => ['webp'],
    ];

    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private string $uploadDir;

    public function __construct()
    {
        Auth::requireAuth();
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->uploadDir     = dirname(__DIR__, 2) . '/public/uploads';

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function index(): void
    {
        $search     = trim((string) ($_GET['search'] ?? ''));
        $catParam   = $_GET['category_id'] ?? '';
        $categoryId = ($catParam !== '' && filter_var($catParam, FILTER_VALIDATE_INT))
            ? (int) $catParam
            : null;

        $pageParam = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        $page      = ($pageParam !== false && $pageParam !== null && $pageParam > 0) ? $pageParam : 1;

        $perPage       = ProductModel::PER_PAGE;
        $totalProducts = $this->productModel->countFiltered($search, $categoryId);
        $totalPages    = max(1, (int) ceil($totalProducts / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;

        $products   = $this->productModel->getPaginated($search, $categoryId, $perPage, $offset);
        $categories = $this->categoryModel->getAllForDropdown();

        $showFrom = $totalProducts > 0 ? $offset + 1 : 0;
        $showTo   = $totalProducts > 0 ? $offset + count($products) : 0;

        $this->render('products/index', [
            'pageTitle'     => 'Products',
            'products'      => $products,
            'categories'    => $categories,
            'search'        => $search,
            'categoryId'    => $categoryId,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'totalProducts' => $totalProducts,
            'showFrom'      => $showFrom,
            'showTo'        => $showTo,
        ]);
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = ($id !== false && $id !== null && $id > 0)
            ? $this->productModel->findById($id)
            : null;

        if ($product === null) {
            http_response_code(404);
        }

        $this->render('products/show', [
            'pageTitle' => $product ? $product['name'] : 'Product Not Found',
            'product'   => $product,
        ]);
    }

    public function create(): void
    {
        $categories = $this->categoryModel->getAllForDropdown();
        $this->render('products/create', [
            'pageTitle'  => 'Add Product',
            'categories' => $categories,
            'errors'     => [],
            'formData'   => [
                'name'        => '',
                'description' => '',
                'price'       => '',
                'category_id' => $categories[0]['id'] ?? '',
            ],
        ]);
    }

    public function store(): void
    {
        Csrf::verifyOrAbort();
        $validation = $this->productModel->validate($_POST, $this->categoryModel);
        $errors     = $validation['errors'];
        $formData   = $validation['data'];

        $upload = $this->processImageUpload($_FILES['image'] ?? null);
        if ($upload['error'] !== null) {
            $errors['image'] = $upload['error'];
        }

        if (!empty($errors)) {
            if ($upload['filename'] !== null) {
                $this->deleteImageFile($upload['filename']);
            }
            $this->render('products/create', [
                'pageTitle'  => 'Add Product',
                'categories' => $this->categoryModel->getAllForDropdown(),
                'errors'     => $errors,
                'formData'   => $formData,
            ]);
            return;
        }

        $formData['image'] = $upload['filename'];
        $this->productModel->create($formData);

        $this->setFlash('success', "Product '{$formData['name']}' created successfully!");
        $this->redirect('index.php');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = ($id !== false && $id !== null && $id > 0)
            ? $this->productModel->findById($id)
            : null;

        $this->render('products/edit', [
            'pageTitle'  => 'Edit Product',
            'product'    => $product,
            'categories' => $this->categoryModel->getAllForDropdown(),
            'errors'     => [],
            'formData'   => [
                'name'        => (string) ($product['name'] ?? ''),
                'description' => (string) ($product['description'] ?? ''),
                'price'       => (string) ($product['price'] ?? ''),
                'category_id' => $product['category_id'] ?? '',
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

        $product = ($id !== false && $id !== null && $id > 0)
            ? $this->productModel->findById($id)
            : null;

        if ($product === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('index.php');
        }

        $validation = $this->productModel->validate($_POST, $this->categoryModel);
        $errors     = $validation['errors'];
        $formData   = $validation['data'];

        $upload = $this->processImageUpload($_FILES['image'] ?? null);
        if ($upload['error'] !== null) {
            $errors['image'] = $upload['error'];
        }

        if (!empty($errors)) {
            if ($upload['filename'] !== null) {
                $this->deleteImageFile($upload['filename']);
            }
            $this->render('products/edit', [
                'pageTitle'  => 'Edit Product',
                'product'    => $product,
                'categories' => $this->categoryModel->getAllForDropdown(),
                'errors'     => $errors,
                'formData'   => $formData,
            ]);
            return;
        }

        $finalImage = $product['image'];
        if ($upload['filename'] !== null) {
            $this->deleteImageFile($product['image']);
            $finalImage = $upload['filename'];
        }

        $formData['image'] = $finalImage;
        $this->productModel->update((int) $product['id'], $formData);

        $this->setFlash('success', "Product '{$formData['name']}' updated successfully!");
        $this->redirect('index.php');
    }

    public function delete(): void
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verifyOrAbort();
            $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($deleteId === false || $deleteId === null || $deleteId <= 0) {
                $this->setFlash('error', 'Invalid product ID.');
                $this->redirect('index.php');
            }

            $existing = $this->productModel->findById($deleteId);
            if ($this->productModel->delete($deleteId)) {
                if ($existing && !empty($existing['image'])) {
                    $this->deleteImageFile((string) $existing['image']);
                }
                $this->setFlash('success', 'Product deleted successfully!');
            } else {
                $this->setFlash('error', 'Product not found.');
            }
            $this->redirect('index.php');
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = ($id !== false && $id !== null && $id > 0)
            ? $this->productModel->findById($id)
            : null;

        $this->render('products/delete', [
            'pageTitle' => 'Delete Product',
            'product'   => $product,
        ]);
    }

    /**
     * Validate extension + finfo_file() MIME + getimagesize() + max 2 MB,
     * then store under a randomized hex filename.
     *
     * @return array{filename: string|null, error: string|null}
     */
    private function processImageUpload(?array $file): array
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                return ['filename' => null, 'error' => 'Image file exceeds the 2 MB size limit.'];
            }
            return ['filename' => null, 'error' => 'Image upload failed. Please try again.'];
        }

        if ((int) $file['size'] > self::MAX_UPLOAD_BYTES) {
            return ['filename' => null, 'error' => 'Image file size must not exceed 2 MB.'];
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo !== false ? finfo_file($finfo, (string) $file['tmp_name']) : false;
        if ($finfo !== false) {
            finfo_close($finfo);
        }

        if ($mime === false || !isset(self::ALLOWED_MIME_EXT[$mime])) {
            return ['filename' => null, 'error' => 'Invalid file type. Only JPEG, PNG, GIF, and WEBP images are allowed.'];
        }

        if (!in_array($ext, self::ALLOWED_MIME_EXT[$mime], true)) {
            return ['filename' => null, 'error' => 'File extension does not match the detected image format.'];
        }

        if (@getimagesize((string) $file['tmp_name']) === false) {
            return ['filename' => null, 'error' => 'Uploaded file is not a valid image.'];
        }

        $canonicalExt = self::ALLOWED_MIME_EXT[$mime][0];
        $safeName = bin2hex(random_bytes(16)) . '.' . $canonicalExt;
        $targetPath = $this->uploadDir . '/' . $safeName;

        if (!move_uploaded_file((string) $file['tmp_name'], $targetPath)) {
            return ['filename' => null, 'error' => 'Failed to save uploaded image on the server.'];
        }

        return ['filename' => $safeName, 'error' => null];
    }

    private function deleteImageFile(?string $filename): void
    {
        if ($filename === null || $filename === '') {
            return;
        }
        $safeBase = basename($filename);
        $fullPath = $this->uploadDir . '/' . $safeBase;
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}
