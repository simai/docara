# Docara entwickeln

Das [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/#schritt-für-schritt) führt vom Auffinden einer Funktion über Planung und Vorschau bis zur geprüften Änderung. Ein Probelauf (`dry-run`) zeigt die Änderung vor dem Schreiben. Sie wenden sie mit dem Hash des Plans an und prüfen das Ergebnis. Alle Schritte verwenden dieselben internen Dienste von Docara.

Dieser Abschnitt richtet sich an Entwickler des Generators. Für eine gewöhnliche Website brauchen Sie das Theme nicht anzupassen. Zum Bauen genügen PHP, Composer und Node.js ab Version 20 aus dem [Schnellstart](/de/start/quick-start/).

## Anleitungen

- [Einstieg in die Entwicklung](/de/development/getting-started/)
- [Architektur](/de/development/architecture/)
- [Komposition der Oberfläche](/de/development/composition/) – einschließlich eigener Projektlayouts und Blöcke
- [Smart-Komponenten](/de/development/smart-components/)
- [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/)
- [Tests](/de/development/testing/)
- [Beispiele für Entwickler](/de/development/examples/)

## Funktionen erweitern

Prüfen Sie zuerst, was sich mit Markdown darstellen lässt, danach typisierte Docara-Komponenten und schließlich Smart-Komponenten der festgeschriebenen SIMAI-Framework-Version. Fehlt ein ausführbarer Vertrag, erfassen Sie den Bedarf mit einer sicheren Ausweichlösung. Für Änderungen gelten Schema, Manifest der Komponente, festgelegte Revision, Negativtests und Browserprüfung.

Wählen Sie den einfachsten Baustein, der die Aufgabe löst. Die bloße Verfügbarkeit einer Smart-Komponente im Framework begründet ihren Einsatz noch nicht.

### 1. Gewöhnliches Markdown prüfen

Markdown genügt, wenn sich der Inhalt mit Überschrift, Text, Link, Liste, Zitat, Codeblock, Bild oder kleiner Tabelle darstellen lässt.

Ändern Sie den Funktionsumfang von Markdown zusammen mit Parser- und Rendertests, Dokumentation und einer Testvorlage. Rohes HTML ist kein Ersatz für eine fehlende Funktion.

### 2. Typisierte Docara-Komponente ergänzen

Eine typisierte Komponente eignet sich für einen wiederkehrenden semantischen Block mit fester PHP-Darstellung, etwa `card`, `steps`, `cta`, `features` oder `columns`.

1. Ergänzen Sie eine Beschreibung unter `resources/component-catalog/typed/`.
2. Versehen Sie die neue Renderer-Kennung mit einer festen Versionsnummer.
3. Beschreiben Sie die zulässige Autorensyntax und ihre Grenzen.
4. Ergänzen Sie eine Testvorlage und Rendertests, die einen gültigen Aufruf ausgeben und einen ungültigen zurückweisen.
5. Dokumentieren Sie die Komponente auf einer Markdown-Seite und prüfen Sie diese mit demselben PageBuilder.

Der Renderer verwendet ausschließlich geprüfte Hilfsklassen und Komponenten des SIMAI Framework und führt kein separates Designsystem ein.

### 3. Smart-Komponente zulassen

Eine Smart-Komponente muss zugelassen werden, wenn eine bestimmte SIMAI-Framework-Komponente mitsamt ihrem Browserverhalten benötigt wird.

1. Beschaffen Sie vom zuständigen Team das Manifest mit Parametern, Zuständen und unveränderlicher Revision.
2. Halten Sie die Revisionen von Anbieter- und Quellrepository, die Ressourcen und deren SHA-256-Werte in der Framework-Lockdatei fest.
3. Ergänzen Sie lediglich einschränkende Docara-Metadaten.
4. Prüfen Sie Parameter, Einschränkungen, vollständige Abhängigkeiten, Farbschemata, Tastaturbedienung, Anpassung an Bildschirmgrößen und Barrierefreiheit.
5. Ergänzen Sie eine eigene Markdown-Seite und eine Testvorlage. Öffentliche Dokumentation gehört weder ins Manifest noch in die Einstellungen oder die `lang.json`.

Docara-Metadaten können das Manifest nicht erweitern oder eigenständig den Freigabestatus anheben. Einzelheiten unter [Neue Komponente des SIMAI Framework](/de/development/smart-components/#neue-komponente-des-simai-framework).

### 4. Bedarf erfassen

Fehlen Renderer, Manifest, Ressourcen oder Abnahme, legen Sie unter `resources/component-catalog/requirements/` einen nicht ausführbaren Bedarfseintrag an.

Er enthält:

- das zuständige Team;
- den Grund für die fehlende Verfügbarkeit;
- eine sichere Ausweichlösung;
- eine prüfbare Bedingung für die Zulassung;
- den tatsächlichen Status: `admission_pending`, `framework_gap` oder `deferred`.

Damit ist die Lücke sichtbar. Die Funktion lässt sich über den Bedarfseintrag nicht aufrufen.

### Eine Funktion freigeben

Ein Bedarfseintrag kann nicht einfach auf `supported` umgestellt werden.

1. Entfernen Sie den Bedarfseintrag.
2. Ergänzen Sie den ausführbaren Eintrag an der zuständigen Stelle: bei Markdown, in den Beschreibungen typisierter Komponenten oder als Smart-Metadaten mit Zulassung für die festgelegte Version.
3. Ergänzen Sie Renderer, Tests, Dokumentation und Testvorlage.
4. Prüfen Sie die Markdown-Seite, den maschinenlesbaren Katalog, das Build-Ergebnis und das Verhalten im Browser.
5. Melden Sie die Freigabe für genau diese Funktion.

Die Freigabe eines Eintrags sagt nichts über die Veröffentlichung von Docara oder die Einsatzbereitschaft anderer Komponenten aus.
