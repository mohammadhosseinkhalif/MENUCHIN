<?php
/**
 * موتور قالب‌ها
 * هر قالب یک پوشه مستقل در Templates دارد: template.json + template.php + style.css
 * افزودن قالب جدید فقط با ساخت همین سه فایل انجام می‌شود و نیازی به تغییر هسته نیست.
 */

function templates_dir(): string
{
    return dirname(__DIR__) . '/UI/themes';
}

function theme_presets(): array
{
    return [
        'energy' => ['label' => 'انرژی بنفش', 'primary' => '#5b2be0', 'accent' => '#ffd21e', 'bg' => '#fff9ee', 'text' => '#17131f', 'swatch' => ['#5b2be0', '#ffd21e', '#17131f']],
        'grill'  => ['label' => 'آتش و زرد', 'primary' => '#e02b3d', 'accent' => '#ffc928', 'bg' => '#fffaf4', 'text' => '#1b1414', 'swatch' => ['#e02b3d', '#ffc928', '#1b1414']],
        'forest' => ['label' => 'جنگل و طلا', 'primary' => '#175a3d', 'accent' => '#d4a72c', 'bg' => '#f8f5ec', 'text' => '#16251d', 'swatch' => ['#175a3d', '#d4a72c', '#f8f5ec']],
        'night'  => ['label' => 'شب و نئون', 'primary' => '#f5c518', 'accent' => '#ff4d6d', 'bg' => '#100e18', 'text' => '#f8f4ea', 'swatch' => ['#100e18', '#f5c518', '#ff4d6d']],
        'ocean'  => ['label' => 'اقیانوس', 'primary' => '#0b6e99', 'accent' => '#ffb703', 'bg' => '#f4faff', 'text' => '#102a36', 'swatch' => ['#0b6e99', '#ffb703', '#f4faff']],
        'coffee' => ['label' => 'کافه و کارامل', 'primary' => '#6f4e37', 'accent' => '#e0a458', 'bg' => '#fbf5ec', 'text' => '#2b1d14', 'swatch' => ['#6f4e37', '#e0a458', '#fbf5ec']],
        'rose'   => ['label' => 'رز و طلایی', 'primary' => '#b4235a', 'accent' => '#f0b84b', 'bg' => '#fff7f8', 'text' => '#2b121b', 'swatch' => ['#b4235a', '#f0b84b', '#2b121b']],
        'mono'   => ['label' => 'سیاه و سفید', 'primary' => '#17151f', 'accent' => '#ffd21e', 'bg' => '#ffffff', 'text' => '#17151f', 'swatch' => ['#17151f', '#ffd21e', '#ffffff']],
    ];
}

function theme_fonts(): array
{
    return [
        'vazir'  => ['label' => 'وزیرمتن (مدرن)', 'family' => "'Vazirmatn', Tahoma, sans-serif"],
        'lalezar' => ['label' => 'لاله‌زار (عنوان‌های پرانرژی)', 'family' => "'Lalezar', 'Vazirmatn', Tahoma, sans-serif"],
        'naskh'  => ['label' => 'نسخ (کلاسیک و رسمی)', 'family' => "'Noto Naskh Arabic', 'Vazirmatn', Tahoma, serif"],
    ];
}

function template_categories(): array
{
    return [
        'minimal'    => 'مینیمال',
        'modern'     => 'مدرن',
        'luxury'     => 'لاکچری',
        'cafe'       => 'کافه',
        'fastfood'   => 'فست‌فود',
        'traditional'=> 'سنتی',
        'classic'    => 'کلاسیک',
        'creative'   => 'خلاقانه',
        'dark'       => 'تیره',
    ];
}

