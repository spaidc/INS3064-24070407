# Week 15 — Homework 15: Product App + jQuery AJAX (`product_app/`)

## Task
Copy `week-14/homework/product_app/` into `week-15/homework/product_app/` and upgrade the product catalog with RESTful JSON API endpoints and jQuery `$.ajax()` interactions (dynamic listing, modal add with `FormData` file upload, animated delete, 300ms debounced live search + category filtering, loading spinner, and error notifications) while preserving all Week 14 security controls and non-JS form fallbacks.

## Files
| File | Purpose |
|---|---|
| `product_app/app/controllers/ApiController.php` | Authenticated REST JSON endpoints (`/api/products` GET/POST, `/api/products/{id}` DELETE, `/api/categories` GET) |
| `product_app/app/core/Router.php` | Updated router supporting `DELETE` routes, `_method` overrides, `{id}` params, and JSON 404 responses |
| `product_app/app/core/Csrf.php` | Validates both form `csrf_token` and `X-CSRF-Token` AJAX header, returning JSON 403 for XHR calls |
| `product_app/app/core/Security.php` | CSP updated to allow `https://code.jquery.com` alongside strict Week 14 security headers |
| `product_app/app/views/layout.php` | Includes `<meta name="csrf-token">`, jQuery 3.7.1 CDN, `public/js/app.js`, global spinner overlay, and toast container |
| `product_app/app/views/products/index.php` | Upgraded catalog view with search bar, category dropdown, Add Product AJAX modal, and non-JS row partial fallback |
| `product_app/app/views/products/_product_row.php` | Reusable product row partial for progressive enhancement |
| `product_app/public/js/app.js` | jQuery AJAX logic (`$.ajaxSetup`, 300ms debounce, modal `FormData` POST, DELETE fade-out, error banner/retry, loading overlay) |
| `product_app/public/css/style.css` | Modal, loading overlay, spinner, and toast notification styles |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `week-15/homework/product_app/sql/schema.sql` into phpMyAdmin (`product_app_db`, if not already present).
3. Open `http://localhost/INS3064-24070407/week-15/homework/product_app/public/index.php`.
4. Sign in with `demo` / `password123` and test live search, category filtering, Quick Add modal (with image upload), and AJAX delete in the DevTools Network tab.

## What I built
- Built `ApiController` returning uniform `{success, data, meta, message, errors}` JSON payloads with proper status codes (`200`, `201`, `400`, `401`, `403`, `404`, `500`).
- Implemented `public/js/app.js` using jQuery `$.ajax()` with global `X-CSRF-Token` and `X-Requested-With: XMLHttpRequest` headers.
- Retained standard MVC controller routes (`ProductController`) and server-rendered fallback rows so core functionality degrades gracefully without JavaScript.

## What I learned
- Coordinating `Csrf::verifyOrAbort()` across standard HTML forms and JSON AJAX calls requires inspecting `X-CSRF-Token` and returning JSON `403` when `X-Requested-With: XMLHttpRequest` is present.
- Updating the `Content-Security-Policy` header explicitly when adding a trusted external script (`https://code.jquery.com`) prevents silent script blocking in hardened apps.
- Always hiding the loading overlay inside `$.ajax({ complete: ... })` ensures UI responsiveness even after network or validation failures.

## Problems and how I solved them
- **Problem:** Strict CSP from Week 14 (`script-src 'self'`) would block the jQuery 3.7.1 CDN required in Week 15.  
  **Solution:** Updated `Security::sendHeaders()` to permit `https://code.jquery.com` in `script-src` while keeping strict restrictions on untrusted origins and inline scripts.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
