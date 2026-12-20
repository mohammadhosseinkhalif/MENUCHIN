<?php
/** مدیریت قالب‌ها: فعال یا غیرفعال کردن هر قالب برای همه کاربران */
require_super();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $slug = strtolower(post_str('slug', 80));
    $meta = template_read_meta($slug);
    if (!$meta) {
        flash('error', 'قالب مورد نظر پیدا نشد.');
        redirect('/admin/templates');
    }
    // اطمینان از وجود رکورد قالب در دیتابیس
    sync_templates([$meta]);
    $current = (int) q_val('SELECT is_active FROM templates WHERE slug = ?', [$slug]);
    $newState = $current === 1 ? 0 : 1;
    q('UPDATE templates SET is_active = ? WHERE slug = ?', [$newState, $slug]);
    flash('success', 'قالب «' . $meta['name'] . '» ' . ($newState === 1 ? 'فعال شد و برای همه کاربران قابل نمایش است.' : 'غیرفعال شد و از گالری و انتخاب قالب حذف می‌شود.'));
    redirect('/admin/templates');
}

$allTemplates = templates_all(true, false);
$activeCount = 0;
$inactiveCount = 0;
foreach ($allTemplates as $tpl) {
    if ((int) ($tpl['is_active'] ?? 1) === 1) {
        $activeCount++;
    } else {
        $inactiveCount++;
    }
}
$catLabels = template_categories();

$panelRole = 'super';
$panelActive = 'templates';
$panelTitle = 'مدیریت قالب‌ها';
$panelSubtitle = 'فعال و غیرفعال کردن قالب‌های منوی دیجیتال برای کاربران';
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= fa_num(count($allTemplates)) ?> قالب ثبت‌شده</h2>
        <p>هر قالب غیرفعال از گالری عمومی، فرم سفارش و انتخاب قالب رستوران‌ها حذف می‌شود. رستوران‌هایی که از قبل این قالب را دارند همچنان نمایش داده می‌شوند.</p>
    </div>
    <div class="menu-toolbar-actions">
        <a class="btn btn-outline" href="<?= e(url('templates')) ?>" target="_blank" rel="noopener">مشاهده گالری عمومی ↗</a>
        <a class="btn btn-outline" href="<?= e(url('admin')) ?>">بازگشت به داشبورد</a>
    </div>
</div>

<div class="menu-stats">
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></span><div><b><?= fa_num($activeCount) ?></b><span>قالب فعال</span></div></div>
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-pause-circle" aria-hidden="true"></i></span><div><b><?= fa_num($inactiveCount) ?></b><span>قالب غیرفعال</span></div></div>
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-palette" aria-hidden="true"></i></span><div><b><?= fa_num(count($catLabels)) ?></b><span>سبک طراحی</span></div></div>
</div>

<div class="tpl-admin-grid">
    <?php foreach ($allTemplates as $tpl): $active = (int) ($tpl['is_active'] ?? 1) === 1; $colors = array_values(array_filter($tpl['colors'] ?? [], 'is_hex_color')); while (count($colors) < 3) { $colors[] = '#5b2be0'; } ?>
        <article class="tpl-admin-card<?= $active ? '' : ' is-off' ?>" style="--tc1:<?= e($colors[0]) ?>; --tc2:<?= e($colors[1]) ?>">
            <div class="tpl-admin-preview">
                <span class="gallery-cat"><?= e($catLabels[$tpl['category']] ?? 'قالب') ?></span>
                <div class="tpl-admin-phone">
                    <iframe src="<?= e($tpl['preview_url']) ?>" title="پیش‌نمایش قالب <?= e($tpl['name']) ?>" loading="lazy" tabindex="-1" scrolling="no"></iframe>
                </div>
            </div>
            <div class="tpl-admin-body">
                <div class="tpl-admin-title">
                    <h3><?= e($tpl['name']) ?> <small><?= e($tpl['name_en']) ?></small></h3>
                    <span class="badge <?= $active ? 'badge-success' : 'badge-muted' ?>"><?= $active ? 'فعال' : 'غیرفعال' ?></span>
                </div>
                <p><?= e($tpl['tagline']) ?></p>
                <small class="table-muted"><?= e($tpl['layout']) ?></small>
                <div class="tpl-admin-actions">
                    <form method="post" action="<?= e(url('admin/templates')) ?>" class="table-inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="slug" value="<?= e($tpl['slug']) ?>">
                        <button class="btn <?= $active ? 'btn-danger' : 'btn-primary' ?> btn-sm" type="submit"><?= $active ? 'غیرفعال کن' : 'فعال کن' ?></button>
                    </form>
                    <a class="btn btn-outline btn-sm" href="<?= e($tpl['preview_url']) ?>" target="_blank" rel="noopener">پیش‌نمایش تمام‌صفحه ↗</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../panel_footer.php'; ?>
