/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 07 — In-Class Exercises A, B, and C (Bonus)
 * Date:         2026-10-22
 */

-- ============================================================================
-- SETUP: Handbook Session 07 shop_db Schema & Seed Data
-- ============================================================================
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) UNIQUE NOT NULL,
    city       VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name        VARCHAR(100) NOT NULL,
    price       DECIMAL(10, 2) NOT NULL,
    stock       INT DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date  DATE NOT NULL,
    status      ENUM('pending', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO customers (full_name, email, city) VALUES
('An Nguyen',  'an@gmail.com',    'Hanoi'),
('Binh Tran',  'binh@gmail.com',  'Hanoi'),
('Chi Le',     'chi@gmail.com',   'HCMC'),
('Dung Pham',  'dung@gmail.com',  'Da Nang'),
('Emi Hoang',  'emi@gmail.com',   'HCMC'),
('Giang Vo',   'giang@gmail.com', 'Hue');

INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Clothing',    'clothing'),
('Books',       'books'),
('Sports',      'sports'),
('Toys',        'toys');

INSERT INTO products (category_id, name, price, stock) VALUES
(1, 'Laptop',          1200.00, 15),
(1, 'Smartphone',       800.00, 30),
(1, 'Headphones',        50.00, 100),
(2, 'T-Shirt',           15.00, 200),
(2, 'Jeans',             40.00, 80),
(2, 'Jacket',            85.00, 40),
(3, 'PHP Programming',   35.00, 50),
(3, 'MySQL Cookbook',    45.00, 30),
(4, 'Football',          25.00, 60),
(4, 'Tennis Racket',     95.00, 20);

INSERT INTO orders (customer_id, order_date, status) VALUES
(1, '2024-09-15', 'delivered'),
(1, '2024-10-01', 'delivered'),
(2, '2024-09-20', 'shipped'),
(2, '2024-11-05', 'delivered'),
(3, '2024-10-10', 'delivered'),
(3, '2024-10-25', 'pending'),
(4, '2024-11-01', 'cancelled'),
(5, '2024-11-10', 'delivered'),
(5, '2024-11-15', 'shipped'),
(5, '2024-12-01', 'pending');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1,  1, 1, 1200.00),
(1,  3, 2,   50.00),
(2,  2, 1,  800.00),
(2,  7, 1,   35.00),
(3,  4, 3,   15.00),
(3,  8, 1,   45.00),
(4,  9, 2,   25.00),
(5,  1, 1, 1200.00),
(5,  5, 2,   40.00),
(6,  6, 1,   85.00),
(7,  9, 1,   25.00),
(8,  2, 1,  800.00),
(8, 10, 1,   95.00),
(9,  7, 2,   35.00),
(10, 3, 1,   50.00),
(10, 4, 5,   15.00);


-- ============================================================================
-- EXERCISE A: 6 JOIN QUERIES
-- ============================================================================

-- Query 1: Orders with Customer Info (INNER JOIN — 10 rows)
SELECT
    o.id         AS order_id,
    o.order_date,
    o.status,
    c.full_name,
    c.city
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
ORDER BY o.id ASC;

-- Query 2: Products with Category Name (LEFT JOIN)
SELECT
    p.name  AS product_name,
    p.price,
    c.name  AS category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
ORDER BY p.id ASC;

-- Query 3: Categories with No Products (LEFT JOIN + IS NULL -> Toys)
SELECT
    c.id   AS category_id,
    c.name AS category_name
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
WHERE p.id IS NULL;

-- Query 4: Order Line Items with Product, Category, and Calculated Line Total
SELECT
    oi.order_id,
    p.name                      AS product_name,
    c.name                      AS category_name,
    oi.quantity,
    oi.unit_price,
    (oi.quantity * oi.unit_price) AS line_total
FROM order_items oi
INNER JOIN products p   ON oi.product_id = p.id
LEFT JOIN categories c  ON p.category_id = c.id
ORDER BY oi.order_id ASC, oi.id ASC;

-- Query 5: Customers and Their Order Count (LEFT JOIN + GROUP BY -> Giang Vo = 0)
SELECT
    c.full_name,
    COUNT(o.id) AS order_count
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name
ORDER BY c.id ASC;

-- Query 6: Products Never Ordered (LEFT JOIN + IS NULL)
SELECT
    p.id    AS product_id,
    p.name  AS product_name,
    p.price
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
WHERE oi.id IS NULL;


