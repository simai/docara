---
noindex: true
---

# 빠른 시작

10분 안에 첫 테스트 결제를 받아 보세요. 테스트 키를 발급받고 결제를 생성한 뒤 알림을 확인합니다.

## 1. 테스트 키 발급받기

관리 화면의 ‘키’에서 ‘테스트 키 만들기’를 클릭하세요. 테스트 키는 `test_`로 시작합니다.

## 2. 결제 생성하기

```bash {title="요청"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. 테스트 카드로 결제하기

응답의 `confirmation_url`을 열고 카드 번호 `4111 1111 1111 1111`과 미래의 유효 기간을 입력하세요.
