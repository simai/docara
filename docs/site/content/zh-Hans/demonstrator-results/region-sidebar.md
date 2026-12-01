---
noindex: true
---

# 安装 PHP SDK

SDK 会为请求签名，在出现网络错误时重试，并解析 API 响应。

## 环境要求

- PHP 8.2 或更高版本
- 已启用 `curl` 和 `json` 扩展
- 账户控制台中的测试密钥

## 安装

```bash
composer require acme/pay-sdk
```

## 发起第一个请求

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
