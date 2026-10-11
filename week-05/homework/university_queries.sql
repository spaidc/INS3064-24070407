/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 05 — Homework 05: 10 University SQL Queries
 * Date:         2026-10-11
 */

USE university_db;

/*
 * Query 1: Basic SELECT — List All Students
 * Description: Retrieves all core profile and academic columns from the students table
 *              ordered by student_id to inspect the complete roster.
 * Expected Output: All 8 student records with ID, code, name, email, gender, DOB, year, GPA, and department.
 */
SELECT
    student_id,
    student_code,
    full_name,
    email,
    gender,
    date_of_birth,
    enrollment_year,
    gpa,
    department_id
FROM students
ORDER BY student_id ASC;

/*
 * +------------+--------------+------------------+-----------------------+--------+---------------+-----------------+------+---------------+
 * | student_id | student_code | full_name        | email                 | gender | date_of_birth | enrollment_year | gpa  | department_id |
 * +------------+--------------+------------------+-----------------------+--------+---------------+-----------------+------+---------------+
 * |          1 | 24070407     | Giang Anh Tu     | 24070407@vnu.edu.vn | Male   | 2006-05-14    |            2024 | 3.72 |             2 |
 * |          2 | 24070412     | Nguyen Minh Anh  | 24070412@vnu.edu.vn | Female | 2006-08-21    |            2024 | 3.85 |             1 |
 * |          3 | 24070425     | Tran Hoang Nam   | 24070425@vnu.edu.vn | Male   | 2006-02-09    |            2024 | 3.15 |             1 |
 * |          4 | 24070438     | Le Thu Ha        | 24070438@vnu.edu.vn | Female | 2006-11-03    |            2024 | 3.55 |             3 |
 * |          5 | 24070451     | Pham Gia Bao     | 24070451@vnu.edu.vn | Male   | 2005-12-18    |            2023 | 2.88 |             5 |
 * |          6 | 24070464     | Hoang Khanh Linh | 24070464@vnu.edu.vn | Female | 2006-04-27    |            2024 | 3.92 |             2 |
 * |          7 | 24070479     | Vo Quoc Huy      | 24070479@vnu.edu.vn | Male   | 2005-07-11    |            2023 | 2.65 |             4 |
 * |          8 | 24070490     | Bui Ngoc Diep    | 24070490@vnu.edu.vn | Female | 2006-09-30    |            2024 | 3.40 |             3 |
 * +------------+--------------+------------------+-----------------------+--------+---------------+-----------------+------+---------------+
 * (8 rows)
 */


/*
 * Query 2: WHERE with Comparison — High-Achieving Students
 * Description: Filters students whose cumulative GPA is strictly greater than 3.20
 *              and sorts them from highest to lowest GPA.
 * Expected Output: 5 honor students ordered by GPA descending.
 */
SELECT
    student_code,
    full_name AS student_name,
    gpa
FROM students
WHERE gpa > 3.20
ORDER BY gpa DESC;

/*
 * +--------------+------------------+------+
 * | student_code | student_name     | gpa  |
 * +--------------+------------------+------+
 * | 24070464     | Hoang Khanh Linh | 3.92 |
 * | 24070412     | Nguyen Minh Anh  | 3.85 |
 * | 24070407     | Giang Anh Tu     | 3.72 |
 * | 24070438     | Le Thu Ha        | 3.55 |
 * | 24070490     | Bui Ngoc Diep    | 3.40 |
 * +--------------+------------------+------+
 * (5 rows)
 */


/*
 * Query 3: WHERE with AND/OR — Core IT & Multimedia Courses
 * Description: Finds courses offered by either Information Technology (department_id = 1)
 *              or Multimedia Design (department_id = 2) that carry at least 3 credits.
 * Expected Output: 4 courses belonging to departments 1 or 2 with credits >= 3.
 */
SELECT
    course_code,
    course_title,
    credits,
    department_id
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3
ORDER BY course_code ASC;

/*
 * +-------------+---------------------------------------+---------+---------------+
 * | course_code | course_title                          | credits | department_id |
 * +-------------+---------------------------------------+---------+---------------+
 * | INS2041     | Database Management Systems           |       3 |             1 |
 * | INS2072     | Interactive UI/UX Prototyping         |       3 |             2 |
 * | INS3064     | Multimedia Design and Web Development |       3 |             2 |
 * | INS3090     | Object-Oriented Software Engineering  |       3 |             1 |
 * +-------------+---------------------------------------+---------+---------------+
 * (4 rows)
 */


/*
 * Query 4: ORDER BY — Student Academic Ranking
 * Description: Sorts all students by GPA descending and breaks ties alphabetically by full_name.
 * Expected Output: All 8 students ranked from highest GPA (3.92) to lowest GPA (2.65).
 */
SELECT
    student_code,
    full_name AS student_name,
    enrollment_year,
    gpa
FROM students
ORDER BY gpa DESC, full_name ASC;

