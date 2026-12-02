---
description: "Docara 인터페이스에서 레이아웃이 영역을 정하고 섹션이 영역을 블록으로 채우며 Smart 컴포넌트가 요소를 렌더링하는 방식을 설명합니다."
tags: [구성, 디자인, 레이아웃, 섹션, 블록, atlas, 미리보기]
---

# 인터페이스 구성

Docara는 세 단계로 인터페이스를 구성합니다. 레이아웃은 페이지 영역을 정의하고 섹션은 영역을 블록으로 채웁니다. Smart 컴포넌트나 뷰가 최종 요소를 렌더링합니다. 별도의 템플릿 엔진을 추가하지 않고 레지스트리에서 검증한 설명과 설정을 사용합니다.

## 세 단계

1. **레이아웃(layout)**은 페이지 배치와 영역 이름을 정의합니다.
2. **섹션(section)**은 적합한 영역에 들어가며 블록을 슬롯에 배치합니다.
3. **블록(block)**, Smart 컴포넌트 또는 뷰(view)는 검증된 데이터를 받습니다. 공통 레지스트리와 `SmartComponentGateway`를 통해 최종 HTML을 생성합니다.

페이지 Markdown은 별도로 파싱해 메모리에 형식화된 문서(Document IR)로 저장합니다. `:::` 펜스의 길이는 구성 단계를 선택하지 않습니다.

검증한 설정과 파싱한 Markdown에서 공통 Composition Recipe를 만듭니다. SIMAI Framework의 표준 빌더가 이를 페이지의 완성된 트리인 Composition Document로 변환합니다. Docara는 트리에서 렌더러 입력을 복원해 HTML을 생성합니다. 작성자의 파일은 수정하지 않습니다.

## 파일에서 페이지까지

각 단계는 등록된 파일에서 정의합니다.

| 단계 | 파일 또는 위치 | 역할 |
| --- | --- | --- |
| 레이아웃 | `resources/layouts/docara.docs.json` | 영역, 필수 여부, 컨테이너 너비 |
| 레이아웃 트리 | `resources/views/layout.docara.docs.json` | 허용된 요소와 영역 위치 |
| 영역 | 레이아웃 설명의 `header`, `sidebar`, `main`, `outline`, `footer` | 요소가 들어가는 자리. 컴포넌트 ID에 따른 코드 분기가 아님 |
| 섹션 | `resources/sections/docara.article.json`, `docara.header.json`, `docara.navigation.json`, `docara.outline.json`, `docara.shell.json` | 적합한 영역과 허용된 블록 |
| 섹션 트리 | `resources/views/section.docara.article.json`, `section.docara.header.json`, `section.docara.shell.json` | 허용된 슬롯 |
| 블록 | `resources/blocks/content.document.json`, `content.markdown.json`, `content.smart.json`, `shell.element.json`, `shell.smart.json` | 블록의 데이터 스키마와 기능 |
| Smart 컴포넌트 | Docara 패키지, SIMAI Framework 또는 프로젝트에서 제공 | 매개변수, 뷰, 프리셋, 슬롯, 리소스, 브라우저 동작 |
| 뷰 | 등록된 뷰, 프리셋 또는 템플릿 | 최종 HTML, 리소스, 출처 |
| 공통 스타일 | `src/PortableSite/SurfacePresentation.php` | Surface, Hero, Showcase, Promo의 공통 외곽 레이아웃 |

일반 문서 페이지가 거치는 과정은 다음과 같습니다.

```text
Markdown owner
  -> typed Document IR
  -> Layout docara.docs
  -> region main
  -> Section docara.article
  -> slot content
  -> Block content.document
  -> generated Composition Recipe
  -> Framework resolveRecipe
  -> Composition Document
  -> Docara renderer projection
  -> SmartComponentGateway when a Smart leaf is present
  -> registered View
  -> DeclarativePageRenderer: regions into the layout View Tree
  -> PageBuilder result
```

## 호환성 검증

Atlas는 각 컨테이너에서 허용되는 중첩 규칙을 표시합니다. `allowed_children`, `slots`, `min_children`, `max_children`, `order`, `max_depth`, `depth_semantics`를 확인할 수 있습니다. `relative_subtree_root_level_1`은 각 컨테이너가 자신을 1단계로 간주한다는 뜻입니다.

