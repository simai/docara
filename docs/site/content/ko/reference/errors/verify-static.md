---
description: "verify-static의 링크·프래그먼트, 중복 ID, 검색, 언어, 리디렉션 및 빌드 파일 검증 표시와 해결 방법입니다."
---

# 빌드 검증 표시

`docara verify-static`은 완성된 빌드를 검사하고 JSON 보고서를 출력합니다. 각 문제는 `broken` 목록에 하나의 항목으로 기록됩니다.

```json
{"page": "ru/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page` — 문제가 발생한 페이지입니다. 빌드 전체에 관련된 문제이면 `@build`입니다.
- `reference` — 페이지 안의 링크 또는 `@`로 시작하는 검증 표시입니다.
- `target` — 링크 대상, 진단 표시 또는 설명입니다.

항목에 `@` 표시가 없으면 일반적인 끊어진 링크입니다. 빌드 결과에 `target`이 가리키는 파일이 없습니다. 원본 Markdown의 링크를 수정하고 다시 빌드하세요. [빌드 검증](/ko/build/verify/)

다음 표시는 대부분 `docara build` 이후 결과 디렉터리가 변경됐거나 다른 Docara 버전으로 빌드된 경우에 나타납니다. 동일한 버전으로 다시 빌드하고 `build_*` 안의 파일은 직접 수정하지 마세요.

## 링크와 프래그먼트

다음 오류는 일반적으로 원본 Markdown을 수정하여 해결합니다.

| 표시 | 원인 및 해결 방법 |
| --- | --- |
| `@missing-fragment` | 페이지에 링크 대상 `#...`이 없습니다. 콜론 뒤에 프래그먼트 이름이 표시됩니다. **해결 방법:** 빌드된 페이지에서 제목의 실제 `id`를 확인하고 링크를 고치세요. 제목이 바뀌면 프래그먼트도 바뀝니다. |
| `@duplicate-html-id` | 한 페이지에 같은 `id`를 가진 요소가 둘 있습니다. 보통 동일한 제목을 두 번 사용한 경우입니다. **해결 방법:** 제목 하나를 바꾸세요. |
| `@unsafe-fragment-encoding` | 프래그먼트의 인코딩이 잘못됐습니다. `%XX`가 깨졌거나 UTF-8이 아닙니다. **해결 방법:** 프래그먼트를 일반 텍스트로 작성하거나 인코딩을 수정하세요. |
| `@unsafe-percent-encoding` | 링크 경로의 `%XX` 인코딩이 잘못됐습니다. **해결 방법:** 링크 경로를 수정하세요. |
| `@unsafe-decoded-path-segment` | 디코딩한 경로에 `/`, `\` 또는 `..`가 나타납니다. **해결 방법:** 구분자를 인코딩하지 않은 일반 경로를 사용하세요. |
| `@outside-root` | 상대 링크가 `../`로 사이트 루트 밖에 나갑니다. **해결 방법:** `/section/page/`처럼 사이트 루트 기준 경로를 작성하세요. |
| `@outside-deployment-base` | `/...`로 시작하는 링크가 `base_url`의 범위를 벗어납니다. **해결 방법:** `base_url`을 확인하거나 사이트 내부 경로를 지정하세요. |
| `@html-fragment-inventory` | 페이지를 분석해 `id` 목록을 만들 수 없습니다. **해결 방법:** 사이트를 다시 빌드하고 오류가 반복되면 보고하세요. |
| `@unreadable` | 빌드의 HTML 파일을 읽을 수 없습니다. **해결 방법:** 파일 권한을 확인하고 다시 빌드하세요. |

## 빌드 결과 파일

| 표시 | 원인 및 해결 방법 |
| --- | --- |
| `@unsafe-artifact-entry` | 빌드 결과에 심볼릭 링크, 하드 링크 또는 특수 파일이 있습니다. **해결 방법:** `assets/`와 콘텐츠에서 해당 항목을 제거하고 다시 빌드하세요. |
| `@build-receipts-in-output` | 게시 디렉터리 안에 내부 디렉터리 `.docara/`가 있습니다. 내부 기록은 빌드 옆에 둡니다. **해결 방법:** 다시 빌드하고 `.docara/`를 게시 디렉터리로 복사하지 마세요. |
| `@html-base-element` | 페이지에 `<base>` 태그가 있습니다. **해결 방법:** 태그를 제거하세요. Docara는 `<base>` 없이 링크를 생성합니다. |
| `@page-build-identity` | 페이지의 언어나 문서 버전 등 내부 메타데이터가 빌드 계획과 다릅니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `@resolved-page-plans` | 빌드된 페이지의 계획이 없거나 손상됐습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `@standalone-examples` | 격리된 예제의 파일이 빌드 기록과 다릅니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `@discovery-files` | `sitemap.xml`, `robots.txt`, `llms.txt`가 기대값과 다르거나 `llms.txt`에 없는 파일을 가리키는 링크가 있습니다. **해결 방법:** 다시 빌드하세요. 별도 스크립트로 생성하는 `discovery.llms_links`의 파일은 검증 전에 준비하세요. |

## 검색, 언어 및 리디렉션

| 표시 | 원인 및 해결 방법 |
| --- | --- |
| `@search-artifacts-missing` | 검색이 활성화됐지만 `_docara/`에 검색 파일이 없습니다. **해결 방법:** 다시 빌드하세요. |
| `@search-artifacts-unexpected` | 검색을 껐지만 검색 파일이나 관련 링크가 남아 있습니다. **해결 방법:** 빈 디렉터리에 다시 빌드하세요. |
| `@search-index-contract` | 검색 색인이 빌드된 페이지와 일치하지 않습니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `@locale-route-contract` | 언어 간 리디렉션이 `locale_routing` 설정과 다릅니다. **해결 방법:** 전체 빌드를 실행하세요. |
| `@redirect-contract` | 리디렉션 페이지가 `redirects.json`과 일치하지 않습니다. **해결 방법:** 전체 빌드를 실행하세요. |

## SIMAI Framework 및 컴포넌트 카탈로그

| 표시 | 원인 및 해결 방법 |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | `_docara/`의 SIMAI Framework 파일이 `simai-framework.lock.json`에 고정된 파일과 다릅니다. **해결 방법:** 사이트를 다시 빌드하세요. `_docara/` 파일은 직접 수정하지 마세요. |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | 빌드 후 사이트의 스타일이나 테마가 변경됐습니다. **해결 방법:** 다시 빌드하세요. |
| `@framework-preload-order`, `@framework-preload-contract` | 페이지에서 SIMAI Framework 파일을 미리 불러오는 순서가 예상과 다릅니다. **해결 방법:** 다시 빌드하세요. |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | 사이트의 컴포넌트 카탈로그 또는 스키마 참조가 Docara 패키지와 다릅니다. **해결 방법:** 프로젝트에 설치된 버전과 같은 Docara로 다시 빌드하세요. |

## 검증 표시 대신 오류 코드가 나타날 때

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | 게시용 빌드 대신 미리보기 디렉터리를 검사했습니다. **해결 방법:** `docara build production`으로 빌드한 뒤 `build_production`을 검사하세요. |
