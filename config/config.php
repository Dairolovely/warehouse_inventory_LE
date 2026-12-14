<?php


define('APP_NAME', 'StockTrack');
define('APP_TAGLINE', 'Warehouse Inventory & Stock Movement');

$baseUrl = getenv('BASE_URL');
if ($baseUrl === false) {
    $baseUrl = getenv('RAILWAY_ENVIRONMENT') !== false ? '' : '/warehouse_inventory_LE';
}
define('BASE_URL', rtrim($baseUrl, '/'));

define('DB_HOST', getenv('MYSQLHOST') ?: 'localhost');
define('DB_PORT', getenv('MYSQLPORT') ?: '3306');
define('DB_NAME', getenv('MYSQLDATABASE') ?: 'warehouse_inventory_LE');
define('DB_USER', getenv('MYSQLUSER') ?: 'root');
$dbPassword = getenv('MYSQLPASSWORD');
define('DB_PASS', $dbPassword === false ? '' : $dbPassword);

$managerInviteCode = getenv('MANAGER_INVITE_CODE');
if ($managerInviteCode === false) {
    $managerInviteCode = getenv('RAILWAY_ENVIRONMENT') !== false ? '' : 'WH-MANAGER-2026';
}
define('MANAGER_INVITE_CODE', $managerInviteCode);
define('SHOW_DB_ERRORS', getenv('RAILWAY_ENVIRONMENT') === false);

date_default_timezone_set('Asia/Manila');
