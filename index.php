<?php
/**
 * نقطه ورود سامانه و مسیریاب ساده
 */
declare(strict_types=1);

$appRoot = realpath(__DIR__);
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : '';
$base = '';
$docNorm = $docRoot ? rtrim(str_replace('\\', '/', $docRoot), '/') : '';
$appNorm = $appRoot ? str_replace('\\', '/', $appRoot) : '';
if ($docNorm !== '' && $appNorm !== '') {
    if (strcasecmp($appNorm, $docNorm) === 0) {
        $base = '';
    } elseif (str_starts_with(strtolower($appNorm), strtolower($docNorm) . '/')) {
        $base = substr($appNorm, strlen($docNorm));
    } else {
        $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        if ($base === '/' || $base === '.' || $base === '\\') {
            $base = '';
        }
    }
} else {
    $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    if ($base === '/' || $base === '.' || $base === '\\') {
        $base = '';
    }
}
define('BASE_URL', rtrim($base, '/'));

require_once __DIR__ . '/Core/db.php';
require_once __DIR__ . '/Core/helpers.php';
require_once __DIR__ . '/Core/auth.php';
require_once __DIR__ . '/Core/template.php';

date_default_timezone_set((string) config('timezone', 'Asia/Tehran'));
mb_internal_encoding('UTF-8');

// تنظیمات امن نشست
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL === '' ? '/' : BASE_URL . '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_name('menuchin_session');
    session_start();
}

// هدرهای امنیتی
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; font-src 'self'; frame-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'");
}

// اگر هنوز نصب نشده است، به نصب‌کننده هدایت کن
if (!installed()) {
    redirect_to(rtrim(BASE_URL, '/') . '/Setup/');
}

try {
    db();
} catch (Throwable $e) {
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    $appName = e((string) config('name'));
    echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>خطای اتصال | ' . $appName . '</title>'
        . '<body style="margin:0;min-height:100vh;display:grid;place-items:center;background:#12101b;color:#fff;font-family:Tahoma,sans-serif;text-align:center;padding:24px">'
        . '<div><div style="font-size:52px"><i class="bi bi-plug-fill" aria-hidden="true"></i></div><h1 style="color:#ffd21e">اتصال به دیتابیس برقرار نشد</h1>'
        . '<p style="line-height:2;color:#cfc9dd">سرویس MySQL را روشن کنید و تنظیمات دیتابیس را در <code>Core/config.local.php</code> بررسی کنید.</p></div></body></html>';
    exit;
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if (!in_array($method, ['GET', 'POST'], true)) {
    $method = 'GET';
}
$uriPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = rawurldecode($uriPath);
if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
    $path = substr($path, strlen(BASE_URL));
}
$path = '/' . trim($path, '/');
$GLOBALS['route_path'] = $path;

$public = __DIR__ . '/UI/public/';
$admin = __DIR__ . '/UI/admin/';
$rest = __DIR__ . '/UI/restaurant/';

