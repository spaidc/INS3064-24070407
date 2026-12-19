<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 14 — Homework 14: Login Rate Limiter
 * Date:         2026-12-19
 */

declare(strict_types=1);

namespace App\Core;

class RateLimiter
{
    public const MAX_ATTEMPTS = 5;
    public const WINDOW_SECONDS = 900; // 15 minutes

    private string $storageDir;

    public function __construct(?string $storageDir = null)
    {
        $this->storageDir = $storageDir ?? dirname(__DIR__, 2) . '/storage/ratelimit';
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0750, true);
        }
    }

    /**
     * Check whether the key has reached or exceeded the maximum failed attempts in the active window.
     */
    public function tooManyAttempts(string $key): bool
    {
        $attempts = $this->readActiveAttempts($key);
        return count($attempts) >= self::MAX_ATTEMPTS;
    }

    /**
     * Record a failed login attempt for the given key and return the updated count.
     */
    public function hit(string $key): int
    {
        $attempts = $this->readActiveAttempts($key);
        $attempts[] = time();
        $this->writeAttempts($key, $attempts);
        return count($attempts);
    }

    /**
     * Return remaining allowed attempts before lockout.
     */
    public function remainingAttempts(string $key): int
    {
        $count = count($this->readActiveAttempts($key));
        return max(0, self::MAX_ATTEMPTS - $count);
    }

    /**
     * Return remaining lockout duration in whole minutes (minimum 1 when locked).
     */
    public function remainingMinutes(string $key): int
    {
        $attempts = $this->readActiveAttempts($key);
        if (empty($attempts)) {
            return 0;
        }

        $oldest = (int) min($attempts);
        $secondsLeft = max(1, ($oldest + self::WINDOW_SECONDS) - time());
        return (int) ceil($secondsLeft / 60);
    }

    /**
     * Clear stored failed attempts for a key (e.g. after successful authentication).
     */
    public function clear(string $key): void
    {
        $file = $this->filePath($key);
        if (is_file($file)) {
            @unlink($file);
        }
    }

    /**
     * @return int[]
     */
    private function readActiveAttempts(string $key): array
    {
        $file = $this->filePath($key);
        if (!is_file($file)) {
            return [];
        }

        $raw = @file_get_contents($file);
        if ($raw === false || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }

        $cutoff = time() - self::WINDOW_SECONDS;
        $active = array_values(array_filter(
            array_map('intval', $decoded),
            static fn (int $ts): bool => $ts > $cutoff
        ));

        if (count($active) !== count($decoded)) {
            $this->writeAttempts($key, $active);
        }

        return $active;
    }

    /**
     * @param int[] $attempts
     */
    private function writeAttempts(string $key, array $attempts): void
    {
        $file = $this->filePath($key);
        if (empty($attempts)) {
            if (is_file($file)) {
                @unlink($file);
            }
            return;
        }

        @file_put_contents($file, json_encode($attempts), LOCK_EX);
    }

    private function filePath(string $key): string
    {
        return $this->storageDir . '/' . hash('sha256', $key) . '.json';
    }
}
