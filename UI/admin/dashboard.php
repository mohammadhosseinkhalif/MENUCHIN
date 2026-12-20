<?php
require_super();
$stats = [
    'restaurants' => (int) q_val('SELECT COUNT(*) FROM restaurants'),
    'active_restaurants' => (int) q_val('SELECT COUNT(*) FROM restaurants WHERE is_active = 1'),
    'menus' => (int) q_val('SELECT COUNT(*) FROM menus'),
    'products' => (int) q_val('SELECT COUNT(*) FROM products'),
    'active_products' => (int) q_val('SELECT COUNT(*) FROM products WHERE is_active = 1'),
    'new_orders' => (int) q_val("SELECT COUNT(*) FROM order_requests WHERE status = 'new'"),
    'orders' => (int) q_val('SELECT COUNT(*) FROM order_requests'),
];
$recentOrders = q_all(
    "SELECT o.*, c.name AS city_name FROM order_requests o LEFT JOIN cities c ON c.id = o.city_id ORDER BY o.created_at DESC LIMIT 5"
);
$recentRestaurants = q_all(
    'SELECT r.*, c.name AS city_name, m.slug AS menu_slug FROM restaurants r
     LEFT JOIN cities c ON c.id = r.city_id
     LEFT JOIN menus m ON m.restaurant_id = r.id
     ORDER BY r.created_at DESC LIMIT 5'
);
$panelRole = 'super';
$panelActive = 'dashboard';
$panelTitle = 'داشبورد';
$panelSubtitle = 'نمای کلی رستوران‌ها، منوها و درخواست‌های سفارش';
require __DIR__ . '/../panel_header.php';
?>
<div class="dash-welcome">
    <span>خوش آمدید، <?= e(current_admin()['username']) ?> <i class="bi bi-emoji-smile" aria-hidden="true"></i></span>
    <h2>سامانه <?= e(config('name')) ?> آماده مدیریت است.</h2>
    <p>از اینجا می‌توانید رستوران‌ها را اضافه کنید، منوها و محصولات را مدیریت کنید و درخواست‌های ساخت منو را بررسی کنید.</p>
    <div class="btn-row">
        <a class="btn btn-yellow" href="<?= e(url('admin/restaurant/new')) ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> افزودن رستوران</a>
        <a class="btn btn-outline" href="<?= e(url('admin/orders')) ?>">مشاهده درخواست‌ها</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card stat-card-violet">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-shop" aria-hidden="true"></i></span><span class="stat-label">رستوران‌ها</span></div>
        <div class="stat-value"><?= fa_num($stats['restaurants']) ?></div>
        <div class="stat-sub"><?= fa_num($stats['active_restaurants']) ?> رستوران فعال</div>
    </div>
    <div class="stat-card stat-card-yellow">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span><span class="stat-label">منوها</span></div>
        <div class="stat-value"><?= fa_num($stats['menus']) ?></div>
        <div class="stat-sub">برای هر رستوران یک منو</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><span class="stat-label">محصولات</span></div>
        <div class="stat-value"><?= fa_num($stats['products']) ?></div>
        <div class="stat-sub"><?= fa_num($stats['active_products']) ?> محصول فعال</div>
    </div>
    <div class="stat-card stat-card-ink">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-inbox" aria-hidden="true"></i></span><span class="stat-label">درخواست‌های جدید</span></div>
        <div class="stat-value"><?= fa_num($stats['new_orders']) ?></div>
        <div class="stat-sub">از مجموع <?= fa_num($stats['orders']) ?> درخواست</div>
    </div>
</div>

