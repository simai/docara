# 문제 해결

증상을 확인하고 원본 Markdown이나 JSON을 수정한 후 다시 빌드하세요. `build_local`이나 `build_production` 안의 파일을 직접 수정하면 다음 빌드에서 변경 사항이 사라집니다.

빌드나 명령 실행 중 `[FRONT_MATTER_KEY_UNKNOWN]`처럼 대괄호로 묶인 코드가 표시되면 [오류 코드 참조](/ko/reference/errors/)에서 원인과 해결 방법을 찾으세요.

## Composer가 3.x 버전을 찾지 못함

`Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint`는 Composer에 2.x 버전만 보인다는 뜻입니다. Docara 3.x는 Packagist에 공개되어 있습니다. 대개 Composer 메타데이터 캐시가 오래되었거나 `composer.json`의 `repositories`에 이전 저장소가 지정된 경우입니다. 이전 저장소 항목을 삭제하고 캐시를 비운 뒤 다시 설치하세요.

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## Composer가 PHP 확장을 요구함

`simai/docara requires ext-intl * -> it is missing from your system`과 같은 메시지는 PHP 확장이 빠졌다는 뜻입니다. Docara는 `ctype`, `dom`, `intl`, `json`, `libxml`, `mbstring`을 사용합니다. `php -v`로 현재 버전을 확인한 후 해당 버전에 확장을 설치하고 `php -m`으로 확인하세요.

## `init`이 프로젝트를 만들지 못함

`Initialization requires an empty target directory`는 대상 디렉터리에 기존 파일이 있다는 뜻입니다. `init`은 빈 디렉터리나 `composer require`가 만든 `composer.json`, `composer.lock`, `vendor/`만 있는 디렉터리를 허용합니다. `.git/`, `.gitignore`, `.gitattributes`, `.DS_Store`도 허용됩니다. 새 디렉터리를 사용하거나 그 밖의 파일을 옮기세요.

`Detected an existing Docara project`는 프로젝트가 이미 있다는 뜻입니다. 관리 파일을 갱신하려면 `docara update`를, 새 Docara 버전으로 업그레이드하려면 `docara upgrade`를 사용하세요. [Docara 업데이트](/ko/build/update/)를 참조하세요.

## 빌드에서 Node.js를 찾지 못함

`COMPOSITION_RECIPE_RUNTIME_REQUIRED`는 `node` 명령을 찾을 수 없다는 뜻입니다. 빌드는 Node.js 20 이상에서 SIMAI Framework 페이지 구성 코드를 실행합니다. Node.js를 설치하거나 실행 파일 경로를 지정하세요.

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Node.js는 빌드할 때만 필요합니다. 완성된 사이트는 Node.js 없이 작동합니다.

## JSON 검증 단계에서 빌드 중단

오류 메시지에서 파일 이름과 JSON Pointer, `SCHEMA_VALIDATION_FAILED` 코드를 찾으세요.

1. 쉼표와 따옴표, 값의 자료형을 확인합니다.
2. 필드를 [스키마 참조](/ko/reference/schemas/)와 대조합니다.
3. 알 수 없는 필드는 나중을 위해 남겨 두지 말고 삭제합니다.
4. `php vendor/bin/docara build local`을 다시 실행합니다.

섹션 설정을 변경했다면 가장 가까운 `section.json`을, 페이지 설정을 변경했다면 해당 페이지 옆의 `<page>.page.json`을 확인하세요.

`SECTION_DESCRIPTOR_LEGACY_NAME`은 이전 이름인 `_section.json`을 발견했다는 뜻입니다. 오류에 표시된 파일의 이름을 현재 이름인 `section.json`으로 바꾸세요. 두 파일을 함께 두지 마세요. 파일 검증과 관련된 다른 코드는 [공통 오류 코드](/ko/reference/errors/)에 나와 있습니다.

## 페이지에 스타일이 적용되지 않음

`file://`로 HTML을 열면 필요한 리소스를 불러올 수 없습니다. HTTP 미리보기를 실행하세요.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

브라우저 개발자 도구의 네트워크 탭에서 지정된 커밋의 Core CSS와 JS, 로컬 `_docara/framework` 파일이 로드되는지 확인하세요. ServBay 등의 웹 서버를 사용한다면 문서 루트를 `build_local` 또는 `build_production`으로 지정하세요.

## 변경 후에도 이전 버전이 표시됨

`--no-build`를 사용하면 기존 빌드를 표시합니다. `Ctrl+C`로 미리보기를 중지한 후 이 옵션 없이 `serve`를 실행하세요.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Docara가 대상 디렉터리를 비워도 되는지 물었을 때 거절하면 미리보기가 시작되지 않습니다. 이전 빌드를 실수로 보여 주는 일을 막기 위한 동작입니다.

## 하위 경로나 컴포넌트가 404를 반환함

로컬에서는 `docara serve`를 사용하세요. 내장 읽기 전용 라우터는 `/components/blocks/alert/`처럼 읽기 쉬운 URL과 마침표가 포함된 식별자를 처리합니다.

외부 서버에서는 디렉터리에 요청이 오면 `index.html`을 제공하도록 설정하세요. URL을 PHP로 재작성하거나 요청을 Markdown 원본으로 보내지 마세요.

## 컴포넌트가 거부됨

[컴포넌트 참조](/ko/components/)에서 정확한 식별자를 찾으세요.

- `supported` 항목에는 작동하는 호출 구문과 실제 예제가 있습니다.
- 사용할 수 없는 항목에는 이유와 대체 방법, 사용이 허용되는 조건이 표시됩니다.
- 알 수 없는 속성은 제거하세요.
- `FRAMEWORK_PROP_MANAGED`는 Docara가 해당 값을 계산한다는 뜻입니다.
- `FRAMEWORK_COMPONENT_UNSUPPORTED` 오류를 유사한 사용자 정의 요소로 우회하지 마세요.

관련 코드는 [컴포넌트 및 매개변수 오류](/ko/reference/errors/content/)에 정리되어 있습니다. 지원되는 컴포넌트의 정확한 구문은 해당 컴포넌트에 대해 생성된 참조 페이지에서 확인하세요.

## 검색 결과에 페이지가 나타나지 않음

설정 상속을 모두 적용한 뒤의 값을 확인하세요.

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

설정을 변경한 후 사이트를 다시 빌드하세요. `search.enabled`는 검색 인터페이스를 활성화하고, `search.indexed: false`는 개별 페이지를 색인에서 제외합니다.

## `verify-static`이 잘못된 링크를 보고함

원본 Markdown의 링크를 고친 후 프로덕션 빌드를 다시 실행하세요.

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

콘텐츠에는 `page.md` 대신 최종 경로인 `/section/page/`를 쓰세요. `#fragment`가 포함된 링크는 빌드 후 해당 제목에 실제로 붙은 `id`를 확인하세요. 보고서의 `@...` 표기법은 [빌드 검증](/ko/reference/errors/verify-static/)에서 설명합니다.

## 테마가 뒤섞여 보임

Markdown에 `theme-light` 또는 `theme-dark` 클래스를 직접 추가하지 마세요. 읽기 설정에서 테마를 바꿔 보고 사용자 선택을 초기화한 뒤 `system` 모드도 확인하세요. 인터페이스의 색상은 SIMAI Framework 토큰으로 지정해야 합니다.

## 미리보기 포트를 이미 사용 중임

`Ctrl+C`로 기존 프로세스를 중지하거나 다른 포트를 지정하세요.

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

기존 사이트를 옮기려면 [이전 절차](/ko/migration/)를 따르세요.
