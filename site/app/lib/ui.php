<?php
declare(strict_types=1);

/** Small building blocks shared by the page templates. */

const PRIMARY_NAV = [
    ['/about', 'About'],
    ['/custody-framework', 'Custody Framework'],
    ['/publications', 'Publications'],
    ['/reference-index', 'Reference Index'],
    ['/documentation-alignment-program', 'Alignment Program'],
    ['/news', 'News & Dates'],
    ['/contact', 'Contact'],
];

function page_header(?string $eyebrow, string $title, ?string $intro = null): string
{
    $h = '<section class="border-b border-rule"><div class="mx-auto max-w-6xl px-5 pb-12 pt-16">';
    if ($eyebrow) $h .= '<p class="eyebrow">' . e($eyebrow) . '</p>';
    $h .= '<h1 class="mt-3 max-w-3xl font-serif text-4xl leading-tight md:text-5xl">' . e($title) . '</h1>';
    if ($intro) $h .= '<div class="mt-5 max-w-2xl text-lg leading-relaxed text-ink-soft">' . e($intro) . '</div>';
    return $h . '</div></section>';
}

/** Opens the two-column text layout. Pass aside HTML to prose_close(). */
function prose_open(): string
{
    return '<div class="mx-auto grid max-w-6xl gap-12 px-5 py-12 lg:grid-cols-[1fr_280px]"><article class="prose-iaca max-w-3xl">';
}

function prose_close(?string $asideHtml = null): string
{
    return '</article>' . ($asideHtml ? '<aside class="space-y-6 lg:pt-10">' . $asideHtml . '</aside>' : '') . '</div>';
}

/** A highlighted note. $html is trusted template HTML, not user content. */
function notice(string $html): string
{
    return '<div class="h-fit border-l-2 border-accent bg-accent-soft px-5 py-4 text-sm leading-relaxed text-ink">' . $html . '</div>';
}

function status_badge(string $status): string
{
    $map = [
        'active' => 'bg-[#e5f0e8] text-ok',
        'aligned' => 'bg-[#e5f0e8] text-ok',
        'superseded' => 'bg-[#f3ead9] text-warn',
        'withdrawn' => 'bg-[#eee] text-ink-soft',
        'draft' => 'bg-[#eee] text-ink-soft',
        'submitted' => 'bg-[#e7ecf4] text-ink',
        'under_review' => 'bg-[#f3ead9] text-warn',
        'not_aligned' => 'bg-[#eee] text-ink-soft',
    ];
    $cls = $map[$status] ?? 'bg-[#eee]';
    return '<span class="inline-block rounded-sm px-2 py-0.5 text-[0.7rem] font-semibold uppercase tracking-wider ' . $cls . '">'
        . e(str_replace('_', ' ', $status)) . '</span>';
}

function member_photo(string $name, ?string $path, int $size = 72): string
{
    $url = file_url($path);
    if ($url) {
        return '<img src="' . e($url) . '" alt="' . e($name) . '" width="' . $size . '" height="' . $size
            . '" class="shrink-0 object-cover grayscale" style="width:' . $size . 'px;height:' . $size . 'px">';
    }
    return '<span class="grid shrink-0 place-items-center bg-ink font-serif text-white" style="width:' . $size . 'px;height:' . $size
        . 'px;font-size:' . round($size / 2.8) . 'px" aria-hidden="true">' . e(initials($name)) . '</span>';
}

function form_result(?array $state): string
{
    if (!$state) return '';
    $cls = $state['ok'] ? 'border-ok bg-[#e5f0e8]' : 'border-accent bg-accent-soft';
    return '<p role="status" class="border-l-2 px-4 py-3 text-sm ' . $cls . '">' . e($state['message']) . '</p>';
}

function is_active_nav(string $href): bool
{
    $p = request_path();
    return $p === $href || str_starts_with($p, $href . '/');
}

/** <option> list. */
function options(array $values, ?string $selected, array $labels = []): string
{
    $h = '';
    foreach ($values as $v) {
        $h .= '<option value="' . e($v) . '"' . ((string)$selected === (string)$v ? ' selected' : '') . '>' . e($labels[$v] ?? $v) . '</option>';
    }
    return $h;
}

function old(?array $src, string $key, string $default = ''): string
{
    return e(isset($src[$key]) && $src[$key] !== null ? (string)$src[$key] : $default);
}
