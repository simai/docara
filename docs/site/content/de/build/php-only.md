---
description: "So bauen Sie eine statische Website mit Docara, verarbeiten die fertigen Seiten und prüfen, ob der Build reproduzierbar ist."
tags: [build, statische-website, reproduzierbarkeit, caching]
---

# Website bauen

Zum Bauen benötigen Sie PHP 8.2 oder neuer, Composer und Node.js 20 oder neuer. PHP liest Markdown und Einstellungen ein, Node.js führt die Composition Recipe aus und Docara schreibt die fertigen HTML-Seiten. Das Docara-Paket enthält die festgelegte Version von SIMAI Framework. Eine separate Installation des Frameworks ist daher überflüssig.

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

Falls `node` außerhalb des Suchpfads `PATH` liegt, setzen Sie `DOCARA_NODE_BINARY=/path/to/node`. Für die Website müssen Sie keine npm-Abhängigkeiten installieren.

Das erste Argument bezeichnet die Umgebung. Standardmäßig verwendet Docara `local` und schreibt das Ergebnis im Stammverzeichnis der Website in den direkten Unterordner `build_<environment>`.

Der Builder darf nur ein sicheres Zielverzeichnis namens `build` oder `build_*` leeren. Bei einem symbolischen Link, einem Pfad außerhalb des Stammverzeichnisses oder einer Überschneidung mit den Eingabedateien bricht er ab, bevor er den vorhandenen Build löscht.

Für das Hosting genügen ein Webserver und die fertigen HTML-, CSS- und JavaScript-Dateien. PHP, Composer und Node.js werden nur beim Bauen gebraucht. Für eine gewöhnliche Website ist kein eigener PHP-Code erforderlich.

## Fertige Seiten nachbearbeiten

Unter `page_transforms` können Sie Befehle angeben, die den fertigen Seiteninhalt bearbeiten, bevor Docara ihn vermisst. So können Sie etwa Code beim Bauen mit Syntaxhervorhebung versehen. Jeder Befehl läuft im Projektstamm, erhält als letztes Argument das Ausgabeverzeichnis und ändert die Seiten direkt dort.

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

Docara führt die Befehle in der angegebenen Reihenfolge aus, nachdem es die Seiten geschrieben hat und bevor es den Leistungsbericht und die Build-Nachweise erstellt. Dadurch prüft `verify-static` genau die zur Veröffentlichung bestimmten Seiten. Ein Exitcode ungleich null bricht den Build mit `PORTABLE_PAGE_TRANSFORM_FAILED` ab. Ändern Sie eine Seite anschließend von Hand, schlägt die Prüfung weiterhin fehl.

## Inhalt des Ausgabeverzeichnisses

Die Ausgabe enthält die HTML-Seiten, Kopien der Inhaltsdateien und die benötigten Framework-Ressourcen. In einem benachbarten Verzeichnis legt Docara die Build-Nachweise ab. Sie beschreiben den Build und bleiben beim Hochladen außerhalb der Website.

