<?php
/**
 * فرم مشترک افزودن / ویرایش محصول
 * متغیرهای موردنیاز: $restaurant, $menu, $product (یا null), $pid, $panelRole, $menuPagePath, $productBasePath, $previewUrl
 */
$menuId = (int) $menu['id'];
$isEdit = $product !== null;
$categories = q_all('SELECT id, name FROM categories WHERE menu_id = ? ORDER BY sort_order ASC, id ASC', [$menuId]);

$categoryNames = [];
foreach ($categories as $c) { $categoryNames[(int) $c['id']] = $c['name']; }

$defaultCat = get_int('category');
if (!isset($categoryNames[$defaultCat])) {
    $defaultCat = $categories ? (int) $categories[0]['id'] : 0;
}
$form = [
    'name' => $product['name'] ?? '',
    'category_id' => (string) ($product['category_id'] ?? $defaultCat),
    'price' => $product ? (string) (int) $product['price'] : '',
    'description' => $product['description'] ?? '',
    'ingredients' => $product['ingredients'] ?? '',
    'sort_order' => $product ? (string) (int) $product['sort_order'] : '0',
    'is_active' => $product ? (string) $product['is_active'] : '1',
    'is_featured' => $product ? (string) $product['is_featured'] : '0',
];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrf_check();
    $form['name'] = post_str('name', 180);
    $form['category_id'] = post_str('category_id', 10);
    $form['price'] = str_replace([',', '٬', ' ', ' '], '', en_digits(post_str('price', 20)));
    $form['description'] = post_str('description', 2000);
    $form['ingredients'] = post_str('ingredients', 700);
    $form['sort_order'] = (string) (int) en_digits(post_str('sort_order', 10));
    $form['is_active'] = isset($_POST['is_active']) ? '1' : '0';
    $form['is_featured'] = isset($_POST['is_featured']) ? '1' : '0';

    $nameLen = mb_strlen($form['name'], 'UTF-8');
    if ($nameLen < 2 || $nameLen > 180) {
        $errors[] = 'نام محصول باید بین ۲ تا ۱۸۰ کاراکتر باشد.';
    }
    $catId = (int) $form['category_id'];
    if (!$catId || !isset($categoryNames[$catId])) {
        $errors[] = 'دسته‌بندی محصول را انتخاب کنید.';
    }
    if ($form['price'] === '' || !preg_match('/^[0-9]{1,9}$/', $form['price'])) {
        $errors[] = 'قیمت محصول را به تومان و فقط با عدد وارد کنید (مثلاً 185000).';
    }
    if (mb_strlen($form['description'], 'UTF-8') > 2000) {
        $errors[] = 'توضیحات محصول نباید بیشتر از ۲۰۰۰ کاراکتر باشد.';
    }
    if (mb_strlen($form['ingredients'], 'UTF-8') > 700) {
        $errors[] = 'ترکیبات محصول نباید بیشتر از ۷۰۰ کاراکتر باشد.';
    }

    $newImage = null;
    $imageValue = $product['image'] ?? null;
    $removeOld = false;
    if (!$errors) {
        $uploadError = '';
        $newImage = upload_image('image', $uploadError, $product['image'] ?? null);
        if ($uploadError !== '') {
            $errors[] = $uploadError;
        } elseif ($newImage !== null) {
            $imageValue = $newImage;
        } elseif (isset($_POST['remove_image'])) {
            $imageValue = null;
            $removeOld = true;
        }
    }

    if (!$errors) {
        try {
            if ($isEdit) {
                q(
                    'UPDATE products SET category_id = ?, name = ?, description = ?, ingredients = ?, price = ?, image = ?, is_active = ?, is_featured = ?, sort_order = ? WHERE id = ? AND menu_id = ?',
                    [$catId, $form['name'], $form['description'], $form['ingredients'], (int) $form['price'], $imageValue, (int) $form['is_active'], (int) $form['is_featured'], (int) $form['sort_order'], (int) $product['id'], $menuId]
                );
                if ($removeOld && !empty($product['image'])) { delete_upload($product['image']); }
                flash('success', 'محصول «' . $form['name'] . '» با موفقیت به‌روزرسانی شد.');
            } else {
                q(
                    'INSERT INTO products (menu_id, category_id, name, description, ingredients, price, image, is_active, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [$menuId, $catId, $form['name'], $form['description'], $form['ingredients'], (int) $form['price'], $imageValue, (int) $form['is_active'], (int) $form['is_featured'], (int) $form['sort_order']]
                );
                flash('success', 'محصول «' . $form['name'] . '» اضافه شد.');
            }
            redirect($menuPagePath);
        } catch (Throwable $e) {
            if ($newImage) { delete_upload($newImage); }
            $errors[] = 'ذخیره محصول انجام نشد. دوباره تلاش کنید.';
        }
    }
}