/*
 * +--------------+------------------+-----------------+------+
 * | student_code | student_name     | enrollment_year | gpa  |
 * +--------------+------------------+-----------------+------+
 * | 24070464     | Hoang Khanh Linh |            2024 | 3.92 |
 * | 24070412     | Nguyen Minh Anh  |            2024 | 3.85 |
 * | 24070407     | Giang Anh Tu     |            2024 | 3.72 |
 * | 24070438     | Le Thu Ha        |            2024 | 3.55 |
 * | 24070490     | Bui Ngoc Diep    |            2024 | 3.40 |
 * | 24070425     | Tran Hoang Nam   |            2024 | 3.15 |
 * | 24070451     | Pham Gia Bao     |            2023 | 2.88 |
 * | 24070479     | Vo Quoc Huy      |            2023 | 2.65 |
 * +--------------+------------------+-----------------+------+
 * (8 rows)
 */


/*
 * Query 5: LIMIT — Top 3 Highest-Graded Enrollments
 * Description: Selects the top 3 completed course enrollments ranked by grade_point descending.
 * Expected Output: 3 enrollment rows with the highest completed grade points (4.00, 4.00, 3.80).
 */
SELECT
    enrollment_id,
    student_id,
    course_id,
    semester_id,
    grade_point,
    letter_grade
FROM enrollments
WHERE status = 'completed'
ORDER BY grade_point DESC, enrollment_id ASC
LIMIT 3;

/*
 * +---------------+------------+-----------+-------------+-------------+--------------+
 * | enrollment_id | student_id | course_id | semester_id | grade_point | letter_grade |
 * +---------------+------------+-----------+-------------+-------------+--------------+
 * |             5 |          2 |         2 |           4 |        4.00 | A            |
 * |            13 |          6 |         7 |           4 |        4.00 | A            |
 * |             2 |          1 |         2 |           4 |        3.80 | A            |
 * +---------------+------------+-----------+-------------+-------------+--------------+
 * (3 rows)
 */


/*
 * Query 6: LIKE — Course Title Keyword Search
 * Description: Uses LIKE pattern matching to find courses whose titles contain "Data" or "Web".
 * Expected Output: 3 matching courses (INS2041, INS3012, INS3064).
 */
SELECT
    course_code,
    course_title,
    credits
FROM courses
WHERE course_title LIKE '%Data%'
   OR course_title LIKE '%Web%'
ORDER BY course_code ASC;

/*
 * +-------------+---------------------------------------+---------+
 * | course_code | course_title                          | credits |
 * +-------------+---------------------------------------+---------+
 * | INS2041     | Database Management Systems           |       3 |
 * | INS3012     | Data Analytics with Python            |       4 |
 * | INS3064     | Multimedia Design and Web Development |       3 |
 * +-------------+---------------------------------------+---------+
 * (3 rows)
 */


/*
 * Query 7: Aggregate (COUNT & SUM) — Courses and Credits per Department
 * Description: Aggregates the number of courses and total credit hours offered by each department.
 * Expected Output: 5 rows summarizing course count and credit sum per department.
 */
SELECT
    d.department_code AS dept_code,
    d.department_name AS department,
    COUNT(c.course_id) AS total_courses,
    SUM(c.credits)     AS total_credits
FROM departments d
LEFT JOIN courses c ON d.department_id = c.department_id
GROUP BY d.department_id, d.department_code, d.department_name
ORDER BY total_credits DESC, d.department_code ASC;

/*
 * +-----------+-------------------------+---------------+---------------+
 * | dept_code | department              | total_courses | total_credits |
 * +-----------+-------------------------+---------------+---------------+
 * | IT        | Information Technology  |             2 |             6 |
 * | MD        | Multimedia Design       |             2 |             6 |
 * | DS        | Data Science & AI       |             1 |             4 |
 * | CE        | Computer Engineering    |             1 |             3 |
 * | BA        | Business Administration |             1 |             2 |
 * +-----------+-------------------------+---------------+---------------+
 * (5 rows)
 */


/*
 * Query 8: GROUP BY with HAVING — Students Enrolled in More Than 2 Courses
 * Description: Groups enrollments by student and filters using HAVING to show only students
 *              registered in more than 2 courses, alongside their average completed grade point.
 * Expected Output: 2 students (Giang Anh Tu and Nguyen Minh Anh), each with 3 enrollments.
 */
SELECT
    s.student_code,
    s.full_name                    AS student_name,
    COUNT(e.enrollment_id)         AS enrolled_courses,
    ROUND(AVG(e.grade_point), 2)   AS avg_grade_point
FROM students s
JOIN enrollments e ON s.student_id = e.student_id
GROUP BY s.student_id, s.student_code, s.full_name
HAVING COUNT(e.enrollment_id) > 2
ORDER BY enrolled_courses DESC, s.student_code ASC;

/*
 * +--------------+-----------------+------------------+-----------------+
 * | student_code | student_name    | enrolled_courses | avg_grade_point |
 * +--------------+-----------------+------------------+-----------------+
 * | 24070407     | Giang Anh Tu    |                3 |            3.73 |
 * | 24070412     | Nguyen Minh Anh |                3 |            3.85 |
 * +--------------+-----------------+------------------+-----------------+
 * (2 rows)
 */


