---
description: "landing 유형, 첫 화면, 기능 카드, 행동 버튼으로 문서 메뉴 없이 제품 랜딩 페이지를 만듭니다."
---

# 제품 랜딩 페이지

제품 홈페이지에는 문서 메뉴나 목차 대신 넓은 첫 화면, 장점을 소개하는 카드, 행동 버튼이 있습니다. 일반 문서와 마찬가지로 Markdown을 작성하고 Docara로 빌드합니다.

::::example {src="/ko/demonstrator-results/preset-landing/" label="결과"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## 작동 방식

1. `"preset": "landing"`은 메뉴와 목차를 없애고 페이지 전체 너비를 사용합니다.
2. `:::hero`는 제목, 짧은 설명, 기본 버튼으로 첫 화면을 구성합니다.
3. `:::features`는 목록을 카드로, `:::cta`는 링크를 버튼으로 표시합니다.
4. 랜딩 페이지에서는 검색이 필요하지 않아 꺼 두었습니다.

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `preset` | 페이지 유형(`landing` 또는 `docs`) |
| `layout.container.max` | 콘텐츠 너비(1~8) |
| `search.enabled` | 머리글의 검색 |
| `search.indexed` | 검색 결과에 페이지 포함 여부 |

## 관련 문서

- [첫 화면](/ko/components/layout/hero/)
- [랜딩 페이지 블록](/ko/components/layout/landing-blocks/)
- [문서 페이지](../preset-docs/)
