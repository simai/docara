---
description: "Sicherheit beim Build: Welche Pfade, Dateien und Daten Docara ablehnt, warum der Build abbricht und wo Sie Fehlercodes nachschlagen können."
---

# Sicherheit

Docara bricht den Build bei nicht sicher verarbeitbaren Eingaben ab („fail closed“). Bei ungültigem JSON, unbekannten Komponentenparametern oder einem unsicheren Pfad versucht Docara nicht, die beabsichtigte Eingabe zu erraten.

Wenn Sie von einem sichtbaren Problem ausgehen, beginnen Sie mit der [Fehlerbehebung](/de/troubleshooting/). Diese Referenz beschreibt die genauen Grenzen und Fehlercodes.

## Grundlegende Grenzen

- Alle konfigurierten Pfade sind relativ und bleiben innerhalb des Websiteverzeichnisses.
- Symbolische Links als Projektstamm, Verzeichnis der Inhalte, Lockdatei oder Ausgabeverzeichnis werden abgelehnt.
- Rohes HTML wird entfernt, unsichere Links sind unzulässig.
- Die Namen `_docara` und `.docara` sind reserviert.
- Ob zwei Seiten dieselbe Adresse erhalten, wird vor dem Leeren des bisherigen Builds geprüft.
- Weiterleitungen erlauben nur websiteinterne Adressen für `source` und `target`, ohne Abfrageparameter oder Fragment. Kollisionen, Selbstverweise, Ketten, Zyklen und fehlende Ziele werden vor dem Leeren des bisherigen Builds abgelehnt.
- Jede Seite liegt im `content_root` genau einer registrierten Sprache. Ihr Sprachcode muss in `locales` stehen.
- Einfache Komponentenparameter werden bei der Ausgabe für HTML maskiert.
- Der Suchindex wird vor dem Leeren der Ausgabe gegen sein Schema geprüft. Die Suche im Browser akzeptiert nur Adressen derselben Website innerhalb von `base_url` und gibt Ergebnisse als Text aus.
- `navigation.hidden` und `search.indexed: false` beschränken den Zugriff auf die Seite nicht. Ihr HTML und das Such-JSON bleiben öffentlich. Speichern Sie vertrauliche Daten weder im Quellprojekt noch in der gebauten Website.
- Fragmentlinks werden zusammen mit den Dateien geprüft. Doppelte HTML-`id`, fehlende Sprungziele oder eine ungültige Prozentkodierung lassen die Prüfung fehlschlagen.

## Unzulässige Projektinhalte und Einstellungen

Docara akzeptiert Kennungen und Daten, führt jedoch keine projektspezifischen Handler aus. Der Build bricht in folgenden Fällen ab:

- Ein Pfad verlässt mit `..` den Projektstamm, ist absolut oder bindet eine Datei außerhalb der erlaubten Verzeichnisse ein.
- Symbolische oder harte Links führen aus dem erlaubten Verzeichnis, oder Namen unterscheiden sich nur in der Groß- und Kleinschreibung.
- Markdown oder Einstellungen enthalten einen Klassennamen, einen Callback, eine PHP-Vorlage oder einen Dateisystempfad an einer dafür nicht vorgesehenen Stelle.
- Rohes HTML oder CSS beziehungsweise externe Einbettungen werden außerhalb der ausdrücklichen Freigabeliste oder eines isolierten Rahmens verwendet.
- Ein Namensraum oder eine Datei hat zwei Eigentümer, oder eine Paketkomponente wird stillschweigend ersetzt.
- `scaffold`, `qa` oder `preview` würden in Paketdateien, die Lockdatei, generierte Verzeichnisse oder externe Verzeichnisse schreiben.
- Ein Änderungsplan ist veraltet oder sein Hash stimmt nicht.

Bei einem Fehler wird außerhalb des geprüften Projektstamms kein Byte verändert. Fehlermeldungen nennen den relativen Pfad, den Feldzeiger und die Stelle in der Datei. Geheimnisse und absolute Pfade Ihres Rechners werden nicht ausgegeben.

## Geltungsbereich der Dokumentation

Diese Dokumentation beschreibt einen geprüften lokalen Ablauf. Sie verspricht weder Unterstützung für jede Komponente von SIMAI Framework noch einen vollständig netzunabhängigen Betrieb oder eine intelligente Suche.

## Fehlercodes

Ursachen und Abhilfe stehen in der [Fehlercodereferenz](/de/reference/errors/):

- [Seiten und Markdown](/de/reference/errors/content/): Frontmatter, Blöcke, Komponenten, Links und Bilder.
- [Websiteeinstellungen](/de/reference/errors/site/): Weiterleitungen, Sprachen, `lang.json`, Suche, Effekte und 404-Seite.
- [Docara aktualisieren](/de/reference/errors/upgrade/).
- [Build prüfen](/de/reference/errors/verify-static/): Markierungen von `verify-static`, etwa `@missing-fragment` und `@duplicate-html-id`.

Ein genauer Fehlercode hilft mehr als eine allgemeine Fehlermeldung. Korrigieren Sie die Quelldatei und wiederholen Sie den Build und die [Ausgabeprüfung](/de/build/verify/). Bearbeiten Sie `build_*` nicht von Hand.
