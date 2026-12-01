---
noindex: true
---

# Schnellstart

Nehmen Sie in zehn Minuten eine erste Testzahlung entgegen: Schlüssel anfordern, Zahlung
erstellen und Benachrichtigung prüfen.

## 1. Testschlüssel anfordern

Öffnen Sie im Dashboard „Schlüssel“ und wählen Sie „Testschlüssel erstellen“.
Ein Testschlüssel beginnt mit `test_`.

## 2. Zahlung erstellen

```bash {title="Anfrage"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. Mit einer Testkarte bezahlen

Öffnen Sie die `confirmation_url` aus der Antwort. Geben Sie die Kartennummer `4111 1111 1111 1111` und
ein beliebiges zukünftiges Ablaufdatum ein.
