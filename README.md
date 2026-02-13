# مستشفى النخبة - موقع المستشفى (Laravel)

موقع مستشفى النخبة مبني بـ **Laravel 10** مع Blade، RTL وعربي، مع أفضل الممارسات وكود نظيف.

## هيكل المشروع

```
Hospital task/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PageController.php   # تحكم صفحات الموقع
│   │   │   └── Controller.php
│   │   ├── Kernel.php
│   │   └── Middleware/
│   ├── Providers/
│   ├── Console/
│   └── Exceptions/
├── bootstrap/
├── config/
├── public/
│   ├── css/
│   │   └── style.css
│   ├── images/           # ضع الصور هنا لاحقاً
│   └── index.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── partials/
│       │   ├── header.blade.php
│       │   └── footer.blade.php
│       ├── home.blade.php
│       ├── about.blade.php
│       ├── services.blade.php
│       ├── doctors.blade.php
│       ├── blog.blade.php
│       ├── contact.blade.php
│       └── booking.blade.php
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── storage/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## المتطلبات

- PHP ^8.1
- Composer
- امتدادات PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## التثبيت والتشغيل

1. **تثبيت الحزم**

   من مجلد المشروع:

   ```bash
   composer install
   ```

2. **إعداد البيئة**

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

3. **تشغيل السيرفر المحلي**

   يجب تشغيل التطبيق من المجلد الجذر مع تحديد مجلد `public` كجذر للويب:

   ```bash
   php artisan serve
   ```

   ثم افتح المتصفح على: **http://localhost:8000**

   إذا استخدمت خادم ويب (Apache/Nginx)، اجعل **Document Root** يشير إلى مجلد `public`.

## الروابط (Routes)

| الرابط      | الاسم     | الوصف           |
|------------|-----------|------------------|
| `/`        | home      | الصفحة الرئيسية |
| `/about`   | about     | من نحن           |
| `/services`| services  | الأقسام الطبية   |
| `/doctors` | doctors   | الأطباء          |
| `/blog`    | blog      | أخبار ومدونة     |
| `/contact` | contact   | اتصل بنا         |
| `/booking` | booking   | حجز موعد         |

استخدم الدوال `route('home')`, `route('about')` إلخ في Blade لإنشاء الروابط.

## التقنيات

- **Laravel 10**
- **Blade** للقوالب مع layout مشترك (header/footer)
- **Tailwind CSS** عبر CDN
- **Material Symbols** و **Google Fonts** (Inter, Noto Sans Arabic)
- **RTL** و **لغة عربية**

## أفضل الممارسات المطبقة

- **Single Responsibility**: `PageController` يعيد فقط عرض الصفحات.
- **Named routes**: كل route له اسم لاستخدامه في `route()`.
- **Layout مشترك**: `resources/views/layouts/app.blade.php` مع `@include` للـ header والـ footer.
- **أصول ثابتة**: CSS في `public/css` والاستخدام عبر `asset('css/style.css')`.
- **تكوين بيئة**: إعدادات التطبيق في `config/` و `.env`.
- **لغة وتوقيت**: `locale` عربي وتوقيت الرياض في `config/app.php`.

## الصور

الصور الحالية مرتبطة بروابط خارجية. لاستخدام صور محلية، انسخ الملفات إلى `public/images/` واستخدم في القوالب مثلاً: `{{ asset('images/اسم_الملف.jpg') }}`.

## بيانات البذور والتخصيص

- بعد إعداد قاعدة البيانات و Filament (راجع **BACKEND_SETUP.md**)، شغّل **بيانات البذور** لملء الموقع بمحتوى افتراضي:
  ```bash
  php artisan migrate
  php artisan db:seed
  ```
- **كل نصوص وعناوين الموقع** (الرئيسية، من نحن، اتصل بنا، المدونة) وكذلك **آراء المرضى، وسوم المدونة، وتوصيات المدونة** قابلة للتعديل من لوحة التحكم (`/admin`).
- للتفاصيل الكاملة: ما الذي يزرعه كل Seeder، وترتيب التشغيل، وكيفية التخصيص من الداشبورد، راجع **docs/SEED_AND_CUSTOMIZATION.md**.

## ملاحظات

- الملفات الثابتة القديمة (`index.html`, `about.html`, … و`css/style.css` في الجذر) يمكن حذفها بعد التأكد من عمل موقع Laravel بشكل سليم.
- لتشغيل المشروع على خادم حقيقي، تأكد أن جذر الموقع (Document Root) هو مجلد **public** وليس جذر المشروع.
