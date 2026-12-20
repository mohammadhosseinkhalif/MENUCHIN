<?php
$slug = (string) ($params['slug'] ?? '');
$tpl = template_get($slug, true);
if (!$tpl) {
    abort_404('قالب مورد نظر پیدا نشد یا غیرفعال شده است.');
}
$colors = array_values(array_filter($tpl['colors'] ?? [], 'is_hex_color'));
while (count($colors) < 3) { $colors[] = '#5b2be0'; }
$catLabels = template_categories();
$all = templates_all(true, true);
$related = array_values(array_filter($all, fn($t) => $t['slug'] !== $tpl['slug'] && $t['category'] === $tpl['category']));
if (count($related) < 3) {
    foreach ($all as $other) {
        if ($other['slug'] !== $tpl['slug'] && !in_array($other['slug'], array_column($related, 'slug'), true)) {
            $related[] = $other;
        }
        if (count($related) >= 3) { break; }
    }
}
$related = array_slice($related, 0, 3);
$pageTitle = 'قالب منوی دیجیتال ' . $tpl['name'] . ' | طراحی منوی رستوران و کافه | ' . config('name');
$pageDescription = excerpt('قالب منوی دیجیتال ' . $tpl['name'] . ': ' . $tpl['tagline'] . '. ' . $tpl['description'] . ' با امکان شخصی‌سازی رنگ و فونت و مناسب رستوران و کافه.', 160);
$pageOgImage = absolute_url('UI/assets/img/brand/logo-192.png');
$pageJsonLd = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'خانه', 'item' => absolute_url()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'قالب‌های منوی دیجیتال', 'item' => absolute_url('templates')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'قالب ' . $tpl['name'], 'item' => $tpl['detail_url']],
        ],
    ],
];
$bodyClass = 'page-template-detail';
$orderUrl = url('order?template=' . rawurlencode($tpl['slug']));
require __DIR__ . '/header.php';
?>
<section class="tpl-detail-hero" style="--tc1:<?= e($colors[0]) ?>; --tc2:<?= e($colors[1]) ?>; --tc3:<?= e($colors[2]) ?>">
    <span class="tpl-detail-blob tpl-detail-blob-1" aria-hidden="true"></span>
    <span class="tpl-detail-blob tpl-detail-blob-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><a href="<?= e(url('templates')) ?>">گالری قالب‌ها</a><span>/</span><span><?= e($tpl['name']) ?></span></nav>
        <div class="tpl-detail-grid">
            <div class="tpl-detail-copy">
                <div class="tpl-detail-badges">
                    <span class="tpl-badge-main"><?= e($catLabels[$tpl['category']] ?? 'قالب') ?></span>
                    <span class="tpl-badge-light"><?= e($tpl['name_en']) ?></span>
                </div>
                <h1>قالب منوی دیجیتال <?= e($tpl['name']) ?> برای رستوران و کافه</h1>
                <p class="tpl-detail-tagline"><?= e($tpl['tagline']) ?></p>
                <p class="tpl-detail-desc"><?= e($tpl['description']) ?></p>

                <div class="tpl-detail-features">
                    <?php foreach ($tpl['features'] as $feature): ?>
                        <span><i><i class="bi bi-check-lg" aria-hidden="true"></i></i> <?= e($feature) ?></span>
                    <?php endforeach; ?>
                </div>

                <div class="tpl-detail-facts">
                    <div class="tpl-fact">
                        <span>نوع چیدمان</span>
                        <b><?= e($tpl['layout']) ?></b>
                    </div>
                    <div class="tpl-fact">
                        <span>پالت رنگی قالب</span>
                        <div class="tpl-color-row">
                            <?php foreach ($colors as $color): ?><i style="background:<?= e($color) ?>" title="<?= e($color) ?>"></i><?php endforeach; ?>
                            <small><?= e(implode(' · ', $colors)) ?></small>
                        </div>
                    </div>
                    <div class="tpl-fact">
                        <span>تنظیمات ظاهری قابل تغییر</span>
                        <b>رنگ‌ها، فونت، اندازه تصاویر، چیدمان محصولات و سبک دسته‌بندی</b>
                    </div>
                </div>

                <div class="tpl-detail-actions">
                    <a class="btn btn-yellow btn-lg" href="<?= e($orderUrl) ?>">سفارش منو با این قالب <span aria-hidden="true">←</span></a>
                    <a class="btn btn-outline-light btn-lg" href="<?= e($tpl['preview_url']) ?>" target="_blank" rel="noopener">باز کردن پیش‌نمایش زنده ↗</a>
                </div>
                <p class="tpl-detail-note">پیش‌نمایش با داده‌های نمونه نمایش داده می‌شود؛ منوی شما با اطلاعات و تصاویر رستوران خودتان پر می‌شود.</p>
            </div>

            <div class="tpl-detail-stage">
                <div class="detail-phone">
                    <div class="detail-phone-notch" aria-hidden="true"></div>
                    <iframe src="<?= e($tpl['preview_url']) ?>" title="پیش‌نمایش زنده قالب <?= e($tpl['name']) ?>" scrolling="no"></iframe>
                </div>
                <span class="detail-float detail-float-1"><i class="bi bi-phone" aria-hidden="true"></i> بهینه برای موبایل</span>
                <span class="detail-float detail-float-2"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> بارگذاری سریع</span>
                <span class="detail-star detail-star-1" aria-hidden="true"><i class="bi bi-stars" aria-hidden="true"></i></span>
                <span class="detail-star detail-star-2" aria-hidden="true"><i class="bi bi-stars" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>
