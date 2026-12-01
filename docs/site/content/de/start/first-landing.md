---
description: "In 15 Minuten vom leeren Projekt zur Landingpage mit Einstiegsbereich, drei Vorteilen und einer Handlungsaufforderung."
tags: [tutorial, landingpage, hero, einstieg]
profile: tutorial
---

# Tutorial: Die erste Landingpage

In diesem Tutorial bauen Sie eine Landingpage für einen fiktiven Notizdienst. Sie enthält einen Einstiegsbereich mit Titel und Schaltfläche, drei Vorteile und eine Einladung zur Registrierung. Planen Sie etwa 15 Minuten ein.

Der Weg besteht aus sechs Schritten:

1. Projekt anlegen.
2. Landingpage konfigurieren.
3. Einstiegsbereich gestalten.
4. Vorteile vorstellen.
5. Zur Registrierung einladen.
6. Website bauen und im Browser öffnen.

Sie benötigen PHP ab 8.2, Composer und Node.js ab 20, wie im [Schnellstart](/de/start/quick-start/) beschrieben.

## 1. Projekt anlegen

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Damit entsteht eine kleine englische Website mit der Startseite `content/en/index.md`.

## 2. Landingpage konfigurieren

Eine Landingpage ist eine gewöhnliche Seite mit einem anderen Layout. Das Seitenmenü entfällt und die Blöcke können die gesamte Fensterbreite nutzen. Das Layout legen Sie in der Einstellungsdatei der Seite fest. Erstellen Sie `content/en/product.page.json`:

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "Notizdienst",
  "description": "Der Notizdienst im Überblick und die ersten Schritte zur Nutzung.",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"` wählt das Landingpage-Layout.
- `"navigation": { "hidden": true }` blendet die Seite im Seitenmenü der Dokumentation aus. Leser erreichen Landingpages meist über einen direkten Link.

## 3. Einstiegsbereich gestalten

Erstellen Sie `content/en/product.md` mit folgendem Inhalt:

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# Notizen, die Sie wiederfinden

Der Dienst sammelt Notizen aus E-Mails, Chats und Dokumenten. Sie finden sie dort, wo Sie gerade arbeiten.

[Kostenlos starten](/getting-started/first-page/)
:::
```

In den [Einstiegsbereich](/de/components/layout/hero/) gehören eine Überschrift der Ebene `#`, eine Beschreibung und ein Link, der als Schaltfläche erscheint. `layout=centered` zentriert die Elemente, `padding=2xl` gibt ihnen großzügigen vertikalen Abstand.

## 4. Vorteile vorstellen

Ergänzen Sie dieselbe Datei:

```markdown
## Was der Dienst bietet

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Nach Bedeutung suchen.** Finden Sie Notizen auch dann, wenn Sie den genauen Wortlaut vergessen haben.
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **Synchronisierung.** Greifen Sie auf dem Smartphone und am Computer auf dieselben Notizen zu.
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **Datenschutz.** Ihre Notizen werden verschlüsselt gespeichert.
:::
```

Aus jedem Listeneintrag im Block `features` entsteht eine Karte mit Symbol, fett gedrucktem Titel und Text. Die verfügbaren Symbolnamen finden Sie auf der [Seite zur Icon-Komponente](/de/components/inline/icon/).

## 5. Zur Registrierung einladen

Fügen Sie am Ende der Datei Folgendes hinzu:

```markdown
## Jetzt ausprobieren

Die ersten 30 Tage sind kostenlos. Eine Kreditkarte ist nicht erforderlich.

:::cta
[Konto erstellen](/getting-started/first-page/)
:::
```

Ein `cta`-Block enthält genau einen Link. Überschrift und Erklärung stehen als gewöhnlicher Text davor.

## 6. Website bauen und öffnen

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Öffnen Sie `http://127.0.0.1:8000/product/`. Auf den Titel „Notizen, die Sie wiederfinden“ mit seiner Schaltfläche folgen drei Vorteilskarten und die Schaltfläche „Konto erstellen“. Wechseln Sie im Zahnradmenü rechts in der Kopfzeile das Farbschema und prüfen Sie die Seite in der hellen und dunklen Ansicht.

Beenden Sie die Vorschau mit `Strg+C`.

## Fehler beheben

| Meldung | Abhilfe |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | Ein `cta`-Block darf genau einen Link enthalten. Verschieben Sie Überschrift und Text vor den Block. |
| `MARKDOWN_BLOCK_UNCLOSED` | Nach einem Block fehlt eine Zeile mit `:::`. Prüfen Sie die Abschlusszeile jedes Blocks. |
| `MARKDOWN_HERO_H1_REQUIRED`, `MARKDOWN_HERO_STRUCTURE_INVALID` | Prüfen Sie die Reihenfolge im Einstiegsbereich. Zuerst kommt eine Überschrift der Ebene `#`, danach Text, Links und Bild. |

Weitere Meldungen finden Sie in der [Fehlerreferenz](/de/reference/errors/content/).

## Nächste Schritte

- Ergänzen Sie mit `layout=split` ein Bild im [Einstiegsbereich](/de/components/layout/hero/).
- Entdecken Sie weitere [Landingpage-Blöcke](/de/components/layout/landing-blocks/).
- Machen Sie die Landingpage zur Startseite. So ist auch die [Startseite dieser Dokumentation](/de/landing/) aufgebaut.
