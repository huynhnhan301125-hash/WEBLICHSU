<?php
/**
 * CẤU HÌNH MẪU — SAO CHÉP THÀNH config.php VÀ ĐIỀN THÔNG TIN THẬT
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
