---
noindex: true
---

# Fehlercodes der API

Schlägt eine Anfrage fehl, antwortet die API mit einem HTTP-Statuscode und einem `error`-Objekt, das
einen maschinenlesbaren Fehlercode und eine Meldung enthält.

| Code | HTTP | Abhilfe |
|---|---|---|
| `invalid_amount` | 400 | Übergeben Sie den Betrag als Zeichenkette mit zwei Nachkommastellen. |
| `invalid_key` | 401 | Prüfen Sie den Schlüssel und den Betriebsmodus (Test oder Live). |
| `payment_not_found` | 404 | Prüfen Sie die Zahlungs-ID. |
| `rate_limited` | 429 | Wiederholen Sie die Anfrage nach der im Header `Retry-After` genannten Frist. |
