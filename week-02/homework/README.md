# Week 02 — Homework 02: Student Grade Calculator

## Task
Build a single-file PHP application (`grade_calculator.php`) that stores student score arrays, computes each student's average, highest, lowest, and letter grade, sorts students descending by average, and renders a color-coded HTML5 table handling edge cases.

## Files
| File | Purpose |
|---|---|
| `grade_calculator.php` | Processes student scores with custom functions, sorts by average descending, and renders summary cards plus a ranked table |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-02/homework/grade_calculator.php`

## What I built
- Defined 7 student records using associative and indexed arrays, covering standard scores alongside edge cases: all `100`s, exact boundary `90.0` (`A`), all identical `75`s, and all `0`s (`F`).
- Implemented custom functions `calculateAverage()` (using a `for` loop and `round(..., 1)`), `assignGrade()` (using `if/elseif/else`), and `getGradeBadgeClass()`.
- Sorted processed records in descending order of average using `usort()` and displayed columns `Rank`, `Name`, `Scores`, `Average`, `Highest`, `Lowest`, and color-coded `Grade`, plus class summary cards.

## What I learned
- How associative arrays and indexed arrays combine to represent structured records in PHP.
- How `usort()` with the spaceship operator (`<=>`) sorts nested arrays reliably while breaking ties deterministically.
- Why explicit boundary testing (`90.0`, `0`, `100`, empty arrays) prevents off-by-one grading bugs.

## Problems and how I solved them
- **Deterministic tie-breaking in sorting:** Added a secondary `strcmp()` comparison on student names inside the `usort()` callback when two students share the same rounded average so the rank order stays consistent.

## Demo video
_Pending — add YouTube URL once recorded_
