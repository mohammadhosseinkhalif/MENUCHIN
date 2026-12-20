<?php
require_super();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $action = post_str('action', 30);
    $returnProvince = (int) post_str('return_province', 10);
    $provinceBack = $returnProvince > 0 ? 'admin/locations?province=' . $returnProvince : 'admin/locations';

    if ($action === 'add_province') {
        $name = post_str('name', 100);
        $len = mb_strlen($name, 'UTF-8');
        if ($len < 2 || $len > 100) {
            flash('error', 'نام استان باید بین ۲ تا ۱۰۰ کاراکتر باشد.');
        } elseif (q_one('SELECT id FROM provinces WHERE name = ?', [$name])) {
            flash('error', 'این استان قبلاً ثبت شده است.');
        } else {
            $base = slugify($name, 'province');
            $slug = $base;
            $i = 2;
            while (q_val('SELECT COUNT(*) FROM provinces WHERE slug = ?', [$slug]) > 0) {
                $slug = $base . '-' . $i;
                $i++;
            }
            q('INSERT INTO provinces (name, slug) VALUES (?, ?)', [$name, $slug]);
            flash('success', 'استان «' . $name . '» اضافه شد.');
        }
        redirect('admin/locations');
    }

    if ($action === 'delete_province') {
        $pid = (int) post_str('province_id', 10);
        $province = q_one('SELECT id, name FROM provinces WHERE id = ?', [$pid]);
        if (!$province) {
            flash('error', 'استان مورد نظر پیدا نشد.');
        } else {
            q('DELETE FROM provinces WHERE id = ?', [$pid]);
            flash('success', 'استان «' . $province['name'] . '» و شهرهای آن حذف شد. رستوران‌های این مناطق بدون شهر و استان باقی می‌مانند.');
        }
        redirect('admin/locations');
    }

    if ($action === 'add_city') {
        $pid = (int) post_str('province_id', 10);
        $name = post_str('name', 100);
        $len = mb_strlen($name, 'UTF-8');
        $province = q_one('SELECT id, name FROM provinces WHERE id = ?', [$pid]);
        if (!$province) {
            flash('error', 'استان را انتخاب کنید.');
        } elseif ($len < 2 || $len > 100) {
            flash('error', 'نام شهر باید بین ۲ تا ۱۰۰ کاراکتر باشد.');
        } elseif (q_one('SELECT id FROM cities WHERE province_id = ? AND name = ?', [$pid, $name])) {
            flash('error', 'این شهر قبلاً در استان «' . $province['name'] . '» ثبت شده است.');
        } else {
            q('INSERT INTO cities (province_id, name) VALUES (?, ?)', [$pid, $name]);
            flash('success', 'شهر «' . $name . '» به استان «' . $province['name'] . '» اضافه شد.');
        }
        redirect('admin/locations?province=' . $pid);
    }

    if ($action === 'delete_city') {
        $cid = (int) post_str('city_id', 10);
        $city = q_one('SELECT id, name, province_id FROM cities WHERE id = ?', [$cid]);
        if (!$city) {
            flash('error', 'شهر مورد نظر پیدا نشد.');
        } else {
            q('DELETE FROM cities WHERE id = ?', [$cid]);
            flash('success', 'شهر «' . $city['name'] . '» حذف شد. رستوران‌های این شهر بدون شهر باقی می‌مانند.');
            redirect('admin/locations?province=' . (int) $city['province_id']);
        }
        redirect('admin/locations');
    }

    flash('error', 'عملیات نامعتبر است.');
    redirect('admin/locations');
}

$provinces = q_all(
    'SELECT p.*,
        (SELECT COUNT(*) FROM cities c WHERE c.province_id = p.id) AS city_count,
        (SELECT COUNT(*) FROM restaurants r WHERE r.province_id = p.id) AS restaurant_count
     FROM provinces p ORDER BY p.name ASC'
);
$selectedProvince = get_int('province');
if ($selectedProvince > 0 && !q_val('SELECT COUNT(*) FROM provinces WHERE id = ?', [$selectedProvince])) {
    $selectedProvince = 0;
}
$citiesSql = 'SELECT c.*, p.name AS province_name,
        (SELECT COUNT(*) FROM restaurants r WHERE r.city_id = c.id) AS restaurant_count
    FROM cities c JOIN provinces p ON p.id = c.province_id';
$cityArgs = [];
if ($selectedProvince > 0) {
    $citiesSql .= ' WHERE c.province_id = ?';
    $cityArgs[] = $selectedProvince;
}
$citiesSql .= ' ORDER BY p.name ASC, c.name ASC';
$cities = q_all($citiesSql, $cityArgs);
$totalCities = (int) q_val('SELECT COUNT(*) FROM cities');
$totalProvinces = count($provinces);

$panelRole = 'super';
$panelActive = 'locations';
$panelTitle = 'استان‌ها و شهرها';
$panelSubtitle = 'مدیریت موقعیت‌های مکانی برای رستوران‌ها و فرم سفارش';
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= fa_num($totalProvinces) ?> استان و <?= fa_num($totalCities) ?> شهر</h2>
        <p>این موقعیت‌ها در فرم سفارش، فیلترهای جست‌وجو و اطلاعات رستوران‌ها استفاده می‌شوند.</p>
    </div>
