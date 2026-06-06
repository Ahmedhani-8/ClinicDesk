<?php
define('APP_NAME', 'ClinicDesk');

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
define('BASE_PATH', ($scriptDir === '/' ? '/' : rtrim($scriptDir, '/') . '/'));
define('BASE_URL', BASE_PATH);
define('ASSETS_URL', BASE_PATH . 'public/assets/adminlte/');

define('ITEMS_PER_PAGE', 10);
define('MAX_AVATAR_BYTES', 1024 * 1024);
define('MAX_PRESCRIPTION_BYTES', 3 * 1024 * 1024);
