/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 10 — Homework 10: Contact Manager Setup
 * Date:         2026-11-20
 */

DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE contact_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE contact_manager;

CREATE TABLE contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    phone      VARCHAR(20)  NULL,
    group_name VARCHAR(50)  NOT NULL DEFAULT 'General',
    notes      TEXT         NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO contacts (name, email, phone, group_name, notes) VALUES
('Nguyen Minh Anh',  'anh.nguyen@vnuis.edu.vn',  '0912345601', 'Friends', 'INS3064 study group partner'),
('Tran Hoang Nam',   'nam.tran@techcorp.vn',     '0912345602', 'Work',    'Backend PHP & MySQL mentor'),
('Le Thu Ha',        'ha.le@designstudio.vn',    '0912345603', 'Work',    'UI/UX designer for web mockups'),
('Giang Van Minh',   'minh.giang@family.vn',     '0912345604', 'Family',  'Older brother in Hanoi'),
('Pham Gia Bao',     'bao.pham@vnuis.edu.vn',    '0912345605', 'Friends', 'Club photography coordinator'),
('Hoang Khanh Linh', 'linh.hoang@example.com',   '0912345606', 'General', 'Met at student hackathon'),
('Doan Duc Thang',   'thang.doan@university.vn', '0912345607', 'Other',   'Academic advisor');
