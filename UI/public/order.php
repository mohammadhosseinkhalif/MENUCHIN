<?php
/** ثبت سفارش ساخت منو (بدون ایجاد حساب کاربری) */
require_once dirname(__DIR__, 2) . '/Core/order.php';
$provinces = q_all('SELECT id, name FROM provinces ORDER BY name');
$cities = q_all('SELECT id, province_id, name FROM cities ORDER BY name');
$templates = templates_all(false, true);
$presets = theme_presets();
$fonts = theme_fonts();
$errors = [];

$successId = get_int('success');
$showSuccess = $successId > 0 && !empty($_SESSION['order_success_id']) && (int) $_SESSION['order_success_id'] === $successId;
if ($showSuccess) {
    unset($_SESSION['order_success_id']);
}

$defaultTemplate = 'minimal';
$templateParam = isset($_GET['template']) && is_string($_GET['template']) ? $_GET['template'] : '';
if ($templateParam !== '' && template_get($templateParam, true)) {
    $defaultTemplate = $templateParam;
} elseif ($templates) {
    $defaultTemplate = $templates[0]['slug'];
}
$defaultColor = isset($_GET['color']) && is_string($_GET['color']) && isset($presets[$_GET['color']]) ? $_GET['color'] : 'energy';

$existingDraft = order_draft_get();
$logoFile = (string) ($existingDraft['logo'] ?? '');
$menuBgFile = (string) ($existingDraft['menu_bg'] ?? '');

$form = order_form_defaults();
$form['template_slug'] = $defaultTemplate;
$form['color_style'] = $defaultColor;

$draftFields = [
    'restaurant_name', 'contact_name', 'phone', 'province_id', 'city_id', 'address', 'cuisine', 'working_hours',
    'instagram', 'description', 'notes', 'menu_title', 'template_slug', 'color_style',
    'theme_font', 'theme_image_size', 'theme_product_layout', 'theme_category_style',
];

