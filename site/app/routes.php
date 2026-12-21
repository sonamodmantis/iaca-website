<?php
declare(strict_types=1);

$path = request_path();

// Tidy addresses: remove trailing slash (except the home page).
if ($path !== '/' && str_ends_with($path, '/')) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    redirect(rtrim($path, '/') . ($qs !== '' ? '?' . $qs : ''), 301);
}

// Old WordPress addresses keep working.
$legacy = [
    '/privacy-policy-2' => '/privacy-policy',
    '/custody-documentation-reference-index' => '/reference-index',
    '/feed' => '/feed.xml',
    '/admin/login/' => '/admin/login',
];
if (isset($legacy[$path])) redirect($legacy[$path], 301);

// First visit after upload: go to setup.
if (!is_installed() && $path !== '/setup') {
    if (str_starts_with($path, '/admin') || $path === '/') redirect('/setup', 302);
}

if ($path === '/setup') {
    require APP . '/handlers/setup.php';
    exit;
}
if ($path === '/admin' || str_starts_with($path, '/admin/')) {
    require APP . '/handlers/admin.php';
    exit;
}

if (!is_installed()) {
    render_page('pages/not-installed', ['title' => 'Coming soon', 'noindex' => true], 'layout', 503);
}

require APP . '/handlers/public.php';
