-- Eshtery Academy Database Setup
-- Create database
CREATE DATABASE IF NOT EXISTS eshtery_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshtery_academy;

-- Users/Students table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    description TEXT,
    long_description TEXT,
    image VARCHAR(255),
    instructor VARCHAR(100),
    instructor_bio TEXT,
    duration VARCHAR(50),
    lessons_count VARCHAR(50),
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2) NULL,
    rating DECIMAL(2,1) DEFAULT 0,
    reviews_count INT DEFAULT 0,
    students_count INT DEFAULT 0,
    level VARCHAR(50),
    language VARCHAR(50),
    category VARCHAR(100),
    what_you_learn TEXT,
    requirements TEXT,
    status ENUM('active', 'inactive', 'draft') DEFAULT 'active',
    featured BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_course_id (course_id),
    INDEX idx_status (status),
    INDEX idx_featured (featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Course sections
CREATE TABLE IF NOT EXISTS course_sections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    section_name VARCHAR(255) NOT NULL,
    section_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_course_id (course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Course content (videos/lessons)
CREATE TABLE IF NOT EXISTS course_content (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    section_id INT NULL,
    lesson_title VARCHAR(255) NOT NULL,
    lesson_order INT NOT NULL DEFAULT 0,
    video_url TEXT,
    video_duration VARCHAR(20),
    lesson_description TEXT,
    is_preview BOOLEAN DEFAULT 0,
    is_welcome_video BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES course_sections(id) ON DELETE SET NULL,
    INDEX idx_course_id (course_id),
    INDEX idx_section_id (section_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Enrollments/Purchases table
CREATE TABLE IF NOT EXISTS enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    transaction_id VARCHAR(100) UNIQUE NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'paymob',
    amount_paid DECIMAL(10,2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'EGP',
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    INDEX idx_user_id (user_id),
    INDEX idx_course_id (course_id),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payment transactions table
CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    enrollment_id INT NOT NULL,
    transaction_ref VARCHAR(100) UNIQUE NOT NULL,
    gateway VARCHAR(50) NOT NULL,
    gateway_order_id VARCHAR(100),
    gateway_response TEXT,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'EGP',
    status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    INDEX idx_enrollment_id (enrollment_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User progress tracking
CREATE TABLE IF NOT EXISTS user_progress (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed BOOLEAN DEFAULT 0,
    last_watched_position INT DEFAULT 0,
    completed_at TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES course_content(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (user_id, lesson_id),
    INDEX idx_user_course (user_id, course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Course reviews
CREATE TABLE IF NOT EXISTS course_reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (user_id, course_id),
    INDEX idx_course_id (course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO users (full_name, email, password, role, status) 
VALUES ('Admin', 'admin@eshterybusiness.com', '$2y$10$uDLGOMDm6ltgv7RXb3ZPg.yrnn26Hj0dWbmUmE9bVB3x5l6SdWgZi', 'admin', 'active')
ON DUPLICATE KEY UPDATE email = email;

-- Insert sample courses with full details
INSERT INTO courses (course_id, title, subtitle, description, image, instructor, instructor_bio, duration, lessons_count, price, rating, reviews_count, students_count, level, language, category, what_you_learn, requirements, status) 
VALUES 
('digital-marketing', 'التسويق الرقمي', 'استراتيجيات النمو عبر المنصات الرقمية', 
'تعلم استراتيجيات التسويق الرقمي الحديثة من خلال إعلانات فيسبوك وإنستجرام، تحليل البيانات، وقياس الأداء لتحقيق أهدافك التسويقية.', 
'images/uwQ7GXLmkH.jpg', 'أ. محمد أحمد', 'خبير تسويق رقمي بخبرة 10+ سنوات في السوق المصري والخليجي', 
'8 ساعات', '12 درس', 799.00, 4.7, 523, 2450, 'مبتدئ', 'العربية', 'تسويق',
'["بناء هوية رقمية متكاملة واختيار المنصات الأنسب لنشاطك","استراتيجية المحتوى وتسلسل الحملات المدفوعة (فيسبوك / إنستجرام)","تحليل الأداء باستخدام Meta Ads Manager وGoogle Analytics","خطط إعادة الاستهداف ورفع معدل التحويل","قوالب خطة تسويق شهري جاهزة للتعديل","تتبع النتائج والميزانية بشكل احترافي"]',
'["لا توجد متطلبات مسبقة","حساب على فيسبوك وإنستجرام","حاسوب أو موبايل متصل بالإنترنت"]',
'active'),

('german-kickstart', 'German Kickstart – Mini Course', 'تعلم الألمانية من الصفر في 90 دقيقة', 
'انطلاقة قوية لتعلم الألمانية في 90 دقيقة مع كلمات أساسية، قواعد ضرورية، جمل محادثة وخطة دراسة شهر كامل.', 
'images/german-kickstart.jpg', 'فريق إشترى للغات', 'فريق متخصص في تعليم اللغات الأجنبية بطرق عملية وسريعة', 
'90 دقيقة', '7 وحدات', 5.00, 4.9, 156, 890, 'مبتدئ', 'العربية', 'لغات',
'["50 كلمة ألمانية أساسية مع النطق الصحيح","10 قواعد ضرورية للمستوى A1","25 جملة محادثة للحياة اليومية","خطة دراسة 30 يوم للوصول إلى A1","أفضل 20 وظيفة بالألماني + الرواتب","نصائح مقابلات ألمانية جاهزة"]',
'["لا توجد خبرة سابقة مطلوبة","الرغبة في التعلم والممارسة اليومية","30 دقيقة يومياً للمذاكرة"]',
'active')

ON DUPLICATE KEY UPDATE course_id = course_id;

-- Insert course content for German Kickstart course
INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'مرحباً بك في German Kickstart', 'https://cdn.coverr.co/videos/coverr-language-learning-4321/1080p.mp4', '05:30', 
'مرحباً بك في دورة German Kickstart! في هذا الفيديو الترحيبي، سنعطيك نظرة شاملة على ما ستتعلمه خلال 90 دقيقة، وكيف ستساعدك هذه الدورة على بناء أساس قوي في اللغة الألمانية.', 
0, 1, 1
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'Kickstart Mindset - لماذا الألمانية؟', 'https://cdn.coverr.co/videos/coverr-business-meeting-9070/1080p.mp4', '08:15',
'تعرف على أهمية اللغة الألمانية في سوق العمل، فرص الرواتب في مصر والخليج، والمسارات المهنية المتاحة للناطقين بالألمانية.',
1, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'الحروف الألمانية والنطق الصحيح', 'https://cdn.coverr.co/videos/coverr-team-meeting-8472/1080p.mp4', '12:20',
'تعلم جميع الحروف الألمانية ونطقها الصحيح، مع التركيز على الأصوات الخاصة مثل Ä, Ö, Ü, ß. تمارين نطق عملية مع أمثلة.',
2, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, '50 كلمة ألمانية أساسية', 'https://cdn.coverr.co/videos/coverr-working-late-6874/1080p.mp4', '15:45',
'أهم 50 كلمة ألمانية للاستخدام اليومي مع النطق الصحيح. تشمل: التحيات، الأرقام، الألوان، الأيام، العائلة، والكلمات الأساسية للمحادثة.',
3, 1, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, '10 قواعد نحوية ضرورية', 'https://cdn.coverr.co/videos/coverr-language-learning-4321/1080p.mp4', '18:30',
'القواعد الأساسية للمستوى A1: الضمائر الشخصية، تصريف الأفعال المنتظمة، أدوات التعريف والتنكير، تركيب الجملة البسيطة، النفي، والسؤال.',
4, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, '25 جملة محادثة يومية', 'https://cdn.coverr.co/videos/coverr-business-meeting-9070/1080p.mp4', '14:10',
'جمل جاهزة للاستخدام في المواقف اليومية: التعريف بالنفس، طلب المساعدة، في المطعم، في المتجر، السؤال عن الطريق، والمحادثات القصيرة.',
5, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'خطة 30 يوم للوصول إلى A1', 'https://cdn.coverr.co/videos/coverr-team-meeting-8472/1080p.mp4', '10:25',
'خطة دراسية مفصلة لمدة 30 يومًا: ماذا تدرس كل أسبوع، التمارين المطلوبة، المصادر المجانية، وكيفية قياس تقدمك. جدول زمني واقعي وقابل للتنفيذ.',
6, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

INSERT INTO course_content (course_id, lesson_title, video_url, video_duration, lesson_description, lesson_order, is_preview, is_welcome_video)
SELECT c.id, 'Bonus: أفضل 20 وظيفة بالألماني', 'https://cdn.coverr.co/videos/coverr-working-late-6874/1080p.mp4', '09:50',
'دليل شامل لأفضل الوظائف المتاحة للناطقين بالألمانية في مصر والخليج، مع تفاصيل الرواتب المتوقعة، المتطلبات، ونصائح للتقديم والمقابلات.',
7, 0, 0
FROM courses c WHERE c.course_id = 'german-kickstart'
ON DUPLICATE KEY UPDATE lesson_title = lesson_title;

