# Week 14 — Hardened Product App (`product_app`)

**Student:** Giang Anh Tu (`24070407`)  
**Course:** INS3064 — Multimedia Design and Web Development  

This folder is the Week 14 copy-forward of `product_app/` hardened with:
- Centralized HTTP security headers (`App\Core\Security`)
- Per-session `hash_equals()` CSRF tokens on every POST route and form (`App\Core\Csrf`)
- Strict `httponly` + `SameSite=Lax` + `session_regenerate_id(true)` session handling (`App\Core\Auth`)
- IP-based brute-force rate limiting (5 attempts / 15 minutes) on login (`App\Core\RateLimiter`)
- Upload script-execution lockdown (`public/uploads/.htaccess`) on top of `finfo_file()`, `getimagesize()`, 2 MB size cap, and randomized filenames

See [`SECURITY_CHECKLIST.md`](SECURITY_CHECKLIST.md) for the full 8-category audit checklist.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
