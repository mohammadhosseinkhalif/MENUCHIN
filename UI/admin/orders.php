<?php
require_super();
$statuses = ['new' => 'جدید', 'contacted' => 'در حال پیگیری', 'done' => 'انجام‌شده'];
$filter = isset($_GET['status']) && isset($statuses[$_GET['status']]) ? (string) $_GET['status'] : '';
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 80, 'UTF-8')) : '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $action = post_str('action', 30);
    $orderId = (int) post_str('order_id', 10);
    $backFilter = post_str('filter', 10);
    $order = $orderId > 0 ? q_one('SELECT id, restaurant_name, logo, menu_bg FROM order_requests WHERE id = ?', [$orderId]) : null;
    if (!$order) {
        flash('error', 'درخواست مورد نظر پیدا نشد.');
    } elseif ($action === 'update_status') {
        $newStatus = post_str('status', 20);
        if (!isset($statuses[$newStatus])) {
            flash('error', 'وضعیت انتخاب‌شده معتبر نیست.');
        } else {
            q('UPDATE order_requests SET status = ? WHERE id = ?', [$newStatus, $orderId]);
            flash('success', 'وضعیت درخواست «' . $order['restaurant_name'] . '» به «' . $statuses[$newStatus] . '» تغییر کرد.');
        }
    } elseif ($action === 'delete') {
        q('DELETE FROM order_requests WHERE id = ?', [$orderId]);
        foreach (['logo', 'menu_bg'] as $fileField) {
            if (!empty($order[$fileField]) && (int) q_val('SELECT COUNT(*) FROM restaurants WHERE ' . $fileField . ' = ?', [$order[$fileField]]) === 0) {
                delete_upload($order[$fileField]);
            }
        }
        flash('success', 'درخواست «' . $order['restaurant_name'] . '» حذف شد.');
    } else {
        flash('error', 'عملیات نامعتبر است.');
    }
    redirect('admin/orders' . (isset($statuses[$backFilter]) ? '?status=' . $backFilter : ''));
}

$counts = ['all' => 0, 'new' => 0, 'contacted' => 0, 'done' => 0];
foreach (q_all('SELECT status, COUNT(*) AS c FROM order_requests GROUP BY status') as $row) {
    if (isset($counts[$row['status']])) { $counts[$row['status']] = (int) $row['c']; }
    $counts['all'] += (int) $row['c'];
}
$where = '1=1';
$args = [];
if ($filter !== '') {
    $where .= ' AND o.status = ?';
    $args[] = $filter;
}
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where .= ' AND (o.restaurant_name LIKE ? OR o.contact_name LIKE ? OR o.phone LIKE ? OR o.description LIKE ?)';
    array_push($args, $like, $like, $like, $like);
}
$orders = q_all(
    "SELECT o.*, p.name AS province_name, c.name AS city_name FROM order_requests o
     LEFT JOIN provinces p ON p.id = o.province_id LEFT JOIN cities c ON c.id = o.city_id
     WHERE {$where} ORDER BY FIELD(o.status, 'new', 'contacted', 'done'), o.created_at DESC",
    $args
);
$templatesMap = [];
foreach (templates_all(false, true) as $tpl) { $templatesMap[$tpl['slug']] = $tpl['name']; }
$presets = theme_presets();
$fontsMap = [];
foreach (theme_fonts() as $fontKey => $fontItem) { $fontsMap[$fontKey] = $fontItem['label']; }
$imageSizeMap = ['sm' => 'کوچک', 'md' => 'متوسط', 'lg' => 'بزرگ'];
$layoutMap = ['grid' => 'شبکه‌ای', 'list' => 'لیستی'];
$categoryStyleMap = ['pills' => 'قرصی', 'tabs' => 'تب‌مانند', 'plain' => 'متن ساده'];
$filterBase = url('admin/orders');

