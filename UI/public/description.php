<?php
$allTemplates = templates_all(false, true);
$templateCount = count($allTemplates);
$contact = config('contact');

$services = [
    ['icon' => '<i class="bi bi-palette" aria-hidden="true"></i>', 'title' => 'قالب‌های متنوع', 'text' => 'از مینیمال و لاکچری تا کافه، سنتی و فست‌فود؛ قالبی که به روح برند شما نزدیک‌تر است را انتخاب کنید.'],
    ['icon' => '<i class="bi bi-palette-fill" aria-hidden="true"></i>', 'title' => 'شخصی‌سازی رنگ و ظاهر', 'text' => 'رنگ اصلی، رنگ مکمل، فونت، اندازه تصاویر و چیدمان محصولات را متناسب با هویت رستوران خود تنظیم کنید.'],
    ['icon' => '<i class="bi bi-phone" aria-hidden="true"></i>', 'title' => 'نمایش بهینه روی موبایل', 'text' => 'طراحی موبایل‌اول؛ مشتری بدون نصب هیچ اپلیکیشنی منوی شما را باز می‌کند و راحت انتخاب می‌کند.'],
    ['icon' => '<i class="bi bi-basket" aria-hidden="true"></i>', 'title' => 'مدیریت آسان محصولات', 'text' => 'دسته‌بندی بسازید، غذا اضافه کنید، قیمت و تصویر را تغییر دهید و محصول را فعال یا غیرفعال کنید.'],
    ['icon' => '<i class="bi bi-link-45deg" aria-hidden="true"></i>', 'title' => 'لینک اختصاصی منو', 'text' => 'هر رستوران یک نشانی مستقل دارد؛ آن را در اینستاگرام، بیو یا کارت ویزیت قرار دهید و مشتری را مستقیم به منو برسانید.'],
];

$steps = [
    ['num' => '۰۱', 'icon' => '<i class="bi bi-palette" aria-hidden="true"></i>', 'title' => 'انتخاب قالب', 'text' => 'از گالری قالب‌ها سبک موردعلاقه‌تان را انتخاب کنید.', 'class' => 'step-pink'],
    ['num' => '۰۲', 'icon' => '<i class="bi bi-pencil-square" aria-hidden="true"></i>', 'title' => 'ثبت مشخصات رستوران', 'text' => 'نام، شهر، آدرس و تلفن را ثبت کنید؛ فرم سفارش ساده است.', 'class' => 'step-violet'],
    ['num' => '۰۳', 'icon' => '<i class="bi bi-egg-fried" aria-hidden="true"></i>', 'title' => 'افزودن محصولات و تصاویر', 'text' => 'دسته‌بندی‌ها، غذاها، قیمت‌ها و عکس‌ها را وارد کنید.', 'class' => 'step-white'],
    ['num' => '۰۴', 'icon' => '<i class="bi bi-stars" aria-hidden="true"></i>', 'title' => 'آماده شدن منوی اختصاصی', 'text' => 'منوی شما با قالب و رنگ انتخابی آماده نمایش می‌شود.', 'class' => 'step-red'],
    ['num' => '۰۵', 'icon' => '<i class="bi bi-rocket-takeoff" aria-hidden="true"></i>', 'title' => 'دریافت لینک منو', 'text' => 'لینک اختصاصی را بگیرید و با مشتری‌ها به اشتراک بگذارید.', 'class' => 'step-ink'],
];

$advantages = [
    ['icon' => '<i class="bi bi-phone" aria-hidden="true"></i>', 'title' => 'بدون نیاز به نصب اپلیکیشن', 'text' => 'مشتری فقط روی لینک می‌زند و منو را در مرورگر موبایل می‌بیند؛ بدون دانلود، بدون ثبت‌نام.'],
    ['icon' => '<i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>', 'title' => 'به‌روزرسانی آنی قیمت‌ها', 'text' => 'قیمت یا موجودی یک غذا را عوض کنید؟ تغییر همان لحظه روی منو اعمال می‌شود.'],
    ['icon' => '<i class="bi bi-globe2" aria-hidden="true"></i>', 'title' => 'در دسترس از هر جا', 'text' => 'منوی دیجیتال همیشه همراه برند شماست؛ در اینستاگرام، گوگل یا گفت‌وگوی مستقیم با مشتری.'],
    ['icon' => '<i class="bi bi-gem" aria-hidden="true"></i>', 'title' => 'ظاهر حرفه‌ای و اختصاصی', 'text' => 'قالب‌ها مستقل از داده‌ها هستند؛ هر رستوران ظاهر ویژه خودش را دارد، بدون کپی‌شدن منو.'],
];

