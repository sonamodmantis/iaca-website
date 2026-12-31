<?php
declare(strict_types=1);

/** @var string $path */

private_headers();
$sub = trim(substr($path, strlen('/admin')), '/');

// ---------------------------------------------------------------- sign-in pages (no admin needed)

switch ($sub) {
    case 'login':
        if (session_admin() && !is_post()) redirect('/admin');
        $error = null;
        if (is_post()) {
            check_csrf();
            if (!rate_limit('login', 10, 900)) {
                $error = 'Too many sign-in attempts. Please wait 15 minutes.';
            } else {
                $a = row('SELECT * FROM admins WHERE email = ?', [mb_strtolower(input('email', 320))]);
                $pw = (string)($_POST['password'] ?? '');
                if ($a && $a['password_hash'] && password_verify($pw, $a['password_hash'])) {
                    if (password_needs_rehash($a['password_hash'], PASSWORD_DEFAULT)) {
                        q('UPDATE admins SET password_hash = ? WHERE id = ?', [hash_password($pw), $a['id']]);
                    }
                    login_session($a, 1);
                    redirect($a['totp_secret'] ? '/admin/verify' : '/admin');
                }
                // Same work whether or not the email exists, so timing doesn't reveal accounts.
                if (!$a) password_hash($pw, PASSWORD_DEFAULT);
                $error = 'Email or password is incorrect.';
            }
        }
        render_page('admin/login', ['title' => 'Admin sign in', 'error' => $error, 'noindex' => true], 'admin/bare');

    case 'verify':
        $a = require_session(true);
        if (!$a['has_mfa'] || $a['level'] >= 2) redirect('/admin');
        $error = null;
        if (is_post()) {
            check_csrf();
            if (!rate_limit('mfa', 10, 900)) {
                $error = 'Too many attempts. Please wait 15 minutes.';
            } else {
                $step = totp_verify($a['totp_secret'], input('code', 20), (int)$a['totp_last_step']);
                if ($step !== null) {
                    q('UPDATE admins SET totp_last_step = ? WHERE id = ?', [$step, $a['id']]);
                    login_session($a, 2);
                    redirect('/admin');
                }
                $error = 'That code is not valid. Try the newest code.';
            }
        }
        render_page('admin/verify', ['title' => 'Verify sign-in', 'error' => $error, 'noindex' => true], 'admin/bare');

    case 'forgot':
        $sent = false;
        if (is_post()) {
            check_csrf();
            $sent = true; // same answer either way
            $email = mb_strtolower(input('email', 320));
            if (is_email($email) && rate_limit('reset', 3, 3600)) {
                $a = row('SELECT * FROM admins WHERE email = ?', [$email]);
                if ($a) {
                    $token = create_token((int)$a['id'], 'reset', 3600);
                    send_mail($a['email'], 'Reset your IACA admin password',
                        "Someone (hopefully you) asked to reset the password for the IACA website admin.\n\n"
                        . "Choose a new password here (the link works for 1 hour, once):\n" . abs_url('admin/reset?token=' . $token) . "\n\n"
                        . "If you didn't ask for this, ignore this email. Your password stays the same.\n");
                }
            }
        }
        render_page('admin/forgot', ['title' => 'Reset password', 'sent' => $sent, 'noindex' => true], 'admin/bare');

    case 'reset':
        // Password reset and new-admin invitation links both land here.
        $raw = input('token', 100, is_post() ? 'post' : 'get');
        $found = find_token($raw);
        $error = null;
        if ($found && is_post()) {
            check_csrf();
            [$t, $a] = $found;
            $pw = (string)($_POST['password'] ?? '');
            $error = password_problem($pw, (string)($_POST['confirm'] ?? ''));
            if (!$error) {
                set_admin_password((int)$a['id'], $pw);
                q('UPDATE admin_tokens SET used = 1 WHERE id = ?', [$t['id']]);
                logout_session();
                flash('Password saved. Please sign in.');
                redirect('/admin/login');
            }
        }
        render_page('admin/reset', [
            'title' => 'Choose a password',
            'found' => $found,
            'token' => $raw,
            'error' => $error,
            'noindex' => true,
        ], 'admin/bare');

    case 'logout':
        if (is_post()) {
            check_csrf();
            logout_session();
        }
        redirect('/admin/login');

    case 'security':
        $a = require_session();
        $msg = null;
        $err = null;
        if (is_post()) {
            check_csrf();
            $action = input('action', 40);
            if ($action === 'password') {
                if (!password_verify((string)($_POST['current'] ?? ''), (string)$a['password_hash'])) {
                    $err = 'Your current password is not correct.';
                } elseif ($p = password_problem((string)($_POST['password'] ?? ''), (string)($_POST['confirm'] ?? ''))) {
                    $err = $p;
                } else {
                    set_admin_password((int)$a['id'], (string)$_POST['password']);
                    $_SESSION['epoch'] = (int)val('SELECT session_epoch FROM admins WHERE id = ?', [$a['id']]);
                    $msg = 'Password updated. Any other signed-in sessions have been signed out.';
                }
            } elseif ($action === 'mfa_start') {
                $_SESSION['pending_totp'] = totp_new_secret();
            } elseif ($action === 'mfa_confirm') {
                $secret = (string)($_SESSION['pending_totp'] ?? '');
                $step = $secret ? totp_verify($secret, input('code', 20)) : null;
                if ($step === null) {
                    $err = 'That code is not valid. Check the time on your phone is set automatically, and try the newest code.';
                } else {
                    q('UPDATE admins SET totp_secret = ?, totp_last_step = ? WHERE id = ?', [$secret, $step, $a['id']]);
                    unset($_SESSION['pending_totp']);
                    $_SESSION['level'] = 2;
                    flash('Two-step verification is on. You will be asked for a code each time you sign in.');
                    redirect('/admin');
                }
            } elseif ($action === 'mfa_cancel') {
                unset($_SESSION['pending_totp']);
            }
        }
        render_page('admin/security', [
            'title' => 'Account security',
            'admin' => $a,
            'pending' => $_SESSION['pending_totp'] ?? null,
            'msg' => $msg,
            'err' => $err,
            'noindex' => true,
        ], 'admin/bare');
}

