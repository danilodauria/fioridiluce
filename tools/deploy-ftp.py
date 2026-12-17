#!/usr/bin/env python3
"""Ripristino d'emergenza del tema via FTP (uso temporaneo).

Cerca wp-content/themes/fioridiluce/inc/media.php sul server FTP, salva una copia
di backup del file attuale, carica la versione corretta dal repository e verifica
che il sito torni a rispondere senza l'errore critico.
"""

import io
import os
import ssl
import sys
import time
import urllib.error
import urllib.request
from ftplib import FTP, error_perm

HOST = os.environ.get("FTP_HOST", "ftp.fioridiluce.org")
USER = os.environ.get("FTP_USER", "16800458@aruba.it")
PASSWORD = os.environ.get("FTP_PASSWORD") or os.environ.get("ARUBA_FTP_PASSWORD")
LOCAL = "wp-theme/fioridiluce/inc/media.php"
REL_THEME = "wp-content/themes/fioridiluce/inc/media.php"

if not PASSWORD:
    sys.exit("ERRORE: password FTP mancante (secret ARUBA_FTP_PASSWORD).")


def join(base, name):
    return (base.rstrip("/") + "/" + name) if base != "/" else "/" + name


def exists(ftp, path):
    parent = path.rsplit("/", 1)[0] or "/"
    name = path.rsplit("/", 1)[1]
    try:
        ftp.cwd(parent)
        return name in ftp.nlst()
    except error_perm:
        return False


def find_remote(ftp):
    for base in ("/", "/public_html", "/httpdocs", "/www", "/web"):
        cand = join(base, REL_THEME)
        if exists(ftp, cand):
            return cand
    skip = {"uploads", "cache", "plugins", "wp-includes", "wp-admin", "node_modules", ".git", "backup", "backups"}
    queue = [("/", 0)]
    seen = set()
    while queue:
        path, depth = queue.pop(0)
        if path in seen or depth > 5:
            continue
        seen.add(path)
        try:
            ftp.cwd(path)
            names = ftp.nlst()
        except error_perm:
            continue
        for entry in names:
            name = entry.rstrip("/").split("/")[-1]
            if name in ("", ".", "..") or (depth > 0 and name.lower() in skip):
                continue
            child = join(path, name)
            if child.endswith("/" + REL_THEME):
                return child
            if depth < 5:
                try:
                    ftp.cwd(child)
                    ftp.cwd(path)
                    queue.append((child, depth + 1))
                except error_perm:
                    pass
    return None


def main():
    local_bytes = open(LOCAL, "rb").read()
    print(f"File locale: {LOCAL} ({len(local_bytes)} byte)")

    ftp = FTP()
    ftp.connect(HOST, 21, timeout=40)
    ftp.login(USER, PASSWORD)
    ftp.set_pasv(True)
    print("Connesso a", HOST, "come", USER)

    remote = find_remote(ftp)
    if not remote:
        ftp.quit()
        sys.exit("ERRORE: wp-content/themes/fioridiluce/inc/media.php non trovato via FTP.")
    print("File remoto:", remote)

    old = io.BytesIO()
    ftp.retrbinary("RETR " + remote, old.write)
    old_bytes = old.getvalue()
    print("media.php attuale:", len(old_bytes), "byte",
          "(quota corretta)" if b"'fdl_soglia_immagini_grandi'" in old_bytes else "(contiene ancora il bug)")

    stamp = time.strftime("%Y%m%d-%H%M%S")
    backup = remote + ".bak-" + stamp
    ftp.storbinary("STOR " + backup, io.BytesIO(old_bytes))
    print("Backup creato:", backup)

    ftp.storbinary("STOR " + remote, io.BytesIO(local_bytes))
    check = io.BytesIO()
    ftp.retrbinary("RETR " + remote, check.write)
    if check.getvalue() != local_bytes:
        ftp.quit()
        sys.exit("ERRORE: il file caricato non coincide con quello locale.")
    print("File corretto caricato e verificato sul server.")
    ftp.quit()

    ctx = ssl.create_default_context()
    errors = 0
    for path in ("/", "/wp-login.php", "/wp-json/", "/sostienici/"):
        url = f"https://www.fioridiluce.org{path}?nocache={int(time.time() * 1000)}"
        req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 (controllo deploy)"})
        try:
            with urllib.request.urlopen(req, timeout=40, context=ctx) as r:
                code = r.status
                body = r.read(60000).decode("utf-8", "ignore")
        except urllib.error.HTTPError as e:
            code = e.code
            body = e.read(60000).decode("utf-8", "ignore")
        except Exception as e:
            print(path, "ERRORE rete:", e)
            errors += 1
            continue
        critico = "Si è verificato un errore critico" in body or "critical error" in body.lower()
        print(f"HTTP {path}: {code}{' - ERRORE CRITICO' if critico else ''}")
        if critico or code >= 500 or (path in ("/", "/wp-login.php", "/wp-json/") and code != 200):
            errors += 1
        if path == "/sostienici/" and code == 404:
            print("  (normale: la pagina Sostienici viene creata alla prima apertura della Bacheca)")
    if errors:
        sys.exit(f"ERRORE: {errors} controlli HTTP non superati dopo il caricamento.")
    print("Sito ripristinato: controllo HTTP superato.")


if __name__ == "__main__":
    main()