레지스트리는 등록 전에 View Tree에서 알 수 없는 노드 유형, 태그, 속성, 유틸리티, 영역, 슬롯을 거부합니다. 프로젝트 설정은 허용된 ID만 선택할 수 있습니다. 클래스, 콜백, PHP 코드, 템플릿 경로는 지정할 수 없습니다.

### 공통 스타일의 소유 범위

Surface는 작성한 콘텐츠를 담는 컨테이너입니다. Hero, Showcase, Promo는 각각 별도 의미를 가진 형식화된 블록입니다. 담당 주체, 상태, 매개변수, 출처는 각 블록 자체의 설명에서 가져옵니다. 너비, 컨테이너, 배경을 포함한 외곽 스타일은 같은 고정된 Surface 스타일로 구성합니다. 이 블록을 Surface로 감싸면 안 됩니다. 전체 페이지와 `<head>`는 애플리케이션이 관리하고 `DeclarativePageRenderer`가 영역을 레이아웃 트리에 배치합니다.

## 프로젝트 Atlas

Atlas는 페이지에 배치할 수 있는 레이아웃, 섹션, 블록, 뷰, 바인딩, 프리셋의 목록입니다. `docara atlas --json`으로 확인합니다. 허용된 `DesignRegistry`, `SmartRegistry`, `BindingRegistry`에서만 생성하며 빌드 기록에 해시가 남습니다. Atlas는 레지스트리에서 파생되므로 직접 편집할 수 없습니다. 다음 목록은 현재 등록된 내용에서 자동으로 생성합니다.

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## 셸의 구성 요소

하나의 사이트 셸이 `docs`, `site`, `landing` 페이지 유형을 처리합니다. 변형마다 등록된 모양은 다르지만 렌더링 절차는 같습니다.

| 인터페이스 요소 | 담당 주체 | 기능 또는 스타일 | 프로젝트에서 교체 가능 |
| --- | --- | --- | --- |
| 로고와 사이트 이름 | `docara.branding` 바인딩을 통한 `docara.brand` | `full`, `compact`, `logo`, `text` | 허용된 브랜드 기능 사용 |
| 머리글 메뉴 | `docara.navigation` | `header` | 예 |
| 사이드바의 섹션 트리 | `docara.navigation` | `tree` | 예 |
| 휴대전화용 간소화 메뉴 | `docara.navigation` | `compact` | 예 |
| 페이지 목차 | `docara.toc` | `docara.outline` 바인딩 | 예 |
| 검색 | 등록된 검색 Smart 컴포넌트 | 셸의 검색 기능 | 예 |
| 탐색 경로 | 등록된 Smart 컴포넌트 | 읽기 탐색 | 예 |
| 이전·다음 페이지 링크 | 등록된 Smart 컴포넌트 | 읽기 탐색 | 예 |
| 읽기 설정 | `docara.preferences` | 사이드 패널 | 예 |
| 바닥글 | 패키지 또는 프로젝트 Smart 컴포넌트 | 바닥글 기능 | 예 |
| 전체 문서. `<head>`, canonical 주소, 메타데이터, 리소스 목록 포함 | `PageBuilder`와 애플리케이션 | 애플리케이션 소유 | 아니요 |

`header`, `tree`, `compact`는 `docara.navigation`의 세 뷰입니다. `BindingRegistry`가 기능과 공급자 설명에 따라 선택합니다. `SmartComponentGateway`, 렌더러, `DeclarativePageRenderer`, `PageBuilder`는 그대로 사용합니다. `view`를 생략하면 기존 기본 동작이 유지됩니다.

프로젝트에서 canonical 주소, 언어 메타데이터, 빌드 기록, 검색과 메뉴의 출처, 임의의 `<head>` 조각을 교체할 수 없습니다. 애플리케이션이 이 부분을 관리하므로 `verify-static`이 사이트를 검증할 수 있고 단일 페이지 빌드와 전체 빌드에서 같은 결과를 얻습니다.

## 셸 데이터 바인딩

`shell.smart` 블록의 `bind`에는 등록된 바인딩만 지정할 수 있습니다. 바인딩은 페이지 데이터를 이미 등록된 Smart 컴포넌트에 연결합니다. PHP 함수나 템플릿 경로를 전달하는 필드가 아닙니다. 기본 레지스트리에는 바인딩 세 개가 있습니다.

