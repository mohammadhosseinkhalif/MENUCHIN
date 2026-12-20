<?php
$featured = q_all(
    "SELECT r.*, c.name AS city_name, p.name AS province_name, m.slug AS menu_slug, m.is_active AS menu_active
     FROM restaurants r
     LEFT JOIN cities c ON c.id = r.city_id
     LEFT JOIN provinces p ON p.id = r.province_id
     LEFT JOIN menus m ON m.restaurant_id = r.id
     WHERE r.is_active = 1 AND r.is_featured = 1
     ORDER BY r.updated_at DESC LIMIT 4"
);
$allTemplates = templates_all(false, true);
$tplBySlug = [];
foreach ($allTemplates as $tpl) {
    $tplBySlug[$tpl['slug']] = $tpl;
}
$showcaseSlugs = ['fastfood', 'coffee', 'luxury'];
$templateCount = count($allTemplates);
$pageTitle = config('name') . ' | ساخت منوی آنلاین ارزان و حرفه‌ای رستوران و کافه';
$pageDescription = 'با منوچین، منوی دیجیتال اختصاصی رستوران یا کافه خود را به‌سادگی بسازید! با قالب‌های متنوع، طراحی زیبا و باکیفیت، امکان شخصی‌سازی و هزینه‌ای مقرون‌به‌صرفه، بدون نیاز به برنامه‌نویسی.';
$pageOgImage = absolute_url('UI/assets/img/food/interior.jpg');
$pageJsonLd = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('name'),
        'alternateName' => config('name_en'),
        'url' => absolute_url(),
        'logo' => absolute_url('UI/assets/img/brand/logo-512.png'),
        'description' => config('description'),
        'email' => config('contact.email'),
        'telephone' => config('contact.phone_raw') ?: config('contact.phone'),
        'sameAs' => ['https://instagram.com/' . config('contact.instagram')],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => config('name'),
        'url' => absolute_url(),
        'inLanguage' => 'fa-IR',
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => absolute_url('search') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => config('name'),
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Web',
        'url' => absolute_url(),
        'description' => config('description'),
        'offers' => [
            '@type' => 'Offer',
            'price' => '0',
            'priceCurrency' => 'IRR',
            'description' => 'ثبت رایگان درخواست ساخت منوی دیجیتال؛ قیمت نهایی پس از بررسی سفارش اعلام می‌شود.',
        ],
    ],
];
$bodyClass = 'page-home';
require __DIR__ . '/header.php';
?>

