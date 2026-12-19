# Security Audit Checklist — Product App (Week 14)

**Student:** Giang Anh Tu (`24070407`)  
**Course:** INS3064 — Multimedia Design and Web Development  
**Target Application:** Hardened MVC `product_app`

---

## 1. SQL Injection Prevention
- [x] PDO configured with `PDO::ATTR_EMULATE_PREPARES => false` and `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` in `app/core/Database.php`.
- [x] All SQL queries across `ProductModel`, `CategoryModel`, and `UserModel` use bound prepared statements.
- [x] Route IDs and pagination parameters are strictly validated as positive integers.

## 2. Cross-Site Scripting (XSS) Prevention
- [x] Every dynamic variable in `app/views/` is escaped via `$e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
- [x] `Content-Security-Policy` restricts scripts to `'self'`.

## 3. Cross-Site Request Forgery (CSRF) Protection
- [x] `App\Core\Csrf` generates 256-bit `random_bytes(32)` tokens, verifies them using `hash_equals()`, and aborts invalid POST requests with HTTP `403`.
- [x] Hidden `csrf_token` field is present in every POST form (`login`, `register`, `logout`, `profile`, `change-password`, `products/*`, `categories/*`).

## 4. Authentication & Session Security
- [x] `password_hash(..., PASSWORD_DEFAULT)` and `password_verify()` used for credentials.
- [x] Strict, `httponly`, `SameSite=Lax` session cookies configured prior to `session_start()`.
- [x] `session_regenerate_id(true)` and CSRF token rotation executed on login and password change.
- [x] Protected controllers enforce `Auth::requireAuth()`.

## 5. Brute-Force & Rate Limiting
- [x] `App\Core\RateLimiter` enforces max 5 failed login attempts per IP within 15 minutes (`HTTP 429` lockout) and resets on valid login.
- [x] `storage/ratelimit/.htaccess` blocks direct HTTP access to stored attempt files.

## 6. File Upload Security
- [x] Enforces `UPLOAD_ERR_OK`, max 2 MB, real MIME verification via `finfo_file()`, `getimagesize()`, extension allowlist, and randomized `bin2hex(random_bytes(16))` filenames.
- [x] `public/uploads/.htaccess` disables PHP/CGI execution and directory indexes.

## 7. Error Handling & Information Disclosure
- [x] Generic authentication failure notices prevent username/email enumeration.
- [x] Runs cleanly under `error_reporting(E_ALL)` without exposing raw database errors.

## 8. HTTP Security Headers
- [x] `App\Core\Security::sendHeaders()` sends `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Content-Security-Policy` on every response.