// ---------------------------------------------------------------- admin panel

$admin = require_admin();
$back = '/admin' . ($sub !== '' ? '/' . $sub : '');
if (is_post()) check_csrf();

/** Save, flash a message and go back (Post/Redirect/Get). */
$done = function (string $msg, bool $error = false, ?string $to = null) use ($back): never {
    flash($msg, $error);
    redirect($to ?? $back);
};
$id = (int)input('id', 20);
$editId = (int)input('edit', 20, 'get');

switch ($sub) {
    case '':
        $soon = (new DateTime(today()))->modify('+30 days')->format('Y-m-d');
        $tiles = [
            ['Active publications', (int)val("SELECT COUNT(*) FROM documents WHERE status = 'active'"), '/admin/documents'],
            ['News items', (int)val('SELECT COUNT(*) FROM news'), '/admin/news'],
            ['URNs issued', (int)val('SELECT COUNT(*) FROM cdri_records'), '/admin/cdri'],
            ['New DAP applications', (int)val("SELECT COUNT(*) FROM dap_applications WHERE status = 'submitted'"), '/admin/applications'],
            ['Statements expiring in 30 days', (int)val("SELECT COUNT(*) FROM dap_applications WHERE status = 'aligned' AND statement_expires_on >= ? AND statement_expires_on <= ?", [today(), $soon]), '/admin/applications'],
            ['Unhandled messages', (int)val('SELECT COUNT(*) FROM contact_messages WHERE handled = 0'), '/admin/messages'],
        ];
        admin_page('admin/overview', 'Overview', ['tiles' => $tiles]);

    // ------------------------------------------------------------ publications
    case 'documents':
        if (is_post()) {
            $action = input('action', 20);
            if ($action === 'status') {
                $st = input('status', 20);
                if ($id && in_array($st, DOC_STATUSES, true)) {
                    $doc = row('SELECT * FROM documents WHERE id = ?', [$id]);
                    if ($doc) save_document($id, ['code' => $doc['code'], 'status' => $st]);
                }
                $done('Status updated.');
            }
            $code = strtoupper(input('code', 20));
            $version = input('version', 10);
            if (!preg_match('/^[A-Z]{2,5}-\d{3}$/', $code)) $done('Code must look like CGN-001.', true);
            if (!preg_match('/^\d+\.\d+$/', $version)) $done('Version must look like 1.0 or 2.1.', true);
            $issue = input('issue_date', 10);
            if (!is_date($issue)) $done('Please enter a valid issue date.', true);
            $title = input('title', 300);
            if ($title === '') $done('Title is required.', true);
            $status = input('status', 20);
            $row = [
                'code' => $code,
                'version' => $version,
                'title' => $title,
                'category' => in_array(input('category', 100), DOC_CATEGORIES, true) ? input('category', 100) : DOC_CATEGORIES[0],
                'summary' => or_null(input('summary', 3000)),
                'issue_date' => $issue,
                'status' => in_array($status, DOC_STATUSES, true) ? $status : 'active',
                'change_note' => or_null(input('change_note', 500)),
            ];
            $dupe = val('SELECT id FROM documents WHERE code = ? AND version = ? AND id <> ?', [$code, $version, $id]);
            if ($dupe) $done('That code and version already exist.', true);
            $upload = handle_upload('file', 'pdf', 'publications/' . $code, "$code-v$version");
            if (is_string($upload) && str_starts_with($upload, 'ERR:')) $done(substr($upload, 4), true);
            if ($upload) $row['file_path'] = $upload;
            save_document($id ?: null, $row);
            $done("$code v$version saved.");
        }
        $docs = rows('SELECT * FROM documents ORDER BY code, issue_date DESC, id DESC');
        $editing = $editId ? row('SELECT * FROM documents WHERE id = ?', [$editId]) : null;
        $nv = (int)input('newversion', 20, 'get');
        $base = $nv ? row('SELECT * FROM documents WHERE id = ?', [$nv]) : null;
        admin_page('admin/documents', 'Publications', ['docs' => $docs, 'editing' => $editing, 'base' => $base]);

    // ------------------------------------------------------------ news
    case 'news':
        if (is_post()) {
            if (input('action', 20) === 'delete') {
                q('DELETE FROM news WHERE id = ?', [$id]);
                $done('News item deleted.');
            }
            $title = input('title', 300);
            if ($title === '') $done('Title is required.', true);
            $slug = slugify(input('slug', 100) ?: $title) ?: 'news-' . time();
            if (val('SELECT id FROM news WHERE slug = ? AND id <> ?', [$slug, $id])) $done('That URL slug is already used.', true);
            $kind = input('kind', 20);
            $row = [
                'title' => $title,
                'slug' => $slug,
                'kind' => in_array($kind, NEWS_KINDS, true) ? $kind : 'News',
                'excerpt' => or_null(input('excerpt', 500)),
                'body' => input('body', 50000),
                'published' => checked('published'),
                'published_at' => from_local_input(input('published_at', 20)) ?? now_utc(),
            ];
            if ($id) update('news', $id, $row);
            else insert('news', $row + ['created_at' => now_utc()]);
            $done('News item saved.');
        }
        admin_page('admin/news', 'News & notices', [
            'items' => rows('SELECT * FROM news ORDER BY published_at DESC'),
            'e' => $editId ? row('SELECT * FROM news WHERE id = ?', [$editId]) : null,
        ]);

    // ------------------------------------------------------------ key dates
    case 'dates':
        if (is_post()) {
            if (input('action', 20) === 'delete') {
                q('DELETE FROM key_dates WHERE id = ?', [$id]);
                $done('Date deleted.');
            }
            $kind = input('kind', 20);
            $row = [
                'title' => input('title', 300),
                'kind' => in_array($kind, DATE_KINDS, true) ? $kind : 'Milestone',
                'description' => or_null(input('description', 1000)),
                'starts_on' => input('starts_on', 10),
                'ends_on' => or_null(input('ends_on', 10)),
                'link' => or_null(input('link', 500)),
                'published' => checked('published'),
            ];
            if ($row['title'] === '' || !is_date($row['starts_on'])) $done('Title and start date are required.', true);
            if ($row['ends_on'] !== null && !is_date($row['ends_on'])) $done('The end date is not valid.', true);
            if ($row['link'] !== null && !preg_match('~^(https?://|/)~i', $row['link'])) $done('The link must start with https:// or /.', true);
            if ($id) update('key_dates', $id, $row);
            else insert('key_dates', $row + ['created_at' => now_utc()]);
            $done('Date saved.');
        }
        admin_page('admin/dates', 'Key dates', [
            'items' => rows('SELECT * FROM key_dates ORDER BY starts_on DESC'),
            'e' => $editId ? row('SELECT * FROM key_dates WHERE id = ?', [$editId]) : null,
        ]);

    // ------------------------------------------------------------ advisory members
    case 'advisory':
        if (is_post()) {
            if (input('action', 20) === 'delete') {
                q('DELETE FROM advisory_members WHERE id = ?', [$id]);
                $done('Member removed.');
            }
            $name = input('name', 200);
            if ($name === '') $done('Name is required.', true);
            $slug = slugify(input('slug', 100) ?: $name) ?: 'member-' . time();
            if (val('SELECT id FROM advisory_members WHERE slug = ? AND id <> ?', [$slug, $id])) $done('That URL slug is already used.', true);
            $linkedin = input('linkedin_url', 300);
            if ($linkedin !== '' && !preg_match('~^https://([a-z]+\.)?linkedin\.com/~i', $linkedin)) {
                $done('LinkedIn link must start with https://www.linkedin.com/', true);
            }
            $expertise = input('expertise', 100);
            $row = [
                'name' => $name,
                'slug' => $slug,
                'role' => or_null(input('role', 200)),
                'affiliation' => or_null(input('affiliation', 300)),
                'expertise' => in_array($expertise, EXPERTISE_AREAS, true) ? $expertise : null,
                'country' => or_null(input('country', 100)),
                'bio' => input('bio', 20000),
                'linkedin_url' => or_null($linkedin),
                'sort_order' => (int)input('sort_order', 10) ?: 100,
                'published' => checked('published'),
            ];
            $upload = handle_upload('photo', 'image', 'people', $slug);
            if (is_string($upload) && str_starts_with($upload, 'ERR:')) $done(substr($upload, 4), true);
            if ($upload) $row['photo_path'] = $upload;
            if (input('remove_photo', 5) === '1') $row['photo_path'] = null;
            if ($id) update('advisory_members', $id, $row);
            else insert('advisory_members', $row + ['created_at' => now_utc()]);
            $done("$name saved.");
        }
        admin_page('admin/advisory', 'Advisory members', [
            'items' => rows('SELECT * FROM advisory_members ORDER BY sort_order, name'),
            'e' => $editId ? row('SELECT * FROM advisory_members WHERE id = ?', [$editId]) : null,
        ]);

    // ------------------------------------------------------------ CDRI
    case 'cdri':
        if (is_post()) {
            if (input('action', 20) === 'toggle') {
                q('UPDATE cdri_records SET is_public = CASE is_public WHEN 1 THEN 0 ELSE 1 END WHERE id = ?', [$id]);
                $done('Visibility updated.');
            }
            $type = input('event_type', 50);
            $date = input('event_date', 10);
            if (!in_array($type, CDRI_EVENT_TYPES, true) || !is_date($date)) $done('Event type and date are required.', true);
            $urn = create_cdri([
                'event_type' => $type,
                'event_date' => $date,
                'jurisdiction' => or_null(input('jurisdiction', 200)),
                'submitting_party' => or_null(input('submitting_party', 300)),
                'framework_module' => or_null(input('framework_module', 200)),
                'summary' => or_null(input('summary', 2000)),
                'is_public' => checked('is_public'),
            ]);
            $done("Issued $urn.");
        }
        admin_page('admin/cdri', 'Reference Index (CDRI)', [
            'items' => rows('SELECT * FROM cdri_records ORDER BY created_at DESC, id DESC LIMIT 500'),
        ]);

    // ------------------------------------------------------------ CDRI import
    case 'cdri-import':
        require_once APP . '/lib/cdri_import.php';
        // The uploaded rows wait in the admin session until they are confirmed.
        $import = $_SESSION['cdri_import'] ?? ['batch' => '', 'rows' => [], 'errors' => []];
        if (is_post()) {
            $action = input('action', 20);
            if ($action === 'upload') {
                $f = $_FILES['file'] ?? null;
                if (!$f || is_array($f['error']) || $f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) $done('Please choose a file to import.', true);
                if ($f['size'] > 2 * 1024 * 1024) $done('The file is too large. An import file can be up to 2 MB.', true);
                $parsed = parse_cdri_csv((string)file_get_contents($f['tmp_name']));
                if ($parsed['errors']) $parsed['rows'] = []; // all or nothing
                $_SESSION['cdri_import'] = ['batch' => random_token(8)] + $parsed;
                redirect($back);
            }
            // A preview left open in another tab must not act on a newer file.
            if ($import['batch'] === '' || input('batch', 50) !== $import['batch']) $done('This preview is out of date. Please upload the file again.', true);
            $picked = array_intersect_key($import['rows'], array_flip(array_map('intval', array_filter((array)($_POST['pick'] ?? []), 'is_string'))));
            if (!$picked) $done('No rows were ticked, so nothing changed.', true);
            if ($action === 'issue') {
                $n = import_cdri_rows($picked, (bool)checked('is_public'));
                $done($n === 1 ? '1 number issued.' : "$n numbers issued.");
            }
            if ($action === 'visibility') {
                $n = 0;
                foreach ($picked as $r) {
                    if (!($f = cdri_issued_for($r))) continue;
                    q('UPDATE cdri_records SET is_public = ? WHERE id = ?', [input('public', 1) === '1' ? 1 : 0, $f['id']]);
                    $n++;
                }
                $done(($n === 1 ? '1 record is' : "$n records are") . (input('public', 1) === '1' ? ' now shown on the website.' : ' now hidden from the website.'));
            }
            $done('Nothing changed.', true);
        }
        if (input('download', 1, 'get') === '1' && $import['rows']) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="reference-index-numbers.csv"');
            exit(cdri_import_csv($import['rows']));
        }
        admin_page('admin/cdri-import', 'Import from a file', [
            'items' => array_map(fn($r) => $r + ['issued' => cdri_issued_for($r)], $import['rows']),
            'errors' => $import['errors'],
            'batch' => $import['batch'],
        ]);

    // ------------------------------------------------------------ DAP
    case 'applications':
        if (is_post()) {
            $st = input('status', 20);
            if (!in_array($st, DAP_STATUSES, true)) $done('Unknown status.', true);
            $issued = input('statement_issued_on', 10);
            if ($issued !== '' && !is_date($issued)) $done('The statement date is not valid.', true);
            update_dap($id, $st, or_null(input('reviewer_notes', 5000)), or_null($issued));
            $done('Application updated.');
        }
        admin_page('admin/applications', 'DAP applications', [
            'apps' => rows('SELECT * FROM dap_applications ORDER BY created_at DESC, id DESC'),
        ]);

    // ------------------------------------------------------------ messages
    case 'messages':
        if (is_post()) {
            if (input('action', 20) === 'delete') {
                q('DELETE FROM contact_messages WHERE id = ?', [$id]);
                $done('Message deleted.');
            }
            q('UPDATE contact_messages SET handled = CASE handled WHEN 1 THEN 0 ELSE 1 END WHERE id = ?', [$id]);
            $done('Message updated.');
        }
        admin_page('admin/messages', 'Messages', [
            'items' => rows('SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT 500'),
        ]);

    // ------------------------------------------------------------ extra pages
    case 'pages':
        if (is_post()) {
            if (input('action', 20) === 'delete') {
                q('DELETE FROM pages WHERE id = ?', [$id]);
                $done('Page deleted.');
            }
            $title = input('title', 200);
            if ($title === '') $done('Title is required.', true);
            $slug = slugify(input('slug', 100) ?: $title);
            if ($slug === '' || in_array($slug, reserved_slugs(), true)) $done('Please choose a different web address; that one is used by the site.', true);
            if (val('SELECT id FROM pages WHERE slug = ? AND id <> ?', [$slug, $id])) $done('Another page already uses that web address.', true);
            $row = [
                'title' => $title,
                'slug' => $slug,
                'intro' => or_null(input('intro', 600)),
                'description' => or_null(input('description', 300)),
                'body' => input('body', 100000),
                'show_in_footer' => checked('show_in_footer'),
                'published' => checked('published'),
                'sort_order' => (int)input('sort_order', 10) ?: 100,
                'updated_at' => now_utc(),
            ];
            if ($id) update('pages', $id, $row);
            else $id = insert('pages', $row + ['created_at' => now_utc()]);
            $done("Page saved. It is at /$slug", false, '/admin/pages?edit=' . $id);
        }
        admin_page('admin/pages', 'Pages', [
            'items' => rows('SELECT * FROM pages ORDER BY sort_order, title'),
            'e' => $editId ? row('SELECT * FROM pages WHERE id = ?', [$editId]) : null,
        ]);

    // ------------------------------------------------------------ admins
    case 'admins':
        $link = null;
        if (is_post()) {
            if (input('action', 20) === 'remove') {
                if ($id === (int)$admin['id']) $done('You cannot remove your own account.', true);
                q('DELETE FROM admins WHERE id = ?', [$id]);
                $done('Admin removed.');
            }
            $email = mb_strtolower(input('email', 320));
            if (!is_email($email)) $done('Please enter a valid email address.', true);
            $existing = row('SELECT * FROM admins WHERE email = ?', [$email]);
            $newId = $existing ? (int)$existing['id'] : insert('admins', ['email' => $email, 'created_at' => now_utc()]);
            $token = create_token($newId, 'invite', 7 * 86400);
            $link = abs_url('admin/reset?token=' . $token);
            $mailed = send_mail($email, 'You have been invited to manage the IACA website',
                "You have been added as an administrator of the IACA website.\n\nChoose your password here (the link works for 7 days, once):\n$link\n\nThen sign in at " . abs_url('admin/login') . "\n");
            start_session();
            $_SESSION['invite_link'] = ['email' => $email, 'link' => $link, 'mailed' => $mailed];
            $done("Invitation created for $email.");
        }
        $invite = $_SESSION['invite_link'] ?? null;
        unset($_SESSION['invite_link']);
        admin_page('admin/admins', 'Admins', [
            'items' => rows('SELECT * FROM admins ORDER BY email'),
            'me' => $admin,
            'invite' => $invite,
        ]);

    // ------------------------------------------------------------ settings
    case 'settings':
        if (is_post()) {
            $vals = [
                'site_name' => input('site_name', 200) ?: setting_defaults()['site_name'],
                'site_url' => rtrim(input('site_url', 200), '/'),
                'contact_email' => input('contact_email', 320),
                'contact_phone' => input('contact_phone', 60),
                'linkedin_url' => input('linkedin_url', 300),
                'notify_email' => input('notify_email', 320),
                'meta_description' => input('meta_description', 300),
                'ga_id' => strtoupper(input('ga_id', 30)),
                'google_verification' => input('google_verification', 200),
                'timezone' => input('timezone', 60) ?: 'UTC',
                'require_mfa' => checked('require_mfa') ? '1' : '0',
            ];
            if ($vals['site_url'] !== '' && !preg_match('~^https?://[^/\s]+(/[^\s]*)?$~i', $vals['site_url'])) $done('The website address must start with https://', true);
            if ($vals['contact_email'] !== '' && !is_email($vals['contact_email'])) $done('The contact email is not valid.', true);
            if ($vals['notify_email'] !== '' && !is_email($vals['notify_email'])) $done('The notification email is not valid.', true);
            if ($vals['linkedin_url'] !== '' && !preg_match('~^https://~i', $vals['linkedin_url'])) $done('The LinkedIn link must start with https://', true);
            if ($vals['ga_id'] !== '' && !preg_match('/^G-[A-Z0-9]{4,20}$/', $vals['ga_id'])) $done('The Google Analytics ID should look like G-XXXXXXXXXX.', true);
            if (preg_match('/content="([^"]+)"/', $vals['google_verification'], $m)) $vals['google_verification'] = $m[1];
            if (!in_array($vals['timezone'], timezone_identifiers_list(), true)) $vals['timezone'] = 'UTC';
            foreach ($vals as $k => $v) save_setting($k, $v);
            if (input('test_mail', 5) === '1') {
                $to = $vals['notify_email'] ?: $admin['email'];
                $ok = send_mail($to, 'Test email from the IACA website', "This is a test. If you can read it, the website can send email.\n");
                $done($ok ? "Settings saved. A test email was sent to $to. Check the spam folder if it doesn't arrive in a few minutes." : 'Settings saved, but the server refused to send the test email. Ask your hosting company to enable PHP mail().', !$ok);
            }
            $done('Settings saved.');
        }
        admin_page('admin/settings', 'Settings', ['admin' => $admin]);

    case 'backup':
        $file = db_path();
        $name = 'iaca-backup-' . gmdate('Y-m-d-His') . '.sqlite';
        $tmp = tempnam(sys_get_temp_dir(), 'iaca');
        @unlink($tmp);
        try {
            db()->exec('VACUUM INTO ' . db()->quote($tmp));
        } catch (Throwable $ex) {
            copy($file, $tmp);
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
}

