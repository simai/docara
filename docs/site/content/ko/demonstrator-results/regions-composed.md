---
noindex: true
---

# 결제 환불

결제 후 180일 이내에 전액 또는 일부를 환불할 수 있습니다. 환불은 별도 요청으로 생성하며 자체 상태를 갖습니다.

## 전액 환불

결제 ID를 보내세요. 결제한 금액이 그대로 환불됩니다.

```bash {title="요청"}
curl https://api.acme-pay.example/v1/refunds \
  -u "$ACME_TEST_KEY:" \
  -d payment_id=pay_2Hk81
```

## 부분 환불

환불할 금액을 `amount`로 지정하세요. 여러 번 부분 환불하는 경우 합계가 결제 금액을 넘을 수 없습니다.

## 환불 상태

| 상태 | 의미 |
|---|---|
| `pending` | 은행에서 환불을 처리하고 있습니다. |
| `succeeded` | 구매자에게 환불 금액을 보냈습니다. |
| `canceled` | 은행에서 환불을 거절했습니다. |
