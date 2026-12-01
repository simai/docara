---
noindex: true
---

# Inicio rápido

En diez minutos podrás recibir tu primer pago de prueba: obtén una clave, crea un pago y comprueba la notificación.

## 1. Obtén una clave de prueba

Abre la sección Claves de tu cuenta y pulsa «Crear clave de prueba». Las claves de prueba comienzan por `test_`.

## 2. Crea un pago

```bash {title="Solicitud"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. Paga con una tarjeta de prueba

Abre la dirección `confirmation_url` de la respuesta e introduce el número de tarjeta `4111 1111 1111 1111` con cualquier fecha de caducidad futura.
