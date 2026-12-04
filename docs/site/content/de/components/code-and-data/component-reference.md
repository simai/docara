---
description: "Die Komponentenreferenz liest beim Build Attribute, Ereignisse, Methoden, CSS-Variablen und Angaben zur Barrierefreiheit aus den Manifesten. Ein Sprachwörterbuch liefert die Übersetzungen."
---

# Komponentenreferenz

Die Referenz zeigt Tag, Attribute, Ereignisse, Methoden, CSS-Variablen und Angaben zur Barrierefreiheit. Der Build liest die Manifeste der Komponente. So entspricht die Dokumentation der ausgelieferten Version. Platzieren Sie den Block auf der Komponentenseite unter „Parameter“ oder „Referenz“.

## Beispiel

:::example {label="Komponentenreferenz"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## Syntax

```markdown
:::component_reference {component=sf-view-table}
:::
```

- Lassen Sie den Block leer. Der Build ermittelt den Inhalt.
- `component` bezeichnet den Tag der Komponente. Der Build sucht im Projektverzeichnis `components/` nach `components/<Verzeichnis>/smart.manifest.json` und, falls vorhanden, `components/<Verzeichnis>/component.json`. Der Verzeichnisname entspricht dem Tag ohne `sf-`: bei `sf-view-table` also `components/view-table/`, bei `demo-counter` entsprechend `components/demo-counter/`. Das Verzeichnis `smart/` in einem Release von SIMAI Framework oder einem Komponentenset folgt diesem Aufbau und kann unverändert kopiert werden.
- Das Manifest muss denselben Tag (`custom_element`) beschreiben. Andernfalls bricht der Build ab.

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  ru/
    lang.json
    component-reference.json
```

## Inhalt der Referenz

| Abschnitt | Quelle |
| --- | --- |
| `overview` | Tag, `summary`, `id`, `version` und `lifecycle` aus dem Manifest |
| `attributes` | `inputs.properties`: Typ oder zulässige Werte, Standardwert und `description`. Pflichtattribute stammen aus `inputs.required`. |
| `events` | `events`: Ereignisdaten `detail` aus `payload` und `summary`. Frühere Namen mit `alias_of` stehen unter der Tabelle. |
| `methods` | `methods`: Argumente, `returns` und `summary` |
| `css` | `css-variables` aus `component.json`: Name und Typ |
| `accessibility` | `accessibility`: Rolle, zugänglicher Name, Tastaturbedienung und Fokusverhalten |

Beschreibungen, die nur den Namen wiederholen, etwa „Public runtime method reset.“, entfallen. Fehlt ein Abschnitt im Manifest, bleibt seine Überschrift sichtbar. Darunter weist ein Text darauf hin, dass der Abschnitt im Manifest nicht deklariert ist.

## Varianten

### Einzelne Abschnitte anzeigen

`sections` bestimmt Auswahl und Reihenfolge. Bei mehreren Abschnitten erhält jeder außer `overview` eine Überschrift der dritten Ebene. Ein einzelner Abschnitt hat keine eigene Überschrift. Diese setzt der Seitenautor.

:::example {label="Nur Ereignisse"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## Übersetzung

Die Manifesttexte sind auf Englisch verfasst. Für eine lokalisierte Referenz legen Sie `component-reference.json` neben `lang.json` im Inhaltsordner der Sprache ab:

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "Aktueller Wert.",
        "css:--demo-counter-gap": "Abstand zwischen Feld und Schaltflächen."
    }
}
```

- Der Schlüssel entspricht dem exakten Text im Manifest, der Wert seiner Übersetzung. Backticks im übersetzten Text kennzeichnen Code.
- CSS-Variablen in `component.json` haben keine Beschreibung für Leser. Geben Sie diese unter `css:<Variablenname>` an. Ohne Wörterbuch bleibt die Beschreibungsspalte leer.
- Für Sprachen ohne Wörterbuch erscheinen die Texte aus dem Manifest unverändert.
- Docara prüft das Wörterbuch bei jedem Build. Fehlt die Übersetzung eines angezeigten Texts, bricht der Build mit `COMPONENT_REFERENCE_TRANSLATION_MISSING` ab und nennt die ersten betroffenen Texte. Enthält das Wörterbuch einen Text, den kein Block mehr anzeigt, bricht der vollständige Build mit `COMPONENT_REFERENCE_TRANSLATION_STALE` ab. Entfernen Sie den Eintrag oder passen Sie ihn an den neuen Manifesttext an. Beim Bauen einer einzelnen Seite entfällt die Prüfung auf veraltete Einträge, da nur diese Seite berücksichtigt wird.

Überschriften wie „Attribute“, „Standardwert“ und „Beschreibung“ stammen aus den Schlüsseln `reference.*` in [`lang.json`](/de/reference/lang-json/) und können dort angepasst werden.

## Barrierefreiheit

- Attribute, Ereignisse, Methoden und CSS-Variablen erscheinen in Tabellen mit Spaltenüberschriften.
- Tag, Vertrag und Angaben zur Barrierefreiheit sind als Definitionslisten aufgebaut. Screenreader lesen jeweils Bezeichnung und Wert.
- Die Abschnittsüberschriften erscheinen im Inhaltsverzeichnis der Seite.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `component` (erforderlich) | Zeichenkette | — | Tag der gewünschten Komponente, etwa `sf-view-table`. Die Manifeste stammen aus `components/<Verzeichnis>/`. |
| `sections` | Zeichenkette | `overview,attributes,events,methods,css,accessibility` | Kommagetrennte Auswahl in der gewünschten Reihenfolge: `overview`, `attributes`, `events`, `methods`, `css`, `accessibility`. Ohne Angabe erscheinen alle Abschnitte. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Fehler in Seiten und Markdown](/de/reference/errors/content/)
- [Oberflächentexte in lang.json](/de/reference/lang-json/)
