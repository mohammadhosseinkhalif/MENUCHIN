(function () {
    'use strict';

    var header = document.getElementById('siteHeader');
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('mainNav');
    var backdrop = document.getElementById('navBackdrop');

    function setNav(open) {
        if (!toggle || !nav) return;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.classList.toggle('is-open', open);
        nav.classList.toggle('is-open', open);
        if (backdrop) {
            backdrop.hidden = !open;
            backdrop.classList.toggle('is-open', open);
        }
        document.body.classList.toggle('nav-open', open);
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            setNav(toggle.getAttribute('aria-expanded') !== 'true');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () { setNav(false); });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setNav(false);
    });
    if (nav) {
        nav.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () { setNav(false); });
        });
    }
    window.addEventListener('resize', function () {
        if (window.innerWidth > 1020) setNav(false);
    });

    function onScroll() {
        if (header) header.classList.toggle('is-scrolled', window.scrollY > 12);
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // نمایش تدریجی بخش‌ها هنگام اسکرول
    var revealItems = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealItems.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
        revealItems.forEach(function (el) { io.observe(el); });
    } else {
        revealItems.forEach(function (el) { el.classList.add('is-visible'); });
    }

    // فیلتر شهرها بر اساس استان در فرم فهرست رستوران‌ها
    var provinceFilter = document.querySelector('[data-province-filter]');
    var cityFilter = document.querySelector('[data-city-options]');
    if (provinceFilter && cityFilter) {
        var allCityOptions = Array.prototype.slice.call(cityFilter.querySelectorAll('option'));
        var rebuildCities = function () {
            var selectedProvince = provinceFilter.value;
            var currentCity = cityFilter.value;
            cityFilter.innerHTML = '';
            allCityOptions.forEach(function (opt) {
                var optProvince = opt.getAttribute('data-province') || '';
                if (opt.value === '' || selectedProvince === '' || optProvince === selectedProvince) {
                    var copy = opt.cloneNode(true);
                    if (opt.value === currentCity) copy.selected = true;
                    cityFilter.appendChild(copy);
                }
            });
            if (cityFilter.value !== currentCity) cityFilter.value = '';
        };
        rebuildCities();
        provinceFilter.addEventListener('change', function () {
            cityFilter.value = '';
            rebuildCities();
        });
    }

    // کپی اطلاعات تماس (صفحه تماس با ما)
    var copyButtons = document.querySelectorAll('[data-copy]');
    if (copyButtons.length) {
        var toast = document.createElement('div');
        toast.className = 'copy-toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        document.body.appendChild(toast);
        var toastTimer = null;

        var showToast = function (message, isError) {
            toast.innerHTML = '<i class="bi ' + (isError ? 'bi-exclamation-circle' : 'bi-check-circle-fill') + '" aria-hidden="true"></i><span></span>';
            toast.querySelector('span').textContent = message;
            toast.classList.toggle('is-error', !!isError);
            toast.classList.add('is-show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () { toast.classList.remove('is-show'); }, 2200);
        };

        var legacyCopy = function (text) {
            var area = document.createElement('textarea');
            area.value = text;
            area.setAttribute('aria-hidden', 'true');
            area.style.position = 'fixed';
            area.style.top = '0';
            area.style.left = '0';
            area.style.width = '1px';
            area.style.height = '1px';
            area.style.padding = '0';
            area.style.border = '0';
            area.style.fontSize = '16px';
            area.style.opacity = '0';
            area.style.zIndex = '-1';
            document.body.appendChild(area);
            area.focus({ preventScroll: true });
            // در iOS Safari، readonly انتخاب متن را مختل می‌کند
            try { area.readOnly = false; area.removeAttribute('readonly'); } catch (e) {}
            try { area.select(); } catch (e) {}
            try { area.setSelectionRange(0, text.length); } catch (e) {}
            var ok = false;
            try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
            document.body.removeChild(area);
            return ok;
        };

        var copyText = function (text) {
            // اول روش همگام (روی HTTP و همه مرورگرها کار می‌کند و به دسترسی HTTPS نیاز ندارد)
            if (legacyCopy(text)) {
                return Promise.resolve(true);
            }
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                return navigator.clipboard.writeText(text).then(function () { return true; }).catch(function () { return false; });
            }
            return Promise.resolve(false);
        };

        copyButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var value = button.getAttribute('data-copy') || '';
                var label = button.getAttribute('data-copy-label') || 'اطلاعات';
                if (!value) return;
                var textEl = button.querySelector('.contact-copy-text');
                var iconEl = button.querySelector('.bi');
                copyText(value).then(function (ok) {
                    if (!ok) {
                        button.classList.add('is-error');
                        showToast('کپی انجام نشد؛ لطفاً متن را دستی کپی کنید.', true);
                        setTimeout(function () { button.classList.remove('is-error'); }, 1800);
                        return;
                    }
                    button.classList.add('is-copied');
                    if (textEl) textEl.textContent = 'کپی شد';
                    if (iconEl) iconEl.className = 'bi bi-check2';
                    showToast(label + ' کپی شد', false);
                    clearTimeout(button._copyTimer);
                    button._copyTimer = setTimeout(function () {
                        button.classList.remove('is-copied');
                        if (textEl) textEl.textContent = 'کپی';
                        if (iconEl) iconEl.className = 'bi bi-clipboard';
                    }, 2200);
                });
            });
        });
    }

    // بستن منوی موبایل با کلیک روی لینک‌های لنگری
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function () {
            var id = link.getAttribute('href');
            if (!id || id === '#') return;
            var target = document.querySelector(id);
            if (target) {
                setTimeout(function () {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 50);
            }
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
