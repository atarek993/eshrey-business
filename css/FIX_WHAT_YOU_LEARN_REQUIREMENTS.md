# 🔧 Fix "What You'll Learn" and "Requirements" Sections

## 🔍 Problem

The "What You'll Learn" (ماذا ستتعلم) and "Requirements" (المتطلبات) sections are showing empty on the course details page because the data in the database is NULL or not in the correct JSON format.

---

## ✅ Solution

Run this SQL script to populate the data for all courses:

### **Step 1: Run the Update Script**

```bash
mysql -u root -p eshtery_academy < database/update_german_details.sql
```

**Or via phpMyAdmin:**
1. Open phpMyAdmin
2. Select `eshtery_academy` database
3. Go to SQL tab
4. Paste the SQL below
5. Click "Go"

### **Step 2: SQL to Run**

```sql
USE eshtery_academy;

-- Update German Kickstart with complete details
UPDATE courses 
SET 
    what_you_learn = '["50 كلمة ألمانية أساسية مع النطق الصحيح","10 قواعد ضرورية للمستوى A1","25 جملة محادثة للحياة اليومية","خطة دراسة 30 يوم للوصول إلى A1","أفضل 20 وظيفة بالألماني + الرواتب","نصائح مقابلات ألمانية جاهزة"]',
    requirements = '["لا توجد خبرة سابقة مطلوبة","الرغبة في التعلم والممارسة اليومية","30 دقيقة يومياً للمذاكرة"]'
WHERE course_id = 'german-kickstart';

-- Update Digital Marketing course
UPDATE courses 
SET 
    what_you_learn = '["بناء هوية رقمية متكاملة واختيار المنصات الأنسب لنشاطك","استراتيجية المحتوى وتسلسل الحملات المدفوعة (فيسبوك / إنستجرام)","تحليل الأداء باستخدام Meta Ads Manager وGoogle Analytics","خطط إعادة الاستهداف ورفع معدل التحويل","قوالب خطة تسويق شهري جاهزة للتعديل","تتبع النتائج والميزانية بشكل احترافي"]',
    requirements = '["لا توجد متطلبات مسبقة","حساب على فيسبوك وإنستجرام","حاسوب أو موبايل متصل بالإنترنت"]'
WHERE course_id = 'digital-marketing';
```

---

## 📊 What Will Display

### **For German Kickstart Course:**

#### **ماذا ستتعلم (What You'll Learn):**
```
✅ 50 كلمة ألمانية أساسية مع النطق الصحيح
✅ 10 قواعد ضرورية للمستوى A1
✅ 25 جملة محادثة للحياة اليومية
✅ خطة دراسة 30 يوم للوصول إلى A1
✅ أفضل 20 وظيفة بالألماني + الرواتب
✅ نصائح مقابلات ألمانية جاهزة
```

#### **المتطلبات (Requirements):**
```
• لا توجد خبرة سابقة مطلوبة
• الرغبة في التعلم والممارسة اليومية
• 30 دقيقة يومياً للمذاكرة
```

---

### **For Digital Marketing Course:**

#### **ماذا ستتعلم (What You'll Learn):**
```
✅ بناء هوية رقمية متكاملة واختيار المنصات الأنسب لنشاطك
✅ استراتيجية المحتوى وتسلسل الحملات المدفوعة (فيسبوك / إنستجرام)
✅ تحليل الأداء باستخدام Meta Ads Manager وGoogle Analytics
✅ خطط إعادة الاستهداف ورفع معدل التحويل
✅ قوالب خطة تسويق شهري جاهزة للتعديل
✅ تتبع النتائج والميزانية بشكل احترافي
```

#### **المتطلبات (Requirements):**
```
• لا توجد متطلبات مسبقة
• حساب على فيسبوك وإنستجرام
• حاسوب أو موبايل متصل بالإنترنت
```

---

## 🎯 How to Add for Other Courses

### **Method 1: Via Admin Panel** (Easiest)

1. Go to: `http://localhost:8000/admin/courses.php`
2. Click "تعديل" (Edit) next to any course
3. Scroll to **"ماذا ستتعلم (What You'll Learn)"** section
4. Click "إضافة نقطة جديدة" to add items
5. Fill in each learning point
6. Scroll to **"المتطلبات (Requirements)"** section
7. Click "إضافة متطلب جديد" to add requirements
8. Fill in each requirement
9. Click "حفظ التغييرات" (Save Changes)

---

### **Method 2: Via SQL** (For Bulk Updates)

```sql
UPDATE courses 
SET 
    what_you_learn = '["Item 1","Item 2","Item 3"]',
    requirements = '["Requirement 1","Requirement 2"]'
WHERE course_id = 'your-course-id';
```

**Important Notes:**
- Use JSON array format: `["item1","item2","item3"]`
- Escape quotes properly
- Use Arabic text directly (UTF-8)
- Each item in separate quotes, separated by commas

---

## 🧪 Verify the Update

### **Check in Database:**

```sql
USE eshtery_academy;

SELECT 
    course_id,
    title,
    JSON_LENGTH(what_you_learn) as learn_items_count,
    JSON_LENGTH(requirements) as requirements_count
FROM courses;
```

**Expected Output:**
```
| course_id         | title                              | learn_items | requirements |
|-------------------|------------------------------------|-------------|--------------|
| german-kickstart  | German Kickstart – Mini Course     | 6           | 3            |
| digital-marketing | التسويق الرقمي                     | 6           | 3            |
```

