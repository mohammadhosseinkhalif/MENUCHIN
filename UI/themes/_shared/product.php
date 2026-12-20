<?php
/** صفحه جزئیات محصول؛ با متغیرهای ظاهری همان قالب رندر می‌شود */
$r = $ctx['restaurant'];
$menuUrl = menu_base_url($ctx);
$logoUrl = image_url($r['logo'] ?? '');
$menuBg = image_url($r['menu_bg'] ?? '');
$p = $ctx['focus_product'];
$pageTitle = $p['name'] . ' | ' . $r['name'];
$pageDescription = excerpt($p['description'] ?: ($p['name'] . ' در ' . $r['name']), 160);
require __DIR__ . '/head.php';
$ingredients = array_filter(array_map('trim', preg_split('/[،,]+/u', (string) ($p['ingredients'] ?? '')) ?: []));
?>
<header class="pd-head<?= $menuBg !== '' ? ' has-bg' : '' ?>">
    <?php if ($menuBg !== ''): ?><div class="pd-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <div class="pd-inner pd-head-in">
        <a class="pd-brand" href="<?= e($menuUrl) ?>">
            <?php if ($logoUrl !== ''): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="pd-mark"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
            <span><?= e($r['name']) ?></span>
        </a>
    </div>
</header>
<main class="pd">
    <div class="pd-inner">
        <a class="pd-back" href="<?= e($menuUrl) ?>">
            <span aria-hidden="true">→</span> بازگشت به منوی <?= e($r['name']) ?>
        </a>
        <article class="pd-card">
            <div class="pd-media">
                <?php if (!empty($p['image_url'])): ?>
                    <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>">
                <?php else: ?>
                    <div class="pd-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
                <?php endif; ?>
            </div>
            <div class="pd-info">
                <?php if (!empty($p['category_name'])): ?><span class="pd-cat"><?= e($p['category_name']) ?></span><?php endif; ?>
                <h1 class="pd-title"><?= e($p['name']) ?></h1>
                <?php if (!empty($p['description'])): ?>
                    <p class="pd-desc"><?= e($p['description']) ?></p>
                <?php endif; ?>
                <?php if ($ingredients): ?>
                    <div class="pd-ing">
                        <h2>ترکیبات</h2>
                        <ul>
                            <?php foreach ($ingredients as $ing): ?><li><?= e($ing) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <div class="pd-footer">
                    <div class="pd-price"><?= price_fa($p['price']) ?> <small>تومان</small></div>
                    <a class="pd-btn" href="<?= e($menuUrl) ?>">مشاهده سایر غذاها</a>
                </div>
            </div>
        </article>
        <p class="pd-note">تصاویر و قیمت‌ها توسط <?= e($r['name']) ?> ثبت شده است.</p>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<?php require __DIR__ . '/foot.php'; ?>
