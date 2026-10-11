/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 05 — In-Class Exercises A, B, and C (Bonus)
 * Date:         2026-10-11
 */

-- ============================================================================
-- SELF-CONTAINED SETUP: shop_db Schema & Categories
-- ============================================================================
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT         NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_id  INT            NOT NULL,
    product_name VARCHAR(150)   NOT NULL,
    description  TEXT           NULL,
    price        DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock_qty    INT            NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
    is_active    TINYINT(1)     NOT NULL DEFAULT 1,
    created_at   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_name, description) VALUES
('Smartphones', 'Mobile phones and flagship smartphones'),
('Laptops',     'Ultrabooks, workstations, and student laptops'),
('Audio',       'Wireless headphones, earbuds, and portable speakers'),
('Accessories', 'Chargers, hubs, keyboards, and protective cases');


-- ============================================================================
-- EXERCISE A: BASIC CRUD (INSERT, SELECT, UPDATE, DELETE)
-- ============================================================================

-- A1. INSERT 10 products across all 4 categories
INSERT INTO products (category_id, product_name, description, price, stock_qty, is_active) VALUES
(1, 'iPhone 15',              '128GB standard smartphone',               799.00, 15, 1),
(1, 'iPhone 15 Pro',          '256GB Titanium flagship smartphone',     1099.00, 18, 1),
(1, 'Samsung Galaxy S24',     '128GB AMOLED flagship smartphone',        849.00, 22, 1),
(2, 'MacBook Pro 14',         'M3 Pro developer workstation laptop',    1999.00, 10, 1),
(2, 'Dell XPS 13',            'Compact Windows ultrabook',              1199.00,  8, 1),
(3, 'Sony WH-1000XM5',        'Noise-cancelling wireless headphones',    349.00, 28, 1),
(3, 'AirPods Pro 2',          'USB-C active noise cancellation earbuds', 249.00, 40, 1),
(4, 'Logitech MX Master 3S',  'Ergonomic wireless mouse',                 99.00, 32, 1),
(4, 'Keychron K2 Pro',        'Wireless mechanical keyboard',            119.00, 14, 1),
(4, 'Legacy VGA Adapter',     'Discontinued display adapter',             19.00,  0, 0);

-- A2. SELECT products with price > 500
SELECT product_id, product_name, price, stock_qty
FROM products
WHERE price > 500
ORDER BY price DESC;

-- A3. SELECT products priced BETWEEN 100 AND 500
SELECT product_id, product_name, price
FROM products
WHERE price BETWEEN 100 AND 500
ORDER BY price ASC;

-- A4. SELECT products matching LIKE '%Pro%'
SELECT product_id, product_name, price
FROM products
WHERE product_name LIKE '%Pro%';

-- A5. SELECT products in categories IN (1, 4)
SELECT product_id, category_id, product_name, price
FROM products
WHERE category_id IN (1, 4)
ORDER BY category_id, product_id;

-- A6. UPDATE iPhone 15 price and stock quantity
UPDATE products
SET price = 829.00,
    stock_qty = 25
WHERE product_name = 'iPhone 15';

-- A7. DELETE inactive products
DELETE FROM products
WHERE is_active = 0;

-- A8. Final SELECT showing remaining active products
SELECT product_id, category_id, product_name, price, stock_qty, is_active
FROM products
ORDER BY product_id;


-- ============================================================================
-- EXERCISE B: ADVANCED QUERIES (SORTING, PAGINATION, AGGREGATES, GROUP BY)
-- ============================================================================

-- B1. Sort all products by price descending
SELECT product_id, product_name, price, stock_qty
FROM products
ORDER BY price DESC;

-- B2. Top 5 most expensive products using LIMIT 5
SELECT product_id, product_name, price
FROM products
ORDER BY price DESC
LIMIT 5;

-- B3. Pagination: Page 2 (3 items per page) using LIMIT 3 OFFSET 3
SELECT product_id, product_name, price
FROM products
ORDER BY product_id ASC
LIMIT 3 OFFSET 3;

