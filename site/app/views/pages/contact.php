<?php $email = contact_email(); $phone = setting('contact_phone'); ?>
<?= page_header('Contact', 'Institutional communication',
    'IACA welcomes institutional inquiries about its custody framework and documentation references. Communication is limited to framework clarification and informational matters.') ?>
<div class="mx-auto grid max-w-6xl gap-14 px-5 py-12 lg:grid-cols-[1.4fr_1fr]">
  <div class="border border-rule bg-card p-8">
    <?php if ($state && $state['ok']): ?>
      <?= form_result($state) ?>
    <?php else: $o = $state ? $_POST : null; ?>
      <form method="post" action="<?= e(url('contact')) ?>" class="relative space-y-5">
        <?= bot_fields() ?>
        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label class="label" for="name">Name *</label>
            <input id="name" name="name" required maxlength="200" autocomplete="name" class="field" value="<?= old($o, 'name') ?>">
          </div>
          <div>
            <label class="label" for="email">Email *</label>
            <input id="email" name="email" type="email" required maxlength="320" autocomplete="email" class="field" value="<?= old($o, 'email') ?>">
          </div>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label class="label" for="organisation">Institution / organisation</label>
            <input id="organisation" name="organisation" maxlength="300" autocomplete="organization" class="field" value="<?= old($o, 'organisation') ?>">
          </div>
          <div>
            <label class="label" for="topic">Topic</label>
            <select id="topic" name="topic" class="field">
              <?= options(['Custody framework clarification', 'Documentation reference question', 'Reference Index (CDRI)', 'Alignment Program (DAP)', 'Advisory communication', 'General'], $o['topic'] ?? null) ?>
            </select>
          </div>
        </div>
        <div>
          <label class="label" for="message">Message *</label>
          <textarea id="message" name="message" rows="6" required minlength="10" maxlength="5000" class="field"><?= old($o, 'message') ?></textarea>
        </div>
        <?= form_result($state) ?>
        <button class="btn">Send message</button>
      </form>
    <?php endif; ?>
  </div>
  <aside class="space-y-8">
    <div>
      <p class="eyebrow">Email</p>
      <a href="mailto:<?= e($email) ?>" class="mt-2 block font-serif text-xl underline underline-offset-4"><?= e($email) ?></a>
      <?php if ($phone): ?>
        <p class="eyebrow mt-6">Telephone</p>
        <p class="mt-2 font-serif text-xl"><?= e($phone) ?></p>
      <?php endif; ?>
    </div>
    <div>
      <p class="eyebrow">We can help with</p>
      <ul class="mt-3 space-y-1 text-ink-soft">
        <li>Custody framework clarification</li>
        <li>Documentation reference questions</li>
        <li>Advisory communication</li>
      </ul>
    </div>
    <?= notice('IACA does not provide artwork valuations, legal consultation, financial advice or regulatory services.') ?>
  </aside>
</div>
