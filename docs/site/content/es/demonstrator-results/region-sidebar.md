---
noindex: true
---

# Instalación del SDK para PHP

El SDK firma las solicitudes, gestiona los reintentos ante errores de red e interpreta las respuestas de la API.

## Requisitos

- PHP 8.2 o posterior.
- Las extensiones `curl` y `json`.
- Una clave de prueba de tu cuenta.

## Instalación

```bash
composer require acme/pay-sdk
```

## Primera solicitud

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
