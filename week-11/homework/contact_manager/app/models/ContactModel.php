<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Homework 11: ContactModel
 * Date:         2026-12-01
 */

namespace App\Models;

class ContactModel extends Model
{
    public const GROUPS = ['General', 'Family', 'Friends', 'Work', 'Other'];

    private const ALLOWED_SORT_COLUMNS = [
        'name'       => 'name',
        'email'      => 'email',
        'group_name' => 'group_name',
        'created_at' => 'created_at',
    ];

    /**
     * Fetch all contacts matching an optional search term, sorted safely by allowlisted column.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(string $search = '', string $sort = 'created_at', string $dir = 'desc'): array
    {
        $column = self::ALLOWED_SORT_COLUMNS[$sort] ?? 'created_at';
        $direction = strtolower($dir) === 'asc' ? 'ASC' : 'DESC';

        if ($search !== '') {
            $stmt = $this->db->prepare(
                "SELECT id, name, email, phone, group_name, notes, created_at
                 FROM contacts
                 WHERE name LIKE :search_name OR email LIKE :search_email
                 ORDER BY {$column} {$direction}"
            );
            $likeTerm = '%' . $search . '%';
            $stmt->execute([
                ':search_name'  => $likeTerm,
                ':search_email' => $likeTerm,
            ]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT id, name, email, phone, group_name, notes, created_at
                 FROM contacts
                 ORDER BY {$column} {$direction}"
            );
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    /**
     * Return total number of contacts stored in the database.
     */
    public function countAll(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM contacts');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * Find a single contact by primary key ID, or return null if missing.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, group_name, notes, created_at, updated_at
             FROM contacts
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Check whether an email already exists (optionally excluding a contact ID on update).
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email AND id <> :id LIMIT 1');
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    /**
     * Validate and sanitize contact payload before insert or update.
     *
     * @param array<string, mixed> $input
     * @return array{errors: array<string, string>, data: array<string, string>}
     */
    public function validate(array $input, ?int $excludeId = null): array
    {
        $name      = trim((string) ($input['name'] ?? ''));
        $email     = trim((string) ($input['email'] ?? ''));
        $phone     = trim((string) ($input['phone'] ?? ''));
        $groupName = trim((string) ($input['group_name'] ?? 'General'));
        $notes     = trim((string) ($input['notes'] ?? ''));

        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Name must not exceed 100 characters.';
        }

        if ($email === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif (mb_strlen($email) > 150) {
            $errors['email'] = 'Email must not exceed 150 characters.';
        } elseif ($this->emailExists($email, $excludeId)) {
            $errors['email'] = 'This email address is already registered for another contact.';
        }

        if ($phone !== '' && mb_strlen($phone) > 20) {
            $errors['phone'] = 'Phone number must not exceed 20 characters.';
        }

        if (!in_array($groupName, self::GROUPS, true)) {
            $groupName = 'General';
        }

        return [
            'errors' => $errors,
            'data'   => [
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'group_name' => $groupName,
                'notes'      => $notes,
            ],
        ];
    }

    /**
     * Insert a new contact record and return the inserted ID.
     *
     * @param array<string, string> $data
     */
    public function create(array $data): int|string
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );
        $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'] !== '' ? $data['phone'] : null,
            ':group_name' => $data['group_name'],
            ':notes'      => $data['notes'] !== '' ? $data['notes'] : null,
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Update an existing contact record by ID.
     *
     * @param array<string, string> $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE contacts
             SET name = :name,
                 email = :email,
                 phone = :phone,
                 group_name = :group_name,
                 notes = :notes
             WHERE id = :id'
        );
        return $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'] !== '' ? $data['phone'] : null,
            ':group_name' => $data['group_name'],
            ':notes'      => $data['notes'] !== '' ? $data['notes'] : null,
            ':id'         => $id,
        ]);
    }

    /**
     * Delete a contact record by ID and return true if a row was removed.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
