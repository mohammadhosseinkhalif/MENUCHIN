<?php
/**
 * منطق مشترک سفارش ساخت منو: اعتبارسنجی، پیش‌نویس نشست و ساخت پیش‌نمایش کامل
 */

function order_form_defaults(): array
{
    return [
        'restaurant_name' => '',
        'contact_name' => '',
        'phone' => '',
        'province_id' => '',
        'city_id' => '',
        'address' => '',
        'cuisine' => '',
        'working_hours' => '',
        'instagram' => '',
        'description' => '',
        'notes' => '',
        'menu_title' => 'منوی اصلی',
        'logo' => '',
        'menu_bg' => '',
        'template_slug' => '',
        'color_style' => 'energy',
        'theme_font' => '',
        'theme_image_size' => '',
        'theme_product_layout' => '',
        'theme_category_style' => '',
        'consent' => false,
    ];
}

function order_read_input(): array
{
    $in = order_form_defaults();
    $limits = [
        'restaurant_name' => 150, 'contact_name' => 120, 'phone' => 30, 'province_id' => 10, 'city_id' => 10,
        'address' => 500, 'cuisine' => 80, 'working_hours' => 150, 'instagram' => 120, 'description' => 1000,
        'notes' => 1000, 'menu_title' => 150, 'template_slug' => 80, 'color_style' => 40,
        'theme_font' => 20, 'theme_image_size' => 10, 'theme_product_layout' => 10, 'theme_category_style' => 10,
    ];
    foreach ($limits as $k => $max) {
        $in[$k] = post_str($k, $max);
    }
    return $in;
}

/** پاک‌سازی آیدی اینستاگرام: حذف @ و نشانی کامل صفحه */
function order_clean_instagram(string $value): string
{
    $value = trim($value);
    if (preg_match('~^https?://(?:www\.)?instagram\.com/~i', $value)) {
        $value = preg_replace('~^https?://(?:www\.)?instagram\.com/~i', '', $value) ?? '';
    }
    $value = preg_split('~[?#/]~', $value)[0] ?? '';
    return ltrim(trim($value), '@');
}

/**
 * اعتبارسنجی کامل ورودی سفارش.
 * خروجی: [داده‌های پاک‌سازی‌شده، فهرست خطاها]
 */
