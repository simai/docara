---
description: "Fehlercodes der Website-Konfiguration zu Weiterleitungen, Sprachen, lang.json, Suche, Effekten, 404-Seite, Adresse, Theme, Markenauftritt und Portal mit Abhilfen."
---

# Fehler in den Website-Einstellungen

Diese Fehler betreffen `docara.json`, `redirects.json`, `lang.json` und websiteweite Einstellungen. Die Felder sind in der [Referenz der Website-Einstellungen](/de/reference/docara-json/) beschrieben.

## Weiterleitungen

Weiterleitungen stehen in der unter `redirects_file` angegebenen Datei, meist `redirects.json`. Jeder Eintrag hat die Form `{"from": "alter/pfad", "to": "neuer/pfad"}` ohne führenden `/`. Siehe [Weiterleitungen](/de/authoring/redirects/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | Der Pfad in `redirects_file` ist absolut oder enthält `..`. **Abhilfe:** Geben Sie eine Datei innerhalb des Projekts an, etwa `redirects.json`. |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | Die Datei fehlt oder ist nicht lesbar. **Abhilfe:** Prüfen Sie Dateinamen und Leserechte. |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | Der Dateipfad führt über einen symbolischen Link. **Abhilfe:** Ersetzen Sie den Link durch die eigentliche Datei. |
| `PORTABLE_REDIRECT_JSON_INVALID` | Die Datei enthält ungültiges JSON. **Abhilfe:** Korrigieren Sie die Syntax. |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | Die Datei enthält kein Objekt. **Abhilfe:** Verwenden Sie als Grundstruktur `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}`. |
| `PORTABLE_REDIRECT_RECORD_INVALID` | Ein Eintrag in `redirects` ist kein Objekt. **Abhilfe:** Schreiben Sie jeden Eintrag als `{"from": "...", "to": "..."}`. |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | Dieselbe alte Adresse kommt zweimal vor. **Abhilfe:** Behalten Sie einen Eintrag. |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | Die Weiterleitung verweist auf sich selbst oder auf eine weitere Weiterleitung. **Abhilfe:** Verweisen Sie direkt auf die endgültige Zielseite. |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | Zu der neuen Adresse gibt es keine Seite. **Abhilfe:** Geben Sie die Adresse einer vorhandenen Seite an, etwa `de/start/quick-start`. Bei Sprachen mit Präfix gehört dieses zur Adresse. |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | Die neue Adresse ähnelt einer Seitenadresse, stimmt aber nicht genau mit ihr überein. **Abhilfe:** Kopieren Sie die Adresse von der gebauten Website ohne `/` am Anfang und Ende. |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | Unter der alten Adresse liegt weiterhin eine Seite. **Abhilfe:** Entfernen Sie die Weiterleitung oder löschen oder benennen Sie die alte Seite um. |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | Die alte Adresse ist bereits durch eine Datei aus `assets/` oder aus den Inhalten belegt. **Abhilfe:** Ändern Sie die Adresse oder verschieben Sie die Datei. |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | Die Weiterleitungsseite ließ sich beim Build nicht schreiben. **Abhilfe:** Prüfen Sie Speicherplatz und Berechtigungen am Build-Verzeichnis und wiederholen Sie den Build. |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | Interner Build-Fehler: Beim Erzeugen der Weiterleitungen stehen die genauen Seitenadressen noch nicht fest. **Abhilfe:** Bauen Sie die gesamte Website neu. Melden Sie wiederkehrende Fehler im Docara-Repository. |

## Sprachen

`locales` legt die Sprachen fest, `locale_routing` ihre Adressen. Siehe [Sprachen und Routing](/de/authoring/multilingual-site/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `LOCALE_TAG_INVALID` | Der Sprachcode ist ungültig. **Abhilfe:** Verwenden Sie einen BCP-47-Code wie `ru`, `en` oder `fr-CA`. |
| `LOCALE_REGISTRY_EMPTY` | `locales` ist leer. **Abhilfe:** Fügen Sie mindestens eine Sprache hinzu. |
| `LOCALE_DEFINITION_INVALID` | Die Sprachbeschreibung ist kein Objekt. **Abhilfe:** Geben Sie ein Objekt mit `label`, `direction` und `content_root` an. |
| `LOCALE_NOT_CONFIGURED` | Eine Seite oder ein Befehl verweist auf eine Sprache, die in `locales` fehlt. **Abhilfe:** Ergänzen Sie die Sprache in `locales` oder korrigieren Sie den Sprachcode. |
| `LOCALE_DUPLICATE` | Eine Sprache ist mit unterschiedlicher Großschreibung doppelt angegeben, etwa `en-us` und `en-US`. **Abhilfe:** Behalten Sie einen Schlüssel. |
| `LOCALE_DIRECTION_INVALID` | `direction` hat weder den Wert `ltr` noch `rtl`. **Abhilfe:** Geben Sie `ltr` oder `rtl` an. |
| `LOCALE_CONTENT_ROOT_INVALID` | `content_root` der Sprache ist leer. **Abhilfe:** Geben Sie ein Verzeichnis wie `content/de` an. |
| `LOCALE_CONTENT_ROOT_OVERLAP` | Die Verzeichnisse zweier Sprachen sind ineinander verschachtelt. **Abhilfe:** Geben Sie jeder Sprache ein eigenes Verzeichnis, etwa `content/de` und `content/en`. |
| `LOCALE_PUBLIC_PREFIX_INVALID` | Das Adresspräfix enthält ungültige Zeichen. **Abhilfe:** Verwenden Sie lateinische Kleinbuchstaben, Ziffern und Bindestriche. |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | Zwei Sprachen haben dasselbe Präfix. **Abhilfe:** Vergeben Sie eindeutige Präfixe. |
| `LOCALE_FALLBACK_INVALID` | Eine Ersatzsprache ist nicht als Zeichenkette angegeben. **Abhilfe:** Listen Sie Sprachcodes als Zeichenketten auf, etwa `["en"]`. |
| `LOCALE_FALLBACK_DUPLICATE` | Eine Ersatzsprache ist doppelt angegeben. **Abhilfe:** Entfernen Sie den doppelten Eintrag. |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | Die Ersatzsprache fehlt in `locales`. **Abhilfe:** Ergänzen Sie sie in `locales` oder entfernen Sie sie aus `fallbacks`. |
| `LOCALE_FALLBACK_CYCLE` | Die Ersatzsprachen bilden einen Zyklus, etwa `ru` → `en` → `ru`. **Abhilfe:** Unterbrechen Sie den Zyklus, indem Sie `fallbacks` für eine Sprache leer lassen. |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | `default_locale` fehlt in `locales`. **Abhilfe:** Ergänzen Sie die Sprache in `locales` oder korrigieren Sie `default_locale`. |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | Die Standardsprache hat einen anderen `state` als `published`. **Abhilfe:** Veröffentlichen Sie die Standardsprache oder machen Sie eine veröffentlichte Sprache zum Standard. |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | `authoring_locale` fehlt in `locales`. **Abhilfe:** Ergänzen Sie die Sprache in `locales` oder korrigieren Sie `authoring_locale`. |
| `LOCALE_STATE_INVALID` | Der `state` einer Sprache ist weder `planned` noch `in_progress` noch `published`. **Abhilfe:** Geben Sie einen dieser Werte an. |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | Bei `strategy: default_unprefixed` hat die Hauptsprache ein Präfix. Ohne ausdrückliches `public_prefix` wird der Sprachcode als Präfix verwendet. **Abhilfe:** Setzen Sie für die Hauptsprache `"public_prefix": ""`. |
| `DEFAULT_LOCALE_ROOT_COLLISION` | Bei `root: default_locale` liegt die Hauptsprache nicht unter der Website-Wurzel. **Abhilfe:** Setzen Sie für die Hauptsprache `"public_prefix": ""` oder verwenden Sie `root: redirect`. |
| `LOCALE_PREFIX_REQUIRED` | Bei `strategy: prefixed` fehlt für eine Sprache das Präfix. **Abhilfe:** Setzen Sie `public_prefix` für jede Sprache. |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | Bei `strategy: prefixed` fehlt `root: redirect`. **Abhilfe:** Setzen Sie `"root": "redirect"`. |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | Bei `root: redirect` ist das Präfix der Hauptsprache leer. **Abhilfe:** Geben Sie der Hauptsprache ein Präfix. |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | `locale_routing` enthält einen unbekannten Wert oder ist kein Objekt. **Abhilfe:** Vergleichen Sie die Felder mit den [Website-Einstellungen](/de/reference/docara-json/#sprachen-und-übersetzungen). |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | Eine Seite belegt die alte Adresse ohne Präfix, für die eine Weiterleitung eingerichtet werden soll. **Abhilfe:** Benennen Sie die Seite um oder deaktivieren Sie `legacy_unprefixed_redirects`. |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | `legacy_unprefixed_redirects: true` ist ohne `strategy: prefixed` gesetzt. **Abhilfe:** Nutzen Sie diese Weiterleitungen nur mit `prefixed` oder entfernen Sie das Feld. |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | `locales.missing_page_policy` hat keinen der Werte `skip`, `error`, `redirect` oder `source`. **Abhilfe:** Geben Sie einen dieser Werte an. |
| `LOCALE_PAGE_MISSING` | Eine Sprachfassung einer Seite fehlt bei `missing_page_policy` mit dem Wert `error`. Die Meldung nennt den erwarteten Pfad. **Abhilfe:** Legen Sie die Seite dort an oder setzen Sie `missing_page_policy: skip`. |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | Die Seite liegt außerhalb aller Sprachverzeichnisse. **Abhilfe:** Verschieben Sie die Seite in ihr Sprachverzeichnis. |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | `locale` in den Seiten- oder Abschnittseinstellungen passt nicht zum Sprachverzeichnis. **Abhilfe:** Entfernen oder korrigieren Sie `locale`. |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | Das Sprachverzeichnis enthält keine Markdown-Seite. **Abhilfe:** Ergänzen Sie Seiten oder entfernen Sie die Sprache aus `locales`. |
| `LOCALE_CANONICAL_URL_MISMATCH` | Die Seitenadresse passt nicht zur Sprache. Ursache ist meist eine andere fehlerhafte Spracheinstellung. **Abhilfe:** Prüfen Sie `public_prefix` und `content_root` der Sprachen. |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | Sprachübergreifende Weiterleitungen konnten wegen einer Adresskollision oder eines Schreibfehlers nicht erstellt werden. **Abhilfe:** Prüfen Sie, ob Sprachadressen und Seitenadressen einander überschneiden, und bauen Sie erneut. |

## Oberflächentexte (`lang.json`)

Alle Texte und ihre Standardwerte finden Sie unter [Sprachabhängige Beschriftungen](/de/reference/lang-json/#alle-oberflächentexte).

| Code | Ursache und Abhilfe |
| --- | --- |
| `MESSAGE_NOT_FOUND` | In `lang.json` der Sprache und ihrer Ersatzsprachen fehlt ein Pflichttext. Die Meldung nennt den Schlüssel, etwa `search.placeholder`. **Abhilfe:** Ergänzen Sie den Text in `lang.json` oder geben Sie in `fallbacks` eine Sprache an, die ihn enthält. |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | Interner Fehler beim Abruf eines Oberflächentexts. **Abhilfe:** Melden Sie den Fehler im Docara-Repository. |
| `CONTENT_LANGUAGE_INVALID` | `lang.json` enthält ungültiges JSON oder kein Objekt. **Abhilfe:** Korrigieren Sie die Syntax. |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | `lang.json` ist ein symbolischer Link oder liegt außerhalb des Sprachverzeichnisses. **Abhilfe:** Legen Sie eine reguläre Datei unter `content/<Sprache>/lang.json` ab. |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | `lang.json` enthält eine unbekannte Gruppe wie `pages`. **Abhilfe:** Behalten Sie nur die Gruppen aus der [Referenz der Oberflächentexte](/de/reference/lang-json/). |
| `TARGET_LANG_VALUE_INVALID` | Der Text ist leer, länger als 280 Zeichen, mehrzeilig oder enthält HTML. **Abhilfe:** Verwenden Sie eine kurze, nichtleere Textzeile ohne Tags. |
| `READER_PREFERENCES_COPY_MISSING` | Eine Einstellung im Leserbereich hat keine Beschriftung. **Abhilfe:** Ergänzen Sie die Texte der Gruppe `reader` in `lang.json` oder konfigurieren Sie eine Ersatzsprache. |

## Übersetzungen

Diese Codes melden die Befehle `docara translations` und der Build bei aktiviertem `translation_tracking`.

| Code | Ursache und Abhilfe |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | Die Übersetzungsverfolgung ist deaktiviert. **Abhilfe:** Aktivieren Sie `translation_tracking.enabled` in `docara.json`. |
| `TRANSLATION_CONFIG_INVALID` | `docara.json` lässt sich nicht als JSON lesen. **Abhilfe:** Korrigieren Sie die Syntax. |
| `TRANSLATION_PROJECT_ROOT_INVALID` | Der Befehl läuft außerhalb des Projekts oder das Verzeichnis ist ein Link. **Abhilfe:** Starten Sie den Befehl im Website-Verzeichnis. |
| `TRANSLATION_KIND_INVALID` | `--kind` ist weder `page` noch `lang`. **Abhilfe:** Geben Sie `--kind=page` oder `--kind=lang` an. |
| `TRANSLATION_STATUS_FILTER_INVALID` | Der Filter enthält einen unbekannten Status. **Abhilfe:** Verwenden Sie einen Status aus `docara translations status`. |
| `TRANSLATION_TARGET_LOCALE_INVALID` | Zielsprache und Ausgangssprache sind identisch. **Abhilfe:** Geben Sie eine andere Sprache an. |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale` und `authoring_locale` nennen verschiedene Sprachen. **Abhilfe:** Geben Sie in beiden Feldern die Sprache an, in der die Seiten geschrieben werden. |
| `TRANSLATION_REVIEW_INVALID` | Die Prüfstufe ist weder `ai_verified` noch `human_reviewed`. **Abhilfe:** Geben Sie einen der beiden Werte an. |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | Es wurde keine Auswahl für die Übernahme angegeben. **Abhilfe:** Geben Sie Schlüssel, ein Schlüsselpräfix oder einen Status an. |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | Die Auswahl umfasst keine ungeprüften oder veralteten Übersetzungen. **Abhilfe:** Prüfen Sie die Auswahl. Möglicherweise wurden die Übersetzungen bereits übernommen. |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | Der Schlüssel fehlt oder ist mehrdeutig. **Abhilfe:** Prüfen Sie ihn im Bericht von `docara translations status`. |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | Eine Übersetzung wird ohne Begründung ausgeschlossen. **Abhilfe:** Geben Sie einen Grund an. |
| `TRANSLATION_LOCK_PATH_INVALID` | `translation_tracking.lock_file` ist kein Dateiname im Projektstamm. **Abhilfe:** Geben Sie einen Dateinamen wie `translations.lock.json` an. |
| `TRANSLATION_LOCK_INVALID` | Die Lockdatei für übernommene Übersetzungen ist beschädigt. **Abhilfe:** Stellen Sie die Datei aus der Versionsverwaltung wieder her. |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | Die Ausgangssprache der Lockdatei weicht von `docara.json` ab. **Abhilfe:** Stellen Sie den bisherigen Wert von `source_locale` wieder her oder übernehmen Sie die Übersetzungen erneut. |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | `lang.json` oder eine Seite liegt außerhalb des Projekts oder ist nicht als UTF-8 lesbar. **Abhilfe:** Speichern Sie die Datei in UTF-8 im Sprachverzeichnis. |
| `TRANSLATION_GENERATED_REGION_INVALID` | Die Markierungen eines automatisch erzeugten Seitenabschnitts sind ungepaart oder verschachtelt. **Abhilfe:** Setzen Sie je ein Paar `<!-- docara:generated -->` und `<!-- /docara:generated -->` mit jeder Markierung in einer eigenen Zeile. |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | Die Plankennung stimmt nicht mit der Ausgabe von `--dry-run` überein oder der Plan wurde verändert. **Abhilfe:** Wiederholen Sie `--dry-run` und wenden Sie den Plan mit der ausgegebenen Kennung an. |
| `TRANSLATION_PLAN_STALE` | Seit `--dry-run` wurden Dateien geändert. **Abhilfe:** Wiederholen Sie `--dry-run`. |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | Der Befehl konnte die Datei nicht schreiben. Das Verzeichnis ist ein Link oder die Berechtigungen fehlen. **Abhilfe:** Prüfen Sie die Berechtigungen für das Projektverzeichnis und `.docara/`. |
| `TRANSLATION_WRITE_COLLISION` | Die Übersetzungsdatei ist bereits vorhanden. **Abhilfe:** Entfernen Sie die vorhandene Datei oder benennen Sie sie um. |
| `TRANSLATION_GATE_REPORT_INVALID` | `publish-current` ist ohne Übersetzungsbericht aktiviert. **Abhilfe:** Aktivieren Sie `translation_tracking.enabled`. |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | Mehrere Seiten derselben Sprache haben denselben `translation_key`. **Abhilfe:** Vergeben Sie für jede Seite einen eigenen Schlüssel. |

## Eine Sprache mit `locale add` hinzufügen

Diese Codes meldet `docara locale add`. Bei einem Fehler schreibt der Befehl keine Dateien. Siehe [Mehrsprachige Website](/de/authoring/multilingual-site/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `LOCALE_ACTION_INVALID` | Unbekannte Aktion. **Abhilfe:** Verwenden Sie `docara locale add <Code>`. |
| `LOCALE_ADD_CODE_INVALID` | Der Code ist kein BCP-47-Tag mit zwei- oder dreibuchstabigem Sprachcode, etwa `english` oder `en_US`. **Abhilfe:** Verwenden Sie einen Code wie `en`, `de`, `pt-BR` oder `zh-Hans`. |
| `LOCALE_ADD_EXISTS` | Die Sprache steht bereits in `locales`, gegebenenfalls in anderer Großschreibung (`EN` und `en`). **Abhilfe:** Übersetzen Sie die Seiten der vorhandenen Sprache. Um sie zur Hauptsprache zu machen, ändern Sie `default_locale` von Hand. |
| `LOCALE_ADD_SITE_INVALID` | `docara.json` besteht die Prüfung nicht. Die Meldung nennt den ursprünglichen Fehlercode. **Abhilfe:** Korrigieren Sie die Datei, bis `docara validate project` erfolgreich ist, und wiederholen Sie den Befehl. |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | Die Website wird für ein Portal (`portal`) gebaut. Ein Portal-Build veröffentlicht eine Sprache. **Abhilfe:** Erstellen Sie für die andere Sprache eine eigene Website. |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | Die Seiten der Hauptsprache liegen direkt unter `content/`. Deshalb lässt sich daneben kein eigenes Verzeichnis für die neue Sprache anlegen. **Abhilfe:** Verschieben Sie die Seiten nach `content/<Sprache>/`, etwa `content/de/`, setzen Sie dieses Verzeichnis als `content_root` der Sprache und wiederholen Sie den Befehl. |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | Am Pfad des neuen Sprachverzeichnisses oder seiner `lang.json` befindet sich eine Datei oder ein symbolischer Link. **Abhilfe:** Ersetzen Sie den störenden Eintrag durch ein reguläres Verzeichnis oder entfernen Sie ihn und wiederholen Sie den Befehl. |
| `LOCALE_ADD_DIRECTION_INVALID` | `--direction` ist weder `ltr` noch `rtl`. **Abhilfe:** Verwenden Sie `--direction=ltr` oder `--direction=rtl`. |
| `LOCALE_ADD_ROUTE_COLLISION` | Die Hauptsprache ohne Präfix enthält eine Seite, deren Adresse mit dem Präfix der neuen Sprache beginnt, etwa `/en/`. **Abhilfe:** Benennen Sie die Seite um oder verschieben Sie sie und wiederholen Sie den Befehl. |
| `LOCALE_DEFAULT_HOME_MISSING` | Bei Verwendung von `--default` fehlt eine veröffentlichte Startseite für die neue Sprache. `content/<Code>/index.md` fehlt oder ist ein Entwurf. **Abhilfe:** Übersetzen Sie zuerst die Startseite oder fügen Sie die Sprache ohne `--default` hinzu. |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | Die Weiterleitungsdatei ist keine reguläre Datei oder lässt sich nicht als Liste vom Typ `docara.redirects.v1` lesen. **Abhilfe:** Korrigieren Sie die Datei und wiederholen Sie den Befehl. |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | Die alte Adresse verweist bereits auf eine andere Seite. **Abhilfe:** Entfernen oder korrigieren Sie die in der Meldung genannte Weiterleitung und wiederholen Sie den Befehl. |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | Während des Schreibens hat ein anderes Programm eine Datei geändert. Die bereits geschriebenen Änderungen wurden zurückgenommen. **Abhilfe:** Wiederholen Sie den Befehl. |
| `LOCALE_ADD_WRITE_FAILED` | Eine Datei oder ein Verzeichnis konnte nicht geschrieben werden, etwa wegen fehlender Rechte oder eines fehlenden Verzeichnisses für die Weiterleitungsdatei. Bereits geschriebene Änderungen wurden zurückgenommen. **Abhilfe:** Prüfen Sie die Berechtigungen und den genannten Pfad und wiederholen Sie den Befehl. |
| `LOCALE_ADD_TRACKING_DISABLED` | Warnung: `translation_tracking` ist deaktiviert. Die neue Sprache erscheint deshalb nicht im Übersetzungsbericht. **Abhilfe:** Aktivieren Sie `translation_tracking.enabled`. |
| `LOCALE_ADD_PAGES_MISSING` | Warnung: Bei `missing_page_policy: "error"` bricht der Build ab, solange in der neuen Sprache Seiten fehlen. **Abhilfe:** Übersetzen Sie die Seiten oder setzen Sie für die Dauer der Übersetzung `"skip"`. |

## Suche

| Code | Ursache und Abhilfe |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | Die Suche ist aktiviert, aber alle Seiten dieser Sprache sind von der Suche ausgeschlossen. **Abhilfe:** Aktivieren Sie `search.indexed` für mindestens eine Seite oder deaktivieren Sie die Suche für die Sprache. |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | Die Seitenadresse liegt außerhalb von `base_url`. **Abhilfe:** Prüfen Sie `base_url` und den `slug` der Seite. |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | Der Seitentext lässt sich nicht für die Suche einlesen. **Abhilfe:** Speichern Sie die Seite in UTF-8 und korrigieren Sie den Markup-Fehler an der angegebenen Stelle. |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Eine Suchdatei im Docara-Paket fehlt oder ist beschädigt. **Abhilfe:** Installieren Sie Docara mit `composer install` erneut. |
| `SEARCH_COMPONENT_CALL_INVALID` | Interne Suchdaten einer Komponente sind beschädigt. **Abhilfe:** Melden Sie den Fehler im Docara-Repository. |

## Hintergrundeffekte

Das Feld `effects` in `docara.json` und der Parameter `effect` des Blocks [Hero](/de/components/layout/hero/) binden die Effekte ein.

| Code | Ursache und Abhilfe |
| --- | --- |
| `EFFECTS_INVALID` | `effects` ist kein Objekt. **Abhilfe:** Verwenden Sie `"effects": {"catalogue": "https://.../"}`. |
| `EFFECTS_CATALOGUE_INVALID` | Der Katalog verwendet kein `https://`, endet nicht mit `/` oder ist nicht auf einen Commit festgelegt. **Abhilfe:** Geben Sie eine Adresse wie `https://cdn.jsdelivr.net/gh/simai/ui-effects@<Commit>/` an. |
| `EFFECTS_CATALOGUE_REQUIRED` | Die Seite verwendet einen Effekt, obwohl `effects.catalogue` fehlt. **Abhilfe:** Ergänzen Sie `effects.catalogue` in `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | Die Effektadresse liegt außerhalb des unter `effects.catalogue` angegebenen Katalogs. **Abhilfe:** Verwenden Sie Effekte aus dem eingebundenen Katalog. |
| `EFFECTS_INDEX_INVALID` | `effects.index` ist kein relativer Pfad zu einer `.json`-Datei. **Abhilfe:** Verwenden Sie einen Pfad wie `catalogue/index.json`. |
| `EFFECTS_INDEX_SHA256_INVALID` | `effects.index_sha256` besteht nicht aus 64 hexadezimalen Kleinbuchstaben und Ziffern. **Abhilfe:** Kopieren Sie die gesamte SHA-256-Prüfsumme der Datei. |
| `EFFECTS_BOOT_INVALID` | Das Startskript für Effekte wurde nach dem Build geändert. **Abhilfe:** Bauen Sie die Website neu und lassen Sie die Dateien im Build-Verzeichnis unverändert. |

Fehlercodes für die Effektparameter im Block selbst finden Sie unter [Hero](/de/reference/errors/content/#hero).

## 404-Seite

Docara erstellt im Website-Stamm eine `404.html`, sofern `not_found.enabled` nicht auf `false` steht. Der Text stammt aus `404.md` der Hauptsprache oder aus den Einträgen `error.not_found.*` in `lang.json`.

| Code | Ursache und Abhilfe |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | Für einen Portal-Build ist `not_found.enabled: true` gesetzt. Die 404-Seite wird vom Portal verwaltet. **Abhilfe:** Entfernen Sie `not_found` aus `docara.json`. |
| `PORTAL_FILE_COLLISION` | Der Portal-Build veröffentlicht eine vom Portal verwaltete Datei: `404.html`, `robots.txt`, `sitemap.xml`, `CNAME` oder `.nojekyll`. **Abhilfe:** Entfernen Sie die Datei aus den Website-Inhalten. |

## Website-Adresse und `llms.txt`

| Code | Ursache und Abhilfe |
| --- | --- |
| `SITE_URL_INVALID` | `site_url` ist keine vollständige `http(s)://`-Adresse oder enthält `?`, `#`, Anmeldeinformationen oder `..`. **Abhilfe:** Verwenden Sie eine Adresse wie `https://example.com/docs/`. |
| `SITE_URL_BASE_MISMATCH` | Der Pfad in `site_url` stimmt nicht mit `base_url` überein. **Abhilfe:** Leiten Sie beide Werte von derselben Veröffentlichungsadresse ab. |
| `DISCOVERY_FILE_COLLISION` | Die Website-Inhalte stellen bereits `sitemap.xml`, `robots.txt` oder `llms.txt` bereit. **Abhilfe:** Entfernen Sie die eigene Datei oder die Einstellung `site_url`. |
| `DISCOVERY_AI_CRAWLERS_INVALID` | `discovery.ai_crawlers` ist weder `allow` noch `deny`. **Abhilfe:** Verwenden Sie `allow`, um Text-Crawler für KI zuzulassen, oder `deny`, um ihnen den Zugriff zu verweigern. |
| `DISCOVERY_LINK_INVALID` | Ein Pfad in `discovery.llms_links` ist unsicher. **Abhilfe:** Geben Sie einen Pfad relativ zu `base_url` ohne `..` an. |
| `DISCOVERY_URL_OUTSIDE_BASE` | Eine Adresse in `llms.txt` liegt außerhalb von `base_url`. **Abhilfe:** Prüfen Sie `base_url`, `site_url` und die Linkpfade. |

## Theme und Markenauftritt

| Code | Ursache und Abhilfe |
| --- | --- |
| `THEME_INVALID` | `theme` ist kein Objekt mit `color`. **Abhilfe:** Verwenden Sie `"theme": {"color": "#0a7d4f"}`. |
| `THEME_COLOR_INVALID` | Die Farbe entspricht weder `#rgb` noch `#rrggbb`. **Abhilfe:** Geben Sie einen hexadezimalen Farbcode an. Farbnamen sind nicht zulässig. |
| `THEME_CHOICES_INVALID` | `theme.choices` ist leer oder enthält mehr als 8 Einträge. Mögliche weitere Ursachen: Bei einer Variante fehlt `id`, `color` oder `title`; die `id` ist doppelt, lautet `site` oder enthält andere Zeichen als lateinische Kleinbuchstaben, Ziffern und Bindestriche. **Abhilfe:** Korrigieren Sie die Variante nach diesem Muster: `{"id": "forest", "color": "#2e7d32", "title": "Wald"}`. |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | `hue` liegt außerhalb von 0–360 oder `chroma` außerhalb von 0–150. **Abhilfe:** Geben Sie eine ganze Zahl im zulässigen Bereich an oder entfernen Sie das Feld. |
| `THEME_FRAMEWORK_UNSUPPORTED` | Die festgeschriebene Version von SIMAI Framework kann keine Palette erzeugen. **Abhilfe:** Aktualisieren Sie `simai-framework.lock.json` auf eine Version mit Theme-Generator oder entfernen Sie `theme`. |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | Der Palettengenerator startet nicht oder liefert ein unerwartetes Ergebnis. **Abhilfe:** Prüfen Sie die Verfügbarkeit von Node.js im Build und wiederholen Sie den Build. |
| `BRANDING_CREDIT_SITE_ONLY` | `branding.credit` steht in `section.json` oder `<page>.page.json`. **Abhilfe:** Verschieben Sie es nach `docara.json`. |
| `BRAND_ASSET_NOT_FOUND` | Die Datei für Logo, Symbol oder Vorschaubild für soziale Medien fehlt. **Abhilfe:** Prüfen Sie den Pfad relativ zum Projektstamm. |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | Der Pfad ist unsicher oder führt über einen Link. **Abhilfe:** Legen Sie die Datei im Projekt ab und geben Sie einen relativen Pfad an. |
| `BRAND_ASSET_TYPE_FORBIDDEN` | Das Dateiformat wird nicht unterstützt. **Abhilfe:** Verwenden Sie SVG, PNG, JPEG, WebP oder ICO. |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | Das Vorschaubild für soziale Medien ist weder PNG noch JPEG noch WebP. **Abhilfe:** Speichern Sie es in einem dieser Formate. |
| `BRAND_ASSET_TOO_LARGE` | Die Datei ist größer als 2 MB. **Abhilfe:** Verkleinern Sie die Datei. |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | `logo_dark` ist ohne `logo` gesetzt. **Abhilfe:** Ergänzen Sie das primäre `logo`. |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | Die Datei konnte nicht gelesen oder in den Build kopiert werden. **Abhilfe:** Prüfen Sie Dateiberechtigungen und freien Speicherplatz. |

## Kopfmenü und Lesereinstellungen

| Code | Ursache und Abhilfe |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | `header_navigation.enabled: true` ist ohne `items` gesetzt. **Abhilfe:** Ergänzen Sie Links in `items` oder deaktivieren Sie das Menü. |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | Mehr als acht Links sind angegeben. **Abhilfe:** Begrenzen Sie die Liste auf höchstens acht. |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | Ein Link ist fehlerhaft oder eine `id` kommt mehrfach vor. **Abhilfe:** Prüfen Sie `id`, `label` und `href` jedes Links. |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | Unbekannte Lesereinstellung. **Abhilfe:** Verwenden Sie `appearance.theme`, `appearance.font_size` oder `appearance.content_width`. |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | Eine Einstellung oder Gruppe ist doppelt angegeben. **Abhilfe:** Entfernen Sie den doppelten Eintrag. |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | Eine Einstellung ist der falschen Gruppe zugeordnet. **Abhilfe:** Verschieben Sie sie in die Gruppe `appearance`. |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | Eine Einstellung kommt sowohl in einer Gruppe als auch in `hidden_fields` vor. **Abhilfe:** Behalten Sie sie nur an einer Stelle. |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | Die Gruppe, die Liste ausgeblendeter Einstellungen oder `view` ist ungültig. **Abhilfe:** Vergleichen Sie `reader_preferences` mit den [Website-Einstellungen](/de/reference/docara-json/#menü-lesen-und-suche). |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | Der Standardwert einer Lesereinstellung ist nicht zulässig. **Abhilfe:** Wählen Sie einen der für diese Einstellung zugelassenen Werte. |

## Portal-Build

Siehe [Für das Portal bauen](/de/build/portal/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `PORTAL_INVALID` | `portal` ist kein Objekt. **Abhilfe:** Geben Sie `portal` als Objekt mit `product` und `home_url` an. |
| `PORTAL_PRODUCT_INVALID` | `portal.product` ist ungültig. **Abhilfe:** Beginnen Sie mit einem Buchstaben und verwenden Sie lateinische Kleinbuchstaben, Ziffern und Bindestriche. |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | `home_url` ist keine `https://`-Adresse oder enthält einen Abfrage- oder Fragmentteil (`?`, `#`). **Abhilfe:** Geben Sie eine Adresse wie `https://simai.io/ru/` an. |
| `PORTAL_HOME_LABEL_INVALID` | `home_label` ist leer oder länger als 80 Zeichen. **Abhilfe:** Verwenden Sie eine kurze, nichtleere Beschriftung. |
| `PORTAL_SITE_URL_REQUIRED` | `site_url` fehlt. **Abhilfe:** Geben Sie die vollständige Adresse der Website auf dem Portal an. |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | Der Portal-Build enthält mehrere Sprachen. **Abhilfe:** Bauen Sie jede Sprache separat. |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | `locale_routing.strategy` hat nicht den Wert `default_unprefixed`. **Abhilfe:** Setzen Sie `default_unprefixed`. Die Sprache ist bereits im Portalpfad enthalten. |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | `docara portal-artifact` wurde ohne `portal` oder ohne `docara.json` aufgerufen. **Abhilfe:** Starten Sie den Befehl im Verzeichnis der Website mit konfiguriertem `portal`. |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | Das Build-Verzeichnis fehlt oder enthält keine `index.html`. **Abhilfe:** Führen Sie zuerst `docara build` aus. |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | Der Build enthält einen Link, eine unlesbare Datei oder einen zu langen Dateinamen. **Abhilfe:** Kürzen Sie zu lange Pfade und bauen Sie die Website neu. |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | Eine gebaute Seite entspricht nicht der erwarteten Docara-Ausgabe für dieses Portal. **Abhilfe:** Bauen Sie die Website neu und lassen Sie die Build-Dateien unverändert. |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | Das Archiv konnte nicht erzeugt werden oder die Docara-Installation ist beschädigt. **Abhilfe:** Prüfen Sie das Ausgabeverzeichnis für das Archiv und installieren Sie Docara erneut. |