-- B4. Partial product name search using LIKE
SELECT product_id, product_name, price
FROM products
WHERE product_name LIKE '%Sony%' OR product_name LIKE '%Mac%';

-- B5. Count products per category using COUNT() and GROUP BY
SELECT
    c.category_id,
    c.category_name,
    COUNT(p.product_id) AS product_count
FROM categories c
LEFT JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
ORDER BY product_count DESC, c.category_id ASC;

-- B6. Price statistics (AVG, MIN, MAX) across all products
SELECT
    ROUND(AVG(price), 2) AS avg_price,
    MIN(price)           AS min_price,
    MAX(price)           AS max_price
FROM products;

-- B7. Total inventory value per category using SUM(price * stock_qty)
SELECT
    c.category_name,
    SUM(p.stock_qty)               AS total_units,
    SUM(p.price * p.stock_qty)     AS inventory_value
FROM categories c
JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
ORDER BY inventory_value DESC;

-- B8. Filter grouped categories with HAVING (average price > 300)
SELECT
    c.category_name,
    COUNT(p.product_id)    AS product_count,
    ROUND(AVG(p.price), 2) AS avg_category_price
FROM categories c
JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
HAVING AVG(p.price) > 300
ORDER BY avg_category_price DESC;


-- ============================================================================
-- EXERCISE C (BONUS): BUSINESS REPORTING QUERIES
-- ============================================================================

-- Report 1: Total Inventory Valuation Summary
SELECT
    COUNT(*)                   AS total_skus,
    SUM(stock_qty)             AS total_units_in_stock,
    SUM(price * stock_qty)     AS total_inventory_value
FROM products;

-- Report 2: Stock Status Classification using CASE
SELECT
    product_id,
    product_name,
    stock_qty,
    CASE
        WHEN stock_qty = 0   THEN 'Out of Stock'
        WHEN stock_qty < 15  THEN 'Low Stock'
        WHEN stock_qty < 30  THEN 'Healthy Stock'
        ELSE 'Overstocked'
    END AS stock_status
FROM products
ORDER BY stock_qty ASC, product_name ASC;

-- Report 3: Product Price Ranking Within Each Category (Using Session Variables)
SET @prev_category := NULL;
SET @cat_rank := 0;

SELECT
    sorted.category_name,
    sorted.product_name,
    sorted.price,
    @cat_rank := IF(@prev_category = sorted.category_id, @cat_rank + 1, 1) AS price_rank_in_category,
    @prev_category := sorted.category_id AS category_id_ref
FROM (
    SELECT
        c.category_id,
        c.category_name,
        p.product_name,
        p.price
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    ORDER BY c.category_id ASC, p.price DESC
    LIMIT 1000
) AS sorted;

-- Report 4: Product Segmentation by Price Tier using CASE
SELECT
    CASE
        WHEN price < 150                THEN 'Budget (< $150)'
        WHEN price BETWEEN 150 AND 999  THEN 'Mid-Range ($150 - $999)'
        ELSE 'Flagship ($1000+)'
    END AS price_tier,
    COUNT(*)                   AS product_count,
    ROUND(AVG(price), 2)       AS tier_avg_price,
    SUM(price * stock_qty)     AS tier_inventory_value
FROM products
GROUP BY price_tier
ORDER BY tier_avg_price ASC;

-- Report 5: Combined Executive Dashboard KPIs
SELECT
    COUNT(*)                                       AS active_products,
    SUM(stock_qty)                                 AS total_units,
    ROUND(AVG(price), 2)                           AS average_unit_price,
    MIN(price)                                     AS lowest_price,
    MAX(price)                                     AS highest_price,
    SUM(price * stock_qty)                         AS total_stock_value,
    SUM(CASE WHEN stock_qty < 15 THEN 1 ELSE 0 END) AS low_stock_alerts
FROM products;

-- Report 6: Top 3 Products by Total Stock Value (Calculated Column + LIMIT 3)
SELECT
    product_id,
    product_name,
    price,
    stock_qty,
    (price * stock_qty) AS total_stock_value
FROM products
ORDER BY total_stock_value DESC
LIMIT 3;
