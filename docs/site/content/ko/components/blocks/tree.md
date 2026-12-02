---
description: "프로젝트의 파일과 디렉터리를 중첩된 트리로 표시하고 폴더를 접거나 펼칠 수 있게 합니다."
---

# 파일 트리

파일 트리는 디렉터리와 파일의 계층 구조를 보여 줍니다. 파일의 위치와 주변 파일을 함께 설명할 때 사용하세요.

## 예제

:::example {label="파일 트리"}
```markdown
:::tree
- content
  - ru
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
:::

## 마크업

```markdown
:::tree
- 폴더
  - 하위 파일
- 파일
:::
```

- 블록 안에 Markdown 글머리 기호 목록 하나를 작성합니다. 하위 수준은 공백 두 칸으로 들여씁니다.
- 하위 목록이 있는 항목은 폴더, 없는 항목은 파일입니다. 레이블에는 `` `index.md` ``처럼 인라인 코드도 쓸 수 있습니다.

이 블록은 SIMAI Framework의 트리(`sf-tree`)를 사용합니다.

## 사용 예

### 폴더 접기

기본적으로 폴더를 접고 펼칠 수 있습니다. `interactive=false`를 지정하면 모든 폴더가 열린 정적 중첩 목록이 되며 클릭할 요소가 없습니다. 각 이름 앞에는 파일이나 폴더 아이콘이 표시되고 하위 항목은 부모 이름 아래에 정렬됩니다.

:::example {label="정적 트리"}
```markdown
:::tree {interactive=false}
- content
  - index.md
- docara.json
:::
```
:::

## 상태

### 펼쳐진 폴더

페이지를 열 때 모든 폴더가 펼쳐져 있으므로 스크립트 없이도 전체 구조를 볼 수 있습니다. 접은 폴더는 닫힌 폴더 아이콘으로 표시됩니다.

## 접근성

- 트리 역할은 `tree`입니다. Tab 키로 포커스를 옮기고 위아래 화살표로 행 사이를 이동합니다. 오른쪽 화살표는 폴더를 펼치고 왼쪽은 접습니다. Home과 End는 첫 행과 마지막 행으로 이동합니다.
- 폴더 아이콘을 클릭해도 폴더를 접을 수 있습니다.
- 정적 트리는 중첩된 목록입니다. 포커스가 이동하지 않으며 스크린 리더는 목록의 계층을 읽습니다.
- 트리는 구조를 설명하는 용도입니다. 사이트 탐색에는 사이드 메뉴를 사용하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `interactive` | `true`, `false` | `true` | 마우스나 키보드로 폴더를 접을 수 있습니다. 값이 `false`이면 트리는 항상 펼쳐져 있습니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [프로젝트 파일](/ko/start/project-files/)에서 Docara 프로젝트 트리를 확인할 수 있습니다.
- [목록과 인용문](/ko/authoring/markdown/#목록과-인용문)
- [코드](../../code-and-data/code/)
