---
noindex: true
---

# 첫 결제 받기

결제를 생성하고 구매자를 결제 페이지로 안내한 뒤 결과 알림을 기다리세요. 테스트 키로도 확인할 수 있으며 실제로 돈이 빠져나가지는 않습니다.

## 1. 결제 생성하기

```bash {title="요청"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

응답의 `confirmation_url`에 결제 페이지 주소가 들어 있습니다. 이 주소를 구매자에게 전달하세요.

## 2. 결과 기다리기

| 상태 | 의미 |
|---|---|
| `pending` | 구매자가 아직 결제하지 않았습니다. |
| `succeeded` | 대금이 입금됐습니다. |
| `canceled` | 구매자가 취소했거나 시간이 만료됐습니다. |

:::alert {type=info}
#### API를 반복 조회하지 마세요

결제 상태는 지정한 알림 주소로 전송됩니다.
:::
