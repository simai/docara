---
noindex: true
---

# Cancelar un pago

Puedes cancelar un pago en estado `pending` mientras el comprador no haya pagado. Si ya se ha efectuado el pago, solicita un reembolso.

## Solicitud

```bash {title="Solicitud"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## Respuesta

El pago pasa al estado `canceled` y la página de pago deja de estar disponible.

## Límites

Puedes cancelar el pago en las 24 horas posteriores a su creación. Transcurrido ese plazo, se cancela automáticamente.