</section>

<section class="section detail-more">
    <div class="container">
        <div class="detail-info-grid">
            <article class="detail-info-card">
                <span class="detail-info-icon"><i class="bi bi-puzzle" aria-hidden="true"></i></span>
                <h2>چیدمان محصولات</h2>
                <p>این قالب با چیدمان «<?= e($tpl['layout']) ?>» طراحی شده است. در پنل مدیریت می‌توانید چیدمان محصولات را بین شبکه‌ای و لیستی تغییر دهید تا با تعداد غذاهای منوی شما هماهنگ شود.</p>
            </article>
            <article class="detail-info-card">
                <span class="detail-info-icon"><i class="bi bi-palette" aria-hidden="true"></i></span>
                <h2>هویت بصری اختصاصی</h2>
                <p>رنگ اصلی، رنگ مکمل، پس‌زمینه، رنگ متن و فونت را می‌توانید تغییر دهید. ترکیب رنگ پیشنهادی این قالب با پالت <?= e(implode('، ', $colors)) ?> شروع می‌شود، اما شما محدود به آن نیستید.</p>
            </article>
            <article class="detail-info-card">
                <span class="detail-info-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
                <h2>نمایش دسته‌بندی‌ها</h2>
                <p>دسته‌بندی‌ها به‌صورت چیپ‌های چسبان، تب‌مانند یا متن ساده قابل نمایش هستند. مشتری با یک لمس به دسته موردنظر می‌رسد و تجربه‌ای روان دارد.</p>
            </article>
        </div>
    </div>
</section>

<?php if ($related): ?>
<section class="section related-section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker"><i></i> شاید این‌ها را هم دوست داشته باشی</span>
                <h2 class="section-title">قالب‌های مشابه</h2>
            </div>
            <a class="btn btn-outline" href="<?= e(url('templates')) ?>">مشاهده همه قالب‌ها <span aria-hidden="true">←</span></a>
        </div>
        <div class="gallery-grid">
            <?php foreach ($related as $tpl): require __DIR__ . '/_template_card.php'; endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section gallery-cta-section">
    <div class="container">
        <div class="soft-cta">
            <div>
                <span class="section-kicker"><i></i> قالب <?= e($tpl['name']) ?> را پسندیدی؟</span>
                <h2>بگذار منوی رستورانت را با این قالب بسازیم!</h2>
                <p>فرم سفارش را با انتخاب همین قالب پر کن؛ بقیه مراحل را تیم ما جلو می‌برد.</p>
            </div>
            <div class="soft-cta-actions">
                <a class="btn btn-primary btn-lg" href="<?= e($orderUrl) ?>">ثبت سفارش با قالب <?= e($tpl['name']) ?> <span aria-hidden="true">←</span></a>
                <a class="btn btn-outline" href="<?= e(url('contact')) ?>">سوال دارم</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
