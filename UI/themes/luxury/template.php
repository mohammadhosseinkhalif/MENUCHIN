<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی لاکچری';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
    $cover = $menuBg;
    if ($cover === '') {
        foreach ($cats as $c) {
            foreach ($c['products'] as $p) {
                if (!empty($p['image_url'])) { $cover = $p['image_url']; break 2; }
            }
        }
    }
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <header class="lux-hero" style="background-image:linear-gradient(180deg, rgba(8,7,10,.55), rgba(8,7,10,.9))<?= $cover !== '' ? ", url('" . e($cover) . "')" : '' ?>">
        <div class="lux-top">
            <span>منوی اختصاصی</span>
            <span><?= e($r['city_name'] ?: '') ?></span>
        </div>
        <div class="lux-hero-inner">
            <?php if ($logoUrl): ?>
                <img class="lux-logo" src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>">
            <?php else: ?>
                <div class="lux-monogram"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></div>
            <?php endif; ?>
            <span class="lux-orn"><i class="bi bi-diamond-fill" aria-hidden="true"></i></span>
            <h1><?= e($r['name']) ?></h1>
            <?php if (!empty($r['cuisine'])): ?><p class="lux-cuisine"><?= e($r['cuisine']) ?></p><?php endif; ?>
            <?php if (!empty($r['description'])): ?><p class="lux-desc"><?= e($r['description']) ?></p><?php endif; ?>
        </div>
        <div class="lux-scroll">منو را ورق بزنید <span>↓</span></div>
    </header>

    <?php if ($cats): ?>
    <nav class="lux-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container lux-main">
        <?php if (!$cats): ?><div class="lux-empty">منوی این رستوران به‌زودی تکمیل می‌شود.</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat lux-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="lux-heading">
                    <span class="lux-line"></span>
                    <div>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                    <span class="lux-line"></span>
                </div>
                <div class="products lux-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card lux-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="lux-noimg"><i class="bi bi-stars" aria-hidden="true"></i></span><?php endif; ?>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge lux-badge">ویژه</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="lux-card-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="p-more">مشاهده ←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="lux-empty">این دسته به‌زودی تکمیل می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
