-- Migration: Add interview_date and tags fields
-- Run this SQL in phpMyAdmin if you already have an existing database

USE job_application_tracker;

-- Add interview_date column
ALTER TABLE job_applications
ADD COLUMN interview_date DATETIME DEFAULT NULL AFTER applied_date;

-- Add tags column
ALTER TABLE job_applications
ADD COLUMN tags VARCHAR(500) DEFAULT NULL AFTER location;

-- Add index for interview_date
ALTER TABLE job_applications
ADD INDEX idx_interview_date (interview_date);

-- Update existing sample data with tags and interview dates (optional)
UPDATE job_applications SET
    interview_date = '2024-12-20 10:00:00',
    tags = 'onsite,fulltime,urgent'
WHERE company = 'Google' AND position = 'Senior Software Engineer';

UPDATE job_applications SET
    tags = 'hybrid,fulltime'
WHERE company = 'Microsoft' AND position = 'Full Stack Developer';

UPDATE job_applications SET
    interview_date = '2024-11-25 14:00:00',
    tags = 'onsite,fulltime'
WHERE company = 'Amazon' AND position = 'Software Development Engineer';

UPDATE job_applications SET
    interview_date = '2024-11-10 11:00:00',
    tags = 'remote,fulltime'
WHERE company = 'Meta' AND position = 'Frontend Engineer';

UPDATE job_applications SET
    tags = 'onsite,fulltime'
WHERE company = 'Apple' AND position = 'iOS Developer';

UPDATE job_applications SET
    interview_date = '2024-12-22 15:30:00',
    tags = 'remote,fulltime,urgent'
WHERE company = 'Netflix' AND position = 'Backend Engineer';
