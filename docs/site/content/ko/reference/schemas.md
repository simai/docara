---
description: "Docara 설정과 내부 파일이 따르는 JSON 스키마, 그리고 빌드에서 추가로 검사하는 항목을 설명합니다."
---

# JSON 스키마

각 Docara 설정 파일과 내부 파일의 형식은 JSON 스키마에 정의되어 있습니다. Docara는 JSON Schema Draft 2020-12를 사용하며 알 수 없는 필드, 잘못된 자료형, 안전하지 않은 경로를 거부합니다.

| 스키마 식별자 | 파일 | 용도 |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | 사이트 설정 |
| `docara.section.v1` | `section.json` | 하위 페이지가 상속하는 섹션 설정 |
| `docara.page.v1` | `<page>.page.json` | 개별 페이지 설정 |
| `docara.redirects.v1` | `redirects_file`에서 지정한 파일 | 사이트 내부 리디렉션 |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | 리디렉션 게시 결과와 각 대상의 언어, 쓰기 방향 및 레이블. 이전 릴리스의 v1 빌드 기록도 검증할 수 있습니다. |
| `docara.component_call.v1` | 정규화된 컴포넌트 호출 | 식별자와 매개변수의 형식. 실제 호출 가능 여부는 컴포넌트 사용 승인 여부에 따라 결정됩니다. |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | 런타임, 컴포넌트 설명과 리소스의 고정 버전 |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | 패키지 소스에 있는 항목 | 컴포넌트 카탈로그의 개별 항목 |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | 형식이 지정된 컴포넌트의 설명 |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | 해당 빌드의 컴포넌트 카탈로그 |
| `docara.search_index.v1` | `_docara/search-index.json` | 로컬 검색 색인 |
| `docara.lang.v1` | `content/<locale>/lang.json` | 해당 언어의 공통 UI 문구 |
| `docara.translation_lock.v1` | `translations.lock.json` | 승인된 번역 해시, 검토 수준 및 예외 |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | 페이지와 언어별 키에 대한 재현 가능한 보고서 |
| `docara.documentation_source.v1` | 프로젝트 소스의 JSON 또는 내장 공급자 | 문서가 설명하는 대상의 공개 규약 |
| `docara.documentation_lock.v1` | `documentation.lock.json` | 페이지 및 예제와 원본 API 지문 간의 승인된 연결 |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | 소스 코드에서 도출한 문서 최신성 보고서 |
| `docara.authoring.v1` | `docara.authoring.json` | `docara validate page`에서 사용하는 [페이지 프로필](/en/authoring/page-profiles/) |

`page-weight.json`에는 Docara 스키마가 없습니다. 이 파일은 `verify-page-weight.php`가 검사할 페이지 용량 한도를 정의합니다. [빌드 검증](/ko/build/verify/)을 참고하세요. `redirects.json` 형식은 [리디렉션](/en/authoring/redirects/)에, `lang.json` 형식은 [lang.json 인터페이스 문구](/ko/reference/lang-json/)에 설명되어 있습니다.

## 검증 예제

검증을 통과하는 최소 사이트 설정입니다.

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

알 수 없는 필드가 있어 검증에 실패하는 사이트 설정입니다.

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

두 번째 예제는 예상되는 오류를 보여 주기 위한 것입니다. 프로젝트에 복사하지 마세요.

## 필드와 설정 단계

[사이트·섹션·페이지 설정](/en/settings/levels-and-inheritance/)에서 각 단계에 지정할 수 있는 필드, 상속 방식과 기본값을 확인할 수 있습니다. 각 필드의 자료형 및 검증 규칙은 [docara.json](/ko/reference/docara-json/)과 [section.json과 page.json](/ko/reference/section-and-page/)의 표를 참고하세요.

화면 구성의 각 설정 그룹에는 하나 이상의 필드가 필요합니다. 빈 `{}`나 `[]`는 허용하지 않습니다. 명시적으로 상속값을 지우려면 `{"$reset": true}`를 사용하세요. 같은 그룹 안에 초기화와 새 필드를 함께 지정할 수 있습니다. 템플릿에서 검색이 활성화되는 등의 초기값은 제공된 `docara.json`에 명시되어 있습니다.

## 빌드의 컴포넌트 카탈로그

