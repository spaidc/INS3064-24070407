# Week 04 — Introduction to MySQL

## Topic
Designing relational database schemas in MySQL/MariaDB (`InnoDB`, `utf8mb4`), selecting appropriate data types (`INT`, `VARCHAR`, `TEXT`, `DECIMAL`, `DATE`, `DATETIME`, `ENUM`, `TINYINT(1)`), enforcing integrity with primary/foreign keys and `CHECK`/`UNIQUE` constraints, and writing idempotent seed scripts.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/jETN8dp8KMI) |
| Homework 04 — University Database | [homework/](homework/) | [Watch Demo](https://youtu.be/Yh7y-wDl6Ts) |

## Key Takeaways
1. **Dependency Order & Referential Integrity:** Creating parent tables before child tables and choosing deliberate `ON DELETE` rules (`RESTRICT`, `SET NULL`, `CASCADE`) keeps relational data consistent.
2. **Data Types & Constraints:** Using exact numeric types like `DECIMAL(10,2)` for currency or `DECIMAL(3,2)` for GPA alongside `UNIQUE`, `NOT NULL`, `DEFAULT`, and `CHECK` prevents invalid data at the database layer.
3. **Idempotent SQL Scripts:** Starting schemas with `DROP DATABASE IF EXISTS ...; CREATE DATABASE ...; USE ...;` makes scripts repeatable in both phpMyAdmin and the MySQL CLI.
