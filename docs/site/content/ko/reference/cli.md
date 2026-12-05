---
description: "Docara의 빌드, 검증, 미리보기, 업데이트 및 SDK 명령입니다. 사이트 디렉터리에서 php vendor/bin/docara로 실행합니다."
---

# CLI 명령어

`docara.json`과 `simai-framework.lock.json`이 있는 사이트 디렉터리에서 프로젝트에 설치된 `php vendor/bin/docara`를 실행하세요. 인수 없는 `docara`와 유형을 생략한 `docara list`는 명령 목록을, `docara --version`은 설치된 버전을 출력합니다. `--help`, `--quiet`, `--verbose` 등 Symfony Console의 공통 옵션은 여기서 생략합니다.

개발자·AI SDK 명령에 `--json`을 주면 작업 결과를 안정적인 기계 판독 형식으로 출력하고 종료 코드를 반환합니다.

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

빈 디렉터리 또는 검증된 프로젝트 자체 `composer.json`, `composer.lock`과 `simai/docara`를 설치한 `vendor/`만 있는 디렉터리에 프로젝트를 생성합니다. 절대·상대 경로를 모두 사용할 수 있으며 기본값은 현재 디렉터리입니다.

- `--template`(`-t`) — `minimal`(기본값)은 홈, 페이지 작성법, 컴포넌트 페이지를 만듭니다. `showcase`는 컴포넌트 카탈로그, 랜딩 페이지, 중첩된 안내서, 프로젝트 Smart 예제를 제공합니다. `set`은 SIMAI Framework 컴포넌트 세트의 개요, 연결 방법, 컴포넌트, 데모 및 변경 이력을 생성합니다.
- `--lang`(`-l`) — 템플릿 콘텐츠 언어입니다. `en`(기본값)과 `ru`를 지원합니다. `showcase`는 `--lang=ru`에서만 사용할 수 있으며 `--lang=en`과 함께 지정하면 파일을 쓰지 않고 실패합니다.
- `--set` — `--template=set`에서 세트의 `set.json`에 있는 ID를 지정합니다. 예를 들어 `view`이며 기본값은 `my-set`입니다. 연결 문자열과 제목에 들어갑니다. 영문 소문자로 시작하며 영문 소문자, 숫자와 하이픈만 허용합니다. 잘못된 ID이면 파일을 쓰지 않고 실패합니다.
- `--update`(`-u`) — 실수로 초기화하지 않게 하는 보호 옵션입니다. 파일을 만들지 않고 오류와 함께 `update --verify`, `--dry-run`, `--apply` 순서로 실행하도록 안내합니다.

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

기본 환경은 `local`이며 결과는 `build_<environment>`에 기록됩니다. 게시하려면 `build production`을 사용하세요. 빌드는 원자적으로 교체되므로 실패하면 이전 결과를 유지합니다.

첫 전체 빌드가 끝나면 `--page`로 기존 페이지 하나를 빠르게 갱신할 수 있습니다.

```bash
php vendor/bin/docara build production --page=/ko/components/inline/badge/
```

Docara는 전체 빌드의 기록을 검증하고 다른 페이지를 컴파일하기 전에 경로를 선택한 다음 동일한 PageBuilder로 해당 HTML만 생성합니다. 메뉴와 검색은 전체 빌드의 결과를 유지합니다. 페이지를 추가·삭제하거나 이름을 변경한 경우 또는 메뉴, `docara.json`, Framework 잠금 파일이 바뀐 경우에는 `--page` 없이 전체 빌드를 실행하세요.

`docara.json`에 `site_url`이 있으면 `sitemap.xml`, `robots.txt`, `llms.txt`, 절대 `canonical` 및 `hreflang` 주소와 Open Graph 태그도 생성합니다. [사이트 주소와 검색 엔진](/ko/settings/site-address/)

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

인수가 없으면 `build_production`을 검사합니다. 빌드 기록은 옆의 `<directory>.docara/`에서 읽습니다. 이미 호스팅에 복사한 빌드를 확인할 때는 `--receipts`로 기록 디렉터리를 명시할 수 있습니다. 프로젝트의 PHP 코드를 실행하지 않고 정적 디렉터리와 기록, 매니페스트를 읽어 `html_pages`, `local_references_checked`, `broken` 목록을 담은 JSON을 출력합니다. [정적 빌드 검증](/ko/build/verify/)

