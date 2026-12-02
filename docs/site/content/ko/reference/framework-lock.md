---
description: "simai-framework.lock.json에서 고정하는 Core 및 Smart 리비전, 매니페스트, 소비자 정책, 해시, 배포 리소스를 설명합니다."
---

# Framework 잠금 파일

`simai-framework.lock.json`은 Core와 Smart의 정확한 리비전, 레지스트리 식별자, 매니페스트, 소비자 정책, 파일 해시 및 배포 리소스를 한데 묶습니다. Smart 산출물과 글꼴 외에도 Core의 로컬 런타임 패키지를 고정합니다. 여기에는 초기화 JavaScript, 필요한 webpack 및 언어 청크, Material Symbols, 허용된 컴포넌트 리소스와 Docara가 사용하는 유틸리티가 포함됩니다.

## 별도의 잠금 파일을 사용하는 이유

화면 구성 JSON은 페이지 모양을 결정합니다. 새 Smart 컴포넌트의 사용 허가는 별도로 관리합니다. 런타임에서 쓸 수 있는 기능을 변경 불가능한 입력으로 고정하면 빌드할 때 검증하고 빌드 간 차이도 비교할 수 있습니다.

`main`, `master`, `latest`처럼 대상이 바뀌는 참조는 허용하지 않습니다. 게시 전에 로컬에 배치한 파일을 SHA-256으로 검증합니다. 런타임 패키지 매니페스트에는 배포 디렉터리를 기준으로 한 각 경로와 경로순으로 정렬된 전체 목록이 기록됩니다. Core는 `window.sfPath`를 기준으로 지연 로드 청크와 유틸리티를 찾으므로 `distr` 아래의 상대 경로를 보존해야 합니다.

## 확인할 사항

1. 잠금 파일의 스키마는 `docara.framework_lock.v1`입니다.
2. 각 리비전이 변경 불가능한 식별자로 고정되어 있습니다.
3. 번들 매니페스트와 공급자 리비전이 잠금 파일과 일치합니다.
4. 리소스 계획에는 허용된 의존성과 명시적으로 생략하기로 한 항목만 있습니다.
5. 빌드와 `verify-static`이 정확히 같은 입력을 사용해 통과합니다.

Docara 빌드에는 jsDelivr, Google Fonts와 같은 외부 리소스 서버가 필요하지 않습니다. Inter, Material Symbols, Core, 유틸리티 및 허용된 Smart 리소스는 `_docara/vendor`와 `_docara/framework`에 게시됩니다. 본문에 작성한 외부 사이트 링크는 독자를 위한 일반 링크이며 런타임 의존성에서 제외됩니다.

컴포넌트 이름이나 런타임 파일이 있어도 사용이 허가된 것은 아닙니다. 작성 규약, 매니페스트, 의존성, 호스트 렌더러, 접근성, 테스트 및 소비자 정책이 모두 갖춰져야 합니다.

현재 사이트에 실제로 사용된 버전과 식별자는 `simai-framework.lock.json`, `build_<environment>.docara/resolved-page-plans.json`, `_docara/component-catalog.json`에서 확인하세요. 커밋, Core/Smart 쌍의 ID와 컴포넌트 목록을 수동으로 옮겨 적으면 빌드 결과와 달라질 수 있습니다.

Framework는 Smart 컴포넌트와 Core의 동작 컴포넌트를 함께 제공합니다. 예를 들어 `sf-scrollbar`는 `overlay`, `persistent`, `standard`, `hidden` 모드를 제공합니다. Docara는 `layout.scrollbar.preset`으로 모드를 선택하며 스크롤바 구현은 Framework에서 가져옵니다.

## 잠금 파일의 필드

`docara init`은 프로젝트를 만들 때 잠금 파일도 생성합니다. 빌드에서 고정된 파일들의 해시를 검증하므로 보통 이 파일을 직접 수정하지 않습니다. 아래 표에서 고정되는 항목을 확인하세요.

### SIMAI Framework 버전과 빌드

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### 파일 및 리소스

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### 아이콘 및 글꼴

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### 컴포넌트 설명

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## Smart 컴포넌트 검증

실제로 지원되는 기능은 `docara atlas --json`과 `docara inspect smart <id> --json`으로 확인하세요. 공급자와 독립적인 식별자는 `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1`입니다. 저장소 호환성 별칭, 공급자 어댑터와 템플릿 ABI는 별도로 표시됩니다.

현재 허용된 폼 컴포넌트는 `ui.input`, `ui.dropdown`, `ui.checkbox`입니다. 항목이 있는 드롭다운은 정확한 버전으로 고정된 텍스트 전용 `ui.list-item`에 의존합니다. 관련 아이콘, 아바타 및 태그는 지원 범위에 포함되지 않습니다.

각 Smart 컴포넌트는 게시 전에 스키마, 배포 주체, 네임스페이스, 템플릿, 리소스, 하이드레이션 및 해시 검사를 거칩니다.

## 브라우저 저장소를 사용할 수 없을 때

고정된 Core가 브라우저 저장소를 사용하는 경우 통합 계층은 현재 페이지에서만 작동하는 제한된 메모리 저장소를 대신 제공할 수 있습니다. 데이터는 영구 저장되지 않으며 별도의 SIMAI Framework 구현이 생기지도 않습니다.

## 잠금 파일이 보장하는 범위

잠금 파일은 특정 빌드에서 소비자가 사용할 수 있는 범위만 보장합니다. 로컬 패키지에 파일이 있어도 임의의 Framework 컴포넌트를 직접 사용할 수는 없습니다. 전체 생태계의 준비 상태, 운영 환경 적용이나 공개 릴리스 준비 여부, 다른 원본 파일의 배포 권한도 이 파일로 증명할 수 없습니다.

## 관련 문서

- [JSON 스키마](/ko/reference/schemas/)
- [Docara 업데이트](/ko/build/update/) — 고정된 버전 변경 방법
- [Smart 컴포넌트](/ko/development/smart-components/) — 잠금 파일을 통한 컴포넌트 사용 승인
