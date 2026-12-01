---
noindex: true
---

# Instalação do SDK para PHP

O SDK assina solicitações, repete tentativas em caso de erro de rede e interpreta as respostas da API.

## Requisitos

- PHP 8.2 ou superior;
- extensões `curl` e `json`;
- chave de teste gerada no painel.

## Instalação

```bash
composer require acme/pay-sdk
```

## Primeira solicitação

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
