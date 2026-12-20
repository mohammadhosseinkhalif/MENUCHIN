<?php
/** افزودن / ویرایش رستوران توسط مدیر اصلی */
require_super();
$id = (int) ($params['id'] ?? 0);
$isEdit = $id > 0;
$restaurant = $isEdit ? q_one('SELECT * FROM restaurants WHERE id = ?', [$id]) : null;
if ($isEdit && !$restaurant) {
    flash('error', 'رستوران مورد نظر پیدا نشد.');
    redirect('/admin/restaurants');
}
$menu = $isEdit ? q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$id]) : null;
$existingAdmin = $isEdit ? q_one("SELECT * FROM admins WHERE restaurant_id = ? AND role = 'restaurant_admin' ORDER BY id ASC LIMIT 1", [$id]) : null;

$provinces = q_all('SELECT id, name FROM provinces ORDER BY name');
$cities = q_all('SELECT id, province_id, name FROM cities ORDER BY name');
$templates = templates_all(true, true);
$presets = theme_presets();
$fonts = theme_fonts();
$tplMap = [];
foreach ($templates as $tpl) { $tplMap[$tpl['slug']] = $tpl; }

$sourceOrder = null;
if (!$isEdit && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $orderId = get_int('order');
    if ($orderId > 0) {
        $sourceOrder = q_one(
            'SELECT o.*, p.name AS province_name, c.name AS city_name FROM order_requests o
             LEFT JOIN provinces p ON p.id = o.province_id LEFT JOIN cities c ON c.id = o.city_id WHERE o.id = ?',
            [$orderId]
        );
    }
}

$initialTpl = $restaurant['template_slug'] ?? ($templates[0]['slug'] ?? 'minimal');
if ($sourceOrder && !empty($sourceOrder['template_slug']) && isset($tplMap[$sourceOrder['template_slug']])) {
    $initialTpl = $sourceOrder['template_slug'];
}
if (!isset($tplMap[$initialTpl]) && $templates) {
    $initialTpl = $templates[0]['slug'];
}
$initialMeta = $tplMap[$initialTpl] ?? template_read_meta('minimal');
$d = $initialMeta['defaults'];
$orderPreset = ($sourceOrder && isset($presets[$sourceOrder['color_style'] ?? ''])) ? $presets[$sourceOrder['color_style']] : null;

