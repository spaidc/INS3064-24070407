# Week 10 — Exercise 10: PHP with MySQL (PDO)

## Task
Build a single-file PDO product management application (`session10_exercise.php`) backed by `store_db` (`setup.sql`), implementing safe database connection handling, full CRUD (`?action=list|add|edit|delete`) using prepared statements, and bonus search & pagination (`10` items/page).

## Files
| File | Purpose |
|---|---|
| `setup.sql` | Idempotent SQL script creating `store_db.products` with 15 sample products |
| `session10_exercise.php` | Single-file PDO CRUD application with prepared statements, validation, POST-only delete, search, and pagination |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin (or run `mysql -u root < setup.sql`).
3. Open `http://localhost/INS3064-24070407/week-10/exercise/session10_exercise.php`

## What I built
- **Exercise A (Connect & Read):** Connected via PDO inside `try-catch` with `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES => false`, sorted products by `name ASC`, formatted prices with `number_format($price, 2)`, and escaped output via `htmlspecialchars()`.
- **Exercise B (Full CRUD):** Implemented `?action=list|add|edit|delete` with named placeholders on every query, server-side validation (`name` non-empty, `price > 0`, `stock >= 0`), POST-only delete with confirmation, and PRG flash feedback.
- **Exercise C Bonus (Pagination & Search):** Added prepared `LIKE :search` name filtering, `COUNT(*)` total calculation, `LIMIT :offset, :perPage` bound with `PDO::PARAM_INT`, preserved search state across page links, "Clear" filter, and `"Showing X–Y of Z products"`.

## What I learned
- Why `PDO::ATTR_EMULATE_PREPARES => false` requires binding `LIMIT` and `OFFSET` explicitly with `PDO::PARAM_INT`.
- How Post-Redirect-Get (PRG) with session flash messages prevents duplicate `INSERT`/`DELETE` submissions on browser refresh.
- Why destructive actions like `delete` must only accept `POST` requests.

## Problems and how I solved them
- **Native prepared statements rejecting string-bound `LIMIT` parameters:** Bound `:offset` and `:perPage` explicitly with `PDO::PARAM_INT` on the `PDOStatement` before calling `execute()`.

## Demo video
_Pending — add YouTube URL once recorded_
