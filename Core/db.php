<?php
/**
 * بارگذاری تنظیمات و اتصال PDO
 */
function config(?string $key = null, $default = null, bool $reload = false)
{
    static $cfg = null;
    if ($cfg === null || $reload) {
        $cfg = require __DIR__ . '/config.php';
        $db = [
            'host'    => '127.0.0.1',
            'port'    => 3306,
            'name'    => 'menuchin',
            'user'    => 'root',
            'pass'    => '',
            'charset' => 'utf8mb4',
        ];
        $exampleFile = __DIR__ . '/config.local.example.php';
        if (is_file($exampleFile)) {
            $example = require $exampleFile;
            if (is_array($example) && isset($example['db']) && is_array($example['db'])) {
                $db = array_merge($db, $example['db']);
            }
        }
        if (isset($cfg['db']) && is_array($cfg['db'])) {
            $db = array_merge($db, $cfg['db']);
        }
        $localFile = __DIR__ . '/config.local.php';
        if (is_file($localFile)) {
            $local = require $localFile;
            if (is_array($local) && isset($local['db']) && is_array($local['db'])) {
                $db = array_merge($db, $local['db']);
            }
        }
        $cfg['db'] = $db;
    }
    if ($key === null) {
        return $cfg;
    }
    return $cfg[$key] ?? $default;
}

function installed(): bool
{
    return is_file(dirname(__DIR__) . '/Setup/install.lock');
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $c = config('db');
    $dsn = 'mysql:host=' . $c['host'] . ';port=' . (int) $c['port'] . ';dbname=' . $c['name'] . ';charset=' . $c['charset'];
    $pdo = new PDO($dsn, $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    try {
        $hasMenuBg = $pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'restaurants' AND COLUMN_NAME = 'menu_bg'")->fetchColumn();
        if ((int) $hasMenuBg === 0) {
            $pdo->exec('ALTER TABLE restaurants ADD COLUMN menu_bg VARCHAR(255) DEFAULT NULL AFTER logo');
        }
    } catch (Throwable $e) {
        // جدول هنوز ساخته نشده یا دسترسی تغییر ساختار نیست؛ ادامه اجرای برنامه مشکلی ندارد.
    }
    try {
        $orderColumns = [
            'cuisine'              => "VARCHAR(80) DEFAULT NULL AFTER address",
            'working_hours'        => "VARCHAR(150) DEFAULT NULL AFTER cuisine",
            'instagram'            => "VARCHAR(100) DEFAULT NULL AFTER working_hours",
            'logo'                 => "VARCHAR(255) DEFAULT NULL AFTER instagram",
            'menu_bg'              => "VARCHAR(255) DEFAULT NULL AFTER logo",
            'menu_title'           => "VARCHAR(150) DEFAULT NULL AFTER menu_bg",
            'theme_font'           => "VARCHAR(20) DEFAULT NULL AFTER color_style",
            'theme_image_size'     => "VARCHAR(10) DEFAULT NULL AFTER theme_font",
            'theme_product_layout' => "VARCHAR(10) DEFAULT NULL AFTER theme_image_size",
            'theme_category_style' => "VARCHAR(10) DEFAULT NULL AFTER theme_product_layout",
            'notes'                => "TEXT DEFAULT NULL AFTER description",
        ];
        $existingCols = $pdo->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_requests'")->fetchAll(PDO::FETCH_COLUMN);
        if ($existingCols) {
            foreach ($orderColumns as $colName => $colDef) {
                if (!in_array($colName, $existingCols, true)) {
                    $pdo->exec('ALTER TABLE order_requests ADD COLUMN ' . $colName . ' ' . $colDef);
                }
            }
        }
    } catch (Throwable $e) {
        // جدول درخواست‌ها هنوز ساخته نشده یا دسترسی تغییر ساختار نیست؛ ادامه اجرای برنامه مشکلی ندارد.
    }
    return $pdo;
}

/** اجرای کوئری با پارامترهای امن */
function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function q_one(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function q_all(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

function q_val(string $sql, array $params = [])
{
    return q($sql, $params)->fetchColumn();
}
