<?php $f = take_flash(); ?>
<div class="grid min-h-screen place-items-center px-5">
  <div class="w-full max-w-sm border border-rule bg-card p-8">
    <p class="eyebrow">IACA</p>
    <h1 class="mt-2 font-serif text-2xl">Content administration</h1>
    <?php if ($f): ?><p class="mt-4 text-sm <?= $f['err'] ? 'text-accent' : 'text-ok' ?>"><?= e($f['msg']) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('admin/login')) ?>" class="mt-6 space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="label" for="email">Email</label>
        <input id="email" name="email" type="email" required autocomplete="username" class="field" value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div>
        <label class="label" for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" class="field">
      </div>
      <?php if ($error): ?><p class="text-sm text-accent"><?= e($error) ?></p><?php endif; ?>
      <button class="btn w-full justify-center">Sign in</button>
    </form>
    <a href="<?= e(url('admin/forgot')) ?>" class="mt-4 inline-block text-sm underline underline-offset-4">Forgot password?</a>
  </div>
</div>