기계가 읽을 수 있는 카탈로그에 일반 Markdown, 형식이 지정된 Docara 컴포넌트, 고정된 Framework 버전에서 사용이 허가된 Smart 컴포넌트가 모입니다. 요구 사항 항목은 사용할 수 없는 기능도 명시하지만 그 기능을 호출할 문법을 제공하지는 않습니다.

카탈로그 루트에는 고정된 Framework 버전과 공급자 정보, 정렬된 항목, `content_sha256`, 보장하지 않는 사항의 요약이 들어 있습니다. 매개변수, 상태, 제한과 예제는 원본 항목 및 기준 예제에서 관리합니다. 자세한 내용은 [컴포넌트 참조 문서](/ko/components/)에서 확인하세요.

`_docara/component-catalog.json`은 빌드가 생성합니다. 작성자는 이 파일을 직접 수정하지 않으며 이 파일이나 Markdown, 화면 구성 JSON으로 Smart 컴포넌트 허용 범위를 확장할 수 없습니다.

## 빌드 결과의 페이지 계획

Docara는 HTML을 쓰기 전에 각 페이지에 적용된 설정과 출처를 추적할 수 있는 최종 페이지 계획(resolved page plan)을 생성합니다.

`build_<environment>.docara/resolved-page-plans.json`은 빌드 출력 디렉터리 옆에 생성되는 빌드 기록입니다. 파일의 페이지 배열에는 다음 데이터가 담깁니다.

| 필드 | 의미 |
| --- | --- |
| `resolved_page_plan.configuration` | 상속 적용 후의 설정 |
| `trace` | 입력 파일, 역할, 스키마 및 SHA-256 |
| `provenance` | 각 설정값을 지정한 파일 |
| `canonical_hash` | 표준화된 계획의 해시 |
| `component_runtime` | 컴포넌트 호출과 리소스 계획 |
| `output`, `url` | 실제 파일 경로와 공개 경로 |
| `declarative.plan.schema` | 전체 `docara.resolved_render_plan.v2`의 버전 |
| `declarative.plan.layout.view_tree` | 허용된 안전한 레이아웃 구조 |
| `declarative.plan.regions.*[].slots` | 섹션의 이름 있는 슬롯 |
| `declarative.plan.regions.*[].blocks` | 고정 ID, 슬롯 및 Smart 컴포넌트를 포함한 블록 호출 |
| `declarative.plan.diagnostics` | 화면 구성 및 View Tree 검증 결과 |

이 계획은 진단과 통합에 사용하는 자동 생성 산출물입니다. 변경할 때는 원본 Markdown이나 JSON 파일을 수정한 다음 사이트를 다시 빌드하세요.

최종 `/reading/breadcrumbs`, `/reading/toc`, `/reading/toc_depth`, `/reading/previous_next` 값은 `configuration`에, 출처는 `provenance`에 기록됩니다. 탐색 경로, 목차와 이전·다음 링크는 빌드 시 콘텐츠와 표준 페이지 구조를 토대로 결정되며 편집 가능한 설정으로 기록되지 않습니다.

## 스키마 외의 빌드 검사

스키마는 파일 구조를 검증합니다. 빌드에서는 다음 사항도 검사합니다.

- 경로가 존재하며 허용된 디렉터리 안에 있는지
- 심볼릭 링크 및 예약된 출력 디렉터리 사용 여부
- 브랜드 리소스의 파일 형식, 크기 및 해시
- Framework 잠금 파일의 의미와 버전 참조의 불변성
- 컴포넌트 설명, 매개변수, 의존성 및 리소스 배치
- 모든 페이지가 등록된 언어에 속하는지, BCP 47 태그가 유효한지, 언어 디렉터리가 겹치거나 대체 언어가 순환하지 않는지, `locales.missing_page_policy`와 별도의 `documentation_version`이 올바른지
- 리디렉션 대상이 존재하고 중복이나 연쇄·순환이 없으며 주소가 `base_url` 안에 있는지
- 두 페이지가 하나의 출력 파일을 덮어쓰지 않는지

JSON이 스키마 검증을 통과해도 외부 파일이나 추가 빌드 규칙에 문제가 있으면 빌드가 실패할 수 있습니다.
