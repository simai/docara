---
description: "로고, 이름, 부제, 파비콘, Docara 제작 표시, 기본색에서 만드는 사이트 팔레트, 밝은 테마와 어두운 테마, 흐림과 모서리 설정을 설명합니다."
tags: [로고, logo, favicon, 브랜드, 테마, 색상]
---

# 브랜드와 테마

브랜드는 로고, 표시 이름, 선택적 부제, 파비콘으로 구성됩니다. 프로젝트가 소유하는 파일이므로 Docara를 업데이트해도 보존됩니다. 머리글은 Smart 컴포넌트 `docara.brand`가 구성합니다. 설정에 HTML, 템플릿 경로, CSS 클래스를 넣을 필요가 없습니다. 테마는 사이트 색상과 밝은 모드·어두운 모드를 정의합니다.

## 브랜드 파일

이미지를 루트의 `assets` 디렉터리에 두세요.

```text
assets/
  logo.svg
  favicon.ico
```

선행 `/`, `..`, 역슬래시가 없는 상대 경로를 쓰세요. 파일 대신 심볼릭 링크를 사용할 수 없습니다. 작은 화면에서도 SVG가 비율에 맞게 표시되도록 `viewBox`를 지정하세요.

최대 2MiB인 SVG, PNG, JPG, WebP, ICO를 사용할 수 있습니다. 심볼릭 링크, 예약 또는 출력 디렉터리 경로, 기본 로고 없이 지정한 어두운 테마용 로고는 이전 결과를 비우기 전에 거부합니다. 파비콘은 SVG, PNG, ICO를 지원합니다.

## docara.json 설정

브랜드를 포함한 최소 사이트 설정 전체 예제입니다.

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "content_root": "content/ko",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ko",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title`은 제품 이름이자 홈 링크의 접근 가능한 이름입니다. 로고만 표시해도 필수입니다. `branding.logo` 하나를 두 테마에서 함께 사용할 수 있습니다. 어두운 배경용 별도 이미지가 있는 경우에만 `logo_dark`를 추가하세요.

`branding.mode`는 요소의 배치만 제어합니다.

| 값 | 표시 내용 | 적합한 용도 |
| --- | --- | --- |
| `compact` | 로고와 이름을 한 줄에 표시 | 문서 사이트의 권장 방식 |
| `full` | 로고, 이름, 선택적 부제 | 부제가 중요한 정보를 담을 때 |
| `logo` | 로고만 표시 | 쉽게 알아볼 수 있는 로고. 스크린 리더는 `title`을 읽음 |
| `text` | 로고 없이 이름과 선택적 부제 | 그래픽 로고가 없을 때 |

`logo` 모드는 머리글에 텍스트 이름 없이 로고만 표시합니다. `title`은 홈 링크의 접근 가능한 이름으로 남습니다. 로고는 `<img>`를 사용하므로 어두운 테마에 별도 파일이 필요하면 `logo_dark`로 지정하세요.

글자가 있는 가로형 로고는 휴대전화에서 검색, 언어 선택, 설정 버튼과 함께 넣기 어렵습니다. `logo` 모드에서는 정사각형 브랜드 마크처럼 글자 없는 아이콘을 `branding.logo_icon`에 지정하세요. 너비가 456px 미만이면 두 테마 모두에서 로고 대신 이 아이콘이 표시됩니다. 생략하면 로고가 줄어들어 버튼을 가리지 않습니다. 360px 미만에서는 다른 버튼이 들어갈 공간을 확보하기 위해 저장소 링크를 숨깁니다.

`branding.label`은 ‘문서’, ‘API’ 같은 짧은 둘째 줄입니다. `full`과 `text` 모드에서만 표시하므로 필요한 내용이 있을 때 추가하세요. `branding.size`는 `small`, `medium`, `large`이며 Framework 척도에 따라 브랜드 그룹 전체의 크기를 바꿉니다. 로고 높이는 24, 32, 40px이고 가로형 로고는 비율을 유지합니다. 긴 이름은 한 줄에서 말줄임표로 줄어 머리글 버튼의 배치를 지킵니다.

로고만 표시하는 예입니다.

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header`는 레이아웃 영역입니다. 기본 시스템 섹션 `docara.header`가 이 영역에서 Smart 컴포넌트 `docara.brand`를 호출합니다. 검증된 `branding` 객체가 전달되므로 작성자 JSON에 로고 HTML이나 템플릿 경로를 쓰지 않습니다.

## 언어 선택 버튼

다국어 사이트에서는 머리글에 언어 선택 버튼이 있고 휴대전화에서는 사이드 패널에 표시됩니다. `docara.json`의 `header.language.trigger`가 표시 방식을 결정합니다.

| 값 | 버튼 표시 내용 |
| --- | --- |
| `code` | 언어 아이콘, 현재 언어 코드, 화살표. 기본값 |
| `icon` | 언어 아이콘만 표시. 옆의 설정 버튼처럼 정사각형 |
| `name` | 언어 아이콘과 현재 언어의 원어 이름(예: ‘한국어’, ‘English’)을 링크 형태로 표시 |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

`code`와 `icon`은 너비가 고정되어 로드되는 동안 머리글이 밀리지 않습니다. `name`은 언어 이름에 맞는 너비를 사용합니다. 좁은 머리글에서는 `code`만 코드로 축약되며 `icon`과 `name`은 같은 내용이 유지됩니다.

## 섹션의 브랜드

`content/api/section.json`에서 해당 디렉터리와 하위 페이지의 부제를 바꿀 수 있습니다.

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "API Reference",
    "mode": "full"
  }
}
```

