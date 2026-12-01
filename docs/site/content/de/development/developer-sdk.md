---
title: SDK für Entwickler und KI-Agenten
description: "Mit Docara-Befehlen eigene Komponenten und Layouts finden, anlegen, prüfen und in der Vorschau ansehen – von Hand oder mit einem KI-Agenten."
tags: [Entwicklung, SDK, Smart, Design, MCP, KI, Sicherheit]
---

# SDK für Entwickler und KI-Agenten

Mit den SDK-Befehlen können Entwickler und KI-Agenten einem Projekt eigene Komponenten und Layouts hinzufügen, ohne Docara selbst zu ändern. Prüfung, Vorschau und regulärer Build verwenden dieselben Verzeichnisse und denselben Seiten-Builder. Was die SDK-Prüfung besteht, lässt sich auch auf der Website bauen.

## Kurzfassung

Führen Sie die Befehle im Projektstamm aus:

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/de/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/de/project-demos/ --json
```

Für einen KI-Agenten ist `capabilities` der erste Schritt. Die Ausgabe nennt die Operationen, Parameter und Schemas der installierten Docara-Version. Informationen aus anderen Projekten oder neueren Versionen sind dafür keine verlässliche Grundlage.

Ein durchgängiges Beispiel finden Sie im Tutorial [Die erste Projektkomponente](/de/start/first-component/).

## Schritt für Schritt

Kommandozeile, `--json`-Ausgabe und optionaler MCP-Server rufen dieselben Docara-Dienste auf und wenden dieselben Prüfregeln an.

### 1. Vorhandene Funktionen ermitteln

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

Diese Befehle lesen nur. Die Antwort enthält Operation, Gegenstand, Ergebniscode, zuständige Stelle, Quellpfad und Fundstelle des Werts sowie einen Handlungsvorschlag.

### 2. Plan erstellen und Ergebnis ansehen

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/de/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/de/project-demos/ --json
```

Ein `--dry-run` schreibt keine Dateien. Er zeigt Pfade und Inhalte der vorgesehenen Dateien, die Hashwerte der aktuellen Dateien und die Plankennung `plan_id`. Die Vorschau baut das Seitenfragment mit demselben Code wie der Build, aber in einem separaten Verzeichnis außerhalb der Website-Ausgabe.

In einem Skript können Sie die Plankennung mit `--json` auslesen:

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. Plan anwenden

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

Anwenden lässt sich nur der zuvor im Probelauf gezeigte Plan. Vor dem Schreiben prüft Docara erneut alle Fingerabdrücke. In folgenden Fällen bricht es ohne Änderung ab:

- Einstellungen oder Dateien haben sich seit dem Probelauf geändert.
- Eine Datei existiert bereits oder unterscheidet sich von einer vorhandenen Datei nur durch die Groß- und Kleinschreibung.
- Ein Pfad verlässt den Projektordner über `..` oder eine Verknüpfung.
- Der Schreibzugriff betrifft Docaras eigene Dateien, die Lockdatei, ein Build-Ergebnis oder Ordner außerhalb des Projekts.

### Wenn eine Operation abgelehnt wird

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

Lassen Sie Plan, Bericht und Build-Nachweis unverändert. Beheben Sie die Ursache in den Projektdateien, wiederholen Sie die Bestandsaufnahme und erstellen Sie einen neuen Plan per Probelauf. Codes und Abhilfen finden Sie unter [Fehler der Entwicklerwerkzeuge](/de/reference/errors/developer/).

## Was Sie untersuchen können

`list`, `inspect` und `schema` unterstützen Komponenten (`smart`), Layouts (`layout`), Ansichten (`view`), Abschnitte (`section`), Blöcke (`block`), Anbieter (`provider`), Testdaten (`fixture`), Zustände (`state`) und Schemas (`schema`). Text und `--json` sind zwei Ansichten desselben Ergebnisses vom Typ `docara.operation_result.v1`. Jeder Befund enthält einen festen Code, Stufe, zuständige Stelle, Herkunft des Werts, Dateiposition und Vorschlag.

