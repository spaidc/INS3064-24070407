/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 07 — Homework 07: 10 Advanced Bookstore SQL Queries
 * Date:         2026-10-22
 */

USE bookstore_db;

-- Query 1: Books with Authors
-- Lists every book alongside its author(s) using an explicit multi-table JOIN;
-- books written by multiple authors appear once per author.
SELECT
    b.title     AS book_title,
    b.isbn,
    a.full_name AS author_name
FROM books b
INNER JOIN book_authors ba ON b.book_id = ba.book_id
INNER JOIN authors a       ON ba.author_id = a.author_id
ORDER BY b.book_id ASC, a.author_id ASC;

/*
 * +---------------------------------------+----------------+------------------+
 * | book_title                            | isbn           | author_name      |
 * +---------------------------------------+----------------+------------------+
 * | Clean Code                            | 978-0132350884 | Robert C. Martin |
 * | Designing Data-Intensive Applications | 978-1449373320 | Martin Kleppmann |
 * | Learning PHP, MySQL & JavaScript      | 978-1492056355 | Robin Nixon      |
 * | The Design of Everyday Things         | 978-0465050659 | Don Norman       |
 * | Mat Biec                              | 978-6041145023 | Nguyen Nhat Anh  |
 * | Eloquent JavaScript                   | 978-1593279509 | Marijn Haverbeke |
 * | Building Microservices                | 978-1491950357 | Robert C. Martin |
 * | Building Microservices                | 978-1491950357 | Martin Kleppmann |
 * | Clean Architecture                    | 978-0134494166 | Robert C. Martin |
 * | Cho Toi Xin Mot Ve Di Tuoi Tho        | 978-6041098213 | Nguyen Nhat Anh  |
 * | SQL QuickStart Guide                  | 978-1718501041 | Robin Nixon      |
 * +---------------------------------------+----------------+------------------+
 * (11 rows)
 */


-- Query 2: Order Details
-- Lists all order line items with customer name, order date, book title,
-- quantity, and calculated line total sorted by most recent order first.
SELECT
    o.order_id,
    c.full_name                   AS customer_name,
    o.order_date,
    b.title                       AS book_title,
    oi.quantity,
    (oi.quantity * oi.unit_price) AS line_total
FROM orders o
INNER JOIN customers c    ON o.customer_id = c.customer_id
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN books b        ON oi.book_id = b.book_id
ORDER BY o.order_date DESC, o.order_id DESC, oi.order_item_id ASC;

/*
 * +----------+-----------------+---------------------+---------------------------------------+----------+------------+
 * | order_id | customer_name   | order_date          | book_title                            | quantity | line_total |
 * +----------+-----------------+---------------------+---------------------------------------+----------+------------+
 * |        8 | Giang Anh Tu    | 2026-11-27 13:25:00 | Building Microservices                |        1 |      42.00 |
 * |        8 | Giang Anh Tu    | 2026-11-27 13:25:00 | Clean Architecture                    |        1 |      39.00 |
 * |        7 | Pham Gia Bao    | 2026-10-19 18:10:00 | The Design of Everyday Things         |        1 |      26.00 |
 * |        7 | Pham Gia Bao    | 2026-10-19 18:10:00 | Mat Biec                              |        2 |      25.00 |
 * |        6 | Nguyen Minh Anh | 2026-08-03 15:50:00 | Learning PHP, MySQL & JavaScript      |        1 |      34.90 |
 * |        6 | Nguyen Minh Anh | 2026-08-03 15:50:00 | Eloquent JavaScript                   |        1 |      29.95 |
 * |        6 | Nguyen Minh Anh | 2026-08-03 15:50:00 | Mat Biec                              |        2 |      30.10 |
 * |        5 | Le Thu Ha       | 2026-05-14 11:05:00 | Clean Code                            |        2 |      77.00 |
 * |        4 | Tran Hoang Nam  | 2026-04-22 16:20:00 | Designing Data-Intensive Applications |        1 |      45.00 |
 * |        4 | Tran Hoang Nam  | 2026-04-22 16:20:00 | Eloquent JavaScript                   |        1 |      29.95 |
 * |        4 | Tran Hoang Nam  | 2026-04-22 16:20:00 | Cho Toi Xin Mot Ve Di Tuoi Tho        |        2 |      22.50 |
 * |        3 | Giang Anh Tu    | 2026-03-09 09:45:00 | The Design of Everyday Things         |        1 |      26.00 |
 * |        3 | Giang Anh Tu    | 2026-03-09 09:45:00 | Learning PHP, MySQL & JavaScript      |        1 |      34.90 |
 * |        2 | Nguyen Minh Anh | 2026-02-11 14:30:00 | Clean Code                            |        1 |      38.50 |
 * |        2 | Nguyen Minh Anh | 2026-02-11 14:30:00 | Learning PHP, MySQL & JavaScript      |        1 |      34.90 |
 * |        1 | Giang Anh Tu    | 2026-01-18 10:15:00 | Clean Code                            |        1 |      38.50 |
 * |        1 | Giang Anh Tu    | 2026-01-18 10:15:00 | Designing Data-Intensive Applications |        1 |      45.00 |
 * +----------+-----------------+---------------------+---------------------------------------+----------+------------+
 * (17 rows)
 */


