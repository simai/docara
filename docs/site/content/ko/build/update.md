---
description: "upgrade 명령 하나로 후보 버전을 검증하고 업데이트한 뒤 오프라인에서 롤백하는 방법, 하위 수준 update 명령과 2.x에서 3.0으로 이전하는 절차입니다."
tags: [업데이트, upgrade, update, 롤백, rollback, 버전-이전]
---

# Docara 업데이트

프로젝트 안에서 명령을 직접 실행하면 일반 업데이트가 진행됩니다. Docara는 백그라운드에서 자동 업데이트하지 않으며 build나 serve 도중 네트워크로 업데이트를 조회하지 않습니다.

## 일반 업데이트

```bash
git status --short
php vendor/bin/docara upgrade
```

Docara는 다음 단계를 자동으로 처리합니다.

1. 프로젝트 로컬 Composer 런타임, PHP, 파일 소유 범위, Framework 잠금 파일, 미완료 트랜잭션을 확인합니다.
2. 현재 메이저 버전과 `composer.json` 제약 조건 안에서 가장 높은 안정 패치·마이너 버전을 선택합니다.
3. `.docara/upgrades/<id>/`에 별도의 후보 버전을 준비합니다.
4. 프로젝트의 격리된 복사본에서 후보 버전으로 `doctor`, `validate project`, 엔진 동기화, 프로덕션 빌드, `verify-static`을 실행합니다.
5. 모든 입력의 해시를 다시 확인합니다.
6. 검증을 통과한 후에만 의존성, 엔진, 검증된 빌드를 교체합니다.

중간에 실패하면 원래의 `composer.lock`, `vendor/`, 엔진, 마지막으로 검증한 빌드를 로컬에서 복구합니다. Markdown, 예제, 리소스, 설정, 번역, Smart 및 디자인 소스와 Framework 잠금 파일은 수정하지 않습니다.

## 검사와 정확한 실행 계획

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

`--to`에는 `X.Y.Z` 형식의 안정 버전만 허용합니다. 브랜치, `dev`, `latest`, 버전 범위, 사전 릴리스는 거부합니다. 버전은 현재 메이저에 속하고 프로젝트의 Composer 제약 조건을 만족해야 합니다. `composer.json`, `composer.lock`, 엔진, 콘텐츠, 예제, 리소스, 설정, Framework 잠금 파일, 기존 검증 빌드 중 하나라도 변경되면 계획이 무효화됩니다.

## 오프라인 롤백

```bash
php vendor/bin/docara upgrade --rollback=latest
# 또는 apply 결과에 표시된 정확한 rollback_id
php vendor/bin/docara upgrade --rollback=<id>
```

적용 전에 두 의존성 구성을 모두 로컬에 보관하므로 Packagist나 다른 서비스 없이 롤백할 수 있습니다. 적용 후 런타임이 바뀌었으면 새 작업을 덮어쓰지 않도록 자동 롤백을 중단합니다.

## 새 메이저 버전