`schema smart --json` liefert das unveränderte, vom SIMAI Framework gepflegte Schema für `manifest.json`. Docara wendet ergänzend die eigenen Zulassungsregeln `docara.smart_admission.v1` an. Eine vom Gerüst erzeugte `manifest.json` lässt sich direkt gegen das ausgegebene Schema prüfen.

`inspect smart` beschreibt Komponenten aus Framework, Docara und Projekt einheitlich mit dem Format `sf.smart_artifact_abi` in Version `1.0.0`. `provider_adapter` und `template_abi` zeigen, wie der Anbieter die Komponente eingebunden hat. Der frühere Formatname `sf5.smart.artifact.v1` besteht nur als Kompatibilitätsalias (`storage_compatibility_alias`) fort.

## Was das SDK schreiben kann

`scaffold` legt ausschließlich neue Dateien unter `smart/` oder `design/` an. Es überschreibt keine vorhandene Komponente und schreibt weder in `src/`, `resources/`, `content/`, `assets/` noch in Lockdatei, Build-Ausgabe oder andere Repositorys. Pfade über `..`, symbolische und harte Links, doppelte Namensräume und veraltete Pläne werden abgewiesen.

Das Komponentengerüst folgt dem Smart-Komponentenformat des SIMAI Framework 5. Das Designgerüst erzeugt ein zusammenhängendes Layout mit Ansicht, einen Abschnitt mit Ansicht und einen Block. Die erzeugten Dateien bestehen direkt die Prüfung. Sie können sie in den JSON-Einstellungen der Seite auswählen und innerhalb der jeweiligen Schemas weiter anpassen.

## Sichtprüfung

```bash
docara qa smart ui.dropdown --page=/de/project-demos/ --dry-run --json
```

Der Befehl erzeugt eine separate Vorschau und einen Aufnahmeplan für breite und schmale Bildschirme, helle und dunkle Farbschemata sowie Schrift von links nach rechts und von rechts nach links. Der Plan hält fest, ob die Komponente, ein Bereich oder das gesamte Layout aufgenommen wird.

Der Vergleich erfolgt in drei Schritten:

1. Ein Browser-Runner (optionales Entwicklerwerkzeug) erzeugt einen Entwurf der Bildreferenz.
2. `docara qa --finalize-reference=<draft number>` prüft die Aufnahmen und bestätigt die Referenz. Ihre Kennung umfasst Seite, Szenarien, Bildpfade und den Fingerabdruck jeder Aufnahme.
3. Der Runner erfasst den aktuellen Stand. `docara qa --verify=<plan number>` vergleicht ihn mit der Referenz.

Die Prüfung besteht nur, wenn Aufnahmen für alle Szenarien vorliegen und keine Barrierefreiheitsfehler, Konsolenfehler, horizontalen Scrollbereiche oder Bildabweichungen auftreten. Docara ermittelt die Unterschiede aus den Aufnahmen selbst.

Bei `test layout` und `qa layout` muss die mit `--page` angegebene Seite das Layout tatsächlich verwenden. Andernfalls meldet der Befehl `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` oder `QA_LAYOUT_CONTEXT_MISMATCH`.

## MCP für KI-Agenten

Der lokale MCP-Server läuft separat:

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

Der Agent erhält dieselben Operationen: `capabilities`, `doctor`, `list`, `inspect`, `schema`, Planung, `validate`, `test` und `qa`. Der Server hat keine eigene Prüf- oder Renderlogik. Standardmäßig sind nur Lesezugriffe erlaubt. Soll der Agent einen Plan anwenden, prüfen Sie ihn selbst und starten Sie den Server mit `--allow-writes` neu. Auch dann bleibt der Zugriff auf den Projektordner und die genaue `plan_id` beschränkt. MCP läuft nur auf dem Entwicklerrechner; die Website benötigt es nicht.

## Wann ein vollständiger Build nötig ist

Änderungen an einer bestehenden Seite können Sie mit einem Einzelbuild prüfen. Nach dem Anlegen, Umbenennen oder Entfernen einer Seite sowie bei Änderungen an gemeinsamen Einstellungen, `lang.json` oder Verzeichnissen ist ein vollständiger Build erforderlich. So aktualisieren sich Menü, Suche und Nachweise gemeinsam.
