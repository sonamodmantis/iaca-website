<article class="mx-auto max-w-3xl px-5 py-14">
  <a href="<?= e(url('news')) ?>" class="text-sm underline underline-offset-4">All news</a>
  <p class="mt-8 text-xs uppercase tracking-wider text-ink-soft"><?= e($n['kind']) ?> · <?= e(format_date($n['published_at'])) ?></p>
  <h1 class="mt-3 font-serif text-4xl leading-tight"><?= e($n['title']) ?></h1>
  <?php if ($n['excerpt']): ?><p class="mt-5 text-lg text-ink-soft"><?= e($n['excerpt']) ?></p><?php endif; ?>
  <div class="prose-iaca mt-10"><?= format_text($n['body']) ?></div>
</article>