```text
build_production/                  vollständig veröffentlichen
  index.html
  404.html                         Fehlerseite für unbekannte Adressen
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css   gemeinsame CSS-Dateien für die Erstanzeige
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/           Build-Nachweise, nur für den lokalen Gebrauch
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

Sie können `build_production/` direkt auf den Webhost kopieren. Die internen Build-Dateien liegen separat. Die Nachweise aus `build_production.docara/` verwenden `verify-static`, der Build einer einzelnen Seite mit `build --page`, `preview` und `inspect`. Docara 3.0.0 legte sie noch unter `.docara/` innerhalb der Ausgabe ab. Solche Builds lassen sich weiterhin prüfen. Beim nächsten Build wandern die Nachweise nach außen.

Unter `_docara/vendor/` erscheinen nur Ressourcen, die der Build benötigt. Mermaid wird mitgeliefert, wenn mindestens eine Seite ein Diagramm enthält, und KaTeX samt Schriften, wenn eine Formel vorkommt. Die Symbolfamilien Rounded und Sharp kommen hinzu, wenn das Markup, ein Beispielskript oder eigenes CSS sie anfordert. Das vollständige Framework-Stylesheet `utility.full.css` erscheint, wenn eine Seite darauf verweist. Jede Bibliothek bringt ihre Lizenz mit. Die Symbolteilmenge, der Outlined-Katalog und die vollständige Outlined-Schrift werden immer mitgeliefert, da Smart-Komponenten erst im Browser Symbole außerhalb der Teilmenge auswählen können. `verify-static` leitet die Auswahl erneut aus den Seiten ab und meldet `@vendor-asset-selection`, wenn eine erforderliche Datei fehlt oder von der Paketdatei abweicht.

Der Symbolkatalog unter `_docara/vendor/docara/icon-catalog/` enthält statische Varianten aller Material Symbols für jede Kombination aus Familie (`outlined`, `rounded`, `sharp`), Strichstärke (`light`, `regular`, `medium`) und Füllung. Jede Variante ist etwa 0,3 MB groß. Der Browser lädt nur die Varianten für die angezeigten Symbole. Für eine gewöhnliche Seite reicht die Outlined-Teilmenge. Bei Rounded, Sharp, einer anderen unterstützten Strichstärke oder Füllung lädt der Browser je Kombination eine Variante. Die vollständige Schrift einer Familie (3,5 bis 5,3 MB) braucht er erst für andere Strichstärken wie `bold`, einen abweichenden `grade` oder eine andere optische Größe.

Ein gewöhnlicher statischer Webserver kann das HTML ausliefern. Setzen Sie `base_url` auf das tatsächliche Pfadpräfix, also auf `/` für die Domainwurzel oder auf einen sicheren Unterpfad wie `/project/docs/`.

Die Suchdateien entstehen, sobald für mindestens eine Seite `search.enabled: true` gilt. Docara erzeugt den Index vor dem Leeren des Zielverzeichnisses und validiert ihn anhand des JSON-Schemas. Er enthält für veröffentlichte Seiten die URL, die Sprachkennung, den Titel, die Beschreibung, den Navigationspfad und den sichtbaren Text. Der Browser lädt ihn bei Bedarf. Index und Suchskript verwenden unabhängige SHA-256-Werte als Versionsparameter in der URL.

Bei der Prüfung liest Docara `base_url` aus `resolved-page-plans.json`. Vor der Dateisuche im Build-Verzeichnis entfernt es ein exakt passendes Bereitstellungspräfix. Einen nur ähnlich lautenden oder fremden absoluten Pfad weist es zurück.

Die Prüfung verlangt das genaue Manifest-Schema, eine nicht leere Seitenliste und eine vollständige Übereinstimmung der `output`-Einträge und Weiterleitungsnachweise mit den HTML-Dateien. Fehlende, doppelte oder zusätzliche Ausgaben sowie symbolische und harte Links führen zu einem Fehler. Das HTML-Element `<base>` ist unzulässig, damit Prüfer und Browser relative Pfade in den in Anführungszeichen gesetzten Attributen `href` und `src` gleich auflösen.

`404.html` zeigt die Meldung „Seite nicht gefunden“ im Layout der Website. In `resolved-page-plans.json` ist sie mit `"not_found": true` gekennzeichnet. Alle Pfade auf der Seite beginnen an der Websitewurzel. Der Suchindex, `sitemap.xml`, `llms.txt` und `_docara/page-metadata.json` enthalten sie nicht. Wie Sie die Seite einrichten und auf dem Server zuweisen, steht unter [404-Seite](/de/build/hosting/#404-seite).

Ist `redirects_file` gesetzt und nicht leer, hält `redirects.json` den SHA-256-Wert der Quelle, Sprachkennung, Dokumentationsversion und `base_url` sowie Quell-URL, Ziel-URL und Ausgabepfad jeder Weiterleitung fest. Das HTML der Weiterleitung enthält einen kanonischen Link, `noindex`, eine Meta-Refresh-Anweisung und einen sichtbaren Link. Alle Zielangaben führen zur selben internen Seite.

Lokale Links mit `#fragment` prüft Docara anhand der tatsächlichen HTML-IDs, sowohl in Unicode-Schreibweise als auch in Prozentkodierung.

| Meldung | Ursache |
| --- | --- |
| `@duplicate-html-id` | Dieselbe `id` kommt auf einer Seite mehrfach vor. |
| `@missing-fragment` | Ein lokaler Link verweist auf einen fehlenden Anker. |
| `@unsafe-fragment-encoding` | Das Fragment enthält eine fehlerhafte Prozentkodierung oder ungültiges UTF-8. |

Jede dieser Meldungen lässt die Prüfung scheitern.

Der aktuelle Lock legt fest, welche Dateien von SIMAI Framework Docara lokal mitliefert. Dazu gehören Core, verwendete Utilities, benötigte Webpack- und Sprach-Chunks, Inter, Material Symbols und die zugelassenen Smart-Ressourcen. Die Website benötigt zur Laufzeit kein CDN.

