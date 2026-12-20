<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی دیجیتال';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
    $total = 0;
    foreach ($cats as $c) { $total += count($c['products']); }
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <header class="min-head">
        <div class="tpl-container min-topbar">
            <span class="min-side"><?= e($r['city_name'] ?: 'منوی دیجیتال') ?></span>
            <a class="min-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="min-mark"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
            <span class="min-side min-side-l"><?= fa_num($total) ?> آیتم</span>
        </div>
        <div class="min-hero">
            <span class="min-kicker">منوی دیجیتال</span>
            <h1><?= e($r['name']) ?></h1>
            <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
            <div class="min-meta">
                <?php if (!empty($r['working_hours'])): ?><span>ساعات سرویس · <?= e($r['working_hours']) ?></span><?php endif; ?>
                <?php if (!empty($r['phone'])): ?><span><?= e($r['phone']) ?></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="min-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container min-main">
        <?php if (!$cats): ?>
            <div class="min-empty">هنوز دسته‌بندی و غذایی برای این منو ثبت نشده است.</div>
        <?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat min-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="min-cat-head">
                    <h2><?= e($cat['name']) ?></h2>
                    <span><?= fa_num(count($cat['products'])) ?></span>
                </div>
                <?php if (!empty($cat['description'])): ?><p class="min-cat-desc"><?= e($cat['description']) ?></p><?php endif; ?>
                <?php if (!$cat['products']): ?>
                    <p class="min-cat-desc">به‌زودی غذاهای این دسته اضافه می‌شوند.</p>
                <?php else: ?>
                <div class="products min-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card min-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="min-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <div class="p-top">
                                    <h3 class="p-title"><?= e($p['name']) ?></h3>
                                    <?php if (!empty($p['is_featured'])): ?><span class="p-badge min-badge">پیشنهاد سرآشپز</span><?php endif; ?>
                                </div>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="min-price-row">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="p-more">جزئیات ←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
