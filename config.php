<?php
// Shared settings live in this file and ARE committed to Git.
// Machine-specific settings (database login, URL path) go in config.local.php, which is NOT committed.
// Copy config.local.example.php to config.local.php and edit it. Without it, env vars or XAMPP defaults are used.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

// Reads the first environment variable that is set (so DB_PASS or DB_PASSWORD both work), else the default.
$envOrDefault = static function (string $key, string $default, string ...$aliases): string {
    foreach ([$key, ...$aliases] as $k) {
        $val = getenv($k);
        if ($val !== false && $val !== '') return $val;
    }
    return $default;
};

// URL path where the app lives. Worked out automatically: '/gabay' under XAMPP htdocs, '' when the app is the site root
// (Wasmer, Railway, php -S). Set the BASE_URL environment variable only if you need to force it.
if (!defined('BASE_URL')) {
    $forced = getenv('BASE_URL');
    if ($forced !== false) {
        define('BASE_URL', rtrim($forced, '/'));
    } else {
        $docRoot = rtrim(str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
        $appDir  = rtrim(str_replace('\\', '/', (string) realpath(__DIR__)), '/');
        define('BASE_URL', ($docRoot !== '' && str_starts_with($appDir, $docRoot)) ? substr($appDir, strlen($docRoot)) : '');
    }
}

defined('DB_HOST') || define('DB_HOST', $envOrDefault('DB_HOST', '127.0.0.1'));
defined('DB_PORT') || define('DB_PORT', $envOrDefault('DB_PORT', '3306'));
defined('DB_NAME') || define('DB_NAME', $envOrDefault('DB_NAME', 'gabay'));
defined('DB_USER') || define('DB_USER', $envOrDefault('DB_USER', 'root', 'DB_USERNAME'));
defined('DB_PASS') || define('DB_PASS', $envOrDefault('DB_PASS', '', 'DB_PASSWORD')); // XAMPP default is empty

// Students must register with this email domain, e.g. 'school.edu.ph'. Empty = any email.
define('SCHOOL_EMAIL_DOMAIN', '');

// Admin mood chart hides any week with fewer entries than this, so small groups
// cannot be identified. Set to 1 for a demo with few accounts.
define('MIN_GROUP_SIZE', 3);

// Shown in the privacy notice when a student registers. Replace with the real OSDS contact before the demo.
define('PRIVACY_CONTACT', 'the OSDS office (add the OSDS email or phone number here)');

date_default_timezone_set('Asia/Manila');

// PLACEHOLDERS. Confirm every number with the campus and the agency before the demo,
// then set HOTLINES_VERIFIED to true (this hides the "pending verification" notice).
define('HOTLINES_VERIFIED', false);
function hotlines(): array {
    return [
        ['name' => 'NCMH Crisis Hotline',         'number' => '1553',           'note' => 'Free landline call, 24 hours'],
        ['name' => 'NCMH Crisis Hotline (mobile)','number' => '0917 899 8727',  'note' => 'Call or text, 24 hours'],
        ['name' => 'Hopeline Philippines',        'number' => '0917 558 4673',  'note' => 'Toll-free for some mobile networks'],
        ['name' => 'Campus OSDS counseling office','number' => '(02) 8539-9950','note' => 'Office hours only'],
    ];
}