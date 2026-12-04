---
description: "Das Einstellungsmenü am Zahnrad: Farbschema, Schriftgröße, Seitenbreite, Anzeigedichte und Lesemodus konfigurieren. So merkt sich der Browser die Auswahl."
tags: [leseeinstellungen, darstellung, farbschema, schriftgröße, lesemodus]
---

# Leseeinstellungen

Über das Zahnrad rechts in der Kopfzeile öffnen Sie die „Einstellungen“. Die Smart-Komponente `docara.preferences` verwendet dafür das Einstellungsmenü des SIMAI Framework (`sf-settings`). Es öffnet sich unter der Schaltfläche über der Seite.

In der Grundkonfiguration enthält das Menü vier Einträge: „Farbschema“, „Schriftgröße“, „Seitenbreite“ und „Anzeigedichte“. Gibt es für die Website mehrere Farben zur Auswahl, erscheint nach „Farbschema“ der Eintrag „Farbe“. Unter dem Namen steht der aktuelle Wert. Wählen Sie einen Eintrag, zeigt dasselbe Menü die verfügbaren Werte und markiert die aktuelle Auswahl. Über den Zurück-Pfeil gelangen Sie zur Übersicht. Ein neuer Wert gilt sofort. Das Menü kehrt zur Übersicht zurück und zeigt dort die neue Auswahl.

Mit der Tastatur öffnen Sie das Menü am Zahnrad. Der Fokus springt auf den ersten Eintrag. Mit den Pfeiltasten nach oben und unten wechseln Sie die Zeile, mit Eingabe- oder Leertaste öffnen Sie die Werte. Escape führt aus der Werteauswahl zur Übersicht zurück. Auf der obersten Ebene schließt Escape das Menü und setzt den Fokus auf das Zahnrad. Ein erneuter Klick auf das Zahnrad oder ein Klick außerhalb des Menüs schließt es ebenfalls.

## Darstellungsform

Mit `reader_preferences.view` wählen Sie die Darstellungsform:

| Wert | Darstellung |
| --- | --- |
| `menu` | Einstellungsmenü des SIMAI Framework (`sf-settings`) unter dem Zahnrad. Jede Zeile zeigt den aktuellen Wert und öffnet dessen Optionen im selben Menü. **Standard.** |
| `side-panel` | Rechte Seitenleiste „Einstellungen“ über die volle Höhe; die Seite dahinter wird abgedunkelt. |

Auch die Seitenleiste nutzt `sf-settings`. Sie zeigt für jede Einstellung Namen und Optionen als Zeilen. Die aktive Option ist farbig hinterlegt. Am unteren Rand steht „Einstellungen zurücksetzen“. Mit den Pfeiltasten wählen Sie einen Wert, mit `Tab` wechseln Sie zur nächsten Einstellung. `sf-modal` steuert das Fenster, den Fokus und das Schließen per `Escape`.

## Farbschema

Es stehen drei Werte zur Wahl:

- **Systemeinstellung verwenden** – übernimmt das Farbschema des Geräts.
- **Hell** – verwendet immer das helle Farbschema.
- **Dunkel** – verwendet immer das dunkle Farbschema.

## Farbe

