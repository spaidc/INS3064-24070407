<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Exercise A: Base Model Class
 * Date:         2026-12-01
 */

class Model
{
    protected PDO $pdo;
    protected string $table = '';

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Validate a table or column identifier to prevent SQL injection in dynamic queries.
     */
    protected function assertSafeIdentifier(string $identifier): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $identifier)) {
            throw new InvalidArgumentException("Unsafe SQL identifier: {$identifier}");
        }
        return $identifier;
    }

    /**
     * Return all rows from the model's table.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $table = $this->assertSafeIdentifier($this->table);
        $stmt = $this->pdo->prepare("SELECT * FROM {$table} ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Return a single row by primary key ID, or false if not found.
     *
     * @return array<string, mixed>|false
     */
    public function findById(int $id): array|false
    {
        $table = $this->assertSafeIdentifier($this->table);
        $stmt = $this->pdo->prepare("SELECT * FROM {$table} WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Insert a new row dynamically from an associative array [column => value].
     * Returns the newly inserted primary key ID.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): int|string
    {
        if (empty($data)) {
            throw new InvalidArgumentException('Cannot insert an empty data array.');
        }

        $table = $this->assertSafeIdentifier($this->table);
        $columns = [];
        $placeholders = [];
        $params = [];

        foreach ($data as $column => $value) {
            $safeCol = $this->assertSafeIdentifier((string) $column);
            $columns[] = $safeCol;
            $placeholders[] = ":{$safeCol}";
            $params[":{$safeCol}"] = $value;
        }

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $this->pdo->lastInsertId();
    }

    /**
     * Update an existing row dynamically by primary key ID.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        if (empty($data)) {
            throw new InvalidArgumentException('Cannot update with an empty data array.');
        }

        $table = $this->assertSafeIdentifier($this->table);
        $assignments = [];
        $params = [':id' => $id];

        foreach ($data as $column => $value) {
            $safeCol = $this->assertSafeIdentifier((string) $column);
            $assignments[] = "{$safeCol} = :{$safeCol}";
            $params[":{$safeCol}"] = $value;
        }

        $sql = sprintf(
            'UPDATE %s SET %s WHERE id = :id',
            $table,
            implode(', ', $assignments)
        );

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete a row by primary key ID.
     */
    public function delete(int $id): bool
    {
        $table = $this->assertSafeIdentifier($this->table);
        $stmt = $this->pdo->prepare("DELETE FROM {$table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
