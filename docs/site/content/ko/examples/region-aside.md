---
description: "outline 영역의 두 번째 부분에 SIMAI Framework 알림을 배치해 오른쪽 목차 아래에 중요한 경고를 표시합니다."
---

# 목차 옆에 표시하는 안내문

오른쪽 목차 아래에 경고를 표시하면 독자가 본문을 스크롤하는 동안에도 경고가 보입니다. 놓치기 쉬운 규칙을 안내할 때 유용합니다.

::::example {src="/ko/demonstrator-results/region-aside/" label="결과"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

예제 위에서 반응형 미리보기를 열고 휴대전화를 선택하세요. 오른쪽 열과 함께 안내문도 사라집니다. 모든 독자가 읽어야 하는 경고는 페이지 본문에 넣으세요.

## 작동 방식

1. 오른쪽 열은 `outline` 영역입니다. 첫 부분인 `docara.outline`은 페이지 제목들로 목차를 구성합니다.
2. 두 번째 부분에는 SIMAI Framework 알림 `ui.alert`를 넣습니다. Docara가 빌드할 때 매개변수를 검증합니다.
3. 알림은 사이트 테마를 따르므로 어두운 테마에서는 알림도 어두워집니다.

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `type` | 알림 유형(`info`, `success`, `warning`, `danger`, `clear`) |
| `variant` | 스타일. `default`는 채우기, `flat`은 평면, `outlined`는 테두리 |
| `title` | 제목(최대 160자) |
| `supporting-text` | 내용(최대 500자) |
| `closable` | 알림 닫기 허용 여부 |
| `aria-label` | 스크린 리더가 읽을 알림 이름 |

## 관련 문서

- [메뉴 아래 도움말](../region-sidebar/)
- [본문 알림](../smart-alert/)
- [SIMAI Framework 컴포넌트](/ko/components/simai-framework/smart-ui/)