<!-- ==================== HERO ==================== -->
<section class="hero">
    <div class="hero-bg" aria-hidden="true">
        <span class="hero-grid-lines"></span>
        <span class="hero-shape hero-shape-1"></span>
        <span class="hero-shape hero-shape-2"></span>
        <span class="hero-shape hero-shape-3"></span>
        <span class="hero-dots"></span>
    </div>
    <div class="container hero-grid">
        <div class="hero-copy" data-reveal>
            <span class="eyebrow"><i></i> سامانه ساخت منوی دیجیتال برای رستوران‌ها و کافه‌ها</span>
            <h1>ساخت منوی آنلاین رستوران و کافه؛<br><span class="hero-highlight">آسان، ارزان و حرفه‌ای</span></h1>
            <p class="hero-lead">سامانه مدیریت منوی رستوران منوچین: منوی دیجیتال اختصاصی با قالب‌های متنوع، رنگ‌بندی دلخواه و پنل مدیریت ساده بسازید. بدون دانش برنامه‌نویسی؛ مشتری‌ها منوی شما را روی موبایل می‌بینند، سریع و دقیقاً شبیه برند خودتان.</p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="<?= e(url('order')) ?>">ساخت منوی اختصاصی <span aria-hidden="true">←</span></a>
                <a class="btn btn-outline btn-lg" href="<?= e(url('templates')) ?>">مشاهده قالب‌ها</a>
            </div>
            <ul class="hero-points">
                <li><span><i class="bi bi-check-lg" aria-hidden="true"></i></span> راه‌اندازی سریع</li>
                <li><span><i class="bi bi-check-lg" aria-hidden="true"></i></span> <?= fa_num($templateCount) ?> قالب متنوع</li>
                <li><span><i class="bi bi-check-lg" aria-hidden="true"></i></span> بدون نصب اپلیکیشن</li>
            </ul>
        </div>

        <div class="hero-stage" aria-label="نمونه منوی دیجیتال روی گوشی موبایل">
            <span class="hero-blob" aria-hidden="true"></span>
            <div class="phone phone-a">
                <div class="phone-notch" aria-hidden="true"></div>
                <iframe src="<?= e(url('templates/fastfood/preview')) ?>" title="پیش‌نمایش قالب فست‌فود" tabindex="-1" scrolling="no"></iframe>
            </div>
            <div class="phone phone-b">
                <div class="phone-notch" aria-hidden="true"></div>
                <iframe src="<?= e(url('templates/traditional/preview')) ?>" title="پیش‌نمایش قالب سنتی" tabindex="-1" scrolling="no" loading="lazy"></iframe>
            </div>
            <div class="hero-food hero-food-1" aria-hidden="true"><img src="<?= e(asset('img/food/burger.jpg')) ?>" alt="" loading="lazy" width="160" height="160"></div>
            <div class="hero-food hero-food-2" aria-hidden="true"><img src="<?= e(asset('img/food/dessert.jpg')) ?>" alt="" loading="lazy" width="160" height="160"></div>
            <div class="float-card float-card-1">
                <span class="float-icon float-icon-green"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
                <div><strong>منوی دیجیتال آماده است!</strong><small>لینک اختصاصی منتظر شماست</small></div>
            </div>
            <div class="float-card float-card-2">
                <span class="float-icon float-icon-yellow"><i class="bi bi-phone" aria-hidden="true"></i></span>
                <div><strong>همیشه در دسترس</strong><small>روی موبایل، تبلت و دسکتاپ</small></div>
            </div>
            <span class="hero-sticker" aria-hidden="true">تازه و خوشمزه!</span>
        </div>
    </div>

    <div class="hero-marquee" aria-hidden="true">
        <div class="marquee-track">
            <?php for ($i = 0; $i < 2; $i++): ?>
                <span>منوی دیجیتال</span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span>رستوران سنتی</span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span>کافه و قهوه</span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span>فست‌فود</span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span>سوشی‌بار</span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span>قنادی و دسر</span><b><i class="bi bi-stars" aria-hidden="true"></i></b><span>سفره‌خانه ایرانی</span><b><i class="bi bi-stars" aria-hidden="true"></i></b>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ==================== TEMPLATES SHOWCASE ==================== -->
<section class="section section-templates" id="templates">
    <div class="tpl-bg" aria-hidden="true"><span></span><span></span></div>
    <div class="container">
        <div class="section-head section-head-dark" data-reveal>
            <div>
                <span class="section-kicker section-kicker-yellow"><i></i> گالری قالب‌ها</span>
                <h2 class="section-title">قالبی که شبیه<br>برند خودت باشه!</h2>
            </div>
            <div class="section-head-side">
                <p class="section-lead">هر قالب فقط یک رنگ‌بندی نیست؛ چیدمان، تایپوگرافی و حس متفاوتی دارد. پیش‌نمایش زنده هر قالب را ببین و سبک موردعلاقه‌ات را انتخاب کن.</p>
                <a class="btn btn-outline-light" href="<?= e(url('templates')) ?>">مشاهده تمام <?= fa_num($templateCount) ?> قالب <span aria-hidden="true">←</span></a>
            </div>
        </div>

        <div class="showcase-grid showcase-grid-compact">
            <?php $delay = 0; foreach ($showcaseSlugs as $slug): $tpl = $tplBySlug[$slug] ?? null; if (!$tpl) { continue; } $colors = array_values(array_filter($tpl['colors'], 'is_hex_color')); while (count($colors) < 3) { $colors[] = '#5b2be0'; } ?>
                <article class="tpl-card" data-reveal style="--tc1:<?= e($colors[0]) ?>; --tc2:<?= e($colors[1]) ?>; --tc3:<?= e($colors[2]) ?>; --d:<?= $delay ?>ms">
                    <a class="tpl-stage" href="<?= e($tpl['detail_url']) ?>" aria-label="مشاهده قالب <?= e($tpl['name']) ?>">
                        <span class="tpl-stage-cat"><?= e(template_categories()[$tpl['category']] ?? 'قالب') ?></span>
                        <div class="tpl-phone">
                            <div class="tpl-phone-notch" aria-hidden="true"></div>
                            <iframe src="<?= e($tpl['preview_url']) ?>" title="پیش‌نمایش زنده قالب <?= e($tpl['name']) ?>" loading="lazy" tabindex="-1" scrolling="no"></iframe>
                        </div>
                        <span class="tpl-hover-pill">مشاهده جزئیات قالب <span>←</span></span>
                    </a>
                    <div class="tpl-card-body">
                        <div class="tpl-card-title">
                            <h3><?= e($tpl['name']) ?></h3>
                            <span><?= e($tpl['name_en']) ?></span>
                        </div>
                        <p><?= e($tpl['tagline']) ?></p>
                        <div class="tpl-card-meta">
                            <span class="tpl-layout"><?= e($tpl['layout']) ?></span>
                            <a href="<?= e($tpl['detail_url']) ?>">جزئیات قالب <span>←</span></a>
                        </div>
                    </div>
                </article>
            <?php $delay += 70; endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== FEATURED RESTAURANTS ==================== -->
