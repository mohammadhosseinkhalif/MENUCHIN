<?php
/** ورود مدیران (بدون ثبت‌نام عمومی) */
if (current_admin()) {
    redirect(role_home(current_admin()));
}
$errors = [];
$username = '';
$lockedUntil = (int) ($_SESSION['login_locked_until'] ?? 0);
$locked = $lockedUntil > time();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $username = post_str('username', 60);
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    if ($locked) {
        $remaining = (int) ceil(($lockedUntil - time()) / 60);
        $errors[] = 'به دلیل تلاش‌های ناموفق زیاد، ورود موقتاً قفل شده است. لطفاً ' . fa_num(max(1, $remaining)) . ' دقیقه دیگر دوباره تلاش کنید.';
    } elseif ($username === '' || $password === '') {
        $errors[] = 'نام کاربری و رمز عبور را وارد کنید.';
    } elseif (attempt_login($username, $password)) {
        $next = $_SESSION['after_login'] ?? '';
        unset($_SESSION['after_login']);
        $admin = current_admin(true);
        redirect(safe_next(is_string($next) ? $next : '', $admin ? role_home($admin) : '/'));
    } else {
        $_SESSION['login_attempts'] = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= 5) {
            $_SESSION['login_locked_until'] = time() + 300;
            $_SESSION['login_attempts'] = 0;
            $errors[] = 'تلاش‌های ناموفق زیاد بود. ورود برای ۵ دقیقه قفل شد.';
        } else {
            $errors[] = 'نام کاربری یا رمز عبور درست نیست.';
        }
    }
}
$appName = (string) config('name');
$appNameEn = (string) config('name_en');
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>ورود مدیران | <?= e($appName) ?></title>
    <meta name="theme-color" content="#12101b">
    <link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/brand/favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= e(asset('img/brand/favicon-48x48.png')) ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= e(asset('img/brand/favicon-96x96.png')) ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset('img/brand/favicon.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('img/brand/apple-touch-icon.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('UI/assets/fonts/fonts.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/public.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/pages.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/brand.css')) ?>">
</head>
<body class="auth-body">
<div class="auth-shell">
    <section class="auth-side">
        <span class="auth-shape auth-shape-1" aria-hidden="true"></span>
        <span class="auth-shape auth-shape-2" aria-hidden="true"></span>
        <a class="brand brand-footer auth-brand" href="<?= e(url()) ?>">
            <span class="brand-mark"><img src="<?= e(asset('img/brand/logo.png')) ?>" alt="<?= e($appName) ?>"></span>
            <span class="brand-text"><strong><?= e($appName) ?></strong><small><?= e($appNameEn) ?></small></span>
        </a>
        <div class="auth-side-copy">
            <span class="auth-kicker">پنل مدیریت منوی دیجیتال</span>
            <h1>منوی رستورانت،<br><span>در دستان خودت!</span></h1>
            <p>محصولات را اضافه کن، قیمت‌ها را به‌روز کن، دسته‌بندی بساز و منوی دیجیتال رستورانت را همیشه تازه نگه دار.</p>
            <ul class="auth-features">
                <li><i><i class="bi bi-check-lg" aria-hidden="true"></i></i> مدیریت محصولات و دسته‌بندی‌ها</li>
                <li><i><i class="bi bi-check-lg" aria-hidden="true"></i></i> پیش‌نمایش زنده منو با قالب انتخابی</li>
                <li><i><i class="bi bi-check-lg" aria-hidden="true"></i></i> تغییر سریع قیمت و وضعیت نمایش غذاها</li>
                <li><i><i class="bi bi-check-lg" aria-hidden="true"></i></i> دسترسی امن و اختصاصی برای هر رستوران</li>
            </ul>
        </div>
        <a class="auth-back" href="<?= e(url()) ?>">بازگشت به سایت <span aria-hidden="true">←</span></a>
    </section>

    <section class="auth-main">
        <div class="auth-card">
            <span class="auth-lock"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
            <h2>ورود به پنل مدیریت</h2>
            <p class="auth-lead">نام کاربری و رمز عبور خود را وارد کنید. حساب‌های مدیریتی فقط توسط مدیر سامانه ساخته می‌شوند و امکان ثبت‌نام عمومی وجود ندارد.</p>

            <?php if ($errors): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('login')) ?>" autocomplete="on">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="username">نام کاربری</label>
                    <input type="text" id="username" name="username" value="<?= e($username) ?>" required maxlength="60" autocomplete="username" dir="ltr" placeholder="username" autofocus>
                </div>
                <div class="field">
                    <label for="password">رمز عبور</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" dir="ltr" placeholder="••••••••">
                </div>
                <button class="btn btn-primary btn-lg btn-block" type="submit" <?= $locked ? 'disabled' : '' ?>>ورود به پنل <span aria-hidden="true">←</span></button>
            </form>

            <div class="auth-help">
                <span>رمز عبور را فراموش کرده‌اید؟</span>
                <p>با مدیر سامانه یا پشتیبانی تماس بگیرید تا رمز عبور جدید برای شما ثبت شود.</p>
                <a href="<?= e(url('contact')) ?>">راه‌های تماس با پشتیبانی</a>
            </div>
            <p class="auth-demo-note">ورود مدیر اصلی و مدیران رستوران‌ها از همین صفحه انجام می‌شود؛ هر کاربر پس از ورود به پنل مناسب نقش خود هدایت می‌شود.</p>
        </div>
    </section>
</div>
</body>
</html>
