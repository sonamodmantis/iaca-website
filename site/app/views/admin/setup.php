<div class="grid min-h-screen place-items-center px-5 py-10">
  <div class="w-full max-w-lg border border-rule bg-card p-8">
    <p class="eyebrow">IACA website</p>
    <?php if ($resetMode): ?>
      <h1 class="mt-2 font-serif text-2xl">Recover admin access</h1>
      <p class="mt-3 text-sm text-ink-soft">Enter an admin email and a new password. If the email belongs to an existing admin, their password is replaced and their authenticator app is removed (they set it up again after signing in). A new email creates a new admin. The reset-admin file is deleted afterwards.</p>
    <?php else: ?>
      <h1 class="mt-2 font-serif text-2xl">Set up the website</h1>
      <p class="mt-3 text-sm text-ink-soft">This page appears only once. It creates the website's private database and your admin account.</p>
    <?php endif; ?>

    <ul class="mt-6 space-y-2 text-sm">
      <?php foreach ($checks as [$label, $ok, $fix]): ?>
        <li class="flex gap-2"><span class="<?= $ok ? 'text-ok' : 'text-accent' ?> font-semibold"><?= $ok ? '✓' : '✗' ?></span>
          <span><?= e($label) ?><?php if (!$ok): ?><br><span class="text-ink-soft"><?= e($fix) ?></span><?php endif; ?></span></li>
      <?php endforeach; ?>
    </ul>

    <?php if ($ready): ?>
      <form method="post" action="<?= e(url('setup')) ?>" class="mt-8 space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="label" for="email">Admin email</label>
          <input id="email" name="email" type="email" required autocomplete="username" class="field" value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div>
          <label class="label" for="password">Password (at least 12 characters)</label>
          <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="field">
        </div>
        <div>
          <label class="label" for="confirm">Repeat password</label>
          <input id="confirm" name="confirm" type="password" required minlength="12" autocomplete="new-password" class="field">
        </div>
        <?php if ($error): ?><p class="text-sm text-accent"><?= e($error) ?></p><?php endif; ?>
        <button class="btn w-full justify-center"><?= $resetMode ? 'Save and sign in' : 'Create my admin account' ?></button>
      </form>
    <?php else: ?>
      <p class="mt-6 border-l-2 border-accent bg-accent-soft px-4 py-3 text-sm">Fix the items marked ✗ above, then reload this page.</p>
    <?php endif; ?>
  </div>
</div>
