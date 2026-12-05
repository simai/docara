---
description: BCP 47 태그로 여러 언어를 등록하고 언어별 주소, 쓰기 방향, 번역 상태 및 인터페이스 문구를 관리하는 방법입니다.
tags: [i18n, l10n, 번역, 번역본, 현지화, 다국어, 언어, 로캘]
---

# 다국어 사이트

Docara 사이트에는 원하는 수의 로캘을 BCP 47 태그로 선언할 수 있습니다. 예를 들면 `ar`, `zh-Hans`, `fr-CA`, `sr-Latn-RS`입니다. 로캘마다 Markdown 디렉터리, 공개 주소 접두사, 쓰기 방향, 공통 인터페이스 문구를 찾을 대체 언어 순서를 지정합니다. 명령 하나로 등록한 모든 로캘을 빌드합니다.

아래 예제의 사이트 기본 언어는 영어이며 `/en/`에 게시합니다. 문서는 러시아어(`/ru/`)로 작성하고 영어와 아랍어(`/ar/`)로 번역합니다. `/`는 항상 기본 로캘로 리디렉션됩니다.

## 1. 언어별 콘텐츠 구조 맞추기

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

원본 언어의 최소 페이지 예시인 `content/ru/index.md`입니다.

```markdown
# 문서

설치 안내서부터 시작하세요.
```

다른 언어의 페이지도 같은 상대 경로에 작성하세요. `index.md`와 `guide/install.md`처럼 상대 경로가 일치하면 `hreflang`과 언어 전환기가 해당 페이지를 연결합니다. Docara는 없는 번역을 추측하지 않습니다.

각 언어에는 ‘검색’, ‘본문으로 이동’, ‘복사’ 등의 인터페이스 문구를 담은 `content/<언어>/lang.json`이 필요합니다. 파일이 없으면 `MESSAGE_NOT_FOUND`로 빌드가 중단됩니다. 영어와 러시아어는 패키지가 제공하는 파일을 복사하세요.

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

다른 언어는 제공된 파일 중 하나를 번역하세요. 대체 언어를 지정하면 일부만 번역해도 됩니다. 누락된 필수 문구는 대체 언어에서 가져오고 나머지에는 내장 문구를 사용합니다(2단계 참고).

## 2. 로캘 선언하기

`docara.json`을 다음과 같은 레지스트리로 교체합니다.

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Русский",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

`fallbacks`의 모든 로캘은 같은 레지스트리에 등록되어야 합니다. 아랍어 `content/ar/lang.json`에서 빠진 필수 문구는 영어 `content/en/lang.json`에서 가져옵니다. 이 방식으로 Markdown 콘텐츠를 번역하지는 않습니다. 오른쪽에서 왼쪽으로 쓰는 언어는 `"direction": "rtl"`을 명시합니다.

상단 메뉴도 언어마다 따로 지정할 수 있습니다. 예를 들어 `content/ru/section.json`에는 러시아어 메뉴 문구를 넣습니다.

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "Быстрый старт", "href": "/ru/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

반면 `content/en/section.json`에는 독립적으로 다른 항목을 지정할 수 있습니다.

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

언어별 메뉴의 항목 수가 같을 필요는 없으며 문구는 자동으로 번역되지 않습니다.

## 3. 번역이 최신인지 확인하기

`translation_tracking`은 경로, 대체 언어, `missing_page_policy`에 영향을 주지 않습니다. 각 번역의 Markdown과 `lang.json`을 원본 언어(`source_locale`, 여기서는 러시아어)와 비교해 보고하며 빌드를 중단하지 않습니다.

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

상대 경로가 같은 페이지는 자동으로 연결됩니다. 경로가 다르면 두 페이지에 같은 `translation_key`를 지정하세요. 비슷한 제목만으로는 연결되지 않습니다. 의도적으로 제외한 항목은 사유와 함께 `translations.lock.json`에 기록합니다.

번역에서는 제목 단계, `:::` 블록과 매개변수, 링크, 표, 목록, 코드 블록 등 페이지 구조를 유지해야 합니다. 구조가 다르면 `structure_mismatch`가 됩니다. 다음 요소는 번역에 맞게 변경할 수 있습니다.

