---
description: "Markdown에서 ui.button의 레이블과 유형을 지정해 본문에 SIMAI Framework 버튼을 넣습니다."
---

# 본문 버튼

본문에 SIMAI Framework 스타일의 버튼이 나타납니다. HTML 없이 Markdown 세 줄로 작성합니다.

::::example {src="/ko/demonstrator-results/smart-button/" label="결과"}
### 페이지 Markdown

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## 작동 방식

1. `:::ui.button`은 SIMAI Framework의 버튼을 불러옵니다.
2. `text`는 버튼 레이블, `preset`은 미리 정의된 모양입니다. 나머지 매개변수는 프리셋에서 가져옵니다.
3. 이 버튼에는 기본 이동 대상이 없습니다. 다른 페이지로 이동하려면 [Docara 링크 버튼](/ko/components/inline/button/)을 사용하세요.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `text` | 버튼 레이블(최대 120자) |
| `preset` | 프리셋(`primary`, `secondary`, `outline`, `link` 및 각각의 `_on_surface` 변형) |
| `size` | 크기(`1/3`, `1/2`, `1`, `2`, `3`) |
| `disabled` | 버튼 비활성화 여부 |
| `aria-label` | 스크린 리더가 읽을 버튼 이름 |

## 관련 문서

- [행동 버튼이 있는 머리글](../region-header/)
- [본문 알림](../smart-alert/)
- [SIMAI Framework 컴포넌트](/ko/components/simai-framework/smart-ui/)
