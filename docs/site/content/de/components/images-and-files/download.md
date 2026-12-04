---
description: "Bieten Sie eine Datei zum Download an und zeigen Sie vorab Name, Format, Größe und Prüfsumme."
---

# Download

Der Block stellt die Datei mit einer eindeutigen Download-Aktion bereit. Name, Format, Größe und bei Bedarf die Prüfsumme sind vor dem Herunterladen sichtbar.

## Beispiel

:::example {label="Download"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 kB"}
[Docara-Logo herunterladen](../../../assets/docara-mark.svg)
:::
```
:::

## Syntax

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4,8 MB"}
[Archiv herunterladen](../../../files/archive.zip)
:::
```

- Der Block enthält genau einen Markdown-Link auf die Datei. Fehlt der Link, bricht der Build ab.
- Der Linktext beschriftet die Schaltfläche. Nennen Sie Aktion und Datei.
- Alle Parameter sind optional. Ohne Parameter erscheint eine einzelne Download-Schaltfläche.

## Varianten

### Dateiinformationen

`title`, `format`, `file_size` und `checksum` erscheinen neben der Schaltfläche. Geben Sie nur überprüfte Werte an.

:::example {label="Mit Prüfsumme"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 kB" checksum="SHA-256: 061e…fa90"}
[Herunterladen und prüfen](../../../assets/docara-mark.svg)
:::
```
:::

### Aktion

`action=download` bietet die Datei zum Speichern an, `action=open` öffnet sie im Browser. Letzteres eignet sich für PDFs und Bilder.

:::example {label="Im Browser öffnen"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[Docara-Logo öffnen](../../../assets/docara-mark.svg)
:::
```
:::

## Barrierefreiheit

- Die Schaltfläche ist ein Link. Tab setzt den Fokus darauf, Enter aktiviert ihn.
- Screenreader verwenden den Linktext als Namen. Schreiben Sie beispielsweise „Dokumentationsarchiv herunterladen“.
- Format und Größe stehen als Text neben der Schaltfläche. Leser erfahren so vor dem Anklicken, was sie herunterladen.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `title` | Zeichenkette | — | Angezeigter Dateiname. Der alte Name `name` wird mit einer Warnung akzeptiert. |
| `format` | Zeichenkette | — | Dateiformat, etwa `PDF` oder `ZIP`. |
| `file_size` | Zeichenkette | — | Dateigröße, etwa `2 MB`. Der alte Name `size` wird mit einer Warnung akzeptiert. |
| `checksum` | Zeichenkette | — | Prüfsumme zur Überprüfung der Datei. |
| `action` | `download`, `open` | `download` | `download` lädt die Datei herunter, `open` öffnet sie im Browser. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Link-Schaltfläche](../../inline/button/) für eine Aktion ohne Dateiinformationen
- [Abbildung](../figure/)
- [Links und Bilder](/de/authoring/markdown/#links-und-bilder)