not_found();

// ---------------------------------------------------------------- helpers

function admin_page(string $view, string $title, array $vars = []): never
{
    render_page($view, $vars + ['title' => $title, 'admin' => $GLOBALS['admin'], 'noindex' => true, 'flash' => take_flash()], 'admin/layout');
}

/** Addresses already used by the site, which admin-created pages cannot take. */
function reserved_slugs(): array
{
    return ['admin', 'setup', 'about', 'custody-framework', 'institutional-position', 'privacy-policy', 'terms-of-use',
        'advisory-structure', 'contact', 'documentation-alignment-program', 'news', 'publications', 'reference-index',
        'revision-log', 'feed', 'feed-xml', 'sitemap', 'robots', 'assets', 'uploads', 'app', 'privacy-policy-2',
        'custody-documentation-reference-index', 'index', 'index-php'];
}

/**
 * Save an uploaded file into uploads/<folder>/. Returns the stored path, null if
 * nothing was uploaded, or "ERR:<message>".
 * $kind 'pdf': PDF up to 25 MB. 'image': JPEG/PNG/WebP up to 3 MB.
 */
function handle_upload(string $field, string $kind, string $folder, string $baseName): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        return 'ERR:That file is larger than your hosting allows (' . ini_get('upload_max_filesize') . '). See the install guide to raise the limit.';
    }
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return 'ERR:The upload failed. Please try again.';
    $head = (string)file_get_contents($f['tmp_name'], false, null, 0, 12);
    if ($kind === 'pdf') {
        if ($f['size'] > 25 * 1024 * 1024) return 'ERR:PDF must be under 25 MB.';
        if (!str_starts_with($head, '%PDF-')) return 'ERR:Please upload a valid PDF.';
        $ext = 'pdf';
    } else {
        if ($f['size'] > 3 * 1024 * 1024) return 'ERR:Photo must be under 3 MB.';
        if (str_starts_with($head, "\xFF\xD8")) $ext = 'jpg';
        elseif (str_starts_with($head, "\x89PNG")) $ext = 'png';
        elseif (substr($head, 0, 4) === 'RIFF' && substr($head, 8, 4) === 'WEBP') $ext = 'webp';
        else return 'ERR:Photo must be a JPEG, PNG or WebP image.';
    }
    $folder = trim(preg_replace('~[^A-Za-z0-9/_-]~', '', $folder) ?? '', '/');
    $dir = ROOT . '/uploads/' . $folder;
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) return 'ERR:Could not create the uploads folder. Check its permissions are 755.';
    // Random suffix so files (for example drafts) cannot be found by guessing their address.
    $name = preg_replace('~[^A-Za-z0-9._-]~', '', $baseName) . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) return 'ERR:Could not save the file. Check the uploads folder permissions are 755.';
    @chmod($dir . '/' . $name, 0644);
    return $folder . '/' . $name;
}
