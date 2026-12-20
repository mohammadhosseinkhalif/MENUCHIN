<?php
$appName = (string) config('name');
$appNameEn = (string) config('name_en');
$metaTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle : ($appName . ' | ' . config('tagline'));
$metaDesc = isset($pageDescription) && $pageDescription !== '' ? $pageDescription : (string) config('description');
$bodyClass = $bodyClass ?? '';
$current = request_path();
$canonicalUrl = isset($pageCanonical) && $pageCanonical !== '' ? $pageCanonical : absolute_url($current === '/' ? '' : ltrim($current, '/'));
$robotsMeta = $pageRobots ?? 'index, follow, max-image-preview:large';
$ogImage = isset($pageOgImage) && $pageOgImage !== '' ? $pageOgImage : absolute_url('UI/assets/img/brand/logo-192.png');
$ogType = isset($pageOgType) && $pageOgType !== '' ? $pageOgType : 'website';
$jsonLdList = $pageJsonLd ?? [];
if (isset($jsonLdList['@context'])) {
    $jsonLdList = [$jsonLdList];
}
$navItems = [
    ['label' => 'صفحه اصلی', 'href' => url(), 'active' => $current === '/'],
    ['label' => 'مشاهده قالب‌ها', 'href' => url('templates'), 'active' => is_active('/templates'), 'extra' => 'home-link'],
    ['label' => 'مشاهده رستوران‌ها', 'href' => url('restaurants'), 'active' => is_active('/restaurants') || is_active('/search'), 'extra' => 'home-link'],
    ['label' => 'توضیحات', 'href' => url('description'), 'active' => $current === '/description'],
    ['label' => 'درباره ما', 'href' => url('about'), 'active' => $current === '/about'],
    ['label' => 'تماس با ما', 'href' => url('contact'), 'active' => $current === '/contact'],
];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($metaTitle) ?></title>
    <meta name="description" content="<?= e($metaDesc) ?>">
    <?php if ($robotsMeta !== ''): ?><meta name="robots" content="<?= e($robotsMeta) ?>"><?php endif; ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <meta name="theme-color" content="#12101b">
    <meta property="og:site_name" content="<?= e($appName) ?>">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:title" content="<?= e($metaTitle) ?>">
    <meta property="og:description" content="<?= e($metaDesc) ?>">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($metaTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaDesc) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/brand/favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= e(asset('img/brand/favicon-48x48.png')) ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= e(asset('img/brand/favicon-96x96.png')) ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset('img/brand/favicon.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('img/brand/apple-touch-icon.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('UI/assets/fonts/fonts.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/public.css')) ?>?v=<?= (int) @filemtime(dirname(__DIR__) . '/assets/css/public.css') ?>">
    <link rel="stylesheet" href="<?= e(asset('css/pages.css')) ?>?v=<?= (int) @filemtime(dirname(__DIR__) . '/assets/css/pages.css') ?>">
    <link rel="stylesheet" href="<?= e(asset('css/brand.css')) ?>?v=<?= (int) @filemtime(dirname(__DIR__) . '/assets/css/brand.css') ?>">
    <script>document.documentElement.classList.add('js');</script>
    <?php foreach ($jsonLdList as $schemaItem): if (!is_array($schemaItem)) { continue; } ?>
    <script type="application/ld+json"><?= json_encode($schemaItem, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <?php endforeach; ?>
</head>
<body class="site <?= e($bodyClass) ?>">
<a class="skip-link" href="#main">پرش به محتوای اصلی</a>
<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url()) ?>" aria-label="<?= e($appName) ?> - صفحه اصلی">
            <span class="brand-mark"><img src="<?= e(asset('img/brand/logo.png')) ?>" alt="<?= e($appName) ?>"></span>
            <span class="brand-text">
                <strong><?= e($appName) ?></strong>
                <small><?= e($appNameEn) ?></small>
            </span>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="منوی اصلی">
            <?php foreach ($navItems as $item): ?>
                <a class="nav-link<?= $item['active'] ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
            <?php endforeach; ?>
            <div class="mobile-nav-cta">
                <a class="btn btn-yellow btn-block" href="<?= e(url('order')) ?>">ثبت سفارش منو</a>
                <a class="mobile-login" href="<?= e(url('login')) ?>">ورود مدیران رستوران‌ها</a>
            </div>
        </nav>

        <div class="header-actions">
            <a class="header-login" href="<?= e(url('login')) ?>">ورود</a>
            <a class="btn btn-primary btn-sm header-cta" href="<?= e(url('order')) ?>">ثبت سفارش منو</a>
            <button class="nav-toggle" type="button" aria-label="باز و بسته کردن منو" aria-controls="mainNav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
<div class="nav-backdrop" id="navBackdrop" hidden></div>
<?php $flashes = take_flashes(); ?>
<?php if ($flashes): ?>
    <div class="container flash-wrap">
        <?php foreach ($flashes as $f): $type = in_array($f['type'], ['success', 'error', 'info', 'warning'], true) ? $f['type'] : 'info'; ?>
            <div class="alert alert-<?= e($type) ?>" role="status"><?= e($f['message']) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<main id="main">
