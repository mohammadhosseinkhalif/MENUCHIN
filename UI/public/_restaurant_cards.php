<?php
/** کارت‌های فهرست رستوران‌ها؛ متغیر $restaurants باید آرایه رستوران‌ها باشد. */
$emptyTitle = $emptyTitle ?? 'رستورانی با این مشخصات پیدا نشد';
$emptyText = $emptyText ?? 'فیلترها را تغییر دهید یا همه رستوران‌ها را ببینید.';
?>
<?php if (empty($restaurants)): ?>
    <div class="empty-state">
        <div class="empty-emoji"><i class="bi bi-search" aria-hidden="true"></i></div>
        <h3><?= e($emptyTitle) ?></h3>
        <p><?= e($emptyText) ?></p>
        <div class="empty-actions">
            <a class="btn btn-primary" href="<?= e(url('restaurants')) ?>">مشاهده همه رستوران‌ها</a>
            <a class="btn btn-outline" href="<?= e(url('order')) ?>">ثبت سفارش ساخت منو</a>
        </div>
    </div>
<?php else: ?>
    <div class="listing-grid">
        <?php foreach ($restaurants as $i => $rest): $logoUrl = image_url($rest['logo']); $menuSlug = (string) ($rest['menu_slug'] ?? ''); $menuReady = !empty($rest['menu_active']) && $menuSlug !== ''; ?>
            <article class="listing-card rest-card-<?= ($i % 4) + 1 ?>">
                <div class="listing-cover">
                    <span class="listing-cover-shape" aria-hidden="true"></span>
                    <span class="listing-cuisine"><?= e($rest['cuisine']) ?></span>
                    <div class="listing-logo<?= $logoUrl ? ' has-img' : '' ?>">
                        <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($rest['name']) ?>" loading="lazy"><?php else: ?><span><?= e(mb_substr($rest['name'], 0, 1, 'UTF-8')) ?></span><?php endif; ?>
                    </div>
                </div>
                <div class="listing-body">
                    <div class="listing-title-row">
                        <h3><?= e($rest['name']) ?></h3>
                        <span class="listing-city"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e(trim(($rest['city_name'] ?? '') . (($rest['province_name'] ?? '') && ($rest['province_name'] ?? '') !== ($rest['city_name'] ?? '') ? '، ' . $rest['province_name'] : ''), '، ')) ?></span>
                    </div>
                    <p><?= e(excerpt($rest['description'] ?: 'منوی دیجیتال این رستوران به‌زودی آماده می‌شود.', 120)) ?></p>
                    <div class="listing-foot">
                        <?php if ($menuReady): ?>
                            <a class="btn btn-dark btn-sm" href="<?= e(url('menu/' . rawurlencode($menuSlug))) ?>">مشاهده منو <span aria-hidden="true">←</span></a>
                        <?php else: ?>
                            <span class="badge-soft">منو به‌زودی</span>
                        <?php endif; ?>
                        <a class="listing-profile-link" href="<?= e(url('r/' . rawurlencode($rest['slug']))) ?>">پروفایل رستوران</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
