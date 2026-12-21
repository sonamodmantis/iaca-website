<?php
declare(strict_types=1);

/** @var string $path */

$static = [
    '/about' => ['pages/about', 'About'],
    '/custody-framework' => ['pages/custody-framework', 'Custody Framework (ICF)'],
    '/institutional-position' => ['pages/institutional-position', 'Institutional Position'],
    '/privacy-policy' => ['pages/privacy-policy', 'Privacy Policy'],
    '/terms-of-use' => ['pages/terms-of-use', 'Terms of Use'],
];
if (isset($static[$path])) {
    render_page($static[$path][0], ['title' => $static[$path][1]]);
}

switch ($path) {
    case '/':
        $docs = array_slice(array_values(array_filter(get_documents(), fn($d) => $d['status'] === 'active')), 0, 4);
        $today = today();
        $upcoming = array_slice(array_values(array_filter(get_key_dates(), fn($d) => ($d['ends_on'] ?: $d['starts_on']) >= $today)), 0, 4);
        render_page('pages/home', ['docs' => $docs, 'news' => get_news(3), 'upcoming' => $upcoming, 'is_home' => true]);

    case '/advisory-structure':
        render_page('pages/advisory', ['title' => 'Advisory Structure', 'members' => get_advisory_members()]);

    case '/contact':
        $state = null;
        if (is_post()) $state = handle_contact();
        render_page('pages/contact', ['title' => 'Contact', 'state' => $state]);

    case '/documentation-alignment-program':
        $state = null;
        if (is_post()) $state = handle_dap();
        $ref = strtoupper(input('ref', 40, 'get'));
        $statement = $ref !== '' ? lookup_dap_statement($ref) : null;
        render_page('pages/dap', [
            'title' => 'Documentation Alignment Program (DAP)',
            'state' => $state,
            'ref' => $ref,
            'statement' => $statement,
        ]);

    case '/news':
        $today = today();
        $dates = get_key_dates();
        render_page('pages/news', [
            'title' => 'News & Key Dates',
            'news' => get_news(),
            'upcoming' => array_values(array_filter($dates, fn($d) => ($d['ends_on'] ?: $d['starts_on']) >= $today)),
            'past' => array_reverse(array_values(array_filter($dates, fn($d) => ($d['ends_on'] ?: $d['starts_on']) < $today))),
        ]);

    case '/publications':
        $cat = input('category', 100, 'get');
        $q = mb_strtolower(input('q', 200, 'get'));
        $showAll = input('show', 10, 'get') === 'all';
        $docs = array_values(array_filter(get_documents(), function ($d) use ($cat, $q, $showAll) {
            return ($showAll || $d['status'] === 'active')
                && ($cat === '' || $d['category'] === $cat)
                && ($q === '' || str_contains(mb_strtolower($d['code'] . ' ' . $d['title'] . ' ' . ($d['summary'] ?? '')), $q));
        }));
        render_page('pages/publications', ['title' => 'Publications', 'docs' => $docs, 'cat' => $cat, 'q' => $q, 'showAll' => $showAll]);

    case '/reference-index':
        $urn = strtoupper(input('urn', 60, 'get'));
        $valid = (bool)preg_match('/^IACA-CDRI-\d{4}-\d{4,}$/', $urn);
        $record = $valid ? lookup_urn($urn) : null;
        render_page('pages/reference-index', [
            'title' => 'Custody Documentation Reference Index (CDRI)',
            'urn' => $urn, 'valid' => $valid, 'record' => $record,
        ]);

    case '/revision-log':
        $docs = get_documents();
        usort($docs, fn($a, $b) => strcmp($b['issue_date'], $a['issue_date']) ?: strcmp($a['code'], $b['code']));
        render_page('pages/revision-log', ['title' => 'Revision Log', 'docs' => $docs]);

    case '/feed.xml':
        require APP . '/handlers/feed.php';
        exit;

    case '/sitemap.xml':
        require APP . '/handlers/sitemap.php';
        exit;

    case '/robots.txt':
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /setup\n\nSitemap: " . abs_url('sitemap.xml') . "\n";
        exit;
}

