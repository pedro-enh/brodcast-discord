# رفع Discord Broadcaster Pro إلى GitHub

## الخطوات المطلوبة:

### 1. إنشاء Repository جديد على GitHub:
1. اذهب إلى [GitHub.com](https://github.com)
2. اضغط على "New repository" أو "+"
3. اسم المشروع: `discord-broadcaster-pro`
4. الوصف: `A powerful web-based Discord broadcasting application built with PHP`
5. اختر Public أو Private حسب رغبتك
6. ✅ أضف README file
7. ✅ أضف .gitignore (اختر PHP)
8. اختر MIT License
9. اضغط "Create repository"

### 2. رفع الملفات:

#### الطريقة الأولى - استخدام GitHub Web Interface:
1. في الـ repository الجديد، اضغط "uploading an existing file"
2. اسحب ملف `discord-broadcaster-pro.zip` أو اضغط "choose your files"
3. GitHub سيستخرج الملفات تلقائياً
4. أضف commit message: "Initial commit - Discord Broadcaster Pro"
5. اضغط "Commit changes"

#### الطريقة الثانية - استخدام Git (إذا كان مثبت):
```bash
git clone https://github.com/yourusername/discord-broadcaster-pro.git
cd discord-broadcaster-pro
# انسخ جميع الملفات من المجلد الحالي
git add .
git commit -m "Initial commit - Discord Broadcaster Pro"
git push origin main
```

### 3. تحديث README.md:
بعد الرفع، قم بتحديث ملف README.md ليتضمن:
- رابط Demo (إذا كان متاح)
- تعليمات التثبيت المحددة
- لقطات شاشة من الواجهة

### 4. إعداد GitHub Pages (اختياري):
1. اذهب إلى Settings في الـ repository
2. اختر Pages من القائمة الجانبية
3. اختر Source: Deploy from a branch
4. اختر Branch: main
5. اضغط Save

### 5. إضافة Topics:
في الصفحة الرئيسية للـ repository:
1. اضغط على ⚙️ بجانب About
2. أضف Topics: `discord`, `php`, `broadcasting`, `oauth`, `web-application`
3. أضف Website URL إذا كان متاح

## الملفات المرفوعة:

### ملفات PHP الأساسية:
- `index.php` - الصفحة الرئيسية
- `broadcast.php` - صفحة البث
- `auth.php` - معالج OAuth
- `login.php` - تسجيل الدخول
- `logout.php` - تسجيل الخروج

### ملفات التكوين:
- `config.php` - ملف التكوين الرئيسي (يقرأ من .env)
- `config.example.php` - مثال التكوين مع التعليمات
- `.env.example` - مثال متغيرات البيئة
- `env-loader.php` - محمل متغيرات البيئة

### ملفات الواجهة:
- `styles.css` - التصميم
- `broadcast.js` - JavaScript
- `index.html` - صفحة إعادة التوجيه

### ملفات التوثيق:
- `README.md` - دليل المشروع
- `.gitignore` - حماية الملفات الحساسة

## نصائح مهمة:

### الأمان:
- ✅ ملف `.env` محمي بـ .gitignore (يحتوي على البيانات الحساسة)
- ✅ ملف `config.php` يقرأ من متغيرات البيئة
- ✅ استخدم `.env.example` كمرجع لإنشاء `.env`
- ❌ لا ترفع أبداً ملف `.env` أو tokens حقيقية

### إعداد متغيرات البيئة:
1. **للتطوير المحلي:**
   - انسخ `.env.example` إلى `.env`
   - املأ البيانات الحقيقية في `.env`

2. **للنشر على Railway:**
   - أضف متغيرات البيئة في Railway dashboard
   - لا تحتاج لملف `.env` على Railway

3. **للاستضافة التقليدية:**
   - أنشئ ملف `.env` على الخادم
   - أو استخدم متغيرات البيئة في cPanel

### التوثيق:
- أضف لقطات شاشة في مجلد `/screenshots`
- حدث README.md بانتظام
- أضف CHANGELOG.md للتحديثات

### الترخيص:
- المشروع يستخدم MIT License
- يمكن للآخرين استخدامه وتعديله بحرية
- يجب ذكر المصدر الأصلي

## بعد الرفع:

### للنشر على Railway:
1. اربط GitHub repository بـ Railway
2. أضف متغيرات البيئة في Railway dashboard
3. النشر سيتم تلقائياً

### للنشر على استضافة تقليدية:
1. حمل الملفات من GitHub
2. ارفعها عبر FTP/cPanel
3. أنشئ ملف `config.php` بالبيانات الصحيحة

## روابط مفيدة:
- [Discord Developer Portal](https://discord.com/developers/applications)
- [Railway Deployment](https://railway.app)
- [GitHub Pages](https://pages.github.com)

---

**ملاحظة:** تأكد من عدم رفع أي بيانات حساسة مثل tokens أو passwords إلى GitHub!
