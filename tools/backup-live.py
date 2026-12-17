#!/usr/bin/env python3
"""
Copia di sicurezza del sito pubblico fioridiluce.org.

Salva testi (HTML), dati strutturati (REST) e immagini, così i contenuti
restano recuperabili. NON è un backup del database WordPress: per quello
serve un export da Aruba o un plugin di backup.
"""

import json
import os
import re
import sys
import urllib.parse
import urllib.request

BASE = "https://www.fioridiluce.org"
UA = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124 Safari/537.36"
ROOT = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "backup", "sito-pubblico")
HTML_DIR = os.path.join(ROOT, "html")
DATA_DIR = os.path.join(ROOT, "dati")
MEDIA_DIR = os.path.join(ROOT, "immagini")

for d in (HTML_DIR, DATA_DIR, MEDIA_DIR):
    os.makedirs(d, exist_ok=True)


def get(url, timeout=30):
    req = urllib.request.Request(url, headers={"User-Agent": UA, "Accept-Language": "it-IT,it"})
    with urllib.request.urlopen(req, timeout=timeout) as r:
        return r.read(), r.headers.get("Content-Type", "")


def save_json(name, url):
    try:
        raw, _ = get(url)
        data = json.loads(raw.decode("utf-8", "replace"))
        with open(os.path.join(DATA_DIR, name), "w", encoding="utf-8") as f:
            json.dump(data, f, ensure_ascii=False, indent=1)
        return data
    except Exception as e:  # noqa: BLE001
        print(f"  ! {name}: {e}")
        return None


def slug_from_url(url):
    path = urllib.parse.urlparse(url).path.strip("/")
    return re.sub(r"[^a-zA-Z0-9._-]+", "-", path) or "home"


def main():
    report = {"pagine": [], "immagini": [], "errori": []}

    print("1/3 dati strutturati")
    save_json("pagine.json", f"{BASE}/wp-json/wp/v2/pages?per_page=100&_fields=id,slug,link,title,content,status")
    save_json("articoli.json", f"{BASE}/wp-json/wp/v2/posts?per_page=100")
    eventi = save_json(
        "eventi.json",
        f"{BASE}/wp-json/tribe/events/v1/events?per_page=100&start_date=2016-01-01",
    )

    urls = [f"{BASE}/", f"{BASE}/eventi/", f"{BASE}/privacy-policy/"]
    if eventi and isinstance(eventi, dict):
        for e in eventi.get("events", []):
            if e.get("url"):
                urls.append(e["url"])

    seen = set()
    urls = [u for u in urls if not (u in seen or seen.add(u))]

    print(f"2/3 pagine ({len(urls)})")
    immagini = set()
    for url in urls:
        nome = slug_from_url(url) + ".html"
        try:
            raw, ctype = get(url)
            testo = raw.decode("utf-8", "replace")
            with open(os.path.join(HTML_DIR, nome), "w", encoding="utf-8") as f:
                f.write(testo)
            report["pagine"].append({"url": url, "file": nome, "byte": len(raw)})
            print(f"  ok {nome} {len(raw)}B")
            for m in re.finditer(r'(?:src|href)="([^"]+)"', testo):
                u = urllib.parse.urljoin(url, m.group(1))
                p = urllib.parse.urlparse(u)
                if p.netloc != "www.fioridiluce.org":
                    continue
                if p.path.startswith("/wp-content/uploads/") and re.search(r"\.(jpe?g|png|webp|gif|svg|pdf)$", p.path, re.I):
                    immagini.add(p.path)
        except Exception as e:  # noqa: BLE001
            print(f"  ! {url}: {e}")
            report["errori"].append({"url": url, "errore": str(e)})

    print(f"3/3 immagini ({len(immagini)})")
    for path in sorted(immagini):
        dest = os.path.join(MEDIA_DIR, path.lstrip("/"))
        os.makedirs(os.path.dirname(dest), exist_ok=True)
        try:
            raw, _ = get(BASE + path, timeout=40)
            with open(dest, "wb") as f:
                f.write(raw)
            report["immagini"].append({"file": path, "byte": len(raw)})
        except Exception as e:  # noqa: BLE001
            print(f"  ! {path}: {e}")
            report["errori"].append({"url": path, "errore": str(e)})

    with open(os.path.join(ROOT, "report.json"), "w", encoding="utf-8") as f:
        json.dump(report, f, ensure_ascii=False, indent=1)

    tot_img = sum(i["byte"] for i in report["immagini"])
    print(f"\npagine: {len(report['pagine'])}, immagini: {len(report['immagini'])} ({tot_img/1024:.0f} KB), errori: {len(report['errori'])}")


if __name__ == "__main__":
    sys.exit(main())
