<?php
/** سربرگ مشترک قالب‌های منو (در محدوده closure قالب اجرا می‌شود) */
$r = $ctx['restaurant'];
$t = $ctx['template'];
$th = $ctx['theme'];
$fontMap = theme_fonts();
$fontFamily = $fontMap[$th['font']]['family'] ?? "'Vazirmatn', Tahoma, sans-serif";
$docTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle : ($r['name'] . ' | منوی دیجیتال');
$docDesc = isset($pageDescription) && $pageDescription !== '' ? $pageDescription : excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($docTitle) ?></title>
    <meta name="description" content="<?= e($docDesc) ?>">
    <meta name="theme-color" content="<?= e($th['bg']) ?>">
    <link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(url('UI/assets/img/brand/favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= e(url('UI/assets/img/brand/favicon-48x48.png')) ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= e(url('UI/assets/img/brand/favicon-96x96.png')) ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(url('UI/assets/img/brand/favicon.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(url('UI/assets/img/brand/apple-touch-icon.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('UI/assets/fonts/fonts.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('UI/assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('UI/themes/_shared/menu-common.css')) ?>">
    <link rel="stylesheet" href="<?= e($t['css_url']) ?>">
    <style>
        /* حذف اسکرول‌بار اضافی در پیش‌نمایش‌های موبایلی قالب‌ها بدون قطع اسکرول لمسی */
        html { scrollbar-width: none; -ms-overflow-style: none; }
        html::-webkit-scrollbar { display: none; width: 0; height: 0; }
        :root {
            --primary: <?= e($th['primary']) ?>;
            --accent: <?= e($th['accent']) ?>;
            --bg: <?= e($th['bg']) ?>;
            --text: <?= e($th['text']) ?>;
            --font: <?= $fontFamily ?>;
            --muted: #6f6a78;
            --muted: color-mix(in srgb, var(--text) 68%, var(--bg));
            --primary-ink: var(--primary);
            --primary-ink: color-mix(in srgb, var(--primary) 68%, var(--text));
            --accent-ink: var(--accent);
            --accent-ink: color-mix(in srgb, var(--accent) 58%, var(--text));
            --line: #e6e1da;
            --line: color-mix(in srgb, var(--text) 14%, var(--bg));
            --surface: #ffffff;
            --surface: color-mix(in srgb, var(--bg) 93%, var(--text));
            --soft: #f4f1fb;
            --soft: color-mix(in srgb, var(--primary) 9%, var(--bg));
        }
    </style>
</head>
<body class="tpl-body tpl-<?= e($t['slug']) ?><?= !empty($ctx['focus_product']) ? ' is-product-page' : '' ?>">
