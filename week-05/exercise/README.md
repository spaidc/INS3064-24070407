# Week 05 — Exercise 05: Introduction to SQL

## Task
Practice core SQL CRUD, advanced querying, and analytical business reporting on `shop_db` in a single self-contained script (`session05_exercise.sql`).

## Files
| File | Purpose |
|---|---|
| `session05_exercise.sql` | Self-contained `shop_db` setup followed by Exercise A (CRUD), Exercise B (Sorting/Pagination/Grouping), and Exercise C Bonus (6 Business Reports) |

## How to run
1. Start MySQL (MariaDB) in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), open the **SQL** or **Import** tab, and execute `session05_exercise.sql` (or run `mysql -u root < session05_exercise.sql`).

## What I built
- **Exercise A (Basic CRUD):** Inserted 10 products across 4 categories, filtered with `WHERE >`, `BETWEEN`, `LIKE '%Pro%'`, and `IN (1, 4)`, updated `iPhone 15` price/stock, deleted inactive products (`is_active = 0`), and verified remaining active rows.
- **Exercise B (Advanced Queries):** Applied `ORDER BY price DESC`, `LIMIT 5`, `LIMIT 3 OFFSET 3`, `LIKE` partial search, `COUNT()` with `GROUP BY`, `AVG()/MIN()/MAX()`, `SUM(price * stock_qty)`, and `HAVING` group filtering.
- **Exercise C Bonus (6 Business Reports):** Implemented total inventory valuation, `CASE`-based stock status labels, per-category price ranking using session variables (`@prev_category`, `@cat_rank`), price tier segmentation, executive dashboard KPIs, and top 3 products by calculated stock value.

## What I learned
- The logical order of SQL execution (`WHERE` filters rows before grouping; `HAVING` filters groups after `GROUP BY`).
- How `CASE` expressions turn raw numeric values into readable inventory status labels and price tiers directly inside SQL.
- Why MariaDB's derived-table optimizer requires `LIMIT` (or window functions) when preserving `ORDER BY` order for session-variable ranking.

## Problems and how I solved them
- **Session-variable ranking order in MariaDB 10.4 (Report 3):** MariaDB's optimizer merged the inner `ORDER BY` before computing `@cat_rank` until `LIMIT 1000` was added inside the derived subquery, forcing sorted materialization and producing accurate per-category price ranks.

## Demo video
_Pending — add YouTube URL once recorded_