function template_default_meta(string $slug): array
{
    return [
        'slug'           => $slug,
        'name'           => $slug,
        'name_en'        => $slug,
        'tagline'        => '',
        'category'       => 'creative',
        'layout'         => '',
        'description'    => '',
        'features'       => [],
        'colors'         => ['#17151f', '#ffd21e'],
        'order'          => 99,
        'defaults'       => [
            'primary' => '#17151f', 'accent' => '#ffd21e', 'bg' => '#ffffff', 'text' => '#17151f',
            'font' => 'vazir', 'image_size' => 'md', 'product_layout' => 'grid', 'category_style' => 'pills',
        ],
    ];
}

function template_read_meta(string $slug): ?array
{
    if (!valid_slug($slug)) {
        return null;
    }
    $dir = templates_dir() . '/' . $slug;
    $json = $dir . '/template.json';
    $php = $dir . '/template.php';
    if (!is_file($json) || !is_file($php)) {
        return null;
    }
    $data = json_decode((string) file_get_contents($json), true);
    if (!is_array($data)) {
        return null;
    }
    $meta = array_merge(template_default_meta($slug), $data);
    $meta['slug'] = $slug;
    $meta['path'] = $dir;
    $meta['css_url'] = url('UI/themes/' . $slug . '/style.css');
    $meta['preview_url'] = url('templates/' . $slug . '/preview');
    $meta['detail_url'] = url('templates/' . $slug);
    $meta['defaults'] = array_merge(template_default_meta($slug)['defaults'], is_array($data['defaults'] ?? null) ? $data['defaults'] : []);
    return $meta;
}

/** ذخیره/به‌روزرسانی قالب‌های موجود در جدول templates */
function sync_templates(array $metas): void
{
    foreach ($metas as $meta) {
        q(
            'INSERT INTO templates (slug, name, tagline, category, layout, description, is_active)
             VALUES (?, ?, ?, ?, ?, ?, 1)
             ON DUPLICATE KEY UPDATE name = VALUES(name), tagline = VALUES(tagline), category = VALUES(category),
             layout = VALUES(layout), description = VALUES(description)',
            [$meta['slug'], $meta['name'], $meta['tagline'], $meta['category'], $meta['layout'], $meta['description']]
        );
    }
}

/**
 * فهرست همه قالب‌ها از روی پوشه‌ها.
 * با $sync=true قالب‌های جدید به‌صورت خودکار در دیتابیس ثبت می‌شوند.
 */
