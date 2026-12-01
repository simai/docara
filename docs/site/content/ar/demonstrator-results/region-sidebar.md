---
noindex: true
---

# تثبيت حزمة SDK للغة PHP

تتولى حزمة SDK توقيع الطلبات، وإعادة المحاولة عند حدوث أخطاء في الشبكة، وتحليل استجابات واجهة API.

## المتطلبات

- الإصدار PHP 8.2 أو أحدث.
- الامتدادان `curl` و`json`.
- مفتاح اختبار من حسابك.

## التثبيت

```bash
composer require acme/pay-sdk
```

## الطلب الأول

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
