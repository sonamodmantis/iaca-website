<?php
declare(strict_types=1);

$urls = [];
foreach (['', 'about', 'custody-framework', 'publications', 'revision-log', 'reference-index',
    'documentation-alignment-program', 'news', 'advisory-structure', 'institutional-position',
    'contact', 'privacy-policy', 'terms-of-use'] as $p) {
    $urls[] = [abs_url($p), null];
}
foreach (array_unique(array_column(get_documents(), 'code')) as $c) $urls[] = [abs_url('publications/' . $c), null];
foreach (get_news() as $n) $urls[] = [abs_url('news/' . $n['slug']), substr($n['published_at'], 0, 10)];
foreach (get_advisory_members() as $m) $urls[] = [abs_url('advisory-structure/' . $m['slug']), null];
foreach (rows('SELECT slug, updated_at FROM pages WHERE published = 1') as $p) $urls[] = [abs_url($p['slug']), substr($p['updated_at'], 0, 10)];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $mod]) {
    echo '<url><loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . '</loc>' . ($mod ? "<lastmod>$mod</lastmod>" : '') . "</url>\n";
}
echo "</urlset>\n";
