---
description: "특정 포털 경로에 배포할 Docara 사이트를 빌드하고 배포 아카이브, 체크섬, 명세 파일을 생성합니다."
---

# 포털용 빌드

포털은 여러 제품을 하나의 사이트(예: `https://portal.example.com/`)에 모읍니다. 각 제품은 `/ko/acme/docs/`처럼 개별 경로를 사용하고 포털은 홈페이지, 언어 접두사, 호스팅 파일을 관리합니다. `docara.json`의 `portal` 설정으로 해당 경로용 사이트를 빌드합니다. `portal-artifact` 명령은 결과를 릴리스 파일 세 개로 묶습니다. 포털은 파일을 내려받아 검증하고 지정한 경로에 배치합니다.

## 설정

포털용 사이트 구성에는 언어 하나, 포털 경로인 `base_url`, 전체 주소인 `site_url`, `portal` 설정이 필요합니다.

```json
{
  "default_locale": "ko",
  "locales": {
    "ko": {
      "label": "한국어",
      "direction": "ltr",
      "content_root": "content/ko",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/ko/acme/docs/",
  "site_url": "https://portal.example.com/ko/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/ko/",
    "home_label": "portal.example.com"
  }
}
```

| 키 | 필수 | 값 |
|---|---|---|
| `portal.product` | 예 | 포털 레지스트리의 제품 식별자. 영문 소문자로 시작하며 영문 소문자, 숫자, 하이픈을 사용합니다. 릴리스 파일 이름에 포함됩니다. |
| `portal.home_url` | 예 | 포털 홈페이지의 절대 `https` 주소. 각 페이지의 머리글이 이 주소를 가리킵니다. |
| `portal.home_label` | 아니요 | 포털 홈페이지 링크의 레이블(최대 80자). 기본값은 `home_url`의 호스트 이름입니다. |

다음 경우에는 오류와 함께 빌드가 중단됩니다.

- `site_url`이 없습니다(`PORTAL_SITE_URL_REQUIRED`).
- 언어가 둘 이상입니다(`PORTAL_SINGLE_LOCALE_REQUIRED`). 각 언어를 해당 포털 경로에 맞춰 별도로 빌드하세요.
- `locale_routing.strategy`가 `default_unprefixed`가 아닙니다(`PORTAL_UNPREFIXED_ROUTING_REQUIRED`). 포털 경로에 언어 접두사가 이미 있으므로 그 아래에서는 접두사를 생략합니다.

`portal`을 지정하지 않으면 일반 사이트로 빌드합니다.

## 빌드 결과의 차이

