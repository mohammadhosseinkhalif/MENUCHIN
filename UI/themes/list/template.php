<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی غذا';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <header class="li-head">
        <div class="tpl-container li-top">
            <span><?= e($r['city_name'] ?: 'منوی دیجیتال') ?></span>
            <a class="li-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="li-mark"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
            <span><?= e($r['phone'] ?: '') ?></span>
        </div>
        <div class="tpl-container li-title">
            <span class="li-script">Menu</span>
            <h1><?= e($r['name']) ?></h1>
            <div class="li-rule"><span></span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span></span></div>
            <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
            <div class="li-meta">
                <?php if (!empty($r['cuisine'])): ?><span><?= e($r['cuisine']) ?></span><?php endif; ?>
                <?php if (!empty($r['working_hours'])): ?><span><?= e($r['working_hours']) ?></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="li-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container li-main">
        <?php if (!$cats): ?><div class="li-empty">منوی این رستوران به‌زودی چاپ می‌شود!</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat li-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="li-sec-head">
                    <span class="li-orn">—</span>
                    <div>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                    <span class="li-orn">—</span>
                </div>
                <div class="products li-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card li-row" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="li-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <div class="li-top-row">
                                    <h3 class="p-title"><?= e($p['name']) ?> <?php if (!empty($p['is_featured'])): ?><span class="p-badge li-badge">ویژه</span><?php endif; ?></h3>
                                    <span class="li-dots" aria-hidden="true"></span>
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                </div>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <?php if (!empty($p['ingredients'])): ?><p class="li-ing">ترکیبات: <?= e($p['ingredients']) ?></p><?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="li-empty">این بخش به‌زودی تکمیل می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
