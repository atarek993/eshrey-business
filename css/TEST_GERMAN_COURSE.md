# 🧪 Testing German Kickstart Course Content

## ✅ Changes Made

The `course.php` file has been updated to properly load lessons from the database instead of using hardcoded data.

### Key Updates:

1. **Separated Welcome Video from Regular Lessons**
   - The code now distinguishes between `is_welcome_video = 1` lessons and regular lessons
   - Welcome video is stored in `$welcomeVideo` variable
   - Regular lessons are stored in `$lessons` array

2. **Dynamic Video Player Loading**
   - Video player now loads the welcome video first if available
   - Falls back to first regular lesson if no welcome video exists
   - Uses database fields: `video_url`, `lesson_title`, `lesson_description`

3. **Dynamic Playlist Display**
   - Welcome video displays first with star icon ⭐
   - Regular lessons numbered 1, 2, 3, etc.
   - Preview lessons show green "معاينة" badge
   - All data comes from `course_content` table

---

## 🔍 How to Test

### Step 1: Verify Database Import
```bash
# Open phpMyAdmin or MySQL command line
mysql -u root -p eshtery_academy

# Check if German course exists
SELECT course_id, title, lessons_count FROM courses WHERE course_id = 'german-kickstart';

# Check if content exists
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
```

**Expected Results:**
- 1 course found with `course_id = 'german-kickstart'`
- 8 lessons found (orders 0-7)
- Lesson 0 has `is_welcome_video = 1`
- Lessons 0 and 3 have `is_preview = 1`

---

### Step 2: View Course Page

1. **Start PHP Server** (if not running):
```bash
cd F:\Work\eshrey-business\css
php -S localhost:8000
```

2. **Open Browser**:
```
http://localhost:8000/course.php?id=german-kickstart
```

3. **Check for Issues**:
- [ ] Page loads without errors
- [ ] Welcome video displays in player
- [ ] Welcome video title shows: "مرحباً بك في German Kickstart"
- [ ] Playlist shows 8 total lessons
- [ ] Welcome video has star icon ⭐
- [ ] Lesson 3 "50 كلمة ألمانية أساسية" has green "معاينة" badge
- [ ] All lesson durations display correctly
- [ ] Clicking any lesson loads its video

---

### Step 3: Test Video Playback

1. **Click Welcome Video** (Lesson 0):
   - Video should load in player
   - Title should update
   - Description should update

2. **Click Regular Lesson** (e.g., Lesson 1):
   - Video should change
   - Title should change to "Kickstart Mindset - لماذا الألمانية؟"
   - Active highlight should move to clicked lesson

3. **Click Preview Lesson** (Lesson 3):
   - Video should load
   - Green "معاينة" badge should be visible

---

### Step 4: Check Admin Panel

1. **Login as Admin**:
```
http://localhost:8000/auth/login.php
Email: admin@eshterybusiness.com
Password: admin123
```

2. **Go to Content Management**:
```
http://localhost:8000/admin/content.php
```

3. **Select German Kickstart**:
   - Dropdown should show "German Kickstart – Mini Course"
   - Click "عرض الدروس"

4. **Verify All 8 Lessons Display**:
   - [ ] Lesson 0: مرحباً بك في German Kickstart (Welcome + Preview)
   - [ ] Lesson 1: Kickstart Mindset - لماذا الألمانية؟
   - [ ] Lesson 2: الحروف الألمانية والنطق الصحيح
   - [ ] Lesson 3: 50 كلمة ألمانية أساسية (Preview)
   - [ ] Lesson 4: 10 قواعد نحوية ضرورية
   - [ ] Lesson 5: 25 جملة محادثة يومية
   - [ ] Lesson 6: خطة 30 يوم للوصول إلى A1
   - [ ] Lesson 7: Bonus: أفضل 20 وظيفة بالألماني

---

## 🐛 Troubleshooting

### Problem: Page shows "لا يوجد محتوى متاح لهذه الدورة حالياً"

**Solution:**
1. Content not imported. Run:
```bash
mysql -u root -p eshtery_academy < database/add_german_content.sql
```

2. Or via phpMyAdmin:
   - Select `eshtery_academy` database
   - Go to SQL tab
   - Paste contents of `add_german_content.sql`
   - Click "Go"

---

### Problem: Videos don't play

**Possible Causes:**
1. Video URLs are placeholder links (Coverr.co)
2. Internet connection required for external videos
3. Browser doesn't support video format

**Solution:**
- These are demo videos from Coverr.co
- Replace with your own videos by:
  1. Uploading videos to hosting service
  2. Go to `admin/content.php`
  3. Edit each lesson
  4. Update "رابط الفيديو" field
  5. Save

