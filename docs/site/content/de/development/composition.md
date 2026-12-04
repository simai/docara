---
description: "Aufbau der Docara-Oberfläche: Layouts definieren Bereiche, Abschnitte füllen sie mit Blöcken, und Smart-Komponenten geben die einzelnen Elemente aus."
tags: [komposition, design, layout, abschnitt, block, atlas, vorschau]
---

# Komposition der Oberfläche

Docara baut seine Oberfläche auf drei Ebenen auf. Ein Layout legt die Seitenbereiche fest, ein Abschnitt füllt einen Bereich mit Blöcken und eine Smart-Komponente oder Ansicht zeichnet das fertige Element. Grundlage sind geprüfte Beschreibungen in Verzeichnissen. Dafür gibt es keine zweite Vorlagen-Engine.

## Drei Ebenen

1. Das **Layout** bestimmt die Geometrie der Seite und die Namen ihrer Bereiche.
2. Ein **Abschnitt** belegt einen passenden Bereich und ordnet Blöcke in Slots an.
3. Ein **Block**, eine Smart-Komponente oder eine Ansicht erhält geprüfte Daten und erzeugt das endgültige HTML über die gemeinsamen Verzeichnisse und das `SmartComponentGateway`.

Das Markdown der Seite wird separat in ein typisiertes Dokument im Arbeitsspeicher (Document IR) eingelesen. Die Länge einer `:::`-Begrenzung bestimmt nicht die Kompositionsebene.

Geprüfte Einstellungen und eingelesenes Markdown werden zu einem gemeinsamen Composition Recipe. Der Standard-Builder des SIMAI Framework erzeugt daraus das Composition Document mit dem fertigen Seitenbaum. Docara gewinnt daraus die Eingabe für seine Renderer und erzeugt das HTML. Die Quelldateien bleiben dabei unverändert.

## Von der Datei zur Seite

Jeder Schritt ist in einer eigenen registrierten Datei beschrieben:

| Schritt | Datei oder Ort | Zuständigkeit |
| --- | --- | --- |
| Layout | `resources/layouts/docara.docs.json` | Bereiche, Pflichtbereiche und Containerbreite |
| Layoutbaum | `resources/views/layout.docara.docs.json` | zulässige Elemente und Positionen der Bereiche |
| Bereich | `header`, `sidebar`, `main`, `outline`, `footer` aus der Layoutbeschreibung | Einfügeposition ohne Fallunterscheidung anhand der Komponenten-ID |
| Abschnitt | `resources/sections/docara.article.json`, `docara.header.json`, `docara.navigation.json`, `docara.outline.json`, `docara.shell.json` | passende Bereiche und zulässige Blöcke |
| Abschnittsbaum | `resources/views/section.docara.article.json`, `section.docara.header.json`, `section.docara.shell.json` | zulässige Slots |
| Block | `resources/blocks/content.document.json`, `content.markdown.json`, `content.smart.json`, `shell.element.json`, `shell.smart.json` | Datenschema und Funktion des Blocks |
| Smart-Komponente | Docara-Paket, SIMAI Framework oder Projekt | Parameter, Ansichten, Voreinstellungen, Slots, Ressourcen und Hydration im Browser |
| Ansicht | registrierte Ansicht, Voreinstellung oder Vorlage | fertiges HTML, Ressourcen und Herkunftsnachweise |
| Gemeinsame Darstellung | `src/PortableSite/SurfacePresentation.php` | gemeinsamer äußerer Rahmen von Surface, Hero, Showcase und Promo |

Eine gewöhnliche Dokumentationsseite durchläuft folgende Stationen:

```text
Markdown-Quelle
  -> typisierter Document IR
  -> Layout docara.docs
  -> Bereich main
  -> Section docara.article
  -> slot content
  -> Block content.document
  -> erzeugtes Composition Recipe
  -> Framework resolveRecipe
  -> Composition Document
  -> Projektion für die Docara-Renderer
  -> SmartComponentGateway bei einem Smart-Blattknoten
  -> registrierte Ansicht
  -> DeclarativePageRenderer: Bereiche in den Layout-View-Tree einsetzen
  -> PageBuilder-Ergebnis
```

## Wer prüft die Kompatibilität?

