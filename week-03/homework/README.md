# Week 03 — Homework 03: Multi-Page Registration & Survey Form

## Task
Create a three-page PHP application (`register.php` → `survey.php` → `summary.php`) that validates registration and survey inputs server-side, maintains state across pages with `$_SESSION`, protects downstream pages with session guards, and safely displays all collected data.

## Files
| File | Purpose |
|---|---|
| `register.php` | Page 1 — Registration form with server-side validation, inline errors, sticky inputs (except passwords), and redirect to `survey.php` |
| `survey.php` | Page 2 — Session-guarded survey form (language dropdown, experience radio buttons, interests checkboxes) merging data into `$_SESSION` |
| `summary.php` | Page 3 — Session-guarded summary displaying escaped registration/survey data, personalized thank-you message, and "Start Over" session reset |
| `style.css` | Shared stylesheet providing consistent stepper, form, error, and summary styling across all three pages |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-03/homework/register.php`

## What I built
- Implemented complete server-side validation on `register.php` (required name, valid email, password ≥ 6 chars, matching confirmation, integer age 10–100, radio gender) with inline error messages and sticky field values.
- Added session guards at the top of `survey.php` and `summary.php` redirecting unauthenticated/incomplete sessions back to `register.php` before any HTML output.
- Escaped all rendered user values with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` and implemented `session_unset()` + `session_destroy()` on "Start Over".

## What I learned
- Why `session_start()` and `header("Location: ...")` redirects must execute strictly before any HTML or whitespace output.
- How to preserve sticky values for text inputs, `<select>` dropdowns, radio buttons, and multi-select checkbox arrays (`interests[]`).
- How session guards enforce step-by-step multi-page workflows cleanly.

## Problems and how I solved them
- **Operator precedence on reset guard in `summary.php`:** Wrapped `(REQUEST_METHOD === "POST" && isset($_POST["start_over"]))` in explicit parentheses alongside `isset($_GET["reset"])` for clarity and predictable behavior.

## Demo video
_Pending — add YouTube URL once recorded_