Vor der ersten Anzeige analysiert der gemeinsame Asset Planner von SIMAI Framework das fertige HTML. Er verwendet dieselben Regeln aus `distr/rule/rule.json` wie der dynamische Loader, löst Abhängigkeiten auf und bindet die benötigten Stylesheets der Seite einschließlich der Layoutregeln von Docara in der richtigen Kaskadenreihenfolge ein.

Docara veröffentlicht diese Stylesheets als gemeinsame Dateien mit inhaltsabhängigen Namen wie `docara-shell.<sha256>.css`. Sobald alle Seiten gebaut sind, gruppiert es die CSS-Quelldateien nach ihrer Verwendung. Der allen Seiten gemeinsame Teil kommt in eine Datei, häufige Komponentenkombinationen erhalten eigene Dateien und seltene Kombinationen kleine separate Dateien. Jede Seite lädt nur die benötigten Stylesheets, im Schnitt vier bis sechs statt etwa fünfzig. Der Browser kann sie über Seitenwechsel hinweg zwischenspeichern. Die Gesamtgröße ist auf das Doppelte der Gesamtgröße aller unterschiedlichen CSS-Quelldateien der Website begrenzt.

Die Kaskade bleibt dabei erhalten. Jede Datei enthält die unveränderten Bytes ihrer CSS-Quellen hintereinander. Zwei Quellen dürfen nur dann die Plätze tauschen, wenn das keine Deklaration beeinflussen kann. Sie dürfen innerhalb derselben Kaskadenebene keine gemeinsame Eigenschaft und keine gleichnamigen Regeln wie `@keyframes`, `@property` oder `@font-face` enthalten. Kurzschreibweisen, logische und physische Eigenschaften sowie herstellerspezifische Aliasse behandelt die Analyse dabei als dieselbe Eigenschaft. Die Reihenfolge der Ebenen legt das zuvor eingebundene Framework-Stylesheet `core.css` fest. Konstrukte, die die Analyse nicht kennt, behalten ihre Position.

Die benötigten JavaScript-Module werden in Abhängigkeitsreihenfolge vor Core eingebunden. `window.SF_PRELOADED` führt nur tatsächlich veröffentlichte Ressourcen auf. Der Loader lädt sie nach der ersten Anzeige kein zweites Mal und kümmert sich anschließend um später hinzugefügte Inhalte.

Docara nutzt diesen gemeinsamen Mechanismus beim Bauen als erster Verbraucher. Es pflegt dafür keine separate Liste von Framework-Komponenten. Projekte ohne Produktionsplanung verwenden weiterhin den dynamischen Ansatz mit `sfPath`, `sfSmartPath`, `core.css` und `core.js`. Falls eine Ressource bereits für die Erstanzeige erforderlich, im fertigen HTML aber nicht erkennbar ist, können Sie sie ausdrücklich mit dem optionalen Attribut `data-sf-require` angeben.

Zu den früh geladenen Ressourcen gehören auch die benötigten Teilmengen von Inter und Material Symbols. Für einen gewöhnlichen Markdown-Codeblock rendert der Server bereits die Sprachbezeichnung. Sie nimmt denselben Platz ein wie die spätere interaktive Kopierleiste. Der Seiteninhalt ist sofort sichtbar, und die spätere Registrierung der Komponenten verändert weder die Größe des Layouts noch die der Codeblöcke.

Während Inter lädt, verwendet das Framework eine lokale Ersatzschrift mit passenden Schriftmetriken. Text und Bedienelemente behalten so ihre natürlichen Maße. Beim Schriftwechsel springen Kopfzeile, Menü und Spalten nicht. Das funktioniert ohne feste Kopfzeilenhöhe, Ausblenden der Seite oder projektspezifischen Cache.

`resolved-page-plans.json` enthält für jede HTML-Ausgabedatei einen eigenen Nachweis der Framework-Ressourcen. Er erfasst die Eingabedateien mit SHA-256, die JavaScript-Reihenfolge, die vorgeladenen Module, den Hash des HTML-Inhalts sowie die öffentlichen Namen der erzeugten CSS-Dateien in Ladereihenfolge. `verify-static` berechnet jeden Plan aus dem endgültigen HTML erneut. Unzutreffende Preload-Einträge, geändertes CSS, fehlende Ressourcen, veraltete Nachweise und abweichende Ladereihenfolgen führen zu einem Fehler. Im Produktionsmodus mit exakter Ressourcenauswahl wird `utility.full.css` nicht veröffentlicht.

