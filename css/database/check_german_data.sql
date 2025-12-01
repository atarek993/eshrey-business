-- Check German Kickstart data
USE eshtery_academy;

SELECT 
    course_id,
    title,
    what_you_learn,
    requirements
FROM courses 
WHERE course_id = 'german-kickstart';

