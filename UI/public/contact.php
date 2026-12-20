<?php
$contact = config('contact');
$address = trim((string) ($contact['address'] ?? ''));
$addressText = $address !== '' ? $address : 'برای دریافت نشانی دفتر با ما تماس بگیرید.';
$instagramUrl = 'https://instagram.com/' . $contact['instagram'];
$pageTitle = 'تماس با ما | مشاوره ساخت منوی آنلاین رستوران | ' . config('name');
$pageDescription = 'برای مشاوره ساخت منوی دیجیتال رستوران یا کافه و ثبت سفارش با ' . config('name') . ' تماس بگیرید؛ تلفن، ایمیل، اینستاگرام و ساعات پاسخ‌گویی.';
$bodyClass = 'page-contact';
$copyBtn = function (string $value, string $label): string {
    return '<button class="contact-copy" type="button" data-copy="' . e($value) . '" data-copy-label="' . e($label) . '" aria-label="کپی ' . e($label) . '">'
        . '<i class="bi bi-clipboard" aria-hidden="true"></i><span class="contact-copy-text">کپی</span></button>';
};
require __DIR__ . '/header.php';
?>
<section class="page-hero page-hero-contact">
    <span class="page-hero-shape page-hero-shape-1" aria-hidden="true"></span>
    <span class="page-hero-shape page-hero-shape-2" aria-hidden="true"></span>
    <div class="container">
        <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?= e(url()) ?>">خانه</a><span>/</span><span>تماس با ما</span></nav>
        <div class="page-hero-copy">
            <span class="section-kicker"><i></i> تماس با ما</span>
            <h1>حرف بزنید!<br><span class="mark-yellow">ما گوش می‌دهیم.</span></h1>
            <p>برای سفارش ساخت منو، مشاوره انتخاب قالب یا هر سوال دیگری درباره خدمات <?= e(config('name')) ?>، از راه‌های زیر با ما در ارتباط باش. سعی می‌کنیم در سریع‌ترین زمان پاسخ دهیم.</p>
        </div>
    </div>
</section>

