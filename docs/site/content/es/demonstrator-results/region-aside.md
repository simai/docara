---
noindex: true
---

# Notificaciones de pago

Acme Pay envía una notificación a tu dirección cada vez que cambia el estado de un pago o reembolso. La tienda recibe la confirmación del pago sin consultar periódicamente la API.

## Configuración

Indica la dirección de notificaciones en tu cuenta. Debe usar HTTPS y responder con el código `200` en cinco segundos.

## Formato de la notificación

```json {title="Cuerpo de la solicitud"}
{
  "event": "payment.succeeded",
  "payment_id": "pay_2Hk81",
  "amount": "1500.00"
}
```

## Reintentos de envío

Si el servidor no responde, Acme Pay reintenta el envío al cabo de 1, 5 y 30 minutos y después cada hora durante un día.
