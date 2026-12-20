<?php
$allTemplates = templates_all(true, true);
$catLabels = template_categories();
$catCounts = [];
foreach ($allTemplates as $tpl) {
    $catCounts[$tpl['category']] = ($catCounts[$tpl['category']] ?? 0) + 1;
}
$activeCat = isset($_GET['cat']) && is_string($_GET['cat']) && isset($catLabels[$_GET['cat']]) ? $_GET['cat'] : '';
$shown = $activeCat ? array_values(array_filter($allTemplates, fn($t) => $t['category'] === $activeCat)) : $allTemplates;
$pageTitle = 'قالب‌های منوی دیجیتال رستوران و کافه | گالری طرح‌ها | ' . config('name');
$pageDescription = 'قالب‌های منوی دیجیتال رستوران و کافه را ببینید: مینیمال، لاکچری، کافه، فست‌فود، سنتی، مجله‌ای، دارک و کلاسیک؛ همه با پیش‌نمایش زنده، امکان شخصی‌سازی رنگ و فونت و طراحی موبایل‌اول.';
$pageCanonical = $activeCat !== '' ? url('templates?cat=' . rawurlencode($activeCat)) : absolute_url('templates');
$bodyClass = 'page-templates';
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-templates">
    <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>گالری قالب‌ها</span></nav>
        <div class="page-hero-grid">
            <div class="page-hero-copy">
                <span class="section-kicker"><i></i> گالری قالب‌های منو</span>
                <h1>قالب منوی دیجیتال رستوران و کافه<br><span class="mark-yellow">متناسب با برند شما</span></h1>
                <p>هر قالب یک تجربه متفاوت است؛ از مینیمال آرام تا لاکچری تیره و فست‌فود پرانرژی. پیش‌نمایش زنده هر قالب را ببینید، مقایسه کنید و طرحی را انتخاب کنید که به شبیه برند شماست؛ سپس رنگ، فونت و چیدمان را شخصی‌سازی کنید.</p>
                <div class="page-hero-stats">
                    <div><b><?= fa_num(count($allTemplates)) ?></b><span>قالب آماده</span></div>
                    <div><b><?= fa_num(count(array_filter($catCounts))) ?></b><span>سبک طراحی</span></div>
                    <div><b>زنده</b><span>پیش‌نمایش واقعی</span></div>
                </div>
            </div>
            <div class="page-hero-art" aria-hidden="true">
                <div class="art-card art-card-1"><span><i class="bi bi-cup-hot" aria-hidden="true"></i></span><b>کافه</b><small>گرم و دنج</small></div>
                <div class="art-card art-card-2"><span><i class="bi bi-egg-fried" aria-hidden="true"></i></span><b>فست‌فود</b><small>پرانرژی</small></div>
                <div class="art-card art-card-3"><span><i class="bi bi-stars" aria-hidden="true"></i></span><b>لاکچری</b><small>تیره و طلایی</small></div>
            </div>
        </div>
    </div>
</section>

<section class="section gallery-section">
    <div class="container">
        <div class="filter-bar">
            <div class="filter-pills" role="navigation" aria-label="فیلتر بر اساس سبک طراحی">
                <a class="filter-pill<?= $activeCat === '' ? ' is-active' : '' ?>" href="<?= e(url('templates')) ?>">همه <span><?= fa_num(count($allTemplates)) ?></span></a>
                <?php foreach ($catLabels as $key => $label): if (empty($catCounts[$key])) { continue; } ?>
                    <a class="filter-pill<?= $activeCat === $key ? ' is-active' : '' ?>" href="<?= e(url('templates?cat=' . rawurlencode($key))) ?>"><?= e($label) ?> <span><?= fa_num($catCounts[$key]) ?></span></a>
                <?php endforeach; ?>
            </div>
            <span class="filter-result"><?= fa_num(count($shown)) ?> قالب<?= $activeCat ? ' در سبک «' . e($catLabels[$activeCat]) . '»' : '' ?></span>
        </div>

        <?php if ($shown): ?>
            <div class="gallery-grid">
                <?php foreach ($shown as $tpl): require __DIR__ . '/_template_card.php'; endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-emoji"><i class="bi bi-palette" aria-hidden="true"></i></div>
                <h3>قالبی در این سبک پیدا نشد</h3>
                <p>فیلتر دیگری را امتحان کنید یا همه قالب‌ها را ببینید.</p>
                <a class="btn btn-primary" href="<?= e(url('templates')) ?>">مشاهده همه قالب‌ها</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section gallery-cta-section">
    <div class="container">
        <div class="soft-cta">
            <div>
                <span class="section-kicker"><i></i> انتخاب سخت شده؟</span>
                <h2>مطمئن نیستی کدام قالب به رستورانت می‌آید؟</h2>
                <p>فرم سفارش را کامل کن و در بخش توضیحات، سبک موردعلاقه‌ات را بنویس. کارشناسان ما بر اساس نوع رستوران و غذاهات بهترین قالب را پیشنهاد می‌دهند.</p>
            </div>
            <div class="soft-cta-actions">
                <a class="btn btn-primary btn-lg" href="<?= e(url('order')) ?>">ثبت سفارش ساخت منو <span aria-hidden="true">←</span></a>
                <a class="btn btn-outline" href="<?= e(url('contact')) ?>">مشاوره با ما</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
