<?php
/** Admin panel layout with the left-hand menu. */
$nav = [
    ['/admin', 'Overview'],
    ['/admin/documents', 'Publications'],
    ['/admin/news', 'News'],
    ['/admin/dates', 'Key dates'],
    ['/admin/advisory', 'Advisory members'],
    ['/admin/cdri', 'Reference Index'],
    ['/admin/applications', 'DAP applications'],
    ['/admin/messages', 'Messages'],
    ['/admin/pages', 'Pages'],
    ['/admin/admins', 'Admins'],
    ['/admin/settings', 'Settings'],
];
$here = request_path();
?><!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e(($title ?? 'Admin') . ' · IACA admin') ?></title>
<link rel="icon" href="<?= e(asset('icon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
</head>
<body class="min-h-full font-sans">
<div class="flex min-h-screen flex-col md:flex-row">
  <aside class="border-b border-rule bg-ink text-white/80 md:w-60 md:shrink-0 md:border-b-0 md:border-r">
    <div class="p-5">
      <a href="<?= e(url('/')) ?>" class="font-serif text-lg text-white">IACA admin</a>
      <p class="mt-1 truncate text-xs text-white/50"><?= e($admin['email']) ?></p>
    </div>
    <nav class="flex gap-1 overflow-x-auto px-3 pb-3 text-sm md:flex-col">
      <?php foreach ($nav as [$href, $label]): $on = $here === $href; ?>
        <a href="<?= e(url($href)) ?>" class="whitespace-nowrap rounded-sm px-3 py-2 hover:bg-white/10 hover:text-white<?= $on ? ' bg-white/10 text-white' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <a href="<?= e(url('admin/security')) ?>" class="mx-6 block pb-2 text-xs underline underline-offset-4">Account security</a>
    <a href="<?= e(url('/')) ?>" class="mx-6 block pb-2 text-xs underline underline-offset-4">View website</a>
    <form method="post" action="<?= e(url('admin/logout')) ?>" class="px-6 pb-6">
      <?= csrf_field() ?>
      <button class="text-xs underline underline-offset-4">Sign out</button>
    </form>
  </aside>
  <main class="min-w-0 flex-1 p-6 md:p-10">
    <?php if (!empty($flash)): ?>
      <p class="mb-6 border-l-2 px-4 py-3 text-sm <?= $flash['err'] ? 'border-accent bg-accent-soft' : 'border-ok bg-[#e5f0e8]' ?>" role="status"><?= e($flash['msg']) ?></p>
    <?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>
