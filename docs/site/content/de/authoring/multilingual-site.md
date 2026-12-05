---
description: Mehrsprachige Websites mit beliebig vielen BCP-47-Locales, eigenen Adressen und Schreibrichtungen, übersetzten Oberflächentexten und einer Prüfung der Aktualität von Übersetzungen.
tags: [i18n, l10n, übersetzung, lokalisierung, mehrsprachigkeit, sprache, sprachen]
---

# Mehrsprachige Website

Docara unterstützt beliebig viele Locales mit BCP-47-Tags wie `ar`, `zh-Hans`, `fr-CA` oder `sr-Latn-RS`. Jede Locale hat einen eigenen Markdown-Verzeichnisbaum, ein öffentliches URL-Präfix, eine Schreibrichtung und eine ausdrücklich konfigurierte Fallback-Kette für die gemeinsamen Oberflächentexte. Ein Befehl baut alle deklarierten Locales.

Das folgende Beispiel verwendet Englisch als Standardsprache und veröffentlicht sie unter `/en/`. Die Inhalte werden auf Russisch (`/ru/`) verfasst und ins Englische und Arabische (`/ar/`) übersetzt. Die Adresse `/` leitet immer auf die Standard-Locale weiter.

## 1. Dieselbe Inhaltsstruktur anlegen

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

Ein Beispiel für eine englische Startseite in `content/en/index.md`:

```markdown
# Documentation

Start with the installation guide.
```

Legen Sie die Seiten der anderen Sprachen unter denselben relativen Pfaden an. Übereinstimmende Pfade wie `index.md` und `guide/install.md` verbinden Seiten für `hreflang` und die Sprachumschaltung. Fehlende Übersetzungen werden nicht erraten.

Jede Sprache benötigt unter `content/<locale>/lang.json` eine eigene Datei mit Oberflächentexten wie „Suche“, „Zum Inhalt“ und „Kopieren“. Ohne sie bricht der Build mit `MESSAGE_NOT_FOUND` ab. Für Englisch und Russisch können Sie die fertigen Dateien aus dem Paket übernehmen:

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

Für eine andere Sprache übersetzen Sie eine dieser Dateien. Ist eine Ersatzsprache angegeben, darf die Datei unvollständig sein: Fehlende Pflichttexte kommen aus der Ersatzsprache, für weitere Texte gelten die integrierten Vorgaben (siehe Schritt 2).

## 2. Locales deklarieren

Ersetzen Sie `docara.json` durch dieses vollständige, lauffähige Register:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russisch",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Jede in `fallbacks` genannte Locale muss im selben Register stehen. Die arabische `content/ar/lang.json` darf unvollständig sein: Fehlende Pflichttexte stammen dann aus der englischen `content/en/lang.json`. Markdown-Inhalte werden dadurch nicht übersetzt. Für eine von rechts nach links geschriebene Sprache wie Arabisch geben Sie ausdrücklich `"direction": "rtl"` an.

Jede Sprache kann ein eigenes Hauptmenü haben. In diesem Beispiel legt `content/ar/section.json` die arabischen Menüeinträge fest:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Die `content/en/section.json` legt unabhängig davon eine andere Auswahl fest:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Docara verlangt weder dieselbe Anzahl von Einträgen noch übersetzt es die Beschriftungen automatisch.

## 3. Aktualität der Übersetzungen prüfen

`translation_tracking` verändert weder Routing noch Fallbacks oder `missing_page_policy`. Es vergleicht das Markdown und die `lang.json` jeder Übersetzung mit der Ausgangssprache (`source_locale`, hier Russisch) und erstellt einen Bericht, ohne den Build anzuhalten:

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

Seiten mit demselben relativen Pfad werden automatisch zugeordnet. Bei unterschiedlichen Pfaden geben Sie beiden Seiten denselben `translation_key`. Ähnliche Titel allein erzeugen keine Zuordnung. Eine bewusste Ausnahme wird mit Begründung in `translations.lock.json` festgehalten.

