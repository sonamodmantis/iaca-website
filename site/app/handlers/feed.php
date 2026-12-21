<?php
declare(strict_types=1);

// One feed for everything that changes: news, new document versions and key dates.
$x = fn(?string $s) => htmlspecialchars((string)$s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
$items = [];
foreach (get_news(50) as $n) {
    $items[] = ['title' => $n['title'], 'link' => abs_url('news/' . $n['slug']), 'date' => $n['published_at'],
        'desc' => $n['excerpt'] ?? '', 'cat' => $n['kind'], 'guid' => 'news-' . $n['id']];
}
foreach (get_documents() as $d) {
    $items[] = ['title' => "{$d['code']} {$d['title']}, version {$d['version']}" . ($d['status'] === 'superseded' ? ' (superseded)' : ''),
        'link' => abs_url('publications/' . $d['code']), 'date' => $d['created_at'] ?: $d['issue_date'],
        'desc' => $d['change_note'] ?: ($d['summary'] ?? ''), 'cat' => 'Publication', 'guid' => "doc-{$d['code']}-{$d['version']}"];
}
foreach (get_key_dates() as $k) {
    $items[] = ['title' => "{$k['kind']}: {$k['title']} ({$k['starts_on']}" . ($k['ends_on'] ? " to {$k['ends_on']}" : '') . ')',
        'link' => abs_url('news#dates'), 'date' => $k['created_at'] ?: $k['starts_on'],
        'desc' => $k['description'] ?? '', 'cat' => 'Key date', 'guid' => 'date-' . $k['id']];
}
usort($items, fn($a, $b) => strcmp($b['date'], $a['date']));
$items = array_slice($items, 0, 60);

header('Content-Type: application/rss+xml; charset=utf-8');
header('Cache-Control: public, max-age=600');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
<title><?= $x(setting('site_name')) ?> (IACA)</title>
<link><?= $x(site_url()) ?></link>
<atom:link href="<?= $x(abs_url('feed.xml')) ?>" rel="self" type="application/rss+xml"/>
<description>News, notices, publication releases and key dates from IACA.</description>
<language>en</language>
<?php foreach ($items as $i): ?>
<item>
<title><?= $x($i['title']) ?></title>
<link><?= $x($i['link']) ?></link>
<guid isPermaLink="false"><?= $x($i['guid']) ?></guid>
<pubDate><?= gmdate('D, d M Y H:i:s', strtotime($i['date'] . (strlen($i['date']) === 10 ? ' 00:00:00' : '') . ' UTC')) ?> GMT</pubDate>
<category><?= $x($i['cat']) ?></category>
<description><?= $x($i['desc']) ?></description>
</item>
<?php endforeach; ?>
</channel>
</rss>
