# Week 10 — Homework 10: Contact Manager (PDO CRUD)

## Task
Build a multi-file **Contact Manager** web application (`contact_manager/`) using PHP PDO prepared statements, server-side validation with unique email enforcement, sortable columns, search by name/email, GET-confirm + POST-delete workflow, and session flash messages.

## Files
| File | Purpose |
|---|---|
| `contact_manager/setup.sql` | Idempotent SQL script creating `contact_manager.contacts` and seeding 7 sample contacts |
| `contact_manager/config.php` | Database constants, shared PDO connection, HTML escaping, flash helpers, and validation helper |
| `contact_manager/includes/header.php` | Shared HTML5 header, navigation bar, and one-time flash message banner |
| `contact_manager/includes/footer.php` | Shared HTML5 footer |
| `contact_manager/index.php` | Sortable contact list, total contact count, and search by name or email |
| `contact_manager/add.php` | Add contact form with server-side validation, unique email check, and sticky inputs |
| `contact_manager/edit.php` | Edit contact form pre-filled by ID with missing-ID guard and exclusion-aware unique email check |
| `contact_manager/delete.php` | GET confirmation page showing contact details followed by POST deletion |
| `contact_manager/style.css` | Responsive stylesheet with zebra-striped table, pills, forms, and flash alerts |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `contact_manager/setup.sql` in phpMyAdmin (or run `mysql -u root < contact_manager/setup.sql`).
3. Open `http://localhost/INS3064-24070407/week-10/homework/contact_manager/index.php`

## What I built
- Separated database config/validation (`config.php`), shared layout (`includes/`), CRUD routes (`index.php`, `add.php`, `edit.php`, `delete.php`), and styling (`style.css`).
- Enforced PDO prepared statements on 100% of queries, including distinct named placeholders (`:search_name`, `:search_email`) and allowlist-validated `ORDER BY` column sorting.
- Handled edge cases cleanly: duplicate email rejection on add/edit, missing ID handling on `edit.php`/`delete.php`, and POST-only deletion.

## What I learned
- With `PDO::ATTR_EMULATE_PREPARES => false`, native MySQL prepared statements require distinct parameter names when the same value is matched against two columns (`name LIKE :search_name OR email LIKE :search_email`).
- Column sorting via `GET` parameters must always pass through a strict server-side allowlist because column names cannot be parameterized in SQL.

## Problems and how I solved them
- **Preventing duplicate email false positives when editing a contact:** Passed `$excludeId` into `validateContactInput()` so the uniqueness check runs `WHERE email = :email AND id <> :id`, allowing users to update other fields without changing their email.

## Demo video
_Pending — add YouTube URL once recorded_
