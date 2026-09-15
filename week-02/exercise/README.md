# Week 02 — Exercise 02: Programming with PHP

## Task
Practice core PHP programming constructs across three scripts: calculating and classifying BMI (`bmi.php`), generating a 2–9 multiplication table with nested `for` loops (`multiplication.php`), and finding prime numbers from 1 to 100 using a reusable function (`primes.php`).

## Files
| File | Purpose |
|---|---|
| `bmi.php` | Exercise A — Calculates BMI, classifies 4 categories with `if/elseif/else`, and includes a 4-case verification table |
| `multiplication.php` | Exercise B — Renders a 2–9 multiplication table using nested `for` loops and highlights multiples of 10 and perfect squares |
| `primes.php` | Exercise C (Bonus) — Implements `isPrime($n)`, displays all 25 primes in a 5-column grid, and highlights twin primes in red |

## How to run
1. Start Apache in XAMPP.
2. Open:
   - `http://localhost/INS3064-24070407/week-02/exercise/bmi.php`
   - `http://localhost/INS3064-24070407/week-02/exercise/multiplication.php`
   - `http://localhost/INS3064-24070407/week-02/exercise/primes.php`

## What I built
- **`bmi.php`:** Extracted `calculateBmi()` and `classifyBmi()` helper functions and added a bonus multi-case table verifying Underweight, Normal weight, Overweight, and Obese results.
- **`multiplication.php`:** Built an HTML table with header row `2..9`, alternating row shading, and distinct cell highlights for multiples of 10 and perfect squares.
- **`primes.php`:** Created `isPrime(int $n): bool` checking divisors up to `sqrt($n)`, listed all 25 primes from 1 to 100 in a 5-column CSS Grid, and highlighted all twin prime pairs in red.

## What I learned
- How to factor calculation and classification logic into reusable PHP functions instead of duplicating branches.
- How nested `for` loops map cleanly to HTML table rows and columns, and how modulo/square checks can drive conditional CSS classes.
- How optimizing `isPrime()` up to `sqrt($n)` reduces unnecessary iterations and cleanly handles `$n < 2`.

## Problems and how I solved them
- **Preventing duplicate logic for multi-case testing in `bmi.php`:** Wrapping the formula and `if/elseif/else` chain inside `calculateBmi()` and `classifyBmi()` allowed both the primary card and the bonus 4-row table to share the exact same logic.

## Demo video
_Pending — add YouTube URL once recorded_
