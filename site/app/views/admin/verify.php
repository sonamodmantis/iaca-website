<div class="grid min-h-screen place-items-center px-5">
  <div class="w-full max-w-sm border border-rule bg-card p-8">
    <p class="eyebrow">IACA admin</p>
    <h1 class="mt-2 font-serif text-2xl">Two-step verification</h1>
    <p class="mt-3 text-sm text-ink-soft">Enter the 6-digit code from your authenticator app.</p>
    <form method="post" action="<?= e(url('admin/verify')) ?>" class="mt-5 space-y-3">
      <?= csrf_field() ?>
      <label class="label" for="code">Verification code</label>
      <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]{6,7}" maxlength="7" required autofocus class="field font-mono text-lg tracking-[0.3em]">
      <?php if ($error): ?><p class="text-sm text-accent"><?= e($error) ?></p><?php endif; ?>
      <button class="btn w-full justify-center">Verify</button>
    </form>
    <form method="post" action="<?= e(url('admin/logout')) ?>" class="mt-4">
      <?= csrf_field() ?>
      <button class="text-sm underline underline-offset-4">Cancel and sign out</button>
    </form>
  </div>
</div>
