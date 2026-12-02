---
description: "Docara 엔진을 개발할 때 작업 복사본을 준비하고 테스트를 실행한 뒤 문서를 빌드하는 방법입니다."
---

# 개발 시작하기

이 절차는 Docara 엔진을 변경하는 유지보수 담당자를 위한 것입니다. 일반 사이트를 구축하려면 [빠른 시작](/ko/start/quick-start/)을 참조하세요.

## 작업 복사본 준비

1. 저장소를 받아 루트 디렉터리로 이동합니다.
2. PHP 8.2 이상인지 확인합니다.
3. 잠금 파일에 고정된 버전의 의존성을 설치합니다.

```bash
composer install
composer validate --strict --no-check-publish
```

빌드 검사에는 Node.js 20 이상이 필요합니다. 고정된 SIMAI Framework 배포본이 작업 복사본에 포함되므로 별도 복사본을 받을 필요가 없습니다. `PATH`에 Node.js가 없으면 `DOCARA_NODE_BINARY`를 지정하세요. 같은 Recipe 사양을 지원하는 다른 배포본은 선택 환경 변수 `DOCARA_SIMAI_UI_ROOT`로 지정할 수 있습니다. 사이트용 npm 의존성은 별도로 설치할 필요가 없습니다.

## 변경과 관련된 테스트 실행

변경한 계약을 담당하는 모듈의 테스트를 선택하세요. 이식 가능한 Markdown, 컴포넌트, 정적 출력의 예는 다음과 같습니다.

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

관련 테스트를 통과한 뒤 전체 테스트를 순차적으로 실행하세요.

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## 문서 빌드

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

HTTP로 사이트를 열어 변경한 기능을 키보드로 사용해 보세요. 화면 너비 1440, 768, 390px에서 밝은 테마와 어두운 테마를 확인하고 `Ctrl+C`로 미리보기를 종료하세요.

## 변경 사항을 검토에 제출하기

- 수정과 릴리스, 배포, Framework 소유 저장소 변경은 별도로 처리합니다.
- 지원 단계를 높이기 전에 정상 동작 테스트와 잘못된 입력을 거부하는 테스트를 추가합니다.
- 생성된 HTML에 맞추기 위해 기준 JSON을 바꾸지 않습니다.
- 깨끗한 환경에서 두 번 빌드해 결과가 같은지 확인합니다.
- 정확한 커밋 SHA와 확인한 변경 범위를 전달합니다.

테스트 하나를 통과한 것은 해당 동작을 확인한 결과입니다. 프로덕션 배포, 공개 릴리스, 전체 컴포넌트의 준비 여부는 별도로 검증합니다.