Eine Übersetzung muss die Struktur der Seite beibehalten: Überschriftenebenen, `:::`-Blöcke und ihre Parameter, Links, Tabellen, Listen und Codeblöcke. Abweichungen ergeben `structure_mismatch`. Folgendes darf sich ändern:

- der Text von Überschriften, Beschriftungen, Absätzen und Links;
- der Sprachteil interner Links und ihre Anker: `/fr/start/quick-start/#modifier-une-page` und `/en/start/quick-start/#change-a-page` gelten ebenso als derselbe Verweis wie `#modifier-une-page` und `#change-a-page`;
- die Zieladresse auf derselben externen Website: `https://semver.org/lang/ru/` und `https://semver.org/` gelten als derselbe Link. So kann die Übersetzung auf die passende Sprachversion der fremden Seite verweisen;
- lesbarer Text in `:::`-Parametern (`label`, `title`, `alt`, `caption`, `text`), die Dateigröße (`file_size`), der ausgewählte Reiter (`default`) und der Sprachteil in `src` und `href`. `/ru/demo/` und `/en/demo/` werden ebenso als dieselbe Adresse behandelt wie `inputs.json` und `inputs.en.json`;
- der Inhalt von Codeblöcken, etwa Kommentare und Beispieltexte. Verglichen werden nur Anzahl und Sprache der Blöcke.

Erstellen Sie nach der Prüfung zuerst einen an die Datei-Hashes gebundenen Plan und wenden Sie dann genau dessen Kennung an:

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Ein geprüfter Satz lässt sich mit einem einzigen Plan abnehmen. Wiederholen Sie `--key`, geben Sie ein Schlüsselpräfix für einen Abschnitt an oder verwenden Sie die Auswahl eines gefilterten Berichts:

```bash
# Zwei Schlüssel
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# Der gesamte Abschnitt guide/
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# Alle Treffer von translations status --locale=en --status=unverified
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# Zeichenketten aus lang.json
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

Nur ausgewählte Einträge mit `unverified` oder `stale` erscheinen im Plan unter `accepted`. Alle anderen Statuswerte (etwa `orphan`, `missing` oder `structure_mismatch`) bleiben unverändert und stehen unter `skipped`. Der Plan ist an die Hashes aller gelesenen Dateien gebunden. Wenden Sie ihn mit demselben Befehl und `--apply=<plan-sha256>` an. Eine Ausnahme (`--exclude-reason`) gilt weiterhin jeweils für einen einzelnen Schlüssel.

Ändern sich zwischen den Befehlen Markdown, `lang.json`, Konfiguration oder Lockdatei, wird die Anwendung abgebrochen. `ai_verified` kennzeichnet eine technisch und inhaltlich durch KI geprüfte Übersetzung. `human_reviewed` wird erst nach einer gesonderten redaktionellen Prüfung vergeben. Der Builder ruft weder KI noch Netzwerkdienste auf und ändert die Quelldateien nicht.

### Automatisch erzeugte Bereiche

Ein Projektskript erzeugt mitunter Teile einer Seite, etwa eine Versionszeile oder eine Referenz aus dem Quellcode. Diese Teile können sich mit jeder Veröffentlichung ändern, obwohl der Text gleich bleibt. Damit die Übersetzung deshalb nicht als veraltet gilt, umschließen Sie den Bereich mit Markierungen, jede auf einer eigenen Zeile:

```markdown
<!-- docara:generated -->
Aktuelle Version: 2.4.1
<!-- /docara:generated -->
```

Alles zwischen den Markierungen bleibt bei der Aktualitäts- und Strukturprüfung unberücksichtigt. Ihr Skript muss den Bereich für jede Sprache erzeugen. Docara übersetzt oder generiert ihn nicht. Die Markierungen erscheinen nicht auf der veröffentlichten Seite.

## Strenger Modus publish-current

Im Modus `report` veröffentlicht der Build alle Übersetzungen unverändert. Aktivieren Sie den strengen Modus, wenn Leser keine veralteten oder ungeprüften Übersetzungen sehen sollen:

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

Für jede Seite der Ziel-Locale gilt:

| Übersetzungsstatus | Inhalt unter der Adresse der Übersetzung |
|---|---|
| `current`, `excluded` | Die Übersetzung unverändert |
| `stale`, `unverified`, `structure_mismatch` | Die Ausgangsseite mit einem Hinweis in der Zielsprache |
| `orphan` | Keine Veröffentlichung, da die Ausgangsseite fehlt |
| `missing` | Wie bisher gemäß `locales.missing_page_policy` |
| `duplicate_key` | Abbruch des Builds, da die zu veröffentlichende Seite nicht eindeutig ist |

Die Ausgangsseite bleibt sichtbar, weil Links, Lesezeichen und Sprachumschaltung die Übersetzungsadresse womöglich bereits verwenden und das Original verlässlicher ist als eine veraltete Fassung. Eine fehlende Seite (`missing`) bleibt hingegen fehlend. Die Regel `missing_page_policy` gilt unverändert.

Eine Seite, die das Original anzeigt:

- erhält Menü, Theme und Oberfläche der Ziel-Locale (`lang="en"`), während Inhalt und Überschrift aus der Ausgangsseite stammen;
- kennzeichnet den Originaltext mit seiner Sprache: `<article>` und Einträge des Seiteninhaltsverzeichnisses erhalten `lang` der Ausgangs-Locale und bei anderer Schreibrichtung auch `dir`. So verwendet der Screenreader die passende Stimme. Hinweis und Oberfläche bleiben in der Zielsprache;
- beginnt mit einem Hinweis samt Link zum Original (Wortlaut siehe unten);
- erhält `<meta name="robots" content="noindex">` und ein `canonical` auf die Ausgangsseite. Sie erscheint weder in den `hreflang`-Verweisen der beiden Seiten noch in der internen Suche oder in `sitemap.xml`.

Der englische Standardhinweis lautet „This page is being translated; the original is shown ({source}).“ Für Russisch gibt es einen entsprechenden Text. Überschreiben Sie ihn bei Bedarf mit `language.fallback_notice` in `content/<locale>/lang.json`. `{source}` wird durch den Link zur Ausgangsseite ersetzt:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "This page is being translated; showing the Russian original ({source})."
  }
}
```

