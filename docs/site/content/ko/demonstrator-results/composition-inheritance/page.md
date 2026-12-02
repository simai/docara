---
noindex: true
---

# 결제 취소

구매자가 결제하기 전까지는 `pending` 상태의 결제를 취소할 수 있습니다. 이미 결제했다면 취소 대신 환불을 요청하세요.

## 요청

```bash {title="요청"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## 응답

결제 상태가 `canceled`로 바뀌고 결제 페이지는 더 이상 열리지 않습니다.

## 제한 사항

결제를 생성한 뒤 24시간 이내에 취소할 수 있습니다. 그 뒤에는 자동으로 취소됩니다.
