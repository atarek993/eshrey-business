-- Update German Kickstart Course with What You'll Learn and Requirements
USE eshtery_academy;

-- Update German Kickstart with complete details
UPDATE courses 
SET 
    what_you_learn = '["50 كلمة ألمانية أساسية مع النطق الصحيح","10 قواعد ضرورية للمستوى A1","25 جملة محادثة للحياة اليومية","خطة دراسة 30 يوم للوصول إلى A1","أفضل 20 وظيفة بالألماني + الرواتب","نصائح مقابلات ألمانية جاهزة"]',
    requirements = '["لا توجد خبرة سابقة مطلوبة","الرغبة في التعلم والممارسة اليومية","30 دقيقة يومياً للمذاكرة"]'
WHERE course_id = 'german-kickstart';

-- Also update the Digital Marketing course if needed
UPDATE courses 
SET 
    what_you_learn = '["بناء هوية رقمية متكاملة واختيار المنصات الأنسب لنشاطك","استراتيجية المحتوى وتسلسل الحملات المدفوعة (فيسبوك / إنستجرام)","تحليل الأداء باستخدام Meta Ads Manager وGoogle Analytics","خطط إعادة الاستهداف ورفع معدل التحويل","قوالب خطة تسويق شهري جاهزة للتعديل","تتبع النتائج والميزانية بشكل احترافي"]',
    requirements = '["لا توجد متطلبات مسبقة","حساب على فيسبوك وإنستجرام","حاسوب أو موبايل متصل بالإنترنت"]'
WHERE course_id = 'digital-marketing';

-- Verify the update
SELECT 
    course_id,
    title,
    what_you_learn,
    requirements
FROM courses 
WHERE course_id IN ('german-kickstart', 'digital-marketing');

SELECT 'Course details updated successfully!' as status;

