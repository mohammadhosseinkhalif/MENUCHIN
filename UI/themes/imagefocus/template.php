<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی تصویری';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
    $heroImg = $menuBg;
    if ($heroImg === '') {
        foreach ($cats as $c) {
            foreach ($c['products'] as $p) {
                if (!empty($p['image_url'])) { $heroImg = $p['image_url']; break 2; }
            }
        }
    }
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <header class="if-head" style="background-image:linear-gradient(180deg, rgba(8,7,12,.35) 0%, rgba(8,7,12,.2) 35%, rgba(8,7,12,.95) 100%)<?= $heroImg !== '' ? ", url('" . e($heroImg) . "')" : '' ?>">
        <div class="tpl-container if-top">
            <a class="if-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="if-dot"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
            <span class="if-tag">منوی تصویری</span>
        </div>
        <div class="tpl-container if-hero">
            <span class="if-kicker"><?= e($r['city_name'] ?: 'منوی دیجیتال') ?></span>
            <h1><?= e($r['name']) ?></h1>
            <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
            <div class="if-hero-meta">
                <?php if (!empty($r['cuisine'])): ?><span><?= e($r['cuisine']) ?></span><?php endif; ?>
                <?php if (!empty($r['working_hours'])): ?><span><?= e($r['working_hours']) ?></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="if-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container if-main">
        <?php if (!$cats): ?><div class="if-empty">هنوز تصویری برای نمایش ثبت نشده است.</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat if-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="if-sec-head">
                    <h2><?= e($cat['name']) ?></h2>
                    <span class="if-count"><?= fa_num(count($cat['products'])) ?> غذا</span>
                </div>
                <?php if (!empty($cat['description'])): ?><p class="if-sec-desc"><?= e($cat['description']) ?></p><?php endif; ?>
                <div class="products if-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card if-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="if-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                            </div>
                            <?php if (!empty($p['is_featured'])): ?><span class="p-badge if-badge">پیشنهاد ویژه</span><?php endif; ?>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="if-card-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="if-arrow" aria-hidden="true">←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="if-empty">این دسته به‌زودی اضافه می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
