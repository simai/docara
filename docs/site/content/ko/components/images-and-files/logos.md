---
description: "제품, 파트너, 참여자 로고를 텍스트, 링크, 이미지와 함께 하나의 그리드에 표시하는 방법입니다."
---

# 로고와 참여자

제품, 파트너, 참여자를 한 줄로 간결하게 표시합니다. 각 항목에는 텍스트, 링크 또는 이미지를 넣을 수 있습니다.

## 예제

:::example {label="로고"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## 마크업

```markdown
:::logos
- 첫 번째 참여자
- [두 번째 참여자](https://example.com/)
- ![세 번째 참여자](../../../assets/logo.svg)
:::
```

- 블록 안에는 중첩이 없는 글머리 기호 목록 하나만 작성합니다. 다른 텍스트는 넣지 마세요.
- 항목은 2~12개입니다. 각 항목은 텍스트, 링크 또는 이미지로 이루어진 짧은 단락 하나입니다.
- 블록에서 발생하는 오류는 오류 레퍼런스의 [랜딩 페이지 블록](/ko/reference/errors/content/#랜딩-페이지-블록)에서 확인하세요.

## 사용 예

### 색조

`tone=muted`는 로고를 차분하게 표시해 본문이 돋보이게 합니다. 레이블은 그대로 보입니다.

:::example {label="차분한 로고 목록"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [문서](../../)
:::
```
:::

### 열

열 수는 자동으로 조정됩니다. 휴대전화에서는 2열, 태블릿에서는 3열, 넓은 화면에서는 6열입니다.

## 접근성

- 이 블록은 목록이므로 스크린 리더가 항목 수를 안내합니다.
- 이미지에는 `![SIMAI](…)`처럼 제품이나 참여자 이름을 대체 텍스트로 입력하세요. 설명이 없으면 스크린 리더 사용자가 로고를 식별하기 어렵습니다.
- 각 항목에 로고를 하나만 넣으세요. 긴 설명은 목록 옆의 본문으로 옮기세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | `muted`는 로고를 차분하게 표시해 본문이 돋보이게 합니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [랜딩 페이지 블록](../../layout/landing-blocks/)
- [히어로 영역](../../layout/hero/)
- [일러스트레이션](../figure/)
