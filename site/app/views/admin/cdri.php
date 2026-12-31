<?= render_view('admin/_h1', ['h1' => 'Reference Index (CDRI)', 'sub' => "Record a documented custody event. A URN in the format IACA-CDRI-YYYY-XXXX is issued automatically, numbered in sequence for the event's year."]) ?>
<p class="mb-6 text-sm">Many events to add? <a class="underline" href="<?= e(url('admin/cdri-import')) ?>">Import from a file</a></p>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold">Issue a new URN</h2>
  <form method="post" action="<?= e(url('admin/cdri')) ?>" class="grid gap-4 md:grid-cols-3">
    <?= csrf_field() ?>
    <div>
      <label class="label" for="event_type">Event type *</label>
      <select id="event_type" name="event_type" class="field"><?= options(CDRI_EVENT_TYPES, null) ?></select>
    </div>
    <div>
      <label class="label" for="event_date">Event date *</label>
      <input id="event_date" name="event_date" type="date" required class="field">
    </div>
    <div>
      <label class="label" for="jurisdiction">Jurisdiction</label>
      <input id="jurisdiction" name="jurisdiction" class="field">
    </div>
    <div>
      <label class="label" for="submitting_party">Submitting party (shown publicly)</label>
      <input id="submitting_party" name="submitting_party" class="field" placeholder="Leave blank to withhold">
    </div>
    <div>
      <label class="label" for="framework_module">Framework module</label>
      <input id="framework_module" name="framework_module" class="field" placeholder="e.g. Module 3: Transfer of Custody">
    </div>
    <label class="flex items-end gap-2 pb-2 text-sm">
      <input type="checkbox" name="is_public" value="1" checked> Visible in public lookup
    </label>
    <div class="md:col-span-3">
      <label class="label" for="summary">Summary</label>
      <input id="summary" name="summary" class="field">
    </div>
    <div><button class="btn">Issue URN</button></div>
  </form>
</section>
<div class="overflow-x-auto border border-rule bg-card">
  <table class="w-full min-w-[720px] text-left text-sm">
    <thead class="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
      <tr><th class="p-3">URN</th><th class="p-3">Event</th><th class="p-3">Date</th><th class="p-3">Jurisdiction</th><th class="p-3">Public</th></tr>
    </thead>
    <tbody class="divide-y divide-rule">
      <?php if (!$items): ?><tr><td colspan="5" class="p-4 text-ink-soft">No URNs issued yet.</td></tr><?php endif; ?>
      <?php foreach ($items as $r): ?>
        <tr>
          <td class="p-3 font-mono"><?= e($r['urn']) ?></td>
          <td class="p-3"><?= e($r['event_type']) ?><?php if ($r['summary']): ?><p class="text-xs text-ink-soft"><?= e($r['summary']) ?></p><?php endif; ?></td>
          <td class="p-3"><?= e(format_date($r['event_date'])) ?></td>
          <td class="p-3"><?= e($r['jurisdiction']) ?></td>
          <td class="p-3">
            <form method="post" action="<?= e(url('admin/cdri')) ?>">
              <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button class="underline" title="Click to change"><?= $r['is_public'] ? 'Yes' : 'No' ?></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
