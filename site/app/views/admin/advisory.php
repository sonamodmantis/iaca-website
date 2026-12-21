<?= render_view('admin/_h1', ['h1' => 'Advisory members', 'sub' => 'Members appear on the Advisory Structure page, each with a profile page. Lower order numbers are listed first. Only add people who have agreed to be listed.']) ?>
<section class="mb-8 border border-rule bg-card p-6">
  <h2 class="mb-4 font-semibold"><?= $e ? 'Edit ' . e($e['name']) : 'Add a member' ?><?php if ($e): ?> <a href="<?= e(url('admin/advisory')) ?>" class="ml-3 text-xs font-normal underline">Cancel</a><?php endif; ?></h2>
  <form method="post" action="<?= e(url('admin/advisory')) ?>" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-3">
    <?= csrf_field() ?>
    <?php if ($e): ?><input type="hidden" name="id" value="<?= (int)$e['id'] ?>"><?php endif; ?>
    <div>
      <label class="label" for="name">Full name *</label>
      <input id="name" name="name" required value="<?= old($e, 'name') ?>" class="field">
    </div>
    <div>
      <label class="label" for="role">Role</label>
      <input id="role" name="role" value="<?= old($e, 'role', 'Advisory Member') ?>" class="field">
    </div>
    <div>
      <label class="label" for="expertise">Area of expertise</label>
      <select id="expertise" name="expertise" class="field">
        <option value="">Not specified</option>
        <?= options(EXPERTISE_AREAS, $e['expertise'] ?? '') ?>
      </select>
    </div>
    <div>
      <label class="label" for="affiliation">Institution / affiliation</label>
      <input id="affiliation" name="affiliation" value="<?= old($e, 'affiliation') ?>" class="field">
    </div>
    <div>
      <label class="label" for="country">Country</label>
      <input id="country" name="country" value="<?= old($e, 'country') ?>" class="field">
    </div>
    <div>
      <label class="label" for="linkedin_url">LinkedIn URL</label>
      <input id="linkedin_url" name="linkedin_url" type="url" value="<?= old($e, 'linkedin_url') ?>" class="field">
    </div>
    <div>
      <label class="label" for="photo">Photo (JPEG/PNG/WebP, square works best)</label>
      <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="field">
      <?php if (!empty($e['photo_path'])): ?>
        <label class="mt-1 flex items-center gap-2 text-xs"><input type="checkbox" name="remove_photo" value="1"> Remove current photo</label>
      <?php endif; ?>
    </div>
    <div>
      <label class="label" for="sort_order">Order</label>
      <input id="sort_order" name="sort_order" type="number" value="<?= old($e, 'sort_order', '100') ?>" class="field">
    </div>
    <div>
      <label class="label" for="slug">Web address (optional)</label>
      <input id="slug" name="slug" value="<?= old($e, 'slug') ?>" class="field font-mono" placeholder="made from the name">
    </div>
    <div class="md:col-span-3">
      <label class="label" for="bio">Profile</label>
      <textarea id="bio" name="bio" rows="6" class="field"><?= old($e, 'bio') ?></textarea>
      <?= render_view('admin/_format_help') ?>
    </div>
    <label class="flex items-center gap-2 text-sm">
      <input type="checkbox" name="published" value="1"<?= ($e['published'] ?? 1) ? ' checked' : '' ?>> Show on website
    </label>
    <div class="md:col-span-3"><button class="btn">Save member</button></div>
  </form>
</section>
<ul class="divide-y divide-rule border border-rule bg-card">
  <?php if (!$items): ?><li class="p-4 text-sm text-ink-soft">No members yet.</li><?php endif; ?>
  <?php foreach ($items as $m): ?>
    <li class="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
      <div class="flex items-center gap-3">
        <?= member_photo($m['name'], $m['photo_path'], 40) ?>
        <div>
          <p class="font-medium"><?= e($m['name']) ?></p>
          <p class="text-xs text-ink-soft"><?= e(join_nonempty([$m['role'], $m['affiliation']], ' · ')) ?> · order <?= (int)$m['sort_order'] ?> · <?= $m['published'] ? 'Shown' : 'Hidden' ?></p>
        </div>
      </div>
      <div class="flex gap-3 text-xs">
        <a class="underline" href="<?= e(url('admin/advisory?edit=' . $m['id'])) ?>">Edit</a>
        <form method="post" action="<?= e(url('admin/advisory')) ?>" data-confirm="Remove <?= e($m['name']) ?> from the website?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
          <button class="text-accent underline">Remove</button>
        </form>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
