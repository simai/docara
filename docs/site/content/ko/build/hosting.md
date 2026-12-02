---
description: "build_production을 nginx, Apache, GitHub Pages, Netlify 또는 S3에 배포하는 방법입니다. PHP, Composer, Node.js는 빌드 환경에서만 필요합니다."
tags: [배포, 호스팅, deploy]
---

# 호스팅 설정

`build production`의 결과는 정적 파일입니다. nginx, Apache, GitHub Pages, Netlify, 웹으로 접근할 수 있는 S3 호환 스토리지 등에서 `build_production/`을 그대로 제공할 수 있습니다. PHP, Composer, Node.js는 빌드하는 컴퓨터에만 필요합니다.

## 업로드 전 확인

실제로 올릴 디렉터리를 빌드하고 검증하세요.

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static`은 프로젝트의 PHP 코드를 실행하지 않고 정적 디렉터리를 검사합니다. 매니페스트와 실제 HTML 파일, 로컬 링크와 `#fragment`, HTML `id`의 고유성, 리소스, 검색 색인, 최종 페이지 구성 계획, 리디렉션 페이지, 컴포넌트 카탈로그, SIMAI Framework 리소스, 빌드 기록을 확인합니다. 종료 코드가 0이 아니면 업로드를 중지하세요. [빌드 검증](/ko/build/verify/)을 참조하세요.

`build_production/`의 내용을 변경 없이 모두 올리세요. 바로 옆 `build_production.docara/`의 빌드 기록은 방문자에게 필요 없으므로 업로드하지 않습니다. `file://`에서는 페이지 경로, `base_url`, 검색, 리소스 로드가 제대로 작동하지 않습니다. 로컬에서는 `serve production --no-build`로 확인하세요.

## 페이지 경로

각 페이지는 `index.html`이 들어 있는 디렉터리입니다. 예를 들어 `/guides/install/`은 `guides/install/index.html`에 대응합니다. 디렉터리 요청에는 해당 `index.html`을 제공해야 합니다. 대부분의 정적 호스팅은 이렇게 동작합니다.

nginx:

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Apache에서는 `.htaccess`나 가상 호스트 설정에 지정합니다.

```apache
DirectoryIndex index.html
```

## 하위 디렉터리에 배포

사이트 주소가 도메인 루트가 아니라 `https://example.com/docs/`라면 빌드 전에 `docara.json`에서 `base_url`을 지정하세요.

```json
{
  "base_url": "/docs/"
}
```

Docara는 이 접두사를 링크와 리소스, 검색에 적용하고 `verify-static`도 이 경로를 기준으로 검증합니다. Markdown의 `[빠른 시작](/ko/start/quick-start/)`, `header_navigation`의 `href`, 내부 미리보기 주소, `![구성도](/ko/guide/scheme.png)`, `srcset`, 동영상 `poster`처럼 루트부터 작성한 주소에도 접두사를 붙입니다. 같은 콘텐츠를 도메인 루트와 하위 디렉터리에 모두 배포할 수 있습니다. 서버의 `/docs/`에 해당하는 디렉터리에 `build_production/`의 내용을 복사하세요. 빌드 후 링크를 직접 수정하지 마세요. GitHub Pages 프로젝트 주소는 일반적으로 `https://<owner>.github.io/<repository>/`이므로 `base_url`은 `"/<repository>/"`입니다.

## Redirects

`redirects.json`의 각 항목으로 이전 주소에 정적 페이지를 생성합니다. 예를 들어 `old/route/index.html`에는 canonical, `noindex`, meta refresh, 새 페이지로 연결되는 링크가 있습니다. 서버에 별도 규칙이 없어도 작동합니다. 호스팅이 HTTP 301을 지원하면 서버 규칙을 추가할 수 있으며 정적 리디렉션 페이지도 그대로 유지합니다. 파일 형식은 [리디렉션](/ko/authoring/redirects/)을 참조하세요.

## 사이트 루트에서 리디렉션

Docara는 루트(`base_url` 아래의 `/`)에 기본 언어 경로(예: `/ko/`)로 보내는 페이지를 만듭니다. 검색 엔진을 위해 절대 canonical과 `noindex`가 설정됩니다. 호스팅이 서버 측 301을 지원하면 아래 규칙 중 하나를 추가해 크롤러가 새 주소를 즉시 받도록 하세요.

- **nginx:**

  ```nginx
  location = / {
      return 301 /ko/;
  }
  ```

