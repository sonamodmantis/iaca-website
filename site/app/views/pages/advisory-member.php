<div class="mx-auto max-w-4xl px-5 py-14">
  <a href="<?= e(url('advisory-structure#members')) ?>" class="text-sm underline underline-offset-4">Advisory Structure</a>
  <div class="mt-8 flex flex-col gap-8 sm:flex-row">
    <?= member_photo($m['name'], $m['photo_path'], 160) ?>
    <div>
      <h1 class="font-serif text-4xl"><?= e($m['name']) ?></h1>
      <?php if ($m['role']): ?><p class="mt-2 text-lg"><?= e($m['role']) ?></p><?php endif; ?>
      <p class="text-ink-soft"><?= e(join_nonempty([$m['affiliation'], $m['country']])) ?></p>
      <?php if ($m['expertise']): ?><p class="mt-2 text-sm text-accent"><?= e($m['expertise']) ?></p><?php endif; ?>
      <?php if ($m['linkedin_url']): ?>
        <a href="<?= e($m['linkedin_url']) ?>" rel="noopener" class="mt-3 inline-block text-sm underline underline-offset-4">LinkedIn profile</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="prose-iaca mt-10"><?= format_text($m['bio']) ?></div>
  <div class="mt-10">
    <?= notice('Advisory participation is consultative. It carries no decision-making, regulatory, certification or enforcement authority.') ?>
  </div>
</div>