`site_url`이 있으면 `sitemap.xml`, `robots.txt`, `llms.txt`도 검사합니다. 파일 형식, 각 주소가 `site_url` 아래에 있는지, 사이트맵의 주소와 색인 가능한 빌드 페이지가 서로 빠짐없이 대응하는지 확인합니다. 오류는 `reference: "@discovery-files"`로 표시됩니다.

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

`docara.json`에 `portal` 섹션이 있는 포털 빌드를 `build_<environment>`에서 읽어 `<product>-<version>-portal.tar.gz`, `.sha256`과 `simai.io.portal-artifact` 기록을 생성합니다. 인수가 없으면 `build_production`을 읽고, `--output`이 없으면 `build_<environment>.portal/`에 씁니다. 쓰기 전에 모든 페이지의 언어, 제목, 설명, `site_url` 아래의 `canonical`, 포털 홈 링크와 단일 Framework 버전 쌍을 검사합니다. [포털용 빌드](/ko/build/portal/)

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

선택한 환경을 빌드하고 PHP 내장 서버를 실행합니다. `--host`는 주소(기본값 `localhost`), `--port`(`-p`)는 포트(기본값 `8000`)입니다. `--no-build`는 검증을 마친 기존 디렉터리를 다시 빌드하지 않고 제공합니다. `Ctrl+C`로 서버를 종료합니다.

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

설치한 Docara의 정확한 버전과 리비전, `docara.ai_contract` 버전, 실제 명령 및 옵션, 스키마, SDK 유형, 빌드 기록, 추적, 업데이트 및 롤백 기능을 반환합니다. 실제 Application과 스키마 레지스트리에서 생성하며 AI 전용 명령 목록을 따로 관리하지 않습니다. `--json`은 결과를 JSON으로 출력합니다.

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

현재 프로젝트의 설정, Smart 및 디자인 산출물과 바인딩 레지스트리, 스키마 카탈로그를 검사하고 지문을 출력합니다. `--json`은 결과를 JSON으로 출력합니다.

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

`upgrade`는 사용자가 명시적으로 실행할 때 현재 주 버전과 Composer 제약에 맞는 안정 패치 또는 부 버전을 선택해 검사합니다. 후보 버전으로 doctor, 검증, 엔진 동기화, 게시용 빌드 및 `verify-static`을 통과한 뒤 적용합니다. 실패하면 원래 잠금 파일, 의존성, 엔진 및 검증된 빌드를 복원합니다.

- `--check` — 호환되는 업데이트가 있는지 확인합니다.
- `--to` — 정확한 안정 버전 `X.Y.Z`를 지정합니다.
- `--dry-run` — 검증한 변경 불가능 계획을 준비하고 저장합니다.
- `--apply` — 입력이 바뀌지 않았을 때만 SHA-256이 일치하는 계획을 적용합니다.
- `--rollback` — ID 또는 `latest`로 적용한 업데이트를 네트워크 없이 되돌립니다.
- `--json` — 결과를 JSON으로 출력합니다.

