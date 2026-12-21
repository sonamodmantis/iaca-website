<?= render_view('admin/_h1', ['h1' => 'Key dates', 'sub' => 'Release dates, consultation windows, meetings and deadlines. Past dates move to the Past list on the site automatically.']) ?>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold"><?= $e ? 'Edit date' : 'Add a date' ?><?php if ($e): ?> <a href="<?= e(url('admin/dates')) ?>" class="ml-3 text-xs font-normal underline">Cancel</a><?php endif; ?></h2>
  <form method="post" action="<?= e(url('admin/dates')) ?>" class="grid gap-4 md:grid-cols-4">
    <?= csrf_field() ?>
    <?php if ($e): ?><input type="hidden" name="id" value="<?= (int)$e['id'] ?>"><?php endif; ?>
    <div class="md:col-span-2">
      <label class="label" for="title">Title *</label>
      <input id="title" name="title" required value="<?= old($e, 'title') ?>" class="field">
    </div>
    <div>
      <label class="label" for="kind">Type</label>
      <select id="kind" name="kind" class="field"><?= options(DATE_KINDS, $e['kind'] ?? 'Milestone') ?></select>
    </div>
    <label class="flex items-end gap-2 pb-2 text-sm">
      <input type="checkbox" name="published" value="1"<?= ($e['published'] ?? 1) ? ' checked' : '' ?>> Published
    </label>
    <div>
      <label class="label" for="starts_on">Starts *</label>
      <input id="starts_on" name="starts_on" type="date" required value="<?= old($e, 'starts_on') ?>" class="field">
    </div>
    <div>
      <label class="label" for="ends_on">Ends</label>
      <input id="ends_on" name="ends_on" type="date" value="<?= old($e, 'ends_on') ?>" class="field">
    </div>
    <div class="md:col-span-2">
      <label class="label" for="link">Link</label>
      <input id="link" name="link" value="<?= old($e, 'link') ?>" class="field" placeholder="https://... or /publications/CGN-001">
    </div>
    <div class="md:col-span-4">
      <label class="label" for="description">Description</label>
      <input id="description" name="description" value="<?= old($e, 'description') ?>" class="field">
    </div>
    <div><button class="btn">Save</button></div>
  </form>
</section>
<ul class="divide-y divide-rule border border-rule bg-card">
  <?php if (!$items): ?><li class="p-4 text-sm text-ink-soft">No dates yet.</li><?php endif; ?>
  <?php foreach ($items as $d): ?>
    <li class="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
      <div>
        <p class="font-medium"><?= e($d['title']) ?></p>
        <p class="text-xs text-ink-soft"><?= e($d['kind']) ?> · <?= e(format_date($d['starts_on'])) ?><?= $d['ends_on'] ? ' to ' . e(format_date($d['ends_on'])) : '' ?> · <?= $d['published'] ? 'Published' : 'Hidden' ?></p>
      </div>
      <div class="flex gap-3 text-xs">
        <a class="underline" href="<?= e(url('admin/dates?edit=' . $d['id'])) ?>">Edit</a>
        <form method="post" action="<?= e(url('admin/dates')) ?>" data-confirm="Delete this date?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
          <button class="text-accent underline">Delete</button>
        </form>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
