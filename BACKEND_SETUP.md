# إعداد الـ Backend والـ Dashboard (Filament)

## ما تم إضافته

- **قاعدة البيانات:** جداول `users`, `doctors`, `services`, `appointments`, `contact_messages`, `blog_posts`, `newsletter_subscribers`
- **النماذج (Models):** `User`, `Doctor`, `Service`, `Appointment`, `ContactMessage`, `BlogPost`, `NewsletterSubscriber`
- **Seeders:** بيانات أولية للأطباء والخدمات

## الخطوات (شغّلها من مجلد المشروع)

### 1. إنشاء ملف SQLite (إذا لم يكن موجوداً)

```bash
# من جذر المشروع (Hospital task)
mkdir -p database
touch database/database.sqlite
# أو على Windows:
# type nul > database\database.sqlite
```

أو استخدم MySQL: عدّل `.env` وضَع:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elite_hospital
DB_USERNAME=root
DB_PASSWORD=
```

### 2. تشغيل الـ Migrations

```bash
php artisan migrate
```

### 3. تشغيل الـ Seeders (بيانات أولية)

```bash
php artisan db:seed
```

### 4. تثبيت Filament

```bash
composer require filament/filament:"^3.2"
php artisan filament:install --panels
```

اختر **panels** عند السؤال. سينشئ لوحة إدارة على المسار `/admin`.

### 5. إنشاء مستخدم مدير (Admin)

```bash
php artisan make:filament-user
```

أدخل الاسم، البريد، وكلمة المرور. هذا المستخدم يستخدمه لتسجيل الدخول إلى `/admin`.

### 6. إنشاء موارد Filament (CRUD) للجداول

```bash
php artisan make:filament-resource Doctor --generate
php artisan make:filament-resource Service --generate
php artisan make:filament-resource Appointment --generate
php artisan make:filament-resource ContactMessage --generate
php artisan make:filament-resource BlogPost --generate
php artisan make:filament-resource NewsletterSubscriber --generate
```

الخيار `--generate` يملأ الحقول تلقائياً من النموذج. يمكنك بعدها تخصيص النماذج في `app/Filament/Resources/`.

## بعد الإعداد

- **لوحة التحكم:** افتح المتصفح على `http://localhost:8000/admin` (بعد `php artisan serve`).
- **ربط الموقع الأمامي:** في `PageController` أو الـ views استبدل البيانات الثابتة بـ `Doctor::orderBy('sort_order')->get()` و `Service::orderBy('sort_order')->get()` وغيرها حسب الحاجة.

## ملاحظات

- تأكد أن `.env` يحتوي على `APP_KEY` (شغّل `php artisan key:generate` إذا لم يكن موجوداً).
- لرفع الصور (أطباء، مقالات) استخدم `Storage::disk('public')` ثم شغّل `php artisan storage:link`.