$form = [
    'name' => $restaurant['name'] ?? ($sourceOrder['restaurant_name'] ?? ''),
    'slug' => $restaurant['slug'] ?? '',
    'cuisine' => $restaurant['cuisine'] ?? ($sourceOrder['cuisine'] ?? ''),
    'phone' => $restaurant['phone'] ?? ($sourceOrder['phone'] ?? ''),
    'province_id' => (string) ($restaurant['province_id'] ?? ($sourceOrder['province_id'] ?? '')),
    'city_id' => (string) ($restaurant['city_id'] ?? ($sourceOrder['city_id'] ?? '')),
    'address' => $restaurant['address'] ?? ($sourceOrder['address'] ?? ''),
    'description' => $restaurant['description'] ?? ($sourceOrder['description'] ?? ''),
    'working_hours' => $restaurant['working_hours'] ?? ($sourceOrder['working_hours'] ?? ''),
    'instagram' => $restaurant['instagram'] ?? ($sourceOrder['instagram'] ?? ''),
    'template_slug' => $initialTpl,
    'menu_title' => $menu['title'] ?? (($sourceOrder['menu_title'] ?? '') !== '' ? $sourceOrder['menu_title'] : 'منوی اصلی'),
    'menu_slug' => $menu['slug'] ?? '',
    'theme_primary' => $restaurant['theme_primary'] ?? ($orderPreset['primary'] ?? $d['primary']),
    'theme_accent' => $restaurant['theme_accent'] ?? ($orderPreset['accent'] ?? $d['accent']),
    'theme_bg' => $restaurant['theme_bg'] ?? ($orderPreset['bg'] ?? $d['bg']),
    'theme_text' => $restaurant['theme_text'] ?? ($orderPreset['text'] ?? $d['text']),
    'theme_font' => $restaurant['theme_font'] ?? (($sourceOrder['theme_font'] ?? '') !== '' ? $sourceOrder['theme_font'] : $d['font']),
    'theme_image_size' => $restaurant['theme_image_size'] ?? (($sourceOrder['theme_image_size'] ?? '') !== '' ? $sourceOrder['theme_image_size'] : $d['image_size']),
    'theme_product_layout' => $restaurant['theme_product_layout'] ?? (($sourceOrder['theme_product_layout'] ?? '') !== '' ? $sourceOrder['theme_product_layout'] : $d['product_layout']),
    'theme_category_style' => $restaurant['theme_category_style'] ?? (($sourceOrder['theme_category_style'] ?? '') !== '' ? $sourceOrder['theme_category_style'] : $d['category_style']),
    'menu_active' => $menu ? (string) $menu['is_active'] : '1',
    'is_active' => $restaurant ? (string) $restaurant['is_active'] : '1',
    'is_featured' => $restaurant ? (string) $restaurant['is_featured'] : '0',
    'admin_username' => $existingAdmin['username'] ?? '',
    'admin_password' => '',
    'admin_password2' => '',
];
function restaurant_keep_upload(string $value): ?string
{
    $value = trim($value);
    return $value !== '' && preg_match('/^[A-Za-z0-9._-]+$/', $value) && !str_contains($value, '..') ? $value : null;
}
$logoValue = $restaurant['logo'] ?? ($sourceOrder['logo'] ?? null);
$menuBgValue = $restaurant['menu_bg'] ?? ($sourceOrder['menu_bg'] ?? null);
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $form['name'] = post_str('name', 150);
    $form['slug'] = strtolower(post_str('slug', 90));
    $form['cuisine'] = post_str('cuisine', 80);
    $form['phone'] = post_str('phone', 30);
    $form['province_id'] = post_str('province_id', 10);
    $form['city_id'] = post_str('city_id', 10);
    $form['address'] = post_str('address', 500);
    $form['description'] = post_str('description', 3000);
    $form['working_hours'] = post_str('working_hours', 150);
    $form['instagram'] = ltrim(post_str('instagram', 120), '@');
    $form['template_slug'] = post_str('template_slug', 80);
    $form['menu_title'] = post_str('menu_title', 150);
    $form['menu_slug'] = strtolower(post_str('menu_slug', 90));
    $form['theme_font'] = post_str('theme_font', 20);
    $form['theme_image_size'] = post_str('theme_image_size', 10);
    $form['theme_product_layout'] = post_str('theme_product_layout', 10);
    $form['theme_category_style'] = post_str('theme_category_style', 10);
    $form['menu_active'] = isset($_POST['menu_active']) ? '1' : '0';
    $form['is_active'] = isset($_POST['is_active']) ? '1' : '0';
    $form['is_featured'] = isset($_POST['is_featured']) ? '1' : '0';
    $form['admin_username'] = post_str('admin_username', 60);
    $form['admin_password'] = isset($_POST['admin_password']) && is_string($_POST['admin_password']) ? $_POST['admin_password'] : '';
    $form['admin_password2'] = isset($_POST['admin_password2']) && is_string($_POST['admin_password2']) ? $_POST['admin_password2'] : '';
    if (!$logoValue) { $logoValue = restaurant_keep_upload(post_str('keep_logo', 255)); }
    if (!$menuBgValue) { $menuBgValue = restaurant_keep_upload(post_str('keep_menu_bg', 255)); }

    $chosenTpl = null;
    if (isset($tplMap[$form['template_slug']])) {
        $chosenTpl = $tplMap[$form['template_slug']];
    }
    $td = $chosenTpl['defaults'] ?? $d;
    $form['theme_primary'] = clean_color(post_str('theme_primary', 7), $td['primary']);
    $form['theme_accent'] = clean_color(post_str('theme_accent', 7), $td['accent']);
    $form['theme_bg'] = clean_color(post_str('theme_bg', 7), $td['bg']);
    $form['theme_text'] = clean_color(post_str('theme_text', 7), $td['text']);

    $nameLen = mb_strlen($form['name'], 'UTF-8');
    if ($nameLen < 2 || $nameLen > 150) {
        $errors[] = 'نام رستوران باید بین ۲ تا ۱۵۰ کاراکتر باشد.';
    }
    $slugInput = $form['slug'];
    if ($slugInput === '') {
        $slug = slugify($form['name'], 'restaurant');
    } elseif (!valid_slug($slugInput)) {
        $errors[] = 'نامک (Slug) فقط می‌تواند شامل حروف کوچک انگلیسی، عدد و خط تیره باشد.';
        $slug = '';
    } else {
        $slug = $slugInput;
    }
    if ($slug !== '') {
        $slug = unique_slug('restaurants', $slug, $isEdit ? $id : null);
    }
    if ($form['cuisine'] === '' || mb_strlen($form['cuisine'], 'UTF-8') > 80) {
        $errors[] = 'سبک غذایی رستوران را وارد کنید (حداکثر ۸۰ کاراکتر).';
    }
    if (mb_strlen($form['phone'], 'UTF-8') < 5 || mb_strlen($form['phone'], 'UTF-8') > 30) {
        $errors[] = 'شماره تماس رستوران را درست وارد کنید.';
    }
    $province = q_one('SELECT id FROM provinces WHERE id = ?', [(int) $form['province_id']]);
    if (!$province) {
        $errors[] = 'استان رستوران را انتخاب کنید.';
    }
    $city = q_one('SELECT id, province_id FROM cities WHERE id = ?', [(int) $form['city_id']]);
    if (!$city) {
        $errors[] = 'شهر رستوران را انتخاب کنید.';
    } elseif ($province && (int) $city['province_id'] !== (int) $province['id']) {
        $errors[] = 'شهر انتخاب‌شده باید در استان انتخاب‌شده باشد.';
    }
    if (mb_strlen($form['address'], 'UTF-8') < 5 || mb_strlen($form['address'], 'UTF-8') > 500) {
        $errors[] = 'آدرس رستوران را کامل وارد کنید (حداقل ۵ کاراکتر).';
    }
    if (mb_strlen($form['description'], 'UTF-8') > 2000) {
        $errors[] = 'توضیحات رستوران نباید بیشتر از ۲۰۰۰ کاراکتر باشد.';
    }
    if ($form['instagram'] !== '' && !preg_match('/^[A-Za-z0-9._]{1,100}$/', $form['instagram'])) {
        $errors[] = 'آیدی اینستاگرام فقط می‌تواند شامل حروف انگلیسی، عدد، نقطه و زیرخط باشد.';
    }
    if (!$chosenTpl) {
        $errors[] = 'قالب انتخاب‌شده معتبر نیست یا غیرفعال است.';
    }
    if (mb_strlen($form['menu_title'], 'UTF-8') < 2 || mb_strlen($form['menu_title'], 'UTF-8') > 150) {
        $errors[] = 'عنوان منو باید بین ۲ تا ۱۵۰ کاراکتر باشد.';
    }
    $menuSlugInput = $form['menu_slug'];
    if ($menuSlugInput === '') {
        $menuSlugBase = $slug !== '' ? $slug : slugify($form['name'], 'menu');
    } elseif (!valid_slug($menuSlugInput)) {
        $errors[] = 'نامک منو فقط می‌تواند شامل حروف کوچک انگلیسی، عدد و خط تیره باشد.';
        $menuSlugBase = '';
    } else {
        $menuSlugBase = $menuSlugInput;
    }
    $menuSlug = $menuSlugBase !== '' ? unique_slug('menus', $menuSlugBase, $menu ? (int) $menu['id'] : null) : '';

    if (!isset($fonts[$form['theme_font']])) { $form['theme_font'] = $td['font']; }
    if (!in_array($form['theme_image_size'], ['sm', 'md', 'lg'], true)) { $form['theme_image_size'] = $td['image_size']; }
    if (!in_array($form['theme_product_layout'], ['grid', 'list'], true)) { $form['theme_product_layout'] = $td['product_layout']; }
    if (!in_array($form['theme_category_style'], ['pills', 'tabs', 'plain'], true)) { $form['theme_category_style'] = $td['category_style']; }

    // حساب کاربری پنل رستوران
    $needUsername = !$existingAdmin && (!$isEdit || $form['admin_username'] !== '');
    if (!$existingAdmin && !$isEdit && $form['admin_username'] === '') {
        $errors[] = 'نام کاربری پنل رستوران را وارد کنید؛ هر رستوران به یک حساب مدیریتی نیاز دارد.';
    }
    if ($form['admin_username'] !== '' && !preg_match('/^[A-Za-z0-9_.\-]{3,30}$/', $form['admin_username'])) {
        $errors[] = 'نام کاربری پنل رستوران باید ۳ تا ۳۰ کاراکتر انگلیسی، عدد، نقطه، خط تیره یا زیرخط باشد.';
    } elseif ($form['admin_username'] !== '') {
        $ignoreAdminId = $existingAdmin ? (int) $existingAdmin['id'] : 0;
        $dup = q_one('SELECT id FROM admins WHERE username = ? AND id <> ?', [$form['admin_username'], $ignoreAdminId]);
        if ($dup) {
            $errors[] = 'این نام کاربری قبلاً برای حساب دیگری استفاده شده است.';
        }
    }
    if (!$existingAdmin && $form['admin_username'] !== '' && $form['admin_password'] === '') {
        $errors[] = 'برای حساب پنل رستوران رمز عبور تعیین کنید.';
    }
    if ($form['admin_password'] !== '') {
        if (strlen($form['admin_password']) < 8) {
            $errors[] = 'رمز عبور پنل رستوران باید حداقل ۸ کاراکتر باشد.';
        }
        if ($form['admin_password'] !== $form['admin_password2']) {
            $errors[] = 'تکرار رمز عبور پنل رستوران یکسان نیست.';
        }
    }

    $newLogo = null;
    $newMenuBg = null;
    if (!$errors) {
        $uploadError = '';
        $newLogo = upload_image('logo', $uploadError, $restaurant['logo'] ?? null);
        if ($uploadError !== '') {
            $errors[] = $uploadError;
        } elseif ($newLogo !== null) {
            $logoValue = $newLogo;
        } elseif (isset($_POST['remove_logo'])) {
            if ($logoValue) { delete_upload($logoValue); }
            $logoValue = null;
        }
    }
    if (!$errors) {
        $uploadError = '';
        $newMenuBg = upload_image('menu_bg', $uploadError, $restaurant['menu_bg'] ?? null);
        if ($uploadError !== '') {
            $errors[] = $uploadError;
        } elseif ($newMenuBg !== null) {
            $menuBgValue = $newMenuBg;
        } elseif (isset($_POST['remove_menu_bg'])) {
            if ($menuBgValue) { delete_upload($menuBgValue); }
            $menuBgValue = null;
        }
    }

    if (!$errors) {
        try {
            $pdo = db();
            $pdo->beginTransaction();
            $fields = [
                $form['name'], $slug, $form['cuisine'], $form['phone'], (int) $province['id'], (int) $city['id'],
                $form['address'], $form['description'], $form['working_hours'], $form['instagram'], $logoValue, $menuBgValue,
                $form['template_slug'], $form['theme_primary'], $form['theme_accent'], $form['theme_bg'], $form['theme_text'],
                $form['theme_font'], $form['theme_image_size'], $form['theme_product_layout'], $form['theme_category_style'],
                (int) $form['is_featured'], (int) $form['is_active'],
            ];
            if ($isEdit) {
                $fields[] = $id;
                q(
                    'UPDATE restaurants SET name=?, slug=?, cuisine=?, phone=?, province_id=?, city_id=?, address=?, description=?, working_hours=?, instagram=?, logo=?, menu_bg=?, template_slug=?, theme_primary=?, theme_accent=?, theme_bg=?, theme_text=?, theme_font=?, theme_image_size=?, theme_product_layout=?, theme_category_style=?, is_featured=?, is_active=? WHERE id=?',
                    $fields
                );
                $restaurantId = $id;
            } else {
                q(
                    'INSERT INTO restaurants (name, slug, cuisine, phone, province_id, city_id, address, description, working_hours, instagram, logo, menu_bg, template_slug, theme_primary, theme_accent, theme_bg, theme_text, theme_font, theme_image_size, theme_product_layout, theme_category_style, is_featured, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                    $fields
                );
                $restaurantId = (int) $pdo->lastInsertId();
            }

            if ($menu) {
                q('UPDATE menus SET title = ?, slug = ?, is_active = ? WHERE id = ?', [$form['menu_title'], $menuSlug, (int) $form['menu_active'], (int) $menu['id']]);
            } else {
                q('INSERT INTO menus (restaurant_id, title, slug, is_active) VALUES (?, ?, ?, ?)', [$restaurantId, $form['menu_title'], $menuSlug, (int) $form['menu_active']]);
            }

            if ($existingAdmin) {
                if ($form['admin_password'] !== '') {
                    q('UPDATE admins SET username = ?, password = ? WHERE id = ?', [$form['admin_username'], password_hash($form['admin_password'], PASSWORD_DEFAULT), (int) $existingAdmin['id']]);
                } else {
                    q('UPDATE admins SET username = ? WHERE id = ?', [$form['admin_username'], (int) $existingAdmin['id']]);
                }
            } elseif ($form['admin_username'] !== '' && $form['admin_password'] !== '') {
                q("INSERT INTO admins (username, password, restaurant_id, role) VALUES (?, ?, ?, 'restaurant_admin')", [$form['admin_username'], password_hash($form['admin_password'], PASSWORD_DEFAULT), $restaurantId]);
            }
            $pdo->commit();
            flash('success', $isEdit ? 'اطلاعات رستوران با موفقیت به‌روزرسانی شد.' : 'رستوران، منو و حساب پنل با موفقیت ساخته شد. حالا می‌توانید محصولات را اضافه کنید.');
            redirect('admin/restaurant/' . $restaurantId . '/edit');
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($newLogo) { delete_upload($newLogo); }
            if ($newMenuBg) { delete_upload($newMenuBg); }
            $errors[] = 'ذخیره اطلاعات انجام نشد. ممکن است نامک یا نام کاربری تکراری باشد؛ دوباره تلاش کنید.';
        }
    }
}

