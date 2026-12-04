---
description: "변경할 때마다 Docara 사이트를 빌드하고 검증합니다. CI 공통 명령과 GitHub Pages에 배포하는 GitHub Actions 워크플로를 제공합니다."
tags: [ci, github-actions, github-pages, 자동-빌드, 검증]
---

# CI 빌드

자동 빌드를 사용하면 오류가 사이트에 배포되기 전에 발견할 수 있습니다. 변경할 때마다 처음부터 빌드하고 검증을 통과한 결과만 배포합니다. 오류가 발생하면 Docara는 0이 아닌 종료 코드를 반환하므로 CI에 실패로 표시됩니다.

## 빌드 서버 요구 사항

- PHP 8.2 이상과 `ctype`, `dom`, `intl`, `json`, `libxml`, `mbstring` 확장
- Composer;
- Node.js 20 이상

빌드 결과는 정적 파일이므로 호스팅 서버에는 PHP나 Node.js가 필요하지 않습니다.

## CI 공통 명령

GitHub Actions, GitLab CI, Jenkins 또는 자체 서버의 스크립트에서 다음 단계를 사용할 수 있습니다. `docara.json`과 `composer.json`이 있는 프로젝트 루트에서 실행하세요.

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| 단계 | 확인하는 내용 |
| --- | --- |
| `composer install` | `composer.lock`에 기록된 Docara 버전 설치 |
| `build production` | 사이트를 빌드하고 페이지나 설정에 오류가 있으면 중단 |
| `verify-static` | 완성된 디렉터리의 링크, 파일, 검색 및 내부 데이터 검증 |
| `qa report --min-score=80` | 문서 품질 점수가 100점 만점에 80점 미만이면 실패 |
| `verify-page-weight.php` | 페이지나 이미지가 크기 제한을 초과하면 실패 |

마지막 두 단계는 선택 사항입니다. 품질 기준은 `docara.authoring.json`의 `quality.min_score`로 지정할 수 있습니다. [문서 품질](/ko/authoring/documentation-quality/)을 참조하세요. 크기 기준은 `--config=page-weight.json`으로 지정합니다. [페이지 크기](/ko/build/verify/#페이지-크기)를 참조하세요.

모든 단계를 통과하면 `build_production` 디렉터리만 배포하세요.

## GitHub Actions와 GitHub Pages

다음 워크플로는 `main` 브랜치가 변경될 때마다 사이트를 빌드하여 GitHub Pages에 배포합니다. Docara 문서 사이트도 같은 방식으로 빌드합니다.

처음 실행하기 전에 저장소의 **Settings → Pages → Source**에서 **GitHub Actions**를 선택하세요. 다음 내용을 `.github/workflows/docs.yml`로 저장합니다.

```yaml {title=".github/workflows/docs.yml"}
name: Documentation

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Set the site address
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

워크플로가 처리하는 사항은 다음과 같습니다.

- **사이트 주소.** GitHub Pages의 프로젝트 사이트는 `https://<owner>.github.io/<repository>/`처럼 하위 디렉터리에 게시됩니다. ‘Set the site address’ 단계에서 GitHub가 제공하는 주소를 `base_url`과 `site_url`에 기록합니다. 저장소의 `docara.json`에는 로컬용 `"base_url": "/"`가 유지됩니다. 사용자 정의 도메인을 사용하면 GitHub가 빈 경로를 반환하므로 루트에 맞춰 빌드됩니다. [사이트 주소](/ko/settings/site-address/)를 참조하세요.
- **풀 리퀘스트 검사.** `pull_request`에서는 빌드와 검증만 수행합니다. `deploy` 작업의 `if` 조건으로 배포를 건너뜁니다.
- **액션 버전 고정.** 각 액션을 변경 가능한 태그 대신 특정 커밋으로 고정합니다. 새 버전이 나와도 워크플로가 자동으로 바뀌지 않으므로 검토 후 갱신하세요.

## 검사가 중단된 경우

Docara가 표시하는 대괄호 안의 오류 코드를 [오류 코드 참조](/ko/reference/errors/)에서 찾아 원인과 수정 방법을 확인하세요. 로컬에서 재현하려면 `composer install`부터 같은 명령을 실행하세요.

CI에서 자주 발생하는 문제는 다음과 같습니다.

| 증상 | 원인과 해결 방법 |
| --- | --- |
| 로컬 빌드는 성공하지만 CI 빌드는 중단됨 | 로컬에 설치한 Docara 버전이 다릅니다. `composer.lock`을 저장소에 포함하고 `composer update` 대신 `composer install`을 실행하세요. |
| 검사는 통과했지만 배포된 사이트에서 스타일이 빠지거나 링크가 잘못된 주소를 가리킴 | 사이트가 열리는 주소와 `base_url`이 다릅니다. `verify-static`은 빌드 자체의 `base_url`을 기준으로 검사합니다. 사이트 주소를 설정하는 단계를 확인하세요. |
| `QUALITY_SCORE_BELOW_MINIMUM` | 품질 점수가 기준에 미달합니다. 로컬에서 `qa report`를 실행하고 우선 수정 대상으로 표시된 페이지를 고치세요. |

## 관련 문서

- [빌드 검증](/ko/build/verify/)
- [호스팅 설정](/ko/build/hosting/)
- [배포와 롤백](/ko/build/publish/)
- [사이트 주소](/ko/settings/site-address/)
