---
description: "창 전체에 걸쳐 제목, 설명, 동작 링크, 이미지 또는 배경 효과를 표시하는 랜딩 페이지의 첫 화면입니다."
---

# 히어로 영역

히어로는 페이지나 제품의 가치를 간략히 설명하고 다음 행동을 제안하는 랜딩 페이지의 첫 영역입니다. 본문 중간에 반복하지 마세요. 자체적으로 창 너비와 배경을 지정하므로 [배경 영역](../surface/)으로 감쌀 필요가 없습니다.

## 예제

:::example {label="히어로 영역"}
```markdown
:::hero
# 쉽게 쓰고 읽는 문서

Docara는 Markdown과 검증된 JSON 설정을 빠른 정적 사이트로 변환합니다.

[빠른 시작 열기](../../../start/)

![문서 페이지와 해당 컴포넌트](../../../assets/hero-split.webp)
:::
```
:::

## 마크업

```markdown
:::hero
# 짧은 제목

한두-문장으로 소개하는 페이지의 가치.

[주요 동작](/ko/start/)

![이미지 설명](/assets/hero.webp)
:::
```

- `#` 제목 하나로 시작한 뒤 단락을 하나 또는 두 개 작성합니다.
- 이어서 동작 링크 최대 두 개와 이미지 한 장을 이 순서로 배치합니다.
- 다른 Docara 블록이나 Smart 컴포넌트는 안에 넣을 수 없습니다. 히어로가 자체 너비와 배경을 관리하므로 배경 영역으로 감싸면 빌드가 거부됩니다.

배경 이미지와 효과가 없으면 반투명 강조색이 있는 옅은 배경을 표시하고 밝은 테마와 어두운 테마를 자동으로 따릅니다.

## 사용 예

### 배치

`layout=split`은 넓은 화면에서 텍스트와 이미지를 두 열로 배치하고, `centered`는 전체를 가운데 정렬하며, `compact`는 이미지 없는 짧은 소개를 표시합니다.

:::example {label="가운데 정렬과 간결한 레이아웃"}
```markdown
:::hero {layout=centered}
# 빈 디렉터리에서 시작하세요

명령 하나로 검증 가능한 사이트 구조를 만듭니다.

[빠른 시작 열기](../../../start/)
:::

:::hero {layout=compact}
# 간단한 소개

간결한 레이아웃은 이미지가 없는 내부 페이지에 적합합니다.
:::
```
:::

### 이미지 위치

`side=left`이면 넓은 화면에서 이미지나 효과를 텍스트 왼쪽에 놓습니다. 기본 위치는 오른쪽이며 `layout=split`에서만 적용됩니다. 마크업에서는 텍스트가 먼저이므로 스크린 리더가 텍스트부터 읽고 휴대전화에서는 이미지가 그 아래에 옵니다.

### 높이

`padding`은 위아래 여백을 정합니다. `compact`의 기본값은 `lg`, 나머지는 `xl`입니다.

| 값 | 위아래 여백 |
| --- | --- |
| `lg` | SIMAI Framework 3단계: 좁은 화면에서 16px, 960px 이상에서 24px |
| `xl` | SIMAI Framework 4단계: 좁은 화면에서 24px, 960px 이상에서 32px |
| `2xl` | 400px 이하 화면에서 48px이며 화면이 넓어질수록 부드럽게 늘어 1470px 이상에서는 112px가 됩니다 |

`2xl`은 별도 CSS 없이 넉넉한 랜딩 히어로를 만듭니다. 효과의 정지 버튼도 `2xl` 하단 여백에 들어가므로 블록 높이가 늘어나지 않습니다.

:::example {label="높은 히어로"}
```markdown
:::hero {layout=centered padding=2xl}
# 읽기 쉬운 문서

랜딩 페이지의 높은 히어로: 창이 넓어질수록 여백이 커집니다.

[빠른 시작 열기](../../../start/)
:::
```
:::

### 이미지

`media`로 이미지의 역할을 지정합니다

| 값 | 의미 |
| --- | --- |
| `auto` | 이미지는 선택 사항이며 있으면 텍스트 옆에 놓습니다 |
| `side` | 설명이 있는 콘텐츠 이미지 한 장을 텍스트 옆에 놓습니다. `layout=split`에서만 사용할 수 있습니다 |
| `background` | 빈 설명 `![](…)`으로 장식용 배경 이미지 한 장을 지정합니다. |
| `none` | 이미지 없음 |

배경 이미지는 블록 끝의 Markdown 이미지에서 가져옵니다. 파일은 프로젝트의 `assets/` 안에 두세요. 외부 주소나 프로젝트 밖 경로는 빌드가 거부합니다. `background_fit`, `background_x`, `background_y`, `overlay`, `overlay_strength`로 채움, 위치, 덮개 색과 강도를 지정하며 `media=background`에서만 적용됩니다.

