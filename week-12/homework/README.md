# Week 12 — Homework 12: Product Management System (`product_app`)

## Task
Build a complete MVC Product & Category Management System (`product_app/`) featuring full CRUD for both categories and products, image uploads with MIME/extension/size checks, 10-per-page pagination, combined search & category filtering, PRG flash feedback, and responsive styling.

## Files
| File | Purpose |
|---|---|
| `product_app/public/index.php` | Front controller with PSR-4 style autoloader and route dispatching |
| `product_app/public/css/style.css` | Responsive custom stylesheet |
| `product_app/public/uploads/.gitkeep` | Directory for uploaded product images |
| `product_app/app/core/{Database,Router,Controller}.php` | Singleton PDO connection, router, and base controller with flash/view helpers |
| `product_app/app/models/{Model,CategoryModel,ProductModel}.php` | Abstract model, category CRUD, and paginated/filtered product queries |
| `product_app/app/controllers/{CategoryController,ProductController}.php` | Category and product CRUD controllers including image upload validation |
| `product_app/app/views/layout.php` | Shared responsive layout |
| `product_app/app/views/categories/*.php` | Category list, create, edit, and delete confirmation templates |
| `product_app/app/views/products/*.php` | Product list (search/filter/pagination), detail, create, edit, and delete templates |
| `product_app/config/database.php` | Database configuration |
| `product_app/sql/schema.sql` | Idempotent `product_app_db` schema and 14 sample products across 4 categories |
| `product_app/README.md` | Application setup guide |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `product_app/sql/schema.sql` in phpMyAdmin (or `mysql -u root < product_app/sql/schema.sql`).
3. Open `http://localhost/INS3064-24070407/week-12/homework/product_app/public/index.php`

## What I built
- Built full CRUD for Categories (`ON DELETE SET NULL` foreign key handling) and Products (`JOIN` listing, detail view, category dropdown).
- Validated image uploads with extension allowlist + `finfo_file()` MIME check + `getimagesize()` + 2 MB size cap + randomized hex filenames.
- Implemented 10-per-page pagination (`LIMIT :offset, :limit` with `PDO::PARAM_INT`) and combined `search` + `category_id` filtering preserved across page links.

## What I learned
- How shared `buildFilterClause()` helpers ensure `COUNT(*)` and `SELECT ... LIMIT` queries stay synchronized for pagination.
- Why validating extension, MIME type, and image dimensions (`getimagesize()`) together hardens upload endpoints against disguised files.
- How `ON DELETE SET NULL` preserves historical product records when an admin removes a category.

## Problems and how I solved them
- **Preserving both `search` and `category_id` across paginated pages:** Built a `buildPageUrl()` helper in `app/views/products/index.php` using `http_build_query()` so active filters remain intact across Previous/Page/Next clicks.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
