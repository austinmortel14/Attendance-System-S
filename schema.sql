-- schema.sql
CREATE DATABASE IF NOT EXISTS school_attendance;
USE school_attendance;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    program VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS excuse_letters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    program VARCHAR(100) NOT NULL,
    absence_date DATE NOT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    admin_notes TEXT,
    admin_id INT,
    reviewed_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (admin_id) REFERENCES users(id)
);

-- Insert sample data with password "123"
INSERT INTO users (username, password, role, full_name, program) VALUES
('admin', '123', 'admin', 'System Administrator', NULL),
('student1', '123', 'student', 'John Doe', 'BS in Computer Science'),
('student2', '123', 'student', 'Jane Smith', 'BS in Civil Engineering');