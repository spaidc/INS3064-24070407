<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 15 — Homework 15: RESTful JSON API Controller
 * Date:         2026-12-19
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use Throwable;

class ApiController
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
        header('Content-Type: application/json; charset=utf-8');

        if (!Auth::check()) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Authentication required. Please log in again.',
            ], 401);
        }

        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->uploadDir     = dirname(__DIR__, 2) . '/public/uploads';

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * GET /api/products (?search=&category_id=)
     */
    public function productsIndex(): void
    {
        try {
            $search     = trim((string) ($_GET['search'] ?? ''));
            $catParam   = $_GET['category_id'] ?? '';
            $categoryId = ($catParam !== '' && filter_var($catParam, FILTER_VALIDATE_INT))
                ? (int) $catParam
                : null;

            $totalFiltered = $this->productModel->countFiltered($search, $categoryId);
            $totalCatalog  = $this->productModel->countFiltered('', null);
            $limit         = max(100, $totalFiltered);
            $products      = $this->productModel->getPaginated($search, $categoryId, $limit, 0);

            $formatted = array_map(fn (array $row): array => $this->formatProduct($row), $products);

            $this->jsonResponse([
                'success' => true,
                'data'    => $formatted,
                'meta'    => [
                    'count' => count($formatted),
                    'total' => $totalCatalog,
                ],
                'message' => 'Products loaded successfully.',
            ]);
        } catch (Throwable $ex) {
            error_log('ApiController::productsIndex error: ' . $ex->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to load products. Please try again.',
            ], 500);
        }
    }

    /**
     * POST /api/products (multipart FormData with optional image upload)
     */
    public function productsStore(): void
    {
        Csrf::verifyOrAbort();

        try {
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
                $this->jsonResponse([
                    'success' => false,
                    'errors'  => $errors,
                    'message' => 'Validation failed. Please check the highlighted fields.',
                ], 400);
            }

            $formData['image'] = $upload['filename'];
            $newId = (int) $this->productModel->create($formData);
            $created = $this->productModel->findById($newId);

            $this->jsonResponse([
                'success' => true,
                'data'    => $created !== null ? $this->formatProduct($created) : ['id' => $newId],
                'message' => 'Product created successfully.',
            ], 201);
        } catch (Throwable $ex) {
            error_log('ApiController::productsStore error: ' . $ex->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => 'Unable to save product due to a server error.',
            ], 500);
        }
    }

    /**
     * DELETE /api/products/{id} (or POST _method=DELETE)
     */
    public function productsDestroy(string $idParam): void
    {
        Csrf::verifyOrAbort();

        try {
            $id = filter_var($idParam, FILTER_VALIDATE_INT);
            if ($id === false || $id <= 0) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Invalid product identifier.',
                ], 400);
            }

            $existing = $this->productModel->findById($id);
            if ($existing === null) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Product not found.',
                ], 404);
            }

            if (!$this->productModel->delete($id)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Could not delete product.',
                ], 500);
            }

            if (!empty($existing['image'])) {
                $this->deleteImageFile((string) $existing['image']);
            }

            $this->jsonResponse([
                'success' => true,
                'data'    => ['id' => $id],
                'message' => 'Product deleted successfully.',
            ]);
        } catch (Throwable $ex) {
            error_log('ApiController::productsDestroy error: ' . $ex->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to delete product. Please try again.',
            ], 500);
        }
    }

    /**
     * GET /api/categories
     */
    public function categoriesIndex(): void
    {
        try {
            $categories = $this->categoryModel->getAllWithProductCount();
            $this->jsonResponse([
                'success' => true,
                'data'    => $categories,
                'message' => 'Categories loaded successfully.',
            ]);
        } catch (Throwable $ex) {
            error_log('ApiController::categoriesIndex error: ' . $ex->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to load categories.',
            ], 500);
        }
    }

    /**
     * Normalize a product record for JSON serialization.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function formatProduct(array $row): array
    {
        $imageName = !empty($row['image']) ? basename((string) $row['image']) : null;
        $hasImage = $imageName !== null && is_file($this->uploadDir . '/' . $imageName);

        return [
            'id'            => (int) $row['id'],
            'name'          => (string) $row['name'],
            'description'   => (string) ($row['description'] ?? ''),
            'price'         => number_format((float) $row['price'], 2, '.', ''),
            'category_id'   => $row['category_id'] !== null ? (int) $row['category_id'] : null,
            'category_name' => $row['category_name'] !== null ? (string) $row['category_name'] : 'Uncategorized',
            'image'         => $hasImage ? $imageName : null,
            'image_url'     => $hasImage ? 'uploads/' . $imageName : null,
            'created_at'    => (string) ($row['created_at'] ?? ''),
        ];
    }

    /**
     * Validate uploaded image bytes and store under a random hex filename.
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

        $ext   = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo !== false ? finfo_file($finfo, (string) $file['tmp_name']) : false;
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
        $safeName     = bin2hex(random_bytes(16)) . '.' . $canonicalExt;
        $targetPath   = $this->uploadDir . '/' . $safeName;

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
        $fullPath = $this->uploadDir . '/' . basename($filename);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function jsonResponse(array $payload, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
