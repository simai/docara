---
description: "사이트의 smart/ 디렉터리에 설명, 템플릿, 스크립트, 스타일을 넣어 Docara 수정 없이 대화형 컴포넌트를 추가합니다."
---

# 프로젝트 전용 컴포넌트

기본 블록만으로 부족할 때 사이트 전용 컴포넌트를 추가할 수 있습니다. 여기서는 설치 명령 생성기, 요금 계산기, 바닥글 링크를 사용합니다. 각 컴포넌트는 사이트의 `smart/` 디렉터리에 있으므로 Docara 자체를 수정할 필요가 없습니다.

::::example {src="/ko/project-demos/" label="결과"}
### 페이지 Markdown

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### view/default.json

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

예제에서 다른 운영체제나 버전을 선택하면 설치 명령이 즉시 바뀝니다. ‘복사’ 버튼을 눌러 명령을 복사하세요.

## 작동 방식

1. 각 컴포넌트는 `smart/` 아래에 `project.name` 형식의 디렉터리를 갖습니다.
2. `manifest.json`에 컴포넌트의 매개변수(`props`), 하위 요소를 넣는 자리(`slots`), 스타일 및 스크립트 파일을 지정합니다.
3. `view/default.json`은 SIMAI Framework의 드롭다운 `ui.dropdown`, 입력란 `ui.input`, 체크박스 `ui.checkbox` 등을 조합합니다. 한국어 레이블은 같은 디렉터리의 `view/ko.json`에 있습니다. 한국어 페이지는 `"view":"ko"`로 이 파일을 선택합니다.
4. Docara는 빌드할 때 `template/default.php`에서 마크업을 생성하고, 브라우저에서는 `assets/`의 스크립트가 상호작용을 처리합니다.

페이지에서는 SIMAI Framework 컴포넌트와 같은 방식으로 호출합니다.

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## 변경할 수 있는 설정

| 파일 | 변경할 수 있는 내용 |
|---|---|
| `manifest.json` | 컴포넌트 매개변수와 허용되는 하위 요소 |
| `view/default.json` | 내부 요소와 레이블 |
| `template/default.php` | 요소를 감싸는 마크업 |
| `assets/*.css`, `assets/*.js` | 브라우저에서의 모양과 동작 |

예제 컴포넌트는 네트워크로 데이터를 전송하지 않습니다. 생성기는 명령 문자열을 만들고 계산기는 브라우저에서 합계를 구합니다.

## 관련 문서

- [SIMAI Framework 컴포넌트](/ko/components/simai-framework/smart-ui/)
- [페이지 바닥글](../region-footer/)
