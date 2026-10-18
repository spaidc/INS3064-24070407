/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 06 — Homework 06: Online Bookstore Schema & Sample Data
 * Date:         2026-10-18
 */

/*
 * ============================================================================
 * THIRD NORMAL FORM (3NF) COMPLIANCE EXPLANATION
 * ============================================================================
 * 1. First Normal Form (1NF):
 *    - Every column contains atomic, indivisible values; no repeating groups
 *      or comma-separated lists exist (e.g., multi-author books and multi-genre
 *      classifications are modeled via separate junction rows rather than lists).
 *
 * 2. Second Normal Form (2NF):
 *    - Every table has a well-defined primary key (surrogate INT AUTO_INCREMENT
 *      or composite PK on junction tables).
 *    - All non-key columns depend on the whole primary key (no partial
 *      dependencies on a subset of a composite key).
 *
 * 3. Third Normal Form (3NF):
 *    - No transitive dependencies exist between non-key attributes:
 *      * Publisher details (publisher_name, address, website) are stored in
 *        `publishers` rather than duplicated on every row of `books`.
 *      * Author biography/nationality live in `authors`, linked via `book_authors`.
 *      * Category hierarchy/descriptions live in `categories`, linked via `book_categories`.
 *      * Customer profile data lives in `customers` instead of `orders` or `reviews`.
 *      * `order_items.unit_price` records the historical price at checkout time
 *        (an independent transaction attribute, not derived from current `books.price`).
 * ============================================================================
 */

-- ============================================================================
-- 1. IDEMPOTENT DATABASE SETUP
-- ============================================================================
DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE bookstore_db;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS book_categories;
DROP TABLE IF EXISTS book_authors;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS publishers;
DROP TABLE IF EXISTS authors;

-- ============================================================================
-- 2. TABLE DEFINITIONS (10 Tables, InnoDB, utf8mb4)
-- ============================================================================

