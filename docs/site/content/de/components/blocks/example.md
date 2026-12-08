---
description: "Zeigen Sie das Ergebnis neben seinem Quellcode. Leser können es in Desktop-, Tablet- und Smartphone-Breite prüfen und den Aufruf kopieren."
---

# Interaktives Beispiel

Der Block verbindet das fertige Ergebnis mit seinem Quellcode. Leser können zwischen den Tabs wechseln, das Verhalten bei mehreren Bildschirmbreiten prüfen und den genauen Aufruf kopieren.

## Beispiel

:::example
```markdown
:badge[Fertig]{variant=main scheme=success size=1/2}
```
:::

## Syntax

~~~markdown
:::example {label="Bezeichnung des Ergebnisses"}
```markdown
:badge[Fertig]{variant=main scheme=success}
```
:::
~~~

- Der Quelltext steht in einem `markdown`-Block oder in einem `html`-Block mit optionalem `css` und `javascript`.
- `label` ist die Beschriftung unter dem Beispiel. Sie erscheint wie eine Bildunterschrift in kleiner, dezenter Schrift und bricht bei Bedarf um. Die erste Registerkarte heißt immer „Beispiel“ (Schlüssel `examples.example` in `lang.json`). Die Quellcode-Tabs bleiben dadurch gut sichtbar. Ohne `label` entfällt die Beschriftung.
- Statt des Quelltexts können Sie auf ein gemeinsames Projektbeispiel verweisen: `id="…"`. Verwenden Sie nur eine der beiden Varianten.
- Um eine ganze Seite und ihre Quelldateien zu zeigen, geben Sie die Seitenadresse in `src` an. Siehe „Beispiel einer ganzen Seite“.

## Varianten

### HTML, CSS und JavaScript

Für eine kleine, eigenständige Oberfläche kombinieren Sie HTML nach Bedarf mit CSS und JavaScript. Das Beispiel läuft in einem isolierten Frame ohne Zugriff auf die Dokumentationsseite.

:::example {label="Interaktives Beispiel"}
```html
<button class="example-button" type="button">Anklicken</button>
<output class="example-result">Fertig</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = 'Erledigt';
});
```
:::

### Beispielprotokoll

Unter dem Beispiel können Sie Ereignisse und Konsolenausgaben anzeigen. Beim Anklicken einer Schaltfläche sehen Leser auch ohne Entwicklerwerkzeuge, was das Beispiel meldet. Das Protokoll gehört zum Rahmen des Beispiels und ist standardmäßig ausgeblendet.

:::example {label="Links" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/de/start/"><span class="sf-button-text-container">Anleitung</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#parameter"><span class="sf-button-text-container">Referenz</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">Nachricht schreiben</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">Kein Link</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('Schema ftp: der Browser öffnet es nicht');
  } else {
    console.log('Navigation abgebrochen:', href);
  }
});
```
:::

Mit den folgenden Parametern aktivieren Sie das Protokoll:

~~~markdown
:::example {label="Links" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('Navigation abgebrochen:', href);
```
:::
~~~

- `log` nimmt durch Leerzeichen getrennte Ereignisnamen an, etwa `log="click sf-button-press"`. Docara erfasst sie am Wurzelelement vor den Ereignisbehandlern des Beispiels. Auch vom Beispiel gestoppte Ereignisse gelangen dadurch ins Protokoll. Jede Zeile zeigt Uhrzeit, Ereignisname und bis zu vier Felder aus `event.detail`. Lange Werte enden mit Auslassungspunkten. Bei Ereignissen ohne eigene Daten wie `click` erscheinen das auslösende Element und sein Text.
- `log_console=true` ergänzt die Registerkarte „Konsole“ mit `console.log`, `console.info`, `console.warn`, `console.error` und unbehandelten Fehlern des Beispiels. Warnungen und Fehler sind farblich gekennzeichnet. Diese Option aktiviert das Protokoll auch ohne `log`.
- Mit `log_open=false` ist das Protokoll zunächst eingeklappt.
- Aus jedem Beispiel mit aktiviertem Protokoll können Sie eigene Einträge schreiben: `docara.example.log('submit', { plan: 'pro' })` übergibt einen Namen und optionale Daten.

