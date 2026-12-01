---
noindex: true
---

# Zahlung erstatten

Sie können den gesamten Betrag oder einen Teil davon binnen 180 Tagen nach der Zahlung erstatten.
Eine Erstattung wird über eine eigene Anfrage angelegt und erhält einen eigenen Status.

## Vollständige Erstattung

Übergeben Sie die Zahlungs-ID. Der Erstattungsbetrag entspricht dem ursprünglichen Zahlungsbetrag.

```bash {title="Anfrage"}
curl https://api.acme-pay.example/v1/refunds \
  -u "$ACME_TEST_KEY:" \
  -d payment_id=pay_2Hk81
```

## Teilerstattung

Geben Sie den Betrag in `amount` an. Mehrere Teilerstattungen dürfen den ursprünglichen Zahlungsbetrag
zusammen nicht überschreiten.

## Status der Erstattung

| Status | Bedeutung |
|---|---|
| `pending` | Die Bank bearbeitet die Erstattung noch. |
| `succeeded` | Das Geld wurde an den Kunden überwiesen. |
| `canceled` | Die Bank hat die Erstattung abgelehnt. |
