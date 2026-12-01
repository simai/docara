---
description: "Eine eigene interaktive Komponente über den Ordner smart/ mit Manifest, Vorlage, Skript und Styles einbinden."
---

# Eine eigene Projektkomponente

Wo die eingebauten Blöcke nicht ausreichen, kann eine Website eigene Komponenten verwenden. Dieses Beispiel zeigt
einen Generator für Installationsbefehle, einen Tarifrechner und Links in der Fußzeile.
Alle drei liegen im Ordner `smart/` der Website. Docara selbst bleibt unverändert.

::::example {src="/de/project-demos/" label="Ergebnis"}
### Markdown der Seite

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### view/default.json

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

Wählen Sie im Beispielfenster ein anderes System oder eine andere Version. Der Installationsbefehl passt
sich sofort an. Über „Kopieren“ übernehmen Sie ihn in die Zwischenablage.

## Funktionsweise

1. Jede Komponente hat unter `smart/` einen Ordner mit einem Namen wie `project.name`.
2. `manifest.json` beschreibt Parameter (`props`), Steckplätze für untergeordnete
   Elemente (`slots`) sowie Style- und Skriptdateien der Komponente.
3. `view/default.json` setzt die Komponente aus fertigen Elementen des SIMAI Framework
   zusammen: Listen mit `ui.dropdown`, Eingabefelder mit `ui.input` und Kontrollkästchen
   mit `ui.checkbox`. Lokalisierte Texte liegen in einer benachbarten Ansichtsdatei.
   Die deutsche Seite wählt `view/de.json` mit `"view":"de"`.
4. `template/default.php` enthält das Markup, das Docara beim Build ausgibt. Ein Skript aus
   `assets/` ergänzt das interaktive Verhalten im Browser.

Auf einer Seite rufen Sie die Komponente wie eine Komponente des SIMAI Framework auf:

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## Was Sie anpassen können

| Datei | Inhalt |
|---|---|
| `manifest.json` | Parameter und zulässige untergeordnete Elemente |
| `view/default.json` | Verwendete Elemente und ihre Beschriftungen |
| `template/default.php` | Markup um die Elemente |
| `assets/*.css`, `assets/*.js` | Aussehen und Verhalten im Browser |

Die Beispielkomponenten senden keine Daten über das Netzwerk. Der Generator
stellt nur den Befehl zusammen, der Rechner ermittelt den Gesamtbetrag im Browser.

## Siehe auch

- [Komponenten des SIMAI Framework](/de/components/simai-framework/smart-ui/)
- [Fußzeile](../region-footer/)
