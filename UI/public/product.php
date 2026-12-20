<?php
/** صفحه جزئیات محصول در قالب انتخابی رستوران */
$slug = (string) ($params['slug'] ?? '');
$productId = (int) ($params['id'] ?? 0);
$row = q_one(
    "SELECT m.id AS menu_id, m.title AS menu_title, m.slug AS menu_slug, m.is_active AS menu_active, m.restaurant_id,
            r.id, r.name, r.slug, r.logo, r.menu_bg, r.phone, r.address, r.description, r.working_hours, r.instagram, r.cuisine,
            r.template_slug, r.theme_primary, r.theme_accent, r.theme_bg, r.theme_text, r.theme_font,
            r.theme_image_size, r.theme_product_layout, r.theme_category_style, r.is_active AS restaurant_active,
            c.name AS city_name, p.name AS province_name
     FROM menus m
     JOIN restaurants r ON r.id = m.restaurant_id
     LEFT JOIN cities c ON c.id = r.city_id
     LEFT JOIN provinces p ON p.id = r.province_id
     WHERE m.slug = ?",
    [$slug]
);
if (!$row) {
    abort_404('محصول مورد نظر پیدا نشد.');
}
$isPreviewRequest = (($_GET['preview'] ?? '') === '1');
$canPreview = false;
if ($isPreviewRequest) {
    $admin = current_admin();
    if (!$admin) {
        $_SESSION['after_login'] = '/menu/' . rawurlencode($slug) . '/product/' . $productId . '?preview=1';
        redirect('/login');
    }
    if (!can_manage_restaurant((int) $row['restaurant_id'])) {
        abort_403('شما اجازه مشاهده پیش‌نمایش این محصول را ندارید.');
    }
    $canPreview = true;
}

$menuActive = ((int) $row['menu_active'] === 1) && ((int) $row['restaurant_active'] === 1);
$product = q_one(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ? AND p.menu_id = ?',
    [$productId, (int) $row['menu_id']]
);
if (!$product || (!$menuActive && !$canPreview) || ((int) $product['is_active'] !== 1 && !$canPreview)) {
    abort_404('این محصول در منو وجود ندارد یا فعلاً غیرفعال است.');
}

$menu = ['id' => (int) $row['menu_id'], 'restaurant_id' => (int) $row['restaurant_id'], 'title' => $row['menu_title'], 'slug' => $row['menu_slug']];
$restaurant = $row;
$restaurant['id'] = (int) $row['id'];
$restaurant['slug'] = $row['slug'];
$categories = menu_categories((int) $menu['id'], true);
$meta = template_get((string) $row['template_slug']) ?: template_read_meta('minimal');
$ctx = build_menu_context($restaurant, $menu, $categories, $meta, 'live', $canPreview);
$product['image_url'] = image_url($product['image'] ?? '');
$ctx['focus_product'] = $product;

if ($canPreview) {
    header('X-Robots-Tag: noindex, nofollow');
}
render_menu_template($meta['slug'], $ctx);
exit;