-- 1. Authors
CREATE TABLE authors (
    author_id   INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(120) NOT NULL,
    nationality VARCHAR(80)  NULL,
    biography   TEXT         NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Publishers
CREATE TABLE publishers (
    publisher_id   INT AUTO_INCREMENT PRIMARY KEY,
    publisher_name VARCHAR(150) NOT NULL UNIQUE,
    address        VARCHAR(255) NULL,
    website        VARCHAR(200) NULL,
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Categories (supports hierarchical sub-genres via self-referencing parent_id)
CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT         NULL,
    parent_id     INT          NULL DEFAULT NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Books
CREATE TABLE books (
    book_id          INT AUTO_INCREMENT PRIMARY KEY,
    publisher_id     INT            NOT NULL,
    isbn             VARCHAR(20)    NOT NULL UNIQUE,
    title            VARCHAR(200)   NOT NULL,
    price            DECIMAL(10, 2) NOT NULL CHECK (price > 0),
    stock_quantity   INT            NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
    publication_date DATE           NOT NULL,
    description      TEXT           NULL,
    created_at       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_publisher
        FOREIGN KEY (publisher_id) REFERENCES publishers(publisher_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Book_Authors (M:N junction table)
CREATE TABLE book_authors (
    book_id   INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_book_authors_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_book_authors_author
        FOREIGN KEY (author_id) REFERENCES authors(author_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Book_Categories (M:N junction table)
CREATE TABLE book_categories (
    book_id     INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (book_id, category_id),
    CONSTRAINT fk_book_categories_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_book_categories_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Customers
CREATE TABLE customers (
    customer_id   INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(20)  NULL,
    address       VARCHAR(255) NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. Orders
CREATE TABLE orders (
    order_id         INT AUTO_INCREMENT PRIMARY KEY,
    customer_id      INT            NOT NULL,
    order_date       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status           ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled')
                     NOT NULL DEFAULT 'pending',
    total_amount     DECIMAL(10, 2) NOT NULL DEFAULT 0.00 CHECK (total_amount >= 0),
    shipping_address VARCHAR(255)   NOT NULL,
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_date (order_date),
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. Order_Items
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT            NOT NULL,
    book_id       INT            NOT NULL,
    quantity      INT            NOT NULL CHECK (quantity > 0),
    unit_price    DECIMAL(10, 2) NOT NULL CHECK (unit_price >= 0),
    subtotal      DECIMAL(10, 2) NOT NULL CHECK (subtotal >= 0),
    INDEX idx_order_items_order_book (order_id, book_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. Reviews
CREATE TABLE reviews (
    review_id   INT AUTO_INCREMENT PRIMARY KEY,
    book_id     INT      NOT NULL,
    customer_id INT      NOT NULL,
    rating      TINYINT  NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment     TEXT     NULL,
    review_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unique_customer_book_review UNIQUE (book_id, customer_id),
    CONSTRAINT fk_reviews_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_customer
        FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- ============================================================================
-- 3. SAMPLE DATA (>= 6 authors, >= 4 publishers, >= 5 categories, >= 8 books,
--                 >= 5 customers incl. 0-order customer, >= 6 orders, >= 12 items,
--                 >= 10 reviews incl. prolific reviewer > 2 reviews rated >= 3)
-- ============================================================================

-- 6 Authors
INSERT INTO authors (full_name, nationality, biography) VALUES
('Robert C. Martin',   'American', 'Software engineer and author of Clean Code and Agile Principles.'),
('Martin Kleppmann',   'German',   'Distributed systems researcher and author of Designing Data-Intensive Applications.'),
('Robin Nixon',        'British',  'Full-stack web developer writing practical guides on PHP, MySQL, and JavaScript.'),
('Don Norman',         'American', 'Design researcher and pioneer of human-centered UI/UX design.'),
('Nguyen Nhat Anh',    'Vietnamese','Beloved Vietnamese author of contemporary fiction and youth literature.'),
('Marijn Haverbeke',   'Dutch',    'Programming language designer and author of Eloquent JavaScript.');

-- 4 Publishers
INSERT INTO publishers (publisher_name, address, website) VALUES
('O''Reilly Media',   'Sebastopol, CA, USA',       'https://www.oreilly.com'),
('Pearson Education', 'London, United Kingdom',    'https://www.pearson.com'),
('No Starch Press',   'San Francisco, CA, USA',    'https://nostarch.com'),
('NXB Tre',           'Ho Chi Minh City, Vietnam', 'https://www.nxbtre.com.vn');

-- 6 Categories (3 top-level parents + 3 sub-categories)
INSERT INTO categories (category_name, description, parent_id) VALUES
('Technology',        'Computing, software engineering, and digital systems', NULL),
('Design',            'Visual design, usability, and multimedia interfaces',  NULL),
('Fiction',           'Contemporary novels and literary works',               NULL),
('Web Development',   'PHP, JavaScript, HTML/CSS, and full-stack web apps',   1),
('Database Systems',  'Relational modeling, SQL, and distributed storage',    1),
('UX & Product',      'User experience research and interaction design',      2);

-- 10 Books
INSERT INTO books (publisher_id, isbn, title, price, stock_quantity, publication_date, description) VALUES
(2, '978-0132350884', 'Clean Code',                               38.50, 25, '2008-08-01', 'A handbook of agile software craftsmanship.'),
(1, '978-1449373320', 'Designing Data-Intensive Applications',    45.00, 18, '2017-03-16', 'Reliable, scalable, and maintainable data systems.'),
(1, '978-1492056355', 'Learning PHP, MySQL & JavaScript',         34.90, 30, '2021-07-20', 'Step-by-step guide to dynamic database-driven websites.'),
(2, '978-0465050659', 'The Design of Everyday Things',            26.00, 22, '2013-11-05', 'Classic guide to human-centered usability and affordances.'),
(4, '978-6041145023', 'Mat Biec',                                 12.50, 45, '2019-06-15', 'Classic Vietnamese coming-of-age novel.'),
(3, '978-1593279509', 'Eloquent JavaScript',                      29.95, 20, '2018-12-04', 'Modern introduction to programming with JavaScript.'),
(1, '978-1491950357', 'Building Microservices',                   42.00, 14, '2021-08-10', 'Designing fine-grained distributed architectures.'),
(2, '978-0134494166', 'Clean Architecture',                       39.00, 16, '2017-09-12', 'Craftsman guide to software structure and design.'),
(4, '978-6041098213', 'Cho Toi Xin Mot Ve Di Tuoi Tho',           11.00, 35, '2018-04-01', 'Nostalgic story reflecting on childhood imagination.'),
(3, '978-1718501041', 'SQL QuickStart Guide',                     24.50, 12, '2022-05-10', 'Hands-on relational querying guide (unsold catalog item).');

-- Book_Authors (includes multi-author collaborative entry on Book 7)
INSERT INTO book_authors (book_id, author_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 1),
(7, 2),
(8, 1),
(9, 5),
(10, 3);

-- Book_Categories (books mapped to parent and sub-categories)
INSERT INTO book_categories (book_id, category_id) VALUES
(1, 1),
(2, 1), (2, 5),
(3, 1), (3, 4),
(4, 2), (4, 6),
(5, 3),
(6, 1), (6, 4),
(7, 1),
(8, 1),
(9, 3),
(10, 1), (10, 5);

-- 6 Customers (Customer 6 has 0 orders for HW07 LEFT JOIN verification)
INSERT INTO customers (full_name, email, password_hash, phone, address) VALUES
('Giang Anh Tu',     'tu.ga@example.com',    '$2y$10$demoHashCustomer01AAAAAAAAAAAAAAAAAAAAAA', '0912345601', 'Cau Giay, Hanoi'),
('Nguyen Minh Anh',  'anh.nm@example.com',   '$2y$10$demoHashCustomer02AAAAAAAAAAAAAAAAAAAAAA', '0912345602', 'Ba Dinh, Hanoi'),
('Tran Hoang Nam',   'nam.th@example.com',   '$2y$10$demoHashCustomer03AAAAAAAAAAAAAAAAAAAAAA', '0912345603', 'District 1, Ho Chi Minh City'),
('Le Thu Ha',        'ha.lt@example.com',    '$2y$10$demoHashCustomer04AAAAAAAAAAAAAAAAAAAAAA', '0912345604', 'Hai Chau, Da Nang'),
('Pham Gia Bao',     'bao.pg@example.com',   '$2y$10$demoHashCustomer05AAAAAAAAAAAAAAAAAAAAAA', '0912345605', 'Dong Da, Hanoi'),
('Vo Quoc Huy',      'huy.vq@example.com',   '$2y$10$demoHashCustomer06AAAAAAAAAAAAAAAAAAAAAA', '0912345606', 'Thanh Xuan, Hanoi');

-- 8 Orders (all in 2026 across multiple months for HW07 monthly report)
INSERT INTO orders (order_id, customer_id, order_date, status, total_amount, shipping_address) VALUES
(1, 1, '2026-01-18 10:15:00', 'delivered',  83.50, 'Cau Giay, Hanoi'),
(2, 2, '2026-02-11 14:30:00', 'delivered',  73.40, 'Ba Dinh, Hanoi'),
(3, 1, '2026-03-09 09:45:00', 'delivered',  60.90, 'Cau Giay, Hanoi'),
(4, 3, '2026-04-22 16:20:00', 'shipped',    97.45, 'District 1, Ho Chi Minh City'),
(5, 4, '2026-05-14 11:05:00', 'delivered',  77.00, 'Hai Chau, Da Nang'),
(6, 2, '2026-08-03 15:50:00', 'delivered',  94.95, 'Ba Dinh, Hanoi'),
(7, 5, '2026-10-19 18:10:00', 'processing', 51.00, 'Dong Da, Hanoi'),
(8, 1, '2026-11-27 13:25:00', 'delivered',  81.00, 'Cau Giay, Hanoi');

-- 15 Order_Items (Book 10 intentionally has 0 sales)
INSERT INTO order_items (order_id, book_id, quantity, unit_price, subtotal) VALUES
(1, 1, 1, 38.50, 38.50),
(1, 2, 1, 45.00, 45.00),
(2, 1, 1, 38.50, 38.50),
(2, 3, 1, 34.90, 34.90),
(3, 4, 1, 26.00, 26.00),
(3, 3, 1, 34.90, 34.90),
(4, 2, 1, 45.00, 45.00),
(4, 6, 1, 29.95, 29.95),
(4, 9, 2, 11.25, 22.50),
(5, 1, 2, 38.50, 77.00),
(6, 3, 1, 34.90, 34.90),
(6, 6, 1, 29.95, 29.95),
(6, 5, 2, 15.05, 30.10),
(7, 4, 1, 26.00, 26.00),
(7, 5, 2, 12.50, 25.00),
(8, 7, 1, 42.00, 42.00),
(8, 8, 1, 39.00, 39.00);

-- 12 Reviews (Customer 1 has 4 reviews >= 3, Customer 2 has 3 reviews >= 3)
INSERT INTO reviews (book_id, customer_id, rating, comment, review_date) VALUES
(1, 1, 5, 'Essential principles for writing readable functions and classes.', '2026-01-25 19:00:00'),
(2, 1, 5, 'Deep dive into replication, partitioning, and consensus.',         '2026-01-28 20:15:00'),
(3, 1, 4, 'Great starter bridge between PHP forms and MySQL queries.',        '2026-03-14 09:30:00'),
(4, 1, 4, 'Changed how I evaluate usability and error feedback in UI.',       '2026-03-16 21:00:00'),
(1, 2, 5, 'Every developer should read chapters 2 and 3 carefully.',          '2026-02-18 11:20:00'),
(3, 2, 4, 'Clear examples for building CRUD apps.',                           '2026-02-20 15:40:00'),
(6, 2, 5, 'Strong explanation of closures, async code, and DOM.',             '2026-08-10 17:05:00'),
(2, 3, 5, 'Dense but rewarding reference on distributed data.',               '2026-04-29 12:10:00'),
(6, 3, 4, 'Concise exercises after each chapter.',                            '2026-05-01 14:00:00'),
(1, 4, 4, 'Practical refactoring advice with concrete code samples.',         '2026-05-20 10:00:00'),
(5, 5, 5, 'Touching story and vivid prose.',                                  '2026-10-25 16:45:00'),
(7, 4, 2, 'Good architecture overview, though quite abstract in places.',     '2026-11-30 18:30:00');
