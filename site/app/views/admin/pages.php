<?= render_view('admin/_h1', ['h1' => 'Pages', 'sub' => 'Add your own pages to the website, for example an FAQ or a membership page. Each page gets its own address (like /faq) and can be listed in the footer.']) ?>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold"><?= $e ? 'Edit page' : 'Add a page' ?><?php if ($e): ?> <a href="<?= e(url('admin/pages')) ?>" class="ml-3 text-xs font-normal underline">Cancel</a> <a href="<?= e(url($e['slug'])) ?>" class="ml-2 text-xs font-normal underline">View page</a><?php endif; ?></h2>
  <form method="post" action="<?= e(url('admin/pages')) ?>" class="grid gap-4 md:grid-cols-3">
    <?= csrf_field() ?>
    <?php if ($e): ?><input type="hidden" name="id" value="<?= (int)$e['id'] ?>"><?php endif; ?>
    <div class="md:col-span-2">
      <label class="label" for="title">Page title *</label>
      <input id="title" name="title" required value="<?= old($e, 'title') ?>" class="field">
    </div>
    <div>
      <label class="label" for="slug">Web address</label>
      <input id="slug" name="slug" value="<?= old($e, 'slug') ?>" class="field font-mono" placeholder="made from the title, e.g. faq">
    </div>
    <div class="md:col-span-3">
      <label class="label" for="intro">Introduction (shown large under the title)</label>
      <input id="intro" name="intro" value="<?= old($e, 'intro') ?>" class="field">
    </div>
    <div class="md:col-span-3">
      <label class="label" for="body">Page content</label>
      <textarea id="body" name="body" rows="16" class="field"><?= old($e, 'body') ?></textarea>
      <?= render_view('admin/_format_help') ?>
    </div>
    <div class="md:col-span-3">
      <label class="label" for="description">Search engine description (optional, about 150 characters)</label>
      <input id="description" name="description" maxlength="300" value="<?= old($e, 'description') ?>" class="field" placeholder="Shown under the page title in Google results">
    </div>
    <div>
      <label class="label" for="sort_order">Order in footer</label>
      <input id="sort_order" name="sort_order" type="number" value="<?= old($e, 'sort_order', '100') ?>" class="field">
    </div>
    <label class="flex items-end gap-2 pb-2 text-sm">
      <input type="checkbox" name="show_in_footer" value="1"<?= ($e['show_in_footer'] ?? 1) ? ' checked' : '' ?>> List in the footer
    </label>
    <label class="flex items-end gap-2 pb-2 text-sm">
      <input type="checkbox" name="published" value="1"<?= ($e['published'] ?? 1) ? ' checked' : '' ?>> Published
    </label>
    <div><button class="btn">Save page</button></div>
  </form>
</section>
<ul class="divide-y divide-rule border border-rule bg-card">
  <?php if (!$items): ?><li class="p-4 text-sm text-ink-soft">No extra pages yet.</li><?php endif; ?>
  <?php foreach ($items as $p): ?>
    <li class="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
      <div>
        <p class="font-medium"><?= e($p['title']) ?></p>
        <p class="text-xs text-ink-soft font-mono">/<?= e($p['slug']) ?></p>
        <p class="text-xs text-ink-soft"><?= $p['published'] ? 'Published' : 'Hidden' ?><?= $p['show_in_footer'] ? ' · in footer' : '' ?></p>
      </div>
      <div class="flex gap-3 text-xs">
        <?php if ($p['published']): ?><a class="underline" href="<?= e(url($p['slug'])) ?>">View</a><?php endif; ?>
        <a class="underline" href="<?= e(url('admin/pages?edit=' . $p['id'])) ?>">Edit</a>
        <form method="post" action="<?= e(url('admin/pages')) ?>" data-confirm="Delete this page?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="text-accent underline">Delete</button>
        </form>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
