<?php
/**
 * تنظیمات مرکزی پروژه
 * نام پروژه، اطلاعات تماس و مسیرهای آپلود در همین فایل نگهداری می‌شود.
 * اطلاعات اتصال دیتابیس در فایل محلی Core/config.local.php قرار دارد که در گیت نگهداری نمی‌شود.
 * این فایل در زمان نصب توسط نصب‌کننده ساخته می‌شود؛ الگوی آن Core/config.local.example.php است.
 */
return [
    'name'        => 'منوچین',
    'name_en'     => 'MENUCHIN',
    'tagline'     => 'منوی دیجیتال، به اندازه برند تو خاص',
    'description' => 'سامانه‌ای برای ساخت و مدیریت منوهای دیجیتال حرفه‌ای رستوران‌ها و کافی‌شاپ‌ها.',

    'contact' => [
        'phone'     => '09919239432',
        'phone_raw' => '',
        'email'     => 'menuchinemail@gmail.com',
        'address'   => '',
        'instagram' => 'menuchin_ir',
        'hours'     => 'شنبه تا پنجشنبه، ۹ تا ۱۸',
    ],

    'timezone'    => 'Asia/Tehran',
    'upload_dir'  => dirname(__DIR__) . '/UI/uploads',
    'upload_url'  => 'UI/uploads',
    'max_upload'  => 3 * 1024 * 1024,
];
