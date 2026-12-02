---
description: "히어로의 배경 효과를 설정합니다. docara.json 카탈로그, 효과 선택, 테마, 일시 정지, 모션 감소, Content-Security-Policy 및 오류를 다룹니다."
tags: [애니메이션, 움직임, 효과, 시각-효과, effects, 배경]
---

# 배경 효과

배경 효과는 [히어로 영역](/ko/components/layout/hero/)의 텍스트 뒤에 별이 뜬 하늘, 그리드, 파도 등을 그리는 애니메이션입니다. 배경 이미지를 대체하므로 언어마다 그림을 다시 만들 필요가 없습니다. 위에 표시되는 텍스트는 일반 본문으로 유지되어 선택, 번역, 검색이 가능합니다.

효과는 SIMAI Framework가 SIMAI 효과 카탈로그에서 불러와 렌더링합니다. Docara는 히어로에 사용할 효과를 기록하고 빌드할 때 설정을 검사합니다.

## 효과 연결 방법

### 1. 카탈로그 연결

사이트 전체에서 사용할 카탈로그를 `docara.json`에 한 번 지정합니다

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue`는 카탈로그 주소입니다. 사이트의 효과가 예기치 않게 바뀌지 않도록 브랜치(`@main`) 대신 특정 커밋에 고정하세요. 이 사이트는 위 주소의 카탈로그를 사용합니다.

다음 두 필드는 선택 사항입니다

| 필드 | 설명 |
| --- | --- |
| `index` | 카탈로그 안의 효과 목록 경로입니다. 기본값은 `catalogue/index.json`입니다. |
| `index_sha256` | 효과 목록의 SHA-256 체크섬입니다. 지정하면 브라우저는 변경된 목록의 효과를 실행하지 않습니다. |

### 2. 효과 선택

[effects.simai.io](https://effects.simai.io/)에서 카탈로그의 모든 효과를 미리 보고 설정을 조정한 뒤 복사할 수 있습니다. Docara는 빌드할 때 카탈로그를 다운로드하지 않으므로 전체 목록은 해당 사이트에서 관리합니다.

효과 식별자를 확인하세요. `constellation-net`, `aurora-curtain`처럼 소문자 라틴 문자, 숫자, 하이픈으로 구성됩니다.

### 3. 히어로에 효과 지정

:::example {label="별자리"}
```markdown
:::hero {layout=centered effect=constellation-net}
# 읽기 쉬운 문서

효과는 텍스트 뒤에 표시되므로 읽기를 방해하지 않습니다.
:::
```
:::

이 사이트의 [홈 페이지](/ko/)에는 ‘클라드니 도형’(`chladni`) 효과와 넓은 여백 `padding=2xl`이 적용되어 있습니다. 효과는 모든 히어로 변형에서 사용할 수 있지만 배경 이미지와 함께 쓸 수는 없습니다. `effect` 또는 `media=background` 중 하나를 선택하세요.

## 매개변수

| 매개변수 | 값 |
| --- | --- |
| `effect` | 2~41자의 카탈로그 효과 식별자 또는 카탈로그 안의 `effect.json` 파일을 가리키는 `https` 주소입니다. |
| `effect_theme` | 효과 테마입니다. `auto`(기본값)는 페이지 테마를 따르며 `dark`, `light`로 고정할 수 있습니다. |
| `effect_settings` | 작은따옴표로 감싼 JSON 객체입니다. 예: `'{"speed": 80}'`. 지원하는 설정은 effects.simai.io에서 확인하세요. |
| `effect_data` | 사이트 폴더 기준으로 효과가 페이지에서 읽을 데이터를 담은 `.json` 경로입니다. 예: `data/registry-graph.json`. |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# 어두운 히어로

효과는 항상 어두운 테마로 표시되고, 텍스트는 밝아집니다.
:::
```

### 효과 테마

`effect_theme=auto`이면 독자가 페이지 테마를 바꿀 때 효과도 바뀝니다. `dark` 또는 `light`이면 효과의 테마가 고정되고 히어로의 텍스트 색도 맞춰집니다. 효과를 불러오는 동안에도 이 테마의 배경과 텍스트 색을 먼저 적용하므로 내용을 읽을 수 있습니다.

어두운 버전만 있는 효과를 밝은 페이지에 적용하는 경우처럼 필요한 테마가 없으면 효과 없이 히어로가 표시됩니다.

### 효과 데이터

일부 효과는 SIMAI Framework의 구성 요소 그래프처럼 사이트 데이터를 그립니다. 효과는 `id`가 효과 이름과 일치하는 페이지의 `<script type="application/json">`에서 데이터를 읽습니다. 사이트 폴더에 JSON 파일을 두고 `effect_data`에 경로를 지정하세요

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Framework 컴포넌트와 연결 관계