$panelRole = 'super';
$panelActive = 'orders';
$panelTitle = 'درخواست‌های سفارش';
$panelSubtitle = 'درخواست‌های ساخت منوی دیجیتال از فرم سایت';
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= fa_num($counts['all']) ?> درخواست ثبت شده</h2>
        <p><?= fa_num($counts['new']) ?> درخواست جدید در انتظار بررسی است. وضعیت هر درخواست را از همین صفحه به‌روز کنید.</p>
    </div>
    <div class="menu-toolbar-actions">
        <form method="get" action="<?= e($filterBase) ?>" class="location-form" style="margin:0">
            <?php if ($filter !== ''): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
            <div class="field"><input type="search" name="q" value="<?= e($q) ?>" placeholder="جست‌وجوی نام رستوران، تماس یا تلفن…" style="min-width:200px"></div>
            <button class="btn btn-outline" type="submit">جست‌وجو</button>
            <?php if ($q !== ''): ?><a class="btn btn-ghost" href="<?= e($filterBase . ($filter !== '' ? '?status=' . $filter : '')) ?>">حذف</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="order-filter-tabs">
    <a class="order-filter-tab<?= $filter === '' ? ' is-active' : '' ?>" href="<?= e($filterBase) ?>">همه <span><?= fa_num($counts['all']) ?></span></a>
    <?php foreach ($statuses as $key => $label): ?>
        <a class="order-filter-tab<?= $filter === $key ? ' is-active' : '' ?>" href="<?= e($filterBase . '?status=' . $key) ?>"><?= e($label) ?> <span><?= fa_num($counts[$key]) ?></span></a>
    <?php endforeach; ?>
</div>

