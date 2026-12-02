---
description: "검색 엔진과 AI 도우미가 Docara 문서를 찾아 인용할 수 있도록 사이트를 설정하고 배포 전에 확인하는 방법입니다."
tags: [seo, geo, 검색, ai, llms, sitemap, robots, json-ld, 공유-카드, share_image]
---

# SEO와 GEO

SEO는 검색 엔진에서 사이트를 찾는 데 도움을 줍니다. GEO(생성형 엔진 최적화)는 ChatGPT, Claude, Perplexity, Alice, AI 답변형 검색과 같은 도구가 문서를 읽고 올바르게 인용할 수 있도록 돕습니다. 사이트의 [공개 주소 site_url](/ko/settings/site-address/#공개-주소-site-url)을 지정하면 Docara가 대부분의 작업을 수행합니다.

## Docara가 자동으로 생성하는 항목

`site_url`을 지정하고 빌드하면 다음 항목이 생성됩니다.

- **사이트맵** `sitemap.xml`에 색인 대상 페이지, 해당 번역, 마지막 수정 날짜(`lastmod`)를 기록합니다.
- **`robots.txt`**는 크롤링을 허용하고 사이트맵 위치를 알려 줍니다.
- **canonical 주소**와 번역 링크(`hreflang`)가 각 페이지에 추가됩니다.
- 검색 결과와 소셜 카드에 사용할 **페이지 설명**이 포함됩니다.
- **공유 카드**에 Open Graph 및 Twitter 카드의 제목, 설명, 이미지가 포함됩니다.
- **schema.org 구조화 데이터**를 JSON-LD로 생성합니다. 사이트, 언어와 수정 날짜를 가진 문서, 섹션의 탐색 경로를 나타냅니다.
- **AI용 파일**을 생성합니다.
  - `llms.txt`는 [llmstxt.org](https://llmstxt.org/) 규약에 따른 사이트 목차입니다.
  - `llms-full.txt`는 기본 언어 페이지의 텍스트를 하나로 모은 파일입니다.
  - 각 페이지의 `index.html` 옆에는 텍스트 버전 `index.md`가 있습니다. 페이지는 `<link rel="alternate" type="text/markdown">`으로 이를 가리킵니다.
- **사이트 루트의 리디렉션 페이지**는 기본 언어로 연결되며 절대 canonical 주소와 `noindex`를 포함합니다.

`site_url`이 없으면 이 항목들은 추가되지 않습니다. 로컬 미리보기 빌드는 그대로 사용할 수 있습니다.

## 작성자가 지정할 항목

1. **공개 주소 `site_url`.** `docara.json`에 지정합니다. [사이트 주소](/ko/settings/site-address/)에서 설명하듯 CI의 배포 단계에서 지정할 수 있습니다.
2. **각 페이지 설명.** 프런트 매터의 `description`에 독자가 얻을 내용을 160자 이내 한 문장으로 작성하세요. 생략하면 첫 문단을 사용하지만 직접 작성하면 페이지 목적을 더 정확하게 전달할 수 있습니다.
3. **공유 이미지.** `branding.share_image`를 생략하면 Docara가 언어별로 사이트 이름, 설명, 주소가 들어간 이미지를 생성합니다. 직접 지정하려면 1200×630 PNG 또는 JPEG를 사용하세요. WebP도 허용되지만 일부 소셜 서비스나 메신저는 표시하지 못합니다. `false`로 끌 수 있고 `section.json`이나 `<page>.page.json`에서 재정의할 수 있습니다. 언어별 콘텐츠 디렉터리에 해당 언어의 이미지를 둘 수 있습니다.
4. **AI용 사이트 설명.** `discovery.description`에 제품을 한두 문장으로 소개하세요. 생략하면 `llms.txt`는 홈페이지 설명을 사용합니다.
5. **AI 크롤러 접근.** `discovery.ai_crawlers`로 지정합니다.

   | 값 | 동작 |
   |---|---|
   | `allow`(기본값) | AI 크롤러의 접근을 허용하며 AI 도우미가 사이트를 인용할 수 있습니다. |
   | `deny` | `robots.txt`에서 GPTBot, ClaudeBot, Google-Extended, PerplexityBot, CCBot 등의 AI 텍스트 수집기를 차단합니다. 일반 검색 엔진의 접근은 유지됩니다. |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Example 제품 문서. 설치, 설정, API를 안내합니다.",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## AI가 읽기 쉬운 페이지 작성

AI 도우미는 페이지를 나눠 읽고 개별 문단을 인용합니다. 다음 원칙을 적용하세요.

- **H1은 하나만 사용하고** 답을 찾기 쉬운 소제목을 작성하세요.
- **섹션의 첫 문장에 답을 쓰고** 세부 설명을 이어 가세요.
- **사이트 전체에서 용어를 일관되게 쓰세요.** 새 용어는 처음 나오는 곳에서 설명하고 용어집에 추가하세요.
- **코드와 명령은 생략 없이 작성하고** 코드 블록의 언어를 지정해 복사한 그대로 사용할 수 있게 하세요.
- **관련 페이지 링크에는 목적지를 설명하는 문구**를 사용하세요. ‘여기’ 같은 표현은 피하세요.

[문서 품질 보고서](/ko/authoring/documentation-quality/)는 설명의 유무와 길이, 제목, 긴 문장, 용어를 검사합니다.

## 사이트 루트

Docara는 사이트 루트(`https://docs.example.com/`)에 기본 언어로 보내는 리디렉션 페이지를 생성합니다. 검색 엔진이 해석할 수 있지만 서버에서 직접 301을 반환하는 편이 안정적입니다. 지원하는 호스팅에서는 [사이트 루트에서 리디렉션](/ko/build/hosting/#사이트-루트에서-리디렉션)의 서버별 예제를 적용하세요.

## 수정 날짜

페이지의 날짜는 원본 파일을 마지막으로 변경한 Git 커밋 시각입니다. `sitemap.xml`의 `lastmod`, 구조화 데이터의 `dateModified`, `_docara/page-metadata.json`에 기록합니다.

CI 빌드에서 Git 기록을 읽을 수 있어야 합니다. GitHub Actions의 `actions/checkout` 단계에 `fetch-depth: 0`을 지정하세요. 그렇지 않으면 모든 페이지 날짜가 마지막 커밋 날짜로 표시됩니다. 소스가 Git 밖에 있으면 날짜 없이 빌드합니다.

## 배포 전 확인

1. `site_url`을 설정해 빌드한 뒤 `verify-static`으로 `sitemap.xml`, `robots.txt`, `llms.txt`와 각 파일의 링크를 검사합니다.
2. `docara qa report`를 실행하고 비어 있거나 너무 길다고 표시된 페이지 설명을 수정합니다.
3. 브라우저에서 `llms.txt`와 `llms-full.txt`를 열고 텍스트만 읽어도 어떤 사이트인지 알 수 있는지 확인합니다.
4. 메신저나 [공유 카드 검증 도구](https://www.opengraph.xyz/)에서 카드를, [Rich Results Test](https://search.google.com/test/rich-results)에서 구조화 데이터를 확인합니다.
5. Yandex Webmaster와 Google Search Console에 `sitemap.xml`을 제출합니다.

## 관련 문서

- [사이트 주소와 검색 엔진](/ko/settings/site-address/) — `sitemap.xml`, `robots.txt`, `llms.txt`의 내용
- [브랜드와 테마](/ko/settings/branding-and-theme/) — 로고와 공유 이미지
- [docara.json 필드](/ko/reference/docara-json/)
