---
description: "프로젝트 루트, 경로, 설정 상속, 단일 페이지 빌드와 결과 파일에 관한 빌드 오류 코드 및 해결 방법입니다."
tags: [오류, build, 페이지, 경로, 빌드-폴더]
---

# 빌드 오류

다음 오류는 `build`, `serve` 또는 단일 페이지를 다시 만드는 `build --page` 명령이 프로젝트를 읽고 결과를 기록할 때 발생합니다. 페이지 본문에 관한 오류는 [페이지와 Markdown 오류](/ko/reference/errors/content/)를 참고하세요.

## 프로젝트 루트와 경로

프로젝트 루트는 `docara.json`이 있는 폴더입니다. 설정의 모든 경로는 이 폴더를 기준으로 작성합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | 프로젝트 폴더가 없거나 읽을 수 없습니다. **해결 방법:** `docara.json`이 있는 폴더에서 명령을 실행하거나 그 경로를 지정하세요. |
| `ROOT_PATH_INVALID` | 프로젝트 경로가 비어 있거나 `..`가 들어 있습니다. **해결 방법:** 상위 디렉터리로 이동하지 않는 경로를 지정하세요. |
| `ABSOLUTE_PATH_FORBIDDEN` | 설정에 `/Users/…/content` 같은 절대 경로가 있습니다. **해결 방법:** `content/ko`처럼 프로젝트 루트를 기준으로 한 상대 경로를 지정하세요. |
| `RELATIVE_PATH_INVALID` | 경로가 비어 있거나 역슬래시 `\`가 들어 있습니다. **해결 방법:** `content/ko`처럼 `/`로 구분한 경로를 지정하세요. |
| `PORTABLE_FILE_READ_FAILED` | 페이지 파일을 읽을 수 없습니다. **해결 방법:** 파일이 존재하고 읽기 권한이 있는지 확인하세요. |

## 설정 단계

설정은 `docara.json`, `section.json`, `<page>.page.json`의 값을 결합합니다. 상속된 설정을 초기화하는 방법은 [사이트·섹션·페이지 설정](/en/settings/levels-and-inheritance/#inheritance-order)을 참고하세요.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | 설정 파일이 JSON 객체가 아닌 배열 또는 문자열 등입니다. **해결 방법:** 파일이 `{`로 시작하고 `}`로 끝나는 객체인지 확인하세요. |
| `RESET_DIRECTIVE_INVALID` | `$reset` 값이 `true`가 아니거나 `$value` 외의 키가 함께 있습니다. **해결 방법:** 다른 키 없이 `{"$reset": true}` 또는 `{"$reset": true, "$value": {…}}`로 작성하세요. |

## 단일 페이지 다시 빌드하기

`docara build --page /ko/section/page/`는 기존 전체 빌드에서 한 페이지만 다시 만듭니다. 전체 빌드가 오래됐거나 다른 페이지에도 영향을 주는 변경이 있으면 서로 다른 버전의 결과가 섞이지 않도록 명령을 중단합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | 공개 페이지 주소 형식이 잘못됐습니다. **해결 방법:** `/ko/components/inline/badge/`처럼 앞뒤에 `/`를 붙이세요. |
| `PORTABLE_PAGE_NOT_FOUND` | 페이지를 새로 추가하거나 이름을 변경하여 마지막 전체 빌드에 해당 주소가 없습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | 기존 빌드의 대상 환경이 다릅니다. **해결 방법:** 필요한 환경으로 전체 빌드를 실행한 뒤 개별 페이지를 다시 빌드하세요. |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | 전체 빌드 이후 Docara 또는 의존성 버전이 바뀌었습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | 전체 빌드 이후 사이트 테마가 바뀌었습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | `examples/`의 공통 예제가 바뀌었습니다. 다른 페이지도 이 예제를 사용할 수 있습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | 기존 빌드에 필요한 페이지 정보가 없거나 페이지 주소가 바뀌었습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | 컴포넌트 카탈로그, 역링크, 검색, 예제 등의 공통 데이터가 없거나 손상됐습니다. 이전 버전의 빌드 또는 중단된 빌드에서 발생할 수 있습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | 기존 빌드를 임시 폴더로 복사할 수 없습니다. **해결 방법:** 디스크 여유 공간과 빌드 폴더 권한을 확인한 뒤 다시 시도하세요. |

## 빌드 결과의 파일과 주소

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | 콘텐츠 파일이 `_docara/` 같은 내부 파일이나 페이지와 같은 주소에 놓입니다. **해결 방법:** 파일 이름을 바꾸거나 `assets/`로 이동하세요. |
| `PORTABLE_ASSET_SOURCE_COLLISION` | 페이지가 참조하는 루트 `assets/`의 파일과 언어 폴더의 다른 파일이 같은 주소에 놓이지만 내용이 다릅니다. **해결 방법:** 한쪽 파일 이름을 바꾸세요. |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | 페이지가 참조하는 `/assets/` 파일이 없거나 심볼릭 링크 또는 하드 링크입니다. **해결 방법:** `assets/`에 일반 파일을 넣은 뒤 다시 빌드하세요. |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | 파일이 속한 언어 폴더와 빌드 언어가 다릅니다. **해결 방법:** `docara.json`에서 각 언어의 `content_root`를 확인하고 올바른 폴더에 파일을 넣으세요. |

## 빌드 디렉터리 기록 및 교체

Docara는 임시 폴더에서 빌드한 뒤 새 결과가 완성되면 기존 결과를 교체합니다. 교체에 실패하면 이전 빌드를 복원합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | 빌드 디렉터리가 프로젝트 밖에 있거나 이름이 `build`나 `build_*` 형식이 아닙니다. **해결 방법:** 프로젝트 안의 `build_<환경>`에 빌드하세요. |
| `DESTINATION_SYMLINK_FORBIDDEN` | 빌드 디렉터리가 심볼릭 링크입니다. **해결 방법:** 일반 폴더로 교체하세요. 다른 위치에 게시하려면 완성된 빌드를 복사하세요. |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | 빌드 디렉터리가 원본 폴더와 같거나 `content/`와 같은 원본 폴더 안에 있습니다. **해결 방법:** 별도의 `build_<환경>` 디렉터리를 지정하세요. |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | 빌드 또는 빌드 기록 디렉터리가 심볼릭 링크입니다. **해결 방법:** 일반 폴더로 바꾸고 다른 위치에 게시할 때는 완성된 빌드를 복사하세요. |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | 새 빌드로 교체하지 못해 기존 빌드를 복원했습니다. **해결 방법:** 디렉터리 권한을 확인하고 파일을 사용 중인 프로그램을 닫은 뒤 다시 시도하세요. |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | 새 빌드로 교체하지 못했고 기존 빌드도 복원하지 못했습니다. **해결 방법:** 새로운 전체 빌드가 성공할 때까지 결과를 게시하지 마세요. |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | 빌드는 완료됐지만 이전 빌드의 임시 복사본을 삭제하지 못했습니다. **해결 방법:** 빌드 디렉터리 옆의 `<빌드 디렉터리>.docara-rollback` 또는 `<빌드 디렉터리>.docara.rollback` 폴더를 직접 지우세요. |
| `DESTINATION_CANDIDATE_INVALID` | 새 빌드의 임시 폴더가 없어졌거나 빌드 기록이 없습니다. **해결 방법:** 한 프로젝트에 빌드 두 개를 동시에 실행하지 말고 다시 빌드하세요. |
| `PORTABLE_BUILD_IN_PROGRESS` | 같은 디렉터리에 빌드가 진행 중입니다. 예를 들어 `serve`와 `build`를 동시에 실행하면 두 번째 빌드는 아무것도 변경하지 않고 멈춥니다. **해결 방법:** 첫 빌드가 끝난 뒤 다시 실행하세요. 옆의 `<빌드 디렉터리>.docara-lock` 파일은 지울 필요가 없습니다. |
| `PORTABLE_BUILD_LOCK_FAILED` | 빌드 실행을 표시하는 `<빌드 디렉터리>.docara-lock` 파일을 열 수 없습니다. **해결 방법:** 프로젝트 디렉터리의 쓰기 권한을 확인한 뒤 다시 시도하세요. |
| `BUILD_PURPOSE_UNSUPPORTED` | `verify-static`이 `serve` 등으로 만든 게시용이 아닌 빌드를 검사하고 있습니다. **해결 방법:** `docara build production`으로 사이트를 빌드한 뒤 해당 결과를 검사하세요. |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | 빌드의 내부 보고서를 쓸 수 없습니다. **해결 방법:** 디스크 여유 공간과 쓰기 권한을 확인한 뒤 다시 시도하세요. |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | 페이지 용량 보고서를 만들 때 페이지나 리소스를 분석할 수 없습니다. 파일이 없어졌거나 `base_url` 밖을 가리키거나 링크로 바뀌었습니다. **해결 방법:** `docara.json`의 `base_url`과 프로젝트 템플릿의 파일 링크를 확인하고 전체 빌드를 실행하세요. |

## 관련 문서

- [오류 코드](/ko/reference/errors/)
- [CLI 명령어](/ko/reference/cli/)
- [사이트·섹션·페이지 설정](/en/settings/levels-and-inheritance/)
