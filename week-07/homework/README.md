# Week 07 — Homework 07: 10 Advanced Bookstore Queries

## Task
Write 10 advanced SQL queries (`bookstore_queries.sql`) against the 3NF `bookstore_db` schema from Homework 06, covering multi-table `JOIN`s, `GROUP BY` + `HAVING`, subqueries (including tie-safe ranking without `LIMIT`), a SQL `VIEW`, and a 12-month recursive CTE revenue report.

## Files
| File | Purpose |
|---|---|
| `bookstore_queries.sql` | 10 numbered, documented SQL queries (explicit `JOIN`s, zero `SELECT *`) with verified expected output tables |

## How to run
1. Start MySQL (MariaDB) in XAMPP and ensure `bookstore_db` is loaded (`week-06/homework/bookstore_db.sql`).
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), select `bookstore_db`, and execute `bookstore_queries.sql` (or run `mysql -u root < bookstore_queries.sql`).

## What I built
- **Queries 1–3 (JOINs):** Books with authors (showing multi-author rows), order line items sorted descending by date, and a 4-table `JOIN` with `GROUP_CONCAT` listing each book's publisher and genres.
- **Queries 4–5 (Aggregates):** Sales per book (`LEFT JOIN` + `COALESCE` preserving unsold titles) and customer order summary (including zero-order customer `Vo Quoc Huy`).
- **Queries 6–8 (Subqueries & HAVING):** Books above average price via scalar subquery, tie-safe best-selling author using nested subqueries in `HAVING` without `LIMIT` (returning tied leaders `Robert C. Martin` and `Nguyen Nhat Anh` at 6 units each), and prolific reviewers (`rating >= 3`, `HAVING COUNT > 2`).
- **Queries 9–10 (VIEW & Recursive CTE):** Created `v_book_sales_summary` using pre-aggregated subqueries to avoid fan-out duplication, and built a 12-month current-year revenue report via `WITH RECURSIVE months`.

## What I learned
- Why joining two one-to-many child tables (`order_items` and `reviews`) directly to `books` causes row multiplication, and how pre-aggregated derived tables inside a `VIEW` prevent double counting.
- How nested subqueries in `HAVING` find maximum totals without dropping tied winners.
- How `WITH RECURSIVE` generates a complete 12-month calendar spine so zero-revenue months are never omitted.

## Problems and how I solved them
- **Avoiding fan-out multiplication in `v_book_sales_summary` (Query 9):** Pre-aggregated `order_items` and `reviews` separately by `book_id` before `LEFT JOIN`ing them to `books` and `publishers`, ensuring exact sales totals and exact review counts/averages.

## Demo video
_Pending — add YouTube URL once recorded_