나머지 필드는 `docara.json`에서 상속합니다. 다른 구성을 처음부터 지정하려면 객체 맨 앞에 `"$reset": true`를 쓰고 필요한 필드를 모두 명시하세요. [상속과 초기화](/ko/settings/levels-and-inheritance/)를 참조하세요.

## Docara 제작 표시

왼쪽 메뉴가 있는 페이지에서는 메뉴 하단에 높이 14px의 Docara 로고와 짧은 제작 표시가 나타납니다. 문구는 페이지 언어를 따르며, 예를 들어 영어는 ‘Made with’입니다. 전체 줄이 현재 탭에서 <https://docara.io/>를 여는 링크입니다. 스크린 리더는 ‘Made with Docara’에 해당하는 전체 문구를 읽으며 도구 설명에도 같은 문구가 표시됩니다.

로고는 인라인 SVG입니다. 밝은 고리가 있는 회색 정사각형과 제작 표시 색상(`on-surface-variant`)의 글자로 구성되어 두 테마에 모두 어울립니다. 포인터를 올리면 글자의 대비가 높아지고 정사각형은 빨간색이 됩니다.

제작 표시는 메뉴 패널 아래에 고정되고 가는 선으로 구분됩니다. 긴 메뉴는 표시 위에서 스크롤됩니다. 좁은 화면의 탐색 패널에서는 문서 트리 뒤 마지막에 나타납니다. 왼쪽 메뉴가 없는 랜딩 페이지에는 표시하지 않습니다.

사이트 전체에서 제작 표시를 숨기려면 `docara.json`에 다음을 지정하세요.

```json
{
  "branding": {"credit": false}
}
```

제작 표시와 위쪽 구분선이 함께 사라집니다. `credit`의 기본값은 `true`입니다. 사이트 단계에서만 지정할 수 있으며 `section.json` 또는 `*.page.json`에 쓰면 `BRANDING_CREDIT_SITE_ONLY`로 빌드가 중단됩니다. 독자 설정 패널에서는 이 값을 바꿀 수 없습니다.

## 밝은 테마와 어두운 테마, 밀도, 흐림, 모서리

`settings`는 상속되며 `section.json`과 `<page>.page.json`에서 재정의할 수 있습니다. 허용된 값은 다음과 같습니다.

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme`는 첫 방문 때의 모드(`system`, `light`, `dark`)를 지정합니다. 이후 [독자 설정 패널](/ko/settings/reader-preferences/)에서 선택한 값이 우선합니다.
- `settings.density`는 `normal`(기본값) 또는 `compact`입니다. `compact`는 SIMAI Framework의 버튼, 입력란, 메뉴, 표, 여백을 한 단계 줄입니다. 데이터가 많은 페이지에 적합합니다. 페이지 루트의 Framework 속성 `data-sf-density="compact"`로 적용하므로 스크립트 없이도 동작합니다. 독자가 [설정 패널](/ko/settings/reader-preferences/)에서 변경할 수 있습니다.
- `settings.modal_blur`는 검색·설정 창 뒤의 배경 흐림을 `none`, `small`, `medium`, `large` 중에서 선택합니다. 기본값 `none`은 기본 배경 음영만 표시합니다.
- `settings.ui_radius`로 Framework의 공통 토큰 `--sf-radius--ui`를 조정합니다. `default`는 기본 `--sf-radius-1/3`, `medium`은 `--sf-radius-1/2`, `large`는 `--sf-radius-1`입니다. 이 토큰 하나를 바꾸면 각 컴포넌트가 자체 변수의 대체 값으로 사용합니다.

흐림과 모서리는 작성자만 설정할 수 있습니다. 스타일은 Framework가 생성하며 설정에 임의의 CSS를 넣을 수 없습니다.

## 기본색으로 사이트 색상 만들기

`docara.json`의 `theme`에 기본색을 지정하면 Docara가 나머지 색상을 생성합니다.

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

빌드할 때 색상을 SIMAI Framework 테마 생성기 `SF.ThemePalette`에 전달합니다. `sf-theme-generator`와 같은 계산입니다. 기본, 보조, 추가, 중립의 네 팔레트에 각각 16개 톤을 생성합니다. `--sf-<palette>-<tone>` 변수 64개와 반투명 변형 `--sf-<palette>-<tone>--alfa-<n>` 80개로 총 144개입니다. 오류, 경고, 성공, 정보 색상은 Framework의 고정 색상으로 유지합니다. `--sf-primary`, `--sf-surface`, `--sf-outline` 등의 의미 기반 색상은 팔레트에서 가져오므로 밝은 테마와 어두운 테마의 버튼, 링크, 배경, 테두리에 함께 적용됩니다. 프레임 안의 예제도 페이지의 다른 토큰과 함께 같은 색상을 받습니다.

- `color`는 대소문자를 구별하지 않는 `#rgb` 또는 `#rrggbb`입니다. `choices`가 없으면 필수입니다.
- 선택 필드 `hue`(0~360)와 `chroma`(0~150)는 `sf-theme-generator`의 미세 조정과 같은 색상각과 채도입니다. 지정하면 입력 색상에서 추정한 값보다 우선합니다. 생성기에서 선택한 색상을 저장할 때는 `value`를 `color`로 옮기고 `hue`, `chroma`도 함께 저장하세요.
- `theme`이 없으면 Framework 기본색을 사용합니다. 출력은 이 설정을 생략한 빌드와 바이트 단위로 같습니다.

