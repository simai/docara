---
description: "메뉴, 레이아웃 영역, 사이트 셸 구성, 프로젝트 컴포넌트, design/의 레이아웃 및 구성 레시피 오류를 해결하는 방법입니다."
tags: [error, layout, regions, smart, design, recipe, binding]
---

# 화면 구성과 확장 오류

메뉴와 레이아웃 영역, 사용자 지정 셸 섹션, `smart/`의 프로젝트 컴포넌트, `design/`의 레이아웃 및 섹션, 구성 레시피로 페이지 구조를 만들 때 발생하는 오류입니다. [레이아웃 영역](/en/settings/layout-and-regions/)과 [인터페이스 구성](/en/development/composition/)을 참고하세요.

## 메뉴와 레이아웃

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | 메뉴 깊이가 4단계를 초과합니다. 5단계 이하의 페이지를 위로 옮기거나 섹션을 합치세요. |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | `layout.container.max`가 1~8의 정수가 아닙니다. 범위 안의 정수를 지정하세요. 일반적인 사이트에는 `7`이 적당합니다. |
| `DECLARATIVE_CONTENT_GAP_INVALID` | `layout.content.gap`이 0~8의 정수가 아닙니다. 일반 문서는 `0`을, 랜딩 페이지는 최대 8까지 지정하세요. |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | 본문 영역 `main`이 비활성화됐습니다. `layout.regions.main.enabled: false`를 제거하세요. |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | `layout.key`에 등록되지 않은 레이아웃을 지정했습니다. `docara.docs` 또는 `design/layouts/`의 프로젝트 레이아웃을 지정하세요. |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | 기본 로고 없이 어두운 테마 로고를 지정했거나, 파일 없이 `logo` 모드를 선택했습니다. `brand` 설정에 기본 로고를 지정하세요. |

## 영역을 직접 구성할 때