-- Query 3: Books with Publisher and Categories
-- Joins four tables (books, publishers, book_categories, categories) and aggregates
-- each book's assigned genres into a sorted comma-separated list.
SELECT
    b.title                                                                   AS book_title,
    p.publisher_name,
    GROUP_CONCAT(cat.category_name ORDER BY cat.category_name SEPARATOR ', ') AS categories
FROM books b
INNER JOIN publishers p       ON b.publisher_id = p.publisher_id
INNER JOIN book_categories bc ON b.book_id = bc.book_id
INNER JOIN categories cat     ON bc.category_id = cat.category_id
GROUP BY b.book_id, b.title, p.publisher_name
ORDER BY b.book_id ASC;

/*
 * +---------------------------------------+-------------------+------------------------------+
 * | book_title                            | publisher_name    | categories                   |
 * +---------------------------------------+-------------------+------------------------------+
 * | Clean Code                            | Pearson Education | Technology                   |
 * | Designing Data-Intensive Applications | O'Reilly Media    | Database Systems, Technology |
 * | Learning PHP, MySQL & JavaScript      | O'Reilly Media    | Technology, Web Development  |
 * | The Design of Everyday Things         | Pearson Education | Design, UX & Product         |
 * | Mat Biec                              | NXB Tre           | Fiction                      |
 * | Eloquent JavaScript                   | No Starch Press   | Technology, Web Development  |
 * | Building Microservices                | O'Reilly Media    | Technology                   |
 * | Clean Architecture                    | Pearson Education | Technology                   |
 * | Cho Toi Xin Mot Ve Di Tuoi Tho        | NXB Tre           | Fiction                      |
 * | SQL QuickStart Guide                  | No Starch Press   | Database Systems, Technology |
 * +---------------------------------------+-------------------+------------------------------+
 * (10 rows)
 */


-- Query 4: Sales by Book
-- Summarizes total quantity sold and total revenue per book (including unsold books
-- via LEFT JOIN + COALESCE), ordered by total revenue descending.
SELECT
    b.book_id,
    b.title                                          AS book_title,
    COALESCE(SUM(oi.quantity), 0)                    AS total_quantity_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM books b
LEFT JOIN order_items oi ON b.book_id = oi.book_id
GROUP BY b.book_id, b.title
ORDER BY total_revenue DESC, b.book_id ASC;

/*
 * +---------+---------------------------------------+---------------------+---------------+
 * | book_id | book_title                            | total_quantity_sold | total_revenue |
 * +---------+---------------------------------------+---------------------+---------------+
 * |       1 | Clean Code                            |                   4 |        154.00 |
 * |       3 | Learning PHP, MySQL & JavaScript      |                   3 |        104.70 |
 * |       2 | Designing Data-Intensive Applications |                   2 |         90.00 |
 * |       6 | Eloquent JavaScript                   |                   2 |         59.90 |
 * |       5 | Mat Biec                              |                   4 |         55.10 |
 * |       4 | The Design of Everyday Things         |                   2 |         52.00 |
 * |       7 | Building Microservices                |                   1 |         42.00 |
 * |       8 | Clean Architecture                    |                   1 |         39.00 |
 * |       9 | Cho Toi Xin Mot Ve Di Tuoi Tho        |                   2 |         22.50 |
 * |      10 | SQL QuickStart Guide                  |                   0 |          0.00 |
 * +---------+---------------------------------------+---------------------+---------------+
 * (10 rows)
 */


-- Query 5: Customer Order Summary
-- Displays order counts and cumulative spending for every customer, including
-- customers with zero orders via LEFT JOIN and COALESCE.
SELECT
    c.customer_id,
    c.full_name                          AS customer_name,
    COUNT(o.order_id)                    AS order_count,
    COALESCE(SUM(o.total_amount), 0.00)  AS total_spent