| ID | 기능 | Smart 컴포넌트 |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`, `shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

다음 명령으로 바인딩 설명과 출처를 확인하세요.

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

레이아웃 영역과 섹션은 호환되는 기능을 선언합니다. 빌드는 렌더링 전에 알 수 없는 바인딩과 호환되지 않는 기능, 바인딩 소유의 매개변수를 넘기거나 패키지 ID를 대체하려는 시도를 거부합니다. 프로젝트 JSON으로 클래스, 함수, PHP 파일, 템플릿 등 파일 경로를 지정할 수 없습니다.

## 프로젝트 레이아웃과 블록

프로젝트는 `design/`에 레이아웃, 섹션, 블록, 안전한 마크업 트리를 추가할 수 있습니다. 엔진 수정은 필요하지 않으며 같은 과정을 따릅니다.

```text
레이아웃 → 영역 → 섹션 → 슬롯 → 블록 → Smart 컴포넌트 또는 안전한 요소
```

하나의 `DesignRegistry`가 모든 정의를 읽습니다. 기본 ID는 패키지가 소유하고 프로젝트의 ID는 `docara.json`에 지정한 네임스페이스에 속합니다.

```json
{"smart":{"namespace":"project"}}
```

프로젝트 ID는 `project.`로 시작해야 하며 `docara.*`, `content.*`, `shell.*`, `ui.*`를 대체할 수 없습니다. 중복, 심볼릭 링크, 루트 경로 이탈, 알 수 없는 정의가 있으면 빌드가 중단됩니다.

### 파일

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

레이아웃은 안전한 마크업 트리, 영역과 그 기본값, 문서가 들어갈 위치를 정의합니다.

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

섹션은 적합한 영역, 슬롯, 블록을 선언합니다. 블록은 이미 등록된 안전한 렌더러 유형을 선택합니다. JSON에서 PHP, 템플릿 경로, 함수, 임의의 HTML이나 CSS는 허용되지 않습니다.

프로젝트 레이아웃을 선택하려면 상속받은 설정 분기를 초기화하세요.

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## 프로젝트에서 셸 확장하기

프로젝트에서 제공하는 셸 요소는 허용된 `design/` 또는 `smart/`의 데이터 파일과 승인된 바인딩 ID 참조로 구성됩니다. 엔진의 `src/`는 수정할 필요가 없습니다. 다음 순서로 연결하세요.

1. `docara.json`에서 프로젝트 네임스페이스를 선택합니다.
2. `docara scaffold`를 `--dry-run`으로 실행한 후 계획 해시를 넣어 `--apply`로 파일을 만듭니다.
3. 설명, 스키마, 네임스페이스, 기능을 검증합니다.
4. `docara atlas --json`에서 해당 요소의 `owner=project`와 `support=project`를 확인합니다.
5. 실제 페이지의 격리된 미리보기에서 결과를 확인합니다.
6. 확인 후 전체 사이트를 빌드합니다.

다음 경우에는 빌드가 중단됩니다.

- 프로젝트 ID가 패키지 또는 SIMAI Framework의 ID와 겹칩니다.
- 설정에서 바인딩이 관리하는 매개변수를 덮어쓰려 합니다.
- 기능, 영역 또는 슬롯이 이미 사용 중인 항목과 충돌합니다.
- 경로가 루트를 벗어나거나, 심볼릭 링크 또는 하드 링크를 거치거나, 대소문자를 무시하면 다른 경로와 같거나, 임의의 파일을 가리킵니다.
- 셸 확장에서 전체 페이지나 `<head>`를 변경하려 합니다.

시작 템플릿에는 간단한 바닥글 예제가 포함됩니다. 프로젝트의 섹션과 블록은 `footer` 영역에 등록된 `project.footer-links`만 허용합니다. 설정이나 Markdown에서는 PHP 파일 및 템플릿 경로를 선택하지 않습니다. 일반 프로젝트 Smart 공급자가 컴포넌트와 뷰, 리소스를 찾습니다.

바닥글은 셸의 일부로 작동하고 `project.install-builder`와 `project.product-configurator`는 본문 안에서 작동합니다. 세 컴포넌트 모두 같은 레지스트리와 `SmartComponentGateway`를 거칩니다. 이 사이트의 프로젝트 요소는 다음과 같습니다.

