---
description: "Das Verzeichnis build_production mit nginx, Apache, GitHub Pages, Netlify oder S3 veröffentlichen. PHP, Composer und Node.js werden nur beim Build benötigt."
tags: [deployment, hosting, deploy]
---

# Webhosting

`build production` erzeugt statische Dateien. Sie können das Verzeichnis `build_production/` mit nginx, Apache, GitHub Pages, Netlify, einem S3-kompatiblen Speicher mit Websitezugriff oder einem anderen statischen Webhost ausliefern. PHP, Composer und Node.js benötigen Sie nur auf dem Rechner, der die Website erstellt.

## Vor dem Hochladen

Erstellen und prüfen Sie genau das Verzeichnis, das Sie hochladen möchten:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` prüft den statischen Build, ohne PHP-Code des Projekts auszuführen. Die Prüfung umfasst die Seiten aus dem Manifest und die vorhandenen HTML-Dateien, lokale Links und `#fragment`-Ziele, eindeutige HTML-`id`-Werte, Assets, Suchindex, aufgelöste Seitenpläne, Weiterleitungsseiten, Komponentenkatalog, eingebundene SIMAI-Framework-Dateien und Build-Protokolle. Laden Sie das Verzeichnis nur bei Exitcode 0 hoch. Einzelheiten finden Sie unter [Build prüfen](/de/build/verify/).

Laden Sie den vollständigen Inhalt von `build_production/` unverändert hoch. Die Prüfprotokolle im benachbarten `build_production.docara/` bleiben auf dem Build-Rechner. Öffnen Sie die Website für eine lokale Vorschau mit `serve production --no-build`. Über `file://` funktionieren Seitenrouten, `base_url`, Suche und Asset-Pfade nicht wie auf dem Webserver.

## Seitenrouten

Jede Seite hat ein eigenes Verzeichnis mit einer `index.html`. Der Route `/guides/install/` entspricht die Datei `guides/install/index.html`. Bei einer Anfrage an das Verzeichnis muss der Webserver die `index.html` ausliefern. Die meisten statischen Webhosts tun das standardmäßig.

nginx:

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Apache (`.htaccess` oder Konfiguration des virtuellen Hosts):

```apache
DirectoryIndex index.html
```

## Bereitstellung in einem Unterverzeichnis

Soll die Website zum Beispiel unter `https://example.com/docs/` erreichbar sein, setzen Sie vor dem Build `base_url` in der `docara.json`:

```json
{
  "base_url": "/docs/"
}
```

Docara verwendet diesen Präfix für Links, Assets und Suche. `verify-static` prüft den Build relativ zu diesem Pfad. Auch absolute Pfade innerhalb der Website erhalten den Präfix: Markdown-Links wie `[Schnellstart](/de/start/quick-start/)`, `href` in `header_navigation`, interne Vorschauadressen, Bilder wie `![Diagramm](/de/guide/scheme.png)`, `srcset` und das Videoattribut `poster`. Derselbe Inhalt funktioniert damit sowohl unter der Domainwurzel als auch in einem Unterverzeichnis. Laden Sie den Inhalt von `build_production/` in das vom Server unter `/docs/` ausgelieferte Verzeichnis. Nachträgliche Änderungen an den Links sind nicht erforderlich. Eine GitHub-Pages-Projektwebsite hat üblicherweise die Adresse `https://<owner>.github.io/<repository>/`. Setzen Sie dort `base_url` auf `"/<repository>/"`.

## Weiterleitungen

Aus jedem Eintrag in `redirects.json` wird eine HTML-Seite an der alten Adresse. Die Datei `old/route/index.html` enthält die kanonische Adresse, `noindex`, eine Meta-Weiterleitung und einen sichtbaren Link zum neuen Ziel. Dafür ist keine Serverregel erforderlich. Unterstützt der Webhost HTTP 301, können Sie zusätzlich eine serverseitige Weiterleitung einrichten. Die statischen Weiterleitungsseiten verbleiben im Build. Das Dateiformat ist unter [Weiterleitungen](/de/authoring/redirects/) beschrieben.

## Weiterleitung von der Websitewurzel

Für die Wurzel der Website (`/` unter `base_url`) erzeugt Docara eine Weiterleitung zur Hauptsprache, etwa nach `/de/`. Die Seite enthält die vollständige kanonische Adresse und `noindex`. Bei einer serverseitigen 301-Weiterleitung erfahren Suchmaschinen die Zieladresse bereits aus der HTTP-Antwort. Falls Ihr Webhost dies unterstützt, genügt eine Regel.

- **nginx:**

  ```nginx
  location = / {
      return 301 /de/;
  }
  ```

