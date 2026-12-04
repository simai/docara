---
description: Docara가 파일과 디렉터리로 메뉴를 만드는 방법입니다. 섹션 개요, 순서와 숨김, 상단 메뉴, 탐색 깊이, 좁은 화면에서의 동작을 다룹니다.
tags: [메뉴, 탐색, 섹션, 순서, order, hidden]
---

# 메뉴와 섹션

Docara는 Markdown 파일 구조에서 왼쪽 메뉴를 생성합니다. 항목을 나열하는 별도의 파일이 없으므로 페이지를 추가하면 메뉴에 나타나고 파일을 옮기면 트리에서의 위치도 바뀝니다.

## 트리 구성 방식

계층은 공개 `slug` 대신 디렉터리와 Markdown 파일에서 가져옵니다. 섹션 페이지와 이름이 같은 디렉터리는 한 항목이 됩니다. 링크를 선택하면 섹션 개요가 열리고 별도 버튼을 누르면 하위 문서가 펼쳐집니다.

```text
content/
  guides.md
  guides/
    install.md
    configuration.md
    configuration/
      theme.md
      advanced/
        overrides.md
```

`guides.md` 대신 `guides/index.md`를 사용할 수 있지만 두 형식을 함께 쓰면 안 됩니다. 개요 페이지가 없는 디렉터리는 링크 없는 그룹으로 남습니다.

메뉴는 최대 네 단계까지 표시합니다. 더 깊은 곳에 페이지가 있으면 `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED`로 빌드가 중단됩니다. 페이지를 한 단계 위로 옮기거나 섹션을 합치세요.

## 순서와 표시 여부

항목의 순서와 표시 여부는 같은 디렉터리의 `<page>.page.json`에서 지정합니다. 섹션 페이지는 개요 파일에 대응하는 설정(예: `guides.page.json`)을 사용합니다.

```json
{
  "schema": "docara.page.v1",
  "navigation": { "order": 20 }
}
```

- `navigation.order`는 0 이상의 정수입니다. 형제 항목 중 값이 작을수록 위에 표시됩니다.
- `order`가 없는 페이지는 명시한 페이지 뒤에 옵니다.
- 값이 같으면 원본 파일 경로로 일관된 순서를 정합니다.
- `navigation.hidden: true`는 메뉴에서 페이지를 숨깁니다.

섹션의 모든 페이지에 `order`를 지정하세요. 그렇지 않으면 영어 파일명이 순서를 결정하므로 의도한 읽기 순서와 다를 수 있습니다.

숨긴 페이지도 공개 HTML로 남아 직접 링크로 열 수 있습니다. 검색에서도 제외하려면 `search.indexed: false`를 추가하세요. 숨긴 페이지에 표시할 하위 항목이 있으면 메뉴에 링크 없는 그룹으로 남습니다. `hidden`과 `indexed`는 접근 권한을 제한하지 않습니다.

## 사이트 상단 메뉴

헤더의 주요 링크는 루트의 `content/<locale>/section.json`에서 지정합니다. 레이블은 로캘별로 지정하므로 언어마다 항목과 순서가 달라도 됩니다.

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {
        "id": "guide",
        "label": "안내서",
        "href": "/ko/start/",
        "sections": ["/ko/start/", "/ko/authoring/", "/ko/settings/", "/ko/build/"]
      },
      {"id": "components", "label": "컴포넌트", "href": "/ko/components/"}
    ]
  }
}
```

`id`는 고정 식별자, `label`은 현지화된 문구, `href`는 내부 경로, 앵커 또는 안전한 HTTPS 주소입니다. 단일 수준 항목을 최대 여덟 개까지 지정할 수 있습니다.

검색, 언어, 설정 다음에 헤더 오른쪽 끝에 저장소 아이콘을 표시하려면 `header_navigation`에 `https://…` 주소를 가진 `repository` 필드를 추가합니다.

```json
{
  "header_navigation": {
    "enabled": true,
    "repository": "https://github.com/simai/docara",
    "items": [{"id": "home", "label": "홈", "href": "/ko/"}]
  }
}
```

github.com 주소에는 GitHub 로고를, 다른 주소에는 일반 코드 아이콘을 표시합니다. 화면 낭독기용 문구는 `lang.json`의 `navigation.repository`에서 가져옵니다. 사이트 전체에서 아이콘을 숨기려면 `repository`를 제거하세요. 하위 섹션은 이 필드를 상속합니다. 특정 섹션에서만 숨기려면 그 섹션에 `"$reset": true`와 필요한 다른 필드를 포함하고 `repository`를 뺀 `header_navigation`을 지정합니다.

선택 사항인 `sections`로 주소를 바꾸지 않고 여러 최상위 섹션을 하나의 메뉴 항목에 연결할 수 있습니다. 각 섹션의 페이지에서 해당 항목이 강조되고 사이드바에는 섹션들이 개별 그룹으로 함께 표시됩니다. 섹션이 많아도 상단 메뉴는 두세 항목으로 유지할 수 있습니다. 하위 섹션에서 메뉴를 끄려면 `"header_navigation": {"enabled": false}`를 사용하세요. 상속한 목록을 교체하려면 새 `items`를 지정합니다. 목록은 인덱스별이 아니라 전체 단위로 상속됩니다.

