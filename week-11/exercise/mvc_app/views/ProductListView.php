<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise C (Bonus): ProductListView
 */

require_once __DIR__ . '/BaseView.php';

class ProductListView extends BaseView
{
    /**
     * @param array{products?: array<int, array<string, mixed>>} $data
     */
    public function render(array $data): string
    {
        $products = $data['products'] ?? [];

        if (empty($products)) {
            $body = '<div class="card"><h2>Products</h2><p>No products found in store.</p></div>';
            return $this->renderLayout('Products', $body);
        }

        $cardsHtml = '<div class="grid">';
        foreach ($products as $product) {
            $id    = (int) $product['id'];
            $name  = $this->escape((string) $product['name']);
            $price = $this->escape(number_format((float) $product['price'], 2));
            $stock = $this->escape((string) $product['stock']);

            $cardsHtml .= <<<HTML
            <article class="card">
                <h3>{$name}</h3>
                <p class="price">\${$price}</p>
                <p style="color:#64748b; font-size:0.9rem; margin-bottom:14px;">In stock: {$stock} units</p>
                <a class="btn" href="index.php?action=detail&amp;id={$id}">View Details</a>
            </article>
HTML;
        }
        $cardsHtml .= '</div>';

        return $this->renderLayout('Products', $cardsHtml);
    }
}
