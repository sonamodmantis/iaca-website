// Admin helpers. No inline scripts are used, so the Content-Security-Policy stays strict.
(function () {
  // Ask before deleting anything.
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      if (!window.confirm(f.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });

  // Draw the authenticator QR code locally (the secret never leaves this page).
  var box = document.getElementById('qr');
  if (box && window.qrcode) {
    var qr = window.qrcode(0, 'M');
    qr.addData(box.getAttribute('data-uri'));
    qr.make();
    box.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
    var svg = box.querySelector('svg');
    if (svg) { svg.setAttribute('width', '100%'); svg.setAttribute('height', '100%'); }
  }

  // Copy buttons (invitation links).
  document.querySelectorAll('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var el = document.getElementById(b.getAttribute('data-copy'));
      if (!el) return;
      el.select();
      try { navigator.clipboard.writeText(el.value); } catch (e) { document.execCommand('copy'); }
      b.textContent = 'Copied';
    });
  });
})();
