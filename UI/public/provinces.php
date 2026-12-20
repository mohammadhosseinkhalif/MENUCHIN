<?php
$slug = (string) ($params['slug'] ?? '');

if ($slug !== '') {
    // صفحه رستوران‌های یک استان
    $province = q_one('SELECT * FROM provinces WHERE slug = ?', [$slug]);
    if (!$province) {
        abort_404('استان مورد نظر پیدا نشد.');
    }
    $cities = q_all(
        'SELECT c.id, c.name, (SELECT COUNT(*) FROM restaurants r WHERE r.city_id = c.id AND r.is_active = 1) AS restaurant_count
         FROM cities c WHERE c.province_id = ? ORDER BY c.name',
        [(int) $province['id']]
    );
    $restaurants = q_all(
        "SELECT r.*, c.name AS city_name, p.name AS province_name, m.slug AS menu_slug, m.is_active AS menu_active
         FROM restaurants r
         LEFT JOIN cities c ON c.id = r.city_id
         LEFT JOIN provinces p ON p.id = r.province_id
         LEFT JOIN menus m ON m.restaurant_id = r.id
         WHERE r.is_active = 1 AND r.province_id = ?
         ORDER BY r.is_featured DESC, r.created_at DESC LIMIT 60",
        [(int) $province['id']]
    );
    $pageTitle = 'رستوران‌های استان ' . $province['name'] . ' | ' . config('name');
    $pageDescription = 'فهرست رستوران‌ها و کافه‌های دارای منوی دیجیتال در استان ' . $province['name'] . '؛ شهر را انتخاب کنید و منوی رستوران را ببینید.';
    $bodyClass = 'page-province';
    require __DIR__ . '/header.php';
    ?>
    <section class="page-hero page-hero-listing">
        <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
        <div class="container">
            <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><a href="<?= e(url('provinces')) ?>">استان‌ها</a><span>/</span><span><?= e($province['name']) ?></span></nav>
            <div class="page-hero-copy">
                <span class="section-kicker"><i></i> استان <?= e($province['name']) ?></span>
                <h1>رستوران‌های استان<br><span class="mark-yellow"><?= e($province['name']) ?></span></h1>
                <p>رستوران‌ها و کافه‌های این استان را ببین و منوی دیجیتال‌شان را مرور کن. برای دیدن رستوران‌های یک شهر خاص، روی نام شهر بزن.</p>
                <div class="city-link-cloud">
                    <?php foreach ($cities as $c): ?>
                        <a href="<?= e(url('city/' . (int) $c['id'])) ?>"><?= e($c['name']) ?> <span><?= fa_num((int) $c['restaurant_count']) ?></span></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <section class="section listing-section">
        <div class="container">
            <div class="listing-head">
                <h2><?= fa_num(count($restaurants)) ?> رستوران در استان <?= e($province['name']) ?></h2>
                <a class="listing-head-link" href="<?= e(url('provinces')) ?>">همه استان‌ها ←</a>
            </div>
            <?php
            $emptyTitle = 'هنوز رستورانی در استان ' . $province['name'] . ' ثبت نشده';
            $emptyText = 'اولین رستوران این استان می‌تواند رستوران شما باشد؛ همین حالا سفارش ساخت منو ثبت کنید.';
            require __DIR__ . '/_restaurant_cards.php';
            ?>
        </div>
    </section>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}

// فهرست همه استان‌ها
$provinces = q_all(
    'SELECT p.id, p.name, p.slug,
        (SELECT COUNT(*) FROM cities c WHERE c.province_id = p.id) AS city_count,
        (SELECT COUNT(*) FROM restaurants r WHERE r.province_id = p.id AND r.is_active = 1) AS restaurant_count
     FROM provinces p ORDER BY p.name'
);
$citiesByProvince = [];
foreach (q_all('SELECT id, province_id, name FROM cities ORDER BY name') as $c) {
    $citiesByProvince[(int) $c['province_id']][] = $c;
}
$pageTitle = 'استان‌ها | رستوران‌ها و کافه‌های دارای منوی دیجیتال | ' . config('name');
$pageDescription = 'فهرست استان‌های ایران و تعداد رستوران‌ها و کافه‌های دارای منوی دیجیتال در هر استان.';
$bodyClass = 'page-provinces';
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-listing">
    <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>استان‌ها</span></nav>
        <div class="page-hero-copy">
            <span class="section-kicker"><i></i> استان‌های ایران</span>
            <h1>رستوران‌های هر استان،<br><span class="mark-yellow">یک کلیک دورتر!</span></h1>
            <p>استان موردنظرت را انتخاب کن تا رستوران‌ها و کافه‌های دارای منوی دیجیتال آن را ببینی. <?= fa_num(count($provinces)) ?> استان و شهرهایشان اینجاست.</p>
        </div>
    </div>
</section>

<section class="section listing-section">
    <div class="container">
        <div class="province-grid">
            <?php foreach ($provinces as $i => $p): $pCities = $citiesByProvince[(int) $p['id']] ?? []; ?>
                <article class="province-card">
                    <div class="province-card-top">
                        <span class="province-num"><?= fa_num(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                        <div>
                            <h2><?= e($p['name']) ?></h2>
                            <span class="province-count"><?= fa_num((int) $p['restaurant_count']) ?> رستوران · <?= fa_num((int) $p['city_count']) ?> شهر</span>
                        </div>
                    </div>
                    <div class="province-cities">
                        <?php foreach (array_slice($pCities, 0, 6) as $c): ?>
                            <a href="<?= e(url('city/' . (int) $c['id'])) ?>"><?= e($c['name']) ?></a>
                        <?php endforeach; ?>
                        <?php if (count($pCities) > 6): ?><span>+<?= fa_num(count($pCities) - 6) ?> شهر دیگر</span><?php endif; ?>
                    </div>
                    <div class="province-card-foot">
                        <a class="btn btn-outline btn-sm" href="<?= e(url('province/' . rawurlencode($p['slug']))) ?>">رستوران‌های استان <span aria-hidden="true">←</span></a>
                        <a class="province-cities-link" href="<?= e(url('cities')) ?>">همه شهرها</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
