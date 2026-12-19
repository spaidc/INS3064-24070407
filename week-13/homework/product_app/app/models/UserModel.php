<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: UserModel
 */

namespace App\Models;

class UserModel extends Model
{
    public function create(string $username, string $email, string $plainPassword): int|string
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
        );
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => password_hash($plainPassword, PASSWORD_DEFAULT),
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, created_at FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByIdWithPassword(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, password, created_at FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Look up a user by either username or email for login.
     *
     * @return array<string, mixed>|null
     */
    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, password, remember_token, created_at
             FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $stmt->execute([
            ':username' => $identifier,
            ':email'    => $identifier,
        ]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByRememberTokenHash(string $tokenHash): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, remember_token, created_at
             FROM users
             WHERE remember_token = :token_hash
             LIMIT 1'
        );
        $stmt->execute([':token_hash' => $tokenHash]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        return (bool) $stmt->fetch();
    }

    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        if ($excludeUserId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1');
            $stmt->execute([':email' => $email, ':id' => $excludeUserId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    public function updateRememberToken(int $userId, ?string $tokenHash): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET remember_token = :token WHERE id = :id');
        return $stmt->execute([
            ':token' => $tokenHash,
            ':id'    => $userId,
        ]);
    }

    public function updateEmail(int $userId, string $email): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET email = :email WHERE id = :id');
        return $stmt->execute([
            ':email' => $email,
            ':id'    => $userId,
        ]);
    }

    public function updatePassword(int $userId, string $newPlainPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
        return $stmt->execute([
            ':password' => password_hash($newPlainPassword, PASSWORD_DEFAULT),
            ':id'       => $userId,
        ]);
    }
}
