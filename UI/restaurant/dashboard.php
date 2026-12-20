<?php
$admin = require_restaurant();
$rid = (int) $admin['restaurant_id'];
$restaurant = q_one(
    'SELECT r.*, c.name AS city_name, p.name AS province_name FROM restaurants r
     LEFT JOIN cities c ON c.id = r.city_id LEFT JOIN provinces p ON p.id = r.province_id WHERE r.id = ?',
    [$rid]
);
if (!$restaurant) {
    flash('error', 'رستوران متصل به حساب شما پیدا نشد.');
    redirect('/logout');
}
$menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$rid]);
if (!$menu) {
    $slug = unique_slug('menus', $restaurant['slug']);
    q('INSERT INTO menus (restaurant_id, title, slug, is_active) VALUES (?, ?, ?, 1)', [$rid, 'منوی اصلی', $slug]);
    $menu = q_one('SELECT * FROM menus WHERE restaurant_id = ?', [$rid]);
}
$menuId = (int) $menu['id'];
$catCount = (int) q_val('SELECT COUNT(*) FROM categories WHERE menu_id = ?', [$menuId]);
$productCount = (int) q_val('SELECT COUNT(*) FROM products WHERE menu_id = ?', [$menuId]);
$activeProductCount = (int) q_val('SELECT COUNT(*) FROM products WHERE menu_id = ? AND is_active = 1', [$menuId]);
$featuredProductCount = (int) q_val('SELECT COUNT(*) FROM products WHERE menu_id = ? AND is_featured = 1', [$menuId]);
$recentProducts = q_all(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.menu_id = ? ORDER BY p.updated_at DESC, p.id DESC LIMIT 5',
    [$menuId]
);
$tpl = template_get($restaurant['template_slug'], false) ?: template_read_meta($restaurant['template_slug']);

// درصد تکمیل پروفایل
$checks = [
    ['label' => 'لوگوی رستوران ثبت شده', 'done' => !empty($restaurant['logo']), 'weight' => 15],
    ['label' => 'توضیحات معرفی نوشته شده', 'done' => trim((string) $restaurant['description']) !== '', 'weight' => 15],
    ['label' => 'آدرس کامل ثبت شده', 'done' => trim((string) $restaurant['address']) !== '', 'weight' => 10],
    ['label' => 'ساعات فعالیت مشخص شده', 'done' => trim((string) $restaurant['working_hours']) !== '', 'weight' => 10],
    ['label' => 'آیدی اینستاگرام ثبت شده', 'done' => trim((string) $restaurant['instagram']) !== '', 'weight' => 10],
    ['label' => 'حداقل یک محصول فعال در منو هست', 'done' => $activeProductCount > 0, 'weight' => 40],
];
$percent = 0;
foreach ($checks as $c) { if ($c['done']) { $percent += $c['weight']; } }
$previewUrl = url('menu/' . rawurlencode($menu['slug']) . '?preview=1');
$profileUrl = url('r/' . rawurlencode($restaurant['slug']));

