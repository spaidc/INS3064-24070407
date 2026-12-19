# Product Management System + Authentication (`product_app`)

## Overview
Extended version of Week 12's MVC `product_app/` adding full session-based authentication, `password_hash()`/`password_verify()`, `session_regenerate_id(true)`, a hashed "Remember Me" cookie (`httponly`, `samesite=Lax`), protected product/category/user routes, profile email updates, and password changes.

## Setup
1. Start Apache and MySQL in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin (creates `product_app_db` with `users`, `categories`, and `products` tables, plus demo account `demo` / `password123`).
3. Open `http://localhost/INS3064-24070407/week-13/homework/product_app/public/index.php`
