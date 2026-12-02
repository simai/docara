---
description: "정적 사이트의 빌드 과정과 출력 디렉터리, 스타일 및 스크립트 로드, 페이지 후처리, 재현성 검증을 설명합니다."
tags: [빌드, build, 정적-사이트, 재현성, 캐싱]
---

# 사이트 빌드

빌드에는 PHP 8.2 이상, Composer, Node.js 20 이상이 필요합니다. PHP는 Markdown과 설정을 읽고 Node.js는 Composition Recipe 런타임을 실행합니다. Docara는 완성된 HTML을 기록합니다. 고정된 SIMAI Framework 배포본이 Docara 패키지에 포함되어 있어 별도로 받을 필요가 없습니다.

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

`PATH`에 `node`가 없으면 `DOCARA_NODE_BINARY=/path/to/node`로 경로를 지정하세요. 사이트용 npm 의존성을 설치할 필요는 없습니다.

첫 번째 인수는 환경 이름입니다. 기본값은 `local`입니다. 사이트 루트 바로 아래의 `build_<environment>` 디렉터리에 출력합니다.

빌더는 안전한 `build` 또는 `build_*` 디렉터리만 비웁니다. 대상이 심볼릭 링크이거나 루트 밖에 있거나 입력 파일과 겹치면 기존 결과를 지우기 전에 중단합니다.

완성된 사이트를 제공하는 서버에는 PHP, Composer, Node.js가 필요하지 않습니다. 웹 서버는 HTML, CSS, JavaScript만 제공합니다. 일반 사이트를 만들 때는 프로젝트 전용 PHP 코드도 필요 없습니다.

## 생성된 페이지 후처리

`page_transforms`에는 Docara가 사이트를 측정하기 전에 완성된 페이지를 처리할 명령을 지정합니다. 예를 들어 빌드 시 코드 구문을 강조할 수 있습니다. 각 명령은 프로젝트 루트에서 실행되며 마지막 인수로 사이트 디렉터리를 받아 페이지를 직접 변경합니다.

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

모든 명령은 페이지를 기록한 후 성능 보고서와 빌드 기록을 만들기 전에 순서대로 실행됩니다. 따라서 `verify-static`은 실제로 배포할 페이지를 검증합니다. 명령이 0이 아닌 코드로 종료되면 `PORTABLE_PAGE_TRANSFORM_FAILED` 오류로 빌드가 중단됩니다. 빌드가 끝난 후 페이지를 수동으로 변경하면 여전히 검증에 실패합니다.

## 출력 디렉터리의 내용

출력 디렉터리에는 HTML 페이지, 콘텐츠 리소스 사본, Framework 리소스가 있습니다. Docara는 빌드 방법을 설명하는 기록을 옆 디렉터리에 따로 저장합니다. 이 기록은 배포하지 않습니다.

