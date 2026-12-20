<?php
/** صفحه اصلی منوی دیجیتال رستوران (رندر با قالب انتخابی) */
$slug = (string) ($params['slug'] ?? '');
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
    abort_404('منوی مورد نظر پیدا نشد.');
}
$isPreviewRequest = (($_GET['preview'] ?? '') === '1');
$canPreview = false;
if ($isPreviewRequest) {
    $admin = current_admin();
    if (!$admin) {
        $next = '/menu/' . rawurlencode($slug) . '?preview=1';
        $_SESSION['after_login'] = $next;
        redirect('/login');
    }
    if (!can_manage_restaurant((int) $row['restaurant_id'])) {
        abort_403('شما اجازه مشاهده پیش‌نمایش این منو را ندارید.');
    }
    $canPreview = true;
}
$isActive = ((int) $row['menu_active'] === 1) && ((int) $row['restaurant_active'] === 1);
if (!$isActive && !$canPreview) {
    abort_404('این منو در حال حاضر فعال نیست.');
}

$menu = [
    'id' => (int) $row['menu_id'],
    'restaurant_id' => (int) $row['restaurant_id'],
    'title' => $row['menu_title'],
    'slug' => $row['menu_slug'],
];
$restaurant = $row;
$restaurant['id'] = (int) $row['id'];
$restaurant['slug'] = $row['slug'];
$categories = menu_categories((int) $menu['id'], true);
$meta = template_get((string) $row['template_slug']);
if (!$meta) {
    $meta = template_read_meta('minimal');
}
$ctx = build_menu_context($restaurant, $menu, $categories, $meta, 'live', $canPreview);

if ($canPreview) {
    header('Cache-Control: no-store, max-age=0');
    header('X-Robots-Tag: noindex, nofollow');
}
ob_start();
render_menu_template($meta['slug'], $ctx);
$html = ob_get_clean();

if ($canPreview) {
    $editUrl = is_super() ? url('admin/restaurant/' . (int) $row['restaurant_id'] . '/menu') : url('panel/menu');
    $bar = '<div style="position:fixed;bottom:14px;left:50%;transform:translateX(-50%);z-index:99999;background:#12101b;color:#fff;padding:9px 12px 9px 16px;border-radius:99px;display:flex;align-items:center;gap:12px;font-family:Vazirmatn,Tahoma,sans-serif;font-size:12px;box-shadow:0 14px 34px rgba(0,0,0,.35);white-space:nowrap;max-width:calc(100% - 24px)">'
        . '<span><i class="bi bi-eye" aria-hidden="true"></i> حالت پیش‌نمایش' . ($isActive ? '' : ' · منو غیرفعال است') . '</span>'
        . '<a href="' . e($editUrl) . '" style="background:#ffd21e;color:#12101b;padding:5px 12px;border-radius:99px;font-weight:800;text-decoration:none">بازگشت به پنل</a>'
        . '</div>';
    $html = preg_replace('/<\/body>/i', $bar . '</body>', $html, 1) ?? $html;
}
echo $html;
exit;
