/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 04 — Homework 04: University Course Registration Database
 * Date:         2026-10-02
 */

-- ============================================================================
-- 1. IDEMPOTENT DATABASE SETUP
-- ============================================================================
DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE university_db;

-- Drop tables in reverse dependency order for safe re-execution
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS departments;

-- ============================================================================
-- 2. SCHEMA DEFINITION (6 Tables in Dependency Order)
-- ============================================================================

-- Table 1: Academic departments (parent of instructors, students, courses)
CREATE TABLE departments (
    department_id   INT AUTO_INCREMENT PRIMARY KEY,
    department_code VARCHAR(10)  NOT NULL UNIQUE,   -- Short unique department code (e.g., IT, MD)
    department_name VARCHAR(100) NOT NULL UNIQUE,   -- Unique full department name
    office_location VARCHAR(100) NULL,
    description     TEXT         NULL,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 2: Academic semesters (parent of enrollments)
CREATE TABLE semesters (
    semester_id   INT AUTO_INCREMENT PRIMARY KEY,
    semester_code VARCHAR(20) NOT NULL UNIQUE,      -- Unique term identifier (e.g., 2025-FALL)
    semester_name VARCHAR(60) NOT NULL,
    start_date    DATE        NOT NULL,
    end_date      DATE        NOT NULL,
    is_current    TINYINT(1)  NOT NULL DEFAULT 0,   -- Boolean flag marking the active semester
    CONSTRAINT chk_semesters_dates CHECK (end_date > start_date)
) ENGINE=InnoDB;

-- Table 3: Instructors linked to a department (parent of courses)
CREATE TABLE instructors (
    instructor_id   INT AUTO_INCREMENT PRIMARY KEY,
    instructor_code VARCHAR(20)  NOT NULL UNIQUE,   -- Unique faculty ID
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(120) NOT NULL UNIQUE,   -- Unique faculty email
    academic_title  ENUM('Lecturer', 'Senior Lecturer', 'Associate Professor', 'Professor')
                    NOT NULL DEFAULT 'Lecturer',
    department_id   INT          NOT NULL,
    hired_date      DATE         NOT NULL,
    -- Prevent deleting a department while instructors remain assigned
    CONSTRAINT fk_instructors_department
        FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table 4: Students linked to a major department (parent of enrollments)
CREATE TABLE students (
    student_id      INT AUTO_INCREMENT PRIMARY KEY,
    student_code    VARCHAR(20)   NOT NULL UNIQUE,  -- Unique university student ID
    full_name       VARCHAR(100)  NOT NULL,
    email           VARCHAR(120)  NOT NULL UNIQUE,  -- Unique student email
    gender          ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth   DATE          NOT NULL,
    enrollment_year INT           NOT NULL,
    gpa             DECIMAL(3, 2) NOT NULL DEFAULT 0.00, -- 4.00 GPA scale
    department_id   INT           NOT NULL,
    created_at      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- Enforce valid 4.00 GPA bounds
    CONSTRAINT chk_students_gpa CHECK (gpa >= 0.00 AND gpa <= 4.00),
    -- Prevent deleting a department while students belong to it
    CONSTRAINT fk_students_department
        FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table 5: Courses offered by a department and taught by an instructor
CREATE TABLE courses (
    course_id     INT AUTO_INCREMENT PRIMARY KEY,
    course_code   VARCHAR(20)  NOT NULL UNIQUE,     -- Unique catalog code (e.g., INS3064)
    course_title  VARCHAR(150) NOT NULL,
    credits       INT          NOT NULL DEFAULT 3,  -- Credit hours (1 to 6)
    description   TEXT         NULL,
    department_id INT          NOT NULL,
    instructor_id INT          NULL,
    -- Enforce realistic credit limits
    CONSTRAINT chk_courses_credits CHECK (credits BETWEEN 1 AND 6),
    -- Prevent deleting a department that owns courses
    CONSTRAINT fk_courses_department
        FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    -- Keep course record if an instructor leaves (set instructor_id to NULL)
    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table 6: Junction table linking students, courses, and semesters with grades
CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id    INT           NOT NULL,
    course_id     INT           NOT NULL,
    semester_id   INT           NOT NULL,
    enrolled_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    grade_point   DECIMAL(3, 2) NULL DEFAULT NULL,  -- Nullable until course is graded
    letter_grade  ENUM('A', 'B+', 'B', 'C+', 'C', 'D+', 'D', 'F') NULL DEFAULT NULL,
    status        ENUM('enrolled', 'completed', 'dropped') NOT NULL DEFAULT 'enrolled',
    -- Prevent duplicate registration of the same student in the same course & semester
    CONSTRAINT unique_enrollment UNIQUE (student_id, course_id, semester_id),
    -- Enforce grade_point on 4.00 scale when graded
    CONSTRAINT chk_enrollments_grade CHECK (grade_point IS NULL OR (grade_point >= 0.00 AND grade_point <= 4.00)),
    -- Remove enrollment rows automatically if a student record is deleted
    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    -- Prevent deleting courses or semesters referenced by enrollments
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_id) REFERENCES courses(course_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_semester
        FOREIGN KEY (semester_id) REFERENCES semesters(semester_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- 3. SAMPLE SEED DATA (>= 5 rows per main table, >= 10 enrollments)
-- ============================================================================

-- 5 Academic Departments
INSERT INTO departments (department_code, department_name, office_location, description) VALUES
('IT',  'Information Technology',      'Building C, Room 301', 'Software engineering, web systems, and cloud infrastructure'),
('MD',  'Multimedia Design',           'Building B, Room 204', 'Interactive media, UI/UX design, and web development'),
('DS',  'Data Science & AI',           'Building C, Room 405', 'Machine learning, statistical modeling, and big data analytics'),
('BA',  'Business Administration',     'Building A, Room 108', 'Digital business, management, and entrepreneurship'),
('CE',  'Computer Engineering',        'Building D, Room 210', 'Embedded systems, computer networks, and cybersecurity');

-- 5 Semesters
INSERT INTO semesters (semester_code, semester_name, start_date, end_date, is_current) VALUES
('2024-SPRING', 'Spring 2024', '2024-01-15', '2024-05-20', 0),
('2024-SUMMER', 'Summer 2024', '2024-06-03', '2024-08-10', 0),
('2024-FALL',   'Fall 2024',   '2024-09-02', '2024-12-22', 0),
('2025-SPRING', 'Spring 2025', '2025-01-13', '2025-05-18', 0),
('2025-FALL',   'Fall 2025',   '2025-09-01', '2025-12-20', 1);

-- 6 Instructors
INSERT INTO instructors (instructor_code, full_name, email, academic_title, department_id, hired_date) VALUES
('GV001', 'Ta Chi Hieu',        'hieu.tc@vnuis.edu.vn',  'Senior Lecturer',     2, '2019-09-01'),
('GV002', 'Nguyen Van Hung',    'hung.nv@vnuis.edu.vn',  'Associate Professor', 1, '2016-03-15'),
('GV003', 'Tran Thi Mai',       'mai.tt@vnuis.edu.vn',   'Lecturer',            3, '2021-08-20'),
('GV004', 'Pham Quang Minh',    'minh.pq@vnuis.edu.vn',  'Senior Lecturer',     5, '2018-01-10'),
('GV005', 'Le Hoang Yen',       'yen.lh@vnuis.edu.vn',   'Professor',           4, '2014-05-01'),
('GV006', 'Doan Duc Thang',     'thang.dd@vnuis.edu.vn', 'Lecturer',            1, '2022-09-05');

-- 8 Students
INSERT INTO students (student_code, full_name, email, gender, date_of_birth, enrollment_year, gpa, department_id) VALUES
('24070407', 'Giang Anh Tu',       '24070407@vnuis.edu.vn', 'Male',   '2006-05-14', 2024, 3.72, 2),
('24070412', 'Nguyen Minh Anh',    '24070412@vnuis.edu.vn', 'Female', '2006-08-21', 2024, 3.85, 1),
('24070425', 'Tran Hoang Nam',     '24070425@vnuis.edu.vn', 'Male',   '2006-02-09', 2024, 3.15, 1),
('24070438', 'Le Thu Ha',          '24070438@vnuis.edu.vn', 'Female', '2006-11-03', 2024, 3.55, 3),
('24070451', 'Pham Gia Bao',       '24070451@vnuis.edu.vn', 'Male',   '2005-12-18', 2023, 2.88, 5),
('24070464', 'Hoang Khanh Linh',   '24070464@vnuis.edu.vn', 'Female', '2006-04-27', 2024, 3.92, 2),
('24070479', 'Vo Quoc Huy',        '24070479@vnuis.edu.vn', 'Male',   '2005-07-11', 2023, 2.65, 4),
('24070490', 'Bui Ngoc Diep',      '24070490@vnuis.edu.vn', 'Female', '2006-09-30', 2024, 3.40, 3);

-- 7 Courses
INSERT INTO courses (course_code, course_title, credits, description, department_id, instructor_id) VALUES
('INS3064', 'Multimedia Design and Web Development', 3, 'Full-stack web development using HTML/CSS, PHP, MySQL, and AJAX.', 2, 1),
('INS2041', 'Database Management Systems',           3, 'Relational modeling, normalization to 3NF, and SQL querying.',      1, 2),
('INS3012', 'Data Analytics with Python',            4, 'Data wrangling, exploratory analysis, and predictive modeling.',    3, 3),
('INS2085', 'Computer Networks and Security',        3, 'TCP/IP protocols, secure architectures, and vulnerability defense.',5, 4),
('INS1050', 'Principles of Digital Business',        2, 'E-commerce models, digital operations, and KPIs.',                4, 5),
('INS3090', 'Object-Oriented Software Engineering',  3, 'Design patterns, MVC architecture, and automated testing.',       1, 6),
('INS2072', 'Interactive UI/UX Prototyping',         3, 'User research, wireframing, accessibility, and design systems.',    2, 1);

-- 14 Enrollments across students, courses, and semesters
INSERT INTO enrollments (student_id, course_id, semester_id, grade_point, letter_grade, status) VALUES
(1, 1, 5, NULL, NULL, 'enrolled'),
(1, 2, 4, 3.80, 'A',  'completed'),
(1, 7, 3, 3.65, 'B+', 'completed'),
(2, 1, 5, NULL, NULL, 'enrolled'),
(2, 2, 4, 4.00, 'A',  'completed'),
(2, 6, 4, 3.70, 'A',  'completed'),
(3, 2, 4, 3.10, 'B',  'completed'),
(3, 6, 5, NULL, NULL, 'enrolled'),
(4, 3, 4, 3.60, 'B+', 'completed'),
(4, 2, 3, 3.50, 'B+', 'completed'),
(5, 4, 4, 2.80, 'C+', 'completed'),
(6, 1, 5, NULL, NULL, 'enrolled'),
(6, 7, 4, 4.00, 'A',  'completed'),
(7, 5, 3, 2.70, 'C+', 'completed');
