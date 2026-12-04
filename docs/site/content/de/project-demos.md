---
noindex: true
---

# Projektkomponenten in der Praxis

Diese Beispiele liegen im Verzeichnis `smart/` der Website und lassen sich ohne Änderungen an der Docara-Engine einbinden. Die Seite ist über das Beispiel [Eigene Projektkomponenten](/de/examples/extensions/) erreichbar und im Menü ausgeblendet.

## Installationsbefehl zusammenstellen

Wählen Sie Betriebssystem, Installationsmethode, Paket, Version und Optionen. Die Komponente erstellt den passenden Befehl und kopiert ihn auf Wunsch in die Zwischenablage. Sie lädt keine Dateien herunter und führt den Befehl nicht aus.

:::project.install-builder
{"view":"de","title":"Installationsbefehl zusammenstellen","package":"simai/docara","version":"^3.0"}
:::

## Produkt konfigurieren

Wählen Sie in der Liste einen Tarif und fügen Sie über die Kontrollkästchen Zusatzoptionen hinzu. Der Gesamtpreis wird im Browser neu berechnet. Die Demo übermittelt keine Daten und löst keine Bestellung aus.

:::project.product-configurator
{"view":"de","title":"Beispielprodukt konfigurieren","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
