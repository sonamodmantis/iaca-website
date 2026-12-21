<?= page_header('Governance', 'Advisory Structure',
    'IACA maintains a consultative advisory structure to support the development of its documentation framework materials. It operates in a non-commercial, non-regulatory capacity.') ?>
<?= prose_open() ?>
  <h2 id="members">Advisory members</h2>
  <?php if (!$members): ?>
    <p>Advisory members will be listed here as participation is confirmed.</p>
  <?php else: ?>
    <div class="not-prose mb-6 grid gap-4 sm:grid-cols-2">
      <?php foreach ($members as $m): ?>
        <a href="<?= e(url('advisory-structure/' . $m['slug'])) ?>" class="flex gap-4 border border-rule bg-card p-4 hover:border-ink" style="text-decoration:none">
          <?= member_photo($m['name'], $m['photo_path'], 64) ?>
          <span>
            <span class="block font-serif text-lg leading-snug text-ink"><?= e($m['name']) ?></span>
            <?php if ($m['role']): ?><span class="block text-sm text-ink"><?= e($m['role']) ?></span><?php endif; ?>
            <span class="block text-sm text-ink-soft"><?= e(join_nonempty([$m['affiliation'], $m['country']])) ?></span>
            <?php if ($m['expertise']): ?><span class="mt-1 block text-xs text-accent"><?= e($m['expertise']) ?></span><?php endif; ?>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <h2>Purpose of advisory participation</h2>
  <ul>
    <li>Review of framework development.</li>
    <li>Evaluation of documentation structures.</li>
    <li>Discussion of stewardship standards.</li>
    <li>Refinement of reference materials.</li>
  </ul>
  <p>Participation is consultative and carries no operational authority.</p>

  <h2>Composition</h2>
  <p>The advisory structure may include professionals with experience in:</p>
  <ul>
    <li>Conservation</li>
    <li>Documentation systems</li>
    <li>Archival methodology</li>
    <li>Logistics and custody management</li>
    <li>Institutional recordkeeping</li>
  </ul>
  <p>Participation is based on experience and familiarity with the subject matter.</p>

  <h2>Role limitation</h2>
  <p>Advisory participation does not:</p>
  <ul>
    <li>Grant decision-making authority.</li>
    <li>Confer regulatory powers.</li>
    <li>Provide certification rights.</li>
    <li>Establish enforcement mechanisms.</li>
  </ul>

  <h2>Institutional position</h2>
  <p>The advisory structure supports documentation integrity and the development of reference material. It is not a governing board, regulatory committee or commercial body.</p>
<?= prose_close(notice('The advisory structure is not a governing board, regulatory committee or commercial body.')) ?>
