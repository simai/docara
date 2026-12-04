---
description: "Docara가 사이트, 섹션, 페이지 설정을 합치는 순서와 상속 및 초기화 방식, 적용된 값의 출처를 설명합니다."
tags: [설정, 구성, 상속, reset, docara-json, section-json, page-json]
---

# 사이트, 섹션, 페이지

Docara는 세 단계의 JSON 파일에서 설정을 읽습니다.

| 단계 | 파일 | 적용 범위 |
| --- | --- | --- |
| 사이트 | `docara.json` | 모든 페이지 |
| 섹션 | `section.json` | 디렉터리와 그 아래 모든 페이지 |
| 페이지 | `<page>.page.json` | Markdown 페이지 하나 |

모든 파일에는 `schema`가 필요합니다. 선택 필드 `version`을 지정한다면 값은 `1`입니다. 이는 문서 버전이 아니라 파일 형식의 버전입니다. 알 수 없는 필드, 잘못된 자료형, 비어 있는 스타일 설정, 안전하지 않은 경로가 있으면 빌드가 중단됩니다. 필드별 설명은 [docara.json](/ko/reference/docara-json/), [section.json과 page.json](/ko/reference/section-and-page/)을 참조하세요.

## 단계별로 지정할 수 있는 설정

| 필드 | 사이트 | 섹션 | 페이지 |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json`은 해당 섹션의 개요 페이지와 디렉터리 아래의 모든 페이지에 적용됩니다. Framework 잠금 파일, 콘텐츠 루트, 기본 주소, 언어 레지스트리, 문서 버전, 리디렉션, 프로젝트 네임스페이스는 지정할 수 없습니다. 섹션 설정이 필요하지 않으면 파일을 만들지 않아도 됩니다.

페이지 파일도 선택 사항입니다. `install.page.json`이 없어도 `install.md`는 사이트와 상위 섹션 설정으로 빌드됩니다. 본문은 `<route>.md`에 두세요. `title`, `description`, `tags`, `draft`, `translation_key`는 [Markdown 메타데이터](/ko/authoring/markdown/)에 쓰기 편합니다. 페이지 설정 파일에는 `slug`, 페이지 유형, 메뉴, 레이아웃 등의 모양을 지정합니다. 페이지 이름이 바뀌면 전체를 빌드하고 이전 주소에 [리디렉션](/ko/authoring/redirects/)을 추가해야 합니다.

## 내장 기본값과 프로젝트 템플릿

Docara는 다음 기본값에서 시작합니다.

| 필드 | 내장 기본값 |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

`init` 템플릿은 `docara.json`에 `docs` 유형, 언어, 루트 `base_url`, 브랜드, 컨테이너 `7`, 시스템 테마, 문서 버전, 리디렉션 파일, 검색 활성화, 테마 선택이 있는 독자 설정 패널을 명시합니다. 프로젝트 파일에서 확인하고 변경할 수 있는 값입니다.

## docara.json 예제

```json
{
  "schema": "docara.site.v1",
  "title": "내 프로젝트",
  "preset": "docs",
  "content_root": "content/ko",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ko",
  "locales": {
    "missing_page_policy": "skip",
    "ko": {
      "label": "한국어",
      "direction": "ltr",
      "content_root": "content/ko",
      "public_prefix": "ko",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "내 프로젝트",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

다음은 섹션의 예입니다(`content/ko/guides/section.json`).

```json
{
  "schema": "docara.section.v1",
  "title": "안내서",
  "branding": { "label": "사용자 안내서" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

다음은 페이지의 예입니다(`content/ko/guides/install.page.json`).

```json
{
  "schema": "docara.page.v1",
  "title": "설치",
  "description": "프로젝트 설치 방법입니다.",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## 상속 순서

`content/guides/install.md`의 설정은 다음 순서로 적용합니다.

:::steps
1. Docara 내장 기본값
2. `docara.json`.
3. 루트의 선택적 `section.json`
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. 본문으로 사용하는 Markdown

:::

나중 단계가 명시적으로 지정한 값만 앞 단계의 값을 덮어씁니다. 페이지에 가까운 단계에서는 허용된 필드만 재정의할 수 있습니다. 객체 병합으로 알 수 없는 키가 허용되지는 않습니다.

| 입력 | 결과 |
| --- | --- |
| 필드 생략 | 상속값 유지 |
| 일부 키만 있는 객체 | 객체를 재귀적으로 병합 |
| 배열 | 이전 배열 전체 교체 |
| 스칼라 값 | 이전 값 교체 |
| 스타일 설정의 `{}` 또는 `[]` | 스키마 오류 |
| `{"$reset": true}` | 해당 분기를 빈 객체로 초기화 |
| 다른 키와 함께 초기화 | 분기를 비운 뒤 지정된 값으로 채움 |

상위 값을 다시 사용하려면 더 가까운 단계에서 해당 필드를 삭제하세요. 최종 객체 전체를 하위 단계에 복사하면 값의 출처가 불분명해지고 향후 기본값 갱신이 반영되지 않습니다.

`layout`의 구조 설정은 예외입니다. 초기화 후에도 검증 가능한 페이지 골격을 유지하기 위해 등록된 `layout.key`와 전체 `layout.regions` 맵을 복원합니다. `layout.container`는 새 값을 함께 지정하지 않으면 내장 기본값 `{"max": 7}`로 돌아갑니다. 작성자가 지정했던 레이아웃 값은 제거됩니다.

`examples.fullscreen`, `examples.wrap`, `code.wrap`에도 같은 상속 순서가 적용됩니다. `fullscreen`은 격리 예제의 반응형 미리보기를 켜며 이름은 호환성을 위해 유지합니다. 개별 `:::example`의 `fullscreen`과 `wrap`은 최종 설정 뒤에 적용되어 해당 블록에만 영향을 줍니다.

## 상속과 초기화 예제

### 일부 필드만 재정의

루트 브랜드에 title, label, logo가 있을 때 섹션에서 label만 바꾸는 예입니다.

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

title과 logo는 계속 상속됩니다.

### 초기화한 뒤 새 값 지정

상속한 브랜드 파일을 지우고 텍스트 이름만 남기려면 다음과 같이 씁니다.

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "인쇄용"
  }
}
```

최종 페이지에서는 상속된 `logo`, `logo_dark`, `favicon`, `label`이 제거됩니다.

### 새 값 없이 초기화

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

최종 계획에서 `navigation`은 빈 JSON 객체가 되고 출처는 페이지 파일을 가리킵니다. 앞 단계의 값은 사라집니다. 명시한 값이 없으므로 기본적으로 페이지가 숨겨지지 않고 순서도 따로 지정되지 않습니다. 페이지 파일에서 분기 전체를 생략하면 이전 값이 상속되므로 초기화와 결과가 다릅니다.

### 검색

다음은 섹션의 페이지를 검색 색인에서 제외하는 설정입니다.

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

특정 페이지에서 이 분기를 초기화하고 새 값을 모두 지정할 수 있습니다.

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

초기화 없이 `{"indexed": true}`만 쓰면 `enabled`는 상속됩니다.

### 읽기 탐색

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

이 초기화는 `reading`에만 적용됩니다. branding, layout, search, navigation은 별도로 상속됩니다.

### 레이아웃 영역

섹션의 모든 하위 페이지에서 오른쪽 목차를 끕니다.

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

페이지 하나에서 다시 켤 수 있습니다.

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

상속한 `sections` 목록은 유지됩니다. `sections`를 직접 지정하면 새 배열이 이전 구성을 통째로 교체합니다. [레이아웃 영역](/ko/settings/layout-and-regions/)을 참조하세요.

[사이트·섹션·페이지 구성 예제](/ko/examples/composition-inheritance/)에서 상속한 브랜드, 교체한 사이드바, 섹션에서 끄고 페이지에서 초기화한 오른쪽 영역, 한 페이지에만 표시한 바닥글을 확인하세요.

## 값의 출처 확인

빌드 후 출력 디렉터리 옆의 빌드 기록을 여세요.

```text
build_<environment>.docara/resolved-page-plans.json
```

`output`이나 `url`로 페이지를 찾아 다음과 같이 확인합니다.

1. `resolved_page_plan.configuration`에서 최종값을 확인합니다.
2. `/layout/container/max`처럼 해당 필드의 JSON Pointer를 구합니다.
3. `provenance`에서 같은 포인터를 찾습니다.
4. `trace`에서 원본 파일과 SHA-256을 확인합니다.

`@defaults`는 내장 기본값입니다. `docara.json`, `section.json`, 페이지 파일은 실제 값을 제공한 파일을 가리킵니다. 초기화 후 포인터가 사라졌다면 해당 값은 삭제된 것입니다. 초기화한 분기 자체의 포인터는 남아서 어느 파일에서 초기화했는지 보여 줍니다. 기록 필드는 [JSON 스키마](/ko/reference/schemas/)를 참조하세요.

단일 페이지에서는 다음 명령으로 같은 내용을 확인할 수 있습니다.

```bash
docara inspect page /ko/components/blocks/alert/ --json
docara build production --page=/ko/components/blocks/alert/
```

## 전체 빌드가 필요한 경우

언어, 주소, 메뉴, 공통 `lang.json` 레이블, 스키마, `section.json`이 바뀌면 메뉴, 검색, 이전·다음 링크, 여러 하위 페이지가 함께 바뀌므로 전체 빌드가 필요합니다. 전체 빌드 기록이 있으면 본문이나 개별 페이지 설정의 변경은 `build --page`로 해당 페이지만 다시 빌드할 수 있습니다.

## 관련 문서

- [docara.json](/ko/reference/docara-json/) — 사이트 전체 필드
- [section.json과 page.json](/ko/reference/section-and-page/) — 섹션 및 페이지 필드
- [브랜드와 테마](/ko/settings/branding-and-theme/)
