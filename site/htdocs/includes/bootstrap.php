<?php
declare(strict_types=1);

/**
 * Loaded at the top of every page: config, HTTPS, security headers, session, language.
 */

define('APP_ROOT', dirname(__DIR__));

$configFile = APP_ROOT . '/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Site is not configured yet: copy config.example.php to config.php.');
}
$GLOBALS['CONFIG'] = require $configFile;

function config(string $key, $default = null)
{
    return $GLOBALS['CONFIG'][$key] ?? $default;
}

if (config('env') === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}

date_default_timezone_set('Asia/Almaty');

require __DIR__ . '/helpers.php';
require __DIR__ . '/components.php';
require __DIR__ . '/Db.php';
require __DIR__ . '/I18n.php';
require __DIR__ . '/Csrf.php';
require __DIR__ . '/RateLimiter.php';
require __DIR__ . '/Auth.php';

// 1) HTTPS only (NFR-05)
if (config('force_https', true) && !is_https()) {
    $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', $_SERVER['HTTP_HOST'] ?? '');
    header('Location: https://' . $host . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
    exit;
}

// 2) Security headers
send_security_headers();

// 3) Session with hardened cookie (R-03)
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.gc_maxlifetime', (string) Auth::ABSOLUTE_TIMEOUT);
session_name('aboutme_sid');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => is_https(),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// 4) Language (FR-01)
I18n::init();
