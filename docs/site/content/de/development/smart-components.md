---
description: "Zuständigkeiten für ui.*, docara.* und Projektkomponenten. Smart-Komponenten deklarieren, prüfen und einbinden."
---

# Smart-Komponenten

Eine Smart-Komponente ist ein portables Oberflächenelement. Beim Build werden Beschreibung (`manifest.json`), Ansichten, Vorlage, Styles und Skripte geprüft. Alle Komponenten durchlaufen dieselben Schritte:

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

Für das Rendern wertet Docara den Komponentennamen nicht gesondert aus. Das Anbieterverzeichnis ermittelt den zuständigen Anbieter anhand des Namensraums. Der gemeinsame Einstiegspunkt `SmartComponentGateway` prüft Beschreibung, Ansicht, Voreinstellung, Parameter, Vorlage und Dateien. Unbekannte oder unsichere Werte stoppen den Build.

## Zuständigkeiten

| Namensraum | Anbieter | Zweck |
| --- | --- | --- |
| `ui.*` | festgeschriebene Version des SIMAI Framework (`simai-framework.lock.json`) | Smart-Komponenten des SIMAI Framework |
| `docara.*` | Docara-Paket (`docara.package`) | Seitenhülle und Navigation von Docara |
| Namensraum des Projekts | `project.<namespace>` | Komponenten einer bestimmten Website |

`ui.alert`, `ui.button`, `docara.brand`, `docara.navigation`, `docara.toc` und `docara.preferences` nutzen denselben Einstiegspunkt. Die früheren Namen `docara.header` und `docara.outline` stehen als Aliasse in der Komponentenbeschreibung.

## Eine Projektkomponente

Deklarieren Sie in `docara.json` einen Namensraum:

```json
{"smart":{"namespace":"project"}}
```

Projektkomponenten liegen ausschließlich unter `smart/`. Einstellungen und Markdown dürfen weder PHP-Klassen oder Funktionen noch Vorlagenpfade angeben.

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

`manifest.json` folgt dem Smart-Komponentenformat des SIMAI Framework. Die Vorlage `docara init --template=showcase --lang=ru` enthält fertige Beispiele, darunter `project.notice`. Die Minimalvorlage enthält keinen Ordner `smart/`. Das Tutorial [Die erste Projektkomponente](/de/start/first-component/) führt durch die Erstellung. In Markdown sieht ein Aufruf so aus:

```markdown
:::project.notice
{"title":"Projektkomponente","text":"Mit dem gemeinsamen Build-Verfahren erstellt."}
:::
```

Eine neue `project.*`-Komponente erfordert keine Änderung am Docara-Code. Der Build bricht ab, wenn ein Name doppelt vorkommt, der Namensraum anderweitig vergeben ist, der Ordner symbolische Links enthält oder ein Pfad ihn über `..` verlässt. Dasselbe gilt für unbekannte Ansichten, Voreinstellungen, Parameter, Vorlagen oder Dateien.

### Beispiele in der Vorlage

Nach `docara init --template=showcase --lang=ru` zeigt die russische Beispielseite `/ru/project-demos/` zwei Projektkomponenten:

- `project.install-builder` setzt aus den Feldern `ui.input` und `ui.checkbox` einen Composer-Befehl zusammen und kopiert ihn.
- `project.product-configurator` berechnet einen Beispielpreis im Browser. Die Optionen der Liste `ui.dropdown` sind untergeordnete `ui.list-item`-Komponenten mit `type=text` im Slot `options`.

Die Ansicht `default` beider Komponenten ist englisch. `view/ru.json` enthält die russischen Texte. Die Beispielseite verwendet daher `"view":"ru"`.

Beide Beispiele arbeiten lokal im Browser. Sie bestellen nichts, verarbeiten keine Zahlungen und führen keine Befehle aus. Die Schreibweisen `project.install_builder` und `project.product_configurator` sind als Aliasse zulässig; die regulären Namen verwenden Bindestriche. Alle vier Framework-Komponenten durchlaufen dasselbe Verzeichnis und Gateway wie die übrigen Komponenten. Vor der HTML-Ausgabe prüft Docara Beschreibung, Vorlage, Dateien und Browserverhalten anhand der festgelegten Version.

`ui.list-item` ist hier ausschließlich als Textoption in `ui.dropdown` zugelassen. Symbole, Avatare, Badges und ein eigenständiges `ui.list-item` werden nicht unterstützt. Die Optionen lassen sich weder durch ein `items`-Array noch durch eigenes Markup oder eine Kopie der Framework-Komponente ersetzen.

### Auswahl der Ansicht

