<?php
/** پیش‌نمایش کامل و تمام‌صفحه قالب با اطلاعات واردشده در فرم سفارش */
require_once dirname(__DIR__, 2) . '/Core/order.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    redirect('order');
}
$draft = order_draft_get();
if (!$draft) {
    flash('info', 'ابتدا اطلاعات سفارش را کامل کنید تا پیش‌نمایش نمایش داده شود.');
    redirect('order');
}
$meta = template_get((string) $draft['template_slug'], true);
if (!$meta) {
    order_draft_clear();
    flash('error', 'قالب انتخاب‌شده در دسترس نیست. لطفاً قالب دیگری انتخاب کنید.');
    redirect('order');
}
$ctx = order_preview_context($draft);
if (!$ctx) {
    redirect('order');
}
header('Cache-Control: no-store, max-age=0');
header('X-Robots-Tag: noindex, nofollow');

ob_start();
render_menu_template($meta['slug'], $ctx);
$html = ob_get_clean();

$presets = theme_presets();
$colorLabel = $presets[$draft['color_style']]['label'] ?? $draft['color_style'] ?? '';
$bar = '<style>'
    . 'body{padding-bottom:104px!important}'
    . '.op-bar{position:fixed;z-index:99999;left:50%;bottom:16px;transform:translateX(-50%);width:min(920px,calc(100% - 24px));'
    . 'display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;'
    . 'background:rgba(18,16,27,.96);color:#fff;border:1px solid rgba(255,255,255,.14);border-radius:20px;'
    . 'padding:12px 16px;box-shadow:0 20px 50px rgba(0,0,0,.35);font-family:Vazirmatn,Tahoma,sans-serif;direction:rtl}'
    . '.op-bar-info{display:flex;flex-direction:column;gap:2px;min-width:180px;line-height:1.7}'
    . '.op-bar-info strong{font-size:13px;font-weight:800}'
    . '.op-bar-info span{font-size:11px;color:rgba(255,255,255,.68)}'
    . '.op-bar-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}'
    . '.op-bar a.op-edit,.op-bar button.op-confirm{display:inline-flex;align-items:center;justify-content:center;gap:6px;'
    . 'border:0;border-radius:99px;padding:9px 16px;font:inherit;font-size:12px;font-weight:800;cursor:pointer;text-decoration:none;white-space:nowrap}'
    . '.op-bar a.op-edit{background:rgba(255,255,255,.1);color:#fff}'
    . '.op-bar a.op-edit:hover{background:rgba(255,255,255,.18)}'
    . '.op-bar button.op-confirm{background:#ffd21e;color:#12101b}'
    . '.op-bar button.op-confirm:hover{background:#ffe066}'
    . '@media(max-width:640px){body{padding-bottom:150px!important}.op-bar{display:block;text-align:center;padding:10px}'
    . '.op-bar-info{min-width:0;margin-bottom:8px}.op-bar-info strong{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}'
    . '.op-bar-actions{justify-content:center}.op-bar a.op-edit,.op-bar button.op-confirm{padding:8px 12px;font-size:11px}}'
    . '</style>'
    . '<div class="op-bar" role="region" aria-label="نوار تأیید سفارش">'
    . '<div class="op-bar-info"><strong>پیش‌نمایش کامل: ' . e($draft['restaurant_name']) . '</strong>'
    . '<span>قالب ' . e($meta['name']) . ' · رنگ ' . e($colorLabel) . ' · اطلاعات سفارش شما اعمال شده است</span></div>'
    . '<div class="op-bar-actions">'
    . '<a class="op-edit" href="' . e(url('order?edit=1')) . '">بازگشت و ویرایش</a>'
    . '<form method="post" action="' . e(url('order')) . '" style="margin:0">'
    . csrf_field()
    . '<input type="hidden" name="action" value="confirm">'
    . '<button class="op-confirm" type="submit">تأیید و ثبت نهایی سفارش</button>'
    . '</form>'
    . '</div></div>';

if (stripos($html, '</body>') !== false) {
    $html = preg_replace('/<\/body>/i', $bar . '</body>', $html, 1) ?? ($html . $bar);
} else {
    $html .= $bar;
}
echo $html;
exit;