Der Atlas zeigt für jeden Container die Verschachtelungsregeln: `allowed_children`, `slots`, `min_children`, `max_children`, `order`, `max_depth` und `depth_semantics`. Bei `relative_subtree_root_level_1` zählt sich jeder Container selbst als Ebene 1.

Unbekannte Knotenarten, Tags, Attribute, Hilfsklassen, Bereiche oder Slots im Markup-Baum (View Tree) werden bereits vor der Registrierung abgewiesen. Die Projekteinstellungen dürfen nur zugelassene IDs auswählen. Klassen, Callbacks, PHP-Code und Vorlagenpfade können sie nicht angeben.

### Gemeinsame Darstellung und Zuständigkeit

Surface ist ein Container für redaktionelle Inhalte. Hero, Showcase und Promo sind eigenständige typisierte Blöcke mit eigener Bedeutung. Ihre Zuständigkeit, Zustände, Parameter und Herkunft ergeben sich aus ihren eigenen Beschreibungen. Den äußeren Rahmen mit Breite, Container und Hintergrund erzeugt für alle dieselbe unveränderliche Surface-Darstellung. Diese Blöcke dürfen nicht erneut in Surface eingeschlossen werden. Die gesamte Seite und der `<head>` bleiben bei der Anwendung. `DeclarativePageRenderer` setzt die Bereiche in den Layoutbaum ein.

## Projektatlas

Der Atlas führt Layouts, Abschnitte, Blöcke, Ansichten, Datenbindungen und Voreinstellungen auf, die Sie auf einer Seite einsetzen können. `docara atlas --json` gibt diese Sicht auf die zugelassenen Verzeichnisse `DesignRegistry`, `SmartRegistry` und `BindingRegistry` aus. Der Build hält ihren Fingerabdruck im Nachweis fest. Der Atlas wird aus den Verzeichnissen berechnet und lässt sich nicht als Quelle bearbeiten. Die folgende Liste zeigt seinen aktuellen Inhalt:

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## Bestandteile der Seitenschale

Eine gemeinsame Seitenhülle bedient die Seitentypen `docs`, `site` und `landing`. Varianten ändern die registrierte Darstellung bei gleichem Renderverfahren.

| Element | Zuständigkeit | Funktion oder Ansicht | Vom Projekt ersetzbar |
| --- | --- | --- | --- |
| Logo und Name | `docara.brand` mit der Datenbindung `docara.branding` | `full`, `compact`, `logo`, `text` | über eine zugelassene Markenfunktion |
| Menü in der Kopfzeile | `docara.navigation` | `header` | ja |
| Abschnittsbaum in der Seitenleiste | `docara.navigation` | `tree` | ja |
| Kompaktes Menü für Smartphones | `docara.navigation` | `compact` | ja |
| Inhaltsverzeichnis | `docara.toc` | Datenbindung `docara.outline` | ja |
| Suche | registrierte Smart-Komponente für die Suche | Suchfunktion der Seitenhülle | ja |
| Navigationspfad | registrierte Smart-Komponente | Orientierung beim Lesen | ja |
| Links „Zurück“ und „Weiter“ | registrierte Smart-Komponente | Orientierung beim Lesen | ja |
| Leseeinstellungen | `docara.preferences` | Seitenleiste | ja |
| Fußzeile | Smart-Komponente aus Paket oder Projekt | Fußzeilenfunktion | ja |
| Gesamtdokument mit `<head>`, kanonischer Adresse, Metadaten und Ressourcenliste | `PageBuilder` und Anwendung | Verantwortung der Anwendung | nein |

`header`, `tree` und `compact` sind drei Ansichten derselben `docara.navigation`. Die `BindingRegistry` wählt die passende Ansicht anhand von Funktion und Anbieterbeschreibung. `SmartComponentGateway`, Renderer, `DeclarativePageRenderer` und `PageBuilder` bleiben dieselben. Fehlt `view`, bleibt das Standardverhalten erhalten.

Ein Projektbeitrag kann weder kanonische Adresse, Sprachmetadaten, Build-Nachweis und Herkunft von Suche und Menü noch beliebige Teile des `<head>` ersetzen. Diese Teile bleiben in der Verantwortung der Anwendung. So kann `verify-static` die Website prüfen, und vollständiger Build und Einzelbuild liefern dasselbe Ergebnis.

## Datenbindungen der Seitenhülle

