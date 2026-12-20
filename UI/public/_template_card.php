<?php
/** کارت قالب برای گالری و بخش قالب‌های مشابه؛ متغیر $tpl باید تعریف شده باشد. */
$colors = array_values(array_filter($tpl['colors'] ?? [], 'is_hex_color'));
while (count($colors) < 3) { $colors[] = '#5b2be0'; }
$catLabels = template_categories();
$orderUrl = url('order?template=' . rawurlencode($tpl['slug']));
?>
<article class="gallery-card" style="--tc1:<?= e($colors[0]) ?>; --tc2:<?= e($colors[1]) ?>; --tc3:<?= e($colors[2]) ?>">
    <a class="gallery-preview" href="<?= e($tpl['detail_url']) ?>" aria-label="مشاهده جزئیات قالب <?= e($tpl['name']) ?>">
        <span class="gallery-cat"><?= e($catLabels[$tpl['category']] ?? 'قالب') ?></span>
        <span class="gallery-swatches" aria-hidden="true"><i style="background:<?= e($colors[0]) ?>"></i><i style="background:<?= e($colors[1]) ?>"></i><i style="background:<?= e($colors[2]) ?>"></i></span>
        <span class="gallery-frame">
            <span class="gallery-notch" aria-hidden="true"></span>
            <iframe src="<?= e($tpl['preview_url']) ?>" title="پیش‌نمایش زنده قالب <?= e($tpl['name']) ?>" loading="lazy" tabindex="-1" scrolling="no"></iframe>
        </span>
        <span class="gallery-hover-pill">مشاهده جزئیات <b aria-hidden="true">←</b></span>
    </a>
    <div class="gallery-body">
        <div class="gallery-title-row">
            <div>
                <h3><?= e($tpl['name']) ?> <small><?= e($tpl['name_en']) ?></small></h3>
                <span class="gallery-tagline"><?= e($tpl['tagline']) ?></span>
            </div>
            <span class="gallery-layout-pill"><?= e($tpl['layout']) ?></span>
        </div>
        <p class="gallery-desc"><?= e(excerpt($tpl['description'], 112)) ?></p>
        <div class="gallery-actions">
            <a class="btn btn-ink btn-sm" href="<?= e($tpl['detail_url']) ?>">جزئیات قالب</a>
            <a class="btn btn-outline btn-sm" href="<?= e($orderUrl) ?>">سفارش با این قالب</a>
            <a class="gallery-live-link" href="<?= e($tpl['preview_url']) ?>" target="_blank" rel="noopener">پیش‌نمایش زنده ↗</a>
        </div>
    </div>
</article>
