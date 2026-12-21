<?php
declare(strict_types=1);

/**
 * One-time setup: creates the private database and the first admin account.
 * Locked once an admin exists. To recover a lost login, create an empty file called
 * "reset-admin" in the data folder (see the install guide) and open /setup again.
 */

private_headers();

$installed = is_installed();
$hasAdmin = $installed && (int)val('SELECT COUNT(*) FROM admins') > 0;
$resetFile = $installed ? data_dir() . '/reset-admin' : null;
$resetMode = $hasAdmin && $resetFile && (is_file($resetFile) || is_file($resetFile . '.txt'));

if ($hasAdmin && !$resetMode) redirect('/admin/login');

$checks = [
    ['PHP 8.1 or newer', PHP_VERSION_ID >= 80100, 'Your server runs PHP ' . PHP_VERSION . '. In cPanel, open "MultiPHP Manager" or "Select PHP Version" and choose 8.1 or newer.'],
    ['SQLite database support (pdo_sqlite)', extension_loaded('pdo_sqlite'), 'In cPanel, open "Select PHP Version" > Extensions and tick pdo_sqlite (and sqlite3).'],
    ['Multibyte text support (mbstring)', extension_loaded('mbstring'), 'In cPanel, open "Select PHP Version" > Extensions and tick mbstring.'],
    ['Uploads folder can be written to', is_writable(ROOT . '/uploads'), 'In File Manager, right-click the "uploads" folder > Change Permissions and set 755.'],
];
$ready = !in_array(false, array_column($checks, 1), true);

$error = null;
if (is_post() && $ready) {
    check_csrf();
    $email = mb_strtolower(input('email', 320));
    $pw = (string)($_POST['password'] ?? '');
    $problem = !is_email($email) ? 'Please enter a valid email address.' : password_problem($pw, (string)($_POST['confirm'] ?? ''));
    if ($problem) {
        $error = $problem;
    } else {
        try {
            if (!$installed) {
                create_data_store();
                move_session_to_data_dir();
            }
            db(); // creates tables and starter content
            app_secret();
            $existing = row('SELECT * FROM admins WHERE email = ?', [$email]);
            if ($existing) {
                // Recovery: new password, authenticator removed so it can be set up again.
                q('UPDATE admins SET password_hash = ?, totp_secret = NULL, totp_last_step = 0, session_epoch = session_epoch + 1 WHERE id = ?',
                    [hash_password($pw), $existing['id']]);
                $id = (int)$existing['id'];
            } else {
                $id = insert('admins', ['email' => $email, 'password_hash' => hash_password($pw), 'created_at' => now_utc()]);
            }
            if ($resetMode) {
                @unlink($resetFile);
                @unlink($resetFile . '.txt');
            }
            $admin = row('SELECT * FROM admins WHERE id = ?', [$id]);
            login_session($admin, 1);
            redirect('/admin/security?welcome=1');
        } catch (Throwable $e) {
            error_log('[IACA setup] ' . $e->getMessage());
            $error = $e instanceof RuntimeException ? $e->getMessage() : 'Setup failed: ' . $e->getMessage();
        }
    }
}

render_page('admin/setup', [
    'title' => 'Set up the website',
    'checks' => $checks,
    'ready' => $ready,
    'error' => $error,
    'resetMode' => $resetMode,
    'noindex' => true,
], 'admin/bare');
