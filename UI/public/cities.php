<?php
$cityId = (int) ($params['id'] ?? 0);

if ($cityId > 0) {
    // صفحه رستوران‌های یک شهر
    $city = q_one('SELECT c.*, p.name AS province_name, p.slug AS province_slug FROM cities c JOIN provinces p ON p.id = c.province_id WHERE c.id = ?', [$cityId]);
    if (!$city) {
        abort_404('شهر مورد نظر پیدا نشد.');
    }
    $siblings = q_all(
        'SELECT c.id, c.name, (SELECT COUNT(*) FROM restaurants r WHERE r.city_id = c.id AND r.is_active = 1) AS restaurant_count
         FROM cities c WHERE c.province_id = ? ORDER BY c.name',
        [(int) $city['province_id']]
    );
    $restaurants = q_all(
        "SELECT r.*, c.name AS city_name, p.name AS province_name, m.slug AS menu_slug, m.is_active AS menu_active
         FROM restaurants r
         LEFT JOIN cities c ON c.id = r.city_id
         LEFT JOIN provinces p ON p.id = r.province_id
         LEFT JOIN menus m ON m.restaurant_id = r.id
         WHERE r.is_active = 1 AND r.city_id = ?
         ORDER BY r.is_featured DESC, r.created_at DESC LIMIT 60",
        [$cityId]
    );
    $pageTitle = 'رستوران‌های ' . $city['name'] . ' | ' . config('name');
    $pageDescription = 'رستوران‌ها و کافه‌های دارای منوی دیجیتال در شهر ' . $city['name'] . '، استان ' . $city['province_name'] . '.';
    $bodyClass = 'page-city';
    require __DIR__ . '/header.php';
    ?>
    <section class="page-hero page-hero-listing">
        <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
        <div class="container">
            <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><a href="<?= e(url('provinces')) ?>">استان‌ها</a><span>/</span><a href="<?= e(url('province/' . rawurlencode($city['province_slug']))) ?>"><?= e($city['province_name']) ?></a><span>/</span><span><?= e($city['name']) ?></span></nav>
            <div class="page-hero-copy">
                <span class="section-kicker"><i></i> شهر <?= e($city['name']) ?> · استان <?= e($city['province_name']) ?></span>
                <h1>رستوران‌ها و کافه‌های<br><span class="mark-yellow"><?= e($city['name']) ?></span></h1>
                <p>منوی دیجیتال رستوران‌ها و کافه‌های این شهر را ببین. اگر شهر دیگری در همین استان مدنظرت است، از میان شهرهای زیر انتخاب کن.</p>
                <div class="city-link-cloud">
                    <?php foreach ($siblings as $c): ?>
                        <a class="<?= (int) $c['id'] === $cityId ? 'is-current' : '' ?>" href="<?= e(url('city/' . (int) $c['id'])) ?>"><?= e($c['name']) ?> <span><?= fa_num((int) $c['restaurant_count']) ?></span></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <section class="section listing-section">
        <div class="container">
            <div class="listing-head">
                <h2><?= fa_num(count($restaurants)) ?> رستوران در <?= e($city['name']) ?></h2>
                <a class="listing-head-link" href="<?= e(url('province/' . rawurlencode($city['province_slug']))) ?>">همه رستوران‌های استان <?= e($city['province_name']) ?> ←</a>
            </div>
            <?php
            $emptyTitle = 'هنوز رستورانی در ' . $city['name'] . ' ثبت نشده';
            $emptyText = 'شهرهای دیگر استان را امتحان کن یا اولین رستوران این شهر را با ثبت سفارش ساخت منو معرفی کن.';
            require __DIR__ . '/_restaurant_cards.php';
            ?>
        </div>
    </section>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}

// فهرست شهرها به تفکیک استان
$rows = q_all(
    'SELECT c.id, c.name, c.province_id, p.name AS province_name, p.slug AS province_slug,
        (SELECT COUNT(*) FROM restaurants r WHERE r.city_id = c.id AND r.is_active = 1) AS restaurant_count
     FROM cities c JOIN provinces p ON p.id = c.province_id
     ORDER BY p.name, c.name'
);
$grouped = [];
foreach ($rows as $row) {
    $grouped[(int) $row['province_id']]['name'] = $row['province_name'];
    $grouped[(int) $row['province_id']]['slug'] = $row['province_slug'];
    $grouped[(int) $row['province_id']]['cities'][] = $row;
}
$pageTitle = 'شهرها | رستوران‌ها و کافه‌های دارای منوی دیجیتال | ' . config('name');
$pageDescription = 'فهرست شهرهای ایران به تفکیک استان؛ شهر خود را انتخاب کنید و رستوران‌ها و کافه‌های دارای منوی دیجیتال را ببینید.';
$bodyClass = 'page-cities';
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-listing">
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>شهرها</span></nav>
        <div class="page-hero-copy">
            <span class="section-kicker"><i></i> شهرهای ایران</span>
            <h1>شهرت را انتخاب کن،<br><span class="mark-yellow">منوهایش را ببین!</span></h1>
            <p>شهرها بر اساس استان دسته‌بندی شده‌اند. عدد کنار هر شهر نشان می‌دهد چند رستوران یا کافه در آن شهر منوی دیجیتال دارد.</p>
        </div>
    </div>
</section>

<section class="section listing-section">
    <div class="container">
        <div class="city-groups">
            <?php foreach ($grouped as $g): ?>
                <article class="city-group">
                    <div class="city-group-head">
                        <h2><?= e($g['name']) ?></h2>
                        <a href="<?= e(url('province/' . rawurlencode($g['slug']))) ?>">رستوران‌های استان ←</a>
                    </div>
                    <div class="city-group-list">
                        <?php foreach ($g['cities'] as $c): ?>
                            <a class="city-pill<?= (int) $c['restaurant_count'] > 0 ? ' has-items' : '' ?>" href="<?= e(url('city/' . (int) $c['id'])) ?>">
                                <?= e($c['name']) ?>
                                <span><?= fa_num((int) $c['restaurant_count']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