`layout.regions.<영역>.sections`로 지정하는 영역은 섹션과 블록으로 구성됩니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | `layout.regions`에 레이아웃에 없는 영역이 있습니다. `header`, `sidebar`, `main`, `outline`, `footer`를 사용하세요. |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | 영역·섹션·블록 설명이 객체가 아니거나, `id` 또는 `section`이 없거나, 알 수 없는 필드가 있습니다. [영역 구성 예제](/en/settings/layout-and-regions/#your-own-region-composition)와 비교하세요. |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | 영역에 섹션이 8개를 초과하거나 섹션에 블록이 12개를 초과합니다. 합치거나 불필요한 항목을 제거하세요. |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | 두 요소가 같은 `id`를 사용합니다. 각 섹션과 블록에 고유한 `id`를 지정하세요. |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | `main` 영역은 페이지가 직접 채우므로 섹션으로 구성할 수 없습니다. `main`의 `sections`를 제거하세요. |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | 섹션이 해당 영역에 맞지 않습니다. `docara atlas --json`에서 적용 가능한 영역을 확인하고 옮기세요. |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | 블록이 이 섹션이나 슬롯에 맞지 않거나 데이터가 블록 유형과 다릅니다. `shell.element` 또는 `shell.smart`를 사용하고 예제와 필드를 비교하세요. |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | `shell.element`의 `href`가 링크 이외의 요소에 있거나 사이트 밖을 가리키거나 접근성 레이블이 비어 있습니다. `href`는 `a` 요소에만 지정하고 사이트 루트 기준 주소와 비어 있지 않은 레이블을 작성하세요. |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | `shell.set-passport`의 형식이나 위치가 잘못됐거나 패키지가 `simai-framework.lock.json`의 컴포넌트 세트가 아닙니다. `set.json`을 읽을 수 없거나 제목이 없는 경우도 있습니다. 블록을 `footer`에 두고 `package`에는 잠금 파일의 세트 이름을, `history`에는 사이트 루트 기준 주소를 지정하세요. `set.json` 오류라면 세트 패키지를 다시 연결하세요. |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | `utilities`의 클래스가 고정한 SIMAI Framework 버전에 없습니다. [Framework 유틸리티 참조](https://ui.simai.io/)에 있는 클래스를 사용하세요. |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | `layout` 설정에 `template`, `html`, `script`, `style`, `php`, `path` 등 코드나 템플릿처럼 보이는 필드가 있거나 값에 `<script`, `<style`, `<?php`, `javascript:`가 포함돼 있습니다. 설정은 등록된 요소만 선택할 수 있습니다. 해당 필드를 제거하고 사용자 지정 마크업은 `design/`의 섹션으로 작성하세요. |

## 셸 데이터 바인딩

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | `bind`가 알 수 없는 바인딩이나 해당 영역과 맞지 않는 바인딩을 지정합니다. `docara atlas --json`에서 영역에 맞는 바인딩을 선택하세요. |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | 바인딩이 이 컴포넌트 또는 뷰에 데이터를 채울 수 없습니다. 바인딩에 지정된 컴포넌트와 뷰를 선택하세요. |
| `BINDING_OWNED_PROP_COLLISION` | 바인딩이 제공하는 매개변수를 직접 지정했습니다. `props`에서 해당 값을 제거하세요. |

## 프로젝트의 구성 요소

프로젝트 컴포넌트는 `smart/<이름>/`에 둡니다. `docara scaffold smart <이름> --dry-run`으로 생성 계획을 만들 수 있습니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | `ui`와 `docara`는 내장 컴포넌트의 네임스페이스입니다. `smart.namespace`에 `project` 등 다른 이름을 지정하세요. |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | 컴포넌트 이름이 프로젝트 네임스페이스로 시작하지 않거나 다른 네임스페이스와 충돌합니다. `smart/project.notice/`처럼 `smart/<네임스페이스>.<이름>/` 형식을 사용하세요. |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | `manifest.json`이나 뷰 파일의 JSON 문법이 잘못됐거나 Atlas용 매개변수 예제 같은 필수 필드가 없습니다. `docara validate smart <이름>`으로 해당 필드를 확인하고 수정하세요. |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | 컴포넌트의 `template/`에 `.php` 또는 `.blade.php` 템플릿이 없습니다. 예를 들어 `template/default.php`를 추가하세요. |
| `SMART_PROVIDER_ASSET_INVALID` | `manifest.json`의 `assets`에 지정한 스타일 또는 스크립트 경로가 문자열이 아니거나 파일이 없습니다. 컴포넌트 폴더에 파일을 넣고 문자열 경로를 지정하세요. |
| `SMART_PROVIDER_ALIASES_INVALID` | `extensions.docara.aliases`의 별칭 형식이 잘못됐습니다. `{"other.name": "이유"}`처럼 사유가 비어 있지 않은 객체로 작성하세요. |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | 컴포넌트 폴더에 심볼릭 링크가 있거나 경로가 `smart/` 밖에 있습니다. 일반 파일로 교체하세요. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | 페이지나 명령이 존재하지 않는 컴포넌트를 지정합니다. 흔히 `:::` 뒤 이름의 오타 때문에 발생합니다. `docara list smart`에서 이름을 확인하세요. |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | 복합 컴포넌트에 지정한 프리셋이 없거나 프리셋 값이 문자열이 아닙니다. `docara inspect smart <이름> --json`에서 유효한 이름을 확인하세요. |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | 복합 컴포넌트 매개변수가 설명과 일치하지 않거나 설명이 손상됐습니다. `docara inspect smart <이름> --json`과 비교하세요. |

## 프로젝트 레이아웃과 섹션

사용자 지정 레이아웃, 뷰, 섹션, 블록은 각각 `design/layouts/`, `design/views/`, `design/sections/`, `design/blocks/`에 둡니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | `docara`, `content`, `shell`, `ui`는 예약된 네임스페이스입니다. 프로젝트의 네임스페이스를 사용하세요. |
| `DESIGN_ARTIFACT_JSON_INVALID` | `design/`의 파일이 유효한 JSON이 아닙니다. 문법을 수정하세요. |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | 파일 이름 또는 `id` 형식이 잘못됐습니다. 뷰 이름은 `layout.<네임스페이스>.<이름>` 또는 `section.<네임스페이스>.<이름>` 형식이어야 합니다. |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | 설명에서 다른 네임스페이스를 사용합니다. 프로젝트의 네임스페이스로 바꾸세요. |
| `DESIGN_ARTIFACT_DUPLICATE` | 두 설명이 같은 `id`를 사용합니다. 한쪽의 이름을 바꾸세요. |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | `design/`이나 하위 폴더가 링크이거나 없거나 파일이 잘못된 하위 폴더에 있습니다. 실제 폴더 `design/layouts`, `views`, `sections`, `blocks`에 종류별로 배치하세요. |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | 기본 레이아웃이 없거나 둘 이상입니다. 정확히 하나만 기본값으로 지정하세요. |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | 없는 뷰를 참조하거나 뷰에 레이아웃 영역이 빠졌거나 중복됐습니다. 각 레이아웃 영역을 뷰에 정확히 한 번씩 배치하세요. |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | 섹션이 없는 뷰나 블록을 참조하거나 슬롯이 뷰와 일치하지 않거나 해당 영역과 맞지 않습니다. `docara validate section <id>`로 섹션을 검증하세요. |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | 뷰 트리의 태그나 속성이 금지됐거나 형식이 잘못됐거나 슬롯을 중복 배치했습니다. `docara schema view --json`의 허용 목록에 맞게 작성하세요. |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | 등록되지 않은 설명을 지정했습니다. `docara list layout`, `view`, `section` 또는 `block`에서 올바른 `id`를 확인하세요. |

## 구성 레시피

페이지 메타데이터의 `composition_recipe`는 기존 구성 요소로 페이지를 만듭니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | 레시피 페이지에 자체 본문이 있습니다. 표시할 텍스트를 레시피 소스로 옮기고 페이지 파일에는 `---` 사이의 설정 블록만 남기세요. |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | 재현해야 할 페이지 계획을 레시피가 변경했거나 페이지 설명이 불완전합니다. 전체 빌드를 실행하고 오류가 반복되면 보고하세요. |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | 다른 빌드가 같은 레시피를 처리하고 있습니다. 완료된 뒤 다시 시도하세요. |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | 저장한 레시피 결과가 손상됐거나 수동 편집됐거나 저장할 수 없습니다. 프로젝트 루트의 `.docara/composition-recipe/`를 제거하고 전체 빌드를 실행하세요. |

## 관련 문서

- [레이아웃 영역](/en/settings/layout-and-regions/)
- [인터페이스 구성](/en/development/composition/)
- [Smart 컴포넌트](/en/development/smart-components/)
- [오류 코드](/ko/reference/errors/)
