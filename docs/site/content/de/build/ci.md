---
description: "So erstellen und prüfen Sie eine Docara-Website bei jeder Änderung. Mit Befehlen für gängige CI-Systeme und einem vollständigen Workflow für GitHub Actions und GitHub Pages."
tags: [ci, github-actions, github-pages, automatischer-build, prüfung]
---

# Build in der CI

Ein automatisierter Build erkennt Fehler vor der Veröffentlichung. Die CI erstellt die Website nach jeder Änderung von Grund auf neu und prüft das Ergebnis. Docara liefert bei Fehlern einen Exitcode ungleich null, sodass die CI den fehlgeschlagenen Schritt sofort erkennt.

## Voraussetzungen auf dem Build-Server

- PHP ab Version 8.2 mit den Erweiterungen `ctype`, `dom`, `intl`, `json`, `libxml` und `mbstring`
- Composer
- Node.js ab Version 20

Die fertige Website besteht aus statischen Dateien. Auf dem Webhost benötigen Sie weder PHP noch Node.js.

## Befehle für CI-Systeme

Diese Schritte funktionieren in GitHub Actions, GitLab CI, Jenkins oder einem Skript auf Ihrem eigenen Server. Führen Sie die Befehle im Projektstamm aus, in dem `docara.json` und `composer.json` liegen.

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| Schritt | Funktion |
| --- | --- |
| `composer install` | Installiert die in `composer.lock` festgelegte Version von Docara. |
| `build production` | Erstellt die Website und bricht bei Fehlern in Seiten oder Einstellungen ab. |
| `verify-static` | Prüft Links, Dateien, Suchindex und interne Daten im fertigen Verzeichnis. |
| `qa report --min-score=80` | Schlägt fehl, wenn die Dokumentation weniger als 80 von 100 Qualitätspunkten erreicht. |
| `verify-page-weight.php` | Schlägt fehl, wenn eine Seite oder ein Bild die eingestellte Größe überschreitet. |

Die letzten beiden Schritte sind optional. Den Schwellenwert für die Dokumentationsqualität können Sie mit `quality.min_score` in der `docara.authoring.json` festlegen. Siehe [Qualität der Dokumentation](/de/authoring/documentation-quality/). Größenlimits übergeben Sie mit `--config=page-weight.json`. Einzelheiten finden Sie unter [Übertragungsgröße der Seiten](/de/build/verify/#übertragungsgröße-der-seiten).

Veröffentlichen Sie ausschließlich das Verzeichnis `build_production` und erst, nachdem alle ausgewählten Schritte erfolgreich abgeschlossen sind.

## GitHub Actions und GitHub Pages

Der folgende Workflow erstellt die Website nach jeder Änderung am Branch `main` und veröffentlicht sie auf GitHub Pages. Auch die Dokumentation von Docara wird auf diese Weise erstellt.

Wählen Sie vor dem ersten Lauf in den Repository-Einstellungen unter **Settings → Pages → Source** die Option **GitHub Actions**. Speichern Sie dann den Workflow als `.github/workflows/docs.yml`:

```yaml {title=".github/workflows/docs.yml"}
name: Dokumentation

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Websiteadresse setzen
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

Beachten Sie drei Punkte:

- **Websiteadresse.** Eine GitHub-Pages-Projektwebsite liegt normalerweise in einem Unterverzeichnis unter `https://<owner>.github.io/<repository>/`. Der Schritt „Websiteadresse setzen“ übernimmt die Adresse von GitHub und trägt sie für den Build in `base_url` und `site_url` ein. In der eingecheckten `docara.json` bleibt für den lokalen Betrieb `"base_url": "/"` stehen. Bei einer eigenen Domain liefert GitHub einen leeren Pfad, und die Website wird für die Domainwurzel erstellt. Siehe [Websiteadresse](/de/settings/site-address/).
- **Pull Requests.** Bei einem `pull_request` erstellt und prüft der Workflow die Website. Die `if`-Bedingung am Job `deploy` überspringt die Veröffentlichung.
- **Versionen der Actions.** Jeder Verweis auf eine Action enthält die genaue Commit-ID. Eine neue Version der Action ändert daher keinen bestehenden Workflow. Aktualisieren Sie die Commit-IDs gezielt.

## Wenn die Prüfung abbricht

Docara gibt einen Fehlercode in eckigen Klammern aus. Im [Verzeichnis der Fehlercodes](/de/reference/errors/) finden Sie Ursachen und Abhilfen. Um einen Fehler lokal nachzuvollziehen, führen Sie dieselben Befehle aus und beginnen Sie mit `composer install`.

Häufige Fehler in der CI:

| Symptom | Ursache und Abhilfe |
| --- | --- |
| Der Build bricht ab, läuft lokal aber durch. | Lokal ist eine andere Docara-Version installiert. Nehmen Sie `composer.lock` ins Repository auf und verwenden Sie `composer install`. Mit `composer update` können Sie andere Versionen erhalten. |
| Die Prüfungen sind erfolgreich, aber auf der veröffentlichten Website fehlen Stylesheets oder Links führen zum falschen Ziel. | `base_url` passt nicht zur tatsächlichen Adresse der Website. `verify-static` prüft den Build relativ zu dessen eigener `base_url`. Prüfen Sie den Workflow-Schritt, der die Websiteadresse setzt. |
| `QUALITY_SCORE_BELOW_MINIMUM` | Die Qualitätsbewertung liegt unter dem Schwellenwert. Führen Sie `qa report` lokal aus und bearbeiten Sie zuerst die im Bericht als vorrangig gekennzeichneten Seiten. |

## Siehe auch

- [Build prüfen](/de/build/verify/)
- [Webhosting](/de/build/hosting/)
- [Veröffentlichung und Rollback](/de/build/publish/)
- [Websiteadresse](/de/settings/site-address/)