Neue Zeilen erscheinen oben. Der Zähler auf der Registerkarte zeigt die Anzahl an. Gespeichert werden die letzten 200 Einträge. Der Papierkorb leert die aktuelle Registerkarte, der Pfeil klappt das Protokoll ein. Das Protokoll ist im isolierten Frame, im eingebetteten Beispiel und bei der Prüfung anderer Bildschirmbreiten sichtbar.

Auch ein eingebettetes Beispiel kann ein Protokoll haben, etwa eines, das zunächst eingeklappt ist:

:::example {label="Eingebettetes Beispiel" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">Anklicken</span></button>
```
:::

Ein eingebettetes Beispiel führt keine eigenen Skripte aus. Sobald es ein Skript enthält, läuft es in einem isolierten Frame. Die Registerkarte „Konsole“ zeigt deshalb beim eingebetteten Beispiel die Konsole der ganzen Seite. Bei der Prüfung anderer Bildschirmbreiten wird das Beispiel in einem Frame geöffnet, und das Protokoll zeigt nur dessen Konsole.

Ein ungültiger oder doppelter Ereignisname sowie mehr als 16 Namen führen zum Build-Fehler `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`. `log_open` ohne `log` oder aktiviertes `log_console=true` führt zu `MARKDOWN_EXAMPLE_LOG_REQUIRED`. Die Beschriftungen stammen aus `lang.json` (Schlüssel `examples.log_*`).

### Eigenes Theme für ein Beispiel

Beispiele übernehmen normalerweise das Theme der Seite. Der Leser wählt es für die gesamte Website, daher bleiben Theme-Schalter innerhalb eines Beispiels inaktiv. Um den Schalter selbst zu demonstrieren, setzen Sie `theme_switch=true`. Der Theme-Wechsel bleibt dann auf den Frame des Beispiels beschränkt:

:::example {label="Theme-Schalter" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">Das Theme ändert sich nur in diesem Frame.</p>
</div>
```
:::

- Das Beispiel öffnet sich in einem isolierten Frame und übernimmt zunächst das Theme der Seite. Bis der Leser ein eigenes Theme im Beispiel wählt, folgt der Frame den Änderungen am Seitentheme.
- Die Framework-Schalter (`sf-button-group theme-switch`, `sf-theme-button` und `SF.Loader.setTheme()`) wirken innerhalb des Frames. Das Seitentheme und die Lesereinstellungen für die Website bleiben erhalten. Die Auswahl im Beispiel wird nicht gespeichert. Nach dem Neuladen übernimmt es wieder das Seitentheme.
- `preview=inline` mit `theme_switch=true` führt zum Build-Fehler `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`, da der Schalter innerhalb der Seite das Theme der gesamten Website ändern würde. Ein ungültiger Wert führt zu `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`.

### Gemeinsames Beispiel aus dem Projekt

Wenn mehrere Seiten oder Sprachen ein Beispiel verwenden, speichern Sie es einmal im Verzeichnis `examples/` im Projektstamm:

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html` ist erforderlich. Weitere Dateien sind optional. Der Verzeichnispfad dient als Kennung:

```markdown
:::example {id="utilities/animation-duration" label="Ergebnis"}
:::
```

Docara zeigt die vorhandenen Registerkarten und veröffentlicht die erforderlichen Dateien unter Berücksichtigung von `base_url`. Führen Sie nach einer Änderung am gemeinsamen Beispiel einen vollständigen Build aus. Ein Einzelbuild bricht ab, damit auf anderen Seiten keine veraltete Fassung verbleibt.

Legen Sie die Übersetzung neben die Basisdatei, zum Beispiel `index.de.html`. Bei Bedarf ergänzen Sie `index.de.css` und `index.de.js`. Verwenden Sie den Sprachcode aus `locales` in `docara.json`. Für die Vorschau und die Quelltextreiter wählt Docara jede Datei einzeln nach der Seitensprache aus. Fehlt die Übersetzung, verwendet Docara die entsprechende Basisdatei. Alle Sprachen teilen sich die `id` und das Verzeichnis `assets/`. Die Basisdatei `index.html` ist auch bei übersetzten Beispielen erforderlich. Ein unbekannter Sprachcode bricht den Build mit `PROJECT_EXAMPLE_FILE_FORBIDDEN` ab.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.de.html
      index.css
```

Verweisen Sie auf Dateien aus `assets/` mit relativen Pfaden wie `assets/photo.svg`. Im Frame führen sie ins veröffentlichte Beispielverzeichnis. Bei einem eingebetteten Beispiel schreibt Docara Assetpfade in Attributen auf dieses Verzeichnis um, auch innerhalb des JSON-Werts eines Smart-Attributs. Für Bilder ist daher kein `preview=sandbox` nötig. Text und Pfade zu Dateien außerhalb des Verzeichnisses `assets/` des Beispiels bleiben unverändert.

### Bilder in Beispielen

Diese Regel stammt aus der SIMAI-Dokumentation (D22) und kann anderen Websites als Vorlage dienen. Docara prüft sie nicht und erzeugt keine Bilder. Die SIMAI-Dokumentation verwendet für Beispiele und Seiten flächige SVG-Illustrationen. Ein einziges Skript erzeugt sie aus der statischen Palette des festgeschriebenen Framework-Paars (`--sf-<Farbton>-<Tonwert>` aus `distr/core/css/core.css`). Fotos, Stockbilder, externe Bilddienste und manuell gewählte Farben kommen dabei nicht zum Einsatz. Dieselbe Datei eignet sich für helle und dunkle Themes.

- **Sets.** Fünf Sets mit je acht Bildern zeigen Orte, Produkte, Menschen ohne Gesichtszüge, Dokumente und Bildschirme sowie Titelbilder. Eine separate Farbstudie dient als Beispiel für Filter, Unschärfe und Glaseffekte.
- **Formate.** 1:1, 4:3, 3:4, 3:2, 2:3 und 16:9. Das Hauptmotiv liegt im mittleren Bilddrittel. Die lange Seite misst 1200 px.
- **Dateinamen.** `<Set>-<nn>-<Format>.svg`, etwa `place-03-16x9.svg`. Die Variante mit Nummer und Format in der Ecke (`place-03-16x9-label.svg`) eignet sich nur für Beispiele zu Reihenfolge, Form oder Zuschnitt, etwa Galerie, Slider und Bildfeld.
- **Alternativtexte.** `alt` enthält einen kurzen Satz aus dem Manifest in der Seitensprache. Dekorative Titelbilder erhalten ein leeres `alt`. Bei Avataren steht dort der Name der Person.

Auf SIMAI-Dokumentationssites liegen das Skript, die Bilder und `manifest.json` in `assets/illustrations/`. Da Docara nur das Verzeichnis des jeweiligen Beispiels veröffentlicht, kopiert `node assets/illustrations/generate.mjs sync` die benötigten Bilder nach `assets/` jedes Beispiels. Die Website-Prüfung `sync --check` schlägt fehl, wenn eine Kopie abweicht, nicht mehr verwendet wird oder ein Beispiel ein Rasterbild enthält. Erzeugen Sie nach jedem Update des festgeschriebenen Framework-Paars die Bilder mit `generate.mjs` ohne Argumente neu.

### Beispiel einer ganzen Seite

Kopfzeile, Menü, Layoutbereiche und Abschnittseinstellungen werden erst auf einer vollständigen Seite sichtbar. Bauen Sie die Seite separat, geben Sie ihre Adresse in `src` an und führen Sie im Block die beteiligten Dateien auf. Jede `###`-Überschrift wird zu einem Tab. Darunter liest ein Block [Code aus einer Datei](../../code-and-data/code-from-file/) die tatsächliche Quelldatei:

~~~markdown
::::example {src="/de/demonstrator-results/region-header/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- Öffnen Sie den äußeren Block mit vier Doppelpunkten, damit die inneren Codeblöcke mit ihren drei Doppelpunkten geschlossen werden können.
- `src` enthält einen Pfad ab dem Website-Stamm ohne Domain. Adressen anderer Websites sind unzulässig.
- Der Block enthält ausschließlich `###`-Überschriften und `:::code`-Blöcke. Der Quellcode entspricht damit stets den Dateien, aus denen die Seite gebaut wurde.
- Im Artikel erscheint die Seite wie auf einem 1280 px breiten Desktop, herunterskaliert auf die Spaltenbreite. Über die Schaltfläche zur Breitenprüfung lässt sie sich im Vollbild in der tatsächlichen Desktop-, Tablet- oder Smartphone-Breite öffnen.
- `id`, `preview`, Protokolloptionen (`log`, `log_console`, `log_open`) und `theme_switch` lassen sich nicht mit `src` kombinieren. Die eingebettete Seite läuft eigenständig.

Ein fertiges Beispiel finden Sie unter [Kopfzeile mit Aktionsschaltfläche](/de/examples/region-header/).

### Darstellungsmodus

`preview` bestimmt, wo das Ergebnis angezeigt wird:

- `auto`: Docara entscheidet beim Build. Markdown und sicheres HTML ohne eigene Stylesheets oder Skripte werden direkt eingebettet. Alle anderen Beispiele öffnen sich im isolierten Frame.
- `inline`: direkt auf der Seite. Erfordert das Beispiel eine Isolierung, bricht der Build mit einer Fehlermeldung ab.
- `sandbox`: isolierter Frame für eigene Stylesheets, Skripte oder eine unabhängige Umgebung.

Markup mit responsiven Utility-Klassen (`sm:`, `md:`, `lg:`, `cq-md:` usw.) öffnet sich bei `auto` in einem Frame. Die Klassen reagieren auf die Fensterbreite. Ein direkt eingebettetes Beispiel sähe nur die Seitenbreite.

:::example {label="Responsive Karte" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>Produktkarte</strong>
  <span>Auf dem Smartphone ändern Preis und Aktion ihre Position.</span>
  <button type="button">In den Warenkorb</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

Der gewählte Modus und der Grund stehen in `build_<environment>.docara/examples.json` und lassen sich über `inspect page` abfragen.

### Was sich direkt einbetten lässt

Ein direkt eingebettetes Beispiel verhält sich wie auf einer echten Seite. Dropdowns und Tooltips öffnen sich über der Dokumentation. Die Textstile der Dokumentation gelten im Beispiel nicht. Die im Markup verwendeten Framework-Komponenten werden automatisch eingebunden.

Für direkt eingebettetes HTML sind zulässig:

- Attribute `data-*` außer `data-docara-*`. Werte dürfen nicht mit den Schemas `javascript:`, `vbscript:` oder `data:` beginnen.
- Eine `id` in Kebab-Case mit mindestens einem Bindestrich, die nicht mit `docara-` beginnt.
- Das Attribut `slot` mit einem einfachen Wert in Kebab-Case.
- Ein `form`-Element ohne `action`, `method`, `target`, `enctype` und `name`. Docara unterbindet das Absenden eines solchen Formulars.
- Bei Smart-Elementen `sf-*` die Attribute, die das festgeschriebene Framework für den Tag deklariert.

Die Attribute `on*`, `href`, `src`, `srcdoc`, `style`, `action`, `formaction`, `form`, `autofocus` und `contenteditable` sowie die Elemente `script`, `style`, `link`, `iframe`, `a`, `img` und weitere Elemente außerhalb der erlaubten Liste werden nie direkt eingebettet. Das Beispiel bleibt in einem Frame.

Die `id` eines eingebetteten Beispiels gehört zum gemeinsamen Namensraum der Seite. Kollisionen mit anderen Beispielen oder Elementen der Seitenschale führen zum Build-Fehler `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`. Ändern Sie die `id` oder setzen Sie `preview=sandbox`.

### Was im Frame nicht verfügbar ist

Der Frame eines Beispiels ist von der Website isoliert: Sein Dokument hat keine eigene Adresse (ein opaker Ursprung). Deshalb gilt im Frame:

- `localStorage`, `sessionStorage`, Cookies und IndexedDB gibt es nicht: Ein Zugriff darauf speichert nichts oder endet mit einem Fehler;
- `history.replaceState()` und `history.pushState()` mit einer Adresse, auch nur mit einem `#Anker`, enden mit einem Fehler: Das Beispiel ändert die Adresse der Seite nicht;
- Formulare lösen das Ereignis `submit` aus, aber das Absenden selbst geht nirgendwohin – behandeln Sie das Ereignis im Skript des Beispiels.

Halten Sie den Zustand des Beispiels im Speicher, etwa in Variablen des Skripts. Nach dem Neuladen der Seite beginnt das Beispiel von vorn.

## Zustände

### Verschiedene Bildschirmbreiten prüfen

Die Geräteschaltfläche in der Kopfzeile des Beispiels öffnet die Vollbildansicht. Zur Auswahl stehen Desktop mit 1280 px oder der geringeren tatsächlichen Bildschirmbreite, Tablet mit 768 px und Smartphone mit 390 px. Die Breite des Frames ändert sich tatsächlich, sodass responsive Regeln wie in einem eigenen Fenster greifen. Bei direkt eingebetteten Beispielen lädt der Frame erst beim Öffnen dieser Ansicht. Bis er bereit ist, bleibt das normale Ergebnis sichtbar. Die Schließen-Schaltfläche oder Escape bringt das Beispiel zurück.

### Lange Zeilen umbrechen

Im Quellcode-Tab schaltet eine Schaltfläche den visuellen Zeilenumbruch ein. Quellcode und kopierter Text bleiben unverändert. Die Auswahl gilt für alle Beispiele und Codeblöcke der Seite und wird im Browser gespeichert.

Beide Schaltflächen lassen sich für die Website, einen Abschnitt oder eine Seite deaktivieren:

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

Oder nur für einen einzelnen Block: `:::example {fullscreen=false wrap=false}`.

### Nur das Ergebnis

Auf Startseiten und Landingpages ist der Quellcode neben dem Beispiel oft entbehrlich. `sources=false` blendet die Quellcode-Tabs und die Schaltfläche für Zeilenumbruch aus. Leser sehen nur das Ergebnis. Der Quellcode bleibt im Block und liefert weiterhin das Ergebnis. Die Schaltfläche zur Breitenprüfung bleibt verfügbar.

:::example {label=Ergebnis sources=false}
```markdown
**Fertig.** Website gebaut und geprüft.
```
:::

Quelltext dieses Blocks:

~~~markdown
:::example {label=Ergebnis sources=false}
```markdown
**Fertig.** Website gebaut und geprüft.
```
:::
~~~

Bei einem Ganzseitenbeispiel mit `sources=false` können Sie die Dateiliste weglassen. Verwenden Sie `:::example {src="/de/start/" sources=false}` und in der nächsten Zeile `:::`.

### Über die gesamte Seitenbreite

Auf Landingpages (`"preset": "landing"`) reicht ein Beispiel mit `layout=wide` von einem Fensterrand zum anderen. Auf Dokumentationsseiten bleibt es in der Textspalte. Dies eignet sich für eine Präsentation auf der Start- oder Landingpage. Mit `sources=false` bleibt nur das Ergebnis sichtbar: `:::example {layout=wide sources=false}`.

### Beispiel für den Desktop

Kopfzeilen, Menüleisten und Seitenlayouts sind oft für breite Bildschirme entworfen. `viewport=desktop` zeigt solche Beispiele ohne Skalierung in ihrer vorgesehenen Breite von 1280 px. In Spalten über 512 px lässt sich der Frame horizontal scrollen. Ein Schatten am Rand weist auf weiteren Inhalt hin. Über dem Beispiel steht „1280 · 100 % · scrollen“. In Spalten unter 512 px auf Smartphones passt sich das Beispiel der Spaltenbreite an. Die Geräteansicht zeigt es ohne horizontales Scrollen in der gewählten Gerätebreite.

:::example {viewport=desktop label="Kopfzeile der Website: auf dem Desktop ist das ganze Menü sichtbar"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>Produkte</span><span>Dokumentation</span><span>Preise</span><span>Blog</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">Anmelden</span>
</div>
<p class="m-top-1">Auf einem Bildschirm unter 768 px ersetzt eine Schaltfläche das Menü.</p>
```
:::

Dieses Beispiel erhält immer einen isolierten Frame. Docara erkennt breite Beispiele nicht automatisch. Kennzeichnen Sie sie ausdrücklich.

### Beispiel für das Tablet

`viewport=tablet` macht dasselbe für ein Tablet: Das Beispiel erscheint 768 px breit – wie die Auswahl „Tablet“ in der Geräteansicht. In Spalten unter 768 px, aber über 512 px lässt sich der Frame horizontal scrollen, und über dem Beispiel steht „768 · 100 % · horizontal scrollbar“. In Spalten ab 768 px erscheint das Beispiel 768 px breit ohne Scrollen. In Spalten unter 512 px und in der Geräteansicht verhält es sich wie ein Desktopbeispiel.

:::example {viewport=tablet label="Karte: auf dem Tablet stehen Foto und Text nebeneinander"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  Smartphone: das Foto über dem Text.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>Foto</strong>
  <span>Tablet: Foto und Text nebeneinander, ab 704 px.</span>
</div>
```
:::

Auch dieses Beispiel erhält immer einen isolierten Frame.

### Scrollen im Frame

Normalerweise wächst der Frame eines Beispiels mit seinem Inhalt. `scroll=true` zusammen mit `height` macht es umgekehrt: Der Frame behält genau `height` Pixel, und die Seite des Beispiels scrollt darin wie auf einem Bildschirm dieser Höhe. So zeigen Sie eine lange Seite, eine fixierte Kopfzeile oder eine Schaltfläche „Nach oben“.

:::example {height=320 scroll=true label="Lange Seite: die Kopfzeile bleibt oben"}
```html
<header class="demo-head">Docara · Leitfaden</header>
<main>
  <h2>Eine lange Seite</h2>
</main>
<button type="button" class="demo-top" hidden>Nach oben</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `Abschnitt ${index}. Scrollen Sie die Seite im Frame: Die Kopfzeile bleibt oben.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` ist Pflicht: Ohne die Angabe bricht der Build mit `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` ab. Die Höhe liegt wie ohne Scrollen zwischen 32 und 4000 px. Eine für den Leser gespeicherte Höhe gilt für ein solches Beispiel nicht.
- Das Mausrad scrollt die Seite des Beispiels, solange sie weiter scrollen kann; danach scrollt die Dokumentation.
- Das Beispiel öffnet sich immer in einem isolierten Frame, auch ein Markdown-Beispiel; `preview=inline` mit `scroll=true` bricht den Build mit `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` ab.
- In der Geräteansicht nimmt der Frame die volle Höhe des Fensters ein, und die Seite des Beispiels scrollt weiterhin darin. `viewport=tablet` und `viewport=desktop` legen die Breite fest und lassen sich mit `scroll=true` kombinieren; `wrap` betrifft nur den Quellcode.
- Ein Ganzseitenbeispiel (`src`) hat einen eigenen Maßstab, und `scroll` lässt sich damit nicht kombinieren: Der Build bricht mit `MARKDOWN_EXAMPLE_SRC_CONFLICT` ab.

### Laden

Der isolierte Frame lädt, sobald er sich dem sichtbaren Bereich auf 600 px nähert. In ausgeblendeten Registerkarten wartet er, bis die Registerkarte geöffnet wird. Beispiele weiter unten verzögern den Seitenaufbau dadurch nicht. Der Frame übernimmt Theme, Schreibrichtung, Schriften und Farbtokens der Seite.

## Barrierefreiheit

- Mit den Pfeiltasten wechseln Sie die Registerkarten. Tab erreicht die Schaltflächen zum Kopieren, zum Zeilenumbruch und zur Breitenprüfung.
- Der Frame und seine Registerkarten verwenden die Beschriftung aus `label`. Geben Sie einen aussagekräftigen Text an.
- Der horizontal scrollbare Desktop-Frame erhält Tastaturfokus und eine Beschriftung, die auf die Breite von 1280 und das seitliche Scrollen hinweist. Die linke und rechte Pfeiltaste scrollen den Inhalt.
- Die Breitenprüfung öffnet einen Dialog. Der Fokus bleibt darin. Escape schließt den Dialog und setzt den Fokus auf die auslösende Schaltfläche zurück.
- Das Protokoll ist ein beschrifteter Bereich. Mit den Pfeiltasten wechseln Sie seine Registerkarten. Screenreader kündigen die Zeilen als Protokoll an. Die Schaltfläche zum Einklappen meldet den aktuellen Zustand.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `id` | Zeichenkette | — | Kennung eines gemeinsamen Beispiels aus dem Projektverzeichnis `examples/`. |
| `src` | Zeichenkette | — | Adresse einer gebauten Seite derselben Website, die vollständig im Beispiel erscheint. Die Quelldateien der Seite werden als Registerkarten im Block angegeben. |
| `label` | Zeichenkette | `Example` | Beschriftung unter dem Beispiel. Fehlt sie, entfällt die sichtbare Beschriftung und der Frame heißt „Beispiel“. |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | Darstellungsmodus: `auto` wählt anhand des Inhalts, `inline` bettet direkt ein, `sandbox` öffnet einen isolierten Frame. |
| `fullscreen` | `true`, `false` | — | Schaltfläche zur Prüfung in Desktop-, Tablet- und Smartphone-Breite. |
| `wrap` | `true`, `false` | — | Schaltfläche für den visuellen Zeilenumbruch im Quelltext. |
| `sources` | `true`, `false` | `true` | Registerkarten für Quellcode. `false` zeigt nur das Ergebnis. |
| `layout` | `column`, `wide` | `column` | Breite: `column` folgt der Textspalte, `wide` reicht auf Landingpages von einem Fensterrand zum anderen. |
| `viewport` | `column`, `desktop` | `column` | Zielansicht: `column` für die Textspalte, `desktop` für einen Desktop mit 1280 px Breite. Das Desktop-Beispiel ist horizontal scrollbar. Bei Spalten unter 512 px passt es sich deren Breite an. |
| `height` | ganze Zahl | — | Anfangshöhe des Frames in Pixeln (32 bis 4000). Sie verhindert beim ersten Öffnen einen Layoutsprung. Nach dem Rendern passt sich der Frame der tatsächlichen Höhe an. Der Browser des Lesers merkt sich diese für spätere Aufrufe. Gilt für Beispiele in einem separaten Frame. Reservieren Sie die Höhe hier und nicht über `min-height` an `html` oder `body` des Beispiels: Der Rahmen setzt diese Werte zurück, weil seine Höhe dem Inhalt folgt. |
| `scroll` | `true`, `false` | `false` | Scrollen im Frame: Mit `true` behält der Frame die Höhe `height`, und die Seite des Beispiels scrollt darin wie auf einem Bildschirm dieser Höhe. Ohne `height` bricht der Build mit `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` ab. In der Geräteansicht nimmt der Frame die volle Höhe des Fensters ein. |
| `log` | Zeichenkette | — | Beispielprotokoll mit durch Leerzeichen getrennten Namen der am Wurzelelement erfassten Ereignisse, etwa `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | Registerkarte „Konsole“ für `console.log`, `info`, `warn` und `error` des Beispiels. Aktiviert das Protokoll auch ohne `log`. |
| `log_open` | `true`, `false` | `true` | Legt fest, ob das Protokoll anfangs aufgeklappt ist. Bei `false` bleibt es zunächst eingeklappt. |
| `theme_switch` | `true`, `false` | `false` | Eigenes Theme für das Beispiel. Bei `true` wirkt der Theme-Schalter nur innerhalb des Frames. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Code](../../code-and-data/code/)
- [Code aus einer Datei](../../code-and-data/code-from-file/)
- [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/) zur Vererbung von `examples.fullscreen` und `examples.wrap`
