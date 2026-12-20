<?php
$admin = require_restaurant();
$id = (int) $admin['restaurant_id'];
$restaurant = q_one('SELECT * FROM restaurants WHERE id = ?', [$id]);
if (!$restaurant) {
    flash('error', 'رستوران متصل به حساب شما پیدا نشد.');
    redirect('/logout');
}
$menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$id]);
if (!$menu) {
    $slug = unique_slug('menus', $restaurant['slug']);
    q('INSERT INTO menus (restaurant_id, title, slug, is_active) VALUES (?, ?, ?, 1)', [$id, 'منوی اصلی', $slug]);
    $menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$id]);
}

$panelRole = 'restaurant';
$panelActive = 'menu';
$panelTitle = 'منوی من';
$panelSubtitle = 'مدیریت دسته‌بندی‌ها و محصولات ' . $restaurant['name'];
$menuPagePath = 'panel/menu';
$productBasePath = 'panel/product';
$backUrl = url('panel');
$previewUrl = url('menu/' . rawurlencode($menu['slug']) . '?preview=1');

require __DIR__ . '/../menu-manager.php';
