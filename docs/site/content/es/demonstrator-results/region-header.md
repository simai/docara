---
noindex: true
---

# Recibe tu primer pago

Crea un pago, envía al comprador a la página de pago y espera la notificación del resultado. Para probarlo basta con una clave de prueba. No se realizan cargos.

## 1. Crea un pago

```bash {title="Solicitud"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

La respuesta contiene la dirección de la página de pago en `confirmation_url`. Envíala al comprador.

## 2. Espera el resultado

| Estado | Significado |
| --- | --- |
| `pending` | El comprador aún no ha pagado |
| `succeeded` | Se ha recibido el dinero |
| `canceled` | El comprador canceló el pago o se agotó el plazo |

:::alert {type=info}
#### Evita consultar la API periódicamente

Recibirás el estado en la dirección de notificaciones.
:::
