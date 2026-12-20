# Week 14 — Exercise 14: Security Methods & Vulnerability Audit

## Task
Build a hardened authentication and file-upload mini-application (`secure_app/`) with CSRF tokens and protected image storage, then audit all 17 vulnerabilities in the provided `vulnerable.php` sample (`security_audit.md`) and write a fully remediated replacement (`secure_version.php`).

## Files
| File | Purpose |
|---|---|
| `secure_app/config.php` | Hardened PDO connection (`EMULATE_PREPARES => false`), secure sessions, HTTP security headers, CSRF helpers, HTML escaping, schema auto-setup |
| `secure_app/login.php` | CSRF-protected login form with `password_verify()`, `session_regenerate_id(true)`, and generic errors |
| `secure_app/register.php` | CSRF-protected user registration with strict validation and `password_hash()` |
| `secure_app/dashboard.php` | Auth-guarded user dashboard with CSRF-protected bio update and uploaded image list |
| `secure_app/logout.php` | CSRF-verified POST logout destroying session and cookie safely |
| `secure_app/uploads_form.php` | Authenticated, CSRF-protected image upload form (Exercise B) |
| `secure_app/uploads_handler.php` | Validates upload errors, 2 MB cap, `finfo_file()` MIME, extension match, `getimagesize()`, random hex rename, DB insert (Exercise B) |
| `secure_app/view_file.php` | Authenticated owner-checked image streaming endpoint from protected storage (Exercise B) |
| `secure_app/secure_uploads/.htaccess` | Denies all direct HTTP access and PHP execution inside `secure_uploads/` |
| `secure_app/style.css` | Clean custom CSS styling for `secure_app/` and `secure_version.php` |
| `security_audit.md` | Complete 17-item vulnerability audit mapping lines, exploits, and fixes for `vulnerable.php` (Exercise C Bonus) |
| `secure_version.php` | Self-contained hardened replacement resolving all 17 vulnerabilities (Exercise C Bonus) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-14/exercise/secure_app/login.php` (demo user: `alice` / `SecurePass123!`).
3. Upload images at `uploads_form.php` and verify direct requests under `secure_uploads/` are denied while `view_file.php?id=...` serves owned images.
4. Open `http://localhost/INS3064-24070407/week-14/exercise/secure_version.php` and review `security_audit.md`.

## What I built
- Implemented Exercises A, B, and C Bonus with zero unescaped output, zero raw SQL concatenation, and timing-safe CSRF verification on every mutation.
- Protected uploaded images inside `secure_uploads/` with `.htaccess` denial and served them exclusively through an ownership-checked PHP streaming endpoint.
- Documented and fixed all 17 security flaws from `vulnerable.php`.

## What I learned
- Validating `$_FILES['tmp_name']` with `finfo_file()` and storing renamed files outside direct web execution stops polyglot/PHP shell uploads.
- Constant-time `hash_equals()` checks paired with `session_regenerate_id(true)` prevent both CSRF and session fixation attacks.
- Generic authentication messages and hidden DB errors prevent user enumeration and stack-trace leaks.

## Problems and how I solved them
- **Problem:** Ensuring uploaded images are viewable by authenticated owners without making `secure_uploads/` browsable over HTTP.  
  **Solution:** Denied all Apache requests to `secure_uploads/` via `.htaccess` and added `view_file.php` with `requireLogin()`, user ownership filtering, `basename()` path sanitization, and `readfile()`.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
