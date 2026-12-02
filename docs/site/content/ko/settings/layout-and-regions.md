---
description: "docs와 landing 페이지 유형, 너비와 여백, 스크롤 막대, header, sidebar, main, outline, footer의 다섯 레이아웃 영역을 설명합니다."
tags: [레이아웃, layout, 영역, preset, 랜딩, 너비]
---

# 레이아웃 영역

레이아웃은 페이지 유형, 그리드 너비, 스크롤 막대, 페이지를 구성하는 영역을 정의합니다. JSON 데이터로 지정하고 렌더링 전에 스키마로 검증합니다.

## 두 가지 페이지 유형

같은 콘텐츠 형식에서 두 가지 페이지 유형(`preset`)을 사용할 수 있습니다.

| 유형 | 사용 시점 | 독자에게 보이는 요소 |
| --- | --- | --- |
| `docs` | 안내서, 참조 문서, 지식 기반 | 메뉴, 탐색 경로, 페이지 목차, 인접 페이지로 이동하는 링크 |
| `landing` | 제품 홍보 홈페이지나 특정 목적의 진입 페이지 | 문서 탐색 메뉴 없는 콘텐츠 |

두 유형은 같은 Markdown, JSON, Framework 잠금 파일, 보안 규칙을 사용합니다. `docara.json`, `section.json`, `<page>.page.json`의 `preset` 필드로 지정합니다.

## 문서 페이지 구성 예제

`content/guides/install.md`와 같은 위치에 `content/guides/install.page.json`을 만드세요.

