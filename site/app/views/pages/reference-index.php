<?php
$item = fn(string $k, string $vHtml, bool $wide = false) =>
    '<div' . ($wide ? ' class="sm:col-span-2 lg:col-span-3"' : '') . '><dt class="text-ink-soft">' . e($k) . '</dt><dd class="mt-1 font-medium">' . $vHtml . '</dd></div>';
?>
<?= page_header('CDRI', 'Custody Documentation Reference Index',
    'The CDRI assigns a Unique Reference Number (URN) to each documented custody event, so the record can be identified and traced.') ?>
<div class="mx-auto max-w-6xl px-5 pt-12">
  <div class="border border-rule bg-card p-6 md:p-8">
    <form action="<?= e(url('reference-index')) ?>" class="grid gap-3 md:grid-cols-[1fr_auto] md:items-end">
      <div>
        <label class="label" for="urn">Look up a URN</label>
        <input id="urn" name="urn" value="<?= e($urn) ?>" placeholder="IACA-CDRI-2026-0042" class="field font-mono uppercase">
      </div>
      <button class="btn justify-center">Look up</button>
    </form>
    <?php if ($urn !== '' && !$valid): ?>
      <p class="mt-5 text-sm text-accent">That is not a valid URN. The format is IACA-CDRI-YYYY-XXXX.</p>
    <?php endif; ?>
    <?php if ($valid && !$record): ?>
      <p class="mt-5 text-sm">No public record was found for <span class="font-mono"><?= e($urn) ?></span>. Check the number, or contact IACA if you believe it should be listed.</p>
    <?php endif; ?>
    <?php if ($record): ?>
      <dl class="mt-6 grid gap-x-8 gap-y-4 border-t border-rule pt-6 text-sm sm:grid-cols-2 lg:grid-cols-3">
        <?= $item('URN', '<span class="font-mono">' . e($record['urn']) . '</span>') ?>
        <?= $item('Event type', e($record['event_type'])) ?>
        <?= $item('Event date', e(format_date($record['event_date']))) ?>
        <?= $item('Jurisdiction', e($record['jurisdiction'] ?: 'Not stated')) ?>
        <?= $item('Framework module', e($record['framework_module'] ?: 'Not stated')) ?>
        <?= $item('Submitted by', e($record['submitting_party'] ?: 'Withheld')) ?>
        <?php if ($record['summary']): ?><?= $item('Summary', e($record['summary']), true) ?><?php endif; ?>
      </dl>
      <p class="mt-6 text-xs text-ink-soft">This URN references a documentation event only. It does not validate authenticity, ownership, valuation, legal rights or regulatory compliance.</p>
    <?php endif; ?>
  </div>
</div>
<?= prose_open() ?>
  <h2>Purpose of the CDRI</h2>
  <ul>
    <li>Provide structured referencing of custody events.</li>
    <li>Improve documentation traceability.</li>
    <li>Clarify how custody records are identified.</li>
    <li>Support structured archival referencing.</li>
  </ul>
  <p>The CDRI does not replace an institution&rsquo;s own documentation systems.</p>
  <h2>URN format</h2>
  <p>URNs follow the pattern <strong class="font-mono">IACA-CDRI-YYYY-XXXX</strong>, where YYYY is the year of issue and XXXX is a sequential number. Example: <span class="font-mono">IACA-CDRI-2026-0042</span>.</p>
  <h2>Scope of reference</h2>
  <p>A URN covers a documented custody event submission only. It is not:</p>
  <ul>
    <li>An ownership registration</li>
    <li>A legal recordation</li>
    <li>A confirmation of title</li>
    <li>An authenticity verification</li>
    <li>A market valuation</li>
  </ul>
<?= prose_close(notice('The CDRI is a documentation reference mechanism. It is not an ownership registry, an authenticity database or a legal instrument.')) ?>