$selectedTpl = $tplMap[$form['template_slug']] ?? $initialMeta;
$previewUrl = $selectedTpl['preview_url'];
$selectedProvince = (string) $form['province_id'];
$selectedCity = (string) $form['city_id'];
$logoUrl = image_url($logoValue ?? '');
$menuBgUrl = image_url($menuBgValue ?? '');
$formAction = $isEdit ? url('admin/restaurant/' . $id . '/edit') : url('admin/restaurant/new');

$panelRole = 'super';
$panelActive = 'restaurants';
$panelTitle = $isEdit ? 'ویرایش رستوران' : 'افزودن رستوران';
$panelSubtitle = $isEdit ? $restaurant['name'] : 'ثبت اطلاعات رستوران، انتخاب قالب و ساخت حساب پنل';
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= $isEdit ? 'ویرایش «' . e($restaurant['name']) . '»' : 'رستوران جدید' ?></h2>
        <p><?= $isEdit ? 'تغییرات پس از ذخیره بلافاصله روی منوی دیجیتال اعمال می‌شود.' : 'بعد از ذخیره، منوی خالی ساخته می‌شود و می‌توانید محصولات را اضافه کنید.' ?></p>
    </div>
    <div class="menu-toolbar-actions">
        <a class="btn btn-outline" href="<?= e(url('admin/restaurants')) ?>">بازگشت به فهرست</a>
        <?php if ($isEdit && $menu): ?>
            <a class="btn btn-ghost" href="<?= e(url('admin/restaurant/' . $id . '/menu')) ?>">مدیریت منو <i class="bi bi-receipt" aria-hidden="true"></i></a>
            <a class="btn btn-outline" href="<?= e(url('menu/' . rawurlencode($menu['slug']) . '?preview=1')) ?>" target="_blank" rel="noopener">پیش‌نمایش منو ↗</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <strong>لطفاً این موارد را بررسی کنید:</strong>
        <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<?php if ($sourceOrder): ?>
    <div class="alert alert-info" role="status">
        اطلاعات این فرم به‌صورت خودکار از درخواست #<?= fa_num((int) $sourceOrder['id']) ?> «<?= e($sourceOrder['restaurant_name']) ?>» پر شده است.
        نام سفارش‌دهنده: <strong><?= e($sourceOrder['contact_name']) ?></strong> · تلفن: <span dir="ltr"><?= fa_num(e($sourceOrder['phone'])) ?></span>.
        مشخصات، لوگو، تصویر پس‌زمینه، قالب و تنظیمات ظاهری از این درخواست پر شده است. لطفاً فقط «نامک» و «نام کاربری/رمز پنل رستوران» را بررسی و تکمیل کنید.
        <a class="table-link" href="<?= e(url('admin/orders')) ?>">بازگشت به درخواست‌ها</a>
    </div>
