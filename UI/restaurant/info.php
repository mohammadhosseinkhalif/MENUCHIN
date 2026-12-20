<?php
$admin = require_restaurant();
$rid = (int) $admin['restaurant_id'];
$restaurant = q_one('SELECT * FROM restaurants WHERE id = ?', [$rid]);
if (!$restaurant) {
    flash('error', 'رستوران متصل به حساب شما پیدا نشد.');
    redirect('/logout');
}
$menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$rid]);
if (!$menu) {
    $slug = unique_slug('menus', $restaurant['slug']);
    q('INSERT INTO menus (restaurant_id, title, slug, is_active) VALUES (?, ?, ?, 1)', [$rid, 'منوی اصلی', $slug]);
    $menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$rid]);
}
$provinces = q_all('SELECT id, name FROM provinces ORDER BY name');
$cities = q_all('SELECT id, province_id, name FROM cities ORDER BY name');

$form = [
    'name' => $restaurant['name'],
    'cuisine' => $restaurant['cuisine'],
    'phone' => $restaurant['phone'] ?? '',
    'province_id' => (string) ($restaurant['province_id'] ?? ''),
    'city_id' => (string) ($restaurant['city_id'] ?? ''),
    'address' => $restaurant['address'] ?? '',
    'working_hours' => $restaurant['working_hours'] ?? '',
    'instagram' => $restaurant['instagram'] ?? '',
    'description' => $restaurant['description'] ?? '',
];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $form['name'] = post_str('name', 150);
    $form['cuisine'] = post_str('cuisine', 80);
    $form['phone'] = post_str('phone', 30);
    $form['province_id'] = post_str('province_id', 10);
    $form['city_id'] = post_str('city_id', 10);
    $form['address'] = post_str('address', 500);
    $form['working_hours'] = post_str('working_hours', 150);
    $form['instagram'] = ltrim(post_str('instagram', 120), '@');
    $form['description'] = post_str('description', 3000);

    $len = mb_strlen($form['name'], 'UTF-8');
    if ($len < 2 || $len > 150) { $errors[] = 'نام رستوران باید بین ۲ تا ۱۵۰ کاراکتر باشد.'; }
    if ($form['cuisine'] === '' || mb_strlen($form['cuisine'], 'UTF-8') > 80) { $errors[] = 'سبک غذایی را وارد کنید (حداکثر ۸۰ کاراکتر).'; }
    if (mb_strlen($form['phone'], 'UTF-8') < 5 || mb_strlen($form['phone'], 'UTF-8') > 30) { $errors[] = 'شماره تماس را درست وارد کنید.'; }
    $province = q_one('SELECT id FROM provinces WHERE id = ?', [(int) $form['province_id']]);
    if (!$province) { $errors[] = 'استان را انتخاب کنید.'; }
    $city = q_one('SELECT id, province_id FROM cities WHERE id = ?', [(int) $form['city_id']]);
    if (!$city) { $errors[] = 'شهر را انتخاب کنید.'; }
    elseif ($province && (int) $city['province_id'] !== (int) $province['id']) { $errors[] = 'شهر انتخاب‌شده باید در استان انتخاب‌شده باشد.'; }
    $addrLen = mb_strlen($form['address'], 'UTF-8');
    if ($addrLen < 5 || $addrLen > 500) { $errors[] = 'آدرس را کامل وارد کنید (حداقل ۵ کاراکتر).'; }
    if (mb_strlen($form['description'], 'UTF-8') > 2000) { $errors[] = 'توضیحات نباید بیشتر از ۲۰۰۰ کاراکتر باشد.'; }
    if ($form['instagram'] !== '' && !preg_match('/^[A-Za-z0-9._]{1,100}$/', $form['instagram'])) { $errors[] = 'آیدی اینستاگرام فقط می‌تواند شامل حروف انگلیسی، عدد، نقطه و زیرخط باشد.'; }

    $newLogo = null;
    $logoValue = $restaurant['logo'];
    $newMenuBg = null;
    $menuBgValue = $restaurant['menu_bg'] ?? null;
    if (!$errors) {
        $uploadError = '';
        $newLogo = upload_image('logo', $uploadError, $restaurant['logo']);
        if ($uploadError !== '') { $errors[] = $uploadError; }
        elseif ($newLogo !== null) { $logoValue = $newLogo; }
        elseif (isset($_POST['remove_logo'])) { if ($logoValue) { delete_upload($logoValue); } $logoValue = null; }
    }
    if (!$errors) {
        $uploadError = '';
        $newMenuBg = upload_image('menu_bg', $uploadError, $restaurant['menu_bg'] ?? null);
        if ($uploadError !== '') { $errors[] = $uploadError; }
        elseif ($newMenuBg !== null) { $menuBgValue = $newMenuBg; }
        elseif (isset($_POST['remove_menu_bg'])) { if ($menuBgValue) { delete_upload($menuBgValue); } $menuBgValue = null; }
    }
    if (!$errors) {
        try {
            q(
                'UPDATE restaurants SET name = ?, cuisine = ?, phone = ?, province_id = ?, city_id = ?, address = ?, working_hours = ?, instagram = ?, description = ?, logo = ?, menu_bg = ? WHERE id = ?',
                [$form['name'], $form['cuisine'], $form['phone'], (int) $province['id'], (int) $city['id'], $form['address'], $form['working_hours'], $form['instagram'], $form['description'], $logoValue, $menuBgValue, $rid]
            );
            flash('success', 'اطلاعات رستوران با موفقیت به‌روزرسانی شد.');
            redirect('/panel/info');
        } catch (Throwable $e) {
            if ($newLogo) { delete_upload($newLogo); }
            if ($newMenuBg) { delete_upload($newMenuBg); }
            $errors[] = 'ذخیره اطلاعات انجام نشد. دوباره تلاش کنید.';
        }
    }
}

