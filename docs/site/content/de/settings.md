---
description: "So konfigurieren Sie die Ebenen, Adresse, Suchmaschinenoptimierung, Gestaltung, Navigation und Leseeinstellungen einer Docara-Website und prüfen das Ergebnis."
tags: [einstellungen, konfiguration, docara-json]
---

# Website konfigurieren

Docara prüft die JSON-Konfiguration auf drei Ebenen: Website (`docara.json`), Bereich (`section.json`) und Seite (`<page>.page.json`). Wählen Sie die Ebene passend zur Aufgabe, ändern Sie die entsprechende Projektdatei und prüfen Sie anschließend den aufgelösten Seitenplan.

## Themen

- [Website, Bereich und Seite](/de/settings/levels-and-inheritance/) – Einstellungen je Ebene, Vererbung, Zurücksetzen und Herkunft eines Werts
- [Websiteadresse und Suchmaschinen](/de/settings/site-address/) – `base_url`, `site_url`, `sitemap.xml`, `robots.txt` und `llms.txt`
- [SEO und GEO](/de/settings/seo-and-geo/) – wie Suchmaschinen und KI-Assistenten die Website finden und was Sie vor der Veröffentlichung einstellen und prüfen können
- [Marke und Design](/de/settings/branding-and-theme/) – Logo, Name, Favicon, Farben sowie helles und dunkles Farbschema
- [Layoutbereiche](/de/settings/layout-and-regions/) – Seitentyp, Breite, Bildlaufleisten, Kopfzeile, Menü, Inhaltsverzeichnis und Fußzeile
- [Suche](/de/settings/search/) – Suchindex, ausgeschlossene Seiten und Synonyme
- [Orientierung beim Lesen](/de/settings/reading/) – Navigationspfad, Inhaltsverzeichnis und Links zu benachbarten Seiten
- [Leseeinstellungen](/de/settings/reader-preferences/) – Farbschema, Schriftgröße und Textbreite für Leserinnen und Leser

Wie Sie Sprachfassungen verwalten, erfahren Sie unter [Mehrsprachige Website](/de/authoring/multilingual-site/). Die Navigation ist unter [Menü und Bereiche](/de/authoring/navigation/) beschrieben. Felder, Datentypen und Standardwerte finden Sie in den Referenzen zu [docara.json](/de/reference/docara-json/) und [section.json und page.json](/de/reference/section-and-page/).

## Änderungen prüfen

1. Suchen Sie das Feld in der Referenz und prüfen Sie, auf welcher Ebene Sie es setzen können.
2. Ändern Sie je nach Schema die `docara.json`, die nächstgelegene `section.json`, die Seitendatei oder die Markdown-Metadaten.
3. Führen Sie `docara doctor`, einen Einzelbuild mit `build --page` und anschließend `verify-static` aus. Wenn sich die gemeinsame Struktur ändert, erstellen Sie einen vollständigen Build.
4. Weicht ein Wert von Ihrer Erwartung ab, verfolgen Sie seine Herkunft im [Seitenplan](/de/settings/levels-and-inheritance/#woher-ein-wert-stammt).
