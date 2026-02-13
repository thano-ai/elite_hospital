# إعداد الـ Backend والـ Dashboard (Filament)

## ما تم إضافته

- **قاعدة البيانات:** جداول `users`, `doctors`, `services`, `appointments`, `contact_messages`, `blog_posts`, `newsletter_subscribers`, `site_settings`, `testimonials`, `tags`, `sidebar_recommendations`
- **النماذج (Models):** `User`, `Doctor`, `Service`, `Appointment`, `ContactMessage`, `BlogPost`, `NewsletterSubscriber`, `SiteSetting`, `Testimonial`, `Tag`, `SidebarRecommendation`
- **Seeders:** بيانات أولية شاملة (أطباء، خدمات، إعدادات الموقع، آراء المرضى، وسوم، توصيات مدونة، مواعيد، رسائل، مقالات، مشتركو النشرة). **راجع docs/SEED_AND_CUSTOMIZATION.md** للتفاصيل وترتيب التشغيل.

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

هذا يملأ: الأطباء، الخدمات، إعدادات الموقع، آراء المرضى، وسوم وتوصيات المدونة، مواعيد، رسائل تواصل، مقالات مدونة، ومشتركو النشرة. للتفاصيل والأوامر البديلة راجع **docs/SEED_AND_CUSTOMIZATION.md**.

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

### 6. موارد Filament (CRUD) والتخصيص

الموارد الجاهزة في المشروع تشمل: الأطباء، الخدمات، المواعيد، رسائل التواصل، المدونة، مشتركو النشرة، **آراء المرضى**، **الوسوم**، **توصيات المدونة**. بالإضافة إلى صفحة **إعدادات الموقع** (من قائمة الإعدادات) لتعديل نصوص الصفحة الرئيسية، من نحن، اتصل بنا، والمدونة دون لمس الكود.

- **لوحة التحكم:** `http://localhost:8000/admin`
- **تخصيص النصوص والإحصائيات وبيانات الاتصال:** الإعدادات ← إعدادات الموقع.
- **تفاصيل بيانات البذور وكل ما يمكن تخصيصه من الداشبورد:** **docs/SEED_AND_CUSTOMIZATION.md**.

## بعد الإعداد

- **لوحة التحكم:** افتح المتصفح على `http://localhost:8000/admin` (بعد `php artisan serve`).
- **الموقع الأمامي:** يعرض البيانات من قاعدة البيانات والإعدادات؛ يمكنك تغيير كل المحتوى من لوحة التحكم (إعدادات الموقع + موارد CRUD).

## ملاحظات

- تأكد أن `.env` يحتوي على `APP_KEY` (شغّل `php artisan key:generate` إذا لم يكن موجوداً).
- لرفع الصور (أطباء، مقالات) استخدم `Storage::disk('public')` ثم شغّل `php artisan storage:link`.