Für alle Anbieter gilt dieselbe Reihenfolge: Eine ausdrücklich angegebene Ansicht (`view`) hat Vorrang. Fehlt sie, bestimmt die Voreinstellung (`preset`) die Ansicht. Fehlen beide Angaben, gilt `default`. Diese Regeln beruhen auf Komponentendaten. Für neue Komponenten und Varianten sind keine Fallunterscheidungen im Docara-Code nötig.

## Vorlage und Dateien der Komponente

Die Vorlage ist eine gewöhnliche PHP-Datei. Docara übergibt ihr die Variablen des Smart-Komponentenformats des SIMAI Framework 5. Eine zusätzliche Vorlagensprache ist nicht erforderlich.

| Variable | Inhalt |
| --- | --- |
| `$id` | Knotenkennung als Zeichenkette |
| `$smart` | vollständiger Komponentenname |
| `$manifest` | geprüfte Komponentenbeschreibung als Array |
| `$view` | gewählte Ansicht als Array |
| `$preset` | gewählte Voreinstellung oder leeres Array |
| `$props` | geprüfte Aufrufparameter als Array |
| `$childrenHtml` | fertiges HTML der untergeordneten Komponenten als Zeichenkette |
| `$slot` | Slotname oder leere Zeichenkette |

Maskieren Sie Parameter bei der Ausgabe, etwa so: `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>`. Das frühere `$view`-Objekt und `SmartTemplateContext` gehören zu den älteren paketinternen Vorlagen. Neue Vorlagen verwenden sie nicht.

Eine Projektvorlage gilt als vertrauenswürdiger Entwicklercode. Ihr Pfad ergibt sich nur aus Komponentenordner, `manifest.json` und Ansicht. Auch Styles und Skripte stehen in `manifest.json`. Docara gleicht sie mit den Dateien ab und bindet sie zusammen mit den übrigen Build-Ressourcen ein.

Die Oberflächentexte der Website stammen aus `content/<language>/lang.json`, die Seitentexte aus Markdown. Komponentenbeschreibung und Projekteinstellungen liefern keine redaktionellen Texte.

### Komponentenformat

Das Format heißt `sf.smart_artifact_abi`, Version `1.0.0`, mit der Kompatibilitätskennung `sf-smart-artifact-abi-v1`. Zuständig ist das SIMAI Framework. Der frühere Name `sf5.smart.artifact.v1` bezeichnet nur die alte Dateianordnung. Die festgelegte Revision `b3cdff87563ff78e7eddf044048a4b298fc69036` erfüllt in SIMAI Framework 5 und Docara dieselben Regeln für Ansichten, Voreinstellungen, Slots und Hydration.

`docara schema smart --json` gibt das unveränderte Framework-Schema `smart.manifest.schema.json` aus. Eine von `scaffold` erzeugte `manifest.json` erfüllt es unmittelbar. Zusätzliche Anforderungen prüft der Regelsatz `docara.smart_admission.v1`. `inspect smart ... --json` zeigt das Format für `ui.*`, `docara.*` und Projektkomponenten einheitlich an. Die Felder `provider_adapter` und `template_abi` beschreiben die Anbindung durch den Anbieter.

## Prüfung

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

Beginnen Sie mit einem Plan: `docara scaffold smart project.name --dry-run`. Wenden Sie ihn dann mit `docara scaffold --apply=<plan_id>` an. Einzelheiten unter [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/).

Vollständiger Build und Einzelbuild (`--page`) verwenden denselben Builder. Neue Seitenadressen erfordern einen vollständigen Build. Für Textänderungen an einer vorhandenen Seite genügt ein Einzelbuild.

## Neue Komponente des SIMAI Framework

Dieser Abschnitt richtet sich an Entwickler von Docara. Ein neuer `:::ui.*`-Aufruf entsteht nicht allein durch Änderungen am Markdown-Parser, Schema oder Katalog. Für die Zulassung ist die konkrete Lockdatei `simai-framework.lock.json` maßgeblich.

