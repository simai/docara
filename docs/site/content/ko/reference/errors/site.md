---
description: "리디렉션, 언어, lang.json, 검색, 효과, 404 페이지, 주소, 테마, 브랜드 및 포털 설정의 오류와 해결 방법입니다."
---

# 사이트 설정 오류

`docara.json`, `redirects.json`, `lang.json` 및 사이트 전체에 적용되는 설정의 오류입니다. 각 필드는 [사이트 설정 참조](/ko/reference/docara-json/)를 참고하세요.

## 리디렉션

`redirects_file`에 지정한 파일(보통 `redirects.json`)에서 리디렉션을 설정합니다. 각 항목은 `{"from": "old/path", "to": "new/path"}` 형식이며 경로 앞에 `/`를 붙이지 않습니다. [리디렉션](/ko/authoring/redirects/)

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | `redirects_file`에 절대 경로나 `..`가 있습니다. `redirects.json`처럼 프로젝트 안의 파일을 지정하세요. |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | 파일이 없거나 읽을 수 없습니다. 이름과 읽기 권한을 확인하세요. |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | 파일 경로가 심볼릭 링크를 통과합니다. 링크를 실제 파일로 교체하세요. |
| `PORTABLE_REDIRECT_JSON_INVALID` | 유효한 JSON 파일이 아닙니다. 문법을 수정하세요. |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | 파일 내용이 객체가 아닙니다. `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}` 형식으로 작성하세요. |
| `PORTABLE_REDIRECT_RECORD_INVALID` | `redirects`의 항목이 객체가 아닙니다. 항목마다 `{"from": "...", "to": "..."}` 형식을 사용하세요. |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | 같은 이전 주소를 두 번 지정했습니다. 하나만 남기세요. |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | 자기 자신이나 다른 리디렉션을 대상 주소로 지정했습니다. 모든 리디렉션이 최종 페이지를 바로 가리키게 하세요. |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | 새 주소와 일치하는 페이지가 없습니다. `ko/start/quick-start`처럼 실제 주소를 지정하세요. 언어 접두사를 쓰는 경우 주소에 포함하세요. |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | 새 주소가 실제 페이지와 정확히 일치하지 않습니다. 빌드한 사이트에서 주소를 복사하고 앞뒤의 `/`를 제거하세요. |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | 이전 주소에 아직 페이지가 있습니다. 해당 페이지를 삭제하거나 이름을 바꾸거나 리디렉션을 제거하세요. |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | 이전 주소가 `assets/` 또는 콘텐츠의 파일과 겹칩니다. 다른 주소를 쓰거나 파일을 옮기세요. |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | 리디렉션 페이지를 기록할 수 없습니다. 디스크 공간과 빌드 디렉터리 권한을 확인한 뒤 다시 빌드하세요. |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | 리디렉션을 생성하는 시점에 페이지 주소가 정해지지 않은 내부 오류입니다. 전체 빌드를 실행하고 반복되면 Docara 저장소에 보고하세요. |

## 언어

