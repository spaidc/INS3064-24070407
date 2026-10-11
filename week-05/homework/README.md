# Week 05 — Homework 05: 10 University SQL Queries

## Task
Write 10 well-documented SQL queries (`university_queries.sql`) targeting the `university_db` database from Homework 04, covering `SELECT`, `WHERE`, `AND/OR`, `ORDER BY`, `LIMIT`, `LIKE`, aggregates, `GROUP BY + HAVING`, two-table `JOIN`, and multi-table `JOIN`, with verified expected output blocks.

## Files
| File | Purpose |
|---|---|
| `university_queries.sql` | 10 commented SQL queries against `university_db` with exact MariaDB-verified expected output tables |

## How to run
1. Start MySQL (MariaDB) in XAMPP and ensure `university_db` is loaded (`week-04/homework/university_db.sql`).
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), select `university_db`, and run queries from `university_queries.sql` in the **SQL** tab (or run `mysql -u root < university_queries.sql`).

## What I built
- **Queries 1–6 (Filtering, Sorting & Pagination):** Basic `SELECT` of all student columns, `gpa > 3.20` comparison, `(department_id = 1 OR department_id = 2) AND credits >= 3`, multi-column `ORDER BY`, `LIMIT 3` top completed enrollments, and `LIKE` title search.
- **Queries 7–8 (Aggregates & Grouping):** Course counts and total credits per department (`LEFT JOIN` + `COUNT` + `SUM`), and prolific students (`HAVING COUNT(e.enrollment_id) > 2`) with `ROUND(AVG(e.grade_point), 2)`.
- **Queries 9–10 (Joins):** Two-table `JOIN` (`courses` + `instructors`) and four-table `JOIN` (`enrollments` + `students` + `courses` + `semesters`) with `COALESCE` formatting for ungraded active enrollments.
- Verified every query directly in MariaDB 10.4.32 and recorded exact row counts and ASCII result tables below each query.

## What I learned
- How `LEFT JOIN` keeps departments with zero courses visible in aggregate summaries, whereas `INNER JOIN` restricts to matched rows.
- How `GROUP BY` combined with `HAVING` filters aggregated metrics such as enrollment counts per student.
- How `COALESCE()` turns `NULL` grade values on active enrollments into clean `'N/A'` display values.

## Problems and how I solved them
- **Displaying `NULL` grades cleanly alongside completed grades in Query 10:** Used `COALESCE(e.letter_grade, 'N/A')` and `COALESCE(CAST(e.grade_point AS CHAR), 'N/A')` so active `enrolled` rows remain readable in the transcript table.

## Demo video
_Pending — add YouTube URL once recorded_
