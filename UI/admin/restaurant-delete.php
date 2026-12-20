<?php
require_super();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('/admin/restaurants');
}
csrf_check();
$id = (int) ($params['id'] ?? 0);
$restaurant = q_one('SELECT id, name, logo, menu_bg FROM restaurants WHERE id = ?', [$id]);
if (!$restaurant) {
    flash('error', 'رستوران مورد نظر پیدا نشد.');
    redirect('/admin/restaurants');
}
try {
    q('DELETE FROM restaurants WHERE id = ?', [$id]);
    delete_upload($restaurant['logo']);
    delete_upload($restaurant['menu_bg'] ?? null);
    flash('success', 'رستوران «' . $restaurant['name'] . '» و اطلاعات مرتبط با آن حذف شد.');
} catch (Throwable $e) {
    flash('error', 'حذف رستوران انجام نشد. دوباره تلاش کنید.');
}
redirect('/admin/restaurants');