점은 컴포넌트를, 선은 해당 컴포넌트가 사용되는 곳을 나타냅니다.
:::
```

Docara는 사이트 폴더 내부 파일인지, 유효한 JSON인지 확인한 뒤 히어로 버튼 다음에 `<script type="application/json" id="registry-graph">`로 삽입합니다. 데이터 자체의 형식은 효과가 정의합니다. `effect.json` 주소로 효과를 지정하면 폴더 이름에서 효과 이름을 얻습니다. 파일 크기는 최대 1MiB이며 빌드할 때마다 다시 읽습니다.

## 다른 효과

다음은 이 사이트의 카탈로그에서 가져온 효과 세 가지입니다. 각 효과에는 밝은 테마와 어두운 테마가 있으며 페이지 테마를 전환하면 효과도 바뀝니다. 효과는 화면에 보일 때만 움직이며 숨겨진 탭에서는 그리지 않습니다.

:::example {label="광도파로"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# 광도파로

육각 격자 위로 빛의 펄스가 흐릅니다.
:::
```
:::

:::example {label="기호의 물결"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# 기호의 물결

기호로 만든 파도입니다. `charset` 설정으로 16진수 대신 이진 기호를 사용합니다.
:::
```
:::

:::example {label="등고선"}
```markdown
:::hero {layout=compact effect=contour-map}
# 등고선

지형도의 등고선처럼 높이를 표시합니다.
:::
```
:::

카탈로그의 모든 효과와 설정은 [effects.simai.io](https://effects.simai.io/)에서 확인하세요.

## 첫 화면을 채우는 장면

`layout=stage`는 텍스트 아래 효과를 대화형 장면으로 표시합니다. 높이는 뷰포트의 82%이며 최소 576px, 최대 832px입니다. 장면 자체가 효과이므로 `effect`가 없으면 빌드가 중단되며 이미지를 넣을 수 없습니다.

:::example {label="첫 화면을 채우는 장면"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# 읽기 쉬운 문서
토큰부터 Smart 컴포넌트까지 CDN으로 연결하세요. npm이나 별도 빌드가 필요 없습니다.

[5분 만에 시작하기](/ko/start/quick-start/)
:::
```
:::

효과가 있는 일반 히어로와 장면 모드에는 다음과 같은 차이가 있습니다

- **사용자 입력에 반응합니다.** 포인터 이동, 클릭, 길게 누르기, Ctrl과 함께 스크롤, 터치가 효과에 전달됩니다. 텍스트가 입력을 가로막지 않으며 링크와 버튼만 클릭됩니다.
- **장면 위에서 본문을 읽을 수 있습니다.** 텍스트 쪽에 배경색과 맞는 음영을 씌웁니다. 넓은 화면에서는 왼쪽(오른쪽에서 왼쪽으로 쓰는 언어는 오른쪽), 휴대전화에서는 위쪽에 적용합니다.
- **휴대전화에서도 장면이 보입니다.** 텍스트는 위쪽의 음영 영역에 배치됩니다.
- **제목이 더 큽니다.** SIMAI Framework의 디스플레이 크기 단계 중 넓은 화면에서는 11, 휴대전화에서는 9를 사용합니다.
- **키보드로 장면을 건너뛸 수 있습니다.** 첫 Tab 입력으로 ‘장면 건너뛰기’ 링크가 나타나며 히어로 다음 블록으로 이동합니다. 레이블은 `lang.json`의 `effects.skip`에서 가져옵니다.

장면의 테마는 `effect_theme`으로 지정합니다. 예를 들어 `dark`이면 페이지 테마와 관계없이 야간 장면이 유지됩니다. 언어와 글 방향은 페이지를 따릅니다. 일시 정지, 모션 감소에 따른 정지 화면, 화면 밖 일시 정지는 다른 효과와 같습니다.

## 일시 정지와 모션 감소

효과가 움직이는 동안 히어로 오른쪽 아래(오른쪽에서 왼쪽으로 쓰는 언어는 왼쪽 아래)에 배경 애니메이션 정지 버튼이 나타납니다. 휴대전화에서도 텍스트나 이미지를 가리지 않습니다. 다시 누르면 재생합니다. 선택은 브라우저에 저장되어 사이트 전체에 적용됩니다.

버튼은 히어로 하단 여백 안에 배치됩니다. `padding=2xl`에서는 높이가 바뀌지 않습니다. `lg`, `xl`에서는 효과 사용 시 하단 여백이 좁은 화면에서 52px, 960px 이상에서 56px가 됩니다.

독자의 시스템에서 모션 감소를 사용하면 효과는 정지 화면 하나만 표시하고 버튼은 나타나지 않습니다.

버튼 레이블은 `lang.json`의 `effects.pause`와 `effects.play`에서 가져옵니다. 러시아어와 영어 레이블은 내장되어 있습니다. 다른 언어는 [lang.json 인터페이스 문자열](/ko/reference/lang-json/) 문서에 따라 지정하세요.

## 좁은 화면

화면 너비가 704px 미만이면 히어로를 한 열로 배치하고 텍스트가 전체 너비를 사용합니다. 효과가 제목, 본문, 버튼과 겹치므로 이때는 효과를 일시 정지하고 숨깁니다. 효과가 로드되기 전의 배경을 유지하며 정지 버튼도 없습니다. 704px보다 넓어지면 효과가 다시 표시됩니다.

## 효과가 표시되지 않는 경우

효과를 사용해도 사이트는 정적입니다. 독자의 브라우저가 카탈로그에서 효과를 불러옵니다. 다음 경우에는 효과 없이 히어로가 표시됩니다

- 오프라인 상태 등으로 브라우저가 카탈로그 파일을 가져올 수 없습니다
- 효과 파일이 카탈로그 목록의 체크섬과 일치하지 않습니다
- 필요한 테마용 효과가 없습니다
- 효과를 지원하기 전의 SIMAI Framework 버전(`ui-08c07b3e938a` 이전)으로 빌드했습니다. Docara에는 호환되는 버전이 포함되어 있습니다.

브라우저 개발자 도구에서 히어로 섹션을 확인하세요. `data-sf-effect-state`가 `refused` 또는 `failed`이면 `data-sf-effect-reason`에 `fetch-failed`, `integrity` 등의 원인이 기록됩니다.

## Content-Security-Policy

Docara는 Content-Security-Policy 헤더를 설정하지 않습니다. 호스팅 환경에서 이를 추가한다면 효과에 필요한 다음 항목을 허용하세요

| 지시문 | 허용할 항목 | 용도 |
| --- | --- | --- |
| `connect-src` | 카탈로그 주소. 예: `https://cdn.jsdelivr.net` | Framework가 효과 목록과 파일을 내려받아 체크섬을 검사합니다 |
| `script-src` | `blob:` | 검증된 효과 파일을 다시 내려받지 않고 브라우저 메모리에서 실행합니다 |
| `script-src` | 페이지에 포함된 스크립트(`'unsafe-inline'` 또는 스크립트 해시) | 짧은 `<script data-docara-effects>` 스크립트가 Framework에 카탈로그 주소를 전달합니다 |

필요한 권한이 없으면 브라우저가 효과를 차단하며 히어로는 효과 없이 표시됩니다.

## 빌드 오류

효과를 잘못 지정하면 빌드가 중단됩니다. 각 오류의 원인과 해결 방법은 [페이지 오류](/ko/reference/errors/content/)와 [사이트 설정 오류](/ko/reference/errors/site/)를 참조하세요.

| 코드 | 발생 조건 |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect`가 효과 식별자도 `effect.json`의 주소도 아닙니다. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect` 없이 `effect_theme`, `effect_settings` 또는 `effect_data`를 지정했습니다. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings`가 JSON 객체가 아닙니다. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | 사이트 폴더에 `effect_data`가 가리키는 파일이 없습니다. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | `effect_data`의 파일이 유효한 JSON이 아니거나 1MiB보다 큽니다. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data`가 사이트 폴더 안의 `.json` 경로가 아니거나 링크이거나 `..`로 폴더 밖을 가리킵니다. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | 하나의 히어로에 효과와 배경 이미지를 함께 지정했습니다. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | `effect_theme` 값이 `auto`, `dark`, `light` 중 하나가 아닙니다. |
| `EFFECTS_CATALOGUE_REQUIRED` | 페이지가 효과를 사용하지만 `docara.json`에 `effects.catalogue`가 없습니다. |
| `EFFECTS_OUTSIDE_CATALOGUE` | 효과 주소가 연결된 카탈로그 밖을 가리킵니다. Docara는 해당 카탈로그의 효과만 허용합니다. |
| `EFFECTS_CATALOGUE_INVALID` | 카탈로그 주소가 `https://`가 아니거나 `/`로 끝나지 않거나 허용되지 않는 문자가 포함되어 있습니다. |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index`가 `.json` 경로가 아니거나 `index_sha256`가 64자리 16진수 값이 아닙니다. |
