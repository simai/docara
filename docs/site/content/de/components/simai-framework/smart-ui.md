---
title: "Komponenten von SIMAI Framework ui.*"
description: "Smart-Komponenten ui.* von SIMAI Framework in Markdown verwenden: Schaltfläche, Hinweis, Badge, Tag, Tooltip, Avatar, Fortschrittsbalken, Linkkarte und Kopierschaltfläche. Die Lockdatei bestimmt die zugelassenen Komponenten."
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# Komponenten von SIMAI Framework ui.*

Smart-Komponenten `ui.*` sind fertige Oberflächenelemente von SIMAI Framework wie Schaltflächen, Hinweise und Eingabefelder. Rufen Sie sie im Markdown über `:::ui.name` mit JSON-Parametern auf. Docara prüft die Parameter beim Build anhand der Komponentenbeschreibung. Im Browser verhält sich die Komponente wie in anderen Produkten mit SIMAI Framework.

Die beiden Komponentenarten unterscheiden sich in ihrer Verwendung:

- Gewöhnliche Docara-Komponenten wie der [Hinweis](/de/components/blocks/alert/) `:::alert` verwenden Markdown-Text. Sie eignen sich für die meisten Dokumentationsseiten.
- Smart-Komponenten erhalten genau die vom Framework definierten Parameter. Verwenden Sie sie für tatsächliche Framework-Oberflächen wie eine Schaltfläche mit Ladezustand oder eine Meldung mit Titel und Erläuterung.

## Wie die Website Komponenten zulässt

Die Website kann nur Smart-Komponenten aufrufen, die in `simai-framework.lock.json` neben `docara.json` unter `manifests` aufgeführt sind. Pro Komponente sind Anbieter, genaue Version, Prüfsumme der Beschreibung und Einschränkungen für die statische Website festgelegt:

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

`docara init` erstellt die Datei. Ein Docara-Update verändert sie nicht. Der Build gleicht die Prüfsummen mit den mitgelieferten Beschreibungen ab. Fehlt eine Komponente in der Lockdatei oder weicht ihre Beschreibung ab, bricht der Build ab. Diese Website erlaubt dieselben Komponenten wie ein neues Projekt: `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` und `ui.button-copy`. Siehe [Framework-Lockdatei](/de/reference/framework-lock/).

## Schaltfläche ui.button

```markdown
:::ui.button
{"preset":"primary","text":"Weiter","aria-label":"Einrichtung fortsetzen"}
:::
```

Ergebnis:

:::ui.button
{"preset":"primary","text":"Weiter","aria-label":"Einrichtung fortsetzen"}
:::

`preset` wählt eine vordefinierte Gestaltung: `primary`, `secondary`, `tonal_on_surface`, `outline`, `outline_on_surface`, `link`, `link_on_surface` oder `on_surface`. Weitere Parameter:

| Parameter | Wert |
| --- | --- |
| `text` | Beschriftung der Schaltfläche, bis zu 120 Zeichen |
| `aria-label` | Zugänglicher Name, bis zu 120 Zeichen |
| `size` | `1/3`, `1/2`, `1`, `2` oder `3` |
| `loading` | Bei `true` zeigt die Schaltfläche den Ladezustand. |
| `disabled` | Bei `true` ist die Schaltfläche deaktiviert. |
| `native-type` | `button`, `submit` oder `reset` |

:::ui.button
{"preset":"outline","text":"Wird gespeichert","loading":true,"disabled":true,"native-type":"button","aria-label":"Speichervorgang läuft"}
:::

