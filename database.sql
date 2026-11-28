CREATE DATABASE IF NOT EXISTS ipt2;

USE ipt2;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    course VARCHAR(50),
    year INT
);

INSERT INTO students (name, course, year)
VALUES
('Juan Dela Cruz', 'BSIT', 3),
('Maria Santos', 'BSCS', 2),
('Pedro Reyes', 'BSIT', 1),
('Ana Cruz', 'BSCS', 3),
('John Smith', 'BSIT', 2);
