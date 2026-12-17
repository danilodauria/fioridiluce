/* Fiori di Luce — musica di sottofondo: avvio, pausa e preferenza salvata */
(function () {
  'use strict';

  var bottone = document.querySelector('[data-music-toggle]');
  if (!bottone) return;

  var CHIAVE = 'fdl-musica-v1';
  var sorgente = bottone.getAttribute('data-src');
  var LIV = 0.55; /* volume: la traccia è già registrata bassa (circa -20 dBFS) */
  var audio = null;
  var timerVolume = null;
  var preferenza = null;

  try {
    preferenza = localStorage.getItem(CHIAVE);
  } catch (e) {}

  function salva(stato) {
    try {
      localStorage.setItem(CHIAVE, stato);
    } catch (e) {}
  }

  function creaAudio() {
    if (audio) return audio;
    audio = new Audio();
    audio.src = sorgente;
    audio.loop = true;
    audio.preload = 'none';
    audio.volume = 0;
    return audio;
  }

  /* Dissolvenza morbida: la musica non deve mai "comparire" di colpo. */
  function dissolvi(destinazione, durata, alTermine) {
    var a = creaAudio();
    var partenza = a.volume;
    var inizio = performance.now();
    if (timerVolume) cancelAnimationFrame(timerVolume);

    function passo(adesso) {
      var quota = Math.min(1, (adesso - inizio) / durata);
      var curva = quota < 0.5 ? 2 * quota * quota : 1 - Math.pow(-2 * quota + 2, 2) / 2;
      a.volume = partenza + (destinazione - partenza) * curva;
      if (quota < 1) {
        timerVolume = requestAnimationFrame(passo);
      } else {
        timerVolume = null;
        if (alTermine) alTermine();
      }
    }
    timerVolume = requestAnimationFrame(passo);
  }

  function mostraStato(attivo) {
    bottone.setAttribute('aria-pressed', attivo ? 'true' : 'false');
    bottone.classList.toggle('is-on', attivo);
    var etichetta = bottone.querySelector('[data-music-label]');
    if (etichetta) etichetta.textContent = attivo ? 'Musica attiva' : 'Attiva musica';
    bottone.setAttribute(
      'aria-label',
      attivo ? 'Disattiva la musica di sottofondo' : 'Attiva la musica di sottofondo'
    );
    bottone.setAttribute('title', attivo ? 'Disattiva la musica' : 'Attiva la musica');
  }

  function avvia() {
    var a = creaAudio();
    if (a.preload === 'none') a.preload = 'auto';
    var promessa = a.play();
    if (!promessa || !promessa.then) {
      mostraStato(true);
      return;
    }
    promessa
      .then(function () {
        mostraStato(true);
        dissolvi(LIV, 2200);
      })
      .catch(function () {
        /* Autoplay bloccato dal browser: si riproverà al primo gesto. */
        mostraStato(false);
      });
  }

  function ferma(memoria) {
    var a = creaAudio();
    dissolvi(0, 700, function () {
      a.pause();
      try {
        a.currentTime = 0;
      } catch (e) {}
    });
    mostraStato(false);
    if (memoria) salva('off');
  }

  function riproduci() {
    avvia();
  }

  /* Autoplay: parte se il browser lo consente, altrimenti al primo gesto
     dell'utente (un solo avvio, poi il pulsante comanda). */
  var gestoArmato = false;
  function armalo() {
    if (gestoArmato) return;
    gestoArmato = true;
    var eventi = ['pointerdown', 'touchstart', 'keydown', 'wheel'];

    function prova(evento) {
      eventi.forEach(function (nome) {
        window.removeEventListener(nome, prova, true);
      });
      gestoArmato = false;
      /* Un clic sul pulsante lo gestisce il pulsante stesso. */
      if (evento && evento.target && bottone.contains(evento.target)) return;
      if (bottone.getAttribute('aria-pressed') !== 'true') avvia();
    }

    eventi.forEach(function (nome) {
      window.addEventListener(nome, prova, true);
    });
  }

  /* "Risparmio dati": meglio non scaricare 700 KB senza un clic. */
  var risparmio = navigator.connection && navigator.connection.saveData;

  if (preferenza === 'off') {
    mostraStato(false);
  } else if (risparmio) {
    mostraStato(false);
  } else {
    mostraStato(false);
    setTimeout(function () {
      avvia();
      /* se il browser blocca l'autoplay, si riprova al primo gesto */
      setTimeout(function () {
        if (bottone.getAttribute('aria-pressed') !== 'true' && preferenza !== 'off') armalo();
      }, 400);
    }, 900);
  }

  bottone.addEventListener('click', function (evento) {
    evento.preventDefault();
    if (bottone.getAttribute('aria-pressed') === 'true') {
      ferma(true);
    } else {
      salva('on');
      riproduci();
    }
  });
})();