- **Apache**는 사이트 루트의 `.htaccess`에 지정합니다.

  ```apache
  RedirectMatch 301 ^/$ /ko/
  ```

- **Netlify와 Cloudflare Pages**는 빌드 루트의 `_redirects` 파일에 지정합니다.

  ```text
  /  /ko/  301
  ```

서버 측 규칙이 없는 호스팅과 로컬 미리보기에서도 동작하도록 정적 리디렉션 페이지를 빌드에 유지합니다.

## 페이지의 텍스트 버전

`site_url`을 지정하면 AI 도우미가 읽을 수 있도록 각 `index.html` 옆에 `index.md`를 만듭니다. 서버는 이 파일을 다운로드 첨부 파일이 아닌 텍스트로 제공해야 합니다. nginx에는 기본 `.md` 형식이 없으므로 다음과 같이 추가하세요.

```nginx
types {
    text/markdown md;
}
```

텍스트 버전과 AI용 파일에 관한 설명은 [SEO와 GEO](/ko/settings/seo-and-geo/)를 참조하세요.

## 404 페이지

빌드는 사이트 루트(`base_url` 아래)에 `404.html`을 생성합니다. 사이트의 머리글, 탐색, 검색, 테마가 적용된 ‘페이지를 찾을 수 없습니다’ 화면입니다. 제목과 짧은 설명, 홈 링크, 검색을 여는 링크가 있으며 JavaScript가 꺼져 있으면 검색 링크도 홈으로 연결됩니다. 사이트 기본 언어(`default_locale`)의 문자열을 사용하며 Docara에는 영어와 러시아어 기본 번역이 있습니다.

서버는 `/ko/a/b/c/`처럼 존재하지 않는 주소에서 이 페이지를 제공합니다. 어떤 깊이에서도 작동하도록 링크, 스타일, 스크립트, 검색 색인 주소는 `base_url`을 포함해 사이트 루트부터 작성합니다.

이 페이지는 `<meta name="robots" content="noindex">`를 사용하며 탐색, 검색, `sitemap.xml`, `llms.txt`, `_docara/page-metadata.json`에 포함되지 않습니다.

### 호스팅에서 사용하기

없는 주소에 대해 서버가 HTTP 상태 코드 404를 유지하면서 `404.html`을 제공하도록 설정하세요.

- **nginx:**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache**는 `.htaccess`나 가상 호스트 설정에 지정합니다.

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages**와 Netlify는 별도 설정 없이 사이트 루트의 `404.html`을 제공합니다.
- **S3 호환 스토리지**에서는 정적 웹사이트 설정에서 오류 문서를 `404.html`로 지정합니다.

하위 디렉터리에 배포하면 경로에 `base_url`을 포함하세요. 예를 들어 nginx와 Apache에서 `/404.html` 대신 `/docs/404.html`을 사용합니다.

### 안내 문구 변경

기본 언어의 `lang.json`에서 `error.not_found.*` 키로 문구를 지정합니다.

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "페이지를 찾을 수 없습니다",
      "message": "페이지가 이동했을 수 있습니다. 홈페이지나 검색에서 다시 찾아보세요.",
      "home": "홈으로",
      "search": "문서 검색"
    }
  }
}
```

내용 전체를 바꾸려면 기본 언어의 콘텐츠 루트에 `404.md`를 만드세요(예: `content/ko/404.md`). 프런트 매터와 컴포넌트를 사용할 수 있는 일반 Markdown입니다. 빌드는 이를 `/ko/404/` 대신 `404.html`로 게시하고 `noindex`를 추가합니다. 탐색, 검색, 탐색 경로, 목차, 이전·다음 링크에서는 제외합니다. 홈 링크와 검색 링크는 직접 작성하세요. `#docara-search`는 기본 404 페이지처럼 검색을 열고, JavaScript 또는 사이트 검색이 꺼져 있으면 홈페이지로 연결됩니다. [로컬 검색](/ko/settings/search/)을 참조하세요.

```markdown
# 페이지를 찾을 수 없습니다

주소를 확인하거나 [홈페이지](/ko/) 또는
[검색](#docara-search)에서 다시 찾아보세요.
```

링크는 `/ko/start/`처럼 루트 기준으로 작성합니다. 빌드가 `base_url`을 추가합니다. 상대 링크와 이미지도 페이지 위치를 `/ko/404/`로 보고 루트 기준 주소로 변환합니다.

