# Week 03 — Dynamic Websites and Forms

## Topic
Handling HTTP `POST` submissions with `$_POST`, performing server-side validation (`filter_var()`, `preg_match()`, `is_numeric()`), building sticky forms with XSS-safe `htmlspecialchars()`, and persisting multi-step state via `session_start()` and `$_SESSION`.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/q1BVPSMS7eo) |
| Homework 03 — Registration & Survey Form | [homework/](homework/) | [Watch Demo](https://youtu.be/GKhZdBf8Gd4) |

## Key Takeaways
1. **Server-Side Validation First:** Client-side HTML5 attributes help UX, but PHP must always re-validate every input (`filter_var`, `preg_match`, `in_array`, numeric bounds).
2. **Sticky Forms & XSS Prevention:** Retaining user input on validation failure requires escaping every value with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` while never echoing back password fields.
3. **Sessions & Redirects:** Calling `session_start()` and `header("Location: ..."); exit;` before any output enables clean multi-page flows and lockout counters.