상단 메뉴 항목은 해당 페이지와 해당 섹션의 모든 페이지에서 강조됩니다. 빌드할 때 현재 페이지의 탐색 상위 경로에서 가장 높은 항목 하나를 선택합니다. 일치하는 항목이 없으면 주소의 시작 부분이 가장 길게 일치하는 항목을 선택합니다. 홈 항목은 홈페이지에서만 강조됩니다. 현재 페이지에는 `aria-current="page"`, 섹션 항목에는 `aria-current="true"`가 지정되며 왼쪽 메뉴의 활성 항목과 같은 모양으로 표시됩니다.

사이트 헤더는 모든 SIMAI 사이트에서 사용하는 SIMAI Framework의 `sf-header-site`입니다. 넓은 화면에서는 브랜드와 검색, 언어, 설정, 저장소 버튼 사이에 상단 메뉴가 놓입니다. 너비가 1152px(Framework의 `xl`) 미만이면 메뉴를 줄이거나 자르지 않고 브랜드 왼쪽에 메뉴 버튼을 표시합니다. 링크는 ‘탐색’ 패널로 이동하며 ‘주요 메뉴’ 다음에 문서 트리가 표시됩니다. 상단 메뉴가 없으면 왼쪽 메뉴가 사라지는 960px(`lg`) 미만에서 버튼이 나타납니다. 문서 트리가 없는 랜딩 페이지의 패널에는 주요 링크만 표시됩니다. 버튼, Escape, 패널 바깥 클릭, 링크 선택으로 닫으며 스크롤 위치를 기억합니다.

## 전체 트리 또는 현재 섹션 표시

`navigation.scope=section`이면 사이드바에는 독자가 보고 있는 최상위 섹션의 페이지만 남습니다. `navigation.scope=site`는 전체 사이트 트리를 표시합니다.

상단 메뉴가 있으면 기본 범위는 `section`입니다. 위에서 섹션을 선택하고 왼쪽에서 해당 섹션의 페이지를 보므로 주요 섹션을 상단 메뉴에 넣으세요. 상단 메뉴가 없으면 기본값은 `site`입니다. 명시한 `navigation.scope`가 이 기본 규칙보다 우선합니다.

사이트 메뉴에서 숨긴 섹션(해당 `section.json`에 `navigation.hidden: true` 지정)은 예제용 데모 사이트처럼 자체 페이지에서 전체 사이트 메뉴를 표시합니다. 해당 섹션의 페이지만 서로 보이게 하려면 같은 `section.json`에 `"scope": "section"`을 추가합니다.

```json
{
  "schema": "docara.section.v1",
  "navigation": {"hidden": true, "scope": "section"}
}
```

사이드바에는 이 섹션의 페이지가 각자의 `order` 순으로 표시되고 섹션 자체는 사이트 메뉴에서 숨겨진 상태를 유지합니다.

상단 메뉴, 이동 경로, 검색, 페이지 간 이동은 계속 전체 트리를 사용합니다.

## 현재 페이지와 좁은 화면

현재 링크에는 `aria-current="page"`가 지정되고 상위 항목은 모두 자동으로 펼쳐집니다. 넓은 화면에서는 트리가 왼쪽에 고정됩니다. 좁은 화면에서는 ‘탐색’ 패널이 본문 위에 열려 글이 밀리지 않습니다. Escape, 닫기 버튼, 어두워진 배경 클릭으로 패널을 닫으면 열었던 버튼으로 포커스가 돌아갑니다.

이동 경로, 페이지 목차, ‘이전’과 ‘다음’ 링크도 같은 트리에서 생성되어 순서가 일치합니다. 자세한 내용은 [읽기 환경](/ko/settings/reading/)을 참고하세요. 랜딩 페이지(`preset: landing`)에서는 표시하지 않습니다.

메뉴는 단일 Smart 컴포넌트 `docara.navigation`가 `header`(상단 메뉴), `tree`(왼쪽 트리), `compact`(모바일 패널) 형식으로 표시합니다. 사이트 설정에서는 메뉴 템플릿이나 클래스, 렌더링 방식을 지정하지 않습니다. 레이아웃 영역에서 메뉴를 교체하거나 확장하는 방법은 [레이아웃 영역](/ko/settings/layout-and-regions/)을 참고하세요.

## 변경 후

페이지를 추가, 이름 변경, 삭제하거나 `order`, `hidden`, 상단 메뉴 항목을 변경한 뒤에는 전체 빌드를 실행합니다. 메뉴, 검색, 이동 경로, 페이지 간 이동은 모든 페이지에서 파생된 공통 데이터입니다. 페이지 이름을 바꾸면 이전 주소에서 새 주소로 [리디렉션](/ko/authoring/redirects/)을 추가하세요.

## 관련 문서

- [읽기 환경](/ko/settings/reading/) — 이동 경로와 페이지 이동
- [리디렉션](/ko/authoring/redirects/)
- [navigation 및 header_navigation 필드](/ko/reference/section-and-page/)
