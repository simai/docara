---
description: So veröffentlichen Sie ein mit verify-static geprüftes Verzeichnis, kontrollieren das Release-Paket und wechseln bei Bedarf ohne erneuten Build zur vorherigen Version zurück.
tags: [deployment, veröffentlichung, bereitstellung, deploy]
---

# Veröffentlichung und Rollback

Veröffentlichen Sie nur ein Verzeichnis, das die Prüfung mit `verify-static` bestanden hat. Der Ablauf gilt unabhängig vom Hostinganbieter. Verwenden Sie zum Kopieren und Umschalten die Verfahren Ihrer Infrastruktur.

## Ein prüfbares Release-Paket vorbereiten

Erstellen Sie in einer sauberen Arbeitskopie mit festgelegter Revision das ZIP-Archiv mit `scripts/build-release-package.php`. Prüfen Sie das zugehörige `release-manifest.json` mit `scripts/verify-release-package.php`. Zwei unabhängige Arbeitskopien mit identischer Revision, Version und vorgesehenem Tag müssen bytegleiche Archive und Manifeste sowie dieselbe Prüfsumme ergeben.

Das Manifest enthält die Quellrevision, die SHA-256-Prüfsummen des Archivs und jeder Datei, die festgelegte Version des SIMAI Framework, die Zuständigkeit für die Dateien und eine Softwarestückliste (SBOM). Git- und CI-Dateien, Tests, Arbeitsberichte, lokale Caches und Zugangsdaten gehören nicht ins Archiv. Bis zur gesonderten Freigabe muss `published=false` gesetzt bleiben.

Sichern Sie vor einem Update das Projekt und seine `composer.lock`. Installieren Sie das geprüfte ZIP-Archiv. Führen Sie zuerst `update --verify` und dann `update --dry-run` aus. Prüfen Sie die geplanten Änderungen, bevor Sie `update --apply` aufrufen. Texte, Assets, `docara.json`, Bereichs- und Seiteneinstellungen sowie die sprachspezifischen `lang.json` gehören dem Projekt und bleiben beim Update erhalten. Führen Sie bei einem Fehler `update --rollback=<id>` aus und prüfen Sie die wiederhergestellten Hashwerte der Engine-Dateien und die Lockdatei.

Brechen Sie die Freigabe ab, wenn eine dieser Bedingungen zutrifft:

- Die Revision oder eine Prüfsumme stimmt nicht überein.
- Die Zuständigkeit für eine Datei ist ungeklärt oder wurde verletzt.
- Der Plan ist veraltet oder das Rollback-Paket beschädigt.
- Eine Abhängigkeit ist nicht auf eine genaue Version festgelegt.
- Der Build enthält einen ungültigen Link.
- Die Browser- oder Sicherheitsprüfung ist fehlgeschlagen.
- Das ZIP-Archiv lässt sich in einer zweiten sauberen Arbeitskopie nicht bytegleich reproduzieren.

## 1. Websiteadresse festlegen

Setzen Sie vor dem Build `base_url` in der `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "base_url": "/docs/"
}
```

Verwenden Sie `"/"` für das Stammverzeichnis der Domain und `"/docs/"` für das entsprechende Unterverzeichnis. Ändern Sie die Links nach dem Build nicht von Hand.

## 2. Website erstellen und prüfen

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Beenden Sie die Veröffentlichung, wenn einer der Befehle einen Exitcode ungleich null liefert.

## 3. Prüfsummen des Verzeichnisses festhalten

Erstellen Sie eine Liste aller Dateien des geprüften Verzeichnisses mit ihren Prüfsummen. In einer Umgebung mit `shasum` können Sie das so tun:

```bash
(
  cd build_production
  find . -type f -exec shasum -a 256 {} \; | LC_ALL=C sort
) > build_production.manifest.sha256
shasum -a 256 build_production.manifest.sha256
```

Bewahren Sie die Liste außerhalb des veröffentlichten Verzeichnisses zusammen mit den Deployment-Protokollen auf. Verwenden Sie für Quell- und Staging-Verzeichnis denselben Befehl, damit sich die Ergebnisse vergleichen lassen.

