---
description: Leiten Sie nach einer Routenänderung alte Adressen auf neue Ziele weiter. Die Regeln stehen in redirects.json und benötigen weder Markdown-Platzhalter noch PHP.
---

# Weiterleitungen

Wenn sich eine veröffentlichte Route ändert, sollen bestehende Links weiterhin zu einer inhaltlich gleichwertigen Seite führen. In der portablen Docara-Version definieren Sie eine Weiterleitung (`redirect`) als Eingabe für den Build. Dafür benötigen Sie keine Markdown-Platzhalter und keinen projektspezifischen PHP-Code.

## Weiterleitungen einrichten

Geben Sie die Datei auf Website-Ebene an:

```json
{
  "schema": "docara.site.v1",
  "redirects_file": "redirects.json"
}
```

Erstellen Sie `redirects.json`:

```json
{
  "schema": "docara.redirects.v1",
  "version": 1,
  "redirects": [
    {
      "from": "guide/old-install",
      "to": "start"
    }
  ]
}
```

Schreiben Sie `from` und `to` als Routen-Slugs ohne führenden oder abschließenden Schrägstrich. Ein leeres `to` steht für die Startseite der aktuellen `base_url`. Ein leeres `from` ist für die systemseitige Locale-Weiterleitung reserviert und in der benutzerdefinierten Datei unzulässig. Der Builder setzt `base_url` selbst voran.

### Zu einem Seitenabschnitt weiterleiten

Wurde eine alte Seite zum Abschnitt einer anderen Seite, hängen Sie den Abschnittsanker wie in der Adresse mit `#` an `to` an:

```json
{ "from": "components/tree-item", "to": "components/blocks/tree#baumknoten" }
```

Leser gelangen direkt zur Überschrift „Baumknoten“. Anker dürfen in jeder Sprache geschrieben sein. Der Build codiert Sonderzeichen in der veröffentlichten Adresse (etwa `%C3%A4` für „ä“), der Browser findet die Überschrift anhand des ursprünglichen Texts. `verify-static` prüft, ob die Seite ein Element mit dieser `id` enthält. Fehlt es, schlägt die Prüfung fehl.

Bei symmetrischem Sprachrouting erzeugt ein eigener Publisher `/` → `/<default_locale>/` und bei aktivem `legacy_unprefixed_redirects` eine Weiterleitung je alter Seite ohne Sprachpräfix. Die Einträge stehen in `build_<environment>.docara/locale-routes.json`. Sie müssen sie nicht in `redirects.json` duplizieren.

## Ausgabe des Builds

Für die Ausgangsroute entsteht eine statische `index.html` mit:

- einem `canonical` auf das Ziel ohne Abschnittsanker;
- `robots: noindex`;
- meta refresh;
- einem gewöhnlichen sichtbaren Link auf dasselbe Ziel.

Zusätzlich hält `build_<environment>.docara/redirects.json` den SHA-256-Hash der kanonisch normalisierten Quelldaten, Locale, `documentation_version`, `base_url`, Ausgabe und endgültige URLs fest. Dieser Nachweis dient `verify-static` und der Veröffentlichung. Formatierung und Reihenfolge der JSON-Einträge verändern den Hash nicht.

Die statische Ersatzseite garantiert keinen HTTP-Status `301` oder `308`. Der Status hängt vom Hosting ab. Ist er für einen öffentlichen SEO-Umzug erforderlich, erzeugen Sie eine Serverregel aus derselben geprüften Liste und nehmen Sie sie gesondert ab.

## Wann der Build abbricht

Der Build stoppt vor dem Bereinigen der bisherigen Ausgabe, wenn:

- das Ziel keine vorhandene generierte Seite ist;
- die Quelle mit einer Seite, einem Verzeichnis, einem Asset oder einer reservierten Route kollidiert;
- Quelle und Ziel identisch sind;
- das Ziel zugleich Quelle einer anderen Weiterleitung ist und eine Kette oder einen Zyklus bildet;
- eine externe URL, eine Query, ein Verzeichnisausbruch oder eine unsichere Codierung vorkommt;
- der Abschnittsanker leer ist, Leerzeichen oder ein zweites `#` enthält;
- der Pfad über einen symbolischen oder harten Link führt oder die Datei das Schema verletzt.

Die Reihenfolge im Eingabearray beeinflusst das Ergebnis nicht. Nachweis und Ausgabe werden kanonisch sortiert.

## Sprachen

Eine Weiterleitung allein belegt keine inhaltliche Gleichwertigkeit. Leiten Sie nicht in eine andere Sprache weiter, nur um einen 404-Fehler zu vermeiden. Behalten Sie die bisherige Referenz bei oder erstellen Sie in einer separaten Website-Variante eine Seite in derselben Sprache.

Führen Sie nach einer Änderung Folgendes aus:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Prüfen Sie die Ausgangs-URL und das reguläre Ziel per HTTP aus derselben Build-Ausgabe.

## Siehe auch

- [Menüs und Abschnitte](/de/authoring/navigation/) – wenn sich eine Seitenadresse ändert
- [Mehrsprachige Website](/de/authoring/multilingual-site/) – Weiterleitungen für Adressen ohne Sprachpräfix
- [Fehlercodes für Weiterleitungen](/de/reference/errors/site/#weiterleitungen)