다른 주 버전, 대상이 바뀌는 참조 또는 오래된 계획은 거부합니다. 다른 주 버전을 요청하면 `MAJOR_UPGRADE_REQUIRED`를 반환합니다. [2.x에서 3.0으로 마이그레이션](/ko/build/update/#2-x에서-3-0으로-업그레이드)

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

패키지 소유 `.docara/engine`을 설치된 버전과 동기화합니다. 작업 옵션을 생략하면 `--verify`이며, 한 번에 하나의 작업만 선택할 수 있습니다.

- `--verify`는 파일 소유권을 확인하고 변경 유무를 보고합니다.
- `--dry-run`은 해시에 연결된 계획을 생성하고 정확한 작업 목록을 표시합니다. `--diff`는 같은 옵션입니다.
- `--apply`는 변경되지 않은 계획만 적용합니다. 엔진 소유 상태를 원자적으로 교체하고 롤백 자료를 남깁니다.
- `--rollback`은 매니페스트와 해시를 확인한 뒤 이전 엔진 상태를 복원합니다.
- `--adopt`는 dry-run과 함께만 사용할 수 있습니다. 소유권 매니페스트가 없는 프로젝트를 명시적으로 등록합니다.
- `--json`은 안정적인 기계 판독 형식의 응답과 종료 코드를 제공합니다.

업데이트는 `content/**`, `assets/**`, `docara.json`, `section.json`, `.page.json`, 언어 파일 또는 소비 프로젝트의 `composer.lock`을 덮어쓰지 않습니다.

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

유형을 생략하면 명령 목록을 표시합니다. 유형을 지정하면 SDK에 등록된 `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `fixture`, `state`, `schema` 객체를 나열합니다. `page`는 실제 Markdown 페이지를 보여 줍니다. `--json`은 JSON 출력입니다.

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

등록된 객체 하나의 소유권과 출처를 표시합니다. 유형은 `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `schema`, `fixture`, `state`입니다. `--json`은 JSON 출력입니다.

```bash
php vendor/bin/docara inspect page /ko/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

SDK의 현재 JSON 스키마를 표시합니다. `smart`, `layout`, `view`, `section`, `block`, `binding`, `authoring`, `documentation-source`, `documentation-tracking`, `capabilities`, `upgrade-plan`, `upgrade-result`, `upgrade-journal` 또는 파일 이름 `*.schema.json`을 사용합니다. `--json`은 JSON 출력입니다.

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

빌드와 같은 서비스로 프로젝트, 페이지, 문서 소스, Smart 또는 디자인 산출물을 검증합니다. 유형은 `project`, `page`, `source`, `smart`, `layout`, `view`, `section`, `block`입니다. `--json`은 JSON 출력입니다.

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /ko/start/ --json
```

선택적 `docara.authoring.json`은 페이지에 `landing`, `article`, `tutorial`, `how_to`, `reference`, `explanation` 중 하나의 프로필을 지정합니다. 이 파일이 없으면 프로필을 검사하지 않습니다. 검사는 측정 가능한 구조적 누락을 보고하고 의미상 검토할 항목을 `review_required`로 남깁니다. AI를 호출하거나 Markdown을 변경하지 않습니다. [페이지 프로필](/ko/authoring/page-profiles/)

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=ko] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=ko] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