- 제목, 레이블, 문단, 링크 문구
- 내부 링크의 언어와 앵커. 예를 들어 `/ko/start/#절차`와 `/en/start/#steps`, 또는 `#절차`와 `#steps`는 같은 링크로 봅니다.
- 같은 외부 사이트 안의 주소. 예를 들어 `https://semver.org/lang/ko/`와 `https://semver.org/`는 같은 링크로 보므로 독자의 언어로 된 외부 페이지를 연결할 수 있습니다.
- `:::` 블록 매개변수 중 독자에게 보이는 텍스트(`label`, `title`, `alt`, `caption`, `text`), 파일 크기(`file_size`), 선택된 탭(`default`), `src`와 `href` 주소의 언어 부분. `/ru/demo/`와 `/en/demo/`, `inputs.json`과 `inputs.en.json`은 각각 같은 주소로 봅니다.
- 코드 블록 안의 주석과 예시 텍스트. 블록의 개수와 언어만 비교합니다.

번역을 확인한 후 해시에 연결된 계획을 만들고 그 계획의 식별자를 지정해 적용합니다.

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

검토한 항목 여러 개를 한 계획으로 승인할 수 있습니다. `--key`를 반복하거나 키 접두사로 섹션을 지정하거나 필터링된 보고서 전체를 승인하세요.

```bash
# 키 두 개
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# guide/ 섹션 전체
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# translations status --locale=en --status=unverified에 표시되는 모든 항목
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# lang.json 문구
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

선택한 항목 중 `unverified`와 `stale`만 승인 계획에 들어가며 `accepted`에 표시됩니다. 다른 상태(`orphan`, `missing`, `structure_mismatch` 등)는 변경하지 않고 `skipped`에 표시합니다. 계획은 읽은 모든 파일의 해시에 연결되며 같은 명령에 `--apply=<plan-sha256>`을 붙여 적용합니다. 제외 사유(`--exclude-reason`)는 개별 키에만 지정합니다.

명령 사이에 Markdown, `lang.json`, 설정 또는 잠금 파일이 바뀌면 적용이 중단됩니다. `ai_verified`는 AI가 기술적 정확성과 내용을 확인한 번역이며 `human_reviewed`는 별도의 편집 검토 후 지정합니다. 빌더는 AI나 네트워크를 사용하지 않으며 원본을 수정하지 않습니다.

### 자동 생성되는 부분

버전 표시나 코드 참고 문서처럼 스크립트가 생성하는 부분은 본문이 그대로여도 출시 때마다 바뀝니다. 이런 변경 때문에 번역이 오래된 것으로 표시되지 않도록 다음 표시를 각각 독립된 줄에 넣어 범위를 감싸세요.

```markdown
<!-- docara:generated -->
현재 버전: 2.4.1
<!-- /docara:generated -->
```

표시 사이의 내용은 번역의 최신 여부나 페이지 구조 비교에 영향을 주지 않습니다. 이 부분은 각 언어별로 프로젝트의 스크립트가 생성해야 합니다. Docara는 이를 번역하거나 생성하지 않으며 사이트에는 표시 기호가 나타나지 않습니다.

## publish-current 엄격 모드

`report` 모드에서는 모든 번역을 현재 상태 그대로 게시합니다. 오래됐거나 검토 전인 번역을 독자에게 보여 주지 않으려면 엄격 모드를 켭니다.

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

대상 로캘의 페이지마다 다음 규칙이 적용됩니다.

| 번역 상태 | 번역 주소에서 게시되는 내용 |
|---|---|
| `current`, `excluded` | 번역 그대로 |
| `stale`, `unverified`, `structure_mismatch` | 번역 언어로 된 안내와 원본 페이지 |
| `orphan` | 원본이 없으므로 게시하지 않음 |
| `missing` | 기존 `locales.missing_page_policy` 규칙 적용 |
| `duplicate_key` | 게시할 페이지를 결정할 수 없어 빌드 중단 |

번역 주소는 이미 링크, 북마크, 언어 전환기에 쓰였을 수 있고 오래된 번역보다 원본의 내용이 정확하므로 해당 주소에 원본을 게시합니다. 페이지 자체가 없는 경우(`missing`)에는 기존 `missing_page_policy`가 그대로 적용됩니다.

원본 내용이 표시되는 페이지에는 다음 규칙이 적용됩니다.

- 메뉴, 테마, 인터페이스는 대상 로캘(`lang="en"`)로 구성하고 본문과 제목은 원본 페이지에서 가져옵니다.
- `<article>`과 페이지 목차 항목에는 원본 로캘의 `lang`을 지정하고 쓰기 방향이 다르면 `dir`도 지정합니다. 화면 낭독기는 원본 언어 음성으로 내용을 읽고 안내와 인터페이스는 대상 언어로 유지합니다.
- 페이지 시작 부분에 원본 링크가 있는 안내를 표시합니다(아래 예시 참고).
- `<meta name="robots" content="noindex">`와 원본을 가리키는 `canonical`을 지정합니다. 양쪽 페이지의 `hreflang`, 사이트 검색, `sitemap.xml`에서는 제외합니다.

영어의 기본 안내는 “This page is being translated; the original is shown (Русский).”이며 러시아어도 같은 뜻의 안내를 표시합니다. `content/<locale>/lang.json`의 `language.fallback_notice`로 바꿀 수 있습니다. `{source}`에는 원본 페이지 링크가 들어갑니다.

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "This page is being translated; showing the Russian original ({source})."
  }
}
```

