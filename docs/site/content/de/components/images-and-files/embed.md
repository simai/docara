---
description: "Videos, Karten und andere externe Inhalte mit anpassbarem Seitenverhältnis und Laden nach Zustimmung des Lesers einbetten."
---

# Eingebetteter Inhalt

Der Block zeigt Videos, Karten oder andere vertrauenswürdige Inhalte in einem Frame mit festem Seitenverhältnis. Die externe Website erhält erst eine Anfrage, wenn der Leser den Inhalt lädt.

## Beispiel

:::example {label="Eingebettetes Video"}
```markdown
:::embed {provider=video label="Externe Demo"}
[Eingebetteten Inhalt öffnen](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## Syntax

```markdown
:::embed {provider=map ratio=4/3 label="Interaktive Karte"}
[Karte öffnen](https://www.openstreetmap.org/export/embed.html)
:::
```

- Der Block enthält einen Markdown-Link. Die Adresse ist das einzubettende Ziel. Der Linktext beschriftet die Schaltfläche zum Laden.
- Der Build prüft die Adresse. Bei einer unzulässigen Adresse bricht er mit `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` ab.

## Varianten

### Anbieter

`provider` legt fest, welche Adressen zulässig sind:

| `provider` | Zulässige Adressen |
| --- | --- |
| `generic` | Nur ein Pfad dieser Website ab dem Stamm, etwa `/demo/widget/` |
| `video` | Nur `https` auf `youtube.com`, `www.youtube.com`, `youtube-nocookie.com`, `www.youtube-nocookie.com` oder `player.vimeo.com` |
| `map` | Nur `https` auf `openstreetmap.org` oder `www.openstreetmap.org` |
| `external` | Beliebige `https`-Adresse, nur mit `consent=required` |

:::example {label="Karte und externes Widget"}
```markdown
:::embed {provider=map ratio=4/3 label="Interaktive Karte"}
[Karte öffnen](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="Externes Widget"}
[Externes Widget öffnen](https://example.com/)
:::
```
:::

### Seitenverhältnis

`ratio` legt das Seitenverhältnis des Frames fest. Der Block reserviert den Platz sofort, sodass sich das Layout beim Laden nicht verschiebt.

## Zustände

### Vor der Zustimmung

Bei `consent=required` erscheint zunächst eine Ladeschaltfläche. Ein Klick lädt den Frame an derselben Stelle.

### Sofort

`consent=none` lädt den Inhalt beim Öffnen der Seite. Das ist nur für Adressen derselben Website zulässig. Videos, Karten und externe Widgets werden erst auf Anforderung geladen.

## Barrierefreiheit

- Vor dem Laden erscheint eine mit dem Linktext beschriftete Schaltfläche. Sie ist mit Tab erreichbar.
- `label` gibt dem Frame einen Namen für Screenreader. Die Beschriftung ist auf der Seite nicht sichtbar. Geben Sie sie immer an, damit der Frame einen zugänglichen Namen hat.
- Der Frame ist isoliert. Die eingebettete Website hat keinen Zugriff auf die Dokumentationsseite.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | Inhaltstyp: `generic` für eine Seite, `video` für Video, `map` für Karten, `external` für einen externen Dienst. |
| `id` | Zeichenkette | — | Anker für Links auf den Block in der Form `#id`. Zulässig sind lateinische Buchstaben, Ziffern, Punkt, Bindestrich und Unterstrich. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Seitenverhältnis des Frames. |
| `label` | Zeichenkette | `Embedded content` | Zugänglicher Name des eingebetteten Inhalts. Der alte Name `title` wird mit einer Warnung akzeptiert. |
| `consent` | `required`, `none` | `required` | Bei `required` lädt der Inhalt nach Zustimmung des Lesers, bei `none` sofort. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Isoliertes HTML](../../code-and-data/html/)
- [Abbildung](../figure/)
- [Sicherheit](/de/reference/security-and-errors/)
