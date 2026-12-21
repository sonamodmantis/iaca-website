<?php
// Developer tool: run the site locally with PHP's built-in server (no Apache needed):
//   php -S localhost:8000 -t site tools/dev-router.php
// Mirrors the rules in site/.htaccess.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = $_SERVER['DOCUMENT_ROOT'];
if (preg_match('~^/(app|iaca-data)(/|$)|/\.~', $path)) {
    http_response_code(403);
    exit('Forbidden');
}
if ($path !== '/' && is_file($root . $path)) {
    if (preg_match('~^/uploads/.*\.php~i', $path)) { http_response_code(403); exit; }
    return false;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $root . '/index.php';
