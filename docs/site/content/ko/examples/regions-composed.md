---
description: "page.json의 세 영역에 머리글, 왼쪽 메뉴, 오른쪽 목차를 넣고 Markdown으로 본문을 작성합니다."
---

# 머리글, 메뉴, 목차

일반 문서 페이지는 머리글, 왼쪽 메뉴, 본문, 오른쪽 목차로 구성됩니다. 본문은 Markdown으로 작성하고 나머지는 `page.json`에서 이름으로 불러옵니다.

::::example {src="/ko/demonstrator-results/regions-composed/" label="결과"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

예제 위에서 반응형 미리보기를 열고 휴대전화를 선택하세요. 메뉴와 머리글의 섹션 링크는 머리글 왼쪽 버튼 안으로 접히고 오른쪽 목차 열은 숨겨집니다.

## 작동 방식

1. 페이지 영역은 머리글 `header`, 왼쪽 메뉴 `sidebar`, 오른쪽 열 `outline`으로 나뉩니다. Markdown 본문은 항상 주 영역에 들어갑니다.
2. 각 영역에는 Docara의 기본 요소를 배치합니다. `docara.header`는 이름, 검색, 설정이 있는 머리글, `docara.navigation`은 사이트 메뉴, `docara.outline`은 목차입니다.
3. Docara는 페이지의 `##`, `###` 제목으로 목차를 만들고 사이트 디렉터리 구조로 메뉴를 만듭니다.

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

이 설정을 생략해도 Docara는 세 영역을 기본으로 표시합니다. [다른 예제](../region-sidebar/)처럼 영역 구성을 바꾸고 싶을 때 명시적으로 작성하세요.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `enabled` | 영역 표시 여부(`true` 또는 `false`) |
| `sections` | 영역의 요소를 위에서 아래 순서로 지정(최대 8개) |
| `id` | 영역 안에서 각 부분을 구별할 영문 이름 |
| `section` | Docara 요소. `docara.header`, `docara.navigation`, `docara.outline` 또는 직접 정의한 블록을 담는 `docara.shell` |

## 관련 문서

- [레이아웃 영역](/ko/settings/layout-and-regions/)
- [도움말이 있는 메뉴](../region-sidebar/)
- [양쪽 열이 없는 페이지](../regions-disabled/)
