# PATCH v1.4.2

هدف هذا التحديث: **التأكد أن صفحات لوحة الإدارة تستخدم نفس Layout (الهيدر + السلايدبار + الفوتر)**.

## ما تم إصلاحه
1) **توحد Layout** لصفحات:
- dashboard/list_due_today.php
- dashboard/list_overdue.php
- dashboard/list_office.php
- dashboard/list_transfers.php
- requests/board.php
- occupancies/show.php

2) **إصلاح السلايدبار**: إزالة اعتماد `sidebar.php` على متغير Global غير معرف، بحيث لا تظهر تحذيرات `Undefined global variable $base`.

## طريقة التركيب
انسخ محتويات هذا الباتش فوق مشروعك:
- ضع مجلد `app` داخل نفس مسار مشروعك: `alqahtani/app/...`

لا يوجد تعديل SQL في هذا الباتش.
