# Week 06 — Homework 06: Online Bookstore ERD & Schema

## Task
Design a 3NF relational database for an Online Bookstore system, documented in a text-based Crow's Foot ERD (`bookstore_erd.md`) and implemented as an idempotent 10-table SQL schema with realistic seed data (`bookstore_db.sql`).

## Files
| File | Purpose |
|---|---|
| `bookstore_erd.md` | Crow's Foot ASCII ERD, entity/attribute dictionary, relationship cardinalities, and 3NF summary |
| `bookstore_db.sql` | Idempotent 10-table `bookstore_db` schema (`InnoDB`, `utf8mb4`), 3NF compliance notes, constraints, and sample data |

## How to run
1. Start MySQL (MariaDB) in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), open the **SQL** or **Import** tab, and execute `bookstore_db.sql` (or run `mysql -u root < bookstore_db.sql`).

## What I built
- Created a 10-table 3NF schema (`authors`, `publishers`, `categories`, `books`, `book_authors`, `book_categories`, `customers`, `orders`, `order_items`, `reviews`) using `ENGINE=InnoDB` and `utf8mb4_unicode_ci`.
- Modeled both M:N relationships (`books` ↔ `authors`, `books` ↔ `categories`) via composite-PK junction tables, plus a self-referencing `categories.parent_id` hierarchy.
- Seeded 6 authors, 4 publishers, 6 categories, 10 books (including an unsold catalog book), 6 customers (including 1 with zero orders), 8 orders (dated in 2026), 17 order items, and 12 reviews (including prolific reviewers).

## What I learned
- How to translate business domain entities and cardinalities (1:N, M:N, self-referencing 1:N) from an ERD into InnoDB foreign keys.
- How `CHECK`, `UNIQUE`, `DEFAULT`, and `ON DELETE` rules work together to prevent orphan records, invalid ratings, or negative prices.
- How designing representative edge cases in seed data (0-order customers, unsold books, multi-author books) supports realistic reporting queries in Week 07.

## Problems and how I solved them
- **Keeping `orders.total_amount` consistent with `order_items`:** Calculated every seeded order's `total_amount` directly from the sum of its `order_items.subtotal` values so subsequent aggregate reports reconcile cleanly.

## Demo video
_Pending — add YouTube URL once recorded_