Im Feld `bind` kann ein Block `shell.smart` nur eine registrierte Datenbindung wählen. Sie verknüpft Seitendaten mit einer registrierten Smart-Komponente. Das eingebaute Verzeichnis enthält drei Bindungen; PHP-Funktionen oder Vorlagenpfade sind hier unzulässig:

| ID | Funktionen | Smart-Komponente |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`, `shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

Diese Befehle zeigen die Beschreibung einer Bindung und ihre Herkunft:

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

Layoutbereich und Abschnitt deklarieren die zulässigen Funktionen. Vor dem Rendern weist der Build unbekannte Bindungen und unverträgliche Funktionen ab. Das gilt auch beim Überschreiben der durch die Bindung gelieferten Parameter oder beim Ersetzen einer Paket-ID. Das Projekt-JSON darf keine Klassen, Funktionen oder Pfade zu PHP-Dateien, Vorlagen oder sonstigen Dateien angeben.

## Eigene Projektlayouts und Blöcke

Unter `design/` kann ein Projekt eigene Layouts, Abschnitte, Blöcke und sichere Markup-Bäume hinzufügen. Der Generator selbst bleibt unverändert. Der Aufbau folgt derselben Kette:

```text
Layout → Region → Section → Slot → Block → Smart-Komponente oder sicheres Element
```

