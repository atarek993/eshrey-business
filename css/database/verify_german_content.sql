-- Verify German Kickstart Course Content
-- Run this to check if all lessons are properly imported

USE eshtery_academy;

-- Check if course exists
SELECT '=== COURSE CHECK ===' as '';
SELECT 
    id,
    course_id,
    title,
    instructor,
    duration,
    lessons_count,
    price,
    rating,
    status
FROM courses 
WHERE course_id = 'german-kickstart';

-- Count total lessons
SELECT '=== LESSON COUNT ===' as '';
SELECT COUNT(*) as total_lessons
FROM course_content cc
JOIN courses c ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart';

-- Show all lessons with details
SELECT '=== ALL LESSONS ===' as '';
SELECT 
    cc.lesson_order as '#',
    cc.lesson_title as 'Lesson Title',
    cc.video_duration as 'Duration',
    CASE WHEN cc.is_welcome_video = 1 THEN '⭐' ELSE '' END as 'Welcome',
    CASE WHEN cc.is_preview = 1 THEN '🎁' ELSE '' END as 'Preview',
    cc.video_url as 'Video URL'
FROM course_content cc
JOIN courses c ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart'
ORDER BY cc.lesson_order;

-- Check welcome video
SELECT '=== WELCOME VIDEO CHECK ===' as '';
SELECT 
    lesson_title,
    video_duration,
    is_welcome_video,
    is_preview,
    lesson_order
FROM course_content cc
JOIN courses c ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart' AND cc.is_welcome_video = 1;

-- Check preview lessons
SELECT '=== PREVIEW LESSONS ===' as '';
SELECT 
    lesson_order,
    lesson_title,
    is_preview
FROM course_content cc
JOIN courses c ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart' AND cc.is_preview = 1
ORDER BY lesson_order;

-- Summary
SELECT '=== SUMMARY ===' as '';
SELECT 
    c.title as 'Course',
    COUNT(cc.id) as 'Total Lessons',
    SUM(CASE WHEN cc.is_welcome_video = 1 THEN 1 ELSE 0 END) as 'Welcome Videos',
    SUM(CASE WHEN cc.is_preview = 1 THEN 1 ELSE 0 END) as 'Preview Lessons'
FROM courses c
LEFT JOIN course_content cc ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart'
GROUP BY c.id;

SELECT 'Verification complete! Check the results above.' as status;

