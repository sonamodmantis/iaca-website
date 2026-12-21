<?php
declare(strict_types=1);

/**
 * Very small, safe text formatting for content typed in the admin panel.
 * All text is escaped first, so stored content can never inject HTML or scripts.
 *
 *   Blank line          new paragraph
 *   ## Heading          section heading      ### Smaller heading
 *   - item              bullet list
 *   **bold**            bold text
 *   [link text](https://example.org)   link (https, http, mailto or a /site-path)
 */
function format_text(?string $text): string
{
    $text = str_replace("\r\n", "\n", (string)$text);
    $lines = explode("\n", $text);
    $html = '';
    $para = [];
    $list = [];

    $flushPara = function () use (&$para, &$html) {
        if ($para) {
            $html .= '<p>' . implode('<br>', array_map('format_inline', $para)) . "</p>\n";
            $para = [];
        }
    };
    $flushList = function () use (&$list, &$html) {
        if ($list) {
            $html .= "<ul>\n" . implode('', array_map(fn($i) => '<li>' . format_inline($i) . "</li>\n", $list)) . "</ul>\n";
            $list = [];
        }
    };

    foreach ($lines as $line) {
        $t = rtrim($line);
        if (trim($t) === '') {
            $flushPara();
            $flushList();
            continue;
        }
        if (preg_match('/^\s*#{3}\s+(.+)$/', $t, $m)) {
            $flushPara();
            $flushList();
            $html .= '<h3>' . format_inline($m[1]) . "</h3>\n";
        } elseif (preg_match('/^\s*#{1,2}\s+(.+)$/', $t, $m)) {
            $flushPara();
            $flushList();
            $html .= '<h2>' . format_inline($m[1]) . "</h2>\n";
        } elseif (preg_match('/^\s*[-*•]\s+(.+)$/u', $t, $m)) {
            $flushPara();
            $list[] = $m[1];
        } else {
            $flushList();
            $para[] = trim($t);
        }
    }
    $flushPara();
    $flushList();
    return $html;
}

function format_inline(string $s): string
{
    $s = e($s);
    // [text](url)
    $s = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) {
        $href = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        if (!preg_match('~^(https?://|mailto:|/)~i', $href)) return $m[0];
        if (str_starts_with($href, '/') && !str_starts_with($href, '//')) $href = url($href);
        $ext = preg_match('~^https?://~i', $href) ? ' rel="noopener"' : '';
        return '<a href="' . e($href) . '"' . $ext . '>' . $m[1] . '</a>';
    }, $s) ?? $s;
    // **bold**
    $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s) ?? $s;
    return $s;
}

/** Plain-text version (for meta descriptions). */
function plain_text(?string $text, int $max = 300): string
{
    $t = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', (string)$text) ?? '';
    $t = preg_replace('/^\s*(#+|[-*•])\s+/m', '', $t) ?? '';
    $t = str_replace('**', '', $t);
    $t = trim(preg_replace('/\s+/', ' ', $t) ?? '');
    return mb_strlen($t) > $max ? rtrim(mb_substr($t, 0, $max - 1)) . '…' : $t;
}