```json
{
  "schema": "docara.page.v1",
  "title": "설치",
  "description": "프로젝트를 처음부터 설치하는 방법입니다.",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

사이트를 빌드한 후 메뉴에 페이지가 있고 해당 메뉴 경로가 펼쳐져 있는지 확인하세요. 탐색 경로는 섹션 개요로 연결되고 페이지 목차에는 H2와 H3가 표시되어야 합니다.

## 랜딩 페이지 구성 예제

`content/landing.md`와 같은 위치에 페이지 설정 파일을 만드세요.

```json
{
  "schema": "docara.page.v1",
  "title": "랜딩 페이지",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

본문은 Markdown으로 작성하고 랜딩 블록으로 배치를 구성합니다.

- [hero](/ko/components/layout/hero/)는 전체 너비의 첫 화면을 만듭니다.
- [grid](/ko/components/layout/grid/)와 [card](/ko/components/layout/card/)로 별도 컴포넌트 없이 기능 카드를 한 줄에 배치합니다.
- [figure](/ko/components/images-and-files/figure/) 또는 [media](/ko/components/images-and-files/media/)로 제품 스크린샷을 표시합니다.
- [logos](/ko/components/images-and-files/logos/)로 참여 단체나 고객사를 표시합니다.
- 제목 없는 [alert](/ko/components/blocks/alert/)와 [button](/ko/components/inline/button/)으로 페이지 끝에 다음 동작을 안내합니다.

일반 제목, 텍스트, 코드는 내부 컨테이너에 남습니다. 전체 너비로 등록된 블록만 landing 영역을 가득 채웁니다. 작성자가 음수 여백, CSS 클래스, 미디어 크기를 직접 추가할 필요가 없습니다.

장점 소개, 결과 시연, 행동 유도 블록은 [랜딩 페이지 블록](/ko/components/layout/landing-blocks/)을 참조하세요. [이 문서의 홈페이지 열기](/ko/)

## 두 예제 확인

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

HTTP로 `/guides/install/`과 `/landing/`을 확인하고 `Ctrl+C`를 누르세요.

## 너비, 여백, 스크롤 막대

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key`는 등록된 레이아웃을 선택합니다. 현재 `docara.docs`가 있습니다. 설정에서 템플릿, 파일, 클래스 경로를 지정할 수 없습니다.
- `layout.container.max`는 `1..8`의 정수입니다. Docara가 이를 SIMAI Framework의 `max-container-N` 클래스로 바꾸며 실제 너비는 Framework 토큰이 결정합니다. 보통 `7`이 적합합니다. 낮추면 전체 그리드가 좁아지고 높이면 넓어집니다. 머리글, 문서 그리드, 바닥글, 전체 너비 랜딩 블록의 내부 콘텐츠는 같은 그리드에 맞춰집니다.
- `layout.content.gap`은 SIMAI Framework의 `gap-0..gap-8` 단계로 인접 본문 블록의 간격을 지정합니다. 일반 문서는 `0`을 사용하세요. 기본 블록 흐름에서는 제목, 문단, 목록 등의 수직 여백이 표준 CSS 규칙에 따라 상쇄되어 자연스러운 간격을 유지합니다. `1..8`은 랜딩 페이지처럼 블록을 간격이 있는 수직 스택으로 배열할 때 사용합니다.
- `layout.scrollbar.preset`은 왼쪽 메뉴와 페이지 목차의 스크롤 막대를 제어합니다.

왼쪽 탐색 트리와 목차는 고정 버전 SIMAI Framework의 `sf-scrollbar`를 사용합니다.

| 모드 | 동작 |
| --- | --- |
| `overlay` | 기본값. 가는 막대가 그리드 공간을 차지하지 않고 스크롤 시 나타납니다. 포인터를 올리면 넓어지고 잠시 후 사라집니다. |
| `persistent` | 같은 간소한 막대가 계속 표시됩니다. |
| `standard` | 브라우저 및 운영체제의 표준 스크롤 막대를 사용합니다. |
| `hidden` | 막대는 보이지 않지만 콘텐츠는 계속 스크롤할 수 있습니다. |

`layout.scrollbar`를 생략하면 `overlay`를 사용합니다. 섹션에서 상속하거나 특정 페이지에서 재정의할 수 있습니다. 색상, 너비, 호버, 드래그, 숨김 타이머, 키보드 스크롤, `ltr/rtl` 방향은 Framework가 처리하며 프로젝트 CSS에서 덮어쓰지 않습니다.

색상 모드, 흐림, 모서리는 [브랜드와 테마](/ko/settings/branding-and-theme/)를 참조하세요.

## 다섯 가지 영역

`docara.docs` 레이아웃에는 다섯 영역이 있습니다.

| 영역 | 기본 내용 | 필수 |
| --- | --- | :---: |
| `header` | 브랜드와 홈페이지 링크 | — |
| `sidebar` | 다단계 메뉴 | — |
| `main` | 현재 페이지의 Markdown | ✓ |
| `outline` | 페이지 목차. H2~H6 제목으로 연결되는 링크 | — |
| `footer` | 비어 있음 | — |

`sidebar`와 `outline`은 의미 요소 `aside`로 출력합니다. `outline`은 오른쪽 영역의 고정된 기술 이름이며 화면에는 ‘페이지 목차’로 표시됩니다. `aside`라는 별도 영역은 없습니다.

## 영역 켜기와 끄기

개별 페이지에서 왼쪽 메뉴와 오른쪽 목차를 끄려면 페이지 설정에 다음 내용을 추가하세요.

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

머리글과 본문은 남고 두 `aside`와 모바일 메뉴 버튼은 HTML에서 제외됩니다. [실제 예제와 소스 열기](/ko/examples/regions-disabled/)

이 설정은 다음 파일에서 지정할 수 있습니다.

- `docara.json` — 사이트 전체
- `section.json` — 섹션과 그 아래 모든 페이지
- `<page>.page.json` — 같은 위치의 Markdown 페이지 하나

더 가까운 단계에서는 명시한 영역만 변경합니다.

[개발자용 예제](/ko/development/examples/)에서 활성화된 영역, 셸 구성, 상속, 두 페이지 유형, Smart 컴포넌트를 비교해 보세요. 모든 예제는 실제 사이트와 같은 생성기로 빌드합니다.

## 영역을 구성하는 요소

고급 구성은 SIMAI 상용 패키지와 같은 순서를 사용합니다.

```text
Page -> Region -> Section -> Block -> Smart
```

예를 들어 기본 왼쪽 탐색은 다음과 같이 기술합니다.

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

기본 섹션에는 고정된 인스턴스 ID와 등록된 섹션 참조만 있습니다. 슬롯, `shell.smart` 블록, Smart 컴포넌트, `maximum_depth`, 데이터 바인딩은 `resources/sections/docara.navigation.json`의 정의에 있으므로 페이지마다 복사하지 않습니다.

| 영역 | 섹션 | Smart 컴포넌트 | 데이터 |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

섹션은 영역을 채우기 위해 등록된 구성 방법입니다. Smart 컴포넌트는 매니페스트, 매개변수, 뷰, 템플릿, 리소스, 준비 상태를 갖춘 독립적인 인터페이스 요소입니다. 따라서 머리글 섹션의 이름은 `docara.header`, 브랜드 컴포넌트는 `docara.brand`입니다. 목차 섹션은 `docara.outline`, 목차 컴포넌트는 `docara.toc`입니다.

기본 섹션에 다른 조합을 지정하면 빌드에서 거부합니다.

## 영역 직접 구성하기

등록된 `docara.shell` 섹션은 고정 블록 ID와 검증된 SIMAI Framework 유틸리티를 사용하며 다음 두 호출을 지원합니다.

- `shell.element` — 텍스트와, 요소가 `a`일 경우 로컬 `href`를 가진 안전한 의미 요소 하나
- `shell.smart` — 해당 매니페스트로 검증된 매개변수를 사용하는 등록된 Smart 컴포넌트. 셸 데이터를 읽는다면 형식이 지정된 `BindingRegistry`에서 영역의 기능과 호환되는 `bind`를 선택합니다.

최소 바닥글 예제입니다.

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                  "text": "Docara로 문서를 코드처럼 관리하세요.",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

Docara가 영역 내부 요소와 열 가장자리 사이의 여백을 적용합니다. 왼쪽 텍스트는 메뉴 항목과, 오른쪽 텍스트는 목차와 시작 위치가 일치하며 열 경계선에 겹치지 않습니다. 바닥글은 구분선과 위아래 여백이 있습니다. 유틸리티는 영역 안의 요소 배치에만 필요합니다.

작성자는 HTML 문자열 대신 허용된 태그, 텍스트, 로컬 링크, 정확한 Framework 리소스 목록에 있는 유틸리티를 선택합니다. PHP, Blade, 원시 HTML, 이벤트 처리기, JavaScript URL, style/class 문자열, 콜백, 템플릿 경로는 지정할 수 없습니다.

허용된 유틸리티는 `resources/framework/view-utilities.json`에 있습니다. 페이지 배경에는 `bg-surface-page`, 아래쪽 테두리에는 `border-bottom-1 border-bottom-solid` 등을 사용합니다. Framework에서 제거된 이전 이름 `surface-0`, `bg-surface-0`, `border-bottom`은 Docara가 호환을 위해 받아 해당 Framework 클래스로 변환합니다. 변환은 페이지 계획의 `deprecated_utilities`에 기록합니다. 새 파일에는 현재 Framework 이름을 사용하세요.

탐색에는 `header`, `tree`, `compact`의 세 뷰가 등록되어 있습니다. 모두 같은 `docara.navigation`에 속하며 같은 Gateway를 거칩니다. 호환 섹션 안의 블록 예제입니다.

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

`items`, `label`, `expand_label`, `collapse_label`, `contains_current_label` 필드는 바인딩에서 관리하므로 수동으로 지정하지 않습니다.

실행 예제와 소스

- [브랜드가 있는 머리글](/ko/examples/region-header/)
- [블록을 추가한 사이드바](/ko/examples/region-sidebar/)
- [목차와 알림이 있는 오른쪽 영역](/ko/examples/region-aside/)
- [안전한 요소로 구성한 바닥글](/ko/examples/region-footer/)

### 바닥글에 컴포넌트 세트 정보 표시

컴포넌트 세트(예: SIMAI View) 문서 사이트에서는 바닥글에 세트 이름과 릴리스, 필요한 SIMAI Framework, 라이선스, 소스 코드와 버전 기록 링크를 표시합니다. `shell.set-passport` 블록이 빌드 때마다 `simai-framework.lock.json`으로 고정한 `set.json`과 패키지 기록에서 이 정보를 읽으므로 업데이트 뒤에도 자동으로 일치합니다.

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/ko/guide/history/"
}
```

- `package` — 잠금 파일 `package_projections`에 있는 세트 이름입니다. 패키지는 `set.json`을 포함해야 합니다.
- `history` — 버전 기록 페이지의 선택적 링크. 사이트 루트 기준 주소를 사용합니다.

`set.json`에 릴리스 번호가 없으면 ‘SIMAI View, 빌드 4d70706’처럼 패키지의 짧은 빌드 코드를 표시합니다. 소스 링크는 설명에 지정된 GitHub 저장소로 연결됩니다. Docara가 바닥글에 자동 추가하는 유일한 외부 링크입니다. 블록은 `footer`에서만 사용할 수 있습니다. 레이블은 `lang.json`의 `set.*` 키로 설정합니다. [lang.json 참조](/ko/reference/lang-json/)를 확인하세요.

## 마크업 생성 방식

레이아웃과 섹션은 등록된 안전한 View Tree를 참조합니다.

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

View Tree는 `resources/views/*.json`에 저장합니다. 제한된 의미 태그, 안전한 속성, 허용된 SIMAI Framework 유틸리티만 사용할 수 있습니다. 알 수 없는 클래스나 태그, 중복 영역이나 슬롯이 있으면 빌드가 실패합니다. 복잡한 말단 뷰에서는 Docara 내부 레지스트리를 통해서만 Blade를 사용할 수 있으며 작성자가 작성한 파일에서 Blade 경로를 받을 수 없습니다.

## 필수 영역

`docara.docs`에서는 `main`이 필수입니다. `layout.regions.main.enabled: false`를 지정하면 `DECLARATIVE_REQUIRED_REGION_DISABLED`로 빌드가 중단됩니다.

근본적으로 다른 골격이 필요하면 기존 레이아웃의 계약을 바꾸지 말고 다른 레이아웃을 등록하세요.

## 상속과 값의 출처

`sections`는 배열이므로 가까운 단계에서 새 배열을 지정하면 상속한 배열 전체를 교체합니다. `enabled`만 바꾸면 섹션 목록은 유지됩니다. 섹션과 블록 ID는 고유해야 하며 배열 순서를 유지합니다. [세 단계의 초기화 예제](/ko/examples/composition-inheritance/)에서 `docara.json → section.json → page.page.json` 순서의 결과를 확인하세요.

최종값과 소유 파일은 다음 기록에서 확인하세요.

```text
build_<environment>.docara/resolved-page-plans.json
```

`configuration.layout.regions`와 `provenance`의 대응 포인터(예: `/layout/regions/sidebar/enabled`)를 확인하세요.

:::ui.alert
{"type":"info","title":"영역 정의는 데이터로 제공","supporting-text":"컴파일러가 검증된 레이아웃 계약을 받아 영역을 구성하므로 머리글, 사이드바, 목차를 고정된 코드 분기로 선택하지 않습니다."}
:::

호환 섹션, 슬롯, 블록 목록은 [인터페이스 구성](/ko/development/composition/)을 참조하세요. 알 수 없는 영역, 호환되지 않는 섹션이나 블록, 허용되지 않는 View Tree 유틸리티, 안전하지 않은 경로는 렌더링 전에 거부합니다.

## 관련 문서

- [레이아웃 영역의 상속](/ko/settings/levels-and-inheritance/#레이아웃-영역)
- [Smart 컴포넌트](/ko/development/smart-components/) — 머리글, 메뉴, 목차의 구성 요소
- [머리글, 메뉴, 목차 예제](/ko/examples/regions-composed/)
