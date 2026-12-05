---
description: "개발자와 AI 에이전트용 scaffold, preview, qa, 문서 추적 및 로컬 MCP 명령에서 발생하는 오류의 원인과 해결 방법입니다."
tags: [오류, scaffold, preview, qa, documentation, mcp, sdk]
---

# 개발 도구 오류

`scaffold`, `preview`, `qa`, `documentation` 및 같은 작업을 제공하는 로컬 MCP로 프로젝트 구성 요소를 생성하거나 검사할 때 발생하는 오류입니다. [개발자 및 AI 에이전트 SDK](/ko/development/developer-sdk/)

대부분의 명령은 두 단계로 실행됩니다. 먼저 `--dry-run`이 계획을 만들고 해시인 `plan_id`를 반환합니다. 이어서 `--apply=<plan_id>`가 해당 계획만 적용합니다. 그사이에 프로젝트가 변경되면 계획을 적용하지 않습니다.

## 프로젝트

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | 프로젝트 폴더가 심볼릭 링크이거나 존재하지 않습니다. 실제 프로젝트 폴더에서 실행하세요. |
| `SDK_PROJECT_CONFIG_MISSING` | 폴더에 일반 파일인 `docara.json`이 없습니다. 사이트 폴더로 이동하거나 `docara init`으로 프로젝트를 만드세요. |
| `SDK_PROJECT_CONFIG_INVALID` | `docara.json`의 JSON 문법이 잘못됐습니다. 파일의 문법 오류를 수정하세요. |
| `SDK_PROJECT_NAMESPACE_INVALID` | `docara.json`의 `smart.namespace`에 허용되지 않은 문자가 있습니다. `project`처럼 영문 소문자로 시작하고 소문자, 숫자, `_`, `-`만 사용하세요. |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | 명령이 기록할 `smart/` 또는 `design/` 폴더가 심볼릭 링크입니다. 일반 폴더로 교체하세요. |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | 경로가 프로젝트 밖으로 나가거나 링크를 통과하거나 파일이 이미 있어서 안전하게 쓸 수 없습니다. 메시지에 명시된 링크나 기존 파일을 정리한 뒤 `--dry-run`을 다시 실행하세요. |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | `list`, `inspect` 또는 `schema`에 알 수 없는 유형을 전달했습니다. `docara list`나 명령의 `--help`에서 유형을 확인하세요. |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | `docara test layout`에 다른 레이아웃을 사용하는 페이지를 지정했습니다. `--page`에 검사할 레이아웃을 실제로 사용하는 페이지를 지정하세요. |
| `SDK_ARGUMENT_REQUIRED` | 필수 인수가 없습니다. 메시지에서 콜론 뒤에 나온 인수를 추가하세요. 예를 들어 `validate smart <id>`에는 `id`가 필요합니다. |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | `inspect`가 해당 `id`의 객체를 찾지 못했습니다. `docara list <유형>`에서 `id`를 확인하세요. |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | `validate` 또는 `test`에 알 수 없는 유형을 전달했습니다. `validate`에는 `project`, `page`, `source`, `smart`, `layout`, `view`, `section`, `block`을, `test`에는 `smart` 또는 `layout`을 사용하세요. |
| `SDK_TEST_PAGE_REQUIRED` | `docara test`에 페이지가 없습니다. `--page=/ko/path/`를 추가하세요. |
| `SDK_OPERATION_UNKNOWN` | MCP 또는 SDK에서 알 수 없는 작업을 호출했습니다. `docara capabilities --json`이 반환하는 작업을 사용하세요. |
| `SDK_INPUT_INVALID` | 명령 인수 형식이 잘못됐습니다. `docara <명령> --help`에서 사용법을 확인하세요. |
| `SDK_OPERATION_FAILED` | 별도 오류 코드가 없는 이유로 작업이 중단됐습니다. 메시지를 읽고 원인을 찾기 어려우면 [내부 오류](/ko/reference/errors/internal/)를 참고하세요. |

