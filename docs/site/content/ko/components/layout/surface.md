---
description: "일반 Markdown을 본문 또는 영역 전체 너비의 배경으로 감싸고 색조, 장식 이미지, 음영을 조절합니다."
---

# 배경 영역

여러 단락, 카드 그리드, 프로젝트 컴포넌트 등 콘텐츠 묶음을 공통 배경으로 구분합니다. 본문 너비나 해당 영역 전체의 너비로 표시할 수 있으며 내부 텍스트를 주변 본문과 맞춰 정렬할 수 있습니다.

[히어로 영역](../hero/), `showcase`, `promo`는 자체적으로 이 배치를 제공하므로 배경 영역으로 감싸지 않습니다.

## 예제

:::example {label="전체 너비 배경 영역"}
```markdown
:::surface {width=full tone=muted padding=lg}
## 본문과 같은 간격

영역 안의 텍스트와 인접한 본문의 시작점이 맞춰집니다.
:::
```
:::

## 마크업

```markdown
:::surface {width=full tone=muted}
## 헤더

일반 Markdown: 문단, 목록, 카드 그리드.
:::
```

- 일반 Markdown과 중첩을 허용한 그리드, 카드, 단계, 삽입 가능으로 선언된 프로젝트 컴포넌트를 넣을 수 있습니다.
- 배경 영역 안에 다른 배경 영역을 넣거나 히어로, `showcase`, `promo`를 감싸면 빌드가 거부됩니다.
- ‘배경 영역 → 그리드 → 카드’ 순서의 중첩은 허용됩니다.

## 사용 예

### 너비

`width=content`는 본문 너비, `width=full`은 해당 영역 전체 너비를 사용합니다. 랜딩 페이지에서는 화면 가장자리까지, 문서에서는 사이드 메뉴와 목차를 침범하지 않고 본문 열 가장자리까지 확장합니다.

`content_width`는 내부 콘텐츠의 너비를 정합니다. `container`는 주변 본문에 맞추고 `full`은 배경 영역의 전체 너비를 사용합니다.

### 색조와 여백

`tone`으로 기본, 은은함, 강조, 대비 배경을 선택하며 `padding`으로 안쪽 여백을 지정합니다. `content_width=container`이면 상하 여백만 바뀌고 좌우는 본문 여백을 따릅니다.

:::example {label="본문 너비의 강조 영역"}
```markdown
:::surface {width=content tone=accent padding=md}
## 강조

강조 배경을 가진 본문 너비 영역.
:::
```
:::

### 장식용 배경

`background_image`에는 프로젝트의 `assets/` 폴더 이미지를 지정합니다. `background_fit`, `background_x`, `background_y`로 채움과 위치를 조정하고 `overlay`, `overlay_strength`로 밝거나 어두운 덮개를 넣어 텍스트의 대비를 확보합니다.

:::example {label="음영이 있는 배경 이미지"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## 제품으로서의 문서

텍스트는 장식 레이어 위에 유지됩니다.
:::
```
:::

### 프로젝트 컴포넌트 삽입

매니페스트에 `content.embeddable`이 선언된 프로젝트 컴포넌트는 배경 영역 안에 넣을 수 있습니다. 대화형 예제 안에서는 프로젝트 컴포넌트가 표시되지 않으므로 아래에 실제 영역과 마크업을 함께 보여 줍니다.

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"ko","title":"로컬 구성 도구","base_price":2500,"team_price":4500,"business_price":8000,"currency":"KRW"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"ko","title":"로컬 구성 도구","base_price":2500,"team_price":4500,"business_price":8000,"currency":"KRW"}
:::
:::::
``````

## 상태

### 빌드 시 검사

| 작성 오류 | 결과 |
| --- | --- |
| 배경 영역 중첩 또는 히어로, `showcase`, `promo`를 감싼 경우 | 중첩 거부 |
| 외부 배경 URL, `data:`, 프로젝트 밖의 경로 또는 심볼릭 링크 | 경로 거부 |
| `background_image` 없이 `background_x`, `background_y`, `background_fit` 지정 | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay` 없이 `overlay_strength` 지정 | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| 알 수 없는 매개변수, CSS 클래스 또는 스타일 | 매개변수 오류 |

## 접근성

- 배경 이미지는 장식입니다. 빈 대체 텍스트를 사용하고 스크린 리더에서 숨깁니다.
- 덮개는 포커스를 받거나 클릭을 가로채지 않습니다. 위에 있는 텍스트와 링크는 원래 순서대로 동작합니다.
- 밝은 테마와 어두운 테마 모두에서 텍스트를 읽을 수 있도록 덮개를 조절하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | `content`는 본문 너비, `full`은 전체 너비입니다. |
| `content_width` | `container`, `full` | `container` | 영역 안의 콘텐츠 너비입니다. 컨테이너에 맞추거나 영역 전체 너비를 사용할 수 있습니다. |
| `background_image` | 문자열 | — | 영역의 배경 이미지입니다. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | 배경 이미지가 영역을 채우는 방식입니다. |
| `background_x` | `left`, `center`, `right` | `center` | 배경의 가로 위치입니다. |
| `background_y` | `top`, `center`, `bottom` | `center` | 배경의 세로 위치입니다. |
| `overlay` | `none`, `light`, `dark` | `none` | 배경 위에 적용할 어둡거나 밝은 덮개입니다. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | 배경을 어둡게 또는 밝게 하는 강도입니다. |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | 영역의 안쪽 여백입니다. |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | 기본, 은은함, 강조, 대비 중에서 선택하는 배경 색조입니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [히어로 영역](../hero/)
- [그리드](../grid/)와 [카드](../card/)
- [랜딩 페이지 블록](../landing-blocks/)
- [단계](../../blocks/steps/)를 사용해 영역 안에 절차를 표시할 수 있습니다.
