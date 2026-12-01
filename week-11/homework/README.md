# Week 11 — Homework 11: Contact Manager (MVC Refactor)

## Task
Copy forward Week 10's Contact Manager into `week-11/homework/contact_manager/` and refactor it into an Object-Oriented MVC application featuring a `Database` Singleton, abstract `Model`, `ContactModel`, `ContactController`, `Router`, namespaced classes, and `spl_autoload_register()`, while preserving every Week 10 feature.

## Files
| File | Purpose |
|---|---|
| `contact_manager/public/index.php` | Front controller entry point, PSR-4 style `spl_autoload_register()`, and route registration |
| `contact_manager/public/css/style.css` | Shared responsive stylesheet |
| `contact_manager/app/core/Database.php` | Singleton PDO wrapper (`getInstance()`, `getConnection()`) |
| `contact_manager/app/core/Router.php` | Dispatches GET/POST routes (`/` , `/create`, `/store`, `/edit`, `/update`, `/delete`, and `/contacts/*` aliases) |
| `contact_manager/app/models/Model.php` | Abstract base model retrieving PDO from `Database::getInstance()` |
| `contact_manager/app/models/ContactModel.php` | Prepared-statement CRUD, search, allowlisted sorting, and input/unique-email validation |
| `contact_manager/app/controllers/ContactController.php` | Handles `index`, `create`, `store`, `edit`, `update`, `delete`, PRG flash messages, and view rendering |
| `contact_manager/app/views/layout.php` | Shared HTML5 layout with flash message banner |
| `contact_manager/app/views/contacts/*.php` | Presentation views (`index`, `create`, `edit`, `delete`) |
| `contact_manager/config/database.php` | Database configuration array |
| `contact_manager/setup.sql` | Self-contained `contact_manager` schema and 7 sample rows |
| `contact_manager/README.md` | Architecture and setup guide inside `contact_manager/` |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `contact_manager/setup.sql` if needed.
3. Open `http://localhost/INS3064-24070407/week-11/homework/contact_manager/public/index.php`

## What I built
- Preserved Week 10's entire codebase untouched and refactored a copy inside `week-11/homework/contact_manager/`.
- Separated persistence (`ContactModel`), request flow (`ContactController`), routing (`Router`), connection lifecycle (`Database` Singleton), and HTML templates (`app/views/`).
- Registered a namespace-to-directory autoloader in `public/index.php` so zero manual class `require` statements are needed.

## What I learned
- How the Singleton pattern guarantees a single PDO connection per HTTP request across all models.
- How `spl_autoload_register()` maps `App\Core`, `App\Models`, and `App\Controllers` namespaces to filesystem paths cleanly.
- How normalizing route aliases (`/contacts/edit` and `/edit`) in `Router` makes links flexible without Apache `mod_rewrite` dependencies.

## Problems and how I solved them
- **Keeping URL routing portable in XAMPP subfolders without requiring `.htaccess` `AllowOverride`:** Designed `Router::resolveCurrentPath()` to support both `?route=/...` query parameters and `PATH_INFO` / `REQUEST_URI` paths (including `/contacts/*` aliases).

## Demo video
_Pending — add YouTube URL once recorded_
