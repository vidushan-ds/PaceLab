<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

$envPath = BASE_PATH.'/.env';

if (!is_file($envPath)) {
    http_response_code(500);
    exit('Missing .env file.');
}

$env = parse_ini_file($envPath);

if ($env === false){
    http_response_code(500);
    exit('Could not read .env file.');
}

// ----------------------------------

// Define constant

define('APP_NAME', 'PaceLab');
define('APP_ENV', $env['APP_ENV'] ?? 'production');
define('APP_TIMEZONE', $env['APP_TIMEZONE'] ?? 'Asia/Colombo');

define('DB_HOST', $env['DB_HOST'] ?? 'localhost');
define('DB_NAME', $env['DB_NAME'] ?? 'pacelab');
define('DB_USER', $env['DB_USER'] ?? '');
define('DB_PASS', $env['DB_PASS'] ?? '');

// ----------------------------------

unset($env, $envPath);

// Timezone

date_default_timezone_set(APP_TIMEZONE);

// Error handling

error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');