$logoUrl = image_url($restaurant['logo']);
$menuBgUrl = image_url($restaurant['menu_bg'] ?? '');
$tpl = template_get($restaurant['template_slug'], false) ?: template_read_meta($restaurant['template_slug']);
$previewUrl = url('menu/' . rawurlencode($menu['slug']) . '?preview=1');
$profileUrl = url('r/' . rawurlencode($restaurant['slug']));
$selectedProvince = (string) $form['province_id'];
$selectedCity = (string) $form['city_id'];

$panelRole = 'restaurant';
$panelActive = 'info';
$panelTitle = 'اطلاعات رستوران';
$panelSubtitle = 'ویرایش مشخصات عمومی ' . $restaurant['name'];
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2>مشخصات عمومی رستوران</h2>
        <p>این اطلاعات در صفحه پروفایل و بالای منوی دیجیتال نمایش داده می‌شود.</p>
    </div>
    <div class="menu-toolbar-actions">
        <a class="btn btn-outline" href="<?= e(url('panel')) ?>">بازگشت به داشبورد</a>
        <a class="btn btn-outline" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener"><i class="bi bi-eye" aria-hidden="true"></i> پیش‌نمایش منو</a>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <strong>لطفاً این موارد را بررسی کنید:</strong>
        <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="form-toc">
    <a href="#sec-basic"><i class="bi bi-1-circle" aria-hidden="true"></i> اطلاعات پایه</a>
    <a href="#sec-location"><i class="bi bi-2-circle" aria-hidden="true"></i> موقعیت مکانی</a>
    <a href="#sec-media"><i class="bi bi-3-circle" aria-hidden="true"></i> تصاویر</a>
</div>

