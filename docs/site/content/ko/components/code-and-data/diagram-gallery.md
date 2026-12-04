---
description: "Docara가 렌더링하는 Mermaid 다이어그램 22종을 문서 작성 사례와 함께 살펴봅니다. 각 예제에서 결과와 소스를 확인할 수 있습니다."
tags: [mermaid, 도식, 다이어그램, flowchart, gantt]
---

# 다이어그램 갤러리

Docara에 포함된 Mermaid 11.16으로 그릴 수 있는 모든 다이어그램을 한 곳에 모았습니다. 각 예제에는 언제 사용하는지에 대한 설명과 실제 다이어그램이 있습니다. ‘Markdown’ 탭에서 소스를 복사한 뒤 레이블을 바꿔 자신의 페이지에 사용할 수 있습니다.

다이어그램 삽입 방법, 매개변수, 레이블 작성 시 주의할 점은 [다이어그램](/ko/components/code-and-data/diagram/) 문서를 참조하세요.

## 프로세스와 동작

### 순서도

`flowchart`는 작업 단계와 분기를 표시합니다. 각 단계의 순서와 결정에 따라 이어지는 경로를 확인할 수 있습니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 페이지 게시 과정"}
flowchart LR
  draft[초안 형식: Markdown] --> build(사이트 빌드)
  build --> check{검사 통과?}
  check -->|예| publish[게시]
  check -->|아니요| fix[오류 수정]
  fix --> build
  publish --> reader([독자가 페이지 열람])
:::
```
:::

### 시퀀스 다이어그램

`sequenceDiagram`은 요청과 응답을 주고받는 주체와 순서를 보여 주므로 API를 설명할 때 유용합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="페이지 목록 요청: API"}
sequenceDiagram
  autonumber
  participant app as 애플리케이션
  participant api as API
  participant db as 데이터베이스
  app->>api: GET /v1/pages?section=components
  api->>api: 토큰 확인
  alt 유효한 토큰
    api->>db: 섹션의 페이지 조회
    db-->>api: 30 건
    api-->>app: 200 OK 및 페이지 목록
  else 만료된 토큰
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### 상태 다이어그램

`stateDiagram-v2`는 객체가 가질 수 있는 상태와 상태 전이를 일으키는 사건을 보여 줍니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="페이지 수명 주기"}
stateDiagram-v2
  state "검토 중" as review
  state "오래됨" as outdated
  [*] --> 초안
  초안 --> review: 작성자가 제출
  review --> 초안: 수정 요청
  review --> 게시됨: 승인
  게시됨 --> outdated: 새 버전 출시
  outdated --> 초안: 페이지 갱신
  outdated --> [*]: 페이지 삭제
:::
```
:::

### 사용자 여정

`journey`는 사용자가 거치는 단계와 각 단계의 경험을 1~5점으로 나타냅니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="독자가 답을 찾는 과정"}
journey
  title 독자가 답을 찾는 과정
  section 검색
    검색 엔진에서 검색: 3: 독자
    페이지 열기: 4: 독자
  section 읽기
    예제 찾기: 5: 독자
    소스 복사: 5: 독자
  section 적용
    자신의 사이트에 붙여넣기: 4: 독자, 작성자
    지원팀에 문의: 2: 독자, 지원팀
:::
```
:::

## 구조와 데이터

### 클래스 다이어그램

`classDiagram`은 코드에 정의된 객체와 필드, 메서드, 객체 간 관계를 보여 줍니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="페이지와 컴포넌트 모델"}
classDiagram
  class Section["섹션"] {
    +string title
    +pages() list~Page~
  }
  class Page["페이지"] {
    +string slug
    +string title
    +render() string
  }
  class Component["컴포넌트"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["다이어그램"]
  class Example["예제"]
  Section "1" o-- "*" Page : 포함
  Page ..> Component : 사용
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### 데이터 모델

`erDiagram`은 엔터티와 그 필드, 엔터티 간 관계의 수량을 보여 줍니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 사이트의 데이터 모델"}
erDiagram
  SITE["사이트"] {
    string base_url "사이트 주소"
    string locale "기본 언어"
  }
  SECTION["섹션"] {
    string title "메뉴 이름"
  }
  PAGE["페이지"] {
    string slug PK "페이지 주소"
    string title "제목"
    int order "메뉴 순서"
  }
  TAG["레이블"]
  EXAMPLE["예제"]
  SITE ||--|{ SECTION : "구성"
  SECTION ||--o{ PAGE : "포함"
  PAGE }o--o{ TAG : "태그"
  PAGE ||--o{ EXAMPLE : "표시"
:::
```
:::