$panelRole = 'restaurant';
$panelActive = 'dashboard';
$panelTitle = 'داشبورد رستوران';
$panelSubtitle = 'مدیریت منوی دیجیتال ' . $restaurant['name'];
require __DIR__ . '/../panel_header.php';
?>
<div class="dash-welcome">
    <span>سلام، <?= e($admin['username']) ?> <i class="bi bi-emoji-smile" aria-hidden="true"></i></span>
    <h2><?= e($restaurant['name']) ?> اینجاست!</h2>
    <p>منوی دیجیتال شما با قالب «<?= e($tpl['name']) ?>» فعال است. محصولات، قیمت‌ها و اطلاعات رستوران را از همین پنل به‌روز نگه دارید.</p>
    <div class="btn-row">
        <a class="btn btn-yellow" href="<?= e(url('panel/product/new')) ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> افزودن غذای جدید</a>
        <a class="btn btn-outline" href="<?= e(url('panel/menu')) ?>">مدیریت منو</a>
        <a class="btn btn-outline" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener">پیش‌نمایش منو ↗</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card stat-card-violet">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span><span class="stat-label">دسته‌بندی‌ها</span></div>
        <div class="stat-value"><?= fa_num($catCount) ?></div>
        <div class="stat-sub">دسته در منوی شما</div>
    </div>
    <div class="stat-card stat-card-yellow">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><span class="stat-label">محصولات</span></div>
        <div class="stat-value"><?= fa_num($productCount) ?></div>
        <div class="stat-sub"><?= fa_num($activeProductCount) ?> محصول فعال</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-star-fill" aria-hidden="true"></i></span><span class="stat-label">محصولات ویژه</span></div>
        <div class="stat-value"><?= fa_num($featuredProductCount) ?></div>
        <div class="stat-sub">با برچسب ویژه در منو</div>
    </div>
    <div class="stat-card stat-card-ink">
        <div class="stat-card-top"><span class="stat-icon"><i class="bi bi-bar-chart" aria-hidden="true"></i></span><span class="stat-label">تکمیل پروفایل</span></div>
        <div class="stat-value"><?= fa_num($percent) ?><small style="font-size:12px">٪</small></div>
        <div class="stat-sub"><?= $percent === 100 ? 'پروفایل کامل است <i class="bi bi-check-circle-fill" aria-hidden="true"></i>' : 'چند مورد باقی مانده' ?></div>
    </div>
</div>

