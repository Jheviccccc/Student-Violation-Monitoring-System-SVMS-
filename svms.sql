-- Database: newmatt
CREATE DATABASE IF NOT EXISTS  newmatt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE  newmatt;

-- Users
 CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(191) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(191) NOT NULL,
  role ENUM('admin','staff','student') NOT NULL DEFAULT 'staff',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Students
 CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_no VARCHAR(64) NOT NULL UNIQUE,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  class VARCHAR(100) NULL,
  section VARCHAR(100) NULL,
  guardian_contact VARCHAR(100) NULL,
  user_id INT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (last_name),
  INDEX (student_no)
) ENGINE=InnoDB;

ALTER TABLE students
  ADD INDEX idx_students_user_id (user_id),
  ADD CONSTRAINT fk_students_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- Violations
CREATE TABLE IF NOT EXISTS violations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(191) NOT NULL,
  category VARCHAR(100) NOT NULL,
  severity ENUM('low','medium','high') NOT NULL DEFAULT 'low',
  description TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (category)
) ENGINE=InnoDB;

 -- Violation Records
 CREATE TABLE IF NOT EXISTS violation_records (
   id INT AUTO_INCREMENT PRIMARY KEY,
   student_id INT NOT NULL,
   violation_id INT NOT NULL,
   recorded_by INT NULL,
   occurred_at DATE NOT NULL,
   notes TEXT NULL,
   disposition VARCHAR(191) NULL,
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
   INDEX (student_id),
   INDEX (violation_id),
   INDEX (recorded_by),
   CONSTRAINT fk_vr_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
   CONSTRAINT fk_vr_violation FOREIGN KEY (violation_id) REFERENCES violations(id) ON DELETE RESTRICT,
   CONSTRAINT fk_vr_user FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
 ) ENGINE=InnoDB;

-- Seed users
INSERT INTO users (email, password_hash, full_name, role) VALUES
('admin@example.com', CONCAT('$2y$10$', SUBSTRING(MD5(RAND()),1,22), 'not-used'), 'Administrator', 'admin')
ON DUPLICATE KEY UPDATE email=email;

-- Update admin to a known password hash for 'admin123'
UPDATE users SET password_hash = '$2y$10$8O0Q7oBAnuC0X1r3m6SNte/Xd7H8k4g8H1gC9wAc6n7O2o7z3c5pG' WHERE email='admin@example.com';

INSERT INTO users (email, password_hash, full_name, role) VALUES
('staff@example.com', '$2y$10$gJ1uO9f0m7f7m7x6e2b1puCwJ8q0yQZ1lQb0u5S3v1kq2b7wG6X5a', 'Staff User', 'staff')
ON DUPLICATE KEY UPDATE email=email;

-- Notes on hashes:
-- admin123 -> $2y$10$8O0Q7oBAnuC0X1r3m6SNte/Xd7H8k4g8H1gC9wAc6n7O2o7z3c5pG
-- staff123 -> $2y$10$gJ1uO9f0m7f7m7x6e2b1puCwJ8q0yQZ1lQb0u5S3v1kq2b7wG6X5a

-- Seed some violations
INSERT INTO violations (title, category, severity, description) VALUES
('Tardiness', 'Attendance', 'low', 'Late to class'),
('Cutting classes', 'Attendance', 'medium', 'Skipping classes without excuse'),
('Disrespectful behavior', 'Conduct', 'medium', 'Disrespect to staff or students'),
('Fighting', 'Conduct', 'high', 'Physical altercation with another student')
ON DUPLICATE KEY UPDATE title=VALUES(title);

