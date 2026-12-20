<?php
/**
 * توابع کمکی عمومی
 */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path === '' ? '/' : '/' . $path);
}

function asset(string $path): string
{
    return url('UI/assets/' . ltrim($path, '/'));
}

/** آدرس تصویر محصول یا لوگو (فایل آپلودی یا تصویر نمونه) */
function image_url(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return '';
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    if (str_starts_with($path, 'UI/')) {
        return url($path);
    }
    return url(config('upload_url') . '/' . $path);
}

function redirect(string $path): void
{
    header('Location: ' . (preg_match('~^https?://~i', $path) ? $path : url($path)));
    exit;
}

function redirect_to(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $items;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || $sent === '' || empty($_SESSION['_csrf']) || !hash_equals($_SESSION['_csrf'], $sent)) {
        http_response_code(403);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><title>نشست منقضی شد</title>'
            . '<body style="font-family:Tahoma;background:#12101b;color:#fff;display:grid;place-items:center;min-height:100vh;margin:0">'
            . '<div style="text-align:center;max-width:420px;padding:24px"><h1 style="color:#ffd21e">نشست شما منقضی شد</h1>'
            . '<p>لطفاً صفحه را دوباره بارگذاری کنید و فرم را از نو ارسال کنید.</p>'
            . '<p><a href="' . e(url()) . '" style="color:#ffd21e">بازگشت به سایت</a></p></div></body></html>';
        exit;
    }
}

function fa_num($value): string
{
    return strtr((string) $value, [
        '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
        '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
    ]);
}

function en_digits(string $value): string
{
    return strtr($value, [
        '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
        '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
    ]);
}

function price_fa($price): string
{
    return fa_num(str_replace(',', '٬', number_format((int) $price)));
}

function excerpt(?string $text, int $length = 130): string
{
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)));
    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length - 1, 'UTF-8')) . '…';
}

function is_hex_color($value): bool
{
    return is_string($value) && (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $value);
}

function clean_color($value, string $fallback): string
{
    return is_hex_color($value) ? strtolower($value) : $fallback;
}

/** ساخت نامک لاتین امن برای URL */
function slugify(string $text, string $prefix = 'item'): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string) $text, '-');
    if ($text === '') {
        $text = $prefix . '-' . substr(bin2hex(random_bytes(3)), 0, 5);
    }
    return substr($text, 0, 70);
}

function valid_slug(string $slug): bool
{
    return (bool) preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) && strlen($slug) <= 80;
}

function unique_slug(string $table, string $slug, ?int $ignoreId = null): string
{
    $allowed = ['restaurants', 'menus'];
    if (!in_array($table, $allowed, true)) {
        throw new InvalidArgumentException('جدول نامعتبر');
    }
    $base = $slug;
    $i = 2;
    while (true) {
        $sql = "SELECT COUNT(*) FROM {$table} WHERE slug = ?";
        $params = [$slug];
        if ($ignoreId) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }
        if ((int) q_val($sql, $params) === 0) {
            return $slug;
        }
        $slug = $base . '-' . $i;
        $i++;
    }
}

/**
 * آپلود امن تصویر. در صورت موفقیت نام فایل ذخیره‌شده را برمی‌گرداند.
 * خطاها در آرایه $errors ثبت می‌شوند.
 */
