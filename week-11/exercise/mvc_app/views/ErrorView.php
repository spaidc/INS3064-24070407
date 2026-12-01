<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise C (Bonus): ErrorView
 */

require_once __DIR__ . '/BaseView.php';

class ErrorView extends BaseView
{
    /**
     * @param array{code?: int, message?: string} $data
     */
    public function render(array $data): string
    {
        $code    = (int) ($data['code'] ?? 404);
        $message = $this->escape((string) ($data['message'] ?? 'Page not found.'));

        $body = <<<HTML
        <section class="error-box">
            <h2>{$code} — {$message}</h2>
            <p style="margin: 8px 0 16px;">The requested route could not be resolved by the router.</p>
            <a class="btn btn-muted" href="index.php?action=list">&larr; Return to Products</a>
        </section>
HTML;

        return $this->renderLayout("Error {$code}", $body);
    }
}
