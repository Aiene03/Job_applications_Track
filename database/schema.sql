-- Job Application Tracker Database Schema
-- MySQL/MariaDB

-- Create database
CREATE DATABASE IF NOT EXISTS job_application_tracker
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE job_application_tracker;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Job Applications table
CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    company VARCHAR(255) NOT NULL,
    position VARCHAR(255) NOT NULL,
    status ENUM('Applied', 'Interview', 'Offer', 'Rejected') DEFAULT 'Applied',
    applied_date DATE NOT NULL,
    interview_date DATETIME DEFAULT NULL,
    salary VARCHAR(100) DEFAULT NULL,
    location VARCHAR(255) DEFAULT NULL,
    tags VARCHAR(500) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    contact_email VARCHAR(255) DEFAULT NULL,
    job_url VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_applied_date (applied_date),
    INDEX idx_interview_date (interview_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert demo user (password: demo123)
-- Password hash generated with bcrypt cost 12
INSERT INTO users (name, email, password) VALUES
('Demo User', 'demo@example.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/X4oawl2bV3X4QQ6Uy');

-- Insert sample job applications for demo user
INSERT INTO job_applications (user_id, company, position, status, applied_date, interview_date, salary, location, tags, notes, contact_email, job_url) VALUES
(1, 'Google', 'Senior Software Engineer', 'Interview', '2024-12-01', '2024-12-20 10:00:00', '$180,000 - $250,000', 'Mountain View, CA', 'onsite,fulltime,urgent', 'Had phone screen, waiting for onsite', 'recruiter@google.com', 'https://careers.google.com'),
(1, 'Microsoft', 'Full Stack Developer', 'Applied', '2024-12-10', NULL, '$150,000 - $200,000', 'Redmond, WA', 'hybrid,fulltime', 'Applied through referral', 'hr@microsoft.com', 'https://careers.microsoft.com'),
(1, 'Amazon', 'Software Development Engineer', 'Offer', '2024-11-15', '2024-11-25 14:00:00', '$170,000 - $220,000', 'Seattle, WA', 'onsite,fulltime', 'Received offer, negotiating', 'amazon-recruiting@amazon.com', 'https://amazon.jobs'),
(1, 'Meta', 'Frontend Engineer', 'Rejected', '2024-11-01', '2024-11-10 11:00:00', '$160,000 - $210,000', 'Menlo Park, CA', 'remote,fulltime', 'Did not pass system design round', NULL, 'https://metacareers.com'),
(1, 'Apple', 'iOS Developer', 'Applied', '2024-12-15', NULL, '$175,000 - $230,000', 'Cupertino, CA', 'onsite,fulltime', 'Just submitted application', NULL, 'https://apple.com/careers'),
(1, 'Netflix', 'Backend Engineer', 'Interview', '2024-12-05', '2024-12-22 15:30:00', '$200,000 - $280,000', 'Los Gatos, CA', 'remote,fulltime,urgent', 'Technical interview scheduled for next week', 'talent@netflix.com', 'https://jobs.netflix.com');

-- Migration SQL for existing databases (run this if you already have data)
-- ALTER TABLE job_applications ADD COLUMN interview_date DATETIME DEFAULT NULL AFTER applied_date;
-- ALTER TABLE job_applications ADD COLUMN tags VARCHAR(500) DEFAULT NULL AFTER location;
-- ALTER TABLE job_applications ADD INDEX idx_interview_date (interview_date);