$faqs = [
    ['q' => 'منوی دیجیتال چه فرقی با عکس منو در اینستاگرام دارد؟', 'a' => 'در منوی دیجیتال، مشتری دسته‌بندی‌ها را می‌بیند، توضیح و ترکیبات هر غذا را می‌خواند، قیمت‌ها همیشه به‌روز است و لازم نیست برای دیدن بخش‌های مختلف بین چند استوری جابه‌جا شود. ظاهر منو هم با هویت برند شما هماهنگ است.'],
    ['q' => 'ساخت منو چقدر زمان می‌برد؟', 'a' => 'پس از ثبت درخواست، تیم ما اطلاعات رستوران و محصولات را بررسی می‌کند و منو را روی قالب انتخابی راه‌اندازی می‌کند. زمان دقیق به تعداد محصولات و آماده بودن تصاویر بستگی دارد و هنگام تماس به شما اعلام می‌شود.'],
    ['q' => 'آیا مشتری‌ها باید اپلیکیشن نصب کنند یا ثبت‌نام کنند؟', 'a' => 'خیر. منو یک صفحه وب سبک با لینک اختصاصی است. مشتری با هر گوشی یا رایانه‌ای آن را باز می‌کند و برای مشاهده منو نیازی به نصب اپلیکیشن یا ثبت‌نام ندارد.'],
    ['q' => 'می‌توانم بعداً رنگ، قالب یا محصولات را عوض کنم؟', 'a' => 'بله. از پنل رستوران می‌توانید محصولات و دسته‌بندی‌ها را مدیریت کنید. تغییر قالب و تنظیمات ظاهری هم از طریق پشتیبانی یا پنل مدیریت سامانه انجام می‌شود تا منوی شما همیشه تازه بماند.'],
    ['q' => 'آیا امکان سفارش آنلاین غذا وجود دارد؟', 'a' => 'سامانه فعلاً برای نمایش منو طراحی شده است؛ نه سبد خرید دارد و نه پرداخت آنلاین. تمرکز ما روی ساخت یک منوی دیجیتال سریع، زیبا و قابل مدیریت است.'],
    ['q' => 'چطور می‌توانم منوی دیجیتال سفارش بدهم؟', 'a' => 'وارد صفحه «ثبت سفارش منو» شوید، مشخصات رستوران، قالب و سبک رنگی موردعلاقه را وارد کنید. درخواست شما ذخیره می‌شود و کارشناسان ما برای هماهنگی با شما تماس می‌گیرند.'],
];
$pageTitle = 'امکانات ساخت منوی آنلاین رستوران و کافه | ' . config('name');
$pageDescription = 'امکانات ' . config('name') . ' برای ساخت منوی آنلاین رستوران: قالب‌های متنوع، شخصی‌سازی ظاهر، پنل مدیریت آسان، آدرس اختصاصی منو و سوالات متداول.';
$pageJsonLd = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($faq) => [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
        ], $faqs),
    ],
];
$bodyClass = 'page-description';
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-description">
    <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>توضیحات</span></nav>
        <div class="page-hero-copy">
            <span class="section-kicker"><i></i> توضیحات <?= e(config('name')) ?></span>
            <h1>ساخت منوی آنلاین رستوران؛<br><span class="mark-yellow">هر آنچه لازم است بدانید</span></h1>
            <p>امکانات سامانه منوچین، مسیر ساخت منوی دیجیتال، مزایای منوی آنلاین و پاسخ پرسش‌های رایج را یک‌جا در این صفحه بخوانید.</p>
        </div>
    </div>
</section>

