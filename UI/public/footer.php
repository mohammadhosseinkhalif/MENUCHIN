</main>
<?php
$appName = (string) config('name');
$appNameEn = (string) config('name_en');
$contact = config('contact');
$templateLinks = array_slice(templates_all(false, false), 0, 5);
?>
<footer class="site-footer">
    <div class="footer-glow" aria-hidden="true"></div>
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand-footer" href="<?= e(url()) ?>">
                <span class="brand-mark"><img src="<?= e(asset('img/brand/logo.png')) ?>" alt="<?= e($appName) ?>"></span>
                <span class="brand-text"><strong><?= e($appName) ?></strong><small><?= e($appNameEn) ?></small></span>
            </a>
            <p><?= e(config('description')) ?> منوی دیجیتال، سریع‌تر از همیشه در دسترس مشتری‌های شماست.</p>
            <div class="footer-socials">
                <a href="https://instagram.com/<?= e($contact['instagram']) ?>" target="_blank" rel="noopener" aria-label="اینستاگرام">اینستاگرام ↗</a>
                <a href="mailto:<?= e($contact['email']) ?>" aria-label="ایمیل"><?= e($contact['email']) ?></a>
            </div>
        </div>
        <div class="footer-col">
            <h3>دسترسی سریع</h3>
            <a href="<?= e(url()) ?>">صفحه اصلی</a>
            <a href="<?= e(url('templates')) ?>">گالری قالب‌ها</a>
            <a href="<?= e(url('restaurants')) ?>">رستوران‌ها</a>
            <a href="<?= e(url('order')) ?>">ثبت سفارش منو</a>
            <a href="<?= e(url('description')) ?>">توضیحات</a>
            <a href="<?= e(url('about')) ?>">درباره ما</a>
        </div>
        <div class="footer-col">
            <h3>قالب‌های محبوب</h3>
            <?php foreach ($templateLinks as $tpl): ?>
                <a href="<?= e($tpl['detail_url']) ?>"><?= e($tpl['name']) ?> <small><?= e($tpl['name_en']) ?></small></a>
            <?php endforeach; ?>
        </div>
        <div class="footer-col footer-contact">
            <h3>تماس با ما</h3>
            <a href="tel:<?= e($contact['phone_raw']) ?>" dir="ltr"><?= e($contact['phone']) ?></a>
            <span><?= e($contact['address']) ?></span>
            <span><?= e($contact['hours']) ?></span>
            <a class="footer-order" href="<?= e(url('order')) ?>">ساخت منوی اختصاصی ←</a>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© <?= fa_num(date('Y')) ?> تمام حقوق برای <?= e($appName) ?> محفوظ است.</span>
        <span>ساخته‌شده با <i class="bi bi-cup-hot" aria-hidden="true"></i> و کلی ذوق برای رستوران‌های ایرانی</span>
        <a href="<?= e(url('login')) ?>">ورود مدیران</a>
    </div>
</footer>
<script src="<?= e(asset('js/public.js')) ?>?v=<?= (int) @filemtime(dirname(__DIR__) . '/assets/js/public.js') ?>" defer></script>
<?php if (!empty($extraScripts)): foreach ($extraScripts as $src): ?>
<script src="<?= e($src) ?>" defer></script>
<?php endforeach; endif; ?>
</body>
</html>
