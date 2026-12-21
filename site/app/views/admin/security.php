<div class="mx-auto max-w-3xl px-5 py-12">
  <a href="<?= e(url('admin')) ?>" class="text-sm underline underline-offset-4">Back to admin</a>
  <h1 class="mt-6 font-serif text-3xl">Account security</h1>
  <p class="mt-2 text-sm text-ink-soft">Signed in as <?= e($admin['email']) ?></p>

  <?php if (isset($_GET['welcome'])): ?>
    <p class="mt-6 border-l-2 border-ok bg-[#e5f0e8] px-4 py-3 text-sm">Your admin account is ready. One last step: set up two-step verification below. It keeps the admin area safe even if your password is ever stolen.</p>
  <?php elseif (isset($_GET['mfa'])): ?>
    <p class="mt-6 border-l-2 border-accent bg-accent-soft px-4 py-3 text-sm">Two-step verification is required for admin accounts. Set it up below to continue.</p>
  <?php endif; ?>
  <?php if ($msg): ?><p class="mt-6 border-l-2 border-ok bg-[#e5f0e8] px-4 py-3 text-sm"><?= e($msg) ?></p><?php endif; ?>
  <?php if ($err): ?><p class="mt-6 border-l-2 border-accent bg-accent-soft px-4 py-3 text-sm"><?= e($err) ?></p><?php endif; ?>

  <section class="mt-8 border border-rule bg-card p-6">
    <h2 class="font-semibold">Two-step verification</h2>
    <?php if ($admin['has_mfa']): ?>
      <p class="mt-3 text-sm text-ok">On. You&rsquo;ll be asked for a code from your authenticator app each time you sign in.</p>
    <?php elseif (!$pending): ?>
      <p class="mt-2 mb-5 text-sm text-ink-soft">Install a free authenticator app on your phone first, such as Google Authenticator, Microsoft Authenticator or 1Password.</p>
      <form method="post" action="<?= e(url('admin/security')) ?>">
        <?= csrf_field() ?><input type="hidden" name="action" value="mfa_start">
        <button class="btn">Set up authenticator app</button>
      </form>
    <?php else: ?>
      <div class="mt-4 grid gap-6 sm:grid-cols-[200px_1fr]">
        <div id="qr" data-uri="<?= e(totp_uri($pending, $admin['email'])) ?>" class="h-[200px] w-[200px] border border-rule bg-white p-2" role="img" aria-label="QR code for your authenticator app"></div>
        <div class="text-sm">
          <p>1. In your authenticator app, tap <strong>+</strong> and scan this code.</p>
          <p class="mt-3 text-ink-soft">Can&rsquo;t scan? Choose &ldquo;enter a setup key&rdquo; and type this key:</p>
          <p class="mt-1 break-all font-mono text-xs"><?= e(trim(chunk_split($pending, 4, ' '))) ?></p>
          <p class="mt-4">2. Enter the 6-digit code the app shows:</p>
          <form method="post" action="<?= e(url('admin/security')) ?>" class="mt-3 space-y-3">
            <?= csrf_field() ?><input type="hidden" name="action" value="mfa_confirm">
            <input name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]{6,7}" maxlength="7" required class="field font-mono text-lg tracking-[0.3em]" aria-label="Verification code">
            <button class="btn">Turn on</button>
          </form>
          <form method="post" action="<?= e(url('admin/security')) ?>" class="mt-3">
            <?= csrf_field() ?><input type="hidden" name="action" value="mfa_cancel">
            <button class="text-xs underline">Cancel</button>
          </form>
        </div>
      </div>
      <script src="<?= e(asset('js/qrcode.js')) ?>"></script>
    <?php endif; ?>
  </section>

  <section class="mt-6 border border-rule bg-card p-6">
    <h2 class="font-semibold">Change password</h2>
    <form method="post" action="<?= e(url('admin/security')) ?>" class="mt-4 grid max-w-md gap-3">
      <?= csrf_field() ?><input type="hidden" name="action" value="password">
      <div>
        <label class="label" for="current">Current password</label>
        <input id="current" name="current" type="password" required autocomplete="current-password" class="field">
      </div>
      <div>
        <label class="label" for="password">New password (12+ characters)</label>
        <input id="password" name="password" type="password" minlength="12" required autocomplete="new-password" class="field">
      </div>
      <div>
        <label class="label" for="confirm">Repeat new password</label>
        <input id="confirm" name="confirm" type="password" minlength="12" required autocomplete="new-password" class="field">
      </div>
      <div><button class="btn">Save password</button></div>
    </form>
  </section>

  <form method="post" action="<?= e(url('admin/logout')) ?>" class="mt-6">
    <?= csrf_field() ?>
    <button class="text-sm underline underline-offset-4">Sign out</button>
  </form>
</div>
