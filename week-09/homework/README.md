# Week 09 — Homework 09: Robust Calculator

## Task
Build a single-file PHP calculator (`calculator.php`) supporting `+`, `-`, `*`, `/`, `%`, and `**` with custom exception classes, structured error logging to `calculator_errors.log`, sticky inputs, color-coded UI feedback, and session-based calculation history.

## Files
| File | Purpose |
|---|---|
| `calculator.php` | Self-submitting POST calculator with custom exceptions, file logging, sticky form, and `$_SESSION` history |
| `.htaccess` | Apache rule denying direct HTTP access to `*.log` files |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-09/homework/calculator.php`

## What I built
- Defined `InvalidInputException`, `InvalidOperatorException`, and `DivisionByZeroException` alongside `OverflowException` (`is_infinite` / `is_nan`) and a generic `Exception` fallback.
- Formatted division results to 4 decimal places (`10 / 3 = 3.3333`) and exact integer results cleanly without trailing decimals.
- Logged every caught error to `calculator_errors.log` in the format `[YYYY-MM-DD HH:MM:SS] ExceptionType: message | Input: "a op b" | IP: user_ip`.
- Stored valid calculations in `$_SESSION['calc_history']`, rendered reverse chronologically with a **Clear History** button.

## What I learned
- How PHP 8 treats floating-point overflow (`INF` / `NAN`) and why `fmod()` avoids integer truncation errors on modulo operations.
- How `ReflectionClass::getShortName()` extracts clean exception class names for structured logs.
- Why log files should be blocked from direct web access via `.htaccess`.

## Problems and how I solved them
- **Modulo by small non-zero decimals in PHP 8:** Using PHP's `%` operator casts operands to integers (causing `10 % 0.5` to fail as `10 % 0`). Checking `$b == 0.0` for `DivisionByZeroException` and computing `fmod($a, $b)` handles both zero divisors and fractional operands safely.

## Demo video
_Pending — add YouTube URL once recorded_
