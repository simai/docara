---
description: "page.json의 섹션 하나로 HTML 없이 사이트 로고 옆에 주요 행동 버튼을 추가합니다."
---

# 행동 버튼이 있는 머리글

로고 옆에 ‘키 발급’, ‘시작하기’, ‘다운로드’ 같은 사이트의 주요 버튼을 표시합니다. HTML 없이 `page.json`에 섹션 하나만 추가하면 됩니다.

::::example {src="/ko/demonstrator-results/region-header/" label="결과"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

예제 위에서 반응형 미리보기를 열고 너비를 바꿔 보세요. 넓은 화면에서는 버튼이 오른쪽 검색 앞에 나타납니다. 휴대전화에서는 머리글이 접히고 버튼이 섹션 링크와 함께 펼침 메뉴로 이동합니다.

## 작동 방식

1. 머리글은 여러 섹션으로 구성됩니다. 첫 번째 `docara.header`는 사이트 이름, 섹션, 검색, 설정이 있는 기본 Docara 머리글입니다.
2. 두 번째 섹션에는 SIMAI Framework의 `ui.button`을 추가합니다. Docara는 머리글에 추가된 요소를 오른쪽 검색 앞에 배치합니다.
3. Docara는 빌드 중에 버튼의 매개변수를 검증합니다. 이름에 오타가 있으면 오류 메시지와 함께 빌드가 중단됩니다.

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

‘Acme Pay’ 이름과 머리글 섹션을 예제 섹션의 공통 `section.json`에서 지정하므로 `page.json`에는 이 값이 없습니다. 실제 사이트에서는 보통 `docara.json`에 한 번만 지정합니다.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `text` | 버튼 레이블 |
| `preset` | 버튼 유형. `primary`는 주요 동작, `secondary`는 보조 동작 |
| `aria-label` | 버튼 레이블만으로 부족할 때 스크린 리더가 읽을 이름 |
| 섹션 순서 | 머리글 요소 순서 |

섹션 전체에 버튼을 표시하려면 `layout`을 `page.json`에서 해당 섹션의 `section.json`으로 옮기세요.

## 관련 문서

- [레이아웃 영역](/ko/settings/layout-and-regions/)
- [SIMAI Framework 컴포넌트](/ko/components/simai-framework/smart-ui/)