<div class="dash-grid">
    <div class="dash-stack">
        <section class="panel-card">
            <div class="panel-card-head"><div><h2>دسترسی سریع</h2><p>کارهای پرتکرار شما</p></div></div>
            <div class="panel-card-body">
                <div class="quick-actions quick-actions-2">
                    <a class="quick-action" href="<?= e(url('panel/product/new')) ?>"><span class="quick-action-icon"><i class="bi bi-plus-lg" aria-hidden="true"></i></span><div><b>افزودن غذای جدید</b><small>ثبت سریع محصول در منو</small></div><span>←</span></a>
                    <a class="quick-action" href="<?= e(url('panel/menu')) ?>"><span class="quick-action-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span><div><b>مدیریت منو</b><small>دسته‌بندی و محصولات</small></div><span>←</span></a>
                    <a class="quick-action" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener"><span class="quick-action-icon"><i class="bi bi-eye" aria-hidden="true"></i></span><div><b>پیش‌نمایش منوی دیجیتال</b><small>همان چیزی که مشتری می‌بیند</small></div><span>↗</span></a>
                    <a class="quick-action" href="<?= e(url('panel/info')) ?>"><span class="quick-action-icon"><i class="bi bi-shop-window" aria-hidden="true"></i></span><div><b>اطلاعات رستوران</b><small>آدرس، تلفن، لوگو و معرفی</small></div><span>←</span></a>
                </div>
            </div>
        </section>

        <section class="panel-card">
            <div class="panel-card-head">
                <div><h2>آخرین محصولات منو</h2><p>محصولاتی که اخیراً اضافه یا ویرایش شده‌اند</p></div>
                <a class="btn btn-outline btn-sm" href="<?= e(url('panel/menu')) ?>">همه محصولات ←</a>
            </div>
            <?php if ($recentProducts): ?>
                <div class="recent-list">
                    <?php foreach ($recentProducts as $p): $img = image_url($p['image']); ?>
                        <div class="recent-item">
                            <span class="recent-thumb"><?php if ($img): ?><img src="<?= e($img) ?>" alt=""><?php else: ?><i class="bi bi-egg-fried" aria-hidden="true"></i><?php endif; ?></span>
                            <div>
                                <b><?= e($p['name']) ?> <?php if ((int) $p['is_featured'] === 1): ?><span class="badge badge-yellow">ویژه</span><?php endif; ?></b>
                                <small><?= e($p['category_name']) ?> · <?= price_fa($p['price']) ?> تومان</small>
                            </div>
                            <span class="status-pill <?= (int) $p['is_active'] === 1 ? 'on' : 'off' ?>"><span class="status-dot"></span><?= (int) $p['is_active'] === 1 ? 'فعال' : 'غیرفعال' ?></span>
                            <a class="table-action" href="<?= e(url('panel/product/' . (int) $p['id'] . '/edit')) ?>" title="ویرایش محصول" aria-label="ویرایش محصول"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="panel-empty">
                    <div class="panel-empty-emoji"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
                    <h3>منوی شما هنوز محصولی ندارد</h3>
                    <p>از بخش مدیریت منو، دسته‌بندی بسازید و اولین محصول را اضافه کنید.</p>
                    <a class="btn btn-primary btn-sm" href="<?= e(url('panel/menu')) ?>">رفتن به مدیریت منو</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel-card">
            <div class="panel-card-head">
                <div><h2>تکمیل پروفایل رستوران</h2><p>هرچه پروفایل کامل‌تر باشد، مشتری‌ها بهتر با شما آشنا می‌شوند.</p></div>
                <a class="btn btn-outline btn-sm" href="<?= e(url('panel/info')) ?>">تکمیل اطلاعات ←</a>
            </div>
            <div class="panel-card-body">
                <div class="progress"><div class="progress-bar" style="width:<?= (int) $percent ?>%"></div></div>
                <div class="checklist">
                    <?php foreach ($checks as $c): ?>
                        <div class="checklist-row <?= $c['done'] ? 'is-done' : 'is-todo' ?>">
                            <span class="checklist-icon"><?= $c['done'] ? '<i class="bi bi-check-lg" aria-hidden="true"></i>' : '<i class="bi bi-dash" aria-hidden="true"></i>' ?></span>
                            <b><?= e($c['label']) ?></b>
                            <span class="badge <?= $c['done'] ? 'badge-success' : 'badge-muted' ?>"><?= $c['done'] ? 'انجام شد' : 'باقی‌مانده' ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>

    <div class="dash-stack">
        <section class="panel-card">
            <div class="panel-card-head"><div><h2>لینک‌های منو</h2><p>برای درج در اینستاگرام و شبکه‌های اجتماعی</p></div></div>
            <div class="panel-card-body">
                <div class="quick-actions">
                    <div class="quick-action"><span class="quick-action-icon"><i class="bi bi-link-45deg" aria-hidden="true"></i></span><div><b>لینک منوی دیجیتال</b><small dir="ltr" style="word-break:break-all"><?= e($previewUrl) ?></small></div></div>
                    <div class="quick-action"><span class="quick-action-icon"><i class="bi bi-person" aria-hidden="true"></i></span><div><b>لینک صفحه رستوران</b><small dir="ltr" style="word-break:break-all"><?= e($profileUrl) ?></small></div><a class="table-action" href="<?= e($profileUrl) ?>" target="_blank" rel="noopener" title="مشاهده صفحه عمومی" aria-label="مشاهده صفحه عمومی"><i class="bi bi-box-arrow-up-left" aria-hidden="true"></i></a></div>
                </div>
                <p class="form-note" style="margin-top:10px">لینک منو را می‌توانید در بیو اینستاگرام، واتساپ یا کارت ویزیت دیجیتال قرار دهید.</p>
            </div>
        </section>
        <section class="panel-card">
            <div class="panel-card-head"><div><h2>خلاصه رستوران</h2><p>وضعیت فعلی منوی شما</p></div></div>
            <div class="panel-card-body">
                <div class="quick-actions">
                    <div class="quick-action"><span class="quick-action-icon"><i class="bi bi-layout-text-window" aria-hidden="true"></i></span><div><b>قالب فعلی</b><small><?= e($tpl['name']) ?></small></div></div>
                    <div class="quick-action"><span class="quick-action-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span><div><b>شهر</b><small><?= e(($restaurant['city_name'] ?: '—') . ($restaurant['province_name'] ? '، ' . $restaurant['province_name'] : '')) ?></small></div></div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../panel_footer.php'; ?>
