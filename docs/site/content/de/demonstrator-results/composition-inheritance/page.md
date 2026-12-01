---
noindex: true
---

# Zahlung stornieren

Sie können eine Zahlung mit Status `pending` stornieren, solange der Kunde noch nicht
bezahlt hat. Für eine bereits bezahlte Zahlung erstellen Sie eine Erstattung.

## Anfrage

```bash {title="Anfrage"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## Antwort

Die Zahlung wechselt in den Status `canceled`. Die Zahlungsseite lässt sich danach nicht mehr
öffnen.

## Fristen

Sie können die Zahlung innerhalb von 24 Stunden nach dem Anlegen stornieren. Danach
wird sie automatisch storniert.
