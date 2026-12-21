<?php
$steps = [
    ['Application', 'The institution submits an application describing its documentation structure.'],
    ['Structural review', 'IACA reviews documentation format, structural consistency and reference clarity.'],
    ['Determination', 'IACA determines whether the structure aligns with framework reference principles.'],
    ['Alignment Statement', 'Where aligned, an Alignment Statement is issued, valid for 12 months.'],
];
$expired = $statement && $statement['statement_expires_on'] && $statement['statement_expires_on'] < today();
$o = ($state && !$state['ok']) ? $_POST : null;
?>
<?= page_header('DAP', 'Documentation Alignment Program',
    "A voluntary review of an institution's documentation structure against IACA framework principles. It is not regulatory certification, compliance approval or operational endorsement.") ?>
<div class="mx-auto max-w-6xl px-5 py-12">
  <ol class="grid gap-px bg-rule md:grid-cols-4">
    <?php foreach ($steps as $i => [$t, $b]): ?>
      <li class="bg-card p-6">
        <p class="font-mono text-sm text-accent">Step <?= $i + 1 ?></p>
        <p class="mt-3 font-serif text-lg"><?= e($t) ?></p>
        <p class="mt-2 text-sm leading-relaxed text-ink-soft"><?= e($b) ?></p>
      </li>
    <?php endforeach; ?>
  </ol>

  <div class="mt-14 grid gap-14 lg:grid-cols-[1.3fr_1fr]">
    <section id="apply" class="scroll-mt-28">
      <h2 class="font-serif text-2xl">Apply</h2>
      <div class="mt-6 border border-rule bg-card p-8">
        <?php if ($state && $state['ok']): ?>
          <?= form_result($state) ?>
        <?php else: ?>
          <form method="post" action="<?= e(url('documentation-alignment-program')) ?>#apply" class="relative space-y-5">
            <?= bot_fields() ?>
            <div>
              <label class="label" for="institution">Institution *</label>
              <input id="institution" name="institution" required maxlength="300" autocomplete="organization" class="field" value="<?= old($o, 'institution') ?>">
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
              <div>
                <label class="label" for="contact_name">Contact name *</label>
                <input id="contact_name" name="contact_name" required maxlength="200" autocomplete="name" class="field" value="<?= old($o, 'contact_name') ?>">
              </div>
              <div>
                <label class="label" for="email">Email *</label>
                <input id="email" name="email" type="email" required maxlength="320" autocomplete="email" class="field" value="<?= old($o, 'email') ?>">
              </div>
            </div>
            <div>
              <label class="label" for="country">Country / jurisdiction</label>
              <input id="country" name="country" maxlength="100" autocomplete="country-name" class="field" value="<?= old($o, 'country') ?>">
            </div>
            <div>
              <label class="label" for="documentation_overview">Overview of your documentation structure *</label>
              <textarea id="documentation_overview" name="documentation_overview" rows="6" required minlength="30" maxlength="10000" class="field"
                placeholder="Describe the records you keep for intake, condition, transfer, storage and cross-border movement."><?= old($o, 'documentation_overview') ?></textarea>
            </div>
            <label class="flex items-start gap-3 text-sm text-ink-soft">
              <input type="checkbox" name="ack" class="mt-1"<?= isset($o['ack']) ? ' checked' : '' ?>>
              I understand that an Alignment Statement covers documentation structure only and is not a certification, compliance approval or endorsement.
            </label>
            <?= form_result($state) ?>
            <button class="btn">Submit application</button>
          </form>
        <?php endif; ?>
      </div>
    </section>
    <aside class="space-y-10">
      <div>
        <h2 class="font-serif text-2xl">Verify a statement</h2>
        <form class="mt-4 flex gap-2" action="<?= e(url('documentation-alignment-program')) ?>">
          <input name="ref" value="<?= e($ref) ?>" placeholder="DAP-2026-XXXXXX" class="field font-mono uppercase" aria-label="Statement reference">
          <button class="btn">Check</button>
        </form>
        <?php if ($ref !== '' && !$statement): ?>
          <p class="mt-4 text-sm">No current Alignment Statement was found for that reference.</p>
        <?php endif; ?>
        <?php if ($statement): ?>
          <div class="mt-4 border border-rule bg-card p-5 text-sm">
            <p class="font-mono"><?= e($statement['reference']) ?></p>
            <p class="mt-2 font-serif text-lg"><?= e($statement['institution']) ?></p>
            <p class="mt-2">Issued <?= e(format_date($statement['statement_issued_on'])) ?>, valid until <?= e(format_date($statement['statement_expires_on'])) ?>.</p>
            <p class="mt-2 font-semibold <?= $expired ? 'text-accent' : 'text-ok' ?>"><?= $expired ? 'This statement has expired.' : 'This statement is current.' ?></p>
          </div>
        <?php endif; ?>
      </div>
      <div>
        <h3 class="font-semibold">Program scope</h3>
        <p class="mt-2 text-sm leading-relaxed text-ink-soft">The review covers documentation format, structural consistency and reference clarity. It does not assess artwork authenticity, ownership status, financial valuation, legal compliance or institutional operations.</p>
      </div>
      <?= notice('An Alignment Statement confirms only the structural review and is valid for 12 months. Participation is voluntary. IACA is not a certification authority, regulator or enforcement body.') ?>
    </aside>
  </div>
</div>
