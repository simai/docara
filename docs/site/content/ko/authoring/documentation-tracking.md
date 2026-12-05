---
description: "문서 페이지와 코드 예제를 프로젝트의 공개 API에 대조하고 검토한 상태를 기록하는 방법입니다."
title: "문서 최신성"
profile: reference
---

# 문서 최신성

Docara는 어떤 참조 페이지와 예제가 프로젝트의 현재 공개 API와 일치하는지 보여 줄 수 있습니다. 선택 기능이므로 `documentation_tracking`을 사용하지 않아도 사이트는 작동합니다.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## 원본 소스

내장 공급자 `simai_framework`는 고정된 Framework 런타임의 해시로 식별한 규약에서 Core, 유틸리티, 일반 및 Smart 컴포넌트 정보를 가져옵니다. 이전 런타임에 이 포인터가 없으면 호환용 `rule.json` 어댑터로 읽고 정확성이 제한된다는 경고를 표시합니다. 다른 프로젝트에는 `provider: "contract_json"`과 `docara.documentation_source.v1` 스키마 파일을 사용하세요. 규약에는 고정 키와 공개 동작만 들어가므로 원본 코드의 서식을 바꿔도 지문은 바뀌지 않습니다.

## 페이지가 설명하는 파일

`page_sources` 공급자는 어떤 언어로 작성된 코드에도 사용할 수 있습니다. 페이지가 자신이 설명하는 파일을 나열하면 Docara는 페이지를 승인할 때 해당 파일 내용의 SHA-256을 기록합니다. 그중 하나라도 바뀌면 페이지는 `changed` 상태가 되고, 보고서에 어떤 파일이 바뀌었는지 표시됩니다.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Settings
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots`는 코드 디렉터리의 이름입니다. 사이트 디렉터리 기준 상대 경로(`../ui-source`) 또는 절대 경로를 지정합니다. `root:path` 형식의 경로는 해당 디렉터리에서 시작하고, 루트 이름이 없는 경로는 사이트 디렉터리에서 시작합니다.
- `routes`는 언어 접두사 없는 섹션입니다. 이 섹션에 있는 원본 언어 페이지에 `sources`가 없으면 `unbound` 상태가 됩니다. `routes`가 없으면 모든 원본 언어 페이지를 추적합니다.
- `sources`는 `source_locale` 페이지에만 선언합니다. 번역은 [번역 추적](/ko/authoring/multilingual-site/)으로 원본 페이지를 따릅니다.
- `*`와 `?`는 경로의 마지막 부분에서만 쓸 수 있습니다(`src/view/*.scss`). 어떤 파일과도 일치하지 않는 패턴이나 없는 파일은 `missing` 상태가 됩니다.
- 경로는 상대 경로만 허용합니다. 절대 경로, `..`, `\`, 루트 밖으로 이어지는 심볼릭 링크가 있으면 오류와 함께 검사가 중단됩니다.
- 파일 바이트를 그대로 해시하므로 주석이나 서식만 바꿔도 페이지가 `changed`가 됩니다. 가능한 한 좁은 범위의 파일을 나열하세요.

승인 절차는 같은 계획 방식이며 페이지의 키는 주소입니다.

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

코드가 없는 페이지는 이유를 밝혀 제외합니다. `--key=/ru/guide/overview/ --exclude-reason="코드가 없는 개요" --dry-run`

### 엄격 섹션

`strict_sections`에는 언어 접두사 없는 섹션을 나열합니다. 이 섹션에 `changed` 또는 `missing` 상태의 페이지가 있으면 빌드가 `DOCUMENTATION_STRICT_SECTION_BLOCKED`로 중단되고 `docara documentation status`는 0이 아닌 코드로 종료합니다. `new`, `unverified`, `unbound` 상태와 엄격 섹션 밖의 페이지는 보고서에만 표시되며 빌드를 중단하지 않습니다. `strict_sections`가 없으면 모든 상태가 보고용입니다.

## 상태

- `current` — 원본, Markdown과 필수 예제를 승인했습니다.
- `new`, `changed` — 엔터티가 새로 생겼거나 공개 규약이 바뀌었습니다.
- `missing`, `missing_example` — 페이지 또는 필수 예제가 없어졌습니다.
- `unverified` — 승인 후 Markdown이나 예제가 수정됐습니다.
- `orphan` — 원본 엔터티가 없어졌습니다.
- `excluded` — 문서가 필요 없는 이유를 명시해 제외했습니다.
- `unbound` — `page_sources` 섹션의 페이지에 `sources`가 선언되지 않았습니다.

`page_sources`에서 `changed`는 선언한 파일 중 하나 이상이 바뀌었다는 뜻이며(`changed_sources`에 표시), `missing`은 어떤 경로가 파일과 일치하지 않는다는 뜻입니다(`missing_sources`에 표시).

키 충돌과 모호한 연결은 기술적 진단으로 남깁니다. 편집 상태로 표시하여 문제를 숨기지 않습니다.

## Framework 릴리스와 대조

`documentation_tracking.sources`의 선택적 `linkage` 블록은 `simai.linkage` 표준에 따라 페이지를 SIMAI Framework 릴리스 변경 이력과 연결합니다. 필드는 `inventory`, `since`, `changes`, `journal`, `usage`, `brought_up_on`입니다. `docara documentation linkage`는 `since` 이후 변경된 컴포넌트를 설명하는 페이지와 관련 변경 이력 인용문을 보여 줍니다. 빌드는 같은 결과를 `build_<environment>.docara/framework-linkage.json`에 기록하며 차이가 있어도 계속됩니다. [CLI 명령어](/ko/reference/cli/)

## 에이전트의 작업 순서

먼저 `documentation status`와 해당 객체의 `inspect source` 결과를 읽습니다. Markdown과 공통 예제를 수정하고 `validate project`, 빌드 및 `verify-static`을 실행하세요. 승인은 별도의 `documentation accept --dry-run`으로 시작합니다. 입력이 바뀌면 준비한 계획은 무효가 됩니다. Docara는 자체적으로 AI를 호출하거나 네트워크에 접속하거나 문서를 수정하지 않습니다.

## 관련 문서

- [페이지 프로필](/ko/authoring/page-profiles/) — 선택할 수 있는 또 다른 페이지 검사
- [다국어 사이트](/ko/authoring/multilingual-site/) — 번역 최신성
- [CLI 명령어](/ko/reference/cli/) — `documentation` 명령
