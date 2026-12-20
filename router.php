<?php
// مسیریاب سرور توکار PHP: php -S 127.0.0.1:8000 -t . router.php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$clean = rawurldecode((string) $path);
$file = __DIR__ . '/' . $clean;
if ($path !== '/' && is_file($file)) {
    return false;
}
// اجازه به سرور توکار برای اجرای index.php پوشه‌ها (مثل /Setup/)
if ($path !== '/' && is_dir($file) && is_file(rtrim($file, '/\\') . '/index.php')) {
    return false;
}
require __DIR__ . '/index.php';
