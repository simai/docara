---
description: "Smart 컴포넌트의 구조, ui.*와 docara.* 및 프로젝트 컴포넌트의 소유 범위, 선언·검증·연결 방법입니다."
---

# Smart 컴포넌트

Smart 컴포넌트는 이식 가능한 인터페이스 요소입니다. 빌드할 때 설명(`manifest.json`), 뷰, 템플릿, 스타일과 스크립트 파일을 검증합니다. 모든 컴포넌트는 같은 과정을 거칩니다.

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

Docara는 이름으로 렌더링 방식을 선택하지 않습니다. 공급자 레지스트리가 네임스페이스 소유자를 찾으면 공통 진입점(`SmartComponentGateway`)에서 설명, 뷰, 프리셋, 매개변수, 템플릿, 파일을 검증합니다. 알 수 없거나 안전하지 않은 값이 있으면 빌드가 중단됩니다.

## 컴포넌트 소유 범위

| 네임스페이스 | 공급자 | 용도 |
| --- | --- | --- |
| `ui.*` | 고정 버전 SIMAI Framework(`simai-framework.lock.json`) | SIMAI Framework의 Smart 컴포넌트 |
| `docara.*` | Docara 패키지(`docara.package`) | Docara 셸과 탐색 |
| 프로젝트 네임스페이스 | `project.<namespace>` | 특정 사이트의 컴포넌트 |

`ui.alert`, `ui.button`, `docara.brand`, `docara.navigation`, `docara.toc`, `docara.preferences`는 같은 진입점을 거칩니다. 이전 이름인 `docara.header`와 `docara.outline`은 컴포넌트 설명에 별칭으로 기록되어 있습니다.

## 프로젝트 컴포넌트

`docara.json`에 네임스페이스 하나를 선언하세요.

```json
{"smart":{"namespace":"project"}}
```

컴포넌트는 `smart/` 안에만 둡니다. 설정이나 Markdown에서 PHP 클래스, 함수, 템플릿 경로를 지정할 수 없습니다.

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

`manifest.json`은 SIMAI Framework의 Smart 컴포넌트 형식으로 작성합니다. `docara init --template=showcase --lang=ru` 템플릿에 `project.notice` 등의 예제가 있습니다. 기본 템플릿에는 `smart/` 디렉터리가 없습니다. [첫 프로젝트 컴포넌트](/ko/start/first-component/)에서 직접 만드는 방법을 확인하세요. Markdown 호출 예는 다음과 같습니다.

```markdown
:::project.notice
{"title":"프로젝트 컴포넌트","text":"공통 빌드 절차로 생성했습니다."}
:::
```

새 `project.*` 컴포넌트를 추가하기 위해 Docara 코드를 수정할 필요는 없습니다. 이름 중복, 다른 네임스페이스 사용, 심볼릭 링크, `..`을 통한 경로 이탈, 알 수 없는 뷰·프리셋·매개변수·템플릿·파일이 있으면 빌드가 중단됩니다.

### 템플릿의 예제

`docara init --template=showcase`로 만든 사이트의 프로젝트 예제 페이지에서는 두 컴포넌트를 확인할 수 있습니다. 한국어 문서에서는 `/ko/project-demos/`에서 볼 수 있습니다.

- `project.install-builder`는 `ui.input`과 `ui.checkbox`의 값으로 Composer 명령을 만들어 복사합니다.
- `project.product-configurator`는 예시 가격을 브라우저에서 계산합니다. `ui.dropdown`의 `options` 슬롯에 넣는 항목은 `type=text`인 하위 `ui.list-item`입니다.

두 컴포넌트의 `default` 뷰는 영어입니다. 러시아어 템플릿은 `"view":"ru"`로 `view/ru.json`의 레이블을 불러옵니다. 이 한국어 문서의 예제는 `"view":"ko"`로 `view/ko.json`을 선택합니다.

두 예제는 서버로 요청을 보내거나 주문·결제를 접수하거나 명령을 실행하지 않습니다. `project.install_builder`, `project.product_configurator`처럼 밑줄이 있는 별칭도 쓸 수 있지만 기본 이름은 하이픈을 사용합니다. 예제에서 쓴 네 가지 Framework 컴포넌트도 같은 레지스트리와 진입점을 거치며, HTML 출력 전에 설명, 템플릿, 파일, 브라우저 동작을 고정 버전과 대조합니다.

여기서 `ui.list-item`은 `ui.dropdown` 안의 텍스트 항목만 지원합니다. 아이콘, 아바타, 배지, 독립적인 `ui.list-item`은 지원하지 않습니다. 선택 항목을 `items` 배열이나 자체 마크업, Framework 컴포넌트 복사본으로 대체하지 마세요.

### 뷰 선택 순서

