CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year_level INT NOT NULL
);

INSERT INTO students (student_number, full_name, email, course, year_level) VALUES
('2026-101', 'Naim D. Ampatua', 'ampatuanaim18@gmail.com', 'BS Information Technology', 3),
('2026-102', 'Rimuru S. Tempest', 'rimuru@gmail.com', 'BS Computer Science', 3),
('2026-103', 'Monkey D. Luffy', 'luffy@gmail.com', 'BS Information Systems', 1);