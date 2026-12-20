        </div>
    </div>
</div>
<nav class="panel-mobile-nav" aria-label="دسترسی سریع پنل">
    <?php foreach ($mobileNav as $m): ?>
        <a class="panel-mobile-link<?= $m['active'] ? ' is-active' : '' ?>" href="<?= e($m['href']) ?>"<?= $m['active'] ? ' aria-current="page"' : '' ?>>
            <?= $m['icon'] ?>
            <span><?= e($m['label']) ?></span>
            <?php if (!empty($m['badge'])): ?><b class="panel-nav-badge"><?= fa_num($m['badge']) ?></b><?php endif; ?>
        </a>
    <?php endforeach; ?>
    <button class="panel-mobile-link" id="panelMobileMore" type="button" aria-controls="panelSidebar" aria-expanded="false">
        <i class="bi bi-list" aria-hidden="true"></i>
        <span>بیشتر</span>
    </button>
</nav>
<script src="<?= e(asset('js/panel.js')) ?>" defer></script>
</body>
</html>