모든 공급자에서 명시적으로 지정한 `view`가 우선합니다. 없으면 `preset`이 정한 뷰를 쓰고, 둘 다 없으면 `default`를 사용합니다. 이 정보는 컴포넌트에 있으므로 새 컴포넌트나 변형에 맞춰 Docara 코드에 조건문을 추가할 필요가 없습니다.

## 템플릿과 컴포넌트 파일

템플릿은 일반 PHP 파일입니다. Docara가 SIMAI Framework 5의 Smart 컴포넌트 형식에 맞는 변수를 전달합니다. 별도의 템플릿 언어는 사용하지 않습니다.

| 변수 | 내용 |
| --- | --- |
| `$id` | 노드 식별자(문자열) |
| `$smart` | 전체 컴포넌트 이름 |
| `$manifest` | 검증한 컴포넌트 설명(배열) |
| `$view` | 선택한 뷰(배열) |
| `$preset` | 선택한 프리셋 또는 빈 배열 |
| `$props` | 호출에서 받은 검증된 매개변수(배열) |
| `$childrenHtml` | 하위 컴포넌트의 완성된 HTML(문자열) |
| `$slot` | 슬롯 이름 또는 빈 문자열 |

매개변수를 출력할 때는 `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>`처럼 이스케이프하세요. `$view` 객체와 `SmartTemplateContext`는 Docara 패키지의 기존 템플릿 전용입니다. 새 템플릿에서는 사용하지 않습니다.

프로젝트 템플릿은 개발자가 작성한 신뢰할 수 있는 코드로 취급합니다. 경로는 컴포넌트 디렉터리와 `manifest.json`, 뷰의 항목으로만 결정합니다. 스타일과 스크립트도 `manifest.json`에 선언하고 실제 파일과 대조한 뒤 다른 빌드 리소스와 함께 페이지에 연결합니다.

사이트 인터페이스의 레이블은 `content/<locale>/lang.json`에서, 페이지 본문은 Markdown에서 가져옵니다. 컴포넌트 설명과 프로젝트 설정에는 문서 본문을 저장하지 않습니다.

### 컴포넌트 형식

컴포넌트 형식은 `sf.smart_artifact_abi` 버전 `1.0.0`이며 호환성 식별자는 `sf-smart-artifact-abi-v1`입니다. SIMAI Framework가 관리합니다. 이전 이름 `sf5.smart.artifact.v1`은 예전 파일 배치의 별칭입니다. 고정 리비전 `b3cdff87563ff78e7eddf044048a4b298fc69036`에서는 SIMAI Framework 5와 Docara가 뷰, 프리셋, 슬롯, 브라우저 활성화 규칙을 같은 방식으로 전달합니다.

`docara schema smart --json`은 SIMAI Framework의 `smart.manifest.schema.json`을 그대로 반환합니다. 이 스키마에서 템플릿의 `manifest.json`을 직접 검증할 수 있습니다. Docara의 추가 요건은 별도 규칙 `docara.smart_admission.v1`으로 검사합니다. `inspect smart ... --json`은 `ui.*`, `docara.*`, 프로젝트 컴포넌트에 같은 형식을 표시합니다. 공급자 연결 방식은 `provider_adapter`와 `template_abi`에서 확인할 수 있습니다.

## 검증

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

`docara scaffold smart project.name --dry-run`으로 새 컴포넌트의 계획을 작성한 뒤 `docara scaffold --apply=<plan_id>`로 적용하세요. [개발자 및 AI 에이전트용 SDK](/ko/development/developer-sdk/)를 참조하세요.

전체 빌드와 단일 페이지 빌드(`--page`)는 같은 빌더를 사용합니다. 페이지 주소가 바뀌면 전체 빌드가 필요합니다. 기존 페이지의 본문만 바꾸었다면 해당 페이지만 다시 빌드할 수 있습니다.

## 새 SIMAI Framework 컴포넌트

이 절차는 Docara 엔진 개발자를 위한 것입니다. Markdown 파서, 스키마, 카탈로그만 수정해도 새 `:::ui.*` 호출이 허용되지는 않습니다. 사용 허용 여부는 고정된 `simai-framework.lock.json`으로 결정합니다.