`lang.json`에서 상태가 `stale`, `unverified`, `structure_mismatch`인 인터페이스 문구는 원본 로캘의 문구로 대체됩니다. 문구 자체가 없으면 기존 로캘 규칙을 따릅니다.

빌드 출력에서 보류된 항목을 확인할 수 있습니다.

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

같은 목록은 빌드 기록 `build_<environment>.docara/translation-publication.json`에 저장됩니다. `report` 모드의 동작은 그대로입니다.

## 4. 모든 언어 빌드 및 검사하기

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`/`의 리디렉션을 확인한 뒤 `/ru/`, `/en/`, `/ar/`를 확인합니다. 번역으로 연결된 페이지에는 아이콘 버튼 형태의 언어 전환기, 로캘 메뉴, `hreflang`이 작동해야 합니다. 아랍어 페이지의 최상위 HTML 요소에는 `lang="ar"`와 `dir="rtl"`이 있어야 합니다. 검색은 각 항목의 로캘을 기록하므로 다른 언어의 동일한 경로를 혼동하지 않습니다.

## 번역이 없는 경우

`missing_page_policy: "skip"`이고 `content/ar/guide/install.md`가 없다면 아랍어 설치 페이지는 생성되지 않으며 언어 전환기도 존재하지 않는 URL을 가리키지 않습니다. 엄격한 일치를 요구하려면 `"error"`를 선택합니다. 빌드가 중단되고 필요한 파일 경로가 표시됩니다. 러시아어 Markdown을 숨은 대체 페이지로 복사하지 마세요. 번역보다 먼저 주소가 필요하면 `"redirect"` 또는 `"source"`를 선택합니다(아래 참고). 대체 언어의 UI 문구를 사용하면 번역 보고서가 대체 로캘을 따로 표시하며 해당 언어의 번역은 여전히 누락으로 집계합니다.

## 작성 언어, 언어 상태, 리디렉션

