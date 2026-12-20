# منوچین | Menochin

<p align="center">
  <img src="UI\assets\img\brand\logo.png" alt="Menochin Logo" width="180">
</p>

<h1 align="center">Menochin</h1>
<p align="center">
  <strong>سامانه مدیریت و ساخت منوهای دیجیتال رستوران‌ها</strong>
</p>

---

## 🇮🇷 معرفی پروژه

**منوچین (Menochin)** یک سیستم مدیریت محتوا (CMS) با تمرکز بر ساخت، مدیریت و انتشار منوهای دیجیتال رستوران‌ها و کافه‌ها است.

این سامانه به رستوران‌ها اجازه می‌دهد تا با سرعت و سادگی، منوی دیجیتال اختصاصی خود را ایجاد و مدیریت کنند. هر رستوران می‌تواند از میان قالب‌های متنوع، طراحی موردنظر خود را انتخاب کرده و منوی اختصاصی با آدرس مستقل داشته باشد.

### قابلیت‌های اصلی

- ایجاد و مدیریت سریع منوهای دیجیتال.
- ارائه پنل مدیریت اختصاصی برای رستوران‌ها.
- پشتیبانی از قالب‌های متنوع و قابل انتخاب.
- اختصاص آدرس مستقل به منوی هر رستوران.
- صفحات عمومی برای معرفی و نمایش رستوران‌ها.
- قابلیت جستجو و پیدا کردن رستوران‌ها.
- امکانات جانبی برای مدیریت و دسترسی بهتر به منوها.

---

## 🇬🇧 About the Project

**Menochin** is a Content Management System (CMS) designed specifically for creating, managing, and publishing digital menus for restaurants and cafés.

The platform allows restaurants to quickly create and manage their own digital menus through a dedicated administration panel. Each restaurant can choose from various templates and have its own customized digital menu with a unique URL.

### Key Features

- Fast creation and management of digital menus.
- Dedicated administration panel for restaurants.
- Multiple selectable menu templates.
- Unique URL for each restaurant's menu.
- Public pages for restaurant discovery and presentation.
- Restaurant search functionality.
- Additional tools and features for easier menu management.

---

## نصب و راه‌اندازی

پیش‌نیازها: PHP 8 به بالا، MySQL یا MariaDB و Apache با فعال بودن `mod_rewrite`.

1. پروژه را در پوشه وب سرور (مثلاً `htdocs`) قرار دهید یا Clone کنید.
2. آدرس `Setup/` را در مرورگر باز کنید (مثلاً `http://localhost/MENUCHIN/Setup/`).
3. مشخصات دیتابیس و حساب مدیر اصلی را وارد کنید. نصب‌کننده جدول‌ها، استان‌ها و شهرها، قالب‌ها و پوشه آپلود را می‌سازد.
4. پس از نصب، فایل‌های محلی به‌طور خودکار ساخته می‌شوند و نصب‌کننده غیرفعال می‌شود.

روش دستی (بدون نصب‌کننده): فایل `Core/config.local.example.php` را به `Core/config.local.php` کپی کنید، مشخصات دیتابیس را در آن وارد کنید و `Database/schema.sql` را در دیتابیس اجرا کنید.

### فایل‌هایی که در گیت نیستند

این فایل‌ها حساس یا تولیدشده هستند و با `.gitignore` کنار گذاشته شده‌اند:

| فایل یا پوشه | دلیل | روش ساخت مجدد |
|---|---|---|
| `Core/config.local.php` | اطلاعات اتصال دیتابیس | اجرای نصب‌کننده یا کپی از `Core/config.local.example.php` |
| `Setup/install.lock` | قفل نصب | پس از نصب، نصب‌کننده آن را می‌سازد |
| `UI/uploads/*` | تصاویر آپلودی کاربران (فقط `.htaccess` نگه داشته می‌شود) | نصب‌کننده پوشه را می‌سازد |
| `.freebuff/`، `.idea/`، `.vscode/` | تنظیمات محلی توسعه‌دهنده | نیازی به ساخت مجدد نیست |

---

<p align="center">
  <strong>Menochin — Digital Menus, Made Simple.</strong>
</p>