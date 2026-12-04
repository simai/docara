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

## 상태

- `current` — 원본, Markdown과 필수 예제를 승인했습니다.
- `new`, `changed` — 엔터티가 새로 생겼거나 공개 규약이 바뀌었습니다.
- `missing`, `missing_example` — 페이지 또는 필수 예제가 없어졌습니다.
- `unverified` — 승인 후 Markdown이나 예제가 수정됐습니다.
- `orphan` — 원본 엔터티가 없어졌습니다.
- `excluded` — 문서가 필요 없는 이유를 명시해 제외했습니다.

키 충돌과 모호한 연결은 기술적 진단으로 남깁니다. 편집 상태로 표시하여 문제를 숨기지 않습니다.

## Framework 릴리스와 대조

`documentation_tracking.sources`의 선택적 `linkage` 블록은 `simai.linkage` 표준에 따라 페이지를 SIMAI Framework 릴리스 변경 이력과 연결합니다. 필드는 `inventory`, `since`, `changes`, `journal`, `usage`, `brought_up_on`입니다. `docara documentation linkage`는 `since` 이후 변경된 컴포넌트를 설명하는 페이지와 관련 변경 이력 인용문을 보여 줍니다. 빌드는 같은 결과를 `build_<environment>.docara/framework-linkage.json`에 기록하며 차이가 있어도 계속됩니다. [CLI 명령어](/ko/reference/cli/)

## 에이전트의 작업 순서

먼저 `documentation status`와 해당 객체의 `inspect source` 결과를 읽습니다. Markdown과 공통 예제를 수정하고 `validate project`, 빌드 및 `verify-static`을 실행하세요. 승인은 별도의 `documentation accept --dry-run`으로 시작합니다. 입력이 바뀌면 준비한 계획은 무효가 됩니다. Docara는 자체적으로 AI를 호출하거나 네트워크에 접속하거나 문서를 수정하지 않습니다.

## 관련 문서

- [페이지 프로필](/ko/authoring/page-profiles/) — 선택할 수 있는 또 다른 페이지 검사
- [다국어 사이트](/ko/authoring/multilingual-site/) — 번역 최신성
- [CLI 명령어](/ko/reference/cli/) — `documentation` 명령
