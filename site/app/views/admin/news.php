<?= render_view('admin/_h1', ['h1' => 'News & notices', 'sub' => 'Set a future publish time to schedule an item. It appears on the site automatically at that time. Times are in the site time zone (' . e(setting('timezone')) . ').']) ?>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold"><?= $e ? 'Edit item' : 'Add an item' ?><?php if ($e): ?> <a href="<?= e(url('admin/news')) ?>" class="ml-3 text-xs font-normal underline">Cancel</a><?php endif; ?></h2>
  <form method="post" action="<?= e(url('admin/news')) ?>" class="grid gap-4 md:grid-cols-3">
    <?= csrf_field() ?>
    <?php if ($e): ?><input type="hidden" name="id" value="<?= (int)$e['id'] ?>"><?php endif; ?>
    <div class="md:col-span-2">
      <label class="label" for="title">Title *</label>
      <input id="title" name="title" required value="<?= old($e, 'title') ?>" class="field">
    </div>
    <div>
      <label class="label" for="kind">Type</label>
      <select id="kind" name="kind" class="field"><?= options(NEWS_KINDS, $e['kind'] ?? 'News') ?></select>
    </div>
    <div>
      <label class="label" for="slug">Web address (optional)</label>
      <input id="slug" name="slug" value="<?= old($e, 'slug') ?>" class="field font-mono" placeholder="made from the title">
    </div>
    <div>
      <label class="label" for="published_at">Publish at</label>
      <input id="published_at" name="published_at" type="datetime-local" value="<?= e(to_local_input($e['published_at'] ?? null)) ?>" class="field">
    </div>
    <label class="flex items-end gap-2 pb-2 text-sm">
      <input type="checkbox" name="published" value="1"<?= ($e['published'] ?? 1) ? ' checked' : '' ?>> Published
    </label>
    <div class="md:col-span-3">
      <label class="label" for="excerpt">Short summary</label>
      <input id="excerpt" name="excerpt" value="<?= old($e, 'excerpt') ?>" class="field">
    </div>
    <div class="md:col-span-3">
      <label class="label" for="body">Body</label>
      <textarea id="body" name="body" rows="10" class="field"><?= old($e, 'body') ?></textarea>
      <?= render_view('admin/_format_help') ?>
    </div>
    <div><button class="btn">Save</button></div>
  </form>
</section>
<ul class="divide-y divide-rule border border-rule bg-card">
  <?php if (!$items): ?><li class="p-4 text-sm text-ink-soft">No news yet.</li><?php endif; ?>
  <?php foreach ($items as $n): ?>
    <li class="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
      <div>
        <p class="font-medium"><?= e($n['title']) ?></p>
        <p class="text-xs text-ink-soft"><?= e($n['kind']) ?> · <?= e(format_date($n['published_at'])) ?> · <?= $n['published'] ? ($n['published_at'] > now_utc() ? 'Scheduled' : 'Published') : 'Hidden' ?></p>
      </div>
      <div class="flex gap-3 text-xs">
        <?php if ($n['published']): ?><a class="underline" href="<?= e(url('news/' . $n['slug'])) ?>">View</a><?php endif; ?>
        <a class="underline" href="<?= e(url('admin/news?edit=' . $n['id'])) ?>">Edit</a>
        <form method="post" action="<?= e(url('admin/news')) ?>" data-confirm="Delete this news item?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
          <button class="text-accent underline">Delete</button>
        </form>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