Oberflächentexte aus `lang.json` mit dem Status `stale`, `unverified` oder `structure_mismatch` ersetzt Docara durch den Text der Ausgangs-Locale. Für fehlende Texte gelten weiterhin die Regeln der jeweiligen Locale.

Der Build meldet, welche Veröffentlichungen zurückgestellt wurden:

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

Dieselbe Liste steht im Build-Nachweis `build_<environment>.docara/translation-publication.json`. Der Modus `report` funktioniert wie bisher.

## 4. Alle Sprachen bauen und prüfen

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Prüfen Sie die Weiterleitung von `/` und anschließend `/ru/`, `/en/` und `/ar/`. Auf verbundenen Seiten müssen die Sprachschaltfläche mit Symbol, das Sprachmenü und `hreflang` funktionieren. Das HTML-Wurzelelement der arabischen Seite muss `lang="ar"` und `dir="rtl"` tragen. Der Suchindex speichert die Locale jedes Eintrags und unterscheidet gleichnamige Routen verschiedener Sprachen.

## Wenn eine Übersetzung fehlt

Fehlt bei `missing_page_policy: "skip"` die Datei `content/ar/guide/install.md`, entsteht keine arabische Installationsseite. Die Sprachumschaltung verweist auf keine erfundene URL. Soll der Seitenbestand in allen Sprachen übereinstimmen, wählen Sie `"error"`. Der Build nennt dann beim Abbruch den genauen erwarteten Pfad. Kopieren Sie kein russisches Markdown als versteckten Ersatz: Wird die Adresse vor der Übersetzung gebraucht, wählen Sie `"redirect"` oder `"source"` (siehe unten). Stammt ein Oberflächentext tatsächlich aus `fallbacks`, weist der Übersetzungsbericht dessen Herkunft gesondert aus. Die eigene Übersetzung gilt weiterhin als fehlend.

