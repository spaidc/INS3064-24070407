# Week 04 — Exercise 04: Introduction to MySQL

## Task
Design and create three relational MySQL databases in `session04_exercise.sql`: `student_management` (`classes` & `students`), `shop_db` (`categories` & `products`), and the bonus `library_db` (`books`, `members`, & `borrowings`), complete with constraints, `DESCRIBE` checks, and sample seed data.

## Files
| File | Purpose |
|---|---|
| `session04_exercise.sql` | Idempotent SQL script creating `student_management`, `shop_db`, and `library_db` with InnoDB tables, foreign keys, `CHECK` constraints, `DESCRIBE` verification, and sample rows |

## How to run
1. Start MySQL (MariaDB) in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), go to the **SQL** or **Import** tab, and execute `session04_exercise.sql` (or run via CLI: `mysql -u root < session04_exercise.sql`).

## What I built
- **Exercise A (`student_management`):** Created `classes` and `students` with `AUTO_INCREMENT` primary keys, `UNIQUE` email/student code, 3-option `ENUM` gender, `ON DELETE SET NULL` foreign key, and seeded 2 classes and 5 students.
- **Exercise B (`shop_db`):** Created `categories` (`category_name UNIQUE`) and `products` (`DECIMAL(10,2)` price, `DEFAULT 0` stock, `TINYINT(1)` active flag, `ON UPDATE CURRENT_TIMESTAMP`, `FOREIGN KEY` to `categories`), and seeded 4 categories and 8 products.
- **Exercise C Bonus (`library_db`):** Created `books` (`isbn UNIQUE`, copy counts with `CHECK`), `members` (`email UNIQUE`, `is_active`), and `borrowings` (`ON DELETE RESTRICT` foreign keys, `status ENUM('borrowed','returned','overdue')`, nullable `return_date`), and seeded 5 books, 3 members, and 5 borrowings.

## What I learned
- Why parent tables must be created before child tables that reference them via `FOREIGN KEY`.
- How `ON DELETE SET NULL` vs. `ON DELETE RESTRICT` protects or detaches related records depending on business rules.
- How `ENGINE=InnoDB` and `utf8mb4_unicode_ci` ensure foreign key enforcement and full Unicode support.

## Problems and how I solved them
- **MariaDB 10.4 `DATE` default limitation:** Avoided expression-based `DEFAULT (CURRENT_DATE)` on `DATE` columns (which MariaDB 10.4 does not accept uniformly) by declaring `joined_date DATE NOT NULL` with explicit seed dates and reserving `DEFAULT CURRENT_TIMESTAMP` for `TIMESTAMP`/`DATETIME` columns.

## Demo video
_Pending — add YouTube URL once recorded_
