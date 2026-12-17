/* Fiori di Luce — gestione moduli prenotazione/contatto */
(function () {
  'use strict';

  var form = document.querySelector('[data-lead-form]');
  if (!form) return;

  var MONTHS = ['gen', 'feb', 'mar', 'apr', 'mag', 'giu', 'lug', 'ago', 'set', 'ott', 'nov', 'dic'];
  var select = form.querySelector('[name="evento"]');
  var tipo = form.querySelector('[name="tipo"]');
  var summary = document.querySelector('[data-event-summary]');
  var eventField = form.querySelector('[data-field-evento]');
  var statusEl = form.querySelector('[data-form-status]');
  var dateInput = form.querySelector('[name="data_preferita"]');
  var events = [];

  function parse(s) {
    var m = String(s).match(/(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2}))?/);
    if (!m) return new Date(NaN);
    return new Date(+m[1], +m[2] - 1, +m[3], +(m[4] || 0), +(m[5] || 0));
  }
  var pad = function (n) { return (n < 10 ? '0' : '') + n; };

  if (dateInput) dateInput.min = new Date().toISOString().slice(0, 10);

  function syncTipo() {
    if (!tipo) return;
    var isEvent = tipo.value === 'evento';
    if (eventField) eventField.hidden = !isEvent;
    if (select) select.required = isEvent;
  }

  if (tipo) {
    tipo.addEventListener('change', syncTipo);
    syncTipo();
  }

  function updateSummary() {
    if (!summary) return;
    var ev = events.find(function (e) { return e.slug === select.value; });
    if (!ev) {
      summary.hidden = true;
      return;
    }
    var d = parse(ev.start);
    summary.hidden = false;
    summary.innerHTML =
      '<span class="summary__label">Evento selezionato</span>' +
      '<strong>' + esc(ev.title) + '</strong>' +
      '<span class="summary__meta">' + d.getDate() + ' ' + MONTHS[d.getMonth()] + ' ' + d.getFullYear() +
      (ev.allDay ? ' · tutto il giorno' : ' · ore ' + pad(d.getHours()) + ':' + pad(d.getMinutes())) +
      (ev.venue ? ' · ' + esc(ev.venue) : '') + '</span>';
  }

  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  var params = new URLSearchParams(location.search);
  var pre = params.get('evento');

  fetch('/data/eventi.json')
    .then(function (r) { return r.json(); })
    .then(function (data) {
      var today = new Date();
      today.setHours(0, 0, 0, 0);
      events = (data.events || [])
        .filter(function (e) { return parse(e.start) >= today; })
        .sort(function (a, b) { return parse(a.start) - parse(b.start); });
      if (select) {
        select.innerHTML = '<option value="">Scegli un evento…</option>' + events.map(function (e) {
          var d = parse(e.start);
          return '<option value="' + e.slug + '">' + esc(e.title) + ' — ' + d.getDate() + ' ' + MONTHS[d.getMonth()] + '</option>';
        }).join('');
      }
      if (pre && events.some(function (e) { return e.slug === pre; })) {
        if (tipo) { tipo.value = 'evento'; syncTipo(); }
        if (select) select.value = pre;
        updateSummary();
      }
    })
    .catch(function () {});

  if (select) select.addEventListener('change', updateSummary);

  function setError(name, msg) {
    var field = form.querySelector('[data-field="' + name + '"]');
    var err = form.querySelector('[data-error="' + name + '"]');
    if (field) field.classList.toggle('field--error', !!msg);
    if (err) err.textContent = msg || '';
    var input = form.querySelector('[name="' + name + '"]');
    if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
  }

  function validate() {
    var ok = true;
    var nome = form.querySelector('[name="nome"]');
    var email = form.querySelector('[name="email"]');
    var privacy = form.querySelector('[name="privacy"]');
    var msg = form.querySelector('[name="messaggio"]');

    setError('nome', '');
    setError('email', '');
    setError('privacy', '');
    setError('evento', '');
    setError('messaggio', '');

    if (!nome.value.trim() || nome.value.trim().length < 2) {
      setError('nome', 'Inserisci il tuo nome e cognome.');
      ok = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(email.value.trim())) {
      setError('email', 'Inserisci un indirizzo email valido.');
      ok = false;
    }
    if (tipo && tipo.value === 'evento' && (!select || !select.value)) {
      setError('evento', 'Seleziona l’evento a cui vuoi partecipare.');
      ok = false;
    }
    if (!privacy.checked) {
      setError('privacy', 'Per inviare la richiesta devi accettare l’informativa privacy.');
      ok = false;
    }
    if (!msg.value.trim()) {
      setError('messaggio', 'Scrivi due righe: ci aiutano a risponderti meglio.');
      ok = false;
    }

    if (!ok) {
      var firstErr = form.querySelector('.field--error input, .field--error select, .field--error textarea');
      if (firstErr) firstErr.focus();
    }
    return ok;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) return;

    var btn = form.querySelector('[type="submit"]');
    var original = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.innerHTML = 'Invio in corso…'; }
    if (statusEl) { statusEl.textContent = ''; statusEl.removeAttribute('data-state'); }

    var payload = {
      tipo: tipo ? tipo.value : 'contatto',
      evento: select ? select.value : '',
      nome: form.querySelector('[name="nome"]').value.trim(),
      email: form.querySelector('[name="email"]').value.trim(),
      telefono: form.querySelector('[name="telefono"]').value.trim(),
      sede: form.querySelector('[name="sede"]') ? form.querySelector('[name="sede"]').value : '',
      data_preferita: dateInput ? dateInput.value : '',
      partecipanti: form.querySelector('[name="partecipanti"]') ? form.querySelector('[name="partecipanti"]').value : '',
      messaggio: form.querySelector('[name="messaggio"]').value.trim(),
      privacy: form.querySelector('[name="privacy"]').checked,
      marketing: form.querySelector('[name="marketing"]') ? form.querySelector('[name="marketing"]').checked : false,
      pagina: location.pathname,
      website: form.querySelector('[name="website"]') ? form.querySelector('[name="website"]').value : '',
    };

    fetch('/api/prenotazioni', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify(payload),
    })
      .then(function (r) {
        return r.json().then(function (d) { return { ok: r.ok, data: d }; });
      })
      .then(function (res) {
        if (!res.ok || !res.data.ok) throw new Error(res.data.errore || 'Invio non riuscito.');
        showSuccess(res.data.rif, payload);
      })
      .catch(function (err) {
        if (btn) { btn.disabled = false; btn.innerHTML = original; }
        if (statusEl) {
          statusEl.setAttribute('data-state', 'error');
          statusEl.innerHTML = 'Non siamo riusciti a inviare la richiesta (' + esc(err.message) +
            '). Puoi scriverci a <a href="mailto:info@fioridiluce.org">info@fioridiluce.org</a> oppure chiamare il +39 388 172 0384.';
        }
      });
  });

  function showSuccess(rif, payload) {
    var wrap = document.querySelector('[data-form-card]');
    if (!wrap) return;
    var isEvent = payload.tipo === 'evento';
    var ev = events.find(function (e) { return e.slug === payload.evento; });
    wrap.hidden = true;
    var success = document.getElementById('prenotazione-success');
    if (!success) return;
    success.hidden = false;
    var rifEl = success.querySelector('[data-rif]');
    if (rifEl) rifEl.textContent = rif;
    var textEl = success.querySelector('[data-success-text]');
    if (textEl) {
      textEl.textContent = isEvent && ev
        ? 'La tua richiesta di partecipazione a «' + ev.title + '» è stata registrata. Ti confermeremo la disponibilità via email.'
        : 'La tua richiesta è stata registrata. Ti risponderemo il prima possibile all’indirizzo ' + payload.email + '.';
    }
    success.scrollIntoView({ behavior: 'smooth', block: 'center' });
    var h = success.querySelector('h2');
    if (h) { h.setAttribute('tabindex', '-1'); h.focus(); }
  }
})();