## 파일 틀 생성(scaffold)

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | 알 수 없는 생성 유형입니다. `smart`, `design`, `page` 중 하나를 지정하세요. |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | 컴포넌트 이름이 프로젝트 네임스페이스로 시작하지 않습니다. `docara.json`에 `"namespace": "project"`가 있으면 `project.name` 형식을 사용하세요. |
| `SCAFFOLD_TARGET_EXISTS` | 만들려는 파일이나 폴더가 이미 있습니다. 다른 이름을 사용하거나 기존 틀을 제거하세요. |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | 페이지의 언어나 제목이 없습니다. `--locale=ko --title="…"`를 추가하세요. |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | 페이지 주소가 잘못됐습니다. 언어 루트 아래에서 `guides/new-page`처럼 영문 소문자, 숫자, 하이픈으로 작성하세요. |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | `--type`에 알 수 없는 유형을 지정했거나 `--template`의 템플릿에 프로필과 `--type`이 모두 없습니다. `landing`, `article`, `tutorial`, `how_to`, `reference`, `explanation` 중 하나를 지정하거나 템플릿에 `profile`을 추가하세요. |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | `--source`와 `--entity` 중 하나만 지정했습니다. 둘 다 지정하거나 둘 다 생략하세요. |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | 페이지가 생성됐지만 탐색 설정 등의 이유로 빌드에서 찾지 못합니다. 해당 섹션의 `section.json`을 확인하고 `docara validate page <주소>`를 실행하세요. |
| `SCAFFOLD_DRY_RUN_REQUIRED` | 검토 계획 없이 적용하려고 했습니다. 먼저 `--dry-run`을 실행한 다음 `--apply=<plan_id>`로 적용하세요. |
| `SCAFFOLD_PLAN_ID_INVALID` | `--apply`에 전달한 해시가 다릅니다. `--dry-run` 응답의 `plan_id` 전체를 복사하세요. |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | `.docara/sdk-plans/`의 계획 파일이 손상됐거나 수동으로 수정됐습니다. `--dry-run`으로 다시 만드세요. |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | `--dry-run` 이후 `docara.json`이나 쓰기 대상 파일이 변경됐습니다. `--dry-run`을 다시 실행하고 새 계획을 적용하세요. |
| `SCAFFOLD_PLAN_COLLISION` | 같은 해시의 계획이 이미 있습니다. `--apply=<plan_id>`로 적용하거나 `.docara/sdk-plans/`에서 해당 계획 파일을 제거하세요. |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | 문서 소스의 예제 템플릿이 손상됐습니다. 소스를 갱신하고 `--dry-run`을 다시 실행하세요. |

## 부분 미리보기(preview)

`docara preview`는 완성된 사이트 페이지에서 컴포넌트, 영역 또는 레이아웃 하나를 보여 줍니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | `--page`가 공개 주소 형식이 아니거나 해당 페이지가 없습니다. `/ko/project-demos/`처럼 앞뒤에 `/`가 있는 주소를 지정하세요. |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | 페이지가 아직 빌드되지 않았거나 빌드가 오래됐습니다. 전체 빌드 후 다시 시도하세요. |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | `page`나 `layout`에 `--selector`를 지정했거나 다른 유형에서 선택자가 없거나 잘못됐습니다. 앞의 두 유형에서는 `--selector`를 제거하고 다른 유형에서는 `--selector=ui.dropdown`처럼 소문자 이름을 지정하세요. |
| `PREVIEW_TARGET_NOT_FOUND` | 페이지에 지정한 컴포넌트나 영역이 없습니다. 이름을 확인하거나 실제 사용하는 페이지를 선택하세요. |
| `PREVIEW_WATCH_OPTIONS_INVALID` | `--interval` 또는 `--max-cycles`가 범위를 벗어났습니다. 간격은 50~5000밀리초, 반복 횟수는 0 이상의 값으로 지정하세요. |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | `--watch`가 감시하는 파일이 프로젝트 밖에 있거나 링크로 바뀌었습니다. 링크를 제거하고 미리보기를 다시 시작하세요. |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | 미리보기 폴더가 사용 중이거나 손상됐거나 미리보기용으로 빌드되지 않았습니다. 메시지에 나온 미리보기 폴더를 제거한 뒤 명령을 다시 실행하세요. |

## 시각적 검증(qa)

