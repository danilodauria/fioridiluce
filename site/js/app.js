/* Fiori di Luce — script globale: menu, header, animazioni, contatore, consenso cookie */
(function () {
  'use strict';

  document.documentElement.classList.add('js');

  /* ---------- Menu mobile ---------- */
  var header = document.getElementById('site-header');
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('menu-principale');

  function closeMenu(restoreFocus) {
    if (!nav || !toggle) return;
    var wasOpen = nav.classList.contains('is-open');
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Apri il menu');
    document.body.style.removeProperty('overflow');
    if (restoreFocus && wasOpen) toggle.focus();
  }

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') === 'true';
      if (open) {
        closeMenu();
      } else {
        nav.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Chiudi il menu');
        document.body.style.overflow = 'hidden';
        var first = nav.querySelector('a');
        if (first) first.focus();
      }
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) closeMenu(true);
    });
  }

  /* ---------- Header sticky ---------- */
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 6);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Animazioni leggere ---------- */
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduce && reveals.length) {
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '0px 0px -8% 0px', threshold: 0.05 }
    );
    reveals.forEach(function (el) {
      io.observe(el);
    });
  } else {
    reveals.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }
  // rete di sicurezza: nessun contenuto deve restare nascosto
  setTimeout(function () {
    document.querySelectorAll('.reveal:not(.is-visible)').forEach(function (el) {
      el.classList.add('is-visible');
    });
  }, 4000);

  /* ---------- Numeri che si animano ---------- */
  var counters = document.querySelectorAll('[data-count]');
  function runCounter(el) {
    var target = parseInt(el.getAttribute('data-count'), 10);
    if (isNaN(target)) return;
    if (reduce) {
      el.textContent = target.toLocaleString('it-IT');
      return;
    }
    var start = performance.now();
    var dur = 1400;
    function tick(now) {
      var p = Math.min((now - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased).toLocaleString('it-IT');
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
  if (counters.length && 'IntersectionObserver' in window) {
    var io2 = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            io2.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.4 }
    );
    counters.forEach(function (el) {
      io2.observe(el);
    });
  }

  /* ---------- Anno nel footer ---------- */
  document.querySelectorAll('[data-year]').forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });

  /* ---------- Contatore visite (anonimo, senza cookie) ---------- */
  var counter = document.querySelector('[data-counter]');
  if (counter) {
    var totalEl = counter.querySelector('[data-counter-total]');
    var todayEl = counter.querySelector('[data-counter-today]');
    function show(total, today) {
      if (totalEl) totalEl.textContent = Number(total).toLocaleString('it-IT');
      if (todayEl) todayEl.textContent = Number(today).toLocaleString('it-IT');
      counter.hidden = false;
    }
    var counted = false;
    try {
      counted = sessionStorage.getItem('fdl_visita') === '1';
    } catch (e) {}
    fetch('/api/visite' + (counted ? '?conta=0' : ''), { headers: { Accept: 'application/json' } })
      .then(function (r) {
        if (!r.ok) throw new Error('http');
        return r.json();
      })
      .then(function (d) {
        show(d.total, d.oggi);
        if (!counted) {
          try { sessionStorage.setItem('fdl_visita', '1'); } catch (e) {}
        }
      })
      .catch(function () {
        /* API non disponibile: il contatore resta nascosto */
      });
  }

  /* ---------- Consenso cookie ---------- */
  var KEY = 'fdl-consenso-v1';
  var banner = document.getElementById('cookie-banner');
  var stored = null;
  try {
    stored = JSON.parse(localStorage.getItem(KEY) || 'null');
  } catch (e) {}

  /* ---------- Statistiche (Google Analytics 4, solo dopo il consenso) ---------- */
  var gaId = (window.FDL && window.FDL.ga4) || (document.querySelector('meta[name="fdl-ga4"]') || {}).content || '';
  gaId = String(gaId).trim();
  var gaValido = /^G-[A-Z0-9]{4,20}$/.test(gaId);

  function applyAnalytics(on) {
    if (!gaValido) return;
    window['ga-disable-' + gaId] = !on;
    if (!on) {
      if (typeof window.gtag === 'function') window.gtag('consent', 'update', { analytics_storage: 'denied' });
      return;
    }
    if (!window.__fdlGaCaricato) {
      window.__fdlGaCaricato = true;
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { window.dataLayer.push(arguments); };
      window.gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied',
      });
      window.gtag('js', new Date());
      window.gtag('config', gaId, { anonymize_ip: true });
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(gaId);
      document.head.appendChild(s);
    }
    window.gtag('consent', 'update', { analytics_storage: 'granted' });
  }

  function applyConsent(state) {
    window.fdlConsent = state;
    document.documentElement.setAttribute('data-consenso', state ? 'dato' : 'assente');
    /* Si caricano SOLO le risorse facoltative acconsentite. */
    applyAnalytics(!!(state && state.analytics));
  }

  function saveConsent(state) {
    try {
      localStorage.setItem(KEY, JSON.stringify(state));
    } catch (e) {}
    applyConsent(state);
    if (banner) banner.classList.remove('is-open');
  }

  applyConsent(stored);

  if (banner) {
    var analyticsInput = banner.querySelector('input[name="analytics"]');
    function openBanner(prefs) {
      banner.classList.toggle('is-prefs', !!prefs);
      banner.classList.add('is-open');
      if (prefs) banner.querySelector('.cookie-banner__panel')?.focus();
      else banner.querySelector('[data-accept]')?.focus();
    }

    if (!stored) {
      setTimeout(function () { openBanner(false); }, 700);
    }

    banner.addEventListener('click', function (e) {
      var t = e.target;
      if (t.closest('[data-accept]')) {
        saveConsent({ necessary: true, analytics: true, marketing: true, ts: Date.now(), v: 1 });
      } else if (t.closest('[data-reject]')) {
        saveConsent({ necessary: true, analytics: false, marketing: false, ts: Date.now(), v: 1 });
      } else if (t.closest('[data-prefs]')) {
        banner.classList.toggle('is-prefs');
        if (banner.classList.contains('is-prefs')) {
          if (analyticsInput) analyticsInput.checked = !!(stored && stored.analytics);
          banner.querySelector('.cookie-banner__panel')?.focus();
        }
      } else if (t.closest('[data-close-banner]')) {
        saveConsent({ necessary: true, analytics: false, marketing: false, ts: Date.now(), v: 1 });
      } else if (t.closest('[data-save]')) {
        saveConsent({
          necessary: true,
          analytics: !!(analyticsInput && analyticsInput.checked),
          marketing: false,
          ts: Date.now(),
          v: 1,
        });
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && banner.classList.contains('is-open')) {
        saveConsent({ necessary: true, analytics: false, marketing: false, ts: Date.now(), v: 1 });
      }
    });

    document.querySelectorAll('[data-cookie-settings]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        openBanner(true);
      });
    });
  }
})();
