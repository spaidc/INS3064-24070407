# Week 13 — Homework 13: Product App + Authentication

## Task
Copy forward Week 12's MVC `product_app/` into `week-13/homework/product_app/` and add full user authentication (`Auth`, `AuthController`, `UserController`, `UserModel`), `session_regenerate_id(true)`, hashed "Remember Me" cookies, protected product/category routes, profile updates, and password changes.

## Files
| File | Purpose |
|---|---|
| `product_app/app/core/Auth.php` | Authentication helper (`login`, `logout`, `check`, `user`, `rememberMe`, `validateRememberMe`, `requireAuth`, `requireGuest`) |
| `product_app/app/models/UserModel.php` | User persistence (`create`, `findById`, `findByUsernameOrEmail`, `findByRememberTokenHash`, `updateEmail`, `updatePassword`) |
| `product_app/app/controllers/AuthController.php` | Handles `/login`, `/register`, and `/logout` |
| `product_app/app/controllers/UserController.php` | Handles `/profile`, `/profile/update`, `/change-password`, and `/change-password/update` |
| `product_app/app/controllers/{Product,Category}Controller.php` | Protected via `Auth::requireAuth()` in constructors |
| `product_app/app/views/auth/{login,register}.php` | Login (with Remember Me) and registration forms |
| `product_app/app/views/user/{profile,change-password}.php` | Profile email editor and password change form |
| `product_app/app/views/layout.php` | Auth-aware navigation (`Products`, `Categories`, `Profile`, `Logout` vs. `Login`, `Register`) |
| `product_app/sql/schema.sql` | Updated schema adding `users` table + demo user (`demo` / `password123`) |
| `product_app/public/index.php` | Updated front controller with auth and user routes |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `product_app/sql/schema.sql` in phpMyAdmin (or `mysql -u root < product_app/sql/schema.sql`).
3. Open `http://localhost/INS3064-24070407/week-13/homework/product_app/public/index.php`

## What I built
- Protected every product, category, and user management route via `Auth::requireAuth()`, redirecting guests to `/login`.
- Prevented authenticated users from re-entering `/login` or `/register` using `Auth::requireGuest()`.
- Implemented `session_regenerate_id(true)` on login, hashed `remember_me` cookies (`httponly`, `samesite=Lax`) with `hash_equals()` verification and rotation, profile email updates, and current-password-verified password changes.

## What I learned
- Why `session_regenerate_id(true)` on login eliminates session fixation attacks.
- How constant-time `hash_equals()` comparisons avoid timing side-channels when validating hashed remember-me tokens.
- How centralizing auth enforcement inside `Auth::requireAuth()` keeps controllers concise while protecting every action.

## Problems and how I solved them
- **Keeping `ProductController` and `CategoryController` routes uniformly protected:** Placed `Auth::requireAuth()` inside each protected controller's `__construct()`, ensuring no CRUD sub-route can bypass authentication.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