Eine gemeinsame `DesignRegistry` liest alle Definitionen. Eingebaute IDs gehören dem Paket. Projekt-IDs gehören zum Namensraum aus `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

Eine Projekt-ID muss mit `project.` beginnen. Sie kann keine ID aus `docara.*`, `content.*`, `shell.*` oder `ui.*` ersetzen. Doppelte IDs, symbolische Links, Pfade außerhalb des Stammverzeichnisses und unbekannte Definitionen stoppen den Build.

### Dateien

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

Das Layout definiert den sicheren Markup-Baum, seine Bereiche und Vorgaben sowie den Platz für das Dokument:

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

Der Abschnitt deklariert passende Bereiche, Slots und Blöcke. Der Block wählt eine bereits registrierte sichere Renderer-Art aus. PHP, Vorlagenpfade, Funktionen, freies HTML und CSS sind im JSON unzulässig.

Um das Projektlayout zu wählen, setzen Sie den geerbten Zweig zurück:

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## Ein Projektbeitrag zur Seitenhülle

Ein Projektbeitrag besteht aus Datendateien unter `design/` oder `smart/` und einem Verweis auf eine zugelassene Binding-ID. Änderungen an `src/` des Generators sind nicht erforderlich. So binden Sie den Beitrag ein:

1. Wählen Sie Ihren Namensraum in `docara.json`.
2. Erstellen Sie die Dateien mit `docara scaffold`: zuerst `--dry-run`, dann `--apply` mit dem Hash des Plans.
3. Prüfen Sie Beschreibung, Schema, Namensraum und Funktionen.
4. Prüfen Sie mit `docara atlas --json`, dass beim Element `owner=project` und `support=project` stehen.
5. Sehen Sie sich das Ergebnis in einer separaten Vorschau einer tatsächlichen Seite an.
6. Bauen Sie anschließend die gesamte Website.

In folgenden Fällen bricht der Build ab:

- Eine Projekt-ID stimmt mit einer ID des Pakets oder des SIMAI Framework überein.
- Die Einstellungen überschreiben Parameter, die der Bindung gehören.
- Eine Funktion, ein Bereich oder ein Slot kollidiert mit einer bestehenden Belegung.
- Ein Pfad verlässt das Stammverzeichnis, verwendet symbolische oder harte Links, unterscheidet sich nur durch Groß- und Kleinschreibung oder verweist auf eine beliebige Datei.
- Ein Beitrag zur Seitenhülle versucht, die gesamte Seite oder den `<head>` zu verändern.

Die Projektvorlage enthält eine kleine Beispielfußzeile. Projektabschnitt und Block lassen im Bereich `footer` nur die registrierte `project.footer-links` zu. Weder Einstellungen noch Markdown bestimmen den Pfad einer PHP-Datei oder Vorlage. Der reguläre Anbieter für Projekt-Smart-Komponenten findet Komponente, Ansicht und Ressourcen.

Die Fußzeile dient der Seitenhülle. `project.install-builder` und `project.product-configurator` dienen dem Seiteninhalt. Alle drei nutzen dieselben Verzeichnisse und dasselbe `SmartComponentGateway`. Projektelemente dieser Website:

:::atlas_index {support=project}
:::

## Vorschau

Die Vorschau nutzt den regulären Renderer. `PreviewKernel` startet den `PortableSiteBuilder` mit demselben Markdown-Parser, derselben `DesignRegistry`, demselben `SmartComponentGateway`, Renderer und Ressourcen-Builder sowie `DeclarativePageRenderer` und `PageBuilder`. Den gewünschten Teil entnimmt er der fertigen Seite.

### Vollständige Komposition

:::internal_preview {size=tall title="Alle Layoutbereiche"}
[Ergebnis öffnen](/de/demonstrator-results/regions-composed/)
:::

### Typ docs

:::internal_preview {size=tall title="Dokumentationsseite"}
[Ergebnis öffnen](/de/demonstrator-results/preset-docs/)
:::

### Typ landing

:::internal_preview {size=tall title="Landingpage"}
[Ergebnis öffnen](/de/demonstrator-results/preset-landing/)
:::

### Befehle

`docara preview smart|region|layout|page` baut den ausgewählten Teil unter `.docara-preview/output/<target>/`:

```bash
docara preview page --page=/de/components/blocks/alert/
docara preview layout --page=/de/components/blocks/alert/
docara preview region --page=/de/components/blocks/alert/ --selector=main
docara preview smart --page=/de/components/blocks/alert/ --selector=ui.alert
```

Für automatisierte Abläufe ergänzen Sie `--json`. Mit `--watch` beobachtet der Befehl die tatsächlich verwendeten Abhängigkeiten der Seite: Oberflächentexte ihrer Sprache, Layouts, Abschnitte, Blöcke, Smart-Komponenten, Vorlagen und Ressourcen aus Paket und Projekt.

```bash
docara preview region --page=/de/components/blocks/alert/ --selector=main --watch
```

Der Ergebnisordner enthält drei Dateien:

- `artifact.html` – das ausgewählte Fragment.
- `index.html` – dieselbe Seite wie im regulären Build für die Prüfung im Browser.
- `preview.json` – Ressourcen, Herkunft, Abhängigkeiten und Hashwerte.

Benötigte lokale CSS-, JavaScript-, Framework- und Seitendateien liegen daneben. Öffnen Sie daher `index.html` über HTTP aus `.docara-preview/output/<target>/`. Nachweisdateien des regulären Builds und andere Seiten werden nicht kopiert. Die Vorschau überschreibt keine vorhandenen `build_*`-Ordner.

Eine Änderung an einer unbeteiligten Projekt-Smart-Komponente baut den gewählten Teil nicht neu. Wird in einem verwendeten Projekt- oder Paketelement eine Datei geändert, hinzugefügt oder entfernt, entsteht genau ein neuer Build dieser Seite. `target_only=true` wird aus diesem Verhalten und dem tatsächlichen Ergebnis abgeleitet.

### Warum die Vorschau nicht veröffentlicht wird

Das isolierte Ergebnis unter `.docara-preview/` ist kein regulärer Build. Der Nachweis enthält `build.purpose=preview`; deshalb meldet `verify-static` den Fehler `PREVIEW_BUILD_PURPOSE_FORBIDDEN`. Maßgeblich ist der Nachweis selbst. Eine separate Markierungsdatei ist nicht erforderlich. Für die Veröffentlichung benötigen Sie einen regulären vollständigen Build.

## Prüfung

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

Fügen Sie keine Projekt-IDs in PHP-Code oder Schema-Aufzählungen des Generators ein. Ein zusätzlicher ausführbarer Renderer oder eine neue API erfordert eine eigene Plattformerweiterung.

## Siehe auch

- [Layoutbereiche](/de/settings/layout-and-regions/) – Bereiche als Website-Autor konfigurieren
- [Smart-Komponenten](/de/development/smart-components/) – Komponentenbeschreibung, Anbieter und Gateway
- [Architektur](/de/development/architecture/) – Build von Markdown bis HTML
- [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/) – `inspect`, `schema`, `scaffold` und `preview`
- [Glossar](/de/reference/glossary/)
- [Beispiele für Entwickler](/de/development/examples/)