</div>

<div class="alert alert-info" style="margin-bottom:14px">حذف یک استان، همه شهرهای آن را هم حذف می‌کند و رستوران‌های آن منطقه بدون استان و شهر می‌شوند. پیش از حذف مطمئن شوید رستورانی به آن وابسته نیست.</div>

<div class="locations-grid">
    <section class="panel-card">
        <div class="panel-card-head"><div><h2>استان‌ها</h2><p>افزودن یا حذف استان</p></div></div>
        <div class="panel-card-body">
            <form class="location-form" method="post" action="<?= e(url('admin/locations')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_province">
                <div class="field">
                    <label for="province_name">نام استان جدید</label>
                    <input type="text" id="province_name" name="name" maxlength="100" required placeholder="مثلاً البرز">
                </div>
                <button class="btn btn-primary" type="submit">+ افزودن استان</button>
            </form>
            <div class="location-list">
                <?php foreach ($provinces as $p): ?>
                    <div class="location-row">
                        <div class="location-row-info">
                            <b><?= e($p['name']) ?></b>
                            <small><?= fa_num((int) $p['city_count']) ?> شهر · <?= fa_num((int) $p['restaurant_count']) ?> رستوران</small>
                        </div>
                        <div class="location-row-actions">
                            <a class="icon-btn" href="<?= e(url('admin/locations?province=' . (int) $p['id'])) ?>" title="نمایش شهرهای این استان"><i class="bi bi-buildings" aria-hidden="true"></i></a>
                            <form method="post" action="<?= e(url('admin/locations')) ?>" data-confirm="استان «<?= e($p['name']) ?>» و همه شهرهای آن حذف می‌شوند. مطمئن هستید؟">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_province">
                                <input type="hidden" name="province_id" value="<?= (int) $p['id'] ?>">
                                <button class="icon-btn danger" type="submit" title="حذف استان"><i class="bi bi-trash" aria-hidden="true"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$provinces): ?><div class="panel-empty" style="padding:18px 6px"><p style="margin:0">هنوز استانی ثبت نشده است.</p></div><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="panel-card">
        <div class="panel-card-head"><div><h2>شهرها</h2><p>افزودن یا حذف شهر در هر استان</p></div></div>
        <div class="panel-card-body">
            <?php if ($provinces): ?>
                <form class="location-form" method="post" action="<?= e(url('admin/locations')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add_city">
                    <input type="hidden" name="return_province" value="<?= (int) $selectedProvince ?>">
                    <div class="field">
                        <label for="city_province">استان</label>
                        <select id="city_province" name="province_id" required>
                            <option value="">انتخاب استان</option>
                            <?php foreach ($provinces as $p): ?><option value="<?= (int) $p['id'] ?>" <?= $selectedProvince === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="city_name">نام شهر جدید</label>
                        <input type="text" id="city_name" name="name" maxlength="100" required placeholder="مثلاً کرج">
                    </div>
                    <button class="btn btn-primary" type="submit">+ افزودن شهر</button>
                </form>
                <form method="get" action="<?= e(url('admin/locations')) ?>" class="location-form">
                    <div class="field">
                        <label for="filter_province">نمایش شهرهای استان</label>
                        <select id="filter_province" name="province" onchange="this.form.submit()">
                            <option value="0">همه استان‌ها <?= fa_num($totalCities) ?> شهر</option>
                            <?php foreach ($provinces as $p): ?><option value="<?= (int) $p['id'] ?>" <?= $selectedProvince === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?> <?= fa_num((int) $p['city_count']) ?> شهر</option><?php endforeach; ?>
                        </select>
                    </div>
                    <noscript><button class="btn btn-outline" type="submit">اعمال فیلتر</button></noscript>
                </form>
            <?php endif; ?>
            <div class="location-list">
                <?php if ($cities): ?>
                    <?php foreach ($cities as $c): ?>
                        <div class="location-row">
                            <div class="location-row-info">
                                <b><?= e($c['name']) ?></b>
                                <small><?= e($c['province_name']) ?> · <?= fa_num((int) $c['restaurant_count']) ?> رستوران</small>
                            </div>
                            <div class="location-row-actions">
                                <form method="post" action="<?= e(url('admin/locations')) ?>" data-confirm="شهر «<?= e($c['name']) ?>» حذف شود؟ رستوران‌های این شهر بدون شهر باقی می‌مانند.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_city">
                                    <input type="hidden" name="city_id" value="<?= (int) $c['id'] ?>">
                                    <button class="icon-btn danger" type="submit" title="حذف شهر"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="panel-empty" style="padding:18px 6px"><p style="margin:0"><?= $selectedProvince > 0 ? 'این استان هنوز شهری ندارد. اولین شهر را از فرم بالا اضافه کنید.' : 'هنوز شهری ثبت نشده است.' ?></p></div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../panel_footer.php'; ?>
