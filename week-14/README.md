# Week 14 — Security Methods

**Topic:** Web Application Hardening (CSRF Protection, Secure File Uploads, Vulnerability Auditing, Login Rate Limiting, and HTTP Security Headers)

## Submissions
- **In-Class Exercises (A, B, C Bonus):** [`exercise/`](exercise/README.md) — Demo video: [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
- **Homework 14 (Hardened `product_app` + `SECURITY_CHECKLIST.md`):** [`homework/`](homework/README.md) — Demo video: [Course Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)

## Key Takeaways
1. Always validate uploaded files by inspecting real byte signatures (`finfo_file()` and `getimagesize()`), enforcing size limits, renaming with `random_bytes()`, and blocking script execution inside upload directories.
2. Combine prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`), context-appropriate escaping (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`), timing-safe CSRF tokens (`hash_equals()`), and `session_regenerate_id(true)` on every privilege transition.
3. Layer defense-in-depth with HTTP security headers (`CSP`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`) and rate limiting (`RateLimiter`) against brute-force attacks.