<!-- ==================== SERVICES ==================== -->
<section class="section section-services" id="services">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker"><i></i> چرا <?= e(config('name')) ?>؟</span>
                <h2 class="section-title">یک منوی دیجیتال،<br>کلی دردسر کمتر!</h2>
            </div>
            <p class="section-lead">هر چیزی که برای نمایش حرفه‌ای غذاها و مدیریت راحت منو لازم دارید، یک‌جا و بدون پیچیدگی. تمرکز ما روی سه چیز است: سرعت، ظاهر و سادگی.</p>
        </div>

        <div class="services-grid">
            <article class="srv-card srv-main">
                <div class="srv-main-copy">
                    <span class="srv-icon srv-icon-yellow"><i class="bi bi-egg-fried" aria-hidden="true"></i></span>
                    <h3>منوی دیجیتال اختصاصی</h3>
                    <p style="color: white;" >منویی که فقط مال رستوران شماست؛ با نام، لوگو، رنگ‌ها و غذاهای خودتان. مشتری وارد لینک شما می‌شود و همه‌چیز را در یک صفحه می‌بیند.</p>
                    <ul class="srv-list">
                        <li>دسته‌بندی‌های دلخواه</li>
                        <li>عکس، توضیح و ترکیبات هر غذا</li>
                        <li>قیمت‌های همیشه به‌روز</li>
                    </ul>
                </div>
                <div class="srv-main-art" aria-hidden="true">
                    <div class="mini-phone">
                        <div class="mini-phone-top"><span></span><i></i></div>
                        <div class="mini-phone-hero">
                            <img src="<?= e(asset('img/food/burger.jpg')) ?>" alt="">
                            <div><b>برگرلند</b><small>منوی دیجیتال</small></div>
                        </div>
                        <div class="mini-chips"><span class="on">برگرها</span><span>پیتزا</span><span>نوشیدنی</span></div>
                        <div class="mini-item"><img src="<?= e(asset('img/food/burger.jpg')) ?>" alt=""><div><b>برگر دوبل</b><small>۲۸۵٬۰۰۰ تومان</small></div><i>+</i></div>
                        <div class="mini-item"><img src="<?= e(asset('img/food/pizza.jpg')) ?>" alt=""><div><b>پیتزا پپرونی</b><small>۲۴۵٬۰۰۰ تومان</small></div><i>+</i></div>
                        <div class="mini-item"><img src="<?= e(asset('img/food/fries.jpg')) ?>" alt=""><div><b>سیب‌زمینی تنوری</b><small>۹۵٬۰۰۰ تومان</small></div><i>+</i></div>
                    </div>
                    <span class="srv-badge srv-badge-1"><i class="bi bi-phone" aria-hidden="true"></i> موبایل‌اول</span>
                    <span class="srv-badge srv-badge-2"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> سریع</span>
                </div>
            </article>

            <article class="srv-card srv-yellow">
                <span class="srv-icon"><i class="bi bi-palette" aria-hidden="true"></i></span>
                <h3>قالب‌های متنوع</h3>
                <div class="srv-big"><?= fa_num($templateCount) ?> <small>قالب متفاوت</small></div>
                <p>از مینیمال و لاکچری تا کافه، سنتی، فست‌فود و دارک. هر قالب چیدمان مستقل خودش را دارد.</p>
                <a class="srv-link" href="<?= e(url('templates')) ?>">دیدن گالری قالب‌ها <span>←</span></a>
                <span class="srv-deco srv-deco-star" aria-hidden="true"><i class="bi bi-stars" aria-hidden="true"></i></span>
            </article>

            <article class="srv-card srv-white srv-custom">
                <span class="srv-icon"><i class="bi bi-palette-fill" aria-hidden="true"></i></span>
                <h3>شخصی‌سازی رنگ و ظاهر</h3>
                <p>رنگ اصلی، رنگ مکمل، فونت و اندازه تصاویر را با حال‌وهوای برند خودت هماهنگ کن.</p>
                <div class="swatches" aria-hidden="true">
                    <span style="--c:#5b2be0"></span><span style="--c:#ffd21e"></span><span style="--c:#ff3b4e"></span><span style="--c:#175a3d"></span><span style="--c:#12101b"></span>
                </div>
                <div class="theme-pill">سبک دلخواهت را پیدا کن <i class="bi bi-stars" aria-hidden="true"></i></div>
            </article>

            <article class="srv-card srv-white srv-manage">
                <span class="srv-icon"><i class="bi bi-basket" aria-hidden="true"></i></span>
                <h3>مدیریت آسان محصولات</h3>
                <p>اضافه کردن غذا، تغییر قیمت و فعال یا غیرفعال کردن آن، در چند ثانیه.</p>
                <div class="manage-mock" aria-hidden="true">
                    <div class="manage-row"><span class="manage-thumb"><img src="<?= e(asset('img/food/sushi.jpg')) ?>" alt=""></span><div><b>سوشی سالمون</b><small>۳۲۰٬۰۰۰ تومان</small></div><i class="toggle on"></i></div>
                    <div class="manage-row"><span class="manage-thumb"><img src="<?= e(asset('img/food/salad.jpg')) ?>" alt=""></span><div><b>سالاد فصل</b><small>۹۸٬۰۰۰ تومان</small></div><i class="toggle"></i></div>
                </div>
            </article>

            <article class="srv-card srv-ink srv-mobile">
                <span class="srv-icon srv-icon-dark"><i class="bi bi-phone" aria-hidden="true"></i></span>
                <h3>نمایش بهینه روی موبایل</h3>
                <p>بیشتر مشتری‌ها با گوشی منو را می‌بینند. همه قالب‌ها از قبل برای موبایل، تبلت و دسکتاپ تست شده‌اند.</p>
                <div class="signal-art" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
            </article>

            <article class="srv-card srv-linkcard">
                <div class="srv-linkcard-copy">
                    <span class="srv-icon srv-icon-yellow"><i class="bi bi-link-45deg" aria-hidden="true"></i></span>
                    <div>
                        <h3>لینک اختصاصی منو، برای همیشه همراه برند تو</h3>
                        <p>یک نشانی مستقل برای منوی رستوران؛ مناسب بیو اینستاگرام، کارت ویزیت، تابلو و پیام‌های مستقیم.</p>
                    </div>
                </div>
                <div class="browser-mock" aria-hidden="true">
                    <div class="browser-dots"><i></i><i></i><i></i></div>
                    <span class="browser-lock"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
                    <span class="browser-url"><b><?= e(config('name_en')) ?>.menu</b>/r/your-restaurant</span>
                    <span class="browser-tag">لینک اختصاصی شما</span>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ==================== HOW IT WORKS ==================== -->
