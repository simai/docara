---
description: "사이트, 섹션, 페이지 설정을 합칠 때 어떤 값이 상속되고 어떤 값이 바뀌는지, 상속된 값을 어떻게 초기화하는지 살펴봅니다."
---

# 세 단계의 설정

상위 단계에서 사이트 이름과 테마를 지정합니다. 결제 섹션에서는 메뉴 아래에 블록을 추가하고 목차를 숨깁니다. 그중 한 페이지에서는 목차를 다시 표시하고 안내문과 바닥글을 추가합니다.

::::example {src="/ko/demonstrator-results/composition-inheritance/page/" label="결과"}
### 섹션의 section.json

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### 페이지의 page.json

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## 작동 방식

1. **상위 단계.** 사이트의 `docara.json`은 테마를 지정합니다. 예제 섹션의 공통 `section.json`은 ‘Acme Pay’라는 이름과 머리글 메뉴를 지정합니다. 따라서 결제 섹션이나 개별 페이지 파일에는 이 값이 없습니다.
2. **섹션.** `section.json`은 메뉴 아래에 블록을 추가하고 섹션의 모든 페이지에서 목차를 숨깁니다(`"outline": {"enabled": false}`).
3. **페이지.** `outline` 영역에서 `"$reset": true`로 섹션에서 상속한 값을 지웁니다. 이 페이지에서는 오른쪽 열에 목차와 안내문을 배치하고 바닥글도 켭니다.

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

`$reset`을 생략하면 페이지 필드가 섹션 필드와 병합됩니다. 초기화하면 `page.json` 하나로 영역 전체를 정의하므로 상위 설정을 기억할 필요가 없습니다.

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `$reset` | 상속한 설정을 지우고 다시 지정 |
| `enabled` | 영역 표시 여부 |
| `sections` | 영역에 들어가는 요소를 위에서 아래 순서로 지정 |

## 관련 문서

- [공통 섹션 설정과 페이지별 예외](../inheritance/)
- [페이지 바닥글](../region-footer/)
- [사이트, 섹션, 페이지](/ko/settings/levels-and-inheritance/)
