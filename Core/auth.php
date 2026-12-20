<?php
/**
 * احراز هویت و کنترل دسترسی
 * ثبت‌نام عمومی وجود ندارد؛ حساب‌ها فقط توسط مالک سامانه ساخته می‌شوند.
 */

function current_admin(bool $refresh = false): ?array
{
    static $admin = false;
    if ($refresh) {
        $admin = false;
    }
    if ($admin !== false) {
        return $admin;
    }
    $id = $_SESSION['admin_id'] ?? null;
    if (!$id) {
        return $admin = null;
    }
    $row = q_one('SELECT id, username, restaurant_id, role FROM admins WHERE id = ?', [(int) $id]);
    if (!$row) {
        unset($_SESSION['admin_id']);
        return $admin = null;
    }
    return $admin = $row;
}

function is_super(): bool
{
    $a = current_admin();
    return $a && $a['role'] === 'super_admin';
}

function is_restaurant_admin(): bool
{
    $a = current_admin();
    return $a && $a['role'] === 'restaurant_admin' && (int) $a['restaurant_id'] > 0;
}

/** ورود امن؛ در صورت موفقیت true برمی‌گرداند */
function attempt_login(string $username, string $password): bool
{
    $username = trim($username);
    $row = q_one('SELECT * FROM admins WHERE username = ?', [$username]);
    if (!$row || !password_verify($password, $row['password'])) {
        // زمان پاسخ یکسان برای نام کاربری ناموجود
        password_verify($password, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
        return false;
    }
    if (password_needs_rehash($row['password'], PASSWORD_DEFAULT)) {
        q('UPDATE admins SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $row['id']]);
    }
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $row['id'];
    unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
    return true;
}

function logout_admin(): void
{
    unset($_SESSION['admin_id']);
    session_regenerate_id(true);
}

/** مسیر اصلی هر نقش */
function role_home(array $admin): string
{
    return $admin['role'] === 'super_admin' ? '/admin' : '/panel';
}

/** فقط مسیر داخلی مجاز برای بازگشت پس از ورود */
function safe_next(?string $next, string $fallback): string
{
    $next = (string) $next;
    if ($next !== '' && $next[0] === '/' && !str_starts_with($next, '//') && !str_contains($next, '\\') && !preg_match('/[\r\n]/', $next)) {
        return $next;
    }
    return $fallback;
}

function require_login(): array
{
    $admin = current_admin();
    if (!$admin) {
        $next = $_SERVER['REQUEST_URI'] ?? '/';
        // حذف BASE_URL از ابتدای مسیر برای next
        if (BASE_URL !== '' && str_starts_with($next, BASE_URL)) {
            $next = substr($next, strlen(BASE_URL));
        }
        $_SESSION['after_login'] = safe_next($next, '/');
        redirect('/login');
    }
    return $admin;
}

function require_super(): array
{
    $admin = require_login();
    if ($admin['role'] !== 'super_admin') {
        abort_403('این بخش فقط برای مدیر اصلی سامانه در دسترس است.');
    }
    return $admin;
}

function require_restaurant(): array
{
    $admin = require_login();
    if ($admin['role'] !== 'restaurant_admin' || (int) $admin['restaurant_id'] <= 0) {
        if ($admin['role'] === 'super_admin') {
            redirect('/admin');
        }
        abort_403('حساب شما به رستورانی متصل نیست.');
    }
    return $admin;
}

/** بررسی مالکیت رستوران برای مدیر رستوران */
function can_manage_restaurant(int $restaurantId): bool
{
    $a = current_admin();
    if (!$a) {
        return false;
    }
    if ($a['role'] === 'super_admin') {
        return true;
    }
    return $a['role'] === 'restaurant_admin' && (int) $a['restaurant_id'] === $restaurantId;
}
