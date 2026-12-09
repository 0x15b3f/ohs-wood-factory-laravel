# منصة السلامة والصحة المهنية – مصنع الأخشاب (Laravel 12)

تحويل الحزمة الأصلية (18 صفحة HTML + JavaScript + قاعدة البيانات) إلى مشروع Laravel 12:
صفحات Blade من نفس تصميمك ونصوصك العربية، وقاعدة بياناتك بنفس أسماء الأعمدة عبر
Migrations وSeeders، وتسجيل دخول وإنشاء حساب حقيقي على الخادم.

## التشغيل

المشروع يعمل على **MySQL 8.0 أو MariaDB 10.6+** (وليس SQLite).

```bash
composer install
cp .env.example .env
php artisan key:generate
```

اضبط بيانات قاعدة البيانات في `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ohs_wood_factory_db
DB_USERNAME=root
DB_PASSWORD=كلمة_السر
```

ثم أحد الطريقين:

**أ) الطريق المعتاد (موصى به):** أنشئ قاعدة فارغة باسم `ohs_wood_factory_db` ثم

```bash
php artisan migrate --seed
php artisan serve
```

**ب) لو تحب تدخل قاعدة البيانات من phpMyAdmin:** استورد ملف
`database/sql/ohs_wood_factory_mysql8.sql` (تثبيت نظيف على MySQL 8)، وبعدها نفّذ
جداول لارافيل فقط (الجلسات والكاش والطوابير):

```bash
php artisan migrate --path=database/migrations/0001_01_01_000000_create_users_table.php --path=database/migrations/0001_01_01_000001_create_cache_table.php --path=database/migrations/0001_01_01_000002_create_jobs_table.php
php artisan db:seed
```

`db:seed` آمن للتشغيل المتكرر (firstOrCreate)، ولن يعيد إنشاء الجداول.

ثم افتح `http://127.0.0.1:8000`.

- لا تحتاج npm ولا `npm run build`: الصفحات تستخدم Tailwind من CDN كما في ملفاتك الأصلية.

## حسابات التجربة (ينشئها Seeder)

كلمة المرور للجميع: `Ohs@2026!`

| الدور | البريد | الهاتف |
|---|---|---|
| مسؤول السلامة | safety@woodfactory.local | 01000000001 |
| عامل | worker@woodfactory.local | 01000000002 |
| مشرف ميداني | supervisor@woodfactory.local | 01000000003 |
| الإدارة | admin@woodfactory.local | 01000000004 |

شاشة `login` تسجّل الدخول برقم الهاتف، وبوابة العامل `worker-login-portal` بالبريد الإلكتروني.
كلاهما يقبل الاثنين (المدخل الذي يحتوي `@` يُعامل كبريد، وغيره كرقم هاتف).
التسجيل من الواجهة ينشئ حساب **عامل** فقط؛ بقية الأدوار تُنشأ من قاعدة البيانات/الإدارة.

## ما هو حقيقي الآن

- تسجيل الدخول والخروج والجلسات (`sessions`) وكلمات المرور (bcrypt في `users.password_hash`).
- إنشاء الحساب مع تحقق عربي كامل: بريد صحيح وفريد، رقم هاتف مصري `01[0125]xxxxxxxx`،
  كلمة مرور 8 أحرف على الأقل بها حرف كبير وصغير ورقم ورمز، وتأكيد مطابق.
- التوجيه بعد الدخول حسب الدور: عامل ← `worker-home`، مسؤول السلامة ← `safety-admin-dashboard`،
  مشرف ← `field-safety-dashboard`، إدارة ← `admin-dashboard-overview`.
- قاعدة البيانات كاملة: 14 جدولاً من ملف `04_OHS_WoodFactory_Database.sql` بنفس الأسماء والأعمدة،
  مع المفاتيح الأجنبية والفهارس والعمود المحتسب `risk_score`، والبيانات المرجعية
  (7 أقسام، 3 أرقام طوارئ، 6 إجراءات سلامة، 26 صلاحية في `role_permissions`).
- شريط جلسة صغير أسفل يمين كل صفحة يظهر الحساب المسجل وزر الخروج.

## ما زال تجريبياً (نفس حدود نسختك، ويحتاج قراراً منك)

