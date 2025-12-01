-- Add German Kickstart Course Content
-- Run this to add all lessons for the German Kickstart course

USE eshtery_academy;

-- Lesson 0: Welcome Video (Preview + Welcome)
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'مرحباً بك في German Kickstart', 'https://cdn.coverr.co/videos/coverr-language-learning-4321/1080p.mp4', '05:30', 
'مرحباً بك في دورة German Kickstart! في هذا الفيديو الترحيبي، سنعطيك نظرة شاملة على ما ستتعلمه خلال 90 دقيقة، وكيف ستساعدك هذه الدورة على بناء أساس قوي في اللغة الألمانية.', 
0, 1, 1
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Lesson 1: Kickstart Mindset
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'Kickstart Mindset - لماذا الألمانية؟', 'https://cdn.coverr.co/videos/coverr-business-meeting-9070/1080p.mp4', '08:15',
'تعرف على أهمية اللغة الألمانية في سوق العمل، فرص الرواتب في مصر والخليج، والمسارات المهنية المتاحة للناطقين بالألمانية.',
1, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Lesson 2: German Letters and Pronunciation
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'الحروف الألمانية والنطق الصحيح', 'https://cdn.coverr.co/videos/coverr-team-meeting-8472/1080p.mp4', '12:20',
'تعلم جميع الحروف الألمانية ونطقها الصحيح، مع التركيز على الأصوات الخاصة مثل Ä, Ö, Ü, ß. تمارين نطق عملية مع أمثلة.',
2, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Lesson 3: 50 Essential Words (Preview)
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, '50 كلمة ألمانية أساسية', 'https://cdn.coverr.co/videos/coverr-working-late-6874/1080p.mp4', '15:45',
'أهم 50 كلمة ألمانية للاستخدام اليومي مع النطق الصحيح. تشمل: التحيات، الأرقام، الألوان، الأيام، العائلة، والكلمات الأساسية للمحادثة.',
3, 1, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Lesson 4: 10 Grammar Rules
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, '10 قواعد نحوية ضرورية', 'https://cdn.coverr.co/videos/coverr-language-learning-4321/1080p.mp4', '18:30',
'القواعد الأساسية للمستوى A1: الضمائر الشخصية، تصريف الأفعال المنتظمة، أدوات التعريف والتنكير، تركيب الجملة البسيطة، النفي، والسؤال.',
4, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Lesson 5: 25 Daily Phrases
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, '25 جملة محادثة يومية', 'https://cdn.coverr.co/videos/coverr-business-meeting-9070/1080p.mp4', '14:10',
'جمل جاهزة للاستخدام في المواقف اليومية: التعريف بالنفس، طلب المساعدة، في المطعم، في المتجر، السؤال عن الطريق، والمحادثات القصيرة.',
5, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Lesson 6: 30-Day Study Plan
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'خطة 30 يوم للوصول إلى A1', 'https://cdn.coverr.co/videos/coverr-team-meeting-8472/1080p.mp4', '10:25',
'خطة دراسية مفصلة لمدة 30 يومًا: ماذا تدرس كل أسبوع، التمارين المطلوبة، المصادر المجانية، وكيفية قياس تقدمك. جدول زمني واقعي وقابل للتنفيذ.',
6, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Lesson 7: Bonus - Top 20 Jobs
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'Bonus: أفضل 20 وظيفة بالألماني', 'https://cdn.coverr.co/videos/coverr-working-late-6874/1080p.mp4', '09:50',
'دليل شامل لأفضل الوظائف المتاحة للناطقين بالألمانية في مصر والخليج، مع تفاصيل الرواتب المتوقعة، المتطلبات، ونصائح للتقديم والمقابلات.',
7, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

-- Verify the content was added
SELECT 
    cc.lesson_order,
    cc.lesson_title,
    cc.video_duration,
    cc.is_preview,
    cc.is_welcome_video
FROM course_content cc
JOIN courses c ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart'
ORDER BY cc.lesson_order;

SELECT 'German Kickstart content added successfully!' as status;