<section class="section section-steps" id="how">
    <div class="container">
        <div class="section-head section-head-center">
            <span class="section-kicker"><i></i> مسیر ساده تا منوی اختصاصی</span>
            <h2 class="section-title">از ایده تا منوی آنلاین،<br>فقط در ۵ قدم!</h2>
            <p class="section-lead">لازم نیست با ابزارهای پیچیده طراحی سر و کله بزنید. مسیر ما ساده و شفاف است.</p>
        </div>
        <div class="steps-grid">
            <?php foreach ($steps as $i => $step): ?>
                <article class="step-card <?= e($step['class']) ?>">
                    <span class="step-num"><?= e($step['num']) ?></span>
                    <span class="step-icon"><?= $step['icon'] ?></span>
                    <h3><?= e($step['title']) ?></h3>
                    <p style="color: orange;" ><?= e($step['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="steps-cta">
            <span>آماده‌اید اولین قدم را بردارید؟</span>
            <a class="btn btn-primary" href="<?= e(url('order')) ?>">شروع کن، همین حالا! <span aria-hidden="true">←</span></a>
        </div>
    </div>
</section>

<!-- ==================== ADVANTAGES ==================== -->
<section class="section section-adv">
    <div class="container adv-grid">
        <div class="adv-visual">
            <div class="adv-image"><img src="<?= e(asset('img/food/interior.jpg')) ?>" alt="فضای گرم یک رستوران مدرن" loading="lazy"></div>
            <div class="adv-float adv-float-1"><span><i class="bi bi-link-45deg" aria-hidden="true"></i></span><div><b>یک لینک، همه‌چیز!</b><small>منوی شما همیشه آماده اشتراک‌گذاری است</small></div></div>
            <div class="adv-float adv-float-2"><span><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i></span><div><b>به‌روزرسانی آنی</b><small>قیمت جدید؟ همان لحظه روی منو</small></div></div>
            <span class="adv-sticker" aria-hidden="true">حرفه‌ای‌تر از همیشه!</span>
        </div>
        <div class="adv-content">
            <div class="section-head section-head-stack">
                <span class="section-kicker"><i></i> مزایای منوی دیجیتال</span>
                <h2 class="section-title">چرا رستوران‌دارها<br>عاشق منوی دیجیتال‌اند؟</h2>
                <p class="section-lead">منوی کاغذی تمام می‌شود، قیمت‌ها عوض می‌شوند و عکس‌ها کیفیت ندارند. منوی دیجیتال این مشکلات را برای همیشه حل می‌کند.</p>
            </div>
            <div class="adv-list">
                <?php foreach ($advantages as $adv): ?>
                    <article class="adv-card">
                        <span class="adv-icon"><?= $adv['icon'] ?></span>
                        <div>
                            <h3><?= e($adv['title']) ?></h3>
                            <p><?= e($adv['text']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FAQ ==================== -->
<section class="section section-faq" id="faq">
    <div class="container faq-grid">
        <div class="faq-intro">
            <span class="section-kicker"><i></i> سوالات متداول</span>
            <h2 class="section-title">هر چیزی که<br>می‌خواهی بدانی!</h2>
            <p class="section-lead">اگر جواب سؤالت را اینجا پیدا نکردی، خوشحال می‌شویم مستقیم با ما حرف بزنی.</p>
            <div class="faq-contact-card">
                <span class="faq-contact-icon"><i class="bi bi-chat-dots" aria-hidden="true"></i></span>
                <div>
                    <strong>هنوز سوالی داری؟</strong>
                    <p>با ما تماس بگیر یا پیام بگذار؛ در سریع‌ترین زمان پاسخ می‌دهیم.</p>
                    <div class="faq-contact-links">
                        <a href="tel:<?= e($contact['phone_raw']) ?>" dir="ltr"><?= e($contact['phone']) ?></a>
                        <a href="<?= e(url('contact')) ?>">صفحه تماس با ما</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="faq-list">
            <?php foreach ($faqs as $i => $faq): ?>
                <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
                    <summary><span class="faq-q-num"><?= fa_num($i + 1) ?></span><span><?= e($faq['q']) ?></span><i class="faq-plus" aria-hidden="true"></i></summary>
                    <div class="faq-answer"><p><?= e($faq['a']) ?></p></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