:::example {label="텍스트 옆의 이미지"}
```markdown
:::hero {layout=split media=side}
# 명령 하나로 빌드하는 문서

왼쪽에는 텍스트, 오른쪽에는 내용을 설명하는 이미지가 있습니다. 정보 전달을 위한 이미지에는 대체 텍스트를 제공합니다.

[빠른 시작](/ko/start/quick-start/)

![사이드 메뉴와 목차가 있는 문서 페이지](/assets/hero-side.webp)
:::
```
:::

:::example {label="배경 이미지"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# 간편한 문서 작성

음영 위에서도 텍스트를 읽을 수 있습니다.

![](/assets/hero-backdrop.webp)
:::
```
:::

### 배경 효과

히어로는 배경 이미지 대신 SIMAI 효과 카탈로그의 애니메이션을 표시할 수 있습니다. 사이트의 `docara.json`에 카탈로그를 한 번 연결하고 `effect`로 효과를 고르세요. `media=background`와 함께 사용할 수 없습니다.

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# 읽기 쉬운 문서

효과는 텍스트 뒤에 표시되므로 읽기를 방해하지 않습니다.
:::
```

이미지 없이 `layout=split`을 명시하면 텍스트 뒤가 아니라 히어로의 두 번째 열에 효과를 표시합니다. 본문은 일반 배경에 표시되며 좁은 화면에서는 효과가 본문 아래로 갑니다. `layout`을 생략하고 `media=none`만 지정하면 이전처럼 블록 전체에 효과가 표시됩니다.

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# 파일로 만드는 문서

Markdown과 검증 가능한 설정으로 사이트를 자동 빌드합니다.

[시작하기](/ko/start/)
:::
```

카탈로그 연결, 효과 선택, 호스팅의 Content-Security-Policy 설정은 [배경 효과](../effects/) 문서를 참조하세요.

## 상태

### 일시 정지와 모션 감소

효과가 움직일 때 하단 여백에 일시 정지 버튼이 표시됩니다. 시스템에서 모션 감소가 켜져 있으면 정지 화면을 표시합니다.

## 접근성

- 히어로 제목은 페이지의 유일한 기본 제목 `<h1>`입니다.
- 동작 링크는 Tab과 Enter로 조작하는 일반 링크입니다. ‘빠른 시작 열기’처럼 행동을 구체적으로 적으세요.
- 콘텐츠 이미지(`side`)에는 대체 텍스트가 필요하며 비우면 빌드가 중단됩니다. 장식용 배경 이미지는 설명을 비워 둡니다.
- `overlay`는 텍스트가 배경과 구별되도록 대비를 확보합니다. 밝은 테마와 어두운 테마에서 모두 확인하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | `split`은 텍스트와 이미지를 나란히, `centered`는 가운데에, `compact`는 낮은 높이로 배치합니다. 이전 이름인 `variant`도 허용되지만 경고가 표시됩니다. |
| `padding` | `lg`, `xl`, `2xl` | — | 안쪽 위아래 여백입니다. |
| `media` | `auto`, `side`, `background`, `none` | `auto` | `auto`는 배치에 따르고 `side`는 텍스트 옆, `background`는 배경, `none`은 이미지 없음입니다. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | 배경 이미지가 블록을 채우는 방식입니다. |
| `background_x` | `left`, `center`, `right` | `center` | 배경 이미지의 가로 위치입니다. |
| `background_y` | `top`, `center`, `bottom` | `center` | 배경 이미지의 세로 위치입니다. |
| `overlay` | `light`, `dark` | `dark` | 텍스트가 잘 보이도록 배경 위에 어둡거나 밝은 덮개를 표시합니다. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | 배경을 어둡게 또는 밝게 하는 강도입니다. |
| `effect` | 문자열 | — | SIMAI Framework 배경 효과의 이름입니다. |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | 효과의 테마입니다. 페이지 테마를 따르거나 항상 어둡게 또는 밝게 지정합니다. |
| `effect_settings` | 문자열 | — | 효과의 JSON 설정입니다. |
| `effect_data` | 문자열 | — | 사이트 폴더 기준으로 효과 데이터 JSON 파일을 가리키는 경로입니다. |
| `side` | `left`, `right` | `right` | 넓은 화면의 `layout=split`에서 이미지 또는 효과 장면을 배치할 쪽입니다. 마크업에서는 텍스트가 먼저이고 휴대전화에서는 이미지가 그 아래에 놓입니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [배경 효과](../effects/)
- [랜딩 페이지 블록](../landing-blocks/)
- [배경 영역](../surface/)
- 일반 문서 안에 공지를 넣으려면 [알림](../../blocks/alert/)을 사용하세요.