이 설정은 SIMAI 공통 현지화 표준을 따릅니다. 페이지는 한 언어로 작성하고 먼저 영어로 번역하며, 독자는 자기 언어의 주소에서 다른 언어로 된 본문을 보지 않습니다.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale`은 페이지를 작성하는 언어입니다. `default_locale`과 달라도 됩니다. 원본을 건드리지 않고 나중에 기본 언어를 영어로 바꿀 수 있습니다. 언어에 자체 `fallbacks` 목록이 없으면 Docara가 영어, 그다음 작성 언어 순으로 체인을 직접 만듭니다. 예시에서 이탈리아어의 체인은 `it → en → ru`, 영어는 `en → ru`입니다. `translation_tracking`을 켠 경우 `source_locale`은 `authoring_locale`과 같아야 합니다.
- 언어의 `state`: `published`(기본값)는 모두에게 표시되는 언어이고, `in_progress`는 미리보기(`docara preview`)에서만 페이지를 빌드하며 일반 빌드에는 포함하지 않습니다. `planned`는 언어를 전혀 빌드하지 않습니다. 게시되지 않은 언어는 언어 전환기, `hreflang`, 사이트맵에 나타나지 않습니다. 기본 언어는 항상 게시 상태여야 합니다.
- `missing_page_policy: "redirect"`: 게시된 언어에 페이지가 없으면 그 주소는 체인에서 해당 페이지가 있는 첫 번째 언어의 같은 페이지로 이동합니다. 예시에서 `/it/guide/install/`은 `/en/guide/install/`로, 영어 페이지도 없으면 `/ru/guide/install/`로 이동합니다. 어느 언어에도 페이지가 없으면 주소도 없으며 서버는 404 페이지로 응답합니다.
- `missing_page_policy: "source"`: 누락된 페이지의 주소는 이동하지 않고, 체인에서 해당 페이지가 있는 첫 번째 언어의 같은 페이지를 그 자리에 표시합니다(`"redirect"`와 같은 방식으로 선택). 메뉴, 헤더, 인터페이스는 주소의 언어(`<html lang="it">`)로 유지되고, 본문에는 원본 언어가 표시되며(`<article lang="en">`), 맨 앞에 주소의 언어로 된 안내와 원본 링크가 나옵니다. 안내 문구는 `lang.json`의 `language.fallback_notice`로, [publish-current 모드](#publish-current-엄격-모드)와 같은 문구입니다. 이 페이지에는 `<meta name="robots" content="noindex">`와 원본을 가리키는 `<link rel="canonical">`이 붙고 `sitemap.xml`, `hreflang`, 사이트 검색에서 제외됩니다. 본문의 상대 링크가 동작하도록 원본 언어의 파일과 이미지를 주소 언어의 접두사 아래에 게시합니다. 빌드 영수증 `resolved-page-plans.json`에서 이 페이지에는 `missing` 상태, 원본 로캘, 원본 파일 경로가 담긴 `translation_fallback`이 있습니다.
- 아직 게시되지 않은 언어의 주소는 기본 언어로 이동합니다. 예시에서 `/de/guide/install/`은 `/ru/guide/install/`로 이동합니다.

Docara는 정적 사이트를 빌드하므로 리디렉션은 `<meta http-equiv="refresh">`, `noindex`, 대상 페이지를 가리키는 canonical 링크가 담긴 작은 HTML 페이지입니다. 이 페이지의 문구는 주소의 언어로 표시됩니다. 따라서 어떤 정적 호스팅에서도 작동하며, 302 응답은 서버 자체에서 설정한 경우에만 가능합니다. 리디렉션은 사이트맵과 `hreflang`에 포함되지 않으며, 빌드는 모든 리디렉션 목록을 다른 빌드 보고서 옆의 `locale-routes.json`에 기록합니다. `locale_routing.root: "redirect"`를 지정하면 사이트 루트 `/`도 같은 방식으로 기본 언어로 이동합니다.

## 언어 처리 방식

### 데이터 구분

- `docara.json`, `section.json`, `*.page.json`과 컴포넌트 카탈로그에는 구조, ID, 매개변수, 관계를 저장합니다.
- Markdown에는 각 로캘에서 번역할 콘텐츠를 저장합니다.
- `content/<locale>/lang.json`에는 반복되는 인터페이스 문구만 저장합니다. 페이지 본문과 컴포넌트 매개변수는 여기에 옮기지 않습니다.
- PHP, JavaScript, 템플릿은 의미에 따라 정의된 메시지 ID를 참조하며 `ru`나 `en`처럼 특정 언어 값을 검사하지 않습니다.

따라서 언어를 추가할 때 생성기에 분기를 만들거나 PHP 코드를 복사할 필요가 없습니다.

### 로캘 레지스트리와 주소

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Русский",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

로캘 키는 정규 BCP 47 태그입니다. `public_prefix`는 주소에만 쓰이므로 태그와 달라도 됩니다. 서로 다른 로캘의 `content_root`가 겹치면 안 됩니다. `locales`, `default_locale`, `locale_routing`은 `docara.json`에서만 지정합니다.

`locale_routing.strategy: "prefixed"`이면 기본 로캘을 포함한 모든 주소에 접두사가 붙습니다. 영어는 `/en/`, 러시아어는 `/ru/`입니다. `root: "redirect"`는 `default_locale`로 이동하는 정적 `/` 페이지를 생성합니다. 각 주소가 언제나 동일한 언어를 나타내도록 브라우저 언어 자동 선택은 사용하지 않습니다. `legacy_unprefixed_redirects: true`는 이전 접두사 없는 주소마다 리디렉션을 생성해 `build_<environment>.docara/locale-routes.json`에 기록합니다. 프로젝트 자체 주소의 리디렉션은 [`redirects.json`](/ko/authoring/redirects/)에 별도로 설정합니다.

기존 프로젝트는 접두사를 바로 도입할 필요가 없습니다. `strategy: "default_unprefixed"`이면 기본 로캘은 접두사 없이 이전 Docara처럼 루트에 게시됩니다. `minimal` 시작 템플릿도 이 방식을 사용합니다. 두 모드 모두 같은 검사를 거치지만 한 설정에서 두 방식의 규칙을 섞을 수 없습니다.

`locales.missing_page_policy: "skip"`은 존재하는 페이지만 게시합니다. `"error"`는 모든 로캘에 같은 주소 집합을 요구하며 누락되면 `LOCALE_PAGE_MISSING`과 필요한 파일 경로를 표시하고 빌드를 중단합니다. `"redirect"`는 누락된 페이지의 주소를 대체 언어로 연결하고, `"source"`는 그 주소에 대체 언어의 페이지를 안내, `noindex`, 원본을 가리키는 canonical 링크와 함께 표시합니다([위](#작성-언어-언어-상태-리디렉션) 참고). 나머지 모드는 다른 로캘의 본문을 가져오지 않습니다.

### 인터페이스 문구와 대체 언어

공통 인터페이스 문구는 `content/<locale>/lang.json`에 저장합니다. Docara에는 코드 복사와 줄 바꿈, 예제의 반응형 미리보기, 글꼴 크기와 페이지 너비, 설정 패널의 ‘설정’과 ‘설정 초기화’, ‘읽기 모드’와 ‘페이지 목차 숨기기’, 히어로 배경 애니메이션 일시 정지와 재생(`effects.pause`, `effects.play`) 문구가 기본 제공됩니다. 내장 언어는 영어와 러시아어입니다. 태그의 기본 언어를 기준으로 `ru`와 `ru-RU`에는 러시아어 문구를, 별도 내장 문구가 없는 로캘에는 영어 문구를 사용합니다.

`lang.json`의 값이 내장값보다 우선하므로 모든 문구를 덮어쓸 수 있습니다. 헤더, 검색, 탐색, 설정 패널의 주요 문구는 필수입니다. 로캘 파일 자체가 없으면 빌드가 중단됩니다. 파일의 일부 항목이 비어 있으면 누락된 필수 문구를 명시적인 `fallbacks` 순서로 찾고 내장 문구가 있는 항목에는 내장값을 사용합니다. 언어 이름으로 대체 언어를 추정하거나 Markdown 페이지를 대체하지 않습니다. 전체 키는 [lang.json 인터페이스 문구](/ko/reference/lang-json/)를 참고하세요.

### 빌드 결과

각 로캘에는 별도의 주소 트리, `lang`, `dir`, 탐색 메뉴와 현지화된 컴포넌트 카탈로그가 생깁니다. 연결된 페이지에는 `hreflang`과 언어 전환기가 표시됩니다. 각 콘텐츠 페이지는 자기 주소를 canonical로 지정하고 `hreflang="x-default"`는 고정된 루트 리디렉션을 가리킵니다. RTL 언어에는 `"direction": "rtl"`을 명시해야 합니다. Docara는 최상위 HTML 요소에 `dir="rtl"`을 추가하며 알려진 언어 목록으로 방향을 추정하지 않습니다.

다른 언어에 대응하는 페이지가 없으면 언어 전환기는 번역 링크를 만들지 않습니다. 같은 상대 경로나 같은 `translation_key`가 있는 페이지끼리만 연결됩니다.

### 번역 상태

`translation_tracking`은 대체 언어, 주소, `missing_page_policy`와 독립적으로 `current`, `stale`, `missing`, `unverified`, `orphan`, `duplicate_key`, `structure_mismatch`, `excluded` 상태를 보고합니다. 기본 `report` 모드는 상태만 보여 줍니다. `publish-current`는 [엄격 모드](#publish-current-엄격-모드)를 참고하세요.

보고서는 각 번역에 SIMAI 표준 표시도 함께 보여 줍니다. `translation_status`는 `machine`(사람이 검토하지 않은 번역), `reviewed`(검토 후 `--review=human_reviewed`로 승인됨), `outdated`(승인 후 원본이 변경됨) 중 하나이며, `translated_at`은 현재 형태의 번역문이 승인된 날짜입니다. 원본의 지문은 `source_sha256`에 저장됩니다.

텍스트 보고서는 언어마다 한 줄로 시작합니다.

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check`는 CI에 적합합니다. 중복 키, 원본이 없는 페이지, 영어 번역이 없는 인터페이스 문구가 있으면 명령이 오류로 종료됩니다. 누락되거나 오래되었거나 불필요한 번역은 보고서에 표시되지만 출시를 막지는 않습니다.

