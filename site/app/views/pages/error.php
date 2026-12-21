<div class="grid min-h-[60vh] place-items-center px-5 text-center">
  <div>
    <h1 class="font-serif text-3xl">Something went wrong</h1>
    <p class="mt-3 text-ink-soft">Please try again. If the problem continues, contact <?= e(contact_email()) ?>.</p>
    <a href="<?= e(url(request_path())) ?>" class="btn mt-6">Try again</a>
  </div>
</div>
