---
description: "base_url과 site_url을 설정하고 사이트맵, robots.txt, llms.txt, canonical 주소, 공유 카드, 브라우저 탭 제목이 어떻게 생성되는지 확인합니다."
tags: [site_url, base_url, sitemap, robots, llms, seo, 주소]
---

# 사이트 주소와 검색 엔진

## 기본 경로 base_url

`base_url`은 서버에서 사이트를 제공하는 경로입니다. 도메인 루트에는 `"/"`, 하위 디렉터리에는 `"/docs/"`처럼 지정합니다. 프로덕션 빌드 전에 설정하세요. 생성기가 모든 내부 링크와 파일 주소에 이 경로를 붙이고 `verify-static`이 링크가 경로 안에 있는지 검증합니다.

## 공개 주소 site_url

`site_url`은 출처(origin)와 `base_url`을 합친 사이트의 절대 공개 주소입니다. 경로 부분이 `base_url`과 다르면 `SITE_URL_BASE_MISMATCH` 오류로 빌드가 중단됩니다.

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Docara 문서입니다.",
    "llms_links": [
      {"title": "AI 매니페스트", "path": "ai.json", "description": "기계 판독용 문서 색인"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

`site_url`이 있으면 빌드에서 다음 작업도 수행합니다.

- 사이트 루트(`base_url` 아래)에 `sitemap.xml`, `robots.txt`, `llms.txt`, `llms-full.txt`를 생성합니다.
- 색인 대상 페이지마다 옆에 텍스트 버전 `index.md`를 둡니다.
- 페이지별 `canonical`과 `hreflang`, 리디렉션 페이지의 canonical을 절대 주소로 기록합니다.
- schema.org 구조화 데이터(JSON-LD)를 추가합니다. `WebSite`, `inLanguage`, `dateModified`, 이미지를 포함하는 `TechArticle`(언어별 홈페이지는 `WebPage`), 탐색 경로가 있을 때의 `BreadcrumbList`입니다.
- Open Graph와 Twitter 카드에 `og:title`, `og:description`, `og:url`, `og:type`(언어별 홈페이지는 `website`, 나머지는 `article`), 번역용 `og:locale`과 `og:locale:alternate`, `og:site_name`, `twitter:card`, `og:image`, `twitter:image`를 기록합니다.

**`sitemap.xml`**에는 게시된 색인 대상 페이지의 절대 주소와 마지막 수정 날짜 `lastmod`가 들어갑니다. 날짜는 해당 원본 파일의 마지막 Git 커밋 시각이며 Git 기록이 없으면 생략합니다. 번역된 페이지에는 모든 언어 버전을 가리키는 `xhtml:link hreflang`이 있습니다. 초안(`draft: true`), 프런트 매터에 `noindex: true`가 있는 페이지, 리디렉션, `404.html`, 경로 끝이 `404/` 등 4xx·5xx인 오류 페이지, `publish-current`에서 번역 대신 원문을 표시하는 페이지는 제외합니다.

**`robots.txt`**는 사이트의 크롤링을 허용하고 `sitemap.xml`을 안내합니다. `discovery.ai_crawlers: "deny"`를 지정하면 GPTBot, ClaudeBot, Google-Extended, PerplexityBot, CCBot 등 AI 텍스트 수집기의 접근을 차단하되 일반 검색 엔진의 접근은 유지합니다. 크롤러는 도메인 루트의 `robots.txt`만 읽습니다. GitHub Pages 프로젝트처럼 하위 디렉터리에 배포하면 도메인 루트에서도 같은 파일을 제공하거나 사이트맵을 가리켜야 합니다.

**`llms.txt`**는 [llmstxt.org](https://llmstxt.org/) 규약을 따릅니다. 사이트 이름, 설명(`discovery.description` 또는 기본 언어 홈페이지 설명), 기본 언어의 최상위 메뉴 섹션과 링크·설명, 다른 언어 홈페이지, 기계 판독용 파일(`discovery.llms_links`, `sitemap.xml`, `_docara/page-metadata.json`)을 포함합니다. `llms_links`의 경로는 `base_url`을 기준으로 합니다. 별도 스크립트가 쓰는 `ai.json`처럼 빌드 후 생성하는 파일도 `verify-static`을 실행할 때는 존재해야 합니다.

**`llms-full.txt`**에는 기본 언어의 색인 대상 페이지를 하나의 텍스트 파일로 모읍니다. 페이지별로 제목, 설명, 주소로 시작하며 내부 링크는 절대 주소입니다. 각 HTML 옆의 **`index.md`**는 해당 페이지 하나의 텍스트 버전이며 `<link rel="alternate" type="text/markdown">`으로 연결합니다. Markdown으로 작성한 페이지에 대해서만 생성하며 프런트 매터와 `:::preserved` 블록은 제외합니다. 활용법은 [SEO와 GEO](/ko/settings/seo-and-geo/)를 참조하세요.

`branding.share_image`는 소셜 미디어 공유 이미지입니다. 프로젝트의 PNG나 JPEG(일부 서비스는 WebP 미지원), `"auto"`, `false`를 지정할 수 있습니다. 기본값 `"auto"`에서는 언어별로 사이트 이름, 해당 언어 홈페이지 설명(기본 언어는 `discovery.description`), 주소가 들어간 1200×630 이미지를 생성합니다. PHP의 GD와 FreeType이 필요하며 없으면 생성하지 않습니다. 자동 이미지는 라틴·키릴·그리스 문자만 표시하므로 한국어 문구를 넣으려면 직접 만든 이미지를 지정하세요. `false`로 이미지를 끌 수 있고 `section.json`, `*.page.json`에서 덮어쓸 수 있습니다. `site_url`이 없으면 이미지를 게시하지 않습니다.

`site_url`이 없으면 위 파일과 태그가 생성되지 않습니다. 콘텐츠가 이미 루트에 `robots.txt`, `sitemap.xml`, `llms.txt` 또는 `llms-full.txt`를 제공한다면 `site_url`을 사용한 빌드는 `DISCOVERY_FILE_COLLISION` 오류로 중단됩니다.

`site_url`이 있으면 `verify-static`이 세 파일을 검증합니다. `sitemap.xml`의 urlset 형식, 모든 주소가 `site_url` 아래의 색인 대상 실페이지인지, 해당 페이지가 빠짐없이 들어갔는지, `hreflang`이 올바른 언어 페이지를 가리키는지 확인합니다. `robots.txt`의 내용이 예상과 같고 `llms.txt`의 각 링크가 `site_url` 아래의 빌드 파일을 가리키는지도 확인합니다.

포털 경로 하나에 맞춘 사이트는 `site_url`과 함께 `portal`을 지정합니다. 이때 빌드는 `llms.txt`만 생성하고 `sitemap.xml`과 `robots.txt`는 포털에서 관리합니다. [포털용 빌드](/ko/build/portal/)를 참조하세요.

CI에서는 `base_url`과 `site_url`을 같은 단계에서 지정할 수 있습니다. GitHub Pages에서는 `actions/configure-pages`가 두 값을 제공합니다.

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

여기서 `BASE_PATH`는 `steps.pages.outputs.base_path`, `SITE_URL`은 `steps.pages.outputs.base_url`입니다. <https://simai.github.io/docara/>도 이렇게 빌드합니다.

## 브라우저 탭 제목

페이지의 `<title>`은 ‘페이지 제목 — 사이트 이름’ 형식입니다. 홈페이지처럼 페이지 제목과 사이트 이름이 같으면 한 번만 표시합니다. 예를 들어 `<title>Docara</title>`입니다.

## 관련 문서

- [호스팅 설정](/ko/build/hosting/) — 호스팅별 `base_url` 설정
- [포털용 빌드](/ko/build/portal/)
- [docara.json 주소 및 배포 필드](/ko/reference/docara-json/)
