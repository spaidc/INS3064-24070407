# Online Bookstore — Entity-Relationship Diagram (ERD)

**Student:** Giang Anh Tu (`24070407`) · **Course:** INS3064 · **Assignment:** Week 06 — Homework 06  
**Database:** `bookstore_db` (10 tables · Third Normal Form / 3NF · `InnoDB`)

---

## 1. Crow's Foot Text Diagram

```text
+-------------------+       1           N +-------------------+
|    publishers     |--------------------<|       books       |
+-------------------+                     +-------------------+
| PK publisher_id   |                     | PK book_id        |
|    publisher_name |                     | FK publisher_id   |
|    address        |                     | UK isbn           |
|    website        |                     |    title          |
|    created_at     |                     |    price          |
+-------------------+                     |    stock_quantity |
                                          |    publication_dt |
                                          |    description    |
                                          +-------------------+
                                             |      |      |
        +------------------------------------+      |      +------------------------------------+
        | 1                                         | 1                                         | 1
        |                                           |                                           |
        v N                                         v N                                         v N
+-------------------+                     +-------------------+                     +-------------------+
|   book_authors    |                     |  book_categories  |                     |    order_items    |
+-------------------+                     +-------------------+                     +-------------------+
| PK,FK book_id     |                     | PK,FK book_id     |                     | PK order_item_id  |
| PK,FK author_id   |                     | PK,FK category_id |                     | FK order_id       |
+-------------------+                     +-------------------+                     | FK book_id        |
        ^ N                                         ^ N                             |    quantity       |
        |                                           |                               |    unit_price     |
        | 1                                         | 1                             |    subtotal       |
+-------------------+                     +-------------------+                     +-------------------+
|      authors      |                     |    categories     |                             ^ N
+-------------------+                     +-------------------+                             |
| PK author_id      |                     | PK category_id    |                             | 1
|    full_name      |                     | FK parent_id (opt)|--+                  +-------------------+
|    nationality    |                     |    category_name  |  | (self-ref 1:N)   |      orders       |
|    biography      |                     |    description    |<-+                  +-------------------+
|    created_at     |                     +-------------------+                     | PK order_id       |
+-------------------+                                                               | FK customer_id    |
                                                                                    |    order_date     |
                                          +-------------------+       1           N |    status         |
                                          |     customers     |--------------------<|    total_amount   |
                                          +-------------------+                     |    shipping_addr  |
                                          | PK customer_id    |                     +-------------------+
                                          |    full_name      |
                                          | UK email          |
                                          |    password_hash  |
                                          |    phone          |
                                          |    address        |
                                          |    created_at     |
                                          +-------------------+
                                                    | 1
                                                    |
                                                    v N
                                          +-------------------+       N           1 +-------------------+
                                          |      reviews      |>--------------------|       books       |
                                          +-------------------+                     +-------------------+
                                          | PK review_id      |
                                          | FK book_id        |
                                          | FK customer_id    |
                                          |    rating (1..5)  |
                                          |    comment        |
                                          |    review_date    |
                                          +-------------------+
```

---

## 2. Entity & Attribute Dictionary

| Entity (Table) | Key Attributes | Other Attributes |
|---|---|---|
| `authors` | `author_id` (PK) | `full_name`, `nationality`, `biography`, `created_at` |
| `publishers` | `publisher_id` (PK) | `publisher_name` (UNIQUE), `address`, `website`, `created_at` |
| `categories` | `category_id` (PK), `parent_id` (FK -> `categories`) | `category_name` (UNIQUE), `description` |
| `books` | `book_id` (PK), `publisher_id` (FK -> `publishers`) | `isbn` (UNIQUE), `title`, `price`, `stock_quantity`, `publication_date`, `description` |
| `book_authors` | `book_id` (PK, FK -> `books`), `author_id` (PK, FK -> `authors`) | *(Junction table resolving M:N)* |
| `book_categories` | `book_id` (PK, FK -> `books`), `category_id` (PK, FK -> `categories`) | *(Junction table resolving M:N)* |
| `customers` | `customer_id` (PK) | `full_name`, `email` (UNIQUE), `password_hash`, `phone`, `address`, `created_at` |
| `orders` | `order_id` (PK), `customer_id` (FK -> `customers`) | `order_date`, `status`, `total_amount`, `shipping_address` |
| `order_items` | `order_item_id` (PK), `order_id` (FK -> `orders`), `book_id` (FK -> `books`) | `quantity`, `unit_price`, `subtotal` |
| `reviews` | `review_id` (PK), `book_id` (FK -> `books`), `customer_id` (FK -> `customers`) | `rating`, `comment`, `review_date` |

---

## 3. Relationship Cardinalities

| Relationship | Cardinality | Implementation |
|---|---|---|
| `publishers` → `books` | **1:N** | One publisher publishes many books (`books.publisher_id` FK) |
| `books` ↔ `authors` | **M:N** | Resolved via `book_authors` junction table with composite PK `(book_id, author_id)` |
| `books` ↔ `categories` | **M:N** | Resolved via `book_categories` junction table with composite PK `(book_id, category_id)` |
| `categories` → `categories` | **1:N** (optional) | Self-referencing `categories.parent_id` models sub-genres under parent genres |
| `customers` → `orders` | **1:N** | One customer can place many orders (`orders.customer_id` FK) |
| `orders` ↔ `books` (`order_items`) | **M:N** | Resolved via `order_items` storing historical `unit_price`, `quantity`, and `subtotal` |
| `customers` → `reviews` | **1:N** | One customer can write many reviews (`reviews.customer_id` FK) |
| `books` → `reviews` | **1:N** | One book can receive many reviews (`reviews.book_id` FK; unique per `(book_id, customer_id)`) |

---

## 4. Third Normal Form (3NF) Summary

1. **1NF:** All columns store single atomic values (e.g., multiple authors or genres are never comma-separated in `books`).
2. **2NF:** Every non-key attribute depends on the entire primary key; junction tables (`book_authors`, `book_categories`) hold no partial-key dependencies.
3. **3NF:** Non-key attributes never depend transitively on another non-key attribute — publisher website/address live in `publishers`, customer contact info lives in `customers`, and `order_items.unit_price` preserves historical purchase pricing independently of `books.price`.
