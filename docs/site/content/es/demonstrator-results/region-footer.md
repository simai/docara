---
noindex: true
---

# Códigos de error de la API

Si la solicitud falla, la API devuelve un código HTTP y un objeto `error` con un código legible por software y una explicación.

| Código | HTTP | Qué hacer |
| --- | --- | --- |
| `invalid_amount` | 400 | Envía el importe como cadena con dos decimales separados por un punto |
| `invalid_key` | 401 | Verifica la clave y el modo (prueba o producción) |
| `payment_not_found` | 404 | Comprueba el identificador del pago |
| `rate_limited` | 429 | Repite la solicitud tras el intervalo indicado en la cabecera `Retry-After` |
