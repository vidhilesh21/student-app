-- 1. Create Database
CREATE DATABASE student_db;

-- 2. Use Database
USE student_db;

-- 3. Create Students Table
CREATE TABLE students (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(100), age INT);

-- 4. Create Courses Table
CREATE TABLE courses (id INT AUTO_INCREMENT PRIMARY KEY, student_id INT, course_name VARCHAR(100));

-- 5. Insert Student
INSERT INTO students (name, email, age) VALUES ('Vidhilesh', 'vidhi@gmail.com', 20);

-- 6. Insert Course
INSERT INTO courses (student_id, course_name) VALUES (1, 'Laravel');

-- 7. Select All
SELECT * FROM students;

-- 8. Select Name and Email
SELECT name, email FROM students;

-- 9. Select Where Age > 18
SELECT * FROM students WHERE age > 18;

-- 10. Update Age
UPDATE students SET age = 21 WHERE id = 1;

-- 11. Delete Student
DELETE FROM students WHERE name = 'Test';

-- 12. Count Students
SELECT COUNT(*) FROM students;

-- 13. Order By Age
SELECT * FROM students ORDER BY age DESC;

-- 14. Limit
SELECT * FROM students LIMIT 5;

-- 15. Like Search
SELECT * FROM students WHERE name LIKE 'V%';

-- 16. Join
SELECT students.name, courses.course_name FROM students JOIN courses ON students.id = courses.student_id;

-- 17. Left Join
SELECT students.name, courses.course_name FROM students LEFT JOIN courses ON students.id = courses.student_id;

-- 18. Group By
SELECT age, COUNT(*) FROM students GROUP BY age;

-- 19. Alter Table Add Column
ALTER TABLE students ADD phone VARCHAR(15);

-- 20. Drop Table (example)
-- DROP TABLE courses;