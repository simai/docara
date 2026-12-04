---
description: "HTML 생성 전에 설정값 하나로 머리글을 선택하는 SIMAI Framework 템플릿을 살펴봅니다."
---

# 템플릿에서 머리글 선택하기

템플릿은 페이지의 각 부분을 정의합니다. 설정 하나로 간결한 머리글과 확장 머리글 중 하나를 선택합니다. 아래 두 페이지는 같은 템플릿 파일을 사용하며 설정값 하나만 다릅니다.

코드로 페이지를 생성할 때 사용하는 고급 기능입니다. 일반 문서 페이지에는 필요하지 않습니다.

## 간결한 머리글

::::example {src="/ko/demonstrator-recipes/compact/" label="결과"}
### inputs-compact.ko.json

:::code {src="../../../composition/inputs-compact.ko.json" lang=json highlight="5-7"}
:::

### header-compact.ko.json

:::code {src="../../../composition/header-compact.ko.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## 확장 머리글

::::example {src="/ko/demonstrator-recipes/expanded/" label="결과"}
### inputs-expanded.ko.json

:::code {src="../../../composition/inputs-expanded.ko.json" lang=json highlight="5-7"}
:::

### header-expanded.ko.json

:::code {src="../../../composition/header-expanded.ko.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## 작동 방식

1. `recipe.json`은 템플릿입니다. 머리글에는 `headerMode` 값에 맞는 조각을, 본문에는 `body` 값을 넣습니다.
2. 입력 파일에서 `headerMode`를 `compact` 또는 `expanded`로 지정합니다. 나머지는 두 페이지가 공유합니다.
3. 각 머리글에는 별도의 파일이 있습니다. 간결한 머리글에는 제목만 있습니다. 확장 머리글은 제목 위에 섹션과 API 버전을, 아래에는 요청, 기한, 결과로 수신할 이벤트를 표시합니다.
4. Docara 페이지는 Markdown 시작 부분의 `composition_recipe`로 파일 묶음을 지정합니다. SIMAI Framework가 사이트 빌드 중에 페이지를 구성하므로 브라우저에서 계산할 필요가 없습니다.

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `headerMode` | 머리글 유형(`compact` 또는 `expanded`) |
| `composition_recipe` | 페이지를 구성할 템플릿 파일 묶음 |

## 관련 문서

- [머리글, 메뉴, 목차](../regions-composed/)
- [문서 페이지](../preset-docs/)
