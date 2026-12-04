---
description: "docara.authoring.json의 페이지 프로필, docara validate page 검사, 유형 추론, 유형별 페이지 생성 및 AGENTS.md를 설명합니다."
---

# 페이지 프로필

프로필은 절차 안내, 참고 문서, 랜딩 페이지 등의 페이지 유형을 나타냅니다. `docara validate page`는 프로필에 따라 절차 안내의 번호 목록처럼 필요한 요소가 있는지 확인하고 편집자가 검토할 질문을 제시합니다. Markdown을 수정하거나 AI를 호출하거나 빌드를 중단하지 않습니다.

프로필은 선택 사항입니다. `docara.authoring.json`과 페이지 front matter의 `profile`이 모두 없으면 검사나 추가 빌드 출력이 없습니다. `docara init`으로 새 프로젝트를 만들면 이 파일, 유형별 페이지 골격, AI 도우미용 `AGENTS.md`가 함께 생성됩니다.

## `docara.authoring.json` 파일

이 파일은 프로젝트 루트의 `docara.json` 옆에 둡니다.

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| 필드 | 용도 |
| --- | --- |
| `schema` | 파일 유형. 항상 `docara.authoring.v1`입니다. |
| `default_profile` | 어떤 규칙에도 맞지 않는 페이지에 적용할 프로필. 생략하면 [프로필을 지정하지 않은 경우](#프로필을-지정하지-않은-경우)에 따라 추론합니다. |
| `infer_profiles` | `false`는 프로필 추론을 끕니다. 기본값은 `true`입니다. |
| `rules` | 페이지 경로에 따라 프로필을 지정하는 규칙입니다. |
| `rules[].match` | 언어 디렉터리 기준 파일 경로(예: `reference/cli.md`). `*`는 한 디렉터리 안의 이름 일부, `**`는 임의 개수의 디렉터리, `?`는 한 문자와 일치합니다. |
| `rules[].profile` | 일치하는 페이지의 프로필입니다. |
| `rules[].template` | 일치하는 페이지의 [템플릿](/ko/authoring/page-templates/)입니다. 규칙에는 `profile`이나 `template` 중 하나 이상이 필요합니다. |
| `templates` | 페이지에 들어갈 절과 순서를 지정하는 [페이지 템플릿](/ko/authoring/page-templates/)입니다. |
| `audiences` | 사이트 독자 목록(예: `["reader", "author"]`). 현재는 형식만 검사하며 결과에 영향을 주지 않습니다. |

서로 다른 프로필을 지정하는 두 규칙이 같은 페이지에 적용되면 `AUTHORING_RULE_CONFLICT`로 검사가 중단됩니다. 페이지별로 프로필이 하나만 선택되도록 경로를 구체화하세요.

## front matter에서 프로필 지정하기

개별 페이지에서 프로필을 직접 지정할 수 있습니다. 이렇게 지정한 값은 `docara.authoring.json`의 규칙보다 우선합니다.

```markdown
---
profile: how_to
---

# 사이트 게시 방법
```

## 프로필별 검사 항목

| 프로필 | 용도 | 필요한 요소 |
| --- | --- | --- |
| `landing` | 섹션 진입 및 행동 유도 | `#` 제목 하나, 도입부, `##` 절 둘 이상, 링크 또는 블록 |
| `article` | 한 주제를 일관되게 서술 | `#` 제목 하나, 도입부, `##` 절 하나 이상 |
| `tutorial` | 예제를 따라 처음부터 결과까지 학습 | `#` 제목 하나, 두 단계 이상의 번호 목록 |
| `how_to` | 하나의 실무 과제 해결 | `#` 제목 하나, 두 단계 이상의 번호 목록 |
| `reference` | 정확한 정보 조회 | `#` 제목 하나, 도입부, 표·목록·코드·블록 중 하나 |
| `explanation` | 이유, 구조, 제약 설명 | `#` 제목 하나, 도입부, `##` 절 하나 이상 |

요소가 없으면 `docara validate page`가 `PAGE_PROFILE_ORDERED_STEPS_MISSING`처럼 `PAGE_PROFILE_<요소>_MISSING` 코드를 표시합니다. 검사한 페이지마다 `PAGE_EDITORIAL_REVIEW_REQUIRED`도 함께 표시되며 프로그램이 판단할 수 없는 내용상의 질문을 편집자에게 제시합니다.

```bash
php vendor/bin/docara validate page /ko/start/ --json
```

`docara build`는 문서 품질 점수와 확인할 페이지 수를 한 줄로 출력하며 사이트는 그대로 빌드합니다. 자세한 보고서는 `docara qa report`로 확인합니다. [문서 품질](/ko/authoring/documentation-quality/)을 참고하세요.

## 프로필을 지정하지 않은 경우

front matter, 규칙, `default_profile`로 프로필이 결정되지 않으면 경로와 본문에서 추론합니다. 아래 규칙을 순서대로 검사해 첫 번째로 일치하는 것을 사용합니다.

| 조건 | 프로필 |
| --- | --- |
| 어느 디렉터리든 파일명이 `index.md` | `landing` |
| 디렉터리 또는 파일명에 `tutorial`, `getting-started`, `quickstart`, `learn` | `tutorial` |
| 디렉터리 또는 파일명에 `how-to`, `howto` | `how_to` |
| 디렉터리 또는 파일명에 `reference`, `api`, `glossary` | `reference` |
| 디렉터리 또는 파일명에 `explanation`, `concepts`, `architecture` | `explanation` |
| 번호가 매겨진 단계가 세 개 이상 | `how_to` |
| 본문 행의 60% 이상이 표, 목록, 정의 | `reference` |
| 그 밖의 경우 | `article` |

추론한 프로필은 참고용입니다. `docara validate page`는 `PAGE_PROFILE_INFERRED`와 추론 사유를 표시하고 누락된 요소에 `advisory`를 붙입니다. 빌드는 이를 집계하거나 중단하지 않습니다. 유형이 맞으면 front matter에 `profile:`을 적으세요. 추론을 끄려면 `docara.authoring.json`에 `"infer_profiles": false`를 추가합니다.

프로필 추론은 프로젝트에 `docara.authoring.json`이 있을 때만 작동합니다. 이 파일이 없는 기존 사이트는 이전과 같은 방식으로 빌드됩니다.

## 유형별 페이지 만들기

`docara scaffold page`는 front matter와 `description` 자리, 유형별 절을 갖춘 페이지를 생성합니다.

```bash
php vendor/bin/docara scaffold page --type=how_to --title="키 교체 방법"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="설치"
```

주소를 생략하면 해당 유형의 디렉터리(`getting-started/`, `how-to/`, `reference/`, `explanation/`)가 있을 때 그곳에 페이지를 생성하며 제목으로 파일명을 만듭니다. 템플릿 문구는 기본 로캘이 영어 또는 러시아어면 해당 언어로, 그 밖에는 영어로 작성됩니다. 생성된 페이지에는 `draft: true`가 있습니다. 안내 문구를 실제 내용으로 바꾸고 이 줄을 제거하면 게시됩니다. `--dry-run`은 Smart 컴포넌트와 마찬가지로 계획만 작성합니다.

## AI 도우미 지침

`docara init`은 프로젝트 루트에 `AGENTS.md`를 생성합니다. 여러 AI 코딩 도우미가 이 파일을 읽습니다. 프로젝트 설명, 페이지 유형과 필수 요소, 글쓰기 규칙, 페이지 생성 명령, 작업을 마치기 전 실행할 검사를 담고 있으며 수정할 수 있습니다.

`AGENTS.md`가 이미 있으면 `init`은 그대로 두고 `docs/AGENTS.docara.md`에 지침을 작성합니다. 기존 `AGENTS.md`에서 해당 파일을 참조하세요.

`docara capabilities --json`의 `documentation_standard` 필드와 MCP 도구 `docara_authoring_standard`에서도 같은 표준을 제공합니다.

## 파일 오류

| 코드 | 원인과 해결 방법 |
| --- | --- |
| `AUTHORING_JSON_INVALID` | 올바른 JSON이 아닙니다. 구문을 수정하세요. |
| `AUTHORING_SCHEMA_INVALID` | 최상위 값이 객체가 아닙니다. `{"schema": "docara.authoring.v1", ...}`로 시작하세요. |
| `SCHEMA_VALIDATION_FAILED` | 알 수 없는 필드나 프로필이 있거나 `match` 경로가 `/`로 시작하거나 `..`를 포함합니다. 위 표를 기준으로 수정하세요. |
| `AUTHORING_FILE_UNSAFE` | 심볼릭 링크 또는 하드 링크입니다. 일반 파일로 교체하세요. |
| `AUTHORING_RULE_CONFLICT` | 한 페이지에 서로 다른 프로필 규칙이 적용됩니다. `match` 경로를 구체화하세요. |
| `AUTHORING_PROFILE_UNKNOWN` | 알 수 없는 프로필입니다. 여섯 프로필 중 하나를 사용하세요. |

## 관련 문서

- [페이지 템플릿](/ko/authoring/page-templates/) — 같은 유형의 페이지에 사용할 절 목록
- [페이지 메타데이터](/ko/authoring/markdown/#페이지-메타데이터) — `profile` 키
- [시작 템플릿과 환경](/ko/start/templates/) — 유형별 페이지 골격과 `AGENTS.md`
- [CLI 명령](/ko/reference/cli/) — `scaffold page`와 `validate page`
- [문서 품질](/ko/authoring/documentation-quality/) — 0~100점 평가와 내용 검토 자료
- [문서 최신 상태 추적](/ko/authoring/documentation-tracking/)
- [JSON 스키마](/ko/reference/schemas/) — `docara.authoring.v1` 스키마
- [오류 코드](/ko/reference/errors/)
