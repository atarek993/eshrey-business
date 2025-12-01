# 📚 دليل إعداد نظام الدفع والأكاديمية - Eshtery Business Academy

## نظرة عامة

تم بناء نظام متكامل للدفع الإلكتروني وإدارة الدورات التدريبية لأكاديمية إشترى باستخدام:
- **قاعدة البيانات**: MySQL
- **بوابة الدفع**: Paymob (فيزا/ماستركارد)
- **الأمان**: HMAC Verification, Password Hashing, SSL
- **المميزات**: تسجيل المستخدمين، شراء الدورات، متابعة التقدم، لوحة تحكم الإدارة

---

## 📋 المتطلبات الأساسية

- **PHP**: 7.4 أو أحدث
- **MySQL**: 5.7 أو أحدث
- **Composer**: (اختياري) لإدارة الحزم
- **حساب Paymob**: للحصول على API Keys

---

## 🚀 خطوات التثبيت

### 1️⃣ إعداد قاعدة البيانات

#### الطريقة الأولى: phpMyAdmin
1. افتح phpMyAdmin من متصفحك
2. أنشئ قاعدة بيانات جديدة باسم `eshtery_academy`
3. اختر قاعدة البيانات
4. اضغط على تبويب **"Import"**
5. اختر ملف `database/setup.sql`
6. اضغط **"Go"**

#### الطريقة الثانية: سطر الأوامر
```bash
# قم بتسجيل الدخول إلى MySQL
mysql -u root -p

# أنشئ قاعدة البيانات
CREATE DATABASE eshtery_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# استخدم قاعدة البيانات
USE eshtery_academy;

# استورد الملف
SOURCE database/setup.sql;

# أو من خارج MySQL
mysql -u root -p eshtery_academy < database/setup.sql
```

### 2️⃣ إعدادات قاعدة البيانات

افتح ملف `config/database.php` وقم بتحديث البيانات:

```php
return [
    'DB_HOST' => 'localhost',        // عنوان السيرفر
    'DB_NAME' => 'eshtery_academy',  // اسم قاعدة البيانات
    'DB_USER' => 'root',             // اسم المستخدم
    'DB_PASS' => '',                 // كلمة المرور
];
```

### 3️⃣ إعدادات Paymob Payment Gateway

#### أ. احصل على API Keys من Paymob