- **Apache** (`.htaccess` im Stammverzeichnis der Website):

  ```apache
  RedirectMatch 301 ^/$ /de/
  ```

- **Netlify und Cloudflare Pages** (Datei `_redirects` im Stammverzeichnis des Builds):

  ```text
  /  /de/  301
  ```

Die statische Weiterleitungsseite bleibt für die lokale Vorschau und für Hosts ohne Serverregeln im Build.

## Textfassungen der Seiten

Wenn `site_url` gesetzt ist, liegt neben jeder `index.html` eine `index.md` für KI-Assistenten. Der Server sollte sie als Text anzeigen, statt einen Download zu erzwingen. Bei nginx ist der Dateityp für `.md` standardmäßig nicht gesetzt. Ergänzen Sie ihn:

```nginx
types {
    text/markdown md;
}
```

Weitere Informationen zu Textfassungen und Dateien für KI-Assistenten finden Sie unter [SEO und GEO](/de/settings/seo-and-geo/).

## 404-Seite

Im Stammverzeichnis der Website unter `base_url` erzeugt Docara die Datei `404.html`. Sie verwendet dieselbe Kopfzeile, Navigation, Suche und Gestaltung wie die Website. Sie enthält eine Überschrift, eine kurze Erklärung, einen Link zur Startseite und einen Link zum Öffnen der Suche. Ohne JavaScript führt auch der Suchlink zur Startseite. Die Texte stammen aus der Hauptsprache (`default_locale`). Docara liefert englische und russische Standardtexte mit.

Der Server kann dieselbe Seite unter jeder fehlenden Adresse ausliefern, beispielsweise unter `/de/a/b/c/`. Links, Stylesheets, Skripte und Suchindex werden deshalb von der Websitewurzel aus unter Berücksichtigung von `base_url` adressiert. So funktionieren sie in jeder Verzeichnistiefe.

Die Seite enthält `<meta name="robots" content="noindex">` und erscheint weder in der Navigation noch in der Suche, der `sitemap.xml`, der `llms.txt` oder der `_docara/page-metadata.json`.

### Fehlerseite auf dem Webhost einrichten

Lassen Sie den Server bei unbekannten Adressen die `404.html` mit dem HTTP-Statuscode 404 ausliefern.

- **nginx:**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache** (`.htaccess` oder Konfiguration des virtuellen Hosts):

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages** liefert die `404.html` im Stammverzeichnis automatisch aus. Für Netlify gilt dasselbe.
- **S3-kompatibler Speicher:** Tragen Sie in den Einstellungen für statische Websites `404.html` als Fehlerdokument ein.

Bei einer Website im Unterverzeichnis ergänzen Sie in nginx und Apache den Pfad aus `base_url`, zum Beispiel `/docs/404.html` anstelle von `/404.html`.

### Eigene Texte verwenden

Die Schlüssel `error.not_found.*` in der `lang.json` der Hauptsprache bestimmen die Beschriftungen:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "Seite nicht gefunden",
      "message": "Vielleicht wurde die Seite verschoben. Beginnen Sie auf der Startseite oder nutzen Sie die Suche.",
      "home": "Zur Startseite",
      "search": "Dokumentation durchsuchen"
    }
  }
}
```

Um den gesamten Inhalt zu ersetzen, legen Sie im Inhaltsverzeichnis der Hauptsprache eine `404.md` an, etwa `content/de/404.md`. Sie können darin wie gewohnt Markdown, Front Matter und Komponenten verwenden. Docara veröffentlicht die Seite als `404.html` statt unter `/de/404/`, setzt `noindex` und blendet sie in Navigation und Suche aus. Navigationspfad, Inhaltsverzeichnis und Links zur vorherigen oder nächsten Seite entfallen. Fügen Sie Links zur Startseite und zur Suche selbst hinzu. Das Ziel `#docara-search` öffnet wie auf der integrierten Fehlerseite die Suche. Ohne JavaScript oder bei deaktivierter Suche führt der Link zur Startseite. Siehe [Suchfenster über einen Link öffnen](/de/settings/search/#suchfenster-über-einen-link-öffnen).

```markdown
# Seite nicht gefunden

Prüfen Sie die Adresse, öffnen Sie die [Startseite](/de/) oder
[nutzen Sie die Suche](#docara-search).
```

Geben Sie lokale Links von der Websitewurzel aus an, etwa `/de/start/`. Docara ergänzt `base_url`. Relative Links und Bildpfade rechnet Docara ebenfalls in Pfade ab der Websitewurzel um. Als Ausgangspunkt verwendet es dabei `/de/404/`.

