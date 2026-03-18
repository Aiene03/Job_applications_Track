-- Migration: Add interview_date and tags columns
-- Run this SQL if you have an existing database that's missing these columns

-- Add interview_date column if it doesn't exist
ALTER TABLE job_applications
ADD COLUMN IF NOT EXISTS interview_date DATETIME NULL AFTER applied_date;

-- Add tags column if it doesn't exist
ALTER TABLE job_applications
ADD COLUMN IF NOT EXISTS tags VARCHAR(500) NULL AFTER location;

-- If the above doesn't work (older MySQL versions), use these instead:
-- ALTER TABLE job_applications ADD COLUMN interview_date DATETIME NULL AFTER applied_date;
-- ALTER TABLE job_applications ADD COLUMN tags VARCHAR(500) NULL AFTER location;
