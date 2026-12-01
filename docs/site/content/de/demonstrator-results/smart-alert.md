---
noindex: true
---

# Testmodus

Im Testmodus verhält sich die API wie im Livebetrieb. Es wird aber kein Geld
abgebucht und Benachrichtigungen gehen nur an die Test-URL.

:::ui.alert
{"type":"warning","variant":"outlined","title":"Keine Abbuchung","supporting-text":"Zahlungen mit einem Testschlüssel erreichen die Bank nicht. Ersetzen Sie den Testschlüssel vor dem Produktivstart durch einen Live-Schlüssel.","closable":false,"aria-label":"Testmodus: Es wird kein Geld abgebucht"}
:::

## Zum Livebetrieb wechseln

Erstellen Sie im Dashboard einen Live-Schlüssel und ersetzen Sie damit in den Einstellungen Ihres Shops
den Testschlüssel.