- 각 페이지의 `canonical`에는 `site_url`과 페이지 경로를 합친 전체 포털 주소가 들어갑니다.
- 머리글은 `portal.home_url`로 연결되는 링크로 시작하며 `data-portal-shell="header"`가 붙습니다. 바닥글에는 `data-portal-shell="footer"`가 붙습니다. 포털은 이 속성으로 공통 레이아웃 적용 여부를 확인합니다.
- `llms.txt`에 페이지와 `_docara/page-metadata.json`의 포털 주소가 기록됩니다. `sitemap.xml`과 `robots.txt`는 포털이 생성합니다.
- 콘텐츠나 리소스가 빌드 루트에 `CNAME`, `.nojekyll`, `robots.txt`, `sitemap.xml` 또는 `404.html`을 추가하려 하면 `PORTAL_FILE_COLLISION` 오류로 빌드가 중단됩니다.
- 없는 주소에 대한 응답은 포털이 제공하므로 [404 페이지](/ko/build/hosting/#404-페이지)인 `404.html`을 만들지 않습니다. 포털용 빌드에서 `"not_found": {"enabled": true}`를 지정하면   `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` 오류가 발생합니다. `404.md`는 일반 페이지 `404/`로 게시됩니다.
- 언어 접두사가 있는 사이트용 링크는 포털 경로 아래의 접두사 없는 페이지로 연결됩니다. 예를 들어 `[빠른 시작](/ko/start/quick-start/)`은 `/ko/acme/docs/`에서 `/ko/acme/docs/start/quick-start/`로 연결됩니다. 루트 기준 링크(`/start/`)도 같은 방식으로 작동합니다.
- 검색 색인, 리소스, 미디어, 예제 프레임은 빌드 결과 안에 있으며 `base_url` 아래에서 제공됩니다.

일반 빌드와 같은 방식으로 포털용 빌드를 생성하고 검증하세요.

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

포털용 `verify-static`은 `llms.txt`가 있고 포털 전용 파일이 없는지 확인합니다. 오류에는 `reference: "@discovery-files"`가 표시됩니다.

## 릴리스 패키지 생성

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

이 명령은 `build_<environment>`(기본값 `build_production`)와 `docara.json`의 `portal` 설정을 읽어 `--output`(기본값 `build_<environment>.portal/`)에 다음 파일을 생성합니다.

| 파일 | 내용 |
|---|---|
| `<product>-<version>-portal.tar.gz` | 정적 사이트. 아카이브 루트에 `index.html`이 있습니다. |
| `<product>-<version>-portal.tar.gz.sha256` | `sha256sum` 형식의 아카이브 SHA-256 체크섬 |
| `<product>-<version>-portal-receipt.json` | `simai.io.portal-artifact` 버전 1 명세 파일 |

`<version>`은 `--product-version`의 값이며 이를 생략하면 `--release`에서 처음의 `v`를 뺀 값입니다.

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

명세 파일 예제

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "ko",
    "base_path": "/ko/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

`files`는 아카이브 내 파일 수, `framework_pair`는 페이지에서 로드하는 SIMAI Framework 조합, `docara_version`은 패키지를 생성한 Docara 버전입니다.

명령은 파일을 쓰기 전에 빌드를 검사합니다. 다음과 같은 경우 `PORTAL_PAGE_INVALID`, `PORTAL_FILE_COLLISION`, `PORTAL_INDEX_MISSING` 또는 `PORTAL_BUILD_LINK` 오류가 발생합니다.

- 빌드에 심볼릭 링크 또는 포털 전용 파일이 있습니다.
- 루트에 `index.html`이 없습니다.
- 페이지에 빌드 언어를 나타내는 `<html lang>`, 비어 있지 않은 `<title>`, 설명, 포털 홈페이지 링크 중 하나가 빠졌습니다.
- 페이지의 `canonical` 주소가 `site_url` 바깥을 가리킵니다.
- 페이지마다 서로 다른 Framework 조합을 로드합니다.

프런트 매터에 `description`이 없으면 첫 문단을 설명으로 사용합니다. 문단도 없으면 프런트 매터에 `description`을 추가하세요. 리디렉션 페이지에는 설명이 필요하지 않습니다. 해당 페이지의 `canonical`은 `base_url` 내부의 최종 주소를 가리킵니다.

## 재현 가능한 아카이브

같은 빌드에서 바이트 단위로 동일한 아카이브가 나오도록 다음 규칙을 적용합니다.

- tar 항목은 경로순으로 정렬하며 디렉터리가 그 내용보다 먼저 옵니다.
- 각 항목의 수정 시간은 0, 소유자는 `root`(0:0)입니다. 권한은 파일 `0644`, 디렉터리 `0755`입니다.
- gzip 헤더에는 파일 이름을 넣지 않고 시간을 0으로, 운영체제를 미지정으로 고정합니다.

압축 바이트는 zlib 구현에 따라 달라질 수 있으므로 같은 플랫폼에서 생성한 아카이브끼리 비교하세요. 프로젝트 CI 등 한 곳에서 배포용 아카이브를 생성하세요. 포털은 명세 파일의 SHA-256으로 해당 아카이브를 고정합니다.

Docara 자체 문서는 3.5.0부터 GitHub Pages에만 배포합니다. Docara 릴리스 워크플로에서는 포털 아카이브를 만들거나 릴리스에 첨부하지 않습니다. 다른 프로젝트는 `portal` 설정과 `portal-artifact` 명령을 계속 사용할 수 있습니다.

내려받은 후 확인하는 명령입니다.

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

두 값이 일치해야 합니다.
