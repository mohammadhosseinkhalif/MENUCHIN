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
    <header class="gr-head">
        <div class="tpl-container gr-top">
            <a class="gr-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="gr-logo"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
            <span class="gr-top-meta"><?= e($r['city_name'] ?: '') ?><?= !empty($r['working_hours']) ? ' · ' . e($r['working_hours']) : '' ?></span>
        </div>
        <div class="tpl-container gr-intro">
            <span class="gr-kicker">منوی دیجیتال</span>
            <h1><?= e($r['name']) ?></h1>
            <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
            <div class="gr-stats">
                <span><b><?= fa_num(count($cats)) ?></b> دسته‌بندی</span>
                <span><b><?= fa_num($total) ?></b> آیتم خوشمزه</span>
                <?php if (!empty($r['cuisine'])): ?><span><b><?= e($r['cuisine']) ?></b></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="gr-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container gr-main">
        <?php if (!$cats): ?><div class="gr-empty">هنوز محصولی ثبت نشده است.</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat gr-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="gr-sec-head">
                    <h2><?= e($cat['name']) ?> <span><?= fa_num(count($cat['products'])) ?></span></h2>
                    <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                </div>
                <div class="products gr-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card gr-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="gr-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge gr-badge">ویژه</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="gr-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="gr-view">مشاهده</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="gr-empty">این دسته به‌زودی اضافه می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
