---
description: "Basispfad und öffentliche Adresse der Website für Sitemap, robots.txt, llms.txt, kanonische URLs, Linkvorschauen und Titel im Browser."
tags: [site_url, base_url, Sitemap, robots, llms, SEO, Adresse]
---

# Website-Adresse und Suchmaschinen

## Basispfad: base_url

`base_url` gibt den Pfad an, unter dem die Website auf dem Server liegt: `"/"` für die Domainwurzel oder etwa `"/docs/"` für ein Unterverzeichnis. Legen Sie den Wert vor dem Produktionsbuild fest. Der Generator stellt ihn allen internen Links und Dateiadressen voran. `verify-static` prüft, dass die Links innerhalb dieses Pfads bleiben.

## Öffentliche Adresse: site_url

`site_url` ist die absolute öffentliche Adresse der Website. Sie besteht aus Ursprung und `base_url`. Passt der Pfad in `site_url` nicht zu `base_url`, bricht der Build mit `SITE_URL_BASE_MISMATCH` ab.

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Dokumentation zu Docara.",
    "llms_links": [
      {"title": "KI-Manifest", "path": "ai.json", "description": "maschinenlesbarer Index der Dokumentation"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

Wenn `site_url` gesetzt ist, führt der Build zusätzlich folgende Schritte aus:

- Er schreibt `sitemap.xml`, `robots.txt`, `llms.txt` und `llms-full.txt` in das Stammverzeichnis der Website unter `base_url`.
- Er legt eine Textfassung namens `index.md` neben jeder indexierbaren Seite ab.
- Er erzeugt absolute Adressen für `canonical` und `hreflang` jeder Seite sowie für die kanonische Adresse von Weiterleitungsseiten.
- Er ergänzt strukturierte Daten von schema.org als JSON-LD: `WebSite`, `TechArticle` (auf der Startseite einer Sprache `WebPage`) mit `inLanguage`, `dateModified` und Bild sowie `BreadcrumbList`, wenn die Seite einen Navigationspfad anzeigt.
- Er setzt die Metadaten für Open Graph und Twitter Cards: `og:title`, `og:description`, `og:url`, `og:type` (`website` für die Startseite einer Sprache, sonst `article`), `og:locale` und bei Übersetzungen `og:locale:alternate`, außerdem `og:site_name`, `twitter:card`, `og:image` und `twitter:image`.

**`sitemap.xml`** enthält die absolute Adresse jeder veröffentlichten, indexierbaren Seite. `lastmod` gibt den Zeitpunkt des letzten Git-Commits an, der die Quelldatei der Seite geändert hat. Ohne Git entfällt das Datum. Übersetzte Seiten verweisen mit `xhtml:link hreflang` auf alle Sprachfassungen. Entwürfe (`draft: true`), Seiten mit `noindex: true` in den Markdown-Metadaten, Weiterleitungen und Fehlerseiten bleiben unberücksichtigt. Das betrifft `404.html` sowie Routen, deren letztes Segment ein 4xx- oder 5xx-Code ist, etwa `404/`. Auch Seiten, die im Modus `publish-current` den Originaltext anstelle einer Übersetzung zeigen, fehlen in der Sitemap.

**`robots.txt`** erlaubt das Crawlen der gesamten Website und nennt die Sitemap. Mit `discovery.ai_crawlers: "deny"` sperrt sie Crawler, die Texte für KI sammeln, etwa GPTBot, ClaudeBot, Google-Extended, PerplexityBot und CCBot. Gewöhnliche Suchmaschinen haben weiterhin Zugriff. Suchroboter lesen `robots.txt` nur an der Domainwurzel. Bei Websites in Unterverzeichnissen, etwa auf GitHub Pages, hilft die Datei also nur, wenn die Domainwurzel sie ausliefert oder auf die Sitemap verweist.

**`llms.txt`** folgt der Konvention von [llmstxt.org](https://llmstxt.org/). Auf den Namen der Website folgt die Beschreibung aus `discovery.description` oder ersatzweise von der Startseite der Hauptsprache. Danach kommen die obersten Menüabschnitte der Hauptsprache mit Links und Beschreibungen, die Startseiten anderer Sprachen und maschinenlesbare Dateien: die Einträge aus `discovery.llms_links`, `sitemap.xml` und `_docara/page-metadata.json`. Pfade in `llms_links` gelten relativ zu `base_url`. Dateien wie eine separat erzeugte `ai.json` dürfen nach dem Build hinzukommen, müssen aber beim Aufruf von `verify-static` vorhanden sein.

**`llms-full.txt`** bündelt die Texte aller indexierbaren Seiten der Hauptsprache. Jeder Text beginnt mit Titel, Beschreibung und Adresse. Interne Seitenlinks sind absolut. **`index.md`** neben der jeweiligen Seite enthält deren einzelne Textfassung. Die Seite verweist mit `<link rel="alternate" type="text/markdown">` darauf. Die Kopien entstehen nur aus Markdown-Seiten und enthalten weder Frontmatter noch `:::preserved`-Blöcke. Mehr dazu und zum Schreiben für KI unter [SEO und GEO](/de/settings/seo-and-geo/).

`branding.share_image` bestimmt das Vorschaubild für geteilte Links: eine PNG- oder JPEG-Datei im Projekt (WebP wird nicht überall dargestellt), `"auto"` oder `false`. Bei `"auto"` (Standard) zeichnet Docara je Sprache ein Bild mit 1200 × 630 Pixeln. Es zeigt Website-Titel, Beschreibung der jeweiligen Startseite (in der Standardsprache `discovery.description`) und Adresse. Dafür benötigt PHP die GD-Erweiterung mit FreeType. Ohne sie entsteht kein Bild. Das Bild unterstützt lateinische, kyrillische und griechische Schriftzeichen. Texte in anderen Schriften werden ausgelassen. Mit `false` schalten Sie das Bild aus. Abschnitte und Seiten können den Wert in `section.json` bzw. `*.page.json` überschreiben. Ohne `site_url` wird kein Vorschaubild veröffentlicht.

Ohne `site_url` entstehen diese Dateien und Tags nicht. Liefert der Inhalt bereits eine eigene `robots.txt`, `sitemap.xml`, `llms.txt` oder `llms-full.txt` im Stammverzeichnis, bricht ein Build mit gesetzter `site_url` mit `DISCOVERY_FILE_COLLISION` ab.

Bei gesetzter `site_url` prüft `verify-static` die drei Dateien: `sitemap.xml` muss ein gültiges urlset sein. Jede Adresse muss unter `site_url` liegen und zu einer gebauten, indexierbaren Seite führen. Alle solchen Seiten müssen aufgeführt sein, und jedes `hreflang` muss zur richtigen Sprachfassung führen. `robots.txt` muss dem erwarteten Text entsprechen. Alle Links aus `llms.txt` müssen unter `site_url` liegen und auf eine Datei des Builds verweisen.

Wird die Website für einen Teilpfad eines Portals gebaut, legen Sie neben `site_url` einen Abschnitt `portal` fest. Der Build schreibt dann nur `llms.txt`. Für `sitemap.xml` und `robots.txt` ist das Portal zuständig. Siehe [Für ein Portal bauen](/de/build/portal/).

In der CI lässt sich `site_url` zusammen mit `base_url` setzen. Bei GitHub Pages stammen beide Werte aus `actions/configure-pages`:

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

`BASE_PATH` steht dabei für `steps.pages.outputs.base_path`, `SITE_URL` für `steps.pages.outputs.base_url`. So wird <https://simai.github.io/docara/> gebaut.

## Titel im Browser-Tab

Der `<title>` einer Seite hat die Form „Seitentitel — Website-Name“. Sind beide identisch, wie häufig auf der Startseite, erscheint der Name nur einmal: `<title>Docara</title>`.

## Siehe auch

- [Hosting](/de/build/hosting/) – `base_url` bei verschiedenen Hostinganbietern
- [Für ein Portal bauen](/de/build/portal/)
- [Felder für Adresse und Veröffentlichung in docara.json](/de/reference/docara-json/#adresse-und-veröffentlichung)
