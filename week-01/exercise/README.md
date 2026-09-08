# Week 01 — Exercise 01: Introduction to PHP

## Task
Practice core PHP syntax inside XAMPP by writing three scripts: basic output and comments (`hello.php`), embedding PHP variables and `foreach` loops in HTML5 (`personal.php`), and conditional time-based greetings with dynamic styling (`greeting.php`).

## Files
| File | Purpose |
|---|---|
| `hello.php` | Exercise A — Outputs text with `echo` and `print`, with single-line and multi-line comments |
| `personal.php` | Exercise B — HTML5 personal info page rendering PHP variables, a `foreach` hobbies list, and `date()` |
| `greeting.php` | Exercise C (Bonus) — Uses `date("G")` and `if/elseif/else` to show time-of-day greetings and dynamic background colors |

## How to run
1. Start Apache in XAMPP.
2. Open:
   - `http://localhost/INS3064-24070407/week-01/exercise/hello.php`
   - `http://localhost/INS3064-24070407/week-01/exercise/personal.php`
   - `http://localhost/INS3064-24070407/week-01/exercise/greeting.php`

## What I built
- **`hello.php`:** Added a top multi-line header comment with student details, single-line comments above each output statement, `echo` for `"Hello, World! This is my first PHP program."`, and `print` for `"PHP is fun!"`.
- **`personal.php`:** Built a styled HTML5 card layout displaying `$name`, `$studentId`, `$age`, `$hobbies` iterated via `foreach`, and current date/time via `date()`.
- **`greeting.php`:** Implemented 4-range 24-hour logic (`5–11`, `12–17`, `18–21`, `22–4`) using `date("G")` with current hour verification and bonus dynamic background gradients (yellow, orange, purple, dark blue).

## What I learned
- How PHP executes on the Apache server before sending rendered HTML to the browser.
- The difference between `echo` and `print` and how to document scripts cleanly using `//` and `/* */` comments.
- How to embed PHP variables, `foreach` loops, `if/elseif/else` branches, and `date()` cleanly inside HTML5 with `htmlspecialchars()` escaping.

## Problems and how I solved them
- **Timezone mismatch in `date()`:** XAMPP's default PHP configuration uses `Europe/Berlin`, which caused `date("G")` and `date("H:i:s")` to differ from local Vietnam time. Setting `date_default_timezone_set('Asia/Ho_Chi_Minh')` at the top of `personal.php` and `greeting.php` fixed the displayed hour and timestamps.

## Demo video
_Pending — add YouTube URL once recorded_
