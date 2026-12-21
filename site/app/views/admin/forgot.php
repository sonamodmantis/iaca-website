<div class="grid min-h-screen place-items-center px-5">
  <div class="w-full max-w-sm border border-rule bg-card p-8">
    <p class="eyebrow">IACA admin</p>
    <h1 class="mt-2 font-serif text-2xl">Reset your password</h1>
    <?php if ($sent): ?>
      <p class="mt-4 text-sm text-ink-soft">If that email belongs to an admin, a reset link is on its way. It works for 1 hour. Check your spam folder if it hasn't arrived in a few minutes.</p>
    <?php else: ?>
      <form method="post" action="<?= e(url('admin/forgot')) ?>" class="mt-6 space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="label" for="email">Admin email</label>
          <input id="email" name="email" type="email" required autocomplete="username" class="field">
        </div>
        <button class="btn w-full justify-center">Send reset link</button>
      </form>
    <?php endif; ?>
    <a href="<?= e(url('admin/login')) ?>" class="mt-4 inline-block text-sm underline underline-offset-4">Back to sign in</a>
  </div>
</div>
