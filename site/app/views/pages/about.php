<?= page_header('About IACA', 'An independent initiative for structured custody documentation.',
    'IACA promotes structured custody documentation and stewardship practices for physical artworks, with particular attention to works that move across borders.') ?>
<?= prose_open() ?>
  <h2>Institutional purpose</h2>
  <ul>
    <li>Encourage clearer, well-documented custody transitions.</li>
    <li>Promote neutral, consistent documentation of artworks.</li>
    <li>Support responsible storage and handling practices.</li>
    <li>Reduce ambiguity in the movement of artworks between custodians and jurisdictions.</li>
  </ul>

  <h2>Scope of activity</h2>
  <p>IACA operates as:</p>
  <ul>
    <li>A standards-oriented initiative.</li>
    <li>A developer of documentation frameworks.</li>
    <li>An informational reference body.</li>
  </ul>
  <p>IACA does not:</p>
  <ul>
    <li>Regulate art markets.</li>
    <li>Issue financial certifications.</li>
    <li>Provide artwork valuations.</li>
    <li>Act as an auction house or gallery.</li>
  </ul>

  <h2>Institutional principles</h2>
  <ul>
    <li><strong>Neutrality.</strong> Guidance is independent of any commercial interest.</li>
    <li><strong>Transparency.</strong> Documents are versioned and every revision is logged publicly.</li>
    <li><strong>Documentation integrity.</strong> Records should be accurate, complete and traceable.</li>
    <li><strong>Non-commercial orientation.</strong> IACA does not sell artworks or services tied to them.</li>
    <li><strong>Jurisdictional respect.</strong> Local and national laws remain with the relevant authorities.</li>
  </ul>

  <h2>Where to go next</h2>
  <p>
    Read the <a href="<?= e(url('custody-framework')) ?>">Custody Framework</a>, browse current
    <a href="<?= e(url('publications')) ?>">publications</a>, or learn how the
    <a href="<?= e(url('advisory-structure')) ?>">advisory structure</a> supports the framework.
  </p>
<?= prose_close(notice('IACA does not regulate markets, issue financial certifications, provide valuations, or act as an auction house or gallery. See the <a href="' . e(url('institutional-position')) . '" class="underline">Institutional Position</a>.')) ?>
