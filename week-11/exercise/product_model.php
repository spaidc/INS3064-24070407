<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Exercise A: ProductModel Subclass
 * Date:         2026-12-01
 */

require_once __DIR__ . '/model.php';

class ProductModel extends Model
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->table = 'products';
    }

    /**
     * Validate product fields and return an array of error messages.
     *
     * @param array<string, mixed> $data
     * @return array<int, string>
     */
    public function validate(array $data): array
    {
        $errors = [];

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            $errors[] = 'Product name must not be empty.';
        }

        $price = $data['price'] ?? null;
        if ($price === null || $price === '' || !is_numeric($price) || (float) $price <= 0) {
            $errors[] = 'Product price must be a positive number.';
        }

        $stock = $data['stock'] ?? null;
        $stockInt = filter_var($stock, FILTER_VALIDATE_INT);
        if ($stockInt === false || $stockInt < 0) {
            $errors[] = 'Product stock must be a non-negative integer.';
        }

        return $errors;
    }

    /**
     * Validate product payload before inserting via parent::create().
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): int|string
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new InvalidArgumentException(implode(' ', $errors));
        }

        $cleanData = [
            'name'        => trim((string) $data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
            'price'       => round((float) $data['price'], 2),
            'stock'       => (int) $data['stock'],
        ];

        return parent::create($cleanData);
    }

    /**
     * Validate product payload before updating via parent::update().
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new InvalidArgumentException(implode(' ', $errors));
        }

        $cleanData = [
            'name'        => trim((string) $data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
            'price'       => round((float) $data['price'], 2),
            'stock'       => (int) $data['stock'],
        ];

        return parent::update($id, $cleanData);
    }
}
