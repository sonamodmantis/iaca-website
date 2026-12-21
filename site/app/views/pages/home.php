<?php
$focus = [
    ['01', 'Custody Documentation', 'Structured models for recording intake, transfer and storage events, so every change of hands leaves a clear record.'],
    ['02', 'Condition Reporting', "Neutral guidance for describing an artwork's physical state consistently at each custody event."],
    ['03', 'Transfer Protocols', 'Procedural references for documented handovers between custodians, including acknowledgment of condition.'],
    ['04', 'Cross-Border Clarity', 'Reference guidance that reduces ambiguity when artworks move between jurisdictions.'],
];
?>
<!-- Hero -->
<section class="border-b border-rule">
  <div class="mx-auto grid max-w-6xl gap-12 px-5 py-20 md:grid-cols-[1.5fr_1fr] md:py-28">
    <div>
      <p class="eyebrow">Independent · Standards-oriented · Non-commercial</p>
      <h1 class="mt-5 font-serif text-[2.6rem] leading-[1.1] md:text-6xl">Clear custody records for artworks that move.</h1>
      <p class="mt-6 max-w-xl text-lg leading-relaxed text-ink-soft">
        The International Art Custody Authority (IACA) develops reference frameworks for structured documentation
        and responsible stewardship of physical artworks across jurisdictions.
      </p>
      <div class="mt-9 flex flex-wrap gap-3">
        <a href="<?= e(url('custody-framework')) ?>" class="btn">Read the Custody Framework</a>
        <a href="<?= e(url('publications')) ?>" class="btn-outline">Browse publications</a>
      </div>
    </div>
    <div class="self-end border border-rule bg-card p-6">
      <p class="eyebrow">Reference lookup</p>
      <p class="mt-3 font-serif text-xl">Check a CDRI reference number</p>
      <form action="<?= e(url('reference-index')) ?>" class="mt-5 space-y-3">
        <label class="label" for="urn">Unique Reference Number</label>
        <input id="urn" name="urn" placeholder="IACA-CDRI-2026-0042" class="field font-mono uppercase">
        <button class="btn w-full justify-center">Look up</button>
      </form>
      <p class="mt-4 text-xs leading-relaxed text-ink-soft">
        A URN identifies a documented custody event only. It does not verify authenticity, ownership or value.
      </p>
    </div>
  </div>
</section>

<!-- Why -->
<section class="mx-auto grid max-w-6xl gap-10 px-5 py-20 md:grid-cols-[1fr_1.4fr]">
  <div>
    <p class="eyebrow">Why custody standards matter</p>
    <h2 class="mt-3 font-serif text-3xl leading-snug">Ambiguous records create risk for everyone who handles a work.</h2>
  </div>
  <div class="space-y-4 text-lg leading-relaxed text-ink-soft">
    <p>Artworks now cross borders more often than ever. Unclear custody records, inconsistent transfer documentation and
      informal storage arrangements create risk for collectors, custodians, institutions and cross-border stakeholders.</p>
    <p>IACA publishes neutral, framework-oriented reference material so that each intake, condition report, transfer and
      movement is documented in a consistent, traceable way.</p>
  </div>
</section>

<!-- Focus areas -->
<section class="border-y border-rule bg-card">
  <div class="mx-auto max-w-6xl px-5 py-20">
    <p class="eyebrow">Core areas of focus</p>
    <div class="mt-10 grid gap-px bg-rule md:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($focus as [$n, $t, $b]): ?>
        <div class="bg-card p-7">
          <p class="font-mono text-sm text-accent"><?= e($n) ?></p>
          <h3 class="mt-4 font-serif text-xl"><?= e($t) ?></h3>
          <p class="mt-3 text-[0.95rem] leading-relaxed text-ink-soft"><?= e($b) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Publications + Dates -->
<section class="mx-auto grid max-w-6xl gap-14 px-5 py-20 lg:grid-cols-[1.5fr_1fr]">
  <div>
    <div class="flex items-end justify-between">
      <div>
        <p class="eyebrow">Publications</p>
        <h2 class="mt-2 font-serif text-3xl">Current documents</h2>
      </div>
      <a href="<?= e(url('publications')) ?>" class="text-sm underline underline-offset-4">All publications</a>
    </div>
    <ul class="mt-8 divide-y divide-rule border-y border-rule">
      <?php foreach ($docs as $d): ?>
        <li>
          <a href="<?= e(url('publications/' . $d['code'])) ?>" class="grid grid-cols-[90px_1fr_auto] items-baseline gap-4 py-4 hover:bg-card">
            <span class="font-mono text-sm text-accent"><?= e($d['code']) ?></span>
            <span>
              <span class="block font-medium"><?= e($d['title']) ?></span>
              <span class="text-sm text-ink-soft">v<?= e($d['version']) ?> · issued <?= e(format_date($d['issue_date'])) ?></span>
            </span>
            <?= status_badge($d['status']) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div>
    <p class="eyebrow">Key dates</p>
    <h2 class="mt-2 font-serif text-3xl">Upcoming</h2>
    <?php if (!$upcoming): ?>
      <p class="mt-8 border-y border-rule py-6 text-sm text-ink-soft">No upcoming dates are scheduled. Release dates, review windows and meetings will be listed here.</p>
    <?php else: ?>
      <ul class="mt-8 divide-y divide-rule border-y border-rule">
        <?php foreach ($upcoming as $d): ?>
          <li class="py-4">
            <p class="text-sm font-semibold"><?= e(format_date($d['starts_on'])) ?></p>
            <p class="mt-1"><?= e($d['title']) ?></p>
            <p class="text-xs uppercase tracking-wider text-ink-soft"><?= e($d['kind']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <a href="<?= e(url('news#dates')) ?>" class="mt-4 inline-block text-sm underline underline-offset-4">Full calendar</a>
  </div>
</section>

<?php if ($news): ?>
<!-- News -->
<section class="mx-auto max-w-6xl px-5 pb-20">
  <div class="flex items-end justify-between">
    <div>
      <p class="eyebrow">News &amp; notices</p>
      <h2 class="mt-2 font-serif text-3xl">Latest from IACA</h2>
    </div>
    <a href="<?= e(url('news')) ?>" class="text-sm underline underline-offset-4">All news</a>
  </div>
  <div class="mt-8 grid gap-6 md:grid-cols-3">
    <?php foreach ($news as $n): ?>
      <a href="<?= e(url('news/' . $n['slug'])) ?>" class="border border-rule bg-card p-6 hover:border-ink">
        <p class="text-xs uppercase tracking-wider text-ink-soft"><?= e($n['kind']) ?> · <?= e(format_date($n['published_at'])) ?></p>
        <p class="mt-3 font-serif text-xl leading-snug"><?= e($n['title']) ?></p>
        <?php if ($n['excerpt']): ?><p class="mt-3 text-sm leading-relaxed text-ink-soft"><?= e($n['excerpt']) ?></p><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- Position -->
<section class="-mb-24 bg-ink text-white">
  <div class="mx-auto grid max-w-6xl gap-10 border-b border-white/10 px-5 py-16 md:grid-cols-[1fr_1.5fr]">
    <p class="eyebrow !text-[#d9a9a3]">Positioning statement</p>
    <div>
      <p class="font-serif text-2xl leading-relaxed">IACA is not a regulatory authority, marketplace or valuation body. Its role is framework-oriented and informational.</p>
      <a href="<?= e(url('institutional-position')) ?>" class="mt-6 inline-block text-sm underline underline-offset-4">Read the institutional position</a>
    </div>
  </div>
</section>
