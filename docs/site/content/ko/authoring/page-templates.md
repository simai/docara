---
description: "docara.authoring.json에서 같은 유형의 페이지에 공통으로 쓸 절을 지정하고 검사하는 방법, 템플릿으로 페이지를 만드는 방법과 자동 생성 절을 설명합니다."
---

# 페이지 템플릿

템플릿은 같은 유형의 페이지에서 사용할 `##` 절, 그 순서와 필수 여부를 정합니다. 독자는 참고 문서의 어느 페이지에서나 같은 위치에서 정보를 찾을 수 있고, 작성자와 AI 도우미는 같은 방식으로 새 페이지를 작성할 수 있습니다.

[프로필](/ko/authoring/page-profiles/)은 페이지가 참고 문서와 같은 어떤 유형에 속하는지 나타내고 표나 목록이 있는지 등 일반적인 특성을 검사합니다. 템플릿은 필요한 절을 이름으로 지정합니다. 템플릿에 프로필이 있으면 해당 템플릿을 쓰는 페이지에 그 프로필도 적용됩니다.

템플릿은 선택 사항입니다. 페이지에 템플릿을 지정하기 전까지는 별도의 검사가 수행되지 않습니다.

## 예시

다음은 컴포넌트 페이지 템플릿과 `components/` 디렉터리의 모든 페이지에 이 템플릿을 지정하는 규칙입니다.

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "참고 문서의 컴포넌트 페이지입니다.",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "예시", "required": true, "example": true},
        {"id": "markup", "heading": "마크업", "required": true,
         "hint": "올바른 최소 마크업과 필수 요소를 설명합니다."},
        {"id": "variants", "heading": "변형", "example_per_subsection": true},
        {"id": "accessibility", "heading": "접근성", "required": true},
        {"id": "classes", "heading": "클래스", "required": true, "generated": true},
        {"id": "see-also", "heading": "함께 보기"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

이 템플릿의 페이지는 `#` 제목과 짧은 도입부로 시작하고 `## 예시`, `## 마크업` 등 목록 순서대로 절이 이어집니다. ‘변형’과 ‘함께 보기’는 생략할 수 있으며 나머지는 필수입니다.

## 템플릿 필드

| 필드 | 용도 |
| --- | --- |
| `templates` | 프로젝트 템플릿입니다. 키는 소문자 영문자, 숫자, `_`, `-`로 구성한 템플릿 ID입니다. |
| `description` | 템플릿 용도입니다. AI 도우미가 적절한 템플릿을 선택할 때 참고합니다. |
| `profile` | 템플릿 페이지에 적용할 프로필입니다. front matter나 규칙에서 명시한 `profile`이 우선합니다. |
| `other_sections` | `true`이면 템플릿에 없는 `##` 절도 허용합니다. 기본값은 `false`이며 추가 절이 있으면 지적합니다. |
| `sections` | 표시 순서대로 나열한 절입니다. |
| `sections[].id` | 절의 고정 ID입니다. `template_omit`이 이 값을 참조합니다. |
| `sections[].heading` | `##` 제목입니다. 모든 언어에 적용할 문자열이나 `{"ko": "예시", "en": "Example"}` 같은 언어별 객체를 지정합니다. |
| `sections[].required` | `true`이면 필수 절입니다. |
| `sections[].example` | `true`이면 이 절에 실행 예제 `:::example`이 필요합니다. |
| `sections[].example_per_subsection` | `true`이면 이 절의 모든 `###` 제목 아래에 실행 예제가 필요합니다. 변형이나 상태마다 자체 예제를 넣을 수 있습니다. |
| `sections[].generated` | `true`이면 프로젝트 프로그램이 작성하는 절입니다. [자동 생성 절](#자동-생성-절)을 참고하세요. |
| `sections[].hint` | 절에 작성할 내용입니다. 새 페이지 골격에 주석으로 들어갑니다. |

## 페이지에 적용할 템플릿

다음 순서에서 처음 일치하는 템플릿을 사용합니다.

1. 페이지 front matter의 `template`.
2. `rules` 중 경로가 페이지와 일치하고 `template` 필드가 있는 규칙.

서로 다른 템플릿의 규칙이 한 페이지에 적용되면 `AUTHORING_RULE_CONFLICT`로 검사가 중단됩니다. 한 규칙에 `profile`과 `template`을 함께 지정할 수 있습니다.

```markdown
---
template: component
---

# 버튼
```

자체 클래스가 없는 컴포넌트처럼 의도적으로 생략하는 절은 `template_omit`에 ID를 나열합니다.

```markdown
---
template_omit: [classes]
---
```

## docara validate page 검사 항목

`docara validate page`는 페이지의 `##` 절을 템플릿과 비교해 불일치마다 별도 코드를 표시합니다. 코드 블록 내부 제목은 제외하며 제목 끝에 붙인 `{#id}` 앵커는 비교에 영향을 주지 않습니다.

| 코드 | 원인 |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | 필수 절이 없습니다. |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | 템플릿에 없는 절인데 `other_sections`가 꺼져 있습니다. |
| `PAGE_TEMPLATE_SECTION_ORDER` | 절 순서가 맞지 않습니다. |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | `example`을 지정한 절에 실행 예제가 없습니다. |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | `example_per_subsection`을 지정한 절의 `###` 제목 아래에 실행 예제가 없습니다. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | 자동 생성 절의 생성 범위 밖에 텍스트가 있습니다. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | 페이지 언어에 해당하는 템플릿 제목이 없습니다. 참고용 메시지이며 해당 언어 페이지는 검사하지 않습니다. |

프로필 지적 사항과 마찬가지로 빌드는 중단되지 않습니다. `docara qa report`에서는 이 항목들을 하나의 `QUALITY_TEMPLATE_MISMATCH`로 집계해 페이지 완성도 점수에 반영합니다.

```bash
php vendor/bin/docara validate page /ko/components/inline/button/ --json
```

## 템플릿으로 새 페이지 만들기

`docara scaffold page --template`은 템플릿의 모든 절이 지정된 순서로 들어 있는 페이지를 생성합니다.

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="배지"
```

생성된 페이지 골격에는 다음 내용이 들어갑니다.

- front matter의 `template`과 템플릿 프로필 및 `draft: true`
- 도입부와 각 절에 표시되는 작성 안내 문구
- 사이트에는 표시되지 않는 HTML 주석 형식의 `hint`
- 자동 생성 절 안의 빈 생성 범위
- 필요한 곳에 실행 예제를 추가하라는 안내

안내 문구를 바꾸고 예제를 작성한 뒤 `draft: true`를 제거합니다. `docara qa report`는 페이지에 남은 안내 문구를 찾습니다. 템플릿 기반 생성과 [문서 원본](/ko/authoring/documentation-tracking/) 기반 생성은 함께 사용할 수 없으므로 하나만 지정하세요.

## 자동 생성 절

CSS 클래스 표나 매니페스트의 API 참고 문서처럼 자동 생성 절은 프로젝트 프로그램이 작성합니다. 내용을 변경하려면 절을 직접 편집하지 말고 소스 코드나 프로그램을 수정합니다.

프로그램은 서로 다른 줄에 놓인 두 표시 사이에 내용을 작성합니다.

```markdown
## 클래스

<!-- docara:generated -->
| 클래스 | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

프로그램이 절 전체를 작성한다면 제목도 표시 사이에 놓을 수 있습니다. 이 표시는 템플릿 절을 포함한 모든 페이지에서 쓸 수 있습니다. 언어별로 프로그램이 다시 생성하므로 생성 범위는 번역의 최신 여부에 영향을 주지 않습니다. 표시가 짝을 이루지 않으면 `PAGE_TEMPLATE_GENERATED_REGION_INVALID`로 검사가 중단됩니다.

## 파일 오류

| 코드 | 원인과 해결 방법 |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | 규칙, front matter 또는 `--template`이 `templates`에 없는 템플릿을 지정했습니다. ID를 수정하거나 템플릿을 추가하세요. |
| `AUTHORING_TEMPLATE_INVALID` | 두 절의 ID나 제목이 같거나 자동 생성 절에 실행 예제가 요구됩니다. 절마다 고유한 ID와 제목을 사용하세요. 자동 생성 절의 예제는 프로그램에서 작성합니다. |
| `AUTHORING_RULE_INVALID` | 규칙에 `profile`과 `template`이 모두 없습니다. 하나를 추가하거나 규칙을 제거하세요. |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | `template_omit`에 페이지 템플릿에 없는 ID가 있습니다. 템플릿에 정의된 절 ID를 사용하세요. |

## 관련 문서

- [페이지 프로필](/ko/authoring/page-profiles/) — 페이지 유형과 `docara.authoring.json`
- [페이지 메타데이터](/ko/authoring/markdown/#페이지-메타데이터) — `template`과 `template_omit` 키
- [문서 품질](/ko/authoring/documentation-quality/) — 0~100점 평가
