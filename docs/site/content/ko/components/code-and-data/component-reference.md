---
description: "빌드 시 컴포넌트 매니페스트에서 속성, 이벤트, 메서드, CSS 변수, 접근성 정보를 읽어 레퍼런스를 생성합니다. 언어별 사전으로 내용을 번역할 수 있습니다."
---

# 컴포넌트 레퍼런스

컴포넌트 레퍼런스에는 태그, 속성, 이벤트, 메서드, CSS 변수, 접근성 정보가 표시됩니다. 빌드할 때 매니페스트에서 직접 읽으므로 문서가 출시된 컴포넌트와 일치합니다. 컴포넌트 페이지의 ‘매개변수’ 또는 ‘레퍼런스’ 제목 아래에 블록을 배치하세요.

## 예제

:::example {label="컴포넌트 레퍼런스"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## 마크업

```markdown
:::component_reference {component=sf-view-table}
:::
```

- 블록 내부는 비워 두세요. 빌드할 때 내용이 채워집니다.
- `component`에는 컴포넌트 태그를 지정합니다. 빌더는 프로젝트의 `components/` 폴더에서 `components/<폴더>/smart.manifest.json`을 찾고, `components/<폴더>/component.json`이 있으면 함께 읽습니다. 폴더 이름은 태그에서 `sf-` 접두사를 뺀 값입니다. 따라서 `sf-view-table`은 `components/view-table/`에, `demo-counter`는 `components/demo-counter/`에 둡니다. SIMAI Framework나 컴포넌트 패키지의 배포본도 `smart/` 폴더에 이 구조를 사용하므로 내용물을 그대로 복사할 수 있습니다.
- 매니페스트의 태그(`custom_element`)가 지정한 태그와 다르면 빌드가 중단됩니다.

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  ko/
    lang.json
    component-reference.json
```

## 레퍼런스에 표시되는 정보

| 항목 | 데이터 출처 |
| --- | --- |
| `overview` | 태그와 매니페스트의 `summary`, `id`, `version`, `lifecycle` |
| `attributes` | `inputs.properties`의 타입 또는 허용값, 기본값, `description`. 필수 여부는 `inputs.required`를 따릅니다 |
| `events` | `events`의 `payload`에서 읽은 `detail` 데이터와 `summary`. `alias_of`로 연결된 이전 이름은 표 아래에 표시합니다 |
| `methods` | `methods`의 인수, `returns`, `summary` |
| `css` | `component.json`의 `css-variables`에 선언된 이름과 타입 |
| `accessibility` | `accessibility`의 역할, 접근 가능한 이름, 키보드 조작, 포커스 |

‘Public runtime method reset.’처럼 이름 이상의 정보를 주지 않는 설명은 생략합니다. 매니페스트에 없는 항목도 제목은 유지하며 아래에 ‘매니페스트에 선언되지 않음’이라고 표시합니다.

## 사용 예

### 일부 항목만 표시하기

`sections`로 표시할 항목과 순서를 지정합니다. 항목이 여러 개이면 `overview`를 제외한 각 항목에 3단계 제목이 붙습니다. 항목이 하나뿐이면 제목이 자동으로 붙지 않으므로 페이지에서 직접 작성하세요.

:::example {label="이벤트만 표시"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## 번역

매니페스트는 영어로 작성됩니다. 페이지의 언어로 레퍼런스를 표시하려면 해당 언어의 콘텐츠 폴더에서 `lang.json` 옆에 `component-reference.json` 사전을 두세요

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "현재 값입니다.",
        "css:--demo-counter-gap": "입력 필드와 버튼 사이의 간격입니다."
    }
}
```

- 키에는 매니페스트 원문을 정확히 입력하고 값에는 번역을 입력합니다. 번역에서 백틱으로 감싼 부분은 코드로 표시됩니다.
- `component.json`의 CSS 변수에는 독자용 설명이 없습니다. `css:<변수 이름>` 키로 설명을 추가할 수 있습니다. 사전이 없으면 설명 열은 비어 있습니다.
- 해당 언어의 사전이 없으면 매니페스트 원문이 표시됩니다.
- 빌드할 때마다 사전을 검사합니다. 블록이 표시하는 문자열의 번역이 빠지면 빌드는 `COMPONENT_REFERENCE_TRANSLATION_MISSING` 오류와 함께 중단되고 누락된 첫 몇 개의 문자열을 알려 줍니다. 어떤 블록에서도 쓰지 않는 문자열이 사전에 남아 있으면 전체 빌드에서 `COMPONENT_REFERENCE_TRANSLATION_STALE` 오류가 발생합니다. 해당 항목을 삭제하거나 변경된 원문에 맞게 갱신하세요. 단일 페이지 빌드는 그 페이지만 확인하므로 사용하지 않는 번역까지 검사하지는 않습니다.

‘속성’, ‘기본값’, ‘설명’ 등의 레이블은 [`lang.json`](/ko/reference/lang-json/)의 `reference.*` 문자열로 변경할 수 있습니다.

## 접근성

- 속성, 이벤트, 메서드, CSS 변수는 열 제목이 있는 표로 표시됩니다.
- 태그, 계약, 접근성 정보는 정의 목록으로 표시됩니다. 스크린 리더는 각 항목의 이름과 값을 한 쌍으로 읽습니다.
- 각 항목의 제목은 페이지의 목차에도 표시됩니다.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `component`(필수) | 문자열 | — | 레퍼런스를 표시할 컴포넌트의 태그입니다(예: `sf-view-table`). 매니페스트는 `components/<폴더>/`에서 읽습니다. |
| `sections` | 문자열 | `overview,attributes,events,methods,css,accessibility` | 표시할 항목을 원하는 순서대로 쉼표로 구분합니다. 가능한 항목은 `overview`, `attributes`, `events`, `methods`, `css`, `accessibility`입니다. 생략하면 모두 표시합니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [페이지 및 Markdown 오류](/ko/reference/errors/content/)
- [lang.json 인터페이스 문자열](/ko/reference/lang-json/)