## 언어 추가하기

명령 하나로 언어를 추가할 수 있습니다.

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

`--dry-run`은 파일에 쓰지 않고 변경 사항을 표시합니다. 이 옵션을 빼면 다음 작업을 수행합니다.

1. `docara.json`의 `locales`에 로캘을 추가합니다. 레이블은 해당 언어의 자칭(`English`, `Deutsch`), 쓰기 방향은 언어의 일반적인 방향(아랍어, 히브리어, 페르시아어는 `rtl`), 주소 접두사는 소문자 코드(`fr-CA`는 `fr-ca`)입니다. `--label="Français (Canada)" --direction=ltr`처럼 명시할 수도 있습니다.
2. 기본 언어 디렉터리 옆에 `content/<코드>/`와 `lang.json`을 생성합니다. 영어와 러시아어에는 Docara가 제공하는 파일을 넣습니다. 그 외 언어에는 빈 파일을 만들고 원본 언어를 `fallbacks`에 등록하여 번역할 때까지 원본 문구를 사용합니다.
3. 해당 디렉터리에 페이지가 없으면 원본 언어의 홈페이지를 `draft: true`로 복사합니다. 빌드는 언어별로 페이지가 하나 이상 필요하지만 초안은 게시하지 않으므로 미번역 본문이 사이트에 노출되지 않습니다. 번역을 마친 뒤 `draft: true`를 제거하세요.
4. 번역 추적 설정이 없으면 기존 기본 언어를 원본으로 `translation_tracking`을 켜고 `translations.lock.json`을 생성합니다. `translations status --locale=<코드>` 보고서에서 아직 번역할 페이지를 확인합니다.

