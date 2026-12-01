# Week 11 — Exercise 11: Programming Techniques (OOP & MVC)

## Task
Practice PHP Object-Oriented Programming and MVC architecture across three parts: a reusable `Model` base class and `ProductModel` subclass (`model.php`, `product_model.php`, `session11_exercise.php`), an MVC product browser (`mvc_app/`), and an interface + abstract view hierarchy (`Renderable`, `BaseView`, `ProductListView`, `ProductDetailView`, `ErrorView`).

## Files
| File | Purpose |
|---|---|
| `model.php` | Exercise A — Base `Model` class with PDO CRUD (`findAll`, `findById`, `create`, `update`, `delete`) |
| `product_model.php` | Exercise A — `ProductModel extends Model` adding `validate()` and `InvalidArgumentException` checks |
| `session11_exercise.php` | Exercise A — Self-contained test runner exercising CRUD operations and validation exceptions |
| `mvc_app/config.php` | Exercise B — Creates/seeds `mvc_store.products` via PDO |
| `mvc_app/models/Product.php` | Exercise B — `Product` model (`getAll`, `getById`) |
| `mvc_app/controllers/ProductController.php` | Exercise B & C — Dispatches `list()`, `detail()`, and `notFound()` using view classes |
| `mvc_app/interfaces/Renderable.php` | Exercise C (Bonus) — `Renderable` contract (`render(array $data): string`) |
| `mvc_app/views/BaseView.php` | Exercise C (Bonus) — Abstract base view with `escape()` and `renderLayout()` |
| `mvc_app/views/ProductListView.php` | Exercise C (Bonus) — Concrete view returning product cards HTML |
| `mvc_app/views/ProductDetailView.php` | Exercise C (Bonus) — Concrete view returning single-product HTML or not-found state |
| `mvc_app/views/ErrorView.php` | Exercise C (Bonus) — Concrete 404/error view |
| `mvc_app/views/{layout,product_list,product_detail}.php` | Exercise B — Template files included for structural reference |
| `mvc_app/index.php` | Exercise B & C — Front-controller router (`?action=list|detail`, 404 on unknown action) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Exercise A test runner: `http://localhost/INS3064-24070407/week-11/exercise/session11_exercise.php`
3. Exercise B & C MVC Mini Project: `http://localhost/INS3064-24070407/week-11/exercise/mvc_app/index.php`

## What I built
- Built dynamic prepared `INSERT` and `UPDATE` builders in `Model` with strict identifier regex validation (`assertSafeIdentifier()`).
- Enforced product validation rules inside `ProductModel` before delegating writes to `parent::create()` and `parent::update()`.
- Refined `mvc_app/` with `Renderable` and abstract `BaseView` so controllers return string-rendered HTML views cleanly without echoing inside models or controllers.

## What I learned
- How inheritance allows shared PDO CRUD helpers in a base `Model` while child models enforce domain-specific validation.
- How interfaces (`Renderable`) and abstract classes (`BaseView`) guarantee consistent escaping and layout wrapping across every view.
- How a front-controller router maps `$_GET['action']` cleanly to controller methods and HTTP 404 responses.

## Problems and how I solved them
- **Preventing unsafe dynamic column names in `Model::create()` and `Model::update()`:** Added `assertSafeIdentifier()` matching `/^[a-zA-Z_][a-zA-Z0-9_]*$/` before building SQL column lists, while binding all values via named placeholders.

## Demo video
_Pending — add YouTube URL once recorded_
