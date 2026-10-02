# Week 04 — Homework 04: University Course Registration Database

## Task
Design and implement an idempotent MySQL relational database (`university_db.sql`) for a University Course Registration System consisting of 6 InnoDB tables (`departments`, `semesters`, `instructors`, `students`, `courses`, `enrollments`) with constraints and realistic Vietnamese sample data.

## Files
| File | Purpose |
|---|---|
| `university_db.sql` | Idempotent SQL script creating `university_db`, 6 normalized tables in dependency order, constraints, and sample data |

## How to run
1. Start MySQL (MariaDB) in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), open the **SQL** or **Import** tab, and run `university_db.sql` (or run `mysql -u root < university_db.sql`).

## What I built
- Designed 6 tables in dependency order using `snake_case` naming and `ENGINE=InnoDB`: `departments` (5 rows), `semesters` (5 rows), `instructors` (6 rows), `students` (8 rows), `courses` (7 rows), and `enrollments` (14 rows).
- Applied `PRIMARY KEY` (`AUTO_INCREMENT`), `FOREIGN KEY` actions (`ON DELETE RESTRICT`, `ON DELETE SET NULL`, `ON DELETE CASCADE`, `ON UPDATE CASCADE`), `UNIQUE` constraints (emails, codes, and composite `unique_enrollment (student_id, course_id, semester_id)`), `ENUM`, `DECIMAL(3,2)`, `DEFAULT`, and `CHECK` constraints (`gpa` and `grade_point` between `0.00` and `4.00`, `credits` between `1` and `6`).
- Added inline comments explaining every table, foreign key rule, and constraint.

## What I learned
- How to resolve many-to-many relationships between `students`, `courses`, and `semesters` using an `enrollments` junction table with a composite `UNIQUE` constraint.
- How to pick precise column types (`DECIMAL(3,2)` for 4.00-scale GPA, `ENUM` for fixed statuses/genders, `TINYINT(1)` for boolean flags).
- How idempotent drop-and-create headers let a schema script be re-executed cleanly during testing.

## Problems and how I solved them
- **Safe re-execution across foreign key dependencies:** Added both `DROP DATABASE IF EXISTS university_db` and reverse-order `DROP TABLE IF EXISTS` statements so the script executes cleanly top-to-bottom without constraint drop errors.

## Demo video
_Pending — add YouTube URL once recorded_