`docara qa`는 컴포넌트, 영역 또는 레이아웃을 밝은·어두운 테마와 넓은·좁은 화면에서 캡처하여 기준 이미지와 비교합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `QA_KIND_INVALID` | 알 수 없는 검사 유형입니다. `smart`, `region`, `layout` 중 하나를 지정하세요. |
| `QA_LAYOUT_CONTEXT_MISMATCH` | `--page`의 페이지가 다른 레이아웃을 사용합니다. 검사할 레이아웃을 사용하는 페이지를 지정하세요. |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | 페이지에 검사 대상이 없거나 계획의 대상이 다릅니다. 이름과 페이지를 확인한 뒤 `--dry-run`으로 계획을 다시 만드세요. |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | `.docara-qa/plans/`의 계획이 해시와 일치하지 않거나 손상됐거나 이미 존재합니다. `--dry-run`이 반환한 정확한 `plan_id`를 전달하거나 계획을 다시 만드세요. |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | 기준 이미지 초안이 불완전하거나 다른 계획에서 캡처했거나 이미 승인됐습니다. 현재 계획으로 다시 캡처하고 `--finalize-reference`를 실행하세요. |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | 승인한 기준 이미지가 이후 변경됐습니다. 파일을 직접 수정하는 대신 새 기준 이미지를 승인하세요. |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | 캡처 수가 계획보다 적거나 다른 계획으로 보고서를 생성했습니다. 승인한 계획으로 비교를 다시 실행하세요. |
| `QA_VISUAL_DIFF_MISMATCH` | 캡처가 기준 이미지와 다릅니다. 차이를 검토하고 의도한 변경이면 새 기준을 승인하세요. |
| `QA_ACCEPTANCE_FAILED` | 접근성, 브라우저 콘솔 오류 또는 가로 스크롤이 발견됐습니다. 보고서의 문제를 수정한 뒤 다시 검사하세요. |

## 문서 추적

