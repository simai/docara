---
description: "Die Dokumentation für Suchmaschinen und KI-Assistenten erschließen: automatische Build-Ausgaben, nötige Einstellungen und Prüfungen vor der Veröffentlichung."
tags: [SEO, GEO, Suche, KI, llms, Sitemap, robots, json-ld, Vorschaubild, share_image]
---

# SEO und GEO

Mit SEO finden Leser Ihre Website in Suchmaschinen. GEO (Generative Engine Optimization) hilft KI-Assistenten wie ChatGPT, Claude und Perplexity sowie Suchmaschinen mit KI-Antworten, die Dokumentation richtig zu lesen und zu zitieren. Docara übernimmt den größten Teil, sobald die Website eine öffentliche Adresse [`site_url`](/de/settings/site-address/#öffentliche-adresse-site-url) hat.

## Was Docara automatisch erzeugt

Ein Build mit `site_url` erstellt folgende Inhalte:

- **Eine Sitemap** (`sitemap.xml`) mit allen indexierbaren Seiten, ihren Übersetzungen und dem Datum der letzten Änderung (`lastmod`).
- **Eine `robots.txt`**, die das Crawlen zulässt und die Sitemap nennt.
- **Eine kanonische Adresse** und Links zu den Übersetzungen (`hreflang`) auf jeder Seite.
- **Eine Seitenbeschreibung** für Suchergebnisse und Linkvorschauen.
- **Eine Linkvorschau für soziale Netzwerke und Messenger** mit Open Graph und Twitter Card samt Titel, Beschreibung und Bild.
- **Strukturierte Daten** von schema.org als JSON-LD für die Website, den Artikel mit Sprache und Änderungsdatum sowie den Navigationspfad (Breadcrumbs).
- **Dateien für KI:**
  - `llms.txt` – ein Inhaltsverzeichnis nach der Konvention von [llmstxt.org](https://llmstxt.org/);
  - `llms-full.txt` – die vollständigen Seitentexte der Standardsprache in einer Datei;
  - eine Textkopie jeder Seite als `index.md` neben `index.html`, auf die die Seite mit `<link rel="alternate" type="text/markdown">` verweist.
- **Eine Weiterleitung von der Website-Wurzel** zur Standardsprache, mit vollständiger kanonischer Adresse und `noindex`.

Ohne `site_url` entfallen diese Ergänzungen. Der Build für die lokale Vorschau bleibt unverändert.

## Was Sie einstellen

1. **Öffentliche Adresse** – `site_url` in `docara.json`. Setzen Sie sie am besten beim Veröffentlichen in der CI. Einzelheiten unter [Website-Adresse](/de/settings/site-address/).
2. **Beschreibung jeder Seite** – `description` in den Markdown-Metadaten. Fassen Sie in einem Satz mit bis zu 160 Zeichen zusammen, was die Seite dem Leser bietet. Ohne das Feld übernimmt Docara den ersten Absatz. Eine eigens geschriebene Beschreibung passt meist besser.
3. **Vorschaubild** – `branding.share_image` ist optional. Standardmäßig zeichnet Docara für jede Sprache ein Bild mit Website-Titel, Beschreibung und Adresse. Für ein eigenes Bild empfiehlt sich PNG oder JPEG mit 1200 × 630 Pixeln. WebP wird akzeptiert, manche Netzwerke und Messenger zeigen es aber nicht an. `false` deaktiviert das Bild. Abschnitte und Seiten können den Wert in `section.json` bzw. `<page>.page.json` überschreiben. Durch die separaten Inhaltsordner kann jede Sprache ihr eigenes Bild erhalten.
4. **Website-Beschreibung für KI** – `discovery.description` enthält ein bis zwei Sätze über das Produkt. Ohne dieses Feld nutzt `llms.txt` die Beschreibung der Startseite.
5. **Zugriff durch KI-Crawler** – `discovery.ai_crawlers`:

   | Wert | Wirkung |
   |---|---|
   | `allow` (Standard) | KI-Crawler können die Website lesen, KI-Assistenten können sie zitieren. |
   | `deny` | `robots.txt` sperrt GPTBot, ClaudeBot, Google-Extended, PerplexityBot, CCBot und weitere Crawler, die Texte für KI sammeln. Gewöhnliche Suchmaschinen haben weiterhin Zugriff. |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Dokumentation zu Example: Installation, Einstellungen und API.",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## Seiten für KI verständlich schreiben

Ein KI-Assistent liest eine Seite abschnittsweise und zitiert einzelne Absätze. Darauf können Sie den Text abstimmen:

- **Eine Hauptüberschrift** und klare Zwischenüberschriften führen zur Antwort.
- **Die Antwort steht im ersten Satz des Abschnitts.** Einzelheiten folgen danach.
- **Begriffe bleiben auf allen Seiten gleich.** Erläutern Sie neue Begriffe beim ersten Auftreten und nehmen Sie sie ins Glossar auf.
- **Code und Befehle sind vollständig.** Kennzeichnen Sie die Sprache am Codeblock, damit sich das Beispiel unverändert übernehmen lässt.
- **Links auf benachbarte Seiten benennen das Ziel.** Verwenden Sie aussagekräftige Linktexte anstelle von „hier“.

Der [Qualitätsbericht](/de/authoring/documentation-quality/) prüft unter anderem fehlende und zu lange Beschreibungen, Überschriften, lange Sätze und Fachbegriffe.

## Website-Wurzel

Docara baut die Hauptadresse der Website (`https://docs.example.com/`) als Seite, die zur Standardsprache weiterleitet. Suchmaschinen verstehen diese Weiterleitung. Zuverlässiger ist jedoch eine serverseitige Weiterleitung mit dem HTTP-Status 301. Richten Sie sie ein, wenn Ihr Hosting dies erlaubt. Beispiele gibt es unter [Hosting](/de/build/hosting/#weiterleitung-von-der-website-wurzel).

## Änderungsdatum

Als Änderungsdatum verwendet Docara den Zeitpunkt des letzten Git-Commits für die Quelldatei der Seite. Es erscheint in `sitemap.xml` (`lastmod`), in den strukturierten Daten (`dateModified`) und in `_docara/page-metadata.json`.

Der CI-Build benötigt Zugriff auf den Git-Verlauf. Setzen Sie in GitHub Actions beim Schritt `actions/checkout` die Option `fetch-depth: 0`. Andernfalls erhalten alle Seiten das Datum des letzten Commits. Für Quellen außerhalb von Git entfällt das Datum, der Build läuft trotzdem durch.

## Vor der Veröffentlichung prüfen

1. Bauen Sie die Website mit `site_url` und führen Sie `verify-static` aus. Der Befehl prüft `sitemap.xml`, `robots.txt`, `llms.txt` und deren Links.
2. Führen Sie `docara qa report` aus und überarbeiten Sie die als leer oder zu lang gemeldeten Beschreibungen.
3. Öffnen Sie `llms.txt` und `llms-full.txt` im Browser. Ist auch ohne die gestaltete Seite verständlich, worum es geht?
4. Prüfen Sie die Linkvorschau in einem Messenger oder einem [Open-Graph-Prüfwerkzeug](https://www.opengraph.xyz/) und die strukturierten Daten im [Test für Rich-Suchergebnisse](https://search.google.com/test/rich-results).
5. Übermitteln Sie `sitemap.xml` an Google Search Console und Yandex Webmaster.

## Siehe auch

- [Website-Adresse und Suchmaschinen](/de/settings/site-address/) – Inhalt von `sitemap.xml`, `robots.txt` und `llms.txt`
- [Markenauftritt und Design](/de/settings/branding-and-theme/) – Logo und Vorschaubild
- [Felder in docara.json](/de/reference/docara-json/#adresse-und-veröffentlichung)
