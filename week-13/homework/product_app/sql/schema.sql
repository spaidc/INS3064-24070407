/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 13 — Homework 13: Product App + Authentication Schema
 * Date:         2026-12-19
 */

DROP DATABASE IF EXISTS product_app_db;
CREATE DATABASE product_app_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE product_app_db;

CREATE TABLE users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    username       VARCHAR(50)  NOT NULL UNIQUE,
    email          VARCHAR(100) NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) NULL DEFAULT NULL,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT         NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(200)   NOT NULL,
    description TEXT           NULL,
    price       DECIMAL(10, 2) NOT NULL,
    category_id INT            NULL,
    image       VARCHAR(255)   NULL DEFAULT NULL,
    created_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Demo User (username: demo / password: password123)
INSERT INTO users (username, email, password) VALUES
('demo', 'demo@vnuis.edu.vn', '$2y$10$3KlEBzeVWJxpYLh65HtvG.RQDAS8iep08Tr9CZ5yhEvBbZVOBgkJm');

-- 4 Sample Categories
INSERT INTO categories (name, description) VALUES
('Electronics',   'Laptops, monitors, audio gear, and smart devices'),
('Books',         'Technical references and software engineering books'),
('Office & Desk', 'Ergonomic desks, chairs, and lighting'),
('Accessories',   'Cables, hubs, mice, keyboards, and bags');

-- 14 Sample Products (triggers 2-page pagination at 10 items/page)
INSERT INTO products (name, description, price, category_id, image) VALUES
('MacBook Pro 14 M3',         '14-inch Liquid Retina XDR workstation laptop',     1999.00, 1, NULL),
('Dell UltraSharp 27 4K',     'USB-C hub IPS monitor with 99% sRGB accuracy',       549.00, 1, NULL),
('Sony WH-1000XM5',           'Industry-leading wireless noise cancelling headset',  349.00, 1, NULL),
('iPad Air M2',               '11-inch tablet for design and note taking',           599.00, 1, NULL),
('Clean Code',                'Handbook of agile software craftsmanship',             38.50, 2, NULL),
('Designing Data Systems',    'Reliable, scalable, maintainable data architectures',  45.00, 2, NULL),
('Learning PHP & MySQL',      'Practical full-stack web guide with PDO & JS',         36.00, 2, NULL),
('Eloquent JavaScript',       'Modern introduction to JavaScript programming',        29.95, 2, NULL),
('FlexiSpot Standing Desk',   'Dual-motor electric height adjustable desk',          399.00, 3, NULL),
('Ergonomic Mesh Chair',      'Lumbar-support office chair for long sessions',       269.00, 3, NULL),
('BenQ ScreenBar Halo',       'Asymmetric LED monitor light bar with dimmer',        169.00, 3, NULL),
('Logitech MX Master 3S',     'Silent MagSpeed ergonomic wireless mouse',             99.00, 4, NULL),
('Keychron K2 Pro',           'Wireless mechanical keyboard with QMK/VIA',           119.00, 4, NULL),
('Anker 7-in-1 USB-C Hub',    '4K HDMI, 100W PD, SD card, and USB 3.0 ports',         45.00, 4, NULL);
