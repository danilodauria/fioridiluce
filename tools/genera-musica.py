#!/usr/bin/env python3
"""
Genera la musica di sottofondo del sito: un tappeto ambient "zen" originale.

Tutto è sintetizzato qui: nessun campione di terzi, quindi la traccia è nostra
e può essere distribuita con il tema (CC0 / pubblico dominio).

Il loop è perfetto: ogni componente (pad, tremolo, battimenti, campane) ha una
periodicità che divide esattamente la durata del brano, quindi la coda combacia
con l'inizio e non si sente lo stacco.

Uso:
    python3 -m venv .venv-audio && .venv-audio/bin/pip install numpy lameenc
    .venv-audio/bin/python tools/genera-musica.py
"""

import math
import os
import tempfile
import wave

import lameenc
import numpy as np

SR = 44100
DURATA = 72.0  # secondi — multiplo comodo per tutti i periodi usati
N = int(SR * DURATA)
t = np.arange(N) / SR

rng = np.random.default_rng(20261025)


def periodica(hz):
    """Frequenza resa periodica sul loop: multipli interi di 1/DURATA."""
    return round(hz * DURATA) / DURATA


def pad(freq, guadagno, battiti=9, tremolo=2, fase=None, larghezza=1.0):
    """Una voce di pad: due sinusoidi leggermente scordate (battimento lento)
    con tremolo anch'esso periodico."""
    f = periodica(freq)
    d = battiti / DURATA  # Hz di battimento (periodo = DURATA / battiti)
    ph = rng.uniform(0, 2 * math.pi) if fase is None else fase
    a = np.sin(2 * math.pi * (f - d / 2) * t + ph)
    b = np.sin(2 * math.pi * (f + d / 2) * t + ph * 0.7)
    trem = 0.72 + 0.28 * np.sin(2 * math.pi * (tremolo / DURATA) * t + ph * 1.3)
    # leggera apertura stereo per le voci alte
    pan = np.clip(larghezza, -1, 1)
    gl = guadagno * (1 - max(0.0, pan) * 0.35)
    gr = guadagno * (1 + min(0.0, pan) * 0.35)
    return (a + b) * trem * gl, (a + b) * trem * gr


def campana(t0, freq, guadagno, coda=9.0):
    """Campana tibetana: parziali inarmoniche con decadimento esponenziale."""
    out = np.zeros((2, N))
    parziali = [(1.0, 1.0, 1.00), (2.0, 0.30, 0.62), (2.76, 0.20, 0.45), (4.07, 0.10, 0.30)]
    i0 = int(t0 * SR)
    n = min(int(coda * SR), N - i0)
    if n <= 0:
        return out
    tt = np.arange(n) / SR
    for ratio, amp, vita in parziali:
        f = periodica(freq * ratio)
        env = np.exp(-tt / (coda * vita / 2.2))
        # il colpo d'attacco è morbido: 40 ms
        att = np.minimum(1.0, tt / 0.04)
        onda = np.sin(2 * math.pi * f * tt + rng.uniform(0, math.pi)) * env * att * amp
        # leggera dissimmetria tra i canali: la campana "respira"
        out[0, i0:i0 + n] += onda * guadagno
        out[1, i0:i0 + n] += onda * guadagno * 0.92
    return out


def aria(livello=0.012):
    """Fondo d'aria: rumore costruito nello spettro, quindi periodico al 100%."""
    spettro = np.zeros(N // 2 + 1, dtype=complex)
    freqs = np.fft.rfftfreq(N, 1 / SR)
    # banda 180–2200 Hz con pendenza dolce
    maschera = np.exp(-((np.log(np.maximum(freqs, 1.0)) - math.log(700.0)) ** 2) / (2 * 1.1 ** 2))
    maschera[freqs < 150] = 0
    maschera[freqs > 2600] = 0
    fase = rng.uniform(0, 2 * math.pi, spettro.shape)
    spettro = maschera * np.exp(1j * fase)
    spettro[0] = 0
    segnale = np.fft.irfft(spettro, N)
    segnale /= max(np.max(np.abs(segnale)), 1e-9)
    # modulazione lenta e periodica, così l'aria "va e viene"
    mod = 0.55 + 0.45 * np.sin(2 * math.pi * (3 / DURATA) * t)
    segnale = segnale * mod * livello
    return np.vstack([segnale, np.roll(segnale, 661)])


mix = np.zeros((2, N))

# --- tappeto armonico: Re minore aperto (quinta + ottava + nona) ---
voci = [
    (73.42, 0.150, 3, 1, 0.00),   # Re2 — fondamentale profonda
    (110.00, 0.105, 4, 2, 0.05),  # La2 — quinta
    (146.83, 0.095, 5, 2, -0.10), # Re3
    (220.00, 0.055, 6, 3, 0.25),  # La3
    (293.66, 0.042, 7, 2, -0.30), # Re4
    (329.63, 0.020, 9, 1, 0.35),  # Mi4 — nona, solo un velo
]
for freq, gain, bat, trem, pan in voci:
    l, r = pad(freq, gain, battiti=bat, tremolo=trem, larghezza=pan)
    mix[0] += l
    mix[1] += r

# --- campane lontane ---
for t0, freq, gain in [
    (6.0, 587.33, 0.075),    # Re5
    (24.0, 440.00, 0.055),   # La4
    (42.0, 587.33, 0.065),
    (58.0, 739.99, 0.045),   # Fa#5
]:
    mix += campana(t0, freq, gain)

mix += aria()

# --- rifinitura: morbidezza e livello ---
mix = np.tanh(mix * 1.25) / 1.25
mix -= mix.mean(axis=1, keepdims=True)
picco = float(np.max(np.abs(mix)))
mix *= 0.42 / picco  # livello da sottofondo: su iOS il volume non è regolabile

pcm = (np.clip(mix.T, -1, 1) * 32767).astype("<i2").tobytes()

out_dir = os.path.join(os.path.dirname(__file__), "..", "wp-theme", "fioridiluce", "assets", "audio")
out_dir = os.path.abspath(out_dir)
os.makedirs(out_dir, exist_ok=True)
mp3_path = os.path.join(out_dir, "musica-zen.mp3")

enc = lameenc.Encoder()
enc.set_bit_rate(80)
enc.set_in_sample_rate(SR)
if hasattr(enc, "set_out_sample_rate"):
    enc.set_out_sample_rate(SR)
enc.set_channels(2)
enc.set_quality(4)
data = enc.encode(pcm)
data += enc.flush()
with open(mp3_path, "wb") as fh:
    fh.write(bytes(data))

# copia WAV per ascolto/controllo in locale (fuori dal tema: non va nello zip)
wav_path = os.path.join(tempfile.gettempdir(), "musica-zen.wav")
with wave.open(wav_path, "wb") as w:
    w.setnchannels(2)
    w.setsampwidth(2)
    w.setframerate(SR)
    w.writeframes(pcm)

rms = float(np.sqrt(np.mean(mix ** 2)))
print(f"scritto {mp3_path} ({os.path.getsize(mp3_path) / 1024:.0f} KB)")
print(f"durata {N / SR:.1f}s · picco {picco:.3f} · rms {rms:.3f} ({20 * math.log10(rms):.1f} dBFS)")
