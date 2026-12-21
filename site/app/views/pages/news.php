<?php
$dateList = function (array $items, string $empty, bool $muted = false): string {
    if (!$items) return '<p class="mt-6 border-y border-rule py-6 text-ink-soft">' . e($empty) . '</p>';
    $h = '<ul class="mt-6 divide-y divide-rule border-y border-rule' . ($muted ? ' opacity-70' : '') . '">';
    foreach ($items as $d) {
        $h .= '<li class="grid grid-cols-[88px_1fr] gap-4 py-4"><div class="text-sm"><p class="font-semibold">' . e(format_date($d['starts_on'])) . '</p>';
        if ($d['ends_on'] && $d['ends_on'] !== $d['starts_on']) $h .= '<p class="text-ink-soft">to ' . e(format_date($d['ends_on'])) . '</p>';
        $h .= '</div><div><p class="text-xs uppercase tracking-wider text-accent">' . e($d['kind']) . '</p><p class="mt-1 font-medium">' . e($d['title']) . '</p>';
        if ($d['description']) $h .= '<p class="mt-1 text-sm text-ink-soft">' . e($d['description']) . '</p>';
        if ($d['link']) $h .= '<a href="' . e($d['link']) . '" class="mt-1 inline-block text-sm underline underline-offset-4">Details</a>';
        $h .= '</div></li>';
    }
    return $h . '</ul>';
};
?>
<?= page_header('News & Key Dates', 'Notices, releases and the IACA calendar.',
    'Announcements of new and revised publications, program notices, and the dates of upcoming releases, review windows and meetings.') ?>
<div class="mx-auto grid max-w-6xl gap-14 px-5 py-12 lg:grid-cols-[1.5fr_1fr]">
  <section>
    <div class="flex items-baseline justify-between">
      <h2 class="font-serif text-2xl">News &amp; notices</h2>
      <a href="<?= e(url('feed.xml')) ?>" class="text-sm underline underline-offset-4">RSS feed</a>
    </div>
    <?php if (!$news): ?>
      <p class="mt-6 border-y border-rule py-6 text-ink-soft">No news has been published yet.</p>
    <?php else: ?>
      <ul class="mt-6 divide-y divide-rule border-y border-rule">
        <?php foreach ($news as $n): ?>
          <li class="py-6">
            <p class="text-xs uppercase tracking-wider text-ink-soft"><?= e($n['kind']) ?> · <?= e(format_date($n['published_at'])) ?></p>
            <a href="<?= e(url('news/' . $n['slug'])) ?>" class="mt-2 block font-serif text-xl hover:text-accent"><?= e($n['title']) ?></a>
            <?php if ($n['excerpt']): ?><p class="mt-2 text-ink-soft"><?= e($n['excerpt']) ?></p><?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
  <section id="dates" class="scroll-mt-28">
    <h2 class="font-serif text-2xl">Upcoming dates</h2>
    <?= $dateList($upcoming, 'No upcoming dates are scheduled.') ?>
    <?php if ($past): ?>
      <h3 class="mt-10 text-sm font-semibold uppercase tracking-wider text-ink-soft">Past</h3>
      <?= $dateList(array_slice($past, 0, 10), '', true) ?>
    <?php endif; ?>
  </section>
</div>
