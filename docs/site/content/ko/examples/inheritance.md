---
description: "section.json에서 섹션 전체의 설정을 지정하고 개별 페이지에서 설정 하나만 바꾸는 방법입니다."
---

# 공통 섹션 설정과 페이지별 예외

API 참조 섹션은 목차 없이 좁은 열에 본문을 표시합니다. 넓은 표가 있는 페이지 한 곳만 열 너비를 늘리고 나머지 설정은 섹션에서 상속합니다.

::::example {src="/ko/demonstrator-results/inheritance/page/" label="결과"}
### 섹션의 section.json

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### 페이지의 page.json

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## 작동 방식

1. `section.json`은 섹션 디렉터리에 있습니다. 이 디렉터리와 하위 디렉터리의 모든 페이지에 적용됩니다.
2. 이 섹션은 본문 열을 좁히고(`container.max: 4`) 목차와 이전·다음 페이지 링크를 숨깁니다.
3. 페이지 이름이 붙은 `page.json`에서는 너비만 변경합니다. 목차와 이전·다음 페이지 링크는 섹션 설정에 따라 계속 숨겨집니다.

먼저 사이트의 `docara.json`을 적용하고 바깥쪽부터 안쪽으로 각 섹션의 `section.json`을 적용한 다음 페이지의 `page.json`을 적용합니다. 각 단계에서는 파일에 지정된 값만 바뀝니다.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `layout.container.max` | 본문 열 너비(1~8) |
| `reading.toc` | 페이지 목차 |
| `reading.previous_next` | 페이지 하단의 이전·다음 링크 |
| `reading.breadcrumbs` | 제목 위의 탐색 경로 |

## 관련 문서

- [세 단계의 설정](../composition-inheritance/)
- [사이트, 섹션, 페이지](/ko/settings/levels-and-inheritance/)