언어 목록은 `locales`, 언어별 주소는 `locale_routing`에서 설정합니다. [다국어 사이트](/ko/authoring/multilingual-site/)

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `LOCALE_TAG_INVALID` | 언어 코드가 잘못됐습니다. `ko`, `en`, `fr-CA`처럼 BCP 47 태그를 사용하세요. |
| `LOCALE_REGISTRY_EMPTY` | `locales`가 비어 있습니다. 언어를 하나 이상 추가하세요. |
| `LOCALE_DEFINITION_INVALID` | 언어 설명이 객체가 아닙니다. `label`, `direction`, `content_root` 필드를 가진 객체로 작성하세요. |
| `LOCALE_NOT_CONFIGURED` | 페이지 또는 명령이 `locales`에 없는 언어를 참조합니다. 해당 언어를 등록하거나 언어 코드를 수정하세요. |
| `LOCALE_DUPLICATE` | `en-us`와 `en-US`처럼 같은 언어를 다르게 표기해 중복 등록했습니다. 키 하나만 남기세요. |
| `LOCALE_DIRECTION_INVALID` | `direction` 값이 잘못됐습니다. `ltr` 또는 `rtl`을 지정하세요. |
| `LOCALE_CONTENT_ROOT_INVALID` | 언어의 `content_root`가 비어 있습니다. `content/ko`처럼 디렉터리를 지정하세요. |
| `LOCALE_CONTENT_ROOT_OVERLAP` | 두 언어의 디렉터리가 중첩됐습니다. `content/ko`와 `content/en`처럼 분리하세요. |
| `LOCALE_PUBLIC_PREFIX_INVALID` | 주소 접두사에 허용되지 않는 문자가 있습니다. 영문 소문자, 숫자와 하이픈을 사용하세요. |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | 두 언어가 같은 접두사를 사용합니다. 서로 다른 접두사를 지정하세요. |
| `LOCALE_FALLBACK_INVALID` | 대체 언어가 문자열이 아닙니다. `["en"]`처럼 문자열 배열로 언어 코드를 지정하세요. |
| `LOCALE_FALLBACK_DUPLICATE` | 대체 언어를 두 번 지정했습니다. 중복을 제거하세요. |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | 대체 언어가 `locales`에 없습니다. `locales`에 추가하거나 `fallbacks`에서 빼세요. |
| `LOCALE_FALLBACK_CYCLE` | `ko` → `en` → `ko`처럼 대체 언어가 순환합니다. 한 언어의 `fallbacks`를 비워 순환을 끊으세요. |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | `default_locale`에 지정한 언어가 `locales`에 없습니다. 목록에 추가하거나 `default_locale`을 수정하세요. |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | 기본 언어의 `state`가 `published`가 아닙니다. 기본 언어를 게시하거나 게시된 언어를 기본 언어로 지정하세요. |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | `authoring_locale`에 지정한 언어가 `locales`에 없습니다. 목록에 추가하거나 `authoring_locale`을 수정하세요. |
| `LOCALE_STATE_INVALID` | 언어의 `state` 값이 `planned`, `in_progress`, `published` 중 하나가 아닙니다. 이 값 중 하나를 지정하세요. |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | `strategy: default_unprefixed`인데 기본 언어에 접두사가 있습니다. `public_prefix`를 생략하면 언어 코드가 접두사가 됩니다. 기본 언어에 `"public_prefix": ""`를 지정하세요. |
| `DEFAULT_LOCALE_ROOT_COLLISION` | `root: default_locale`인데 기본 언어 페이지가 루트에서 열리지 않습니다. 기본 언어에 `"public_prefix": ""`를 지정하거나 `root: redirect`를 사용하세요. |
| `LOCALE_PREFIX_REQUIRED` | `strategy: prefixed`인데 접두사가 없는 언어가 있습니다. 모든 언어에 `public_prefix`를 지정하세요. |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | `strategy: prefixed`인데 `root: redirect`가 없습니다. `"root": "redirect"`를 지정하세요. |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | `root: redirect`인데 기본 언어의 접두사가 비어 있습니다. 기본 언어에도 접두사를 지정하세요. |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | `locale_routing`이 객체가 아니거나 알 수 없는 값이 있습니다. [언어 및 번역 설정](/ko/reference/docara-json/#언어-및-번역)과 비교하세요. |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | 기존 접두사 없는 주소에 리디렉션을 만들어야 하지만 그 주소를 페이지가 사용합니다. 페이지 이름을 변경하거나 `legacy_unprefixed_redirects`를 끄세요. |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | `strategy: prefixed` 없이 `legacy_unprefixed_redirects: true`를 사용했습니다. `prefixed`에서만 사용하거나 필드를 제거하세요. |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | `locales.missing_page_policy` 값이 `skip`, `error`, `redirect`, `source` 중 하나가 아닙니다. 이 값 중 하나를 지정하세요. |
| `LOCALE_PAGE_MISSING` | 한 언어에 페이지가 없는데 `missing_page_policy`가 `error`입니다. 메시지의 경로에 페이지를 만들거나 `missing_page_policy: skip`으로 설정하세요. |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | 페이지가 모든 언어 디렉터리 밖에 있습니다. 해당 언어의 디렉터리로 옮기세요. |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | 페이지나 섹션 설정의 `locale`이 디렉터리 언어와 다릅니다. `locale`을 제거하거나 수정하세요. |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | 언어 디렉터리에 Markdown 페이지가 없습니다. 페이지를 추가하거나 해당 언어를 `locales`에서 제거하세요. |
| `LOCALE_CANONICAL_URL_MISMATCH` | 페이지 주소가 해당 언어에 속하지 않습니다. 다른 언어 설정 오류가 원인일 수 있습니다. 각 언어의 `public_prefix`와 `content_root`를 확인하세요. |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | 언어 간 리디렉션이 같은 위치에 중복되거나 기록에 실패했습니다. 언어별 주소와 페이지가 겹치지 않는지 확인하고 다시 빌드하세요. |

## 인터페이스 문구(`lang.json`)

문구 전체 목록과 기본값은 [lang.json 인터페이스 문구](/ko/reference/lang-json/#전체-인터페이스-문구)에서 확인하세요.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MESSAGE_NOT_FOUND` | 현재 언어와 대체 언어의 `lang.json`에 필수 문구가 없습니다. 메시지에 `search.placeholder`와 같은 키가 표시됩니다. `lang.json`에 추가하거나 해당 문구가 있는 언어를 `fallbacks`에 지정하세요. |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | 문구 조회 중 내부 오류가 발생했습니다. Docara 저장소에 보고하세요. |
| `CONTENT_LANGUAGE_INVALID` | `lang.json`이 유효한 JSON 객체가 아닙니다. 문법과 구조를 수정하세요. |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | `lang.json`이 심볼릭 링크이거나 언어 디렉터리 밖에 있습니다. `content/<언어>/lang.json`에 일반 파일을 두세요. |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | `lang.json`에 `pages` 등 허용되지 않는 그룹이 있습니다. [인터페이스 문구](/ko/reference/lang-json/)에 나열된 UI 그룹만 사용하세요. |
| `TARGET_LANG_VALUE_INVALID` | 문구가 비어 있거나 280자를 초과하거나 여러 줄이거나 HTML을 포함합니다. 태그 없이 한 줄로 짧게 작성하세요. |
| `READER_PREFERENCES_COPY_MISSING` | 독자 설정 패널의 레이블이 없습니다. 현재 언어나 대체 언어의 `lang.json`에 `reader` 그룹 문구를 추가하세요. |

## 번역

`translation_tracking`을 활성화했을 때 `docara translations` 또는 빌드가 반환하는 코드입니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | 번역 추적이 꺼져 있습니다. `docara.json`에서 `translation_tracking.enabled`를 켜세요. |
| `TRANSLATION_CONFIG_INVALID` | `docara.json`을 JSON으로 읽을 수 없습니다. 문법을 수정하세요. |
| `TRANSLATION_PROJECT_ROOT_INVALID` | 현재 디렉터리가 프로젝트 디렉터리가 아니거나 링크입니다. 실제 사이트 디렉터리에서 명령을 실행하세요. |
| `TRANSLATION_KIND_INVALID` | `--kind` 값이 올바르지 않습니다. `--kind=page` 또는 `--kind=lang`을 사용하세요. |
| `TRANSLATION_STATUS_FILTER_INVALID` | 알 수 없는 상태로 필터링했습니다. `docara translations status` 출력에 있는 상태를 사용하세요. |
| `TRANSLATION_TARGET_LOCALE_INVALID` | 번역 대상 언어가 원문 언어와 같습니다. 다른 언어를 지정하세요. |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale`과 `authoring_locale`이 서로 다른 언어를 가리킵니다. 두 필드 모두에 페이지를 작성하는 언어를 지정하세요. |
| `TRANSLATION_REVIEW_INVALID` | 검토 수준이 잘못됐습니다. `ai_verified` 또는 `human_reviewed`를 사용하세요. |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | 승인할 번역을 지정하지 않았습니다. 키, 키 접두사 또는 상태를 지정하세요. |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | 선택 범위에 검토 전이거나 오래된 번역이 없습니다. 선택 조건을 확인하세요. 이미 승인된 번역일 수 있습니다. |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | 번역 키가 없거나 모호합니다. `docara translations status` 보고서에서 키를 확인하세요. |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | 사유 없이 번역을 제외하려고 했습니다. 제외 사유를 작성하세요. |
| `TRANSLATION_LOCK_PATH_INVALID` | `translation_tracking.lock_file`이 프로젝트 루트의 파일 이름이 아닙니다. `translations.lock.json`처럼 이름만 지정하세요. |
| `TRANSLATION_LOCK_INVALID` | 승인된 번역 파일이 손상됐습니다. 버전 관리 이력에서 복원하세요. |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | 승인 파일의 원문 언어와 `docara.json`이 다릅니다. 기존 `source_locale`을 복원하거나 번역을 다시 승인하세요. |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | `lang.json` 또는 페이지가 UTF-8이 아니거나 프로젝트 밖에 있습니다. 언어 디렉터리 안에 UTF-8로 저장하세요. |
| `TRANSLATION_GENERATED_REGION_INVALID` | 자동 생성 영역의 표시가 짝을 이루지 않거나 중첩됐습니다. `<!-- docara:generated -->`와 `<!-- /docara:generated -->`를 한 줄에 하나씩 짝으로 두세요. |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | 계획 ID가 `--dry-run`의 결과와 다르거나 계획이 변경됐습니다. `--dry-run`을 다시 실행하고 반환한 ID를 적용하세요. |
| `TRANSLATION_PLAN_STALE` | `--dry-run` 후 파일이 변경됐습니다. `--dry-run`을 다시 실행하세요. |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | 디렉터리가 링크이거나 권한이 없어 파일을 쓸 수 없습니다. 프로젝트 디렉터리와 `.docara/`의 권한을 확인하세요. |
| `TRANSLATION_WRITE_COLLISION` | 번역 파일이 이미 존재합니다. 기존 파일을 제거하거나 이름을 바꾸세요. |
| `TRANSLATION_GATE_REPORT_INVALID` | 번역 보고서 없이 `publish-current`를 켰습니다. `translation_tracking.enabled`를 활성화하세요. |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | 한 언어에서 여러 페이지가 같은 `translation_key`를 사용합니다. 각 페이지에 고유한 키를 지정하세요. |

## 언어 추가(`locale add`)

다음 코드는 `docara locale add`에서 반환합니다. 오류가 발생하면 아무 파일도 쓰지 않습니다. [다국어 사이트](/ko/authoring/multilingual-site/)

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `LOCALE_ACTION_INVALID` | 알 수 없는 작업입니다. `docara locale add <코드>`를 사용하세요. |
| `LOCALE_ADD_CODE_INVALID` | `english`, `en_US`처럼 두세 글자의 언어 부분을 가진 BCP 47 태그가 아닙니다. `en`, `de`, `pt-BR`, `zh-Hans` 같은 코드를 사용하세요. |
| `LOCALE_ADD_EXISTS` | 해당 언어가 이미 `locales`에 있습니다. `EN`과 `en`은 같은 언어입니다. 기존 언어의 페이지를 번역하세요. 기본 언어로 변경하려면 `default_locale`을 직접 수정하세요. |
| `LOCALE_ADD_SITE_INVALID` | `docara.json` 검증에 실패했습니다. 메시지에 표시된 원래 오류 코드를 확인하고 `docara validate project`가 통과할 때까지 파일을 수정한 뒤 다시 실행하세요. |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | 포털용 빌드(`portal`)는 언어 하나만 게시합니다. 다른 언어는 별도 사이트로 만드세요. |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | 기본 언어의 페이지가 `content/` 바로 아래에 있어 새 언어 디렉터리를 나란히 둘 수 없습니다. `content/ko/`처럼 `content/<언어>/`로 옮기고 언어의 `content_root`를 수정한 뒤 다시 실행하세요. |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | 새 언어 디렉터리나 `lang.json` 위치에 파일 또는 심볼릭 링크가 있습니다. 충돌하는 항목을 정리하고 실제 디렉터리를 사용한 뒤 다시 시도하세요. |
| `LOCALE_ADD_DIRECTION_INVALID` | `--direction` 값이 잘못됐습니다. `--direction=ltr` 또는 `--direction=rtl`을 사용하세요. |
| `LOCALE_ADD_ROUTE_COLLISION` | 접두사가 없는 기본 언어에 새 언어의 접두사(예: `/en/`)로 시작하는 페이지가 있습니다. 해당 페이지를 옮기거나 이름을 바꾼 뒤 다시 실행하세요. |
| `LOCALE_DEFAULT_HOME_MISSING` | `--default`를 지정했지만 새 언어에 게시된 홈페이지가 없습니다. `content/<코드>/index.md`가 없거나 초안입니다. 홈을 먼저 번역하거나 `--default` 없이 언어를 추가하세요. |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | 리디렉션 파일이 일반 파일이 아니거나 `docara.redirects.v1` 목록으로 읽을 수 없습니다. 파일을 수정하고 다시 실행하세요. |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | 이전 주소가 이미 다른 페이지로 리디렉션됩니다. 메시지에 나온 리디렉션을 제거하거나 수정하고 다시 실행하세요. |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | 기록하는 동안 다른 프로그램이 파일을 변경하여 이전 상태로 복원했습니다. 명령을 다시 실행하세요. |
| `LOCALE_ADD_WRITE_FAILED` | 권한이 없거나 리디렉션 파일을 둘 디렉터리가 없는 등의 문제로 기록에 실패하여 이전 상태로 복원했습니다. 메시지의 경로와 권한을 확인하고 다시 실행하세요. |
| `LOCALE_ADD_TRACKING_DISABLED` | `translation_tracking`이 꺼져 있어 보고서에 새 언어가 나오지 않는다는 경고입니다. `translation_tracking.enabled`를 켜세요. |
| `LOCALE_ADD_PAGES_MISSING` | `missing_page_policy: "error"`이면 새 언어의 모든 페이지가 준비될 때까지 빌드가 중단됩니다. 페이지를 번역하거나 번역 중에만 `"skip"`을 사용하세요. |

## 검색

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | 검색을 켰지만 이 언어의 페이지가 모두 검색 대상에서 제외됐습니다. 하나 이상의 페이지에서 `search.indexed`를 켜거나 해당 언어의 검색을 끄세요. |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | 페이지 주소가 `base_url` 밖에 있습니다. `base_url`과 페이지의 `slug`를 확인하세요. |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | 검색용으로 페이지를 분석할 수 없습니다. UTF-8로 저장하고 메시지에 표시된 위치 주변의 마크업을 수정하세요. |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Docara 패키지의 검색 파일이 없거나 손상됐습니다. `composer install`로 Docara를 다시 설치하세요. |
| `SEARCH_COMPONENT_CALL_INVALID` | 검색에 사용할 컴포넌트 내부 데이터가 손상됐습니다. Docara 저장소에 보고하세요. |

## 배경 효과

`docara.json`의 `effects`와 [히어로](/ko/components/layout/hero/) 블록의 `effect`로 배경 효과를 연결합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `EFFECTS_INVALID` | `effects`가 객체가 아닙니다. `"effects": {"catalogue": "https://.../"}` 형식으로 작성하세요. |
| `EFFECTS_CATALOGUE_INVALID` | 카탈로그 주소가 `https://`가 아니거나 `/`로 끝나지 않거나 커밋에 고정되지 않았습니다. `https://cdn.jsdelivr.net/gh/simai/ui-effects@<커밋>/` 같은 주소를 지정하세요. |
| `EFFECTS_CATALOGUE_REQUIRED` | 페이지가 효과를 사용하는데 `effects.catalogue`가 없습니다. `docara.json`에 `effects.catalogue`를 추가하세요. |
| `EFFECTS_OUTSIDE_CATALOGUE` | 효과의 주소가 `effects.catalogue`의 카탈로그 밖에 있습니다. 연결된 카탈로그 안의 효과를 사용하세요. |
| `EFFECTS_INDEX_INVALID` | `effects.index`가 `.json` 파일을 가리키는 상대 경로가 아닙니다. `catalogue/index.json`처럼 작성하세요. |
| `EFFECTS_INDEX_SHA256_INVALID` | `effects.index_sha256`이 소문자 16진수 64자 형식이 아닙니다. 파일의 SHA-256 체크섬 전체를 복사하세요. |
| `EFFECTS_BOOT_INVALID` | 빌드 후 효과 실행 스크립트가 바뀌었습니다. 다시 빌드하고 빌드 디렉터리의 파일을 직접 수정하지 마세요. |

블록 안에서 사용하는 효과 매개변수의 오류 코드는 [히어로](/ko/reference/errors/content/#hero)를 참고하세요.

## 404 페이지

`not_found.enabled`가 `false`가 아니면 사이트 루트에 `404.html`을 생성합니다. 기본 언어의 `404.md` 또는 `lang.json`의 `error.not_found.*` 문구를 사용합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | 포털 빌드에 `not_found.enabled: true`를 지정했습니다. 404 페이지는 포털이 관리하므로 `docara.json`의 `not_found`를 제거하세요. |
| `PORTAL_FILE_COLLISION` | 포털이 관리하는 `404.html`, `robots.txt`, `sitemap.xml`, `CNAME`, `.nojekyll` 중 하나가 포털 빌드에 들어 있습니다. 콘텐츠에서 해당 파일을 제거하세요. |

## 사이트 주소와 `llms.txt`

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `SITE_URL_INVALID` | `site_url`이 완전한 `http(s)://` 주소가 아니거나 `?`, `#`, 로그인 정보 또는 `..`를 포함합니다. `https://example.com/docs/` 같은 주소를 지정하세요. |
| `SITE_URL_BASE_MISMATCH` | `site_url`의 경로가 `base_url`과 다릅니다. 두 값을 같은 게시 주소에 맞추세요. |
| `DISCOVERY_FILE_COLLISION` | 콘텐츠에 이미 `sitemap.xml`, `robots.txt` 또는 `llms.txt`가 있습니다. 직접 만든 파일이나 `site_url` 설정을 제거하세요. |
| `DISCOVERY_AI_CRAWLERS_INVALID` | `discovery.ai_crawlers` 값이 잘못됐습니다. AI 텍스트 크롤러를 허용하려면 `allow`, 차단하려면 `deny`를 지정하세요. |
| `DISCOVERY_LINK_INVALID` | `discovery.llms_links`의 경로가 안전하지 않습니다. `..`가 없는 `base_url` 기준 상대 경로를 지정하세요. |
| `DISCOVERY_URL_OUTSIDE_BASE` | `llms.txt`의 주소가 `base_url`을 벗어납니다. `base_url`, `site_url`과 링크 경로를 확인하세요. |

## 테마와 브랜드

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `THEME_INVALID` | `theme`가 `color`를 포함하는 객체가 아닙니다. `"theme": {"color": "#0a7d4f"}`처럼 작성하세요. |
| `THEME_COLOR_INVALID` | 색상 형식이 `#rgb`나 `#rrggbb`가 아닙니다. 색상 이름 대신 16진수 코드를 사용하세요. |
| `THEME_CHOICES_INVALID` | `theme.choices`가 비거나 8개를 초과하거나, 선택지에 `id`, `color`, `title`이 빠졌습니다. `id` 중복, 예약값 `site`, 영문 소문자·숫자·하이픈 외의 문자도 오류입니다. `{"id": "forest", "color": "#2e7d32", "title": "숲"}`처럼 수정하세요. |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | `hue`가 0~360, `chroma`가 0~150 범위를 벗어났습니다. 범위 안의 정수를 지정하거나 필드를 생략하세요. |
| `THEME_FRAMEWORK_UNSUPPORTED` | 고정한 SIMAI Framework 버전에 팔레트 생성기가 없습니다. 생성기를 지원하는 버전으로 `simai-framework.lock.json`을 갱신하거나 `theme`를 제거하세요. |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | 팔레트 생성기가 실행되지 않았거나 예상 밖의 결과를 반환했습니다. 빌드 환경에서 Node.js를 사용할 수 있는지 확인하고 다시 빌드하세요. |
| `BRANDING_CREDIT_SITE_ONLY` | `branding.credit`가 `section.json`이나 `<page>.page.json`에 있습니다. `docara.json`으로 옮기세요. |
| `BRAND_ASSET_NOT_FOUND` | 로고, 아이콘 또는 소셜 미디어 이미지를 찾지 못했습니다. 프로젝트 루트 기준 경로를 확인하세요. |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | 파일 경로가 안전하지 않거나 링크를 통과합니다. 파일을 프로젝트 안에 두고 상대 경로로 지정하세요. |
| `BRAND_ASSET_TYPE_FORBIDDEN` | 지원하지 않는 파일 형식입니다. SVG, PNG, JPEG, WebP 또는 ICO를 사용하세요. |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | 소셜 미디어 이미지가 PNG, JPEG, WebP가 아닙니다. 이 중 한 형식으로 저장하세요. |
| `BRAND_ASSET_TOO_LARGE` | 파일이 2MB를 초과합니다. 파일 크기를 줄이세요. |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | `logo` 없이 `logo_dark`를 지정했습니다. 기본 `logo`를 추가하세요. |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | 파일을 읽거나 빌드 결과로 복사하지 못했습니다. 파일 권한과 디스크 여유 공간을 확인하세요. |

## 머리글 메뉴와 독자 설정 패널

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | `header_navigation.enabled: true`인데 `items`가 없습니다. `items`에 링크를 추가하거나 메뉴를 끄세요. |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | 링크가 8개를 초과합니다. 최대 8개만 남기세요. |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | 링크 형식이 잘못됐거나 `id`가 중복됐습니다. 각 링크의 `id`, `label`, `href`를 확인하세요. |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | 알 수 없는 독자 패널 설정입니다. `appearance.theme`, `appearance.font_size`, `appearance.content_width`를 사용하세요. |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | 설정 또는 그룹이 중복됐습니다. 중복 항목을 제거하세요. |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | 설정이 잘못된 그룹에 있습니다. `appearance` 그룹으로 옮기세요. |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | 설정이 그룹과 `hidden_fields`에 모두 있습니다. 한 곳에만 두세요. |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | 그룹, 숨길 설정 목록 또는 `view`의 형식이 잘못됐습니다. [사이트 설정](/ko/reference/docara-json/#메뉴-읽기-및-검색)에서 `reader_preferences`를 확인하세요. |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | 독자 설정의 기본값이 허용 목록에 없습니다. 해당 설정의 허용값 중 하나를 지정하세요. |

## 포털용 빌드

[포털용 빌드](/ko/build/portal/)에서 자세히 알아보세요.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PORTAL_INVALID` | `portal`이 객체가 아닙니다. `product`와 `home_url`을 포함한 객체로 작성하세요. |
| `PORTAL_PRODUCT_INVALID` | `portal.product` 형식이 잘못됐습니다. 영문 소문자로 시작하고 영문 소문자, 숫자, 하이픈만 사용하세요. |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | `home_url`이 `https://` 주소가 아니거나 `?` 또는 `#`를 포함합니다. `https://simai.io/ko/` 같은 주소를 지정하세요. |
| `PORTAL_HOME_LABEL_INVALID` | `home_label`이 비었거나 80자를 초과합니다. 1~80자의 레이블을 작성하세요. |
| `PORTAL_SITE_URL_REQUIRED` | `site_url`이 없습니다. 포털에 게시할 사이트의 전체 주소를 지정하세요. |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | 포털 빌드에 둘 이상의 언어가 있습니다. 언어별로 따로 빌드하세요. |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | `locale_routing.strategy`가 `default_unprefixed`가 아닙니다. 언어가 포털 경로에 포함되므로 `default_unprefixed`를 지정하세요. |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | `portal` 또는 `docara.json`이 없는 사이트에서 `docara portal-artifact`를 실행했습니다. `portal`을 설정한 사이트 디렉터리에서 실행하세요. |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | 빌드 디렉터리나 `index.html`이 없습니다. 먼저 `docara build`를 실행하세요. |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | 빌드에 링크, 읽을 수 없는 파일 또는 지나치게 긴 이름이 있습니다. 긴 경로를 줄이고 다시 빌드하세요. |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | 포털의 Docara 빌드로 예상한 형식과 페이지가 다릅니다. 사이트를 다시 빌드하고 결과 파일은 직접 수정하지 마세요. |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | 압축 파일을 만들 수 없거나 Docara 설치가 손상됐습니다. 압축 파일을 저장할 디렉터리를 확인하고 Docara를 다시 설치하세요. |
