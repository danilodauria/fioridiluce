/* Fiori di Luce — calendario eventi, filtri e scheda evento */
(function () {
  'use strict';

  var root = document.querySelector('[data-calendar]');
  if (!root) return;

  var MONTHS = ['Gennaio', 'Febbraio', 'Marzo', 'Aprile', 'Maggio', 'Giugno', 'Luglio', 'Agosto', 'Settembre', 'Ottobre', 'Novembre', 'Dicembre'];
  var MONTHS_SHORT = ['Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu', 'Lug', 'Ago', 'Set', 'Ott', 'Nov', 'Dic'];
  var WEEKDAYS = ['Lun', 'Mar', 'Mer', 'Gio', 'Ven', 'Sab', 'Dom'];

  var grid = root.querySelector('[data-cal-grid]');
  var weekdaysEl = root.querySelector('[data-cal-weekdays]');
  var titleEl = root.querySelector('[data-cal-title]');
  var prevBtn = root.querySelector('[data-cal-prev]');
  var nextBtn = root.querySelector('[data-cal-next]');
  var listEl = document.querySelector('[data-events-list]');
  var emptyEl = document.querySelector('[data-events-empty]');
  var dialog = document.getElementById('evento-dialog');
  var chipWrap = document.querySelector('[data-filters]');

  var events = [];
  var byDate = {};
  var view = new Date();
  view.setDate(1);
  var today = new Date();
  today.setHours(0, 0, 0, 0);
  var filter = 'tutte';
  var selectedDate = null;
  var lastTrigger = null;

  if (weekdaysEl) {
    weekdaysEl.innerHTML = WEEKDAYS.map(function (d) { return '<span aria-hidden="true">' + d + '</span>'; }).join('');
  }

  function parse(s) {
    // "2026-11-14 17:30:00" interpretata come ora locale
    var m = String(s).match(/(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2}))?/);
    if (!m) return new Date(NaN);
    return new Date(+m[1], +m[2] - 1, +m[3], +(m[4] || 0), +(m[5] || 0));
  }
  var pad = function (n) { return (n < 10 ? '0' : '') + n; };
  function key(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function sameDay(a, b) { return key(a) === key(b); }

  function place(ev) {
    var city = String(ev.city || '').toLowerCase();
    var venue = String(ev.venue || '').toLowerCase();
    var all = city + ' ' + venue + ' ' + String(ev.address || '').toLowerCase();
    if (/online|zoom|webinar/.test(all)) return 'online';
    if (/roma/.test(city) || /roma/.test(venue)) return 'roma';
    if (/lecce|andrano|diso|galatina|marittima|castiglione|foggia|volturino|tricase|maglie/.test(city)) return 'lecce';
    if (/lecce|andrano|diso|galatina|marittima|castiglione|foggia|volturino|tricase|maglie/.test(venue)) return 'lecce';
    if (/roma/.test(all)) return 'roma';
    return 'altre';
  }

  function matches(ev) {
    if (filter === 'tutte') return true;
    return place(ev) === filter;
  }

  function upcoming() {
    return events
      .filter(function (e) { return parse(e.start) >= today && matches(e); })
      .sort(function (a, b) { return parse(a.start) - parse(b.start); });
  }

  function renderList() {
    if (!listEl) return;
    var evs = upcoming();
    if (selectedDate) {
      evs = evs.filter(function (e) { return sameDay(parse(e.start), selectedDate); });
    }
    listEl.innerHTML = evs.map(rowHtml).join('');
    if (emptyEl) emptyEl.hidden = evs.length > 0;
    if (listEl) listEl.hidden = evs.length === 0;
    var label = document.querySelector('[data-list-label]');
    if (label) {
      label.textContent = selectedDate
        ? 'Eventi del ' + selectedDate.getDate() + ' ' + MONTHS[selectedDate.getMonth()].toLowerCase()
        : 'Prossimi eventi';
    }
  }

  function rowHtml(ev) {
    var d = parse(ev.start);
    var place_ = { roma: 'Roma', lecce: 'Lecce e provincia', online: 'Online', altre: 'Altro luogo' }[place(ev)];
    return (
      '<article class="event-row">' +
      '<div class="event-date"><span class="event-date__day">' + d.getDate() + '</span><span class="event-date__month">' + MONTHS_SHORT[d.getMonth()] + ' ' + d.getFullYear() + '</span></div>' +
      '<div><h3 class="event-row__title">' + esc(ev.title) + '</h3>' +
      '<p class="event-row__meta"><span>' + (ev.allDay ? 'Tutto il giorno' : 'ore ' + pad(d.getHours()) + ':' + pad(d.getMinutes())) + '</span>' +
      (ev.venue ? '<span>' + esc(ev.venue) + '</span>' : '') +
      '<span>' + place_ + '</span>' +
      (postiTesto(ev) ? '<span class="event-row__posti' + (ev.postiLiberi <= 0 ? ' is-full' : '') + '">' + esc(postiTesto(ev)) + '</span>' : '') +
      '</p></div>' +
      '<div class="event-row__cta"><button class="btn btn--ghost btn--sm" type="button" data-open="' + ev.slug + '">Dettagli e prenota</button></div>' +
      '</article>'
    );
  }

  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function postiTesto(ev) {
    if (!ev.capienza || ev.capienza <= 0) return '';
    return ev.postiLiberi > 0
      ? ev.postiLiberi + (ev.postiLiberi === 1 ? ' posto rimasto' : ' posti rimasti')
      : 'Posti esauriti — lista d’attesa';
  }

  function icsData(d) {
    return d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');
  }

  function icsEsc(s) {
    return String(s).replace(/\\/g, '\\\\').replace(/\r?\n/g, '\\n').replace(/,/g, '\\,').replace(/;/g, '\\;');
  }

  // Link «Aggiungi a Google Calendar» e contenuto del file .ics.
  function calendarLinks(ev) {
    var d = parse(ev.start);
    if (isNaN(d)) return null;
    var titolo = ev.title;
    var fine = ev.end ? parse(ev.end) : null;
    var allDay = !!ev.allDay;
    if (!fine || fine <= d) fine = new Date(d.getTime() + (allDay ? 86400000 : 3600000));
    var ymd = function (x) { return x.getFullYear() + pad(x.getMonth() + 1) + pad(x.getDate()); };
    var dates, dtStart, dtEnd;
    if (allDay) {
      var endDay = new Date(fine.getFullYear(), fine.getMonth(), fine.getDate());
      if (endDay <= d) endDay = new Date(d.getFullYear(), d.getMonth(), d.getDate() + 1);
      dates = ymd(d) + '/' + ymd(endDay);
      dtStart = 'DTSTART;VALUE=DATE:' + ymd(d);
      dtEnd = 'DTEND;VALUE=DATE:' + ymd(endDay);
    } else {
      dates = icsData(d) + '/' + icsData(fine);
      dtStart = 'DTSTART:' + icsData(d);
      dtEnd = 'DTEND:' + icsData(fine);
    }
    var place = [ev.venue, ev.address, ev.city].filter(Boolean).join(', ');
    var details = (ev.description || ev.excerpt || '') + (ev.url ? '\n\n' + ev.url : '');
    var google = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' + encodeURIComponent(titolo) +
      '&dates=' + encodeURIComponent(dates) +
      '&details=' + encodeURIComponent(details) +
      (place ? '&location=' + encodeURIComponent(place) : '');
    var ics = [
      'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Fiori di Luce ODV//Eventi//IT', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH',
      'BEGIN:VEVENT', 'UID:fdl-' + ev.slug + '@fioridiluce.org', 'DTSTAMP:' + icsData(new Date()),
      dtStart, dtEnd,
      'SUMMARY:' + icsEsc(titolo),
      place ? 'LOCATION:' + icsEsc(place) : '',
      details ? 'DESCRIPTION:' + icsEsc(details) : '',
      ev.url ? 'URL:' + ev.url : '',
      'END:VEVENT', 'END:VCALENDAR',
    ].filter(Boolean).join('\r\n') + '\r\n';
    return { google: google, ics: ics };
  }

  function scaricaIcs(ev) {
    var cal = calendarLinks(ev);
    if (!cal) return;
    var blob = new Blob([cal.ics], { type: 'text/calendar;charset=utf-8' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = 'evento-' + ev.slug + '.ics';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  }

  function renderCalendar() {
    if (!grid || !titleEl) return;
    var y = view.getFullYear();
    var m = view.getMonth();
    titleEl.textContent = MONTHS[m] + ' ' + y;
    var first = new Date(y, m, 1);
    var startOffset = (first.getDay() + 6) % 7; // lunedì = 0
    var daysInMonth = new Date(y, m + 1, 0).getDate();
    var prevMonthDays = new Date(y, m, 0).getDate();
    var cells = [];
    var i;

    for (i = startOffset - 1; i >= 0; i--) {
      cells.push({ d: new Date(y, m - 1, prevMonthDays - i), outside: true });
    }
    for (i = 1; i <= daysInMonth; i++) {
      cells.push({ d: new Date(y, m, i), outside: false });
    }
    while (cells.length % 7 !== 0) {
      var nd = cells.length - (startOffset + daysInMonth) + 1;
      cells.push({ d: new Date(y, m + 1, nd), outside: true });
    }

    grid.innerHTML = cells
      .map(function (c) {
        var k = key(c.d);
        var dayEvents = (byDate[k] || []).filter(matches).filter(function (e) { return parse(e.start) >= today; });
        var cls = 'calendar__day';
        if (c.outside) cls += ' is-outside';
        if (dayEvents.length) cls += ' has-event';
        if (sameDay(c.d, today)) cls += ' is-today';
        if (selectedDate && sameDay(c.d, selectedDate)) cls += ' is-selected';
        var lbl = c.d.getDate() + ' ' + MONTHS[c.d.getMonth()] + ' ' + c.d.getFullYear();
        if (dayEvents.length) {
          lbl += ' — ' + dayEvents.length + (dayEvents.length === 1 ? ' evento' : ' eventi');
          return '<button type="button" class="' + cls + '" data-day="' + k + '" aria-label="' + lbl + '"' + (selectedDate && sameDay(c.d, selectedDate) ? ' aria-pressed="true"' : ' aria-pressed="false"') + '>' + c.d.getDate() + '</button>';
        }
        if (c.outside) return '<span class="' + cls + '" aria-hidden="true"></span>';
        return '<span class="' + cls + '" aria-hidden="true">' + c.d.getDate() + '</span>';
      })
      .join('');

    var firstEventMonth = null;
    events.forEach(function (e) {
      var d = parse(e.start);
      if (d >= today) {
        var mm = d.getFullYear() * 12 + d.getMonth();
        if (firstEventMonth === null || mm < firstEventMonth) firstEventMonth = mm;
      }
    });
    var current = y * 12 + m;
    if (prevBtn) prevBtn.disabled = firstEventMonth !== null ? current <= firstEventMonth : current <= today.getFullYear() * 12 + today.getMonth();
    if (nextBtn) nextBtn.disabled = firstEventMonth === null ? true : current >= firstEventMonth + 12;
  }

  function openEvent(slug) {
    var ev = events.find(function (e) { return e.slug === slug; });
    if (!ev || !dialog) return;
    lastTrigger = document.activeElement;
    var d = parse(ev.start);
    var body = dialog.querySelector('[data-dialog-body]');
    var cal = parse(ev.start) >= today ? calendarLinks(ev) : null;
    var posti = postiTesto(ev);
    body.innerHTML =
      '<p class="eyebrow">' + d.getDate() + ' ' + MONTHS[d.getMonth()] + ' ' + d.getFullYear() + (ev.allDay ? '' : ' · ore ' + pad(d.getHours()) + ':' + pad(d.getMinutes())) + '</p>' +
      '<h2 id="evento-titolo">' + esc(ev.title) + '</h2>' +
      (ev.venue ? '<p class="dialog__place">' + esc(ev.venue) + (ev.address ? ' — ' + esc(ev.address) : '') + '</p>' : '') +
      (ev.cost ? '<p class="dialog__cost">' + esc(ev.cost) + '</p>' : '') +
      (ev.image ? '<div class="dialog__poster"><img src="' + esc(ev.image) + '" alt="" loading="lazy" decoding="async"></div>' : '') +
      '<p>' + esc(ev.description || ev.excerpt || '') + '</p>' +
      (posti ? '<p class="event-posti' + (ev.postiLiberi <= 0 ? ' is-full' : '') + '">' + esc(posti) + '</p>' : '') +
      '<div class="dialog__actions">' +
      '<a class="btn btn--primary" href="/prenota/?evento=' + encodeURIComponent(ev.slug) + '">' + (ev.capienza > 0 && ev.postiLiberi <= 0 ? 'Entra in lista d’attesa' : 'Prenota questo evento') + '</a>' +
      (cal ? '<a class="btn btn--ghost" href="' + esc(cal.google) + '" target="_blank" rel="noopener noreferrer">Google Calendar</a>' : '') +
      (cal ? '<button class="btn btn--ghost" type="button" data-ics="' + esc(ev.slug) + '">Scarica .ics</button>' : '') +
      '<button class="btn btn--ghost" type="button" data-close>Chiudi</button>' +
      '</div>';
    if (typeof dialog.showModal === 'function') dialog.showModal();
    else dialog.setAttribute('open', '');
    var titolo = dialog.querySelector('#evento-titolo');
    if (titolo) {
      titolo.setAttribute('tabindex', '-1');
      titolo.focus();
    }
  }

  function closeDialog() {
    if (!dialog) return;
    if (typeof dialog.close === 'function') dialog.close();
    else dialog.removeAttribute('open');
    if (lastTrigger && typeof lastTrigger.focus === 'function') lastTrigger.focus();
    lastTrigger = null;
  }

  function onDayClick(k) {
    if (selectedDate && key(selectedDate) === k) selectedDate = null;
    else {
      var parts = k.split('-');
      selectedDate = new Date(+parts[0], +parts[1] - 1, +parts[2]);
    }
    renderCalendar();
    renderList();
    if (listEl) listEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  function bind() {
    grid.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-day]');
      if (btn) onDayClick(btn.getAttribute('data-day'));
    });
    if (listEl) {
      listEl.addEventListener('click', function (e) {
        var b = e.target.closest('[data-open]');
        if (b) openEvent(b.getAttribute('data-open'));
      });
    }
    if (dialog) {
      dialog.addEventListener('click', function (e) {
        var icsBtn = e.target.closest('[data-ics]');
        if (icsBtn) {
          var evIcs = events.find(function (x) { return x.slug === icsBtn.getAttribute('data-ics'); });
          if (evIcs) scaricaIcs(evIcs);
          return;
        }
        if (e.target === dialog || e.target.closest('[data-close]')) closeDialog();
      });
      dialog.addEventListener('cancel', function (e) {
        e.preventDefault();
        closeDialog();
      });
    }
    if (prevBtn) prevBtn.addEventListener('click', function () { view.setMonth(view.getMonth() - 1); renderCalendar(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { view.setMonth(view.getMonth() + 1); renderCalendar(); });

    if (chipWrap) {
      chipWrap.addEventListener('click', function (e) {
        var chip = e.target.closest('[data-filter]');
        if (!chip) return;
        filter = chip.getAttribute('data-filter');
        chipWrap.querySelectorAll('[data-filter]').forEach(function (c) {
          c.setAttribute('aria-pressed', c === chip ? 'true' : 'false');
        });
        selectedDate = null;
        renderCalendar();
        renderList();
      });
    }
  }

  fetch('/data/eventi.json')
    .then(function (r) { return r.json(); })
    .then(function (data) {
      events = (data.events || []).filter(function (e) { return !isNaN(parse(e.start)); }).map(function (e) {
        e.postiLiberi = typeof e.posti_liberi === 'number' ? e.posti_liberi : -1;
        e.capienza = e.capienza || 0;
        return e;
      });
      events.forEach(function (e) {
        var k = key(parse(e.start));
        (byDate[k] = byDate[k] || []).push(e);
      });
      bind();
      // se nel mese corrente non ci sono eventi futuri, apri il mese del primo evento
      var hasThisMonth = events.some(function (e) {
        var d = parse(e.start);
        return d >= today && d.getFullYear() === view.getFullYear() && d.getMonth() === view.getMonth();
      });
      if (!hasThisMonth) {
        var first = events
          .filter(function (e) { return parse(e.start) >= today; })
          .sort(function (a, b) { return parse(a.start) - parse(b.start); })[0];
        if (first) {
          var fd = parse(first.start);
          view = new Date(fd.getFullYear(), fd.getMonth(), 1);
        }
      }
      renderCalendar();
      renderList();
    })
    .catch(function () {
      if (emptyEl) {
        emptyEl.hidden = false;
        emptyEl.innerHTML = '<strong>Calendario non disponibile</strong><p>Riprova tra poco oppure contattaci per conoscere le prossime date.</p>';
      }
    });
})();
