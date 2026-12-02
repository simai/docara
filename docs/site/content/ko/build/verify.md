---
description: "verify-static은 빌드된 정적 파일을 읽어 위반 사항을 보고합니다. 프로젝트의 PHP 코드를 실행하거나 결과물을 수정하지 않습니다."
---

# 빌드 검증

`verify-static`은 이미 빌드된 이식 가능한 정적 사이트를 검증합니다. 프로젝트의 PHP 설정을 실행하거나 파일을 자동으로 고치지 않습니다. 정적 파일을 읽고 규칙을 위반한 항목이 있으면 실패로 종료합니다.

## 디렉터리 지정

```bash
php vendor/bin/docara verify-static build_production
```

## 기본 디렉터리

```bash
php vendor/bin/docara verify-static
```

인수를 생략하면 `build_production`을 검사합니다.

## 빌드 기록 파일

검증기는 출력 디렉터리 옆에 있는 `build_production.docara/`에서 빌드 기록을 읽습니다. Docara 3.0.0에서 만든 결과는 기존 위치인 출력 디렉터리 내부의 `.docara/`에서 읽습니다. 기록 파일 없이 호스팅으로 복사했다면 기록 파일 디렉터리를 직접 지정하세요.

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

기록 파일이 외부에 있는데 출력 디렉터리에도 `.docara/`가 있으면 `@build-receipts-in-output`으로 검증에 실패합니다. 빌드 내부용 파일은 배포 디렉터리에서 제외해야 합니다.

## 검증 항목

- 빌드 기록의 `resolved-page-plans.json` 매니페스트
- 선언된 페이지와 실제 출력 파일의 일치 여부
- 로컬 경로, 링크, 프래그먼트
- 중복 HTML ID와 프래그먼트 인코딩
- 공개된 콘텐츠 리소스
- 검색 색인과 고정 버전의 검색 런타임
- 리디렉션 기록, 정적 리디렉션 페이지, 대상 주소
- 실제 적용되는 컴포넌트 카탈로그와 각 컴포넌트 페이지의 원본 Markdown 파일
- SIMAI Framework 리소스와 공통 `docara-shell.<sha256>.css` 파일의 정확성. 각 파일의 바이트가 원본 CSS와 일치하고, 페이지가 기록된 순서로 파일을 로드하며, 원본 CSS 집합과 캐스케이드 순서가 보존되어야 합니다.
- 매니페스트가 다루는 범위에서 누락되거나 추가된 항목

종료 코드 0은 검사한 디렉터리의 내용이 서로 일치한다는 뜻입니다. 프로덕션 배포와 공개 릴리스에는 별도 승인이 필요합니다.

## 권장 확인 순서

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000`에서 홈페이지와 하위 페이지를 열고 검색 및 프래그먼트 링크를 확인하세요. 마치면 `Ctrl+C`를 누릅니다.

`--no-build`를 사용하면 방금 검증한 디렉터리가 그대로 표시됩니다. `file://`로 열지 마세요.

## 검증에 실패한 경우

1. 해당 디렉터리의 배포를 중단합니다.
2. 출력에서 처음으로 표시된 진단 표식이나 파일을 찾습니다.
3. 원본 Markdown 또는 JSON, 해당 기능을 제공하는 런타임 입력을 수정합니다.
4. `build_production`은 직접 수정하지 않습니다.
5. 같은 순서로 빌드와 검증을 다시 실행합니다.

링크와 프래그먼트에서 자주 나타나는 표식은 다음과 같습니다.

- `@missing-fragment`;
- `@duplicate-html-id`;
- `@unsafe-fragment-encoding`.

각 표식의 원인과 해결 방법은 [빌드 검증 오류](/ko/reference/errors/verify-static/)에서, 빌드 오류 코드는 [오류 코드 참조](/ko/reference/errors/)에서 확인하세요. 원인을 알기 어려우면 명령, 종료 코드, 전체 출력, 정확한 소스 리비전, 검사한 디렉터리 경로를 기록하세요.

## 페이지 크기

`verify-static`은 페이지 크기를 제한하지 않습니다. 대용량 이미지나 불필요한 글꼴을 배포 전에 발견하려면 출력 디렉터리에 별도 검사를 실행하세요.

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

스크립트는 각 페이지의 HTML에 실제로 로드할 리소스의 크기를 더합니다. 여기에는 `@import`를 포함한 스타일시트, 스크립트, preload 리소스, 파비콘, 이미지(`srcset`에서는 가장 큰 변형), CSS 글꼴과 배경이 포함됩니다. `@font-face` 글꼴과 CSS 규칙의 `url()`은 선택자의 클래스가 모두 페이지에 있을 때만 계산합니다. `unicode-range` 글꼴은 본문에 해당 문자가 있어야 계산합니다. 같은 패밀리의 굵기 중 보통 굵기(400)에 가장 가까운 것만 계산합니다. 브라우저는 다른 굵기를 실제 텍스트나 아이콘에서 요구할 때만 불러옵니다. 페이지당 같은 파일은 한 번만 계산합니다. 실행 중 스크립트가 추가로 로드하는 파일은 정적 분석에 잡히지 않습니다. Docara 문서 사이트에서는 페이지당 약 0.8MB입니다.

다음 경우에는 검사에 실패합니다.

- 페이지가 `max_page_bytes`(기본 3MB)를 초과합니다.
- 이미지가 `max_image_bytes`(기본 1MB)를 초과합니다.
- 변형 아이콘이나 셸 기본 아이콘 집합 밖의 아이콘을 사용하지 않는 페이지가 Material Symbols 전체 글꼴을 로드합니다.
- `width` 또는 `height`가 지정된 `<img>`의 래스터 크기가 지정 크기의 `image_oversize_ratio`배(기본 2.5배)를 초과합니다.

기준은 JSON 파일에 기록하고 페이지별 예외는 `pages`에 지정합니다.

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/ko/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

명령행 옵션 `--max-page-bytes`, `--max-image-bytes`, `--image-oversize-ratio`, `--base-url`은 파일의 값을 덮어씁니다. `--json`으로 기계 판독용 보고서를 출력할 수 있습니다. 리디렉션 페이지는 검사하지 않습니다.

## 재현성 검증

릴리스 후보는 변경되지 않는 동일한 소스 트리에서 빈 디렉터리 두 곳에 각각 빌드한 후 정규화된 트리 해시를 비교하세요. 변경 가능한 작업 디렉터리나 Git에서 무시된 기존 `build_*` 파일로는 정확한 재현성을 입증할 수 없습니다.

[빌드 결과가 결정적이어야 하는 이유](/ko/build/php-only/#재현성)