<section class="section section-restaurants" id="restaurants">
    <div class="container">
        <div class="section-head" data-reveal>
            <div>
                <span class="section-kicker"><i></i> رستوران‌های برتر</span>
                <h2 class="section-title">منوهای واقعی،<br>از رستوران‌های واقعی!</h2>
            </div>
            <div class="section-head-side">
                <p class="section-lead">چند نمونه از رستوران‌ها و کافه‌هایی که منوی دیجیتال خود را با <?= e(config('name')) ?> ساخته‌اند. روی لینک منو بزنید و تجربه‌شان کنید.</p>
                <a class="btn btn-outline" href="<?= e(url('restaurants')) ?>">مشاهده همه رستوران‌ها <span aria-hidden="true">←</span></a>
            </div>
        </div>

        <?php if ($featured): ?>
        <div class="rest-grid">
            <?php foreach ($featured as $i => $rest): $logoUrl = image_url($rest['logo']); $menuBgUrl = image_url($rest['menu_bg'] ?? ''); ?>
                <article class="rest-card rest-card-<?= ($i % 4) + 1 ?><?= $logoUrl ? '' : ' no-logo' ?>" data-reveal style="--d:<?= $i * 70 ?>ms">
                    <div class="rest-cover<?= $menuBgUrl ? ' has-bg' : '' ?>"<?= $menuBgUrl ? ' style="background-image:linear-gradient(180deg, rgba(12,10,20,.08), rgba(12,10,20,.4)), url(\'' . e($menuBgUrl) . '\')"' : '' ?>>
                        <span class="rest-cover-shape"></span>
                        <span class="rest-cuisine"><?= e($rest['cuisine']) ?></span>
                        <?php if ($logoUrl): ?>
                            <div class="rest-logo has-img"><img src="<?= e($logoUrl) ?>" alt="لوگوی <?= e($rest['name']) ?>" loading="lazy"></div>
                        <?php endif; ?>
                    </div>
                    <div class="rest-body">
                        <div class="rest-title-row">
                            <h3><?= e($rest['name']) ?></h3>
                            <span class="rest-city"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($rest['city_name'] ?: 'ایران') ?></span>
                        </div>
                        <p><?= e(excerpt($rest['description'], 105)) ?></p>
                        <div class="rest-foot">
                            <?php if (!empty($rest['menu_active']) && !empty($rest['menu_slug'])): ?>
                                <a class="btn btn-dark btn-sm" href="<?= e(url('menu/' . rawurlencode($rest['menu_slug']))) ?>">مشاهده منو <span aria-hidden="true">←</span></a>
                            <?php else: ?>
                                <span class="badge-soft">منو به‌زودی</span>
                            <?php endif; ?>
                            <a class="rest-profile-link" href="<?= e(url('r/' . rawurlencode($rest['slug']))) ?>">پروفایل رستوران</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-emoji"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
                <h3>هنوز رستورانی به‌عنوان برتر انتخاب نشده</h3>
                <p>اولین رستوران منوی دیجیتال خود را بسازید و جای خود را در این بخش بگیرید.</p>
                <a class="btn btn-primary" href="<?= e(url('order')) ?>">ثبت سفارش ساخت منو</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ==================== WHY MENOCHIN ==================== -->
