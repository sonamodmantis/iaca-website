<?= render_view('admin/_h1', ['h1' => 'Admins', 'sub' => 'People who can sign in to this admin panel. To add someone, enter their email: they get an invitation link to choose their own password.']) ?>
<?php if ($invite): ?>
  <section class="mb-8 border border-ok bg-[#e5f0e8] p-6 text-sm">
    <p class="font-semibold">Invitation link for <?= e($invite['email']) ?></p>
    <p class="mt-2"><?= $invite['mailed'] ? 'It was also emailed to them. If it doesn\'t arrive, send them this link yourself:' : 'The server could not send email, so send them this link yourself (for example by WhatsApp or email):' ?></p>
    <div class="mt-3 flex gap-2">
      <input id="invite-link" readonly value="<?= e($invite['link']) ?>" class="field font-mono text-xs">
      <button type="button" class="btn" data-copy="invite-link">Copy</button>
    </div>
    <p class="mt-2 text-xs text-ink-soft">The link works once, for 7 days. This is the only time it is shown.</p>
  </section>
<?php endif; ?>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold">Invite an admin</h2>
  <form method="post" action="<?= e(url('admin/admins')) ?>" class="flex flex-wrap items-end gap-3">
    <?= csrf_field() ?>
    <div class="min-w-[260px] flex-1">
      <label class="label" for="email">Email</label>
      <input id="email" name="email" type="email" required class="field">
    </div>
    <button class="btn">Create invitation</button>
  </form>
</section>
<ul class="divide-y divide-rule border border-rule bg-card">
  <?php foreach ($items as $a): ?>
    <li class="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
      <div>
        <p class="font-medium"><?= e($a['email']) ?><?= (int)$a['id'] === (int)$me['id'] ? ' <span class="text-xs text-ink-soft">(you)</span>' : '' ?></p>
        <p class="text-xs text-ink-soft">
          <?= $a['password_hash'] ? 'Active' : 'Invitation not yet accepted' ?>
          · two-step verification <?= $a['totp_secret'] ? 'on' : 'off' ?>
          <?= $a['last_login_at'] ? ' · last sign-in ' . e(format_date($a['last_login_at'])) : '' ?>
        </p>
      </div>
      <?php if ((int)$a['id'] !== (int)$me['id']): ?>
        <form method="post" action="<?= e(url('admin/admins')) ?>" data-confirm="Remove <?= e($a['email']) ?> as an admin?">
          <?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button class="text-xs text-accent underline">Remove</button>
        </form>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
</ul>