### 요구 사항

`requirementDiagram`은 요구 사항을 구현하거나 검증하는 요소와 연결합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="빌드 요구 사항"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "오프라인 빌드 지원"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "페이지 용량이 예산 이내"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "명령"
    docref: "docara build"
  }
  element weight_check {
    type: "스크립트"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### 마인드맵

`mindmap`은 중심 주제에서 갈래를 뻗어 섹션 구조나 문서 작성 계획을 보여 줍니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 구조"}
mindmap
  root((문서))
    시작하기
      설치
      첫 사이트
    작성
      Markdown
      컴포넌트
      다이어그램
    설정
      docara.json
      탐색
    빌드
      검사
      게시
:::
```
:::

### 트리맵

`treemap-beta`는 각 부분의 비중을 중첩된 사각형으로 나타냅니다. 비중이 클수록 면적도 넓습니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="페이지 수에 따른 문서 섹션"}
treemap-beta
"문서"
    "컴포넌트": 31
    "레퍼런스": 15
    "가이드"
        "시작하기": 6
        "작성": 8
        "빌드": 8
        "설정": 8
        "개발": 8
    "예제": 17
    "데모 결과": 14
:::
```
:::

### 블록

`block-beta`는 블록을 격자에 배치합니다. 흐름보다는 상대적인 위치가 중요할 때 사용합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 페이지 레이아웃"}
block-beta
  columns 3
  header["헤더 및 검색"]:3
  nav["섹션 메뉴"] article["본문"] toc["목차"]
  footer["푸터"]:3
:::
```
:::

### 패킷

`packet-beta`는 바이너리 형식의 패킷이나 레코드를 구성하는 필드와 비트를 보여 줍니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="패킷 헤더 TCP"}
packet-beta
  title 헤더 TCP
  0-15: "출발지 포트"
  16-31: "목적지 포트"
  32-63: "순서 번호"
  64-95: "확인 응답 번호"
  96-99: "길이"
  100-103: "예약"
  104-111: "플래그"
  112-127: "윈도 크기"
  128-143: "체크섬"
  144-159: "긴급 포인터"
:::
```
:::

## 아키텍처

### 시스템 컨텍스트

`C4Context`는 C4 모델의 첫 번째 수준으로, 시스템과 사용자, 외부 시스템을 보여 줍니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 시스템의 컨텍스트"}
C4Context
  title 문서 시스템의 컨텍스트
  Person(author, "작성자", "페이지 작성 형식: Markdown")
  Person(reader, "독자", "사이트에서 답 검색")
  System(docara, "Docara", "정적 사이트 빌드")
  System_Ext(git, "GitHub", "소스 보관")
  System_Ext(hosting, "호스팅", "빌드된 페이지 제공")
  Rel(author, git, "변경 제출")
  Rel(git, docara, "빌드 시작")
  Rel(docara, hosting, "게시 HTML")
  Rel(reader, hosting, "페이지 열기")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### 서비스 아키텍처

`architecture-beta`는 클라우드, 서버, 디스크, 데이터베이스 아이콘을 사용해 서비스와 그룹을 그립니다. 한글 등 비라틴 문자 레이블은 큰따옴표로 감싸세요.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 사이트 아키텍처"}
architecture-beta
  group site(cloud)["문서 사이트"]
  service cdn(internet)["CDN"] in site
  service web(server)["웹-서버"] in site
  service search(disk)["검색 인덱스"] in site
  service builds(database)["빌드 저장소"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## 계획과 이력

### 간트 차트

`gantt`는 달력 위에 작업 일정, 의존 관계, 마일스톤을 표시합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="릴리스 계획"}
gantt
  title 릴리스 계획
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section 준비
    페이지 감사    :done, audit, 2026-10-19, 3d
    다이어그램 갤러리 :active, gallery, after audit, 4d
  section 검증
    테스트 및 빌드   :tests, after gallery, 2d
    인수 검사          :crit, accept, after tests, 1d
  section 릴리스
    게시       :milestone, release, after accept, 0d
:::
```
:::

### 타임라인

`timeline`은 사건을 시간순으로 나열합니다. 릴리스 이력을 설명할 때 유용합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="릴리스 Docara 3"}
timeline
  title 릴리스 Docara 3
  section 14–18 10월
    3.0 : Framework 기본 포함
    3.2 : 사이트 용량 감소
  section 19–21 10월
    3.4 : 포털용 빌드
    3.5 : 배경 효과
    3.6 : 페이지 용량 검사
  section 21–23 10월
    3.7 : 페이지 404
    3.8 : 오류 코드 레퍼런스
:::
```
:::

### Git 브랜치

`gitGraph`는 브랜치, 커밋, 병합을 나타냅니다. 변경 작업의 순서를 설명하는 데 사용할 수 있습니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="변경 작업: Git"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "다이어그램 갤러리"
  commit id: "검증 Mermaid"
  checkout main
  commit id: "검색 수정"
  merge feature/gallery id: "브랜치 병합"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### 칸반

`kanban`은 상태별 열에 작업을 배치합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 작업 보드"}
kanban
  todo[할 일]
    t1[설정 페이지 설명]
    t2[영어 홈 페이지]
  doing[진행 중]
    t3[다이어그램 갤러리]@{ assigned: '작성자', priority: 'High' }
  review[검토 중]
    t4[새 로고]
  done[완료]
    t5[페이지 용량 검사]
:::
```
:::

## 그래프와 비교

### 원형 차트

`pie`는 전체에서 각 부분이 차지하는 비중을 표시합니다. 항목 수가 적고 비율이 중요할 때 사용합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="유형별 문서 페이지"}
pie showData
  title 유형별 페이지
  "지침서" : 38
  "컴포넌트" : 31
  "예제" : 31
  "레퍼런스" : 15
:::
```
:::

### 그래프

`xychart-beta`는 축 위에 막대와 선을 그립니다. 예를 들어 이 사이트의 페이지 용량을 전체 예산인 4.5MB와 비교할 수 있습니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="페이지 용량과 전체 예산"}
xychart-beta
  title "페이지 용량, MB"
  x-axis ["사이트 중앙값", "아이콘", "다이어그램", "갤러리"]
  y-axis "메가바이트" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### 사분면

