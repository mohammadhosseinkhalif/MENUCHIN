<?php
/**
 * مدیریت مشترک منو (دسته‌بندی‌ها و محصولات) برای مدیر اصلی و مدیر رستوران
 * متغیرهای موردنیاز: $restaurant, $menu, $panelRole, $menuPagePath, $productBasePath, $backUrl, $previewUrl
 */
$menuPageUrl = url($menuPagePath);
$productBaseUrl = url($productBasePath);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $action = post_str('action', 30);
    $menuId = (int) $menu['id'];

    if ($action === 'category_save') {
        $catId = (int) post_str('category_id', 10);
        $name = post_str('name', 120);
        $desc = post_str('description', 500);
        $sort = (int) en_digits(post_str('sort_order', 10));
        if (mb_strlen($name, 'UTF-8') < 1 || mb_strlen($name, 'UTF-8') > 120) {
            flash('error', 'نام دسته‌بندی باید بین ۱ تا ۱۲۰ کاراکتر باشد.');
        } elseif (mb_strlen($desc, 'UTF-8') > 500) {
            flash('error', 'توضیح دسته‌بندی نباید بیشتر از ۵۰۰ کاراکتر باشد.');
        } else {
            if ($catId > 0) {
                $cat = q_one('SELECT id FROM categories WHERE id = ? AND menu_id = ?', [$catId, $menuId]);
                if (!$cat) {
                    flash('error', 'دسته‌بندی مورد نظر پیدا نشد.');
                } else {
                    q('UPDATE categories SET name = ?, description = ?, sort_order = ? WHERE id = ? AND menu_id = ?', [$name, $desc, $sort, $catId, $menuId]);
                    flash('success', 'دسته‌بندی «' . $name . '» به‌روزرسانی شد.');
                }
            } else {
                q('INSERT INTO categories (menu_id, name, description, sort_order) VALUES (?, ?, ?, ?)', [$menuId, $name, $desc, $sort]);
                flash('success', 'دسته‌بندی «' . $name . '» اضافه شد. حالا می‌توانید محصولات را در آن قرار دهید.');
            }
        }
        redirect($menuPagePath);
    }

    if ($action === 'category_delete') {
        $catId = (int) post_str('category_id', 10);
        $cat = q_one('SELECT id, name FROM categories WHERE id = ? AND menu_id = ?', [$catId, $menuId]);
        if (!$cat) {
            flash('error', 'دسته‌بندی مورد نظر پیدا نشد.');
        } else {
            // حذف تصاویر محصولات این دسته از روی سرور
            $images = q_all('SELECT image FROM products WHERE category_id = ? AND menu_id = ?', [$catId, $menuId]);
            foreach ($images as $img) { delete_upload($img['image']); }
            q('DELETE FROM categories WHERE id = ? AND menu_id = ?', [$catId, $menuId]);
            flash('success', 'دسته‌بندی «' . $cat['name'] . '» و محصولات آن حذف شد.');
        }
        redirect($menuPagePath);
    }

    if ($action === 'product_delete') {
        $pid = (int) post_str('product_id', 10);
        $product = q_one('SELECT id, name, image FROM products WHERE id = ? AND menu_id = ?', [$pid, $menuId]);
        if (!$product) {
            flash('error', 'محصول مورد نظر پیدا نشد.');
        } else {
            q('DELETE FROM products WHERE id = ? AND menu_id = ?', [$pid, $menuId]);
            delete_upload($product['image']);
            flash('success', 'محصول «' . $product['name'] . '» حذف شد.');
        }
        redirect($menuPagePath);
    }

    if ($action === 'product_toggle') {
        $pid = (int) post_str('product_id', 10);
        $product = q_one('SELECT id, name, is_active FROM products WHERE id = ? AND menu_id = ?', [$pid, $menuId]);
        if (!$product) {
            flash('error', 'محصول مورد نظر پیدا نشد.');
        } else {
            $newState = (int) $product['is_active'] === 1 ? 0 : 1;
            q('UPDATE products SET is_active = ? WHERE id = ? AND menu_id = ?', [$newState, $pid, $menuId]);
            flash('success', 'وضعیت نمایش «' . $product['name'] . '» ' . ($newState ? 'فعال' : 'غیرفعال') . ' شد.');
        }
        redirect($menuPagePath);
    }

    redirect($menuPagePath);
}

