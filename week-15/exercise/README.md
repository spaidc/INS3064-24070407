# Week 15 — Exercise 15: jQuery & AJAX

## Task
Build interactive jQuery UI components (accordion, tabs, modal), an AJAX JSON CRUD product manager (`ajax_app/`), and a 300ms debounced real-time search endpoint (`search.php`) without full-page reloads.

## Files
| File | Purpose |
|---|---|
| `jquery_ui/index.html` | Accordion (4 sections), tab navigation (`data-tab`), and accessible fade modal popup (Exercise A) |
| `jquery_ui/style.css` | Custom CSS styling for Exercise A UI components |
| `ajax_app/config.php` | Hardened PDO connection auto-creating `week15_ajax_app` and seeding 4 sample products (Exercise B) |
| `ajax_app/api.php` | JSON endpoint handling `list` (GET), `add` (POST), and `delete` (POST) actions with prepared statements (Exercise B) |
| `ajax_app/search.php` | Prepared-statement `LIKE` endpoint returning matching products and total counts for live search (Exercise C Bonus) |
| `ajax_app/index.html` | jQuery 3.7.1 frontend with AJAX load/add/delete, `$(document).on(...)` delegation, XSS-safe rendering, loading spinner, 300ms debounce, and `<mark>` highlights |
| `ajax_app/style.css` | Styling for the AJAX table, spinner pill, alerts, and `<mark>` match highlights |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-15/exercise/jquery_ui/index.html` for Exercise A.
3. Open `http://localhost/INS3064-24070407/week-15/exercise/ajax_app/index.html` for Exercises B & C.

## What I built
- Implemented all three jQuery UI widgets (single-open accordion with `.slideToggle()`, `data-tab` switching, and multi-dismiss modal with `.fadeIn()`/`.fadeOut()`).
- Built a RESTful JSON mini-API (`api.php`) consumed dynamically by jQuery `$.ajax()` with event delegation and XSS escaping.
- Added 300ms debounced live search (`search.php`) displaying result counts, `"Searching..."` feedback, empty-state messaging, and safe `<mark>` text highlighting.

## What I learned
- Debouncing `keyup` events avoids flooding the backend API with redundant queries while keeping live search responsive.
- Event delegation via `$(document).on('click', '.btn-delete', ...)` keeps dynamically rendered rows interactive after DOM replacement.
- Escaping raw API strings before inserting `<mark>` highlight tags keeps client-side highlighting immune to XSS.

## Problems and how I solved them
- **Problem:** Regex-highlighting raw product names containing special characters could break markup or introduce XSS.  
  **Solution:** Applied `escapeHtml()` to both the product name and the query term first, escaped regex metacharacters, and only then wrapped matches with `<mark>...</mark>`.

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
