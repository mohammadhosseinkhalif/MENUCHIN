<?php
$admin = require_restaurant();
$restaurant = q_one('SELECT id FROM restaurants WHERE id = ?', [(int) $admin['restaurant_id']]);
$menu = $restaurant ? q_one('SELECT slug FROM menus WHERE restaurant_id = ?', [(int) $restaurant['id']]) : null;
if (!$restaurant || !$menu) {
    flash('error', 'منویی برای پیش‌نمایش پیدا نشد.');
    redirect('/panel');
}
redirect('menu/' . rawurlencode($menu['slug']) . '?preview=1');
