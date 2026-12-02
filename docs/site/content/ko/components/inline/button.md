---
description: "중요한 링크를 버튼으로 표시하고 스타일, 색, 크기, 아이콘을 지정해 페이지나 파일로 연결합니다."
---

# 링크 버튼

중요한 다음 단계, 페이지, 파일로 가는 링크를 강조할 때 사용합니다. 일반 링크를 버튼 모양으로 표시하므로 스크립트 없이도 작동합니다.

## 예제

:::example {label="버튼-링크"}
```markdown
:button[컴포넌트 보기]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## 마크업

```markdown
:button[동작을 설명하는 텍스트]{href=/ko/start/}
```

- 대괄호에는 버튼의 텍스트를, 중괄호에는 매개변수를 적습니다. `href`는 필수이며 주소가 없으면 빌드가 중단됩니다.
- 사이트 경로, 앵커 또는 `https://` 주소를 사용하세요. 빌더는 안전하지 않은 주소를 거부합니다.

SIMAI Framework의 버튼(`sf-button`)을 사용합니다.

## 사용 예

### 스타일

`variant`는 주요 동작용 채움 버튼부터 링크처럼 보이는 버튼까지 강조 정도를 선택합니다.

:::example {label="버튼 스타일"}
```markdown
:button[채우기]{href=../../../ variant=default}
:button[은은한 배경]{href=../../../ variant=tonal}
:button[테두리]{href=../../ variant=outline}
:button[링크 스타일]{href=../../../ variant=link}
```
:::

### 색상

`scheme`으로 기본색, 보조색 또는 페이지의 텍스트 색을 선택합니다.

:::example {label="버튼 색상"}
```markdown
:button[기본색]{href=../../../ scheme=primary}
:button[보조색]{href=../../../ scheme=secondary}
:button[텍스트 색]{href=../../../ variant=outline scheme=on-surface}
```
:::

### 크기와 아이콘

`size`는 크기 단계를 선택하고 `icon`은 이름으로 Material Symbols 아이콘을 추가합니다.

:::example {label="크기와 아이콘"}
```markdown
:button[작게]{href=../../../ size=1/2}
:button[기본]{href=../../../ size=1 icon=arrow_forward}
:button[크게]{href=../../../ size=2}
```
:::

## 접근성

- 이 버튼은 `<a>` 링크입니다. 다른 링크와 마찬가지로 Tab 키로 포커스를 옮기고 Enter 키로 엽니다.
- 스크린 리더는 버튼 텍스트를 이름으로 읽습니다. ‘여기를 클릭’ 대신 ‘압축 파일 다운로드’처럼 동작을 명시하세요. 아이콘은 장식 요소로 처리되어 읽히지 않습니다.
- 한 화면에서 주로 강조하는 버튼은 하나로 제한하세요. 주요 동작에는 채우기를, 나머지 동작에는 테두리나 링크 스타일을 사용합니다.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `href`(필수) | 문자열 | — | 버튼의 목적지입니다. 사이트 경로, 앵커 또는 `https://` 주소를 지정합니다. |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | `default`는 채우기, `tonal`은 은은한 배경, `outline`은 테두리, `link`는 링크 형태입니다. 이전 이름인 `type`도 허용되지만 경고가 표시됩니다. |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | 기본색, 보조색 또는 페이지 텍스트 색입니다. |
| `size` | `1/2`, `1`, `2` | `1` | 버튼의 크기 단계입니다. |
| `icon` | 문자열 | — | 버튼 텍스트 뒤에 표시할 Material Symbols 아이콘 이름입니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [배지](../badge/)는 이동 기능이 없는 레이블입니다.
- [SIMAI Framework의 ui.* 컴포넌트](../../simai-framework/smart-ui/)에서 `ui.button`을 확인하세요.
- [링크와 이미지](/ko/authoring/markdown/#링크와-이미지)
