<?php
/** پیش‌نمایش زنده و مستقل یک قالب با داده‌های نمونه
 * قالب‌های غیرفعال فقط برای مدیر اصلی قابل پیش‌نمایش هستند.
 */
$slug = (string) ($params['slug'] ?? '');
$meta = template_get($slug, false);
if (!$meta) {
    abort_404('قالب مورد نظر پیدا نشد.');
}
$active = true;
try {
    $state = q_val('SELECT is_active FROM templates WHERE slug = ?', [$slug]);
    if ($state !== false) {
        $active = (int) $state === 1;
    }
} catch (Throwable $e) {
    $active = true;
}
if (!$active && !is_super()) {
    abort_404('قالب مورد نظر پیدا نشد یا غیرفعال شده است.');
}
header('Cache-Control: no-store, max-age=0');
header('X-Robots-Tag: noindex, follow');
$ctx = template_demo_context($meta['slug']);
$ctx['demo_links'] = true;
$demoProductId = isset($_GET['product']) ? (int) $_GET['product'] : 0;
if ($demoProductId > 0) {
    foreach ($ctx['categories'] as $cat) {
        foreach ($cat['products'] as $p) {
            if ((int) $p['id'] === $demoProductId) {
                $p['category_name'] = $cat['name'];
                $ctx['focus_product'] = $p;
                break 2;
            }
        }
    }
}
render_menu_template($meta['slug'], $ctx);
exit;
