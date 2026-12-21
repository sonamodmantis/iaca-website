<?php
declare(strict_types=1);

/** Escape text for HTML output. Everything from the database goes through this. */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site-relative URL, respecting a sub-folder install. */
function url(string $path = '/'): string
{
    if (preg_match('~^(https?:|mailto:|tel:|#)~i', $path)) return $path;
    return BASE . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string)filemtime($file) : APP_VERSION;
    return url('assets/' . ltrim($path, '/')) . '?v=' . $v;
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
}

/** Full public address of the site, e.g. https://internationalartcustody.org (no trailing slash). */
function site_url(): string
{
    $set = trim((string)setting('site_url'));
    if ($set !== '') return rtrim($set, '/');
    $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
    return (is_https() ? 'https' : 'http') . '://' . $host . BASE;
}

function abs_url(string $path): string
{
    return site_url() . '/' . ltrim($path, '/');
}

function redirect(string $to, int $code = 303): never
{
    header('Location: ' . (preg_match('~^https?://~', $to) ? $to : url($to)), true, $code);
    exit;
}

function request_path(): string
{
    $path = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = rawurldecode($path);
    if (BASE !== '' && str_starts_with($path, BASE)) $path = substr($path, strlen(BASE));
    if ($path === '' || $path === false) $path = '/';
    return $path;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Read a request field as a trimmed string. */
function input(string $key, int $max = 10000, string $from = 'post'): string
{
    $src = $from === 'get' ? $_GET : $_POST;
    $v = $src[$key] ?? '';
    if (!is_string($v)) return '';
    // Strip control characters except tab and newlines, normalise line endings.
    $v = str_replace("\r\n", "\n", $v);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
    return mb_substr(trim($v), 0, $max);
}

function or_null(string $v): ?string
{
    return $v === '' ? null : $v;
}

function checked(string $key): int
{
    return isset($_POST[$key]) && $_POST[$key] !== '' ? 1 : 0;
}

function is_email(string $e): bool
{
    return strlen($e) <= 320 && (bool)preg_match('/^[^\s@<>()]+@[^\s@<>()]+\.[^\s@<>()]{2,}$/', $e);
}

function is_date(string $d): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return false;
    [$y, $m, $day] = array_map('intval', explode('-', $d));
    return checkdate($m, $day, $y);
}

function slugify(string $t): string
{
    $t = mb_strtolower($t);
    if (function_exists('iconv')) {
        $x = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $t);
        if ($x !== false) $t = $x;
    }
    $t = preg_replace('/[^a-z0-9]+/', '-', $t) ?? '';
    return substr(trim($t, '-'), 0, 80);
}

function random_token(int $bytes = 32): string
{
    return rtrim(strtr(base64_encode(random_bytes($bytes)), '+/', '-_'), '=');
}

/** Site time zone chosen in Settings. */
function site_tz(): DateTimeZone
{
    static $tz = null;
    if ($tz) return $tz;
    try {
        $tz = new DateTimeZone((string)setting('timezone') ?: 'UTC');
    } catch (Throwable $e) {
        $tz = new DateTimeZone('UTC');
    }
    return $tz;
}

/** Current UTC time as stored in the database. */
function now_utc(): string
{
    return gmdate('Y-m-d H:i:s');
}

/** Today's date in the site's time zone, Y-m-d. */
function today(): string
{
    return (new DateTime('now', site_tz()))->format('Y-m-d');
}

/** "15 January 2026". Accepts a Y-m-d date or a UTC Y-m-d H:i:s timestamp. */
function format_date(?string $d): string
{
    if (!$d) return '';
    try {
        if (strlen($d) === 10) {
            $dt = new DateTime($d, new DateTimeZone('UTC'));
        } else {
            $dt = new DateTime($d, new DateTimeZone('UTC'));
            $dt->setTimezone(site_tz());
        }
        return $dt->format('j F Y');
    } catch (Throwable $e) {
        return $d;
    }
}

/** Convert a UTC timestamp to the value of an <input type="datetime-local"> in site time. */
function to_local_input(?string $utc): string
{
    if (!$utc) return '';
    $dt = new DateTime($utc, new DateTimeZone('UTC'));
    $dt->setTimezone(site_tz());
    return $dt->format('Y-m-d\TH:i');
}

/** Convert a datetime-local value (site time) to UTC for storage. */
function from_local_input(string $v): ?string
{
    if ($v === '') return null;
    try {
        $dt = new DateTime($v, site_tz());
        $dt->setTimezone(new DateTimeZone('UTC'));
        return $dt->format('Y-m-d H:i:s');
    } catch (Throwable $e) {
        return null;
    }
}

/** Render a view inside the public or admin layout and stop. */
function render_page(string $view, array $vars = [], string $layout = 'layout', int $status = 200): never
{
    http_response_code($status);
    $content = render_view($view, $vars);
    echo render_view($layout, $vars + ['content' => $content]);
    exit;
}

function render_view(string $view, array $vars = []): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require APP . '/views/' . $view . '.php';
    return (string)ob_get_clean();
}

function not_found(): never
{
    render_page('pages/not-found', ['title' => 'Page not found', 'noindex' => true], 'layout', 404);
}

function json_out(mixed $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

/** Contact email shown on the site. */
function contact_email(): string
{
    return (string)setting('contact_email') ?: 'info@internationalartcustody.org';
}

/** Initials for a member without a photo. */
function initials(string $name): string
{
    $parts = array_slice(array_values(array_filter(preg_split('/\s+/', $name) ?: [])), 0, 2);
    return implode('', array_map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)), $parts));
}

function join_nonempty(array $parts, string $sep = ', '): string
{
    return implode($sep, array_filter($parts, fn($p) => $p !== null && $p !== ''));
}