- البلاغات وتقييمات المخاطر والإجراءات والمستخدمون والتنبيهات ما زالت تُحفظ في LocalStorage
  عبر `workflow-center.js` و`ohs-enhancements.js`؛ لا توجد بعد مسارات API تكتب في الجداول.
- نماذج إنشاء البلاغ لا ترسل إلى الخادم، والمرفقات لا تُرفع (`incident_attachments` جاهز لكن بلا رفع).
- أرقام المؤشرات في اللوحات مكتوبة داخل HTML وليست محسوبة من قاعدة البيانات
  (بما فيها متوسط زمن الاستجابة).
- صفحات اللوحات مفتوحة للجميع بدون حماية دور؛ الصلاحيات في `role_permissions` مرجع فقط.
  **قرار متخذ:** الصفحات تبقى مفتوحة كديمو (اختياره)، فلا تُضاف حماية دور للصفحات
  ولا Middleware عليها. تسجيل الدخول حقيقي لكنه لا يمنع فتح أي صفحة مباشرة.
- رابط «نسيت كلمة المرور؟» غير منفّذ، وخانة «تذكرني» تعمل لكن الجدول لا يحتوي `remember_token`.

## مسار المشروع

- `routes/web.php` — كل صفحة بمسار يطابق اسم ملفها الأصلي بدون `.html`، وأربعة مسارات للمصادقة.
- `resources/views/pages/*.blade.php` — 18 صفحة بتصميمك الأصلي.
- `public/assets/js/*.js` — ملفات JavaScript الأصلية بعد تحويل روابط `.html` إلى مسارات Laravel.
- `app/Models`, `database/migrations`, `database/seeders` — قاعدة بياناتك.
- `docs/` — ملفاتك التوثيقية الأصلية وملف SQL والمعاينات.

## قاعدة البيانات داخل الريبو

- `database/ohs_wood_factory_db.sql` — نسخة كاملة من قاعدة البيانات بعد `migrate --seed` (كل الجداول + بيانات التجربة)، متاخدة بـ mysqldump من MySQL 8.
- `database/seeded-database.sqlite` — نفس البيانات كملف SQLite جاهز (المشروع بيشتغل عليه كذلك).
- `database/sql/ohs_wood_factory_mysql8.sql` — الملف الأصلي اليدوي بتاعك، سايبه زي ما هو.

### استيراد على MySQL

```bash
mysql -u root -p -e "CREATE DATABASE ohs_wood_factory_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p ohs_wood_factory_db < database/ohs_wood_factory_db.sql
```

بعدها في `.env`: `DB_CONNECTION=mysql` و `DB_DATABASE=ohs_wood_factory_db`.

### تشغيل فوري على SQLite

```bash
cp database/seeded-database.sqlite database/database.sqlite
```

وفي `.env`: `DB_CONNECTION=sqlite` و `DB_DATABASE` مساره المطلق.

## استعادة كلمة المرور

الاستعادة حقيقية على السيرفر، مش محاكاة:

- `/forgot-password` — تطلب الرابط بالبريد. الرد واحد في كل الحالات، فمافيش كشف إذا كان البريد مسجّل أو لا.
- الرابط فيه توكن عشوائي 64 حرف، بيتحفظ في `password_reset_tokens` كـ SHA-256 (مش نص صريح)، صلاحيته 60 دقيقة، وبيتحرق بعد أول استخدام.
- `/reset-password/{token}` — تعيين كلمة مرور جديدة بنفس سياسة التسجيل (8 حروف، كبير وصغير، رقم، رمز).
- الحسابات غير النشطة ما بتاخدش رابط، وفيه حد أقصى 3 محاولات كل 15 دقيقة.
- لو `MAIL_MAILER=log` (يعني مفيش SMTP) وفي بيئة `local`، الرابط بيظهر على الشاشة وفي `storage/logs/laravel.log`. في الإنتاج بيتبعت بالبريد بس.
- كلمة المرور بتتخزن في عمود `password_hash` زي باقي المشروع، والجلسات القديمة بتتبطل بتحديث `remember_token`.

الاختبارات: `php artisan test` — 13 اختبار / 57 تحقق، على SQLite و MySQL 8.

> ملاحظة: أضفت migration صغيرة `2026_12_09_000001_add_remember_token_to_users_table.php` بتضيف عمود `remember_token` لجدول `users`، لأنه كان ناقص من التصميم الأصلي ولارافيل بيحتاجه.