```text
build_production/                  디렉터리 전체를 배포
  index.html
404.html                         존재하지 않는 주소의 오류 페이지
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css   общие стили первого кадра, несколько на страницу
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/           빌드 기록(배포 대상에서 제외)
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

`build_production/`에는 빌드 내부용 파일이 없으므로 그대로 복사할 수 있습니다. `verify-static`, 단일 페이지 빌드 `build --page`, `preview`, `inspect`는 `build_production.docara/`에서 기록을 읽습니다. Docara 3.0.0에서는 출력 내부의 `.docara/`에 기록을 저장했습니다. 기존 디렉터리도 검증할 수 있으며 다음 빌드부터 외부에 기록합니다.

`_docara/vendor/`에는 페이지에 필요한 리소스만 들어갑니다. 다이어그램이 있으면 Mermaid를, 수식이 있으면 KaTeX와 글꼴을 게시합니다. 마크업, 예제 스크립트 또는 사이트 CSS가 Rounded나 Sharp를 요청하면 해당 아이콘 글꼴을 게시합니다. 페이지에서 참조할 때만 전체 `utility.full.css`를 포함합니다. 각 라이브러리의 라이선스도 함께 게시합니다. 기본 아이콘 부분 집합, Outlined 카탈로그, 전체 Outlined 글꼴은 항상 포함합니다. Smart 컴포넌트가 브라우저에서 부분 집합 밖의 아이콘을 선택할 수 있기 때문입니다. `verify-static`은 페이지에서 선택을 다시 계산하며 필요한 파일이 빠졌거나 패키지 원본과 다르면 `@vendor-asset-selection`을 보고합니다.

`_docara/vendor/docara/icon-catalog/`에는 Material Symbols 아이콘의 패밀리(`outlined`, `rounded`, `sharp`), 굵기(`light`, `regular`, `medium`), 채우기별 정적 사본이 있습니다. 사본은 각각 약 0.3MB이며 브라우저는 페이지에 필요한 것만 받습니다. 보통은 Outlined 부분 집합이면 충분합니다. Rounded, Sharp, 다른 굵기나 채우기를 사용하면 3.5~5.3MB인 전체 글꼴 대신 각 조합에 해당하는 사본을 받습니다. 다른 굵기(예: `bold`), `grade`, 광학 크기를 쓴 아이콘만 전체 패밀리 글꼴을 로드합니다.

일반 정적 웹 서버에서 HTML을 제공할 수 있습니다. `base_url`은 배포할 경로 접두사와 일치해야 합니다. 도메인 루트는 `/`, 하위 경로는 `/project/docs/`처럼 지정하세요.

검색 파일은 한 페이지 이상에서 `search.enabled: true`일 때만 생성됩니다. 색인은 출력 디렉터리를 비우기 전에 생성하고 JSON Schema로 검증합니다. 게시되는 페이지의 URL, 언어, 제목, 설명, 탐색 경로, 보이는 본문만 포함합니다. 브라우저는 필요할 때 색인을 로드합니다. 색인과 검색 런타임은 URL 쿼리에 별도의 SHA-256 버전을 사용합니다.

아티팩트 검증은 `resolved-page-plans.json`의 `base_url`을 읽습니다. 일치하는 배포 접두사를 제거하고 빌드 디렉터리 안에서 파일을 찾습니다. 비슷하지만 다르거나 외부에 있는 절대 경로는 거부합니다.

검증기는 매니페스트 스키마가 정확하고 페이지 목록이 비어 있지 않은지 확인합니다. 매니페스트의 `output`과 리디렉션 기록은 실제 모든 HTML 파일과 정확히 일치해야 합니다. 누락, 중복, 추가 파일, 심볼릭 링크, 하드 링크는 거부합니다. 따옴표로 감싼 상대 `href`와 `src`를 브라우저와 검증기가 같은 방식으로 해석하도록 HTML `<base>` 요소도 금지합니다.

`404.html`은 사이트 레이아웃이 적용된 ‘페이지를 찾을 수 없습니다’ 화면입니다. `resolved-page-plans.json`에는 `"not_found": true`가 표시되고 모든 주소는 사이트 루트부터 시작합니다. 검색 색인, `sitemap.xml`, `llms.txt`, `_docara/page-metadata.json`에서는 제외됩니다. 서버 설정은 [404 페이지](/ko/build/hosting/#404-페이지)를 참조하세요.

`redirects_file`이 지정되면 `redirects.json` 기록에 소스 SHA-256, 언어, 문서 버전, `base_url`, 각 리디렉션의 원본·대상 URL과 출력이 기록됩니다. HTML에는 같은 내부 주소를 가리키는 canonical, `noindex`, meta refresh, 눈에 보이는 링크가 있습니다.

로컬 링크의 `#fragment`를 원본 유니코드나 퍼센트 인코딩 형식 모두에서 실제 HTML `id`와 대조합니다. 주요 진단 표식은 다음과 같습니다.

| 표식 | 원인 |
| --- | --- |
| `@duplicate-html-id` | 페이지 안에 같은 `id`가 두 번 이상 나타남 |
| `@missing-fragment` | 로컬 링크가 존재하지 않는 앵커를 가리킴 |
| `@unsafe-fragment-encoding` | 프래그먼트의 퍼센트 인코딩이나 UTF-8이 잘못됨 |

