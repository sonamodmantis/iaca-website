<?= page_header('Document control', 'Revision Log',
    'Each document update is recorded with its version number and publication date. Superseded documents remain archived but are clearly marked as inactive.') ?>
<div class="mx-auto max-w-6xl px-5 py-12">
  <div class="overflow-x-auto border border-rule bg-card">
    <table class="w-full min-w-[720px] text-left text-sm">
      <thead class="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
        <tr><th class="px-5 py-3">Issued</th><th class="px-5 py-3">Code</th><th class="px-5 py-3">Title</th><th class="px-5 py-3">Version</th><th class="px-5 py-3">Change</th><th class="px-5 py-3">Status</th></tr>
      </thead>
      <tbody class="divide-y divide-rule">
        <?php foreach ($docs as $d): ?>
          <tr>
            <td class="px-5 py-4 whitespace-nowrap"><?= e(format_date($d['issue_date'])) ?></td>
            <td class="px-5 py-4 font-mono text-accent"><a href="<?= e(url('publications/' . $d['code'])) ?>"><?= e($d['code']) ?></a></td>
            <td class="px-5 py-4"><?= e($d['title']) ?></td>
            <td class="px-5 py-4">v<?= e($d['version']) ?></td>
            <td class="px-5 py-4 text-ink-soft"><?= e($d['change_note']) ?></td>
            <td class="px-5 py-4"><?= status_badge($d['status']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-12 grid gap-10 md:grid-cols-2">
    <div>
      <h2 class="font-serif text-2xl">Versioning structure</h2>
      <p class="mt-3 leading-relaxed text-ink-soft">Major versions (2.0, 3.0) mark substantive changes to guidance. Minor versions (1.1, 1.2) mark clarifications and corrections. When a new version is issued, the previous version is automatically marked as superseded.</p>
    </div>
    <div>
      <h2 class="font-serif text-2xl">Document codes</h2>
      <ul class="mt-3 space-y-1 text-ink-soft">
        <li><span class="font-mono text-ink">CGN</span> · Custody Guidance Note</li>
        <li><span class="font-mono text-ink">DTM</span> · Documentation Template</li>
        <li><span class="font-mono text-ink">HAN</span> · Handling Advisory Note</li>
        <li><span class="font-mono text-ink">RKM</span> · Record-Keeping Reference Model</li>
        <li><span class="font-mono text-ink">GOV</span> · Governance</li>
        <li><span class="font-mono text-ink">WPR</span> · White Paper</li>
        <li><span class="font-mono text-ink">RPT</span> · Report</li>
      </ul>
    </div>
  </div>
</div>
