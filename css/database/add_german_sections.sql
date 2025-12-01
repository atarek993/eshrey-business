-- Add Course Sections for German Kickstart
-- This organizes the lessons into logical sections for better display

USE eshtery_academy;

-- Insert sections for German Kickstart course
INSERT INTO course_sections (course_id, section_name, section_order)
SELECT 
    c.id,
    'البداية الصحيحة',
    1
FROM courses c 
WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE section_name = section_name;

INSERT INTO course_sections (course_id, section_name, section_order)
SELECT 
    c.id,
    'الكلمات والقواعد الأساسية',
    2
FROM courses c 
WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE section_name = section_name;

INSERT INTO course_sections (course_id, section_name, section_order)
SELECT 
    c.id,
    'المحادثة والتطبيق العملي',
    3
FROM courses c 
WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE section_name = section_name;

-- Assign lessons to sections
-- Section 1: البداية الصحيحة (Lessons 0-1)
UPDATE course_content cc
JOIN courses c ON cc.course_id = c.id
JOIN course_sections cs ON cs.course_id = c.id AND cs.section_name = 'البداية الصحيحة'
SET cc.section_id = cs.id
WHERE c.course_id = 'german-kickstart' 
AND cc.lesson_order IN (0, 1);

-- Section 2: الكلمات والقواعد الأساسية (Lessons 2-4)
UPDATE course_content cc
JOIN courses c ON cc.course_id = c.id
JOIN course_sections cs ON cs.course_id = c.id AND cs.section_name = 'الكلمات والقواعد الأساسية'
SET cc.section_id = cs.id
WHERE c.course_id = 'german-kickstart' 
AND cc.lesson_order IN (2, 3, 4);

-- Section 3: المحادثة والتطبيق العملي (Lessons 5-7)
UPDATE course_content cc
JOIN courses c ON cc.course_id = c.id
JOIN course_sections cs ON cs.course_id = c.id AND cs.section_name = 'المحادثة والتطبيق العملي'
SET cc.section_id = cs.id
WHERE c.course_id = 'german-kickstart' 
AND cc.lesson_order IN (5, 6, 7);

-- Verify sections were created
SELECT 
    cs.section_name as 'Section',
    cs.section_order as 'Order',
    COUNT(cc.id) as 'Lessons'
FROM course_sections cs
JOIN courses c ON cs.course_id = c.id
LEFT JOIN course_content cc ON cc.section_id = cs.id
WHERE c.course_id = 'german-kickstart'
GROUP BY cs.id, cs.section_name, cs.section_order
ORDER BY cs.section_order;

SELECT 'German Kickstart sections added successfully!' as status;

