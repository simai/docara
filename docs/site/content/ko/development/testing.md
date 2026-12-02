---
description: "Docara 변경 사항을 전달하기 전에 실행할 테스트와 빌드된 문서에서 확인할 항목입니다."
---

# 테스트

변경한 기능의 테스트부터 시작해 전체 검사로 범위를 넓히세요.

## 사이트 빌드

Markdown 파서, 메뉴, 목차, 컴포넌트 카탈로그, 사이트 빌드를 검사합니다.

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## 전체 저장소

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

생성된 참조 문서는 `--check`를 붙인 별도 명령으로 검사합니다.

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

JSON 파싱, 빈 디렉터리에서 프로젝트를 생성해 빌드하는 과정, 두 빌드의 결과 일치, 원본과 출력 페이지의 링크도 확인하세요. `main`, `latest`처럼 변경 가능한 버전 참조가 없는지 검사합니다. 브라우저에서는 문서와 랜딩 페이지 각각을 밝은 테마와 어두운 테마, 넓은 화면과 좁은 화면에서 확인합니다.

일부 기존 테스트가 임시 디렉터리를 공유하므로 실행 시간이 긴 테스트 묶음은 한 번에 하나씩 실행하세요.

## 문서

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

빌드된 문서에서 다음 항목을 확인하세요.

- 작성한 페이지마다 H1 제목이 하나입니다.
- 각 공개 주소에 대응하는 Markdown 파일이 정확히 하나이며 원본 파일 없이 생성된 페이지가 없습니다.
- 끊어진 로컬 링크가 없습니다.
- 모든 빌드 기록에 `main_source=pagebuilder_document_ir`가 있으며 단일 페이지 빌드와 전체 빌드가 같은 HTML을 생성합니다.

기계 판독용 컴포넌트 카탈로그는 빌드의 파생 결과물입니다. 공개 페이지의 원본 역할을 하지 않습니다.

### 페이지 크기와 로드

`build_production.docara/performance.json`에는 페이지가 처음에 로드하는 스타일, 글꼴, 스크립트와 요청 수, 전송량, 가장 큰 공통 파일이 기록됩니다. `verify-static`은 이를 다시 계산해 오래된 크기나 해시를 거부합니다. 크기 제한은 `verify-page-weight.php`로 검사합니다. [페이지 크기](/ko/build/verify/#페이지-크기)를 참조하세요. 참조 문서, 랜딩 페이지, 단순한 사이트에는 필요한 리소스가 다르므로 프로젝트의 실측 결과에 맞춰 기준을 정하세요.

### 읽기 탐색

잘못된 값도 검사해야 합니다. 목차 깊이 1과 7, 중복 HTML `id`, 존재하지 않는 앵커, 잘못 인코딩된 주소를 테스트하세요. 브라우저에서는 데스크톱의 오른쪽 목차와 태블릿·휴대전화의 펼침 목차, 일반 링크, 눈에 보이는 포커스 테두리, 가로 스크롤 없이 표시되는 이전·다음 버튼을 확인하세요.

## 관련 문서

- [개발 시작하기](/ko/development/getting-started/)
- [아키텍처](/ko/development/architecture/)
- [빌드 검증](/ko/build/verify/)