`quadrantChart`는 두 축을 기준으로 항목을 네 그룹으로 분류합니다. 우선순위를 정할 때 유용합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 작업 우선순위"}
quadrantChart
  title 작업 우선순위
  x-axis 적은 노력 --> 많은 노력
  y-axis 낮은 효용 --> 높은 효용
  quadrant-1 계획 수립
  quadrant-2 즉시 실행
  quadrant-3 틈날 때 실행
  quadrant-4 생략
  페이지 설명: [0.2, 0.8]
  다이어그램 갤러리: [0.45, 0.7]
  영어판: [0.85, 0.9]
  새 아이콘: [0.3, 0.25]
  자체 다이어그램 엔진: [0.9, 0.15]
:::
```
:::

### 흐름

`sankey-beta`는 단계 사이를 이동하는 양을 띠의 너비로 표현합니다. 이 렌더러에서는 키릴 문자를 사용하면 다이어그램이 표시되지 않으므로 레이블은 라틴 문자로 작성하세요.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="빌드 과정에서 파일의 흐름"}
sankey-beta
Markdown pages,Build,118
Page settings,Build,118
Images,Build,40
Build,HTML pages,118
Build,Search index,118
Build,Assets,40
:::
```
:::

### 방사형 차트

`radar-beta`는 공통 평가 기준으로 여러 대상을 비교합니다.

:::example {label="다이어그램"}
```markdown
:::diagram {engine=mermaid title="문서 섹션의 품질"}
radar-beta
  title 섹션 품질
  axis complete["완전성"], accuracy["정확성"], examples["예제"], navigation["탐색"], speed["속도"]
  curve components["컴포넌트"]{5, 4, 5, 4, 3}
  curve settings["설정"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## 관련 문서

- [다이어그램](/ko/components/code-and-data/diagram/)
- [대화형 예제](/ko/components/blocks/example/)
- [수식](/ko/components/code-and-data/math/)