Für statisches Hosting empfehlen sich unterschiedliche Cache-Regeln:

- Dateien mit SHA-256 im Namen erhalten `Cache-Control: public, max-age=31536000, immutable`.
- HTML wird ohne `immutable` ausgeliefert. Der Browser prüft die Aktualität über `ETag` oder `Last-Modified`.

Welche Upstream-Komponenten unterstützt werden, bestimmen weiterhin das Manifest, die Richtlinie des Anbieters und der genaue Lock.

Eine öffentliche Freigabe für Produktion oder Veröffentlichung setzt eine separate Abnahme des konkreten Artefakts und der Verteilungsbedingungen voraus.

### Angaben zum Build

Der Build-Nachweis `build_production.docara/resolved-page-plans.json` hält die wirksamen Einstellungen jeder Seite und die Herkunft der Werte fest. In `_docara/component-catalog.json` finden Sie die in diesem Build verfügbaren Komponenten.

## Reproduzierbarkeit

Mit denselben Markdown- und JSON-Dateien, demselben Framework-Lock und derselben Generatorversion sollte ein erneuter Build eine bytegenau identische Ausgabe erzeugen.

Docara schreibt weder das aktuelle Datum noch absolute lokale Pfade in die portable Ausgabe. Für `_docara/page-metadata.json` verwendet es, sofern verfügbar, die Git-Historie der jeweiligen Quelldatei. In einem Composer-Distributionspaket ohne `.git` haben `updated_at`, `revision` und `author` den Wert `null`. Der Zeitpunkt des Entpackens oder einer Dateiänderung gelangt nicht in die öffentliche Ausgabe. Für jede Seite enthält `build_production.docara/resolved-page-plans.json` folgende Angaben:

- die endgültige Konfiguration,
- die geordnete Liste der Eingabedateien mit SHA-256,
- die Herkunft jedes Werts,
- den kanonischen Hash des Plans,
- die normalisierten Komponentenaufrufe,
- den genauen Ressourcenplan,
- den Ausgabepfad und die öffentliche URL.

Bauen Sie die Website zum Vergleich zweimal in leere Verzeichnisse und vergleichen Sie die Hashwerte der Verzeichnisbäume. Änderungen an einer Eingabe oder am Lock sollten sich im zugehörigen Plan nachvollziehen lassen.

Bei aktivierter Suche berechnet Docara `content_sha256` in `_docara/search-index.json` aus den kanonischen Dokumenten. Der Versionsparameter für `_docara/search.js` ergibt sich aus den exakten Bytes des Suchskripts. Änderungen am Inhalt und am Suchcode machen die zugehörigen Cache-Einträge daher unabhängig voneinander ungültig und bleiben reproduzierbar.

Das CSS des dauerhaften Seitenlayouts entsteht aus den festgelegten Framework-Ressourcen und `declarative-shell.css`. Der Name jeder gemeinsamen Datei `docara-shell.<sha256>.css` ergibt sich aus ihren Bytes. Die Gruppierung hängt ausschließlich davon ab, welche CSS-Dateien die einzelnen Seiten verwenden. Identische Builds erzeugen dieselben Dateien. Der Framework-Nachweis für das Layout verzeichnet je Seite die CSS-Quellen, die eingebundenen Dateien in Ladereihenfolge, die vorgeladenen Module und den Hash jeder Datei. Ändert sich der Inhalt, erhält die Datei einen neuen Namen. Ein Build einer einzelnen Seite mit `build --page` lässt andere Seiten unberührt, verwendet die bereits veröffentlichten Dateien und ergänzt neue nur für die geänderte Kombination. Ein vollständiger Build gruppiert die Dateien für die gesamte Website neu.

Wenn Weiterleitungen eingerichtet sind, hält `redirects.json` entsprechend die kanonischen Datensätze, den SHA-256-Wert der kanonisch normalisierten Quelle, die Sprachkennung, die Dokumentationsversion und `base_url` fest. Formatierung und Reihenfolge der Einträge in der JSON-Eingabe haben keinen Einfluss auf das Ergebnis.

## Siehe auch

- [Build prüfen](/de/build/verify/) erläutert, was `verify-static` prüft.
- [Webhosting](/de/build/hosting/)
- [Lokale Vorschau](/de/build/local-preview/)