`ui.button` löst eine Aktion in der Oberfläche aus. Verwenden Sie für die Navigation eine [Link-Schaltfläche](/de/components/inline/button/) `:button[...]` oder den Block [cta](/de/components/layout/landing-blocks/#cta-aktionsschaltfläche).

## Hinweis ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"Der Build prüft die Parameter","supporting-text":"Ein unbekannter Parameter oder Wert stoppt den Build vor der Veröffentlichung.","closable":false,"aria-label":"Der Build prüft die Parameter"}
:::
```

Ergebnis:

:::ui.alert
{"type":"info","variant":"default","title":"Der Build prüft die Parameter","supporting-text":"Ein unbekannter Parameter oder Wert stoppt den Build vor der Veröffentlichung.","closable":false,"aria-label":"Der Build prüft die Parameter"}
:::

| Parameter | Wert |
| --- | --- |
| `type` | `clear`, `info`, `warning` oder `danger` |
| `variant` | `default`, `flat` oder `outlined` |
| `title` | Titel, bis zu 160 Zeichen |
| `supporting-text` | Erläuterung, bis zu 500 Zeichen |
| `closable` | Nur `false`. Auf der statischen Website kann der Hinweis nicht geschlossen werden. |
| `aria-label` | Zugänglicher Name |

:::ui.alert
{"type":"warning","variant":"outlined","title":"Katalogadresse prüfen","supporting-text":"Legen Sie externe Adressen auf einen konkreten Commit fest.","closable":false,"aria-label":"Katalogadresse prüfen"}
:::

Die Lockdatei dieser Website schließt `type=success` und `closable=true` aus, weil die statische Laufzeitumgebung sie nicht unterstützt. Ein solcher Aufruf führt zum Build-Fehler `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME`. Die Kennung `id` setzt Docara selbst.

## Badge ui.badge

Kurze Kennzeichnung für Status, Typ oder Zahl.

```markdown
:::ui.badge
{"text":"Bezahlt","status":"success"}
:::
```

Ergebnis:

:::ui.badge
{"text":"Bezahlt","status":"success"}
:::

| Parameter | Wert |
| --- | --- |
| `text` | Beschriftung, bis zu 80 Zeichen |
| `status` | `info`, `success`, `warning` oder `error` geben die Bedeutung an. |
| `appearance` | `tonal` (Standard), `outline` oder `main`. `main` ist nur für einen Zähler mit Status `error` zulässig. |
| `scheme` | `neutral`, `primary`, `secondary`, `tertiary` oder `on-surface` |
| `size` | `1/3` (Standard), `1/2` oder `1` |
| `line` | `1/2`, `1`, `2` oder `text`. Die Zeilenhöhe verhindert, dass das Badge Text- oder Tabellenzeilen vergrößert. |
| `activity` | Prozessstatus: `running`, `waiting`, `done`, `stopped`, `failed`, `paused` oder `queued`. Das Badge ergänzt Symbol und Statuswort in der Seitensprache. |
| `icon`, `icon-position` | Symbolname und Position: `start` oder `end` |
| `icon-only` | Bei `true` ist nur das Symbol sichtbar. Der Text bleibt für Screenreader zugänglich. |
| `tight` | Bei `true` erhält das Badge schmale Innenabstände für enge Bereiche. |
| `aria-label` | Zugänglicher Name, bis zu 120 Zeichen |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

Für Badges im Fließtext eignet sich das [Inline-Badge von Docara](/de/components/inline/badge/) `:badge[...]`.

## Tag ui.tag

Ein Tag kennzeichnet Inhalte mit einem kurzen Begriff. Im Modus `checkbox` dient es als Filter, der sich durch Anklicken aktivieren und deaktivieren lässt.

```markdown
:::ui.tag
{"text":"Komponenten","kind":"checkbox","count":"12"}
:::
```

Ergebnis:

:::ui.tag
{"text":"Komponenten","kind":"checkbox","count":"12"}
:::

| Parameter | Wert |
| --- | --- |
| `text` | Beschriftung, bis zu 80 Zeichen |
| `kind` | `default` (Standard) für eine einfache Kennzeichnung, `checkbox` für einen Umschalter |
| `status` | `info`, `success`, `warning` oder `error` |
| `appearance` | `default`, `outline` oder `ghost` |
| `size` | `1/3`, `1/2` (Standard), `1`, `2` oder `3` |
| `height` | `low`, `default`, `high` oder `highest` |
| `inline` | Bei `true` steht das Tag innerhalb der Zeile eines anderen Elements. |
| `count` | Zahl nach der Beschriftung, etwa `12` oder `99+` |
| `disabled` | Bei `true` ist das Tag deaktiviert. |
| `aria-label` | Zugänglicher Name |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

Tags mit Schließen-Schaltfläche oder Menü werden von Docara hier nicht zugelassen. Die statische Website stellt dafür keinen Ereignisbehandler bereit.

## Tooltip ui.tooltip

Die Komponente zeigt die Hinweisblase des Frameworks mit kurzem Text, zweiter Zeile und Tastenkombination. Hier sehen Sie die Blase selbst, ohne das Element, über dem sie normalerweise erscheint.

```markdown
:::ui.tooltip
{"text":"Adresse kopieren","shortcut":"mod+c","arrow":"top-center"}
:::
```

Ergebnis:

:::ui.tooltip
{"text":"Adresse kopieren","shortcut":"mod+c","arrow":"top-center"}
:::

| Parameter | Wert |
| --- | --- |
| `text` | Haupttext, bis zu 160 Zeichen |
| `supporting-text` | Zweite Zeile, bis zu 300 Zeichen |
| `shortcut` | Tastenkombination, etwa `mod+c` oder `shift+/` |
| `appearance` | `dark` (Standard) oder `light` |
| `arrow` | Position der Spitze: `none` (Standard), `top-center`, `bottom-center`, `inline-start`, `inline-end`, `bottom-inline-start` oder `bottom-inline-end` |

Alle Tooltips in SIMAI Framework haben dieselbe Größe. Ein Parameter `size` führt daher zum Build-Fehler `FRAMEWORK_PROP_UNKNOWN`.

:::ui.tooltip
{"text":"Entwurf","supporting-text":"Nur Sie können diese Seite sehen.","appearance":"light","arrow":"inline-start"}
:::

## Avatar ui.avatar

Ein Avatar stellt eine Person oder Organisation mit Initialen, Symbol und einer optionalen Kennzeichnung in der Ecke dar.

```markdown
:::ui.avatar
{"heading":"Anna Smirnowa","hue":"auto","status":"online"}
:::
```

Ergebnis:

:::ui.avatar
{"heading":"Anna Smirnowa","hue":"auto","status":"online"}
:::

| Parameter | Wert |
| --- | --- |
| `heading` | Name für Initialen und zugängliche Beschriftung |
| `text` | Eigene Initialen anstelle der aus dem Namen abgeleiteten, bis zu 8 Zeichen |
| `icon` | Symbol anstelle der Initialen, etwa für einen Bot oder Dienst |
| `size` | `1/4`, `1/3`, `1/2`, `1` (Standard), `2` oder `3` |
| `shape` | `circle` (Standard) für Personen, `square` für Organisationen, Projekte oder Gruppen |
| `hue` | Initialenfarbe: `auto` leitet sie aus dem Namen ab. Alternativ ist ein Farbname wie `red`, `teal` oder `indigo` möglich. |
| `status` | Kennzeichnung in der Ecke: `online`, `away`, `offline`, `company`, `verified` oder `none` |
| `badge-count`, `badge-dot` | Zähler oder Punkt auf dem Avatar |
| `line` | `1/2`, `1` oder `2` für die Zeilenhöhe neben Text |
| `aria-label` | Zugänglicher Name |

:::ui.avatar
{"heading":"Dokumentationsteam","shape":"square","hue":"indigo","status":"verified"}
:::

## Fortschrittsbalken ui.progress-bar

Ein Fortschrittsbalken zeigt den erledigten Anteil einer Aufgabe oder die Auslastung eines bekannten Volumens, etwa des Speicherplatzes.

```markdown
:::ui.progress-bar
{"value":40,"label":"Ladevorgang","text-position":"top"}
:::
```

Ergebnis:

:::ui.progress-bar
{"value":40,"label":"Ladevorgang","text-position":"top"}
:::

| Parameter | Wert |
| --- | --- |
| `value` | Fortschritt in Prozent von 0 bis 100 |
| `label` | Beschriftung des laufenden Vorgangs |
| `value-text` | Eigener Werttext für Screenreader, etwa „3 von 8 Dateien“ |
| `text-position` | Prozentanzeige: `none` (Standard), `top` über dem Balken, `inline-end` am Zeilenende |
| `status` | Farbe: leer für die Primärfarbe des Themes, sonst `neutral`, `info`, `success`, `warning` oder `error` |
| `warning-at`, `error-at` | Prozentuale Schwellen, ab denen der Balken automatisch einen Warn- bzw. Fehlerzustand zeigt |
| `indeterminate` | Der Vorgang läuft, sein Umfang ist unbekannt. Ein Segment bewegt sich durch den Balken. |
| `paused` | Der Vorgang ist pausiert. |
| `meter` | Misst eine Auslastung wie Kontingent oder Speicherplatz. |
| `inline` | Kurzer Balken am Zeilenende, etwa in einer Tabellenzelle. Zusammen mit `meter` verwenden. |
| `size` | `1/3`, `1/2`, `1` (Standard), `2` oder `3` |
| `aria-label` | Zugänglicher Name |

:::ui.progress-bar
{"value":83,"label":"Speicher","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"Vorbereitung","indeterminate":true}
:::

## Linkkarte ui.reference-link

Die Linkkarte hebt den Verweis auf eine andere Seite stärker hervor als ein Textlink. Sie kombiniert Titel, kurzen Zusatz und Typsymbol.

```markdown
:::ui.reference-link
{"label":"Komponentenmodell","href":"/de/start/component-model/","text":"Einstieg"}
:::
```

Ergebnis:

:::ui.reference-link
{"label":"Komponentenmodell","href":"/de/start/component-model/","text":"Einstieg"}
:::

| Parameter | Wert |
| --- | --- |
| `label` | Name des Links |
| `href` | Ziel innerhalb der Website (`/…`, `./…`, `#…`) oder externe `https://…`-Adresse |
| `text` | Kurzer Zusatz neben dem Titel, etwa Abschnitt, Quelle oder Nummer |
| `appearance` | `card` (Standard) für eine eigenständige Karte, `inline` für einen Link im Text, `plain` für einen Link in einer eigenen Zeile |
| `icon` | Symbol vor dem Titel. Ohne Angabe verwendet die Karte einen Pfeil. |
| `target` | `_self` (Standard) oder `_blank` für einen neuen Tab |
| `state` | Ziel nicht verfügbar: `missing` für eine gelöschte Seite, `forbidden` bei fehlender Berechtigung. Der Link ist dann inaktiv. |
| `disabled` | Link deaktiviert |
| `size`, `line` | `1/2`, `1` oder `2` für die Feldgröße oder Zeilenhöhe, etwa in einer Tabellenzelle |
| `aria-label` | Zugänglicher Name |

:::ui.reference-link
{"label":"Alte Seite","state":"missing"}
:::

## Kopierschaltfläche ui.button-copy

Die Kopierschaltfläche kopiert einen Wert oder den Text eines Seitenelements, zeigt kurz ein Häkchen und meldet das Ergebnis an Screenreader.

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"Befehl kopieren"}
:::
```

Ergebnis:

:::ui.button-copy
{"value":"composer require simai/docara","label":"Befehl kopieren"}
:::

| Parameter | Wert |
| --- | --- |
| `value` | Zu kopierender Text |
| `target` | Alternativ zu `value`: `#id` des Seitenelements, dessen Text oder Feldwert kopiert wird. Geben Sie nicht zugleich `value` an. |
| `text` | Sichtbare Beschriftung. Ohne sie erscheint nur das Symbol. |
| `label` | Zugängliche Bezeichnung des Kopiervorgangs, etwa „Befehl kopieren“. Standard ist „Kopieren“. |
| `size` | `1/3`, `1/2`, `1` (Standard), `2` oder `3` |
| `appearance` | `ghost` (Standard), `outline`, `tonal` oder `plain` für ein Symbol ohne Hintergrund |
| `icon`, `success-icon` | Symbol vor dem Anklicken (`content_copy`) und nach erfolgreichem Kopieren (`check`) |
| `success-text`, `error-text` | Eigene Meldungen für Erfolg und Fehler |
| `duration` | Anzeigedauer des Ergebnisses in Millisekunden. Standard: 2000 |

