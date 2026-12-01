---
noindex: true
---

# PHP SDK のインストール

SDK がリクエストの署名、ネットワークエラー時の再試行、API レスポンスの解析を処理します。

## 要件

- PHP 8.2 以降
- `curl` と `json` の拡張機能
- 管理画面で取得したテストキー

## インストール

```bash
composer require acme/pay-sdk
```

## 最初のリクエスト

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
