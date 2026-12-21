<?= render_view('admin/_h1', ['h1' => 'DAP applications', 'sub' => 'Setting an application to Aligned issues the Alignment Statement today (or on the date you enter) and sets it to expire 12 months later.']) ?>
<div class="space-y-4">
  <?php if (!$apps): ?><p class="text-sm text-ink-soft">No applications yet.</p><?php endif; ?>
  <?php foreach ($apps as $a): ?>
    <details class="border border-rule bg-card">
      <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 p-4">
        <span>
          <span class="font-mono text-xs text-ink-soft"><?= e($a['reference']) ?></span>
          <span class="ml-3 font-medium"><?= e($a['institution']) ?></span>
        </span>
        <span class="flex items-center gap-3 text-xs text-ink-soft">
          Received <?= e(format_date($a['created_at'])) ?>
          <?php if ($a['statement_expires_on']): ?> · expires <?= e(format_date($a['statement_expires_on'])) ?><?php endif; ?>
          <?= status_badge($a['status']) ?>
        </span>
      </summary>
      <div class="grid gap-6 border-t border-rule p-5 md:grid-cols-2">
        <div class="text-sm">
          <p><span class="text-ink-soft">Contact:</span> <?= e($a['contact_name']) ?> · <a class="underline" href="mailto:<?= e($a['email']) ?>"><?= e($a['email']) ?></a></p>
          <p class="mt-1"><span class="text-ink-soft">Country:</span> <?= e($a['country'] ?: 'Not stated') ?></p>
          <p class="mt-4 whitespace-pre-wrap leading-relaxed"><?= e($a['documentation_overview']) ?></p>
        </div>
        <form method="post" action="<?= e(url('admin/applications')) ?>" class="space-y-3">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <div>
            <label class="label">Status</label>
            <select name="status" class="field">
              <?= options(DAP_STATUSES, $a['status'], ['submitted' => 'Submitted', 'under_review' => 'Under review', 'aligned' => 'Aligned (issue statement)', 'not_aligned' => 'Not aligned', 'withdrawn' => 'Withdrawn']) ?>
            </select>
          </div>
          <div>
            <label class="label">Statement issue date (optional)</label>
            <input name="statement_issued_on" type="date" value="<?= e($a['statement_issued_on'] ?? '') ?>" class="field">
          </div>
          <div>
            <label class="label">Reviewer notes (internal)</label>
            <textarea name="reviewer_notes" rows="3" class="field"><?= e($a['reviewer_notes'] ?? '') ?></textarea>
          </div>
          <button class="btn">Update</button>
        </form>
      </div>
    </details>
  <?php endforeach; ?>
</div>
