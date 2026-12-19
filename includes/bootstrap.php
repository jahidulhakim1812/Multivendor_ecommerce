<?php
if (PHP_VERSION_ID < 70400) { exit('MultiShop needs PHP 7.4 or newer.'); }
require_once dirname(__DIR__) . '/config/config.php';

ini_set('display_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');

session_name('msid');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();

require_once __DIR__ . '/helpers.php';

if (!INSTALLED) {
    if (!defined('IN_INSTALLER')) { header('Location: ' . BASE . '/install/'); exit; }
    return;
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/finance.php';
require_once __DIR__ . '/orders.php';
require_once __DIR__ . '/vendors.php';
require_once __DIR__ . '/ui.php';

set_exception_handler(function ($e) {
    error_log('MultiShop: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) { header('Content-Type: application/json'); echo json_encode(['ok' => false, 'message' => 'Server error']); exit; }
    echo '<!doctype html><meta charset="utf-8"><title>Error</title><body style="font-family:sans-serif;padding:40px"><h2>Something went wrong</h2><p>Please go back and try again. If the problem continues, contact the site owner.</p>';
    if (defined('APP_DEBUG') && APP_DEBUG) echo '<pre>' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>';
    exit;
});

// CSRF protection for every POST request (forms send "csrf", AJAX sends X-CSRF header)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !defined('NO_CSRF')) {
    $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) { header('Content-Type: application/json'); echo json_encode(['ok' => false, 'message' => 'Session expired. Reload the page.']); exit; }
        exit('Your session expired. Go back, reload the page and try again.');
    }
}

$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
if ($currentScript !== 'force-password-reset.php' && !empty($_SESSION['uid'])) {
    foreach (['admin', 'vendor', 'customer'] as $role) {
        $userId = (int)($_SESSION['uid'][$role] ?? 0);
        if (!$userId) continue;
        $mustReset = val("SELECT password_reset_required FROM users WHERE id = ? AND role = ? AND status = 'active'", [$userId, $role]);
        if (!$mustReset) continue;

        unset($_SESSION['uid']);
        session_regenerate_id(true);
        $_SESSION['password_reset_user'] = $userId;
        $_SESSION['password_reset_role'] = $role;
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'password_reset' => true, 'message' => 'Update your password to continue.']);
            exit;
        }
        redirect('force-password-reset.php');
    }
}
