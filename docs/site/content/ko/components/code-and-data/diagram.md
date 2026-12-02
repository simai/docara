---
description: "Mermaid 다이어그램은 본문과 함께 저장되며 Docara에 포함된 Mermaid가 브라우저에서 렌더링합니다. 순서도부터 차트까지 다양한 유형을 지원합니다."
---

# 다이어그램

다이어그램 블록은 Mermaid 소스를 문서와 같은 파일에 저장합니다. 브라우저가 이를 그림으로 렌더링하므로 문서와 함께 수정하고 코드 리뷰에서 일반 텍스트로 검토할 수 있습니다.

## 예제

:::example {label="블록-다이어그램"}
```markdown
:::diagram {title="문서 페이지 게시 과정" label="초안 형식: Markdown 사이트 빌드에 들어갑니다; 검사를 통과하면, 페이지가 게시됩니다, 그렇지 않으면 오류를 고친 뒤 다시 빌드합니다"}
flowchart LR
  draft[초안 형식: Markdown] --> build(사이트 빌드)
  build --> check{검사 통과?}
  check -->|예| publish[게시]
  check -->|아니요| fix[오류 수정]
  fix --> build
:::
```
:::

## 마크업

```markdown
:::diagram {title="내용을 알 수 있는 다이어그램 제목"}
flowchart LR
  A[첫 단계] --> B[두 번째 단계]
:::
```

- 블록 안에 Mermaid 소스를 작성합니다. 첫 줄에 `flowchart`, `sequenceDiagram`, `gantt` 등 다이어그램 유형을 적으세요.
- 레이블이 길면 다이어그램의 폭이 커지므로 짧게 작성하세요.
- Docara는 별도로 유형을 제한하지 않습니다. 내장 Mermaid 11.16이 제공하는 유형을 사용할 수 있습니다.

## 사용 예

### 다이어그램 유형

브라우저에서 확인한 22개 유형과 실행 예제는 [다이어그램 갤러리](../diagram-gallery/)에 있습니다.

| 용도 | Mermaid 유형 |
| --- | --- |
| 프로세스와 동작 | `flowchart`는 단계와 분기, `sequenceDiagram`은 요청과 응답, `stateDiagram-v2`는 상태 전이, `journey`는 사용자 여정을 나타냅니다 |
| 구조와 데이터 | `classDiagram`은 클래스, `erDiagram`은 데이터 모델, `requirementDiagram`은 요구 사항, `mindmap`은 주제의 갈래, `treemap-beta`는 중첩된 부분의 비중, `block-beta`는 그리드 안의 블록, `packet-beta`는 패킷의 필드를 나타냅니다 |
| 아키텍처 | `C4Context`는 시스템 컨텍스트, `architecture-beta`는 서비스와 그룹을 보여 줍니다 |
| 계획과 이력 | `gantt`는 일정, `timeline`은 연표, `gitGraph`는 Git 브랜치, `kanban`은 작업 보드를 나타냅니다 |
| 그래프와 비교 | `pie`는 전체에서 차지하는 비율, `xychart-beta`는 막대와 선, `quadrantChart`는 두 축에 따른 네 그룹, `sankey-beta`는 흐름, `radar-beta`는 여러 평가 기준을 비교하는 데 사용합니다 |

Mermaid에서 `-beta`로 끝나는 유형은 실험적 기능입니다. 다음 버전에서 문법이 일부 바뀔 수 있습니다.

:::example {label="시퀀스 다이어그램"}
```markdown
:::diagram {title="요청 대상: API"}
sequenceDiagram
  participant app as 애플리케이션
  participant api as API
  participant db as 데이터베이스
  app->>api: GET /v1/pages
  api->>db: 페이지 조회
  db-->>api: 레코드 목록
  api-->>app: 200 OK
:::
```
:::

:::example {label="상태 다이어그램"}
```markdown
:::diagram {title="페이지 수명 주기"}
stateDiagram-v2
  state "검토 중" as review
  [*] --> 초안
  초안 --> review: 작성자가 제출
  review --> 초안: 수정 요청
  review --> 게시됨: 승인
  게시됨 --> [*]
:::
```
:::

