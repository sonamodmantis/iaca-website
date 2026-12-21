<?= render_view('admin/_h1', ['h1' => 'Messages', 'sub' => 'Messages sent through the contact form. Reply by email, then mark them handled.']) ?>
<ul class="space-y-3">
  <?php if (!$items): ?><li class="text-sm text-ink-soft">No messages yet.</li><?php endif; ?>
  <?php foreach ($items as $m): ?>
    <li class="border border-rule bg-card p-5<?= $m['handled'] ? ' opacity-60' : '' ?>">
      <div class="flex flex-wrap items-start justify-between gap-3 text-sm">
        <div>
          <p class="font-medium"><?= e($m['name']) ?><?php if ($m['organisation']): ?> <span class="text-ink-soft">· <?= e($m['organisation']) ?></span><?php endif; ?></p>
          <p class="text-xs text-ink-soft"><a class="underline" href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a> · <?= e($m['topic']) ?> · <?= e(format_date($m['created_at'])) ?></p>
        </div>
        <div class="flex gap-3">
          <form method="post" action="<?= e(url('admin/messages')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button class="text-xs underline"><?= $m['handled'] ? 'Mark unhandled' : 'Mark handled' ?></button>
          </form>
          <form method="post" action="<?= e(url('admin/messages')) ?>" data-confirm="Delete this message permanently?">
            <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button class="text-xs text-accent underline">Delete</button>
          </form>
        </div>
      </div>
      <p class="mt-3 whitespace-pre-wrap text-sm leading-relaxed"><?= e($m['message']) ?></p>
    </li>
  <?php endforeach; ?>
</ul>