## Quellsprache, Sprachstatus und Weiterleitungen

Diese Einstellungen folgen dem gemeinsamen SIMAI-Lokalisierungsstandard: Seiten werden in einer Sprache geschrieben und zuerst ins Englische übersetzt. Unter der Adresse seiner eigenen Sprache sieht ein Leser nie Text in einer anderen Sprache.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` ist die Sprache, in der die Seiten geschrieben werden. Sie kann von `default_locale` abweichen: Die Standardsprache lässt sich später auf Englisch umstellen, ohne die Quelle anzufassen. Hat eine Sprache keine eigene `fallbacks`-Liste, bildet Docara die Kette selbst: zuerst Englisch, dann die Quellsprache. Im Beispiel hat Italienisch die Kette `it → en → ru`, Englisch die Kette `en → ru`. Ist `translation_tracking` aktiviert, muss dessen `source_locale` mit `authoring_locale` übereinstimmen.
- `state` einer Sprache: `published` (Standard) bedeutet, dass alle die Sprache sehen. Bei `in_progress` werden ihre Seiten nur in der Vorschau (`docara preview`) gebaut und fehlen im regulären Build. Bei `planned` wird die Sprache gar nicht gebaut. Eine nicht veröffentlichte Sprache fehlt in der Sprachauswahl, in `hreflang` und in der Sitemap. Die Standardsprache muss immer veröffentlicht sein.
- `missing_page_policy: "redirect"`: Fehlt einer veröffentlichten Sprache eine Seite, führt ihre Adresse zur selben Seite in der ersten Sprache der Kette, die diese Seite hat. Im Beispiel führt `/it/guide/install/` zu `/en/guide/install/` und, wenn es auch keine englische Seite gibt, zu `/ru/guide/install/`. Existiert die Seite in keiner Sprache, gibt es keine Adresse, und der Server antwortet mit der 404-Seite.
- `missing_page_policy: "source"`: Die Adresse einer fehlenden Seite leitet nicht weiter, sondern zeigt an Ort und Stelle dieselbe Seite aus der ersten Sprache der Kette, die sie hat (dieselbe Auswahl wie bei `"redirect"`). Menü, Kopfzeile und Oberfläche bleiben in der Sprache der Adresse (`<html lang="it">`), der Artikeltext ist mit der Sprache des Originals ausgezeichnet (`<article lang="en">`), und vorangestellt steht ein Hinweis in der Sprache der Adresse mit einem Link zum Original: der Text `language.fallback_notice` aus `lang.json`, derselbe wie im [Modus publish-current](#strenger-modus-publish-current). Die Seite erhält `<meta name="robots" content="noindex">` und `<link rel="canonical">` auf das Original und fehlt in `sitemap.xml`, `hreflang` und der Website-Suche. Dateien und Bilder der Quellsprache werden unter dem Präfix der Adresssprache veröffentlicht, damit die relativen Links des Artikels funktionieren. Im Build-Beleg `resolved-page-plans.json` hat eine solche Seite `translation_fallback` mit dem Status `missing`, der Quell-Locale und dem Pfad der Quelldatei.
- Adressen einer noch nicht veröffentlichten Sprache führen zur Standardsprache: Im Beispiel führt `/de/guide/install/` zu `/ru/guide/install/`.

Docara baut eine statische Website. Eine Weiterleitung ist daher eine kleine HTML-Seite mit `<meta http-equiv="refresh">`, `noindex` und einem Canonical-Link auf die Zielseite. Ihr Text ist in der Sprache der Adresse verfasst. Das funktioniert auf jedem statischen Hosting; eine 302-Antwort ist nur möglich, wenn der Server selbst dafür eingerichtet ist. Weiterleitungen erscheinen weder in der Sitemap noch in `hreflang`. Der Build schreibt die Liste aller Weiterleitungen in `locale-routes.json` neben seine übrigen Berichte. Die Wurzel `/` führt auf dieselbe Weise zur Standardsprache, wenn `locale_routing.root: "redirect"` gesetzt ist.

## Aufbau der Sprachversionen

### Aufteilung der Daten

- `docara.json`, `section.json`, `*.page.json` und der Komponentenkatalog enthalten Struktur, IDs, Parameter und Beziehungen.
- Markdown enthält die übersetzbaren Inhalte jeder Locale.
- In `content/<locale>/lang.json` stehen ausschließlich wiederkehrende Oberflächentexte. Seitentexte und Komponentenparameter gehören nicht dorthin.
- PHP, JavaScript und Vorlagen verwenden semantische Nachrichten-IDs und prüfen nicht auf bestimmte Sprachwerte wie `ru` oder `en`.

Für eine weitere Sprache sind daher weder ein zusätzlicher Zweig im Generator noch Kopien von PHP-Code erforderlich.

### Locale-Register und Adressen

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russisch",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

Der Schlüssel einer Locale ist ihr kanonisches BCP-47-Tag. `public_prefix` legt nur die Adresse fest und muss dem Tag nicht entsprechen. Die Verzeichnisse `content_root` der Locales dürfen sich nicht überschneiden. `locales`, `default_locale` und `locale_routing` werden ausschließlich in `docara.json` festgelegt.

`locale_routing.strategy: "prefixed"` aktiviert symmetrische Adressen. Jede Locale, auch die Standard-Locale, benötigt ein Präfix, etwa `/en/` für Englisch und `/ru/` für Russisch. `root: "redirect"` erzeugt die statische Seite `/` mit einer Weiterleitung auf `default_locale`. Die Browsersprache wird bewusst nicht automatisch ausgewählt, damit eine Adresse stets dieselbe Sprache bezeichnet. Mit `legacy_unprefixed_redirects: true` erzeugt der Build für jede frühere Adresse ohne Präfix eine Weiterleitung und protokolliert sie in `build_<environment>.docara/locale-routes.json`. Weiterleitungen des Projekts konfigurieren Sie getrennt in [`redirects.json`](/de/authoring/redirects/).

Bestehende Projekte müssen nicht sofort auf Präfixe umstellen. `strategy: "default_unprefixed"` lässt das Präfix der Standardsprache leer und veröffentlicht sie wie frühere Docara-Versionen unter der Wurzel. Auch die Vorlage `minimal` verwendet diesen Modus. Für beide Modi gilt dieselbe Prüfung, aber ihre Regeln dürfen in einer Konfiguration nicht vermischt werden.

`locales.missing_page_policy: "skip"` veröffentlicht nur vorhandene Seiten. `"error"` verlangt für alle Locales denselben Bestand an Adressen und bricht andernfalls mit `LOCALE_PAGE_MISSING` und dem erwarteten Dateipfad ab. `"redirect"` leitet die Adresse einer fehlenden Seite zu einer Fallback-Sprache weiter, und `"source"` zeigt unter dieser Adresse die Seite der Fallback-Sprache mit einem Hinweis, `noindex` und einem Canonical-Link auf das Original (siehe [oben](#quellsprache-sprachstatus-und-weiterleitungen)). Die übrigen Modi übernehmen keine Seitentexte aus einer anderen Locale.

### Oberflächentexte und Fallbacks

Gemeinsame Beschriftungen stehen pro Locale in `content/<locale>/lang.json`. Integrierte Standardtexte gibt es unter anderem für das Kopieren und Umbrechen von Code, die responsive Vorschau von Beispielen, Schriftgröße und Seitenbreite, „Einstellungen“ und „Einstellungen zurücksetzen“, „Lesemodus“ und „Inhaltsverzeichnis ausblenden“ sowie die Pause- und Wiedergabeschaltfläche für den animierten Hero-Hintergrund (`effects.pause`, `effects.play`). Die eingebauten Texte liegen auf Englisch und Russisch vor. Entscheidend ist der primäre Sprachteil des Tags: `ru` und `ru-RU` erhalten russische Texte, Sprachen ohne eigenen Satz englische.

Schlüssel in `lang.json` haben Vorrang vor integrierten Werten. Sie können jeden Text im Projekt überschreiben. Die grundlegenden Texte für Kopfzeile, Suche, Navigation und Einstellungsbereich sind Pflicht. Fehlt die eigene Datei einer Locale, stoppt der Build. Die Datei darf aber unvollständig sein: Fehlende Pflichttexte sucht Docara entlang der deklarierten `fallbacks`. Für Texte mit integrierter Vorgabe verwendet es diese. Docara leitet die Fallback-Sprache nicht aus dem Namen ab und ersetzt damit nie eine Markdown-Seite. Alle Schlüssel finden Sie unter [Oberflächentexte in lang.json](/de/reference/lang-json/).

### Ergebnis des Builds

Jede Locale erhält einen eigenen Adressbaum, eigene `lang`- und `dir`-Angaben, eine eigene Navigation und einen lokalisierten Komponentenkatalog. Zusammengehörige Seiten erhalten `hreflang` und die Sprachumschaltung. Jede Inhaltsseite verweist per Canonical auf sich selbst. `hreflang="x-default"` verweist auf die feste Weiterleitung an der Wurzel. Für eine Sprache mit Schreibrichtung von rechts nach links geben Sie `"direction": "rtl"` an. Docara setzt am HTML-Wurzelelement `dir="rtl"` und leitet die Richtung nicht aus einer Liste bekannter Sprachen ab.

Fehlt eine entsprechende Seite in einem anderen Sprachbaum, bietet die Umschaltung dafür keine Übersetzung an. Verknüpft werden nur identische relative Inhaltspfade oder Seiten mit demselben `translation_key`.

### Übersetzungsstatus

`translation_tracking` ist eine unabhängige Berichtsfunktion. Sie ändert weder Fallbacks, Adressen noch `missing_page_policy`, sondern meldet `current`, `stale`, `missing`, `unverified`, `orphan`, `duplicate_key`, `structure_mismatch` und `excluded`. Der Standardmodus `report` meldet nur. Der Modus `publish-current` ist [weiter oben beschrieben](#strenger-modus-publish-current).

Für jede Übersetzung zeigt der Bericht außerdem die Kennzeichen des SIMAI-Standards: `translation_status` ist `machine` (kein Mensch hat die Übersetzung gelesen), `reviewed` (gelesen und mit `--review=human_reviewed` übernommen) oder `outdated` (die Quelle hat sich nach der Übernahme geändert). `translated_at` ist der Tag, an dem der Übersetzungstext in seiner aktuellen Form übernommen wurde. Der Fingerabdruck der Quelle steht in `source_sha256`.

Der Textbericht beginnt mit einer Zeile pro Sprache:

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` eignet sich für CI: Der Befehl endet mit einem Fehler, wenn ein doppelter Schlüssel, eine Seite ohne Quelle oder ein Oberflächentext ohne englische Übersetzung vorliegt. Fehlende, veraltete und überzählige Übersetzungen erscheinen im Bericht, stoppen aber kein Release.