생성기는 입력 색상의 색상각과 채도를 바탕으로 자체 규칙을 적용하므로 팔레트의 기본 톤과 입력값이 다를 수 있습니다. 예를 들어 `#0a7d4f`는 밝은 테마의 기본색(`--sf-primary-40`)으로 `#006d44`를 만듭니다.

컨테이너 채우기, 톤 버튼, 호버와 선택 배경은 반투명 변형을 사용하므로 선택한 색상을 따릅니다.

`theme`은 사이트 공통 설정이므로 `docara.json`에서만 지정합니다. `settings.theme`는 밝은 모드와 어두운 모드를 고르는 설정이고 `theme`은 실제 색상 팔레트입니다.

빌더는 `_docara/docara-theme.<sha256>.css` 파일 하나를 생성하고 각 페이지에서 최초 화면 스타일 다음에 연결합니다. `resolved-page-plans.json`의 `build.theme`에 경로와 검증 정보를 기록합니다. `docara verify-static`은 파일이 기록과 일치하고 지정된 톤과 반투명 변수만 포함하며 모든 페이지에서 연결되는지 확인합니다.

### 독자가 선택하는 색상

`theme.choices`를 지정하면 [독자 설정 패널](/ko/settings/reader-preferences/#색상)에 색상 설정이 나타납니다. 독자는 기본 사이트 색상이나 목록에서 대체 색상을 고를 수 있으며 다른 읽기 설정과 마찬가지로 선택이 저장됩니다.

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"ko": "숲", "en": "Forest"}},
      {"id": "brick", "color": "#c62828", "title": {"ko": "벽돌", "en": "Brick"}}
    ]
  }
}
```

- `id`는 영문 소문자로 시작하고 영문 소문자, 숫자, 하이픈을 사용합니다. `site`는 기본 사이트 색상용 예약 값입니다.
- `color`, `hue`, `chroma`는 기본색과 같은 규칙을 따릅니다.
- `title`은 메뉴에 표시할 최대 40자의 이름입니다. 문자열 또는 언어별 이름 객체를 사용합니다. 페이지 언어의 이름이 없으면 첫 번째 이름을 사용합니다.
- 선택지는 최소 1개, 최대 8개입니다.

`choices`를 지정하면 기본 `color`를 생략해 사이트 색상에 Framework 기본색을 사용할 수 있습니다. 빌더는 같은 생성기로 모든 선택지를 미리 만들고 같은 CSS 파일의 `:root[data-docara-color="<id>"]` 아래에 기록합니다. 최초 렌더링 전에 선택한 속성을 페이지 루트에 적용합니다. `choices`가 없으면 색상 메뉴를 표시하지 않습니다.

오류 코드

- `THEME_COLOR_INVALID` — `color`가 `#rgb`나 `#rrggbb` 형식이 아닙니다. 예: `"green"`, `"#0a7d4"`.
- `THEME_CHOICES_INVALID` — `choices`가 비어 있거나 8개보다 많거나 항목에 `id`, `color`, `title`이 없습니다. 중복 ID, 예약 값 `site`, 잘못된 ID 형식도 이 오류를 발생시킵니다.
- `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` — 값이 허용 범위를 벗어났습니다.
- `THEME_FRAMEWORK_UNSUPPORTED` — `simai-framework.lock.json`에 테마 생성기가 없는 릴리스가 고정되어 있습니다. `vendor/simai/docara/stubs/portable/simai-framework.lock.json`으로 잠금 파일을 교체하세요.
- `PORTABLE_INCREMENTAL_THEME_CHANGED` — 색상을 변경한 후 `build --page`로 한 페이지만 빌드하려고 했습니다. 다른 페이지는 이전 테마를 참조하므로 전체 사이트를 다시 빌드하세요.

## 검증

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

머리글, 파비콘, 밝은 테마와 어두운 테마를 확인한 뒤 `Ctrl+C`로 미리보기를 종료하세요. 리소스가 없거나 프로젝트 밖을 가리키면 기존 출력이 교체되기 전에 빌드가 중단되어야 합니다.

## 관련 문서

- [레이아웃 영역](/ko/settings/layout-and-regions/) — 머리글 영역 설정
- [독자 설정 패널](/ko/settings/reader-preferences/) — 독자가 테마를 선택하는 방법
- [branding, settings, theme 필드](/ko/reference/docara-json/)
