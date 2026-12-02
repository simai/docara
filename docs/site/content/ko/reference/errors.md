---
description: "Docara 오류 메시지를 읽는 법과 공통 설정 오류 코드, 분야별 진단 코드의 원인과 해결 방법을 설명합니다."
tags: [오류, 오류-코드, 진단]
---

# 오류 코드

명령이나 빌드가 중단되면 Docara는 대괄호 안에 오류 코드를 표시하고 그 뒤에 짧은 영문 설명을 출력합니다.

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/ko/start.md], line [3], column [1].
```

오류 코드는 버전이나 언어가 바뀌어도 그대로이므로 검색할 때 유용합니다. 뒤에 이어지는 설명에는 수정할 파일이나 행, 필드가 표시됩니다. `--json` 출력의 진단 목록에서도 `code` 필드에 같은 코드가 들어갑니다.

Markdown, `docara.json`, `section.json`, `<page>.page.json`, `lang.json`, `redirects.json` 등 원본을 수정한 뒤 다시 빌드하세요. `build_local`이나 `build_production`을 직접 수정하면 다음 빌드에서 덮어씁니다.

## 진단 결과 읽는 법

각 진단에는 고정 코드와 심각도, 안전하게 표시한 파일 경로, 필드의 JSON Pointer, 원본의 행과 열, 책임 주체, 값의 출처(provenance), 권장 조치가 포함됩니다. 일반 출력과 `--json`, 선택적 MCP 어댑터는 같은 `OperationResult`를 각기 다른 형식으로 표시합니다.

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /ko/start/component-model/ --json
docara schema smart --json
```

빌드 기록은 페이지 주소를 원본 파일과 설정의 연결 관계, 엔진 및 SIMAI Framework 버전, 컴포넌트 설명·템플릿·리소스·구문 분석 문서의 해시, 설정값의 출처와 연결합니다. 비공개 절대 경로를 포함하지 않습니다. 참조 표는 각 필드의 정확한 스키마 위치를 `resources/schemas/<file>#<pointer>`로 표시합니다.

오류에 파일이 나오면 지목된 경로, 필드 또는 행을 먼저 수정하고 `doctor`나 `validate`를 다시 실행하세요. 그런 다음 미리보기와 빌드를 확인하세요. 설정값의 출처를 고치기 위해 빌드 기록을 편집하지 마세요.

## 분야별 오류 코드

| 분야 | 내용 |
| --- | --- |
| [페이지와 Markdown 오류](/ko/reference/errors/content/) | 페이지 메타데이터(front matter), Markdown 블록, 컴포넌트와 매개변수, 목차 |
| [사이트 설정 오류](/ko/reference/errors/site/) | 리디렉션, 언어와 번역, 검색, 배경 효과 및 404 페이지 |
| [빌드 오류](/ko/reference/errors/build/) | 프로젝트 루트와 경로, 설정 단계, 단일 페이지 빌드, 결과 파일과 빌드 디렉터리 교체 |
| [개발 도구 오류](/ko/reference/errors/developer/) | `scaffold`, `preview`, `qa`, `documentation` 명령 및 로컬 MCP |
| [SIMAI Framework 배포 오류](/ko/reference/errors/framework/) | `simai-framework.lock.json` 잠금 파일, 프리셋, 로딩 경고 및 Framework 파일 검증 |
| [화면 구성과 확장 오류](/ko/reference/errors/extend/) | 메뉴와 레이아웃 영역, 사용자 지정 셸 구성, 데이터 바인딩, 프로젝트 컴포넌트, 레이아웃과 섹션, 구성 레시피 |
| [업데이트 오류](/ko/reference/errors/upgrade/) | `upgrade` 명령과 롤백 |
| [빌드 검증 표시](/ko/reference/errors/verify-static/) | `@`로 시작하는 `verify-static` 진단 표시 |
| [문서 품질 오류](/ko/reference/errors/quality/) | `docara qa report`의 완성도, 최신성, 찾기 용이성, 가독성, 접근성, 링크 검사 결과 |
| [내부 오류](/ko/reference/errors/internal/) | Docara 내부 검사, 오류가 발생했을 때의 조치와 검사 통과 표시 |

## 공통 코드

