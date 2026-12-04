---
description: "독자가 놓치지 않도록 본문에서 팁, 경고, 오류 메시지를 강조하는 방법입니다."
---

# 알림

알림은 독자가 놓치면 안 되는 팁, 결과, 경고 또는 오류를 본문에서 강조합니다.

## 예제

:::example {label="알림"}
```markdown
:::alert {type=info}
#### 유용한 정보

평소와 같이 계속 작업하세요.
:::
```
:::

## 마크업

```markdown
:::alert {type=warning}
#### 상황의 간략한 제목

무엇이 일어났고 앞으로 어떻게 해야 할까요.
:::
```

- 첫 번째 줄은 제목 `##`–`#####`입니다. 이 줄은 상황을 간략하게 설명합니다.
- 제목 다음에 상황을 설명하거나 다음 행동을 안내하세요. 설명이 없는 알림은 빌드 오류를 일으킵니다.
- 제목을 붙일 필요는 없습니다. 그럴 경우 알림은 한두 줄의 짧은 메시지가 됩니다. 전체 페이지에 대한 공지사항으로 사용될 때 이런 식으로 작성합니다.

알림에는 SIMAI Framework의 알림 컴포넌트(`sf-alert`)가 사용됩니다.

## 사용 예

### 종류

`type`은 메시지의 의미를 나타내며 색상과 아이콘을 결정합니다.

:::example {label="알림 유형"}
```markdown
:::alert {type=clear}
#### 참고

이 메시지는 아무런 조치가 필요하지 않습니다.
:::

:::alert {type=info}
#### 유용한 정보

평소와 같이 계속 작업하세요.
:::

:::alert {type=success}
#### 완료

빌드 검사를 통과했습니다.
:::

:::alert {type=warning}
#### 주의하세요

게시하기 전에 설정을 확인하세요.
:::

:::alert {type=danger}
#### 수정해야 합니다

설정이 검사를 통과하지 못했습니다.
:::
```
:::

### 제목 없음

전체 페이지를 위한 간단한 공지 – 설명서 버전, 유효 기간 또는 중요한 변경 사항 – 제목 없이 페이지 상단에 배치됩니다.

:::example {label="제목 없음 알림"}
```markdown
:::alert {type=warning variant=flat}
이 버전은 더 이상 보안 업데이트를 받지 않습니다.
:::
```
:::

이전에는 이 용도로 별도의 `:::banner` 블록을 사용했습니다. 기존 블록도 같은 방식으로 렌더링되지만 `docara validate page`는 제목 없는 알림으로 바꾸도록 안내합니다(`MARKDOWN_PARAMETER_DEPRECATED`).

### 스타일

`variant`는 시각적 강조 정도를 바꾸며 알림의 의미는 그대로 유지됩니다.

:::example {label="알림 유형"}
```markdown
:::alert {type=info variant=default}
#### 채우기

대부분의 알림에 적합합니다.
:::

:::alert {type=info variant=flat}
#### 그림자 없음

차분한 안내에 사용.
:::

:::alert {type=info variant=outlined}
#### 테두리

가벼운 강조가 필요할 때.
:::
```
:::

## 접근성

- 알림은 제목을 이름으로 사용하는 `status` 영역입니다. 스크린 리더는 이를 별도의 블록으로 안내합니다. 제목이 없는 `danger` 알림은 `alert` 영역이므로 즉시 읽습니다.
- 색상뿐 아니라 아이콘과 제목으로도 알림 유형을 나타냅니다. ‘주의하세요’, ‘수정이 필요합니다’처럼 상황을 말로 설명하세요.
- 알림을 연달아 배치하면 독자가 지나치기 쉬우므로 여러 개를 한꺼번에 넣지 마세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | 메시지의 의미: `clear` – 중립적, `info` – 정보, `success` – 성공, `warning` – 경고, `danger` – 위험 또는 오류 |
| `variant` | `default`, `flat`, `outlined` | `default` | `default`는 배경 채우기, `flat`은 그림자 없음, `outlined`는 테두리 스타일입니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [접이식 블록](../details/)에 추가 설명을 넣을 수 있습니다.
- [SIMAI Framework의 ui.* 컴포넌트](../../simai-framework/smart-ui/)에는 `ui.alert` 알림이 있습니다.
