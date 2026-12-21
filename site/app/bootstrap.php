<?php
declare(strict_types=1);

if (PHP_VERSION_ID < 80100) {
    http_response_code(500);
    exit('This website needs PHP 8.1 or newer. In cPanel, open "Select PHP Version" or "MultiPHP Manager" and choose PHP 8.1 or newer.');
}

define('ROOT', dirname(__DIR__));          // the website folder (e.g. public_html)
define('APP', __DIR__);                    // the private code folder
define('APP_VERSION', '2.0.0');

$config = require APP . '/config.php';
define('DEBUG', (bool)($config['debug'] ?? false));
define('CONFIG_DATA_DIR', $config['data_dir'] ?? null);

date_default_timezone_set('UTC');
mb_internal_encoding('UTF-8');
ini_set('display_errors', DEBUG ? '1' : '0');
error_reporting(E_ALL);

// Base path when the site lives in a sub-folder (e.g. example.com/iaca). Empty at the domain root.
$__script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
define('BASE', rtrim($__script === '/' || $__script === '.' ? '' : $__script, '/'));

require APP . '/lib/helpers.php';
require APP . '/lib/db.php';
require APP . '/lib/markdown.php';
require APP . '/lib/security.php';
require APP . '/lib/auth.php';
require APP . '/lib/totp.php';
require APP . '/lib/data.php';
require APP . '/lib/mail.php';
require APP . '/lib/ui.php';

set_exception_handler(function (Throwable $e) {
    error_log('[IACA] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) http_response_code(500);
    if (DEBUG) {
        echo '<pre>' . e((string)$e) . '</pre>';
        return;
    }
    try {
        render_page('pages/error', ['title' => 'Something went wrong']);
    } catch (Throwable $inner) {
        echo 'Something went wrong. Please try again later.';
    }
});

send_security_headers();
