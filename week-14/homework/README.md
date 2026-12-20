# Week 14 — Homework 14: Hardened Product App (`product_app/`)

## Task
Copy `week-13/homework/product_app/` into `week-14/homework/product_app/` and harden every layer against CSRF, XSS, SQL injection, brute-force login attacks, insecure uploads, and missing HTTP security headers, accompanied by a complete `SECURITY_CHECKLIST.md`.

## Files
| File | Purpose |
|---|---|
| `product_app/app/core/Csrf.php` | Session CSRF token generator, hidden field helper, and HTTP 403 verifier (`hash_equals`) |
| `product_app/app/core/Security.php` | Sends `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`, and `Content-Security-Policy` headers |
| `product_app/app/core/RateLimiter.php` | File-backed IP rate limiter locking login after 5 failed attempts in 15 minutes (`HTTP 429`) |
| `product_app/public/index.php` | Configures `httponly`/`SameSite=Lax`/`use_strict_mode` sessions and emits security headers on every request |
| `product_app/public/uploads/.htaccess` | Disables PHP/CGI script execution and directory listing in `public/uploads/` |
| `product_app/storage/ratelimit/.htaccess` | Denies direct web access to rate-limiter state files |
| `product_app/app/controllers/*.php` | Enforces `Csrf::verifyOrAbort()` on all POST routes and rate limiting on login |
| `product_app/app/views/**/*.php` | Embeds `Csrf::field()` in every POST form and renders logout via CSRF-protected POST |
| `SECURITY_CHECKLIST.md` | Completed 8-category security audit checklist matching implemented controls |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `week-14/homework/product_app/sql/schema.sql` into phpMyAdmin (database `product_app_db`, if not already imported).
3. Open `http://localhost/INS3064-24070407/week-14/homework/product_app/public/index.php`.
4. Sign in with `demo` / `password123`, or test failed logins (locks after 5 attempts) and CSRF/header protections.

## What I built
- Added `Csrf`, `Security`, and `RateLimiter` core components cleanly within the Week 13 MVC architecture.
- Protected all 11 POST endpoints (including POST-only logout) with CSRF verification and rotated CSRF/session IDs on authentication changes.
- Locked down `public/uploads/` and `storage/ratelimit/` with Apache `.htaccess` rules and documented all controls in `SECURITY_CHECKLIST.md`.

## What I learned
- Hardening an existing MVC codebase is cleanest when headers and session flags live centrally in the front controller (`public/index.php`) while CSRF guards sit at each state-changing controller boundary.
- Converting logout from GET to CSRF-protected POST closes logout-CSRF vectors alongside CRUD forms.
- Pairing a file-backed rate limiter with `LOCK_EX` prevents brute-force password guessing without needing extra database schema changes.

## Problems and how I solved them
- **Problem:** Keeping strict `Content-Security-Policy` compatibility across all views without breaking layout or inline badges.  
  **Solution:** Because `product_app` relies solely on local `public/css/style.css` (zero third-party CDNs), `default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; img-src 'self' data:` enforces tight script isolation while preserving all styles and previews.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
