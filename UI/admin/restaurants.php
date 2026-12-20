<?php
require_super();
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 80, 'UTF-8')) : '';
$where = '1=1';
$args = [];
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where .= ' AND (r.name LIKE ? OR r.cuisine LIKE ? OR c.name LIKE ? OR r.slug LIKE ?)';
    array_push($args, $like, $like, $like, $like);
}
$restaurants = q_all(
    "SELECT r.*, c.name AS city_name, p.name AS province_name, m.slug AS menu_slug, m.is_active AS menu_active,
        (SELECT COUNT(*) FROM products pr WHERE pr.menu_id = m.id) AS product_count
     FROM restaurants r
     LEFT JOIN cities c ON c.id = r.city_id
     LEFT JOIN provinces p ON p.id = r.province_id
     LEFT JOIN menus m ON m.restaurant_id = r.id
     WHERE {$where}
     ORDER BY r.is_featured DESC, r.created_at DESC",
    $args
);
$templates = [];
foreach (templates_all(false, true) as $tpl) { $templates[$tpl['slug']] = $tpl; }
$panelRole = 'super';
$panelActive = 'restaurants';
$panelTitle = 'رستوران‌ها';
$panelSubtitle = 'افزودن، ویرایش و مدیریت منوی رستوران‌ها';
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= fa_num(count($restaurants)) ?> رستوران</h2>
        <p>هر رستوران یک منوی مستقل و یک حساب پنل اختصاصی دارد.</p>
    </div>
    <div class="menu-toolbar-actions">
        <form method="get" action="<?= e(url('admin/restaurants')) ?>" class="location-form" style="margin:0">
            <div class="field"><input type="search" name="q" value="<?= e($q) ?>" placeholder="جست‌وجوی رستوران، شهر یا سبک غذا…" style="min-width:190px"></div>
            <button class="btn btn-outline" type="submit">جست‌وجو</button>
            <?php if ($q !== ''): ?><a class="btn btn-ghost" href="<?= e(url('admin/restaurants')) ?>">حذف</a><?php endif; ?>
        </form>
        <a class="btn btn-primary" href="<?= e(url('admin/restaurant/new')) ?>">+ افزودن رستوران</a>
    </div>
</div>

<section class="panel-card">
    <?php if ($restaurants): ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>رستوران</th><th>شهر / استان</th><th>قالب</th><th>محصولات</th><th>منو</th><th>برتر</th><th>وضعیت</th><th>عملیات</th></tr>
                </thead>
                <tbody>
                <?php foreach ($restaurants as $r): $logo = image_url($r['logo']); $tplName = $templates[$r['template_slug']]['name'] ?? $r['template_slug']; ?>
                    <tr>
                        <td>
                            <div class="table-main">
                                <span class="table-thumb"><?php if ($logo): ?><img src="<?= e($logo) ?>" alt=""><?php else: ?><i class="bi bi-egg-fried" aria-hidden="true"></i><?php endif; ?></span>
                                <div class="table-title"><b><?= e($r['name']) ?></b><small><?= e($r['cuisine']) ?> · <?= e($r['slug']) ?></small></div>
                            </div>
                        </td>
                        <td><?= e($r['city_name'] ?: '—') ?><br><span class="table-muted"><?= e($r['province_name'] ?: '') ?></span></td>
                        <td><span class="badge badge-info"><?= e($tplName) ?></span></td>
                        <td><?= fa_num((int) $r['product_count']) ?></td>
                        <td>
                            <?php if ($r['menu_slug']): ?>
                                <a class="table-link" href="<?= e(url('menu/' . rawurlencode($r['menu_slug']) . '?preview=1')) ?>" target="_blank" rel="noopener">پیش‌نمایش ↗</a>
                            <?php else: ?><span class="table-muted">بدون منو</span><?php endif; ?>
                        </td>
                        <td>
                            <form method="post" action="<?= e(url('admin/featured')) ?>" class="table-inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="restaurant_id" value="<?= (int) $r['id'] ?>">
                                <input type="hidden" name="back" value="restaurants">
                                <button class="table-feature-btn <?= (int) $r['is_featured'] === 1 ? 'is-on' : 'is-off' ?>" type="submit" title="<?= (int) $r['is_featured'] === 1 ? 'حذف از برترها' : 'افزودن به برترها' ?>"><i class="bi bi-star-fill" aria-hidden="true"></i></button>
                            </form>
                        </td>
                        <td><?= (int) $r['is_active'] === 1 ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-muted">غیرفعال</span>' ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="table-action" href="<?= e(url('admin/restaurant/' . (int) $r['id'] . '/edit')) ?>" title="ویرایش اطلاعات"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <a class="table-action" href="<?= e(url('admin/restaurant/' . (int) $r['id'] . '/menu')) ?>" title="مدیریت منو"><i class="bi bi-receipt" aria-hidden="true"></i></a>
                                <a class="table-action" href="<?= e(url('r/' . rawurlencode($r['slug']))) ?>" target="_blank" rel="noopener" title="پروفایل عمومی"><i class="bi bi-person" aria-hidden="true"></i></a>
                                <form method="post" action="<?= e(url('admin/restaurant/' . (int) $r['id'] . '/delete')) ?>" data-confirm="رستوران «<?= e($r['name']) ?>» و تمام منو، دسته‌بندی‌ها، محصولات و حساب‌های آن حذف می‌شوند. این کار قابل بازگشت نیست. مطمئن هستید؟" class="table-inline-form">
                                    <?= csrf_field() ?>
                                    <button class="table-action table-action-danger" type="submit" title="حذف رستوران"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="panel-empty">
            <div class="panel-empty-emoji"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
            <h3><?= $q !== '' ? 'رستورانی پیدا نشد' : 'هنوز رستورانی ثبت نشده' ?></h3>
            <p><?= $q !== '' ? 'عبارت جست‌وجو را تغییر دهید.' : 'اولین رستوران را اضافه کنید و منوی دیجیتالش را بسازید.' ?></p>
            <a class="btn btn-primary btn-sm" href="<?= e(url('admin/restaurant/new')) ?>">افزودن رستوران</a>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../panel_footer.php'; ?>
