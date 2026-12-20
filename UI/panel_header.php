<?php
/** سربرگ مشترک پنل مدیریت اصلی و پنل رستوران */
$admin = current_admin();
if (!$admin) {
    redirect('/login');
}
$panelRole = $panelRole ?? ($admin['role'] === 'super_admin' ? 'super' : 'restaurant');
$panelBase = $panelRole === 'super' ? '/admin' : '/panel';
$panelTitle = $panelTitle ?? 'داشبورد';
$panelSubtitle = $panelSubtitle ?? '';
$panelActive = $panelActive ?? '';
$panelRestaurant = null;
$panelMenuSlug = '';
if ($panelRole === 'restaurant') {
    $panelRestaurant = q_one(
        'SELECT r.*, c.name AS city_name FROM restaurants r LEFT JOIN cities c ON c.id = r.city_id WHERE r.id = ?',
        [(int) $admin['restaurant_id']]
    );
    if ($panelRestaurant) {
        $panelMenuSlug = (string) q_val('SELECT slug FROM menus WHERE restaurant_id = ?', [(int) $panelRestaurant['id']]);
    }
}
$newOrders = 0;
if ($panelRole === 'super') {
    $newOrders = (int) q_val("SELECT COUNT(*) FROM order_requests WHERE status = 'new'");
}
$currentPath = request_path();
$isRestSection = $panelRole === 'super' && ($currentPath === '/admin/restaurants' || str_starts_with($currentPath, '/admin/restaurant/'));
$isMenuSection = $panelRole === 'restaurant' && ($currentPath === '/panel/menu' || str_starts_with($currentPath, '/panel/product/'));
$isNewProduct = $panelRole === 'restaurant' && $currentPath === '/panel/product/new';

if ($panelRole === 'super') {
    $navGroups = [
        'نمای کلی' => [
            ['key' => 'dashboard', 'label' => 'داشبورد', 'href' => url('admin'), 'icon' => '<i class="bi bi-grid-1x2" aria-hidden="true"></i>', 'active' => $currentPath === '/admin'],
        ],
        'رستوران‌ها' => [
            ['key' => 'restaurants', 'label' => 'مدیریت رستوران‌ها', 'href' => url('admin/restaurants'), 'icon' => '<i class="bi bi-shop" aria-hidden="true"></i>', 'active' => $isRestSection],
            ['key' => 'orders', 'label' => 'درخواست‌های سفارش', 'href' => url('admin/orders'), 'icon' => '<i class="bi bi-inbox" aria-hidden="true"></i>', 'active' => $currentPath === '/admin/orders', 'badge' => $newOrders],
            ['key' => 'featured', 'label' => 'رستوران‌های برتر', 'href' => url('admin/featured'), 'icon' => '<i class="bi bi-star" aria-hidden="true"></i>', 'active' => $currentPath === '/admin/featured'],
        ],
        'محیط و تنظیمات' => [
            ['key' => 'templates', 'label' => 'مدیریت قالب‌ها', 'href' => url('admin/templates'), 'icon' => '<i class="bi bi-layout-text-window" aria-hidden="true"></i>', 'active' => $currentPath === '/admin/templates'],
            ['key' => 'locations', 'label' => 'استان‌ها و شهرها', 'href' => url('admin/locations'), 'icon' => '<i class="bi bi-geo-alt" aria-hidden="true"></i>', 'active' => $currentPath === '/admin/locations'],
            ['key' => 'responsive', 'label' => 'بررسی ریسپانسیو', 'href' => url('admin/responsive'), 'icon' => '<i class="bi bi-phone" aria-hidden="true"></i>', 'active' => $currentPath === '/admin/responsive'],
        ],
    ];
    $mobileNav = [
        ['label' => 'داشبورد', 'href' => url('admin'), 'icon' => '<i class="bi bi-grid-1x2" aria-hidden="true"></i>', 'active' => $currentPath === '/admin'],
        ['label' => 'رستوران‌ها', 'href' => url('admin/restaurants'), 'icon' => '<i class="bi bi-shop" aria-hidden="true"></i>', 'active' => $isRestSection],
        ['label' => 'سفارش‌ها', 'href' => url('admin/orders'), 'icon' => '<i class="bi bi-inbox" aria-hidden="true"></i>', 'active' => $currentPath === '/admin/orders', 'badge' => $newOrders],
    ];
} else {
    $navGroups = [
        'مدیریت رستوران' => [
            ['key' => 'dashboard', 'label' => 'داشبورد', 'href' => url('panel'), 'icon' => '<i class="bi bi-grid-1x2" aria-hidden="true"></i>', 'active' => $currentPath === '/panel'],
            ['key' => 'menu', 'label' => 'منوی من', 'href' => url('panel/menu'), 'icon' => '<i class="bi bi-journal-text" aria-hidden="true"></i>', 'active' => $isMenuSection],
            ['key' => 'info', 'label' => 'اطلاعات رستوران', 'href' => url('panel/info'), 'icon' => '<i class="bi bi-shop-window" aria-hidden="true"></i>', 'active' => $currentPath === '/panel/info'],
        ],
        'دسترسی سریع' => [
            ['key' => 'new-product', 'label' => 'افزودن غذای جدید', 'href' => url('panel/product/new'), 'icon' => '<i class="bi bi-plus-square" aria-hidden="true"></i>', 'active' => $isNewProduct],
        ],
    ];
    $mobileNav = [
        ['label' => 'داشبورد', 'href' => url('panel'), 'icon' => '<i class="bi bi-grid-1x2" aria-hidden="true"></i>', 'active' => $currentPath === '/panel'],
        ['label' => 'منوی من', 'href' => url('panel/menu'), 'icon' => '<i class="bi bi-journal-text" aria-hidden="true"></i>', 'active' => $isMenuSection && !$isNewProduct],
        ['label' => 'افزودن غذا', 'href' => url('panel/product/new'), 'icon' => '<i class="bi bi-plus-square" aria-hidden="true"></i>', 'active' => $isNewProduct],
        ['label' => 'اطلاعات', 'href' => url('panel/info'), 'icon' => '<i class="bi bi-shop-window" aria-hidden="true"></i>', 'active' => $currentPath === '/panel/info'],
    ];
}
$roleLabel = $panelRole === 'super' ? 'مدیر اصلی سامانه' : ($panelRestaurant['name'] ?? 'مدیر رستوران');
$userLabel = $panelRole === 'super' ? 'مدیر اصلی' : 'مدیر رستوران';
$pageTitle = $panelTitle . ' | پنل ' . config('name');
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?></title>
    <meta name="theme-color" content="#0f172a">
    <link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/brand/favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= e(asset('img/brand/favicon-48x48.png')) ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= e(asset('img/brand/favicon-96x96.png')) ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset('img/brand/favicon.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('img/brand/apple-touch-icon.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('UI/assets/fonts/fonts.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/panel.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/brand.css')) ?>">
