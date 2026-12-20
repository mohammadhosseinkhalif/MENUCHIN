<?php
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 80, 'UTF-8')) : '';
$provinceSlug = isset($_GET['province']) && is_string($_GET['province']) ? trim($_GET['province']) : '';
$cityId = get_int('city');
$cuisine = isset($_GET['cuisine']) && is_string($_GET['cuisine']) ? trim(mb_substr($_GET['cuisine'], 0, 80, 'UTF-8')) : '';

$provinces = q_all('SELECT id, name, slug FROM provinces ORDER BY name');
$cities = q_all('SELECT id, province_id, name FROM cities ORDER BY name');
$provinceMap = [];
foreach ($provinces as $p) { $provinceMap[(int) $p['id']] = $p['slug']; }
$cuisines = q_all("SELECT DISTINCT cuisine FROM restaurants WHERE is_active = 1 AND cuisine <> '' ORDER BY cuisine");

$where = ['r.is_active = 1'];
$args = [];
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where[] = '(r.name LIKE ? OR r.description LIKE ? OR r.cuisine LIKE ? OR c.name LIKE ? OR p.name LIKE ?)';
    array_push($args, $like, $like, $like, $like, $like);
}
if ($provinceSlug !== '') {
    $where[] = 'p.slug = ?';
    $args[] = $provinceSlug;
}
if ($cityId > 0) {
    $where[] = 'r.city_id = ?';
    $args[] = $cityId;
}
if ($cuisine !== '') {
    $where[] = 'r.cuisine = ?';
    $args[] = $cuisine;
}
$sql = "SELECT r.*, c.name AS city_name, p.name AS province_name, m.slug AS menu_slug, m.is_active AS menu_active
        FROM restaurants r
        LEFT JOIN cities c ON c.id = r.city_id
        LEFT JOIN provinces p ON p.id = r.province_id
        LEFT JOIN menus m ON m.restaurant_id = r.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY r.is_featured DESC, r.created_at DESC LIMIT 60";
$restaurants = q_all($sql, $args);

$pageTitle = 'منوی آنلاین رستوران‌ها و کافه‌ها | فهرست رستوران‌ها | ' . config('name');
$pageDescription = 'فهرست رستوران‌ها و کافه‌هایی که منوی دیجیتال دارند را ببینید، بر اساس شهر، استان و نوع غذا جست‌وجو کنید و منوی آن‌ها را باز کنید.';
$bodyClass = 'page-restaurants';
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-listing">
    <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>رستوران‌ها</span></nav>
        <div class="page-hero-copy">
            <span class="section-kicker"><i></i> فهرست رستوران‌ها</span>
            <h1>امشب کجا غذا بخوریم؟<br><span class="mark-yellow">منو را اول ببین!</span></h1>
            <p>رستوران‌ها و کافه‌های دارای منوی دیجیتال را ببین، منوی واقعی‌شان را مرور کن و بعد تصمیم بگیر. می‌توانی بر اساس نام، شهر، استان یا نوع غذا جست‌وجو کنی.</p>
        </div>
    </div>
</section>

<section class="section listing-section">
    <div class="container">
        <form class="filter-form" method="get" action="<?= e(url('restaurants')) ?>">
            <div class="filter-field filter-search">
                <label for="fq">جست‌وجوی نام رستوران یا غذا</label>
                <input type="search" id="fq" name="q" value="<?= e($q) ?>" placeholder="مثلاً کافه، برگر، سوشی…">
            </div>
            <div class="filter-field">
                <label for="fprovince">استان</label>
                <select id="fprovince" name="province" data-province-filter>
                    <option value="">همه استان‌ها</option>
                    <?php foreach ($provinces as $p): ?>
                        <option value="<?= e($p['slug']) ?>" <?= $provinceSlug === $p['slug'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-field">
                <label for="fcity">شهر</label>
                <select id="fcity" name="city" data-city-options>
                    <option value="">همه شهرها</option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" data-province="<?= e($provinceMap[(int) $c['province_id']] ?? '') ?>" <?= $cityId === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-field">
                <label for="fcuisine">نوع غذا</label>
                <select id="fcuisine" name="cuisine">
                    <option value="">همه سبک‌ها</option>
                    <?php foreach ($cuisines as $cu): ?>
                        <option value="<?= e($cu['cuisine']) ?>" <?= $cuisine === $cu['cuisine'] ? 'selected' : '' ?>><?= e($cu['cuisine']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-submit">
                <button class="btn btn-primary" type="submit">اعمال فیلتر</button>
                <a class="filter-reset" href="<?= e(url('restaurants')) ?>">حذف فیلترها</a>
            </div>
        </form>

        <div class="listing-head">
            <h2><?= fa_num(count($restaurants)) ?> رستوران و کافه پیدا شد</h2>
            <span>مرتب‌سازی: رستوران‌های برتر در ابتدا</span>
        </div>
        <?php
        $emptyTitle = 'رستورانی با این فیلترها پیدا نشد';
        $emptyText = 'فیلترها را ساده‌تر کنید یا همه رستوران‌ها را ببینید.';
        require __DIR__ . '/_restaurant_cards.php';
        ?>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
