<?php
/**
 * Cấu hình mẫu kết nối CSDL MySQL và hằng số đường dẫn của ứng dụng.
 */

define('DB_HOST',    'localhost');
define('DB_NAME',    'webhoclichsu');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

if (!defined('APP_ROOT')) { define('APP_ROOT', dirname(__DIR__)); }

if (!defined('BASE_URL')) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = rtrim($scriptDir, '/');
    define('BASE_URL', $base);
}
