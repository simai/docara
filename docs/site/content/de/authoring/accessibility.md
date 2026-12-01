---
description: Welche Funktionen Docara für die Barrierefreiheit mitbringt, wie Sie Bilder, Links, Überschriften und Tabellen zugänglich gestalten und wie Sie das Ergebnis prüfen.
tags: [barrierefreiheit, accessibility, a11y, screenreader, tastatur]
---

# Barrierefreiheit

Eine Docara-Website soll auch für Menschen gut nutzbar sein, die ausschließlich die Tastatur oder einen Screenreader verwenden, größere Schrift benötigen oder Animationen deaktiviert haben. Vieles übernimmt Docara selbst. Für den Rest kommt es darauf an, wie Sie die Inhalte schreiben.

## Was Docara übernimmt

- **Seitenstruktur.** Kopfzeile, Menü, Hauptinhalt, Inhaltsverzeichnis und Fußzeile verwenden die Elemente `header`, `nav`, `main`, `aside` und `footer`. Jedes Menü hat einen eigenen Namen. Mit einem Screenreader lässt sich direkt zwischen diesen Bereichen wechseln.
- **Zum Inhalt springen.** Der erste Link der Seite heißt „Zum Inhalt“. Er wird beim Drücken der Tabulatortaste sichtbar und versetzt den Fokus direkt zum Text, vorbei an Kopfzeile und Menü.
- **Aktuelle Seite.** Im Menü und im Brotkrumenpfad ist die aktuelle Seite mit `aria-current` für Screenreader gekennzeichnet.
- **Sprache.** Sprache und Schreibrichtung (`lang`, `dir`) sind angegeben, damit der Screenreader die richtige Aussprache wählen kann.
- **Tastatur.** Menüs, Registerkarten, aufklappbare Blöcke, Leseeinstellungen und Kopierschaltflächen lassen sich über die Tastatur bedienen. Der Fokusrahmen ist sichtbar. Die jeweilige Tastenfolge finden Sie auf der Komponentenseite unter „Barrierefreiheit“.
- **Weniger Bewegung.** Ist im Betriebssystem die Reduzierung von Bewegung aktiviert, schaltet Docara weiches Scrollen und Animationen aus. Der Hintergrundeffekt im Einstiegsbereich erscheint als Standbild.
- **Schriftgröße und Farbschema.** In den [Leseeinstellungen](/de/settings/reader-preferences/) lässt sich die Schrift vergrößern und ein helles oder dunkles Farbschema wählen. Die Größe wird in Prozent angepasst und berücksichtigt so auch die Schriftgröße des Browsers.

## Was Sie beim Schreiben beachten sollten

| Element | Empfehlung |
| --- | --- |
| Bildbeschreibung | Beschreiben Sie in eckigen Klammern, was das Bild zeigt und wozu es dient: `![Ablauf des Builds: von Markdown über die Prüfung zur fertigen Website](scheme.webp)`. Bei rein dekorativen Bildern bleibt die Beschreibung leer: `![](…)`. |
| Linktext | Nennen Sie das Ziel, etwa „Schnellstart öffnen“. „Hier“ oder „Mehr erfahren“ sagt für sich genommen wenig aus. |
| Überschriften | Verwenden Sie pro Seite genau eine Überschrift `#`. Fahren Sie mit `##` und `###` fort, ohne Ebenen zu überspringen. Screenreader erstellen daraus ein Inhaltsverzeichnis. |
| Tabellen | Verwenden Sie die erste Zeile für die Spaltenüberschriften. Nutzen Sie Tabellen nicht, um Text in Spalten anzuordnen. |
| Farbe | Wer Farben nicht unterscheiden kann, erkennt eine „rote Schaltfläche“ möglicherweise nicht. Ergänzen Sie die Farbe durch eine Beschriftung oder ein Symbol. |
| Bild und Ton | Bieten Sie Untertitel oder ein Transkript in unmittelbarer Nähe an. |
| Komponentenbeschriftungen | Füllen Sie bei Beispielen und Einbettungen `label` und bei Diagrammen `title` aus. Screenreader verwenden diese Angaben als Namen für den Rahmen. |

## Barrierefreiheit prüfen

**Qualitätsbericht.** `docara qa report` erkennt automatisch unter anderem Bilder ohne Beschreibung, Linktexte wie „hier“, Sprünge in der Überschriftenhierarchie, Tabellen ohne Kopfzeile und fehlende Sprachangaben. Die Diagnosecodes finden Sie unter [Barrierefreiheit](/de/reference/errors/quality/#barrierefreiheit) in der Fehlerreferenz.

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
```

**Manuell.** Navigieren Sie ausschließlich mit der Tastatur: Tab, Umschalt+Tab, Eingabe, Leertaste und in Registerkarten und Menüs die Pfeiltasten. Der Fokus muss jederzeit sichtbar und jeder Teil der Seite erreichbar sein. Aktivieren Sie einen Screenreader, etwa VoiceOver unter macOS oder iOS, NVDA unter Windows oder TalkBack unter Android, und hören Sie sich den Anfang der Seite an. Prüfen Sie die Seite außerdem im hellen und dunklen Farbschema sowie mit großer Schrift.

Ob eine Bildbeschreibung verständlich und die Lesereihenfolge sinnvoll ist, lässt sich nur manuell beurteilen.

## Siehe auch

- [Qualität der Dokumentation](/de/authoring/documentation-quality/)
- [Leseeinstellungen](/de/settings/reader-preferences/)
- [Abbildung](/de/components/images-and-files/figure/) – Alternativtext und Bildunterschrift
- [Codes des Qualitätsberichts](/de/reference/errors/quality/)