<form class="panel-form" method="post" action="<?= e(url('panel/info')) ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="panel-form-layout">
        <div class="panel-form">
            <section class="form-section" id="sec-basic">
                <div class="form-section-head">
                    <span class="form-section-num">۱</span>
                    <div><h2>اطلاعات پایه</h2><p>نام، سبک غذایی، تلفن و معرفی رستوران.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="name">نام رستوران <i>*</i></label>
                        <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" maxlength="150" required>
                    </div>
                    <div class="field">
                        <label for="cuisine">سبک غذایی <i>*</i></label>
                        <input type="text" id="cuisine" name="cuisine" value="<?= e($form['cuisine']) ?>" maxlength="80" required>
                    </div>
                    <div class="field">
                        <label for="phone">شماره تماس <i>*</i></label>
                        <input type="text" id="phone" name="phone" value="<?= e($form['phone']) ?>" maxlength="30" required>
                    </div>
                    <div class="field">
                        <label for="working_hours">ساعات فعالیت</label>
                        <input type="text" id="working_hours" name="working_hours" value="<?= e($form['working_hours']) ?>" maxlength="150" placeholder="هر روز ۱۲ تا ۲۳">
                    </div>
                    <div class="field">
                        <label for="instagram">آیدی اینستاگرام</label>
                        <input type="text" id="instagram" name="instagram" value="<?= e($form['instagram']) ?>" maxlength="100" dir="ltr" placeholder="cafe.naranj">
                        <small class="field-hint">بدون @ وارد کنید؛ اختیاری است.</small>
                    </div>
                    <div class="field full">
                        <label for="description">درباره رستوران</label>
                        <textarea id="description" name="description" maxlength="2000" placeholder="توضیح کوتاه و جذاب درباره رستوران، فضا و تخصص‌هایش…"><?= e($form['description']) ?></textarea>
                        <small class="field-hint">حداکثر ۲۰۰۰ کاراکتر؛ در صفحه پروفایل و بالای منو نمایش داده می‌شود.</small>
                    </div>
                </div>
            </section>

            <section class="form-section" id="sec-location">
                <div class="form-section-head">
                    <span class="form-section-num">۲</span>
                    <div><h2>موقعیت مکانی</h2><p>استان، شهر و نشانی دقیق رستوران.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="province_id">استان <i>*</i></label>
                        <select id="province_id" name="province_id" data-province-select required>
                            <option value="">انتخاب استان</option>
                            <?php foreach ($provinces as $p): ?><option value="<?= (int) $p['id'] ?>" <?= $selectedProvince === (string) $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="city_id">شهر <i>*</i></label>
                        <select id="city_id" name="city_id" data-city-select required>
                            <option value="">انتخاب شهر</option>
                            <?php foreach ($cities as $c): ?><option value="<?= (int) $c['id'] ?>" data-province="<?= (int) $c['province_id'] ?>" <?= $selectedCity === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field full">
                        <label for="address">آدرس <i>*</i></label>
                        <input type="text" id="address" name="address" value="<?= e($form['address']) ?>" maxlength="500" required placeholder="شهر، خیابان، پلاک">
                    </div>
                </div>
            </section>

            <section class="form-section" id="sec-media">
                <div class="form-section-head">
                    <span class="form-section-num">۳</span>
                    <div><h2>لوگو و تصویر پس‌زمینه</h2><p>تصاویر در صفحه پروفایل و بالای منوی دیجیتال نمایش داده می‌شوند.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field full">
                        <label>لوگوی رستوران</label>
                        <div class="image-upload">
                            <div class="image-preview" id="logoPreview" style="background-size:cover;background-position:center;<?= $logoUrl ? 'background-image:url(\'' . e($logoUrl) . '\')' : '' ?>"><?= $logoUrl ? '' : '<i class="bi bi-egg-fried" aria-hidden="true"></i>' ?></div>
                            <div class="image-upload-info">
                                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" data-image-preview="#logoPreview">
                                <small>JPG، PNG یا WebP · حداکثر ۳ مگابایت · پیشنهاد: تصویر مربعی. اگر لوگو نداشته باشید، حرف اول نام نمایش داده می‌شود.</small>
                                <?php if ($logoUrl): ?><label class="check-row" style="margin-top:6px;padding:6px 9px"><input type="checkbox" name="remove_logo" value="1"><span>حذف لوگوی فعلی</span></label><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="field full">
                        <label>تصویر پس‌زمینه منو</label>
                        <div class="image-upload">
                            <div class="image-preview" id="menuBgPreview" style="background-size:cover;background-position:center;<?= $menuBgUrl ? 'background-image:url(\'' . e($menuBgUrl) . '\')' : '' ?>"><?= $menuBgUrl ? '' : '<i class="bi bi-image" aria-hidden="true"></i>' ?></div>
                            <div class="image-upload-info">
                                <input type="file" name="menu_bg" accept="image/jpeg,image/png,image/webp" data-image-preview="#menuBgPreview">
                                <small>تصویر محیط رستوران یا کافه به‌عنوان پس‌زمینه منوی دیجیتال · JPG، PNG یا WebP · حداکثر ۳ مگابایت · پیشنهاد: تصویر افقی.</small>
                                <?php if ($menuBgUrl): ?><label class="check-row" style="margin-top:6px;padding:6px 9px"><input type="checkbox" name="remove_menu_bg" value="1"><span>حذف تصویر پس‌زمینه فعلی</span></label><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="form-actions">
                <a class="btn btn-outline" href="<?= e(url('panel')) ?>">انصراف</a>
                <button class="btn btn-primary" type="submit">ذخیره تغییرات <span aria-hidden="true">←</span></button>
            </div>
        </div>

        <aside class="panel-side-stack">
            <div class="form-preview-card">
                <h3>پیش‌نمایش منوی شما</h3>
                <p>نمای واقعی منوی دیجیتال با اطلاعات و محصولات فعلی</p>
                <div class="form-preview-phone">
                    <div class="form-preview-notch" aria-hidden="true"></div>
                    <iframe src="<?= e($previewUrl) ?>" title="پیش‌نمایش منوی دیجیتال" scrolling="no"></iframe>
                </div>
                <a class="form-preview-link" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener">باز کردن منو در صفحه جدید ↗</a>
            </div>
            <div class="tips-card">
                <h3>اطلاعات ثابت (فقط مدیر اصلی)</h3>
                <ul>
                    <li>قالب فعلی: <?= e($tpl['name']) ?></li>
                    <li>نامک رستوران: <span dir="ltr"><?= e($restaurant['slug']) ?></span></li>
                    <li>نامک منو: <span dir="ltr"><?= e($menu['slug']) ?></span></li>
                    <li>نام کاربری پنل: <span dir="ltr"><?= e($admin['username']) ?></span></li>
                </ul>
                <p>برای تغییر قالب، رنگ‌بندی، نامک‌ها یا اطلاعات حساب با مدیر اصلی تماس بگیرید.</p>
            </div>
            <div class="tips-card tips-card-info">
                <h3>صفحه عمومی رستوران</h3>
                <p>این صفحه اطلاعات تماس، آدرس و لینک منوی شما را به مشتری‌ها نشان می‌دهد.</p>
                <a class="table-link" href="<?= e($profileUrl) ?>" target="_blank" rel="noopener">مشاهده صفحه عمومی ↗</a>
            </div>
        </aside>
    </div>
</form>
<?php require __DIR__ . '/../panel_footer.php'; ?>
