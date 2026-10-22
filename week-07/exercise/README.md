# Week 07 — Exercise 07: Advanced SQL

## Task
Practice multi-table `JOIN`s, aggregate reporting (`GROUP BY`, `HAVING`, derived tables, `DATE_FORMAT`), window functions (`LAG`), and relational division (`NOT EXISTS`) on the Handbook's `shop_db` dataset in `session07_exercise.sql`.

## Files
| File | Purpose |
|---|---|
| `session07_exercise.sql` | Self-contained `shop_db` setup followed by Exercise A (6 JOIN queries), Exercise B (5 aggregate reports), and Exercise C Bonus (2 complex queries) |

## How to run
1. Start MySQL (MariaDB) in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), go to **SQL** or **Import**, and execute `session07_exercise.sql` (or run `mysql -u root < session07_exercise.sql`).

## What I built
- **Exercise A (6 JOIN Queries):** Implemented `INNER JOIN` (10 orders with customer info), `LEFT JOIN` (all products with categories), `LEFT JOIN + IS NULL` (empty category `Toys`), 3-table `JOIN` with `line_total`, `LEFT JOIN + GROUP BY` (showing `Giang Vo = 0`), and `LEFT JOIN + IS NULL` for never-ordered products.
- **Exercise B (5 Aggregate Reports):** Computed revenue by category, top 5 customers by spending (`LIMIT 5`), average order value per customer via a derived table, monthly revenue using `DATE_FORMAT`, and categories with `HAVING AVG(price) > 50`.
- **Exercise C Bonus (2 Complex Queries):** Calculated month-over-month revenue growth percentage using a CTE + `LAG() OVER (ORDER BY month)` and solved relational division ("customers who bought from every category") using double `NOT EXISTS` while documenting cancelled-order exclusion.

## What I learned
- How `LEFT JOIN` paired with `IS NULL` identifies missing relationships such as empty categories or unpurchased products.
- Why averaging per-order totals requires a derived table (or CTE) before grouping by customer.
- How `LAG()` over a monthly CTE computes period-over-period growth cleanly with `NULL` for the initial month.

## Problems and how I solved them
- **Preserving zero-revenue categories when filtering out cancelled orders in Exercise B Q1:** Replaced a restrictive `WHERE` clause with `SUM(CASE WHEN o.status <> 'cancelled' THEN oi.quantity * oi.unit_price ELSE 0 END)` so `Toys` (`0.00`) remains visible alongside active categories.

## Demo video
_Pending — add YouTube URL once recorded_