## 4. Dateien in ein neues Staging-Verzeichnis kopieren

Legen Sie ein neues Verzeichnis mit einer Versionskennung im Namen an. Lassen Sie die laufende Version währenddessen unverändert. Beispiel:

```text
releases/2026-07-19T120000Z/
```

Kopieren Sie ausschließlich den Inhalt von `build_production` dorthin. Stellen Sie Zugangsdaten über die Zugriffsverwaltung Ihrer Infrastruktur bereit. Sie gehören weder in die Docara-Quelldateien noch in den Shell-Verlauf, in Markdown oder auf die erstellte Website.

Erstellen Sie nach dem Kopieren dieselbe Prüfsummenliste für das Staging-Verzeichnis und vergleichen Sie sie mit der ursprünglichen Liste. Bei einer Abweichung dürfen Sie nicht umschalten.

## 5. Die wichtigsten Funktionen prüfen

Prüfen Sie vor dem Umschalten über eine Staging-Adresse oder eine lokale Adresszuordnung:

1. Die Startseite liefert einen erfolgreichen HTTP-Statuscode.
2. Eine untergeordnete Seite lässt sich direkt über ihre Adresse öffnen.
3. Stylesheets, Framework-Assets, Logo und Favicon werden ohne 404-Fehler geladen.
4. Die Suche findet eine bekannte Seite.
5. Ein Link mit `#…` scrollt zur zugehörigen Überschrift.
6. Helles, dunkles und vom System vorgegebenes Farbschema sind gut lesbar.
7. Keine Weiterleitung führt aus dem Pfad `base_url` heraus.

Führen Sie diese Prüfungen mit genau den Dateien des Staging-Verzeichnisses durch, deren Prüfsummen übereinstimmen.

## 6. In einem Schritt umschalten

Wenn Ihr Hosting Release-Verzeichnisse unterstützt, ändern Sie einen einzigen Verweis auf das neue Verzeichnis. Andernfalls verwenden Sie das atomare Deployment Ihres Hostinganbieters. Behalten Sie die letzte funktionierende Version, bis Sie die neue Version nach dem Umschalten geprüft haben.

Wiederholen Sie die kurzen Funktionsprüfungen sofort über die öffentliche Adresse.

## 7. Zur vorherigen Version zurückkehren

Bei einem 404-Fehler, fehlenden Assets, ausgefallener Suche, einem falschen URL-Präfix oder einer anderen Störung gehen Sie so vor:

1. Stoppen Sie weitere Änderungen.
2. Stellen Sie den Verweis auf die vorherige geprüfte Version wieder her.
3. Prüfen Sie erneut die Startseite, eine untergeordnete Seite, die Assets und die Suche.
4. Halten Sie die Prüfsumme der fehlerhaften Version und das beobachtete Symptom fest.
5. Korrigieren Sie die Quelldateien. Wiederholen Sie Build, Prüfung und Übertragung in das Staging-Verzeichnis.

Beim Rollback verwenden Sie das bereits geprüfte, unveränderte Verzeichnis. Ein neuer Build der alten Version ist dafür weder erforderlich noch vorgesehen.

## Grenzen dieses Verfahrens

Lokaler Build, Prüfung und Staging ersetzen nicht die Anforderungen des jeweiligen Produktivsystems an Sicherheit, Barrierefreiheit, Lizenzen, Zugriffsrechte und Wartungsfenster. Auch ein erfolgreich durchlaufener älterer Prozess mit Node und Yarn belegt für sich allein nicht, dass sich die portable Website produktiv bereitstellen lässt.

## Siehe auch

- [Build prüfen](/de/build/verify/)
- [Webhosting](/de/build/hosting/)
- [Docara aktualisieren](/de/build/update/)
- [SEO und GEO](/de/settings/seo-and-geo/) – wie Suchmaschinen und KI-Assistenten die veröffentlichte Website finden
