---
title: "개발자 및 AI 에이전트용 SDK"
description: "개발자나 AI 에이전트가 Docara 명령으로 프로젝트의 컴포넌트와 레이아웃을 찾아 생성하고 검증하며 미리 보는 방법입니다."
tags: [development, sdk, smart, design, mcp, ai, safety]
---

# 개발자 및 AI 에이전트용 SDK

SDK 명령을 사용하면 개발자나 AI 에이전트가 Docara 자체를 수정하지 않고 프로젝트 전용 컴포넌트 또는 레이아웃을 추가할 수 있습니다. 검증과 미리보기는 일반 빌드와 같은 레지스트리 및 페이지 빌더를 사용합니다. 따라서 SDK에서 통과한 결과는 사이트에서도 빌드할 수 있습니다.

## 빠른 시작

프로젝트 루트에서 명령을 실행하세요.

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/ko/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/ko/project-demos/ --json
```

AI 에이전트가 먼저 실행할 명령은 `capabilities`입니다. 설치한 Docara 버전에 실제로 있는 동작, 매개변수, 스키마를 반환합니다. 다른 프로젝트나 최신 버전에서 제공되는 기능이 현재 버전에도 있다고 가정하지 마세요.

처음부터 단계별로 따라 하려면 [첫 프로젝트 컴포넌트](/ko/start/first-component/)를 참조하세요.

## 단계별 사용법

CLI의 일반 출력과 `--json`, 선택 사항인 MCP는 같은 Docara 서비스를 호출하므로 검증 규칙도 같습니다.

### 1. 기존 기능 찾기

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

다음 명령은 읽기 전용입니다. 결과에는 작업, 대상, 결과 코드, 담당 주체, 파일 경로와 값의 출처 위치, 안내가 포함됩니다.

### 2. 계획을 만들고 결과 미리 보기

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/ko/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/ko/project-demos/ --json
```

`--dry-run`은 파일을 쓰지 않습니다. 생성할 파일 경로와 내용, 기존 파일의 해시, 계획 번호 `plan_id`를 표시합니다. 미리보기는 빌드와 같은 코드로 페이지 조각을 생성하지만 별도 디렉터리에 저장하므로 사이트에는 포함되지 않습니다.

스크립트에서 계획 번호를 가져오려면 `--json`을 사용하세요.

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. 계획 적용

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

dry-run에 표시된 계획만 적용할 수 있습니다. Docara가 파일을 쓰기 전에 모든 해시를 다시 확인합니다. 다음과 같은 경우 변경 없이 중단합니다.

- dry-run 이후 설정이나 파일이 바뀌었습니다.
- 파일이 이미 있거나 대소문자만 다른 파일이 있습니다.
- `..` 또는 링크를 통해 경로가 프로젝트 디렉터리 밖으로 나갑니다.
- 대상이 Docara 자체 파일, 잠금 파일, 빌드 결과 또는 프로젝트 밖의 디렉터리입니다.

### 작업이 거부된 경우

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

계획, 보고서, 빌드 기록을 임의로 수정하지 마세요. 프로젝트 원본에서 원인을 고치고 탐색과 dry-run을 다시 실행해 새 계획을 얻으세요. 코드별 조치는 [개발 도구 오류](/ko/reference/errors/developer/)를 참조하세요.

## 조회할 수 있는 항목

`list`, `inspect`, `schema`는 컴포넌트(`smart`), 레이아웃(`layout`), 뷰(`view`), 섹션(`section`), 블록(`block`), 공급자(`provider`), 테스트 데이터(`fixture`), 상태(`state`), 스키마(`schema`)를 다룹니다. 일반 출력과 `--json`은 같은 `docara.operation_result.v1`의 두 표현입니다. 각 항목에 고정 코드, 수준, 담당 주체, 값의 출처, 파일 위치, 안내가 있습니다.

`schema smart --json`은 SIMAI Framework가 관리하는 원본 `manifest.json` 스키마를 그대로 반환합니다. Docara는 여기에 사용 승인 규칙 `docara.smart_admission.v1`을 추가 적용합니다. 별도 파일 형식이 생기는 것은 아니므로 템플릿의 `manifest.json`도 이 스키마로 직접 검증할 수 있습니다.

