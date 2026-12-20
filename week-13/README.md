# Week 13 — Cookies and Sessions

## Topic
Session-based authentication (`session_start()`, `session_regenerate_id(true)`), secure password storage (`password_hash()`, `password_verify()`), persistent "Remember Me" cookies (`httponly`, `samesite=Lax`, SHA-256 DB token hashing & rotation), protected routes, and Role-Based Access Control (RBAC).

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU) |
| Homework 13 — Product App + Authentication | [homework/](homework/) | [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU) |

## Key Takeaways
1. **Password & Session Hygiene:** Always store passwords with `password_hash(..., PASSWORD_DEFAULT)`, verify with `password_verify()`, and call `session_regenerate_id(true)` upon login.
2. **Secure Remember-Me Tokens:** Generate cryptographic tokens (`bin2hex(random_bytes(32))`), store only their SHA-256 hashes in MySQL, set `httponly` + `samesite=Lax` flags, and rotate tokens on auto-login.
3. **Authentication vs. Authorization:** Gate routes for logged-in users (`Auth::requireAuth()`) and enforce role permissions (`requireRole('admin')` → 403 Forbidden) separately.
