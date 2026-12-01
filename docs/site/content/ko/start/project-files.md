# 프로젝트 파일

새 프로젝트에는 루트의 JSON 파일 세 개, 페이지 본문을 담는 폴더, Docara가 관리하는 파일 목록을 기록하는 내부 파일이 있습니다.

## 프로젝트 구조

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  en/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # 이 페이지의 선택 설정
translations.lock.json  # 승인된 번역 상태(선택 사항)
.docara/
  engine/
    ownership.json
```

## 사이트, 섹션 및 페이지 설정

`docara.json`에는 공통 설정과 `redirects_file` 경로를 지정합니다. `redirects.json`에는 기존 내부 주소와 연결할 새 페이지를 기록합니다. 예전 주소를 유지할 필요가 없으면 필드와 파일을 모두 생략해도 됩니다. `section.json`은 해당 폴더와 하위 폴더에 적용됩니다. 섹션에 별도 설정이 없으면 만들 필요가 없습니다.

`<page>.page.json`은 개별 페이지의 설정을 덮어쓰는 선택 파일입니다. `install.page.json`이 없어도 `install.md`는 사이트와 상위 섹션의 설정을 상속해 빌드됩니다. 페이지의 슬러그, 보기, 탐색, 레이아웃이나 동작을 바꿀 때만 JSON 파일을 만드세요. `title`, `description`, `tags`, `draft`, `translation_key`는 Markdown의 프런트 매터에 지정합니다.

섹션은 평면 구조를 권장합니다. 예를 들어 `content/en/guides.md`가 `/en/guides/` 주소를 담당하고 같은 위치의 `content/en/guides/` 폴더에 하위 페이지와 `section.json`을 둡니다. `content/en/guides/index.md` 방식도 지원하지만 두 방식을 동시에 쓰면 `PAGE_SOURCE_ROUTE_AMBIGUOUS` 오류로 빌드가 중단됩니다.

모든 단계에서 파일 이름은 밑줄 없는 `section.json`입니다. 이전 프로젝트에 `_section.json`이 있다면 이름을 바꾸세요. 설정이 조용히 누락되지 않도록 빌드가 `SECTION_DESCRIPTOR_LEGACY_NAME` 오류를 냅니다.

## Docara가 만드는 파일

`build_local`과 `build_production`에는 빌드 결과가 저장됩니다. Docara는 그 안에 내부용 `_docara` 폴더도 생성합니다.

`.docara/engine`에는 Docara 패키지가 관리하는 내부 파일과 그 목록인 `ownership.json`이 있습니다. 업데이트 명령은 롤백에 필요한 계획과 검증한 패키지를 이 폴더 옆에 잠시 보관합니다. 이 파일들은 직접 수정하지 마세요.

## 작성자가 관리하는 파일

`content`, `assets`, 루트의 JSON 파일, `composer.lock`은 프로젝트에서 관리하며 Docara 업데이트 시 그대로 유지됩니다.

- `examples/`에는 실행 가능한 예제의 소스를 둡니다. 하나의 예제 폴더를 여러 페이지와 언어가 공유할 수 있습니다.
- `translations.lock.json`은 보호된 `translations accept` 명령으로만 변경합니다. 상태 조회나 빌드는 이 파일을 덮어쓰지 않습니다.
- 루트의 `assets/`는 로고와 사이트 아이콘을 두기에 좋습니다. 본문에 쓰는 이미지는 Markdown 옆에 두어도 됩니다. 로고 등 브랜드 파일의 경로는 `docara.json`에 지정하며 이전 빌드 결과를 지우기 전에 검사합니다.

이어서 [사이트, 섹션 및 페이지 설정의 상속](/ko/settings/levels-and-inheritance/)을 살펴보세요.