## Eine weitere Sprache hinzufügen

Zum Hinzufügen einer Sprache genügt ein Befehl:

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

`--dry-run` zeigt die geplanten Änderungen, ohne Dateien zu schreiben. Ohne diese Option führt der Befehl folgende Schritte aus:

1. Er ergänzt `locales` in `docara.json`. Die Beschriftung ist der Eigenname der Sprache (`English`, `Deutsch`), die Schreibrichtung folgt der Sprache (`rtl` etwa für Arabisch, Hebräisch und Persisch), und das Präfix ist der kleingeschriebene Code (`fr-ca` für `fr-CA`). Beschriftung und Richtung lassen sich mit `--label="Français (Canada)" --direction=ltr` vorgeben.
2. Er legt neben dem Verzeichnis der Standardsprache `content/<code>/` mit einer `lang.json` an. Für Englisch und Russisch kommt die fertige Docara-Datei zum Einsatz. Für andere Sprachen entsteht eine leere Datei und `fallbacks` nennt die Ausgangssprache. Deren Texte gelten, bis Sie eigene eintragen.
3. Enthält der Ordner noch keine Seiten, legt er dort die Startseite der Ausgangssprache mit `draft: true` ab. Der Build benötigt mindestens eine Seite pro Sprache. Da Entwürfe nicht veröffentlicht werden, gelangen keine unübersetzten Inhalte auf die Website. Übersetzen Sie die Seite und entfernen Sie `draft: true`.
4. Ist die Verfolgung noch nicht eingerichtet, aktiviert er `translation_tracking` mit der bisherigen Standardsprache als Ausgangssprache und erstellt `translations.lock.json`. `translations status --locale=<code>` zeigt sofort, welche Seiten zu übersetzen sind.

