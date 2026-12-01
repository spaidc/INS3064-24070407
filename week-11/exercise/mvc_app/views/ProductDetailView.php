<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise C (Bonus): ProductDetailView
 */

require_once __DIR__ . '/BaseView.php';

class ProductDetailView extends BaseView
{
    /**
     * @param array{product?: array<string, mixed>|null} $data
     */
    public function render(array $data): string
    {
        $product = $data['product'] ?? null;

        if ($product === null) {
            $body = <<<HTML
            <section class="error-box">
                <h2>Product Not Found</h2>
                <p style="margin: 8px 0 16px;">The requested product does not exist.</p>
                <a class="btn btn-muted" href="index.php?action=list">&larr; Back to list</a>
            </section>
HTML;
            return $this->renderLayout('Product Not Found', $body);
        }

        $name  = $this->escape((string) $product['name']);
        $desc  = $this->escape((string) ($product['description'] ?? 'No description available.'));
        $price = $this->escape(number_format((float) $product['price'], 2));
        $stock = $this->escape((string) $product['stock']);

        $body = <<<HTML
        <article class="card">
            <h2>{$name}</h2>
            <p class="price">\${$price}</p>
            <p style="margin-bottom: 10px;"><strong>Description:</strong> {$desc}</p>
            <p style="margin-bottom: 18px;"><strong>Stock Available:</strong> {$stock} units</p>
            <a class="btn btn-muted" href="index.php?action=list">&larr; Back to list</a>
        </article>
HTML;

        return $this->renderLayout($name, $body);
    }
}