$menuId = (int) $menu['id'];
$categories = q_all(
    'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
     FROM categories c WHERE c.menu_id = ? ORDER BY c.sort_order ASC, c.id ASC',
    [$menuId]
);
$productsRaw = q_all(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.menu_id = ? ORDER BY c.sort_order ASC, c.id ASC, p.sort_order ASC, p.id ASC',
    [$menuId]
);
$productsByCat = [];
$activeCount = 0;
foreach ($productsRaw as $p) {
    $productsByCat[(int) $p['category_id']][] = $p;
    if ((int) $p['is_active'] === 1) { $activeCount++; }
}
$editCatId = get_int('edit_cat');
$editCat = null;
if ($editCatId > 0) {
    foreach ($categories as $c) {
        if ((int) $c['id'] === $editCatId) { $editCat = $c; break; }
    }
}
$nextSort = 1;
foreach ($categories as $c) { $nextSort = max($nextSort, (int) $c['sort_order'] + 1); }
if ($editCat) { $nextSort = max(1, (int) $editCat['sort_order']); }
$firstCategory = $categories[0] ?? null;
$newProductUrl = $productBaseUrl . '/new' . ($editCat ? '?category=' . (int) $editCat['id'] : ($firstCategory ? '?category=' . (int) $firstCategory['id'] : ''));
$previewMenuUrl = url('menu/' . rawurlencode($menu['slug']) . '?preview=1');

require __DIR__ . '/panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= e($restaurant['name']) ?> <span class="badge badge-info"><?= e($menu['title']) ?></span></h2>
        <p>دسته‌بندی‌ها را مدیریت کنید و محصولات هر دسته را اضافه، ویرایش یا غیرفعال کنید.</p>
    </div>
    <div class="menu-toolbar-actions">
        <?php if ($panelRole === 'super'): ?>
            <a class="btn btn-outline" href="<?= e(url('admin/restaurant/' . (int) $restaurant['id'] . '/edit')) ?>"><i class="bi bi-pencil" aria-hidden="true"></i> ویرایش رستوران و قالب</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="<?= e($previewMenuUrl) ?>" target="_blank" rel="noopener"><i class="bi bi-eye" aria-hidden="true"></i> پیش‌نمایش منو</a>
        <a class="btn btn-primary" href="<?= e($newProductUrl) ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> افزودن محصول</a>
    </div>
</div>

<div class="menu-stats">
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span><div><b><?= fa_num(count($categories)) ?></b><span>دسته‌بندی</span></div></div>
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></span><div><b><?= fa_num(count($productsRaw)) ?></b><span>محصول</span></div></div>
    <div class="menu-stat"><span class="menu-stat-icon"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></span><div><b><?= fa_num($activeCount) ?></b><span>محصول فعال (قابل نمایش)</span></div></div>
</div>