function templates_all(bool $sync = true, bool $onlyActive = true): array
{
    static $cache = [];
    $key = ($sync ? '1' : '0') . ($onlyActive ? '1' : '0');
    if (isset($cache[$key])) {
        return $cache[$key];
    }
    $base = templates_dir();
    $metas = [];
    foreach (glob($base . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
        $slug = basename($dir);
        if ($slug === '_shared' || $slug[0] === '.') {
            continue;
        }
        $meta = template_read_meta($slug);
        if ($meta) {
            $metas[$slug] = $meta;
        }
    }
    try {
        if ($sync) {
            sync_templates($metas);
        }
        // وضعیت فعال/غیرفعال بودن قالب‌ها همیشه از دیتابیس خوانده می‌شود
        // تا نتیجه برای همه کاربران و همه صفحات یکسان باشد.
        $rows = q_all('SELECT slug, id, is_active FROM templates');
        foreach ($rows as $row) {
            if (isset($metas[$row['slug']])) {
                $metas[$row['slug']]['id'] = (int) $row['id'];
                $metas[$row['slug']]['is_active'] = (int) $row['is_active'];
            }
        }
    } catch (Throwable $e) {
        // اگر جدول قالب‌ها هنوز ساخته نشده، فهرست فایل‌ها همچنان قابل استفاده است.
    }
    uasort($metas, fn($a, $b) => ($a['order'] <=> $b['order']) ?: strcmp($a['slug'], $b['slug']));
    if ($onlyActive) {
        $metas = array_filter($metas, fn($m) => !isset($m['is_active']) || (int) $m['is_active'] === 1);
    }
    return $cache[$key] = array_values($metas);
}

function template_get(string $slug, bool $onlyActive = false): ?array
{
    $meta = template_read_meta($slug);
    if (!$meta) {
        return null;
    }
    if ($onlyActive) {
        try {
            $active = q_val('SELECT is_active FROM templates WHERE slug = ?', [$slug]);
            if ($active !== false && (int) $active !== 1) {
                return null;
            }
        } catch (Throwable $e) {
        }
    }
    return $meta;
}

/** ترکیب تنظیمات ظاهری رستوران با پیش‌فرض‌های قالب */
function theme_resolve(?array $restaurant, array $meta): array
{
    $d = $meta['defaults'];
    $r = $restaurant ?: [];
    $fonts = array_keys(theme_fonts());
    $font = $r['theme_font'] ?? '';
    return [
        'primary'         => clean_color($r['theme_primary'] ?? '', $d['primary']),
        'accent'          => clean_color($r['theme_accent'] ?? '', $d['accent']),
        'bg'              => clean_color($r['theme_bg'] ?? '', $d['bg']),
        'text'            => clean_color($r['theme_text'] ?? '', $d['text']),
        'font'            => in_array($font, $fonts, true) ? $font : $d['font'],
        'image_size'      => in_array($r['theme_image_size'] ?? '', ['sm', 'md', 'lg'], true) ? $r['theme_image_size'] : $d['image_size'],
        'product_layout'  => in_array($r['theme_product_layout'] ?? '', ['grid', 'list'], true) ? $r['theme_product_layout'] : $d['product_layout'],
        'category_style'  => in_array($r['theme_category_style'] ?? '', ['pills', 'tabs', 'plain'], true) ? $r['theme_category_style'] : $d['category_style'],
    ];
}

/** هویت نمایشی هر قالب: کافه، فست‌فود، رستوران لوکس، سنتی و مدرن */
function template_demo_identity_key(string $slug): string
{
    return match ($slug) {
        'coffee' => 'cafe',
        'fastfood' => 'fastfood',
        'luxury', 'imagefocus' => 'luxury',
        'traditional', 'classic', 'list' => 'traditional',
        default => 'modern',
    };
}

/** داده‌های نمایشی اختصاصی هر نوع کسب‌وکار برای پیش‌نمایش قالب‌ها */
function template_demo_identity(string $key): array
{
    $food = fn(string $name) => 'UI/assets/img/food/' . $name . '.jpg';
    $demo = fn(string $name) => 'UI/assets/img/demo/' . $name . '.jpg';
    $p = function (int $id, string $name, string $desc, int $price, string $img, array $ingredients, bool $featured = false) use ($food) {
        return [
            'id' => $id, 'category_id' => 0, 'name' => $name, 'description' => $desc,
            'ingredients' => implode('، ', $ingredients), 'price' => $price, 'is_featured' => $featured ? 1 : 0,
            'is_active' => 1, 'image' => $food($img), 'image_url' => asset('img/food/' . $img . '.jpg'), 'sort_order' => 0,
        ];
    };
    $identities = [
        'cafe' => [
            'restaurant' => [
                'name' => 'کافه نارنج', 'cuisine' => 'کافه و قهوه تخصصی',
                'description' => 'قهوه‌های تازه‌دم، نوشیدنی‌های دست‌ساز و کیک‌های روز؛ چند قدم تا یک فنجان آرامش.',
                'logo' => $demo('logo-cafe'), 'menu_bg' => $demo('bg-cafe'),
                'phone' => '۰۲۱-۸۸۷۷۶۶۵۵', 'address' => 'تهران، خیابان ولیعصر، کوچه نارنج',
                'working_hours' => 'هر روز ۸ صبح تا ۲۳',
            ],
            'categories' => [
                ['id' => 100, 'name' => 'قهوه تخصصی', 'description' => 'با دانه‌های عربیکای تازه رست‌شده', 'products' => [
                    $p(1, 'کاپوچینو', 'اسپرسو دبل با شیر بخارپز و فوم مخملی.', 95000, 'cappuccino', ['اسپرسو', 'شیر', 'فوم شیر'], true),
                    $p(2, 'لاته هنری', 'اسپرسو نرم با شیر داغ و طراحی لاته دستی.', 105000, 'cafe-latte', ['اسپرسو', 'شیر']),
                    $p(3, 'فلات‌وایت', 'دو شات اسپرسو با شیر مخملی و طعمی متعادل.', 98000, 'cafe-flatwhite', ['اسپرسو', 'شیر']),
                    $p(4, 'آیس آمریکانو', 'قهوه سرد و شفاف با یخ فراوان؛ خنک و بیدارکننده.', 85000, 'cafe-iced-americano', ['اسپرسو', 'آب', 'یخ']),
                ]],
                ['id' => 101, 'name' => 'نوشیدنی‌های ویژه', 'description' => 'ترکیب‌های دست‌ساز کافه', 'products' => [
                    $p(5, 'موکا شکلاتی', 'اسپرسو با شکلات تلخ، شیر داغ و خامه فرم‌گرفته.', 115000, 'cafe-mocha', ['اسپرسو', 'شکلات تلخ', 'شیر', 'خامه'], true),
                    $p(6, 'لیموناد نعنا', 'لیموی تازه، نعنا، عسل و آب گازدار.', 85000, 'lemonade', ['لیمو', 'نعنا', 'عسل', 'آب گازدار']),
                ]],
                ['id' => 102, 'name' => 'کیک و دسر', 'description' => 'تازه از فر، هر روز صبح', 'products' => [
                    $p(7, 'کیک شکلاتی', 'کیک مرطوب شکلاتی با گاناش تلخ و خامه تازه.', 145000, 'dessert', ['شکلات تلخ', 'کره', 'تخم‌مرغ', 'خامه'], true),
                    $p(8, 'تارت شکلاتی', 'تارت شکلاتی فانتزی با خامه شکلاتی و خلال شکلات.', 135000, 'dessert-brownie', ['شکلات', 'خامه', 'کره']),
                ]],
                ['id' => 103, 'name' => 'صبحانه و بشقاب سبک', 'description' => 'برای عصرانه‌های کنار قهوه', 'products' => [
                    $p(9, 'پنکیک عسلی', 'پنکیک پفکی با عسل طبیعی، کره و میوه فصل.', 135000, 'breakfast', ['آرد', 'شیر', 'تخم‌مرغ', 'عسل'], true),
                    $p(10, 'سالاد فصل کافه', 'سبزیجات تازه فصل با سس مخصوص کافه.', 118000, 'salad', ['کاهو', 'گوجه', 'خیار', 'زیتون']),
                    $p(11, 'سیب‌زمینی تنوری', 'سیب‌زمینی سرخ‌شده با پنیر پارمزان، سیر تازه و آویشن.', 85000, 'fries', ['سیب‌زمینی', 'پنیر پارمزان', 'سیر', 'آویشن']),
                ]],
            ],
        ],
        'fastfood' => [
            'restaurant' => [
                'name' => 'برگرلند', 'cuisine' => 'برگر، پیتزا و ساندویچ',
                'description' => 'برگرهای آبدار دست‌ساز، پیتزای داغ و سیب‌زمینی ترد؛ سریع، تازه و خوشمزه.',
                'logo' => $demo('logo-fastfood'), 'menu_bg' => $demo('bg-fastfood'),
                'phone' => '۰۲۱-۹۹۸۸۷۷۶۶', 'address' => 'تهران، خیابان آزادی، پلاک ۱۲',
                'working_hours' => 'هر روز ۱۱ صبح تا ۲ بامداد',
            ],
            'categories' => [
                ['id' => 100, 'name' => 'برگر', 'description' => 'دست‌ساز با گوشت تازه', 'products' => [
                    $p(1, 'برگر دوبل مخصوص', 'دو لایه گوشت چرخ‌کرده دست‌ساز، چدار مذاب، سس مخصوص و نان بریوش.', 285000, 'burger', ['گوشت گوسفندی', 'پنیر چدار', 'کاهو', 'گوجه', 'سس مخصوص'], true),
                    $p(2, 'چیزبرگر کلاسیک', 'گوشت گریل‌شده، پنیر چدار، ترشی خیار، کاهو و گوجه تازه.', 225000, 'burger-classic', ['گوشت', 'پنیر چدار', 'ترشی', 'کاهو', 'گوجه']),
                ]],
                ['id' => 101, 'name' => 'پیتزا', 'description' => 'خمیر دست‌ساز با تخمیر طولانی', 'products' => [
                    $p(3, 'پیتزا پپرونی', 'خمیر تخمیر طولانی، سس گوجه خانگی، پنیر موزارلا و پپرونی تند.', 245000, 'pizza', ['خمیر دست‌ساز', 'سس گوجه', 'موزارلا', 'پپرونی'], true),
                    $p(4, 'پیتزا چهار پنیر', 'ترکیب چهار پنیر با موزارلا، پارمزان، گورگونزولا و پنیر بلو.', 255000, 'pizza-margherita', ['خمیر دست‌ساز', 'سس گوجه', 'چهار نوع پنیر']),
                ]],
                ['id' => 102, 'name' => 'ساید و اسنک', 'description' => 'ترد و داغ، بهترین همراه برگر', 'products' => [
                    $p(5, 'سیب‌زمینی پنیری', 'سیب‌زمینی سرخ‌شده با پنیر پارمزان، سیر تازه و ادویه مخصوص.', 95000, 'fries', ['سیب‌زمینی', 'پنیر پارمزان', 'سیر', 'آویشن'], true),
                    $p(6, 'سیب‌زمینی ویژه', 'سیب‌زمینی با سس چدار، پنیر مذاب و ترشی خردشده.', 110000, 'fries-special', ['سیب‌زمینی', 'سس چدار', 'ترشی خیار']),
                ]],
                ['id' => 103, 'name' => 'نوشیدنی', 'description' => 'خنک و گازدار', 'products' => [
                    $p(7, 'لیموناد نعنا', 'لیموی تازه، نعنا، عسل و آب گازدار.', 75000, 'lemonade', ['لیمو', 'نعنا', 'عسل', 'آب گازدار']),
                ]],
            ],
        ],
        'luxury' => [
            'restaurant' => [
                'name' => 'رستوران لومینا', 'cuisine' => 'فاین‌داینینگ و آشپزی اروپایی',
                'description' => 'تجربه‌ای از آشپزی اصیل با بهترین مواد اولیه؛ استیک، سوشی و طعم‌هایی که به یاد می‌مانند.',
                'logo' => $demo('logo-luxury'), 'menu_bg' => $demo('bg-luxury'),
                'phone' => '۰۲۱-۲۲۳۳۴۴۵۵', 'address' => 'تهران، خیابان فرشته، مجتمع لومینا',
                'working_hours' => 'هر شب ۱۹ تا ۲۴',
            ],
            'categories' => [
                ['id' => 100, 'name' => 'پیش‌غذا', 'description' => 'آغاز یک تجربه به‌یادماندنی', 'products' => [
                    $p(1, 'سالاد مدیترانه‌ای', 'سبزیجات تازه فصل، پنیر فتا، زیتون و سس بالزامیک خانگی.', 185000, 'salad', ['کاهو', 'گوجه گیلاسی', 'پنیر فتا', 'آووکادو', 'زیتون'], true),
                    $p(2, 'سیب‌زمینی ترافل', 'سیب‌زمینی تازه با روغن ترافل، پارمزان و آویشن.', 165000, 'fries', ['سیب‌زمینی', 'روغن ترافل', 'پارمزان', 'آویشن']),
                ]],
                ['id' => 101, 'name' => 'غذای اصلی', 'description' => 'انتخاب‌های ویژه سرآشپز', 'products' => [
                    $p(3, 'استیک گریل', 'راسته گوسفندی گریل‌شده با کره گیاهی، رزماری و سیب‌زمینی کارامل.', 890000, 'steak', ['راسته گوسفندی', 'کره', 'رزماری', 'سیب‌زمینی'], true),
                    $p(4, 'سوشی سالمون', 'رول سالمون تازه با برنج سوشی، آووکادو و سس سویا.', 520000, 'sushi', ['سالمون', 'برنج سوشی', 'آووکادو', 'خیار'], true),
                    $p(5, 'پاستا آرابیاتا', 'پاستای تازه با سس گوجه، سیر، فلفل تند و ریحان.', 340000, 'pasta', ['پاستا', 'گوجه', 'سیر', 'فلفل تند', 'ریحان']),
                ]],
                ['id' => 102, 'name' => 'دسر', 'description' => 'پایان‌بندی شیرین شب شما', 'products' => [
                    $p(6, 'کیک شکلاتی', 'کیک مرطوب شکلاتی با گاناش تلخ و خامه تازه.', 195000, 'dessert', ['شکلات تلخ', 'کره', 'تخم‌مرغ', 'خامه'], true),
                ]],
            ],
        ],
        'traditional' => [
            'restaurant' => [
                'name' => 'سفره‌خانه نارنجستان', 'cuisine' => 'غذای اصیل ایرانی',
                'description' => 'چلوکباب، جوجه‌کباب زعفرانی و طعم‌های اصیل ایرانی در فضایی صمیمی و سنتی.',
                'logo' => $demo('logo-traditional'), 'menu_bg' => $demo('bg-traditional'),
                'phone' => '۰۲۱-۵۵۶۶۷۷۸۸', 'address' => 'تهران، بازارچه سنتی، سرای نارنجستان',
                'working_hours' => 'هر روز ۱۲ تا ۲۳',
            ],
            'categories' => [
                ['id' => 100, 'name' => 'کباب و بریان', 'description' => 'روی زغال، با برنج ایرانی و کره', 'products' => [
                    $p(1, 'چلوکباب کوبیده', 'دو سیخ کباب کوبیده با برنج ایرانی، کره، گوجه کبابی و سبزی خوردن.', 390000, 'kebab', ['گوشت گوسفندی', 'برنج ایرانی', 'کره', 'گوجه کبابی'], true),
                    $p(2, 'جوجه‌کباب زعفرانی', 'سینه مرغ زعفرانی ماری‌شده با برنج ایرانی، گوجه کبابی و کره.', 350000, 'kebab-joojeh', ['سینه مرغ', 'زعفران', 'برنج ایرانی', 'کره'], true),
                    $p(3, 'کباب برگ ممتاز', 'راسته گوسفندی زغالی با برنج زعفرانی و گوجه کبابی.', 520000, 'kebab-barg', ['راسته گوسفندی', 'زعفران', 'برنج ایرانی']),
                    $p(4, 'کباب مخصوص نارنجستان', 'ترکیب جوجه و کباب گوشت با برنج ایرانی و کره.', 470000, 'kebab-koobideh', ['مرغ', 'گوشت گوسفندی', 'برنج ایرانی', 'کره']),
                ]],
                ['id' => 101, 'name' => 'پیش‌غذا و سالاد', 'description' => 'شروع تازه سفره ایرانی', 'products' => [
                    $p(5, 'سالاد فصل', 'سبزیجات تازه فصل با سس مخصوص سفره‌خانه.', 95000, 'salad', ['کاهو', 'گوجه', 'خیار', 'زیتون']),
                ]],
                ['id' => 102, 'name' => 'نوشیدنی سنتی', 'description' => 'خنک و طبیعی', 'products' => [
                    $p(6, 'شربت لیمو و نعنا', 'لیموی تازه، نعنا، عسل و آب گازدار.', 70000, 'lemonade', ['لیمو', 'نعنا', 'عسل', 'آب گازدار']),
                ]],
                ['id' => 103, 'name' => 'دسر', 'description' => 'پایان شیرین سفره', 'products' => [
                    $p(7, 'کیک شکلاتی خانگی', 'کیک مرطوب شکلاتی با گاناش تلخ و خامه تازه.', 135000, 'dessert', ['شکلات تلخ', 'کره', 'تخم‌مرغ', 'خامه'], true),
                ]],
            ],
        ],
        'modern' => [
            'restaurant' => [
                'name' => 'بیسترو نئون', 'cuisine' => 'کافه‌رستوران مدرن',
                'description' => 'طعم‌های امروزی، پیتزای دست‌ساز و قهوه‌های خاص؛ جایی برای دورهمی‌های خودمانی.',
                'logo' => $demo('logo-modern'), 'menu_bg' => $demo('bg-modern'),
                'phone' => '۰۲۱-۴۴۵۵۶۶۷۷', 'address' => 'تهران، خیابان کریم‌خان، کوچه نئون',
                'working_hours' => 'هر روز ۱۰ تا ۲۴',
            ],
            'categories' => [
                ['id' => 100, 'name' => 'پیش‌غذا', 'description' => 'برای شروع، سبک و خوش‌عطر', 'products' => [
                    $p(1, 'سالاد آووکادو', 'سبزیجات تازه، آووکادو، پنیر فتا و سس بالزامیک.', 145000, 'salad', ['کاهو', 'آووکادو', 'پنیر فتا', 'گوجه گیلاسی']),
                    $p(2, 'سیب‌زمینی پارمزان', 'سیب‌زمینی سرخ‌شده با پنیر پارمزان، سیر تازه و آویشن.', 95000, 'fries', ['سیب‌زمینی', 'پنیر پارمزان', 'سیر', 'آویشن']),
                ]],
                ['id' => 101, 'name' => 'غذای اصلی', 'description' => 'محبوب‌های بیسترو', 'products' => [
                    $p(3, 'پیتزا پپرونی', 'خمیر تخمیر طولانی، سس گوجه خانگی، پنیر موزارلا و پپرونی تند.', 245000, 'pizza', ['خمیر دست‌ساز', 'سس گوجه', 'موزارلا', 'پپرونی'], true),
                    $p(4, 'برگر دوبل مخصوص', 'دو لایه گوشت دست‌ساز، چدار مذاب، کاهو، گوجه و سس مخصوص.', 285000, 'burger', ['گوشت گوسفندی', 'پنیر چدار', 'کاهو', 'گوجه', 'سس مخصوص']),
                    $p(5, 'پاستا آرابیاتا', 'پاستای تازه با سس گوجه، سیر، فلفل تند و ریحان.', 210000, 'pasta', ['پاستا', 'گوجه', 'سیر', 'فلفل تند', 'ریحان']),
                ]],
                ['id' => 102, 'name' => 'نوشیدنی', 'description' => 'قهوه تخصصی و نوشیدنی‌های خنک', 'products' => [
                    $p(6, 'کاپوچینو', 'اسپرسو دبل با شیر بخارپز و فوم مخملی.', 95000, 'cappuccino', ['اسپرسو', 'شیر', 'فوم شیر']),
                    $p(7, 'قهوه لاته', 'اسپرسو نرم با شیر داغ و طراحی لاته دستی.', 105000, 'cafe-latte', ['اسپرسو', 'شیر']),
                    $p(8, 'لیموناد نعنا', 'لیموی تازه، نعنا، عسل و آب گازدار.', 85000, 'lemonade', ['لیمو', 'نعنا', 'عسل', 'آب گازدار']),
                ]],
                ['id' => 103, 'name' => 'دسر', 'description' => 'پایان شیرین', 'products' => [
                    $p(9, 'کیک شکلاتی', 'کیک مرطوب شکلاتی با گاناش تلخ و خامه تازه.', 145000, 'dessert-brownie', ['شکلات تلخ', 'کره', 'تخم‌مرغ', 'خامه'], true),
                ]],
            ],
        ],
    ];
    $data = $identities[$key] ?? $identities['modern'];
    foreach ($data['categories'] as &$cat) {
        foreach ($cat['products'] as &$prod) {
            $prod['category_id'] = $cat['id'];
        }
        unset($prod);
    }
    unset($cat);
    return $data;
}

/** داده‌های نمونه برای پیش‌نمایش مستقل قالب‌ها */
function template_demo_context(string $slug): array
{
    $meta = template_get($slug) ?: template_read_meta('minimal');
    $slug = $meta['slug'];
    $identity = template_demo_identity(template_demo_identity_key($slug));
    $restaurant = array_merge([
        'id' => 0, 'slug' => 'demo', 'city_name' => 'تهران', 'province_name' => 'تهران', 'template_slug' => $slug,
        'theme_primary' => null, 'theme_accent' => null, 'theme_bg' => null, 'theme_text' => null,
        'theme_font' => null, 'theme_image_size' => null, 'theme_product_layout' => null, 'theme_category_style' => null,
    ], $identity['restaurant']);
    return [
        'restaurant' => $restaurant,
        'menu' => ['id' => 0, 'title' => 'منوی اصلی', 'slug' => 'demo'],
        'categories' => $identity['categories'],
        'focus_product' => null,
        'mode' => 'demo',
        'template' => $meta,
        'theme' => theme_resolve($restaurant, $meta),
    ];
}

/** ساخت کانتکست استاندارد قالب از داده‌های دیتابیس */
function build_menu_context(array $restaurant, array $menu, array $categories, array $meta, string $mode = 'live', bool $preview = false): array
{
    return [
        'restaurant' => $restaurant,
        'menu' => $menu,
        'categories' => $categories,
        'focus_product' => null,
        'mode' => $mode,
        'preview' => $preview,
        'template' => $meta,
        'theme' => theme_resolve($restaurant, $meta),
    ];
}

/** دریافت دسته‌بندی‌ها و محصولات یک منو از دیتابیس با ساختار استاندارد قالب */
function menu_categories(int $menuId, bool $activeOnly = true): array
{
    $cats = q_all('SELECT * FROM categories WHERE menu_id = ? ORDER BY sort_order ASC, id ASC', [$menuId]);
    $sql = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.menu_id = ?';
    if ($activeOnly) {
        $sql .= ' AND p.is_active = 1';
    }
    $sql .= ' ORDER BY p.sort_order ASC, p.id ASC';
    $products = q_all($sql, [$menuId]);
    $grouped = [];
    foreach ($products as $p) {
        $p['image_url'] = image_url($p['image'] ?? '');
        $grouped[(int) $p['category_id']][] = $p;
    }
    foreach ($cats as &$cat) {
        $cat['products'] = $grouped[(int) $cat['id']] ?? [];
    }
    unset($cat);
    return $cats;
}

function menu_product_url(array $ctx, array $product): string
{
    if (($ctx['mode'] ?? 'live') === 'demo') {
        return !empty($ctx['demo_links']) ? '?product=' . (int) $product['id'] : '#';
    }
    return url('menu/' . $ctx['menu']['slug'] . '/product/' . $product['id']) . (!empty($ctx['preview']) ? '?preview=1' : '');
}

function menu_base_url(array $ctx): string
{
    if (($ctx['mode'] ?? 'live') === 'demo') {
        return !empty($ctx['demo_links']) ? '?' : '#';
    }
    return url('menu/' . $ctx['menu']['slug']) . (!empty($ctx['preview']) ? '?preview=1' : '');
}

function render_menu_template(string $slug, array $ctx): void
{
    $meta = template_get($slug) ?: template_read_meta('minimal');
    if (!$meta) {
        $meta = template_read_meta('minimal');
    }
    $file = templates_dir() . '/' . $meta['slug'] . '/template.php';
    $fn = require $file;
    if (is_callable($fn)) {
        $fn($ctx);
    }
}
