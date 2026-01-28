# نظام إدارة الأملاك (نسخة تجريبية قابلة للتوسعة)

هذه الحزمة مبنية على مشروع **alqahtani v1.1** مع واجهة خفيفة مستوحاة من Velzon (بدون تضمين ملفات Velzon الثقيلة داخل المشروع).
تعتمد الواجهة على Bootstrap RTL عبر CDN + ملف صغير `velzon-lite.css`.

---

## المتطلبات
- XAMPP (PHP 8.x + MariaDB/MySQL)
- تفعيل Extension: `pdo_mysql` (افتراضيًا مفعّل في XAMPP)

---

## طريقة التركيب على XAMPP (Windows)

### 1) نسخ المشروع
1. فك الضغط عن الملف المضغوط.
2. انسخ المجلد `alqahtani` إلى:
   - `C:\xampp\htdocs\`

سيكون المسار النهائي مثل:
`C:\xampp\htdocs\alqahtani\`

### 2) إنشاء قاعدة البيانات و Import
1. افتح phpMyAdmin:
   - `http://localhost/phpmyadmin`
2. أنشئ قاعدة بيانات باسم:
   - `alqahtani`
3. اختر قاعدة البيانات ثم Import
4. استورد الملف:
   - `alqahtani/database/alqahtani.sql`

### 3) ضبط الاتصال بقاعدة البيانات
افتح الملف:
`alqahtani/config/config.php`

وتأكد من بيانات الاتصال (الافتراضي في XAMPP):
- host: `localhost`
- dbname: `alqahtani`
- user: `root`
- pass: (فارغ)

### 4) تشغيل النظام
افتح:
`http://localhost/alqahtani/public/`

---

## أهم الصفحات
- Dashboard: `/alqahtani/public/`
- العمائر: `/alqahtani/public/buildings`
- الشقق: `/alqahtani/public/units`
- السداد + السندات: من جدول الأقساط داخل العقد (زر السداد + طباعة سند)
- المصاريف: `/alqahtani/public/expenses`
- التصفية: `/alqahtani/public/settlements`
- الطلبات (صيانة/سداد): `/alqahtani/public/requests`

---

## ميزة "مسح التصفية وإعادة عملها"
داخل صفحة **تفاصيل التصفية** ستجد زر:
**مسح تسوية الفترة**

هذا الزر يقوم بحذف:
- تحويلات المكتب للمالك خلال نفس الفترة
- المصاريف خلال نفس الفترة

ثم يمكنك إدخال المصاريف والتحويلات من جديد بسهولة.

> ملاحظة: لا يتم حذف دفعات المستأجرين (Payments) لأن هذه تمثل تحصيلات فعلية.

---

## بوابة المستأجر (Token)
- يتم توليد رابط خاص لكل عقد (Portal Token).
- يدخل المستأجر عبر:
`/alqahtani/public/tenant/enter?token=XXXX`

ومنها يستطيع:
- مشاهدة الأقساط
- إنشاء طلب (صيانة / إشعار سداد) مع مرفقات خفيفة

---

## بخصوص “استلهام تصميم Velzon”
- المشروع يستخدم Bootstrap RTL + `public/assets/velzon-lite.css`
- لا نضمّن ملفات Velzon كاملة داخل مشروعك (لتقليل الحجم)، لكن نطابق نفس الستايل/التخطيط.

---

## تحديثات مستقبلية
عند أي تعديل سأرسل لك:
- ملف مضغوط كامل (نفس هيكلة المجلد)
- وملف SQL (Patch أو Full dump حسب المطلوب)
