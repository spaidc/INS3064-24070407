/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 06 — In-Class Exercises A, B, and C (Bonus)
 * Date:         2026-10-18
 */

-- ============================================================================
-- EXERCISE A: BLOG DATABASE DESIGN (blog_db)
-- ============================================================================

DROP DATABASE IF EXISTS blog_db;
CREATE DATABASE blog_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE blog_db;

CREATE TABLE blog_users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE posts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NOT NULL,
    category_id  INT          NULL,
    title        VARCHAR(200) NOT NULL,
    slug         VARCHAR(200) NOT NULL UNIQUE,
    body         TEXT         NOT NULL,
    status       ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATETIME     NULL,
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE comments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    post_id    INT       NOT NULL,
    user_id    INT       NOT NULL,
    body       TEXT      NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tags (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Junction table resolving posts <-> tags M:N relationship with composite PK
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id  INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    CONSTRAINT fk_post_tags_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_post_tags_tag
        FOREIGN KEY (tag_id) REFERENCES tags(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- ============================================================================
-- EXERCISE B: E-COMMERCE DATABASE DESIGN (ecommerce_design_db)
-- ============================================================================

DROP DATABASE IF EXISTS ecommerce_design_db;
CREATE DATABASE ecommerce_design_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE ecommerce_design_db;

CREATE TABLE customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(120) NOT NULL UNIQUE,
    phone      VARCHAR(20)  NULL,
    address    VARCHAR(255) NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_customers_email (email)
) ENGINE=InnoDB;

-- Self-referencing category hierarchy (parent_id NULL for top-level categories)
CREATE TABLE categories (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    parent_id INT          NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE products (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    category_id    INT            NULL,
    name           VARCHAR(150)   NOT NULL,
    description    TEXT           NULL,
    price          DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock_quantity INT            NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
    created_at     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ecom_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    customer_id  INT            NOT NULL,
    status       ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled')
                 NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00 CHECK (total_amount >= 0),
    created_at   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_status (status),
    CONSTRAINT fk_ecom_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Historical unit_price preserves the price at the time of purchase
CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT            NOT NULL,
    product_id INT            NOT NULL,
    quantity   INT            NOT NULL DEFAULT 1 CHECK (quantity > 0),
    unit_price DECIMAL(10, 2) NOT NULL CHECK (unit_price >= 0),
    INDEX idx_order_items_order_product (order_id, product_id),
    CONSTRAINT fk_ecom_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_ecom_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- ============================================================================
-- EXERCISE C (BONUS): NORMALIZE DENORMALIZED TABLE TO 3NF
-- ============================================================================
/*
 * Normalization Analysis of raw_student_courses:
 * 1NF: Already atomic (one value per cell, no repeating groups).
 * 2NF: Under composite key (student_id, course_code), student_name & student_email
 *      depend only on student_id (partial dependency), while course_name,
 *      instructor_name, and instructor_email depend only on course_code.
 *      Solution: Split into students, courses, and enrollments.
 * 3NF: In courses, instructor_email depends transitively on instructor_name
 *      rather than directly on course_code.
 *      Solution: Extract instructors(instructor_id, instructor_name, instructor_email)
 *      and reference instructor_id from courses.
 */

DROP DATABASE IF EXISTS normalization_3nf_db;
CREATE DATABASE normalization_3nf_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE normalization_3nf_db;

CREATE TABLE students (
    student_id    INT          PRIMARY KEY,
    student_name  VARCHAR(100) NOT NULL,
    student_email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE instructors (
    instructor_id    INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name  VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE courses (
    course_code   VARCHAR(10)  PRIMARY KEY,
    course_name   VARCHAR(120) NOT NULL,
    instructor_id INT          NOT NULL,
    CONSTRAINT fk_norm_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    student_id  INT         NOT NULL,
    course_code VARCHAR(10) NOT NULL,
    grade       VARCHAR(5)  NOT NULL,
    semester    VARCHAR(20) NOT NULL,
    PRIMARY KEY (student_id, course_code),
    CONSTRAINT fk_norm_enrollments_student
        FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_norm_enrollments_course
        FOREIGN KEY (course_code) REFERENCES courses(course_code)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Insert normalized records matching all 5 original rows
INSERT INTO students (student_id, student_name, student_email) VALUES
(1, 'An Nguyen', 'an@vnu.edu.vn'),
(2, 'Binh Tran', 'binh@vnu.edu.vn'),
(3, 'Chi Le',    'chi@vnu.edu.vn');

INSERT INTO instructors (instructor_id, instructor_name, instructor_email) VALUES
(1, 'Dr. Tuan', 'tuan@vnu.edu.vn'),
(2, 'Dr. Lan',  'lan@vnu.edu.vn'),
(3, 'Dr. Hung', 'hung@vnu.edu.vn');

INSERT INTO courses (course_code, course_name, instructor_id) VALUES
('CS101', 'Intro to CS',    1),
('MA201', 'Linear Algebra', 2),
('PH100', 'Physics I',      3);

INSERT INTO enrollments (student_id, course_code, grade, semester) VALUES
(1, 'CS101', 'A',  'Fall2024'),
(1, 'MA201', 'B+', 'Fall2024'),
(2, 'CS101', 'A-', 'Fall2024'),
(3, 'CS101', 'B',  'Fall2024'),
(3, 'PH100', 'A',  'Spr2025');

-- Verification JOIN reconstructing all 5 original denormalized rows exactly
SELECT
    s.student_id,
    s.student_name,
    s.student_email,
    c.course_code,
    c.course_name,
    i.instructor_name,
    i.instructor_email,
    e.grade,
    e.semester
FROM enrollments e
JOIN students s    ON e.student_id = s.student_id
JOIN courses c     ON e.course_code = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id ASC, c.course_code ASC;