<?php endif; ?>

<div class="form-toc">
    <a href="#sec-info"><i class="bi bi-1-circle" aria-hidden="true"></i> اطلاعات رستوران</a>
    <a href="#sec-menu"><i class="bi bi-2-circle" aria-hidden="true"></i> منو، قالب و ظاهر</a>
    <a href="#sec-account"><i class="bi bi-3-circle" aria-hidden="true"></i> حساب پنل رستوران</a>
</div>

<form class="panel-form" method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="panel-form-layout">
        <div class="panel-form">
            <section class="form-section" id="sec-info">
                <div class="form-section-head">
                    <span class="form-section-num">۱</span>
                    <div><h2>اطلاعات رستوران</h2><p>این اطلاعات در صفحه پروفایل و بالای منوی دیجیتال نمایش داده می‌شود.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="name">نام رستوران <i>*</i></label>
                        <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" maxlength="150" required placeholder="مثلاً کافه نارنج">
                    </div>
                    <div class="field">
                        <label for="slug">نامک انگلیسی (Slug)</label>
                        <input type="text" id="slug" name="slug" value="<?= e($form['slug']) ?>" maxlength="90" dir="ltr" placeholder="cafe-naranj">
                        <small class="field-hint">در نشانی‌ها استفاده می‌شود. اگر خالی بگذارید، به‌صورت خودکار ساخته می‌شود. فقط حروف کوچک انگلیسی، عدد و خط تیره.</small>
                    </div>
                    <div class="field">
                        <label for="cuisine">سبک غذایی <i>*</i></label>
                        <input type="text" id="cuisine" name="cuisine" value="<?= e($form['cuisine']) ?>" maxlength="80" required placeholder="مثلاً کافه و قهوه تخصصی، برگر و فست‌فود، سنتی ایرانی">
                    </div>
                    <div class="field">
                        <label for="phone">شماره تماس <i>*</i></label>
                        <input type="text" id="phone" name="phone" value="<?= e($form['phone']) ?>" maxlength="30" required placeholder="۰۲۱-۱۲۳۴۵۶۷۸">
                    </div>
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
                        <textarea id="description" name="description" maxlength="2000" placeholder="توضیح کوتاه و جذاب درباره رستوران، فضای آن و تخصص‌هایش…"><?= e($form['description']) ?></textarea>
                        <small class="field-hint">حداکثر ۲۰۰۰ کاراکتر؛ در صفحه پروفایل و بالای منو نمایش داده می‌شود.</small>
                    </div>
                    <div class="field full">
                        <label>لوگوی رستوران</label>
                        <div class="image-upload">
                            <div class="image-preview" id="logoPreview" style="background-size:cover;background-position:center;<?= $logoUrl ? 'background-image:url(\'' . e($logoUrl) . '\')' : '' ?>"><?= $logoUrl ? '' : '<i class="bi bi-egg-fried" aria-hidden="true"></i>' ?></div>
                            <div class="image-upload-info">
                                <input type="hidden" name="keep_logo" value="<?= e($logoValue ?? '') ?>">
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
                                <input type="hidden" name="keep_menu_bg" value="<?= e($menuBgValue ?? '') ?>">
                                <input type="file" name="menu_bg" accept="image/jpeg,image/png,image/webp" data-image-preview="#menuBgPreview">
                                <small>تصویر محیط رستوران یا کافه به‌عنوان پس‌زمینه منوی دیجیتال · JPG، PNG یا WebP · حداکثر ۳ مگابایت · پیشنهاد: تصویر افقی.</small>
                                <?php if ($menuBgUrl): ?><label class="check-row" style="margin-top:6px;padding:6px 9px"><input type="checkbox" name="remove_menu_bg" value="1"><span>حذف تصویر پس‌زمینه فعلی</span></label><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="form-section" id="sec-menu">
                <div class="form-section-head">
                    <span class="form-section-num">۲</span>
                    <div><h2>منو، قالب و ظاهر</h2><p>قالب و رنگ‌بندی را انتخاب کنید؛ بعداً هم می‌توانید تغییر دهید.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="menu_title">عنوان منو <i>*</i></label>
                        <input type="text" id="menu_title" name="menu_title" value="<?= e($form['menu_title']) ?>" maxlength="150" required>
                    </div>
                    <div class="field">
                        <label for="menu_slug">نامک لینک منو</label>
                        <input type="text" id="menu_slug" name="menu_slug" value="<?= e($form['menu_slug']) ?>" maxlength="90" dir="ltr" placeholder="مثلاً cafe-naranj">
                        <small class="field-hint">لینک نهایی: <code dir="ltr">/menu/<?= e($form['menu_slug'] !== '' ? $form['menu_slug'] : 'your-slug') ?></code> — اگر خالی باشد از نامک رستوران استفاده می‌شود.</small>
                    </div>
                    <div class="field full">
                        <label for="template_slug">قالب منوی دیجیتال <i>*</i></label>
                        <select id="template_slug" name="template_slug" data-template-preview-select required>
                            <?php foreach ($templates as $tpl): ?>
                                <option value="<?= e($tpl['slug']) ?>" data-preview="<?= e($tpl['preview_url']) ?>" <?= $form['template_slug'] === $tpl['slug'] ? 'selected' : '' ?>><?= e($tpl['name']) ?> — <?= e($tpl['tagline']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="field-hint">با تغییر قالب، پیش‌نمایش کنار فرم به‌روز می‌شود. قالب‌های بیشتر را در <a href="<?= e(url('templates')) ?>" target="_blank" rel="noopener">گالری قالب‌ها</a> ببینید.</small>
                    </div>
                    <div class="field full">
                        <label for="theme_preset">اعمال سریع سبک رنگی</label>
                        <select id="theme_preset" data-theme-preset>
                            <option value="">— یک سبک آماده انتخاب کنید —</option>
                            <?php foreach ($presets as $key => $preset): ?>
                                <option value="<?= e($key) ?>" data-colors="<?= e(json_encode(['primary' => $preset['primary'], 'accent' => $preset['accent'], 'bg' => $preset['bg'], 'text' => $preset['text']], JSON_UNESCAPED_UNICODE)) ?>"><?= e($preset['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="field-hint">با انتخاب سبک، رنگ‌های زیر پر می‌شوند و می‌توانید هر کدام را دستی تغییر دهید.</small>
                    </div>
                    <div class="field full">
                        <label>رنگ‌های اختصاصی</label>
                        <div class="color-inputs">
                            <div class="color-input-wrap"><label for="theme_primary">رنگ اصلی</label><input type="color" id="theme_primary" name="theme_primary" value="<?= e($form['theme_primary']) ?>" data-color-input="primary"></div>
                            <div class="color-input-wrap"><label for="theme_accent">رنگ مکمل</label><input type="color" id="theme_accent" name="theme_accent" value="<?= e($form['theme_accent']) ?>" data-color-input="accent"></div>
                            <div class="color-input-wrap"><label for="theme_bg">پس‌زمینه</label><input type="color" id="theme_bg" name="theme_bg" value="<?= e($form['theme_bg']) ?>" data-color-input="bg"></div>
                            <div class="color-input-wrap"><label for="theme_text">رنگ متن</label><input type="color" id="theme_text" name="theme_text" value="<?= e($form['theme_text']) ?>" data-color-input="text"></div>
                        </div>
                    </div>
                    <div class="field">
                        <label for="theme_font">فونت</label>
                        <select id="theme_font" name="theme_font">
                            <?php foreach ($fonts as $key => $font): ?><option value="<?= e($key) ?>" <?= $form['theme_font'] === $key ? 'selected' : '' ?>><?= e($font['label']) ?></option><?php endforeach; ?>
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
                    <div class="field full">
                        <div class="form-grid">
                            <label class="check-row"><input type="checkbox" name="is_active" value="1" <?= $form['is_active'] === '1' ? 'checked' : '' ?>><span><strong>رستوران فعال است</strong><small>صفحه پروفایل و منوی رستوران برای عموم نمایش داده می‌شود.</small></span></label>
                            <label class="check-row"><input type="checkbox" name="menu_active" value="1" <?= $form['menu_active'] === '1' ? 'checked' : '' ?>><span><strong>منوی دیجیتال فعال است</strong><small>در صورت غیرفعال بودن، منو فقط در حالت پیش‌نمایش مدیران دیده می‌شود.</small></span></label>
                            <label class="check-row"><input type="checkbox" name="is_featured" value="1" <?= $form['is_featured'] === '1' ? 'checked' : '' ?>><span><strong>نمایش در رستوران‌های برتر</strong><small>در صورت فعال بودن رستوران، در صفحه اصلی نمایش داده می‌شود.</small></span></label>
                        </div>
                    </div>
                </div>
            </section>

            <section class="form-section" id="sec-account">
                <div class="form-section-head">
                    <span class="form-section-num">۳</span>
                    <div><h2>حساب پنل رستوران</h2><p>این حساب فقط به منوی همین رستوران دسترسی دارد. ثبت‌نام عمومی وجود ندارد.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="admin_username">نام کاربری پنل رستوران <?= !$existingAdmin && !$isEdit ? '<i>*</i>' : '' ?></label>
                        <input type="text" id="admin_username" name="admin_username" value="<?= e($form['admin_username']) ?>" maxlength="60" dir="ltr" autocomplete="off" placeholder="cafe-naranj-admin">
                        <small class="field-hint"><?= $existingAdmin ? 'حساب فعلی: ' . e($existingAdmin['username']) . ' — می‌توانید نام کاربری را تغییر دهید.' : ($isEdit ? 'در صورت تمایل به ساخت حساب، نام کاربری و رمز عبور را وارد کنید.' : '۳ تا ۳۰ کاراکتر انگلیسی، عدد، نقطه، خط تیره یا زیرخط.') ?></small>
                    </div>
                    <div class="field">
                        <label for="admin_password">رمز عبور <?= !$existingAdmin && !$isEdit ? '<i>*</i>' : '' ?></label>
                        <input type="password" id="admin_password" name="admin_password" autocomplete="new-password" placeholder="<?= $existingAdmin ? 'برای تغییر رمز، رمز جدید را وارد کنید' : 'حداقل ۸ کاراکتر' ?>">
                        <small class="field-hint"><?= $existingAdmin ? 'اگر می‌خواهید رمز فعلی تغییر نکند، این قسمت را خالی بگذارید.' : 'حداقل ۸ کاراکتر؛ رمز به‌صورت امن (هش‌شده) ذخیره می‌شود.' ?></small>
                    </div>
                    <div class="field">
                        <label for="admin_password2">تکرار رمز عبور</label>
                        <input type="password" id="admin_password2" name="admin_password2" autocomplete="new-password" placeholder="رمز عبور را دوباره وارد کنید">
                    </div>
                </div>
            </section>

            <div class="form-actions">
                <a class="btn btn-outline" href="<?= e(url('admin/restaurants')) ?>">انصراف</a>
                <button class="btn btn-primary" type="submit"><?= $isEdit ? 'ذخیره تغییرات' : 'ایجاد رستوران و منو' ?> <span aria-hidden="true">←</span></button>
            </div>
        </div>

        <aside class="panel-side-stack">
            <div class="form-preview-card">
                <h3>پیش‌نمایش قالب</h3>
                <p>نمونه ظاهر منو با قالب انتخاب‌شده (با داده‌های نمونه)</p>
                <div class="form-preview-phone">
                    <div class="form-preview-notch" aria-hidden="true"></div>
                    <iframe id="templatePreviewFrame" src="<?= e($previewUrl) ?>" title="پیش‌نمایش قالب انتخاب‌شده" scrolling="no"></iframe>
                </div>
                <a class="form-preview-link" id="templatePreviewLink" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener">باز کردن پیش‌نمایش تمام‌صفحه ↗</a>
            </div>
            <div class="tips-card">
                <h3>نکته‌های مهم</h3>
                <ul>
                    <li>رنگ‌ها و فونت روی همه بخش‌های منو اعمال می‌شوند.</li>
                    <li>اگر لوگو نداشته باشید، حرف اول نام زیبا نمایش داده می‌شود.</li>
                    <li>محصولات را بعد از ذخیره از بخش «مدیریت منو» اضافه کنید.</li>
                    <li>حساب پنل رستوران فقط به همین رستوران دسترسی دارد.</li>
                </ul>
            </div>
        </aside>
    </div>
</form>
<?php require __DIR__ . '/../panel_footer.php'; ?>