이 중 하나라도 발견하면 검증에 실패합니다.

현재 잠금 파일은 Docara에 필요한 SIMAI Framework 파일을 로컬에 게시합니다. Core, 사용한 유틸리티, 필요한 webpack 및 언어 청크, Inter, Material Symbols, 사용이 승인된 Smart 리소스가 포함됩니다. 페이지 실행 시 CDN에서 받을 필요가 없습니다.

최초 표시 전에 SIMAI Framework의 공통 프로덕션 Asset Planner가 완성된 페이지 HTML을 분석합니다. 동적 로더와 같은 `distr/rule/rule.json` 규칙으로 의존성을 해석하고 정확한 페이지 CSS와 Docara 레이아웃 스타일을 캐스케이드 순서에 맞게 연결합니다.

이 CSS는 콘텐츠 해시를 이름에 넣은 여러 공통 `docara-shell.<sha256>.css`로 게시합니다. 모든 페이지가 준비되면 사이트 전반에서 공통으로 쓰는 CSS는 한 파일로, 자주 함께 쓰는 컴포넌트는 조합별로, 드물게 쓰는 스타일은 작은 개별 파일로 묶습니다. 페이지마다 실제 필요한 파일만 평균 4~6개를 받으므로 50개 안팎을 개별 요청할 필요가 없고 페이지 간 브라우저 캐시도 재사용합니다. 전체 파일 크기는 사이트의 서로 다른 CSS 원본 크기를 합한 값의 두 배 이하입니다.

페이지의 캐스케이드 순서는 유지합니다. 파일은 원본 CSS의 정확한 바이트를 이어 붙인 결과입니다. 두 원본의 순서는 같은 레이어에 겹치는 속성이 없고(단축 속성, 논리·물리 속성, 접두사 별칭은 같은 속성으로 처리), 이름이 같은 `@keyframes`, `@property`, `@font-face` 등의 규칙도 없어 선언에 영향을 줄 수 없을 때만 바꿉니다. 레이어 순서는 먼저 로드하는 Framework의 `core.css`가 결정합니다. 분석할 수 없는 구문은 제자리에 둡니다. 필요한 JavaScript 모듈은 Core 앞에 의존성 순서로 연결하고 `window.SF_PRELOADED`에는 실제 게시한 리소스만 기록합니다. 로더는 이를 중복 로드하지 않고 최초 표시 후 추가된 콘텐츠만 처리합니다.

Docara는 이 공통 빌드 기능의 첫 사용자입니다. 별도의 Framework 컴포넌트 목록을 관리하지 않습니다. 프로덕션 계획을 쓰지 않는 프로젝트는 `sfPath`, `sfSmartPath`, `core.css`, `core.js`를 사용하는 기존 동적 방식으로 작동합니다. 최초 화면에 필요하지만 최종 HTML에서 찾을 수 없는 리소스는 선택 속성 `data-sf-require`에 명시할 수 있습니다.

초기 리소스에는 사용 중인 Inter 및 Material Symbols의 부분 집합도 포함됩니다. 일반 코드 펜스에는 서버가 언어 표시줄을 미리 생성합니다. 높이와 배치는 나중에 복사 기능이 활성화된 도구 모음과 같습니다. 본문은 즉시 보이며 뒤늦게 컴포넌트를 등록해도 전체 레이아웃이나 코드 블록의 크기가 바뀌지 않습니다.

Inter를 받는 동안 Framework는 글자 폭 등 측정값이 호환되는 로컬 대체 글꼴을 사용합니다. 텍스트와 컨트롤의 크기가 유지되어 글꼴 전환 시 머리글, 메뉴, 열이 재배치되지 않습니다. 머리글 높이 고정, 페이지 숨기기, 프로젝트별 캐시는 필요하지 않습니다.

`resolved-page-plans.json`에는 각 HTML별 Framework 리소스 기록이 있습니다. 입력 파일과 SHA-256, JavaScript 순서, 미리 로드할 모듈, HTML 해시, 생성된 CSS의 공개 파일 이름과 연결 순서를 기록합니다. `verify-static`은 최종 HTML로 각 계획을 다시 계산해 잘못된 preload, 변경된 CSS, 누락된 리소스, 오래된 기록, 순서 변경을 거부합니다. 정확한 프로덕션 리소스 모드에서는 `utility.full.css`를 게시하지 않습니다.

