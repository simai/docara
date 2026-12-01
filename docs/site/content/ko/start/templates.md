---
description: "init에서 minimal, showcase, set 템플릿을 선택하고, 생성되는 파일과 빌드 환경 및 설치 상태를 확인하는 방법을 설명합니다."
tags: [init, starter, 템플릿]
---

# 템플릿과 빌드 환경

[빠른 시작](/ko/start/quick-start/)의 `init` 명령은 템플릿으로 프로젝트를 만듭니다. 용도에 맞는 템플릿을 고르고 폴더에 어떤 파일이 생기는지, 빌드에 무엇이 필요한지 살펴보세요.

## 템플릿 선택하기

`init`의 주요 옵션은 템플릿을 고르는 `--template`(`-t`)과 콘텐츠 언어를 지정하는 `--lang`(`-l`)입니다. 기본값 `--template=minimal --lang=en`은 영어로 된 작은 사이트를 만듭니다. [빠른 시작 1단계](/ko/start/quick-start/#1-프로젝트-만들기)에서 처음 `init`을 실행할 때 선택하세요. 이미 생성된 프로젝트에서는 `init`이 실행되지 않습니다.

```bash
# 영어로 된 작은 사이트(기본값)
php vendor/bin/docara init .

# 같은 사이트를 러시아어로 생성
php vendor/bin/docara init . --lang=ru

# 컴포넌트 카탈로그, 랜딩 페이지, 중첩된 가이드와 Smart 예제
php vendor/bin/docara init . --template=showcase --lang=ru

# ID가 view인 SIMAI Framework 컴포넌트 세트의 사이트
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| 템플릿 | 내용 | 지원 언어 |
| --- | --- | --- |
| `minimal` | 홈페이지, 페이지 작성 예시(Markdown, 코드, 표, `:::example`), 컴포넌트 예시(경고, 버튼, JSON 컴포넌트 `:::ui.button`) | `en`, `ru` |
| `showcase` | 컴포넌트 카탈로그, 랜딩 페이지, 중첩된 가이드와 프로젝트 Smart 예제 | `ru` |
| `set` | SIMAI Framework 컴포넌트 세트용 사이트로 개요, 연결, 컴포넌트, 데모, 변경 사항을 포함 | `en`, `ru` |

`showcase` 템플릿은 러시아어만 지원합니다. `--template=showcase --lang=en`을 지정하면 오류를 표시하고 파일을 쓰지 않습니다.

## 컴포넌트 세트의 사이트

`set` 템플릿은 SIMAI Framework 컴포넌트 세트용 문서를 생성합니다. 메뉴에는 아래 다섯 섹션이 순서대로 표시됩니다.

| 섹션 | 페이지 | 프로젝트에 맞게 바꿀 내용 |
| --- | --- | --- |
| 개요 | `index.md` | 컴포넌트 표, 라이선스 |
| 연결 | `connection.md` | 릴리스 표. 연결 코드에는 이미 세트 ID가 들어 있습니다. |
| 컴포넌트 | `components/` | `first-component.md` 대신 컴포넌트별 페이지 |
| 데모 | `demos/` | 컴포넌트로 구성한 화면 예시 |
| 변경 사항 | `changes.md` | 세트 버전별 변경 사항 |

`--set`에 해당 세트의 `set.json`에 있는 ID(예: `view`)를 전달합니다. 템플릿은 이 ID를 `data-sf-sets` 연결 코드와 `SF_BOOT_CONFIG` 설정, 제목에 넣습니다. 옵션을 생략하면 `my-set`이 들어갑니다. 대문자나 공백이 있는 ID는 거부되며 파일도 생성되지 않습니다. 네 가지 페이지 유형별 폴더를 만드는 대신 `docara.authoring.json`에서 섹션별 유형을 지정합니다. 개요는 랜딩 페이지, 컴포넌트와 변경 사항은 참고 문서, 연결과 데모는 일반 문서입니다.

세트의 패키지 버전을 `simai-framework.lock.json`에 고정하면 각 페이지 하단의 `footer` 영역에 있는 `shell.set-passport` 블록이 릴리스 정보를 표시합니다. [바닥글에 컴포넌트 세트 정보 표시하기](/ko/settings/layout-and-regions/#바닥글에-컴포넌트-세트-정보-표시하기)를 참고하세요.

## 빌드 환경

Docara에는 고정된 버전의 SIMAI Framework와 Composition Recipe 런타임이 포함됩니다. Framework를 따로 설치하거나 해당 환경 변수를 설정할 필요가 없습니다.

Node.js는 `node` 명령으로 실행할 수 있어야 합니다. 설치 위치가 다르면 자동 검사와 Docara 업데이트를 포함한 빌드 환경에서 `export DOCARA_NODE_BINARY=/path/to/node`를 설정하세요.

빌드 없이 설치 상태를 확인하는 명령은 두 가지입니다. `capabilities`는 설치된 Docara의 버전과 기능을, `doctor`는 프로젝트의 계약이 유효한지 보여 줍니다.

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## 업데이트

`php vendor/bin/docara upgrade`로 Docara를 업데이트합니다. 검증된 이전 버전으로 돌아가려면 `php vendor/bin/docara upgrade --rollback=latest`를 실행하세요. 절차와 검사 항목은 [Docara 업데이트](/ko/build/update/)에 설명되어 있습니다.

## 템플릿이 생성하는 파일

`minimal` 템플릿을 `--lang=en`으로 생성하면 다음 파일이 생깁니다.

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  en/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

`--lang=ru`를 지정하면 콘텐츠는 `content/ru/`에 생성됩니다. 단일 언어 사이트이므로 `/`, `/writing/`, `/components/`처럼 언어 접두사 없는 주소를 사용합니다.

네 폴더는 실습, 작업 가이드, 참고 문서, 해설이라는 페이지 유형별 문서 골격입니다. 각 폴더에 있는 짧은 예제 페이지를 직접 작성한 내용으로 교체하세요. `docara.authoring.json`은 페이지 유형 검사를 활성화하며 `AGENTS.md`는 같은 기준을 AI 에이전트에 알려 줍니다. [페이지 프로필](/ko/authoring/page-profiles/)에서 자세히 알아보세요.

## 관련 문서

- [프로젝트 파일](/ko/start/project-files/) — 파일과 폴더의 용도
- [CLI 명령](/ko/reference/cli/) — `init`, `capabilities`, `doctor`의 전체 옵션
