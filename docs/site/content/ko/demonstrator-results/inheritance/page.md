---
noindex: true
---

# Payment 객체

결제 객체에는 금액, 통화, 상태와 변경 내역이 들어 있습니다. 결제 생성 응답과 알림 모두에서 이 필드들을 받을 수 있습니다.

| 필드 | 형식 | 예제 | 설명 |
|---|---|---|---|
| `id` | 문자열 | `pay_2Hk81` | 결제 ID |
| `amount` | 문자열 | `1500.00` | 소수점 아래 두 자리까지 표시한 금액 |
| `currency` | 문자열 | `RUB` | ISO 4217 통화 코드 |
| `status` | 문자열 | `succeeded` | `pending`, `succeeded` 또는 `canceled` |
| `created_at` | 날짜 및 시간 | `2026-11-02T10:15:00Z` | UTC 기준 생성 시각 |
| `confirmation_url` | 문자열 | `https://pay.acme-pay.example/c/2Hk81` | 구매자용 결제 페이지 |
