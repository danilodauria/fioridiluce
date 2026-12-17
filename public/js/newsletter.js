/* Fiori di Luce — modulo newsletter (anteprima statica) */
(function () {
  'use strict';

  var form = document.querySelector('[data-newsletter-form]');
  if (!form) return;

  var status = form.querySelector('[data-nl-status]');
  var email = form.querySelector('[name="email"]');
  var privacy = form.querySelector('[name="privacy"]');

  function setError(name, msg) {
    var err = form.querySelector('[data-nl-error="' + name + '"]');
    if (err) err.textContent = msg || '';
    var input = form.querySelector('[name="' + name + '"]');
    if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    setError('email', '');
    setError('privacy', '');

    var ok = true;
    if (!/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(email.value.trim())) {
      setError('email', 'Inserisci un indirizzo email valido.');
      ok = false;
    }
    if (!privacy.checked) {
      setError('privacy', 'Per iscriverti devi accettare l’informativa privacy.');
      ok = false;
    }
    if (!ok) {
      var first = form.querySelector('[aria-invalid="true"]');
      if (first) first.focus();
      return;
    }

    var btn = form.querySelector('[type="submit"]');
    var original = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.innerHTML = 'Invio in corso…'; }

    fetch('/api/newsletter', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({
        email: email.value.trim(),
        privacy: privacy.checked,
        website: form.querySelector('[name="website"]') ? form.querySelector('[name="website"]').value : '',
        pagina: location.pathname,
      }),
    })
      .then(function (r) {
        return r.json().then(function (d) { return { ok: r.ok, data: d }; });
      })
      .then(function (res) {
        if (!res.ok || !res.data.ok) throw new Error(res.data.errore || 'Iscrizione non riuscita.');
        form.reset();
        if (status) {
          status.setAttribute('data-state', 'success');
          status.textContent = 'Iscrizione registrata. In questa anteprima la conferma via email non viene inviata: nella versione WordPress riceverai un link da aprire per confermare.';
        }
        if (btn) { btn.disabled = false; btn.innerHTML = original; }
      })
      .catch(function (err) {
        if (btn) { btn.disabled = false; btn.innerHTML = original; }
        if (status) {
          status.setAttribute('data-state', 'error');
          status.textContent = 'Non siamo riusciti a registrare l’iscrizione (' + err.message + '). Scrivici a info@fioridiluce.org.';
        }
      });
  });
})();
