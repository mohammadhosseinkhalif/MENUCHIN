<?php
/** نقشه سایت XML پویا برای صفحات عمومی و منوهای فعال */
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

$urls = [];
$add = function (string $path, string $lastmod = '', string $changefreq = 'weekly', string $priority = '0.6') use (&$urls) {
    $urls[] = ['loc' => absolute_url($path), 'lastmod' => $lastmod, 'changefreq' => $changefreq, 'priority' => $priority];
};

$add('', '', 'daily', '1.0');
$add('templates', '', 'weekly', '0.9');
$add('order', '', 'monthly', '0.9');
$add('description', '', 'monthly', '0.8');
$add('restaurants', '', 'daily', '0.8');
$add('about', '', 'monthly', '0.5');
$add('contact', '', 'monthly', '0.5');
$add('provinces', '', 'weekly', '0.5');
$add('cities', '', 'weekly', '0.5');

foreach (templates_all(false, true) as $tpl) {
    $add('templates/' . rawurlencode($tpl['slug']), '', 'monthly', '0.7');
}

try {
    foreach (q_all('SELECT slug FROM provinces ORDER BY id') as $p) {
        $add('province/' . rawurlencode($p['slug']), '', 'weekly', '0.5');
    }
    foreach (q_all('SELECT id FROM cities ORDER BY id') as $c) {
        $add('city/' . (int) $c['id'], '', 'weekly', '0.4');
    }
    $restaurants = q_all(
        "SELECT r.slug, r.updated_at, m.slug AS menu_slug, m.is_active AS menu_active
         FROM restaurants r
         LEFT JOIN menus m ON m.restaurant_id = r.id
         WHERE r.is_active = 1
         ORDER BY r.updated_at DESC LIMIT 500"
    );
    foreach ($restaurants as $r) {
        $lastmod = !empty($r['updated_at']) ? date('Y-m-d', strtotime((string) $r['updated_at'])) : '';
        $add('r/' . rawurlencode($r['slug']), $lastmod, 'weekly', '0.6');
        if ((int) ($r['menu_active'] ?? 0) === 1 && !empty($r['menu_slug'])) {
            $add('menu/' . rawurlencode($r['menu_slug']), $lastmod, 'weekly', '0.7');
        }
    }
} catch (Throwable $e) {
    // در صورت خطای دیتابیس، حداقل صفحات ثابت در نقشه می‌مانند.
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if ($u['lastmod'] !== '') {
        echo '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
    }
    echo '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
    echo '    <priority>' . $u['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>' . "\n";
exit;