:::atlas_index {support=project}
:::

## 미리보기

미리보기 전용 렌더러는 없습니다. `PreviewKernel`은 일반 `PortableSiteBuilder`를 실행하고 동일한 Markdown 파서, `DesignRegistry`, `SmartComponentGateway`, 렌더러, 리소스 빌더, `DeclarativePageRenderer`, `PageBuilder`를 사용합니다. 완성된 페이지에서 필요한 부분을 꺼냅니다.

### 전체 구성

:::internal_preview {size=tall title="영역 구성"}
[결과 열기](/ko/demonstrator-results/regions-composed/)
:::

### docs 유형

:::internal_preview {size=tall title="docs 유형"}
[결과 열기](/ko/demonstrator-results/preset-docs/)
:::

### landing 유형

:::internal_preview {size=tall title="landing 유형"}
[결과 열기](/ko/demonstrator-results/preset-landing/)
:::

### 명령

`docara preview smart|region|layout|page`는 선택한 부분을 `.docara-preview/output/<target>/`에 빌드합니다.

```bash
docara preview page --page=/ko/components/blocks/alert/
docara preview layout --page=/ko/components/blocks/alert/
docara preview region --page=/ko/components/blocks/alert/ --selector=main
docara preview smart --page=/ko/components/blocks/alert/ --selector=ui.alert
```

자동화에서는 `--json`을 추가하세요. `--watch`는 선택한 페이지에 필요한 모든 입력의 변경을 감지합니다. 해당 언어의 인터페이스 레이블과 실제 사용한 패키지 및 프로젝트의 레이아웃, 섹션, 블록, Smart 컴포넌트, 템플릿, 리소스를 추적합니다.

```bash
docara preview region --page=/ko/components/blocks/alert/ --selector=main --watch
```

출력 디렉터리에는 다음 세 파일이 있습니다.

- `artifact.html` — 선택한 조각
- `index.html` — 브라우저에서 확인할 수 있는 일반 빌드와 같은 페이지
- `preview.json` — 리소스, 출처, 의존성, 해시

필요한 로컬 CSS, JS, SIMAI Framework 파일, 페이지 리소스도 함께 게시됩니다. `.docara-preview/output/<target>/`을 HTTP로 제공하고 `index.html`을 여세요. 일반 빌드 기록과 다른 페이지는 복사하지 않습니다. 미리보기는 기존 `build_*` 디렉터리를 덮어쓰지 않습니다.

무관한 프로젝트 Smart 컴포넌트를 수정해도 선택한 부분은 다시 빌드되지 않습니다. 실제 사용한 패키지나 프로젝트 요소 안의 파일을 수정·생성·삭제하면 해당 페이지를 한 번 다시 빌드합니다. `target_only=true`는 미리 지정하는 값이 아니라 이러한 의존성과 재빌드 결과로 결정됩니다.

### 미리보기가 배포에서 제외되는 이유

미리보기 결과는 `.docara-preview/`에 격리합니다. 기록에 `build.purpose=preview`가 있으므로 `verify-static`은 `PREVIEW_BUILD_PURPOSE_FORBIDDEN`으로 실패합니다. 이 구분은 별도 표식 파일 대신 빌드 기록 자체에 포함됩니다. 배포하려면 일반 전체 빌드를 실행하세요.

## 검증

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

엔진의 PHP 코드나 스키마 열거형에 프로젝트 ID를 추가하지 마세요. 새 실행 가능한 렌더러나 API가 필요하면 별도의 플랫폼 확장으로 개발합니다.

## 관련 문서

- [레이아웃 영역](/ko/settings/layout-and-regions/) — 사이트 작성자의 영역 설정
- [Smart 컴포넌트](/ko/development/smart-components/) — 컴포넌트 설명, 공급자, 공통 진입점
- [아키텍처](/ko/development/architecture/) — Markdown에서 HTML까지의 빌드 과정
- [개발자 및 AI 에이전트용 SDK](/ko/development/developer-sdk/) — `inspect`, `schema`, `scaffold`, `preview` 명령
- [용어집](/ko/reference/glossary/)
- [개발자용 예제](/ko/development/examples/)
