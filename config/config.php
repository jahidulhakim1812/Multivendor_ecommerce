<?php
/**
 * MultiShop configuration loader.
 * Database credentials live in config/config.local.php, which the web installer
 * (install/index.php) creates for you. You can also copy config.sample.php by hand.
 */
define('ROOT', dirname(__DIR__));
define('APP_NAME_DEFAULT', 'Mim Shop');

$__local = __DIR__ . '/config.local.php';
define('INSTALLED', is_file($__local));
if (INSTALLED) {
    require $__local;
}

// Work out the URL path of this folder automatically, so the project works in
// http://localhost/multishop, http://localhost/, a sub-folder, or a domain root.
$__doc  = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
$__root = str_replace('\\', '/', (string)realpath(ROOT));
$__base = ($__doc !== '' && strpos($__root, $__doc) === 0) ? substr($__root, strlen($__doc)) : '';
define('BASE', $__base);

date_default_timezone_set('Asia/Dhaka');
