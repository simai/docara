# 페이지 작성

Docara는 프로젝트 파일을 기준으로 사이트를 빌드합니다. Markdown에는 페이지의 본문과 구조를, JSON에는 사이트와 섹션, 개별 페이지의 설정을 작성합니다. 빌드하면 HTML, 검색 색인, 검증에 사용할 기록 파일이 생성됩니다.

:::card
## 기본 원칙

일반 Markdown으로 시작하세요. 모양이나 탐색을 설정할 때만 JSON을 추가합니다. Markdown으로 표현하기 어려울 때는 해당 컴포넌트의 참조 페이지에서 정확한 호출 구문을 복사하세요.

:::

## 작성 순서

1. [Markdown으로 페이지를 작성합니다](/ko/authoring/markdown/). 제목, 목록, 링크, 표, 코드, 페이지 메타데이터를 추가할 수 있습니다.
2. [메뉴에 페이지를 배치합니다](/ko/authoring/navigation/). 섹션과 순서, 숨길 페이지, 상단 메뉴를 지정합니다.
3. 여러 언어를 지원한다면 [다국어 사이트](/ko/authoring/multilingual-site/)를 구성합니다.
4. 페이지 주소가 바뀌면 [리디렉션을 선언합니다](/ko/authoring/redirects/).
5. 필요하면 [페이지 프로필](/ko/authoring/page-profiles/)과 [문서 최신성](/ko/authoring/documentation-tracking/) 검사를 켭니다.
6. Markdown만으로 부족하다면 [컴포넌트를 선택합니다](/ko/components/).
7. [모든 독자가 페이지에 접근할 수 있는지](/ko/authoring/accessibility/) 확인합니다.
8. [사이트 설정](/ko/settings/)에서 모양을 조정하고 [빌드 결과를 검증합니다](/ko/build/verify/).

## 빌드 결과는 원본 파일에서 수정하세요

`build_*` 디렉터리, `build_*.docara/`의 기록 파일(`resolved-page-plans.json`, `redirects.json` 등), `_docara/component-catalog.json`은 빌드할 때마다 새로 생성됩니다. 결과가 기대와 다르면 Markdown이나 JSON 원본을 수정하고 다시 빌드하세요.

## 문서와 랜딩 페이지

문서(`docs`)와 랜딩 페이지(`landing`)는 같은 콘텐츠 형식, SIMAI Framework 버전, 보안 규칙을 사용합니다. 문서에는 메뉴와 목차가 있고 랜딩 페이지는 이 요소를 생략해 콘텐츠에 집중합니다. 자세한 내용은 [레이아웃 영역](/ko/settings/layout-and-regions/)을 참조하세요.