<section class="section contact-section">
    <div class="container contact-grid">
        <div class="contact-cards">
            <div class="contact-card contact-card-phone">
                <span class="contact-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                <a class="contact-body" href="tel:<?= e($contact['phone_raw']) ?>">
                    <span class="contact-label">تماس تلفنی</span>
                    <strong dir="ltr"><?= e($contact['phone']) ?></strong>
                    <small>برای مشاوره و ثبت سفارش تماس بگیرید.</small>
                </a>
                <div class="contact-actions">
                    <?= $copyBtn((string) $contact['phone'], 'شماره تلفن') ?>
                    <a class="contact-go contact-arrow" href="tel:<?= e($contact['phone_raw']) ?>" aria-label="تماس تلفنی"><span aria-hidden="true">←</span></a>
                </div>
            </div>
            <div class="contact-card">
                <span class="contact-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                <a class="contact-body" href="mailto:<?= e($contact['email']) ?>">
                    <span class="contact-label">ایمیل</span>
                    <strong dir="ltr"><?= e($contact['email']) ?></strong>
                    <small>برای ارسال لیست غذاها، تصاویر و درخواست‌ها</small>
                </a>
                <div class="contact-actions">
                    <?= $copyBtn((string) $contact['email'], 'ایمیل') ?>
                    <a class="contact-go contact-arrow" href="mailto:<?= e($contact['email']) ?>" aria-label="ارسال ایمیل"><span aria-hidden="true">←</span></a>
                </div>
            </div>
            <div class="contact-card">
                <span class="contact-icon" aria-hidden="true"><i class="bi bi-camera"></i></span>
                <a class="contact-body" href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener">
                    <span class="contact-label">اینستاگرام</span>
                    <strong dir="ltr">@<?= e($contact['instagram']) ?></strong>
                    <small>نمونه منوها و اخبار <?= e(config('name')) ?></small>
                </a>
                <div class="contact-actions">
                    <?= $copyBtn($instagramUrl, 'آدرس اینستاگرام') ?>
                    <a class="contact-go contact-arrow" href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener" aria-label="صفحه اینستاگرام"><span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="contact-card">
                <span class="contact-icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
                <div class="contact-body">
                    <span class="contact-label">ساعات پاسخ‌گویی</span>
                    <strong><?= e($contact['hours']) ?></strong>
                    <small>بیرون از این ساعت‌ها پیام بگذارید تا با شما تماس بگیریم.</small>
                </div>
                <div class="contact-actions">
                    
                </div>
            </div>
            <div class="contact-card contact-card-static">
                <span class="contact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                <div class="contact-body">
                    <span class="contact-label">نشانی دفتر</span>
                    <strong><?= e($addressText) ?></strong>
                    <small>بازدید حضوری با هماهنگی قبلی امکان‌پذیر است.</small>
                </div>
                <?php if ($address !== ''): ?>
                <div class="contact-actions">
                    <?= $copyBtn($address, 'نشانی دفتر') ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <aside class="contact-panel">
            <div class="contact-panel-dark">
                <span class="section-kicker section-kicker-yellow"><i></i> سریع‌ترین راه</span>
                <h2>می‌خواهی منوی رستورانت را بسازیم؟</h2>
                <p>لازم نیست اول تماس بگیری؛ فرم سفارش ساخت منو را پر کن تا کارشناسان ما با تو تماس بگیرند.</p>
                <ol class="contact-steps">
                    <li><span>۱</span> فرم سفارش را کامل کن</li>
                    <li><span>۲</span> ما برای هماهنگی تماس می‌گیریم</li>
                    <li><span>۳</span> منوی اختصاصی‌ات را تحویل بگیر</li>
                </ol>
                <a class="btn btn-yellow btn-lg btn-block" href="<?= e(url('order')) ?>">ثبت سفارش ساخت منو <span aria-hidden="true">←</span></a>
            </div>
            <div class="contact-panel-light">
                <span class="contact-panel-icon"><i class="bi bi-lightbulb" aria-hidden="true"></i></span>
                <h3>قبل از تماس این‌ها را آماده کن</h3>
                <ul>
                    <li>نام و شهر رستوران یا کافه</li>
                    <li>لیست غذاها و قیمت‌ها (حتی به‌صورت دست‌نویس یا عکس)</li>
                    <li>چند تصویر باکیفیت از غذاها و فضای رستوران</li>
                    <li>قالب و سبک رنگی که دوست داری</li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<section class="section contact-faq">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker"><i></i> قبل از تماس</span>
                <h2 class="section-title">شاید جواب سوالت<br>همین‌جا باشد!</h2>
            </div>
            <a class="btn btn-outline" href="<?= e(url('description')) ?>#faq">مشاهده همه سوالات متداول <span aria-hidden="true">←</span></a>
        </div>
        <div class="contact-faq-grid">
            <details class="faq-item" open>
                <summary><span class="faq-q-num">۱</span><span>ساخت منو چقدر هزینه دارد؟</span><i class="faq-plus" aria-hidden="true"></i></summary>
                <div class="faq-answer"><p>هزینه بسته به تعداد محصولات، قالب انتخابی و میزان شخصی‌سازی ظاهری متفاوت است. بعد از ثبت درخواست یا تماس با ما، قیمت را به‌صورت شفاف و قبل از شروع کار اعلام می‌کنیم.</p></div>
            </details>
            <details class="faq-item">
                <summary><span class="faq-q-num">۲</span><span>فقط عکس منو را دارم؛ می‌توانید منو را بسازید؟</span><i class="faq-plus" aria-hidden="true"></i></summary>
                <div class="faq-answer"><p>بله. لیست غذاها را حتی به‌صورت عکس دست‌نویس یا منوی کاغذی فعلی برای ما بفرستید. تیم ما اطلاعات را مرتب و در قالب انتخابی وارد می‌کند.</p></div>
            </details>
            <details class="faq-item">
                <summary><span class="faq-q-num">۳</span><span>بعد از تحویل منو، خودم می‌توانم قیمت‌ها را عوض کنم؟</span><i class="faq-plus" aria-hidden="true"></i></summary>
                <div class="faq-answer"><p>بله. برای هر رستوران یک پنل اختصاصی ساخته می‌شود که می‌توانید محصولات، قیمت‌ها و تصاویر را مدیریت کنید. تغییر قالب و تنظیمات ظاهری هم از طریق پشتیبانی انجام می‌شود.</p></div>
            </details>
        </div>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
