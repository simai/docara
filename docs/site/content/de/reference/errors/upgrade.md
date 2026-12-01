---
description: "Fehlercodes von docara upgrade bei Versionsauswahl, Prüfung des Kandidaten, Anwendung des Plans und Rollback mit Ursachen und Abhilfen."
---

# Update-Fehler

Diese Codes meldet `docara upgrade`. Die Projektdateien bleiben bis zur erfolgreichen Prüfung unverändert. Bei einem Fehler während der Anwendung stellt Docara die ursprünglichen Dateien `composer.lock`, das Verzeichnis `vendor/` und den Build wieder her. Siehe [Docara aktualisieren](/de/build/update/).

## Versionsauswahl

| Code | Ursache und Abhilfe |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | Mehrere Aktionen sind angegeben: `--check`, `--dry-run`, `--apply`, `--rollback`. **Abhilfe:** Wählen Sie eine einzige Aktion. |
| `UPGRADE_TARGET_VERSION_INVALID` | `--to` bezeichnet einen Branch, einen Versionsbereich, `latest` oder eine Vorabversion statt einer genauen stabilen Version `X.Y.Z`. **Abhilfe:** Geben Sie die genaue Version an, etwa `--to=3.7.0`. |
| `UPGRADE_CURRENT_VERSION_INVALID` | Die installierte Docara-Version in `composer.lock` wurde nicht erkannt. **Abhilfe:** Führen Sie `composer install` aus und versuchen Sie es erneut. |
| `MAJOR_UPGRADE_REQUIRED` | Angefordert wurde eine andere Hauptversion, etwa 3.x für ein Projekt auf 2.x. Der Wechsel wird nicht automatisch durchgeführt. **Abhilfe:** Folgen Sie der Anleitung [Von 2.x auf 3.0 umsteigen](/de/build/update/#von-2-x-auf-3-0-umsteigen). |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | Die angeforderte Version ist älter als die installierte. **Abhilfe:** Verwenden Sie für die Rückkehr `docara upgrade --rollback=latest`. |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | Composer hat eine andere Version als die angeforderte ausgewählt, meist aufgrund einer Versionsbeschränkung in `composer.json`. **Abhilfe:** Prüfen Sie die Beschränkung für `simai/docara` in `composer.json`. |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | Das Projekt stammt aus der Zeit vor der Einführung des Manifests für die von der Engine verwalteten Dateien (`.docara/engine`). **Abhilfe:** Führen Sie einmal `docara update --dry-run --adopt --json` aus, prüfen Sie den Plan, führen Sie `docara update --apply --json` aus und wiederholen Sie `upgrade`. |

## Projekt und Composer

| Code | Ursache und Abhilfe |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | Das Projektverzeichnis fehlt, ist ein Link oder enthält eine erforderliche Datei wie `docara.json` nicht. **Abhilfe:** Führen Sie den Befehl im Website-Verzeichnis aus. |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | Docara wurde außerhalb des Projekts installiert. Im Projekt fehlen die eigenen Dateien `composer.json`, `composer.lock` und das Verzeichnis `vendor/`. **Abhilfe:** Führen Sie im Website-Verzeichnis `composer require simai/docara:^3.0` aus und versuchen Sie es erneut. Die bisherige Engine bleibt erhalten. |
| `UPGRADE_PROJECT_PATH_UNSAFE` | Das Verzeichnis `.docara/upgrades` ist ein symbolischer Link. **Abhilfe:** Entfernen Sie den Link. |
| `UPGRADE_COMPOSER_MISSING` | Der Befehl `composer` wurde nicht gefunden. **Abhilfe:** Installieren Sie Composer oder ergänzen Sie seinen Pfad in `PATH`. |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | `composer.json` oder `composer.lock` ist beschädigt. **Abhilfe:** Stellen Sie die Datei wieder her und führen Sie `composer install` aus. |
| `UPGRADE_COMPOSER_FAILED` | Composer konnte die neue Version wegen eines Netzwerkausfalls oder eines Abhängigkeitskonflikts nicht installieren. Die Meldung enthält den Composer-Fehlertext. **Abhilfe:** Beheben Sie die in der Composer-Ausgabe genannte Ursache und versuchen Sie es erneut. |

## Prüfung des Update-Kandidaten

Vor dem Austausch baut und prüft Docara die Website in einer Kopie des Projekts.

| Code | Ursache und Abhilfe |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | Die neue Version hat eine Prüfung nicht bestanden: `doctor`, `validate`, Build oder `verify-static`. Die Meldung enthält Einzelheiten. **Abhilfe:** Beheben Sie den Projektfehler oder bleiben Sie bei der aktuellen Version. |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | Der Build der Projektkopie mit der neuen Version ist unvollständig. **Abhilfe:** Wiederholen Sie `docara upgrade`. |
| `UPGRADE_FAILED` | Allgemeiner Update-Fehler ohne spezifischen Code. **Abhilfe:** Lesen Sie die Meldung. Die Projektdateien wurden wiederhergestellt. |

## Plan und Anwendung

| Code | Ursache und Abhilfe |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | Die an `--apply` übergebene Kennung weicht von der Ausgabe von `--dry-run` ab. **Abhilfe:** Kopieren Sie `plan_sha256` aus dem Ergebnis von `--dry-run`. |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | Der Plan fehlt oder wurde geändert. **Abhilfe:** Führen Sie `--dry-run` erneut aus. |
| `UPGRADE_PLAN_STALE` | Seit `--dry-run` haben sich die Projektdateien geändert. **Abhilfe:** Wiederholen Sie `--dry-run` und wenden Sie den neuen Plan an. |
| `UPGRADE_INCOMPLETE` | Das vorherige Update wurde unterbrochen. **Abhilfe:** Führen Sie `docara upgrade --rollback=latest` aus und versuchen Sie es erneut. |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | `vendor/` konnte wegen fehlender Berechtigungen oder fehlenden Speicherplatzes nicht ersetzt oder wiederhergestellt werden. **Abhilfe:** Prüfen Sie die Berechtigungen für das Projektverzeichnis und den freien Speicherplatz. Führen Sie anschließend `composer install` aus. |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | Interne Dateien in `.docara/upgrades/` konnten nicht geschrieben oder gelesen werden. **Abhilfe:** Prüfen Sie die Berechtigungen für `.docara/`. |

## Rollback

| Code | Ursache und Abhilfe |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | Die Rollback-Kennung ist ungültig. **Abhilfe:** Geben Sie `latest` oder die `rollback_id` aus dem Ergebnis von `--apply` an. |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | Es gibt kein Update, das rückgängig gemacht werden kann. **Abhilfe:** Das Projekt verwendet bereits die vorherige Version. |
| `UPGRADE_ROLLBACK_STALE` | Seit dem Update wurde `vendor/` geändert. Ein Rollback würde die Änderungen überschreiben. **Abhilfe:** Stellen Sie die Version manuell mit `composer require simai/docara:<Version>` wieder her. |
