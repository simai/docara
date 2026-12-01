---
description: "Docara-Glossar: Lockdatei, Manifest, Preset, Smart-Komponente, Build-Protokoll und weitere Begriffe aus der Dokumentation und den Fehlermeldungen."
tags: [glossary, terms, lock, manifest, preset]
---

# Glossar

Einige Docara-Begriffe sind auch im Deutschen auf Englisch angegeben, weil sie so in Dateien, Konfigurationsfeldern und Meldungen erscheinen. Hier finden Sie ihre Bedeutung und Links zur ausführlichen Beschreibung. Weitere Nachschlagewerke stehen in der [Referenz](/de/reference/).

## Projekt und Konfiguration

- **Projektvorlage (template)** – Dateisatz, aus dem `docara init` ein Projekt erstellt, beispielsweise `minimal` oder `showcase`. Siehe [Vorlagen und Umgebung](/de/start/templates/).

- **Seitenmetadaten (Frontmatter)** – Block zwischen zwei Zeilen mit `---` am Anfang einer Markdown-Datei. Enthält Titel, Beschreibung, Schlagwörter und weitere Schlüssel. Siehe [Markdown](/de/authoring/markdown/#seitenmetadaten).

- **Begleitdatei (sidecar, `<page>.page.json`)** – optionale JSON-Datei neben einer Markdown-Seite mit Einstellungen, die nur für diese Seite gelten. Siehe [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/).

- **Seitentyp (preset)** – `docs` steht für Dokumentationsseiten mit Menü und Inhaltsverzeichnis, `landing` für Landingpages ohne diese Elemente. Siehe [Layoutbereiche](/de/settings/layout-and-regions/#zwei-seitenansichten).

- **Zurücksetzen (`$reset`)** – Schlüssel, der die geerbten Werte eines Einstellungszweigs löscht. Siehe [Beispiele zur Vererbung und zum Zurücksetzen](/de/settings/levels-and-inheritance/#beispiele-für-vererbung-und-zurücksetzen).

- **Schema** – JSON-Schema, dessen Vorgaben eine Konfigurationsdatei erfüllen muss. Das Feld `schema` benennt es. Siehe [JSON-Schemas](/de/reference/schemas/).

- **Route und Slug** – Pfad der Seite auf der Website. Die Route folgt standardmäßig dem Pfad der Markdown-Datei. Mit `slug` in der Begleitdatei lässt sich eine andere Route angeben. Siehe [Menü und Abschnitte](/de/authoring/navigation/).

- **base_url und site_url** – Pfad, unter dem die Website auf dem Server liegt, und vollständige öffentliche Adresse. Siehe [Websiteadresse und Suchmaschinen](/de/settings/site-address/).

- **Sprache (locale)** – Sprache der Website, angegeben durch ein BCP-47-Tag wie `ru`, `en` oder `fr-CA`. Eine **Ausweichsprache (fallback)** liefert fehlende Oberflächentexte. Siehe [Mehrsprachige Website](/de/authoring/multilingual-site/).

- **Dateieigentum (ownership)** – Verzeichnis in `.docara/engine/ownership.json`, das die vom Docara-Paket verwalteten Dateien (**package-owned**) und die vom Projekt verwalteten Dateien (**project-owned**) unterscheidet. Ein Docara-Update ändert nur Paketdateien. Siehe [Docara aktualisieren](/de/build/update/).

- **Weiterleitung (redirect)** – Seite unter einer früheren Adresse, die zur neuen Adresse weiterleitet. Siehe [Weiterleitungen](/de/authoring/redirects/).

## Komponenten und Oberfläche

- **SIMAI Framework** – Oberflächenbibliothek, aus deren Komponenten Docara die Website zusammensetzt. Das Docara-Paket enthält eine genau festgelegte Version.

- **Framework-Lockdatei (`simai-framework.lock.json`)** – Datei mit der genauen Version von SIMAI Framework, den Komponentenbeschreibungen und Hashes der verwendeten Dateien. Siehe [Framework-Lockdatei](/de/reference/framework-lock/).

- **Manifest** – maschinenlesbare Beschreibung einer Smart-Komponente mit Parametern, Zuständen, Vorlagen, Assets und Version. Der Build prüft den Komponentenaufruf anhand des Manifests. Siehe [Smart-Komponenten](/de/development/smart-components/).

- **Smart-Komponente** – eigenständiges Oberflächenelement mit Manifest, zum Beispiel `ui.button` oder `docara.navigation`. Siehe [Smart-Komponenten ui.*](/de/components/simai-framework/smart-ui/).

- **Typisierte Docara-Komponente (typed)** – Docara-Block mit fester Syntax und geprüften Parametern, etwa `:::card` oder `:::steps`. **Inline-Komponenten** stehen innerhalb einer Textzeile, etwa `:badge[...]`. Siehe [Wie Komponenten funktionieren](/de/start/component-model/).

- **Parameter und Slots (props, slots)** – benannte Werte eines Komponentenaufrufs, etwa `type=info`, und Plätze für untergeordnete Inhalte wie den Text einer Schaltfläche. Der Build prüft beides anhand der Komponentenbeschreibung.

- **Namensraum und Anbieter (namespace, provider)** – Präfix des Komponentennamens, etwa `ui.`, `docara.` oder der Projektname, und die für alle Komponenten mit diesem Präfix zuständige Stelle. Siehe [Smart-Komponenten](/de/development/smart-components/).

- **Renderer** – Teil des Builds, der Markdown oder einen Komponentenaufruf in HTML umwandelt.

- **Natives Markdown** – gewöhnliches Markdown ohne Komponenten: Überschriften, Listen, Links, Tabellen, Code und Fußnoten.

- **Komponentenstatus (lifecycle)** – `supported` für verfügbare Komponenten, `admission_pending`, `framework_gap` oder `deferred` für noch nicht freigegebene Komponenten. Siehe [Komponentenkatalog](/de/components/).

- **Komponentenfreigabe (admission)** – Prüfung, nach der eine Komponente von SIMAI Framework in Docara verwendet werden darf. Beschreibung, Parameter, Vorlagen und Beispiele werden mit der festgelegten Framework-Version abgeglichen. Bis zur Freigabe lautet der Status `admission_pending`.

- **Layout** – Aufbau der Seite mit ihren Bereichen und deren Inhalt. Die fünf **Layoutbereiche (regions)** heißen `header`, `sidebar`, `main`, `outline` und `footer`. **Abschnitte (sections)** füllen einen Bereich, **Blöcke (blocks)** füllen einen Abschnitt. Siehe [Layoutbereiche](/de/settings/layout-and-regions/).

- **View Tree** – prüfbarer Auszeichnungsbaum eines Layouts oder Abschnitts. Er verwendet freigegebene Tags, Attribute und Hilfsklassen von SIMAI Framework anstelle von beliebigem HTML. Siehe [Oberfläche zusammensetzen](/de/development/composition/).

- **Ansicht (view)** – registrierte Ausgabevariante einer Komponente oder eines Abschnitts als Vorlage oder Auszeichnungsbaum. Beispielsweise bietet `docara.navigation` die Ansichten `header`, `tree` und `compact`. Siehe [Oberfläche zusammensetzen](/de/development/composition/).

- **Seitenrahmen (shell)** – gemeinsame Elemente um den Seitentext: Kopfzeile, Menü, Inhaltsverzeichnis, Suche und Fußzeile. Das Projekt kann sie über Bindungen ersetzen. Siehe [Oberfläche zusammensetzen](/de/development/composition/#bestandteile-der-seitenschale).

- **Datenbindung (binding)** – Datenquelle für eine Smart-Komponente des Seitenrahmens, etwa der Menübaum für `docara.navigation`.

- **Atlas** – Verzeichnis der im Projekt verfügbaren Layouts, Abschnitte, Blöcke, Ansichten und Bindungen. `docara atlas` gibt es aus. Siehe [Oberfläche zusammensetzen](/de/development/composition/).

- **Hero und Surface** – der Einstiegsbereich einer Landingpage und ein gestalteter Streifen um einen Seitenabschnitt. Ein **Overlay** ist eine abdunkelnde Ebene über dem Hintergrundbild, die den darüberliegenden Text lesbar hält. Siehe [Hero](/de/components/layout/hero/) und [Surface](/de/components/layout/surface/).

## Build und Prüfung

- **Build-Umgebung (environment)** – Name nach `build`, etwa `local` oder `production`. Die Ausgabe liegt in `build_<Umgebung>`. Production ist die öffentliche Website im Betrieb, Staging eine Testkopie vor der Veröffentlichung. Siehe [Website bauen](/de/build/php-only/).

- **Asset** – Datei, die eine Seite zusätzlich zum HTML benötigt, etwa ein Stylesheet, Skript, eine Schrift oder ein Bild. Der Build kopiert die verwendeten Assets in die Ausgabe und erfasst ihre Hashes.

- **Laufzeit (runtime)** – CSS und JavaScript von SIMAI Framework und seinen Komponenten, die im Browser des Lesers laufen. Die Framework-Lockdatei legt die Version fest.

- **Revision** – bestimmter Stand des Quellcodes in Git, identifiziert durch einen Commit-Hash. Der Framework-Lock hält die Revisionen von SIMAI Framework fest.

- **Artefakt (artifact)** – fertiges Ergebnis eines Liefer- oder Buildschritts, etwa Komponentendateien aus der Framework-Auslieferung, ein Seitenplan oder ein Seitendokument.

- **Kanonische Adresse (canonical)** – maßgebliche Seitenadresse für Suchmaschinen. Docara trägt sie in jede Seite ein und gibt sie mit `site_url` als vollständige URL aus. Siehe [Websiteadresse und Suchmaschinen](/de/settings/site-address/).

- **Build-Protokoll (receipt)** – Verwaltungsdatei in `build_<Umgebung>.docara/` neben der Ausgabe. Sie hält fest, was aus welchen Eingaben gebaut wurde. `verify-static`, `build --page` und `inspect` lesen diese Protokolle.

- **Aufgelöster Seitenplan (resolved page plan)** – endgültige Seiteneinstellungen nach der Vererbung einschließlich ihrer Herkunft. Siehe [JSON-Schemas](/de/reference/schemas/#seitenplan-nach-dem-build).

- **Herkunft (provenance)** – Aufzeichnung der Datei, aus der jeder einzelne Einstellungswert stammt. Siehe [Herkunft eines Werts](/de/settings/levels-and-inheritance/#woher-ein-wert-stammt).

- **Composition Recipe und Composition Document** – Seitenbeschreibung, die Docara an den Builder von SIMAI Framework übergibt, und der fertige Seitenbaum, den der Builder zurückgibt. Siehe [Architektur](/de/development/architecture/).

- **verify-static** – Befehl zum Prüfen des Ausgabeverzeichnisses: Seiten, Links und Sprungziele, Assets, Suche und Build-Protokolle. Siehe [Build prüfen](/de/build/verify/).

- **Fail closed** – Grundsatz, nach dem der Build bei ungültigen Eingaben stoppt, statt die Absicht des Autors zu erraten. Siehe [Sicherheit](/de/reference/security-and-errors/).

- **Hash (SHA-256)** – Fingerabdruck des Dateiinhalts, anhand dessen der Build Änderungen erkennt.

## Entwicklung

- **Probelauf und hashgebundene Anwendung (dry-run, hash-bound apply)** – Ein Befehl zeigt zunächst seinen Änderungsplan und dessen Kennung. Anschließend lässt sich genau dieser Plan ausführen. Geänderte Eingaben verhindern die Anwendung. Siehe [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/).

- **Vorschau (preview)** – Ausgabe einer Seite, eines Bereichs oder einer Komponente zur Prüfung in `.docara-preview/`. Sie ist nicht zur Veröffentlichung bestimmt und wird von `verify-static` abgelehnt. Siehe [Oberfläche zusammensetzen](/de/development/composition/#vorschau).

- **Fixture** – überprüfbares Referenzbeispiel für einen Komponentenaufruf, mit dessen Ergebnis Tests ihre Ausgabe vergleichen.

- **SDK und MCP** – Befehle für Entwickler und KI-Agenten (`inspect`, `schema`, `scaffold`, `validate`, `preview`, `test`, `qa`) und ein optionaler Adapter, der dieselben Befehle über das MCP-Protokoll bereitstellt. Siehe [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/).
