---
tags: [설치, install, 시작하기]
---

# 빠른 시작

빈 폴더에서 시작해 첫 페이지를 HTTP로 엽니다. 빌드에는 PHP 8.2 이상과 `ctype`, `dom`, `intl`, `json`, `libxml`, `mbstring` 확장, Composer, Node.js 20 이상이 필요합니다. 완성된 사이트는 정적 파일로 구성되므로 이 도구들은 빌드를 실행하는 컴퓨터나 서버에만 설치하면 됩니다.

## 1. 프로젝트 만들기

프로젝트로 사용할 폴더에 Docara 안정 버전을 설치합니다. Composer가 Packagist에서 패키지를 가져옵니다.

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Composer는 설치한 정확한 버전을 `composer.lock`에 기록합니다. `vendor/bin/docara`는 항상 현재 프로젝트의 버전을 실행합니다. `init`은 빈 폴더나 `composer.json`, `composer.lock`, 그리고 `simai/docara`를 설치한 `vendor/`만 있는 폴더에서 실행할 수 있습니다. 기존 `.git/`, `.gitignore`, `.gitattributes`, `.DS_Store`, `AGENTS.md`는 그대로 둡니다.

절대 경로나 현재 폴더를 기준으로 한 상대 경로를 지정할 수 있습니다. 생략하면 현재 폴더에 생성합니다. 다른 템플릿은 [템플릿과 빌드 환경](/ko/start/templates/)을 참고하세요.

## 2. 배포용 디렉터리 빌드하기

```bash
php vendor/bin/docara build production
```

빌드 결과는 `build_production`에 저장됩니다.

## 3. 정적 파일 검증하기

```bash
php vendor/bin/docara verify-static build_production
```

명령이 성공하면 다음 단계로 넘어가세요. 페이지, 내부 링크와 앵커, 파일, 검색, 빌드 기록, 컴포넌트 카탈로그, SIMAI Framework 파일을 검사합니다.

## 4. HTTP로 사이트 열기

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

다음 메시지가 표시됩니다.

```text
Server started on http://127.0.0.1:8000
```

브라우저에서 `http://127.0.0.1:8000`을 여세요. 시작 페이지에 스타일이 적용되고 링크가 동작하면 성공입니다. 서버가 현재 터미널을 사용하므로 미리보기를 마치면 `Ctrl+C`로 종료하세요.

`build_production/index.html`을 `file://`로 열면 깔끔한 URL, `base_url`, 검색, 파일 로딩을 확인할 수 없습니다.

## 페이지 수정하기

1. 기본 영어 템플릿으로 만든 프로젝트에서는 `content/en/index.md`를 엽니다. 러시아어 템플릿을 선택했다면 `content/ru/index.md`를 엽니다.
2. 제목이나 본문을 수정합니다.
3. 전체 빌드를 한 번 실행한 뒤에는 `php vendor/bin/docara build production --page=/`로 해당 페이지만 다시 빌드합니다.
4. `verify-static`을 다시 실행합니다.
5. 미리보기를 다시 시작합니다. `--no-build` 없이 `serve production`을 실행하면 서버를 시작하기 전에 사이트를 다시 빌드합니다.

일반 Markdown 페이지에는 JSON 파일이 필요하지 않습니다. 사이트 공통 설정은 `docara.json`에 둡니다. 폴더 아래로 상속할 설정이 있을 때만 `section.json`을 만들고, 개별 페이지에 설정을 지정할 때만 페이지 옆에 `<page>.page.json`을 둡니다. 템플릿에 들어 있는 파일은 사용 예시입니다.

`--page`는 기존 Markdown 페이지 하나를 다시 빌드합니다. `.md` 파일을 추가하거나 이름을 바꾸거나 삭제한 경우, 라우팅·메뉴·사이트 설정·Framework 잠금 파일을 변경한 경우에는 `php vendor/bin/docara build production`으로 전체 사이트를 빌드하세요.

템플릿은 `default_locale`, 명시적인 언어 목록 `locales`, 언어 접두사를 사용하지 않는 `locale_routing`, `redirects_file`을 설정합니다. 이 프로젝트에 한국어 페이지를 추가하고 `/ko/` 경로로 제공하려면 [다국어 사이트](/ko/authoring/multilingual-site/)의 언어 등록 및 라우팅 설정을 따르세요. 문서의 다른 버전을 제공하려면 별도의 사이트 변형과 출력 폴더를 사용하세요.

## Git에 보관할 파일

`.docara/engine/`을 포함해 `init`이 생성한 프로젝트 파일은 저장소에 보관하세요. `docara update`와 `docara upgrade`가 이 파일을 기준으로 프로젝트를 확인합니다. 의존성과 빌드 결과는 다음처럼 `.gitignore`에서 제외하세요.

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

완성된 사이트 옆의 `build_production.docara/`에는 `verify-static`용 빌드 보고서가 있습니다. `/build_*` 규칙은 이 폴더와 `build_*.docara-lock` 잠금 파일도 제외합니다.

## 다음에 읽을 문서

- [템플릿과 빌드 환경](/ko/start/templates/) — 생성된 파일과 설치 상태 확인
- [프로젝트 파일](/ko/start/project-files/)
- [컴포넌트 구조](/ko/start/component-model/)
- [실습: 첫 랜딩 페이지](/ko/start/first-landing/)
- [페이지 작성](/ko/authoring/)
- [사이트 설정](/ko/settings/)
- [빌드 검증](/ko/build/verify/)
- [배포 및 롤백](/ko/build/publish/)
- [호스팅](/ko/build/hosting/)
- [CI에서 빌드하기](/ko/build/ci/)