다른 페이지는 복사하지 않습니다. 번역은 같은 상대 경로에 생성하고 그 전에는 `missing_page_policy`에 따라 건너뜁니다. 언어 디렉터리에 번역본이 이미 있으면 파일은 그대로 두고 언어만 등록합니다.

### 새 언어를 기본 언어로 설정하기

`--default` 플래그는 해당 언어를 기본 언어(`default_locale`)로도 지정합니다.

```bash
php vendor/bin/docara locale add en --default
```

기본 언어에는 게시된 홈페이지가 필요합니다. 먼저 `content/en/index.md`를 번역하세요. 이 페이지가 없으면 명령이 `LOCALE_DEFAULT_HOME_MISSING`으로 중단됩니다. 이후 다음과 같이 처리됩니다.

- 모든 언어 주소에 접두사를 적용합니다(`strategy: "prefixed"`, `root: "redirect"`). `/`는 `/en/`로 이동하고 이전 기본 언어는 자체 접두사(예: `/ru/`) 아래에 게시됩니다.
- 기존 기본 언어의 접두사 없는 게시 페이지마다 `guide/install` → `ru/guide/install` 같은 규칙을 `redirects.json`에 기록합니다. 이전 링크와 북마크는 같은 언어의 같은 페이지로 연결됩니다. `legacy_unprefixed_redirects`가 만들던 리디렉션도 파일에 옮기고 플래그를 끕니다. 그래야 기본 언어 변경 후에도 기존 링크의 언어가 유지됩니다.
- 기존 기본 언어의 접두사 없는 페이지를 가리키던 리디렉션의 목적지를 새 주소로 수정해 연속 리디렉션을 방지합니다.
- 번역 원본은 기존 언어로 유지합니다. 작성 언어는 그대로이며 독자가 처음 보는 언어만 바뀝니다.

이미 접두사를 사용하며 `legacy_unprefixed_redirects`를 쓰지 않은 사이트는 페이지 주소와 `redirects.json`이 그대로 유지됩니다.

언어 코드가 두세 글자 언어 식별자를 갖는 BCP 47 코드가 아니거나 중복 로캘인 경우, `docara.json`이 검사를 통과하지 못하거나 포털용 사이트인 경우에는 파일을 쓰지 않습니다. 모든 파일을 함께 기록하고 실패하면 이미 기록한 파일까지 원상 복구합니다. 코드는 [사이트 설정 오류](/ko/reference/errors/site/)에서 확인하세요.

언어를 수동으로 추가하는 절차입니다.

1. `locales`에 로캘을 추가합니다.
2. `content_root`와 같은 상대 경로의 Markdown 트리를 생성합니다.
3. 공통 인터페이스 문구를 담은 `content/<locale>/lang.json`을 작성합니다.
4. 파일이 불완전하면 `fallbacks`를 명시합니다.
5. `build`와 `verify-static`을 실행합니다.

## 관련 문서

- [lang.json 인터페이스 문구](/ko/reference/lang-json/) — 파일에 사용할 수 있는 전체 키
- [리디렉션](/ko/authoring/redirects/)
- [메뉴와 섹션](/ko/authoring/navigation/) — 로캘별 상단 메뉴