### Fehlerseite deaktivieren

```json
{
  "not_found": {
    "enabled": false
  }
}
```

Mit dieser Einstellung wird keine `404.html` erzeugt. Eine vorhandene `404.md` wird als gewöhnliche Seite unter `/de/404/` veröffentlicht.

### Mehrere Sprachen und Portalbetrieb

Eine Website hat genau eine `404.html` in der Hauptsprache, da der Server für alle unbekannten Adressen dieselbe Datei ausliefert. Für weitere Sprachen erzeugt Docara keine separate Datei wie `/en/404.html`. Eine `content/en/404.md` bleibt eine normale Seite unter `/en/404/` und wird aus der `sitemap.xml` ausgeschlossen.

Bei einem Portal-Build verwaltet das Portal die `404.html`. Ist dort `"not_found": {"enabled": true}` gesetzt, bricht der Build mit `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` ab. Siehe [Build für ein Portal](/de/build/portal/).

## Caching

Die Website stellt gemeinsame Ressourcen einmalig unter `<base_url>_docara/` bereit. Dateien mit SHA-256 oder Revision im Pfad erhalten nach einer Änderung eine neue Adresse. Sie eignen sich deshalb für lange Cache-Laufzeiten:

- `_docara/docara-shell.<sha256>.css` – gemeinsame Stylesheets für den Seitenrahmen, durchschnittlich vier bis sechs Dateien pro Seite;
- `_docara/brand/<sha256>.*`;
- `_docara/vendor/simai-framework/runtime/<revision>/**`.

Für diese Dateien eignet sich `Cache-Control: public, max-age=31536000, immutable`. Liefern Sie HTML-Seiten und andere Dateien unter `_docara/` ohne Hash im Pfad, etwa `_docara/search-index.json` und `_docara/search.js`, ohne `immutable` aus. Nutzen Sie für sie die Wiederholungsprüfung über `ETag` oder `Last-Modified`. Einige Ressourcen werden mit Versionsparametern geladen (`?docara_v=…`, `?sf_v=…`). Ein CDN muss die Abfrageparameter daher in seinen Cache-Schlüssel aufnehmen.

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Für eine Website im Unterverzeichnis ergänzen Sie am Anfang des Ausdrucks den Präfix aus `base_url`.

## Dateien für eingebettete Beispiele

Ein isoliertes Beispiel (`preview=sandbox`) läuft in einem Frame ohne eigene Herkunft. Der Browser behandelt ihn wie eine fremde Website. Damit der Frame die Schriften und die Liste der Symbolnamen des SIMAI Framework laden kann, muss der Server für diese Dateien den Header `Access-Control-Allow-Origin: *` senden. Andernfalls fehlen die Symbole und die Schrift Inter. Auch die Symbolauswahl bleibt leer.

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Nur diese Dateien benötigen den Header. GitHub Pages sendet ihn bereits für alle Dateien.

## Hinweise zu einzelnen Anbietern

- **GitHub Pages:** Veröffentlichen Sie mit GitHub Actions, laden Sie `build_production/` mit `actions/upload-pages-artifact` als Artefakt hoch. Bei einer Veröffentlichung aus einem Branch legen Sie eine leere Datei `.nojekyll` in dessen Stammverzeichnis. Andernfalls überspringt Jekyll das mit einem Unterstrich beginnende Verzeichnis `_docara/`.
- **Netlify und ähnliche Dienste:** Setzen Sie das Veröffentlichungsverzeichnis auf `build_production`. Erfolgt der Build beim Anbieter, benötigt die Umgebung PHP ab 8.2, Composer und Node.js ab 20. Alternativ erstellen und prüfen Sie die Website in der CI und laden das fertige Verzeichnis hoch.
- **S3-kompatibler Speicher:** Aktivieren Sie statisches Webhosting mit `index.html` als Indexdokument, damit Verzeichnisadressen die Seite öffnen. Ist ein CDN vorgeschaltet, prüfen Sie, dass es auch für untergeordnete Routen die jeweilige `index.html` ausliefert.

## Nach dem Hochladen

Öffnen Sie die Startseite und eine untergeordnete Seite. Prüfen Sie Stylesheets, Suche, einen Link mit `#fragment` und eine Weiterleitungsseite. Rufen Sie unbekannte Adressen auf mehreren Verzeichnisebenen auf. Der Server muss jeweils den Statuscode 404 liefern und die gestaltete `404.html` samt Suche anzeigen. Den Ablauf mit Staging-Verzeichnis, Prüfsumme und Rückkehr zur vorherigen Version beschreibt [Veröffentlichung und Rollback](/de/build/publish/).
