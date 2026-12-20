<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی سنتی';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <div class="tr-border" aria-hidden="true"></div>
    <header class="tr-head">
        <div class="tpl-container tr-top">
            <span>مهمان‌نوازی ایرانی</span>
            <a class="tr-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="tr-symbol"><i class="bi bi-stars" aria-hidden="true"></i></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
            <span><?= e($r['city_name'] ?: '') ?></span>
        </div>
        <div class="tpl-container tr-hero">
            <div class="tr-frame">
                <span class="tr-corner tr-c1"><i class="bi bi-stars" aria-hidden="true"></i></span><span class="tr-corner tr-c2"><i class="bi bi-stars" aria-hidden="true"></i></span><span class="tr-corner tr-c3"><i class="bi bi-stars" aria-hidden="true"></i></span><span class="tr-corner tr-c4"><i class="bi bi-stars" aria-hidden="true"></i></span>
                <span class="tr-bism">منوی اختصاصی</span>
                <h1><?= e($r['name']) ?></h1>
                <?php if (!empty($r['cuisine'])): ?><span class="tr-cuisine"><?= e($r['cuisine']) ?></span><?php endif; ?>
                <div class="tr-divider"><span></span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span></span></div>
                <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
                <div class="tr-meta">
                    <?php if (!empty($r['working_hours'])): ?><span><?= e($r['working_hours']) ?></span><?php endif; ?>
                    <?php if (!empty($r['phone'])): ?><span><?= e($r['phone']) ?></span><?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="tr-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container tr-main">
        <?php if (!$cats): ?><div class="tr-empty">منوی این سفره‌خانه به‌زودی آماده می‌شود.</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat tr-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="tr-heading">
                    <span class="tr-line"></span>
                    <span class="tr-orn"><i class="bi bi-stars" aria-hidden="true"></i></span>
                    <div>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                    <span class="tr-orn"><i class="bi bi-stars" aria-hidden="true"></i></span>
                    <span class="tr-line"></span>
                </div>
                <div class="products tr-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card tr-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="tr-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge tr-badge">پیشنهاد ویژه</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="tr-card-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="p-more">مشاهده ←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="tr-empty">این بخش به‌زودی تکمیل می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