FROM customers c
LEFT JOIN orders o ON c.customer_id = o.customer_id
GROUP BY c.customer_id, c.full_name
ORDER BY total_spent DESC, c.customer_id ASC;

/*
 * +-------------+-----------------+-------------+-------------+
 * | customer_id | customer_name   | order_count | total_spent |
 * +-------------+-----------------+-------------+-------------+
 * |           1 | Giang Anh Tu    |           3 |      225.40 |
 * |           2 | Nguyen Minh Anh |           2 |      168.35 |
 * |           3 | Tran Hoang Nam  |           1 |       97.45 |
 * |           4 | Le Thu Ha       |           1 |       77.00 |
 * |           5 | Pham Gia Bao    |           1 |       51.00 |
 * |           6 | Vo Quoc Huy     |           0 |        0.00 |
 * +-------------+-----------------+-------------+-------------+
 * (6 rows)
 */


-- Query 6: Books Above Average Price
-- Uses a scalar subquery to find all books priced strictly above the catalog average ($30.34).
SELECT
    b.title AS book_title,
    b.price
FROM books b
WHERE b.price > (SELECT AVG(price) FROM books)
ORDER BY b.price DESC;

/*
 * +---------------------------------------+-------+
 * | book_title                            | price |
 * +---------------------------------------+-------+
 * | Designing Data-Intensive Applications | 45.00 |
 * | Building Microservices                | 42.00 |
 * | Clean Architecture                    | 39.00 |
 * | Clean Code                            | 38.50 |
 * | Learning PHP, MySQL & JavaScript      | 34.90 |
 * +---------------------------------------+-------+
 * (5 rows)
 */


-- Query 7: Best-Selling Author (Subquery Handling Ties Without LIMIT)
-- Computes total book units sold per author and matches against the maximum
-- using a nested subquery in HAVING so tied top-selling authors are both returned.
SELECT
    a.author_id,
    a.full_name      AS author_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM authors a
INNER JOIN book_authors ba ON a.author_id = ba.author_id
INNER JOIN order_items oi  ON ba.book_id = oi.book_id
GROUP BY a.author_id, a.full_name
HAVING SUM(oi.quantity) = (
    SELECT MAX(author_totals.qty_sold)
    FROM (
        SELECT SUM(oi2.quantity) AS qty_sold
        FROM book_authors ba2
        INNER JOIN order_items oi2 ON ba2.book_id = oi2.book_id
        GROUP BY ba2.author_id
    ) AS author_totals
);

/*
 * +-----------+------------------+---------------------+
 * | author_id | author_name      | total_quantity_sold |
 * +-----------+------------------+---------------------+
 * |         1 | Robert C. Martin |                   6 |
 * |         5 | Nguyen Nhat Anh  |                   6 |
 * +-----------+------------------+---------------------+
 * (2 rows)
 */


-- Query 8: Prolific Reviewers
-- Finds customers who have written more than 2 reviews with rating >= 3.
SELECT
    c.customer_id,
    c.full_name        AS customer_name,
    COUNT(r.review_id) AS high_rating_reviews
FROM customers c
INNER JOIN reviews r ON c.customer_id = r.customer_id
WHERE r.rating >= 3
GROUP BY c.customer_id, c.full_name
HAVING COUNT(r.review_id) > 2
ORDER BY high_rating_reviews DESC, c.customer_id ASC;

/*
 * +-------------+-----------------+---------------------+
 * | customer_id | customer_name   | high_rating_reviews |
 * +-------------+-----------------+---------------------+
 * |           1 | Giang Anh Tu    |                   4 |
 * |           2 | Nguyen Minh Anh |                   3 |
 * +-------------+-----------------+---------------------+
 * (2 rows)
 */


-- Query 9: Create a Book Sales Summary View and Query It
-- Pre-aggregates sales and reviews in separate derived tables before joining to
-- books and publishers so multi-item sales never inflate review counts or averages.
CREATE OR REPLACE VIEW v_book_sales_summary AS
SELECT
    b.title                         AS book_title,
    b.isbn,
    p.publisher_name,
    COALESCE(sales.total_qty, 0)    AS total_quantity_sold,
    COALESCE(sales.total_rev, 0.00) AS total_revenue,
    rev.avg_rating                  AS avg_review_rating,
    COALESCE(rev.review_cnt, 0)     AS review_count
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.publisher_id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity)              AS total_qty,
        SUM(quantity * unit_price) AS total_rev
    FROM order_items
    GROUP BY book_id
) AS sales ON b.book_id = sales.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2) AS avg_rating,
        COUNT(*)              AS review_cnt
    FROM reviews
    GROUP BY book_id
) AS rev ON b.book_id = rev.book_id;

SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    avg_review_rating,
    review_count
FROM v_book_sales_summary
ORDER BY total_revenue DESC, book_title ASC;

/*
 * +---------------------------------------+----------------+-------------------+---------------------+---------------+-------------------+--------------+
 * | book_title                            | isbn           | publisher_name    | total_quantity_sold | total_revenue | avg_review_rating | review_count |
 * +---------------------------------------+----------------+-------------------+---------------------+---------------+-------------------+--------------+
 * | Clean Code                            | 978-0132350884 | Pearson Education |                   4 |        154.00 |              4.67 |            3 |
 * | Learning PHP, MySQL & JavaScript      | 978-1492056355 | O'Reilly Media    |                   3 |        104.70 |              4.00 |            2 |
 * | Designing Data-Intensive Applications | 978-1449373320 | O'Reilly Media    |                   2 |         90.00 |              5.00 |            2 |
 * | Eloquent JavaScript                   | 978-1593279509 | No Starch Press   |                   2 |         59.90 |              4.50 |            2 |
 * | Mat Biec                              | 978-6041145023 | NXB Tre           |                   4 |         55.10 |              5.00 |            1 |
 * | The Design of Everyday Things         | 978-0465050659 | Pearson Education |                   2 |         52.00 |              4.00 |            1 |
 * | Building Microservices                | 978-1491950357 | O'Reilly Media    |                   1 |         42.00 |              2.00 |            1 |
 * | Clean Architecture                    | 978-0134494166 | Pearson Education |                   1 |         39.00 |              NULL |            0 |
 * | Cho Toi Xin Mot Ve Di Tuoi Tho        | 978-6041098213 | NXB Tre           |                   2 |         22.50 |              NULL |            0 |
 * | SQL QuickStart Guide                  | 978-1718501041 | No Starch Press   |                   0 |          0.00 |              NULL |            0 |
 * +---------------------------------------+----------------+-------------------+---------------------+---------------+-------------------+--------------+
 * (10 rows)
 */


-- Query 10: Monthly Revenue Report (All 12 Months of the Current Year)
-- Generates months 1..12 via a recursive CTE and LEFT JOINs current-year non-cancelled
-- orders and items so zero-revenue months appear cleanly alongside active months.
WITH RECURSIVE months AS (
    SELECT 1 AS month_number
    UNION ALL
    SELECT month_number + 1
    FROM months
    WHERE month_number < 12
)
SELECT
    m.month_number,
    MONTHNAME(STR_TO_DATE(CONCAT(YEAR(CURDATE()), '-', m.month_number, '-01'), '%Y-%m-%d')) AS month_name,
    COUNT(DISTINCT o.order_id)                       AS order_count,
    COALESCE(SUM(oi.quantity), 0)                    AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM months m
LEFT JOIN orders o
    ON MONTH(o.order_date) = m.month_number
   AND YEAR(o.order_date)  = YEAR(CURDATE())
   AND o.status <> 'cancelled'
LEFT JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY m.month_number, month_name
ORDER BY m.month_number ASC;

/*
 * +--------------+------------+-------------+------------------+---------------+
 * | month_number | month_name | order_count | total_items_sold | total_revenue |
 * +--------------+------------+-------------+------------------+---------------+
 * |            1 | January    |           1 |                2 |         83.50 |
 * |            2 | February   |           1 |                2 |         73.40 |
 * |            3 | March      |           1 |                2 |         60.90 |
 * |            4 | April      |           1 |                4 |         97.45 |
 * |            5 | May        |           1 |                2 |         77.00 |
 * |            6 | June       |           0 |                0 |          0.00 |
 * |            7 | July       |           0 |                0 |          0.00 |
 * |            8 | August     |           1 |                4 |         94.95 |
 * |            9 | September  |           0 |                0 |          0.00 |
 * |           10 | October    |           1 |                3 |         51.00 |
 * |           11 | November   |           1 |                2 |         81.00 |
 * |           12 | December   |           0 |                0 |          0.00 |
 * +--------------+------------+-------------+------------------+---------------+
 * (12 rows)
 */
