---
noindex: true
---

# Condiciones de uso de la API

Estas condiciones se aplican a todas las tiendas que aceptan pagos mediante Acme Pay. Léelas completas. Esta página oculta el menú y el índice para que el texto ocupe todo el ancho.

## 1. Claves de acceso

La tienda mantiene las claves en secreto. Nunca debe enviarlas al navegador del comprador. Si una clave ha podido quedar expuesta, revócala ese mismo día desde tu cuenta.

## 2. Datos de los compradores

Los números de tarjeta se introducen en la página de pago de Acme Pay y no pasan por el servidor de la tienda. La tienda solo recibe los cuatro últimos dígitos y la fecha de caducidad.

## 3. Límites

Cada clave admite hasta 100 solicitudes por segundo. Si se supera el límite, la API responde con el código `429`.
