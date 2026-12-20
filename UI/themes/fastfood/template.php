<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی فست‌فود';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <div class="ff-ribbon" aria-hidden="true">
        <div class="ff-ribbon-track">
            <?php for ($i = 0; $i < 5; $i++): ?><span>تازه</span><b><i class="bi bi-star-fill" aria-hidden="true"></i></b><span>داغ</span><b><i class="bi bi-star-fill" aria-hidden="true"></i></b><span>سریع</span><b><i class="bi bi-star-fill" aria-hidden="true"></i></b><span>خوشمزه</span><b><i class="bi bi-star-fill" aria-hidden="true"></i></b><?php endfor; ?>
        </div>
    </div>
    <header class="ff-head">
        <div class="tpl-container ff-top">
            <span class="ff-badge-top">منوی دیجیتال</span>
            <span class="ff-top-meta"><?= e($r['city_name'] ?: '') ?><?= !empty($r['working_hours']) ? ' · ' . e($r['working_hours']) : '' ?></span>
        </div>
        <div class="tpl-container ff-hero">
            <div class="ff-logo">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
            </div>
            <div class="ff-hero-text">
                <span class="ff-amped">گرسنه‌ای؟</span>
                <h1><?= e($r['name']) ?></h1>
                <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
                <?php if (!empty($r['cuisine'])): ?><span class="ff-cuisine"><?= e($r['cuisine']) ?></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="ff-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container ff-main">
        <?php if (!$cats): ?><div class="ff-empty">منو به‌زودی پر از غذای خوشمزه می‌شود!</div><?php endif; ?>
        <?php foreach ($cats as $ci => $cat): ?>
            <section class="tpl-cat ff-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="ff-sec-head">
                    <span class="ff-num"><?= fa_num(str_pad((string) ($ci + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                    <div>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                </div>
                <div class="products ff-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card ff-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="ff-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge ff-badge"><i class="bi bi-fire" aria-hidden="true"></i> پرفروش</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="ff-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="ff-cta">بزن بریم!</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="ff-empty">این دسته به‌زودی اضافه می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
