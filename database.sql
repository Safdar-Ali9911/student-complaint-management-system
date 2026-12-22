-- =================================================================
-- Student Complaint Management System - Database Setup File
-- Database Name: student_complaint_system
-- =================================================================

-- 1. Create the database if it does not already exist
CREATE DATABASE IF NOT EXISTS student_complaint_system
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- 2. Select the database
USE student_complaint_system;

-- 3. Drop existing tables in safe order (complaints first due to foreign key)
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS users;

-- 4. Create the 'users' table (stores both students and admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Create the 'complaints' table (linked to users via foreign key)
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_complaints_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Insert Demo Admin Account
-- Login Email: admin@university.edu
-- Password:    admin123 (stored securely as a PHP bcrypt hash)
INSERT INTO users (name, email, password, role) VALUES
('System Administrator', 'admin@university.edu', '$2y$10$IjxE9EpTXghLw6kesqbMVeKkjYElGP2tjZ.1ju3aHNJ/KpPmPHjly', 'admin');

-- 7. Insert Demo Student Account (optional sample for quick demonstration)
-- Login Email: ali@student.edu
-- Password:    student123 (stored securely as a PHP bcrypt hash)
INSERT INTO users (name, email, password, role) VALUES
('Safdar Ali', 'ali@student.edu', '$2y$10$79yMLXDNZO/oM2vew7RO6egdD.85iXImVQTGqLRc27Mw06tdeoi2G', 'student');

-- 8. Insert Sample Complaints for Demo Purposes
INSERT INTO complaints (user_id, title, category, description, status) VALUES
(2, 'Projector not working in Computer Lab 2', 'IT / Lab Facilities', 'The ceiling projector in Computer Lab 2 has been showing a blank screen since Monday morning, affecting our Web Development lectures.', 'Pending'),
(2, 'Slow Wi-Fi connection in Central Library', 'Library', 'Students cannot access online research portals on the second floor of the library due to frequent Wi-Fi disconnections.', 'In Progress'),
(2, 'Broken chair in Lecture Hall B-104', 'Academic', 'Two student chairs in the back row of Lecture Hall B-104 have broken writing tablets and need replacement.', 'Resolved');
