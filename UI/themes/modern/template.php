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
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <header class="mod-hero">
        <span class="mod-blob mod-blob-1"></span>
        <span class="mod-blob mod-blob-2"></span>
        <span class="mod-ring"></span>
        <div class="tpl-container mod-top">
            <a class="mod-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="mod-logo"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
            <span class="mod-tag">منوی دیجیتال</span>
        </div>
        <div class="tpl-container mod-hero-body">
            <span class="mod-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> خوش آمدید به منوی ما</span>
            <h1><?= e($r['name']) ?></h1>
            <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
            <div class="mod-chips">
                <?php if (!empty($r['city_name'])): ?><span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($r['city_name']) ?></span><?php endif; ?>
                <?php if (!empty($r['working_hours'])): ?><span><i class="bi bi-clock" aria-hidden="true"></i> <?= e($r['working_hours']) ?></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="mod-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container mod-main">
        <?php if (!$cats): ?><div class="mod-empty">هنوز غذایی برای نمایش ثبت نشده است.</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat mod-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="mod-sec-head">
                    <div>
                        <span class="mod-kicker">دسته‌بندی</span>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                    <span class="mod-count"><?= fa_num(count($cat['products'])) ?> <small>آیتم</small></span>
                </div>
                <div class="products mod-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card mod-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="mod-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge mod-badge"><i class="bi bi-star-fill" aria-hidden="true"></i> پیشنهاد ویژه</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="mod-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="mod-plus" aria-hidden="true">+</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="mod-empty">این دسته به‌زودی اضافه می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
