---
description: "동등한 선택지를 탭에 나누어 표시하고 독자가 마우스나 키보드로 전환하도록 구성합니다."
---

# 탭

탭은 운영체제별 명령, 설치 방법, 언어별 코드처럼 동등한 선택지를 한 블록에 모읍니다. 독자는 페이지를 떠나지 않고 내용을 바꿔 볼 수 있습니다.

## 예제

:::example {label="탭"}
````markdown
:::tabs {sync=install default="압축 파일"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### 압축 파일

압축 파일을 내려받아 빈 디렉터리에 풉니다.

### 결과

완성된 사이트는 빌드 디렉터리에 생성됩니다.
:::
````
:::

## 마크업

```markdown
:::tabs
### 첫 번째 탭 이름

첫 번째 탭 내용.

### 두 번째 탭 이름

두 번째 탭 내용.
:::
```

- 각 탭은 `###` 제목으로 시작하며 이 제목이 탭의 레이블이 됩니다. 한두 단어로 짧게 작성하세요.
- 탭이 두 개 이상이어야 하며 각 탭에 내용이 필요합니다. 텍스트, 목록, 링크, 코드 등 일반 Markdown을 사용할 수 있습니다.

이 블록은 SIMAI Framework의 밑줄형 Smart 탭(`sf-tabs`)을 사용합니다. 제목이 탭이 되고 각 제목 아래 내용이 해당 패널이 됩니다.

## 처음에 표시할 탭

기본적으로 첫 번째 탭이 열립니다. 다른 탭을 열려면 `default`에 레이블 또는 탭 이름을 지정하세요. 탭 이름은 레이블을 소문자로 바꾸고 공백과 기호를 하이픈으로 바꾼 값입니다

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

이름이 일치하는 탭이 없으면 빌드가 `MARKDOWN_TABS_DEFAULT_NOT_FOUND` 오류와 함께 중단되며 블록에 있는 탭 이름을 알려 줍니다.

## 탭 동기화

`sync`로 그룹 이름을 지정합니다. 같은 그룹의 블록은 함께 전환되며 선택한 탭은 다음 페이지에도 유지됩니다. 예를 들어 가이드 첫머리에서 Linux를 선택하면 이후 페이지에서도 Linux 탭이 열립니다.

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- 이름에는 소문자 라틴 문자, 숫자, 하이픈을 사용할 수 있으며 최대 32자입니다.
- 탭은 위치가 아니라 이름으로 연결됩니다. 블록마다 탭 구성이 달라도 같은 이름의 탭은 함께 전환됩니다.
- 선택한 탭은 독자의 브라우저(`localStorage`)에 저장됩니다. 저장된 값이 없으면 마크업에 지정한 탭을 엽니다.

## 사용 예

기본값은 밑줄형 탭(`variant=underline`)입니다. `variant=pills`는 SIMAI Framework의 둥근 전환 버튼입니다. 홈이나 랜딩 페이지에서 실행 예제를 선택할 때 사용할 수 있습니다.

탭 안에 예제, 코드, 그림, 경고를 넣을 수 있습니다. 이때 바깥 블록은 `::::tabs`로 열고 `::::`로 닫아 내부 블록의 `:::`와 구분합니다. 숨겨진 탭의 예제는 해당 탭을 열 때 로드됩니다.

::::tabs {variant=pills}
### 버튼

:::example {label=버튼}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">저장</span></button>
```
:::

### 텍스트

:::example {label=텍스트}
```markdown
**완료.** 사이트를 빌드하고 검증했습니다.
```
:::
::::

이 블록의 소스:

~~~markdown
::::tabs {variant=pills}
### 버튼

:::example {label=버튼}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">저장</span></button>
```
:::

### 텍스트

:::example {label=텍스트}
```markdown
**완료.** 사이트를 빌드하고 검증했습니다.
```
:::
::::
~~~

## 상태

### 선택한 탭

페이지를 열면 첫 번째 탭 또는 `default`에서 지정한 탭이 선택됩니다. 연동된 탭에는 저장된 선택이 적용됩니다. 선택한 탭의 내용은 스크립트가 로드되기 전에도 보이므로 중요한 내용을 맨 앞에 배치하세요.

## 접근성

- 탭 목록의 역할은 `tablist`입니다. Tab 키로 선택한 탭에 포커스를 두고 좌우 화살표로 전환합니다. Home과 End를 누르면 처음과 마지막 탭으로 이동합니다.
- 각 탭은 해당 패널에 연결되며 스크린 리더는 어느 탭이 선택되었는지 안내합니다.
- 브라우저에서 스크립트를 끄면 탭 대신 각 탭의 레이블과 내용이 차례로 표시됩니다.
- 같은 절차의 단계를 여러 탭으로 나누면 독자가 한 번에 한 단계만 볼 수 있습니다. 순서가 중요한 작업은 [단계](../steps/)로 작성하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `sync` | 문자열 | — | 동기화 그룹 이름입니다. 같은 이름의 블록이 함께 전환되며 독자의 선택이 다음 페이지에도 유지됩니다. |
| `default` | 문자열 | — | 처음 열 탭의 레이블 또는 탭 이름입니다. 이름은 레이블을 소문자로 바꾸고 기호를 하이픈으로 바꾼 값입니다. |
| `variant` | `underline`, `pills` | `underline` | 탭 모양을 밑줄형 또는 둥근 전환 버튼으로 지정합니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [단계](../steps/)로 순서가 있는 작업을 설명할 수 있습니다.
- [코드](../../code-and-data/code/) 블록을 탭 안에 넣을 수 있습니다.
- [대화형 예제](../example/)에서 결과와 소스를 함께 표시합니다.
