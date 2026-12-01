# Build und Veröffentlichung

Für den Build benötigen Sie PHP und Node.js ab Version 20. Vite, npm-Pakete oder andere Frontend-Buildwerkzeuge sind dafür nicht erforderlich. Docara liest Markdown und JSON, prüft die Framework-Lockdatei und erzeugt ein Verzeichnis mit den statischen Dateien. Node.js führt den Code des SIMAI Framework für die Seitenkomposition aus.

## Vom Build zur Veröffentlichung

:::steps
1. Erstellen Sie den Build für `production`.
2. Prüfen Sie die Ausgabe mit `verify-static`.
3. Öffnen Sie genau diese Ausgabe über HTTP mit `serve --no-build`.
4. Übertragen Sie das geprüfte Verzeichnis zunächst in die Staging-Umgebung.
5. Vergleichen Sie die Prüfsumme und testen Sie die wichtigsten Funktionen. Leiten Sie den produktiven Datenverkehr erst danach auf die neue Version um.
6. Stellen Sie bei einem Fehler das gesicherte Verzeichnis der vorherigen Version wieder her.

:::

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Die Vorschau belegt das Terminal, bis Sie sie mit `Ctrl+C` beenden. Öffnen Sie die Website über HTTP statt über `file://`.

## Anleitungen

- [Website erstellen](/de/build/php-only/) – Befehle, Ausgabeverzeichnis und reproduzierbare Builds
- [Lokale Vorschau](/de/build/local-preview/)
- [Build prüfen](/de/build/verify/)
- [Build in der CI](/de/build/ci/) – Befehle für CI-Systeme und ein fertiger GitHub-Actions-Workflow für GitHub Pages
- [Webhosting](/de/build/hosting/)
- [Veröffentlichen und zur vorherigen Version zurückkehren](/de/build/publish/)
- [Build für ein Portal](/de/build/portal/)
- [Docara aktualisieren](/de/build/update/) – einschließlich des Umstiegs von 2.x auf 3.0

Für die öffentliche Freigabe oder das Deployment in der Produktionsumgebung ist auch nach einer erfolgreichen lokalen Prüfung eine gesonderte Entscheidung erforderlich.
