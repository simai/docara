---
noindex: true
---

# Objeto Payment

Un pago almacena el importe, la moneda, el estado y el historial de cambios. Todos los campos se incluyen en la respuesta de creación del pago y en las notificaciones.

| Campo | Tipo | Ejemplo | Descripción |
| --- | --- | --- | --- |
| `id` | Cadena | `pay_2Hk81` | Identificador del pago |
| `amount` | Cadena | `1500.00` | Importe con dos decimales separados por un punto |
| `currency` | Cadena | `RUB` | Moneda según ISO 4217 |
| `status` | Cadena | `succeeded` | `pending`, `succeeded` o `canceled` |
| `created_at` | Fecha y hora | `2026-11-02T10:15:00Z` | Hora de creación en UTC |
| `confirmation_url` | Cadena | `https://pay.acme-pay.example/c/2Hk81` | Página de pago para el comprador |
