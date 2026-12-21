<?= render_view('admin/_h1', ['h1' => 'Overview', 'sub' => 'Everything you add here appears on the public site immediately.']) ?>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  <?php foreach ($tiles as [$label, $n, $href]): ?>
    <a href="<?= e(url($href)) ?>" class="border border-rule bg-card p-5 hover:border-ink">
      <p class="text-sm text-ink-soft"><?= e($label) ?></p>
      <p class="mt-2 font-serif text-4xl"><?= (int)$n ?></p>
    </a>
  <?php endforeach; ?>
</div>
<div class="mt-10 grid gap-4 md:grid-cols-2">
  <div class="border border-rule bg-card p-5 text-sm">
    <h2 class="font-semibold">Quick links</h2>
    <ul class="mt-3 space-y-1">
      <li><a class="underline" href="<?= e(url('admin/documents')) ?>">Add a publication or a new version</a></li>
      <li><a class="underline" href="<?= e(url('admin/news')) ?>">Post news</a></li>
      <li><a class="underline" href="<?= e(url('admin/pages')) ?>">Add a new page to the website</a></li>
      <li><a class="underline" href="<?= e(url('admin/settings')) ?>">Contact details, Google Analytics and backups</a></li>
    </ul>
  </div>
  <div class="border border-rule bg-card p-5 text-sm">
    <h2 class="font-semibold">Backups</h2>
    <p class="mt-3 text-ink-soft">Download a copy of all website content (publications list, news, applications, messages and settings). Uploaded PDFs and photos are in the <span class="font-mono">uploads</span> folder and are covered by cPanel&rsquo;s own Backup tool.</p>
    <a class="btn-outline mt-4" href="<?= e(url('admin/backup')) ?>">Download database backup</a>
  </div>
</div>
