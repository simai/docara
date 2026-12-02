---
noindex: true
---

# PHP SDK 설치

SDK가 요청 서명, 네트워크 오류 시 재시도, API 응답 해석을 처리합니다.

## 요구 사항

- PHP 8.2 이상
- `curl` 및 `json` 확장
- 관리 화면에서 발급한 테스트 키

## 설치

```bash
composer require acme/pay-sdk
```

## 첫 요청

```php {title="pay.php"}
$client = new Acme\Pay\Client(getenv('ACME_TEST_KEY'));
$payment = $client->payments->create(['amount' => '1500.00', 'currency' => 'RUB']);
```