---

### **Check on Website:**

1. Go to: `http://localhost:8000/courses.php`
2. Click "التفاصيل الكاملة" on German Kickstart
3. Scroll down to "ماذا ستتعلم"
4. You should see **6 items** with checkmarks ✅
5. Scroll to "المتطلبات"
6. You should see **3 requirements** with bullets •

---

## 🔧 Code Changes Made

### **Updated `course-details.php`:**

Added fallback messages when data is empty:

```php
<!-- What You'll Learn -->
<div class="content-card">
  <h2>ماذا ستتعلم</h2>
  <?php if (!empty($course['what_you_learn'])): ?>
    <ul class="learn-list">
      <?php foreach ($course['what_you_learn'] as $item): ?>
        <li><?php echo htmlspecialchars($item); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p style="color: #999; text-align: center; padding: 20px;">
      لم يتم إضافة محتوى "ماذا ستتعلم" بعد. يرجى تحديث الدورة من لوحة التحكم.
    </p>
  <?php endif; ?>
</div>

<!-- Requirements -->
<div class="content-card">
  <h2>المتطلبات</h2>
  <?php if (!empty($course['requirements'])): ?>
    <ul class="requirements-list">
      <?php foreach ($course['requirements'] as $req): ?>
        <li><?php echo htmlspecialchars($req); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p style="color: #999; text-align: center; padding: 20px;">
      لم يتم إضافة المتطلبات بعد. يرجى تحديث الدورة من لوحة التحكم.
    </p>
  <?php endif; ?>
</div>
```

**Benefits:**
- Shows helpful message if data is missing
- Doesn't break the page
- Guides admins to update via dashboard

---

## 🐛 Troubleshooting

### **Problem: Items Still Not Showing**

**Solution 1:** Check if data is valid JSON
```sql
SELECT 
    course_id,
    what_you_learn,
    JSON_VALID(what_you_learn) as is_valid_json
FROM courses 
WHERE course_id = 'german-kickstart';
```

**If `is_valid_json = 0`**, the JSON is invalid. Fix it:
```sql
UPDATE courses 
SET what_you_learn = '["Item 1","Item 2"]'
WHERE course_id = 'german-kickstart';
```

---

### **Problem: Shows "لم يتم إضافة محتوى"**

This means the database field is NULL or empty.

**Solution:** Run the update SQL script above or edit via admin panel.

---

### **Problem: Shows PHP Error**

**Check:**
```php
// In course-details.php around line 100-110
var_dump($course['what_you_learn']); // Should show array
var_dump($course['requirements']);   // Should show array
```

**If showing string instead of array:**
The JSON decoding failed. Check `course-details.php` lines 100-110:
```php
if (!empty($course['what_you_learn']) && is_string($course['what_you_learn'])) {
    $course['what_you_learn'] = json_decode($course['what_you_learn'], true) ?: [];
}
```

---

## 📝 JSON Format Rules

### **Correct Format:**
```json
["Item 1","Item 2","Item 3"]
```

### **Incorrect Formats:**
```json
// ❌ Missing outer brackets
"Item 1","Item 2"

// ❌ Single quotes instead of double
['Item 1','Item 2']

// ❌ Not escaped properly
["Item with "quotes" inside"]

// ✅ Correct escaping
["Item with \"quotes\" inside"]
```

---

## 📋 Complete SQL for All Courses

```sql
USE eshtery_academy;

-- German Kickstart
UPDATE courses 
SET 
    what_you_learn = '["50 كلمة ألمانية أساسية مع النطق الصحيح","10 قواعد ضرورية للمستوى A1","25 جملة محادثة للحياة اليومية","خطة دراسة 30 يوم للوصول إلى A1","أفضل 20 وظيفة بالألماني + الرواتب","نصائح مقابلات ألمانية جاهزة"]',
    requirements = '["لا توجد خبرة سابقة مطلوبة","الرغبة في التعلم والممارسة اليومية","30 دقيقة يومياً للمذاكرة"]'
WHERE course_id = 'german-kickstart';

-- Digital Marketing
UPDATE courses 
SET 
    what_you_learn = '["بناء هوية رقمية متكاملة واختيار المنصات الأنسب لنشاطك","استراتيجية المحتوى وتسلسل الحملات المدفوعة (فيسبوك / إنستجرام)","تحليل الأداء باستخدام Meta Ads Manager وGoogle Analytics","خطط إعادة الاستهداف ورفع معدل التحويل","قوالب خطة تسويق شهري جاهزة للتعديل","تتبع النتائج والميزانية بشكل احترافي"]',
    requirements = '["لا توجد متطلبات مسبقة","حساب على فيسبوك وإنستجرام","حاسوب أو موبايل متصل بالإنترنت"]'
WHERE course_id = 'digital-marketing';

-- Verify
SELECT course_id, title, what_you_learn, requirements FROM courses;
```

---

## 📁 Files Created/Updated

1. ✅ `database/update_german_details.sql` - SQL script to populate data
2. ✅ `database/check_german_data.sql` - SQL to verify data
3. ✅ `course-details.php` - Added fallback messages
4. ✅ `FIX_WHAT_YOU_LEARN_REQUIREMENTS.md` - This documentation

---

## ✅ Quick Start

**Just run this one command:**

```bash
mysql -u root -p eshtery_academy < database/update_german_details.sql
```

Then refresh your course details page!

---

**Last Updated**: November 18, 2025  
**Status**: ✅ Ready to Apply