<div class="dash-grid">
    <div class="dash-stack">
        <section class="panel-card">
            <div class="panel-card-head"><div><h2>دسترسی سریع</h2><p>کارهای پرتکرار</p></div></div>
            <div class="panel-card-body">
                <div class="quick-actions quick-actions-2">
                    <a class="quick-action" href="<?= e(url('admin/restaurant/new')) ?>"><span class="quick-action-icon"><i class="bi bi-plus-lg" aria-hidden="true"></i></span><div><b>افزودن رستوران جدید</b><small>ثبت اطلاعات و ساخت منو</small></div><span>←</span></a>
                    <a class="quick-action" href="<?= e(url('admin/orders')) ?>"><span class="quick-action-icon"><i class="bi bi-inbox" aria-hidden="true"></i></span><div><b>بررسی درخواست‌ها</b><small><?= fa_num($stats['new_orders']) ?> درخواست جدید</small></div><span>←</span></a>
                    <a class="quick-action" href="<?= e(url('admin/featured')) ?>"><span class="quick-action-icon"><i class="bi bi-star" aria-hidden="true"></i></span><div><b>رستوران‌های برتر</b><small>نمایش در صفحه اصلی</small></div><span>←</span></a>
                    <a class="quick-action" href="<?= e(url('admin/locations')) ?>"><span class="quick-action-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span><div><b>استان‌ها و شهرها</b><small>مدیریت موقعیت‌ها</small></div><span>←</span></a>
                    <a class="quick-action" href="<?= e(url('admin/templates')) ?>"><span class="quick-action-icon"><i class="bi bi-layout-text-window" aria-hidden="true"></i></span><div><b>مدیریت قالب‌ها</b><small>فعال و غیرفعال کردن قالب‌ها</small></div><span>←</span></a>
                    <a class="quick-action" href="<?= e(url('admin/responsive')) ?>"><span class="quick-action-icon"><i class="bi bi-phone" aria-hidden="true"></i></span><div><b>بررسی ریسپانسیو</b><small>تست موبایل، تبلت و دسکتاپ</small></div><span>←</span></a>
                </div>
            </div>
        </section>

        <section class="panel-card">
            <div class="panel-card-head">
                <div><h2>آخرین رستوران‌ها</h2><p>رستوران‌هایی که به‌تازگی اضافه شده‌اند</p></div>
                <a class="btn btn-outline btn-sm" href="<?= e(url('admin/restaurants')) ?>">همه رستوران‌ها ←</a>
            </div>
            <?php if ($recentRestaurants): ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>رستوران</th><th>شهر</th><th>قالب</th><th>وضعیت</th><th>عملیات</th></tr></thead>
                        <tbody>
                        <?php foreach ($recentRestaurants as $r): $logo = image_url($r['logo']); ?>
                            <tr>
                                <td>
                                    <div class="table-main">
                                        <span class="table-thumb"><?php if ($logo): ?><img src="<?= e($logo) ?>" alt=""><?php else: ?><i class="bi bi-shop" aria-hidden="true"></i><?php endif; ?></span>
                                        <div class="table-title"><b><?= e($r['name']) ?></b><small><?= e($r['cuisine']) ?></small></div>
                                    </div>
                                </td>
                                <td><?= e($r['city_name'] ?: '—') ?></td>
                                <td><span class="badge badge-info"><?= e($r['template_slug']) ?></span></td>
                                <td><?= (int) $r['is_active'] === 1 ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-muted">غیرفعال</span>' ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="table-action" href="<?= e(url('admin/restaurant/' . (int) $r['id'] . '/edit')) ?>" title="ویرایش" aria-label="ویرایش"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                        <a class="table-action" href="<?= e(url('admin/restaurant/' . (int) $r['id'] . '/menu')) ?>" title="مدیریت منو" aria-label="مدیریت منو"><i class="bi bi-journal-text" aria-hidden="true"></i></a>
                                        <?php if ($r['menu_slug']): ?><a class="table-action" href="<?= e(url('menu/' . rawurlencode($r['menu_slug']) . '?preview=1')) ?>" target="_blank" rel="noopener" title="پیش‌نمایش" aria-label="پیش‌نمایش"><i class="bi bi-eye" aria-hidden="true"></i></a><?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="panel-empty"><div class="panel-empty-emoji"><i class="bi bi-shop" aria-hidden="true"></i></div><h3>هنوز رستورانی اضافه نشده</h3><p>اولین رستوران را اضافه کنید تا منوی دیجیتالش را بسازید.</p><a class="btn btn-primary btn-sm" href="<?= e(url('admin/restaurant/new')) ?>">افزودن رستوران</a></div>
            <?php endif; ?>
        </section>

        <section class="panel-card">
            <div class="panel-card-head">
                <div><h2>آخرین درخواست‌های سفارش</h2><p>درخواست‌هایی که از فرم سایت ثبت شده‌اند</p></div>
                <a class="btn btn-outline btn-sm" href="<?= e(url('admin/orders')) ?>">همه درخواست‌ها ←</a>
            </div>
            <?php if ($recentOrders): ?>
                <div class="recent-list">
                    <?php foreach ($recentOrders as $o): ?>
                        <div class="recent-item">
                            <span class="recent-thumb"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                            <div><b><?= e($o['restaurant_name']) ?></b><small><?= e($o['contact_name']) ?> · <?= e($o['city_name'] ?: '—') ?> · <?= fa_num(date('Y/m/d', strtotime($o['created_at']))) ?></small></div>
                            <span class="badge <?= $o['status'] === 'new' ? 'badge-warning' : ($o['status'] === 'contacted' ? 'badge-info' : 'badge-success') ?>"><?= $o['status'] === 'new' ? 'جدید' : ($o['status'] === 'contacted' ? 'در حال پیگیری' : 'انجام‌شده') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="panel-empty"><div class="panel-empty-emoji"><i class="bi bi-inbox" aria-hidden="true"></i></div><h3>درخواستی ثبت نشده</h3><p>درخواست‌های فرم سفارش در این بخش نمایش داده می‌شوند.</p></div>
            <?php endif; ?>
        </section>
    </div>

    <div class="dash-stack">
        <section class="panel-card">
            <div class="panel-card-head"><div><h2>وضعیت سامانه</h2><p>خلاصه اطلاعات</p></div></div>
            <div class="panel-card-body">
                <div class="quick-actions">
                    <div class="quick-action"><span class="quick-action-icon"><i class="bi bi-layout-text-window" aria-hidden="true"></i></span><div><b>قالب‌های ثبت‌شده</b><small><?= fa_num(count(templates_all(false, true))) ?> قالب فعال</small></div></div>
                    <div class="quick-action"><span class="quick-action-icon"><i class="bi bi-buildings" aria-hidden="true"></i></span><div><b>شهرهای ثبت‌شده</b><small><?= fa_num((int) q_val('SELECT COUNT(*) FROM cities')) ?> شهر در <?= fa_num((int) q_val('SELECT COUNT(*) FROM provinces')) ?> استان</small></div></div>
                    <div class="quick-action"><span class="quick-action-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span><div><b>حساب‌های مدیریتی</b><small><?= fa_num((int) q_val('SELECT COUNT(*) FROM admins')) ?> حساب فعال</small></div></div>
                </div>
            </div>
        </section>
        <section class="panel-card">
            <div class="panel-card-head"><div><h2>مشاهده سایت</h2><p>صفحات عمومی</p></div></div>
            <div class="panel-card-body">
                <div class="quick-actions">
                    <a class="quick-action" href="<?= e(url()) ?>" target="_blank" rel="noopener"><span class="quick-action-icon"><i class="bi bi-globe2" aria-hidden="true"></i></span><div><b>صفحه اصلی سایت</b><small>نمای بازدیدکنندگان</small></div><span>↗</span></a>
                    <a class="quick-action" href="<?= e(url('templates')) ?>" target="_blank" rel="noopener"><span class="quick-action-icon"><i class="bi bi-palette" aria-hidden="true"></i></span><div><b>گالری قالب‌ها</b><small>مشاهده قالب‌های فعال</small></div><span>↗</span></a>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../panel_footer.php'; ?>
