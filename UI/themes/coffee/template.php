<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی کافه';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
    $heroImg = '';
    foreach ($cats as $c) {
        foreach ($c['products'] as $p) {
            if (!empty($p['image_url'])) { $heroImg = $p['image_url']; break 2; }
        }
    }
    if ($heroImg === '') { $heroImg = $menuBg; }
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <header class="cof-head">
        <div class="tpl-container cof-top">
            <span class="cof-est">قهوه‌خانه · از <?= e($r['city_name'] ?: 'همین حوالی') ?></span>
            <a class="cof-brand" href="<?= e($menuUrl) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="cof-bean"><i class="bi bi-cup-hot" aria-hidden="true"></i></span><?php endif; ?>
                <span><?= e($r['name']) ?></span>
            </a>
        </div>
        <div class="tpl-container cof-hero">
            <div class="cof-hero-text">
                <span class="cof-script">تازه دم، با عشق</span>
                <h1><?= e($r['name']) ?></h1>
                <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
                <div class="cof-feature-row">
                    <?php if (!empty($r['working_hours'])): ?><span><b>ساعات کاری</b><?= e($r['working_hours']) ?></span><?php endif; ?>
                    <?php if (!empty($r['cuisine'])): ?><span><b>تخصص ما</b><?= e($r['cuisine']) ?></span><?php endif; ?>
                </div>
            </div>
            <div class="cof-hero-art">
                <div class="cof-arch"><?php if ($heroImg !== ''): ?><img src="<?= e($heroImg) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="cof-arch-empty"><i class="bi bi-cup-hot" aria-hidden="true"></i></span><?php endif; ?></div>
                <span class="cof-stamp"><i class="bi bi-cup-hot" aria-hidden="true"></i><br>تازه<br>دم</span>
                <span class="cof-dot cof-dot-1"></span>
                <span class="cof-dot cof-dot-2"></span>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="cof-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container cof-main">
        <?php if (!$cats): ?><div class="cof-empty">به‌زودی منوی این کافه آماده می‌شود.</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat cof-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="cof-sec-head">
                    <span class="cof-leaf"><i class="bi bi-flower1" aria-hidden="true"></i></span>
                    <div>
                        <h2><?= e($cat['name']) ?></h2>
                        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
                    </div>
                    <span class="cof-rule"></span>
                </div>
                <div class="products cof-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card cof-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="cof-noimg"><i class="bi bi-cup-hot" aria-hidden="true"></i></span><?php endif; ?>
                                <?php if (!empty($p['is_featured'])): ?><span class="p-badge cof-badge">دست‌ساز و ویژه</span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <h3 class="p-title"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="cof-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="p-more">ببین و انتخاب کن ←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="cof-empty">این بخش به‌زودی پر از طعم‌های تازه می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
