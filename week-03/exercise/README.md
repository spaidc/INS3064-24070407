# Week 03 — Exercise 03: Dynamic Websites and Forms

## Task
Build three interactive PHP form applications using `POST` handling, server-side validation, sticky inputs, and PHP sessions: a validated contact form (`contact.php`), an arithmetic calculator (`calculator.php`), and a session-protected login form with attempt lockout (`login.php`).

## Files
| File | Purpose |
|---|---|
| `contact.php` | Exercise A — Self-submitting `POST` contact form validating name, email (`filter_var`), phone (`preg_match`), and message with sticky values |
| `calculator.php` | Exercise B — `POST` calculator supporting `+`, `−`, `×`, `÷`, `is_numeric()` validation, division-by-zero checks, and sticky `<select>` |
| `login.php` | Exercise C (Bonus) — Session-based login (`admin` / `123456`) tracking `$_SESSION["attempts"]`, locking inputs after 3 failures, and offering "Reset Attempts" |

## How to run
1. Start Apache in XAMPP.
2. Open:
   - `http://localhost/INS3064-24070407/week-03/exercise/contact.php`
   - `http://localhost/INS3064-24070407/week-03/exercise/calculator.php`
   - `http://localhost/INS3064-24070407/week-03/exercise/login.php`

## What I built
- **`contact.php`:** Validated all 4 fields server-side, retained user input safely via `htmlspecialchars()` on error, and rendered a green confirmation box upon success.
- **`calculator.php`:** Implemented numeric validation, zero-divisor guard, sticky dropdown option retention, and formatted equations (`15 + 7 = 22`).
- **`login.php`:** Called `session_start()` at the top, tracked failed logins in `$_SESSION["attempts"]`, disabled inputs and button once locked (`>= 3`), and added a redirect-based reset link.

## What I learned
- How `$_SERVER["REQUEST_METHOD"] === "POST"` separates initial page loads from form submissions.
- Why server-side validation (`filter_var`, `preg_match`, `is_numeric`) is essential even when HTML5 input types are present.
- How `session_start()` persists state such as failed login counts across page reloads and why `header("Location: ...")` prevents duplicate GET/POST actions.

## Problems and how I solved them
- **Testing server-side validation when HTML5 blocks submission:** Added `novalidate` on `contact.php` so malformed emails or empty fields reach PHP's `filter_var()` and custom validation rules directly during testing and demos.

## Demo video
_Pending — add YouTube URL once recorded_
