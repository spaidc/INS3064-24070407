# Product Management System (`product_app`)

## Overview
Full-featured MVC Product & Category Management System built with PHP 8 OOP, PDO prepared statements, image upload validation (`finfo_file`, extension matching, `getimagesize`, 2 MB cap, randomized hex filenames), 10-per-page pagination, combined search + category filtering, and Post-Redirect-Get flash notifications.

## Setup
1. Start Apache and MySQL in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin (creates `product_app_db` with 4 categories and 14 sample products).
3. Open `http://localhost/INS3064-24070407/week-12/homework/product_app/public/index.php`
