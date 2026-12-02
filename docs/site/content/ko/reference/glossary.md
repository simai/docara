---
description: "Docara 문서와 오류 메시지에 쓰이는 잠금 파일, 매니페스트, 프리셋, Smart 컴포넌트, 빌드 기록 등의 용어를 설명합니다."
tags: [glossary, terms, lock, manifest, preset]
---

# 용어집

파일 이름, 설정 필드 및 오류 메시지에는 영문 용어가 그대로 쓰입니다. 아래에서 그 뜻을 확인하고 링크를 따라 사용법을 살펴보세요. 그 밖의 항목은 [참조 문서](/ko/reference/)에 있습니다.

## 프로젝트 및 설정

- **템플릿(template)** — `docara init`이 프로젝트를 생성할 때 사용하는 파일 모음입니다. `minimal`과 `showcase`가 있습니다. [템플릿과 환경](/ko/start/templates/)

- **페이지 메타데이터(front matter)** — Markdown 파일 맨 앞에서 두 `---` 행 사이에 작성하는 블록입니다. 제목, 설명, 태그 등을 지정합니다. [Markdown](/en/authoring/markdown/#page-metadata)

- **페이지 설정 파일(sidecar, `<page>.page.json`)** — Markdown 파일 옆에 두는 선택적 JSON 파일입니다. 해당 페이지에만 적용할 설정을 담습니다. [사이트·섹션·페이지 설정](/en/settings/levels-and-inheritance/)

- **페이지 프리셋(preset)** — `docs`는 메뉴와 목차가 있는 문서 페이지를, `landing`은 문서 메뉴와 목차가 없는 랜딩 페이지를 만듭니다. [레이아웃 영역](/en/settings/layout-and-regions/#two-page-views)

- **초기화(`$reset`)** — 한 설정 그룹의 상속값을 지우는 키입니다. [상속과 초기화 예제](/en/settings/levels-and-inheritance/#inheritance-and-reset-examples)

- **스키마(schema)** — 설정 파일이 따라야 하는 구조를 정의한 JSON 스키마입니다. 각 파일의 `schema` 필드가 스키마를 식별합니다. [JSON 스키마](/ko/reference/schemas/)

- **경로(route)와 슬러그(slug)** — 사이트에서 페이지를 여는 경로입니다. 기본적으로 Markdown 파일 경로를 따르며, 페이지 설정의 `slug`로 다른 경로를 지정할 수 있습니다. [메뉴와 섹션](/en/authoring/navigation/)

- **base_url과 site_url** — 각각 서버에서 사이트를 제공하는 경로와 사이트의 전체 공개 주소입니다. [사이트 주소와 검색 엔진](/en/settings/site-address/)

- **로캘(locale)** — `ko`, `en`, `fr-CA`와 같은 BCP 47 태그로 표시하는 사이트 언어입니다. **대체 로캘(fallback)**은 해당 언어에 없는 인터페이스 문구를 가져올 언어입니다. [다국어 사이트](/en/authoring/multilingual-site/)

- **파일 소유권(ownership)** — `.docara/engine/ownership.json`에 기록된 파일 소속입니다. Docara 패키지 소유(**package-owned**)와 프로젝트 소유(**project-owned**)로 구분합니다. Docara를 업데이트하면 패키지 소유 파일만 바뀝니다. [Docara 업데이트](/en/build/update/)

- **리디렉션(redirect)** — 이전 주소에서 새 주소로 독자를 보내는 페이지입니다. [리디렉션](/en/authoring/redirects/)

## 컴포넌트와 인터페이스

- **SIMAI Framework** — Docara가 사이트를 구성할 때 사용하는 UI 컴포넌트 라이브러리입니다. Docara 패키지에 정확한 버전이 포함됩니다.

- **Framework 잠금 파일(`simai-framework.lock.json`)** — 사이트에서 사용하는 SIMAI Framework 버전, 컴포넌트 설명 및 파일 해시를 고정합니다. [Framework 잠금 파일](/ko/reference/framework-lock/)

- **매니페스트(manifest)** — Smart 컴포넌트의 매개변수, 상태, 템플릿, 리소스와 버전을 기계가 읽을 수 있게 기술한 파일입니다. 빌드가 이를 기준으로 호출을 검증합니다. [Smart 컴포넌트](/en/development/smart-components/)

- **Smart 컴포넌트** — `ui.button`이나 `docara.navigation`처럼 자체 매니페스트를 갖춘 독립적인 UI 요소입니다. [ui.* Smart 컴포넌트](/en/components/simai-framework/smart-ui/)

- **형식이 지정된 Docara 컴포넌트(typed)** — `:::card`, `:::steps`처럼 문법이 정해져 있고 매개변수를 검증하는 블록입니다. **인라인 컴포넌트**는 `:badge[...]`처럼 문장 안에서 사용합니다. [컴포넌트 구조](/ko/start/component-model/)

- **속성과 슬롯(props, slots)** — 속성은 `type=info`처럼 이름을 붙여 전달하는 값이며, 슬롯은 버튼의 텍스트처럼 하위 콘텐츠를 넣는 자리입니다. 빌드 시 컴포넌트 설명에 따라 둘 다 검사합니다.

- **네임스페이스와 공급자(namespace, provider)** — `ui.`, `docara.` 또는 프로젝트 이름처럼 컴포넌트 이름 앞에 붙는 접두사와, 그 접두사를 쓰는 컴포넌트를 담당하는 주체입니다. [Smart 컴포넌트](/en/development/smart-components/)

- **렌더러(renderer)** — 빌드 중 Markdown이나 컴포넌트 호출을 HTML로 변환하는 부분입니다.

- **기본 Markdown(Native Markdown)** — 제목, 목록, 링크, 표, 코드와 각주 등 컴포넌트 없이 작성하는 일반 Markdown 문법입니다.

- **컴포넌트 상태(lifecycle)** — 사용 가능하면 `supported`, 사용 승인을 받지 못한 경우 `admission_pending`, `framework_gap`, `deferred` 등으로 표시합니다. [컴포넌트 카탈로그](/ko/components/)

- **컴포넌트 사용 승인(admission)** — SIMAI Framework 컴포넌트의 설명, 매개변수, 템플릿과 예제를 고정된 Framework 버전과 대조하여 Docara에서 사용할 수 있도록 하는 절차입니다. 승인 전 상태는 `admission_pending`입니다.

- **레이아웃(layout)** — 페이지의 영역과 각 영역에 배치할 요소를 정합니다. **영역(region)**은 `header`, `sidebar`, `main`, `outline`, `footer`의 다섯 부분입니다. 영역은 **섹션(section)**으로, 섹션은 **블록(block)**으로 구성됩니다. [레이아웃 영역](/en/settings/layout-and-regions/)

- **View Tree** — 레이아웃이나 섹션을 구성하는 검증 가능한 마크업 트리입니다. 임의의 HTML 대신 허용된 태그, 속성, SIMAI Framework 유틸리티로 표현합니다. [인터페이스 구성](/en/development/composition/)

- **뷰(view)** — 컴포넌트나 섹션을 표시하도록 등록한 템플릿 또는 마크업 트리입니다. 예를 들어 `docara.navigation`에는 `header`, `tree`, `compact` 뷰가 있습니다. [인터페이스 구성](/en/development/composition/)

- **사이트 셸(shell)** — 본문을 둘러싼 공통 UI입니다. 머리글, 메뉴, 목차, 검색과 바닥글이 해당됩니다. 프로젝트는 바인딩을 통해 이 요소들을 교체할 수 있습니다. [인터페이스 구성](/en/development/composition/#shell-parts)

- **데이터 바인딩(binding)** — 셸의 Smart 컴포넌트에 데이터를 제공하는 연결입니다. 예를 들어 `docara.navigation`에는 메뉴 트리를 전달합니다.

- **Atlas** — 프로젝트에서 사용할 수 있는 레이아웃, 섹션, 블록, 뷰 및 바인딩을 나열한 목록입니다. `docara atlas`로 확인합니다. [인터페이스 구성](/en/development/composition/)

- **히어로(hero)와 서피스(surface)** — 각각 랜딩 페이지의 첫 화면과 페이지의 일부를 둘러싸는 스타일 영역입니다. **오버레이(overlay)**는 배경 이미지 위에 어두운 층을 더해 텍스트를 읽기 쉽게 합니다. [히어로](/en/components/layout/hero/) · [서피스](/en/components/layout/surface/)

## 빌드와 검증

- **빌드 환경(environment)** — `build` 뒤에 오는 `local`이나 `production` 같은 이름입니다. 결과는 `build_<환경>`에 기록합니다. Production은 실제 공개 사이트, staging은 게시 전 검증용 복사본입니다. [사이트 빌드](/en/build/php-only/)

- **리소스(asset)** — HTML 외에 페이지에 필요한 스타일시트, 스크립트, 글꼴, 이미지 파일입니다. 빌드는 사용하는 리소스를 복사하고 해시를 기록합니다.

- **런타임(runtime)** — 독자의 브라우저에서 실행되는 SIMAI Framework와 컴포넌트의 CSS 및 JavaScript입니다. 정확한 버전은 Framework 잠금 파일에 고정됩니다.

- **리비전(revision)** — Git 커밋 해시로 식별하는 소스 코드의 특정 버전입니다. Framework 잠금 파일은 SIMAI Framework 리비전을 고정합니다.

- **산출물(artifact)** — Framework가 배포하는 컴포넌트 파일, 페이지 계획, 페이지 문서 등 배포나 빌드의 한 단계에서 생성한 결과물입니다.

- **대표 주소(canonical)** — 검색 엔진에 알릴 페이지의 기본 주소입니다. Docara는 각 페이지에 이를 기록하며 `site_url`이 있으면 전체 주소를 작성합니다. [사이트 주소와 검색 엔진](/en/settings/site-address/)

- **빌드 기록(receipt)** — 빌드 결과 옆의 `build_<환경>.docara/` 디렉터리에 저장하며, 어떤 입력에서 무엇을 빌드했는지 기록합니다. `verify-static`, `build --page`, `inspect`가 이 파일들을 읽습니다.

- **최종 페이지 계획(resolved page plan)** — 상속 처리 후 페이지에 실제 적용하는 설정과 각 값의 출처입니다. [JSON 스키마](/ko/reference/schemas/#빌드-결과의-페이지-계획)

- **설정값의 출처(provenance)** — 각 설정값을 어느 파일에서 지정했는지 기록한 정보입니다. [설정값의 출처](/en/settings/levels-and-inheritance/#where-a-value-came-from)

- **Composition Recipe와 Composition Document** — 전자는 Docara가 SIMAI Framework 빌더에 전달하는 페이지 설명이고 후자는 빌더가 반환하는 완성된 페이지 트리입니다. [아키텍처](/en/development/architecture/)

- **verify-static** — 빌드된 디렉터리의 페이지, 링크와 프래그먼트, 리소스, 검색 및 빌드 기록을 검사하는 명령입니다. [빌드 검증](/en/build/verify/)

- **Fail closed** — 잘못된 입력을 만나면 작성자의 의도를 추측하지 않고 빌드를 중단하는 규칙입니다. [보안](/ko/reference/security-and-errors/)

- **해시(SHA-256)** — 파일 내용의 지문입니다. 빌드 시 파일 변경 여부를 알아내는 데 사용합니다.

## 개발

- **시험 실행(dry-run)과 해시 기반 적용(hash-bound apply)** — 먼저 명령이 변경 계획과 식별자를 표시합니다. 이후 바로 그 계획만 적용하며, 입력 파일이 바뀌면 적용을 거부합니다. [개발자 및 AI 에이전트 SDK](/en/development/developer-sdk/)

- **미리보기(preview)** — 검토를 위해 단일 페이지, 영역 또는 컴포넌트를 `.docara-preview/`에 빌드합니다. 이 결과는 게시용 사이트에 포함되지 않으며 `verify-static`이 거부합니다. [인터페이스 구성](/en/development/composition/#preview)

- **기준 예제(fixture)** — 테스트가 실제 렌더링 결과를 대조할 수 있도록 만든 컴포넌트 호출 예제입니다.

- **SDK와 MCP** — 개발자와 AI 에이전트용 명령(`inspect`, `schema`, `scaffold`, `validate`, `preview`, `test`, `qa`) 및 같은 명령을 MCP 프로토콜로 제공하는 선택적 어댑터입니다. [개발자 및 AI 에이전트 SDK](/en/development/developer-sdk/)
