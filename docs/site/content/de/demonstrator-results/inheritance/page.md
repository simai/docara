---
noindex: true
---

# Das Payment-Objekt

Eine Zahlung enthält Betrag, Währung, Status und Änderungsverlauf. Alle Felder werden
beim Erstellen der Zahlung und in Benachrichtigungen zurückgegeben.

| Feld | Typ | Beispiel | Beschreibung |
|---|---|---|---|
| `id` | Zeichenkette | `pay_2Hk81` | Zahlungs-ID |
| `amount` | Zeichenkette | `1500.00` | Betrag mit zwei Nachkommastellen |
| `currency` | Zeichenkette | `RUB` | Währungscode nach ISO 4217 |
| `status` | Zeichenkette | `succeeded` | `pending`, `succeeded` oder `canceled` |
| `created_at` | Datum und Uhrzeit | `2026-11-02T10:15:00Z` | Erstellungszeit in UTC |
| `confirmation_url` | Zeichenkette | `https://pay.acme-pay.example/c/2Hk81` | Zahlungsseite für den Kunden |
