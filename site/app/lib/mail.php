<?php
declare(strict_types=1);

/**
 * Plain-text email through the hosting's own mail server (PHP mail()).
 * Sent from no-reply@<your domain>. Returns false if the server refused it.
 */
function send_mail(string $to, string $subject, string $body): bool
{
    if (!is_email($to)) return false;
    $host = (string)parse_url(site_url(), PHP_URL_HOST);
    $host = preg_replace('/^www\./', '', $host ?: 'localhost');
    $from = 'no-reply@' . $host;
    $name = 'IACA website';
    $headers = [
        'From: ' . $name . ' <' . $from . '>',
        'Reply-To: ' . contact_email(),
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Mailer: IACA',
    ];
    $subject = '=?UTF-8?B?' . base64_encode(str_replace(["\r", "\n"], ' ', $subject)) . '?=';
    try {
        return @mail($to, $subject, wordwrap($body, 900), implode("\r\n", $headers), '-f' . $from);
    } catch (Throwable $e) {
        error_log('[IACA] mail failed: ' . $e->getMessage());
        return false;
    }
}

/** Tell the site owner about a new form submission, if a notification address is set. */
function notify_owner(string $subject, string $body): void
{
    $to = trim(setting('notify_email'));
    if ($to !== '') send_mail($to, $subject, $body . "\n\nOpen the admin panel: " . abs_url('admin') . "\n");
}
