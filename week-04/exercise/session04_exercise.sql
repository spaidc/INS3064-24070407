/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 04 — In-Class Exercises A, B, and C (Bonus)
 * Date:         2026-10-02
 */

-- ============================================================================
-- EXERCISE A: STUDENT MANAGEMENT DATABASE (student_management)
-- ============================================================================

DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE student_management;

-- Parent table: classes (must be created before students)
CREATE TABLE classes (
    class_id      INT AUTO_INCREMENT PRIMARY KEY,
    class_code    VARCHAR(20)  NOT NULL UNIQUE,
    class_name    VARCHAR(100) NOT NULL,
    academic_year VARCHAR(20)  NOT NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Child table: students referencing classes (ON DELETE SET NULL)
CREATE TABLE students (
    student_id    INT AUTO_INCREMENT PRIMARY KEY,
    student_code  VARCHAR(20)  NOT NULL UNIQUE,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    gender        ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth DATE         NULL,
    class_id      INT          NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_students_class
        FOREIGN KEY (class_id) REFERENCES classes(class_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Verify table structures
DESCRIBE classes;
DESCRIBE students;

-- Bonus: Insert 2 classes and 5 students
INSERT INTO classes (class_code, class_name, academic_year) VALUES
('INS306401', 'Multimedia Design and Web Development - Group 1', '2025-2026'),
('INS306402', 'Multimedia Design and Web Development - Group 2', '2025-2026');

INSERT INTO students (student_code, full_name, email, gender, date_of_birth, class_id) VALUES
('24070407', 'Giang Anh Tu',     'tu.ga@vnuis.edu.vn',   'Male',   '2006-05-14', 2),
('24070412', 'Nguyen Minh Anh',  'anh.nm@vnuis.edu.vn',  'Female', '2006-08-21', 2),
('24070425', 'Tran Hoang Nam',   'nam.th@vnuis.edu.vn',  'Male',   '2006-02-09', 1),
('24070438', 'Le Thu Ha',        'ha.lt@vnuis.edu.vn',   'Female', '2006-11-03', 1),
('24070451', 'Pham Khanh Linh',  'linh.pk@vnuis.edu.vn', 'Other',  '2006-07-19', 2);


-- ============================================================================
-- EXERCISE B: E-COMMERCE PRODUCT DATABASE (shop_db)
-- ============================================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE shop_db;

-- Parent table: categories
CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT         NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Child table: products referencing categories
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

-- Verify table structures
DESCRIBE categories;
DESCRIBE products;

-- Bonus: Insert 4 categories and 8 products
INSERT INTO categories (category_name, description) VALUES
('Smartphones', 'Mobile phones and flagship smartphones'),
('Laptops',     'Ultrabooks, workstations, and student laptops'),
('Audio',       'Wireless headphones, earbuds, and portable speakers'),
('Accessories', 'Chargers, hubs, keyboards, and protective cases');

INSERT INTO products (category_id, product_name, description, price, stock_qty, is_active) VALUES
(1, 'iPhone 15 Pro',          '256GB Titanium smartphone',           1099.00, 18, 1),
(1, 'Samsung Galaxy S24',     '128GB AMOLED flagship phone',          849.00, 24, 1),
(2, 'MacBook Air M3',         '13-inch lightweight developer laptop',1299.00, 12, 1),
(2, 'Dell XPS 13',            'Compact Windows ultrabook',           1199.00,  8, 1),
(3, 'Sony WH-1000XM5',        'Noise-cancelling wireless headphones', 349.00, 30, 1),
(3, 'AirPods Pro 2',          'USB-C active noise cancellation',      249.00, 40, 1),
(4, 'Logitech MX Master 3S',  'Ergonomic wireless mouse',              99.00, 25, 1),
(4, 'Legacy USB 2.0 Hub',     'Discontinued 4-port USB hub',           14.50,  0, 0);


-- ============================================================================
-- EXERCISE C (BONUS): LIBRARY MANAGEMENT DATABASE (library_db)
-- ============================================================================

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE library_db;

-- Parent table: books
CREATE TABLE books (
    book_id          INT AUTO_INCREMENT PRIMARY KEY,
    isbn             VARCHAR(20)  NOT NULL UNIQUE,
    title            VARCHAR(200) NOT NULL,
    author           VARCHAR(120) NOT NULL,
    published_year   INT          NULL,
    total_copies     INT          NOT NULL DEFAULT 1 CHECK (total_copies >= 1),
    available_copies INT          NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_books_copies CHECK (available_copies <= total_copies)
) ENGINE=InnoDB;

-- Parent table: members
CREATE TABLE members (
    member_id   INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL UNIQUE,
    phone       VARCHAR(20)  NULL,
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    joined_date DATE         NOT NULL
) ENGINE=InnoDB;

-- Junction / transaction table: borrowings linking books and members with ON DELETE RESTRICT
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id      INT NOT NULL,
    member_id    INT NOT NULL,
    borrow_date  DATE NOT NULL,
    due_date     DATE NOT NULL,
    return_date  DATE NULL DEFAULT NULL,
    status       ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_borrowings_member
        FOREIGN KEY (member_id) REFERENCES members(member_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT chk_borrowings_dates CHECK (due_date >= borrow_date)
) ENGINE=InnoDB;

-- Verify table structures
DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;

-- Bonus: Insert 5 books, 3 members, and 5 borrowings
INSERT INTO books (isbn, title, author, published_year, total_copies, available_copies) VALUES
('978-0132350884', 'Clean Code',                        'Robert C. Martin', 2008, 5, 4),
('978-0201633610', 'Design Patterns',                   'Erich Gamma',      1994, 3, 2),
('978-1492056355', 'Learning PHP, MySQL & JavaScript',  'Robin Nixon',      2021, 6, 5),
('978-0596517748', 'JavaScript: The Good Parts',        'Douglas Crockford',2008, 4, 4),
('978-0134685991', 'Effective Java',                    'Joshua Bloch',     2018, 4, 3);

INSERT INTO members (full_name, email, phone, is_active, joined_date) VALUES
('Giang Anh Tu',   'tu.ga@library.edu.vn',   '0912345678', 1, '2026-09-01'),
('Nguyen Thu Trang','trang.nt@library.edu.vn','0987654321', 1, '2026-09-05'),
('Tran Duc Minh',  'minh.td@library.edu.vn', '0901122334', 1, '2026-10-12');

INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, '2026-11-01', '2026-11-15', '2026-11-12', 'returned'),
(2, 1, '2026-12-05', '2026-12-16', NULL,         'borrowed'),
(3, 2, '2026-11-20', '2026-12-04', NULL,         'overdue'),
(5, 2, '2026-12-10', '2026-12-24', NULL,         'borrowed'),
(4, 3, '2026-10-15', '2026-10-29', '2026-10-27', 'returned');
