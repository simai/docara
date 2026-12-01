:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# Dokumentationswebsites aus Markdown

Docara erstellt aus Markdown-Dateien eine statische Website mit Navigation, Suche und mehreren Sprachfassungen. Vor der Veröffentlichung prüft Docara die Links. Die fertige Website lässt sich auf GitHub Pages oder einem anderen Webhost bereitstellen.

[Erste Schritte](/de/start/quick-start/)

[Dokumentation](/de/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### Dokumentation als Code

```markdown
# Schnellstart
Installieren Sie das Paket und legen Sie die Website an.

1. composer require simai/docara
2. docara init .
```

Die Markdown-Dateien liegen im Projekt. Wenn Sie eine Datei bearbeiten, ändert sich die zugehörige Seite. GitHub hält die Versionsgeschichte fest. Änderungen können Sie per Pull Request einreichen.
:::

:::card
### Fertige statische Website

:icon[check_circle]{scheme=success} Website erstellen\
:icon[check_circle]{scheme=success} Links und Suche prüfen\
:icon[check_circle]{scheme=success} Auf GitHub Pages veröffentlichen

GitHub kann die Website direkt erstellen. Die fertigen Dateien lassen sich auf GitHub Pages oder einem anderen Webhost veröffentlichen. Sie benötigen weder einen Anwendungsserver noch eine Datenbank.
Statische Dateien werden schnell ausgeliefert. Auf GitHub Pages ist das Hosting auch kostenlos möglich.
:::

:::card
### Vorgefertigte Bausteine

:badge[Schritte]{size=1} :badge[Karten]{size=1} :badge[Registerkarten]{size=1} :badge[Diagramme]{size=1} :badge[Tabellen]{size=1}
:badge[Hinweise]{size=1} :badge[Einstiegsbereich]{size=1} :badge[Spalten]{size=1} :badge[Beispiele]{size=1}

Aus diesen Bausteinen entstehen Nachschlagewerke, Anleitungen und Landingpages.
:::
::::

## So funktioniert es

::::grid {columns=3 gap=4}
:::card
### 1. Markdown schreiben

```markdown
## Installation
Führen Sie im Terminal diesen Befehl aus:
`composer require simai/docara`
```

Jede Seite ist eine Datei im Verzeichnis `docs/`. Auch Bausteine schreiben Sie in Markdown, etwa `:::steps`,
`:::tabs`, `:::card`.
:::

:::card
### 2. Änderungen an GitHub senden

```bash
git commit -m "Installationsanleitung hinzufügen"
git push
```

Verwenden Sie wie beim Programmcode `git push` oder einen Pull Request.
:::

:::card
### 3. Die Website aktualisiert sich automatisch

```text
✓ Build   ✓ Prüfung   ✓ GitHub Pages
```

GitHub Actions erstellt und prüft die Website und veröffentlicht sie auf GitHub Pages.
Schlägt die Prüfung fehl, bleibt die bisherige Version online.
:::
::::

:::container {width=full space=7}
Eine fertige Workflow-Datei für GitHub Actions finden Sie unter
[Build in der CI](/de/build/ci/).
:::

## Bausteine einer Seite

Die folgenden Beispiele sind interaktiv. Wechseln Sie die Registerkarte, um den Markdown-Quelltext anzusehen.

:::::tabs
### Schritte

::::example
```markdown
:::steps {current=2}
1. Legen Sie ein Projekt an.
2. Fügen Sie Seiten hinzu.
3. Veröffentlichen Sie die Website.
:::
```
::::

### Karten

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

Seiten bestehen aus Text mit Überschriften und Listen.
:::

:::card
#### JSON

Einstellungen für die Website, ihre Bereiche und einzelne Seiten.
:::

:::card
#### PHP

Ein Composer-Paket für Build und Prüfung.
:::
::::
```
::::

### Registerkarten

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### Archiv
Laden Sie das Archiv herunter und entpacken Sie es in ein leeres Verzeichnis.
### Ergebnis
Die fertige Website liegt im Ausgabeverzeichnis.
:::
````
::::

### Code

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'de',
];
````
`````
::::

### Terminal

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### Dateibaum

::::example
```markdown
:::tree
- content
  - de
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### Diagramm

::::example
```markdown
:::diagram {title="Eine Dokumentationsseite veröffentlichen" label="Aus einem Markdown-Entwurf wird die Website erstellt. Besteht sie die Prüfung, wird sie veröffentlicht. Andernfalls werden die Fehler behoben und der Build erneut gestartet."}
flowchart LR
  draft[Markdown-Entwurf] --> build(Website erstellen)
  build --> check{Prüfung bestanden?}
  check -->|Ja| publish[Veröffentlichen]
  check -->|Nein| fix[Fehler beheben]
  fix --> build
:::
```
::::

### Aufklappbarer Abschnitt

::::example
```markdown
:::details
#### Was tun, wenn der Build abbricht?

Docara nennt den Fehlercode, die betroffene Datei und eine mögliche Lösung. Korrigieren Sie die Datei und starten Sie den Build erneut.
:::
```
::::

### Hinweis

::::example
```markdown
:::alert {type=info}
#### Gut zu wissen

Sie können wie gewohnt weiterarbeiten.
:::
```
::::
:::::

## Für Teams und größere Projekte

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [Mehrere Sprachen](/de/authoring/multilingual-site/)

Jede Sprache hat ein eigenes Verzeichnis. Docara erkennt, wenn eine Übersetzung hinter dem Original zurückliegt, und kann die Veröffentlichung auf aktuelle Seiten beschränken.
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Suche ohne Server](/de/settings/search/)

Der Suchindex entsteht beim Build. Die Suche läuft im Browser und sendet keine Suchanfragen an einen Server.
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [Lesedarstellung anpassen](/de/settings/reader-preferences/)

Leserinnen und Leser wählen zwischen hellem und dunklem Design und passen Schriftgröße und Textbreite an.
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [Vor der Veröffentlichung prüfen](/de/build/verify/)

Docara prüft Links, Dateien und Suche. Schlägt eine Prüfung fehl, wird die Website nicht veröffentlicht.
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [Installation über Composer](/de/build/update/)

Docara ist das PHP-Paket `simai/docara`. Seine Version ist in `composer.lock` festgehalten.
Ein Befehl genügt für ein Update. Bei einem Fehler stellt Docara die vorherige Version automatisch wieder her.
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [Ausführliche Dokumentation](/de/start/)

Hier finden Sie interaktive Beispiele für jeden Baustein sowie Anleitungen zu Konfiguration, Build und Veröffentlichung.
:::
::::

## Mit KI-Agenten arbeiten

Docara lässt sich vollständig ohne KI verwenden. Wenn Sie mit Claude Code oder Codex arbeiten, können Sie den Docara-Skill einbinden. Damit kennt der Agent die Bausteine und Regeln Ihrer Website und kann Änderungen durch einen Build prüfen.

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### Seiten übersetzen

Der Agent übersetzt den Text. Docara prüft, ob die Seitenstruktur erhalten bleibt und die Übersetzung dem aktuellen Original entspricht.
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### Vorhandene Inhalte übernehmen

Aus einer README, einem `docs/`-Verzeichnis und Ihren Notizen entstehen Docara-Seiten mit Navigation und Suche.
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### Seiten nach Beschreibung erstellen

„Erstelle eine Installationsanleitung mit einer Registerkarte pro Betriebssystem.“ Aus einer solchen Beschreibung baut der Agent die Seite mit den vorhandenen Bausteinen auf.
:::
::::

:::container {width=full space=7}
[Den Docara-Skill einbinden](/de/start/ai-agent/). Der Agent erstellt und prüft die Website. Sie entscheiden über die Veröffentlichung.
:::

## Häufige Fragen

:::details {layout=lines}
### Brauche ich einen Server und eine Datenbank?

Für den Betrieb genügen statische HTML-, CSS- und JavaScript-Dateien. PHP ab Version 8.2,
Composer und Node.js ab Version 20 werden nur dort benötigt, wo Sie den Build ausführen, etwa auf Ihrem Rechner oder in GitHub Actions.
:::

:::details {layout=lines}
### Kann ich auch andere Websites als Dokumentationen erstellen?

Ja. Mit denselben Bausteinen erstellen Sie Landingpages, Produktseiten und Beispielsammlungen. Für die Startseite gibt es die Vorlage `landing`.
:::

:::details {layout=lines}
### Wie aktualisiere ich Docara?

Führen Sie `php vendor/bin/docara upgrade` aus. Docara erstellt und prüft die Website mit der neuen Version in einem separaten Verzeichnis, bevor die bisherige Version ersetzt wird. Schlägt die Prüfung fehl, bleibt die bestehende Version erhalten.
:::

:::details {layout=lines}
### Muss ich KI verwenden?

Nein. Sie können alle Aufgaben mit den bereitgestellten Befehlen und durch Bearbeiten der Dateien erledigen. Der Skill für KI-Agenten ist optional.
:::

:::details {space=7 layout=lines}
### Wie unterscheidet sich Docara von VitePress und Docusaurus?

Docara wird als PHP-Paket über Composer installiert. Die Suche im Browser, die Linkprüfung vor der Veröffentlichung und die Prüfung des Übersetzungsstands sind bereits enthalten.
:::

:::surface {width=full tone=muted padding=xl space=0}
## Mit einem Auftrag oder drei Befehlen starten

Geben Sie einem Agenten den Auftrag oder installieren Sie Docara selbst. Sie können die Website auf Ihrem Rechner oder mit GitHub Actions erstellen.

:button[Agenten beauftragen]{href=/de/start/ai-agent/} :button[Schnellstart]{href=/de/start/quick-start/ variant=outline scheme=on-surface}
:::
