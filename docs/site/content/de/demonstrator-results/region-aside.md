---
noindex: true
---

# Zahlungsbenachrichtigungen

Bei jeder Statusänderung einer Zahlung oder Erstattung sendet Acme Pay eine
Benachrichtigung an Ihre URL. Ihr Shop erfährt so von Zahlungen, ohne die API regelmäßig abzufragen.

## Einrichtung

Hinterlegen Sie im Dashboard die Benachrichtigungs-URL. Sie muss HTTPS verwenden
und innerhalb von fünf Sekunden mit Statuscode `200` antworten.

## Format der Benachrichtigung

```json {title="Anfragetext"}
{
  "event": "payment.succeeded",
  "payment_id": "pay_2Hk81",
  "amount": "1500.00"
}
```

## Erneute Zustellung

Antwortet Ihr Server nicht, versucht Acme Pay die Zustellung nach 1, 5 und 30 Minuten erneut. Danach folgt
einen Tag lang stündlich ein weiterer Versuch.
