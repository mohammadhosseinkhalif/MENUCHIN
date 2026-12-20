<?php
/** robots.txt پویا تا نشانی درست سایت‌مپ با BASE_URL ساخته شود */
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=3600');
$disallow = [
    '/login',
    '/order/preview',
    '/admin',
    '/panel',
    '/Setup',
];
echo "User-agent: *\n";
echo "Allow: /\n";
foreach ($disallow as $path) {
    echo 'Disallow: ' . url($path) . "\n";
}
echo 'Disallow: /menu/*?preview=1' . "\n";
echo 'Disallow: /r/*?preview=1' . "\n";
echo "\n";
echo 'Sitemap: ' . absolute_url('sitemap.xml') . "\n";
exit;
