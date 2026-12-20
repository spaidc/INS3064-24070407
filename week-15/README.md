# Week 15 — jQuery & AJAX

**Topic:** Client-Side Interactivity with jQuery, Asynchronous JSON APIs, Debounced Live Search, and Progressive Enhancement

## Submissions
- **In-Class Exercises (A, B, C Bonus):** [`exercise/`](exercise/README.md) — Demo video: [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
- **Homework 15 (Product App + jQuery AJAX):** [`homework/`](homework/README.md) — Demo video: [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)

## Key Takeaways
1. Pair `$(document).on(...)` event delegation with XSS-safe DOM rendering so dynamically loaded AJAX rows stay interactive without page reloads.
2. Combine a 300ms `setTimeout` debounce on `keyup` with combined backend filter parameters (`search` + `category_id`) for fast, low-overhead live search.
3. Preserve security parity across API endpoints by checking session auth (`401`), validating `X-CSRF-Token` (`403`), using PDO prepared statements, and hiding loading spinners in `complete`.
