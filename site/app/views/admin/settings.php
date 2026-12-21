<?php $s = fn(string $k) => e(setting($k)); ?>
<?= render_view('admin/_h1', ['h1' => 'Settings', 'sub' => 'Contact details, search engines, Google Analytics and security. Changes apply to the whole website straight away.']) ?>
<form method="post" action="<?= e(url('admin/settings')) ?>" class="space-y-8">
  <?= csrf_field() ?>
  <section class="border border-rule bg-card p-6">
    <h2 class="mb-4 font-semibold">Website and contact details</h2>
    <div class="grid gap-4 md:grid-cols-2">
      <div>
        <label class="label" for="site_name">Organisation name</label>
        <input id="site_name" name="site_name" value="<?= $s('site_name') ?>" class="field">
      </div>
      <div>
        <label class="label" for="site_url">Website address</label>
        <input id="site_url" name="site_url" value="<?= $s('site_url') ?>" class="field" placeholder="<?= e(site_url()) ?>">
        <p class="mt-1 text-xs text-ink-soft">Optional. Used in emails, the sitemap and the RSS feed. Leave empty to use the address the site is opened at.</p>
      </div>
      <div>
        <label class="label" for="contact_email">Public contact email</label>
        <input id="contact_email" name="contact_email" type="email" value="<?= $s('contact_email') ?>" class="field">
      </div>
      <div>
        <label class="label" for="contact_phone">Public telephone (leave empty to hide)</label>
        <input id="contact_phone" name="contact_phone" value="<?= $s('contact_phone') ?>" class="field">
      </div>
      <div>
        <label class="label" for="linkedin_url">LinkedIn page (leave empty to hide)</label>
        <input id="linkedin_url" name="linkedin_url" value="<?= $s('linkedin_url') ?>" class="field" placeholder="https://www.linkedin.com/company/...">
      </div>
      <div>
        <label class="label" for="timezone">Time zone</label>
        <select id="timezone" name="timezone" class="field"><?= options(timezone_identifiers_list(), setting('timezone')) ?></select>
      </div>
    </div>
  </section>

  <section class="border border-rule bg-card p-6">
    <h2 class="mb-4 font-semibold">Email notifications</h2>
    <div class="grid gap-4 md:grid-cols-2">
      <div>
        <label class="label" for="notify_email">Email me new contact messages and DAP applications at</label>
        <input id="notify_email" name="notify_email" type="email" value="<?= $s('notify_email') ?>" class="field" placeholder="Leave empty for no emails">
      </div>
      <label class="flex items-end gap-2 pb-2 text-sm">
        <input type="checkbox" name="test_mail" value="1"> Send a test email when I save
      </label>
    </div>
  </section>

  <section class="border border-rule bg-card p-6">
    <h2 class="mb-4 font-semibold">Search engines and analytics</h2>
    <div class="grid gap-4 md:grid-cols-2">
      <div class="md:col-span-2">
        <label class="label" for="meta_description">Default description for search results</label>
        <textarea id="meta_description" name="meta_description" rows="2" maxlength="300" class="field"><?= $s('meta_description') ?></textarea>
        <p class="mt-1 text-xs text-ink-soft">About 150 characters. Pages with their own summary use that instead.</p>
      </div>
      <div>
        <label class="label" for="ga_id">Google Analytics measurement ID</label>
        <input id="ga_id" name="ga_id" value="<?= $s('ga_id') ?>" class="field font-mono" placeholder="G-XXXXXXXXXX">
        <p class="mt-1 text-xs text-ink-soft">From Google Analytics: Admin &gt; Data streams &gt; your website. Leave empty to turn analytics off. When it is on, the Privacy Policy mentions it automatically.</p>
      </div>
      <div>
        <label class="label" for="google_verification">Google Search Console verification code</label>
        <input id="google_verification" name="google_verification" value="<?= $s('google_verification') ?>" class="field font-mono" placeholder="Paste the HTML tag or just its code">
        <p class="mt-1 text-xs text-ink-soft">Only needed if you verify the site with the &ldquo;HTML tag&rdquo; method.</p>
      </div>
    </div>
  </section>

  <section class="border border-rule bg-card p-6">
    <h2 class="mb-4 font-semibold">Security</h2>
    <label class="flex items-start gap-2 text-sm">
      <input type="checkbox" name="require_mfa" value="1" class="mt-1"<?= setting('require_mfa') === '1' ? ' checked' : '' ?>>
      <span>Require two-step verification (authenticator app) for every admin. Strongly recommended.</span>
    </label>
  </section>

  <button class="btn">Save settings</button>
</form>

<section class="mt-10 border border-rule bg-card p-6 text-sm">
  <h2 class="font-semibold">Backup</h2>
  <p class="mt-2 text-ink-soft">Download a copy of the website database. Keep it somewhere safe, for example in Google Drive. Uploaded PDFs and photos live in the <span class="font-mono">uploads</span> folder.</p>
  <a class="btn-outline mt-4" href="<?= e(url('admin/backup')) ?>">Download database backup</a>
  <p class="mt-4 text-xs text-ink-soft">Website version <?= e(APP_VERSION) ?> · PHP <?= e(PHP_VERSION) ?> · Upload limit <?= e(ini_get('upload_max_filesize')) ?></p>
</section>