파일 틀을 생성하는 계획을 해시에 연결하여 작성하고 명시적 요청으로 적용합니다. 유형은 `smart`, `design`, `page`이며 `id`는 산출물 ID 또는 언어별 루트 기준 페이지 경로입니다. 페이지는 `--dry-run`을 생략하면 유형별 템플릿으로 즉시 생성합니다. `<route>`가 없으면 유형과 제목으로 `how-to/rotate-the-keys` 같은 경로를 만듭니다. [유형별 페이지 만들기](/ko/authoring/page-profiles/#유형별-페이지-만들기)

- `--locale` — 페이지에 사용할 등록된 언어입니다. 기본값은 사이트의 기본 언어입니다.
- `--title` — 페이지 제목입니다.
- `--type` — 페이지 유형입니다. `--profile`과 같습니다.
- `--profile` — 내장 페이지 프로필입니다.
- `--template` — `docara.authoring.json`의 템플릿입니다. 지정된 순서대로 페이지 섹션을 생성합니다. [페이지 템플릿](/ko/authoring/page-templates/)
- `--source` — 설정에 등록한 문서 소스 ID입니다.
- `--entity` — 소스 엔터티의 고정 키입니다.
- `--dry-run` — 검토할 재현 가능한 계획을 생성합니다.
- `--apply` — 입력을 다시 확인한 뒤 정확히 일치하는 SHA-256의 계획만 적용합니다.
- `--json` — 결과를 JSON으로 출력합니다.

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=ko --title="새 페이지" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

scaffold는 아직 없는 Markdown 파일만 생성합니다. 기존 페이지는 직접 편집한 다음 `validate`, 빌드, `verify-static`을 실행하세요. 소스를 지정하면 규약에서 제목과 검증 가능한 구조를 가져옵니다. 규약에 없는 API나 예제를 만들지는 않습니다.

```bash
php vendor/bin/docara scaffold page /ko/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=ko --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

작업은 `status`, `accept`, `linkage`입니다. 선택적인 `documentation_tracking`으로 Markdown과 공통 예제를 원본 프로젝트의 공개 규약에 대조합니다.

- `--source` — 설정에 등록한 문서 소스 ID입니다.
- `--kind` — 엔터티 유형 필터입니다.
- `--status` — 보고서의 상태 필터입니다.
- `--key` — 소스 엔터티의 고정 키입니다.
- `--route` — 원문 언어 페이지의 공개 경로입니다. 키가 이미 페이지 주소인 `page_sources` 소스에는 필요하지 않습니다.
- `--example` — 필수 사례를 예제에 `case=example/id` 형식으로 연결합니다. 여러 번 지정할 수 있습니다.
- `--review` — `ai_verified`(기본값) 또는 `human_reviewed`입니다.
- `--exclude-reason` — 엔터티를 의도적으로 제외하는 구체적인 이유를 지정합니다.
- `--dry-run` — 해시에 연결된 승인 계획을 생성합니다.
- `--apply` — SHA-256이 일치하는 계획을 적용합니다.
- `--today` — `linkage`에서 이전 이름의 유효 기간과 비교할 날짜입니다.
- `--json` — 결과를 JSON으로 출력합니다.

소스에 `linkage`를 설정하면 `linkage`가 `simai.linkage` 표준에 따라 문서를 SIMAI Framework 릴리스와 비교합니다. `since` 이후 변경된 컴포넌트를 설명하는 페이지와 변경 이력의 인용문을 제시합니다. 빌드는 같은 내용을 `build_<environment>.docara/framework-linkage.json`에 기록하며 차이가 있어도 계속됩니다.

`status`, `validate`와 빌드는 입력을 읽기만 합니다. 빌드는 `build_<environment>.docara/documentation-status.json`을 생성하지만 편집 상태 때문에 중단되지는 않습니다. 예외는 `documentation_tracking.strict_sections`입니다. 엄격 섹션에 `changed` 또는 `missing` 페이지가 있으면 빌드가 중단되고 `status`는 코드 1로 종료합니다. `documentation.lock.json`은 입력이 그대로인 해시 기반 계획으로만 수정할 수 있습니다.

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/ko/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=en] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=en --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=en [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

작업은 `status` 또는 `accept`입니다.

- `--locale` — 번역 대상 언어입니다.
- `--status` — 상태별로 보고서를 거릅니다. `accept`에서는 같은 필터 결과를 모두 승인합니다.
- `--kind` — 페이지는 `page`, `lang.json` 키는 `lang`입니다. 생략하면 `status`는 둘 다 표시하고 `accept`는 페이지(`page`)에 적용합니다.
- `--key` — 번역 키입니다. 여러 키를 승인하려면 반복해서 지정하세요.
- `--prefix` — 특정 접두사(예: 섹션 `guide/`)로 시작하는 모든 `unverified` 및 `stale` 키를 승인합니다.
- `--review` — `ai_verified`(기본값) 또는 `human_reviewed`입니다.
- `--exclude-reason` — 언어와 키 조합을 의도적으로 제외합니다. 구체적인 사유를 작성해야 합니다.
- `--dry-run` — 검토 가능한 승인 계획을 만듭니다.
- `--apply` — 정확히 일치하는 SHA-256의 계획을 원자적으로 적용합니다.
- `--check` — `status`에서 출시를 막는 문제(중복 키, 원본이 없는 페이지, 영어 번역이 없는 인터페이스 문구)가 있으면 오류로 종료합니다. CI용입니다.
- `--json` — 결과를 JSON으로 출력합니다.

`--prefix`나 `--status` 없이 `--key` 하나만 지정하면 단일 키 계획을 만듭니다. 이 계획에는 `--exclude-reason`을 사용할 수 있습니다. 여러 키, 접두사 또는 상태를 지정하면 집합 계획을 만듭니다. `accepted`에는 승인할 `unverified`, `stale` 항목이, `skipped`에는 다른 상태여서 변경하지 않을 항목이 들어갑니다.

`translation_tracking.mode: "publish-current"`이면 최신 번역만 게시하고 보류한 페이지와 문구를 나열합니다. [다국어 사이트](/ko/authoring/multilingual-site/)

`status`는 원본과 잠금 파일을 읽기만 합니다. `translation_tracking`이 활성화된 일반 빌드는 `build_<environment>.docara/translation-status.json`도 생성합니다. 발견한 문제는 경고로 표시하며 빌드를 실패시키지 않습니다. `--apply`는 지정된 잠금 파일만 변경합니다.

## `locale`

```text
php vendor/bin/docara locale add <코드> [--default] [--label=<레이블>] [--direction=ltr|rtl] [--dry-run] [--json]
```

작업은 `add`입니다. 언어 코드는 `en`, `de`, `fr-CA`처럼 언어 부분이 두세 글자인 BCP 47 태그입니다.

- `--default` — 해당 언어를 기본 언어(`default_locale`)로 만듭니다. 이미 게시 가능한 `content/<코드>/index.md`가 있어야 합니다.
- `--label` — 언어 선택기의 레이블입니다. 기본값은 해당 언어의 자국어 이름입니다.
- `--direction` — `ltr` 또는 `rtl`입니다. 기본값은 언어의 일반적인 쓰기 방향입니다.
- `--dry-run` — 파일을 쓰지 않고 모든 변경 사항을 미리 표시합니다.
- `--json` — 결과를 JSON으로 출력합니다.

`docara.json`에 언어를 추가하고 `content/<코드>/lang.json`을 생성합니다. 기존 페이지가 없으면 홈페이지 초안도 만들며 `translation_tracking`을 활성화합니다. `--default`를 지정하면 접두사가 있는 주소로 전환하고 이전 기본 언어의 옛 주소를 `redirects.json`에 기록해 리디렉션합니다. 파일은 모두 함께 기록되며 일부만 적용되지 않습니다. [다국어 사이트](/ko/authoring/multilingual-site/)

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

등록 및 승인된 디자인 산출물, 프리셋이 있는 Smart 컴포넌트, 뷰가 있는 바인딩으로 재현 가능한 Design Atlas를 만듭니다. `--json`은 JSON 출력입니다.

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

실제 사이트와 같은 렌더링 경로로 제한된 미리보기를 생성합니다. `target`은 `smart`, `region`, `layout`, `page`입니다.

- `--page` — 렌더링에 실제 페이지 문맥을 제공하는 공개 경로입니다.
- `--selector` — 범위를 좁힐 Smart 컴포넌트 ID 또는 영역 이름입니다.
- `--json` — 결과를 JSON으로 출력합니다.
- `--watch` — PHP만 사용해 대상 의존성의 변경을 감시합니다.
- `--interval` — 확인 간격(밀리초)입니다. 기본값은 `250`입니다.
- `--max-cycles` — 최대 반복 횟수입니다. `0`이면 중단할 때까지 계속합니다.

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

선언된 Smart 컴포넌트 또는 레이아웃 fixture 하나를 PreviewKernel로 검증하고 렌더링합니다. `kind`는 `smart` 또는 `layout`이며, `--page`는 실제 페이지 문맥에 사용할 공개 경로, `--json`은 JSON 출력입니다.

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report`는 완성된 `build_<env>/`에서 문서를 0~100점으로 평가합니다. 전체 및 그룹 점수, 우선 수정 목록을 출력하고 `build_<env>.docara/quality-report.json`에 기록합니다. 같은 환경의 `build <env>`를 먼저 실행해야 합니다.

- `--env` — 검사할 빌드 환경입니다. 기본값은 `local`입니다.
- `--top` — ‘Fix first’에 표시할 항목 수입니다. 기본값은 10입니다.
- `--html` — `build_<env>.docara/quality-report.html`도 생성합니다. 게시 대상에서는 제외됩니다.
- `--min-score` — 점수가 지정한 수치보다 낮으면 종료 코드 1과 `QUALITY_SCORE_BELOW_MINIMUM`을 반환하는 엄격 모드입니다. 생략하면 `docara.authoring.json`의 `quality.min_score`를 사용합니다.

`qa review-packet`은 특정 페이지(주소 지정) 또는 사이트 전체(주소 생략)의 검토 질문을 본문, 프로필, 출처와 함께 `build_<env>.docara/review-packets/`에 기록합니다. 답변은 사람이 직접 작성하거나 AI 보조 도구로 작성합니다. [문서 품질](/ko/authoring/documentation-quality/)

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /ko/start/quick-start/ --env=production
```

`smart`, `region`, `layout` 유형은 실제 렌더링 경로를 사용하는 격리된 미리보기에서 브라우저, 접근성 및 시각 검사를 선택적으로 계획하거나 검증합니다.

- `--page` — 검사할 페이지의 공개 경로입니다. `--dry-run`과 함께 지정해야 합니다.
- `--dry-run` — 미리보기를 준비하고 재현 가능한 시나리오 계획을 생성합니다. `--verify`나 `--finalize-reference`도 없고, `--dry-run`과 값이 비어 있지 않은 `--page`의 조합도 없으면 `QA_DRY_RUN_REQUIRED`를 반환합니다.
- `--finalize-reference` — 기록한 기준 결과 초안을 검사하고 매니페스트를 새로운 변경 불가능 계획에 연결합니다.
- `--verify` — 계획의 SHA-256을 기준으로 외부 QA 보고서를 검사합니다.
- `--json` — 결과를 JSON으로 출력합니다.

## 처음으로 실행 결과 검증하기

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=en
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
