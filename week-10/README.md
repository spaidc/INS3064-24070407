# Week 10 — PHP with MySQL

## Topic
Connecting PHP 8 applications to MySQL/MariaDB via PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false`), executing parameterized CRUD queries, implementing safe search and `LIMIT/OFFSET` pagination, and building a multi-file Contact Manager with PRG flash messages.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/flMbQ3palgY) |
| Homework 10 — Contact Manager (PDO CRUD) | [homework/](homework/) | [Watch Demo](https://youtu.be/4dPHsRYTPR8) |

## Key Takeaways
1. **Prepared Statements Everywhere:** Binding every dynamic value (`:name`, `:id`, `:search`, `PDO::PARAM_INT` for pagination) eliminates SQL injection vulnerabilities.
2. **Safe Sorting & Deletion:** Dynamic `ORDER BY` fields require strict allowlist mapping, and destructive deletes must require a `POST` request (after a `GET` confirmation view).
3. **PRG & Shared Helpers:** Redirecting after successful `POST` writes (`header('Location: ...'); exit;`) with one-time session flash messages keeps CRUD workflows clean and idempotent on refresh.