문서 추적은 페이지를 SIMAI Framework 컴포넌트 설명 등의 소스와 비교합니다. [문서 최신성](/ko/authoring/documentation-tracking/)

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | 추적이 꺼져 있습니다. `docara.json`에서 `documentation_tracking`을 활성화하세요. |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | 알려지지 않은 소스 공급자입니다. `simai_framework`, `contract_json`, `page_sources` 중 하나를 지정하세요. |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | 소스가 없거나 중복되거나 설정의 `id`가 소스 파일의 `id`와 다릅니다. 한 소스만 등록하고 두 위치의 `id`를 일치시키세요. |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | 소스 파일이 손상됐거나 고정한 버전과 다릅니다. `simai-framework.lock.json`에 명시된 버전의 소스 파일로 복원하세요. |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | 고정한 SIMAI Framework 버전이 현재 Docara와 호환되지 않습니다. Docara를 업데이트하거나 제공된 잠금 파일을 복원하세요. |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | 소스에 해당 키의 엔터티가 없거나 키가 중복됩니다. `docara documentation status --json`에서 키를 가져오세요. |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | 엔터티의 페이지가 없거나 여럿이거나 소스의 기본 언어가 아닙니다. `source_locale` 언어의 페이지 하나에 연결하세요. |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | 소스에서 요구하는 예제가 페이지에 없습니다. 메시지에 명시된 예제를 추가하세요. |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | 제외 사유가 없습니다. 엔터티를 제외하는 이유를 작성하세요. |
| `DOCUMENTATION_REVIEW_INVALID` | `--review`의 검토 유형을 인식하지 못합니다. `ai_verified` 또는 `human_reviewed`를 지정하세요. |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | `--status`가 알 수 없는 상태입니다. [상태 목록](/ko/authoring/documentation-tracking/#상태)을 확인하세요. |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | `documentation.lock.json`이 손상됐거나 엔터티가 중복됐거나 언어가 설정과 다릅니다. 직접 편집하지 말고 이력에서 복원한 뒤 `docara documentation accept`로 변경을 승인하세요. |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | `docara documentation linkage`를 실행했지만 `linkage`가 있는 소스가 없습니다. `documentation_tracking.sources`에서 해당 소스에 `linkage`를 추가하세요. |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | SIMAI Framework 컴포넌트 목록, 변경 보고서 또는 변경 이력의 형식이나 위치가 잘못됐거나 파일이 손상됐습니다. 릴리스의 `simai.framework.unit-inventory`, `simai.framework.unit-change-report` 또는 `simai.change-journal`을 수정 없이 복사하세요. |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | `linkage.usage`의 사용 기록이 `simai.framework.unit-usage` 버전 1 형식과 다릅니다. 메시지에 나열된 필드를 수정하세요. |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | 문서를 마지막으로 맞춘 릴리스를 알 수 없습니다. 해당 릴리스의 컴포넌트 목록을 `linkage.since`로 지정하거나 `linkage.usage`를 설정하세요. |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | `documentation_tracking.sources`에 `page_sources` 공급자가 두 번 이상 있습니다. `page_sources` 소스를 하나만 두고 섹션은 `routes` 필드로 지정하세요. |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | 페이지 `sources`의 경로가 `page_sources` 소스의 `roots`에 정의되지 않은 루트 이름으로 시작합니다. 페이지의 루트 이름을 고치거나 `roots`에 루트를 추가하세요. |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | `sources`의 파일이 심볼릭 링크를 통해 루트 밖으로 이어지거나 링크가 끊어졌습니다. 루트 안의 실제 파일을 지정하세요. |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | `sources`의 경로가 디렉터리를 가리킵니다. 파일을 나열하거나 `folder/*.js` 같은 패턴을 사용하세요. |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | 경고: `roots`의 루트 디렉터리가 없어 그 아래의 모든 파일이 `missing` 상태가 됩니다. 사이트 옆에 소스를 두거나(예: 저장소 복제) 루트 경로를 고치세요. |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | 경고: 번역 페이지에 `sources`가 지정되어 있습니다. 소스는 원본 언어 페이지만 선언하며 번역은 번역 추적으로 원본을 따릅니다. `sources`를 `source_locale` 페이지로 옮기세요. |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | `sources`가 없는 페이지를 승인하려고 합니다. front matter에 `sources`를 추가하거나 `--exclude-reason "…"`으로 페이지를 제외하세요. |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | `sources`의 경로 중 파일과 일치하지 않는 것이 있는 상태에서 페이지를 승인하려고 합니다. 경로를 고치거나 파일을 복원한 뒤 `accept --dry-run`을 다시 실행하세요. |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | `documentation_tracking.strict_sections`의 섹션에 `changed` 또는 `missing` 상태의 페이지가 있어 빌드와 `docara documentation status`가 중단됩니다. 표시된 페이지를 수정하고 `docara documentation accept`로 승인하거나 `strict_sections`에서 섹션을 제거하세요. |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | `linkage.inventory`가 `simai-framework.lock.json`에 고정된 릴리스의 목록이 아니라는 경고입니다. 고정된 릴리스의 목록을 사용하세요. |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | `.docara/documentation-plans/`의 계획이 해시와 다르거나 손상됐거나 이미 존재합니다. `--dry-run`의 정확한 `plan_id`를 전달하거나 계획을 다시 만드세요. |
| `DOCUMENTATION_PLAN_STALE` | `--dry-run` 실행 후 페이지나 소스가 달라졌습니다. `--dry-run`을 다시 실행하고 새 계획을 적용하세요. |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | 페이지나 소스 파일이 링크이거나 프로젝트 밖에 있습니다. 프로젝트 안의 일반 파일로 교체하세요. |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | 권한이 없거나 경로가 링크를 통과하거나 기존 경로와 대소문자만 달라 파일을 쓸 수 없습니다. 경로나 권한을 수정한 후 다시 시도하세요. |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | 고정한 SIMAI Framework가 추적용 설명을 제공하지 않아 Docara가 자신에게 포함된 Framework 규칙에서 설명을 생성했다는 경고입니다. 별도 조치는 필요 없습니다. Framework가 자체 설명을 제공하는 버전으로 바뀌면 사라집니다. |

## 로컬 MCP

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | 클라이언트가 Docara에 없는 메서드나 도구를 호출했습니다. `tools/list`로 목록을 확인하고 반환된 도구만 호출하세요. |
| `MCP_WRITE_CAPABILITY_REQUIRED` | MCP가 읽기 전용이라 계획을 적용할 수 없습니다. 계획을 검토한 뒤 로컬 MCP를 `--allow-writes`로 다시 시작하세요. |

## 관련 문서

- [개발자 및 AI 에이전트 SDK](/ko/development/developer-sdk/)
- [CLI 명령어](/ko/reference/cli/)
- [문서 최신성](/ko/authoring/documentation-tracking/)
- [오류 코드](/ko/reference/errors/)
