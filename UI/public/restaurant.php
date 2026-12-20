<?php
/** صفحه اختصاصی (پروفایل) رستوران */
$slug = (string) ($params['slug'] ?? '');
$rest = q_one(
    'SELECT r.*, c.name AS city_name, p.name AS province_name
     FROM restaurants r
     LEFT JOIN cities c ON c.id = r.city_id
     LEFT JOIN provinces p ON p.id = r.province_id
     WHERE r.slug = ? AND r.is_active = 1',
    [$slug]
);
if (!$rest) {
    abort_404('رستوران مورد نظر پیدا نشد یا هنوز فعال نشده است.');
}
$menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [(int) $rest['id']]);
$menuVisible = $menu && (int) $menu['is_active'] === 1;
$categories = $menuVisible ? menu_categories((int) $menu['id'], true) : [];
$menuUrl = $menuVisible ? url('menu/' . rawurlencode($menu['slug'])) : '';
$profileUrl = url('r/' . rawurlencode($rest['slug']));
$pageTitle = $rest['name'] . ' | ' . ($rest['cuisine'] ?: 'رستوران') . ' در ' . ($rest['city_name'] ?: 'ایران') . ' | ' . config('name');
$pageDescription = excerpt($rest['description'] ?: ('پروفایل و منوی دیجیتال ' . $rest['name'] . ' در ' . ($rest['city_name'] ?: 'ایران')), 160);
$bodyClass = 'page-restaurant';
$logoUrl = image_url($rest['logo']);
$coverUrl = image_url($rest['menu_bg'] ?? '');
if ($coverUrl === '') {
    $coverUrl = asset('img/food/interior.jpg');
}
if ($coverUrl === asset('img/food/interior.jpg') && $menu) {
    $coverRow = q_one('SELECT image FROM products WHERE menu_id = ? AND is_active = 1 AND image <> "" ORDER BY is_featured DESC, sort_order ASC LIMIT 1', [(int) $menu['id']]);
    if ($coverRow && !empty($coverRow['image'])) {
        $coverUrl = image_url($coverRow['image']);
    }
}
$phoneRaw = preg_replace('/[^0-9+]/', '', en_digits($rest['phone'] ?? ''));
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Restaurant',
    'name' => $rest['name'],
    'description' => $rest['description'] ?: '',
    'servesCuisine' => $rest['cuisine'] ?: '',
    'telephone' => $phoneRaw,
    'url' => $profileUrl,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $rest['address'] ?: '',
        'addressLocality' => $rest['city_name'] ?: '',
        'addressRegion' => $rest['province_name'] ?: '',
        'addressCountry' => 'IR',
    ],
];
if ($menuVisible) {
    $schema['hasMenu'] = $menuUrl;
}
require __DIR__ . '/header.php';
?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

