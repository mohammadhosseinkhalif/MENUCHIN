<?php
/** بخش بررسی ریسپانسیو بودن صفحات سایت در ابعاد موبایل، تبلت و دسکتاپ */
require_super();

$firstMenuSlug = (string) q_val('SELECT m.slug FROM menus m JOIN restaurants r ON r.id = m.restaurant_id WHERE r.is_active = 1 AND m.is_active = 1 ORDER BY m.id ASC LIMIT 1');
$firstRestSlug = (string) q_val('SELECT slug FROM restaurants WHERE is_active = 1 ORDER BY id ASC LIMIT 1');

$pageGroups = [
    'صفحات عمومی' => [
        ['label' => 'صفحه اصلی', 'path' => '/'],
        ['label' => 'گالری قالب‌ها', 'path' => '/templates'],
        ['label' => 'جزئیات قالب', 'path' => '/templates/fastfood'],
        ['label' => 'فهرست رستوران‌ها', 'path' => '/restaurants'],
        ['label' => 'جست‌وجو', 'path' => '/search?q=' . rawurlencode('کافه')],
        ['label' => 'استان‌ها', 'path' => '/provinces'],
        ['label' => 'شهرها', 'path' => '/cities'],
        ['label' => 'ثبت سفارش', 'path' => '/order'],
        ['label' => 'درباره ما', 'path' => '/about'],
        ['label' => 'تماس با ما', 'path' => '/contact'],
        ['label' => 'ورود مدیران', 'path' => '/login'],
    ],
    'صفحات منوی دیجیتال' => [],
    'پنل مدیریت' => [
        ['label' => 'داشبورد مدیریت', 'path' => '/admin'],
        ['label' => 'مدیریت رستوران‌ها', 'path' => '/admin/restaurants'],
        ['label' => 'افزودن رستوران', 'path' => '/admin/restaurant/new'],
        ['label' => 'درخواست‌های سفارش', 'path' => '/admin/orders'],
        ['label' => 'رستوران‌های برتر', 'path' => '/admin/featured'],
        ['label' => 'استان‌ها و شهرها', 'path' => '/admin/locations'],
        ['label' => 'مدیریت قالب‌ها', 'path' => '/admin/templates'],
    ],
];
if ($firstRestSlug !== '') {
    $pageGroups['صفحات منوی دیجیتال'][] = ['label' => 'پروفایل رستوران نمونه', 'path' => '/r/' . rawurlencode($firstRestSlug)];
}
if ($firstMenuSlug !== '') {
    $pageGroups['صفحات منوی دیجیتال'][] = ['label' => 'منوی دیجیتال نمونه', 'path' => '/menu/' . rawurlencode($firstMenuSlug)];
}
foreach (['fastfood', 'coffee', 'luxury', 'traditional', 'modern', 'imagefocus', 'classic', 'dark', 'grid', 'list', 'magazine', 'minimal'] as $tplSlug) {
    if (template_read_meta($tplSlug)) {
        $pageGroups['صفحات منوی دیجیتال'][] = ['label' => 'پیش‌نمایش قالب ' . (template_read_meta($tplSlug)['name'] ?? $tplSlug), 'path' => '/templates/' . $tplSlug . '/preview'];
    }
}
$pages = [];
foreach ($pageGroups as $group => $items) {
    foreach ($items as $item) {
        $pages[] = ['group' => $group, 'label' => $item['label'], 'url' => url(ltrim($item['path'], '/'))];
    }
}
$pagesJson = json_encode($pages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

$panelRole = 'super';
$panelActive = 'responsive';
$panelTitle = 'بررسی ریسپانسیو';
$panelSubtitle = 'تست صفحات سایت در عرض‌های موبایل، تبلت و دسکتاپ';
require __DIR__ . '/../panel_header.php';
?>
<div class="menu-toolbar">
    <div class="menu-toolbar-info">
        <h2>ابزار بررسی نمایش موبایل و دسکتاپ</h2>
        <p>صفحه موردنظر و اندازه نمایشگر را انتخاب کنید یا همه صفحات را به‌صورت خودکار بررسی کنید. ابزار، وجود اسکرول افقی و سرریز محتوا را تشخیص می‌دهد.</p>
    </div>
    <div class="menu-toolbar-actions">
        <button class="btn btn-primary" type="button" id="respRunAll">بررسی خودکار همه صفحات</button>
    </div>
</div>

<div class="panel-card resp-card">
    <div class="panel-card-body">
        <div class="resp-controls">
            <div class="field">
                <label for="respPage">صفحه</label>
                <select id="respPage">
                    <?php foreach ($pages as $i => $p): ?>
                        <option value="<?= $i ?>"><?= e($p['group'] . ' — ' . $p['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>اندازه نمایشگر</label>
                <div class="resp-width-buttons" role="group" aria-label="اندازه نمایشگر">
                    <button class="btn btn-outline btn-sm is-active" type="button" data-width="390">موبایل ۳۹۰px</button>
                    <button class="btn btn-outline btn-sm" type="button" data-width="768">تبلت ۷۶۸px</button>
                    <button class="btn btn-outline btn-sm" type="button" data-width="1280">دسکتاپ ۱۲۸۰px</button>
                </div>
            </div>
            <div class="resp-open">
                <a class="btn btn-ghost btn-sm" id="respOpenLink" href="<?= e($pages[0]['url'] ?? '#') ?>" target="_blank" rel="noopener">باز کردن در تب جدید ↗</a>
            </div>
        </div>
        <div class="resp-stage">
            <div class="resp-frame-wrap">
                <iframe id="respFrame" src="<?= e($pages[0]['url'] ?? 'about:blank') ?>" title="پیش‌نمایش ریسپانسیو صفحه" style="width:390px"></iframe>
            </div>
            <p class="resp-note">عرض نمایشگر شبیه‌سازی می‌شود. اگر نوار اسکرول افقی ظاهر شد یا محتوا از کادر بیرون زد، آن صفحه در این اندازه مشکل ریسپانسیو دارد.</p>
        </div>
    </div>
</div>

<section class="panel-card resp-results-card">
    <div class="panel-card-head">
        <div><h2>نتیجه بررسی خودکار</h2><p>وضعیت هر صفحه در سه اندازه موبایل، تبلت و دسکتاپ بررسی می‌شود.</p></div>
        <span class="badge badge-muted" id="respSummary">هنوز بررسی نشده</span>
    </div>
    <div class="panel-card-body">
        <div class="table-wrap">
            <table class="data-table resp-table">
                <thead><tr><th>صفحه</th><th>موبایل ۳۹۰px</th><th>تبلت ۷۶۸px</th><th>دسکتاپ ۱۲۸۰px</th></tr></thead>
                <tbody id="respResultsBody">
                    <tr><td colspan="4" class="table-muted">برای شروع، روی «بررسی خودکار همه صفحات» کلیک کنید.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
(function () {
    'use strict';
    var pages = <?= $pagesJson ?>;
    var frame = document.getElementById('respFrame');
    var pageSelect = document.getElementById('respPage');
    var openLink = document.getElementById('respOpenLink');
    var widthButtons = Array.prototype.slice.call(document.querySelectorAll('.resp-width-buttons [data-width]'));
    var runBtn = document.getElementById('respRunAll');
    var resultsBody = document.getElementById('respResultsBody');
    var summary = document.getElementById('respSummary');
    var widths = [390, 768, 1280];
    var currentWidth = 390;

    function selectPage() {
        var p = pages[parseInt(pageSelect.value, 10)] || pages[0];
        if (!p) return;
        frame.src = p.url;
        openLink.href = p.url;
    }
    function setWidth(w) {
        currentWidth = w;
        frame.style.width = w + 'px';
        widthButtons.forEach(function (b) {
            b.classList.toggle('is-active', parseInt(b.getAttribute('data-width'), 10) === w);
        });
    }
    pageSelect.addEventListener('change', selectPage);
    widthButtons.forEach(function (b) {
        b.addEventListener('click', function () { setWidth(parseInt(b.getAttribute('data-width'), 10)); });
    });

    function loadFrame(url, width) {
        return new Promise(function (resolve) {
            var done = false;
            function finish(result) {
                if (done) return;
                done = true;
                frame.removeEventListener('load', onLoad);
                clearTimeout(timer);
                resolve(result);
            }
            function onLoad() {
                setTimeout(function () {
                    try {
                        var win = frame.contentWindow;
                        var doc = win.document;
                        var overflow = Math.max(
                            doc.documentElement.scrollWidth,
                            doc.body ? doc.body.scrollWidth : 0
                        ) - win.innerWidth;
                        finish({ ok: overflow <= 2, overflow: Math.max(0, overflow) });
                    } catch (err) {
                        finish({ ok: false, overflow: -1 });
                    }
                }, 350);
            }
            var timer = setTimeout(function () { finish({ ok: false, overflow: -1 }); }, 12000);
            frame.style.width = width + 'px';
            frame.addEventListener('load', onLoad);
            frame.src = url;
        });
    }

    function badge(result) {
        var el = document.createElement('span');
        if (result.ok) {
            el.className = 'badge badge-success';
            el.textContent = 'بدون مشکل';
        } else if (result.overflow === -1) {
            el.className = 'badge badge-warning';
            el.textContent = 'نامشخص';
        } else {
            el.className = 'badge badge-danger';
            el.textContent = 'سرریز ' + result.overflow + 'px';
        }
        return el;
    }

    runBtn.addEventListener('click', function () {
        if (runBtn.disabled) return;
        runBtn.disabled = true;
        runBtn.textContent = 'در حال بررسی…';
        resultsBody.innerHTML = '';
        var rows = pages.map(function (p) {
            var tr = document.createElement('tr');
            var td = document.createElement('td');
            var b = document.createElement('b');
            b.textContent = p.label;
            var small = document.createElement('small');
            small.className = 'table-muted';
            small.textContent = p.group;
            td.appendChild(b);
            td.appendChild(document.createElement('br'));
            td.appendChild(small);
            tr.appendChild(td);
            var cells = [];
            widths.forEach(function () {
                var c = document.createElement('td');
                c.textContent = '…';
                tr.appendChild(c);
                cells.push(c);
            });
            resultsBody.appendChild(tr);
            return { page: p, cells: cells };
        });

        var failures = 0;
        var index = 0;
        function next() {
            if (index >= rows.length) {
                runBtn.disabled = false;
                runBtn.textContent = 'بررسی خودکار همه صفحات';
                summary.className = 'badge ' + (failures ? 'badge-warning' : 'badge-success');
                summary.textContent = failures ? failures + ' مورد نیاز به بررسی' : 'همه صفحات بدون مشکل';
                return;
            }
            var row = rows[index];
            var wIndex = 0;
            function nextWidth() {
                if (wIndex >= widths.length) { index++; next(); return; }
                var w = widths[wIndex];
                loadFrame(row.page.url, w).then(function (result) {
                    row.cells[wIndex].innerHTML = '';
                    row.cells[wIndex].appendChild(badge(result));
                    if (!result.ok) failures++;
                    wIndex++;
                    setTimeout(nextWidth, 60);
                });
            }
            nextWidth();
        }
        next();
    });

    setWidth(currentWidth);
})();
</script>
<?php require __DIR__ . '/../panel_footer.php'; ?>
