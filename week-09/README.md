# Week 09 — Error Handling and Debugging

## Topic
Structured exception handling in PHP (`try-catch-finally`), creating domain-specific custom `Exception` subclasses, detecting arithmetic edge cases (`is_infinite`, `is_nan`, division/modulo by zero), persisting leveled error logs, and displaying safe, user-friendly feedback.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/-ntafFF8lAg) |
| Homework 09 — Robust Calculator | [homework/](homework/) | [Watch Demo](https://youtu.be/phvwXfQTPIc) |

## Key Takeaways
1. **Typed Exception Hierarchies:** Distinct exception classes (`ValidationException`, `DatabaseException`, `DivisionByZeroException`) allow tailored recovery and UI messages per failure category.
2. **Fail Fast & Guard Boundaries:** Checking empty/non-numeric inputs, valid operators, zero divisors, and `INF`/`NAN` prevents runtime warnings and uncaught fatal errors.
3. **Observability Without Exposure:** Logging technical details (`query`, `ExceptionType`, `IP`, timestamps) to protected server-side `.log` files keeps users informed without leaking sensitive stack traces.