<section class="profile-hero">
    <div class="profile-cover" style="background-image:linear-gradient(180deg, rgba(12,10,20,.5), rgba(12,10,20,.94)), url('<?= e($coverUrl) ?>')"></div>
    <div class="container profile-hero-inner">
        <nav class="breadcrumb breadcrumb-light" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><a href="<?= e(url('restaurants')) ?>">رستوران‌ها</a><span>/</span><span><?= e($rest['name']) ?></span></nav>
        <div class="profile-head">
            <div class="profile-logo<?= $logoUrl ? ' has-img' : '' ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="لوگوی <?= e($rest['name']) ?>"><?php else: ?><span><?= e(mb_substr($rest['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
            </div>
            <div class="profile-copy">
                <div class="profile-badges">
                    <span class="profile-badge"><?= e($rest['cuisine'] ?: 'رستوران') ?></span>
                    <?php if ((int) $rest['is_featured'] === 1): ?><span class="profile-badge profile-badge-star"><i class="bi bi-star-fill" aria-hidden="true"></i> رستوران برتر</span><?php endif; ?>
                </div>
                <h1><?= e($rest['name']) ?></h1>
                <div class="profile-meta">
                    <span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e(trim(($rest['city_name'] ?? '') . (($rest['province_name'] ?? '') && ($rest['province_name'] ?? '') !== ($rest['city_name'] ?? '') ? '، ' . $rest['province_name'] : ''), '، ')) ?></span>
                    <?php if (!empty($rest['working_hours'])): ?><span><i class="bi bi-clock" aria-hidden="true"></i> <?= e($rest['working_hours']) ?></span> <?php endif; ?>
                </div>
                <?php if (!empty($rest['description'])): ?><p class="profile-desc"><?= e($rest['description']) ?></p><?php endif; ?>
                <div class="profile-actions">
                    <?php if ($menuVisible): ?>
                        <a class="btn btn-yellow btn-lg" href="<?= e($menuUrl) ?>">مشاهده منوی دیجیتال <span aria-hidden="true">←</span></a>
                    <?php else: ?>
                        <span class="profile-soon">منوی دیجیتال به‌زودی آماده می‌شود</span>
                    <?php endif; ?>
                    <?php if ($phoneRaw !== ''): ?><a class="btn btn-outline-light btn-lg" href="tel:<?= e($phoneRaw) ?>">تماس با رستوران</a><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section profile-body">
    <div class="container profile-grid">
        <div class="profile-main">
            <div class="profile-panel">
                <span class="section-kicker"><i></i> درباره رستوران</span>
                <h2>یک تجربه خوشمزه در <?= e($rest['city_name'] ?: 'شهر شما') ?></h2>
                <p><?= e($rest['description'] ?: ($rest['name'] . ' هنوز توضیحی درباره خودش ثبت نکرده است؛ اما می‌توانید منوی دیجیتال آن را ببینید.')) ?></p>
            </div>

            <div class="profile-info-grid">
                <div class="profile-info-card">
                    <span class="profile-info-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <h3>نشانی</h3>
                    <p><?= e($rest['address'] ?: 'نشانی ثبت نشده است.') ?></p>
                </div>
                <div class="profile-info-card">
                    <span class="profile-info-icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                    <h3>تلفن</h3>
                    <?php if ($phoneRaw !== ''): ?><p><a href="tel:<?= e($phoneRaw) ?>" dir="ltr"><?= e($rest['phone']) ?></a></p><?php else: ?><p>ثبت نشده است.</p><?php endif; ?>
                </div>
                <div class="profile-info-card">
                    <span class="profile-info-icon"><i class="bi bi-clock" aria-hidden="true"></i></span>
                    <h3>ساعات فعالیت</h3>
                    <p><?= e($rest['working_hours'] ?: 'برای اطلاع از ساعات کاری تماس بگیرید.') ?></p>
                </div>
                <div class="profile-info-card">
                    <span class="profile-info-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></span>
                    <h3>سبک غذایی</h3>
                    <p><?= e($rest['cuisine'] ?: 'رستوران') ?> · <?= e($rest['city_name'] ?: 'ایران') ?></p>
                </div>
            </div>

            <?php if ($menuVisible && $categories): ?>
                <div class="profile-categories">
                    <h3>دسته‌بندی‌های منو</h3>
                    <div class="profile-cat-list">
                        <?php foreach ($categories as $cat): ?>
                            <a href="<?= e($menuUrl) ?>#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?> <span><?= fa_num(count($cat['products'])) ?></span></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($rest['instagram'])): ?>
                <a class="profile-instagram" href="https://instagram.com/<?= e($rest['instagram']) ?>" target="_blank" rel="noopener"><i class="bi bi-camera" aria-hidden="true"></i> اینستاگرام <?= e($rest['name']) ?>: <span dir="ltr">@<?= e($rest['instagram']) ?></span> ↗</a>
            <?php endif; ?>
        </div>

        <aside class="profile-preview">
            <div class="profile-preview-head">
                <div>
                    <span class="profile-preview-kicker">منوی دیجیتال</span>
                    <h2>منوی <?= e($rest['name']) ?></h2>
                </div>
                <?php if ($menuVisible): ?><a href="<?= e($menuUrl) ?>" target="_blank" rel="noopener" class="profile-preview-open">تمام‌صفحه ↗</a><?php endif; ?>
            </div>
            <?php if ($menuVisible): ?>
                <div class="profile-phone">
                    <div class="profile-phone-notch" aria-hidden="true"></div>
                    <iframe src="<?= e($menuUrl) ?>" title="منوی دیجیتال <?= e($rest['name']) ?>" loading="lazy" scrolling="no"></iframe>
                </div>
                <p class="profile-preview-note">این پیش‌نمایش زنده منوی واقعی رستوران است. برای مشاهده کامل، منو را باز کنید.</p>
                <a class="btn btn-dark btn-block" href="<?= e($menuUrl) ?>">باز کردن منوی کامل <span aria-hidden="true">←</span></a>
            <?php else: ?>
                <div class="profile-preview-empty">
                    <span><i class="bi bi-egg-fried" aria-hidden="true"></i></span>
                    <h3>منو به‌زودی آماده می‌شود</h3>
                    <p>این رستوران هنوز منوی دیجیتال خود را منتشر نکرده است. کمی بعد دوباره سر بزنید.</p>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
