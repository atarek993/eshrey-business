-- Migration: Add category column to courses table
-- Run this if you've already imported setup.sql before

USE eshtery_academy;

-- Add category column if it doesn't exist
ALTER TABLE courses 
ADD COLUMN IF NOT EXISTS category VARCHAR(100) AFTER language;

-- Update existing courses with categories
UPDATE courses SET category = 'تسويق' WHERE course_id = 'digital-marketing';
UPDATE courses SET category = 'إدارة' WHERE course_id = 'operations';
UPDATE courses SET category = 'مالية' WHERE course_id = 'finance';
UPDATE courses SET category = 'لغات' WHERE course_id = 'german-kickstart';

SELECT 'Category column added successfully!' as status;

