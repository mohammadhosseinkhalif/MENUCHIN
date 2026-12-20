<?php
/**
 * نصب‌کننده سامانه
 * فقط یک بار اجرا می‌شود. پس از نصب، فایل install.lock ساخته می‌شود و این صفحه غیرفعال می‌ماند.
 * حساب کاربری پیش‌فرض وجود ندارد؛ مدیر اصلی را خود مالک در فرم نصب تعیین می‌کند.
 */
declare(strict_types=1);

$appRoot = dirname(__DIR__);
$selfDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Setup'));
$appBase = rtrim(str_replace('\\', '/', dirname($selfDir)), '/');
if ($appBase === '.' || $appBase === '/') {
    $appBase = '';
}
define('BASE_URL', $appBase);

require_once $appRoot . '/Core/db.php';
require_once $appRoot . '/Core/helpers.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => ($appBase === '' ? '/' : $appBase . '/')]);
    session_start();
}

$lockFile = __DIR__ . '/install.lock';
$localConfig = $appRoot . '/Core/config.local.php';
$projectName = (string) config('name', 'منوچین');

if (is_file($lockFile)) {
    http_response_code(403);
    $installed = true;
} else {
    $installed = false;
}

$errors = [];
$success = false;
$cfg = config();
$form = [
    'host' => (string) $cfg['db']['host'],
    'port' => (string) $cfg['db']['port'],
    'name' => (string) $cfg['db']['name'],
    'user' => (string) $cfg['db']['user'],
    'pass' => (string) $cfg['db']['pass'],
    'admin_user' => '',
    'admin_pass' => '',
    'admin_pass2' => '',
    'demo' => '1',
];

