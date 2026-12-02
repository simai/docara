---
description: "TeX 수식을 인라인 또는 별도 블록으로 작성하고 스크린 리더용 레이블을 지정합니다."
---

# 수식

TeX로 작성한 짧은 표현식이나 독립된 수식을 표시합니다. 긴 유도 과정은 여러 블록으로 나누고 각 단계 사이에 설명을 추가하세요.

## 예제

:::example {label="수식"}
```markdown
:::math {label="피타고라스 정리"}
a^2 + b^2 = c^2
:::
```
:::

## 마크업

```markdown
:::math {label="원의 넓이"}
S = \pi r^2
:::
```

- 블록 안에는 `$`로 감싸지 않고 TeX 수식만 작성합니다.
- 빈 블록은 `MARKDOWN_MATH_SOURCE_REQUIRED` 오류로 빌드를 중단시킵니다.

빌더는 TeX를 해석하지 않고 수식의 원문을 페이지에 저장합니다. 브라우저에서는 Docara에 포함된 KaTeX가 수식을 렌더링합니다. 수식이 있는 페이지에서만 라이브러리를 불러오므로 외부 네트워크 연결이 필요하지 않습니다.

## 사용 예

### 표시 방식

`display=block`은 수식을 별도 줄에 표시하며 `display=inline`은 본문 안에 간결하게 표시합니다.

:::example {label="인라인 수식과 블록 수식"}
```markdown
:::math {display=inline label="피타고라스 정리"}
a^2 + b^2 = c^2
:::

:::math {display=block label="0부터 무한대까지의 적분"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## 상태

### JavaScript가 꺼져 있을 때

스크립트를 끄면 TeX 원문이 고정폭 글꼴로 표시됩니다.

## 접근성

- 수식에는 `math` 역할과 `label`로 지정한 레이블이 있습니다. 스크린 리더는 이 레이블을 읽습니다.
- 레이블에는 ‘a 제곱 더하기 b 제곱’처럼 기호를 하나씩 읽는 대신 ‘피타고라스 정리’처럼 식이 나타내는 의미를 적으세요.
- `label`을 생략하면 러시아어 페이지에는 러시아어로 ‘수식’, 다른 언어의 페이지에는 ‘Mathematical formula’라는 일반적인 레이블이 붙습니다. 각 수식에 고유한 레이블을 지정하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block`은 별도 줄에, `inline`은 본문 안에 수식을 표시합니다. |
| `label` | 문자열 | `Mathematical formula` | 스크린 리더에 제공할 수식 설명입니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [다이어그램](../diagram/)
- [코드](../code/)
