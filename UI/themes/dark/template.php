<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی شبانه';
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
    <header class="dk-head">
        <div class="tpl-container dk-top">
            <a class="dk-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="dk-logo"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
            <span class="dk-live"><i></i> منوی دیجیتال</span>
        </div>
        <div class="tpl-container dk-hero">
            <span class="dk-kicker">// <?= e($r['city_name'] ?: 'منوی شبانه') ?> · <?= fa_num($total) ?> آیتم</span>
            <h1><?= e($r['name']) ?></h1>
            <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
            <div class="dk-tags">
                <?php if (!empty($r['cuisine'])): ?><span class="dk-tag"><?= e($r['cuisine']) ?></span><?php endif; ?>
                <?php if (!empty($r['working_hours'])): ?><span class="dk-tag"><?= e($r['working_hours']) ?></span><?php endif; ?>
                <?php if (!empty($r['phone'])): ?><span class="dk-tag dk-tag-phone"><?= e($r['phone']) ?></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="dk-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container dk-main">
        <?php if (!$cats): ?><div class="dk-empty">هنوز محصولی برای این منو ثبت نشده است.</div><?php endif; ?>
        <?php foreach ($cats as $ci => $cat): ?>
            <section class="tpl-cat dk-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="dk-sec-head">
                    <span class="dk-idx"><?= fa_num(str_pad((string) ($ci + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                    <div>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                    <span class="dk-line"></span>
                </div>
                <div class="products dk-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card dk-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="dk-noimg"><i class="bi bi-stars" aria-hidden="true"></i></span><?php endif; ?>
                                <span class="dk-glow" aria-hidden="true"></span>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge dk-badge">پیشنهاد ویژه</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="dk-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="dk-arrow" aria-hidden="true">←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="dk-empty">این بخش به‌زودی روشن می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