if (!$installed && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    foreach (['host', 'port', 'name', 'user', 'admin_user', 'admin_pass', 'admin_pass2'] as $k) {
        $form[$k] = post_str($k, 200);
    }
    $form['pass'] = isset($_POST['pass']) && is_string($_POST['pass']) ? $_POST['pass'] : '';
    $form['demo'] = isset($_POST['demo']) ? '1' : '0';

    $host = $form['host'];
    $port = (int) en_digits($form['port']);
    $dbName = $form['name'];
    $dbUser = $form['user'];
    $dbPass = $form['pass'];
    $adminUser = $form['admin_user'];
    $adminPass = $form['admin_pass'];

    if ($host === '' || !preg_match('/^[a-zA-Z0-9.\-:]+$/', $host)) {
        $errors[] = 'نام میزبان دیتابیس معتبر نیست.';
    }
    if ($port < 1 || $port > 65535) {
        $errors[] = 'پورت دیتابیس معتبر نیست.';
    }
    if (!preg_match('/^[A-Za-z0-9_]{2,50}$/', $dbName)) {
        $errors[] = 'نام دیتابیس فقط می‌تواند شامل حروف انگلیسی، عدد و زیرخط باشد.';
    }
    if ($dbUser === '') {
        $errors[] = 'نام کاربری دیتابیس را وارد کنید.';
    }
    if (!preg_match('/^[A-Za-z0-9_.\-]{3,30}$/', $adminUser)) {
        $errors[] = 'نام کاربری مدیر باید ۳ تا ۳۰ کاراکتر انگلیسی، عدد، نقطه، خط تیره یا زیرخط باشد.';
    }
    if (strlen($adminPass) < 8) {
        $errors[] = 'رمز عبور مدیر باید حداقل ۸ کاراکتر باشد.';
    }
    if ($adminPass !== $form['admin_pass2']) {
        $errors[] = 'تکرار رمز عبور با رمز عبور یکسان نیست.';
    }
    if (!$errors && file_exists($localConfig) && !is_writable($localConfig)) {
        $errors[] = 'فایل Core/config.local.php قابل نوشتن نیست. دسترسی نوشتن را بررسی کنید.';
    }
    if (!$errors && !is_writable($appRoot . '/Core')) {
        $errors[] = 'پوشه Core قابل نوشتن نیست. دسترسی نوشتن را بررسی کنید.';
    }

    $pdo = null;
    if (!$errors) {
        try {
            $pdo = new PDO('mysql:host=' . $host . ';port=' . $port . ';charset=utf8mb4', $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . $dbName . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo->exec('USE `' . $dbName . '`');
        } catch (Throwable $e) {
            $errors[] = 'اتصال به دیتابیس ناموفق بود. مشخصات را بررسی کنید و مطمئن شوید MySQL روشن است.';
            $pdo = null;
        }
    }

    if (!$errors && $pdo) {
        try {
            $sql = (string) file_get_contents($appRoot . '/Database/schema.sql');
            $statements = preg_split('/;\s*(?:\r?\n|$)/', $sql) ?: [];
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if ($statement !== '' && !str_starts_with($statement, '--')) {
                    $pdo->exec($statement);
                }
            }

            // ذخیره تنظیمات اتصال برای استفاده سامانه
            $export = "<?php\n// این فایل به‌صورت خودکار توسط نصب‌کننده ساخته شده است.\nreturn [\n    'db' => [\n"
                . "        'host' => " . var_export($host, true) . ",\n"
                . "        'port' => " . var_export($port, true) . ",\n"
                . "        'name' => " . var_export($dbName, true) . ",\n"
                . "        'user' => " . var_export($dbUser, true) . ",\n"
                . "        'pass' => " . var_export($dbPass, true) . ",\n"
                . "    ],\n];\n";
            if (file_put_contents($localConfig, $export, LOCK_EX) === false) {
                throw new RuntimeException('ذخیره فایل تنظیمات ممکن نشد.');
            }
            config(null, null, true);

            // استان‌ها و شهرها
            $locations = require $appRoot . '/Database/locations.php';
            $provinceIds = [];
            $cityIds = [];
            $findProvince = $pdo->prepare('SELECT id FROM provinces WHERE name = ?');
            $insProvince = $pdo->prepare('INSERT INTO provinces (name, slug) VALUES (?, ?)');
            $findCity = $pdo->prepare('SELECT id FROM cities WHERE province_id = ? AND name = ?');
            $insCity = $pdo->prepare('INSERT INTO cities (province_id, name) VALUES (?, ?)');
            foreach ($locations as $prov) {
                $findProvince->execute([$prov['name']]);
                $pid = $findProvince->fetchColumn();
                if (!$pid) {
                    $insProvince->execute([$prov['name'], $prov['slug']]);
                    $pid = $pdo->lastInsertId();
                }
                $provinceIds[$prov['name']] = (int) $pid;
                foreach ($prov['cities'] as $cityName) {
                    $findCity->execute([$pid, $cityName]);
                    $cid = $findCity->fetchColumn();
                    if (!$cid) {
                        $insCity->execute([$pid, $cityName]);
                        $cid = $pdo->lastInsertId();
                    }
                    $cityIds[$cityName] = (int) $cid;
                }
            }

            // ثبت قالب‌های موجود در پوشه Templates
            $insTemplate = $pdo->prepare('INSERT INTO templates (slug, name, tagline, category, layout, description, is_active) VALUES (?,?,?,?,?,?,1)
                ON DUPLICATE KEY UPDATE name = VALUES(name), tagline = VALUES(tagline), category = VALUES(category), layout = VALUES(layout), description = VALUES(description)');
            foreach (glob($appRoot . '/UI/themes/*', GLOB_ONLYDIR) ?: [] as $dir) {
                $slug = basename($dir);
                if ($slug === '_shared' || $slug[0] === '.') {
                    continue;
                }
                $json = $dir . '/template.json';
                if (!is_file($json) || !is_file($dir . '/template.php')) {
                    continue;
                }
                $meta = json_decode((string) file_get_contents($json), true);
                if (!is_array($meta)) {
                    continue;
                }
                $insTemplate->execute([$slug, $meta['name'] ?? $slug, $meta['tagline'] ?? '', $meta['category'] ?? '', $meta['layout'] ?? '', $meta['description'] ?? '']);
            }

            // حساب مدیر اصلی (بدون حساب پیش‌فرض)
            $hash = password_hash($adminPass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, password, restaurant_id, role) VALUES (?, ?, NULL, 'super_admin')
                ON DUPLICATE KEY UPDATE password = VALUES(password), role = 'super_admin', restaurant_id = NULL");
            $stmt->execute([$adminUser, $hash]);

            // داده نمونه (اختیاری)
            if ($form['demo'] === '1') {
                $hasRestaurants = (int) $pdo->query('SELECT COUNT(*) FROM restaurants')->fetchColumn();
                if ($hasRestaurants === 0) {
                    require_once $appRoot . '/Database/demo.php';
                    seed_demo($pdo, $provinceIds, $cityIds);
                }
            }

            // پوشه آپلود
            $uploadDir = $appRoot . '/UI/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            if (!is_file($uploadDir . '/.htaccess')) {
                file_put_contents($uploadDir . '/.htaccess', "<FilesMatch \"\\.(php|phtml|phar)$\">\n  Require all denied\n</FilesMatch>\nOptions -Indexes\n");
            }

            // غیرفعال‌سازی نصب‌کننده
            if (file_put_contents($lockFile, 'installed_at=' . date('c') . "\n", LOCK_EX) === false) {
                throw new RuntimeException('ساخت فایل قفل نصب ممکن نشد. دسترسی پوشه Setup را بررسی کنید.');
            }
            $success = true;
        } catch (Throwable $e) {
            $errors[] = 'نصب کامل نشد: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>نصب <?= e($projectName) ?> | <?= e(config('name_en')) ?></title>
    <link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(url('UI/assets/img/brand/favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= e(url('UI/assets/img/brand/favicon-48x48.png')) ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= e(url('UI/assets/img/brand/favicon-96x96.png')) ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(url('UI/assets/img/brand/favicon.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(url('UI/assets/img/brand/apple-touch-icon.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('UI/assets/fonts/fonts.css')) ?>">
    <style>
        :root { --violet:#5b2be0; --yellow:#ffd21e; --ink:#12101b; --red:#ff3b4e; --cream:#fff9ee; --muted:#6d6880; --line:#e8e2d8; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Vazirmatn',Tahoma,sans-serif; background:var(--ink); color:#fff; min-height:100vh; padding:32px 16px; background-image:radial-gradient(circle at 90% 5%, rgba(91,43,224,.5), transparent 35%), radial-gradient(circle at 5% 95%, rgba(255,210,30,.16), transparent 30%); }
        a { color: inherit; }
        .wrap { max-width: 860px; margin: 0 auto; }
        .brand { display:flex; align-items:center; gap:14px; margin-bottom:24px; }
        .brand img { width:64px; height:64px; border-radius:18px; background:#fff; object-fit:contain; padding:5px; }
        .brand strong { font-family:'Lalezar', 'Vazirmatn', sans-serif; font-size:32px; font-weight:400; line-height:1; display:block; }
        .brand span { font-size:12px; letter-spacing:4px; color:var(--yellow); }
        .card { background:#fff; color:var(--ink); border-radius:28px; padding:28px; box-shadow:0 24px 60px rgba(0,0,0,.35); }
        h1 { margin:0 0 8px; font-size:clamp(24px,4vw,34px); }
        .lead { color:var(--muted); margin:0 0 22px; line-height:1.9; }
        .grid { display:grid; grid-template-columns:repeat(2,1fr); gap:16px; }
        .full { grid-column:1/-1; }
        label { display:block; font-weight:600; font-size:14px; margin-bottom:7px; }
        input[type=text], input[type=password], input[type=number] { width:100%; padding:12px 14px; border:1.5px solid var(--line); border-radius:14px; font:inherit; background:#fdfcf9; outline:none; direction:ltr; text-align:left; }
        input:focus { border-color:var(--violet); box-shadow:0 0 0 4px rgba(91,43,224,.1); }
        .hint { font-size:12px; color:var(--muted); margin-top:6px; }
        fieldset { border:0; padding:0; margin:24px 0 0; }
        legend { font-weight:800; font-size:16px; margin-bottom:14px; display:flex; align-items:center; gap:8px; }
        legend i { width:26px; height:26px; border-radius:9px; background:var(--yellow); display:inline-grid; place-items:center; font-style:normal; font-size:13px; }
        .check { display:flex; align-items:flex-start; gap:10px; background:var(--cream); padding:14px; border-radius:14px; }
        .check input { width:18px; height:18px; margin-top:3px; accent-color:var(--violet); }
        .alert { border-radius:14px; padding:14px 16px; margin-bottom:18px; font-size:14px; line-height:1.8; }
        .alert-error { background:#fff0f2; color:#9d1425; border:1px solid #ffd3d9; }
        .alert-success { background:#edfbf3; color:#0f6b3c; border:1px solid #bfe8d1; }
        .alert ul { margin:0; padding-right:18px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; border:0; cursor:pointer; text-decoration:none; background:var(--violet); color:#fff; font:inherit; font-weight:800; padding:14px 26px; border-radius:16px; margin-top:22px; transition:.2s; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 12px 24px rgba(91,43,224,.3); }
        .btn-yellow { background:var(--yellow); color:var(--ink); }
        .steps { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px; }
        .steps span { background:#f3f0ff; color:var(--violet); padding:6px 12px; border-radius:99px; font-size:12px; font-weight:700; }
        .note { background:#fff8e6; border:1px solid #ffe3a3; color:#775200; padding:12px 14px; border-radius:14px; font-size:13px; line-height:1.8; margin-top:16px; }
        .success-box { text-align:center; padding:16px 0; }
        .success-box .emoji { font-size:56px; }
        @media(max-width:640px){ .grid{grid-template-columns:1fr} .card{padding:20px; border-radius:22px} }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">
        <img src="<?= e(url('UI/assets/img/brand/logo.png')) ?>" alt="<?= e($projectName) ?>">
        <div><strong><?= e($projectName) ?></strong><span><?= e(config('name_en')) ?></span></div>
    </div>

    <div class="card">
        <?php if ($installed): ?>
            <div class="success-box">
                <div class="emoji">🔐</div>
                <h1>نصب‌کننده غیرفعال است</h1>
                <p class="lead"><?= e($projectName) ?> قبلاً نصب شده است. برای نصب مجدد باید فایل <code>Setup/install.lock</code> را از روی سرور حذف کنید.</p>
                <a class="btn btn-yellow" href="<?= e(url()) ?>">ورود به سایت</a>
            </div>
        <?php elseif ($success): ?>
            <div class="success-box">
                <div class="emoji">🎉</div>
                <h1>نصب با موفقیت انجام شد</h1>
                <p class="lead">دیتابیس ساخته شد، قالب‌ها و اطلاعات اولیه آماده شدند و نصب‌کننده غیرفعال شد. حالا می‌توانید وارد پنل مدیریت شوید.</p>
                <a class="btn btn-yellow" href="<?= e(url()) ?>">مشاهده سایت</a>
                <a class="btn" href="<?= e(url('login')) ?>">ورود به پنل مدیریت</a>
                <div class="note">برای امنیت بیشتر، پس از ورود، رمز عبور را در اختیار افراد غیرمجاز قرار ندهید. امکان ثبت‌نام عمومی وجود ندارد.</div>
            </div>
        <?php else: ?>
            <h1>نصب <?= e($projectName) ?></h1>
            <p class="lead">در چند مرحله سامانه را روی سرور خود راه‌اندازی کنید. مشخصات دیتابیس MySQL و حساب مدیر اصلی را وارد کنید. هیچ حساب پیش‌فرضی ساخته نمی‌شود.</p>
            <div class="steps"><span>۱. ساخت دیتابیس</span><span>۲. ساخت جدول‌ها</span><span>۳. استان‌ها و شهرها</span><span>۴. قالب‌ها</span><span>۵. مدیر اصلی</span><span>۶. غیرفعال‌سازی نصب</span></div>

            <?php if ($errors): ?>
                <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <form method="post" autocomplete="off">
                <?= csrf_field() ?>
                <fieldset>
                    <legend><i>۱</i> مشخصات دیتابیس MySQL</legend>
                    <div class="grid">
                        <div><label for="host">میزبان (Host)</label><input id="host" name="host" type="text" value="<?= e($form['host']) ?>" required></div>
                        <div><label for="port">پورت</label><input id="port" name="port" type="number" value="<?= e($form['port']) ?>" required></div>
                        <div><label for="name">نام دیتابیس</label><input id="name" name="name" type="text" value="<?= e($form['name']) ?>" required></div>
                        <div><label for="user">نام کاربری دیتابیس</label><input id="user" name="user" type="text" value="<?= e($form['user']) ?>" required></div>
                        <div><label for="pass">رمز عبور دیتابیس</label><input id="pass" name="pass" type="password" value="<?= e($form['pass']) ?>" autocomplete="new-password"><div class="hint">در XAMPP معمولاً خالی است.</div></div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend><i>۲</i> حساب مدیر اصلی (Super Admin)</legend>
                    <div class="grid">
                        <div><label for="admin_user">نام کاربری</label><input id="admin_user" name="admin_user" type="text" value="<?= e($form['admin_user']) ?>" required><div class="hint">فقط حروف انگلیسی، عدد، نقطه، خط تیره و زیرخط</div></div>
                        <div><label for="admin_pass">رمز عبور</label><input id="admin_pass" name="admin_pass" type="password" required minlength="8" autocomplete="new-password"><div class="hint">حداقل ۸ کاراکتر</div></div>
                        <div><label for="admin_pass2">تکرار رمز عبور</label><input id="admin_pass2" name="admin_pass2" type="password" required minlength="8" autocomplete="new-password"></div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend><i>۳</i> محتوای اولیه</legend>
                    <label class="check"><input type="checkbox" name="demo" value="1" <?= $form['demo'] === '1' ? 'checked' : '' ?>><span><strong>نصب داده‌های نمونه (پیشنهادی)</strong><br><small>چهار رستوران نمونه با منوی کامل، محصولات و تصاویر اضافه می‌شود تا سایت از ابتدا کامل به نظر برسد. بعداً می‌توانید آن‌ها را حذف یا ویرایش کنید.</small></span></label>
                    <div class="note">اطلاعات استان‌ها و شهرها و همچنین همه قالب‌های پوشه <code>Templates</code> در هر صورت ثبت می‌شوند. پس از نصب، این نصب‌کننده به‌طور خودکار غیرفعال می‌شود.</div>
                </fieldset>

                <button class="btn btn-yellow" type="submit">شروع نصب و راه‌اندازی</button>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
