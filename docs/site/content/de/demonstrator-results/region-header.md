---
noindex: true
---

# Die erste Zahlung annehmen

Erstellen Sie eine Zahlung, leiten Sie den Kunden zur Zahlungsseite weiter und warten Sie auf die
Ergebnisbenachrichtigung. Zum Ausprobieren genügt ein Testschlüssel. Es wird kein Geld
abgebucht.

## 1. Zahlung erstellen

```bash {title="Anfrage"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

Die Antwort enthält im Feld `confirmation_url` die URL der Zahlungsseite. Geben Sie die URL an
den Kunden weiter.

## 2. Auf das Ergebnis warten

| Status | Bedeutung |
|---|---|
| `pending` | Der Kunde hat noch nicht bezahlt. |
| `succeeded` | Das Geld ist eingegangen. |
| `canceled` | Der Kunde hat abgebrochen oder die Frist ist abgelaufen. |

:::alert {type=info}
#### Regelmäßige API-Abfragen sind unnötig

Der Status wird an Ihre Benachrichtigungs-URL gesendet.
:::
