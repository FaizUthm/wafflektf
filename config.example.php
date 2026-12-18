<?php
// ---- Database settings ----
// For InfinityFree / XAMPP use 'mysql' and fill in the details from your hosting control panel.
// 'sqlite' is only for quick local testing (php -S localhost:8000).
define('DB_DRIVER', getenv('DB_DRIVER') ?: 'mysql');
define('DB_HOST', 'sqlXXX.infinityfree.com');   // e.g. sql123.infinityfree.com or localhost
define('DB_NAME', 'if0_XXXXXXX_waffle');
define('DB_USER', 'if0_XXXXXXX');
define('DB_PASS', 'your-db-password');
define('SQLITE_PATH', __DIR__ . '/database/local.sqlite');

define('SHOP_NAME', 'WaffleKTF');
define('SHOP_LOCATION', 'Kafe Kolej Kediaman Tun Fatimah, UTHM');
date_default_timezone_set('Asia/Kuala_Lumpur');
