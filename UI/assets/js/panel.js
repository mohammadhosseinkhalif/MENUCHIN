(function () {
    'use strict';

    var sidebar = document.getElementById('panelSidebar');
    var toggle = document.getElementById('panelToggle');
    var more = document.getElementById('panelMobileMore');
    var overlay = document.getElementById('panelOverlay');

    function setSidebar(open) {
        if (!sidebar || !toggle) return;
        sidebar.classList.toggle('is-open', open);
        toggle.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (more) more.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (overlay) {
            overlay.hidden = !open;
            overlay.classList.toggle('is-open', open);
        }
        document.body.classList.toggle('panel-nav-open', open);
    }
    if (toggle) {
        toggle.addEventListener('click', function () {
            setSidebar(toggle.getAttribute('aria-expanded') !== 'true');
        });
    }
    if (more) {
        more.addEventListener('click', function () { setSidebar(true); });
    }
    if (overlay) overlay.addEventListener('click', function () { setSidebar(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setSidebar(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 1024) setSidebar(false); });
    if (sidebar) {
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { if (window.innerWidth <= 1024) setSidebar(false); });
        });
    }

    // تأیید عملیات حساس (حذف)
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var message = form.getAttribute('data-confirm') || 'از انجام این عملیات مطمئن هستید؟';
            if (!window.confirm(message)) e.preventDefault();
        });
    });

    // پیش‌نمایش زنده قالب در فرم رستوران
    var templateSelect = document.querySelector('[data-template-preview-select]');
    var previewFrame = document.getElementById('templatePreviewFrame');
    var previewLink = document.getElementById('templatePreviewLink');
    if (templateSelect && previewFrame) {
        templateSelect.addEventListener('change', function () {
            var option = templateSelect.options[templateSelect.selectedIndex];
            var src = option ? option.getAttribute('data-preview') : '';
            if (src) {
                previewFrame.src = src;
                if (previewLink) previewLink.href = src;
            }
        });
    }

    // پر کردن رنگ‌ها از پیش‌تنظیم‌ها
    var presetSelect = document.querySelector('[data-theme-preset]');
    if (presetSelect) {
        presetSelect.addEventListener('change', function () {
            var option = presetSelect.options[presetSelect.selectedIndex];
            var raw = option ? option.getAttribute('data-colors') : '';
            if (!raw) return;
            try {
                var colors = JSON.parse(raw);
                ['primary', 'accent', 'bg', 'text'].forEach(function (key) {
                    var input = document.querySelector('[data-color-input="' + key + '"]');
                    if (input && colors[key]) input.value = colors[key];
                });
            } catch (err) { /* مقدار نامعتبر نادیده گرفته می‌شود */ }
        });
    }

    // فیلتر شهرها بر اساس استان در فرم‌های پنل
    var adminProvince = document.querySelector('[data-province-select]');
    var adminCity = document.querySelector('[data-city-select]');
    if (adminProvince && adminCity) {
        var allCities = Array.prototype.slice.call(adminCity.querySelectorAll('option'));
        var syncCities = function () {
            var provinceId = adminProvince.value;
            var current = adminCity.value;
            adminCity.innerHTML = '';
            allCities.forEach(function (opt) {
                if (opt.value === '' || !provinceId || opt.getAttribute('data-province') === provinceId) {
                    var copy = opt.cloneNode(true);
                    if (opt.value === current) copy.selected = true;
                    adminCity.appendChild(copy);
                }
            });
            if (adminCity.value !== current) adminCity.value = '';
        };
        syncCities();
        adminProvince.addEventListener('change', function () {
            adminCity.value = '';
            syncCities();
        });
    }

    // پیش‌نمایش تصویر آپلودی
    document.querySelectorAll('input[type=file][data-image-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.getAttribute('data-image-preview'));
            if (!target || !input.files || !input.files[0]) return;
            var file = input.files[0];
            if (!file.type || file.type.indexOf('image/') !== 0) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                if (target.tagName === 'IMG') target.src = e.target.result;
                else target.style.backgroundImage = 'url(' + e.target.result + ')';
            };
            reader.readAsDataURL(file);
        });
    });

    // ============================================================
    // بهینه‌سازی پیش‌نمایش موبایلی قالب‌ها
    // نمایش کامل محتوای هر قالب داخل قاب گوشی با زوم‌اوت خودکار
    // ============================================================
    var PREVIEW_FRAME_SELECTOR = '.phone iframe, .gallery-frame iframe, .detail-phone iframe, .profile-phone iframe, .order-preview-phone iframe, .tpl-phone iframe, .form-preview-phone iframe, .tpl-admin-phone iframe';

    function fitPreviewFrame(frame) {
        var host = frame.parentElement;
        if (!host) return;
        var doc = null;
        try { doc = frame.contentDocument; } catch (e) { return; }
        if (!doc || !doc.documentElement) return;

        var cs = window.getComputedStyle(host);
        var padTop = parseFloat(cs.paddingTop) || 0;
        var padRight = parseFloat(cs.paddingRight) || 0;
        var padBottom = parseFloat(cs.paddingBottom) || 0;
        var padLeft = parseFloat(cs.paddingLeft) || 0;
        var fitW = host.clientWidth - padLeft - padRight;
        var fitH = host.clientHeight - padTop - padBottom;
        if (fitW <= 1 || fitH <= 1) return;

        // عرض واقعی موبایل؛ چیدمان و اندازه اجزا حفظ می‌شود و فقط مقیاس بر اساس عرض کادر تنظیم می‌شود
        var contentW = 360;

        frame.style.position = 'absolute';
        frame.style.transformOrigin = 'top left';
        frame.style.transform = 'none';
        frame.style.left = '0px';
        frame.style.top = '0px';
        frame.style.width = contentW + 'px';
        frame.style.height = '1px';

        var scale = fitW / contentW;
        if (!scale || scale <= 0) return;
        if (scale > 1) scale = 1;

        var displayW = contentW * scale;
        var frameH = Math.ceil(fitH / scale);

        frame.style.width = contentW + 'px';
        frame.style.height = frameH + 'px';
        frame.style.left = (padLeft + (fitW - displayW) / 2) + 'px';
        frame.style.top = padTop + 'px';
        frame.style.transform = 'scale(' + scale + ')';

        // transform: scale گردی گوشه iframe را هم کوچک می‌کند؛ آن را تقسیم بر scale می‌کنیم تا گردی نهایی با گردی قاب برابر بماند
        frame.style.borderRadius = '';
        var baseRadius = window.getComputedStyle(frame).borderRadius;
        if (baseRadius && baseRadius !== '0px') {
            frame.style.borderRadius = baseRadius.split('/').map(function (side) {
                return side.trim().split(/\s+/).map(function (value) {
                    var px = parseFloat(value);
                    return px > 0 ? (px / scale) + 'px' : value;
                }).join(' ');
            }).join(' / ');
        }
    }

    var previewFrames = Array.prototype.slice.call(document.querySelectorAll(PREVIEW_FRAME_SELECTOR));
    var previewReflowTimer = null;

    function refitPreviewFrames() {
        previewFrames.forEach(function (frame) { fitPreviewFrame(frame); });
    }

    function watchPreviewFrame(frame) {
        var pending = false;
        var queueFit = function () {
            if (pending) return;
            pending = true;
            window.setTimeout(function () {
                pending = false;
                fitPreviewFrame(frame);
            }, 60);
        };
        frame.addEventListener('load', function () {
            fitPreviewFrame(frame);
            queueFit();
            var doc = null;
            try { doc = frame.contentDocument; } catch (e) { return; }
            if (!doc) return;
            if (doc.fonts && doc.fonts.ready && typeof doc.fonts.ready.then === 'function') {
                doc.fonts.ready.then(function () { fitPreviewFrame(frame); });
            }
            doc.querySelectorAll('img').forEach(function (img) {
                if (!img.complete) img.addEventListener('load', queueFit);
            });
            window.setTimeout(function () { fitPreviewFrame(frame); }, 350);
        });
        try {
            if (frame.contentDocument && frame.contentDocument.readyState === 'complete') {
                fitPreviewFrame(frame);
                queueFit();
            }
        } catch (e) { /* پیش‌نمایشی که هنوز بارگذاری نشده است */ }
    }

    previewFrames.forEach(watchPreviewFrame);

    window.addEventListener('resize', function () {
        if (previewReflowTimer) return;
        previewReflowTimer = window.setTimeout(function () {
            previewReflowTimer = null;
            refitPreviewFrames();
        }, 120);
    });
})();
