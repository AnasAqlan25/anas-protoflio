# بورتفوليو أنس محمد قائد عقلان

مشروع Laravel 12 حقيقي يستخدم Vue 3 وInertia وTailwind CSS وMySQL.

## التثبيت

```bash
composer install
cp .env.example .env
php artisan key:generate
```

عدّل بيانات MySQL في `.env`، ثم شغّل:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

## بيانات الدخول التجريبية

- البريد: `admin@anas-portfolio.test`
- كلمة المرور: `ChangeMe123!`

غيّر البريد وكلمة المرور فور رفع المشروع للإنتاج.

## الروابط

- الموقع العام: `/`
- تسجيل المدير: `/login`
- إدارة المشاريع: `/admin/projects`
