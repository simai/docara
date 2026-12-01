---
noindex: true
---

# Aufbau der Startseite

Die Startseite stellt Docara vor und führt in die Dokumentation. Sie besteht aus Markdown, typisierten Docara-Komponenten und CSS-Utilities von SIMAI Framework.

:::cta
[Zur Startseite](/de/)
:::

## Verwendete Blöcke

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **Einstieg und Schnellstart.** Der zentrierte Text im ersten Bildschirmbereich erklärt, an wen sich Docara richtet, und führt zum Schnellstart. Hinter dem Text erscheint ein Hintergrundeffekt. So lässt sich der Text übersetzen, ohne für jede Sprache ein neues Bild anzulegen.
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **Code und Funktionsübersicht.** Ein kurzer Befehlsblock zeigt, wie die erste Website entsteht. Karten mit Symbolen aus Material Symbols stellen die Besonderheiten und die mitgelieferten Funktionen von Docara vor.
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **Fragen und Abschluss.** Aufklappbare Antworten greifen häufige Einwände auf. Der abschließende Promo-Block bietet eine einzige Aktion an.
:::

Die Startseite enthält keine Bilder mit eingebettetem Text. Das Symbol einer Karte im Block `features` ist eine Komponente vom Typ `:icon[...]`. Sie steht am Anfang des Listeneintrags, etwa so:
`- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Überschrift.** Text.`
Auf der fertigen Karte erscheint das Symbol wie ein Bild über der Überschrift.

Der Markdown-Quelltext der deutschen Startseite liegt in `content/de/index.md`. Wie der erste Bildschirmbereich und die aufklappbaren Fragen aufgebaut sind, zeigen die Seiten [Hero-Bereich](/de/components/layout/hero/) und [Aufklappbarer Block](/de/components/blocks/details/). Die Animation hinter dem Text ist unter [Hintergrundeffekte](/de/components/layout/effects/) beschrieben. Unter [Blöcke für Landingpages](/de/components/layout/landing-blocks/) finden Sie interaktive Beispiele für `features`, `showcase`, `promo`, `columns` und `cta`. Weitere Komponenten finden Sie in der [Komponentenreferenz](/de/components/).