Weitere Seiten werden nicht kopiert. Legen Sie die Übersetzungen unter denselben relativen Pfaden an. Bis dahin gilt `missing_page_policy`. Enthält ein vorhandener Sprachordner bereits übersetzte Seiten, bleiben diese unverändert. Der Befehl registriert dann nur die Sprache.

### Die neue Sprache als Standard festlegen

Mit `--default` wird die neue Sprache auch zur Standardsprache (`default_locale`):

```bash
php vendor/bin/docara locale add en --default
```

Die Standardsprache benötigt eine veröffentlichte Startseite. Übersetzen Sie also zuerst mindestens `content/en/index.md`. Sonst bricht der Befehl mit `LOCALE_DEFAULT_HOME_MISSING` ab. Anschließend:

- erhalten alle Sprachen ein Präfix (`strategy: "prefixed"`, `root: "redirect"`). `/` führt auf `/en/`, die frühere Standardsprache liegt beispielsweise unter `/ru/`;
- erhält jede veröffentlichte Seite der früheren Standardsprache, die zuvor kein Präfix hatte, eine Weiterleitung in `redirects.json`, etwa `guide/install` → `ru/guide/install`. Bestehende Links und Lesezeichen öffnen dieselbe Seite in derselben Sprache. Zuvor über `legacy_unprefixed_redirects` erzeugte Weiterleitungen werden in die Datei übernommen und die Option wird ausgeschaltet, damit sie nach dem Wechsel nicht zu einer anderen Sprache führen;
- werden vorhandene Weiterleitungen auf präfixlose Seiten der früheren Standardsprache auf deren neue Adressen umgeschrieben. So bleiben keine Weiterleitungsketten;
- bleibt die bisherige Ausgangssprache für Übersetzungen erhalten. Die Texte entstehen weiterhin in ihr. Nur die Sprache, die Leser zuerst sehen, ändert sich.

