---
description: "Was Docara leistet, welche Voraussetzungen und Grenzen es gibt und wie sich Docara von VitePress, Docusaurus und MkDocs unterscheidet."
tags: [docara, überblick, vergleich, vitepress, docusaurus, mkdocs, voraussetzungen]
---

# Was ist Docara?

Docara erzeugt statische Dokumentationswebsites. Sie schreiben die Seiten in Markdown und pflegen die Einstellungen in kleinen JSON-Dateien. Daraus entstehen Menü, Suche, Inhaltsverzeichnisse, Links zu benachbarten Seiten, interaktive Beispiele und eine einheitliche Oberfläche aus Komponenten des [SIMAI Framework](https://github.com/simai/ui). Die fertigen HTML-, CSS- und JavaScript-Dateien können Sie auf jedem statischen Webhost veröffentlichen.

Docara ist als quelloffenes Composer-Paket `simai/docara` unter der Apache-Lizenz 2.0 erhältlich. Aus denselben Quellen können Sie auch eine Landingpage erstellen. Für jede Seite stehen die Ansichten Dokumentation (`docs`) und Landingpage (`landing`) bereit.

## Wann eignet sich Docara?

- Ihr Team arbeitet mit PHP und Composer und möchte weder eine eigene Oberfläche noch einen zusätzlichen Frontend-Build pflegen.
- Die Website soll vollständig aus Dateien im Repository entstehen und als statischer Ordner ohne Datenbank und serverseitigen Code veröffentlicht werden.
- Sie brauchen strenge Prüfungen. Unbekannte Einstellungen und ungültige Komponentenparameter stoppen den Build. [`verify-static`](/de/build/verify/) findet vor der Veröffentlichung defekte Links, fehlende Sprungmarken und fehlende Dateien im Ausgabeordner.
- Ihre Website benötigt mehrere Sprachen, darunter auch Schriften mit Leserichtung von rechts nach links. Jede Sprache erhält ihren eigenen Seitenbaum, eigene Oberflächentexte und eigene URLs.
- Die Oberfläche soll zu anderen Produkten passen, die das SIMAI Framework verwenden.

## Grenzen

- **Statische Websites.** Auf dem Webhost läuft kein projektspezifischer PHP-Code. Formulare, Anmeldung und andere serverseitige Funktionen gehören daher nicht zum Lieferumfang.
- **HTML und Skripte in Seiten.** Docara entfernt direkt in Markdown eingebettetes HTML. Erweiterungen binden Sie als geprüfte Komponenten mit definierten Parametern ein.
- **Eine Dokumentationsversion pro Build.** Jede weitere Produktversion braucht eine eigene Websitevariante mit eigenem Ausgabeordner. Ein Versionsumschalter ist nicht eingebaut.
- **Einfache Suche.** Die Suche läuft im Browser und gleicht Wortanfänge ab. Sie korrigiert keine Tippfehler und führt Wörter nicht auf ihre Stammform zurück. Synonyme können Sie als Schlagwörter einer Seite hinterlegen.
- **Begrenzter Komponentenumfang.** Zur Verfügung stehen die Komponenten aus dem [Katalog](/de/components/). Entwickler können [eigene Komponenten mit geprüften Parametern hinzufügen](/de/development/smart-components/).
- **Sprachen der Vorlagen.** Die Vorlage `showcase` gibt es derzeit nur auf Russisch. `minimal` erzeugt eine englische oder russische Website.

## Voraussetzungen

Der Computer oder Server, der die Website baut, benötigt:

- PHP ab Version 8.2 mit `ctype`, `dom`, `intl`, `json`, `libxml` und `mbstring`;
- Composer;
- Node.js ab Version 20, über den Befehl `node` erreichbar. Befehle ohne Website-Build funktionieren auch ohne Node.js.

Das Docara-Paket enthält bereits eine festgelegte Version des SIMAI Framework. Auf dem Webhost genügt ein Webserver für statische Dateien. PHP, Composer oder Node.js werden dort nicht benötigt.

Leser benötigen einen modernen Browser. Docara und SIMAI Framework verwenden Funktionen, die Chromium, Gecko und WebKit unterstützen. Funktionen einzelner Browser ergänzen die Oberfläche, ohne für die Bedienung erforderlich zu sein.

## Vergleich mit anderen Generatoren

Alle vier Werkzeuge bauen aus Markdown eine statische Dokumentationswebsite. Unterschiede liegen vor allem in der Build-Umgebung und den Erweiterungsmöglichkeiten.

| | Docara | VitePress | Docusaurus | MkDocs |
| --- | --- | --- | --- | --- |
| Build-Umgebung | PHP, Composer und Node.js | Node.js | Node.js | Python |
| Seitenformat | Markdown und JSON-Einstellungen | Markdown mit Vue-Komponenten | Markdown und MDX mit React-Komponenten | Markdown und YAML-Einstellungen |
| Oberfläche | SIMAI Framework | Standardtheme für Vue | Standardtheme für React | Themes wie Material for MkDocs |
| Erweiterungen | geprüfte Komponenten mit definierten Parametern | Vue-Komponenten und Vite-Plugins | Plugins und React-Komponenten | Python-Plugins |
| Dokumentationsversionen | eigener Build je Version | manuell | integriert | Plugins von Drittanbietern |
| Suche | integriert, im Browser | integriert oder externer Dienst | externer Dienst oder Plugins | integriert, im Browser |

Docara eignet sich für Projekte, die bereits PHP und SIMAI Framework nutzen oder strenge Build-Prüfungen höher gewichten als frei eingebettetes JavaScript. Wenn Ihr Team mit Vue oder React eigene interaktive Komponenten in Seiten einbauen möchte, passen VitePress oder Docusaurus besser. Für ein Python-Team liegt MkDocs näher.

## Siehe auch

- [Erste Schritte](/de/start/) – vom Kennenlernen bis zum ersten Build
- [Schnellstart](/de/start/quick-start/) – in vier Schritten zur ersten Website
- [Projektdateien](/de/start/project-files/) – Aufbau eines Projekts
- [Wie Komponenten funktionieren](/de/start/component-model/) – Markdown und Komponenten
