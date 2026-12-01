---
description: "Mit verify-static prüfen Sie die statischen Dateien einer erstellten Website. Der Befehl meldet Abweichungen, ohne PHP-Code des Projekts auszuführen oder Dateien zu verändern."
---

# Build prüfen

`verify-static` liest die statischen Dateien eines bereits erstellten portablen Builds und prüft sie auf Übereinstimmung mit den Build-Vorgaben. Der Befehl führt keine PHP-Konfiguration des Projekts aus. Bei einer Abweichung schlägt die Prüfung fehl und meldet die verletzte Vorgabe. Die Dateien bleiben unverändert.

## Verzeichnis angeben

```bash
php vendor/bin/docara verify-static build_production
```

## Standardverzeichnis

```bash
php vendor/bin/docara verify-static
```

Ohne Argument prüft der Befehl `build_production`.

## Build-Protokolle

Docara liest die Prüfprotokolle aus dem benachbarten Verzeichnis `build_production.docara/`. Bei Builds aus Docara 3.0.0 berücksichtigt es auch den früheren Speicherort `.docara/` innerhalb des Ausgabeverzeichnisses. Haben Sie die Ausgabe bereits ohne Protokolle auf den Webhost kopiert, geben Sie das Protokollverzeichnis ausdrücklich an:

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

Liegen die Protokolle außerhalb des Builds und enthält das zu prüfende Verzeichnis trotzdem eine `.docara/`, meldet die Prüfung `@build-receipts-in-output`. Interne Build-Dateien gehören nicht in das veröffentlichte Verzeichnis.

## Umfang der Prüfung

Geprüft werden:

- die Manifestdatei `resolved-page-plans.json` aus den Build-Protokollen,
- die Übereinstimmung der deklarierten Seiten mit den tatsächlich erzeugten Dateien,
- lokale Routen, Links und Sprungziele,
- doppelte HTML-IDs und die Kodierung der URL-Fragmente,
- veröffentlichte Inhaltsdateien und Medien,
- der Suchindex und die festgelegte Version des Suchskripts,
- das Weiterleitungsprotokoll, die statischen Weiterleitungsseiten und ihre Ziele,
- der wirksame Komponentenkatalog und die Markdown-Quelldateien der Komponentenseiten,
- die übernommenen SIMAI-Framework-Assets und die gemeinsamen Dateien `docara-shell.<sha256>.css`. Jede Datei muss bytegenau aus ihren Quellstylesheets bestehen. Die Seite muss die im Protokoll angegebenen Dateien in der vorgesehenen Reihenfolge laden. Die Quellstylesheets müssen genau dem Bedarf der Seite entsprechen und die Reihenfolge der CSS-Kaskade beibehalten,
- die Vollständigkeit des vom Manifest erfassten Bestands, einschließlich fehlender oder unerwarteter Dateien.

Ein Exitcode von 0 bestätigt die innere Konsistenz des geprüften Verzeichnisses. Über das Deployment in der Produktion und die öffentliche Freigabe wird gesondert entschieden.

## Empfohlener Ablauf

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Öffnen Sie `http://127.0.0.1:8000` und prüfen Sie Startseite, eine untergeordnete Seite, Suche und einen Link mit Sprungziel. Beenden Sie die Vorschau mit `Ctrl+C`.

Mit `--no-build` sehen Sie genau das Verzeichnis, das die Prüfung zuvor bestanden hat. Öffnen Sie die Vorschau über HTTP. Bei einem Aufruf über `file://` werden Links und Ressourcen anders aufgelöst als auf dem Webhost.

## Wenn die Prüfung fehlschlägt

1. Halten Sie die Veröffentlichung an.
2. Suchen Sie in der Ausgabe nach der ersten Diagnosekennung oder Dateiangabe.
3. Korrigieren Sie die Markdown- oder JSON-Quelldatei oder die zuständige Eingabedatei der Laufzeitumgebung.
4. Lassen Sie das generierte Verzeichnis `build_production` unverändert.
5. Wiederholen Sie Build und Prüfung in derselben Reihenfolge.

Häufige Kennungen für fehlerhafte Links und Sprungziele:

- `@missing-fragment`
- `@duplicate-html-id`
- `@unsafe-fragment-encoding`

Unter [Fehler bei der Build-Prüfung](/de/reference/errors/verify-static/) finden Sie die Kennungen mit Ursachen und Abhilfen. Weitere Build-Fehler sind in der [Fehlerreferenz](/de/reference/errors/) beschrieben. Ist die Ursache unklar, halten Sie den Befehl, den Exitcode, die vollständige Ausgabe, die genaue Quellrevision und den Pfad des geprüften Verzeichnisses fest.

## Übertragungsgröße der Seiten

`verify-static` setzt keine Größenobergrenze für Seiten. Um zu große Bilder oder unnötig geladene Schriften vor der Veröffentlichung zu erkennen, führen Sie im fertigen Build eine zusätzliche Prüfung aus:

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

Das Skript summiert pro Seite die Größe des HTML und der Ressourcen, die sie laden lässt: Stylesheets einschließlich `@import`, Skripte, vorab geladene Ressourcen, Favicon, Bilder, Schriften und CSS-Hintergrundbilder. Bei `srcset` zählt die größte Variante. Schriften aus `@font-face` und Ressourcen aus `url()` in CSS-Regeln zählen nur, wenn die Seite alle Klassen des Selektors enthält. Bei `unicode-range` muss der Text ein Zeichen aus dem angegebenen Bereich enthalten. Von mehreren Schriftschnitten einer Familie wird derjenige gezählt, dessen Gewicht am nächsten bei 400 liegt. Weitere Schnitte lädt der Browser erst, wenn Text oder Symbole sie benötigen. Jede Datei zählt pro Seite einmal. Ressourcen, die Skripte zur Laufzeit nachladen, erfasst die statische Analyse nicht. Auf der Docara-Dokumentationswebsite sind das etwa 0,8 MB pro Seite.

Die Prüfung schlägt in folgenden Fällen fehl:

- Eine Seite überschreitet `max_page_bytes` (standardmäßig 3 MB).
- Ein Bild überschreitet `max_image_bytes` (standardmäßig 1 MB).
- Eine Seite lädt die vollständige Schrift Material Symbols, obwohl sie weder Symbolvarianten noch Symbole außerhalb des für den Seitenrahmen verwendeten Teilsatzes enthält.
- Bei einem `<img>` mit `width` oder `height` überschreitet die Rasterabmessung die angegebene Größe um mehr als den Faktor `image_oversize_ratio` (standardmäßig 2,5).

Die Grenzwerte stehen in einer JSON-Datei. Unter `pages` können Sie abweichende Werte für einzelne Seiten festlegen:

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/de/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

Die Optionen `--max-page-bytes`, `--max-image-bytes`, `--image-oversize-ratio` und `--base-url` überschreiben die Werte aus der Datei. Mit `--json` erhalten Sie einen maschinenlesbaren Bericht. Weiterleitungsseiten sind von dieser Prüfung ausgenommen.

## Reproduzierbarkeit prüfen

Erstellen Sie für einen Release-Kandidaten zwei Builds desselben unveränderlichen Quellstands in zwei leeren Zielverzeichnissen. Vergleichen Sie die Prüfsummen der kanonisch geordneten Verzeichnisbäume. Eine veränderliche Arbeitskopie oder ein alter, von Git ignorierter `build_*`-Ordner liefert dafür keinen belastbaren Nachweis.

[Warum der Build reproduzierbar sein muss](/de/build/php-only/#reproduzierbarkeit).