$routes = [
    // ---------- صفحات عمومی ----------
    ['GET', '#^/$#', $public . 'home.php'],
    ['GET', '#^/sitemap\.xml$#', $public . 'sitemap.php'],
    ['GET', '#^/robots\.txt$#', $public . 'robots.php'],
    ['GET', '#^/templates$#', $public . 'templates.php'],
    ['GET', '#^/templates/(?<slug>[a-z0-9-]+)/preview$#', $public . 'template-preview.php'],
    ['GET', '#^/templates/(?<slug>[a-z0-9-]+)$#', $public . 'template-detail.php'],
    ['GET', '#^/restaurants$#', $public . 'restaurants.php'],
    ['GET', '#^/search$#', $public . 'search.php'],
    ['GET', '#^/provinces$#', $public . 'provinces.php'],
    ['GET', '#^/cities$#', $public . 'cities.php'],
    ['GET', '#^/province/(?<slug>[a-z0-9-]+)$#', $public . 'provinces.php'],
    ['GET', '#^/city/(?<id>[0-9]+)$#', $public . 'cities.php'],
    ['GET', '#^/r/(?<slug>[a-z0-9-]+)$#', $public . 'restaurant.php'],
    ['GET', '#^/menu/(?<slug>[a-z0-9-]+)/product/(?<id>[0-9]+)$#', $public . 'product.php'],
    ['GET', '#^/menu/(?<slug>[a-z0-9-]+)$#', $public . 'menu.php'],
    ['GET', '#^/order$#', $public . 'order.php'],
    ['POST', '#^/order$#', $public . 'order.php'],
    ['GET', '#^/order/preview$#', $public . 'order-preview.php'],
    ['GET', '#^/description$#', $public . 'description.php'],
    ['GET', '#^/about$#', $public . 'about.php'],
    ['GET', '#^/contact$#', $public . 'contact.php'],
    ['GET', '#^/login$#', $public . 'login.php'],
    ['POST', '#^/login$#', $public . 'login.php'],
    ['POST', '#^/logout$#', $public . 'logout.php'],

    // ---------- پنل مدیریت اصلی ----------
    ['GET', '#^/admin$#', $admin . 'dashboard.php'],
    ['GET', '#^/admin/restaurants$#', $admin . 'restaurants.php'],
    ['GET', '#^/admin/restaurant/new$#', $admin . 'restaurant-form.php'],
    ['POST', '#^/admin/restaurant/new$#', $admin . 'restaurant-form.php'],
    ['GET', '#^/admin/restaurant/(?<id>[0-9]+)/edit$#', $admin . 'restaurant-form.php'],
    ['POST', '#^/admin/restaurant/(?<id>[0-9]+)/edit$#', $admin . 'restaurant-form.php'],
    ['POST', '#^/admin/restaurant/(?<id>[0-9]+)/delete$#', $admin . 'restaurant-delete.php'],
    ['GET', '#^/admin/restaurant/(?<id>[0-9]+)/menu$#', $admin . 'menu.php'],
    ['POST', '#^/admin/restaurant/(?<id>[0-9]+)/menu$#', $admin . 'menu.php'],
    ['GET', '#^/admin/restaurant/(?<id>[0-9]+)/product/new$#', $admin . 'product-edit.php'],
    ['POST', '#^/admin/restaurant/(?<id>[0-9]+)/product/new$#', $admin . 'product-edit.php'],
    ['GET', '#^/admin/restaurant/(?<id>[0-9]+)/product/(?<pid>[0-9]+)/edit$#', $admin . 'product-edit.php'],
    ['POST', '#^/admin/restaurant/(?<id>[0-9]+)/product/(?<pid>[0-9]+)/edit$#', $admin . 'product-edit.php'],
    ['GET', '#^/admin/orders$#', $admin . 'orders.php'],
    ['POST', '#^/admin/orders$#', $admin . 'orders.php'],
    ['GET', '#^/admin/featured$#', $admin . 'featured.php'],
    ['POST', '#^/admin/featured$#', $admin . 'featured.php'],
    ['GET', '#^/admin/locations$#', $admin . 'locations.php'],
    ['POST', '#^/admin/locations$#', $admin . 'locations.php'],
    ['GET', '#^/admin/templates$#', $admin . 'templates.php'],
    ['POST', '#^/admin/templates$#', $admin . 'templates.php'],
    ['GET', '#^/admin/responsive$#', $admin . 'responsive.php'],

    // ---------- پنل رستوران ----------
    ['GET', '#^/panel$#', $rest . 'dashboard.php'],
    ['GET', '#^/panel/menu$#', $rest . 'menu.php'],
    ['POST', '#^/panel/menu$#', $rest . 'menu.php'],
    ['GET', '#^/panel/product/new$#', $rest . 'product-edit.php'],
    ['POST', '#^/panel/product/new$#', $rest . 'product-edit.php'],
    ['GET', '#^/panel/product/(?<pid>[0-9]+)/edit$#', $rest . 'product-edit.php'],
    ['POST', '#^/panel/product/(?<pid>[0-9]+)/edit$#', $rest . 'product-edit.php'],
    ['GET', '#^/panel/info$#', $rest . 'info.php'],
    ['POST', '#^/panel/info$#', $rest . 'info.php'],
    ['GET', '#^/panel/preview$#', $rest . 'preview.php'],
];

$matchedPath = false;
foreach ($routes as [$routeMethod, $pattern, $file]) {
    if (preg_match($pattern, $path, $matches)) {
        $matchedPath = true;
        if ($routeMethod === $method) {
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $params = array_map('strval', $params);
            require $file;
            exit;
        }
    }
}

if ($matchedPath) {
    http_response_code(405);
    header('Allow: GET, POST');
    abort_404('این نشانی با روش ارسال درخواست سازگار نیست.');
}
abort_404();