다음 코드는 모든 프로젝트에서 발생할 수 있으며 설정 파일과 디렉터리 구조에 관한 것입니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `JSON_INVALID` | 설정 파일의 JSON 문법이 잘못됐습니다. 쉼표 누락이나 중복, 작은따옴표, 주석 등이 원인입니다. **해결 방법:** 메시지에 나온 파일을 열어 수정하세요. JSON 문법을 검사하는 편집기에서 정확한 위치를 확인할 수 있습니다. |
| `JSON_OBJECT_REQUIRED` | 파일이 `{...}` 객체가 아닌 배열, 문자열 또는 숫자입니다. **해결 방법:** 설정을 중괄호로 감싸세요. |
| `SCHEMA_VALIDATION_FAILED` | 알 수 없는 필드이거나 자료형 또는 값이 잘못됐습니다. 메시지의 JSON Pointer(예: `/settings/theme`)가 위치를 가리킵니다. **해결 방법:** [사이트](/ko/reference/docara-json/), [섹션](/ko/reference/section-and-page/) 또는 [페이지 설정](/ko/reference/section-and-page/)을 확인하고 정의되지 않은 필드를 제거하세요. |
| `FILE_NOT_FOUND` | `docara.json` 또는 여기서 참조하는 `simai-framework.lock.json` 등 필수 파일이 없습니다. **해결 방법:** 사이트 디렉터리에서 실행하거나 파일을 복원하세요. `framework_lock` 경로는 사이트 루트를 기준으로 합니다. |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | 콘텐츠 경로나 사이트 디렉터리가 심볼릭 링크를 통과합니다. **해결 방법:** 실제 파일이나 디렉터리로 바꾸세요. Docara는 프로젝트 밖의 파일을 읽지 않도록 심볼릭 링크를 따라가지 않습니다. |
| `PATH_ESCAPE_FORBIDDEN` | 설정 경로가 `../` 등을 통해 사이트 디렉터리를 벗어납니다. **해결 방법:** 프로젝트 안의 경로를 지정하세요. |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | `content_root`가 비어 있거나 안전하지 않거나 존재하지 않습니다. **해결 방법:** `content`처럼 Markdown이 들어 있는 기존 디렉터리의 상대 경로를 지정하세요. |
| `PAGE_EXTENSION_INVALID` | 페이지 확장자가 `.md` 또는 `.markdown`이 아닙니다. **해결 방법:** 파일 이름을 바꾸세요. |
| `PAGE_OUTSIDE_CONTENT_ROOT` | 페이지가 `content_root` 밖에 있습니다. **해결 방법:** 콘텐츠 디렉터리 안으로 옮기거나 `content_root`를 수정하세요. |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | `guide.md`와 `guide/index.md`처럼 두 페이지가 같은 주소를 사용합니다. **해결 방법:** 하나만 남기거나 한쪽 이름을 바꾸세요. |
| `FILE_INVALID` | 설정 경로가 일반 파일 대신 디렉터리 등을 가리킵니다. **해결 방법:** 실제 파일의 경로를 지정하세요. |
| `PAGE_SOURCE_EXTENSION_INVALID` | 콘텐츠 디렉터리에 확장자가 `.md`가 아닌 페이지가 있습니다. **해결 방법:** 파일 확장자를 `.md`로 바꾸세요. |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | 페이지 경로에 `..`가 있거나 언어 디렉터리를 벗어납니다. **해결 방법:** 페이지를 해당 언어 디렉터리에 넣으세요. |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | `locales`에 지정한 언어의 콘텐츠 디렉터리가 없습니다. **해결 방법:** 디렉터리를 만들거나 해당 언어의 `content_root`를 수정하세요. |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | 콘텐츠 디렉터리에 심볼릭 링크가 있습니다. **해결 방법:** 실제 파일이나 디렉터리로 교체하세요. |
| `PAGE_SLUG_INVALID` | 페이지의 `slug`에 허용되지 않는 문자나 `..`가 들어 있습니다. **해결 방법:** 영문 소문자, 숫자, `-`, `/`를 사용하세요. |
| `PAGE_SLUG_RESERVED` | `slug`가 `_docara` 등 예약된 주소를 차지합니다. **해결 방법:** 다른 주소를 선택하세요. |
| `PAGE_DRAFT_NOT_PUBLISHED` | `draft: true`인 초안에 단일 페이지 빌드(`--page`)를 요청했습니다. **해결 방법:** `draft`를 해제하거나 다른 페이지를 빌드하세요. |
| `PAGE_ROUTE_UNKNOWN` | 입력한 주소에 해당하는 페이지가 없습니다. **해결 방법:** `/ko/start/`처럼 주소가 `/`로 시작하고 끝나는지 확인하세요. |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | 이전 형식인 `_section.json`을 발견했습니다. **해결 방법:** `section.json`으로 이름을 바꾸고 두 파일을 함께 두지 마세요. |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | `node` 명령이나 SIMAI Framework 페이지 구성 코드를 찾지 못했습니다. 빌드에는 Node.js 20 이상이 필요하며 완성된 사이트에는 필요 없습니다. **해결 방법:** Node.js 20 이상을 설치하거나 `DOCARA_NODE_BINARY`에 실행 경로를 지정하세요. |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | `page_transforms`의 명령이 실패했습니다. 메시지에 종료 코드와 출력이 표시됩니다. **해결 방법:** 명령이나 입력을 수정하세요. 마지막 인수로 빌드 디렉터리가 전달됩니다. |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | 기존 전체 빌드 없이 단일 페이지 빌드(`--page`)를 요청했습니다. **해결 방법:** 먼저 `--page` 없이 전체 빌드를 실행하세요. |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | `docara.authoring.json`의 JSON이 잘못됐거나 파일 대신 링크를 사용했거나 한 페이지에 서로 다른 프로필 규칙이 적용되거나 프로필 이름이 알려지지 않았습니다. **해결 방법:** [페이지 프로필](/en/authoring/page-profiles/#file-errors)을 참고하세요. |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | 페이지 템플릿이 잘못됐습니다. 알 수 없는 템플릿, 중복 ID나 섹션 제목, 프로필과 템플릿이 모두 없는 규칙, 잘못된 `template_omit`, 짝이 없는 생성 영역 표시 등이 원인입니다. **해결 방법:** [페이지 템플릿](/en/authoring/page-templates/#file-errors)을 확인하세요. |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | `docara validate page`가 프로필 필수 항목 누락을 경고했습니다. 빌드는 계속됩니다. **해결 방법:** 빠진 항목을 추가하거나 프로필을 바꾸세요. [페이지 프로필](/en/authoring/page-profiles/#profiles-and-what-they-check) |
| `PAGE_PROFILE_INFERRED` | `docara validate page`가 경로와 본문을 바탕으로 프로필을 추정했습니다. 빌드는 계속됩니다. **해결 방법:** 추정이 맞으면 front matter에 `profile:`을 명시하세요. [페이지 프로필](/en/authoring/page-profiles/#if-no-profile-is-set) |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | `docara validate page`가 프로필의 의미상 검토 항목을 알려 줍니다. **해결 방법:** 오류가 아니므로 보고서의 질문에 따라 내용을 직접 검토하세요. |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | `docara validate page`에서 페이지의 `##` 섹션이 템플릿과 다릅니다. 필수 섹션이 없거나 추가 섹션이 있거나 순서가 다릅니다. 빌드는 계속됩니다. **해결 방법:** 템플릿에 맞추거나 의도적으로 생략한 항목을 `template_omit`에 지정하세요. [페이지 템플릿](/en/authoring/page-templates/#what-docara-validate-page-checks) |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | `docara validate page`에서 섹션이나 하위 `###` 제목 아래에 템플릿이 요구하는 라이브 예제가 없습니다. **해결 방법:** `:::example` 블록을 추가하세요. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | `docara validate page`에서 생성된 섹션의 `<!-- docara:generated -->` 표시 밖에 텍스트가 있습니다. **해결 방법:** 원본 코드나 섹션 생성 프로그램에서 수정한 뒤 다시 생성하세요. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | `docara validate page`에서 템플릿에 페이지 언어의 제목이 없어 검사를 건너뜁니다. **해결 방법:** 템플릿 섹션의 `heading`에 해당 언어 제목을 추가하세요. |
| `QA_DRY_RUN_REQUIRED` | `docara qa`에 `report` 또는 `review-packet` 유형을 지정하지 않았거나 `--dry-run`과 정확한 `--page`를 함께 지정하지 않았습니다. **해결 방법:** 문서 품질은 `docara qa report`로 평가하고, 브라우저 검사는 `docara qa <유형> <id> --dry-run --page=<주소>`로 실행하세요. |

## 코드가 목록에 없을 때

이 참조 문서에는 작성자와 사이트 소유자가 자주 접하는 코드부터 정리했습니다. 일부 빌드, Smart 컴포넌트, Framework 잠금 파일 내부 검사는 아직 오류 메시지에만 설명이 있습니다. Docara 저장소의 `docs/diagnostic-code-coverage.json`에는 설명이 없는 코드 목록이 있으며 코드와 함께 갱신됩니다.

설명이 없는 코드라면 코드 뒤의 메시지에서 파일과 필드를 확인하세요. 더 필요한 경우 [문제 해결](/ko/troubleshooting/)을 참고하거나 [Docara 이슈 트래커](https://github.com/simai/docara/issues)에 오류 전문을 첨부해 문의하세요.