### 404 페이지 끄기

```json
{
  "not_found": {
    "enabled": false
  }
}
```

이 기능을 끄면 `404.html` 파일이 생성되지 않습니다. `404.md`가 있으면 일반 `/ko/404/` 페이지로 게시됩니다.

### 다국어 사이트와 포털

서버가 없는 주소마다 같은 파일을 제공하므로 사이트의 `404.html`은 기본 언어로 한 개만 만듭니다. 다른 언어용 `/en/404.html` 등을 별도로 만들지 않습니다. `content/en/404.md`는 일반 페이지 `/en/404/`로 남고 `sitemap.xml`에는 포함되지 않습니다.

포털에서는 포털 자체가 404 응답을 제공하므로 포털용 빌드는 `404.html`을 생성하지 않습니다. `"not_found": {"enabled": true}`를 지정하면 `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` 오류로 빌드가 중단됩니다. [포털용 빌드](/ko/build/portal/)를 참조하세요.

## 캐싱

빌드가 공유하는 리소스는 `<base_url>_docara/`에 한 번만 게시됩니다. 경로에 SHA-256이나 리비전이 들어간 파일은 내용이 바뀌면 주소도 달라지므로 장기간 캐싱해도 됩니다.

- `_docara/docara-shell.<sha256>.css`는 여러 페이지가 공유하는 레이아웃 스타일이며 페이지당 평균 4~6개를 사용합니다.
- `_docara/brand/<sha256>.*`;
- `_docara/vendor/simai-framework/runtime/<revision>/**`.

이 파일에는 `Cache-Control: public, max-age=31536000, immutable`을 사용할 수 있습니다. HTML과 `_docara/search-index.json`, `_docara/search.js`처럼 경로에 해시가 없는 `_docara/` 파일에는 `immutable`을 쓰지 말고 `ETag` 또는 `Last-Modified`로 재검증하세요. 일부 리소스는 버전 매개변수(`?docara_v=…`, `?sf_v=…`)로 구별하므로 CDN 캐시 키에 쿼리 문자열을 포함해야 합니다.

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

하위 디렉터리에 배포할 경우 표현식 앞에 `base_url` 접두사를 추가하세요.

## 예제 파일

격리된 미리보기(`preview=sandbox`)는 고유 주소가 없는 프레임에서 실행되므로 브라우저가 다른 출처로 취급합니다. 이 프레임이 SIMAI Framework 글꼴과 아이콘 이름 목록을 읽으려면 서버가 `Access-Control-Allow-Origin: *` 헤더를 보내야 합니다. 이 헤더가 없으면 아이콘과 Inter 글꼴이 표시되지 않고 아이콘 선택기가 비어 있습니다.

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

해당 헤더는 이 파일에만 필요합니다. GitHub Pages는 모든 파일에 자동으로 제공합니다.

## 플랫폼별 설정

- **GitHub Pages.** GitHub Actions(`actions/upload-pages-artifact`)에서는 `build_production/`을 아티팩트로 업로드하세요. 브랜치에서 게시할 때는 브랜치 루트에 빈 `.nojekyll` 파일을 두세요. 그렇지 않으면 Jekyll이 밑줄로 시작하는 `_docara/` 디렉터리를 건너뜁니다.
- **Netlify 및 유사 서비스.** 게시 디렉터리를 `build_production`으로 지정하세요. 서비스에서 빌드하려면 PHP 8.2 이상, Composer, Node.js 20 이상이 필요합니다. CI에서 빌드와 검증을 마치고 결과를 업로드해도 됩니다.
- **S3 호환 스토리지.** 정적 웹사이트 모드를 켜고 색인 문서를 `index.html`로 설정해 디렉터리 주소에서도 페이지가 열리게 하세요. 앞단에 CDN이 있다면 하위 경로에서도 `index.html`을 제공하는지 확인하세요.

## 업로드 후 확인

루트와 하위 페이지를 열어 스타일, 검색, `#fragment` 링크, 리디렉션 페이지 하나를 확인하세요. 여러 깊이에서 없는 주소를 열어 HTTP 404가 반환되고 스타일과 검색이 적용된 `404.html`이 보이는지 확인하세요. 스테이징 디렉터리와 해시로 배포하고 이전 버전으로 복구하는 절차는 [배포와 롤백](/ko/build/publish/)을 참조하세요.
