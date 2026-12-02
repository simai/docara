---
noindex: true
---

# API 오류 코드

요청이 실패하면 API는 HTTP 상태 코드와 함께 기계가 읽을 수 있는 오류 코드와 설명이 든 `error` 객체를 반환합니다.

| 코드 | HTTP | 해결 방법 |
|---|---|---|
| `invalid_amount` | 400 | 소수점 아래 두 자리까지 표시한 문자열로 금액을 보내세요. |
| `invalid_key` | 401 | 키와 실행 모드(테스트 또는 운영)를 확인하세요. |
| `payment_not_found` | 404 | 결제 ID를 확인하세요. |
| `rate_limited` | 429 | `Retry-After` 헤더에 지정된 시간이 지난 뒤 다시 요청하세요. |
