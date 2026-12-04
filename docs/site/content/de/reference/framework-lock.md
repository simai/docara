---
description: "Referenz zu simai-framework.lock.json: festgelegte Core- und Smart-Revisionen, Manifeste, Nutzungsregeln, Hashes und Asset-Pfade."
---

# Framework-Lockdatei

`simai-framework.lock.json` (Framework-Lock) verbindet die genauen Revisionen von Core und Smart mit der Identität der Registry, den Manifesten, Nutzungsregeln, Hashes und Asset-Pfaden. Neben Smart-Artefakten und Schriften legt die Datei das lokale Core-Laufzeitpaket fest: Bootstrap-JavaScript, erforderliche webpack- und Sprach-Chunks, Material Symbols, freigegebene Komponenten-Assets und die von Docara verwendeten Hilfsfunktionen.

## Warum es eine eigene Lockdatei gibt

Die Darstellungs-JSON legt das Aussehen einer Seite fest, kann aber keine neue Smart-Komponente freigeben. Welche Laufzeitfunktionen zur Verfügung stehen, bestimmt eine separate unveränderliche Eingabe, die sich prüfen und zwischen Builds vergleichen lässt.

`main`, `master`, `latest` und andere veränderliche Referenzen sind nicht zulässig. Vor der Veröffentlichung werden die lokal bereitgestellten Dateiinhalte anhand von SHA-256 geprüft. Das Laufzeitmanifest hält jeden relativen Distributionspfad und das nach Pfad sortierte Gesamtverzeichnis fest. Die Pfade bleiben relativ zu `distr`, weil Core verzögert geladene Chunks und Hilfsfunktionen von `window.sfPath` aus auflöst.

## Was zu prüfen ist

1. Die Lockdatei verwendet das Schema `docara.framework_lock.v1`.
2. Jede Revision ist unveränderlich.
3. Mitgeliefertes Manifest und Anbieterrevision stimmen mit der Lockdatei überein.
4. Der Asset-Plan enthält nur zugelassene Abhängigkeiten und dokumentierte Regeln für das Weglassen von Dateien.
5. Build und `verify-static` laufen mit denselben festgelegten Eingaben erfolgreich durch.

Ein Docara-Build benötigt weder jsDelivr noch Google Fonts oder andere externe Anbieter für Assets. Inter, Material Symbols, Core, Hilfsfunktionen und zugelassene Smart-Assets werden in `_docara/vendor` und `_docara/framework` veröffentlicht. Externe Links im Seiteninhalt bleiben gewöhnliche Links ohne Laufzeitabhängigkeit.

Ein Komponentenname oder eine vorhandene Laufzeitdatei reicht für die Freigabe nicht aus. Nötig sind ein vollständiger Vertrag zur Verwendung, Manifest, Abhängigkeiten, Renderer des Hosts, Barrierefreiheit, Tests und Nutzungsregeln für den einbindenden Dienst.

Den genauen Stand der Website finden Sie in `simai-framework.lock.json`, `build_<environment>.docara/resolved-page-plans.json` und `_docara/component-catalog.json`. Kopieren Sie Commits, Paar-IDs und Komponentenlisten nicht in eine manuell gepflegte Referenz. Die generierten Dateien geben den tatsächlichen Stand des jeweiligen Builds wieder.

Zu den vom Framework bereitgestellten Funktionen gehören auch interaktive Core-Komponenten. Beispielsweise unterstützt `sf-scrollbar` die Modi `overlay`, `persistent`, `standard` und `hidden`. Docara wählt den Modus mit `layout.scrollbar.preset`, ohne die Implementierung der Bildlaufleiste zu kopieren.

## Felder der Datei

`docara init` erzeugt die Datei mit dem Projekt. Sie wird normalerweise nicht von Hand bearbeitet, da der Build die festgelegten Dateien anhand ihrer Hashes prüft. Die Tabellen zeigen, was die Datei festschreibt.

### Version und Build von SIMAI Framework

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### Dateien und Ressourcen

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### Symbole und Schriften

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### Komponentenbeschreibungen

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## Smart-Komponenten prüfen

Welche Funktionen tatsächlich unterstützt werden, zeigen `docara atlas --json` und `docara inspect smart <id> --json`. Die gemeinsame Kennung lautet `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1`. Kompatibilitätsalias für den Speicher, Anbieteradapter und Vorlagen-ABI werden getrennt ausgewiesen.

Für Formulare sind `ui.input`, `ui.dropdown` und `ui.checkbox` freigegeben. Ein Dropdown mit Einträgen hängt von einer exakt festgelegten, auf Text beschränkten Version von `ui.list-item` ab. Die Freigabe gilt nicht für verwandte Symbole, Avatare oder Tags.

Vor der Veröffentlichung jeder Smart-Komponente werden Schema, Herkunft, Namensraum, Vorlage, Assets, Hydrierung und Hashes geprüft.

## Ersatz für den Browserspeicher

Verwendet die festgelegte Core-Version den Browserspeicher, kann die Integrationsschicht für die aktuelle Seite einen begrenzten Ersatz im Arbeitsspeicher bereitstellen. Dieser ist nicht dauerhaft und stellt keine eigene Implementierung von SIMAI Framework dar.

## Geltungsbereich

Die Framework-Lockdatei belegt den begrenzten Nutzungsvertrag eines konkreten Builds. Das Vorhandensein einer Datei im lokalen Paket erlaubt noch keinen Aufruf einer beliebigen Framework-Komponente. Die Lockdatei bescheinigt weder die Einsatzreife des gesamten Ökosystems noch Produktionsreife, eine öffentliche Freigabe oder das Recht, weitere Dateien aus den Quellpaketen zu verbreiten.

## Siehe auch

- [JSON-Schemas](/de/reference/schemas/)
- [Docara aktualisieren](/de/build/update/): Änderung der festgelegten Version
- [Smart-Komponenten](/de/development/smart-components/): Freigabe über die Lockdatei
