(function () {
    'use strict';

    // پیش‌نمایش زنده قالب انتخاب‌شده
    var templateSelect = document.querySelector('[data-template-select]');
    var previewFrame = document.getElementById('templatePreview');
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

    // پیش‌نمایش تصویر لوگو و پس‌زمینه قبل از آپلود
    document.querySelectorAll('input[type=file][data-image-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.getAttribute('data-image-preview'));
            if (!target || !input.files || !input.files[0]) return;
            var file = input.files[0];
            if (!file.type || file.type.indexOf('image/') !== 0) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                target.style.backgroundImage = 'url(' + e.target.result + ')';
                target.innerHTML = '';
            };
            reader.readAsDataURL(file);
        });
    });

    // انتخاب استان و نمایش شهرهای همان استان
    var provinceSelect = document.getElementById('province_id');
    var citySelect = document.getElementById('city_id');
    var cities = Array.isArray(window.MENUCHIN_CITIES) ? window.MENUCHIN_CITIES : [];

    function refreshCities() {
        if (!provinceSelect || !citySelect || !cities.length) return;
        var provinceId = parseInt(provinceSelect.value, 10) || 0;
        var currentCity = citySelect.value;
        citySelect.innerHTML = '';
        var first = document.createElement('option');
        first.value = '';
        first.textContent = provinceId ? 'انتخاب شهر' : 'ابتدا استان را انتخاب کنید';
        citySelect.appendChild(first);
        if (!provinceId) return;
        var found = false;
        cities.forEach(function (city) {
            if (city.province_id !== provinceId) return;
            var opt = document.createElement('option');
            opt.value = String(city.id);
            opt.textContent = city.name;
            if (String(city.id) === currentCity) {
                opt.selected = true;
                found = true;
            }
            citySelect.appendChild(opt);
        });
        if (!found && currentCity) citySelect.value = '';
    }

    if (provinceSelect && citySelect) {
        refreshCities();
        provinceSelect.addEventListener('change', refreshCities);
    }
})();
