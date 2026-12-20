<?php
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 80, 'UTF-8')) : '';
$restaurants = [];
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $restaurants = q_all(
        "SELECT r.*, c.name AS city_name, p.name AS province_name, m.slug AS menu_slug, m.is_active AS menu_active
         FROM restaurants r
         LEFT JOIN cities c ON c.id = r.city_id
         LEFT JOIN provinces p ON p.id = r.province_id
         LEFT JOIN menus m ON m.restaurant_id = r.id
         WHERE r.is_active = 1 AND (r.name LIKE ? OR r.description LIKE ? OR r.cuisine LIKE ? OR c.name LIKE ? OR p.name LIKE ? OR r.address LIKE ?)
         ORDER BY (r.name LIKE ?) DESC, r.is_featured DESC, r.created_at DESC LIMIT 40",
        [$like, $like, $like, $like, $like, $like, $like]
    );
}
$cuisineSuggestions = q_all("SELECT DISTINCT cuisine FROM restaurants WHERE is_active = 1 AND cuisine <> '' ORDER BY cuisine LIMIT 8");
$pageTitle = ($q !== '' ? 'جست‌وجوی «' . $q . '» | ' : 'جست‌وجوی رستوران‌ها | ') . config('name');
$pageDescription = 'رستوران یا کافه موردنظرت را بر اساس نام، شهر یا نوع غذا جست‌وجو کن و منوی دیجیتال آن را ببین.';
$pageRobots = 'noindex, follow';
$bodyClass = 'page-search';
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-search">
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>جست‌وجو</span></nav>
        <div class="search-hero-copy">
            <span class="section-kicker"><i></i> جست‌وجوی رستوران‌ها</span>
            <h1>دنبال چه غذایی هستی؟</h1>
            <p>نام رستوران، کافه، شهر یا نوع غذا را بنویس تا منوی دیجیتالش را پیدا کنیم.</p>
            <form class="search-big-form" method="get" action="<?= e(url('search')) ?>" role="search">
                <span class="search-big-icon" aria-hidden="true"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="مثلاً: برگر، کافه، شیراز، سوشی…" aria-label="عبارت جست‌وجو" maxlength="80" autofocus>
                <button class="btn btn-primary" type="submit">جست‌وجو کن</button>
            </form>
            <?php if ($cuisineSuggestions): ?>
                <div class="search-suggestions">
                    <span>جست‌وجوهای پرطرفدار:</span>
                    <?php foreach ($cuisineSuggestions as $cu): ?><a href="<?= e(url('search?q=' . rawurlencode($cu['cuisine']))) ?>"><?= e($cu['cuisine']) ?></a><?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section listing-section">
    <div class="container">
        <?php if ($q === ''): ?>
            <div class="empty-state search-empty">
                <div class="empty-emoji"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
                <h3>عبارت موردنظرت را بنویس</h3>
                <p>می‌توانی نام رستوران، نام شهر یا نوع غذا را وارد کنی. مثلاً «پیتزا»، «تهران» یا «کافه نارنج».</p>
                <div class="empty-actions">
                    <a class="btn btn-primary" href="<?= e(url('restaurants')) ?>">مرور همه رستوران‌ها</a>
                    <a class="btn btn-outline" href="<?= e(url('cities')) ?>">انتخاب شهر</a>
                </div>
            </div>
        <?php else: ?>
            <div class="listing-head">
                <h2>نتایج جست‌وجو برای «<?= e($q) ?>»</h2>
                <span><?= fa_num(count($restaurants)) ?> نتیجه پیدا شد</span>
            </div>
            <?php
            $emptyTitle = 'برای «' . $q . '» نتیجه‌ای پیدا نشد';
            $emptyText = 'املای عبارت را بررسی کن یا نام شهر یا نوع غذای دیگری را امتحان کن.';
            require __DIR__ . '/_restaurant_cards.php';
            ?>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
