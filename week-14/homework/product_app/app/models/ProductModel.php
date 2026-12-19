<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: ProductModel
 */

namespace App\Models;

use PDO;

class ProductModel extends Model
{
    public const PER_PAGE = 10;

    /**
     * Count products matching optional search term and category filter.
     */
    public function countFiltered(string $search = '', ?int $categoryId = null): int
    {
        [$whereSql, $params] = $this->buildFilterClause($search, $categoryId);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products p {$whereSql}");
        foreach ($params as $key => [$value, $type]) {
            $stmt->bindValue($key, $value, $type);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * Fetch a paginated page of products matching search & category filter.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(string $search = '', ?int $categoryId = null, int $limit = self::PER_PAGE, int $offset = 0): array
    {
        [$whereSql, $params] = $this->buildFilterClause($search, $categoryId);

        $sql = "SELECT p.id, p.name, p.description, p.price, p.category_id, p.image,
                       p.created_at, p.updated_at, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                {$whereSql}
                ORDER BY p.id DESC
                LIMIT :offset, :limit";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => [$value, $type]) {
            $stmt->bindValue($key, $value, $type);
        }
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Find a single product with its category name.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.id, p.name, p.description, p.price, p.category_id, p.image,
                    p.created_at, p.updated_at, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Validate product fields before create/update.
     *
     * @return array{errors: array<string, string>, data: array<string, mixed>}
     */
    public function validate(array $input, CategoryModel $categoryModel): array
    {
        $name        = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $priceRaw    = trim((string) ($input['price'] ?? ''));
        $catRaw      = $input['category_id'] ?? '';

        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Product name is required.';
        } elseif (mb_strlen($name) > 200) {
            $errors['name'] = 'Product name must not exceed 200 characters.';
        }

        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
            $errors['price'] = 'Price must be a valid number greater than 0.';
        }

        $categoryId = null;
        if ($catRaw !== '' && $catRaw !== null) {
            $catInt = filter_var($catRaw, FILTER_VALIDATE_INT);
            if ($catInt === false || $catInt <= 0 || $categoryModel->findById($catInt) === null) {
                $errors['category_id'] = 'Selected category does not exist.';
            } else {
                $categoryId = $catInt;
            }
        }

        return [
            'errors' => $errors,
            'data'   => [
                'name'        => $name,
                'description' => $description,
                'price'       => $priceRaw,
                'category_id' => $categoryId,
            ],
        ];
    }

    public function create(array $data): int|string
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, description, price, category_id, image)
             VALUES (:name, :description, :price, :category_id, :image)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'] !== '' ? $data['description'] : null,
            ':price'       => round((float) $data['price'], 2),
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'] ?? null,
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET name = :name,
                 description = :description,
                 price = :price,
                 category_id = :category_id,
                 image = :image
             WHERE id = :id'
        );
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'] !== '' ? $data['description'] : null,
            ':price'       => round((float) $data['price'], 2),
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'] ?? null,
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Build dynamic WHERE clause and bound parameter metadata safely.
     *
     * @return array{0: string, 1: array<string, array{0: mixed, 1: int}>}
     */
    private function buildFilterClause(string $search, ?int $categoryId): array
    {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = 'p.name LIKE :search';
            $params[':search'] = ['%' . $search . '%', PDO::PARAM_STR];
        }

        if ($categoryId !== null && $categoryId > 0) {
            $conditions[] = 'p.category_id = :category_id';
            $params[':category_id'] = [$categoryId, PDO::PARAM_INT];
        }

        $whereSql = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$whereSql, $params];
    }
}