Dieser Eintrag erscheint nur, wenn unter `theme.choices` Farben hinterlegt sind (siehe [Farben zur Auswahl](/de/settings/branding-and-theme/#farben-zur-auswahl)). **Websitefarbe** bezeichnet die vom Autor festgelegte Hauptfarbe. Die übrigen Werte sind ihre Alternativen. Die Wahl wirkt sich im hellen wie im dunklen Farbschema auf Schaltflächen, Links, Hintergründe und Rahmen aus.

## Schriftgröße

**Klein**, **Normal** und **Groß** ändern die Größe der gesamten Dokumentationsoberfläche einschließlich Kopfzeile, Seitenmenü, Inhaltsverzeichnis, Navigationspfad und Text. Aus 16 px Fließtext werden 14 bzw. 18 px. Menüs, Abstände und Bedienelemente skalieren mit.

Docara setzt die Schriftgröße des Wurzelelements auf 87,5 % bzw. 112,5 %. Schriftgrößen, Abstände, Bedienelemente und Containerbreiten des SIMAI Framework verwenden `rem`. So skaliert die Oberfläche wie bei einer Änderung der Schriftgröße im Browser. Prozentwerte berücksichtigen die im Browser gewählte Basisgröße. Beispiele in isolierten Frames erhalten beim Vorbereiten die Wurzelschriftgröße der Seite.

## Seitenbreite

**Normal** verwendet die in `layout.container.max` festgelegte Rasterbreite. **Volle Breite** nutzt für Kopfzeile, Dokumentationsraster und Fußzeile die größte Containerstufe des SIMAI Framework, entsprechend `layout.container.max: 8` (`112rem`). Die Begrenzung der Zeilenlänge in Absätzen und Listen entfällt. Auch auf großen Bildschirmen oder bei verkleinerter Browseransicht bleibt diese Stufe die Obergrenze. Bei einer Website mit `max: 8` ändert sich nur die Zeilenlänge.

## Anzeigedichte

**Normal** verwendet die Standardgrößen des SIMAI Framework. **Kompakt** verkleinert jede Komponente um eine Größenstufe, einschließlich Schaltflächen, Eingabefeldern, Menüs, Tabellen und Innenabständen. So passen auf datenreichen Seiten mehr Informationen auf den Bildschirm.

Den Vorgabewert setzt der Autor in `settings.density` (siehe [Markenauftritt und Design](/de/settings/branding-and-theme/#farbschema-dichte-unschärfe-und-rundung)).

## Inhaltsverzeichnis und Lesemodus

Rechts neben dem Navigationspfad stehen zwei Schaltflächen. Zuerst kommt „Lesemodus“, dann die Schaltfläche für das Inhaltsverzeichnis unmittelbar neben der zugehörigen Spalte.

- **Inhaltsverzeichnis ausblenden** (Symbol `dock_to_left`) entfernt die rechte Spalte und gibt dem Text mehr Platz. Ein erneuter Klick blendet sie wieder ein. Die Schaltfläche erscheint nur, wenn die Spalte sichtbar ist. Auf schmalen Bildschirmen öffnet eine eigene Schaltfläche über dem Text das Verzeichnis.
- **Lesemodus** blendet Kopfzeile, linkes Menü, Inhaltsverzeichnis und Fußzeile aus. Nur der Seitentext bleibt sichtbar. Oben rechts im Fenster erscheint eine runde Schaltfläche zum Verlassen (`radius-rounded` aus dem Framework), die den Fokus erhält. Auch `Escape` beendet den Lesemodus; der Fokus kehrt zur Schaltfläche „Lesemodus“ zurück.

Die Schaltfläche für das Inhaltsverzeichnis erscheint nur, wenn das Verzeichnis Einträge hat. Auf Seiten ohne Überschriften entfällt sie. Die 404-Seite hat auch keine Schaltfläche zum Starten des Lesemodus, damit die Suche in der Kopfzeile zugänglich bleibt. Wenn ein Leser die Fehlerseite im aktiven Lesemodus erreicht, bleibt die Schaltfläche zum Verlassen sichtbar.

Beide Schaltflächen haben eine feste Beschriftung und den Zustand `aria-pressed`. Ihre Einstellung gilt für die ganze Website, auch auf anderen Seiten, nach dem Neuladen und in anderen Tabs.

## Standardwerte

Der Autor legt das Farbschema in `settings.theme` fest. Der Wert wird vererbt und lässt sich in `section.json` und `<page>.page.json` überschreiben (siehe [Markenauftritt und Design](/de/settings/branding-and-theme/#farbschema-dichte-unschärfe-und-rundung)). Die lokale Auswahl des Lesers hat Vorrang. „Einstellungen zurücksetzen“ in der Seitenleiste entfernt alle persönlichen Anpassungen und übernimmt die aktuellen Seitenwerte. Schriftgröße und Breite stehen dann auf „Normal“, die Anzeigedichte auf dem Wert von `settings.density`.

`modal_blur` und `ui_radius` bleiben dem Autor vorbehalten. Ihre Werte gelten bereits vor der ersten Anzeige der Seite, erscheinen aber nicht in den Leseeinstellungen.

## Sichtbare Felder

Welche Einstellungen angezeigt werden, legen Sie nur auf Website-Ebene in `docara.json` fest:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.color", "appearance.font_size", "appearance.content_width", "appearance.density"]
      }
    ]
  }
}
```

Ohne `reader_preferences` gilt dieselbe Grundausstattung. Farbschema, Farbe (bei vorhandenem `theme.choices`), Schriftgröße, Seitenbreite und Anzeigedichte sind eingebaute Felder und werden auch bei einer eigenen Feldliste angezeigt. Aufgeführte Felder behalten Gruppe und Reihenfolge aus der Konfiguration. Fehlende eingebaute Felder erscheinen am Ende ihrer Gruppe. Um ein eingebautes Feld auszublenden, führen Sie es in `hidden_fields` auf:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "hidden_fields": ["appearance.content_width"],
    "groups": [{"id": "appearance", "fields": ["appearance.theme"]}]
  }
}
```

Dasselbe Feld darf nicht gleichzeitig in einer Gruppe und in `hidden_fields` stehen. Der Build bricht bei einer solchen Konfiguration ab.

`enabled: false` entfernt Schaltfläche, Smart-Komponente und zugehörige Ressourcen vollständig. Unbekannte Felder oder Gruppen, doppelte Einträge, eine nicht unterstützte Ansicht oder überschrittene Schemagrenzen stoppen den Build. Eine Ausnahme bilden die früheren Felder `appearance.modal_blur` und `appearance.ui_radius`: Docara überspringt sie in älteren Konfigurationen. In `section.json` und den JSON-Dateien einzelner Seiten ist `reader_preferences` unzulässig, damit die verfügbaren Einstellungen beim Seitenwechsel gleich bleiben.

Die Seitenleiste unterstützt die Tastatur, hält den Fokus im geöffneten Fenster und gibt ihn beim Schließen an die Schaltfläche zurück. `Escape` schließt sie. Die Einstellung für reduzierte Bewegung wird berücksichtigt.

Neue Einstellungen werden über ein Verzeichnis von Definitionen ergänzt. Eine Definition legt Kennung, Gruppe, zulässige Werte, Bedienelement, sichere Wirkung, Anwendungszeitpunkt und Schlüssel für die übersetzten Texte fest. `docara.json` wählt lediglich registrierte Felder aus und enthält keinen ausführbaren Code.

## Speicherung und Datenschutz

Docara speichert ein versioniertes JSON-Dokument in `localStorage`:

```json
{
  "schema": 1,
  "values": {
    "appearance.theme": "dark",
    "appearance.font_size": "large",
    "appearance.content_width": "wide"
  }
}
```

Der Schlüssel ist anhand der `base_url` von anderen Websites getrennt und hat die Form `docara.preferences.<site-hash>.v1`. Gespeichert werden nur Abweichungen von den Autorenvorgaben. Entfällt ein Feld auf der Website, entfernt Docara seinen gespeicherten Wert beim nächsten Seitenaufruf. Die Zustände von Inhaltsverzeichnis und Lesemodus liegen daneben unter `docara.reading.<site-hash>.v1`. Dafür werden weder Konto noch Server, Analysedienste oder Cookies verwendet.

Ein Skript im `<head>` stellt Farbschema, Schriftgröße, Breite und Schaltflächenzustände vor der ersten Anzeige wieder her. So blitzt kein anderes Layout auf. Ist dauerhafte Speicherung gesperrt, gilt die Auswahl bis zum Neuladen. Das Menü weist darauf hin. Änderungen aus anderen Tabs werden über das Browserereignis `storage` übernommen.

Die Auswahl des Lesers bleibt im Browser. Sie ändert weder Quelldateien noch Build-Nachweise und dient nicht als Quelle für Projekteinstellungen.

## Siehe auch

- [Markenauftritt und Design](/de/settings/branding-and-theme/) – Standarddesign der Website
- [Orientierung beim Lesen](/de/settings/reading/) – Inhaltsverzeichnis und Navigationspfad
- [Das Feld reader_preferences](/de/reference/docara-json/#menü-lesen-und-suche)
