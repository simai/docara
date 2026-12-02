---
noindex: true
---

# Installare l’SDK per PHP

L’SDK firma le richieste, le ripete in caso di errore di rete e interpreta le risposte dell’API.

## Requisiti

- PHP 8.2 o successivo
- Estensioni `curl` e `json`
- Una chiave di prova ottenuta nell’area personale

## Installazione

```bash
composer require acme/pay-sdk
```

## Prima richiesta

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