$imageUrl = image_url($product['image'] ?? '');
$formAction = $isEdit ? url($productBasePath . '/' . (int) $product['id'] . '/edit') : url($productBasePath . '/new');
$panelTitle = $isEdit ? 'ویرایش محصول' : 'افزودن محصول';
$panelSubtitle = $restaurant['name'] . ' · ' . $menu['title'];

require __DIR__ . '/panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2><?= $isEdit ? 'ویرایش «' . e($product['name']) . '»' : 'محصول جدید' ?></h2>
        <p><?= $isEdit ? 'تغییرات پس از ذخیره روی منوی دیجیتال نمایش داده می‌شود.' : 'اطلاعات محصول را وارد کنید؛ محصول بلافاصله در دسته انتخاب‌شده نمایش داده می‌شود.' ?></p>
    </div>
    <div class="menu-toolbar-actions">
        <a class="btn btn-outline" href="<?= e(url($menuPagePath)) ?>">بازگشت به منو</a>
        <a class="btn btn-outline" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener"><i class="bi bi-eye" aria-hidden="true"></i> پیش‌نمایش منو</a>
    </div>
</div>

<?php if (!$categories): ?>
    <section class="panel-card">
        <div class="panel-empty">
            <div class="panel-empty-emoji"><i class="bi bi-folder2-open" aria-hidden="true"></i></div>
            <h3>اول یک دسته‌بندی بسازید</h3>
            <p>هر محصول باید در یک دسته‌بندی قرار بگیرد. به صفحه مدیریت منو برگردید و یک دسته اضافه کنید.</p>
            <a class="btn btn-primary btn-sm" href="<?= e(url($menuPagePath)) ?>">رفتن به مدیریت منو</a>
        </div>
    </section>
