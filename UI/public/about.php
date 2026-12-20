<?php
$allTemplates = templates_all(false, true);
$provinceCount = (int) q_val('SELECT COUNT(*) FROM provinces');
$pageTitle = 'درباره منوچین | سامانه ساخت منوی آنلاین رستوران و کافه';
$pageDescription = 'درباره ' . config('name') . '؛ سامانه‌ای ساده برای ساخت منوی دیجیتال اختصاصی رستوران‌ها و کافه‌ها با قالب‌های متنوع، شخصی‌سازی ظاهر و هزینه مناسب.';
$bodyClass = 'page-about';
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-about">
    <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>درباره ما</span></nav>
        <div class="page-hero-copy">
            <span class="section-kicker"><i></i> درباره <?= e(config('name')) ?></span>
            <h1>ساخت منوی آنلاین رستوران را<br><span class="mark-yellow">ساده می‌کنیم!</span></h1>
            <p><?= e(config('name')) ?> با یک ایده ساده شروع شد: رستوران‌ها نباید برای داشتن یک منوی حرفه‌ای آنلاین با ابزارهای پیچیده و هزینه‌های سنگین درگیر شوند. ما این کار را ساده، سریع و خوش‌سلیقه انجام می‌دهیم.</p>
        </div>
    </div>
</section>

<section class="section about-story">
    <div class="container about-story-grid">
        <div class="about-collage" aria-hidden="true">
            <div class="about-img about-img-1"><img src="<?= e(asset('img/food/burger.jpg')) ?>" alt="" loading="lazy"></div>
            <div class="about-img about-img-2"><img src="<?= e(asset('img/food/coffee.jpg')) ?>" alt="" loading="lazy"></div>
            <div class="about-img about-img-3"><img src="<?= e(asset('img/food/dessert.jpg')) ?>" alt="" loading="lazy"></div>
            <span class="about-badge">ساخته‌شده برای رستوران‌های ایرانی <i class="bi bi-flag" aria-hidden="true"></i></span>
            <span class="about-star about-star-1"><i class="bi bi-stars" aria-hidden="true"></i></span>
            <span class="about-star about-star-2"><i class="bi bi-stars" aria-hidden="true"></i></span>
        </div>
        <div class="about-copy">
            <span class="section-kicker"><i></i> داستان ما</span>
            <h2 class="section-title">یک منوی سبک،<br>یک تجربه به‌یادماندنی!</h2>
            <p>وقتی مشتری وارد رستوران می‌شود، اولین برخورد او با منو است. منوی کاغذی پاره می‌شود، قیمت‌ها کهنه می‌شوند و عکس‌ها آن‌طور که باید اشتها را تحریک نمی‌کنند. از آن طرف، ساخت یک وب‌سایت کامل برای یک رستوران کوچک، پروژه‌ای سنگین و پرهزینه است.</p>
            <p>ما راه میانه را انتخاب کردیم: یک <strong>منوی دیجیتال اختصاصی</strong> که فقط روی نمایش غذاها و اطلاعات رستوران تمرکز دارد. کافه‌ها و رستوران‌ها قالب و رنگ خودشان را انتخاب می‌کنند، محصولاتشان را می‌چینند و یک لینک اختصاصی تحویل می‌گیرند. بدون فروشگاه اینترنتی، بدون سبد خرید و بدون شلوغی.</p>
            <div class="about-mini-list">
                <div><span><i class="bi bi-bullseye" aria-hidden="true"></i></span><b>تمرکز روی منو</b><small>فقط چیزی که رستوران لازم دارد</small></div>
                <div><span><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i></span><b>سبک و سریع</b><small>بدون وابستگی‌های سنگین</small></div>
                <div><span><i class="bi bi-people" aria-hidden="true"></i></span><b>پشتیبانی انسانی</b><small>همراه شما از سفارش تا تحویل</small></div>
            </div>
        </div>
    </div>
</section>

<section class="section about-values">
    <div class="container">
        <div class="section-head section-head-center">
            <span class="section-kicker"><i></i> ارزش‌های ما</span>
            <h2 class="section-title">چرا کارمان را این‌طور انجام می‌دهیم؟</h2>
            <p class="section-lead">سه اصل ساده که در تمام تصمیم‌های ما، از طراحی قالب‌ها تا پنل مدیریت، دیده می‌شود.</p>
        </div>
        <div class="about-values-grid">
            <article class="about-value about-value-violet">
                <span class="about-value-num">۰۱</span>
                <span class="about-value-icon"><i class="bi bi-person-heart" aria-hidden="true"></i></span>
                <h3>سادگی، بدون ضرر!</h3>
                <p>منوی خوب نباید مشتری را گیج کند. هر قالب و هر صفحه را طوری طراحی می‌کنیم که در نگاه اول، مسیر رسیدن به غذا روشن باشد. پنل مدیریت هم فقط همان دکمه‌هایی را دارد که واقعاً لازم است.</p>
            </article>
            <article class="about-value about-value-yellow">
                <span class="about-value-num">۰۲</span>
                <span class="about-value-icon"><i class="bi bi-palette" aria-hidden="true"></i></span>
                <h3>هویت مستقل هر رستوران</h3>
                <p>منوی شما نباید شبیه کپی منوی رستوران بغلی باشد. هر رستوران قالب و رنگ خودش را دارد و می‌تواند ظاهر منو را با برندش هماهنگ کند؛ بدون اینکه داده‌ها یا قالب‌ها با کسی قاطی شوند.</p>
            </article>
            <article class="about-value about-value-ink">
                <span class="about-value-num">۰۳</span>
                <span class="about-value-icon"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
                <h3>امنیت و آرامش خیال</h3>
                <p>دسترسی‌ها دقیق کنترل می‌شوند؛ هر رستوران فقط اطلاعات خودش را می‌بیند و هیچ ثبت‌نام عمومی‌ای وجود ندارد. فرم‌ها اعتبارسنجی می‌شوند و اطلاعات با دقت نگهداری می‌شوند.</p>
            </article>
        </div>
    </div>
</section>

<section class="section about-numbers">
    <div class="container">
        <div class="numbers-strip">
            <div><b><?= fa_num(count($allTemplates)) ?></b><span>قالب با چیدمان متفاوت</span></div>
            <div><b><?= fa_num($provinceCount) ?></b><span>استان زیر پوشش</span></div>
            <div><b><?= fa_num(5) ?></b><span>قدم ساده تا منوی آنلاین</span></div>
            <div><b>۰</b><span>نیاز به نصب اپلیکیشن</span></div>
        </div>
    </div>
</section>

<section class="section gallery-cta-section about-cta">
    <div class="container">
        <div class="soft-cta">
            <div>
                <span class="section-kicker"><i></i> بیا آشنا شویم!</span>
                <h2>دوست داری منوی رستورانت را با هم بسازیم؟</h2>
                <p>فرم سفارش را پر کن یا مستقیم با ما تماس بگیر. هر سوالی هم داشته باشی، خوشحال می‌شویم جواب بدهیم.</p>
            </div>
            <div class="soft-cta-actions">
                <a class="btn btn-primary btn-lg" href="<?= e(url('order')) ?>">ثبت سفارش ساخت منو <span aria-hidden="true">←</span></a>
                <a class="btn btn-outline" href="<?= e(url('contact')) ?>">تماس با ما</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