먼저 [기능 확장 방법](/ko/development/#기능-확장-방법)을 보고 일반 Markdown이나 기본 Docara 블록으로 해결할 수 있는지 확인하세요. Smart 컴포넌트가 필요하면 다음 절차를 따릅니다.

1. 공개 `sf.smart_artifact_abi` / `smart.manifest.schema.json`에 맞춰 매개변수, 렌더링 방식, 고정된 소스 리비전을 설명합니다.
2. 공급자 리비전과 SHA-256을 포함한 설명을 SIMAI Framework 잠금 파일에 추가합니다.
3. 간접 의존성을 포함해 컴포넌트에 필요한 모든 파일을 열거합니다.
4. `resources/component-catalog/smart/`에 Docara에서 허용하는 사용 범위를 기록합니다. 원본 컴포넌트 설명을 확장하면 안 됩니다.
5. 올바른 매개변수와 잘못된 매개변수, 제약, 의존성, 버전 고정을 검사하는 테스트를 추가합니다.
6. 브라우저에서 동작, 키보드, 테마, 다양한 화면 너비, 접근성을 검증합니다.
7. Markdown 문서 하나와 별도의 테스트 예제를 추가합니다. 페이지 본문은 Markdown에 둡니다.

매니페스트의 필수 파일은 리소스 계획에 포함되거나 구체적인 이유가 명시된 Docara 규칙에 의해 제외되어야 합니다. `verify-static`은 게시된 각 Framework 파일의 경로, 형식, SHA-256, 전체 집합을 잠금 파일과 대조합니다. 빌드 디렉터리를 비우기 전에 고정 파일의 내용과 승인된 컴포넌트의 전체 의존성 집합이 일치하는지 확인합니다.

Framework의 Core와 유틸리티는 원본 `distr`와 같은 경로 구조로 별도 게시합니다. Core는 네트워크 요청 없이 필요한 파일을 찾습니다. 디렉터리에 파일이 존재한다는 것만으로 컴포넌트가 허용되는 것은 아닙니다. 승인된 설명과 Docara 규칙이 필요합니다. SIMAI 상용 패키지의 서버 측 처리기, 데이터 바인딩, 동작 실행은 Docara에서 허용되지 않으며 이 제한은 기계 판독용 카탈로그에 표시됩니다.

### 컴포넌트 카탈로그 읽기

`authoring.parameters`는 최종 템플릿 값이 아니라 작성자가 지정할 매개변수를 설명합니다. `required: false`는 생략 가능하다는 뜻입니다. `atlas.example_props`에 정확한 값이 있을 때만 `default`가 존재합니다. 그렇지 않으면 명시적으로 값을 쓰거나 프리셋을 적용할 때까지 매개변수가 없는 상태입니다. `preset`은 별도의 선택 매개변수입니다. `validation`은 문자열·숫자 검증 규칙을 전달하며 `mirrors`는 접근 가능한 이름처럼 자동으로 채우는 연관 속성을 나타냅니다. `authoring.constraints`는 매니페스트의 `allowed_combinations`와 `requires`를 그대로 전달해 호환되지 않는 조합을 피할 수 있게 합니다.

카탈로그 정보는 잠금 파일이 허용한 매니페스트와 정확히 일치해야 합니다. 불필요한 정보 파일, 누락된 매니페스트, 해시 불일치, 가변 리비전은 빌드를 중단시킵니다. `docara.component_call.v1`은 `ui.*` 호출의 모양만 검사하며 사용 승인 여부를 결정하지 않습니다.

Docara 정보로 컴포넌트의 준비 상태를 상향하거나 이름, 범주, 상태를 확장할 수 없습니다. 지원 컴포넌트는 `safe_to_suggest`와 `safe_to_render`로 표시해야 합니다. 상태 순서는 매니페스트와 같으며 `consumer_policy.excluded_states`의 상태만 제외합니다. 각 예외는 스키마로 검증하는 금지된 속성·값 쌍과 연결됩니다. 동작 설명에는 광범위한 Framework 설명을 복사하지 말고 Docara에서 허용한 규칙을 사용하세요.

지원되는 정확한 호출, 매개변수, 예제는 [컴포넌트 참조](/ko/components/)에서 확인하세요.

### 아직 지원하지 않는 기능 기록

렌더링 방식이나 승인 자료가 준비되지 않았다면 `resources/component-catalog/requirements/`에 실행되지 않는 항목을 추가합니다. 상태는 `admission_pending`, `framework_gap`, `deferred` 중 하나입니다. 담당자, 이유, 임시 대안, 승인 조건을 명시하세요. 이를 등록해도 호출은 활성화되지 않습니다.

요구 사항 항목을 그 자리에서 `supported`로 바꾸지 않습니다. 준비가 되면 해당 항목을 제거하고 Markdown 프로필, Docara 블록 설명, 잠금 파일에서 승인된 Smart 메타데이터 등 실제 소유 위치에 기능을 추가합니다. 동작하는 기능에는 렌더링 방식, 테스트, 문서, 테스트 예제가 있어야 합니다. 빌드의 `_docara/component-catalog.json`은 SIMAI Framework의 기준 레지스트리가 아니며 릴리스 승인도 나타내지 않습니다. 예전 v1 설명 스키마는 패키지 내부의 하위 호환용입니다. 별도의 공개 형식으로 사용하지 마세요.