-- ============================================================================
-- EXERCISE B: 5 AGGREGATE REPORT QUERIES
-- ============================================================================

-- Query 1: Revenue by Category (excluding cancelled orders; preserves all categories)
SELECT
    c.name AS category_name,
    COALESCE(
        SUM(CASE WHEN o.status <> 'cancelled' THEN oi.quantity * oi.unit_price ELSE 0 END),
        0.00
    ) AS total_revenue
FROM categories c
LEFT JOIN products p     ON c.id = p.category_id
LEFT JOIN order_items oi ON p.id = oi.product_id
LEFT JOIN orders o       ON oi.order_id = o.id
GROUP BY c.id, c.name
ORDER BY total_revenue DESC, c.id ASC;

-- Query 2: Top 5 Customers by Total Spending (excluding cancelled orders)
SELECT
    c.full_name,
    SUM(oi.quantity * oi.unit_price) AS total_spent,
    COUNT(DISTINCT o.id)             AS order_count
FROM customers c
INNER JOIN orders o       ON c.id = o.customer_id
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status <> 'cancelled'
GROUP BY c.id, c.full_name
ORDER BY total_spent DESC
LIMIT 5;

-- Query 3: Average Order Value per Customer (via derived table per order)
SELECT
    order_totals.full_name,
    COUNT(*)                              AS num_orders,
    ROUND(AVG(order_totals.order_total), 2) AS avg_order_value
FROM (
    SELECT
        o.id                             AS order_id,
        c.id                             AS customer_id,
        c.full_name,
        SUM(oi.quantity * oi.unit_price) AS order_total
    FROM orders o
    INNER JOIN customers c   ON o.customer_id = c.id
    INNER JOIN order_items oi ON o.id = oi.order_id
    WHERE o.status <> 'cancelled'
    GROUP BY o.id, c.id, c.full_name
) AS order_totals
GROUP BY order_totals.customer_id, order_totals.full_name
ORDER BY avg_order_value DESC;

-- Query 4: Monthly Revenue Report (excluding cancelled orders)
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS month,
    SUM(oi.quantity * oi.unit_price)   AS monthly_revenue
FROM orders o
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status <> 'cancelled'
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY month ASC;

-- Query 5: Categories with Average Product Price > $50
SELECT
    c.name               AS category_name,
    ROUND(AVG(p.price), 2) AS avg_price,
    COUNT(p.id)          AS product_count
FROM categories c
INNER JOIN products p ON c.id = p.category_id
GROUP BY c.id, c.name
HAVING AVG(p.price) > 50
ORDER BY avg_price DESC;


-- ============================================================================
-- EXERCISE C (BONUS): 2 COMPLEX QUERIES
-- ============================================================================

-- Query 1: Month-over-Month Revenue Growth (CTE + LAG window function)
WITH monthly_revenue_cte AS (
    SELECT
        DATE_FORMAT(o.order_date, '%Y-%m') AS month,
        SUM(oi.quantity * oi.unit_price)   AS monthly_revenue
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    WHERE o.status <> 'cancelled'
    GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
)
SELECT
    month,
    monthly_revenue,
    LAG(monthly_revenue) OVER (ORDER BY month) AS prev_month_revenue,
    ROUND(
        (monthly_revenue - LAG(monthly_revenue) OVER (ORDER BY month))
        / LAG(monthly_revenue) OVER (ORDER BY month) * 100,
        1
    ) AS growth_pct
FROM monthly_revenue_cte
ORDER BY month ASC;

-- Query 2: Customers Who Bought from EVERY Category (Relational Division)
-- Business rule: Exclude cancelled orders. Because category 'Toys' has 0 products,
-- no customer has purchased from all 5 categories, so this query cleanly returns 0 rows.
SELECT
    c.id AS customer_id,
    c.full_name
FROM customers c
WHERE NOT EXISTS (
    SELECT cat.id
    FROM categories cat
    WHERE NOT EXISTS (
        SELECT 1
        FROM orders o
        INNER JOIN order_items oi ON o.id = oi.order_id
        INNER JOIN products p     ON oi.product_id = p.id
        WHERE o.customer_id = c.id
          AND p.category_id = cat.id
          AND o.status <> 'cancelled'
    )
)
ORDER BY c.id ASC;
