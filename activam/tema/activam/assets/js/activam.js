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
