<?php

define('APP_NAME', 'Mini CRM');
define('APP_VERSION', '1.0.0');
define('DEBUG_MODE', true);  // set false in production

define('BASE_PATH', dirname(__DIR__, 2));
define('APP_PATH',  BASE_PATH . '/app');
define('DB_PATH',   BASE_PATH . '/database/database.sqlite');

if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
