# Week 06 — Exercise 06: Database Design

## Task
Design normalized relational schemas in `session06_exercise.sql` across three exercises: a Blog platform (`blog_db`), an E-commerce store (`ecommerce_design_db`), and 3NF normalization of a denormalized student-course table (`normalization_3nf_db`) with a verification `JOIN`.

## Files
| File | Purpose |
|---|---|
| `session06_exercise.sql` | Idempotent SQL script creating `blog_db`, `ecommerce_design_db`, and `normalization_3nf_db` with InnoDB tables, indexes, constraints, and 3NF verification query |

## How to run
1. Start MySQL (MariaDB) in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), go to **SQL** or **Import**, and execute `session06_exercise.sql` (or run `mysql -u root < session06_exercise.sql`).

## What I built
- **Exercise A (`blog_db`):** Created `blog_users`, `categories`, `posts`, `comments`, `tags`, and `post_tags` with composite PK `(post_id, tag_id)` and `ON DELETE CASCADE` / `ON DELETE SET NULL` foreign key rules.
- **Exercise B (`ecommerce_design_db`):** Created `customers`, self-referencing `categories` (`parent_id` nullable), `products` (`DECIMAL(10,2)`), `orders` (`ENUM` status, indexes on `customer_id` and `status`), and `order_items` (historical `unit_price` snapshot + composite index on `(order_id, product_id)`).
- **Exercise C Bonus (`normalization_3nf_db`):** Decomposed `raw_student_courses` into 3NF (`students`, `instructors`, `courses`, `enrollments`), inserted all normalized rows, and wrote a 4-table `JOIN` reconstructing the 5 original rows exactly.

## What I learned
- How junction tables with composite primary keys resolve many-to-many relationships cleanly.
- Why `order_items.unit_price` must store a historical snapshot rather than referencing live `products.price`.
- How 2NF eliminates partial dependencies on composite keys and 3NF eliminates transitive dependencies (such as `instructor_email` depending on `instructor_name` instead of `course_code`).

## Problems and how I solved them
- **Self-referencing `categories.parent_id` and `posts.category_id` with `ON DELETE SET NULL`:** Ensured both foreign key columns explicitly allow `NULL` so InnoDB accepts `ON DELETE SET NULL` without schema creation errors.

## Demo video
_Pending — add YouTube URL once recorded_
