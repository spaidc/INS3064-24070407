# Week 12 — Exercise 12: Web Application Development

## Task
Build a multi-file `product_manager/` application implementing full PDO CRUD with category dropdowns (`index.php`, `create.php`, `edit.php`, `delete.php`), secure image uploads with `finfo_file()` MIME validation (`uploads/`), and an aggregate inventory analytics page (`dashboard.php`).

## Files
| File | Purpose |
|---|---|
| `product_manager/config.php` | PDO connection, auto-setup/seed for `week12_product_manager`, flash helpers, and upload validator |
| `product_manager/index.php` | Product listing (`JOIN categories`), image thumbnails, total count, and flash messages |
| `product_manager/create.php` | Create product form (`enctype="multipart/form-data"`) with validation and PRG redirect |
| `product_manager/edit.php` | Edit product form with current image preview and old-file cleanup on replacement |
| `product_manager/delete.php` | GET confirmation view and POST deletion handler (also removes uploaded image) |
| `product_manager/dashboard.php` | Exercise C (Bonus) — 4 KPI cards, products per category, low-stock table (`< 10`), and most expensive highlight |
| `product_manager/style.css` | Shared responsive stylesheet |
| `product_manager/uploads/.gitkeep` | Dedicated upload directory |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-12/exercise/product_manager/index.php`

## What I built
- Implemented complete CRUD with `JOIN` listing, DB-driven category dropdown, sticky validation, and Post-Redirect-Get flash messages.
- Validated image uploads via `finfo_file()` (`image/jpeg`, `image/png`, `image/gif`, `image/webp`), max 2 MB check, randomized `bin2hex(random_bytes(16))` filenames, and `move_uploaded_file()`.
- Built `dashboard.php` using aggregate queries (`COUNT(*)`, `SUM(price * stock)`, `AVG(price)`, `LEFT JOIN + GROUP BY`, `stock < 10`, and `ORDER BY price DESC LIMIT 1`).

## What I learned
- Why checking real file bytes with `finfo_file()` is critical instead of trusting browser-supplied `$_FILES['image']['type']`.
- How `unlink()` prevents orphaned files in `uploads/` when replacing or deleting product records.
- How SQL aggregate queries translate directly into executive inventory KPIs.

## Problems and how I solved them
- **Keeping `dashboard.php` accurate when a category has zero products:** Used `LEFT JOIN products` from `categories` with `COALESCE(SUM(...), 0)` so empty categories still appear with `0` count and `$0.00` value.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
