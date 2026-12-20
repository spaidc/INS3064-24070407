# Week 13 — Exercise 13: Cookies and Sessions

## Task
Build a multi-page authentication portal (`auth_app/`) implementing `password_hash()`/`password_verify()` login and registration, a SHA-256 hashed "Remember Me" cookie with token rotation, and Role-Based Access Control (`admin` vs. `user`) with a 403 Forbidden handler.

## Files
| File | Purpose |
|---|---|
| `auth_app/config.php` | Session init, `week13_auth_app` schema + seed (`admin`/`admin123`, `student`/`student123`), Remember Me auto-login + rotation, and `requireRole()` |
| `auth_app/register.php` | Registration with validation, uniqueness checks, and `password_hash()` |
| `auth_app/login.php` | Login with `password_verify()`, generic error, and Remember Me checkbox |
| `auth_app/dashboard.php` | Protected user dashboard showing role and conditional Admin Panel link |
| `auth_app/admin_dashboard.php` | Exercise C (Bonus) — `requireRole('admin')` user table and role-update POST form |
| `auth_app/unauthorized.php` | Exercise C (Bonus) — HTTP 403 Forbidden page |
| `auth_app/logout.php` | Deletes DB remember token, expires cookie, destroys session, redirects to login |
| `auth_app/includes/{header,footer}.php` | Shared navigation and flash message display |
| `auth_app/style.css` | Shared responsive stylesheet |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-13/exercise/auth_app/login.php`

## What I built
- **Exercise A (Login System):** Built registration/login/logout/dashboard with `password_hash()`, `password_verify()`, generic login error `"Invalid username or password."`, and `$_SESSION` storage.
- **Exercise B (Remember Me):** Generated `bin2hex(random_bytes(32))` tokens, persisted only the SHA-256 hash in `remember_tokens`, issued `httponly` + `samesite=Lax` cookies, and implemented auto-login with single-use token rotation in `config.php`.
- **Exercise C Bonus (RBAC):** Restricted `admin_dashboard.php` with `requireRole('admin')`, redirected unauthorized regular users (`student`) to `unauthorized.php` (HTTP 403), and enabled admins to update user roles in MySQL.

## What I learned
- Why storing a SHA-256 hash of a high-entropy random token (rather than the raw token or user ID) in `remember_tokens` protects persistent logins if the database is leaked.
- How token rotation invalidates stolen remember-me tokens after single use.
- How role checks (`requireRole('admin')`) separate authentication (`requireLogin()`) from authorization.

## Problems and how I solved them
- **Maintaining session fixation protection during Remember Me auto-login:** Called `session_regenerate_id(true)` immediately when auto-logging a visitor in from a valid `remember_me` cookie before rotating the token.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
