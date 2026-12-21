<?php $email = contact_email(); ?>
<?= page_header('Legal', 'Privacy Policy', 'Effective 2026.') ?>
<?= prose_open() ?>
  <h2>Information we collect</h2>
  <p>IACA does not actively collect personal data. We receive only the information you choose to send us, such as your name, email address, organisation and message, when you use the contact form, apply to the Documentation Alignment Program or email us.</p>
  <h2>Website usage data</h2>
  <p>Our hosting provider may automatically record technical details such as browser type, IP address, access time and pages visited, for performance monitoring and security.</p>
<?php if (ga_id() !== ''): ?>
  <h2>Analytics</h2>
  <p>We use Google Analytics to understand how visitors use the site, for example which pages are read most. Google Analytics uses cookies and receives your browser details and an anonymised IP address. We use these statistics only to improve the site. You can block analytics with your browser&rsquo;s privacy settings or the <a href="https://tools.google.com/dlpage/gaoptout">Google Analytics opt-out add-on</a>.</p>
<?php endif; ?>
  <h2>Use of information</h2>
  <ul>
    <li>Responding to institutional inquiries.</li>
    <li>Processing Documentation Alignment Program applications.</li>
    <li>Administrative communication.</li>
    <li>Keeping the website secure.</li>
  </ul>
  <p>IACA does not sell, rent or share personal data with third parties for marketing.</p>
  <h2>Data retention</h2>
  <p>Communications and applications may be kept for administrative reference and record-keeping, limited to reasonable operational needs.</p>
  <h2>Your choices</h2>
  <p>You may ask us to access, correct or delete information you have sent us by writing to <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>.</p>
  <h2>External links</h2>
  <p>This site may link to outside resources. IACA is not responsible for their privacy practices.</p>
  <h2>Security</h2>
  <p>IACA uses reasonable administrative and technical safeguards, but no transmission over the internet is fully secure.</p>
  <h2>Policy updates</h2>
  <p>This policy may change periodically. Continued use of the site means you accept the updated policy.</p>
  <h2>Contact</h2>
  <p>Privacy questions: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
<?= prose_close() ?>