`upgrade`는 현재 메이저 버전 내에서만 업데이트합니다. Docara 2.x 프로젝트에서 `upgrade --to=3.0.0`처럼 다른 메이저를 요청하면 `MAJOR_UPGRADE_REQUIRED`가 반환됩니다. [2.x에서 3.0으로 업그레이드](#2-x에서-3-0으로-업그레이드) 절차를 따르세요.

## 소유권 매니페스트가 없는 기존 프로젝트

기존 엔진을 자동으로 삭제하거나 옮기지 않습니다. 문서는 있지만 `.docara/engine`이 없는 프로젝트에서는 로컬 런타임을 만들고 패키지 소유 엔진을 명시적으로 채택하세요.

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

`--apply` 전에 dry-run에서 예정된 작업을 검토하세요. 채택하면 패키지 소유의 `.docara/engine`만 생성하며 Markdown, 설정, 예제, 리소스는 보존합니다. 채택 전에 `upgrade`를 실행하면 `UPGRADE_ENGINE_ADOPTION_REQUIRED`와 같은 절차가 표시됩니다. 이후 호환되는 버전은 `upgrade`로 업데이트할 수 있습니다.

## 하위 수준 명령 `update`

`update`는 이미 선택한 정확한 버전에서 검증 가능한 소유권 매니페스트에 따라 패키지 소유의 `.docara/engine`만 동기화합니다.

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

동작 옵션 없이 `update`를 실행하면 `--verify`로 동작합니다. Composer를 실행하거나 의존성 잠금 파일을 변경하지 않습니다. `.docara`, `vendor/`, `build_production`을 직접 수정하지 마세요. `--dry-run`과 `--apply`는 해시로 고정된 같은 계획을 사용합니다.

`init --update`는 비활성 명령입니다. 실행하면 오류와 함께 `update --verify`, `--dry-run`, 명시적인 `--apply` 순서를 안내합니다.

## 2.x에서 3.0으로 업그레이드

Docara 3.0은 새 메이저 버전입니다. 2.x 프로젝트는 다음 단계로 직접 이전하세요. 프로젝트의 Markdown, 설정, 번역, 리소스는 다시 작성하지 않습니다.

### 달라진 점

#### 패키지에 포함된 Framework

Docara 3.0부터 공개 저장소 `simai/ui`의 고정 릴리스(Core는 `distr/`, Smart는 같은 커밋의 `distr/smart/`)와 Composition Recipe 런타임을 함께 제공합니다. Docara 3.0.0~3.0.5는 `ui-82fc0ba882ba`, 3.1.0~3.5.0은 `ui-25beeb814ae8`, 3.6.0~3.9.1은 `ui-32c7a64e4575`, 3.10.0~3.11.1은 `ui-7153f7a9c092`, 3.12.0~3.12.2는 `ui-c3015f76bcc2`, 3.13.0~3.13.1은 `ui-2a671352d67b`, 3.14.0~3.14.2는 `ui-b4a77681f0a7`, 3.14.3은 `ui-7fb26d395af2`, 3.15.0~3.17.0은 `ui-141822273efe`, 3.18.0~3.19.0은 `ui-dc9fc39aeb26`, 3.20.0은 `ui-73df5d1b4d4c`, 3.21.0~3.22.0은 `ui-da57c86bfa12`, 이후 버전은 `ui-23a7f858ed53`을 사용합니다. 별도의 Framework 복사본이 필요 없으므로 빌드와 CI 환경에서 `DOCARA_SIMAI_UI_ROOT`와 `SIMAI_UI_ROOT`를 제거해도 됩니다. 같은 Recipe 사양을 구현한 다른 배포본으로 빌드할 때만 이 선택 변수가 필요합니다.

빌드 컴퓨터에는 Recipe를 실행할 Node.js 20 이상이 필요합니다. `PATH`에 `node`가 없으면 `DOCARA_NODE_BINARY`를 지정하세요. 완성된 사이트는 정적 파일입니다.

#### 프로젝트의 Framework 잠금 파일

- Docara 2.18과 함께 배포된 `simai-framework.lock.json`은 수정 없이 패키지의 릴리스와 호환됩니다.
- 잠금 파일이 더 오래된 Smart 리비전을 가리키면 빌드가 이전 휴대용 Smart 사본을 사용합니다. 패키지의 릴리스로 빌드하려면 프로젝트 잠금 파일을 `vendor/simai/docara/stubs/portable/simai-framework.lock.json`으로 교체하세요.

#### `sf-admin-menu`와 `sf-table` 컴포넌트

`sf-admin-menu`와 `sf-table`은 SIMAI 상용 컴포넌트 패키지로 이동해 무료 SIMAI Framework 릴리스에 포함되지 않습니다. 해당 페이지를 수정하세요. 예를 들어 `sf-table`을 일반 [Markdown 표](/ko/authoring/markdown/)로 대체할 수 있습니다.

#### 새 프로젝트와 명령행

- `docara init`은 `--template=minimal|showcase`와 `--lang=en|ru`를 지원합니다. 기본값은 영어 `minimal` 템플릿으로, 단일 언어와 접두사 없는 경로를 사용하고 홈페이지, 페이지 작성 안내, 컴포넌트 페이지를 포함합니다. `init . --template=showcase --lang=ru`로 컴포넌트 카탈로그를 만듭니다. [빠른 시작](/ko/start/quick-start/)을 참조하세요.
- 인수 없는 `docara`와 보기 옵션 없는 `docara list`는 명령 목록을, `docara --version`은 버전을 표시합니다. 전체 목록은 [CLI 참조](/ko/reference/cli/)에 있습니다.

#### 빌드 결과

- 공통 리소스는 `<base_url>_docara/`에 한 번 게시합니다. `/ko/_docara/`처럼 언어별로 복사하지 않습니다.
- Docara가 페이지에 생성하는 기본 문구(스키마 참조 표의 제목, Atlas 색인 문구, `internal_preview`의 기본 제목, 템플릿 예제 레이블)는 페이지 언어를 따릅니다. 해당 언어의 기본 번역이 없으면 영어를 사용합니다.
- 컴포넌트 카탈로그(`_docara/component-catalog.json`)의 각 항목에서 `metadata`에는 Docara 버전인 `release`와 릴리스 태그로 연결되는 `source_url`, `history_url`이 들어갑니다. 제거된 `revision`, `author`, `changed_at`을 읽던 외부 도구는 수정하세요.

#### 요구 사항

패키지의 `composer.json`은 PHP 8.2 이상과 확장 `ctype`, `dom`, `intl`, `json`, `libxml`, `mbstring`을 요구합니다. 확장이 빠지면 Composer가 Docara 3.0 설치를 거부합니다.

### 이전 절차

프로젝트 디렉터리에서 다음 단계를 실행하세요.

#### 1. 현재 상태 보관

```bash
git status --short
```

진행 중인 변경을 커밋하거나 별도로 보관하고 복구할 수 있도록 마지막으로 검증한 `build_production`을 보관하세요.

#### 2. Docara 3.0 설치

```bash
composer require simai/docara:^3.0 -W
```

`-W`를 지정하면 Composer가 Docara와 함께 그 의존성도 업데이트할 수 있습니다.

#### 3. 프로젝트 엔진 동기화

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify`는 소유 범위를 검사하고 `--dry-run`은 예정된 작업을 표시합니다. `--apply`는 그 계획에 따라 패키지 소유 `.docara/engine`을 원자적으로 갱신합니다. 콘텐츠, `docara.json`, 섹션 및 페이지 설정은 보존됩니다. 소유권 매니페스트가 없으면 `--adopt`를 붙여 dry-run을 실행하세요. [소유권 매니페스트가 없는 기존 프로젝트](#소유권-매니페스트가-없는-기존-프로젝트)를 참조하세요.

#### 4. Framework 잠금 파일 확인

`simai-framework.lock.json`의 `runtime.pair_id` 값을 확인하세요.

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

패키지 릴리스와 함께 빌드할 수 있는 값은 다음과 같습니다. `ui-23a7f858ed53`(현재 릴리스), `ui-da57c86bfa12`(Docara 3.21.0~3.22.0), `ui-73df5d1b4d4c`(Docara 3.20.0), `ui-dc9fc39aeb26`(3.18.0~3.19.0), `ui-141822273efe`(3.15.0~3.17.0), `ui-7fb26d395af2`(3.14.3), `ui-b4a77681f0a7`(3.14.0~3.14.2), `ui-2a671352d67b`(3.13.0~3.13.1), `ui-c3015f76bcc2`(3.12.0~3.12.2), `ui-7153f7a9c092`(3.10.0~3.11.1), `ui-32c7a64e4575`(3.6.0~3.9.1), `ui-25beeb814ae8`(3.1.0~3.5.0), `ui-82fc0ba882ba`(3.0.0~3.0.5), `ui-4f5e5067afeb-smart-7d932ed51408`(Docara 2.18의 잠금 파일). 다른 값이라면 잠금 파일을 교체하세요.

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. 제거된 컴포넌트 찾기

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

검색된 페이지에서 해당 컴포넌트를 교체하세요.

#### 6. Framework 환경 변수 제거

빌드 전용 Framework 사본을 가리키던 `DOCARA_SIMAI_UI_ROOT`, `SIMAI_UI_ROOT`를 빌드와 CI 환경에서 제거하세요.

#### 7. 빌드와 검증

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000`을 열어 홈페이지와 하위 페이지, 검색, 테마 전환, 컴포넌트 페이지를 확인하세요. [호스팅 설정](/ko/build/hosting/)과 [배포와 롤백](/ko/build/publish/)에 따라 결과를 배포합니다.

이후 3.x 안에서 호환되는 업데이트는 `php vendor/bin/docara upgrade`로 적용합니다.

## 관련 문서

- [배포와 롤백](/ko/build/publish/)
- [업데이트 오류 코드](/ko/reference/errors/upgrade/)
- [upgrade 명령](/ko/reference/cli/)