function order_validate(array $in): array
{
    $data = order_form_defaults();
    $errors = [];
    $data['restaurant_name'] = trim((string) ($in['restaurant_name'] ?? ''));
    $data['contact_name'] = trim((string) ($in['contact_name'] ?? ''));
    $data['phone'] = trim((string) ($in['phone'] ?? ''));
    $data['province_id'] = (int) ($in['province_id'] ?? 0);
    $data['city_id'] = (int) ($in['city_id'] ?? 0);
    $data['address'] = trim((string) ($in['address'] ?? ''));
    $data['cuisine'] = trim((string) ($in['cuisine'] ?? ''));
    $data['working_hours'] = trim((string) ($in['working_hours'] ?? ''));
    $data['instagram'] = order_clean_instagram((string) ($in['instagram'] ?? ''));
    $data['description'] = trim((string) ($in['description'] ?? ''));
    $data['notes'] = trim((string) ($in['notes'] ?? ''));
    $data['menu_title'] = trim((string) ($in['menu_title'] ?? ''));
    $data['template_slug'] = strtolower(trim((string) ($in['template_slug'] ?? '')));
    $data['color_style'] = trim((string) ($in['color_style'] ?? ''));
    $data['theme_font'] = trim((string) ($in['theme_font'] ?? ''));
    $data['theme_image_size'] = trim((string) ($in['theme_image_size'] ?? ''));
    $data['theme_product_layout'] = trim((string) ($in['theme_product_layout'] ?? ''));
    $data['theme_category_style'] = trim((string) ($in['theme_category_style'] ?? ''));
    $data['consent'] = !empty($in['consent']);

    $rnLen = mb_strlen($data['restaurant_name'], 'UTF-8');
    if ($rnLen < 2 || $rnLen > 150) {
        $errors[] = 'نام رستوران را وارد کنید (۲ تا ۱۵۰ کاراکتر).';
    }
    $cnLen = mb_strlen($data['contact_name'], 'UTF-8');
    if ($cnLen < 2 || $cnLen > 120) {
        $errors[] = 'نام سفارش‌دهنده را وارد کنید (۲ تا ۱۲۰ کاراکتر).';
    }
    $phoneNormalized = en_digits(preg_replace('/[\s\-()]+/', '', $data['phone']) ?? '');
    if (str_starts_with($phoneNormalized, '+98')) {
        $phoneNormalized = '0' . substr($phoneNormalized, 3);
    } elseif (str_starts_with($phoneNormalized, '0098')) {
        $phoneNormalized = '0' . substr($phoneNormalized, 4);
    }
    if (!preg_match('/^0[0-9]{10}$/', $phoneNormalized)) {
        $errors[] = 'شماره تماس را درست وارد کنید؛ مثلاً ۰۹۱۲۱۲۳۴۵۶۷ یا ۰۲۱۱۲۳۴۵۶۷۸.';
    }
    $data['phone'] = $phoneNormalized;
    $province = $data['province_id'] > 0 ? q_one('SELECT id, name FROM provinces WHERE id = ?', [$data['province_id']]) : null;
    if (!$province) {
        $errors[] = 'استان را انتخاب کنید.';
    }
    $city = $data['city_id'] > 0 ? q_one('SELECT id, province_id, name FROM cities WHERE id = ?', [$data['city_id']]) : null;
    if (!$city) {
        $errors[] = 'شهر را انتخاب کنید.';
    } elseif ($province && (int) $city['province_id'] !== (int) $province['id']) {
        $errors[] = 'شهر انتخاب‌شده باید در استان انتخاب‌شده باشد.';
    }
    $data['province_name'] = $province['name'] ?? '';
    $data['city_name'] = $city['name'] ?? '';

    $addrLen = mb_strlen($data['address'], 'UTF-8');
    if ($addrLen < 5 || $addrLen > 500) {
        $errors[] = 'آدرس رستوران را کامل‌تر وارد کنید (حداقل ۵ کاراکتر).';
    }
    $cuisineLen = mb_strlen($data['cuisine'], 'UTF-8');
    if ($cuisineLen < 2 || $cuisineLen > 80) {
        $errors[] = 'سبک غذایی رستوران یا کافه را وارد کنید (۲ تا ۸۰ کاراکتر).';
    }
    if (mb_strlen($data['working_hours'], 'UTF-8') > 150) {
        $errors[] = 'ساعات فعالیت نباید بیشتر از ۱۵۰ کاراکتر باشد.';
    }
    if ($data['instagram'] !== '' && !preg_match('/^[A-Za-z0-9._]{1,100}$/', $data['instagram'])) {
        $errors[] = 'آیدی اینستاگرام فقط می‌تواند شامل حروف انگلیسی، عدد، نقطه و زیرخط باشد.';
    }
    if (mb_strlen($data['description'], 'UTF-8') > 1000) {
        $errors[] = 'درباره رستوران نباید بیشتر از ۱۰۰۰ کاراکتر باشد.';
    }
    if (mb_strlen($data['notes'], 'UTF-8') > 1000) {
        $errors[] = 'توضیحات تکمیلی نباید بیشتر از ۱۰۰۰ کاراکتر باشد.';
    }
    $mtLen = mb_strlen($data['menu_title'], 'UTF-8');
    if ($mtLen < 2 || $mtLen > 150) {
        $errors[] = 'عنوان منو را وارد کنید (۲ تا ۱۵۰ کاراکتر).';
    }
    $chosenTemplate = template_get($data['template_slug'], true);
    if (!$chosenTemplate) {
        $errors[] = 'قالب انتخاب‌شده معتبر نیست.';
    }
    $presets = theme_presets();
    if (!isset($presets[$data['color_style']])) {
        $errors[] = 'سبک رنگ‌بندی را انتخاب کنید.';
    }
    $td = $chosenTemplate['defaults'] ?? template_default_meta('minimal')['defaults'];
    $fonts = array_keys(theme_fonts());
    if (!in_array($data['theme_font'], $fonts, true)) {
        $data['theme_font'] = $td['font'];
    }
    if (!in_array($data['theme_image_size'], ['sm', 'md', 'lg'], true)) {
        $data['theme_image_size'] = $td['image_size'];
    }
    if (!in_array($data['theme_product_layout'], ['grid', 'list'], true)) {
        $data['theme_product_layout'] = $td['product_layout'];
    }
    if (!in_array($data['theme_category_style'], ['pills', 'tabs', 'plain'], true)) {
        $data['theme_category_style'] = $td['category_style'];
    }
    if (!$data['consent']) {
        $errors[] = 'برای ادامه باید تأیید کنید که اطلاعات واردشده درست است و با تماس هماهنگی موافقت می‌کنید.';
    }
    return [$data, $errors];
}

