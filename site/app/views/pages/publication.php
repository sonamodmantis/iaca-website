<?php $f = file_url($current['file_path']); ?>
<div class="mx-auto max-w-6xl px-5 py-14">
  <a href="<?= e(url('publications')) ?>" class="text-sm underline underline-offset-4">All publications</a>
  <div class="mt-8 grid gap-12 lg:grid-cols-[1fr_300px]">
    <div>
      <p class="font-mono text-accent"><?= e($current['code']) ?></p>
      <h1 class="mt-2 font-serif text-4xl"><?= e($current['title']) ?></h1>
      <p class="mt-3 text-sm text-ink-soft"><?= e($current['category']) ?></p>
      <?php if ($current['summary']): ?><p class="mt-6 text-lg leading-relaxed text-ink-soft"><?= e($current['summary']) ?></p><?php endif; ?>
      <div class="mt-8">
        <?php if ($f): ?>
          <a href="<?= e($f) ?>" class="btn">Download v<?= e($current['version']) ?> (PDF)</a>
        <?php else: ?>
          <p class="text-sm text-ink-soft">The downloadable file will be made available when this document is formally released.</p>
        <?php endif; ?>
      </div>

      <h2 class="mt-14 font-serif text-2xl">Version history</h2>
      <ol class="mt-4 divide-y divide-rule border-y border-rule">
        <?php foreach ($versions as $v): $vf = file_url($v['file_path']); ?>
          <li class="grid grid-cols-[70px_1fr_auto] items-baseline gap-4 py-4">
            <span class="font-mono">v<?= e($v['version']) ?></span>
            <span>
              <span class="block text-sm"><?= e(format_date($v['issue_date'])) ?></span>
              <?php if ($v['change_note']): ?><span class="text-sm text-ink-soft"><?= e($v['change_note']) ?></span><?php endif; ?>
              <?php if ($vf): ?><a href="<?= e($vf) ?>" class="ml-2 text-sm underline">PDF</a><?php endif; ?>
            </span>
            <?= status_badge($v['status']) ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <aside class="space-y-6">
      <dl class="border border-rule bg-card p-5 text-sm">
        <dt class="text-ink-soft">Current version</dt>
        <dd class="mb-3 font-medium">v<?= e($current['version']) ?></dd>
        <dt class="text-ink-soft">Issue date</dt>
        <dd class="mb-3 font-medium"><?= e(format_date($current['issue_date'])) ?></dd>
        <dt class="text-ink-soft">Status</dt>
        <dd><?= status_badge($current['status']) ?></dd>
      </dl>
      <?= notice('Superseded versions remain archived here and are clearly marked as inactive.') ?>
    </aside>
  </div>
</div>
