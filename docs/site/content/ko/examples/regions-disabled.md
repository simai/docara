---
description: "긴 글에서 메뉴와 목차를 숨겨 본문에 전체 너비를 사용하는 방법입니다."
---

# 양쪽 열이 없는 페이지

이용 약관, 정책, 계약서처럼 긴 문서에서는 양쪽 열이 읽기를 방해할 수 있습니다. 이 페이지는 메뉴와 목차를 숨기고 전체 너비를 본문에 사용합니다.

::::example {src="/ko/demonstrator-results/regions-disabled/" label="결과"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## 작동 방식

1. `"enabled": false`로 영역을 끕니다. Docara는 그 자리에 빈 공간을 남기지 않습니다.
2. `container.max`는 SIMAI Framework의 1~8 단계로 열 너비를 지정합니다. 예제의 값 7은 넓은 열입니다.
3. 사이트 이름, 검색, 설정이 들어 있는 머리글은 그대로 표시됩니다.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `sidebar.enabled` | 왼쪽 메뉴 |
| `outline.enabled` | 오른쪽 목차 |
| `container.max` | 본문 열 너비. 1은 가장 좁고 8은 화면 전체 너비 |

## 관련 문서

- [머리글, 메뉴, 목차](../regions-composed/)
- [공통 섹션 설정과 페이지별 예외](../inheritance/)
- [레이아웃 영역](/ko/settings/layout-and-regions/)
