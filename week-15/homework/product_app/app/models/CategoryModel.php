<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 12 — Homework 12: CategoryModel
 */

namespace App\Models;

class CategoryModel extends Model
{
    /**
     * Return all categories along with the number of linked products.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllWithProductCount(): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.name, c.description, c.created_at, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON c.id = p.category_id
             GROUP BY c.id, c.name, c.description, c.created_at
             ORDER BY c.name ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Return a lightweight list of categories for dropdown menus.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllForDropdown(): array
    {
        $stmt = $this->db->prepare('SELECT id, name FROM categories ORDER BY name ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Find a single category by ID.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.name, c.description, c.created_at, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON c.id = p.category_id
             WHERE c.id = :id
             GROUP BY c.id, c.name, c.description, c.created_at
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name AND id <> :id LIMIT 1');
            $stmt->execute([':name' => $name, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name LIMIT 1');
            $stmt->execute([':name' => $name]);
        }
        return (bool) $stmt->fetch();
    }

    /**
     * @return array{errors: array<string, string>, data: array<string, string>}
     */
    public function validate(array $input, ?int $excludeId = null): array
    {
        $name        = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));

        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Category name is required.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Category name must not exceed 100 characters.';
        } elseif ($this->nameExists($name, $excludeId)) {
            $errors['name'] = 'A category with this name already exists.';
        }

        return [
            'errors' => $errors,
            'data'   => [
                'name'        => $name,
                'description' => $description,
            ],
        ];
    }

    public function create(array $data): int|string
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'] !== '' ? $data['description'] : null,
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'] !== '' ? $data['description'] : null,
            ':id'          => $id,
        ]);
    }

    /**
     * Delete category by ID; foreign key ON DELETE SET NULL safely detaches linked products.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
