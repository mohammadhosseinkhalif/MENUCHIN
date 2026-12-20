<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | ویژه‌نامه غذایی';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
    $featured = null;
    foreach ($cats as $c) {
        foreach ($c['products'] as $p) {
            if (!empty($p['is_featured'])) { $featured = $p; $featured['category_name'] = $c['name']; break 2; }
        }
    }
    if (!$featured) {
        foreach ($cats as $c) {
            if (!empty($c['products'])) { $featured = $c['products'][0]; $featured['category_name'] = $c['name']; break; }
        }
    }
    $total = 0;
    foreach ($cats as $c) { $total += count($c['products']); }
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <header class="mag-masthead">
        <div class="tpl-container mag-topline">
            <span>ویژه‌نامه غذایی</span>
            <span><?= e($r['city_name'] ?: '') ?><?= !empty($r['working_hours']) ? ' · ' . e($r['working_hours']) : '' ?></span>
            <span><?= fa_num($total) ?> آیتم</span>
        </div>
        <div class="tpl-container mag-title">
            <div class="mag-title-side">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="mag-monogram"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
            </div>
            <div class="mag-title-main">
                <span class="mag-kicker">شماره امروز · منوی <?= e($r['cuisine'] ?: 'رستوران') ?></span>
                <h1><?= e($r['name']) ?></h1>
                <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($featured): ?>
        <section class="tpl-container mag-feature-wrap">
            <a class="mag-feature" href="<?= e(menu_product_url($ctx, $featured)) ?>">
                <div class="mag-feature-media">
                    <?php if (!empty($featured['image_url'])): ?><img src="<?= e($featured['image_url']) ?>" alt="<?= e($featured['name']) ?>"><?php else: ?><span class="mag-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                </div>
                <div class="mag-feature-body">
                    <span class="mag-label">پیشنهاد ویژه این شماره</span>
                    <span class="mag-cat"><?= e($featured['category_name'] ?? '') ?></span>
                    <h2><?= e($featured['name']) ?></h2>
                    <?php if (!empty($featured['description'])): ?><p><?= e($featured['description']) ?></p><?php endif; ?>
                    <div class="mag-feature-foot">
                        <span class="mag-price"><?= price_fa($featured['price']) ?> <small>تومان</small></span>
                        <span class="mag-read">ادامه مطلب ←</span>
                    </div>
                </div>
            </a>
        </section>
    <?php endif; ?>

    <?php if ($cats): ?>
    <nav class="mag-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container mag-main">
        <?php if (!$cats): ?><div class="mag-empty">اولین شماره این ویژه‌نامه به‌زودی منتشر می‌شود.</div><?php endif; ?>
        <?php foreach ($cats as $ci => $cat): ?>
            <section class="tpl-cat mag-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="mag-cat-head">
                    <span class="mag-big-num"><?= fa_num(str_pad((string) ($ci + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                    <div>
                        <span class="mag-label">بخش <?= fa_num($ci + 1) ?></span>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                    <span class="mag-cat-count"><?= fa_num(count($cat['products'])) ?> آیتم</span>
                </div>
                <div class="products mag-grid">
                    <?php foreach ($cat['products'] as $pi => $p): ?>
                        <a class="product-card mag-card<?= $pi === 0 ? ' mag-first' : '' ?>" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="mag-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge mag-badge"><i class="bi bi-star-fill" aria-hidden="true"></i> ویژه</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <span class="mag-item-num"><?= fa_num(str_pad((string) ($pi + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="mag-card-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="p-more">بیشتر بخوانید ←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="mag-empty">این بخش به‌زودی منتشر می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