### 비라틴 문자 레이블

- **`sankey-beta`는 키릴 문자 레이블을 렌더링하지 못합니다.** 따옴표 사용 여부와 관계없이 흐름 레이블은 라틴 문자로 작성하세요.
- **`architecture-beta`와 `xychart-beta`에서 키릴 문자 등 비라틴 문자 레이블은 큰따옴표로 감싸세요.** 예: `service web(server)["웹 서버"]`, `x-axis ["홈", "아이콘"]`.
- **`erDiagram`에서는 비라틴 문자 이름을 엔터티 블록의 별칭으로 지정합니다.** 관계에는 라틴 문자 식별자를 사용하세요

:::example {label="데이터 모델"}
```markdown
:::diagram {title="사이트 데이터 모델"}
erDiagram
  SECTION["섹션"] {
    string title "메뉴 이름"
  }
  PAGE["페이지"] {
    string slug PK "페이지 주소"
    string title "제목"
  }
  SECTION ||--o{ PAGE : "포함"
:::
```
:::

## 상태

### 다이어그램 표시 방식

빌드 시 다이어그램 소스를 페이지에 텍스트로 넣고 외부 CDN 없이 Docara에 포함된 Mermaid를 연결합니다. 다이어그램이 없는 페이지는 이 파일을 불러오지 않습니다. 사이트 전체에 다이어그램이 하나라도 있어야 빌드 결과에 포함됩니다. Mermaid 파일은 약 3.6MB이며 페이지에 다이어그램이 여러 개 있어도 한 번만 불러옵니다.

### JavaScript가 꺼져 있거나 오류가 발생한 경우

스크립트가 꺼져 있으면 독자는 다이어그램 소스를 봅니다. Mermaid가 소스를 해석하지 못한 경우에도 소스가 남고 블록에 `data-docara-render-error="diagram"` 속성이 붙습니다.

### 제약 사항

- **다이어그램 안의 링크와 클릭 핸들러는 작동하지 않습니다.** Mermaid가 엄격한 보안 모드로 실행되므로 `click`과 `href`는 무시됩니다. 필요한 링크는 다이어그램 옆 본문에 넣으세요.
- **ZenUML은 포함되지 않습니다.** `zenuml` 다이어그램은 렌더링할 수 없습니다.

## 접근성

- 다이어그램은 이미지입니다. 스크린 리더는 `label`을 읽고, 없으면 `title`을 읽습니다. `label`에는 다이어그램의 외형보다 무엇을 보여 주는지 간결하게 적으세요.

```markdown
:::diagram {title="빌드 단계" label="소스에서 레시피로, 레시피 — 컴포지션 문서로, 문서 — 에서 HTML"}
graph LR
  소스 --> 레시피 --> 문서 --> HTML
:::
```

- `title`을 생략하면 기본 이름은 러시아어 페이지에서 “Схема”, 다른 언어 페이지에서 “Diagram”입니다. `label`을 빈 값으로 지정하면 `MARKDOWN_DIAGRAM_LABEL_EMPTY` 오류로 빌드가 중단됩니다.
- Mermaid 소스를 블록 안에 직접 작성하세요. ```` ```mermaid ```` 코드 펜스로 감싸면 `MARKDOWN_DIAGRAM_SOURCE_FENCED` 오류로 빌드가 중단됩니다.
- 복잡한 다이어그램은 옆 본문에 단계의 순서와 주요 의사 결정도 설명하세요. 그림만으로 설명을 대신하지 마세요.
- 색상에만 의존하지 말고 노드와 화살표에 레이블을 붙이세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | 다이어그램 렌더러입니다. 현재 Mermaid를 지원합니다. |
| `title` | 문자열 | `Diagram` | 다이어그램 위에 표시하고 스크린 리더에 제공할 이름입니다. |
| `label` | 문자열 | — | 다이어그램의 내용을 설명하는 스크린 리더용 대체 텍스트입니다. 생략하면 `title`을 읽습니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [다이어그램 갤러리](../diagram-gallery/)
- [대화형 예제](../../blocks/example/)
- [수식](../math/)
- [일러스트레이션](../../images-and-files/figure/)