<?php if ($orders): ?>
    <div class="order-admin-list">
        <?php foreach ($orders as $o): ?>
            <article class="order-admin-card">
                <div class="order-admin-head">
                    <div>
                        <h3><?= e($o['restaurant_name']) ?></h3>
                        <div class="order-admin-meta">
                            <span><i class="bi bi-calendar3" aria-hidden="true"></i> <?= fa_num(date('Y/m/d', strtotime($o['created_at']))) ?> · <?= fa_num(date('H:i', strtotime($o['created_at']))) ?></span>
                            <span><i class="bi bi-person" aria-hidden="true"></i> <?= e($o['contact_name']) ?></span>
                            <span dir="ltr"><i class="bi bi-telephone" aria-hidden="true"></i> <?= fa_num(e($o['phone'])) ?></span>
                            <span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($o['city_name'] ?: '—') ?><?= $o['province_name'] ? '، ' . e($o['province_name']) : '' ?></span>
                        </div>
                    </div>
                    <span class="badge <?= $o['status'] === 'new' ? 'badge-warning' : ($o['status'] === 'contacted' ? 'badge-info' : 'badge-success') ?>"><?= e($statuses[$o['status']] ?? $o['status']) ?></span>
                </div>
                <div class="order-admin-body">
                    <p><b>قالب موردنظر:</b> <?= e($templatesMap[$o['template_slug']] ?? ($o['template_slug'] ?: 'مشاوره‌ای')) ?>
                        <?php if (!empty($o['template_slug']) && template_read_meta((string) $o['template_slug'])): ?>
                            <a class="table-link" href="<?= e(template_read_meta((string) $o['template_slug'])['preview_url']) ?>" target="_blank" rel="noopener">پیش‌نمایش قالب ↗</a>
                        <?php endif; ?>
                    </p>
                    <p><b>سبک رنگی:</b> <?= e($presets[$o['color_style']]['label'] ?? ($o['color_style'] ?: 'سلیقه‌ای')) ?></p>
                    <p><b>سبک غذایی:</b> <?= e($o['cuisine'] ?? '' ?: '—') ?></p>
                    <p><b>ساعات فعالیت:</b> <?= e($o['working_hours'] ?? '' ?: '—') ?></p>
                    <p><b>اینستاگرام:</b>
                        <?php if (!empty($o['instagram'])): ?>
                            <a class="table-link" href="https://instagram.com/<?= e($o['instagram']) ?>" target="_blank" rel="noopener" dir="ltr">@<?= e($o['instagram']) ?> ↗</a>
                        <?php else: ?>—<?php endif; ?>
                    </p>
                    <p><b>عنوان منو:</b> <?= e($o['menu_title'] ?? '' ?: 'منوی اصلی') ?></p>
                    <p><b>فونت:</b> <?= e($fontsMap[$o['theme_font'] ?? ''] ?? 'پیش‌فرض قالب') ?> · <b>تصاویر:</b> <?= e($imageSizeMap[$o['theme_image_size'] ?? ''] ?? 'پیش‌فرض') ?></p>
                    <p><b>چیدمان:</b> <?= e($layoutMap[$o['theme_product_layout'] ?? ''] ?? 'پیش‌فرض') ?> · <b>دسته‌بندی‌ها:</b> <?= e($categoryStyleMap[$o['theme_category_style'] ?? ''] ?? 'پیش‌فرض') ?></p>
                    <p style="grid-column:1/-1"><b>آدرس:</b> <?= e($o['address'] ?: '—') ?></p>
                </div>
                <?php if (!empty($o['logo']) || !empty($o['menu_bg'])): ?>
                    <div class="order-admin-assets">
                        <?php if (!empty($o['logo'])): ?>
                            <a class="order-admin-asset" href="<?= e(image_url($o['logo'])) ?>" target="_blank" rel="noopener"><span class="order-admin-thumb" style="background-image:url('<?= e(image_url($o['logo'])) ?>')"></span><small>لوگوی رستوران</small></a>
                        <?php endif; ?>
                        <?php if (!empty($o['menu_bg'])): ?>
                            <a class="order-admin-asset" href="<?= e(image_url($o['menu_bg'])) ?>" target="_blank" rel="noopener"><span class="order-admin-thumb order-admin-thumb-wide" style="background-image:url('<?= e(image_url($o['menu_bg'])) ?>')"></span><small>تصویر پس‌زمینه منو</small></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($o['description'])): ?>
                    <div class="order-admin-desc"><b>درباره رستوران:</b> <?= nl2br(e($o['description'])) ?></div>
                <?php endif; ?>
                <?php if (!empty($o['notes'])): ?>
                    <div class="order-admin-desc"><b>توضیحات تکمیلی مشتری:</b> <?= nl2br(e($o['notes'])) ?></div>
                <?php endif; ?>
                <div class="order-admin-foot">
                    <div class="order-admin-tags">
                        <span class="badge badge-muted">شناسه #<?= fa_num((int) $o['id']) ?></span>
                    </div>
                    <div class="table-actions">
                        <a class="btn btn-primary btn-sm" href="<?= e(url('admin/restaurant/new?order=' . (int) $o['id'])) ?>"><i class="bi bi-plus-circle" aria-hidden="true"></i> ساخت منو از این درخواست</a>
                        <form class="order-status-form" method="post" action="<?= e($filterBase) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
                            <input type="hidden" name="filter" value="<?= e($filter) ?>">
                            <select name="status" aria-label="وضعیت درخواست">
                                <?php foreach ($statuses as $key => $label): ?><option value="<?= e($key) ?>" <?= $o['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                            </select>
                            <button class="btn btn-primary" type="submit">ثبت وضعیت</button>
                        </form>
                        <a class="table-action" href="tel:<?= e($o['phone']) ?>" title="تماس با مشتری"><i class="bi bi-telephone" aria-hidden="true"></i></a>
                        <form method="post" action="<?= e($filterBase) ?>" data-confirm="درخواست «<?= e($o['restaurant_name']) ?>» برای همیشه حذف شود؟" class="table-inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
                            <input type="hidden" name="filter" value="<?= e($filter) ?>">
                            <button class="table-action table-action-danger" type="submit" title="حذف درخواست"><i class="bi bi-trash" aria-hidden="true"></i></button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <section class="panel-card">
        <div class="panel-empty">
            <div class="panel-empty-emoji"><i class="bi bi-inbox" aria-hidden="true"></i></div>
            <h3><?= $q !== '' || $filter !== '' ? 'درخواستی با این فیلتر پیدا نشد' : 'هنوز درخواستی ثبت نشده' ?></h3>
            <p><?= $q !== '' || $filter !== '' ? 'فیلتر یا عبارت جست‌وجو را تغییر دهید.' : 'درخواست‌های ثبت‌شده از فرم سفارش سایت در این بخش نمایش داده می‌شوند.' ?></p>
            <?php if ($q !== '' || $filter !== ''): ?><a class="btn btn-outline btn-sm" href="<?= e($filterBase) ?>">نمایش همه درخواست‌ها</a><?php endif; ?>
        </div>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/../panel_footer.php'; ?>
