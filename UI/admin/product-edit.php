<?php
require_super();
$id = (int) ($params['id'] ?? 0);
$pid = (int) ($params['pid'] ?? 0);
$restaurant = q_one('SELECT * FROM restaurants WHERE id = ?', [$id]);
if (!$restaurant) {
    flash('error', 'رستوران مورد نظر پیدا نشد.');
    redirect('/admin/restaurants');
}
$menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$id]);
if (!$menu) {
    $slug = unique_slug('menus', $restaurant['slug']);
    q('INSERT INTO menus (restaurant_id, title, slug, is_active) VALUES (?, ?, ?, 1)', [$id, 'منوی اصلی', $slug]);
    $menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$id]);
}
$product = null;
if ($pid > 0) {
    $product = q_one('SELECT * FROM products WHERE id = ? AND menu_id = ?', [$pid, (int) $menu['id']]);
    if (!$product) {
        flash('error', 'محصول مورد نظر پیدا نشد یا به این منو تعلق ندارد.');
        redirect('admin/restaurant/' . $id . '/menu');
    }
}

$panelRole = 'super';
$panelActive = 'restaurants';
$menuPagePath = 'admin/restaurant/' . $id . '/menu';
$productBasePath = 'admin/restaurant/' . $id . '/product';
$backUrl = url('admin/restaurants');
$previewUrl = url('menu/' . rawurlencode($menu['slug']) . '?preview=1');

require __DIR__ . '/../product-form.php';