Verwendet eine Website bereits Präfixe ohne `legacy_unprefixed_redirects`, ändern sich die Seitenadressen und `redirects.json` nicht.

Der Befehl schreibt nichts, wenn der Sprachcode kein BCP-47-Tag mit zwei- oder dreibuchstabigem Sprachkürzel ist, die Sprache bereits in `locales` steht, `docara.json` die Prüfung nicht besteht oder die Website für ein Portal gebaut wird. Die Dateien werden zusammen geschrieben. Schlägt ein Schreibvorgang fehl, werden bereits geschriebene Dateien wiederhergestellt. Codes stehen unter [Fehler in den Website-Einstellungen](/de/reference/errors/site/).

Manuell fügen Sie die Sprache so hinzu:

1. Ergänzen Sie die Locale in `locales`.
2. Erstellen Sie den `content_root` und den Markdown-Baum mit denselben relativen Pfaden.
3. Legen Sie `content/<locale>/lang.json` mit den gemeinsamen Oberflächentexten an.
4. Konfigurieren Sie ausdrücklich `fallbacks`, wenn die Datei unvollständig ist.
5. Führen Sie `build` und `verify-static` aus.

## Siehe auch

- [Oberflächentexte in lang.json](/de/reference/lang-json/) – alle Schlüssel der Datei
- [Weiterleitungen](/de/authoring/redirects/)
- [Menüs und Abschnitte](/de/authoring/navigation/) – Hauptmenüs der einzelnen Locales