/*
 * Query 9: JOIN (Two Tables) — Courses with Assigned Instructors
 * Description: Joins courses and instructors to list each course alongside its teaching faculty member.
 * Expected Output: All 7 courses with instructor full name and academic title.
 */
SELECT
    c.course_code,
    c.course_title,
    i.full_name      AS instructor_name,
    i.academic_title
FROM courses c
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY c.course_code ASC;

/*
 * +-------------+---------------------------------------+-----------------+---------------------+
 * | course_code | course_title                          | instructor_name | academic_title      |
 * +-------------+---------------------------------------+-----------------+---------------------+
 * | INS1050     | Principles of Digital Business        | Le Hoang Yen    | Professor           |
 * | INS2041     | Database Management Systems           | Nguyen Van Hung | Associate Professor |
 * | INS2072     | Interactive UI/UX Prototyping         | Ta Chi Hieu     | Senior Lecturer     |
 * | INS2085     | Computer Networks and Security        | Pham Quang Minh | Senior Lecturer     |
 * | INS3012     | Data Analytics with Python            | Tran Thi Mai    | Lecturer            |
 * | INS3064     | Multimedia Design and Web Development | Ta Chi Hieu     | Senior Lecturer     |
 * | INS3090     | Object-Oriented Software Engineering  | Doan Duc Thang  | Lecturer            |
 * +-------------+---------------------------------------+-----------------+---------------------+
 * (7 rows)
 */


/*
 * Query 10: JOIN (Four Tables) — Complete Enrollment Transcript
 * Description: Joins enrollments, students, courses, and semesters to display the full
 *              registration and grade transcript across all semesters.
 * Expected Output: All 14 enrollment records sorted by most recent semester first.
 */
SELECT
    s.student_code,
    s.full_name                                       AS student_name,
    c.course_code,
    c.course_title,
    sem.semester_name,
    e.status,
    COALESCE(e.letter_grade, 'N/A')                   AS letter_grade,
    COALESCE(CAST(e.grade_point AS CHAR), 'N/A')      AS grade_point
FROM enrollments e
JOIN students s     ON e.student_id = s.student_id
JOIN courses c      ON e.course_id = c.course_id
JOIN semesters sem  ON e.semester_id = sem.semester_id
ORDER BY sem.start_date DESC, s.student_code ASC, c.course_code ASC;

/*
 * +--------------+------------------+-------------+---------------------------------------+---------------+-----------+--------------+-------------+
 * | student_code | student_name     | course_code | course_title                          | semester_name | status    | letter_grade | grade_point |
 * +--------------+------------------+-------------+---------------------------------------+---------------+-----------+--------------+-------------+
 * | 24070407     | Giang Anh Tu     | INS3064     | Multimedia Design and Web Development | Fall 2025     | enrolled  | N/A          | N/A         |
 * | 24070412     | Nguyen Minh Anh  | INS3064     | Multimedia Design and Web Development | Fall 2025     | enrolled  | N/A          | N/A         |
 * | 24070425     | Tran Hoang Nam   | INS3090     | Object-Oriented Software Engineering  | Fall 2025     | enrolled  | N/A          | N/A         |
 * | 24070464     | Hoang Khanh Linh | INS3064     | Multimedia Design and Web Development | Fall 2025     | enrolled  | N/A          | N/A         |
 * | 24070407     | Giang Anh Tu     | INS2041     | Database Management Systems           | Spring 2025   | completed | A            | 3.80        |
 * | 24070412     | Nguyen Minh Anh  | INS2041     | Database Management Systems           | Spring 2025   | completed | A            | 4.00        |
 * | 24070412     | Nguyen Minh Anh  | INS3090     | Object-Oriented Software Engineering  | Spring 2025   | completed | A            | 3.70        |
 * | 24070425     | Tran Hoang Nam   | INS2041     | Database Management Systems           | Spring 2025   | completed | B            | 3.10        |
 * | 24070438     | Le Thu Ha        | INS3012     | Data Analytics with Python            | Spring 2025   | completed | B+           | 3.60        |
 * | 24070451     | Pham Gia Bao     | INS2085     | Computer Networks and Security        | Spring 2025   | completed | C+           | 2.80        |
 * | 24070464     | Hoang Khanh Linh | INS2072     | Interactive UI/UX Prototyping         | Spring 2025   | completed | A            | 4.00        |
 * | 24070407     | Giang Anh Tu     | INS2072     | Interactive UI/UX Prototyping         | Fall 2024     | completed | B+           | 3.65        |
 * | 24070438     | Le Thu Ha        | INS2041     | Database Management Systems           | Fall 2024     | completed | B+           | 3.50        |
 * | 24070479     | Vo Quoc Huy      | INS1050     | Principles of Digital Business        | Fall 2024     | completed | C+           | 2.70        |
 * +--------------+------------------+-------------+---------------------------------------+---------------+-----------+--------------+-------------+
 * (14 rows)
 */
