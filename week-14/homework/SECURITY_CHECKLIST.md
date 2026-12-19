# Security Audit Checklist — Product App (Week 14)

**Student:** Giang Anh Tu (`24070407`)  
**Course:** INS3064 — Multimedia Design and Web Development  
**Target Application:** [`product_app/`](product_app/) (Hardened MVC Product Management & Authentication System)

---

## 1. SQL Injection Prevention
- [x] PDO configured with `PDO::ATTR_EMULATE_PREPARES => false` and `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` in [`Database.php`](product_app/app/core/Database.php).
- [x] All SQL statements in [`ProductModel.php`](product_app/app/models/ProductModel.php), [`CategoryModel.php`](product_app/app/models/CategoryModel.php), and [`UserModel.php`](product_app/app/models/UserModel.php) use parameterized prepared statements (`:placeholder` / `?` bindings).
- [x] Pagination (`LIMIT` / `OFFSET`) and dynamic IDs are strictly cast/validated as positive integers (`FILTER_VALIDATE_INT` / `(int)`).

## 2. Cross-Site Scripting (XSS) Prevention
- [x] Every dynamic view variable renders through `$e(...)` (`htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`) injected by [`Controller.php`](product_app/app/core/Controller.php) and [`Security::escape()`](product_app/app/core/Security.php).
- [x] Search terms, category names, product descriptions, usernames, emails, and flash messages are all HTML-encoded before rendering.
- [x] `Content-Security-Policy` header blocks untrusted external script origins.

## 3. Cross-Site Request Forgery (CSRF) Protection
- [x] [`Csrf.php`](product_app/app/core/Csrf.php) generates a 256-bit random token (`bin2hex(random_bytes(32))`) stored in `$_SESSION['csrf_token']`.
- [x] Token verification uses timing-safe `hash_equals()` and aborts missing/invalid POST requests with `HTTP 403 Forbidden`.
- [x] `<?= \App\Core\Csrf::field() ?>` is present in every POST form: login, register, logout, profile update, change password, create/edit/delete product, and create/edit/delete category.

## 4. Authentication & Session Security
- [x] Passwords hashed with `password_hash($pwd, PASSWORD_DEFAULT)` and verified via `password_verify()`.
- [x] Session cookies configured with `session.use_strict_mode=1`, `httponly=true`, and `samesite=Lax` in [`public/index.php`](product_app/public/index.php).
- [x] `session_regenerate_id(true)` and CSRF token rotation run on login ([`Auth.php`](product_app/app/core/Auth.php)) and password change ([`UserController.php`](product_app/app/controllers/UserController.php)).
- [x] Remember-Me cookies store SHA-256 hashes in the database, verify with `hash_equals()`, and rotate tokens on auto-login.
- [x] All product, category, and profile controllers enforce `Auth::requireAuth()`.

## 5. Brute-Force & Rate Limiting
- [x] [`RateLimiter.php`](product_app/app/core/RateLimiter.php) tracks failed login timestamps per client IP (`storage/ratelimit/`).
- [x] Locks out further login attempts for 15 minutes (`HTTP 429`) after 5 failed attempts in [`AuthController.php`](product_app/app/controllers/AuthController.php).
- [x] Failed-attempt counter clears automatically upon a successful login.
- [x] `storage/ratelimit/.htaccess` denies all direct web access to rate-limit logs.

## 6. File Upload Security
- [x] [`ProductController.php`](product_app/app/controllers/ProductController.php) validates `UPLOAD_ERR_OK` and enforces a strict 2 MB size cap (`MAX_UPLOAD_BYTES`).
- [x] Inspects real file content with `finfo_file(FILEINFO_MIME_TYPE)` (`image/jpeg`, `image/png`, `image/gif`, `image/webp`) and cross-checks `getimagesize()` plus extension allowlist.
- [x] Renames every uploaded image to `bin2hex(random_bytes(16)) . '.' . $canonicalExt`.
- [x] [`public/uploads/.htaccess`](product_app/public/uploads/.htaccess) disables PHP execution (`php_flag engine off`), CGI execution, directory indexing, and script extensions.

## 7. Error Handling & Information Disclosure
- [x] Login rejects wrong credentials with generic messaging that never confirms whether an account exists.
- [x] Zero raw SQL or filesystem stack traces printed to end users; application runs cleanly under `error_reporting(E_ALL)`.

## 8. HTTP Security Headers
- [x] [`Security::sendHeaders()`](product_app/app/core/Security.php) sends on every response from [`public/index.php`](product_app/public/index.php):
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: DENY`
  - `X-XSS-Protection: 1; mode=block`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; img-src 'self' data:`
