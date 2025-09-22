
CREATE DATABASE mwogan;
USE mwogan;

-- ==========================
-- Students table
-- ==========================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    other_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    student_contact VARCHAR(20),
    gender VARCHAR(10),
    class VARCHAR(50),
    nationality VARCHAR(50),
    address VARCHAR(100),
    student_nin VARCHAR(50),
    age INT,
    program VARCHAR(100),
    duration VARCHAR(50),
    parent_name VARCHAR(100),
    parent_contact VARCHAR(20),
    parent_nin VARCHAR(50),
    profile_pic VARCHAR(255),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================
-- Fees table
-- ==========================
CREATE TABLE fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) DEFAULT 0,
    date_paid DATE DEFAULT CURRENT_DATE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- ==========================
-- Reports table
-- ==========================
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    C1 DECIMAL(5,2) DEFAULT 0,
    C2 DECIMAL(5,2) DEFAULT 0,
    C3 DECIMAL(5,2) DEFAULT 0,
    C4 DECIMAL(5,2) DEFAULT 0,
    C5 DECIMAL(5,2) DEFAULT 0,
    end_exam DECIMAL(5,2) DEFAULT 0,
    teacher_comment TEXT,
    director_signature VARCHAR(255),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- ==========================
-- Insert sample students
-- ==========================
INSERT INTO students (first_name, other_name, last_name, student_contact, gender, class, nationality, address, student_nin, age, program, duration, parent_name, parent_contact, parent_nin, profile_pic)
VALUES
('John', 'Michael', 'Doe', '0700123456', 'Male', 'S4', 'Ugandan', 'Jinja City', 'CM12345678', 16, 'Science', '2 years', 'Peter Doe', '0777654321', 'PN12345', 'uploads/john.jpg'),
('Mary', 'Grace', 'Kintu', '0789234567', 'Female', 'S5', 'Ugandan', 'Kampala', 'CM87654321', 17, 'Arts', '2 years', 'Sarah Kintu', '0701456789', 'PN67890', 'uploads/mary.jpg');

-- ==========================
-- Insert sample fees
-- ==========================
INSERT INTO fees (student_id, total_amount, amount_paid)
VALUES
(1, 500000, 250000),
(2, 600000, 600000);

-- ==========================
-- Insert sample reports
-- ==========================
INSERT INTO reports (student_id, C1, C2, C3, C4, C5, end_exam, teacher_comment, director_signature)
VALUES
(1, 70, 75, 80, 85, 90, 88, 'Good progress. Keep it up!', 'Signed'),
(2, 65, 60, 70, 72, 68, 75, 'Needs improvement in math.', 'Signed');