정적 호스팅에서는 캐시를 다음과 같이 구분하세요.

- 이름에 SHA-256이 있는 파일은 `Cache-Control: public, max-age=31536000, immutable`을 사용합니다.
- HTML은 `immutable` 없이 `ETag`나 `Last-Modified`로 최신 상태를 확인합니다.

이 방식만으로 임의의 상위 컴포넌트가 지원 대상이 되지는 않습니다. 사용 허용 여부는 매니페스트, 공급자 정책, 고정된 잠금 파일이 결정합니다.

특정 아티팩트와 배포 조건을 별도로 검증한 후 프로덕션 또는 공개 릴리스 준비 여부를 판단하세요.

### 빌드 결과에서 확인할 수 있는 정보

`build_production.docara/resolved-page-plans.json`에는 페이지별 최종 설정과 값의 출처가 기록됩니다. `_docara/component-catalog.json`에는 해당 빌드에서 사용할 수 있는 컴포넌트가 기록됩니다.

## 재현성

Markdown, JSON, Framework 잠금 파일, 생성기 버전이 같으면 재빌드 결과도 바이트 단위로 같아야 합니다.

Docara는 정적 결과에 현재 날짜나 로컬 절대 경로를 기록하지 않습니다. `_docara/page-metadata.json`은 가능한 경우 해당 소스 리비전의 Git 기록을 사용합니다. `.git`이 없는 Composer dist에서는 `updated_at`, `revision`, `author`가 `null`입니다. 압축을 풀거나 파일을 수정한 시간은 공개 결과에 포함되지 않습니다. `build_production.docara/resolved-page-plans.json`에는 페이지마다 다음 정보가 있습니다.

- 최종 설정
- 입력 파일의 순서와 각 SHA-256
- 각 값의 출처
- 정규화된 계획의 해시
- 정규화된 컴포넌트 호출
- 정확한 리소스 계획
- 출력 경로와 공개 URL

검증하려면 빈 디렉터리 두 곳에 각각 빌드하고 트리 해시를 비교하세요. 입력이나 잠금 파일이 바뀌면 그 영향이 관련 계획에 반영되어야 합니다.

검색을 켰다면 `_docara/search-index.json`의 `content_sha256`은 정규화된 문서에서 계산하고 `_docara/search.js`의 쿼리 버전은 런타임 파일의 실제 바이트에서 계산합니다. 콘텐츠와 검색 코드 변경은 독립적으로 캐시를 무효화하며 재현성을 유지합니다.

고정된 Framework 리소스와 `declarative-shell.css`에서 공통 레이아웃 CSS를 만들어 `docara-shell.<sha256>.css`로 게시합니다. 파일 이름은 바이트에서 계산하고 그룹은 전체 페이지의 CSS 집합으로만 결정하므로 동일한 입력은 동일한 결과를 냅니다. Framework 셸 기록에는 각 페이지의 원본 CSS, 연결 파일과 순서, 미리 로드한 모듈, 각 파일 해시가 기록됩니다. 내용이 바뀌면 파일 이름도 바뀝니다. 단일 페이지 빌드 `build --page`는 다른 페이지를 변경하지 않고 게시된 파일을 재사용하며 바뀐 집합에 필요한 파일만 추가합니다. 전체 빌드는 사이트 전체의 그룹을 다시 구성합니다.

리디렉션을 설정하면 `redirects.json`에도 정규화된 항목, 정규화된 원본의 SHA-256, 언어, 문서 버전, `base_url`이 기록됩니다. 입력 JSON의 서식과 항목 순서는 출력에 영향을 주지 않습니다.

## 관련 문서

- [빌드 검증](/ko/build/verify/) — `verify-static`의 검증 항목
- [호스팅 설정](/ko/build/hosting/)
- [로컬 미리보기](/ko/build/local-preview/)
