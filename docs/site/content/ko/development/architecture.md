---
description: "Docara 패키지의 구성, 빌드 단계, 기준 데이터로 사용되는 파일을 설명합니다."
---

# 아키텍처

Docara는 `simai/docara` 패키지 하나로 구성됩니다. 이 패키지가 CLI, JSON 스키마, 설정 상속, Markdown에서 HTML로의 변환, SIMAI Framework 연동, 새 프로젝트 템플릿, 정적 사이트 빌드를 담당합니다.

디렉터리에 `docara.site.v1` 스키마의 `docara.json`이 있으면 Docara 프로젝트로 인식합니다.

## 빌드 단계

:::steps
1. 사이트, 섹션, 페이지 설정과 Framework 잠금 파일을 읽고 검증합니다.
2. 페이지마다 설정을 상속하고 각 값의 출처를 확인합니다.
3. Markdown과 Smart 호출을 메모리에서 한 번만 컴파일하여 형식이 지정된 `DocumentIr`을 만듭니다.
4. 검증한 설정을 바탕으로 페이지, 영역, 섹션, 블록을 준비합니다. 이 구조를 Recipe로 변환해 SIMAI Framework의 표준 빌더에 전달하고 Composition Document를 얻습니다. 검증한 문서에서 PHP 렌더러의 입력을 복원합니다.
5. 경로와 사이트의 기준 구조를 생성합니다.
6. 같은 구조에서 보이는 메뉴, 탐색 경로, 이전·다음 페이지를 구합니다.
7. 공통 컴포넌트 레지스트리와 Smart 컴포넌트의 단일 진입점으로 본문을 렌더링합니다. 레이아웃 영역에는 등록된 템플릿과 변경 불가능한 뷰 모델을 사용합니다.
8. PageBuilder 결과로 색인, 메뉴, 탐색 경로, 목차, 인접 페이지, 검색, 기계 판독용 컴포넌트 카탈로그를 만듭니다.
9. 등록된 게시 템플릿으로 전체 HTML 후보 문서를 만들고 Framework의 공통 Asset Planner에 전달합니다.
10. 기존 Loader 레지스트리에서 최초 화면에 필요한 CSS, JS, 의존성을 구합니다. 이 계획으로 문서를 다시 만들고 최종 HTML에서도 계획이 유지되는지 확인합니다.
11. HTML, 이름에 콘텐츠 해시가 들어간 CSS, 페이지별 Framework 기록, 검색 색인, 나머지 계획을 기록합니다.
12. 모든 단계가 성공하면 현재 `build_*` 디렉터리를 트랜잭션 단위로 교체합니다.

:::

## 메뉴와 목차

사이트의 기준 구조에는 숨긴 페이지도 들어갑니다. 메뉴를 만들 때는 숨긴 페이지를 제외하되 그 아래에 있는 공개 하위 분기는 유지합니다. 탐색 경로와 인접 페이지도 같은 구조에서 가져오므로 메뉴, 경로, 페이지 순서가 일치합니다.

목차는 Smart 컴포넌트를 삽입하기 전에 Markdown에서 생성한 안전한 HTML을 기준으로 만듭니다. H1~H6마다 고유 `id`를 부여하고 `docara.toc`는 H2에서 `reading.toc_depth`로 지정한 깊이(최대 H6)까지 표시합니다. 오른쪽 영역의 설정 이름인 `outline`은 레이아웃 영역의 고정 이름입니다.

## 원본 데이터와 파생 결과

- `resources/component-catalog/native`, `typed`, `smart`, `requirements`에는 담당자가 작성한 컴포넌트 기능 정보가 있습니다.
- Framework 잠금 파일의 정확한 버전과 컴포넌트 매니페스트로 허용되는 Smart 컴포넌트를 결정합니다.
- `EffectiveComponentCatalogBuilder`는 검증할 카탈로그 하나를 만듭니다.
- 컴포넌트 페이지는 Markdown으로 작성하고 별도 페이지 생성기 없이 PageBuilder 결과의 메타데이터에서 목록을 만듭니다.
- `_docara/component-catalog.json`, HTML, 진단 기록은 원본에서 생성하는 결과물입니다.

컴포넌트 기술 정보에는 고정 식별자, 계약, 상태를 저장합니다. 한국어 페이지 하나의 본문은 Markdown 파일 하나에 있고 반복되는 인터페이스 레이블은 `content/ko/lang.json`에 있습니다. 패키지의 기준 예제나 다른 언어 데이터가 해당 페이지의 본문을 결정하지 않습니다.

## 페이지 문서

모든 페이지는 하나의 PageBuilder와 SIMAI Framework의 공통 Composition Recipe 빌더를 거칩니다. `DocumentIr`은 읽어 들인 Markdown의 형식화된 표현입니다. Composition Document는 페이지와 영역, 섹션, 블록을 조합한 결과입니다. 레이아웃 빌더는 PageBuilder의 형식화된 결과만 받으므로 원시 HTML이나 별도로 생성한 페이지로 우회할 수 없습니다.

파일이 원본 데이터입니다. 데이터베이스, 브라우저 편집, 역할, 승인 워크플로는 Docara의 기능 범위 밖에 있습니다.

`resources/publisher/templates/page.php`는 HTML 문서의 바깥 템플릿입니다. 페이지 레이아웃 요소는 `resources/publisher/components`의 등록된 템플릿에 있으며 Docara Smart 컴포넌트의 템플릿, 설명, CSS/JS는 `resources/smart`에 있습니다. `resources/portable`에는 공통 레이아웃 그리드와 문서 전체 동작이 있습니다. 빌더 자체에는 HTML, CSS, 브라우저 코드가 없습니다.

## 빌드 요구 사항

PHP 8.2 이상과 Node.js 20 이상이 필요합니다. Composition Recipe 런타임이 포함된 고정 버전 SIMAI Framework가 Docara 패키지에 들어 있습니다. Node.js는 전체 빌드당 한 번 공통 Recipe 해석기를 실행합니다. 작성자가 별도의 프런트엔드 프로젝트를 만들 필요는 없습니다. 완성된 정적 사이트를 호스팅할 때는 PHP와 Node.js가 필요하지 않습니다.

`PATH`에 `node`가 없으면 Node.js 실행 파일의 경로를 지정하세요.

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

선택 환경 변수 `DOCARA_SIMAI_UI_ROOT`(또는 `SIMAI_UI_ROOT`)로 같은 Recipe 사양을 구현한 다른 Framework 배포본을 지정할 수 있습니다. 일반 빌드에서는 생략하세요.

빌드 보고서에는 페이지별 Recipe와 완성된 Document의 해시가 있습니다. 검증에 실패하면 빌드 후보 작성을 중단하고 이전 결과를 보존합니다. [두 가지 페이지 변형](/ko/development/examples/)에서 명시적인 Recipe가 설정에 따라 머리글을 선택하는 예를 볼 수 있습니다. 일반 페이지의 Recipe는 자동으로 생성됩니다.