`inspect smart`는 Framework, Docara, 프로젝트 컴포넌트를 같은 방식으로 설명합니다. 형식은 `sf.smart_artifact_abi` 버전 `1.0.0`입니다. `provider_adapter`와 `template_abi`는 공급자가 컴포넌트를 연결한 방식을 나타냅니다. 예전 형식 이름 `sf5.smart.artifact.v1`은 하위 호환 별칭(`storage_compatibility_alias`)으로만 보존합니다.

## SDK가 작성할 수 있는 파일

`scaffold`는 `smart/` 또는 `design/`에 새 파일만 만듭니다. 기존 컴포넌트를 덮어쓰거나 `src/`, `resources/`, `content/`, `assets/`, 잠금 파일, 빌드 결과, 다른 저장소에 쓸 수 없습니다. `..`을 이용한 디렉터리 이탈, 심볼릭 링크, 하드 링크, 네임스페이스 중복, 오래된 계획도 거부합니다.

컴포넌트 템플릿은 SIMAI Framework 5의 Smart 컴포넌트 형식을 따릅니다. 디자인 템플릿은 서로 연결된 레이아웃과 뷰, 섹션과 뷰, 블록을 생성합니다. 생성 즉시 검증할 수 있고 페이지 JSON 설정에서 선택할 수 있습니다. 이후 수정할 때도 각 파일의 스키마를 따라야 합니다.

## 시각적 검증

```bash
docara qa smart ui.dropdown --page=/ko/project-demos/ --dry-run --json
```

명령은 별도의 미리보기와 캡처 계획을 만듭니다. 넓고 좁은 화면, 밝은 테마와 어두운 테마, 왼쪽에서 오른쪽과 오른쪽에서 왼쪽으로 쓰는 방향을 포함합니다. 계획에 캡처 대상이 컴포넌트, 영역, 전체 레이아웃 중 무엇인지 표시됩니다.

이후 세 단계를 수행합니다.

1. 브라우저 실행기(선택적 개발 도구)가 기준 스크린샷 초안을 촬영합니다.
2. `docara qa --finalize-reference=<draft-id>`가 이미지를 검증해 기준으로 확정합니다. 기준 ID는 페이지, 시나리오, 이미지 경로, 이미지별 해시에 대응합니다.
3. 실행기가 현재 상태를 캡처하면 `docara qa --verify=<plan-id>`가 기준과 비교합니다.

모든 시나리오의 스크린샷이 있고 접근성 오류, 브라우저 콘솔 오류, 수평 스크롤, 기준과의 차이가 없어야 통과합니다. Docara는 보고서의 주장만 읽지 않고 실제 이미지로 차이를 다시 계산합니다.

`test layout`과 `qa layout`의 `--page`에는 해당 레이아웃을 실제로 사용하는 페이지를 지정하세요. 다르면 `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` 또는 `QA_LAYOUT_CONTEXT_MISMATCH` 오류로 중단합니다.

## AI 에이전트용 MCP

로컬 MCP 서버는 별도로 실행합니다.

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

서버는 같은 `capabilities`, `doctor`, `list`, `inspect`, `schema`, 계획, `validate`, `test`, `qa` 작업을 제공합니다. 별도 검증이나 렌더링 로직은 없습니다. 기본적으로 읽기 전용입니다. 에이전트가 계획을 적용할 수 있게 하려면 계획을 직접 검토한 뒤 `--allow-writes`로 서버를 다시 시작하세요. 쓰기는 프로젝트 디렉터리와 정확한 `plan_id`로 제한됩니다. MCP는 개발 환경에서만 실행되며 사이트 운영에는 필요하지 않습니다.

## 전체 빌드가 필요한 경우

기존 페이지의 변경은 단일 페이지 빌드로 확인할 수 있습니다. 페이지 추가·이름 변경·삭제, 공통 설정, `lang.json`, 레지스트리 변경은 전체 빌드를 실행해 메뉴, 검색, 기록이 함께 갱신되도록 하세요.
