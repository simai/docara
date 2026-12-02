---
description: "본문에 상태, 버전, 범주를 나타내는 짧은 배지를 추가하고 모양, 색, 크기를 설정합니다."
---

# 배지

배지는 문장 안에서 상태, 버전, 범주를 나타내는 짧은 레이블입니다. 독자가 바로 알아봐야 하는 한두 단어에 사용하세요.

## 예제

:::example {label="배지"}
```markdown
컴포넌트가 준비되었습니다 :badge[신규]{variant=tonal scheme=primary size=1}
```
:::

## 마크업

```markdown
:badge[레이블 텍스트]{scheme=success}
```

- 대괄호 안에 레이블을, 중괄호 안에 매개변수를 작성합니다. 모든 매개변수는 선택 사항입니다.
- 배지는 단락, 목록 항목, 표 셀, 제목 등 텍스트 안에 넣을 수 있습니다.
- 배지만 있는 단락은 여러 배지를 일정한 간격으로 나열합니다. 공간이 부족하면 서로 겹치지 않고 다음 줄로 넘어갑니다.

SIMAI Framework의 배지(`sf-badge`)를 사용합니다.

## 사용 예

### 스타일

`variant`로 배지의 강조 정도를 조절합니다.

:::example {label="배지 스타일"}
```markdown
:badge[채우기]{variant=main size=1}
:badge[은은한 배경]{variant=tonal size=1}
:badge[테두리]{variant=outline size=1}
```
:::

### 색상

`scheme`으로 SIMAI Framework 팔레트의 기본색, 보조색, 중립색, 상태 색상을 선택합니다.

:::example {label="배지 색상"}
```markdown
:badge[기본색]{scheme=primary size=1}
:badge[보조색]{scheme=secondary size=1}
:badge[세 번째 색]{scheme=tertiary size=1}
:badge[중립색]{scheme=neutral size=1}
:badge[정보]{scheme=info size=1}
:badge[성공]{scheme=success size=1}
:badge[경고]{scheme=warning size=1}
:badge[오류]{scheme=danger size=1}
:badge[표면 위]{variant=main scheme=on-surface size=1}
```
:::

### 크기

`size`로 SIMAI Framework 크기 척도의 단계를 선택합니다. 기본 배지는 작아서 본문 줄 안에 자연스럽게 들어갑니다.

:::example {label="배지 크기"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### 이름과 값

`value`로 두 번째 텍스트를 추가하면 ‘이름 │ 값’ 형태의 배지가 됩니다. 패키지 이름과 버전 등을 나타낼 수 있습니다. 두 값 사이에는 한 줄 높이의 얇은 세로선이 표시됩니다. 배지 내부는 줄바꿈되지 않습니다. 긴 이름은 말줄임표로 줄이고 값은 그대로 표시합니다. `value`가 없으면 일반 배지로 표시합니다.

:::example {label="이름과 값이 있는 배지"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[빌드 상태]{value=완료 scheme=success size=1}
```
:::

공백을 포함하는 값은 `value="1.19.1 beta"`처럼 따옴표로 감싸세요. 빈 값은 빌드 오류입니다. 배지는 정적 요소이므로 눌러도 내용이 복사되지 않습니다.

## 접근성

- 배지는 일반 텍스트이므로 스크린 리더가 해당 문장과 함께 읽습니다. 색을 보지 않아도 의미가 전달되는 레이블을 쓰세요.
- 빨간 점만 표시하는 대신 빨간 배경에 ‘오류’라고 쓰는 것처럼 색을 의미의 보조 수단으로 사용하세요.
- 배지는 클릭할 수 없습니다. 이동하려면 [링크 버튼](../button/)을 사용하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | `main`은 기본색 채우기, `tonal`은 은은한 배경, `outline`은 테두리만 표시합니다. 이전 이름인 `type`도 허용되지만 경고가 표시됩니다. |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | SIMAI Framework 팔레트의 기본색, 보조색, 중립색 또는 상태 색상입니다. |
| `size` | `1/3`, `1/2`, `1` | `1/3` | 배지의 크기 단계입니다. |
| `value` | 문자열 | — | 이름 뒤에 표시할 값입니다. 패키지 버전처럼 ‘이름 │ 값’을 얇은 선으로 구분합니다. 빈 값은 오류입니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [링크 버튼](../button/)
- [아이콘](../icon/)
- [키보드 입력](../kbd/)