function upload_image(string $field, ?string &$errors = null, ?string $oldFile = null): ?string
{
    $errors = $errors ?? '';
    if (empty($_FILES[$field]) || !is_array($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    $uploadCode = (int) ($f['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($uploadCode !== UPLOAD_ERR_OK) {
        $messages = [
            UPLOAD_ERR_INI_SIZE  => 'حجم تصویر بیشتر از حد مجاز سرور است.',
            UPLOAD_ERR_FORM_SIZE => 'حجم تصویر بیشتر از حد مجاز فرم است.',
            UPLOAD_ERR_PARTIAL   => 'بارگذاری تصویر کامل نشد. دوباره تلاش کنید.',
            UPLOAD_ERR_NO_TMP_DIR => 'پوشه موقت بارگذاری روی سرور پیدا نشد.',
            UPLOAD_ERR_CANT_WRITE => 'ذخیره تصویر روی سرور ممکن نشد.',
            UPLOAD_ERR_EXTENSION  => 'بارگذاری تصویر توسط افزونه سرور متوقف شد.',
        ];
        $errors = $messages[$uploadCode] ?? 'بارگذاری تصویر ناموفق بود. دوباره تلاش کنید.';
        return null;
    }
    if (!is_uploaded_file((string) ($f['tmp_name'] ?? ''))) {
        $errors = 'بارگذاری تصویر ناموفق بود. دوباره تلاش کنید.';
        return null;
    }
    if ($f['size'] > config('max_upload')) {
        $errors = 'حجم تصویر باید کمتر از ۳ مگابایت باشد.';
        return null;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($f['tmp_name']);
    $exts = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($exts[$mime])) {
        $errors = 'فقط تصویر JPG، PNG یا WebP مجاز است.';
        return null;
    }
    $dir = config('upload_dir');
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    if (!is_dir($dir) || !is_writable($dir)) {
        $errors = 'پوشه ذخیره تصاویر روی سرور قابل نوشتن نیست.';
        return null;
    }
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $exts[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
        $errors = 'ذخیره تصویر روی سرور ممکن نشد.';
        return null;
    }
    if ($oldFile && !str_starts_with($oldFile, 'UI/')) {
        delete_upload($oldFile);
    }
    return $name;
}

function delete_upload(?string $file): void
{
    if (!$file || str_starts_with($file, 'UI/') || str_contains($file, '..') || str_contains($file, '/') || str_contains($file, '\\')) {
        return;
    }
    $path = config('upload_dir') . '/' . $file;
    if (is_file($path)) {
        @unlink($path);
    }
}

/** نمایش پیام‌های فلش */
function render_flashes(): string
{
    $html = '';
    foreach (take_flashes() as $f) {
        $type = in_array($f['type'], ['success', 'error', 'info', 'warning'], true) ? $f['type'] : 'info';
        $html .= '<div class="alert alert-' . $type . '" role="status">' . e($f['message']) . '</div>';
    }
    return $html;
}

function post_str(string $key, int $max = 500): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim(mb_substr($v, 0, $max + 1, 'UTF-8')) : '';
}

function get_int(string $key, int $default = 0): int
{
    return isset($_GET[$key]) ? (int) $_GET[$key] : $default;
}

function request_path(): string
{
    return $GLOBALS['route_path'] ?? '/';
}

/** دامنه کامل سایت به همراه BASE_URL (بدون اسلش انتهایی) */
function site_origin(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443');
    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host . BASE_URL;
}

/** آدرس مطلق (canonical، سایت‌مپ و داده ساختاریافته) */
function absolute_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return site_origin() . '/' . $path;
}

function is_active(string $path, bool $exact = false): bool
{
    $current = request_path();
    if ($exact) {
        return $current === $path;
    }
    return $current === $path || ($path !== '/' && str_starts_with($current, rtrim($path, '/') . '/'));
}

function view(string $file, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require $file;
}

function abort_404(string $message = 'صفحه مورد نظر پیدا نشد.'): void
{
    http_response_code(404);
    $pageTitle = 'صفحه پیدا نشد | ' . config('name');
    $pageDescription = 'صفحه مورد نظر در سامانه پیدا نشد.';
    require dirname(__DIR__) . '/UI/public/header.php';
    echo '<section class="section"><div class="container"><div class="empty-state empty-state-lg"><div class="empty-emoji"><i class="bi bi-egg-fried" aria-hidden="true"></i></div><h1>این صفحه از منو حذف شده!</h1><p>' . e($message) . '</p><a class="btn btn-primary" href="' . e(url()) . '">بازگشت به خانه</a></div></div></section>';
    require dirname(__DIR__) . '/UI/public/footer.php';
    exit;
}

function abort_403(string $message = 'شما به این بخش دسترسی ندارید.'): void
{
    http_response_code(403);
    $pageTitle = 'دسترسی غیرمجاز | ' . config('name');
    $pageDescription = 'دسترسی به این بخش مجاز نیست.';
    require dirname(__DIR__) . '/UI/public/header.php';
    echo '<section class="section"><div class="container"><div class="empty-state empty-state-lg"><div class="empty-emoji"><i class="bi bi-lock-fill" aria-hidden="true"></i></div><h1>این بخش خصوصی است</h1><p>' . e($message) . '</p><a class="btn btn-primary" href="' . e(url()) . '">بازگشت به خانه</a></div></div></section>';
    require dirname(__DIR__) . '/UI/public/footer.php';
    exit;
}
