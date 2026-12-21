<?php
declare(strict_types=1);

/** Per-request nonce for the few inline scripts (Google Analytics). */
function csp_nonce(): string
{
    static $n = null;
    return $n ??= base64_encode(random_bytes(16));
}

function ga_id(): string
{
    $id = strtoupper(trim(setting('ga_id')));
    return preg_match('/^G-[A-Z0-9]{4,20}$/', $id) ? $id : '';
}

function send_security_headers(): void
{
    if (headers_sent()) return;
    $ga = ga_id() !== '';
    $gaScript = $ga ? ' https://www.googletagmanager.com' : '';
    $gaConnect = $ga ? ' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com' : '';
    $gaImg = $ga ? ' https://*.google-analytics.com https://*.googletagmanager.com' : '';
    $csp = [
        "default-src 'self'",
        "script-src 'self' 'nonce-" . csp_nonce() . "'" . $gaScript,
        "style-src 'self' 'unsafe-inline'",
        "img-src 'self' data:" . $gaImg,
        "font-src 'self'",
        "connect-src 'self'" . $gaConnect,
        "frame-src 'none'",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ];
    if (is_https()) {
        $csp[] = 'upgrade-insecure-requests';
        header('Strict-Transport-Security: max-age=63072000; includeSubDomains');
    }
    header('Content-Security-Policy: ' . implode('; ', $csp));
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('X-DNS-Prefetch-Control: off');
    header_remove('X-Powered-By');
}

/** Headers for the admin area: never cached, never indexed. */
function private_headers(): void
{
    header('Cache-Control: private, no-store');
    header('X-Robots-Tag: noindex, nofollow');
}

function client_ip(): string
{
    return (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

/** Secret used to sign form timestamps and anonymise IPs. Created at setup. */
function app_secret(): string
{
    static $s = null;
    if ($s !== null) return $s;
    $s = '';
    if (is_installed()) {
        $s = (string)val("SELECT value FROM meta WHERE key = 'secret'");
        if ($s === '') {
            $s = bin2hex(random_bytes(32));
            q("INSERT OR REPLACE INTO meta (key, value) VALUES ('secret', ?)", [$s]);
        }
    }
    return $s;
}

/**
 * Returns true if the action is allowed, false if this visitor is over the limit.
 * IP addresses are stored only as salted hashes.
 */
function rate_limit(string $action, int $max, int $windowSeconds): bool
{
    if (!is_installed()) return true;
    $key = hash('sha256', app_secret() . ':' . $action . ':' . client_ip());
    $now = time();
    if (random_int(1, 50) === 1) q('DELETE FROM rate_hits WHERE at < ?', [$now - 86400 * 2]);
    $n = (int)val('SELECT COUNT(*) FROM rate_hits WHERE key = ? AND at > ?', [$key, $now - $windowSeconds]);
    if ($n >= $max) return false;
    q('INSERT INTO rate_hits (key, at) VALUES (?, ?)', [$key, $now]);
    return true;
}

/** Hidden fields for public forms: a honeypot and a signed timestamp. */
function bot_fields(): string
{
    // When a form is shown again after an error, keep the original start time.
    $prev = explode('.', input('_t', 200));
    if (is_post() && count($prev) === 2 && hash_equals(hash_hmac('sha256', $prev[0], app_secret()), $prev[1])) {
        $t = $prev[0];
    } else {
        $t = (string)time();
    }
    $sig = hash_hmac('sha256', $t, app_secret());
    return '<div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>'
        . '<input type="hidden" name="_t" value="' . e($t . '.' . $sig) . '">';
}

/** True when the hidden field was filled, or the form was sent implausibly fast or with a forged time. */
function looks_like_bot(): bool
{
    if (input('website') !== '') return true;
    $parts = explode('.', input('_t', 200));
    if (count($parts) !== 2) return true;
    [$t, $sig] = $parts;
    if (!hash_equals(hash_hmac('sha256', $t, app_secret()), $sig)) return true;
    $age = time() - (int)$t;
    return $age < 3 || $age > 86400;
}

// ---------------------------------------------------------------- sessions (admin only)

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $dir = data_dir();
    if ($dir && is_dir($dir . '/sessions') && is_writable($dir . '/sessions')) {
        session_save_path($dir . '/sessions');
        ini_set('session.gc_probability', '1');
        ini_set('session.gc_divisor', '100');
    }
    ini_set('session.gc_maxlifetime', '43200');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name(is_https() ? '__Host-iaca_admin' : 'iaca_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** After setup creates the data folder, keep the current session but store it there from now on. */
function move_session_to_data_dir(): void
{
    $keep = $_SESSION ?? [];
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    $dir = data_dir();
    if ($dir && is_dir($dir . '/sessions')) session_save_path($dir . '/sessions');
    session_start();
    $_SESSION = $keep;
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = random_token(24);
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf(): void
{
    start_session();
    $sent = (string)($_POST['_csrf'] ?? '');
    if ($sent === '' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(400);
        exit('Your session expired. Go back, reload the page and try again.');
    }
}

function flash(string $msg, bool $error = false): void
{
    start_session();
    $_SESSION['flash'] = ['msg' => $msg, 'err' => $error];
}

function take_flash(): ?array
{
    start_session();
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
