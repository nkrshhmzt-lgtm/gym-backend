# Gym Management System API

نظام إدارة نادي رياضي مبني باستخدام Laravel 10

## المميزات

### إدارة الأعضاء (Members)
- إضافة لاعبين جديدين
- حذف لاعبين
- تجديد اشتراكات اللاعبين
- عرض عدد اللاعبين المشتركين
- عرض مدة انتهاء الاشتراك
- معلومات العمر والوزن
- البحث والفلترة

### إدارة المدربين (Trainers)
- إضافة مدربين
- حذف مدربين
- عرض عدد اللاعبين لكل مدرب
- عرض قائمة اللاعبين لكل مدرب
- ربط اللاعبين بالمدربين

### نظام Check-in
- تسجيل دخول اللاعبين
- مسح QR Code
- إحصائيات اليوم
- حذف تلقائي للـ Check-ins الأقدم من 24 ساعة

### Dashboard
- إحصائيات شاملة
- عدد الأعضاء النشطين
- الأعضاء قرب انتهاء الاشتراك
- الأعضاء الجدد هذا الشهر
- العائد المادي الشهري
- رسوم بيانية للإيرادات والاشتراكات

### التقارير (Reports)
- نمو الإيرادات
- نمو الأعضاء
- معدل الاحتفاظ
- متوسط الحضور
- توزيع الاشتراكات
- نشاط الاشتراكات

## التثبيت

1. استنساخ المشروع:
```bash
git clone <repository-url>
cd api-gym
```

2. تثبيت المتطلبات:
```bash
composer install
```

3. إعداد ملف البيئة:
```bash
cp .env.example .env
php artisan key:generate
```

4. إعداد قاعدة البيانات:
- قم بتحديث ملف `.env` بإعدادات قاعدة البيانات الخاصة بك

5. تشغيل الـ Migrations:
```bash
php artisan migrate
```

6. ملء البيانات الافتراضية:
```bash
php artisan db:seed
```

## تشغيل المشروع

```bash
php artisan serve
```

المشروع سيعمل على: `http://localhost:8000`

## API Endpoints

### Authentication
- `POST /api/register` - تسجيل حساب جديد
- `POST /api/login` - تسجيل الدخول
- `POST /api/logout` - تسجيل الخروج (محمي)
- `GET /api/user` - معلومات المستخدم الحالي (محمي)

### Dashboard
- `GET /api/dashboard` - إحصائيات Dashboard
- `GET /api/dashboard/monthly-revenue` - بيانات الإيرادات الشهرية
- `GET /api/dashboard/new-subscriptions` - بيانات الاشتراكات الجديدة
- `GET /api/dashboard/gym-stats` - إحصائيات النادي

### Members
- `GET /api/members` - قائمة الأعضاء
- `POST /api/members` - إضافة عضو جديد
- `GET /api/members/{id}` - تفاصيل عضو
- `PUT /api/members/{id}` - تحديث عضو
- `DELETE /api/members/{id}` - حذف عضو
- `POST /api/members/{id}/renew` - تجديد اشتراك
- `GET /api/members/near-expiry` - الأعضاء قرب انتهاء الاشتراك

### Trainers
- `GET /api/trainers` - قائمة المدربين
- `POST /api/trainers` - إضافة مدرب جديد
- `GET /api/trainers/{id}` - تفاصيل مدرب
- `PUT /api/trainers/{id}` - تحديث مدرب
- `DELETE /api/trainers/{id}` - حذف مدرب
- `GET /api/trainers/{id}/members` - لاعبين المدرب
- `POST /api/trainers/{id}/assign-member` - ربط لاعب بمدرب
- `POST /api/trainers/{id}/remove-member` - إلغاء ربط لاعب من مدرب

### Check-ins
- `GET /api/check-ins` - قائمة Check-ins
- `POST /api/check-ins` - تسجيل Check-in جديد
- `GET /api/check-ins/today-stats` - إحصائيات اليوم
- `GET /api/check-ins/recent` - آخر Check-ins
- `GET /api/check-ins/{id}` - تفاصيل Check-in
- `DELETE /api/check-ins/{id}` - حذف Check-in

### Reports
- `GET /api/reports/revenue-growth` - نمو الإيرادات
- `GET /api/reports/member-growth` - نمو الأعضاء
- `GET /api/reports/retention-rate` - معدل الاحتفاظ
- `GET /api/reports/average-attendance` - متوسط الحضور
- `GET /api/reports/revenue-trend` - اتجاه الإيرادات
- `GET /api/reports/membership-activity` - نشاط الاشتراكات
- `GET /api/reports/membership-distribution` - توزيع الاشتراكات
- `GET /api/reports/quick-stats` - إحصائيات سريعة
- `GET /api/reports/export-all` - تصدير جميع التقارير

## Schedule Jobs

يتم حذف Check-ins الأقدم من 24 ساعة تلقائياً كل يوم في منتصف الليل.

لتشغيل الـ Schedule يدوياً:
```bash
php artisan schedule:run
```

أو لحذف Check-ins يدوياً:
```bash
php artisan checkins:delete-old
```

## بيانات افتراضية

بعد تشغيل `php artisan db:seed`، سيتم إنشاء:
- 2 مستخدمين (admin@gym.com / password)
- 15 عضو
- 12 مدرب
- اشتراكات للأعضاء
- مدفوعات
- Check-ins للـ 7 أيام الماضية

## Authentication

جميع الـ endpoints (ما عدا register و login) محمية بـ Laravel Sanctum.

يجب إرسال الـ token في Header:
```
Authorization: Bearer {token}
```

## التقنيات المستخدمة

- Laravel 10
- Laravel Sanctum (Authentication)
- MySQL/PostgreSQL
- Carbon (Date handling)

## الرخصة

MIT License
