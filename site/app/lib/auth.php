<?php
declare(strict_types=1);

/**
 * Admin sign-in: email + password, then (once set up) a 6-digit code from an
 * authenticator app. Sessions end after 8 hours of inactivity, or everywhere at
 * once when the password changes.
 */

const SESSION_IDLE_SECONDS = 8 * 3600;
const MIN_PASSWORD = 12;

function password_problem(string $pw, string $confirm): ?string
{
    if (mb_strlen($pw) < MIN_PASSWORD) return 'Use at least ' . MIN_PASSWORD . ' characters.';
    if (strlen($pw) > 1000) return 'That password is too long.';
    if ($pw !== $confirm) return 'The two passwords do not match.';
    return null;
}

function hash_password(string $pw): string
{
    return password_hash($pw, PASSWORD_DEFAULT);
}

/** Start a signed-in session. $level 1 = password only, 2 = password + authenticator code. */
function login_session(array $admin, int $level): void
{
    start_session();
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$admin['id'];
    $_SESSION['epoch'] = (int)$admin['session_epoch'];
    $_SESSION['level'] = $level;
    $_SESSION['seen'] = time();
    if ($level === 2 || !$admin['totp_secret']) {
        q('UPDATE admins SET last_login_at = ? WHERE id = ?', [now_utc(), $admin['id']]);
    }
}

function logout_session(): void
{
    start_session();
    $_SESSION = [];
    session_regenerate_id(true);
}

/** The signed-in admin (any level), or null. */
function session_admin(): ?array
{
    if (!is_installed()) return null;
    start_session();
    $uid = (int)($_SESSION['uid'] ?? 0);
    if (!$uid) return null;
    if (time() - (int)($_SESSION['seen'] ?? 0) > SESSION_IDLE_SECONDS) {
        logout_session();
        return null;
    }
    $a = row('SELECT * FROM admins WHERE id = ?', [$uid]);
    if (!$a || (int)$a['session_epoch'] !== (int)($_SESSION['epoch'] ?? -1)) {
        logout_session();
        return null;
    }
    $_SESSION['seen'] = time();
    $a['level'] = (int)$_SESSION['level'];
    $a['has_mfa'] = !empty($a['totp_secret']);
    return $a;
}

/**
 * For the account-security and verification pages: signed in, but the second step
 * may still be missing. Redirects to sign-in otherwise.
 */
function require_session(bool $allowPending = false): array
{
    private_headers();
    $a = session_admin();
    if (!$a) redirect('/admin/login');
    if ($a['has_mfa'] && $a['level'] < 2 && !$allowPending) redirect('/admin/verify');
    return $a;
}

/** For every admin page: fully signed in, with two-step verification if required. */
function require_admin(): array
{
    $a = require_session();
    if (setting('require_mfa') === '1' && !$a['has_mfa']) redirect('/admin/security?mfa=required');
    return $a;
}

// ---------------------------------------------------------------- one-time links (invite, reset)

/** Create a one-time link token. Returns the raw token (only its hash is stored). */
function create_token(int $adminId, string $purpose, int $ttlSeconds): string
{
    q('DELETE FROM admin_tokens WHERE admin_id = ? AND purpose = ?', [$adminId, $purpose]);
    $raw = random_token(32);
    insert('admin_tokens', [
        'admin_id' => $adminId,
        'token_hash' => hash('sha256', $raw),
        'purpose' => $purpose,
        'expires_at' => time() + $ttlSeconds,
    ]);
    return $raw;
}

/** Find a valid, unused token. Returns [token row, admin row] or null. */
function find_token(string $raw): ?array
{
    if ($raw === '' || strlen($raw) > 100) return null;
    $t = row('SELECT * FROM admin_tokens WHERE token_hash = ? AND used = 0 AND expires_at > ?', [hash('sha256', $raw), time()]);
    if (!$t) return null;
    $a = row('SELECT * FROM admins WHERE id = ?', [$t['admin_id']]);
    return $a ? [$t, $a] : null;
}

/** Set a new password and sign out every existing session for that admin. */
function set_admin_password(int $adminId, string $pw): void
{
    q('UPDATE admins SET password_hash = ?, session_epoch = session_epoch + 1 WHERE id = ?', [hash_password($pw), $adminId]);
}
