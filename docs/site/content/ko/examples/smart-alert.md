---
description: "Markdown에서 ui.alert와 매개변수를 직접 지정해 눈에 띄는 SIMAI Framework 알림을 본문에 넣습니다."
---

# 본문 알림

본문 안에 알림이 나타납니다. 예제에서는 테스트 모드에서 실제 금액이 청구되지 않는다고 안내합니다. HTML 없이 Markdown으로 작성합니다.

::::example {src="/ko/demonstrator-results/smart-alert/" label="결과"}
### 페이지 Markdown

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## 작동 방식

1. `:::ui.alert`는 SIMAI Framework의 알림을 불러옵니다.
2. 다음 줄에 매개변수를 JSON으로 작성합니다. Docara는 빌드할 때 이를 검증하며 알 수 없는 매개변수나 잘못된 값이 있으면 빌드를 중단합니다.
3. 알림은 사이트 테마를 따릅니다.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `type` | 알림 유형(`info`, `success`, `warning`, `danger`, `clear`) |
| `variant` | 스타일(`default`, `flat`, `outlined`) |
| `title` | 제목(최대 160자) |
| `supporting-text` | 내용(최대 500자) |
| `closable` | 알림 닫기 허용 여부 |
| `aria-label` | 스크린 리더가 읽을 알림 이름 |

SIMAI Framework 없이 간단한 안내를 표시하려면 [알림 블록](/ko/components/blocks/alert/)을 사용하세요.

## 관련 문서

- [목차 옆에 표시하는 안내문](../region-aside/)
- [본문 버튼](../smart-button/)
- [SIMAI Framework 컴포넌트](/ko/components/simai-framework/smart-ui/)
