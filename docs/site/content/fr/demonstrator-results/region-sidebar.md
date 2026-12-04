---
noindex: true
---

# Installer le SDK pour PHP

Le SDK signe les requêtes, les renvoie en cas d’erreur réseau et analyse les réponses de l’API.

## Prérequis

- PHP 8.2 ou une version ultérieure
- Les extensions `curl` et `json`
- Une clé de test obtenue dans votre espace client

## Installation

```bash
composer require acme/pay-sdk
```

## Première requête

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
