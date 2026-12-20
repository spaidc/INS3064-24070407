# Week 01 — Introduction to PHP

## Topic
Setting up the local XAMPP (Apache + PHP) environment, writing core PHP output statements (`echo`, `print`), embedding PHP inside valid HTML5, working with variables, arrays, `foreach` loops, conditional logic (`if/elseif/else`), and formatting dynamic timestamps with `date()`.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/yzgBDWtfYHM) |
| Homework 01 — Personal Portfolio | [homework/](homework/) | [Watch Demo](https://youtu.be/tF0GwsI5aKU) |

## Key Takeaways
1. **Server-Side Execution:** PHP runs on Apache and outputs plain HTML to the browser, keeping source logic hidden while generating dynamic content.
2. **Clean PHP + HTML Separation:** Storing data in PHP variables/arrays at the top of a file and escaping output with `htmlspecialchars()` keeps templates readable and safe.
3. **Time & Control Flow:** Combining `date("G")` with `if/elseif/else` and `date_default_timezone_set()` allows reliable time-aware UI behavior and accurate timestamps.
