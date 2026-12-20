# Week 15 — Product App + jQuery AJAX (`product_app`)

**Student:** Giang Anh Tu (`24070407`)  
**Course:** INS3064 — Multimedia Design and Web Development  

Final Week 15 evolution of `product_app/`, building on Week 14's security hardening with:
- RESTful JSON endpoints in `App\Controllers\ApiController` (`/api/products`, `/api/products/{id}`, `/api/categories`)
- jQuery 3.7.1 + `public/js/app.js` powering zero-reload product listing, 300ms debounced live search + category filter, `FormData` modal creation (including image uploads), animated row deletion, loading spinner overlay, and error/retry notifications
- Full CSRF (`X-CSRF-Token`), XSS escaping, PDO prepared statements, upload hardening, and non-JS MVC fallback preserved

## Demo video
[Course YouTube Playlist](https://www.youtube.com/playlist?list=PLUDQBKByyUAU)