</head>
<body class="panel-body">
<div class="panel-shell">
    <aside class="panel-sidebar" id="panelSidebar" aria-label="منوی پنل">
        <div class="panel-sidebar-head">
            <a class="panel-brand" href="<?= e(url($panelBase)) ?>">
                <span class="panel-brand-mark"><img src="<?= e(asset('img/brand/logo.png')) ?>" alt="<?= e(config('name')) ?>"></span>
                <span class="panel-brand-text"><strong><?= e(config('name')) ?></strong><small><?= e(config('name_en')) ?></small></span>
            </a>
            <div class="panel-context">
                <span><?= $panelRole === 'super' ? 'پنل مدیریت اصلی' : 'پنل رستوران' ?></span>
                <strong><?= e($roleLabel) ?></strong>
            </div>
        </div>
        <nav class="panel-nav" aria-label="بخش‌های پنل">
            <?php foreach ($navGroups as $groupLabel => $items): ?>
                <div class="panel-nav-group">
                    <span class="panel-nav-label"><?= e($groupLabel) ?></span>
                    <?php foreach ($items as $item): ?>
                        <a class="panel-nav-link<?= $item['active'] ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= $item['active'] ? ' aria-current="page"' : '' ?>>
                            <span class="panel-nav-icon" aria-hidden="true"><?= $item['icon'] ?></span>
                            <span><?= e($item['label']) ?></span>
                            <?php if (!empty($item['badge'])): ?><b class="panel-nav-badge"><?= fa_num($item['badge']) ?></b><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            <div class="panel-nav-group">
                <span class="panel-nav-label">دسترسی سریع</span>
                <?php if ($panelRole === 'restaurant' && $panelRestaurant && $panelMenuSlug !== ''): ?>
                    <a class="panel-nav-link" href="<?= e(url('menu/' . rawurlencode($panelMenuSlug) . '?preview=1')) ?>" target="_blank" rel="noopener">
                        <span class="panel-nav-icon" aria-hidden="true"><i class="bi bi-eye" aria-hidden="true"></i></span><span>پیش‌نمایش منو</span><span class="panel-nav-external">↗</span>
                    </a>
                <?php endif; ?>
                <a class="panel-nav-link" href="<?= e(url()) ?>" target="_blank" rel="noopener">
                    <span class="panel-nav-icon" aria-hidden="true"><i class="bi bi-globe2" aria-hidden="true"></i></span><span>مشاهده سایت</span><span class="panel-nav-external">↗</span>
                </a>
            </div>
        </nav>
        <div class="panel-sidebar-foot">
            <div class="panel-sidebar-user">
                <span class="panel-avatar"><?= e(mb_substr($admin['username'], 0, 1, 'UTF-8')) ?></span>
                <div><strong><?= e($admin['username']) ?></strong><small><?= e($userLabel) ?></small></div>
            </div>
            <form method="post" action="<?= e(url('logout')) ?>">
                <?= csrf_field() ?>
                <button class="panel-logout" type="submit"><span>خروج از حساب</span> <i class="bi bi-box-arrow-left" aria-hidden="true"></i></button>
            </form>
        </div>
    </aside>
    <div class="panel-overlay" id="panelOverlay" hidden></div>

    <div class="panel-main">
        <header class="panel-topbar">
            <button class="panel-toggle" id="panelToggle" type="button" aria-label="باز و بسته کردن منوی پنل" aria-controls="panelSidebar" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <div class="panel-heading">
                <h1><?= e($panelTitle) ?></h1>
                <?php if ($panelSubtitle !== ''): ?><p><?= e($panelSubtitle) ?></p><?php endif; ?>
            </div>
            <div class="panel-top-actions">
                <a class="panel-site-link" href="<?= e(url()) ?>" target="_blank" rel="noopener">مشاهده سایت ↗</a>
                <span class="panel-top-user"><span class="panel-avatar panel-avatar-sm"><?= e(mb_substr($admin['username'], 0, 1, 'UTF-8')) ?></span><span><?= e($admin['username']) ?></span></span>
                <form method="post" action="<?= e(url('logout')) ?>" style="margin:0">
                    <?= csrf_field() ?>
                    <button class="panel-top-logout" type="submit" title="خروج از حساب" aria-label="خروج از حساب"><i class="bi bi-box-arrow-left" aria-hidden="true"></i></button>
                </form>
            </div>
        </header>
        <div class="panel-content">
            <?= render_flashes() ?>