if (preg_match('~^/advisory-structure/([a-z0-9-]+)$~', $path, $m)) {
    $member = get_advisory_member($m[1]);
    if (!$member) not_found();
    render_page('pages/advisory-member', [
        'title' => $member['name'] . ', Advisory Structure',
        'description' => plain_text($member['bio'], 160),
        'm' => $member,
    ]);
}

if (preg_match('~^/news/([A-Za-z0-9-]+)$~', $path, $m)) {
    $n = get_news_item($m[1]);
    if (!$n) not_found();
    render_page('pages/news-item', ['title' => $n['title'], 'description' => $n['excerpt'] ?: plain_text($n['body'], 160), 'n' => $n, 'og_type' => 'article']);
}

if (preg_match('~^/publications/([A-Za-z0-9-]+)$~', $path, $m)) {
    $versions = get_document_versions($m[1]);
    if (!$versions) not_found();
    $current = null;
    foreach ($versions as $v) if ($v['status'] === 'active') { $current = $v; break; }
    $current ??= $versions[0];
    render_page('pages/publication', [
        'title' => $current['code'] . ' ' . $current['title'],
        'description' => $current['summary'] ? plain_text($current['summary'], 160) : null,
        'versions' => $versions,
        'current' => $current,
    ]);
}

// Pages created in the admin panel live at /their-slug.
if (preg_match('~^/([a-z0-9-]+)$~', $path, $m)) {
    $page = get_page($m[1]);
    if ($page) {
        render_page('pages/custom', [
            'title' => $page['title'],
            'description' => $page['description'] ?: ($page['intro'] ?: plain_text($page['body'], 160)),
            'page' => $page,
        ]);
    }
}

not_found();

// ---------------------------------------------------------------- form handlers

function handle_contact(): array
{
    $ok = ['ok' => true, 'message' => 'Thank you. Your message has been received.'];
    if (looks_like_bot()) return $ok; // pretend success so bots don't adapt
    $row = [
        'name' => input('name', 200),
        'email' => mb_strtolower(input('email', 320)),
        'organisation' => or_null(input('organisation', 300)),
        'topic' => input('topic', 100) ?: 'General',
        'message' => input('message', 5000),
    ];
    if ($row['name'] === '' || !is_email($row['email']) || mb_strlen($row['message']) < 10) {
        return ['ok' => false, 'message' => 'Please give your name, a valid email and a message of at least 10 characters.'];
    }
    if (!rate_limit('contact', 5, 3600)) {
        return ['ok' => false, 'message' => 'Too many submissions from your connection. Please try again later.'];
    }
    insert('contact_messages', $row + ['created_at' => now_utc()]);
    notify_owner('New website message: ' . $row['topic'],
        "From: {$row['name']} <{$row['email']}>\nOrganisation: " . ($row['organisation'] ?? '-') . "\n\n{$row['message']}");
    return $ok;
}

function handle_dap(): array
{
    if (looks_like_bot()) return ['ok' => true, 'message' => 'Your application has been received.'];
    $row = [
        'institution' => input('institution', 300),
        'contact_name' => input('contact_name', 200),
        'email' => mb_strtolower(input('email', 320)),
        'country' => or_null(input('country', 100)),
        'documentation_overview' => input('documentation_overview', 10000),
    ];
    if ($row['institution'] === '' || $row['contact_name'] === '' || !is_email($row['email']) || mb_strlen($row['documentation_overview']) < 30) {
        return ['ok' => false, 'message' => 'Please complete all required fields. The documentation overview needs at least 30 characters.'];
    }
    if (input('ack') !== 'on') {
        return ['ok' => false, 'message' => 'Please confirm you understand the scope of the program.'];
    }
    if (!rate_limit('dap', 3, 86400)) {
        return ['ok' => false, 'message' => 'Too many submissions from your connection. Please try again later.'];
    }
    $ref = create_dap_application($row);
    notify_owner('New DAP application ' . $ref,
        "Institution: {$row['institution']}\nContact: {$row['contact_name']} <{$row['email']}>\nCountry: " . ($row['country'] ?? '-'));
    return [
        'ok' => true,
        'message' => "Your application has been received. Your reference is $ref. Please keep it for your records. IACA will contact you by email.",
    ];
}