function order_draft_set(array $data): void
{
    $_SESSION['order_draft'] = [
        'restaurant_name' => $data['restaurant_name'],
        'contact_name' => $data['contact_name'],
        'phone' => $data['phone'],
        'province_id' => (int) $data['province_id'],
        'city_id' => (int) $data['city_id'],
        'address' => $data['address'],
        'cuisine' => $data['cuisine'],
        'working_hours' => $data['working_hours'],
        'instagram' => $data['instagram'],
        'description' => $data['description'],
        'notes' => $data['notes'],
        'menu_title' => $data['menu_title'],
        'logo' => (string) ($data['logo'] ?? ''),
        'menu_bg' => (string) ($data['menu_bg'] ?? ''),
        'template_slug' => $data['template_slug'],
        'color_style' => $data['color_style'],
        'theme_font' => $data['theme_font'],
        'theme_image_size' => $data['theme_image_size'],
        'theme_product_layout' => $data['theme_product_layout'],
        'theme_category_style' => $data['theme_category_style'],
        'province_name' => $data['province_name'] ?? '',
        'city_name' => $data['city_name'] ?? '',
        'consent' => 1,
        'saved_at' => time(),
    ];
}

function order_draft_get(): ?array
{
    $draft = $_SESSION['order_draft'] ?? null;
    return is_array($draft) && !empty($draft['template_slug']) ? $draft : null;
}

function order_draft_clear(bool $deleteUploads = true): void
{
    if ($deleteUploads) {
        $draft = $_SESSION['order_draft'] ?? null;
        if (is_array($draft)) {
            foreach (['logo', 'menu_bg'] as $field) {
                if (!empty($draft[$field])) {
                    delete_upload((string) $draft[$field]);
                }
            }
        }
    }
    unset($_SESSION['order_draft']);
}

/** ساخت کانتکست قالب برای پیش‌نمایش کامل با اطلاعات واردشده مشتری */
function order_preview_context(array $draft): ?array
{
    $meta = template_get((string) $draft['template_slug'], true);
    if (!$meta) {
        return null;
    }
    $presets = theme_presets();
    $preset = $presets[$draft['color_style'] ?? ''] ?? $presets['energy'];
    $demo = template_demo_context($meta['slug']);
    $restaurant = $demo['restaurant'];
    $restaurant['name'] = (string) $draft['restaurant_name'];
    $desc = trim((string) ($draft['description'] ?? ''));
    $restaurant['description'] = $desc !== '' ? excerpt($desc, 240) : 'منوی دیجیتال اختصاصی؛ پیش‌نمایش با اطلاعات سفارش شما';
    $restaurant['phone'] = (string) $draft['phone'];
    $restaurant['address'] = (string) $draft['address'];
    $restaurant['city_name'] = (string) ($draft['city_name'] ?? '');
    $restaurant['province_name'] = (string) ($draft['province_name'] ?? '');
    $restaurant['working_hours'] = (string) ($draft['working_hours'] ?? '');
    $restaurant['cuisine'] = (string) ($draft['cuisine'] ?? '');
    $restaurant['instagram'] = (string) ($draft['instagram'] ?? '');
    $restaurant['logo'] = (string) ($draft['logo'] ?? '');
    $restaurant['menu_bg'] = (string) ($draft['menu_bg'] ?? '');
    $restaurant['slug'] = 'preview';
    $restaurant['template_slug'] = $meta['slug'];
    $restaurant['theme_primary'] = $preset['primary'];
    $restaurant['theme_accent'] = $preset['accent'];
    $restaurant['theme_bg'] = $preset['bg'];
    $restaurant['theme_text'] = $preset['text'];
    $restaurant['theme_font'] = $draft['theme_font'] ?? null;
    $restaurant['theme_image_size'] = $draft['theme_image_size'] ?? null;
    $restaurant['theme_product_layout'] = $draft['theme_product_layout'] ?? null;
    $restaurant['theme_category_style'] = $draft['theme_category_style'] ?? null;
    $menuTitle = trim((string) ($draft['menu_title'] ?? ''));
    $menu = $demo['menu'];
    $menu['title'] = $menuTitle !== '' ? $menuTitle : 'منوی اصلی';
    $meta2 = $meta;
    $ctx = [
        'restaurant' => $restaurant,
        'menu' => $menu,
        'categories' => $demo['categories'],
        'focus_product' => null,
        'mode' => 'demo',
        'preview' => true,
        'template' => $meta2,
        'theme' => theme_resolve($restaurant, $meta2),
    ];
    return $ctx;
}