Prüfen Sie zuerst, ob Markdown oder ein fertiger Docara-Block die Aufgabe bereits löst (siehe [Funktionen erweitern](/de/development/#funktionen-erweitern)). Gehen Sie dann wie folgt vor:

1. Ergänzen Sie die Komponentenbeschreibung nach dem öffentlichen Schema `sf.smart_artifact_abi` / `smart.manifest.schema.json` mit Parametern, Renderverfahren und unveränderlicher Quellrevision.
2. Tragen Sie die Beschreibung mit Anbieterrevision und SHA-256 in die Framework-Lockdatei ein.
3. Erfassen Sie alle benötigten Dateien einschließlich der transitiven Abhängigkeiten.
4. Ergänzen Sie in `resources/component-catalog/smart/` die engeren Angaben zur Verwendung in Docara. Sie dürfen die Komponentenbeschreibung nicht erweitern.
5. Testen Sie gültige und ungültige Parameter, Einschränkungen, Abhängigkeiten und die Versionsbindung.
6. Prüfen Sie Browserverhalten, Tastaturbedienung, Farbschemata, Bildschirmbreiten und Barrierefreiheit.
7. Schreiben Sie eine Markdown-Dokumentationsseite und eine eigene Testvorlage. Der Seitentext gehört weder in die Komponentenbeschreibung noch in `lang.json`.

Jede erforderliche Datei aus der Beschreibung muss im Einbindungsplan stehen oder durch eine Docara-Regel mit konkreter Begründung ausgeschlossen sein. `verify-static` gleicht Pfad, Typ, SHA-256 und Vollständigkeit der veröffentlichten Framework-Dateien mit der Lockdatei ab. Bevor die bisherige Ausgabe entfernt wird, prüft Docara den Inhalt aller festgelegten Dateien und ihre Übereinstimmung mit sämtlichen Abhängigkeiten der zugelassenen Komponenten.

Framework-Kern und Hilfsklassen werden getrennt veröffentlicht. Die Pfade entsprechen dem Quellordner `distr`, damit der Kern seine Bestandteile ohne Netzwerkanfragen findet. Allein das Vorhandensein einer Datei bedeutet keine Zulassung. Dafür sind eine akzeptierte Beschreibung und Docara-Regeln erforderlich. Serverseitige Handler, Datenbindung und Aktionsausführung kommerzieller SIMAI-Pakete sind in Docara ausgeschlossen. Der maschinenlesbare Katalog weist diese Einschränkung aus.

### Den Komponentenkatalog lesen

`authoring.parameters` beschreibt die Autorensyntax. Die endgültigen Vorlagenparameter können davon abweichen. `required: false` bedeutet lediglich, dass eine Angabe optional ist. Ein `default` erscheint nur, wenn `atlas.example_props` den genauen Wert vorgibt. Andernfalls fehlt der Parameter, bis er ausdrücklich übergeben oder per Voreinstellung gesetzt wird. `preset` ist ein eigener optionaler Parameter. `validation` beschreibt Regeln für Zeichenketten und Zahlen. `mirrors` gibt die automatisch befüllte verknüpfte Eigenschaft an, etwa den zugänglichen Namen. `authoring.constraints` übernimmt `allowed_combinations` und `requires` vollständig aus der Beschreibung, damit Entwickler und KI-Agenten unzulässige Kombinationen erkennen.

Die Angaben im Katalog müssen genau zu den per Lockdatei zugelassenen Beschreibungen passen. Ein zusätzlicher Eintrag, eine fehlende Beschreibung, ein falscher Hashwert oder eine bewegliche Revision stoppt den Build. Das Schema `docara.component_call.v1` prüft nur die Form eines `ui.*`-Aufrufs. Es erteilt keine Zulassung.

Docara-spezifische Angaben können weder den Freigabestatus anheben noch Name, Kategorie oder Zustände einer Komponente erweitern. Unterstützte Komponenten benötigen `safe_to_suggest` und `safe_to_render`. Ihre Zustände entsprechen der Beschreibung in derselben Reihenfolge, ausgenommen die Einträge in `consumer_policy.excluded_states`. Jeder Ausschluss verweist auf ein konkretes unzulässiges Eigenschaft-Wert-Paar, das ebenfalls gegen das Schema geprüft wird. Die Verhaltensbeschreibung stammt aus den Docara-Regeln.

Die unterstützten Aufrufe, Parameter und Beispiele finden Sie in der [Komponentenreferenz](/de/components/).

### Einen noch offenen Bedarf erfassen

Fehlen Renderverfahren oder Zulassung, legen Sie unter `resources/component-catalog/requirements/` einen nicht ausführbaren Eintrag mit Status `admission_pending`, `framework_gap` oder `deferred` an. Nennen Sie zuständige Stelle, Grund, Zwischenlösung und Zulassungsbedingung. Damit wird der Bedarf sichtbar, ohne den Aufruf freizugeben.

Ein solcher Eintrag lässt sich nicht direkt auf `supported` setzen. Ist die Funktion bereit, entfernen Sie ihn. Die ausführbare Funktion stammt dann aus dem Markdown-Profil, der Beschreibung eines Docara-Blocks oder dem Eintrag für eine Smart-Komponente mit genauer Zulassung in der Lockdatei. Eine funktionierende Erweiterung benötigt Renderverfahren, Tests, Dokumentation und Testvorlage. Die erzeugte Datei `_docara/component-catalog.json` ist weder das Hauptverzeichnis des SIMAI Framework noch eine Release-Freigabe. Das frühere v1-Beschreibungsschema bleibt ausschließlich zur Kompatibilität in internen Paketdateien erhalten.
