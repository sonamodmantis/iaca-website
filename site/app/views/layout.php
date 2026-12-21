<?php
/** Public page layout. Variables: $content, optional $title, $description, $noindex, $og_type. */
$siteName = setting('site_name');
$fullTitle = isset($title) && $title ? $title . ' · IACA' : $siteName . ' (IACA)';
$desc = isset($description) && $description ? $description : setting('meta_description');
$canonical = abs_url(ltrim(request_path(), '/'));
$ga = ga_id();
$verify = trim(setting('google_verification'));
$email = contact_email();
$linkedin = setting('linkedin_url');
$extraPages = footer_pages();
?><!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex">
<?php else: ?><link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
<meta property="og:type" content="<?= e($og_type ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($title ?? $siteName) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:locale" content="en_GB">
<meta name="twitter:card" content="summary">
<?php if ($verify !== ''): ?><meta name="google-site-verification" content="<?= e($verify) ?>">
<?php endif; ?>
<link rel="icon" href="<?= e(asset('icon.svg')) ?>" type="image/svg+xml">
<link rel="alternate" type="application/rss+xml" title="IACA news and publications" href="<?= e(url('feed.xml')) ?>">
<link rel="preload" href="<?= e(url('assets/fonts/inter-latin-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php if ($ga !== ''): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script nonce="<?= e(csp_nonce()) ?>">
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', <?= json_encode($ga) ?>, { anonymize_ip: true });
</script>
<?php endif; ?>
</head>
<body class="min-h-full flex flex-col font-sans">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-ink focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

<header class="border-b border-rule bg-paper/95 backdrop-blur sticky top-0 z-30">
  <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-5 py-4">
    <a href="<?= e(url('/')) ?>" class="flex min-w-0 items-center gap-3 xl:shrink-0" aria-label="IACA home">
      <span class="grid h-10 w-10 shrink-0 place-items-center border border-ink font-serif text-[0.95rem] font-semibold tracking-wide">IA</span>
      <span class="leading-tight">
        <span class="block font-serif text-[0.98rem] font-semibold leading-snug sm:whitespace-nowrap sm:text-[1.05rem]"><?= e($siteName) ?></span>
        <span class="hidden text-[0.68rem] uppercase tracking-[0.16em] text-ink-soft sm:block">IACA · Documentation &amp; Stewardship</span>
      </span>
    </a>
    <nav aria-label="Main" class="hidden xl:flex items-center gap-5 text-[0.86rem]">
      <?php foreach (PRIMARY_NAV as [$href, $label]): $active = is_active_nav($href); ?>
        <a href="<?= e(url($href)) ?>"<?= $active ? ' aria-current="page"' : '' ?> class="whitespace-nowrap border-b py-1 hover:text-accent <?= $active ? 'border-accent text-accent' : 'border-transparent' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <details class="group shrink-0 xl:hidden">
      <summary class="cursor-pointer list-none border border-ink px-3 py-1.5 text-sm [&::-webkit-details-marker]:hidden" aria-label="Menu">
        <span class="group-open:hidden">Menu</span><span class="hidden group-open:inline">Close</span>
      </summary>
      <nav class="absolute left-0 right-0 top-full border-b border-rule bg-paper px-5 py-4 shadow-sm">
        <?php foreach (PRIMARY_NAV as [$href, $label]): ?>
          <a href="<?= e(url($href)) ?>" class="block border-b border-rule py-3 last:border-0"><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
    </details>
  </div>
</header>

<main id="main" class="flex-1"><?= $content ?></main>

<?php
$cols = [
    'Framework' => [
        ['/custody-framework', 'Custody Framework (ICF)'],
        ['/publications', 'Publications'],
        ['/revision-log', 'Revision Log'],
        ['/reference-index', 'Reference Index (CDRI)'],
        ['/documentation-alignment-program', 'Alignment Program (DAP)'],
    ],
    'Institution' => [
        ['/about', 'About IACA'],
        ['/advisory-structure', 'Advisory Structure'],
        ['/institutional-position', 'Institutional Position'],
        ['/news', 'News & Key Dates'],
        ['/feed.xml', 'RSS feed'],
        ['/contact', 'Contact'],
    ],
    'Legal' => [
        ['/privacy-policy', 'Privacy Policy'],
        ['/terms-of-use', 'Terms of Use'],
    ],
];
foreach ($extraPages as $p) $cols['Institution'][] = ['/' . $p['slug'], $p['title']];
?>
<footer class="mt-24 border-t border-rule bg-ink text-white/80">
  <div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
    <div>
      <p class="font-serif text-lg text-white"><?= e($siteName) ?></p>
      <p class="mt-3 text-sm leading-relaxed">An independent, standards-oriented initiative promoting structured documentation and responsible stewardship of physical artworks across jurisdictions.</p>
      <p class="mt-4 text-sm"><a class="underline underline-offset-4" href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
      <?php if ($linkedin): ?>
        <p class="mt-2 text-sm"><a class="underline underline-offset-4" href="<?= e($linkedin) ?>" rel="noopener">LinkedIn</a></p>
      <?php endif; ?>
    </div>
    <?php foreach ($cols as $colTitle => $links): ?>
      <div>
        <p class="text-xs uppercase tracking-[0.16em] text-white/50"><?= e($colTitle) ?></p>
        <ul class="mt-4 space-y-2 text-sm">
          <?php foreach ($links as [$href, $label]): ?>
            <li><a href="<?= e(url($href)) ?>" class="hover:text-white"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="border-t border-white/10">
    <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-3 px-5 py-5 text-xs text-white/50">
      <p>© <?= date('Y') ?> <?= e($siteName) ?>. All materials are informational.</p>
      <p>IACA is not a regulatory, certification, valuation or enforcement body.</p>
    </div>
  </div>
</footer>
</body>
</html>