// بازگشت از پیش‌نمایش برای ویرایش اطلاعات
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && ($_GET['edit'] ?? '') === '1') {
    $draft = order_draft_get();
    if ($draft) {
        foreach ($draftFields as $k) {
            $form[$k] = (string) ($draft[$k] ?? $form[$k]);
        }
        $form['consent'] = true;
        if ($form['template_slug'] !== '' && !template_get($form['template_slug'], true)) {
            $form['template_slug'] = $defaultTemplate;
        }
        $logoFile = (string) ($draft['logo'] ?? '');
        $menuBgFile = (string) ($draft['menu_bg'] ?? '');
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !$showSuccess) {
    csrf_check();
    $action = post_str('action', 20);

    if ($action === 'confirm') {
        // ثبت نهایی پس از تأیید پیش‌نمایش کامل
        $draft = order_draft_get();
        if (!$draft) {
            flash('error', 'اطلاعات سفارش در دسترس نیست. لطفاً فرم را دوباره تکمیل کنید.');
            redirect('order');
        }
        [$data, $draftErrors] = order_validate($draft);
        if ($draftErrors) {
            flash('error', implode(' ', $draftErrors));
            redirect('order?edit=1');
        }
        try {
            $pdo = db();
            $pdo->beginTransaction();
            q(
                'INSERT INTO order_requests (restaurant_name, contact_name, phone, province_id, city_id, address, cuisine, working_hours, instagram, logo, menu_bg, menu_title, description, notes, template_slug, color_style, theme_font, theme_image_size, theme_product_layout, theme_category_style, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $data['restaurant_name'], $data['contact_name'], $data['phone'], (int) $data['province_id'], (int) $data['city_id'],
                    $data['address'], $data['cuisine'], $data['working_hours'], $data['instagram'],
                    (string) ($draft['logo'] ?? ''), (string) ($draft['menu_bg'] ?? ''), $data['menu_title'],
                    $data['description'], $data['notes'], $data['template_slug'], $data['color_style'],
                    $data['theme_font'], $data['theme_image_size'], $data['theme_product_layout'], $data['theme_category_style'], 'new',
                ]
            );
            $newId = (int) $pdo->lastInsertId();
            $check = q_one('SELECT id FROM order_requests WHERE id = ?', [$newId]);
            if (!$check) {
                throw new RuntimeException('order insert check failed');
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('error', 'ثبت سفارش انجام نشد. لطفاً دوباره تلاش کنید.');
            redirect('order?edit=1');
        }
        order_draft_clear(false);
        $_SESSION['order_success_id'] = $newId;
        redirect('order?success=' . $newId);
    }

    $input = order_read_input();
    $form = array_merge($form, $input);
    $form['consent'] = isset($_POST['consent']);
    if (post_str('website', 100) !== '') {
        $errors[] = 'ارسال شما نامعتبر بود. لطفاً دوباره تلاش کنید.';
    }
    [$data, $valErrors] = order_validate(array_merge($input, ['consent' => $form['consent']]));
    $errors = array_merge($errors, $valErrors);

    if (!$errors) {
        // آپلود لوگو و تصویر پس‌زمینه بعد از اعتبارسنجی اطلاعات
        $uploadErrors = [];
        $newLogo = null;
        $newMenuBg = null;
        $uploadError = '';
        $newLogo = upload_image('logo', $uploadError);
        if ($uploadError !== '') {
            $uploadErrors[] = 'لوگوی رستوران: ' . $uploadError;
        }
        $uploadError = '';
        $newMenuBg = upload_image('menu_bg', $uploadError);
        if ($uploadError !== '') {
            $uploadErrors[] = 'تصویر پس‌زمینه منو: ' . $uploadError;
        }
        if ($uploadErrors) {
            if ($newLogo) { delete_upload($newLogo); }
            if ($newMenuBg) { delete_upload($newMenuBg); }
            $errors = array_merge($errors, $uploadErrors);
        } else {
            if ($newLogo !== null) {
                if ($logoFile !== '' && $logoFile !== $newLogo) { delete_upload($logoFile); }
                $logoFile = $newLogo;
            } elseif (isset($_POST['remove_logo']) && $logoFile !== '') {
                delete_upload($logoFile);
                $logoFile = '';
            }
            if ($newMenuBg !== null) {
                if ($menuBgFile !== '' && $menuBgFile !== $newMenuBg) { delete_upload($menuBgFile); }
                $menuBgFile = $newMenuBg;
            } elseif (isset($_POST['remove_menu_bg']) && $menuBgFile !== '') {
                delete_upload($menuBgFile);
                $menuBgFile = '';
            }
            $data['logo'] = $logoFile;
            $data['menu_bg'] = $menuBgFile;
            order_draft_set($data);
            redirect('order/preview');
        }
    }
}

$selectedTpl = template_get($form['template_slug']) ?: ($templates[0] ?? template_read_meta('minimal'));
$tplDefaults = $selectedTpl['defaults'] ?? template_default_meta('minimal')['defaults'];
foreach (['theme_font' => 'font', 'theme_image_size' => 'image_size', 'theme_product_layout' => 'product_layout', 'theme_category_style' => 'category_style'] as $formKey => $defaultKey) {
    if (($form[$formKey] ?? '') === '') {
        $form[$formKey] = (string) $tplDefaults[$defaultKey];
    }
}
if (!isset($fonts[$form['theme_font']])) {
    $form['theme_font'] = (string) $tplDefaults['font'];
}
$previewUrl = $selectedTpl['preview_url'];
$selectedProvince = (int) $form['province_id'];
$selectedCity = (int) $form['city_id'];
$citiesForJs = array_map(fn($c) => ['id' => (int) $c['id'], 'province_id' => (int) $c['province_id'], 'name' => $c['name']], $cities);
$logoUrl = image_url($logoFile);
$menuBgUrl = image_url($menuBgFile);
$pageTitle = 'ساخت منوی آنلاین رستوران و کافه | ثبت سفارش منو | ' . config('name');
$pageDescription = 'همین حالا ساخت منوی آنلاین رستوران یا کافه خود را سفارش دهید: ثبت مشخصات، آیدی اینستاگرام، لوگو، تصویر پس‌زمینه، انتخاب قالب و سبک رنگ در یک فرم ساده و بدون نیاز به برنامه‌نویسی.';
$bodyClass = 'page-order';
$extraScripts = [asset('js/order.js')];
require __DIR__ . '/header.php';
?>

<?php if ($showSuccess): ?>
<section class="order-success-section">
    <div class="container">
        <div class="order-success-card">
            <span class="order-success-emoji"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></span>
            <span class="order-success-kicker">درخواست شما ثبت شد</span>
            <h1>قدم اول با موفقیت برداشته شد!</h1>
            <p>درخواست ساخت منوی دیجیتال شما با کد پیگیری <b><?= fa_num($successId) ?></b> ثبت شد. مشخصات رستوران، لوگو، تصویر پس‌زمینه و قالب انتخابی شما ذخیره شد. کارشناسان ما در اولین فرصت با شما تماس می‌گیرند تا لیست غذاها و قیمت‌ها را هماهنگ کنند.</p>
            <div class="order-success-steps">
                <div><b>۱</b><span>بررسی درخواست و اطلاعات ثبت‌شده توسط تیم <?= e(config('name')) ?></span></div>
                <div><b>۲</b><span>تماس برای تکمیل لیست غذاها و قیمت‌ها</span></div>
                <div><b>۳</b><span>ساخت و تحویل لینک اختصاصی منوی شما</span></div>
            </div>
            <div class="order-success-actions">
                <a class="btn btn-primary btn-lg" href="<?= e(url('templates')) ?>">دیدن قالب‌ها تا اطلاع بعدی</a>
                <a class="btn btn-outline btn-lg" href="<?= e(url()) ?>">بازگشت به صفحه اصلی</a>
            </div>
            <p class="order-success-note">کد پیگیری را نزد خود نگه دارید. ثبت این فرم به معنی ایجاد حساب کاربری نیست؛ حساب پنل رستوران و نامک لینک توسط مدیر سامانه ساخته می‌شود.</p>
        </div>
    </div>
</section>
<?php else: ?>
<section class="page-hero page-hero-order">
    <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>ثبت سفارش منو</span></nav>
        <div class="page-hero-copy">
            <span class="section-kicker"><i></i> سفارش ساخت منوی اختصاصی</span>
            <h1>ساخت منوی آنلاین رستوران را<br><span class="mark-yellow">از همین‌جا شروع کنید!</span></h1>
            <p>فرم زیر را با دقت پر کنید: مشخصات رستوران، آیدی اینستاگرام، لوگو، تصویر پس‌زمینه، قالب و حال‌وهوای رنگی را از همین‌جا ثبت کنید. نامک لینک، نام کاربری و رمز عبور پنل را ما برایتان می‌سازیم.</p>
        </div>
    </div>
</section>

<section class="section order-section">
    <div class="container order-layout">
        <form class="order-form" method="post" action="<?= e(url('order')) ?>" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="preview">
            <div class="hp-field" aria-hidden="true"><label>وب‌سایت شما</label><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <strong>لطفاً این موارد را بررسی کنید:</strong>
                    <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <div class="form-card-head">
                    <span class="form-step">۱</span>
                    <div>
                        <h2>مشخصات رستوران و سفارش‌دهنده</h2>
                        <p>این اطلاعات در صفحه رستوران و بالای منوی دیجیتال نمایش داده می‌شود.</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="restaurant_name">نام رستوران <i>*</i></label>
                        <input type="text" id="restaurant_name" name="restaurant_name" value="<?= e($form['restaurant_name']) ?>" maxlength="150" placeholder="مثلاً کافه نارنج" required>
                    </div>
                    <div class="field">
                        <label for="cuisine">سبک غذایی <i>*</i></label>
                        <input type="text" id="cuisine" name="cuisine" value="<?= e($form['cuisine']) ?>" maxlength="80" placeholder="مثلاً کافه و قهوه تخصصی، برگر و فست‌فود، سنتی ایرانی" required>
                    </div>
                    <div class="field">
                        <label for="contact_name">نام سفارش‌دهنده <i>*</i></label>
                        <input type="text" id="contact_name" name="contact_name" value="<?= e($form['contact_name']) ?>" maxlength="120" placeholder="نام و نام خانوادگی" required>
                    </div>
                    <div class="field">
                        <label for="phone">شماره تماس <i>*</i></label>
                        <input type="tel" id="phone" name="phone" value="<?= e($form['phone']) ?>" maxlength="30" placeholder="۰۹۱۲۱۲۳۴۵۶۷" dir="ltr" required>
                        <small class="field-hint">شماره موبایل یا تلفن ثابت با کد شهر؛ برای هماهنگی سریع‌تر موبایل بهتر است.</small>
                    </div>
                    <div class="field">
                        <label for="instagram">آیدی اینستاگرام رستوران</label>
                        <input type="text" id="instagram" name="instagram" value="<?= e($form['instagram']) ?>" maxlength="100" dir="ltr" placeholder="cafe.naranj">
                        <small class="field-hint">بدون @ وارد کنید؛ می‌توانید نشانی کامل صفحه اینستاگرام را هم بچسبانید.</small>
                    </div>
                    <div class="field">
                        <label for="working_hours">ساعات فعالیت</label>
                        <input type="text" id="working_hours" name="working_hours" value="<?= e($form['working_hours']) ?>" maxlength="150" placeholder="هر روز ۱۲ تا ۲۳">
                    </div>
                    <div class="field full">
                        <label for="address">آدرس رستوران <i>*</i></label>
                        <input type="text" id="address" name="address" value="<?= e($form['address']) ?>" maxlength="500" placeholder="شهر، خیابان، پلاک" required>
                    </div>
                    <div class="field full">
                        <label for="description">درباره رستوران</label>
                        <textarea id="description" name="description" rows="4" maxlength="1000" placeholder="توضیح کوتاه و جذاب درباره رستوران، فضا و تخصص‌هایش…"><?= e($form['description']) ?></textarea>
                        <small class="field-hint">حداکثر ۱۰۰۰ کاراکتر؛ در صفحه رستوران و بالای منوی دیجیتال نمایش داده می‌شود.</small>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-head">
                    <span class="form-step">۲</span>
                    <div>
                        <h2>موقعیت مکانی</h2>
                        <p>استان را انتخاب کنید تا شهرهای همان استان نمایش داده شوند.</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="province_id">استان <i>*</i></label>
                        <select id="province_id" name="province_id" required>
                            <option value="">انتخاب استان</option>
                            <?php foreach ($provinces as $p): ?>
                                <option value="<?= (int) $p['id'] ?>" <?= $selectedProvince === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="city_id">شهر <i>*</i></label>
                        <select id="city_id" name="city_id" required>
                            <option value="">انتخاب شهر</option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" data-province="<?= (int) $c['province_id'] ?>" <?= $selectedCity === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-head">
                    <span class="form-step">۳</span>
                    <div>
                        <h2>قالب و حال‌وهوای منو</h2>
                        <p>قالب موردعلاقه‌ات را انتخاب کن؛ پیش‌نمایش همان لحظه کنار فرم به‌روز می‌شود. برای دیدن همه قالب‌ها، <a href="<?= e(url('templates')) ?>" target="_blank" rel="noopener">گالری قالب‌ها</a> را باز کن.</p>
                    </div>
                </div>
                <div class="template-picker">
                    <div class="field">
                        <label for="templateSlug">قالب موردعلاقه <i>*</i></label>
                        <select id="templateSlug" name="template_slug" data-template-select required>
                            <?php foreach ($templates as $tpl): ?>
                                <option value="<?= e($tpl['slug']) ?>" data-preview="<?= e($tpl['preview_url']) ?>" <?= $form['template_slug'] === $tpl['slug'] ? 'selected' : '' ?>><?= e($tpl['name']) ?> — <?= e($tpl['tagline']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="field-hint">پیش‌نمایش را در کادر روبه‌رو ببین یا برای دیدن کامل، آن را در صفحه جدید باز کن.</small>
                    </div>
                    <div class="order-preview">
                        <div class="order-preview-phone">
                            <div class="order-preview-notch" aria-hidden="true"></div>
                            <iframe id="templatePreview" src="<?= e($previewUrl) ?>" title="پیش‌نمایش قالب انتخاب‌شده" tabindex="-1" scrolling="no"></iframe>
                        </div>
                        <span>پیش‌نمایش زنده قالب</span>
                        <a class="order-preview-link" id="templatePreviewLink" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener">باز کردن پیش‌نمایش کامل ↗</a>
                    </div>
                </div>

                <div class="field color-field">
                    <label>سبک رنگ‌بندی موردعلاقه <i>*</i></label>
                    <div class="color-grid">
                        <?php foreach ($presets as $key => $preset): ?>
                            <label class="color-choice" style="--p:<?= e($preset['primary']) ?>; --a:<?= e($preset['accent']) ?>; --b:<?= e($preset['bg']) ?>; --t:<?= e($preset['text']) ?>">
                                <input type="radio" name="color_style" value="<?= e($key) ?>" <?= $form['color_style'] === $key ? 'checked' : '' ?> required>
                                <span class="color-choice-box">
                                    <span class="color-choice-swatches" aria-hidden="true"><i></i><i></i><i></i></span>
                                    <span class="color-choice-name"><?= e($preset['label']) ?></span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <small class="field-hint">این انتخاب سبک اولیه است؛ بعد از ساخت منو می‌توانید رنگ‌ها را دقیق‌تر تنظیم کنید.</small>
                </div>

                <div class="form-grid order-theme-grid">
                    <div class="field">
                        <label for="theme_font">فونت منو</label>
                        <select id="theme_font" name="theme_font">
                            <?php foreach ($fonts as $key => $font): ?>
                                <option value="<?= e($key) ?>" <?= $form['theme_font'] === $key ? 'selected' : '' ?>><?= e($font['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="theme_image_size">اندازه تصاویر محصولات</label>
                        <select id="theme_image_size" name="theme_image_size">
                            <option value="sm" <?= $form['theme_image_size'] === 'sm' ? 'selected' : '' ?>>کوچک و جمع‌وجور</option>
                            <option value="md" <?= $form['theme_image_size'] === 'md' ? 'selected' : '' ?>>متوسط (پیشنهادی)</option>
                            <option value="lg" <?= $form['theme_image_size'] === 'lg' ? 'selected' : '' ?>>بزرگ و تصویرمحور</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="theme_product_layout">چیدمان محصولات</label>
                        <select id="theme_product_layout" name="theme_product_layout">
                            <option value="grid" <?= $form['theme_product_layout'] === 'grid' ? 'selected' : '' ?>>شبکه‌ای (کارت‌های کنار هم)</option>
                            <option value="list" <?= $form['theme_product_layout'] === 'list' ? 'selected' : '' ?>>لیستی (ردیف‌های زیر هم)</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="theme_category_style">نمایش دسته‌بندی‌ها</label>
                        <select id="theme_category_style" name="theme_category_style">
                            <option value="pills" <?= $form['theme_category_style'] === 'pills' ? 'selected' : '' ?>>قرصی (چیپ‌های گرد)</option>
                            <option value="tabs" <?= $form['theme_category_style'] === 'tabs' ? 'selected' : '' ?>>تب‌مانند با خط زیرین</option>
                            <option value="plain" <?= $form['theme_category_style'] === 'plain' ? 'selected' : '' ?>>متن ساده و مینیمال</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-head">
                    <span class="form-step">۴</span>
                    <div>
                        <h2>لوگو و تصویر پس‌زمینه منو</h2>
                        <p>تصاویر اختصاصی رستوران را همین‌جا بارگذاری کن تا در منوی دیجیتال استفاده شود.</p>
                    </div>
                </div>
                <div class="order-uploads">
                    <div class="order-upload">
                        <label for="logo">لوگوی رستوران</label>
                        <div class="order-upload-preview" id="logoPreview" style="<?= $logoUrl ? 'background-image:url(\'' . e($logoUrl) . '\')' : '' ?>">
                            <?= $logoUrl ? '' : '<i class="bi bi-egg-fried" aria-hidden="true"></i>' ?>
                        </div>
                        <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" data-image-preview="#logoPreview">
                        <small>JPG، PNG یا WebP · حداکثر ۳ مگابایت · پیشنهاد: تصویر مربعی. اگر لوگو نداشته باشید، حرف اول نام نمایش داده می‌شود.</small>
                        <?php if ($logoUrl): ?>
                            <label class="order-upload-remove"><input type="checkbox" name="remove_logo" value="1"><span>حذف لوگوی بارگذاری‌شده</span></label>
                        <?php endif; ?>
                    </div>
                    <div class="order-upload">
                        <label for="menu_bg">تصویر پس‌زمینه منو</label>
                        <div class="order-upload-preview" id="menuBgPreview" style="<?= $menuBgUrl ? 'background-image:url(\'' . e($menuBgUrl) . '\')' : '' ?>">
                            <?= $menuBgUrl ? '' : '<i class="bi bi-image" aria-hidden="true"></i>' ?>
                        </div>
                        <input type="file" id="menu_bg" name="menu_bg" accept="image/jpeg,image/png,image/webp" data-image-preview="#menuBgPreview">
                        <small>تصویر محیط رستوران یا کافه به‌عنوان پس‌زمینه منو · JPG، PNG یا WebP · حداکثر ۳ مگابایت · پیشنهاد: تصویر افقی.</small>
                        <?php if ($menuBgUrl): ?>
                            <label class="order-upload-remove"><input type="checkbox" name="remove_menu_bg" value="1"><span>حذف تصویر پس‌زمینه بارگذاری‌شده</span></label>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-head">
                    <span class="form-step">۵</span>
                    <div>
                        <h2>عنوان منو و توضیحات تکمیلی</h2>
                        <p>عنوانی که بالای منوی دیجیتال دیده می‌شود و هر نکته دیگری که برای ساخت منو لازم است.</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="field full">
                        <label for="menu_title">عنوان منو <i>*</i></label>
                        <input type="text" id="menu_title" name="menu_title" value="<?= e($form['menu_title']) ?>" maxlength="150" placeholder="مثلاً منوی اصلی یا منوی کافه نارنج" required>
                    </div>
                    <div class="field full">
                        <label for="notes">توضیحات تکمیلی (اختیاری)</label>
                        <textarea id="notes" name="notes" rows="4" maxlength="1000" placeholder="مثلاً: حدود ۴۰ غذا داریم، عکس‌ها را خودمان می‌فرستیم، رنگ اصلی برند ما سبز است…"><?= e($form['notes']) ?></textarea>
                        <small class="field-hint">حداکثر ۱۰۰۰ کاراکتر. فهرست غذاها و قیمت‌ها را بعد از ثبت درخواست با شما هماهنگ می‌کنیم.</small>
                    </div>
                </div>
                <label class="order-consent">
                    <input type="checkbox" name="consent" value="1" required <?= !empty($form['consent']) ? 'checked' : '' ?>>
                    <span>تأیید می‌کنم اطلاعات واردشده درست است و با تماس کارشناسان <?= e(config('name')) ?> برای هماهنگی سفارش موافقم.</span>
                </label>
                <button class="btn btn-primary btn-lg btn-block order-submit" type="submit">مشاهده پیش‌نمایش کامل و تأیید سفارش <span aria-hidden="true">←</span></button>
                <p class="order-form-note">در قدم بعدی پیش‌نمایش کامل قالب انتخابی را با اطلاعات و تصاویر شما می‌بینید؛ پس از تأیید، سفارش به‌صورت نهایی ثبت می‌شود. ثبت این فرم رایگان است و به معنی ایجاد حساب کاربری یا دسترسی مدیریتی نیست.</p>
            </div>
        </form>

        <aside class="order-side">
            <div class="order-side-card order-side-dark">
                <span class="order-side-kicker">بعد از ثبت چه می‌شود؟</span>
                <h2>مسیر ساخت منوی تو</h2>
                <ol class="order-steps-list">
                    <li><b>۱</b><div><strong>بررسی درخواست</strong><span>تیم ما اطلاعات، لوگو، تصویر پس‌زمینه و قالب انتخابی را بررسی می‌کند.</span></div></li>
                    <li><b>۲</b><span class="order-step-line"></span><div><strong>هماهنگی لیست غذاها</strong><span>برای دریافت نام، قیمت و تصاویر محصولات در صورت نیاز تماس می‌گیریم.</span></div></li>
                    <li><b>۳</b><span class="order-step-line"></span><div><strong>ساخت منوی اختصاصی</strong><span>منو روی قالب و رنگ انتخابی شما با اطلاعات ثبت‌شده ساخته می‌شود.</span></div></li>
                    <li><b>۴</b><div><strong>تحویل لینک منو</strong><span>لینک اختصاصی و دسترسی پنل رستوران را دریافت می‌کنید.</span></div></li>
                </ol>
            </div>
            <div class="order-side-card">
                <span class="order-side-icon"><i class="bi bi-chat-dots" aria-hidden="true"></i></span>
                <h3>سوالی درباره سفارش داری؟</h3>
                <p>قبل از پر کردن فرم هم می‌توانی با ما تماس بگیری یا پیام بدهی.</p>
                <a href="tel:<?= e(config('contact.phone_raw')) ?>" dir="ltr"><?= e(config('contact.phone')) ?></a>
                <a class="order-side-link" href="<?= e(url('contact')) ?>">صفحه تماس با ما ←</a>
            </div>
            <div class="order-side-card order-side-yellow">
                <span class="order-side-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
                <h3>نامک و حساب پنل با ما</h3>
                <p>نامک لینک، نام کاربری و رمز عبور پنل رستوران را هنگام ساخت منو مدیر سامانه تعیین می‌کند؛ اطلاعات سفارش شما نزد ما محفوظ می‌ماند.</p>
            </div>
        </aside>
    </div>
</section>

<script>window.MENUCHIN_CITIES = <?= json_encode($citiesForJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
