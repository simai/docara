---
description: "page.json의 sidebar 영역에 두 번째 부분을 추가해 왼쪽 메뉴 아래에 링크가 있는 짧은 도움말을 표시합니다."
---

# 메뉴 아래 도움말

왼쪽 메뉴 아래에 짧은 도움말과 관련 페이지 링크가 나타납니다. 검색에서 바로 들어온 독자도 다음에 어디로 갈지 알 수 있습니다.

::::example {src="/ko/demonstrator-results/region-sidebar/" label="결과"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

예제 위에서 반응형 미리보기를 열고 휴대전화를 선택하세요. 메뉴가 머리글 버튼 안으로 접히면 도움말도 함께 접힙니다.

## 작동 방식

1. `sidebar` 영역에 두 부분을 넣습니다. 첫 번째인 `docara.navigation`은 기본 사이트 메뉴입니다.
2. 두 번째인 `docara.shell`은 직접 블록을 담을 수 있는 빈 틀입니다. 여기에 문단 `p`와 링크 `a`를 넣습니다.
3. 각 요소는 필드로 지정합니다. Docara가 마크업을 생성하고 스크립트나 외부 주소가 들어가지 않게 합니다.

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `tag` | 요소 유형. `p`는 문단, `a`는 링크이며 `span`과 `div`도 사용 가능 |
| `text` | 요소 텍스트(최대 500자) |
| `href` | 링크 주소. 사이트 내부 경로나 `#앵커` |
| `aria_label` | 스크린 리더가 읽을 링크 이름 |
| `utilities` | 여백과 배경에 사용할 SIMAI Framework 클래스(최대 16개) |

섹션의 모든 페이지에 도움말을 표시하려면 `layout`을 해당 섹션의 `section.json`으로 옮기세요.

## 관련 문서

- [머리글, 메뉴, 목차](../regions-composed/)
- [목차 옆에 표시하는 안내문](../region-aside/)
- [레이아웃 영역](/ko/settings/layout-and-regions/)
