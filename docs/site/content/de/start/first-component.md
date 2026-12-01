---
description: "In 20 Minuten eine eigene Projektkomponente mit scaffold anlegen, mit Klassen des SIMAI Framework gestalten und in eine Seite einfügen."
tags: [Tutorial, Projektkomponente, Smart, Scaffold]
profile: tutorial
---

# Tutorial: Die erste Projektkomponente

Wenn die vorhandenen Blöcke nicht ausreichen, können Sie dem Projekt eine eigene Komponente hinzufügen. In diesem Tutorial erstellen Sie eine Hinweiskarte mit Titel und Text, gestalten sie mit Klassen des SIMAI Framework und platzieren sie auf der Startseite. Planen Sie etwa 20 Minuten ein.

Gehen Sie in sechs Schritten vor:

1. Namensraum für Projektkomponenten festlegen.
2. Plan für das Komponentengerüst erstellen.
3. Plan anwenden.
4. Vorlage gestalten.
5. Komponente auf der Seite einbinden.
6. Website bauen und prüfen.

Sie benötigen ein Projekt aus dem [Schnellstart](/de/start/quick-start/), etwa eine mit `php vendor/bin/docara init .` angelegte Website.

## 1. Namensraum festlegen

Alle Projektkomponenten beginnen mit demselben Namensraum. Dadurch bleiben ihre Namen von den eingebauten Komponenten unterscheidbar. Ergänzen Sie in `docara.json` das Feld `smart`:

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

Lassen Sie die restlichen Felder unverändert. Die Namen `ui` und `docara` sind für eingebaute Komponenten reserviert.

## 2. Plan für das Komponentengerüst erstellen

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

Der Befehl zeigt die vorgesehenen Dateien, ohne sie anzulegen. Im Feld `plan_id` erhalten Sie die Kennung des Plans:

```text
"plan_id": "3fe97af5…"
```

## 3. Plan anwenden

Geben Sie die vollständige Kennung an:

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

Drei Dateien entstehen:

```text
smart/project.notice-card/
  manifest.json          Beschreibung: Parameter, Zweck, Barrierefreiheit
  view/default.json      Standardansicht
  template/default.php   Vorlage für die HTML-Ausgabe
```

In `manifest.json` sind die beiden Pflichtparameter `title` und `text` bereits definiert. Prüfen Sie das Gerüst:

```bash
php vendor/bin/docara validate smart project.notice-card
```

Jede Prüfung sollte in der Ausgabe mit `PASS` gekennzeichnet sein.

## 4. Vorlage gestalten

Die Vorlage erhält die Parameter in `$props` und gibt HTML aus. Ersetzen Sie den Inhalt von `smart/project.notice-card/template/default.php`:

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars` maskiert die Texte, damit über die Parameter kein HTML eingeschleust werden kann. Behalten Sie den Aufruf bei.
- `flex`, `p-2`, `radius-surface`, `border` und `bg-surface-page` sind Hilfsklassen des SIMAI Framework. Docara lädt ihre Styles und passt die Farben an das helle und das dunkle Farbschema an.

## 5. Komponente auf der Seite einbinden

Ergänzen Sie am Ende von `content/en/index.md`:

```markdown
:::project.notice-card
{"title":"Neue Version","text":"Der Dienst wurde aktualisiert. Die Suche ist jetzt schneller."}
:::
```

Zwischen den Zeilen mit `:::` stehen die Parameter im JSON-Format.

## 6. Website bauen und prüfen

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Öffnen Sie `http://127.0.0.1:8000/` und scrollen Sie auf der Startseite nach unten. Dort sollte eine umrandete Karte mit dem Titel „Neue Version“ und dem Text darunter erscheinen. Beenden Sie die Vorschau mit `Strg+C`.

Prüfen Sie nun, ob der Build die Pflichtparameter durchsetzt. Entfernen Sie `"text"` aus dem Aufruf und bauen Sie die Website erneut. Der Build bricht mit folgender Meldung ab:

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

Die Meldung nennt den Parameter und die Zeile in der Seite. Fügen Sie `"text"` wieder ein.

## Fehler beheben

| Meldung | Abhilfe |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | Der Komponentenname beginnt nicht mit dem Namensraum aus `docara.json`. Prüfen Sie Schritt 1 und verwenden Sie `project.<name>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | `--apply` hat eine unvollständige Kennung erhalten. Kopieren Sie die gesamte `plan_id`. |
| `SCAFFOLD_TARGET_EXISTS` | Die Komponente existiert bereits. Wählen Sie einen anderen Namen. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Prüfen Sie die Schreibweise im Seitenaufruf. Der Name passt zu keiner Komponente unter `smart/`. |

Weitere Meldungen finden Sie in der Fehlerreferenz für [Entwicklerwerkzeuge](/de/reference/errors/developer/) und [Layout und Erweiterungen](/de/reference/errors/extend/#projektkomponenten).

## Nächste Schritte

- [Smart-Komponenten](/de/development/smart-components/) erklärt Projektkomponenten mit Styles und Skripten unter `assets/`, Ansichten und Voreinstellungen.
- Das [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/) führt vom Plan bis zur Prüfung.
- Sobald die Komponente als einbettbar deklariert ist, können Sie sie in eine [Surface](/de/components/layout/surface/) einsetzen.
