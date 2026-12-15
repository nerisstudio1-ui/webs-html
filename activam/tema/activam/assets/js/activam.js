// "Configurar cookies": abre el panel de CookieYes. Si CookieYes no está activo, el enlace se oculta.
document.addEventListener('click', function (e) {
  var a = e.target.closest && e.target.closest('.cky-banner-element');
  if (!a) return;
  e.preventDefault();
  if (typeof window.revisitCkyConsent === 'function') { window.revisitCkyConsent(); return; }
  var b = document.querySelector('.cky-btn-revisit, [data-cky-tag="revisit-consent"]');
  if (b) b.click();
});
window.addEventListener('load', function () {
  setTimeout(function () {
    var hay = typeof window.revisitCkyConsent === 'function' || document.querySelector('.cky-consent-container, .cky-btn-revisit-wrapper, .cky-modal');
    if (hay) return;
    document.querySelectorAll('a.cky-banner-element').forEach(function (a) {
      var prev = a.previousSibling;
      if (prev && prev.nodeType === 3) prev.textContent = prev.textContent.replace(/\s*·\s*$/, ' ');
      a.remove();
    });
  }, 2500);
});

// Formulario de cita: compone el mensaje y abre WhatsApp.
document.querySelectorAll('form.book').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var d = new FormData(form);
    var msg = form.dataset.tpl
      .replace('{name}', (d.get('name') || '').trim())
      .replace('{service}', d.get('service') || form.dataset.any)
      .replace('{when}', d.get('when') || form.dataset.any)
      .replace('{msg}', (d.get('msg') || '').trim());
    window.open('https://wa.me/' + form.dataset.wa + '?text=' + encodeURIComponent(msg.trim()), '_blank', 'noopener');
  });
});
