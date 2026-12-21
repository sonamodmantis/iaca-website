<?php
$d = $editing ?? $base;
$cardTitle = $editing ? "Edit {$editing['code']} v{$editing['version']}" : ($base ? "New version of {$base['code']}" : 'Add a document');
?>
<?= render_view('admin/_h1', ['h1' => 'Publications', 'sub' => 'Add a document or a new version of an existing one. Publishing a new active version automatically marks the older version as superseded and adds it to the Revision Log.']) ?>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold"><?= e($cardTitle) ?><?php if ($d): ?> <a href="<?= e(url('admin/documents')) ?>" class="ml-3 text-xs font-normal underline">Cancel</a><?php endif; ?></h2>
  <form method="post" action="<?= e(url('admin/documents')) ?>" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-4">
    <?= csrf_field() ?>
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$editing['id'] ?>"><?php endif; ?>
    <div>
      <label class="label" for="code">Code *</label>
      <input id="code" name="code" required value="<?= old($d, 'code') ?>" placeholder="CGN-003" class="field font-mono"<?= $d ? ' readonly' : '' ?>>
    </div>
    <div>
      <label class="label" for="version">Version *</label>
      <input id="version" name="version" required value="<?= old($editing, 'version') ?>" placeholder="1.0" class="field">
    </div>
    <div>
      <label class="label" for="issue_date">Issue date *</label>
      <input id="issue_date" name="issue_date" type="date" required value="<?= old($editing, 'issue_date', today()) ?>" class="field">
    </div>
    <div>
      <label class="label" for="status">Status</label>
      <select id="status" name="status" class="field">
        <?= options(DOC_STATUSES, $editing['status'] ?? 'active', ['active' => 'Active (publish)', 'draft' => 'Draft (hidden)', 'superseded' => 'Superseded', 'withdrawn' => 'Withdrawn']) ?>
      </select>
    </div>
    <div class="md:col-span-2">
      <label class="label" for="title">Title *</label>
      <input id="title" name="title" required value="<?= old($d, 'title') ?>" class="field">
    </div>
    <div class="md:col-span-2">
      <label class="label" for="category">Category *</label>
      <select id="category" name="category" class="field"><?= options(DOC_CATEGORIES, $d['category'] ?? null) ?></select>
    </div>
    <div class="md:col-span-4">
      <label class="label" for="summary">Summary</label>
      <textarea id="summary" name="summary" rows="3" class="field"><?= old($d, 'summary') ?></textarea>
    </div>
    <div class="md:col-span-2">
      <label class="label" for="change_note">What changed in this version</label>
      <input id="change_note" name="change_note" value="<?= old($editing, 'change_note', $base ? '' : 'Initial issue.') ?>" class="field">
    </div>
    <div class="md:col-span-2">
      <label class="label" for="file">PDF file<?= !empty($editing['file_path']) ? ' (leave empty to keep the current file)' : '' ?></label>
      <input id="file" name="file" type="file" accept="application/pdf" class="field">
      <p class="mt-1 text-xs text-ink-soft">Up to 25 MB. Your hosting currently allows uploads up to <?= e(ini_get('upload_max_filesize')) ?>.</p>
    </div>
    <div class="md:col-span-4"><button class="btn">Save document</button></div>
  </form>
</section>

<div class="overflow-x-auto border border-rule bg-card">
  <table class="w-full min-w-[800px] text-left text-sm">
    <thead class="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
      <tr><th class="p-3">Code</th><th class="p-3">Title</th><th class="p-3">Version</th><th class="p-3">Issued</th><th class="p-3">Status</th><th class="p-3">File</th><th class="p-3"></th></tr>
    </thead>
    <tbody class="divide-y divide-rule">
      <?php foreach ($docs as $doc): $f = file_url($doc['file_path']); ?>
        <tr>
          <td class="p-3 font-mono"><?= e($doc['code']) ?></td>
          <td class="p-3"><?= e($doc['title']) ?></td>
          <td class="p-3">v<?= e($doc['version']) ?></td>
          <td class="p-3 whitespace-nowrap"><?= e(format_date($doc['issue_date'])) ?></td>
          <td class="p-3"><?= status_badge($doc['status']) ?></td>
          <td class="p-3"><?= $f ? '<a class="underline" href="' . e($f) . '">PDF</a>' : 'None' ?></td>
          <td class="p-3 whitespace-nowrap text-xs">
            <a class="underline" href="<?= e(url('admin/documents?edit=' . $doc['id'])) ?>">Edit</a> ·
            <a class="underline" href="<?= e(url('admin/documents?newversion=' . $doc['id'])) ?>">New version</a>
            <?php if ($doc['status'] !== 'withdrawn'): ?>
              <form method="post" action="<?= e(url('admin/documents')) ?>" class="inline" data-confirm="Mark <?= e($doc['code']) ?> v<?= e($doc['version']) ?> as withdrawn?">
                <?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$doc['id'] ?>"><input type="hidden" name="status" value="withdrawn">
                · <button class="underline">Withdraw</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
