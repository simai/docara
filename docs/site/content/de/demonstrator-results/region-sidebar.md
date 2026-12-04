---
noindex: true
---

# PHP-SDK installieren

Das SDK signiert Anfragen, wiederholt sie bei Netzwerkfehlern und verarbeitet die
Antworten der API.

## Voraussetzungen

- PHP ab Version 8.2;
- die Erweiterungen `curl` und `json`;
- ein Testschlüssel aus Ihrem Dashboard.

## Installation

```bash
composer require acme/pay-sdk
```

## Erste Anfrage

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
