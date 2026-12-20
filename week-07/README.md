# Week 07 — Advanced SQL

## Topic
Multi-table `INNER` and `LEFT` joins, `IS NULL` anti-joins, derived tables, scalar and correlated subqueries, `HAVING` filters, SQL `VIEW`s, window functions (`LAG()`), relational division (`NOT EXISTS`), and recursive CTEs (`WITH RECURSIVE`).

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/voxJ_uWB8Zg) |
| Homework 07 — 10 Advanced Bookstore Queries | [homework/](homework/) | [Watch Demo](https://youtu.be/qavJl7S2mms) |

## Key Takeaways
1. **Anti-Joins & NULL Safety:** `LEFT JOIN` combined with `IS NULL` and `COALESCE()` surfaces missing relationships (empty categories, unsold books, zero-order customers) without losing rows.
2. **Preventing Fan-Out Aggregation Errors:** Pre-aggregating independent child tables (`order_items` and `reviews`) in derived tables before joining guarantees accurate KPIs in SQL `VIEW`s.
3. **Analytical SQL Patterns:** Window functions (`LAG()`), tie-safe `HAVING` subqueries, double `NOT EXISTS` division, and recursive month CTEs solve real reporting requirements directly in SQL.
