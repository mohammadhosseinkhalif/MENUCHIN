<?php
require_super();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $action = post_str('action', 30);
    $rid = (int) post_str('restaurant_id', 10);
    $back = post_str('back', 30);
    $restaurant = $rid > 0 ? q_one('SELECT id, name, is_featured, is_active FROM restaurants WHERE id = ?', [$rid]) : null;
    if ($action !== 'toggle' || !$restaurant) {
        flash('error', 'رستوران مورد نظر پیدا نشد.');
    } else {
        $newState = (int) $restaurant['is_featured'] === 1 ? 0 : 1;
        q('UPDATE restaurants SET is_featured = ? WHERE id = ?', [$newState, $rid]);
        if ($newState === 1 && !(int) $restaurant['is_active']) {
            flash('warning', 'رستوران «' . $restaurant['name'] . '» برتر شد، اما چون غیرفعال است در صفحه اصلی نمایش داده نمی‌شود.');
        } else {
            flash('success', 'رستوران «' . $restaurant['name'] . '» ' . ($newState === 1 ? 'به رستوران‌های برتر اضافه شد.' : 'از رستوران‌های برتر حذف شد.'));
        }
    }
    redirect($back === 'restaurants' ? 'admin/restaurants' : 'admin/featured');
}

$restaurants = q_all(
    'SELECT r.*, c.name AS city_name, m.slug AS menu_slug, m.is_active AS menu_active,
        (SELECT COUNT(*) FROM products p WHERE p.menu_id = m.id AND p.is_active = 1) AS active_products
     FROM restaurants r
     LEFT JOIN cities c ON c.id = r.city_id
     LEFT JOIN menus m ON m.restaurant_id = r.id
     ORDER BY r.is_featured DESC, r.is_active DESC, r.name ASC'
);
$featuredCount = 0;
$visibleCount = 0;
foreach ($restaurants as $r) {
    if ((int) $r['is_featured'] === 1) {
        $featuredCount++;
        if ((int) $r['is_active'] === 1) { $visibleCount++; }
    }
}
$templatesMap = [];
foreach (templates_all(false, true) as $tpl) { $templatesMap[$tpl['slug']] = $tpl['name']; }

$panelRole = 'super';
$panelActive = 'featured';
$panelTitle = 'رستوران‌های برتر';
$panelSubtitle = 'انتخاب رستوران‌هایی که در صفحه اصلی سایت نمایش داده می‌شوند';
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= fa_num($featuredCount) ?> رستوران برتر</h2>
        <p>با روشن کردن ستاره کنار هر رستوران، آن رستوران در بخش «رستوران‌های برتر» صفحه اصلی نمایش داده می‌شود. فقط رستوران‌های فعال به مشتری‌ها نشان داده می‌شوند.</p>
    </div>
    <div class="menu-toolbar-actions">
        <a class="btn btn-outline" href="<?= e(url('admin/restaurants')) ?>">مدیریت همه رستوران‌ها</a>
        <a class="btn btn-outline" href="<?= e(url()) ?>" target="_blank" rel="noopener">مشاهده صفحه اصلی ↗</a>
    </div>
</div>

<div class="menu-stats">
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-star-fill" aria-hidden="true"></i></span><div><b><?= fa_num($featuredCount) ?></b><span>رستوران برتر انتخاب‌شده</span></div></div>
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-eye" aria-hidden="true"></i></span><div><b><?= fa_num($visibleCount) ?></b><span>قابل نمایش در صفحه اصلی</span></div></div>
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><div><b><?= fa_num(count($restaurants)) ?></b><span>کل رستوران‌ها</span></div></div>
</div>

<section class="panel-card">
    <div class="panel-card-head">
        <div><h2>فهرست رستوران‌ها</h2><p>برای نمایش یا حذف از برترها روی ستاره کلیک کنید</p></div>
    </div>
    <?php if ($restaurants): ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>برتر</th><th>رستوران</th><th>شهر</th><th>قالب</th><th>محصولات فعال</th><th>وضعیت</th><th>نمایش در صفحه اصلی</th><th>لینک‌ها</th></tr></thead>
                <tbody>
                <?php foreach ($restaurants as $r):
                    $featured = (int) $r['is_featured'] === 1;
                    $active = (int) $r['is_active'] === 1;
                    $logo = image_url($r['logo']);
                ?>
                    <tr>
                        <td>
                            <form method="post" action="<?= e(url('admin/featured')) ?>" class="table-inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="restaurant_id" value="<?= (int) $r['id'] ?>">
                                <input type="hidden" name="back" value="featured">
                                <button class="table-feature-btn <?= $featured ? 'is-on' : 'is-off' ?>" type="submit" title="<?= $featured ? 'حذف از برترها' : 'افزودن به برترها' ?>" aria-label="<?= $featured ? 'حذف از برترها' : 'افزودن به برترها' ?>"><i class="bi bi-star-fill" aria-hidden="true"></i></button>
                            </form>
                        </td>
                        <td>
                            <div class="table-main">
                                <span class="table-thumb"><?php if ($logo): ?><img src="<?= e($logo) ?>" alt=""><?php else: ?><i class="bi bi-egg-fried" aria-hidden="true"></i><?php endif; ?></span>
                                <div class="table-title"><b><?= e($r['name']) ?></b><small><?= e($r['cuisine']) ?></small></div>
                            </div>
                        </td>
                        <td><?= e($r['city_name'] ?: '—') ?></td>
                        <td><span class="badge badge-info"><?= e($templatesMap[$r['template_slug']] ?? $r['template_slug']) ?></span></td>
                        <td><?= fa_num((int) $r['active_products']) ?></td>
                        <td><?= $active ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-muted">غیرفعال</span>' ?></td>
                        <td>
                            <?php if ($featured && $active): ?><span class="badge badge-yellow">در صفحه اصلی</span>
                            <?php elseif ($featured && !$active): ?><span class="badge badge-warning">برتر ولی غیرفعال</span>
                            <?php else: ?><span class="table-muted">نمایش داده نمی‌شود</span><?php endif; ?>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a class="table-action" href="<?= e(url('admin/restaurant/' . (int) $r['id'] . '/edit')) ?>" title="ویرایش"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <a class="table-action" href="<?= e(url('r/' . rawurlencode($r['slug']))) ?>" target="_blank" rel="noopener" title="صفحه عمومی"><i class="bi bi-person" aria-hidden="true"></i></a>
                                <?php if (!empty($r['menu_slug'])): ?><a class="table-action" href="<?= e(url('menu/' . rawurlencode($r['menu_slug']) . '?preview=1')) ?>" target="_blank" rel="noopener" title="پیش‌نمایش منو"><i class="bi bi-eye" aria-hidden="true"></i></a><?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="panel-empty">
            <div class="panel-empty-emoji"><i class="bi bi-star-fill" aria-hidden="true"></i></div>
            <h3>هنوز رستورانی ثبت نشده</h3>
            <p>اولین رستوران را اضافه کنید و سپس آن را به‌عنوان رستوران برتر انتخاب کنید.</p>
            <a class="btn btn-primary btn-sm" href="<?= e(url('admin/restaurant/new')) ?>">افزودن رستوران</a>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../panel_footer.php'; ?>
