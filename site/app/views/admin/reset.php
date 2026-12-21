<div class="grid min-h-screen place-items-center px-5">
  <div class="w-full max-w-sm border border-rule bg-card p-8">
    <p class="eyebrow">IACA admin</p>
    <h1 class="mt-2 font-serif text-2xl">Choose a password</h1>
    <?php if (!$found): ?>
      <p class="mt-4 text-sm text-accent">That link is invalid, has already been used or has expired. Ask for a new one.</p>
      <a href="<?= e(url('admin/forgot')) ?>" class="mt-4 inline-block text-sm underline underline-offset-4">Request a new reset link</a>
    <?php else: ?>
      <p class="mt-3 text-sm text-ink-soft">For <?= e($found[1]['email']) ?></p>
      <form method="post" action="<?= e(url('admin/reset')) ?>" class="mt-6 space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div>
          <label class="label" for="password">New password (at least 12 characters)</label>
          <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="field">
        </div>
        <div>
          <label class="label" for="confirm">Repeat new password</label>
          <input id="confirm" name="confirm" type="password" required minlength="12" autocomplete="new-password" class="field">
        </div>
        <?php if ($error): ?><p class="text-sm text-accent"><?= e($error) ?></p><?php endif; ?>
        <button class="btn w-full justify-center">Save password</button>
      </form>
    <?php endif; ?>
  </div>
</div>
