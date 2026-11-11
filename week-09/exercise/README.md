# Week 09 — Exercise 09: Error Handling and Debugging

## Task
Implement exception-driven form processing (`try-catch-finally`), custom exception classes (`ValidationException`, `DatabaseException`), and a reusable file-based `ErrorLogger` class in `session09_exercise.php`.

## Files
| File | Purpose |
|---|---|
| `session09_exercise.php` | Combines Exercise A (`try-catch-finally` registration), Exercise B (`ValidationException` & `DatabaseException` controller), and Exercise C Bonus (`ErrorLogger` writing to `logs/app.log`) |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-09/exercise/session09_exercise.php`

## What I built
- **Exercise A (`try-catch-finally`):** Validated `username`, `email`, `password` (≥ 8 chars), `confirm_password`, duplicate `"admin"`, and simulated `"error_*"` database failure inside a `try` block, displaying friendly error/success panels and a `finally` completion notice on every run.
- **Exercise B (Custom Exceptions):** Implemented `ValidationException` (`getErrors(): array`), `DatabaseException` (`getQuery(): string`), and `UserRegistrationController` (`validate`, `saveToDatabase`, `register`) caught via separate `catch` blocks plus a fallback `Exception` catch.
- **Exercise C Bonus (`ErrorLogger`):** Created `ErrorLogger` that auto-creates `logs/`, appends `[YYYY-MM-DD HH:MM:SS] [LEVEL] msg` entries with `FILE_APPEND`, logs `INFO`/`WARNING`/`ERROR` events from Exercise A, and displays the 5 most recent color-coded log lines.

## What I learned
- How `finally` guarantees cleanup or status reporting regardless of whether an exception was thrown.
- Why separating domain exceptions (`ValidationException` vs. `DatabaseException`) lets UI handlers present field-level feedback without exposing internal SQL details in production.
- How `FILE_APPEND | LOCK_EX` ensures safe, non-destructive log appending.

## Problems and how I solved them
- **Keeping two independent forms testable on one page:** Added a hidden `demo_mode` field (`ex_ac` vs. `ex_b`) so submitting either form executes only its corresponding handler while preserving sticky values.

## Demo video
_Pending — add YouTube URL once recorded_