1. سجل حساب على [https://paymob.com](https://paymob.com)
2. من لوحة التحكم، انتقل إلى **Settings → Account Info**
3. احصل على:
   - **API Key**
   - **Integration ID** (للدفع بالبطاقات)
   - **iFrame ID** (للدفع عبر iFrame)
   - **HMAC Secret** (للتحقق من صحة المعاملات)

#### ب. تحديث ملف الإعدادات

افتح `config/payment.php` وضع بياناتك:

```php
return [
    'paymob' => [
        'api_key' => 'YOUR_API_KEY_HERE',
        'integration_id' => 'YOUR_INTEGRATION_ID',
        'iframe_id' => 'YOUR_IFRAME_ID',
        'hmac_secret' => 'YOUR_HMAC_SECRET',
        'currency' => 'EGP',
    ]
];
```

#### ج. إعداد Callback URL في Paymob

في لوحة تحكم Paymob:
1. اذهب إلى **Settings → Payment Integrations**
2. اختر Integration الخاص بك
3. في خانة **Transaction Processed Callback**، ضع:
   ```
   http://yourwebsite.com/payment_callback.php
   ```
4. في خانة **Transaction Response Callback**، ضع نفس الرابط

---

## 👤 الحسابات الافتراضية

### حساب المدير (Admin)
- **البريد**: `admin@eshterybusiness.com`
- **كلمة المرور**: `admin123`

### حساب طالب تجريبي
- **البريد**: `student@test.com`
- **كلمة المرور**: `test123`

**⚠️ مهم:** غيّر كلمة المرور الافتراضية للمدير فوراً بعد الإعداد!

---

## 📁 هيكل الملفات

```
css/
├── admin/                      # لوحة تحكم الإدارة
│   ├── index.php              # الصفحة الرئيسية للوحة التحكم
│   ├── courses.php            # إدارة الدورات
│   └── course_edit.php        # تعديل/إضافة دورة
├── auth/                       # نظام تسجيل الدخول
│   ├── login.php              # صفحة تسجيل الدخول
│   ├── register.php           # صفحة التسجيل
│   └── logout.php             # تسجيل الخروج
├── config/                     # ملفات الإعدادات
│   ├── database.php           # إعدادات قاعدة البيانات
│   └── payment.php            # إعدادات بوابة الدفع
├── includes/                   # الملفات المساعدة
│   ├── db.php                 # الاتصال بقاعدة البيانات
│   ├── functions.php          # الدوال المساعدة
│   └── PaymobPayment.php      # كلاس Paymob
├── database/                   # قاعدة البيانات
│   └── setup.sql              # ملف إنشاء الجداول
├── courses.php                 # صفحة عرض الدورات
├── course-details.php          # تفاصيل الدورة
├── course.php                  # صفحة مشاهدة الدورة
├── checkout.php                # صفحة الدفع
├── process_payment.php         # معالجة الدفع
├── payment_callback.php        # استقبال نتيجة الدفع
├── payment_success.php         # صفحة النجاح
└── payment_failed.php          # صفحة الفشل
```

---

## 🔒 الأمان والحماية

### ميزات الأمان المطبقة:
1. **Password Hashing**: باستخدام `password_hash()` و `password_verify()`
2. **HMAC Verification**: التحقق من صحة المعاملات من Paymob
3. **Prepared Statements**: منع SQL Injection
4. **Session Security**: إدارة آمنة للجلسات
5. **Input Sanitization**: تنظيف المدخلات

### توصيات إضافية:
- استخدم **SSL Certificate (HTTPS)** للموقع
- قم بتفعيل **CSRF Protection**
- احتفظ بنسخ احتياطية دورية من قاعدة البيانات
- لا تشارك API Keys مع أحد

---

## 🎯 كيفية الاستخدام

### للطالب:
1. التسجيل من صفحة `auth/register.php`
2. تسجيل الدخول من `auth/login.php`
3. تصفح الدورات من `courses.php`
4. الضغط على "اشترك الآن" لأي دورة
5. إتمام عملية الدفع
6. بعد نجاح الدفع، الوصول للدورة من `course.php`

### للمدير:
1. تسجيل الدخول بحساب الأدمن
2. الدخول إلى `admin/index.php`
3. إدارة الدورات، الطلاب، والمعاملات المالية
4. إضافة دورات جديدة من `admin/course_edit.php`

---

## 🗄️ جداول قاعدة البيانات

### 1. users
معلومات المستخدمين (طلاب ومدراء)

### 2. courses
بيانات الدورات التدريبية

### 3. course_content
محتوى الدروس والفيديوهات

### 4. enrollments
تسجيل الطلاب في الدورات

### 5. transactions
المعاملات المالية

### 6. user_progress
تتبع تقدم الطلاب

### 7. reviews
تقييمات الطلاب للدورات

### 8. activity_logs
سجل الأنشطة

---

## 🧪 اختبار النظام

### اختبار الدفع (Test Mode):
يمكنك استخدام بطاقات الاختبار من Paymob:

**بطاقة نجاح:**
```
Card Number: 4987654321098769
CVV: 123
Expiry: أي تاريخ مستقبلي
```

**بطاقة فشل:**
```
Card Number: 2223000000000007
CVV: 123
Expiry: أي تاريخ مستقبلي
```

---

## 📞 الدعم الفني

### مشاكل شائعة وحلولها:

#### ❌ خطأ في الاتصال بقاعدة البيانات
```
SQLSTATE[HY000] [1045] Access denied
```
**الحل:** تأكد من بيانات الدخول في `config/database.php`

#### ❌ خطأ في Paymob API
```
401 Unauthorized
```
**الحل:** تحقق من صحة API Key في `config/payment.php`

#### ❌ Callback لا يعمل
**الحل:** تأكد من:
- إعداد Callback URL في Paymob بشكل صحيح
- الموقع يعمل على HTTPS (مطلوب من Paymob)
- ملف `payment_callback.php` يمكن الوصول إليه

---

## 🎨 التخصيص

### تغيير الألوان:
الألوان الرئيسية موجودة في `css/style.css` و `css/academy.css`:
- اللون الأساسي: `#235560`
- اللون الثانوي: `#2d6e7c`
- لون الخلفية: `#f5f4ec`

### إضافة طرق دفع أخرى:
يمكنك توسيع كلاس `PaymobPayment.php` لدعم:
- المحافظ الإلكترونية (Fawry, Vodafone Cash, etc.)
- التحويل البنكي
- الدفع عند الاستلام (للمنتجات)

---

## 📈 التطوير المستقبلي

### ميزات مقترحة:
- [ ] نظام شهادات إتمام الدورات
- [ ] نظام الأسئلة والاختبارات
- [ ] منتدى نقاش لكل دورة
- [ ] تطبيق موبايل
- [ ] نظام الكوبونات والخصومات
- [ ] تقارير مالية متقدمة
- [ ] دعم اللغة الإنجليزية
- [ ] Zoom/Meet Integration للدورات المباشرة

---

## 📝 ترخيص

هذا المشروع مطور خصيصاً لـ **Eshtery Business Academy**

© 2025 Eshtery Business. All rights reserved.

---

## ⚡ نصائح الأداء

1. **Cache**: استخدم Redis أو Memcached لتحسين الأداء
2. **CDN**: استخدم CDN لاستضافة الصور والفيديوهات
3. **Database Indexes**: الجداول مُجهزة بـ Indexes مناسبة
4. **Video Hosting**: استخدم خدمة مثل Vimeo أو Bunny.net للفيديوهات

---

## 📧 معلومات الاتصال

- **Email**: support@eshterybusiness.com
- **Phone**: +20 106 333 9726
- **WhatsApp**: https://wa.me/201063339726
- **Address**: 12 Street 161, Maadi, Cairo

---

**تم التطوير بواسطة Claude AI 🤖**

*آخر تحديث: فبراير 2025*

