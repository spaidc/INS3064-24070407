# Week 01 — Homework 01: Personal Portfolio

## Task
Build a single-file, self-contained HTML5 personal portfolio page (`portfolio.php`) using embedded PHP variables, `echo`/`<?= ?>`, string concatenation/interpolation, custom embedded CSS (no external frameworks), and a dynamic `date('d M Y, H:i')` timestamp.

## Files
| File | Purpose |
|---|---|
| `portfolio.php` | Single-file personal portfolio page with PHP data variables, semantic HTML5, custom CSS, and dynamic timestamp |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-24070407/week-01/homework/portfolio.php`

## What I built
- Centralized all personal data (`$fullName`, `$studentId`, `$classCode`, `$bio`, `$educationHistory`, `$technicalSkills`, `$hobbies`, `$learningGoals`) at the top of `portfolio.php`.
- Demonstrated both string concatenation (`$pageTitle`, `$headlineNote`) and variable interpolation (`$identityTag`).
- Designed a custom responsive card-grid layout using semantic HTML5 (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`) and pure embedded CSS without external frameworks.
- Included a styled profile photo placeholder, education timeline (2 entries), technical skills with proficiency badges and progress bars (6 entries), hobbies grid (4 entries), INS3064 learning goals, and a dynamic `Last updated: d M Y, H:i` footer.

## What I learned
- Separating data declarations at the top of a PHP template from HTML markup makes single-file pages easy to maintain and read.
- Escaping all dynamic values with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` prevents accidental HTML injection even in static-data templates.
- Custom CSS Grid and CSS variables can produce a responsive, modern portfolio layout with zero external dependencies.

## Problems and how I solved them
- **Maintaining high contrast and single-file portability:** Avoiding external font CDNs and CSS frameworks meant relying on system font stacks and CSS custom properties, ensuring the page renders consistently offline on `localhost`.

## Demo video
_Pending — add YouTube URL once recorded_
