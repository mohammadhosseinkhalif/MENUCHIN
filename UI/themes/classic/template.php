<?php
return function (array $ctx): void {
    $r = $ctx['restaurant'];
    $t = $ctx['template'];
    $th = $ctx['theme'];
    $cats = $ctx['categories'];
    $pageTitle = $r['name'] . ' | منوی کلاسیک';
    $pageDescription = excerpt($r['description'] ?: ('منوی دیجیتال ' . $r['name']), 160);
    if (!empty($ctx['focus_product'])) { require __DIR__ . '/../_shared/product.php'; return; }
    require __DIR__ . '/../_shared/head.php';
    $logoUrl = image_url($r['logo'] ?? '');
    $menuBg = image_url($r['menu_bg'] ?? '');
    $menuUrl = menu_base_url($ctx);
?>
<div class="tpl-wrap layout-<?= e($th['product_layout']) ?> cats-<?= e($th['category_style']) ?> size-<?= e($th['image_size']) ?>">
    <?php if ($menuBg !== ''): ?><div class="tpl-cover" style="background-image:url('<?= e($menuBg) ?>')" role="img" aria-label="پس‌زمینه منوی <?= e($r['name']) ?>"></div><?php endif; ?>
    <header class="cl-head">
        <div class="tpl-container cl-frame">
            <div class="cl-top">
                <span><?= e($r['city_name'] ?: 'منوی غذا') ?></span>
                <span class="cl-orn"><i class="bi bi-stars" aria-hidden="true"></i></span>
                <span><?= e($r['phone'] ?: '') ?></span>
            </div>
            <div class="cl-hero">
                <?php if ($logoUrl): ?><img class="cl-logo" src="<?= e($logoUrl) ?>" alt="<?= e($r['name']) ?>"><?php else: ?><span class="cl-monogram"><?= e(mb_substr($r['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                <span class="cl-kicker">منوی اختصاصی</span>
                <h1><?= e($r['name']) ?></h1>
                <?php if (!empty($r['cuisine'])): ?><span class="cl-cuisine"><?= e($r['cuisine']) ?></span><?php endif; ?>
                <span class="cl-divider"><i></i><b><i class="bi bi-stars" aria-hidden="true"></i></b><i></i></span>
                <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
                <?php if (!empty($r['working_hours'])): ?><span class="cl-hours"><?= e($r['working_hours']) ?></span><?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($cats): ?>
    <nav class="cl-nav" aria-label="دسته‌بندی‌ها">
        <div class="tpl-container tpl-cats">
            <?php foreach ($cats as $i => $cat): ?>
                <a class="cat-link<?= $i === 0 ? ' is-active' : '' ?>" href="#cat-<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="tpl-container cl-main">
        <?php if (!$cats): ?><div class="cl-empty">این منو به‌زودی با غذاهای امضای سرآشپز تکمیل می‌شود.</div><?php endif; ?>
        <?php foreach ($cats as $cat): ?>
            <section class="tpl-cat cl-sec" id="cat-<?= (int) $cat['id'] ?>">
                <div class="cl-sec-head">
                    <h2><?= e($cat['name']) ?></h2>
                    <span class="cl-sec-line"></span>
                    <span class="cl-sec-count"><?= fa_num(count($cat['products'])) ?> آیتم</span>
                </div>
                <?php if (!empty($cat['description'])): ?><p class="cl-sec-desc"><?= e($cat['description']) ?></p><?php endif; ?>
                <div class="products cl-grid">
                    <?php foreach ($cat['products'] as $p): ?>
                        <a class="product-card cl-card" href="<?= e(menu_product_url($ctx, $p)) ?>">
                            <div class="p-media">
                                <?php if (!empty($p['image_url'])): ?><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="cl-noimg"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><?php endif; ?>
                            </div>
                            <div class="p-body">
                                <div class="cl-title-row">
                                    <h3 class="p-title"><?= e($p['name']) ?></h3>
                                    <?php if (!empty($p['is_featured'])): ?><span class="p-badge cl-badge">پیشنهاد سرآشپز</span><?php endif; ?>
                                </div>
                                <?php if (!empty($p['description'])): ?><p class="p-desc"><?= e($p['description']) ?></p><?php endif; ?>
                                <div class="cl-foot">
                                    <span class="p-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                    <span class="p-more">مشاهده جزئیات ←</span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$cat['products']): ?><p class="cl-empty">این بخش به‌زودی تکمیل می‌شود.</p><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

</div>
<?php require __DIR__ . '/../_shared/footer.php'; ?>
<?php require __DIR__ . '/../_shared/foot.php'; ?>
<?php };
