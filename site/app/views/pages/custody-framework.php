<?php
$modules = [
    [1, 'Artwork Intake Documentation', 'When an artwork enters custody, the intake record should include:',
        ['Description of the artwork', 'Medium', 'Dimensions', 'Artist attribution, if applicable', 'Visual record (photographs)', 'Identity of the custodian', 'Date of intake', 'Condition summary'], 'CGN-001'],
    [2, 'Condition Reporting Reference', 'A condition report should address:',
        ['Surface integrity', 'Structural stability', 'Frame status, if applicable', 'Environmental observations', 'Signed acknowledgment'], null],
    [3, 'Transfer of Custody Protocol', 'Each transfer of custody should record:',
        ['Date of transfer', 'Condition acknowledgment by the receiving custodian', 'Jurisdiction of the transfer', 'Reference to the transport method'], 'CGN-002'],
    [4, 'Storage & Handling Principles', 'Custodians are encouraged to maintain:',
        ['Stable environmental conditions', 'Controlled humidity', 'Secure access', 'Minimal handling', 'Professional packaging'], null],
    [5, 'Cross-Border Documentation Reference', 'For international movement, documentation should state:',
        ['Origin of the movement', 'Jurisdictional location', 'Transfer acknowledgment', 'Custodian responsibility at each stage'], null],
];
?>
<?= page_header('IACA Custody Framework (ICF)', "Five modules for documenting an artwork's custody.",
    'The ICF is structured reference guidance for the stewardship of physical artworks and for clarity in custody documentation.') ?>
<div class="mx-auto max-w-6xl px-5 py-12">
  <nav class="mb-12 flex flex-wrap gap-2 text-sm">
    <?php foreach ($modules as $m): ?>
      <a href="#module-<?= $m[0] ?>" class="border border-rule bg-card px-3 py-1.5 hover:border-ink">Module <?= $m[0] ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="space-y-6">
    <?php foreach ($modules as [$n, $title, $intro, $items, $doc]): ?>
      <section id="module-<?= $n ?>" class="grid scroll-mt-28 gap-8 border border-rule bg-card p-8 md:grid-cols-[200px_1fr]">
        <div>
          <p class="font-mono text-sm text-accent">Module <?= $n ?></p>
          <?php if ($doc): ?>
            <a href="<?= e(url('publications/' . $doc)) ?>" class="mt-3 inline-block text-sm underline underline-offset-4">Guidance note <?= e($doc) ?></a>
          <?php endif; ?>
        </div>
        <div>
          <h2 class="font-serif text-2xl"><?= e($title) ?></h2>
          <p class="mt-3 text-ink-soft"><?= e($intro) ?></p>
          <ul class="mt-4 grid gap-x-8 gap-y-2 sm:grid-cols-2">
            <?php foreach ($items as $i): ?>
              <li class="flex gap-3 text-[0.95rem]"><span class="mt-[0.65em] h-px w-3 shrink-0 bg-accent"></span><?= e($i) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
  <div class="mt-12 max-w-3xl">
    <?= notice('The framework is informational. It is not a regulatory or enforcement mechanism, and it does not replace legal, customs or institutional obligations in any jurisdiction.') ?>
  </div>
</div>
