---
noindex: true
---

# Reembolsar un pago

Puedes devolver todo el importe o una parte dentro de los 180 días posteriores al pago. Cada reembolso se crea con una solicitud independiente y tiene su propio estado.

## Reembolso total

Envía el identificador del pago. El importe del reembolso será el importe total del pago.

```bash {title="Solicitud"}
curl https://api.acme-pay.example/v1/refunds \
  -u "$ACME_TEST_KEY:" \
  -d payment_id=pay_2Hk81
```

## Reembolso parcial

Incluye el importe en `amount`. La suma de los reembolsos parciales no puede superar el importe del pago.

## Estados de un reembolso

| Estado | Significado |
| --- | --- |
| `pending` | El banco está procesando el reembolso |
| `succeeded` | El dinero se ha enviado al comprador |
| `canceled` | El banco rechazó el reembolso |