---

### Problem: Welcome video doesn't load first

**Check:**
```sql
SELECT is_welcome_video, lesson_order 
FROM course_content cc
JOIN courses c ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart' AND cc.lesson_title LIKE '%مرحباً%';
```

**Should Return:**
- `is_welcome_video = 1`
- `lesson_order = 0`

**If Not:**
```sql
UPDATE course_content cc
JOIN courses c ON cc.course_id = c.id
SET cc.is_welcome_video = 1, cc.lesson_order = 0
WHERE c.course_id = 'german-kickstart' AND cc.lesson_title LIKE '%مرحباً%';
```

---

### Problem: Preview badges not showing

**Check:**
```sql
SELECT lesson_title, is_preview
FROM course_content cc
JOIN courses c ON cc.course_id = c.id
WHERE c.course_id = 'german-kickstart';
```

**Expected Preview Lessons:**
- Lesson 0: مرحباً بك في German Kickstart (`is_preview = 1`)
- Lesson 3: 50 كلمة ألمانية أساسية (`is_preview = 1`)

**If Missing:**
```sql
-- Set lesson 0 as preview
UPDATE course_content cc
JOIN courses c ON cc.course_id = c.id
SET cc.is_preview = 1
WHERE c.course_id = 'german-kickstart' AND cc.lesson_order = 0;

-- Set lesson 3 as preview
UPDATE course_content cc
JOIN courses c ON cc.course_id = c.id
SET cc.is_preview = 1
WHERE c.course_id = 'german-kickstart' AND cc.lesson_order = 3;
```

---

## 📊 Expected Output

### Course Page Should Show:

```
┌─────────────────────────────────────────┐
│  🎥 Video Player                        │
│  (Playing: مرحباً بك في German Kickstart)│
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│  قائمة الدروس                           │
├─────────────────────────────────────────┤
│  ⭐ مرحباً بك في German Kickstart       │ [ACTIVE]
│     05:30                               │
├─────────────────────────────────────────┤
│  1. Kickstart Mindset - لماذا الألمانية؟│
│     08:15                               │
├─────────────────────────────────────────┤
│  2. الحروف الألمانية والنطق الصحيح      │
│     12:20                               │
├─────────────────────────────────────────┤
│  3. 50 كلمة ألمانية أساسية [معاينة]    │
│     15:45                               │
├─────────────────────────────────────────┤
│  4. 10 قواعد نحوية ضرورية               │
│     18:30                               │
├─────────────────────────────────────────┤
│  5. 25 جملة محادثة يومية                │
│     14:10                               │
├─────────────────────────────────────────┤
│  6. خطة 30 يوم للوصول إلى A1            │
│     10:25                               │
├─────────────────────────────────────────┤
│  7. Bonus: أفضل 20 وظيفة بالألماني      │
│     09:50                               │
└─────────────────────────────────────────┘
```

---

## ✅ Success Criteria

Your German Kickstart course is working correctly if:

- [x] ✅ 8 lessons appear in the playlist
- [x] ✅ Welcome video (Lesson 0) loads first
- [x] ✅ Welcome video has star icon ⭐
- [x] ✅ Lesson 3 has green "معاينة" badge
- [x] ✅ All durations display correctly
- [x] ✅ Clicking any lesson loads its video
- [x] ✅ Lesson titles and descriptions update
- [x] ✅ Admin panel shows all 8 lessons
- [x] ✅ Can add/edit/delete lessons from admin panel

---

## 🎯 Next Steps

Once the course is working:

1. **Replace Demo Videos**:
   - Upload your real German course videos
   - Update URLs in admin panel

2. **Add More Courses**:
   - Create new courses in admin panel
   - Add content for each course
   - Test each course page

3. **Enable Enrollment**:
   - Students can purchase course
   - Payment via Paymob
   - Access granted after payment

4. **Track Progress**:
   - User progress tracking (future feature)
   - Completion certificates
   - Quiz integration

---

## 📞 Need Help?

If you encounter issues:

1. **Check Browser Console** (F12):
   - Look for JavaScript errors
   - Check network requests

2. **Check PHP Errors**:
   - Look at terminal where PHP server is running
   - Check for SQL errors

3. **Verify Database**:
   - Use phpMyAdmin to check data
   - Run test SQL queries above

4. **Clear Cache**:
   - Hard refresh: Ctrl+Shift+R
   - Clear browser cache

---

**Last Updated**: November 18, 2025  
**Status**: ✅ Ready for Testing

