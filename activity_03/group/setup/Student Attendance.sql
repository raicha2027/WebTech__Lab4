CREATE DATABASE student_attendance;
USE student_attendance;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    role ENUM('student', 'faculty intern') DEFAULT 'student',
    password VARCHAR(255)
);
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(10),
    course_name VARCHAR(100)
);
CREATE TABLE sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    date DATE,
    type ENUM('lecture', 'lab session') DEFAULT 'lecture',
    note VARCHAR(255),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT,
    student_id INT,
    status ENUM('present', 'absent') DEFAULT 'absent',
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (student_id) REFERENCES users(id)
);
INSERT INTO users (name, email, role, password) VALUES
('Abeiku Akwa', 'abeiku.akwa@ashesi.edu.gh', 'student', '9225'),
('Raicha Ibrahim', 'raicha.ibrahim@ashesi.edu.gh', 'student', '1102'),
('Deedee Dodo', 'deedee@ashesi.edu.gh', 'faculty intern', '0005');

INSERT INTO courses (course_code, course_name) VALUES
('CS101', 'Introduction to Computing'),
('CS202', 'Computer Programming for CS'),
('CS215', 'Object-Oriented Programming');

INSERT INTO sessions (course_id, date, type, note) VALUES
(1, '2025-10-14', 'lecture', 'Pulling from json files'),
(2, '2025-10-16', 'lab session', 'Download mySQL before coming to class');

INSERT INTO attendance (session_id, student_id, status) VALUES
(1, 101, 'present'),
(2, 102, 'absent');