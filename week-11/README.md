# Week 11 — Programming Techniques (OOP & MVC)

## Topic
Applying Object-Oriented PHP (classes, inheritance, interfaces, abstract classes, visibility modifiers, Singleton pattern), namespaces with `spl_autoload_register()`, and the Model–View–Controller (MVC) pattern with a front-controller `Router`.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/3XNbcAxLsXk) |
| Homework 11 — Contact Manager (MVC) | [homework/](homework/) | [Watch Demo](https://youtu.be/EAdM9oWAV6o) |

## Key Takeaways
1. **Separation of Concerns (MVC):** Models own PDO queries and validation, Controllers coordinate requests/redirects/flash state, and Views strictly handle escaped HTML rendering.
2. **Contracts & Reusability:** Base `Model` classes, `Renderable` interfaces, and abstract `BaseView` classes eliminate duplication across features.
3. **Front Controller & Autoloading:** Routing all requests through `public/index.php` with `spl_autoload_register()` centralizes security, dispatching, and class loading.