<section class="section section-why" id="why-menochin">
    <div class="container">
        <div class="section-head section-head-center">
            <span class="section-kicker"><i></i> چرا منوچین؟</span>
            <h2 class="section-title">ساخت منوی آنلاین رستوران،<br>با چهار مزیت اصلی</h2>
            <p class="section-lead">منوچین یک سامانه مدیریت منوی رستوران است که ساخت و مدیریت منوی دیجیتال را برای صاحبان رستوران و کافه ساده می‌کند: بدون کدنویسی، با هزینه مناسب و طراحی حرفه‌ای.</p>
        </div>
        <div class="about-values-grid">
            <article class="about-value about-value-violet">
                <span class="about-value-num">۰۱</span>
                <span class="about-value-icon"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i></span>
                <h3>سادگی در ساخت و مدیریت</h3>
                <p>ساخت منوی آنلاین آسان و سریع است و به دانش برنامه‌نویسی نیاز ندارد. در پنل مدیریت اختصاصی، غذاها، دسته‌بندی‌ها و قیمت‌ها را در چند دقیقه تغییر دهید.</p>
            </article>
            <article class="about-value about-value-yellow">
                <span class="about-value-num">۰۲</span>
                <span class="about-value-icon"><i class="bi bi-cash-coin" aria-hidden="true"></i></span>
                <h3>هزینه مناسب و مقرون‌به‌صرفه</h3>
                <p>طراحی منوی دیجیتال با هزینه‌ای مناسب انجام می‌شود؛ بدون هزینه‌های اضافه برای سرور، اپلیکیشن یا توسعه اختصاصی. قیمت دقیق را پیش از شروع کار شفاف اعلام می‌کنیم.</p>
            </article>
            <article class="about-value about-value-ink">
                <span class="about-value-num">۰۳</span>
                <span class="about-value-icon"><i class="bi bi-palette" aria-hidden="true"></i></span>
                <h3>طراحی زیبا و حرفه‌ای</h3>
                <p>قالب‌های منوی دیجیتال با چیدمان و تایپوگرافی متفاوت طراحی شده‌اند و روی موبایل، تبلت و دسکتاپ خوب دیده می‌شوند. هر رستوران یک آدرس اختصاصی برای منوی خود دارد.</p>
            </article>
            <article class="about-value about-value-violet">
                <span class="about-value-num">۰۴</span>
                <span class="about-value-icon"><i class="bi bi-palette-fill" aria-hidden="true"></i></span>
                <h3>تنوع قالب‌ها و شخصی‌سازی</h3>
                <p>از میان طرح‌ها و قالب‌های متنوع، ظاهر دلخواه منوی خود را انتخاب کنید. رنگ‌ها، فونت، اندازه تصاویر و سبک دسته‌بندی‌ها را متناسب با هویت برندتان تنظیم کنید.</p>
            </article>
        </div>
        <p style="text-align:center;margin-top:24px">
            <a class="btn btn-outline" href="<?= e(url('description')) ?>">آشنایی با امکانات سامانه</a>
            <br>
            <br>
            <a class="btn btn-outline" href="<?= e(url('templates')) ?>">مشاهده قالب‌های منوی دیجیتال</a>
        </p>
    </div>
</section>

<!-- ==================== CTA ==================== -->
<section class="section section-cta">
    <div class="container">
        <div class="cta-panel" data-reveal>
            <span class="cta-shape cta-shape-1" aria-hidden="true"></span>
            <span class="cta-shape cta-shape-2" aria-hidden="true"></span>
            <span class="cta-star cta-star-1" aria-hidden="true"><i class="bi bi-stars" aria-hidden="true"></i></span>
            <span class="cta-star cta-star-2" aria-hidden="true"><i class="bi bi-stars" aria-hidden="true"></i></span>
            <div class="cta-copy">
                <span class="cta-kicker">وقتش رسیده!</span>
                <h2 style="color: rgb(219, 181, 111);">وقتشه منوی رستورانت رو<br><span>حرفه‌ای‌تر کنی!</span></h2>
                <p>مشتری‌هایت منتظر یک تجربه تازه‌اند. قالب موردعلاقه‌ات را انتخاب کن، درخواستت را ثبت کن و بگذار بقیه ماجرا را ما بسازیم.</p>
                <div class="cta-actions">
                    <a class="btn btn-ink btn-lg" href="<?= e(url('order')) ?>">ثبت سفارش ساخت منو <span aria-hidden="true">←</span></a>
                    <a class="btn btn-ghost-dark btn-lg" href="<?= e(url('templates')) ?>" style="color: rgb(219, 181, 111);" >اول قالب‌ها را ببینم</a>
                </div>
            </div>
            <div class="cta-art" aria-hidden="true">
                <div class="cta-phone">
                    <img src="<?= e(asset('img/food/burger.jpg')) ?>" alt="" loading="lazy">
                    <div class="cta-phone-body"><b>برگر دوبل</b><small>۲۸۵٬۰۰۰ تومان</small></div>
                </div>
                <div class="cta-chip cta-chip-1"><i class="bi bi-egg-fried" aria-hidden="true"></i> منوی آماده!</div>
                <div class="cta-chip cta-chip-2"><i class="bi bi-phone" aria-hidden="true"></i> موبایل‌اول</div>
                <div class="cta-food"><img src="<?= e(asset('img/food/pizza.jpg')) ?>" alt=""></div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
