---
description: "랜딩 페이지의 features, showcase, promo, columns, cta 블록으로 특징, 결과, 행동 유도, 열 배치를 구성하는 실행 예제입니다."
tags: [랜딩-페이지, landing, features, showcase, promo, columns, cta]
---

# 랜딩 페이지 블록

이 블록으로 제품 소개 페이지를 구성할 수 있습니다. 이 사이트의 [홈 페이지](/ko/)도 이 블록과 히어로, 접이식 질문으로 구성됩니다. `:::이름`과 `:::` 사이에 일반 Markdown을 작성하세요. 내용이 표시 방식을 결정하며 너비, 여백, 테마는 SIMAI Framework가 적용합니다.

| 블록 | 용도 |
| --- | --- |
| [`features`](#features-특징-카드) | 아이콘 또는 이미지와 제목, 짧은 설명이 있는 카드 2~6개 |
| [`showcase`](#showcase-결과-보여-주기) | 제목, 설명, 동작 링크, 결과를 보여 주는 큰 이미지 |
| [`promo`](#promo-마지막-행동-유도) | 하나의 동작으로 페이지를 마무리하는 블록 |
| [`columns`](../columns/) | 지정한 비율로 나란히 놓는 2~4개의 열 |
| [`cta`](#cta-동작-버튼) | 눈에 띄는 링크 버튼 하나 |

## 예제

:::example {label="특징 카드"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown.** 일반 텍스트로 페이지를 작성합니다.
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON.** 스키마로 설정을 검사합니다.
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML.** 완성된 사이트는 별도 서버 없이 열 수 있습니다.
:::
```
:::

## 마크업

- 들여쓰기 없이 `:::이름`으로 블록을 시작하고 `:::`로 닫습니다.
- 블록을 서로 중첩하거나 다른 Docara 블록 안에 넣지 마세요. `columns` 안에는 일반 Markdown을 작성할 수 있습니다.
- 링크와 이미지 주소는 `https://` 또는 사이트 내부 경로를 사용하세요.
- 규칙을 어기면 `MARKDOWN_FEATURES_ITEM_COUNT_INVALID`, `MARKDOWN_CTA_LINK_REQUIRED` 등 원인을 나타내는 오류 코드와 함께 빌드가 중단됩니다. 전체 코드와 해결 방법은 [페이지 오류](/ko/reference/errors/content/#features-logos-cta-showcase-promo-columns-surface)를 참조하세요.

[히어로 영역](../hero/)과 [접이식 블록](../../blocks/details/)에서 첫 화면과 접이식 질문을 설명합니다. 이 사이트의 구성은 [홈 페이지 구성](/ko/landing/)을 참조하세요.

### Features: 특징 카드

글머리 기호 목록을 카드 그리드로 바꿉니다. 항목은 2~6개이며 각각 단락 하나로 작성합니다. 첫 요소가 `:icon[...]` 또는 이미지이면 카드 텍스트 위에 표시됩니다. 항목 처음의 굵은 글씨는 카드 제목이 됩니다.

:::example {label="아이콘이 있는 카드"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **빠르게.** 빌드 결과로 제공되는 파일: HTML, CSS 및 JavaScript.
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **검색.** 독자의 브라우저에서 서버 없이 검색 인덱스가 작동합니다.
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **언어.** 언어별 폴더에 Markdown을 저장합니다.
:::
```
:::

처음에 놓이지 않은 아이콘은 본문 안에 표시됩니다. 아이콘 대신 이미지를 사용할 수도 있습니다. 예: `- ![](../../../assets/feature-layout.webp) **JSON.** 설명.` 카드의 이미지는 장식이므로 alt를 비워 둘 수 있습니다.

:::example {label="이미지가 있는 카드"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown.** 콘텐츠는 읽기 쉬운 원본 텍스트로 유지됩니다.
- ![](../../../assets/feature-layout.webp) **JSON.** 설정은 상속되며 스키마 검사를 거칩니다.
- ![](../../../assets/feature-build.webp) **PHP.** 빌드에 Node.js가 필요하지 않습니다.
:::
```
:::

### Showcase: 결과 보여 주기

결과를 크게 보여 주는 블록입니다. 2단계 제목, 한두 단락의 설명, 선택적 동작 링크, 마지막 줄의 이미지 한 장으로 구성합니다. 내용 전달에 필요한 이미지이므로 대체 텍스트(alt)는 필수입니다. 넓은 화면에서는 설명이 이미지 옆에, 좁은 화면에서는 위에 표시됩니다.

:::example {label="결과 표시"}
```markdown
:::showcase
## 게시 전에 결과를 확인하세요

Docara는 Markdown, JSON, 검증된 컴포넌트로 문서 인터페이스를 빌드합니다.

[빠른 시작 열기](/ko/start/quick-start/)

![밝은 테마와 어두운 테마에서 본 문서 페이지](../../../assets/showcase.webp)
:::
```
:::

### Promo: 마지막 행동 유도

페이지를 마무리하는 블록입니다. 2단계 제목, 한두 단락, 동작 링크 하나가 필요합니다. 마지막 줄에 이미지를 추가할 수 있습니다. 은은한 배경으로 구분하며 이 사이트의 홈에서는 마지막에 배치해 빠른 시작으로 연결합니다.

:::example {label="마지막 행동 유도"}
```markdown
:::promo
## 첫 사이트를 빌드하세요

빠른 시작에서 빈 디렉터리부터 브라우저에서 완성된 페이지를 여는 단계까지 따라갈 수 있습니다.

[빠른 시작으로 이동](/ko/start/quick-start/)
:::
```
:::

:::example {label="이미지가 있는 행동 유도"}
```markdown
:::promo
## 사이트와 문서를 위한 단일 원본

Markdown과 JSON을 검증된 정적 사이트로 변환합니다.

[구성 살펴보기](/ko/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns: 열

지정한 비율로 페이지의 2~4개 부분을 나란히 놓습니다. 자세한 내용은 [열과 너비](../columns/) 문서를 참조하세요.

### CTA: 동작 버튼

텍스트가 있는 링크 하나를 눈에 띄는 버튼으로 표시합니다. 블록 안에는 링크가 정확히 하나 필요합니다.

:::example {label="동작 버튼"}
```markdown
:::cta
[컴포넌트 카탈로그 열기](/ko/components/)
:::
```
:::

동작이 여러 개이면 단락에 [링크 버튼](/ko/components/inline/button/)을 넣거나 링크가 있는 showcase를 사용하세요.

## 접근성

- `features` 카드와 `columns` 열은 소스 순서를 따릅니다. 휴대전화에서는 작성한 순서대로 세로로 쌓입니다.
- `showcase` 이미지는 내용을 전달하므로 설명이 필수입니다. `features`, `promo` 이미지는 장식용이므로 `![](…)`처럼 설명을 비울 수 있습니다.
- `showcase`, `promo`, `cta`의 동작 링크는 일반 링크이며 Tab과 Enter 키로 사용할 수 있습니다. ‘빠른 시작으로 이동’처럼 동작을 명시하세요.
- 블록 제목(`showcase`, `promo`의 `##`, `columns`의 `###`)은 페이지의 제목 구조에 포함됩니다. 수준을 순서대로 사용하세요.

## 매개변수

<!-- docara:component-parameters:start -->

### `:::cta`

매개변수가 없습니다.

### `:::features`

매개변수가 없습니다.

### `:::promo`

매개변수가 없습니다.

### `:::showcase`

매개변수가 없습니다.

<!-- docara:component-parameters:end -->

## 관련 문서

- [히어로 영역](../hero/)
- [그리드](../grid/)와 [카드](../card/)로 원하는 카드 그리드를 구성하세요.
- [링크 버튼](../../inline/button/)
- [홈 페이지 구성](/ko/landing/)
