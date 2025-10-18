-- Create the database
CREATE DATABASE IF NOT EXISTS student_allotment;
USE student_allotment;

-- Table for students
CREATE TABLE students (
    id INT ,
    name VARCHAR(100) NOT NULL,
    student_phone VARCHAR(15) PRIMARY KEY,
    father_name VARCHAR(100),
    father_phone VARCHAR(15),
    branch VARCHAR(50),
    photo LONGBLOB
);

-- Table for admins
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