<div class="menu-layout">
    <aside class="panel-card category-panel" id="cats">
        <div class="panel-card-head">
            <div><h2>دسته‌بندی‌ها</h2><p>ساخت و ویرایش دسته‌ها</p></div>
        </div>
        <div class="panel-card-body">
            <details class="cat-create"<?= $editCat ? ' open' : '' ?>>
                <summary><i class="bi bi-plus-lg" aria-hidden="true"></i> <?= $editCat ? 'ویرایش دسته‌بندی' : 'افزودن دسته‌بندی جدید' ?></summary>
                <div class="cat-create-body">
                    <form class="category-form" method="post" action="<?= e($menuPageUrl) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="category_save">
                        <input type="hidden" name="category_id" value="<?= $editCat ? (int) $editCat['id'] : '' ?>">
                        <div class="field">
                            <label for="cat_name">نام دسته‌بندی <i>*</i></label>
                            <input type="text" id="cat_name" name="name" value="<?= e($editCat['name'] ?? '') ?>" maxlength="120" required placeholder="مثلاً پیش‌غذا، نوشیدنی، دسر">
                        </div>
                        <div class="field">
                            <label for="cat_desc">توضیح کوتاه (اختیاری)</label>
                            <input type="text" id="cat_desc" name="description" value="<?= e($editCat['description'] ?? '') ?>" maxlength="500" placeholder="یک جمله کوتاه درباره این دسته">
                        </div>
                        <div class="field">
                            <label for="cat_sort">ترتیب نمایش</label>
                            <input type="number" id="cat_sort" name="sort_order" value="<?= e((string) $nextSort) ?>" min="0" max="999">
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit"><?= $editCat ? 'ذخیره تغییرات دسته' : '+ افزودن دسته‌بندی' ?></button>
                        <?php if ($editCat): ?><a class="btn btn-outline btn-sm" href="<?= e($menuPageUrl) ?>#cats">لغو ویرایش</a><?php endif; ?>
                    </form>
                </div>
            </details>

            <div class="category-list">
                <?php if ($categories): ?>
                    <?php foreach ($categories as $c): ?>
                        <div class="category-item<?= $editCat && (int) $editCat['id'] === (int) $c['id'] ? ' is-editing' : '' ?>">
                            <div class="category-item-info">
                                <b><?= e($c['name']) ?></b>
                                <small><?= fa_num((int) $c['product_count']) ?> محصول · ترتیب <?= fa_num((int) $c['sort_order']) ?></small>
                            </div>
                            <div class="category-actions">
                                <a class="icon-btn" href="<?= e($menuPageUrl) ?>?edit_cat=<?= (int) $c['id'] ?>#cats" title="ویرایش دسته" aria-label="ویرایش دسته"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form method="post" action="<?= e($menuPageUrl) ?>" data-confirm="دسته‌بندی «<?= e($c['name']) ?>» و همه محصولات داخل آن حذف می‌شوند. مطمئن هستید؟" style="display:inline-flex;margin:0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="category_delete">
                                    <input type="hidden" name="category_id" value="<?= (int) $c['id'] ?>">
                                    <button class="icon-btn danger" type="submit" title="حذف دسته" aria-label="حذف دسته"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="panel-empty" style="padding:16px 6px"><div class="panel-empty-emoji" style="font-size:26px"><i class="bi bi-folder2-open" aria-hidden="true"></i></div><p style="margin:0">هنوز دسته‌بندی نساخته‌اید. اولین دسته را از فرم بالا اضافه کنید.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </aside>

    <div>
        <?php if (!$categories): ?>
            <section class="panel-card">
                <div class="panel-empty">
                    <div class="panel-empty-emoji"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
                    <h3>برای شروع، اول یک دسته‌بندی بسازید</h3>
                    <p>محصولات داخل دسته‌بندی‌ها قرار می‌گیرند. مثلاً «پیش‌غذا»، «غذای اصلی» و «نوشیدنی». بعد از ساخت دسته، دکمه «افزودن محصول» فعال می‌شود.</p>
                </div>
            </section>
        <?php else: ?>
            <div class="product-groups">
                <?php foreach ($categories as $c): $catProducts = $productsByCat[(int) $c['id']] ?? []; ?>
                    <section class="panel-card" id="category-<?= (int) $c['id'] ?>">
                        <div class="panel-card-head">
                            <div><h2><?= e($c['name']) ?> <span class="badge badge-muted"><?= fa_num(count($catProducts)) ?> محصول</span></h2><?php if (!empty($c['description'])): ?><p><?= e($c['description']) ?></p><?php endif; ?></div>
                            <a class="btn btn-ghost btn-sm" href="<?= e($productBaseUrl . '/new?category=' . (int) $c['id']) ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> محصول در این دسته</a>
                        </div>
                        <div class="panel-card-body">
                            <?php if (!$catProducts): ?>
                                <div class="product-empty"><span><i class="bi bi-egg-fried" aria-hidden="true"></i></span>هنوز محصولی در این دسته نیست. <a class="table-link" href="<?= e($productBaseUrl . '/new?category=' . (int) $c['id']) ?>">اولین محصول را اضافه کنید ←</a></div>
                            <?php else: ?>
                                <?php foreach ($catProducts as $p): $img = image_url($p['image']); ?>
                                    <div class="product-row">
                                        <span class="product-thumb"><?php if ($img): ?><img src="<?= e($img) ?>" alt=""><?php else: ?><i class="bi bi-egg-fried" aria-hidden="true"></i><?php endif; ?></span>
                                        <div class="product-info">
                                            <b><?= e($p['name']) ?> <?php if ((int) $p['is_featured'] === 1): ?><span class="badge badge-yellow">ویژه</span><?php endif; ?></b>
                                            <small><?= e(excerpt($p['description'] ?: ($p['ingredients'] ?: 'بدون توضیح'), 70)) ?></small>
                                        </div>
                                        <span class="product-price"><?= price_fa($p['price']) ?> <small>تومان</small></span>
                                        <span class="status-pill <?= (int) $p['is_active'] === 1 ? 'on' : 'off' ?>"><span class="status-dot"></span><?= (int) $p['is_active'] === 1 ? 'فعال' : 'غیرفعال' ?></span>
                                        <div class="product-row-actions">
                                            <form method="post" action="<?= e($menuPageUrl) ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="product_toggle">
                                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                                <button class="btn btn-outline btn-sm" type="submit"><?= (int) $p['is_active'] === 1 ? 'توقف نمایش' : 'فعال‌سازی' ?></button>
                                            </form>
                                            <a class="btn btn-ghost btn-sm" href="<?= e($productBaseUrl . '/' . (int) $p['id'] . '/edit') ?>"><i class="bi bi-pencil" aria-hidden="true"></i> ویرایش</a>
                                            <form method="post" action="<?= e($menuPageUrl) ?>" data-confirm="محصول «<?= e($p['name']) ?>» برای همیشه حذف می‌شود. مطمئن هستید؟">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="product_delete">
                                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                                <button class="btn btn-danger btn-sm" type="submit"><i class="bi bi-trash" aria-hidden="true"></i> حذف</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/panel_footer.php'; ?>