<?php else: ?>
    <?php if ($errors): ?>
        <div class="alert alert-error">
            <strong>لطفاً این موارد را بررسی کنید:</strong>
            <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <div class="form-toc">
        <a href="#sec-basic"><i class="bi bi-1-circle" aria-hidden="true"></i> اطلاعات محصول</a>
        <a href="#sec-media"><i class="bi bi-2-circle" aria-hidden="true"></i> تصویر محصول</a>
        <a href="#sec-status"><i class="bi bi-3-circle" aria-hidden="true"></i> وضعیت نمایش</a>
    </div>

    <form class="panel-form" method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="panel-form-layout">
            <div class="panel-form">
                <section class="form-section" id="sec-basic">
                    <div class="form-section-head">
                        <span class="form-section-num">۱</span>
                        <div><h2>اطلاعات محصول</h2><p>نام، دسته، قیمت و توضیحات محصول را مشخص کنید.</p></div>
                    </div>
                    <div class="form-grid">
                        <div class="field">
                            <label for="name">نام محصول <i>*</i></label>
                            <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" maxlength="180" required placeholder="مثلاً لاته هنری">
                        </div>
                        <div class="field">
                            <label for="category_id">دسته‌بندی <i>*</i></label>
                            <select id="category_id" name="category_id" required>
                                <option value="">انتخاب دسته‌بندی</option>
                                <?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= $form['category_id'] === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="price">قیمت (تومان) <i>*</i></label>
                            <input type="text" id="price" name="price" value="<?= e($form['price']) ?>" inputmode="numeric" dir="ltr" required placeholder="185000">
                            <small class="field-hint">فقط عدد وارد کنید؛ جداکننده هزارگان لازم نیست.</small>
                        </div>
                        <div class="field">
                            <label for="sort_order">ترتیب نمایش در دسته</label>
                            <input type="number" id="sort_order" name="sort_order" value="<?= e($form['sort_order']) ?>" min="0" max="9999">
                            <small class="field-hint">عدد کمتر زودتر نمایش داده می‌شود.</small>
                        </div>
                        <div class="field full">
                            <label for="description">توضیحات محصول</label>
                            <textarea id="description" name="description" maxlength="2000" placeholder="توضیح کوتاه و اشتها‌برانگیز درباره محصول…"><?= e($form['description']) ?></textarea>
                            <small class="field-hint">حداکثر ۲۰۰۰ کاراکتر؛ در کارت محصول نمایش داده می‌شود.</small>
                        </div>
                        <div class="field full">
                            <label for="ingredients">ترکیبات / مواد اولیه</label>
                            <input type="text" id="ingredients" name="ingredients" value="<?= e($form['ingredients']) ?>" maxlength="700" placeholder="مثلاً نان برگر، گوشت ۱۵۰ گرمی، پنیر چدار، سس مخصوص">
                            <small class="field-hint">اختیاری؛ با ویرگول جدا کنید تا زیباتر نمایش داده شود.</small>
                        </div>
                    </div>
                </section>

                <section class="form-section" id="sec-media">
                    <div class="form-section-head">
                        <span class="form-section-num">۲</span>
                        <div><h2>تصویر محصول</h2><p>تصویر اشتها‌برانگیز محصول، شانس انتخاب آن را بیشتر می‌کند.</p></div>
                    </div>
                    <div class="form-grid">
                        <div class="field full">
                            <label>تصویر محصول</label>
                            <div class="image-upload">
                                <div class="image-preview" id="productImagePreview" style="background-size:cover;background-position:center;<?= $imageUrl ? 'background-image:url(\'' . e($imageUrl) . '\')' : '' ?>"><?= $imageUrl ? '' : '<i class="bi bi-egg-fried" aria-hidden="true"></i>' ?></div>
                                <div class="image-upload-info">
                                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview="#productImagePreview">
                                    <small>JPG، PNG یا WebP · حداکثر ۳ مگابایت · پیشنهاد: تصویر افقی یا مربعی با نور خوب. اگر تصویر نداشته باشید، آیکون غذا نمایش داده می‌شود.</small>
                                    <?php if ($imageUrl): ?><label class="check-row" style="margin-top:6px;padding:6px 9px"><input type="checkbox" name="remove_image" value="1"><span>حذف تصویر فعلی</span></label><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="form-section" id="sec-status">
                    <div class="form-section-head">
                        <span class="form-section-num">۳</span>
                        <div><h2>وضعیت نمایش</h2><p>مشخص کنید محصول در منو دیده شود و برچسب «ویژه» بگیرد یا نه.</p></div>
                    </div>
                    <div class="form-grid">
                        <label class="check-row"><input type="checkbox" name="is_active" value="1" <?= $form['is_active'] === '1' ? 'checked' : '' ?>><span><strong>محصول فعال است</strong><small>در منوی دیجیتال نمایش داده می‌شود. اگر غیرفعال باشد، فقط برای مدیران قابل مشاهده است.</small></span></label>
                        <label class="check-row"><input type="checkbox" name="is_featured" value="1" <?= $form['is_featured'] === '1' ? 'checked' : '' ?>><span><strong>محصول ویژه</strong><small>با برچسب «ویژه» در منو مشخص می‌شود.</small></span></label>
                    </div>
                </section>

                <div class="form-actions">
                    <a class="btn btn-outline" href="<?= e(url($menuPagePath)) ?>">انصراف</a>
                    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'ذخیره تغییرات محصول' : 'افزودن محصول به منو' ?> <span aria-hidden="true">←</span></button>
                </div>
            </div>

            <aside class="panel-side-stack">
                <div class="tips-card">
                    <h3>راهنمای محصول</h3>
                    <ul>
                        <li>نام محصول را کوتاه و مشخص بنویسید.</li>
                        <li>قیمت را به تومان وارد کنید؛ در منو خودکار با جداکننده نمایش داده می‌شود.</li>
                        <li>برای محصول‌های ناموجود، آن را غیرفعال کنید تا در منو دیده نشود.</li>
                        <li>می‌توانید با گزینه «منتقل کردن» محصول را به دسته دیگری ببرید.</li>
                    </ul>
                </div>
                <?php if ($isEdit): ?>
                    <div class="tips-card">
                        <h3>اطلاعات فعلی</h3>
                        <ul>
                            <li>دسته فعلی: <?= e($categoryNames[(int) $product['category_id']] ?? '—') ?></li>
                            <li>وضعیت: <?= (int) $product['is_active'] === 1 ? 'فعال' : 'غیرفعال' ?></li>
                            <li>قیمت فعلی: <?= price_fa($product['price']) ?> تومان</li>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </form>
<?php endif; ?>
<?php require __DIR__ . '/panel_footer.php'; ?>
