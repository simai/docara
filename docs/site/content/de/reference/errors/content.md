---
description: "Fehler in Markdown-Seiten mit Ursachen und Abhilfen: Frontmatter, Blöcke, Komponenten und ihre Parameter, Bilder, Links und Inhaltsverzeichnis."
---

# Fehler in Seiten und Markdown

Diese Fehler betreffen jeweils eine Seite. Die Erläuterung nach dem Code nennt meist Dateipfad und Zeilennummer. Die Syntax der Blöcke finden Sie unter [Markdown](/de/authoring/markdown/) und im [Komponentenkatalog](/de/components/).

## Frontmatter der Seite

Das Frontmatter steht zwischen zwei `---`-Zeilen am Anfang der Seite. Docara akzeptiert hier die Schlüssel `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile`, `template`, `template_omit`, `composition_recipe` und `sources`, jeweils einen pro Zeile.

| Code | Ursache und Abhilfe |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | Der mit `---` geöffnete Block ist nicht geschlossen. **Abhilfe:** Ergänzen Sie die abschließende Zeile `---`. |
| `FRONT_MATTER_SYNTAX_INVALID` | Der Schlüssel enthält unzulässige Zeichen, der Doppelpunkt fehlt oder der Wert erstreckt sich über mehrere Zeilen. **Abhilfe:** Geben Sie pro Zeile einen unterstützten Schlüssel mit seinem Wert an, zum Beispiel `title: Beispiel`. |
| `FRONT_MATTER_KEY_UNKNOWN` | Der Schlüssel wird nicht unterstützt. **Abhilfe:** Entfernen Sie ihn oder verschieben Sie die Einstellung nach `<page>.page.json`. |
| `FRONT_MATTER_KEY_DUPLICATE` | Ein Schlüssel kommt doppelt vor. **Abhilfe:** Behalten Sie einen Eintrag. |
| `FRONT_MATTER_VALUE_EMPTY` | Der Wert fehlt oder die Zeichenkette in Anführungszeichen ist leer. **Abhilfe:** Geben Sie einen Wert an oder entfernen Sie den Schlüssel. |
| `FRONT_MATTER_STRING_INVALID` | Ein Text in doppelten Anführungszeichen ist keine gültige JSON-Zeichenkette oder ein unquotierter Text enthält `[`, `]`, `{` oder `}`. **Abhilfe:** Setzen Sie den Text in doppelte Anführungszeichen, etwa `title: "Feld [beta]"`. |
| `FRONT_MATTER_DRAFT_INVALID` | `draft` ist weder `true` noch `false`. **Abhilfe:** Verwenden Sie `draft: true` oder `draft: false`. |
| `FRONT_MATTER_NOINDEX_INVALID` | `noindex` ist weder `true` noch `false`. **Abhilfe:** Verwenden Sie `noindex: true` oder `noindex: false`. |
| `FRONT_MATTER_TAGS_INVALID` | `tags` ist keine Liste in eckigen Klammern. **Abhilfe:** Verwenden Sie etwa `tags: [ui, status]`. |
| `FRONT_MATTER_TAG_INVALID` | Ein Tag enthält Großbuchstaben, Leerzeichen oder andere unzulässige Zeichen. **Abhilfe:** Verwenden Sie Kleinbuchstaben aus beliebigen Alphabeten, Ziffern, `.`, `_` und `-`, etwa `tags: [deployment, i18n]`. |
| `FRONT_MATTER_TAG_DUPLICATE` | Ein Tag kommt doppelt vor. **Abhilfe:** Entfernen Sie den doppelten Eintrag. |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key` ist kein kleingeschriebener Bezeichner. **Abhilfe:** Verwenden Sie lateinische Kleinbuchstaben, Ziffern, `.`, `_` und `-`, etwa `start.install`. |
| `FRONT_MATTER_PROFILE_INVALID` | Unbekanntes Seitenprofil. **Abhilfe:** Verwenden Sie `landing`, `article`, `tutorial`, `how_to`, `reference` oder `explanation`. |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` ist keine gültige Vorlagen-ID. **Abhilfe:** Geben Sie eine ID aus `docara.authoring.json` mit lateinischen Kleinbuchstaben, Ziffern, `_` und `-` an. |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit` ist keine Liste in eckigen Klammern oder enthält eine ungültige ID. **Abhilfe:** Listen Sie die IDs der Vorlagenabschnitte wie in `template_omit: [classes]` auf. |
| `FRONT_MATTER_SOURCES_INVALID` | `sources` ist keine Liste in eckigen Klammern oder enthält mehr als 200 Pfade. **Abhilfe:** Schreiben Sie `sources: [ui-source:src/smart/settings/index.js]`. |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | Ein Pfad in `sources` ist absolut, enthält `.`, `..`, `\` oder ein leeres Segment, hat ein `*`/`?`-Muster außerhalb des letzten Segments oder ist doppelt angegeben. **Abhilfe:** Geben Sie einen Pfad ab seiner Wurzel an, etwa `ui-source:src/smart/settings/*.scss`, oder `docs/config.json` ab dem Website-Ordner. |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | `composition_recipe` ist kein sicherer relativer Pfad zu einer `.json`-Datei. **Abhilfe:** Geben Sie einen Pfad ab dem Projektstamm ohne `..` und `//` an. |

## Allgemeine Regeln für Blöcke

Markdown-Blöcke beginnen mit einer Zeile `:::name` und enden mit einer Zeile `:::`.

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | Die abschließende Zeile `:::` fehlt. **Abhilfe:** Ergänzen Sie `:::` nach dem Blockinhalt. Die Meldung nennt die Anfangszeile. |
| `MARKDOWN_BLOCK_EMPTY` | Der Block wird ohne Inhalt geschlossen. **Abhilfe:** Ergänzen Sie Inhalt oder entfernen Sie den Block. |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | Ein Block enthält einen weiteren Docara- oder Smart-Block. **Abhilfe:** Verschieben Sie den inneren Block nach außen. Normales Markdown ist innerhalb des Blocks zulässig. Ausnahmen für die Verschachtelung sind `grid` mit `card` sowie `columns`. |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | Der Block beginnt eingerückt, etwa in einer Liste oder einem Zitat. **Abhilfe:** Schreiben Sie die Zeile `:::name` ohne Einrückung auf der obersten Seitenebene. |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | Die Seite enthält mehr als 64 öffnende Zeilen von Blöcken und Komponenten. **Abhilfe:** Teilen Sie die Seite auf. |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | Die Datei ist nicht UTF-8-codiert. **Abhilfe:** Speichern Sie die Seite in UTF-8. |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | Die Attribute in `{...}` nach dem Blocknamen sind ungültig. **Abhilfe:** Schreiben Sie `{name=wert}` und setzen Sie Werte mit Leerzeichen in doppelte Anführungszeichen. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | Ein Attribut kommt doppelt vor, gegebenenfalls unter altem und neuem Namen wie `type` und `variant` bei einem Badge. **Abhilfe:** Behalten Sie den Eintrag mit dem neuen Namen. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | Der Block unterstützt das Attribut nicht. **Abhilfe:** Prüfen Sie die Attributliste auf der Blockseite im [Komponentenkatalog](/de/components/). |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | Der Attributwert ist unzulässig. **Abhilfe:** Wählen Sie einen Wert aus der Blockbeschreibung. |
| `MARKDOWN_PARAMETER_DEPRECATED` | Warnung: Die Seite verwendet einen veralteten Parameternamen oder Wert, etwa `view` statt `layout` oder `ratio=16x9` statt `ratio=16/9`. Ihr Aussehen bleibt gleich. Der Build läuft weiter und gibt eine Zusammenfassung in einer Zeile aus. **Abhilfe:** `docara validate page <Pfad>` zeigt Zeile und neuen Namen. Ersetzen Sie Namen oder Wert. Siehe [Veraltete Parameternamen](/de/start/component-model/#veraltete-parameternamen). |
| `PRESERVED_NOT_SHOWN` | Warnung: Die Seite enthält einen Block `:::preserved`. Sein Text bleibt im Markdown, erscheint aber weder auf der gebauten Seite noch in Titel oder Beschreibung. Der Build läuft weiter und gibt eine Zusammenfassung in einer Zeile aus. **Abhilfe:** Gewollt aufbewahrter Text kann im Block bleiben. Zur Veröffentlichung verschieben Sie den Text aus dem Block oder entfernen Sie `:::preserved` und das abschließende `:::`. Mit `docara validate page <Pfad>` finden Sie die Zeile jedes Blocks. Enthält der Block weitere Blöcke, öffnen Sie ihn etwa mit `::::preserved` und schließen Sie ihn mit `::::`. |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | Das Markdown enthält HTML-Tags. Docara übernimmt HTML nicht direkt in die Seite. **Abhilfe:** Verwenden Sie Markdown oder stellen Sie den Code mit [html](/de/components/code-and-data/html/) bzw. [example](/de/components/blocks/example/) in einem isolierten Frame dar. |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | Ein Text auf der Seite stimmt zufällig mit einer internen Blockmarkierung von Docara überein. **Abhilfe:** Ändern Sie den Text am Block. Melden Sie wiederkehrende Fehler im Docara-Repository. |

## Links und Bilder

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | Ein Link oder Bild verwendet ein unsicheres Schema wie `javascript:` oder `data:`. **Abhilfe:** Verwenden Sie `https://`, `mailto:` oder einen Pfad innerhalb der Website. |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | Das Bild unter `/assets/...` fehlt, liegt außerhalb des Website-Verzeichnisses `assets/`, ist über einen Link erreichbar oder hat ein nicht unterstütztes Format. **Abhilfe:** Legen Sie die Datei in `assets/` neben `docara.json` ab. Zulässig sind AVIF, GIF, JPEG, PNG, SVG und WebP. |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | Die Groß- und Kleinschreibung des Pfads entspricht nicht dem Dateinamen, etwa `Logo.png` statt `logo.png`. **Abhilfe:** Korrigieren Sie den Pfad. Auf Linux-Servern lässt sich das Bild sonst nicht laden. |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | Eine Datei außerhalb des Sprachverzeichnisses verwendet ein Bild aus `/assets/`. **Abhilfe:** Verwenden Sie solche Bilder nur auf Seiten unter `content/<Sprache>/`. |

## Seitenblöcke

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | Der Alert enthält keinen Text. **Abhilfe:** Ergänzen Sie einen erklärenden Text. |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | Der veraltete Block `:::banner` ist leer. **Abhilfe:** Ersetzen Sie ihn durch [alert](/de/components/blocks/alert/) ohne Überschrift und ergänzen Sie den Text. |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | [Details](/de/components/blocks/details/) beginnt nicht mit einer Überschrift der Ebene 2–4. **Abhilfe:** Beginnen Sie mit einer Überschrift. Sie dient als Beschriftung des ausklappbaren Blocks. |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | Nach der Überschrift in details fehlt der Text. **Abhilfe:** Ergänzen Sie den Inhalt. |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | [Steps](/de/components/blocks/steps/) enthält nicht genau eine nummerierte Liste. **Abhilfe:** Verwenden Sie eine einzige Liste mit `1.`, `2.`, `3.`. |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | [Tabs](/de/components/blocks/tabs/) enthält weniger als zwei Registerkarten. Jede Karte besteht aus einer Überschrift der Ebene 3 und dem nachfolgenden Text. **Abhilfe:** Ergänzen Sie mindestens zwei `###`-Überschriften mit Inhalt. |
| `MARKDOWN_TABS_ITEM_INVALID` | Einer Registerkarte fehlt die Beschriftung oder der Inhalt. **Abhilfe:** Ergänzen Sie für jede `###`-Überschrift Titel und Text. |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | In [tabs](/de/components/blocks/tabs/) bezeichnet `default` eine fehlende Registerkarte. Die Meldung nennt die verfügbaren Namen. **Abhilfe:** Verwenden Sie die Beschriftung einer vorhandenen Karte oder ihren Namen in Kleinbuchstaben mit Bindestrichen statt Sonderzeichen. |
| `MARKDOWN_TREE_LIST_REQUIRED` | [Tree](/de/components/blocks/tree/) enthält nicht genau eine verschachtelte Aufzählung. **Abhilfe:** Verwenden Sie eine einzige Liste mit `-` und untergeordneten Einträgen. |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | [Figure](/de/components/images-and-files/figure/) enthält nicht genau ein Bild oder zusätzlichen Text. **Abhilfe:** Behalten Sie ein Bild und optional einen Absatz als Bildunterschrift. |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | In [media](/de/components/images-and-files/media/) fehlt Bild oder Text. **Abhilfe:** Ergänzen Sie ein Bild und einen begleitenden Text. |
| `MARKDOWN_GRID_CARD_REQUIRED` | [Grid](/de/components/layout/grid/) enthält andere Inhalte als `card`-Blöcke. **Abhilfe:** Verschieben Sie die Inhalte in [card](/de/components/layout/card/)-Blöcke. |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | Für [grid](/de/components/layout/grid/) sind sowohl `columns` als auch `min` gesetzt. **Abhilfe:** Wählen Sie eine Variante: `columns` setzt die genaue Spaltenzahl, bei `min` richtet sich die Anzahl nach dem verfügbaren Platz. |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | [Download](/de/components/images-and-files/download/) enthält nicht genau einen Link. **Abhilfe:** Behalten Sie einen Link auf die Datei. |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | Beim Zitat mit Quellenangabe fehlt die Angabe des Autors oder der Quelle. **Abhilfe:** Nennen Sie den Autor oder die Quelle. |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | [Math](/de/components/code-and-data/math/) ist leer. **Abhilfe:** Ergänzen Sie eine Formel in TeX-Syntax. |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | [Diagram](/de/components/code-and-data/diagram/) ist leer. **Abhilfe:** Ergänzen Sie die Diagrammbeschreibung. |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | Das `label` des [Diagramms](/de/components/code-and-data/diagram/) ist leer. Es dient als Textalternative für Screenreader. **Abhilfe:** Beschreiben Sie das Diagramm in `label` oder entfernen Sie das Attribut, damit `title` vorgelesen wird. |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | Der Code im [Diagramm](/de/components/code-and-data/diagram/) ist in ```` ```mermaid ```` eingeschlossen. Der Block kennzeichnet das Diagramm bereits selbst. Die Begrenzung würde als Text an den Browser übergeben und einen Mermaid-Fehler auslösen. **Abhilfe:** Entfernen Sie die Zeilen mit ```` ``` ```` und lassen Sie die reine Diagrammbeschreibung stehen. |
| `MARKDOWN_HTML_FENCE_REQUIRED` | [Html](/de/components/code-and-data/html/) enthält nicht genau einen HTML-Codeblock. **Abhilfe:** Behalten Sie einen Codeblock mit der Sprachangabe `html`. |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | `limit` bei [backlinks](/de/components/blocks/backlinks/) liegt außerhalb des Bereichs 1–50. **Abhilfe:** Geben Sie eine Zahl von 1 bis 50 an. |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | `fields` in `schema_reference` nennt ein unbekanntes Feld oder enthält Leerzeichen. **Abhilfe:** Listen Sie die Felder der obersten Ebene durch Kommas ohne Leerzeichen getrennt auf, etwa `fields=reading,search`. |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | Eine Inline-Komponente wie `:badge[...]` oder `:kbd[...]` ist leer. **Abhilfe:** Schreiben Sie den Text in eckige Klammern, etwa `:kbd[Esc]`. |
| `MARKDOWN_ATLAS_FILTER_INVALID` | Der Atlasfilter enthält ungültige Zeichen. **Abhilfe:** Trennen Sie Bezeichner durch Kommas. Zulässig sind lateinische Kleinbuchstaben, Ziffern, `.`, `_` und `-`. |

## Code aus einer Datei

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | Im Block [Code aus einer Datei](/de/components/code-and-data/code-from-file/) fehlt `src`. **Abhilfe:** Geben Sie den Dateipfad in `src` an. |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | `src` enthält einen absoluten Pfad, führt aus dem Projekt heraus, verweist auf einen symbolischen Link oder auf eine fehlende Datei. **Abhilfe:** Geben Sie den Pfad zu einer vorhandenen Datei relativ zur Seite an. |
| `MARKDOWN_CODE_SOURCE_INVALID` | Die Datei ist größer als 1 MiB oder nicht UTF-8-codiert. **Abhilfe:** Verwenden Sie eine kleinere Datei oder wählen Sie den benötigten Ausschnitt mit `lines`. |
| `MARKDOWN_CODE_LINES_INVALID` | `lines` entspricht weder `N` noch `N-M`. **Abhilfe:** Verwenden Sie etwa `lines=5` oder `lines=5-12`. |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | Die Bezeichnung der Sprache für die Syntaxhervorhebung enthält unzulässige Zeichen. **Abhilfe:** Schreiben Sie die Sprache in Kleinbuchstaben, etwa `php` oder `json`. |
| `MARKDOWN_CODE_RANGE_INVALID` | In `highlight` oder `focus` eines [Codeblocks](/de/components/code-and-data/code/) liegt eine Zeile außerhalb des Blocks, ein Bereich ist umgekehrt oder enthält ungültige Zahlen. Auch wenn `start_after` und `end_before` keine Zeile übrig lassen, erscheint die Meldung. **Abhilfe:** Geben Sie ab der ersten Blockzeile gezählte Nummern durch Kommas getrennt an, etwa `highlight="1,4-6"`. |
| `MARKDOWN_CODE_REGION_UNKNOWN` | Die über `region` gewählte Region fehlt, ist nicht mit `#endregion` geschlossen oder keine Zeile enthält den Text für `start_after` bzw. `end_before`. **Abhilfe:** Kennzeichnen Sie die Region mit den Kommentaren `// #region name` und `// #endregion name` oder korrigieren Sie Namen und Markierungstexte. |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | Der Dateiausschnitt wird zugleich über `lines` und `region` oder über `lines` und die Marker `start_after`, `end_before` ausgewählt. **Abhilfe:** Verwenden Sie nur eine Auswahlmethode. |

## Komponentenreferenz

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | `component` in der [Komponentenreferenz](/de/components/code-and-data/component-reference/) ist leer oder kein gültiger Tagname. Er muss aus lateinischen Kleinbuchstaben, Ziffern und mindestens einem Bindestrich bestehen. **Abhilfe:** Geben Sie etwa `component=sf-view-table` an. |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections` enthält einen unbekannten oder doppelten Eintrag oder Leerzeichen. **Abhilfe:** Geben Sie `overview`, `attributes`, `events`, `methods`, `css` und `accessibility` nach Bedarf durch Kommas ohne Leerzeichen getrennt an. |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | Für den Tag aus `component` fehlt `components/<Verzeichnis>/smart.manifest.json`. Der Verzeichnisname ist der Tag ohne `sf-`. **Abhilfe:** Kopieren Sie das Komponentenmanifest dorthin oder korrigieren Sie den Tag. |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | `smart.manifest.json` oder `component.json` ist kein JSON-Objekt, größer als 4 MB, ein symbolischer Link oder beschreibt einen anderen Tag (`custom_element`). Auch wenn `inputs`, `events`, `methods`, `accessibility` oder `css-variables` keine Objekte sind, erscheint die Meldung. **Abhilfe:** Übernehmen Sie das unveränderte Manifest aus dem Komponentenrelease und gleichen Sie `custom_element` mit `component` ab. |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | Das Wörterbuch `component-reference.json` im Sprachverzeichnis enthält ungültiges JSON, es fehlen `"schema": "docara.component_reference.v1"` und `strings`, weitere Schlüssel sind vorhanden oder eine Übersetzung ist leer. **Abhilfe:** Behalten Sie `schema`, `strings` und bei Bedarf `$comment`. Geben Sie für jede Zeichenkette eine nichtleere Übersetzung an. |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | Im Wörterbuch fehlt die Übersetzung einer vom Block angezeigten Manifest-Zeichenkette, häufig nach einem Manifestupdate. Die Meldung nennt Wörterbuch und erste betroffene Texte. **Abhilfe:** Übernehmen Sie diese Texte unverändert als Schlüssel in `strings` und ergänzen Sie die Übersetzung. Bei CSS-Variablen lautet der Schlüssel `css:<Name>`. |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | Das Wörterbuch enthält einen Text, den kein `:::component_reference`-Block der Website mehr anzeigt, etwa nach einer Manifeständerung oder dem Entfernen einer Komponente von den Seiten. Dies wird nur beim vollständigen Build geprüft. **Abhilfe:** Entfernen Sie den Eintrag oder ersetzen Sie den Schlüssel durch den neuen Manifesttext. |

## Einbettung und Vorschau

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | [Embed](/de/components/images-and-files/embed/) enthält nicht genau einen Link. **Abhilfe:** Behalten Sie einen Link auf den einzubettenden Inhalt. |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | Der Link in embed hat keinen Text. **Abhilfe:** Ergänzen Sie den Linktext. Er ist vor dem Laden sichtbar. |
| `MARKDOWN_EMBED_URL_UNSAFE` | Der Link in embed verwendet ein unsicheres Schema. **Abhilfe:** Verwenden Sie eine `https://`-Adresse. |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | Die Adresse passt nicht zum Anbieter oder zum gewählten Einwilligungsmodus. **Abhilfe:** Verwenden Sie eine Adresse des unter `provider` angegebenen Dienstes. Zulässige Adressen finden Sie unter [embed](/de/components/images-and-files/embed/). |
| `MARKDOWN_EMBED_ID_INVALID` | Die `id` von embed enthält ungültige Zeichen. **Abhilfe:** Verwenden Sie lateinische Kleinbuchstaben, Ziffern und Bindestriche. |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | Die Vorschau einer Website-Seite enthält nicht genau einen Link. **Abhilfe:** Behalten Sie einen Link. |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | Der Frame der Vorschau hat keinen Titel. **Abhilfe:** Ergänzen Sie einen Titel, den Screenreader vorlesen können. |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | Der Link verweist auf eine andere Website oder ist kein Pfad ab dem Website-Stamm. **Abhilfe:** Geben Sie einen mit `/` beginnenden Pfad derselben Website an. |

## Codebeispiele

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | [Example](/de/components/blocks/example/) enthält keinen Codeblock. **Abhilfe:** Ergänzen Sie einen Markdown-Codeblock oder Codeblöcke für HTML, CSS und JavaScript. |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | In example steht Text außerhalb der Codeblöcke. **Abhilfe:** Verschieben Sie die Erläuterung aus dem Beispielblock. |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | CSS oder JavaScript ist vorhanden, aber HTML fehlt. **Abhilfe:** Ergänzen Sie einen Codeblock mit `html`. |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | Das Beispiel mischt Markdown mit HTML, CSS oder JavaScript. **Abhilfe:** Teilen Sie es in zwei Beispiele auf. |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | Zwei Codeblöcke verwenden dieselbe Sprache. **Abhilfe:** Fassen Sie sie zusammen. |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | Die Beispielbeschriftung ist leer. **Abhilfe:** Ergänzen Sie eine Beschriftung oder entfernen Sie das Attribut. |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | `preview` ist weder `auto`, `inline` noch `sandbox`. **Abhilfe:** Geben Sie einen dieser drei Werte an. |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | `preview=inline` ist gesetzt, aber das Beispiel führt ein Skript aus, verwendet eigene Stylesheets, wechselt das Theme (`theme_switch=true`) oder benötigt eine Desktop-Ansicht (`viewport=desktop`). Dies erfordert einen isolierten Frame. **Abhilfe:** Entfernen Sie `preview=inline` oder setzen Sie `preview=sandbox`. |
| `MARKDOWN_EXAMPLE_ID_INVALID` | Die `id` des Beispiels aus `examples/` ist ungültig. **Abhilfe:** Geben Sie einen mit `/` gegliederten Pfad in Kleinbuchstaben innerhalb von `examples/` an. |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | Das Beispiel enthält sowohl `id` als auch eigenen Code im Block. **Abhilfe:** Behalten Sie eine der beiden Varianten. |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | Die Seitenadresse in `src` des Beispiels ist ungültig oder verweist auf eine andere Website. **Abhilfe:** Verwenden Sie einen Pfad ab dem Stamm dieser Website, etwa `/de/demo/`. |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | Ein Ganzseitenbeispiel kombiniert `src` mit `id`, `preview`, Protokolloptionen (`log`, `log_console`, `log_open`), `theme_switch` oder `viewport`. **Abhilfe:** Verwenden Sie nur `src`. |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | Das Beispiel hat `scroll=true`, aber keine `height`: Der Frame hat keine Höhe, in der die Seite des Beispiels scrollen kann. **Abhilfe:** Geben Sie `height` in Pixeln an, etwa `height=480`, oder entfernen Sie `scroll=true`. |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | `log_open` oder `log_console=false` ist gesetzt, aber das Protokoll ist deaktiviert. **Abhilfe:** Geben Sie Ereignisse in `log` an oder aktivieren Sie `log_console=true`. Entfernen Sie andernfalls den Parameter. |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | Ein Ganzseitenbeispiel hat keine Tabs, ein Tab ist leer oder doppelt vorhanden oder vor der ersten `###`-Überschrift steht Text. **Abhilfe:** Beginnen Sie mit `### Dateiname` und setzen Sie unter jede Überschrift einen `:::code`-Block. |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | Ein Beispiel mit `id` wird außerhalb eines Projekt-Builds verwendet. **Abhilfe:** Bauen Sie die Seite im Website-Verzeichnis mit `docara build`. |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | Zwei Beispiele auf der Seite haben dieselbe Kennung. **Abhilfe:** Geben Sie ihnen unterschiedliche `id`-Werte oder Beschriftungen. |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | Die Seite ließ sich zur Prüfung der Beispiele nicht parsen. **Abhilfe:** Korrigieren Sie den vom Build gemeldeten Markup-Fehler beim Beispiel. |

## Landingpage-Blöcke

### Hero

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | [Hero](/de/components/layout/hero/) beginnt nicht mit einer Überschrift erster Ebene. **Abhilfe:** Beginnen Sie mit `# Titel`. |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | Es fehlt eine Beschreibung aus einem oder zwei Absätzen. **Abhilfe:** Ergänzen Sie nach der Überschrift einen oder zwei Absätze. |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | Hero enthält außer Überschrift, Absätzen, als Schaltflächen dargestellten Links und einem Bild weitere Elemente. **Abhilfe:** Entfernen Sie Listen, Tabellen und andere Blöcke. |
| `MARKDOWN_HERO_LINK_REQUIRED` | Eine Schaltfläche hat keinen Text. **Abhilfe:** Ergänzen Sie den Linktext. |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | Ein Link oder Bild verwendet ein unsicheres Schema. **Abhilfe:** Verwenden Sie `https://` oder einen Pfad innerhalb der Website. |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | Es sind mehrere Bilder vorhanden. **Abhilfe:** Behalten Sie eines. |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | `media=side` oder `media=background` ist ohne Bild gesetzt. **Abhilfe:** Ergänzen Sie ein Bild. |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | Bei `media=none` enthält Hero ein Bild. **Abhilfe:** Entfernen Sie das Bild oder setzen Sie `media=side`. |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | `media=side` ist ohne `layout=split` gesetzt. **Abhilfe:** Ergänzen Sie `layout=split`. |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | Das seitlich platzierte Bild hat einen leeren Alternativtext. **Abhilfe:** Beschreiben Sie das Bild in `![Beschreibung](...)`. |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | Ein Hintergrundbild hat einen Alternativtext. Als dekorativer Hintergrund soll es von Screenreadern übersprungen werden. **Abhilfe:** Lassen Sie den Alternativtext leer: `![](...)`. |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | Hintergrundoptionen sind ohne `media=background` gesetzt. **Abhilfe:** Ergänzen Sie `media=background` oder entfernen Sie die Optionen. |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | Das Bild fehlt unter `assets/` oder hat ein nicht unterstütztes Format. **Abhilfe:** Legen Sie es in `assets/` ab und geben Sie den Pfad `/assets/...` an. |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | Die Schreibweise des Pfads stimmt nicht mit dem Dateinamen überein. **Abhilfe:** Korrigieren Sie die Groß- und Kleinschreibung. |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | Eine Datei außerhalb von `content/<Sprache>/` verwendet ein Bild aus `/assets/`. **Abhilfe:** Verwenden Sie Hero auf Seiten im Sprachverzeichnis. |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` ist weder der Name eines Katalogeffekts noch eine Adresse der Form `https://.../effect.json`. **Abhilfe:** Geben Sie einen Effektnamen wie `aurora-curtain` an. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` oder `effect_data` ist ohne `effect` gesetzt. **Abhilfe:** Ergänzen Sie `effect` oder entfernen Sie die Attribute. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` ist kein JSON-Objekt. **Abhilfe:** Geben Sie Einstellungen als Objekt an, etwa `{"speed": 0.5}`. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | Die unter `effect_data` genannte Datei fehlt im Website-Verzeichnis. **Abhilfe:** Prüfen Sie den Pfad relativ zum Verzeichnis mit `docara.json`. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | Die unter `effect_data` genannte Datei enthält ungültiges JSON oder ist größer als 1 MiB. **Abhilfe:** Korrigieren Sie das JSON oder verkleinern Sie die Datei. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` ist absolut, enthält `..`, verweist auf einen Link oder auf eine Datei ohne die Endung `.json`. Auch ein aus der Adresse abgeleiteter, für `id` ungültiger Effektname führt zu diesem Fehler. **Abhilfe:** Legen Sie eine `.json`-Datei im Website-Verzeichnis ab und geben Sie den relativen Pfad an. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | Hintergrundeffekt und Hintergrundbild sind gleichzeitig angegeben. **Abhilfe:** Behalten Sie eine der beiden Optionen. |

Fehlercodes für die Effektkonfiguration in `docara.json` finden Sie unter [Hintergrundeffekte](/de/reference/errors/site/#hintergrundeffekte).

### Features, logos, CTA, showcase, promo, columns, surface

| Code | Ursache und Abhilfe |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | Features enthält nicht genau eine flache Aufzählung. **Abhilfe:** Verwenden Sie eine einzelne `-`-Liste ohne Unterpunkte. |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | Die Liste enthält weniger als zwei oder mehr als sechs Punkte. **Abhilfe:** Verwenden Sie zwei bis sechs Punkte. |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | Ein Punkt enthält mehrere Absätze oder ein nicht unterstütztes Element. **Abhilfe:** Verwenden Sie pro Punkt einen Textabsatz. |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | Ein Punkt enthält keinen sichtbaren Text. **Abhilfe:** Ergänzen Sie Text. |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | Das Bild in einem Punkt verwendet ein unsicheres Schema. **Abhilfe:** Verwenden Sie `https://` oder einen Pfad innerhalb der Website. |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | [Logos](/de/components/images-and-files/logos/) enthält nicht genau eine flache Liste. **Abhilfe:** Verwenden Sie eine einzelne `-`-Liste. |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | Es sind weniger als zwei oder mehr als zwölf Logos angegeben. **Abhilfe:** Verwenden Sie zwei bis zwölf Logos. |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | Ein Eintrag besteht nicht aus genau einem Absatz. **Abhilfe:** Verwenden Sie ein Bild oder einen Link mit einem Bild. |
| `MARKDOWN_CTA_LINK_REQUIRED` | CTA enthält nicht genau einen Link mit Text. **Abhilfe:** Behalten Sie einen als Schaltfläche dargestellten Link. |
| `MARKDOWN_CTA_LINK_UNSAFE` | Der Link verwendet ein unsicheres Schema. **Abhilfe:** Verwenden Sie `https://` oder einen Pfad innerhalb der Website. |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | Der Block beginnt nicht mit einer Überschrift der erforderlichen Ebene. **Abhilfe:** Setzen Sie die Überschrift in die erste Zeile. |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | Der Block enthält mehr als Absätze, Links und ein abschließendes Bild. **Abhilfe:** Entfernen Sie überzählige Inhalte und platzieren Sie das Bild am Ende. |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | Ein beschreibender Absatz fehlt. **Abhilfe:** Ergänzen Sie einen Absatz nach der Überschrift. |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | Das Bild fehlt. **Abhilfe:** Setzen Sie ein Bild in die letzte Zeile des Blocks. |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | Der Alternativtext des Bildes ist leer. **Abhilfe:** Beschreiben Sie das Bild. |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | Das Bild oder der Link verwendet ein unsicheres Schema. **Abhilfe:** Verwenden Sie `https://` oder einen Pfad innerhalb der Website. |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | Dem Link fehlt der Text. **Abhilfe:** Ergänzen Sie den Linktext. |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | Columns enthält weniger als zwei oder mehr als vier Spalten. **Abhilfe:** Teilen Sie den Inhalt in 2–4 Teile. |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | Die Spalten sind nicht durch eine einzelne `---`-Zeile mit Leerzeilen davor und danach getrennt. **Abhilfe:** Setzen Sie zwischen zwei Spalten eine eigene `---`-Zeile und umgeben Sie diese mit Leerzeilen. |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | Eine Spalte ist leer. **Abhilfe:** Ergänzen Sie Text oder verringern Sie die Spaltenanzahl. |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | Die Anzahl der Anteile in `ratio` entspricht nicht der Spaltenanzahl, etwa bei `ratio=2/1/1` für zwei Spalten. **Abhilfe:** Geben Sie pro Spalte einen Anteil an, etwa `ratio=2/1`, oder entfernen Sie den Parameter. |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | Beim Block [container](/de/components/layout/columns/#blockbreite) fehlt `width`. **Abhilfe:** Geben Sie den Spaltenanteil an, etwa `width=1/2`, oder setzen Sie `width=full`. |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | Ein `container` mit der Breite `1/4` oder `3/4` lässt sich im zwölfspaltigen Raster nicht mit gleich großen Rändern zentrieren. **Abhilfe:** Wählen Sie `1/3`, `1/2` oder `2/3` oder richten Sie den Block am Anfang bzw. Ende der Zeile aus (`align=start`, `align=end`). |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | Der Block `container` enthält keinen sichtbaren Inhalt. **Abhilfe:** Ergänzen Sie Text oder einen Block oder entfernen Sie den leeren Container. |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | [Surface](/de/components/layout/surface/) ist leer. **Abhilfe:** Ergänzen Sie Inhalt. |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | Eine Hintergrundposition ist ohne `background_image` gesetzt. **Abhilfe:** Ergänzen Sie `background_image` oder entfernen Sie die Positionsangaben. |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | `overlay_strength` ist bei `overlay=none` gesetzt. **Abhilfe:** Verwenden Sie `overlay=light` oder `overlay=dark`. |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | Das Hintergrundbild fehlt in `assets/`, die Groß- und Kleinschreibung weicht ab oder die Seite liegt außerhalb von `content/<Sprache>/`. **Abhilfe:** Legen Sie das Bild unter `assets/` ab und geben Sie den genauen Pfad `/assets/...` an. |

## Inline-Komponenten: Symbol, Badge, Schaltfläche und Taste

Inline-Komponenten stehen innerhalb eines Absatzes: `:icon[name]{...}`, `:badge[Text]{...}`, `:button[Text]{...}`, `:kbd[Taste]`. Ihre Parameter finden Sie unter [Symbol](/de/components/inline/icon/), [Badge](/de/components/inline/badge/), [Link-Schaltfläche](/de/components/inline/button/) und [Taste](/de/components/inline/kbd/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | Das Symbol gehört nicht zu den mit Docara gelieferten Material Symbols. Häufig liegt ein Tippfehler vor, etwa `:icon[setings]` statt `:icon[settings]`. **Abhilfe:** Prüfen Sie den Namen anhand der [Liste aller Symbolnamen](/de/components/inline/icon/#alle-symbolnamen) und korrigieren Sie ihn. |
| `CONTENT_COMPONENT_SLOT_INVALID` | Der Symbolname enthält Großbuchstaben, Leerzeichen oder andere unzulässige Zeichen, etwa `:icon[Search]`. **Abhilfe:** Verwenden Sie lateinische Kleinbuchstaben, Ziffern und `_`, etwa `check_circle`. |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | Die Komponente unterstützt den Parameter nicht, etwa bei `:kbd[Esc]{size=1}`. **Abhilfe:** Entfernen Sie den Parameter oder korrigieren Sie den Namen anhand der Komponentenseite. |
| `CONTENT_COMPONENT_PROP_INVALID` | Der Parameterwert ist unzulässig, etwa bei `:icon[search]{weight=bold}`, oder der Schaltfläche fehlt ein sicheres `href`. **Abhilfe:** Wählen Sie einen Wert von der Komponentenseite. |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | Die Parameter sind einzeln zulässig, in Kombination jedoch ungültig, etwa `:icon[search]{variant=main}` ohne Container. **Abhilfe:** Ergänzen Sie `container=square` oder `container=circle` oder entfernen Sie `variant`. |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | Die Dateien des Symbolsets in der Docara-Installation sind beschädigt oder passen nicht zueinander. **Abhilfe:** Installieren Sie Docara über Composer erneut. Melden Sie wiederkehrende Fehler im Docara-Repository. |

## Komponenten und ihre Parameter

Komponenten von SIMAI Framework werden als Blöcke mit JSON-Parametern aufgerufen. Die verfügbaren Parameter stehen auf der jeweiligen Seite im [Komponentenkatalog](/de/components/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | Die Komponente fehlt im Katalog dieser Docara-Version. **Abhilfe:** Verwenden Sie eine Katalogkomponente. Ein ähnliches HTML-Element ist kein Ersatz. |
| `FRAMEWORK_COMPONENT_ID_INVALID` | Der Komponentenname ist falsch geschrieben. **Abhilfe:** Kopieren Sie den Namen von der Komponentenseite. |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | Der Komponentenblock ist nicht geschlossen. **Abhilfe:** Ergänzen Sie die schließende Zeile. |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Die Komponentenparameter enthalten ungültiges JSON. **Abhilfe:** Prüfen Sie Anführungszeichen und Kommas. |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | Die Parameter bilden kein Objekt `{...}`. **Abhilfe:** Umschließen Sie die Parameter mit geschweiften Klammern. |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | Die Komponente ist in eine andere Komponente oder einen Block verschachtelt. **Abhilfe:** Verschieben Sie sie auf die oberste Seitenebene. |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | Der Komponentenblock beginnt mit einer Einrückung. **Abhilfe:** Entfernen Sie die Einrückung. |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | Die Seite ist nicht UTF-8-codiert. **Abhilfe:** Speichern Sie die Datei in UTF-8. |
| `FRAMEWORK_PROP_UNKNOWN` | Die Komponente hat keinen solchen Parameter. Die Meldung nennt `Komponente:Parameter`. **Abhilfe:** Entfernen Sie den Parameter oder korrigieren Sie seinen Namen. |
| `FRAMEWORK_PROP_REQUIRED` | Ein Pflichtparameter fehlt. **Abhilfe:** Ergänzen Sie ihn. |
| `FRAMEWORK_PROP_MANAGED` | Docara setzt den Parameter selbst, etwa eine Kennung. **Abhilfe:** Entfernen Sie den Parameter aus dem Aufruf. |
| `FRAMEWORK_PROP_TYPE_INVALID` | Der Wert hat den falschen Typ, etwa eine Zeichenkette statt einer Zahl. **Abhilfe:** Verwenden Sie den in der Meldung genannten Typ. |
| `FRAMEWORK_PROP_ENUM_INVALID` | Der Wert ist unzulässig. **Abhilfe:** Wählen Sie einen auf der Komponentenseite aufgeführten Wert. |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | Die Zahl liegt unter dem Minimum oder über dem Maximum. **Abhilfe:** Geben Sie einen Wert im zulässigen Bereich an. |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | Die Zeichenkette ist zu kurz oder zu lang. **Abhilfe:** Ergänzen oder kürzen Sie den Text. |
| `FRAMEWORK_PROP_PATTERN_INVALID` | Die Zeichenkette entspricht nicht dem Parameterformat. **Abhilfe:** Prüfen Sie das Format auf der Komponentenseite. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | Der Parameterwert ist laut `simai-framework.lock.json` für die statische Website unzulässig, etwa `"closable": true` oder `"type": "success"` bei `ui.alert`. Die Meldung nennt `Komponente:Parameter`. **Abhilfe:** Wählen Sie einen anderen Wert. Siehe [Smart-Komponenten ui.*](/de/components/simai-framework/smart-ui/). |
| `SMART_PROPS_INVALID` | Die Parameter der Smart-Komponente haben die Prüfung nicht bestanden. Die Meldung nennt den Feldpfad. **Abhilfe:** Vergleichen Sie die Parameter mit der Beschreibung der Smart-Komponente. |
| `TYPED_COMPONENT_UNSUPPORTED` | Docara kennt den Block nicht. **Abhilfe:** Prüfen Sie den Blocknamen im [Komponentenkatalog](/de/components/). |

## Seitenstruktur

Vor dem Rendern zerlegt Docara die Seite in Blöcke und prüft, ob jeder geöffnete Block geschlossen ist und an der jeweiligen Stelle stehen darf.

| Code | Ursache und Abhilfe |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | Dem Block fehlt die schließende Zeile. **Abhilfe:** Ergänzen Sie eine Zeile `:::` mit derselben Anzahl Doppelpunkte wie in der öffnenden Zeile. |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | Ein Block enthält einen weiteren Block, obwohl Verschachtelung hier unzulässig ist. **Abhilfe:** Verschieben Sie den inneren Block nach außen. Nur [Fläche](/de/components/layout/surface/), [Raster](/de/components/layout/grid/) und [Karte](/de/components/layout/card/) nehmen andere Blöcke auf. Die jeweils erlaubten Typen finden Sie auf der Blockseite. |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | Nach `:::` steht ein Name, der weder zu den Docara-Blöcken noch zu den Projektkomponenten gehört. **Abhilfe:** Prüfen Sie den Namen im [Komponentenkatalog](/de/components/). |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | Der Block ist leer, obwohl sichtbarer Inhalt erforderlich ist. **Abhilfe:** Ergänzen Sie Text oder entfernen Sie den Block. |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | Ein Codeblock beginnt innerhalb eines Blocks und endet außerhalb oder umgekehrt. **Abhilfe:** Schließen Sie den Codeblock vor der Zeile `:::`. Enthält der Codeblock selbst `:::`, begrenzen Sie ihn mit vier Backticks oder mit `~~~`. |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | Dem Codeblock fehlt die schließende Begrenzung. **Abhilfe:** Ergänzen Sie eine Zeile mit denselben Begrenzungszeichen wie am Anfang. |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | Die erste Zeile eines Codeblocks ist ungültig. Die Begrenzung besteht aus weniger als drei Zeichen oder mischt `` ` `` und `~`. **Abhilfe:** Beginnen Sie mit drei Backticks oder drei Tilden und geben Sie anschließend die Sprache an. |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | Dem [Beispiel](/de/components/blocks/example/) fehlt die schließende Zeile `:::`. **Abhilfe:** Ergänzen Sie diese nach dem letzten Codeblock des Beispiels. |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | Der Kommentar `<!--` ist nicht geschlossen. **Abhilfe:** Ergänzen Sie `-->`. |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | Die Seite enthält mehr als 128 Blöcke. **Abhilfe:** Teilen Sie die Seite auf. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | Die Fläche oder das Raster ist leer. **Abhilfe:** Ergänzen Sie Inhalt oder entfernen Sie den Block. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | Der Block enthält zu viele Kindelemente, etwa mehr als 64 Karten in einer Fläche. **Abhilfe:** Verteilen Sie die Inhalte auf mehrere Blöcke. |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | Der Block enthält ein unzulässiges Element, etwa eine Fläche in einer anderen Fläche oder eine nicht als einbettbar deklarierte Projektkomponente. **Abhilfe:** Verschieben Sie den inneren Block nach außen. Zulässige Kindelemente stehen auf der Blockseite. |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | Die Blöcke sind zu tief verschachtelt. **Abhilfe:** Verringern Sie die Tiefe. Die längste zulässige Kette ist „Fläche → Raster → Karte“. |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | Die Parameter der Projektkomponente enthalten ungültiges JSON. **Abhilfe:** Prüfen Sie Anführungszeichen und Kommas. |
| `DOCUMENT_SMART_PROPS_INVALID` | Die Komponentenparameter bilden kein Objekt `{…}`. **Abhilfe:** Umschließen Sie die Parameter mit geschweiften Klammern. |
| `DOCUMENT_IR_INPUT_INVALID` | Die Seite ist nicht als UTF-8-Text lesbar. **Abhilfe:** Speichern Sie die Datei in UTF-8. |

## Projektkomponenten

Projektkomponenten liegen in `smart/` und werden mit `:::project.name` und JSON-Parametern aufgerufen. Siehe [Smart-Komponenten](/de/development/smart-components/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | In `docara.json` ist der Namensraum `smart` deklariert, aber das Verzeichnis `smart/` fehlt oder ist ein Link. **Abhilfe:** Erstellen Sie ein reguläres Verzeichnis `smart/` im Projektstamm. |
| `PROJECT_SMART_TREE_UNSAFE` | Das Verzeichnis `smart/` enthält einen symbolischen Link oder einen Eintrag, der keine reguläre Datei ist. **Abhilfe:** Ersetzen Sie Links durch reguläre Dateien. |
| `PROJECT_SMART_CONFIGURATION_INVALID` | Der Abschnitt `smart` in `docara.json` ist ungültig. **Abhilfe:** Verwenden Sie `{"smart": {"namespace": "project"}}`. |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | Ein Komponentenparameter besteht die Prüfung nicht oder darf nicht aus Markdown gesetzt werden. Die Meldung nennt Komponente und Parameter. **Abhilfe:** Vergleichen Sie die Parameter mit `docara inspect smart <Name> --json`. |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | Die Komponente hat keine solche Ansicht (`view`) oder kein solches Preset (`preset`). **Abhilfe:** Wählen Sie einen Namen aus `docara inspect smart <Name> --json` oder entfernen Sie den Parameter. |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | Ein Pflichtslot ist leer, etwa die Optionen einer Auswahlliste. **Abhilfe:** Ergänzen Sie Kindelemente in diesem Slot. |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | Die Kindelemente der Komponente stehen im falschen Slot, sind zu zahlreich, haben einen unzulässigen Typ oder sind sowohl im Aufruf als auch in der Ansicht angegeben. **Abhilfe:** Vergleichen Sie Slots und Kindelemente mit `docara inspect smart <Name> --json`. |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | Die übergeordnete Komponente ist für diese Komponente nicht zugelassen. **Abhilfe:** Verschieben Sie die Komponente nach außen oder wählen Sie eine zulässige übergeordnete Komponente. |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | Die Komponenten sind zu tief verschachtelt. **Abhilfe:** Verringern Sie die Verschachtelungstiefe. |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | Dateien unter `smart/<Name>/` sind beschädigt, passen nicht zur Beschreibung in `manifest.json` oder liegen am falschen Ort. **Abhilfe:** Führen Sie `docara validate smart <Name>` aus und korrigieren Sie die genannte Datei. Für eine neue Komponente beginnen Sie mit `docara scaffold smart <Name> --dry-run`. |

## Gemeinsame Beispiele im Verzeichnis examples

Ein gemeinsames Beispiel liegt unter `examples/<Pfad>/` und wird mit `:::example {id="<Pfad>"}` aufgerufen. Siehe [Interaktives Beispiel](/de/components/blocks/example/#gemeinsames-beispiel-aus-dem-projekt).

| Code | Ursache und Abhilfe |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | Im Projektstamm fehlt das Verzeichnis `examples/`. **Abhilfe:** Legen Sie es neben `docara.json` an. |
| `PROJECT_EXAMPLE_NOT_FOUND` | Es gibt kein Beispielverzeichnis für diese `id`. **Abhilfe:** Prüfen Sie den Pfad. Bei `id="utilities/animation-duration"` wird unter `examples/utilities/animation-duration/` gesucht. |
| `PROJECT_EXAMPLE_CASE_COLLISION` | Die Groß- und Kleinschreibung der `id` weicht vom Verzeichnisnamen ab oder zwei Dateien unterscheiden sich nur in der Schreibweise. **Abhilfe:** Verwenden Sie Kleinbuchstaben für den Pfad und geben Sie den Dateien eindeutige Namen. |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | Der Beispielpfad führt aus `examples/` heraus oder das Verzeichnis ist nicht lesbar. **Abhilfe:** Legen Sie das Beispiel in einem regulären Verzeichnis innerhalb von `examples/` ohne Links ab. |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | Neben den Basisdateien sind nur `assets/` und Sprachvarianten von HTML, CSS und JS zulässig. Verwenden Sie im Dateinamen den Sprachcode aus `locales` in `docara.json` und verschieben Sie andere Dateien nach `assets/`. |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | Eine Sprachdatei wie `index.de.html` ist vorhanden, aber die Basisdatei fehlt. Ergänzen Sie `index.html` für Sprachen ohne eigene HTML-Datei. |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | `index.html`, `index.css` oder `index.js` ist größer als 1 MiB, nicht UTF-8-codiert, ein symbolischer Link oder ein Hardlink. **Abhilfe:** Speichern Sie eine reguläre, kleinere Datei in UTF-8. |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | `assets` im Beispiel ist kein reguläres Verzeichnis. **Abhilfe:** Ersetzen Sie es durch ein Verzeichnis. |
| `PROJECT_EXAMPLE_ASSET_INVALID` | Eine Datei in `assets/` ist ein Link, größer als 10 MiB oder eine nicht UTF-8-codierte Textdatei. **Abhilfe:** Verwenden Sie eine reguläre, kleinere Datei und speichern Sie Text in UTF-8. |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | Der Dateityp in `assets/` wird nicht unterstützt. **Abhilfe:** Verwenden Sie AVIF, CSS, GIF, ICO, JPEG, JS, JSON, MP3, MP4, OTF, PDF, PNG, SVG, TTF, TXT, WAV, WebM, webmanifest, WebP, WOFF oder WOFF2. |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | Die Dateien in `assets/` eines Beispiels sind zusammen größer als 50 MiB. **Abhilfe:** Verkleinern oder entfernen Sie große Dateien. |

## Seite prüfen

Diese Befunde liefern `docara validate page <Pfad>` und `docara inspect page` bereits vor dem Build.

| Code | Ursache und Abhilfe |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | Ein Link verweist auf eine fehlende Seite dieser Website. **Abhilfe:** Korrigieren Sie die Zieladresse. |
| `PAGE_ASSET_MISSING` | Ein Bild verweist auf eine fehlende Datei. **Abhilfe:** Legen Sie die Datei in `assets/` ab oder korrigieren Sie den Pfad. |

## Inhaltsverzeichnis und Suche innerhalb der Seite

| Code | Ursache und Abhilfe |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth` liegt außerhalb des Bereichs 2–6. **Abhilfe:** Geben Sie eine Zahl von 2 bis 6 an. |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | Die Überschrift enthält keinen Text, etwa weil sie nur aus einem Bild ohne Alternativtext besteht. **Abhilfe:** Ergänzen Sie Text oder einen Alternativtext für das Bild. |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | Die Seite enthält ungültige UTF-8-Bytes. **Abhilfe:** Speichern Sie die Datei in UTF-8. |
