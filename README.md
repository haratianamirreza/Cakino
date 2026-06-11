# 🍰 کیکینو (Cakino)

سایت سفارش آنلاین **کیک سفارشی** ساخته‌شده با **Laravel 12** و **MySQL**.
کاربر می‌تواند از بین انواع کیک‌ها یکی را انتخاب کرده، سپس **طرح**، **وزن**، **تعداد**، **پیام روی کیک** و **افزودنی‌ها** را تنظیم کند و سفارش خود را ثبت کند.

---

## ✨ امکانات

- مرور کیک‌ها بر اساس دسته‌بندی و جستجو
- **سفارش سفارشی کیک**: انتخاب کیک پایه + طرح + وزن + افزودنی‌ها با **محاسبه زنده قیمت**
- سیستم احراز هویت کامل (ثبت‌نام، ورود، فراموشی رمز عبور) با **Laravel Breeze**
- پنل کاربری: مشاهده و پیگیری سفارش‌ها
- پنل مدیریت: مدیریت دسته‌بندی‌ها، کیک‌ها، افزودنی‌ها و تغییر وضعیت سفارش‌ها
- رابط کاربری راست‌چین (RTL) فارسی با فونت وزیرمتن و Tailwind CSS

---

## 🛠 پیش‌نیازها

- **XAMPP** (شامل PHP 8.2+ و MySQL)
- **Composer**
- **Node.js** و **npm**

---

## 🚀 راه‌اندازی پروژه

### ۱) روشن کردن XAMPP
از کنترل‌پنل XAMPP سرویس **MySQL** (و در صورت نیاز Apache) را **Start** کنید.

### ۲) ساخت دیتابیس
یک دیتابیس به نام `cakino` با کاراکترست `utf8mb4` بسازید (از طریق phpMyAdmin یا دستور زیر):

```sql
CREATE DATABASE cakino CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### ۳) نصب وابستگی‌ها

```bash
composer install
npm install
```

### ۴) تنظیم فایل محیط

```bash
cp .env.example .env
php artisan key:generate
```

سپس مقادیر دیتابیس را در `.env` بررسی کنید (پیش‌فرض XAMPP):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cakino
DB_USERNAME=root
DB_PASSWORD=
```

### ۵) اجرای مایگریشن و داده نمونه

```bash
php artisan migrate --seed
php artisan storage:link
```

### ۶) ساخت assets و اجرای سرور

```bash
npm run build
php artisan serve
```

سپس به آدرس <http://127.0.0.1:8000> بروید.

---

## 👤 حساب‌های نمونه (Seeder)

| نقش   | ایمیل                | رمز عبور   |
|-------|----------------------|------------|
| مدیر  | `admin@cakino.test`  | `password` |
| کاربر | `user@cakino.test`   | `password` |

---

## 🗂 ساختار دامنه

| مدل         | توضیح                                                        |
|-------------|-------------------------------------------------------------|
| `Category`  | دسته‌بندی انواع کیک (با `slug`)                              |
| `Cake`      | کیک پایه متعلق به یک دسته‌بندی (با `slug`، قیمت و وزن پایه)   |
| `Topping`   | افزودنی‌های قابل اضافه به کیک (با `slug`)                    |
| `Order`     | سفارش متعلق به یک کاربر (با شماره پیگیری یکتا)               |
| `OrderItem` | پیکربندی سفارشی کیک داخل سفارش (رابطه چند‌به‌چند با `Topping`) |

### تولید خودکار slug
تریت [`HasSlug`](app/Models/Concerns/HasSlug.php) به‌صورت خودکار از روی نام، اسلاگ یکتا می‌سازد و **از حروف فارسی پشتیبانی می‌کند** (مثلاً «کیک شکلاتی» → `کیک-شکلاتی`). همچنین `slug` به‌جای `id` در روت‌ها استفاده می‌شود (Route Model Binding).

---

## 🧩 استفاده از کامپوننت‌ها (Blade Components)

- **کامپوننت کلاس‌محور** [`<x-price>`](app/View/Components/Price.php) — نمایش قیمت با جداکننده هزارگان و ارقام فارسی
- **کامپوننت ناشناس** [`<x-cake-card>`](resources/views/components/cake-card.blade.php) — کارت نمایش کیک
- **کامپوننت ناشناس** [`<x-alert>`](resources/views/components/alert.blade.php) — نمایش پیام‌های موفقیت/خطا

---

## 🔐 موارد امنیتی پیاده‌شده

- **میدل‌ور `auth`** روی روت‌های کاربری و **میدل‌ور `admin`** ([EnsureUserIsAdmin](app/Http/Middleware/EnsureUserIsAdmin.php)) روی بخش مدیریت
- **Policy** ([OrderPolicy](app/Policies/OrderPolicy.php)) — هر کاربر فقط به سفارش‌های خودش دسترسی دارد
- **اعتبارسنجی ورودی** با Form Request‌ها (پوشه [Requests](app/Http/Requests))
- **محافظت Mass Assignment** با تعریف `$fillable` در همه مدل‌ها
- **محافظت CSRF** روی همه فرم‌ها (`@csrf`)
- **هش رمز عبور** (Bcrypt) به‌صورت پیش‌فرض لاراول
- **هدرهای امنیتی HTTP** ([SecurityHeaders](app/Http/Middleware/SecurityHeaders.php)): `X-Frame-Options`، `X-Content-Type-Options`، `Referrer-Policy`، `Permissions-Policy`
- **اعتبارسنجی آپلود فایل** (نوع و حجم تصویر)

> 🔸 برای محیط production مقدار `APP_DEBUG=false` و `APP_ENV=production` تنظیم شود.

---

## 🧪 اجرای تست‌ها

```bash
php artisan test
```

تست‌ها روی دیتابیس **SQLite در حافظه** اجرا می‌شوند و شامل تست جریان ثبت سفارش، محاسبه قیمت و دسترسی‌های امنیتی هستند ([OrderTest](tests/Feature/OrderTest.php)).

---

## 📜 لایسنس

این پروژه تحت لایسنس MIT منتشر شده است.