:::ui.button-copy
{"value":"https://docara.io/","text":"Link kopieren","icon":"link","appearance":"tonal"}
:::

## Weitere Komponenten

- `ui.input`, `ui.checkbox`, `ui.dropdown` und `ui.list-item` (nur als Textvariante in `ui.dropdown`) werden ebenfalls mitgeliefert. Sie kommen in eigenen Website-Komponenten wie dem Installationsbefehls-Generator zum Einsatz. Siehe [Erweiterungsbeispiele](/de/examples/extensions/). Ein direkter Aufruf in Markdown ist nur zulässig, wenn die Lockdatei der Website ihn erlaubt.
- Die Framework-Tabs (`sf-tabs`) werden über die [Registerkarten](/de/components/blocks/tabs/) von Docara eingebunden. Ein direkter Aufruf von `ui.tabs` ist nicht zugelassen. Auch `ui.dataview` ist derzeit nicht zugelassen. Verwenden Sie hierfür die Docara-[Tabelle](/de/authoring/markdown/#tabellen).

`php vendor/bin/docara atlas --json` listet die verfügbaren Komponenten Ihrer Website auf. Einzelheiten zu einer Komponente zeigt `php vendor/bin/docara inspect smart ui.button --json`. Wie Smart-Komponenten aufgebaut sind und wie Sie eigene erstellen, erklärt [Smart-Komponenten in Docara](/de/development/smart-components/).

## Fehler

Ein ungültiger Aufruf bricht den Build ab. Häufige Ursachen:

| Code | Ursache |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Die Parameter enthalten ungültiges JSON. |
| `FRAMEWORK_PROP_UNKNOWN` | Die Komponente unterstützt diesen Parameter nicht. |
| `FRAMEWORK_PROP_ENUM_INVALID` | Der Wert gehört nicht zu den zulässigen Werten. |
| `FRAMEWORK_PROP_MANAGED` | Docara setzt den Parameter selbst, etwa `id`. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | Die Lockdatei schließt den Wert für die statische Website aus. |

Fehlercodes, Ursachen und Abhilfen finden Sie unter [Fehler in Seiten](/de/reference/errors/content/#komponenten-und-ihre-parameter).
