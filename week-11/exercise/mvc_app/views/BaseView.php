<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Exercise C (Bonus): Abstract BaseView
 */

require_once dirname(__DIR__) . '/interfaces/Renderable.php';

abstract class BaseView implements Renderable
{
    /**
     * Escape output safely for HTML rendering.
     */
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Wrap inner page content inside the shared HTML5 layout.
     */
    protected function renderLayout(string $title, string $content): string
    {
        $safeTitle = $this->escape($title);

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$safeTitle} — MVC Store</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f1f5f9; color: #1e293b; min-height: 100vh; display: flex; flex-direction: column; line-height: 1.6; }
        .container { width: 100%; max-width: 960px; margin: 0 auto; padding: 0 20px; }
        header { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #fff; padding: 16px 0; }
        .nav-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .brand { color: #fff; text-decoration: none; font-weight: 700; font-size: 1.2rem; }
        .nav-links a { color: #bfdbfe; text-decoration: none; margin-left: 16px; font-weight: 600; font-size: 0.92rem; }
        .nav-links a:hover { color: #fff; }
        main { flex: 1; padding: 28px 0 40px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05); }
        .card h2, .card h3 { color: #0f172a; margin-bottom: 6px; }
        .price { font-size: 1.2rem; font-weight: 700; color: #0f766e; margin: 8px 0 12px; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 8px; background: #1e3a8a; color: #fff; text-decoration: none; font-size: 0.88rem; font-weight: 600; }
        .btn:hover { background: #1d4ed8; }
        .btn-muted { background: #e2e8f0; color: #1e293b; }
        .error-box { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; border-radius: 12px; padding: 24px; }
        footer { background: #0f172a; color: #94a3b8; text-align: center; padding: 14px 0; font-size: 0.85rem; }
    </style>
</head>
<body>
    <header>
        <div class="container nav-bar">
            <a class="brand" href="index.php">MVC Store</a>
            <nav class="nav-links" aria-label="Store navigation">
                <a href="index.php?action=list">Products</a>
                <a href="../session11_exercise.php">Exercise A</a>
            </nav>
        </div>
    </header>
    <main class="container">
        {$content}
    </main>
    <footer>
        <div class="container">INS3064 · Week 11 · Exercise B &amp; C (MVC + Renderable + BaseView)</div>
    </footer>
</body>
</html>
HTML;
    }
}
