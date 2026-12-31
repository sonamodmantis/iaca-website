<?php
$new = array_filter($items, fn($r) => !$r['issued']);
$old = array_filter($items, fn($r) => $r['issued']);
$reserved = count(array_filter($new, fn($r) => strcasecmp($r['gallery_status'], 'Reserved') === 0));
?>
<?= render_view('admin/_h1', ['h1' => 'Import from a file', 'sub' => 'Add many custody events to the Reference Index at once. You see a preview first, and nothing is saved until you confirm.']) ?>
<p class="mb-6 text-sm"><a class="underline" href="<?= e(url('admin/cdri')) ?>">Back to the Reference Index</a></p>
<?php if ($errors): ?>
  <div class="mb-6 border-l-2 border-accent bg-accent-soft px-4 py-3 text-sm" role="alert">
    <p class="font-medium">Nothing was imported. Fix these points in the file and upload it again:</p>
    <?php foreach (array_slice($errors, 0, 15) as $x): ?><p><?= e($x) ?></p><?php endforeach; ?>
    <?php if (count($errors) > 15): ?><p>And <?= count($errors) - 15 ?> more.</p><?php endif; ?>
  </div>
<?php endif; ?>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold"><?= $items ? 'Use a different file' : 'Choose the import file' ?></h2>
  <form method="post" enctype="multipart/form-data" action="<?= e(url('admin/cdri-import')) ?>" class="grid gap-4 md:grid-cols-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="upload">
    <div class="md:col-span-2">
      <label class="label" for="file">Import file (CSV)</label>
      <input id="file" name="file" type="file" accept=".csv,text/csv" required class="field">
    </div>
    <div class="flex items-end gap-2 pb-2"><button class="btn">Show preview</button></div>
  </form>
</section>
<?php if ($new): ?>
  <form method="post" action="<?= e(url('admin/cdri-import')) ?>" class="mb-8" data-confirm="Issue numbers for the ticked rows? Issued numbers can be hidden, but not edited or deleted.">
    <?= csrf_field() ?><input type="hidden" name="action" value="issue"><input type="hidden" name="batch" value="<?= e($batch) ?>">
    <section class="mb-4 border border-rule bg-card p-6">
      <h2 class="mb-4 font-semibold">Ready to import: <?= count($new) ?></h2>
      <p class="text-sm">Every ticked row gets its own number. Untick a row to leave it out. An issued number can be hidden later, but not edited or deleted.</p>
      <?php if ($reserved): ?><p class="mt-3 text-sm"><strong><?= $reserved ?> marked Reserved are not ticked.</strong> Tick them only when you know they are not sold, or upload the file again later to add them.</p><?php endif; ?>
      <label class="mt-3 flex items-end gap-2 pb-2 text-sm"><input type="checkbox" name="is_public" value="1"> Show these on the public website now (leave unticked to keep them private)</label>
      <button class="btn">Issue numbers for ticked rows</button>
    </section>
    <div class="overflow-x-auto border border-rule bg-card">
      <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
          <tr><th class="p-3">Import</th><th class="p-3">Record</th><th class="p-3">Event</th><th class="p-3">Date</th><th class="p-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-rule">
          <?php foreach ($new as $i => $r): $isRes = strcasecmp($r['gallery_status'], 'Reserved') === 0; ?>
            <tr>
              <td class="p-3"><input type="checkbox" name="pick[]" value="<?= (int)$i ?>" aria-label="Import <?= e($r['record_id']) ?>"<?= $isRes ? '' : ' checked' ?>></td>
              <td class="p-3"><p class="font-medium"><?= e($r['title'] ?: $r['record_id']) ?></p><p class="text-xs text-ink-soft"><?= e($r['summary']) ?></p></td>
              <td class="p-3"><?= e($r['event_type']) ?></td>
              <td class="p-3"><?= e(format_date($r['event_date'])) ?></td>
              <td class="p-3"><?= e($r['gallery_status']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </form>
<?php endif; ?>
<?php if ($old): ?>
  <form method="post" action="<?= e(url('admin/cdri-import')) ?>" class="mb-8">
    <?= csrf_field() ?><input type="hidden" name="action" value="visibility"><input type="hidden" name="batch" value="<?= e($batch) ?>">
    <section class="mb-4 border border-rule bg-card p-6">
      <h2 class="mb-4 font-semibold">Already issued: <?= count($old) ?></h2>
      <p class="mb-4 text-sm">These rows have a number and will not be issued again. <a class="underline" href="<?= e(url('admin/cdri-import?download=1')) ?>">Download the list with numbers</a> for your register.</p>
      <div class="flex gap-3">
        <button class="btn" name="public" value="1">Show ticked on website</button>
        <button class="btn" name="public" value="0">Hide ticked from website</button>
      </div>
    </section>
    <div class="overflow-x-auto border border-rule bg-card">
      <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
          <tr><th class="p-3">Select</th><th class="p-3">URN</th><th class="p-3">Record</th><th class="p-3">Event</th><th class="p-3">On website</th></tr>
        </thead>
        <tbody class="divide-y divide-rule">
          <?php foreach ($old as $i => $r): ?>
            <tr>
              <td class="p-3"><input type="checkbox" name="pick[]" value="<?= (int)$i ?>" aria-label="Select <?= e($r['record_id']) ?>" checked></td>
              <td class="p-3 font-mono"><?= e($r['issued']['urn']) ?></td>
              <td class="p-3"><p class="font-medium"><?= e($r['title'] ?: $r['record_id']) ?></p><p class="text-xs text-ink-soft"><?= e($r['record_id']) ?></p></td>
              <td class="p-3"><?= e($r['event_type']) ?></td>
              <td class="p-3"><?= $r['issued']['is_public'] ? 'Yes' : 'No' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </form>
<?php endif; ?>
