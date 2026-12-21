<?= page_header('Publications', 'Guidance notes, templates and reference models.',
    'IACA periodically publishes structured guidance to improve documentation clarity and responsible custody practice. Every document carries a code, a version and an issue date.') ?>
<div class="mx-auto max-w-6xl px-5 py-12">
  <form action="<?= e(url('publications')) ?>" class="grid gap-3 border border-rule bg-card p-5 md:grid-cols-[1fr_260px_auto_auto] md:items-end">
    <div>
      <label class="label" for="q">Search</label>
      <input id="q" name="q" value="<?= e($q) ?>" class="field" placeholder="Code, title or keyword">
    </div>
    <div>
      <label class="label" for="category">Category</label>
      <select id="category" name="category" class="field">
        <option value="">All categories</option>
        <?= options(DOC_CATEGORIES, $cat) ?>
      </select>
    </div>
    <label class="flex items-center gap-2 pb-2 text-sm">
      <input type="checkbox" name="show" value="all"<?= $showAll ? ' checked' : '' ?>> Include superseded
    </label>
    <button class="btn justify-center">Filter</button>
  </form>

  <div class="mt-8 overflow-x-auto border border-rule bg-card">
    <table class="w-full min-w-[720px] text-left text-sm">
      <thead class="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
        <tr><th class="px-5 py-3">Code</th><th class="px-5 py-3">Title</th><th class="px-5 py-3">Version</th><th class="px-5 py-3">Issued</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">File</th></tr>
      </thead>
      <tbody class="divide-y divide-rule">
        <?php if (!$docs): ?>
          <tr><td colspan="6" class="px-5 py-8 text-center text-ink-soft">No documents match these filters.</td></tr>
        <?php endif; ?>
        <?php foreach ($docs as $d): $f = file_url($d['file_path']); ?>
          <tr class="align-top">
            <td class="px-5 py-4 font-mono text-accent"><?= e($d['code']) ?></td>
            <td class="px-5 py-4">
              <a href="<?= e(url('publications/' . $d['code'])) ?>" class="font-medium hover:underline"><?= e($d['title']) ?></a>
              <p class="mt-1 text-xs text-ink-soft"><?= e($d['category']) ?></p>
            </td>
            <td class="px-5 py-4">v<?= e($d['version']) ?></td>
            <td class="px-5 py-4 whitespace-nowrap"><?= e(format_date($d['issue_date'])) ?></td>
            <td class="px-5 py-4"><?= status_badge($d['status']) ?></td>
            <td class="px-5 py-4"><?= $f ? '<a href="' . e($f) . '" class="underline underline-offset-4">PDF</a>' : '<span class="text-xs text-ink-soft">Forthcoming</span>' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="mt-12 grid gap-8 md:grid-cols-2">
    <div>
      <h2 class="font-serif text-2xl">Material types</h2>
      <ul class="mt-4 space-y-2 text-ink-soft">
        <?php foreach (DOC_CATEGORIES as $c): ?>
          <li><a href="<?= e(url('publications?category=' . rawurlencode($c))) ?>" class="hover:text-accent"><?= e($c) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-4 text-sm">Every change is recorded in the <a href="<?= e(url('revision-log')) ?>" class="underline">Revision Log</a>.</p>
    </div>
    <?= notice('Publications are informational references. They are not legal, financial or regulatory advice. Consult appropriate professionals in your jurisdiction where required.') ?>
  </div>
</div>
