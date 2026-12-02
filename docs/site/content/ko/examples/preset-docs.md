---
description: "page.json 한 줄로 메뉴와 목차를 갖춘 기본 Docara 문서 페이지를 구성합니다."
---

# 문서 페이지

`docs` 유형은 머리글, 왼쪽 메뉴, 오른쪽 목차가 있는 일반 문서 페이지입니다. 다른 유형을 지정하지 않으면 사이트의 모든 페이지에 적용됩니다.

::::example {src="/ko/demonstrator-results/preset-docs/" label="결과"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## 작동 방식

1. `"preset": "docs"`는 표시할 영역과 배치를 포함해 페이지 유형 전체를 선택합니다.
2. `docs`는 기본값이므로 생략할 수 있습니다. 예제에서는 유형을 어디서 선택하는지 보여 주기 위해 명시했습니다.
3. 나머지 본문은 일반 Markdown입니다.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `preset` | 페이지 유형. `docs`는 문서, `landing`은 랜딩 페이지 |

## 관련 문서

- [제품 랜딩 페이지](../preset-landing/)
- [머리글, 메뉴, 목차](../regions-composed/)
