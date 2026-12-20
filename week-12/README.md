# Week 12 — Web Application Development

## Topic
Building complete multi-entity PHP + MySQL CRUD web applications using MVC architecture, Post-Redirect-Get (PRG) flash messaging, secure file uploads (`finfo_file`, random hex filenames, size caps), combined search/category filtering with pagination, and SQL aggregate dashboards.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU) |
| Homework 12 — Product Management System (`product_app/`) | [homework/](homework/) | [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU) |

## Key Takeaways
1. **Secure File Uploads:** Never trust `$_FILES['name']` or `$_FILES['type']`; validate real MIME bytes via `finfo_file()`, verify extension alignment, cap size at 2 MB, and generate `bin2hex(random_bytes(16))` filenames.
2. **Synchronized Search, Filter & Pagination:** Reusing one filter-building helper for both `COUNT(*)` and `LIMIT :offset, :limit` guarantees accurate page numbers and `"Showing X–Y of Z"` labels.
3. **Foreign Key Lifecycle:** Designing `ON DELETE SET NULL` on `products.category_id` and cleaning up replaced/deleted images keeps both database references and disk storage consistent.
